<?php
function h(mixed $v): string { return htmlspecialchars(is_scalar($v) ? (string)$v : '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }

function redirect(string $path): void {
    header('Location: ' . APP_URL . $path);
    exit;
}

function forbidden(): never {
    http_response_code(403);
    include __DIR__ . '/../views/errors/403.php';
    exit;
}

function js_arg(mixed $value): string {
    return htmlspecialchars(
        json_encode(
            $value,
            JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
        ),
        ENT_QUOTES,
        'UTF-8'
    );
}

function csrf_token(): string {
    if (!is_string($_SESSION['csrf_token'] ?? null) || strlen($_SESSION['csrf_token'])!==64) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_check(): void {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $token = $_POST['_csrf'] ?? null;
        $expected = $_SESSION['csrf_token'] ?? null;
        if (!is_string($expected) || strlen($expected)!==64 || !is_string($token)
            || strlen($token)!==64 || !hash_equals($expected,$token)) {
            http_response_code(403);
            exit('Сессия формы истекла. Обновите страницу и повторите действие.');
        }
    }
}

function csrf_field(): string {
    return '<input type="hidden" name="_csrf" value="' . h(csrf_token()) . '">';
}

/** Кавычки защищают разделители CSV; формулам электронных таблиц нужен отдельный текстовый префикс. */
function security_csv_cell(mixed $value): string|int|float {
    if (is_int($value) || is_float($value)) return $value;
    $text=(string)($value ?? '');
    if (preg_match('/^[\p{Z}\s\x00-\x1F]*[=+\-@]/u',$text)===1
        || preg_match('/^[\t\r\n]/',$text)===1) return "'".$text;
    return $text;
}

function flash(string $key, string $message = ''): ?string {
    if ($message) {
        $_SESSION['flash'][$key] = $message;
        return null;
    }
    $msg = $_SESSION['flash'][$key] ?? null;
    unset($_SESSION['flash'][$key]);
    return $msg;
}

function status_label(string $status): string {
    $map = [
        'draft'     => ['Черновик',          'secondary'],
        'pending'   => ['На согласовании',   'warning'],
        'revision'  => ['На доработке',      'info'],
        'rejected'  => ['Отклонена',         'danger'],
        'approved'  => ['Согласована',       'success'],
        'cancelled' => ['Отменена',          'dark'],
        'archived'  => ['Архивная',          'light'],
        'active'    => ['Активен',           'success'],
        'expired'   => ['Истёк',             'secondary'],
        'revoked'   => ['Аннулирован',       'danger'],
        'used'      => ['Использован',       'info'],
    ];
    [$label, $color] = $map[$status] ?? [$status, 'secondary'];
    return "<span class=\"badge bg-{$color}\">{$label}</span>";
}

function status_label_plain(string $status): string {
    $map = ['draft'=>'Черновик','pending'=>'На согласовании','revision'=>'На доработке','rejected'=>'Отклонена','approved'=>'Согласована','cancelled'=>'Отменена','archived'=>'Архивная','active'=>'Активен','expired'=>'Истёк','revoked'=>'Аннулирован','used'=>'Использован'];
    return $map[$status] ?? $status;
}
function pass_type_label(string $type): string {
    return match($type) {
        'single' => 'Разовый', 'multi' => 'Многоразовый', default => $type
    };
}

function access_type_label(string $type): string {
    return match($type) {
        'pedestrian' => '<i class="bi bi-person-walking"></i> Пешеходный',
        'vehicle'    => '<i class="bi bi-truck"></i> Транспортный',
        'combined'   => '<i class="bi bi-person-walking"></i>+<i class="bi bi-truck"></i> Комбинированный',
        default      => $type,
    };
}

function event_type_label(string $type): string {
    return match($type) {
        'visitor_entry'     => '<span class="text-success">Вход</span>',
        'visitor_exit'      => '<span class="text-danger">Выход</span>',
        'vehicle_entry'     => '<span class="text-success">Въезд</span>',
        'vehicle_exit'      => '<span class="text-danger">Выезд</span>',
        'manual_correction' => '<span class="text-warning">Корректировка</span>',
        default             => $type,
    };
}

function format_date(?string $d): string {
    return $d ? date('d.m.Y', strtotime($d)) : '—';
}

function format_datetime(?string $d): string {
    return $d ? date('d.m.Y H:i', strtotime($d)) : '—';
}

function visitor_type_label(string $type): string {
    return match($type) {
        'org_rep'    => 'Представитель орг.',
        'individual' => 'Физическое лицо',
        'ip'         => 'ИП',
        'driver'     => 'Водитель',
        'courier'    => 'Курьер',
        'contractor' => 'Подрядчик',
        default      => 'Иной',
    };
}

function visitor_document_label(array $visitor): string {
    $type = trim((string)($visitor['document_type'] ?? 'Документ'));
    if ($type === 'Иное' && trim((string)($visitor['document_name'] ?? '')) !== '') {
        return $visitor['document_name'];
    }
    return $type ?: 'Документ';
}

function visitor_document_number(array $visitor): string {
    return trim((string)($visitor['passport_series'] ?? '') . ' ' . (string)($visitor['passport_number'] ?? ''));
}

/** Принимаем ограниченный скалярный параметр. Некорректные массивы не попадают в SQL и HTML. */
function query_text(string $name, string $default = '', int $limit = 1000): string {
    $value = $_GET[$name] ?? $default;
    if (!is_string($value)) return $default;
    return mb_substr(str_replace("\0", '', mb_scrub(trim($value), 'UTF-8')), 0, $limit, 'UTF-8');
}

function query_id(string $name, int $default = 0): int {
    $value = $_GET[$name] ?? null;
    if (!is_string($value) && !is_int($value)) return $default;
    $result = filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);
    return $result === false ? $default : $result;
}

function post_id(string $name, int $default = 0): int {
    $value = $_POST[$name] ?? null;
    if (!is_string($value) && !is_int($value)) return $default;
    $result = filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);
    return $result === false ? $default : $result;
}

