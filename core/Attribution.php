<?php
/** Локальная проверка целостности выпуска. Запросов внешней активации нет. */
final class Attribution {
    private const KEY_SHA256 = '87c01ed63416e34dabf93464f8cdc5ae7060c2a901963a79c3d495b754b80580';
    private static ?array $metadata = null;
    public static function verify(): array {
        if (self::$metadata !== null) return self::$metadata;
        $root = dirname(__DIR__);
        $payload = @file_get_contents($root . '/resources/attribution.json');
        $signature = @file_get_contents($root . '/resources/attribution.sig');
        $key = @file_get_contents($root . '/resources/attribution-public.pem');
        if (!is_string($key) || !hash_equals(self::KEY_SHA256, hash('sha256', $key))
            || !is_string($payload) || !is_string($signature) || !function_exists('openssl_verify')) {
            throw new RuntimeException('ATTRIBUTION_INTEGRITY: missing release signature or OpenSSL');
        }
        $decoded = base64_decode(trim($signature), true);
        if ($decoded === false || openssl_verify($payload, $decoded, $key, OPENSSL_ALGO_SHA256) !== 1) {
            throw new RuntimeException('ATTRIBUTION_INTEGRITY: signature mismatch');
        }
        $data = json_decode($payload, true, 32, JSON_THROW_ON_ERROR);
        if (($data['schema'] ?? null) !== 1 || ($data['developer_url'] ?? '') !== 'https://wdsr.ru/'
            || ($data['inn'] ?? '') !== '5043091883' || ($data['kpp'] ?? '') !== '504301001'
            || ($data['ogrn'] ?? '') !== '1255000092995' || !is_array($data['protected_files'] ?? null)) {
            throw new RuntimeException('ATTRIBUTION_INTEGRITY: invalid owner metadata');
        }
        foreach ($data['protected_files'] as $path => $expected) {
            if (!is_string($path) || !in_array($path, ['core/Attribution.php', 'index.php', 'LICENSE', 'NOTICE'], true)
                || !is_string($expected) || !is_file($root . '/' . $path)
                || !hash_equals($expected, hash_file('sha256', $root . '/' . $path))) {
                throw new RuntimeException('ATTRIBUTION_INTEGRITY: protected file changed');
            }
        }
        if (count($data['protected_files']) !== 4) throw new RuntimeException('ATTRIBUTION_INTEGRITY: incomplete manifest');
        self::$metadata = $data;
        return $data;
    }
    private static function escape(string $text): string {
        return htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
    public static function render(string $context = 'footer'): string {
        $data = self::verify();
        $context = $context === 'login' ? 'login' : 'footer';
        $year = max((int)$data['since'], (int)date('Y'));
        $years = $year === (int)$data['since'] ? (string)$year : $data['since'] . '–' . $year;
        // Приоритет встроенных правил видимости защищает сведения разработчика от случайного скрытия темой.
        return '<footer id="wdsr-attribution" data-attribution="WDSR.RU" class="wdsr-attribution wdsr-attribution--' . $context . '"'
            . ' style="display:block!important;visibility:visible!important;opacity:1!important;position:relative!important;height:auto!important;max-height:none!important;overflow:visible!important;font-family:system-ui,-apple-system,BlinkMacSystemFont,Segoe UI,sans-serif;font-size:12px!important;line-height:1.55!important;text-align:center;padding:16px 12px;background:#f5f8fc;color:#173452;border-top:1px solid #dbe5ef">'
            . '<div><a href="https://wdsr.ru/" rel="noopener" target="_blank" style="color:#124d79!important;text-decoration:underline!important;font-weight:650">Создание сайтов WDSR.RU</a></div>'
            . '<div>© ' . self::escape($years . ' ' . $data['owner']) . '</div>'
            . '<div>ИНН ' . self::escape($data['inn']) . ' · КПП ' . self::escape($data['kpp']) . ' · ОГРН ' . self::escape($data['ogrn']) . '</div></footer>';
    }
    public static function bootstrap(): void {
        self::verify();
        if (PHP_SAPI !== 'cli') ob_start([self::class, 'guardResponse']);
    }
    public static function guardResponse(string $body): string {
        $code = http_response_code();
        if ($body === '' || $code === 204 || $code === 304 || ($code >= 300 && $code < 400)) return $body;
        foreach (headers_list() as $header) {
            if (stripos($header, 'Content-Type:') === 0 && stripos($header, 'text/html') === false) return $body;
        }
        if (!preg_match('/<!doctype\s+html|<html\b/i', $body)) return $body;
        $data = self::$metadata;
        if (!is_array($data)) return self::failurePage();
        // Проверяется весь документ; скрытый комментарий или один маркер проверку не заменяют.
        $previous = libxml_use_internal_errors(true);
        try {
            $document = new DOMDocument();
            $loaded = $document->loadHTML('<?xml encoding="UTF-8">' . $body, LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);
            if (!$loaded) return self::failurePage();
            $xpath = new DOMXPath($document);
            $nodes = $xpath->query('//*[@id="wdsr-attribution" and @data-attribution="WDSR.RU"]');
            if (!$nodes || $nodes->length !== 1) return self::failurePage();
            $node = $nodes->item(0);
            for ($parent = $node; $parent instanceof DOMElement; $parent = $parent->parentNode) {
                $style = preg_replace('/\s+/', '', strtolower($parent->getAttribute('style')));
                if ($parent->hasAttribute('hidden') || $parent->getAttribute('aria-hidden') === 'true'
                    || preg_match('/(?:^|;)(?:display:none|visibility:hidden|opacity:0(?:[;!]|$)|font-size:0(?:px|em|rem|[;!]|$))/', $style)) return self::failurePage();
            }
            $text = preg_replace('/\s+/u', ' ', $node->textContent);
            foreach (['Создание сайтов WDSR.RU', $data['owner'], $data['inn'], $data['kpp'], $data['ogrn']] as $required) {
                if (!str_contains($text, $required)) return self::failurePage();
            }
            $links = $xpath->query('.//a[@href="https://wdsr.ru/"]', $node);
            if (!$links || $links->length < 1) return self::failurePage();
            return $body;
        } catch (Throwable $error) {
            error_log('PropuskCRM attribution response validation failed');
            return self::failurePage();
        } finally {libxml_clear_errors();libxml_use_internal_errors($previous);}
    }
    public static function failurePage(): string {
        if (!headers_sent()) {
            http_response_code(503);
            header_remove('Content-Length');
            header('Content-Type: text/html; charset=UTF-8');
            header('Cache-Control: no-store');
        }
        error_log('PropuskCRM ATTRIBUTION_INTEGRITY: restore the signed release files');
        return '<!doctype html><html lang="ru"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">'
            . '<title>Требуется восстановление файлов — PropuskCRM</title><body style="font-family:system-ui;max-width:760px;margin:10vh auto;padding:24px">'
            . '<h1>Нарушена целостность атрибуции</h1><p>Восстановите обязательные сведения о разработчике и защищённые файлы из исходной сборки. Рабочие данные не изменены.</p>'
            . '<p>Код: ATTRIBUTION_INTEGRITY. <a href="/INSTALL.html">Инструкция установки и восстановления</a>.</p><p>Создание сайтов <a href="https://wdsr.ru/">WDSR.RU</a>.</p></body></html>';
    }
}
function attribution_html(string $context = 'footer'): string {return Attribution::render($context);}
