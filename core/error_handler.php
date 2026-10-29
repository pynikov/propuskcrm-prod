<?php
/**
 * Глобальный перехватчик серверных и клиентских ошибок.
 * Подключается из index.php; также допускается auto_prepend_file в пуле PHP.
 */

if (!defined('PRIVATE_STORAGE_DIR')) require_once __DIR__ . '/../config/config.php';
defined('ERROR_LOG_FILE') || define('ERROR_LOG_FILE', PRIVATE_STORAGE_DIR . '/logs/application_errors.jsonl');
if (!is_dir(dirname(ERROR_LOG_FILE))) @mkdir(dirname(ERROR_LOG_FILE), 0700, true);
defined('ERROR_LOG_MAX_BYTES') || define('ERROR_LOG_MAX_BYTES', 5 * 1024 * 1024);

defined('ERROR_LOG_MAX_ARCHIVES') || define('ERROR_LOG_MAX_ARCHIVES',10);
defined('ERROR_LOG_RETENTION_DAYS') || define('ERROR_LOG_RETENTION_DAYS',14);

function eh_rotate(): void {
    clearstatcache(true,ERROR_LOG_FILE);
    if (is_file(ERROR_LOG_FILE) && (int)@filesize(ERROR_LOG_FILE)>=ERROR_LOG_MAX_BYTES) {
        @rename(ERROR_LOG_FILE,ERROR_LOG_FILE.'.'.date('YmdHis').'.'.bin2hex(random_bytes(3)).'.bak');
    }
    $archives=glob(ERROR_LOG_FILE.'.*.bak') ?: [];
    usort($archives,fn($a,$b)=>(@filemtime($b) <=> @filemtime($a)) ?: strcmp($b,$a));
    $cutoff=time()-ERROR_LOG_RETENTION_DAYS*86400;
    foreach ($archives as $i=>$file) if ($i>=ERROR_LOG_MAX_ARCHIVES || (int)@filemtime($file)<$cutoff) @unlink($file);
}

/** Все процессы и сессии PHP используют общий ограниченный бюджет ошибок по источнику и в целом. */
function eh_client_rate_limit(string $source): bool {
    $path=dirname(ERROR_LOG_FILE).'/client_error_limits.json';
    $handle=@fopen($path,'c+');
    if (!$handle) return false;
    @chmod($path,0600);
    try {
        if (!flock($handle,LOCK_EX)) return false;
        $raw=stream_get_contents($handle,131073);
        $state=is_string($raw) && strlen($raw)<=131072 ? json_decode($raw,true) : null;
        if (!is_array($state)) $state=[];
        $now=time();
        foreach ($state as $key=>$bucket) if (!is_array($bucket) || $now-(int)($bucket['start'] ?? 0)>=60) unset($state[$key]);
        $key=hash('sha256',$source);$allowed=true;
        foreach (['global'=>120,$key=>30] as $bucketKey=>$limit) {
            $bucket=$state[$bucketKey] ?? ['start'=>$now,'count'=>0];
            if ((int)$bucket['count'] >= $limit) {$allowed=false;break;}
        }
        if ($allowed) foreach (['global',$key] as $bucketKey) {
            $state[$bucketKey]=$state[$bucketKey] ?? ['start'=>$now,'count'=>0];
            $state[$bucketKey]['count']++;
        }
        if (count($state)>512) $state=array_slice($state,-512,null,true);
        rewind($handle);ftruncate($handle,0);fwrite($handle,json_encode($state,JSON_THROW_ON_ERROR));fflush($handle);
        return $allowed;
    } finally {flock($handle,LOCK_UN);fclose($handle);}
}

function eh_clean_text(mixed $value, int $max = 12000): string {
    if (!is_scalar($value) && $value!==null) $value='[unsupported value]';
    $value = str_replace(["\0", "\r"], ['', ''], (string)$value);
    return mb_substr($value, 0, $max, 'UTF-8');
}

function eh_file_path(string $file): string {
    if ($file === '') return '';
    $root = realpath(__DIR__ . '/..');
    $normalized = str_replace('\\', '/', $file);
    if ($root) {
        $root = rtrim(str_replace('\\', '/', $root), '/') . '/';
        if (str_starts_with($normalized, $root)) $normalized = substr($normalized, strlen($root));
    }
    return eh_clean_text($normalized, 1000);
}

/** Настройки PHP хостинга не должны допускать пароли и содержимое запросов в стеки исключений. */
function eh_exception_trace(Throwable $error): string {
    $lines = [];
    foreach ($error->getTrace() as $index => $frame) {
        $location = isset($frame['file']) ? eh_file_path((string)$frame['file']) . '(' . (int)($frame['line'] ?? 0) . ')' : '[internal]';
        $call = (string)($frame['class'] ?? '') . (string)($frame['type'] ?? '') . (string)($frame['function'] ?? '');
        $lines[] = '#' . $index . ' ' . $location . ': ' . $call . '()';
    }
    $lines[] = '#' . count($lines) . ' {main}';
    return implode("\n", $lines);
}

