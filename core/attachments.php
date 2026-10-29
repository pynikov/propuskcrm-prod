<?php
/** Приватное хранилище проверяется конфигурацией; скачивание требует проверки прав на заявку. */
function attachment_request(int $requestId, bool $lock = false): ?array {
    if (!Auth::check() || !Auth::companyId() || $requestId <= 0) return null;
    return DB::fetch('SELECT * FROM pass_requests WHERE id=? AND company_id=?' . ($lock ? ' FOR UPDATE' : ''), [$requestId, Auth::companyId()]);
}

function attachment_can_edit(array $request): bool {
    return in_array($request['status'], ['draft', 'revision'], true)
        && Auth::can('request.edit_own')
        && (Auth::isCompanyAdmin() || (int)$request['initiator_id'] === Auth::id());
}

function attachment_can_read(array $request): bool {
    if ((int)$request['company_id'] !== Auth::companyId()) return false;
    if ((int)$request['initiator_id'] === Auth::id() || Auth::can('request.view_all')) return true;
    if (!Auth::can('kpp.view') || !in_array((int)$request['checkpoint_id'], accessible_checkpoint_ids(), true)) return false;
    return DB::fetch('SELECT id FROM passes WHERE request_id=? AND company_id=? AND checkpoint_id=? LIMIT 1',
        [$request['id'], Auth::companyId(), $request['checkpoint_id']]) !== null;
}

function attachment_storage(): string {
    $path = rtrim(UPLOAD_DIR, '/\\');
    if (!is_dir($path) && !mkdir($path, 0700, true) && !is_dir($path)) throw new RuntimeException('Не удалось подготовить хранилище вложений');
    return $path;
}

function attachment_path(string $storedName): string {
    if (!preg_match('/\A[a-f0-9]{48}\.(pdf|jpg|png)\z/D', $storedName)) throw new RuntimeException('Некорректный идентификатор вложения');
    return attachment_storage() . DIRECTORY_SEPARATOR . $storedName;
}

function attachment_backup_lock() {
    $handle = fopen(attachment_storage() . '/.backup.lock', 'c');
    if (!$handle || !flock($handle, LOCK_SH)) throw new RuntimeException('Хранилище временно недоступно');
    return $handle;
}
