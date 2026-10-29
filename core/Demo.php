<?php
/** Правила публичного демо включаются только серверной настройкой, а не параметром запроса. */
final class Demo {
    public const DATASET = 'propusk-public-demo-1.2';
    public static function password(): string {
        $configured = getenv('PROPUSK_DEMO_PASSWORD');
        if (is_string($configured) && strlen($configured) >= 24) return $configured;
        if (!defined('PRIVATE_STORAGE_DIR')) throw new RuntimeException('Private demo storage is not configured');
        $directory = PRIVATE_STORAGE_DIR;
        if (!is_dir($directory) && !mkdir($directory,0700,true) && !is_dir($directory)) throw new RuntimeException('Private demo storage unavailable');
        $file = $directory.'/.demo-password';
        $handle = fopen($file,'c+');
        if (!$handle) throw new RuntimeException('Private demo credential unavailable');
        try {
            if (!flock($handle,LOCK_EX)) throw new RuntimeException('Private demo credential lock failed');
            $password = trim(stream_get_contents($handle));
            if (strlen($password) < 24) {
                $password = bin2hex(random_bytes(32));
                rewind($handle);ftruncate($handle,0);
                if (fwrite($handle,$password."\n") === false) throw new RuntimeException('Private demo credential write failed');
                fflush($handle);chmod($file,0600);
            }
            flock($handle,LOCK_UN);
            return $password;
        } finally { fclose($handle); }
    }
    private static bool $ready = false;

    public static function enabled(): bool { return defined('DEMO_MODE') && DEMO_MODE === true; }

    public static function ensureReady(): void {
        if (!self::enabled() || self::$ready) return;
        try {
            $rows = DB::fetchAll("SELECT setting_value FROM system_settings WHERE company_id IS NULL AND setting_key='demo_dataset'");
            $marker = count($rows) === 1 ? json_decode((string)$rows[0]['setting_value'], true) : null;
            if (!is_array($marker) || ($marker['dataset'] ?? '') !== self::DATASET || ($marker['synthetic_only'] ?? false) !== true) {
                throw new RuntimeException('Demo dataset unavailable');
            }
            self::$ready = true;
        } catch (Throwable $e) {
            http_response_code(503);
            header('Cache-Control: no-store');
            exit('Демонстрационная база не подготовлена. Обратитесь к администратору.');
        }
    }

    public static function enforce(string $method, string $uri): void {
        if (!self::enabled()) return;
        self::ensureReady();
        header('Cache-Control: private, no-store');
        $path = rtrim((string)(parse_url($uri, PHP_URL_PATH) ?: '/'), '/') ?: '/';
        $method = strtoupper($method);
        if (in_array($method, ['GET', 'HEAD'], true) && $path !== '/requests/copy') return;
        if ($method === 'POST' && in_array($path, ['/login', '/logout', '/errors/client'], true)) return;
        http_response_code(403);
        header('Content-Type: text/plain; charset=UTF-8');
        exit('Публичная демоверсия работает только для просмотра. Изменения отключены.');
    }

    /** Дополнительная защита на случай ошибочно выданных демонстрационному пользователю прав записи. */
    public static function assertReadQuery(string $sql): void {
        if (!self::enabled()) return;
        if (!preg_match('/\A\s*SELECT\b/i', $sql) || str_contains($sql, ';')
            || preg_match('/\b(?:FOR\s+UPDATE|LOCK\s+IN\s+SHARE|INTO\s+(?:OUTFILE|DUMPFILE)|SLEEP\s*\(|BENCHMARK\s*\(|GET_LOCK\s*\(|RELEASE_LOCK\s*\(|LOAD_FILE\s*\()/i', $sql)) {
            throw new LogicException('Изменения базы в демонстрационном режиме отключены.');
        }
    }

    /** Статический каталог также используется генератором из командной строки и не содержит реальных аккаунтов. */
    public static function catalog(): array {
        $roles = ['company_admin'=>'Администратор компании', 'initiator'=>'Инициатор', 'approver'=>'Согласующий',
            'guard'=>'Охранник', 'senior_guard'=>'Старший охраны'];
        $items = [['key'=>'global', 'label'=>'Глобальный администратор', 'email'=>'global@demo.invalid',
             'role'=>'global_admin', 'company'=>'Все демонстрационные компании', 'company_key'=>null]];
        foreach (['alpha'=>'ДЕМО · Альфа', 'beta'=>'ДЕМО · Бета'] as $companyKey=>$company) {
            foreach ($roles as $role=>$label) $items[] = ['key'=>$companyKey.'-'.$role, 'label'=>$label,
                'email'=>str_replace('_', '-', $role).'@'.$companyKey.'.demo.invalid', 
                'role'=>$role, 'company'=>$company, 'company_key'=>$companyKey];
        }
        return $items;
    }