/** В ссылки переносятся только простые параметры; каждый отображаемый URL экранируется. */
function table_query_params(): array {
    $params = [];
    foreach ($_GET as $key => $value) {
        if (!is_string($key) || !preg_match('/\A[a-zA-Z0-9_]+\z/D', $key) || !is_string($value)) continue;
        $params[$key] = mb_substr(str_replace("\0", '', mb_scrub($value, 'UTF-8')), 0, 1000, 'UTF-8');
    }
    return $params;
}

function table_url(string $baseUrl, array $changes = []): string {
    if (!str_starts_with($baseUrl, '/') || str_starts_with($baseUrl, '//') || str_contains($baseUrl, '?') || str_contains($baseUrl, '#')) throw new LogicException('Invalid internal table URL');
    $params = table_query_params();
    foreach ($changes as $name => $value) {
        if ($value === null) unset($params[$name]);
        else $params[$name] = $value;
    }
    unset($params['export']);
    return $baseUrl . ($params ? '?' . http_build_query($params, '', '&', PHP_QUERY_RFC3986) : '');
}

/** Размер страницы повторно проверяется при чтении сессии отдельно для каждой таблицы. */
function get_per_page(string $key = 'default', int $default = 25, string $parameter = 'per_page'): int {
    $allowed = [10, 25, 50, 100];
    if (!in_array($default, $allowed, true)) $default = 25;
    if (!is_array($_SESSION['per_page'] ?? null)) $_SESSION['per_page'] = [];
    $current = $_SESSION['per_page'][$key] ?? $default;
    if (!is_int($current) || !in_array($current, $allowed, true)) $current = $default;
    $value = $_GET[$parameter] ?? null;
    if ((is_string($value) || is_int($value)) && in_array((string)$value, ['10', '25', '50', '100'], true)) $current = (int)$value;
    $_SESSION['per_page'][$key] = $current;
    return $current;
}

