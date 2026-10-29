<?php
require_once __DIR__ . '/../../core/attachments.php';

class FilesController {
    private function requestId(): int { return post_id('request_id'); }
    private function back(int $id, string $message, bool $success = false): never {
        flash($success ? 'success' : 'error', $message);
        redirect('/requests/view?id=' . $id);
    }

    public function upload(): void {
        Auth::require(); csrf_check();
        $id = $this->requestId();
        $request = attachment_request($id);
        if (!$request || !attachment_can_edit($request)) forbidden();
        $file = $_FILES['attachment'] ?? null;
        if (!is_array($file) || !is_string($file['tmp_name'] ?? null) || is_array($file['error'] ?? null)
            || ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
            $this->back($id, 'Выберите один файл PDF, JPG или PNG размером до 10 МБ.');
        }
        $size = filesize($file['tmp_name']);
        if (!$size || $size > UPLOAD_MAX_SIZE) $this->back($id, 'Размер файла должен быть от 1 байта до 10 МБ.');
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
        $types = ['application/pdf' => 'pdf', 'image/jpeg' => 'jpg', 'image/png' => 'png'];
        if (!isset($types[$mime])) $this->back($id, 'Разрешены только PDF, JPG и PNG. Тип проверяется по содержимому файла.');
        $name = basename(str_replace('\\', '/', is_string($file['name'] ?? null) ? $file['name'] : 'document'));
        $name = preg_replace('/[\x00-\x1f\x7f]/u', '', $name) ?: 'document.' . $types[$mime];
        $name = mb_substr($name, 0, 240, 'UTF-8');
        $descriptionInput = $_POST['description'] ?? '';
        $descriptionError = business_text_error($descriptionInput, 'Описание файла', 255);
        if ($descriptionError !== null) $this->back($id, $descriptionError);
        $description = trim((string)$descriptionInput);
        $storage = attachment_storage();
        $backupLock = attachment_backup_lock();
        $quotaLock = fopen($storage . '/.uploads.lock', 'c');
        if (!$quotaLock || !flock($quotaLock, LOCK_EX)) throw new RuntimeException('Не удалось заблокировать хранилище');
        $stored = bin2hex(random_bytes(24)) . '.' . $types[$mime];
        $target = attachment_path($stored);
        try {
            DB::transaction(function () use ($id, $file, $size, $mime, $name, $description, $stored, $target, $storage): void {
                $current = attachment_request($id, true);
                if (!$current || !attachment_can_edit($current)) throw new DomainException('Заявка уже отправлена или недоступна для изменения.');
                $limit = DB::fetch('SELECT COUNT(*) n,COALESCE(SUM(file_size),0) total FROM pass_request_files WHERE request_id=?', [$id]);
                if ((int)$limit['n'] >= 10 || (int)$limit['total'] + $size > 50 * 1024 * 1024) throw new DomainException('На заявку разрешено до 10 файлов общим размером до 50 МБ.');
                $total = DB::fetch('SELECT COALESCE(SUM(file_size),0) total FROM pass_request_files');
                if ((int)$total['total'] + $size > ATTACHMENT_STORAGE_QUOTA || disk_free_space($storage) < $size + 256 * 1024 * 1024) throw new DomainException('Хранилище заполнено. Обратитесь к администратору.');
                if (!move_uploaded_file($file['tmp_name'], $target)) throw new RuntimeException('Не удалось сохранить файл');
                chmod($target, 0600);
                $fileId = DB::insert('INSERT INTO pass_request_files (request_id,user_id,original_name,stored_name,file_size,mime_type,description) VALUES (?,?,?,?,?,?,?)',
                    [$id, Auth::id(), $name, $stored, $size, $mime, $description ?: null]);
                Auth::audit('attachment.upload', 'pass_request_file', $fileId);
            });
        } catch (Throwable $e) {
            if (is_file($target)) unlink($target);
            if ($e instanceof DomainException) $this->back($id, $e->getMessage());
            throw $e;
        } finally {
            flock($quotaLock, LOCK_UN); fclose($quotaLock);
            flock($backupLock, LOCK_UN); fclose($backupLock);
        }
        $this->back($id, 'Вложение добавлено.', true);
    }

    public function download(): void {
        Auth::require();
        $file = DB::fetch('SELECT * FROM pass_request_files WHERE id=?', [query_id('id')]);
        $request = $file ? attachment_request((int)$file['request_id']) : null;
        if (!$file || !$request || !attachment_can_read($request)) forbidden();
        $path = attachment_path($file['stored_name']);
        $handle = @fopen($path, 'rb');
        if ($handle === false) { http_response_code(404); exit('Вложение не найдено. Обратитесь к администратору.'); }
        try {
            $stat = fstat($handle);
            if (!is_array($stat) || ($stat['mode'] & 0170000) !== 0100000) {
                http_response_code(404); exit('Вложение не найдено. Обратитесь к администратору.');
            }
            Auth::audit('attachment.download', 'pass_request_file', (int)$file['id']);
            session_write_close();
            $ascii = preg_replace('/[^a-zA-Z0-9_.-]/', '_', $file['original_name']) ?: 'document';
            header('Content-Type: ' . ($file['mime_type'] ?: 'application/octet-stream'));
            header('Content-Disposition: attachment; filename="' . $ascii . '"; filename*=UTF-8\'\'' . rawurlencode($file['original_name']));
            header('Content-Length: ' . $stat['size']);
            header('X-Content-Type-Options: nosniff');
            header('Content-Security-Policy: sandbox');
            header('Cache-Control: private, no-store');
            fpassthru($handle);
        } finally { fclose($handle); }
        exit;
    }

    public function delete(): void {
        Auth::require(); csrf_check();
        $id = $this->requestId(); $fileId = post_id('id');
        $backupLock = attachment_backup_lock();
        try {
        $stored = DB::transaction(function () use ($id, $fileId): string {
            $request = attachment_request($id, true);
            if (!$request || !attachment_can_edit($request)) forbidden();
            $file = DB::fetch('SELECT * FROM pass_request_files WHERE id=? AND request_id=?', [$fileId, $id]);
            if (!$file) return '';
            DB::execute('DELETE FROM pass_request_files WHERE id=? AND request_id=?', [$fileId, $id]);
            Auth::audit('attachment.delete', 'pass_request_file', $fileId);
            return $file['stored_name'];
        });
        if ($stored !== '' && is_file(attachment_path($stored)) && !unlink(attachment_path($stored))) error_log('Attachment cleanup pending for file id ' . $fileId);
        } finally {
            flock($backupLock, LOCK_UN); fclose($backupLock);
        }
        $this->back($id, $stored !== '' ? 'Вложение удалено.' : 'Вложение уже удалено.', true);
    }
}
