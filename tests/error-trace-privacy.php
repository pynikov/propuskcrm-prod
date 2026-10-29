<?php
/** Проверка работает и на хостингах, включающих значения аргументов в стеки исключений PHP. */
ini_set('zend.exception_ignore_args', '0');
ini_set('zend.exception_string_param_max_len', '1000');
$temporary = sys_get_temp_dir() . '/propusk-error-trace-' . bin2hex(random_bytes(8));
mkdir($temporary, 0700);
define('PRIVATE_STORAGE_DIR', $temporary);
define('ERROR_LOG_FILE', $temporary . '/application.jsonl');
require dirname(__DIR__) . '/core/error_handler.php';
function trace_privacy_fixture(string $password, array $payload): never {
    throw new RuntimeException('Controlled privacy regression');
}
$checks = [];
try {
    trace_privacy_fixture('Sentinel-private-password-1234', ['db_password' => 'Sentinel-database-secret-5678']);
} catch (Throwable $error) {
    $raw = $error->getTraceAsString();
    $safe = eh_exception_trace($error);
    $checks['unsafe_host_configuration_reproduced'] = str_contains($raw, 'Sentinel-private-password-1234');
    $checks['argument_free_trace'] = !str_contains($safe, 'Sentinel-') && !str_contains($safe, 'db_password');
    $checks['diagnostic_function_and_line_retained'] = str_contains($safe, 'trace_privacy_fixture()') && str_contains($safe, 'error-trace-privacy.php(');
    eh_write('TEST_EXCEPTION', $error->getMessage(), $error->getFile(), $error->getLine(), ['details' => $safe]);
    $entry = json_decode(file_get_contents(ERROR_LOG_FILE), true, 32, JSON_THROW_ON_ERROR);
    $checks['stored_trace_has_no_argument_values'] = $entry['details'] === $safe && !str_contains(file_get_contents(ERROR_LOG_FILE), 'Sentinel-');
}
foreach (glob($temporary . '/*') ?: [] as $path) unlink($path);
rmdir($temporary);
$failed = count(array_filter($checks, static fn(bool $ok): bool => !$ok));
echo json_encode(['passed' => count($checks) - $failed, 'failed' => $failed, 'checks' => $checks], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . PHP_EOL;
exit($failed ? 1 : 0);