/** Ограничиваем номер до умножения для OFFSET; смена фильтра или размера начинает список с первой страницы. */
function table_page(string $key, int $total, int $default = 25, string $pageParameter = 'page', string $sizeParameter = 'per_page'): array {
    $oldSize = is_array($_SESSION['per_page'] ?? null) ? ($_SESSION['per_page'][$key] ?? null) : null;
    $perPage = get_per_page($key, $default, $sizeParameter);
    if (!is_array($_SESSION['table_filters'] ?? null)) $_SESSION['table_filters'] = [];
    $filters = table_query_params();
    foreach (array_keys($filters) as $name) if (preg_match('/(?:^|_)(?:page|per_page)\z/', $name) || $name === 'export') unset($filters[$name]);
    ksort($filters);
    $signature = hash('sha256', http_build_query($filters, '', '&', PHP_QUERY_RFC3986));
    $oldSignature = $_SESSION['table_filters'][$key] ?? null;
    $_SESSION['table_filters'][$key] = $signature;
    $raw = $_GET[$pageParameter] ?? '1';
    $raw = is_string($raw) || is_int($raw) ? (string)$raw : '1';
    if (!preg_match('/\A[0-9]+\z/D', $raw)) $raw = '1';
    $raw = ltrim($raw, '0') ?: '1';
    $page = strlen($raw) > strlen((string)PHP_INT_MAX) || (strlen($raw) === strlen((string)PHP_INT_MAX) && strcmp($raw, (string)PHP_INT_MAX) > 0) ? PHP_INT_MAX : max(1, (int)$raw);
    if ((is_string($oldSignature) && !hash_equals($oldSignature, $signature)) || (is_int($oldSize) && $oldSize !== $perPage)) $page = 1;
    $total = max(0, $total);
    $pages = max(1, intdiv($total, $perPage) + (int)($total % $perPage !== 0));
    $page = min($page, $pages);
    $path = parse_url((string)($_SERVER['REQUEST_URI'] ?? ''), PHP_URL_PATH);
    if (is_string($path) && str_starts_with($path, '/') && !str_starts_with($path, '//') && !preg_match('/[\x00-\x20\x7f]/', $path)) {
        if (!is_array($_SESSION['table_locations'] ?? null)) $_SESSION['table_locations'] = [];
        $_SESSION['table_locations'][$key] = table_url($path, [$pageParameter=>$page, $sizeParameter=>$perPage]);
    }
    return ['perPage' => $perPage, 'page' => $page, 'offset' => ($page - 1) * $perPage];
}

/** Возврат из карточки или после POST ведёт к последнему списку, а не на внешний адрес из запроса. */
function table_return(string $key, string $baseUrl): string {
    $locations = $_SESSION['table_locations'] ?? null;
    $value = is_array($locations) ? ($locations[$key] ?? null) : null;
    if (!is_string($value) || !str_starts_with($value, '/') || str_starts_with($value, '//') || preg_match('/[\x00-\x20\x7f]/', $value)) return $baseUrl;
    $parts = parse_url($value);
    if (!is_array($parts) || ($parts['path'] ?? '') !== $baseUrl || isset($parts['scheme']) || isset($parts['host']) || isset($parts['fragment'])) return $baseUrl;
    return $value;
}

/** Обычный список выбора работает в существующей форме фильтров без вложенных форм. */
function per_page_selector(string $key, string $baseUrl, string $pageParameter = 'page', string $sizeParameter = 'per_page'): string {
    $current = get_per_page($key, 25, $sizeParameter);
    $id = 'table-size-' . preg_replace('/[^a-zA-Z0-9_-]/', '-', $key);
    $out = '<div class="d-flex align-items-center flex-wrap gap-2 table-page-size"><label class="text-muted small mb-0" for="' . h($id) . '">Записей на странице:</label>';
    $out .= '<select class="form-select form-select-sm w-auto" id="' . h($id) . '" aria-label="Записей на странице" onchange="window.location.assign(this.value)">';
    foreach ([10, 25, 50, 100] as $number) {
        $url = table_url($baseUrl, [$sizeParameter => $number, $pageParameter => 1]);
        $out .= '<option value="' . h($url) . '"' . ($number === $current ? ' selected' : '') . '>' . $number . '</option>';
    }
    $out .= '</select><noscript><span class="small">';
    foreach ([10, 25, 50, 100] as $number) $out .= '<a class="me-2" href="' . h(table_url($baseUrl, [$sizeParameter => $number, $pageParameter => 1])) . '">' . $number . '</a>';
    return $out . '</span></noscript></div>';
}