function eh_write(string $type, string $message, string $file = '', int $line = 0, array $context = []): string {
    $sessionUser = $_SESSION['user'] ?? [];
    $entry = [
        'id' => bin2hex(random_bytes(8)),
        'created_at' => date('Y-m-d H:i:s'),
        'source' => eh_clean_text($context['source'] ?? 'php', 30),
        'type' => eh_clean_text($type, 100),
        'message' => eh_clean_text($message, 8000),
        'file' => eh_file_path($file),
        'line' => max(0, $line),
        'column' => max(0, (int)($context['column'] ?? 0)),
        'details' => eh_clean_text($context['details'] ?? '', 16000),
        'url' => eh_clean_text($context['url'] ?? ($_SERVER['REQUEST_URI'] ?? 'CLI'), 2000),
        'method' => eh_clean_text($_SERVER['REQUEST_METHOD'] ?? 'CLI', 12),
        'user_id' => (int)($sessionUser['id'] ?? 0),
        'user_email' => eh_clean_text($sessionUser['email'] ?? 'guest', 255),
        'ip' => eh_clean_text($_SERVER['REMOTE_ADDR'] ?? 'CLI', 64),
        'user_agent' => eh_clean_text($_SERVER['HTTP_USER_AGENT'] ?? '', 1000),
    ];
    $json = json_encode($entry, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE);
    if ($json !== false) {
        $lock=@fopen(ERROR_LOG_FILE.'.lock','c');
        if ($lock) {
            @chmod(ERROR_LOG_FILE.'.lock',0600);
            try {
                if (flock($lock,LOCK_EX)) {
                    eh_rotate();
                    @file_put_contents(ERROR_LOG_FILE,$json.PHP_EOL,FILE_APPEND);
                    @chmod(ERROR_LOG_FILE,0600);
                }
            } finally {flock($lock,LOCK_UN);fclose($lock);}
        }
    }
    return $entry['id'];
}

