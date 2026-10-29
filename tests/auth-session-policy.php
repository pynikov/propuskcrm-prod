<?php
/** Срок бездействия сессии должен сохраняться даже при более короткой настройке очистки сессий хостинга. */
define('APP_URL', 'https://crm.example.test');
define('SESSION_LIFETIME', 7200);
$temporary = sys_get_temp_dir() . '/propusk-session-policy-' . bin2hex(random_bytes(8));
mkdir($temporary, 0700);
ini_set('session.save_path', $temporary);
ini_set('session.gc_maxlifetime', '1440');
require dirname(__DIR__) . '/core/Auth.php';
Auth::start();
$cookie = session_get_cookie_params();
$checks = [
    'configured_timeout_used_by_php_gc' => (int)ini_get('session.gc_maxlifetime') === SESSION_LIFETIME,
    'strict_session_ids' => (int)ini_get('session.use_strict_mode') === 1,
    'configured_cookie_lifetime' => $cookie['lifetime'] === SESSION_LIFETIME,
    'https_cookie_secure' => $cookie['secure'] === true,
    'cookie_httponly_and_samesite' => $cookie['httponly'] === true && $cookie['samesite'] === 'Lax',
    'activity_recorded' => isset($_SESSION['last_activity']) && abs(time() - $_SESSION['last_activity']) <= 1,
];
session_destroy();
foreach (glob($temporary . '/*') ?: [] as $file) unlink($file);
rmdir($temporary);
$failed = count(array_filter($checks, static fn(bool $ok): bool => !$ok));
echo json_encode(['passed' => count($checks) - $failed, 'failed' => $failed, 'checks' => $checks], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . PHP_EOL;
exit($failed ? 1 : 0);