/** Окно номеров страниц имеет постоянный размер; итог выводится и для пустого списка, и для одной страницы. */
function pagination(int $total, int $page, int $perPage, string $baseUrl, string $pageParameter = 'page'): string {
    $total = max(0, $total);$perPage = in_array($perPage,[10,25,50,100],true) ? $perPage : 25;
    $pages = max(1, intdiv($total, $perPage) + (int)($total % $perPage !== 0));
    $page = max(1, min($page, $pages));
    $first = $total ? ($page - 1) * $perPage + 1 : 0;
    $last = $total ? min($total, $first + $perPage - 1) : 0;
    $html = '<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3 table-pagination" data-table-pagination="true" data-page="' . $page . '" data-page-size="' . $perPage . '" data-total="' . $total . '"><span class="text-muted small">Записи ' . $first . '–' . $last . ' из ' . $total . '</span><nav aria-label="Страницы списка"><ul class="pagination pagination-sm mb-0 flex-wrap gap-1">';
    $link = static function(int $number, string $label, string $aria) use ($baseUrl, $pageParameter): string {return '<li class="page-item"><a class="page-link" aria-label="' . h($aria) . '" href="' . h(table_url($baseUrl, [$pageParameter => $number])) . '">' . h($label) . '</a></li>';};
    if ($page > 1) $html .= $link($page - 1, '‹', 'Предыдущая страница');
    $numbers = [1, $pages];
    for ($number = max(1, $page - 2); $number <= min($pages, $page + 2); $number++) $numbers[] = $number;
    $numbers = array_values(array_unique($numbers));sort($numbers);$previous = 0;
    foreach ($numbers as $number) {
        if ($previous && $number > $previous + 1) $html .= '<li class="page-item disabled"><span class="page-link">…</span></li>';
        $html .= $number === $page ? '<li class="page-item active"><span class="page-link" aria-current="page">' . $number . '</span></li>' : $link($number, (string)$number, 'Страница ' . $number);
        $previous = $number;
    }
    if ($page < $pages) $html .= $link($page + 1, '›', 'Следующая страница');
    return $html . '</ul></nav></div>';
}

function notifications_count(): int {
    if (!Auth::check()) return 0;
    $r = DB::fetch("SELECT COUNT(*) as cnt FROM notifications WHERE user_id=? AND is_read=0", [Auth::id()]);
    return (int)($r['cnt'] ?? 0);
}

function generate_number(string $prefix, int $requestId): string {
    $year = date('Y');
    $num = str_pad($requestId, 6, '0', STR_PAD_LEFT);
    return "{$prefix}-{$year}-{$num}";
}

function sync_expired_passes(?int $companyId = null): void {
    if (class_exists('Demo', false) && Demo::enabled()) return;
    if ($companyId) {
        DB::execute(
            "UPDATE passes SET status='expired',updated_at=NOW()
             WHERE company_id=? AND status='active' AND date_to<CURDATE()",
            [$companyId]
        );
        return;
    }
    if (PHP_SAPI === 'cli' || Auth::isGlobalAdmin()) {
        DB::execute(
            "UPDATE passes SET status='expired',updated_at=NOW()
             WHERE status='active' AND date_to<CURDATE()"
        );
    }
}

function accessible_checkpoint_ids(): array {
    $cid = Auth::companyId();
    if (!$cid) return [];
    if (Auth::isCompanyAdmin()) {
        return array_map(
            'intval',
            array_column(
                DB::fetchAll(
                    "SELECT id FROM checkpoints WHERE company_id=? AND is_active=1",
                    [$cid]
                ),
                'id'
            )
        );
    }
    return array_map(
        'intval',
        array_column(
            DB::fetchAll(
                "SELECT cp.id
                 FROM checkpoints cp
                 JOIN user_checkpoint_access uca ON uca.checkpoint_id=cp.id
                 WHERE uca.user_id=? AND cp.company_id=? AND cp.is_active=1",
                [Auth::id(), $cid]
            ),
            'id'
        )
    );
}