function eh_read(array $filters = [], int $limit = 5000): array {
    if (!is_file(ERROR_LOG_FILE)) return [];
    $lines = @file(ERROR_LOG_FILE, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [];
    $items = [];
    $q = mb_strtolower(trim((string)($filters['q'] ?? '')), 'UTF-8');
    foreach (array_reverse($lines) as $line) {
        $item = json_decode($line, true);
        if (!is_array($item)) continue;
        if (($filters['source'] ?? '') !== '' && ($item['source'] ?? '') !== $filters['source']) continue;
        if (($filters['type'] ?? '') !== '' && ($item['type'] ?? '') !== $filters['type']) continue;
        if (($filters['date_from'] ?? '') !== '' && substr((string)($item['created_at'] ?? ''), 0, 10) < $filters['date_from']) continue;
        if (($filters['date_to'] ?? '') !== '' && substr((string)($item['created_at'] ?? ''), 0, 10) > $filters['date_to']) continue;
        if ($q !== '') {
            $haystack = mb_strtolower(implode(' ', [
                $item['message'] ?? '', $item['type'] ?? '', $item['file'] ?? '',
                $item['url'] ?? '', $item['user_email'] ?? '', $item['ip'] ?? ''
            ]), 'UTF-8');
            if (!str_contains($haystack, $q)) continue;
        }
        $items[] = $item;
        if (count($items) >= $limit) break;
    }
    return $items;
}

/** Текущий ограниченный журнал читается потоком; повреждённые строки не становятся записями интерфейса. */
function eh_records(): Generator {
    if (!is_file(ERROR_LOG_FILE)) return;
    $handle = @fopen(ERROR_LOG_FILE, 'rb');
    if ($handle === false) return;
    try {
        while (($line = fgets($handle)) !== false) {
            $item = json_decode($line, true);
            if (!is_array($item) || array_is_list($item)) continue;
            foreach (['id', 'created_at', 'source', 'type', 'message'] as $key) {
                if (!isset($item[$key]) || !is_string($item[$key])) continue 2;
            }
            foreach (['file', 'details', 'url', 'method', 'user_email', 'ip', 'user_agent'] as $key) {
                if (isset($item[$key]) && !is_string($item[$key])) continue 2;
            }
            foreach (['line', 'column', 'user_id'] as $key) {
                if (isset($item[$key]) && !is_int($item[$key]) && !(is_string($item[$key]) && ctype_digit($item[$key]))) continue 2;
            }
            yield $item;
        }
    } finally { fclose($handle); }
}

function eh_normalize_filters(array $filters): array {
    $out = [];
    foreach (['source'=>30, 'type'=>100, 'date_from'=>10, 'date_to'=>10, 'q'=>255] as $key=>$length) {
        $out[$key] = trim(eh_clean_text($filters[$key] ?? '', $length));
    }
    $out['q'] = mb_strtolower($out['q'], 'UTF-8');
    return $out;
}

function eh_matches(array $item, array $filters): bool {
    if ($filters['source'] !== '' && ($item['source'] ?? '') !== $filters['source']) return false;
    if ($filters['type'] !== '' && ($item['type'] ?? '') !== $filters['type']) return false;
    $date = substr((string)($item['created_at'] ?? ''), 0, 10);
    if ($filters['date_from'] !== '' && $date < $filters['date_from']) return false;
    if ($filters['date_to'] !== '' && $date > $filters['date_to']) return false;
    if ($filters['q'] !== '') {
        $parts = [];
        foreach (['message', 'type', 'file', 'url', 'user_email', 'ip'] as $key) {
            $parts[] = eh_clean_text($item[$key] ?? '');
        }
        if (!str_contains(mb_strtolower(implode(' ', $parts), 'UTF-8'), $filters['q'])) return false;
    }
    return true;
}

/** Итоги учитывают все корректные строки текущего журнала, а не первые 5000 совпадений. */
function eh_overview(array $filters = []): array {
    $filters = eh_normalize_filters($filters);
    $stats = ['total'=>0, 'php'=>0, 'javascript'=>0, 'today'=>0];
    $types = []; $total = 0; $today = date('Y-m-d');
    foreach (eh_records() as $item) {
        $stats['total']++;
        if (($item['source'] ?? '') === 'php') $stats['php']++;
        if (($item['source'] ?? '') === 'javascript') $stats['javascript']++;
        if (substr((string)($item['created_at'] ?? ''), 0, 10) === $today) $stats['today']++;
        $type = eh_clean_text($item['type'] ?? '', 100);
        if ($type !== '') $types[$type] = true;
        if (eh_matches($item, $filters)) $total++;
    }
    $types = array_map('strval', array_keys($types)); sort($types, SORT_STRING);
    return ['total'=>$total, 'stats'=>$stats, 'types'=>$types];
}

/** В память загружается только одна страница; новые записи остаются первыми. */
function eh_page(array $filters, int $offset, int $limit, int $total): array {
    $filters = eh_normalize_filters($filters);
    $limit = max(1, min(100, $limit)); $total = max(0, $total);
    $offset = max(0, min($offset, $total));
    $end = max(0, $total - $offset); $start = max(0, $end - $limit);
    $items = []; $position = 0;
    foreach (eh_records() as $item) {
        if (!eh_matches($item, $filters)) continue;
        if ($position >= $end) break;
        if ($position >= $start) $items[] = $item;
        $position++;
    }
    return array_reverse($items);
}

function eh_clear(): int {
    $lock=@fopen(ERROR_LOG_FILE.'.lock','c');
    if (!$lock) throw new RuntimeException('Не удалось открыть журнал');
    $count=0;
    try {
        if (!flock($lock,LOCK_EX)) throw new RuntimeException('Журнал временно недоступен');
        foreach (array_merge([ERROR_LOG_FILE],glob(ERROR_LOG_FILE.'.*.bak') ?: []) as $file) {
            if (!is_file($file)) continue;
            $input=@fopen($file,'r');
            if ($input) {while(fgets($input)!==false) $count++;fclose($input);}
            @unlink($file);
        }
        if (@file_put_contents(ERROR_LOG_FILE,'')===false) throw new RuntimeException('Не удалось очистить журнал');
        @chmod(ERROR_LOG_FILE,0600);
    } finally {flock($lock,LOCK_UN);fclose($lock);}
    return $count;
}

set_error_handler(function (int $errno, string $errstr, string $errfile, int $errline): bool {
    if (!(error_reporting() & $errno)) return false;
    $types = [
        E_ERROR=>'E_ERROR', E_WARNING=>'E_WARNING', E_NOTICE=>'E_NOTICE',
        E_USER_ERROR=>'E_USER_ERROR', E_USER_WARNING=>'E_USER_WARNING',
        E_USER_NOTICE=>'E_USER_NOTICE', E_DEPRECATED=>'E_DEPRECATED',
        E_USER_DEPRECATED=>'E_USER_DEPRECATED',
        E_RECOVERABLE_ERROR=>'E_RECOVERABLE_ERROR'
    ];
    eh_write($types[$errno] ?? "E_UNKNOWN($errno)", $errstr, $errfile, $errline);
    return true;
});

set_exception_handler(function (Throwable $e): void {
    $errorId = eh_write(
        'EXCEPTION:' . get_class($e),
        $e->getMessage(),
        $e->getFile(),
        $e->getLine(),
        ['details' => eh_exception_trace($e)]
    );
    if (!headers_sent()) http_response_code(500);
    echo '<div style="font-family:system-ui;background:#fff3cd;border:1px solid #ffc107;padding:1rem;margin:1rem;border-radius:.5rem">'
       . '<strong>Ошибка сервера</strong><br>Операция не выполнена. Код ошибки: <code>'
       . htmlspecialchars($errorId, ENT_QUOTES, 'UTF-8') . '</code></div>';
});

register_shutdown_function(function (): void {
    $err = error_get_last();
    if (!$err || !in_array($err['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR], true)) return;
    $types = [E_ERROR=>'FATAL', E_PARSE=>'PARSE', E_CORE_ERROR=>'CORE_ERROR', E_COMPILE_ERROR=>'COMPILE_ERROR'];
    eh_write($types[$err['type']] ?? 'FATAL', $err['message'], $err['file'], $err['line']);
});
