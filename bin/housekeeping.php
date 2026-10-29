<?php
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../core/Demo.php';
if (Demo::enabled()) { echo json_encode(['skipped'=>true, 'reason'=>'demo_read_only']) . PHP_EOL; exit(0); }
require_once __DIR__ . '/../core/DB.php';
require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../core/helpers.php';
require_once __DIR__ . '/../core/attachments.php';
$options = getopt('', ['dry-run', 'date:']);
$today = $options['date'] ?? date('Y-m-d');
$parsed = DateTimeImmutable::createFromFormat('!Y-m-d', $today);
if (!$parsed || $parsed->format('Y-m-d') !== $today) { fwrite(STDERR, "Invalid date\n"); exit(2); }
$dry = array_key_exists('dry-run', $options);
$storage = attachment_storage();
$backupLock = attachment_backup_lock();
$lock = fopen($storage . '/.housekeeping.lock', 'c');
if (!$lock || !flock($lock, LOCK_EX | LOCK_NB)) { fwrite(STDERR, "Already running\n"); exit(3); }
try {
    if (!$dry) sync_expired_passes();
    $passes = DB::fetchAll("SELECT p.id,p.pass_number,p.date_to,p.company_id,pr.initiator_id FROM passes p JOIN pass_requests pr ON pr.id=p.request_id JOIN users u ON u.id=pr.initiator_id AND u.company_id=p.company_id AND u.is_active=1 WHERE p.pass_type='multi' AND p.status='active' AND p.date_to BETWEEN ? AND ?", [$today, $parsed->modify('+3 days')->format('Y-m-d')]);
    $sent = 0;
    foreach ($passes as $pass) {
        if ($dry) continue;
        DB::transaction(function () use ($pass, &$sent): void {
            $fresh = DB::fetch("SELECT id,date_to,status FROM passes WHERE id=? FOR UPDATE", [$pass['id']]);
            if (!$fresh || $fresh['status'] !== 'active' || $fresh['date_to'] !== $pass['date_to']) return;
            $added = DB::execute('INSERT IGNORE INTO pass_expiry_reminders (pass_id,user_id,expiry_date) VALUES (?,?,?)', [$pass['id'], $pass['initiator_id'], $pass['date_to']]);
            if (!$added) return;
            DB::execute('INSERT INTO notifications (company_id,user_id,title,body,type,related_type,related_id) VALUES (?,?,?,?,?,?,?)',
                [$pass['company_id'], $pass['initiator_id'], 'Скоро истекает пропуск ' . $pass['pass_number'], 'Срок действия заканчивается ' . date('d.m.Y', strtotime($pass['date_to'])) . '. Для продления создайте новую заявку.', 'warning', 'pass', $pass['id']]);
            $sent++;
        });
    }
    $known = array_fill_keys(array_column(DB::fetchAll('SELECT stored_name FROM pass_request_files'), 'stored_name'), true);
    $orphans = 0;
    foreach (new DirectoryIterator($storage) as $file) {
        if (!$file->isFile() || !preg_match('/\A[a-f0-9]{48}\.(pdf|jpg|png)\z/D', $file->getFilename()) || $file->getMTime() > time() - 86400 || isset($known[$file->getFilename()])) continue;
        if (!$dry && !unlink($file->getPathname())) throw new RuntimeException('Cannot remove orphan attachment');
        $orphans++;
    }
    echo json_encode(['date' => $today, 'dry_run' => $dry, 'eligible_passes' => count($passes), 'notifications_created' => $sent, 'orphan_files' => $orphans], JSON_UNESCAPED_UNICODE) . PHP_EOL;
} finally {
    flock($lock, LOCK_UN); fclose($lock);
    flock($backupLock, LOCK_UN); fclose($backupLock);
}