// Строгая проверка календаря и времени общая для согласования заявки и входа на КПП.
function business_valid_date(mixed $value): bool {
    if (!is_string($value) || !preg_match('/^\d{4}-\d{2}-\d{2}$/D', $value)) return false;
    $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);
    return $date !== false && $date->format('Y-m-d') === $value && $value >= '1900-01-01';
}

function business_valid_time(mixed $value): bool {
    return is_string($value) && (bool)preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d(?::[0-5]\d)?$/D', $value);
}

function business_period_error(array $record, bool $current = false): ?string {
    $from = $record['date_from'] ?? '';
    $to = ($record['date_to'] ?? '') ?: $from;
    if (!business_valid_date($from) || !business_valid_date($to) || $to < $from) {
        return 'Укажите существующие даты и корректный период действия пропуска';
    }
    if ($current && $to < date('Y-m-d')) return 'Нельзя отправить или согласовать заявку на прошедшую дату';
    $start = $record['time_from'] ?? '';
    $end = $record['time_to'] ?? '';
    if (($start !== '' && $start !== null && !business_valid_time($start))
        || ($end !== '' && $end !== null && !business_valid_time($end))) {
        return 'Укажите корректное время в формате ЧЧ:ММ';
    }
    $startClock=$start && strlen($start)===5?$start.':00':$start;
    $endClock=$end && strlen($end)===5?$end.':00':$end;
    if ($startClock && $endClock && $endClock <= $startClock) {
        return 'Время окончания должно быть позже времени начала';
    }
    if ($current && $to === date('Y-m-d') && $endClock && $endClock < date('H:i:s')) {
        return 'Период действия пропуска уже закончился';
    }
    return null;
}

function business_entry_allowed(array $pass): bool {
    if (($pass['status'] ?? '') !== 'active' || business_period_error($pass) !== null) return false;
    $today = date('Y-m-d');
    if ($today < $pass['date_from'] || $today > $pass['date_to']) return false;
    $now = date('H:i:s');
    foreach (['time_from', 'time_to'] as $field) {
        if (!empty($pass[$field]) && strlen($pass[$field]) === 5) $pass[$field] .= ':00';
    }
    return (empty($pass['time_from']) || $now >= $pass['time_from'])
        && (empty($pass['time_to']) || $now <= $pass['time_to']);
}

function request_form_rows(array $input, string $group): array {
    $rows = [];
    foreach (($input[$group] ?? []) as $field => $values) {
        if (!is_array($values)) continue;
        foreach ($values as $index => $value) {
            if (is_scalar($value) || $value === null) $rows[$index][$field] = (string)$value;
        }
    }
    return array_values($rows);
}

/** Проверяем до SQL: VARCHAR ограничен символами, а MySQL TEXT — 65535 байтами. */
function business_text_error(mixed $value, string $label, ?int $maxCharacters=null): ?string {
    if(!is_scalar($value)&&$value!==null)return 'Некорректно заполнено поле «'.$label.'»';
    $text=(string)$value;
    if(!mb_check_encoding($text,'UTF-8')||str_contains($text,"\0"))return 'Проверьте текст в поле «'.$label.'»';
    if($maxCharacters!==null&&mb_strlen($text,'UTF-8')>$maxCharacters)return 'В поле «'.$label.'» допускается не более '.$maxCharacters.' символов';
    if(strlen($text)>65535)return 'Текст в поле «'.$label.'» слишком длинный. Сократите его';
    return null;
}

function request_form_remember(string $key, array $input): void {
    unset($input['_csrf']);
    // Некорректные байты запроса не должны ломать HTML формы с сообщением проверки.
    array_walk_recursive($input,static function(&$value){if(is_string($value))$value=str_replace("\0",'',mb_scrub($value,'UTF-8'));});
    $_SESSION['request_form_old'][$key] = $input;
}

function request_form_restore(string $key): ?array {
    $input = $_SESSION['request_form_old'][$key] ?? null;
    unset($_SESSION['request_form_old'][$key]);
    return is_array($input) ? $input : null;
}