    public static function accounts(): array {
        if (!self::enabled()) return [];
        self::ensureReady();
        $accounts = self::catalog();
        $password = self::password();
        foreach ($accounts as &$account) $account['password'] = $password;
        unset($account);
        return $accounts;
    }

    /** Общие демонстрационные аккаунты не блокируются целиком. Лимит привязан к реальному TCP-источнику. */
    public static function reserveLoginAttempt(): int {
        self::ensureReady();
        return self::reserveBudget('login', 30, 600, 60);
    }

    public static function reserveTelemetryAttempt(): int { return self::reserveBudget('telemetry', 15, 120, 60); }

    /** Общий администратор демо видит примеры, а не служебные данные посетителей. */
    public static function errorSamples(array $filters = []): array {
        $items = [];
        foreach ([['php','DEMO_VALIDATION','DEMO: пример сообщения о некорректной дате.'],
            ['javascript','RESOURCE_ERROR','DEMO: пример недоступного изображения.']] as $i=>$sample) {
            $items[] = ['id'=>'DEMO-ERROR-'.($i+1), 'created_at'=>date('Y-m-d').' 09:00:00', 'source'=>$sample[0],
                'type'=>$sample[1], 'message'=>$sample[2], 'file'=>'DEMO/example.'.($i ? 'js' : 'php'), 'line'=>1,
                'column'=>0, 'details'=>'Синтетическая запись для знакомства с журналом. Это не текущая ошибка.',
                'url'=>'/demo/example', 'method'=>'GET', 'user_id'=>0, 'user_email'=>'demo@demo.invalid',
                'ip'=>'192.0.2.1', 'user_agent'=>'DEMO browser'];
        }
        return array_values(array_filter($items, static function(array $row) use($filters): bool {
            foreach (['source','type'] as $key) if (($filters[$key] ?? '') !== '' && $filters[$key] !== $row[$key]) return false;
            $date = substr($row['created_at'], 0, 10);
            if (($filters['date_from'] ?? '') !== '' && $date < $filters['date_from']) return false;
            if (($filters['date_to'] ?? '') !== '' && $date > $filters['date_to']) return false;
            $q = mb_strtolower(trim((string)($filters['q'] ?? '')), 'UTF-8');
            return $q === '' || str_contains(mb_strtolower(implode(' ', $row), 'UTF-8'), $q);
        }));
    }

    private static function reserveBudget(string $purpose, int $sourceLimit, int $globalLimit, int $window): int {
        $directory = rtrim(PRIVATE_STORAGE_DIR, '/\\') . '/demo-operational';
        if (!is_dir($directory) && !@mkdir($directory, 0700, true) && !is_dir($directory)) return $window;
        @chmod($directory, 0700);
        $path = $directory . '/' . $purpose . '-budget.json';
        $handle = @fopen($path, 'c+');
        if (!$handle) return $window;
        @chmod($path, 0600);
        try {
            if (!flock($handle, LOCK_EX)) return $window;
            $bytes = stream_get_contents($handle, 1024 * 1024 + 1);
            $state = strlen($bytes) <= 1024 * 1024 ? json_decode($bytes, true) : null;
            $now = time();
            if (!is_array($state)) $state = [];
            $start = (int)($state['started'] ?? 0);
            if ($start > $now || $start <= $now - $window) $state = ['started'=>$now, 'total'=>0, 'sources'=>[]];
            $state['sources'] = is_array($state['sources'] ?? null) ? $state['sources'] : [];
            $source = hash('sha256', (string)($_SERVER['REMOTE_ADDR'] ?? 'unknown'));
            if ((int)($state['total'] ?? 0) >= $globalLimit || (int)($state['sources'][$source] ?? 0) >= $sourceLimit
                || (!isset($state['sources'][$source]) && count($state['sources']) >= $globalLimit)) return max(1, (int)$state['started'] + $window - $now);
            $state['total'] = (int)($state['total'] ?? 0) + 1;
            $state['sources'][$source] = (int)($state['sources'][$source] ?? 0) + 1;
            $json = json_encode($state, JSON_THROW_ON_ERROR);
            rewind($handle);
            if (!ftruncate($handle, 0) || fwrite($handle, $json) !== strlen($json) || !fflush($handle)) return $window;
            return 0;
        } finally { flock($handle, LOCK_UN); fclose($handle); }
    }
}

function is_demo_mode(): bool { return Demo::enabled(); }
function demo_accounts(): array { return Demo::accounts(); }
