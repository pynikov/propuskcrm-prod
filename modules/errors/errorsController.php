<?php
class ErrorsController {
    private function requireGlobalAdmin(): void {
        Auth::require();
        if (!Auth::isGlobalAdmin()) forbidden();
    }

    private function ensureHandler(): void {
        if (!function_exists('eh_write')) require_once __DIR__ . '/../../core/error_handler.php';
    }

    public function index(): void {
        $this->requireGlobalAdmin();
        $demo = class_exists('Demo', false) && Demo::enabled();
        if (!$demo) $this->ensureHandler();
        $filters = [
            'date_from' => query_text('date_from', date('Y-m-d', strtotime('-30 days')), 10),
            'date_to' => query_text('date_to', date('Y-m-d'), 10),
            'source' => query_text('source'),
            'type' => query_text('type'),
            'q' => query_text('q'),
        ];
        if(!business_valid_date($filters['date_from']) || !business_valid_date($filters['date_to']) || $filters['date_from']>$filters['date_to']){
            http_response_code(400);exit('Проверьте даты журнала ошибок');
        }
        if($demo){
            $all=Demo::errorSamples();$filtered=Demo::errorSamples($filters);
            $types=array_values(array_unique(array_filter(array_column($all,'type'))));sort($types);
            $total=count($filtered);
            $stats=['total'=>count($all),'php'=>count(array_filter($all,fn($r)=>($r['source']??'')==='php')),
                'javascript'=>count(array_filter($all,fn($r)=>($r['source']??'')==='javascript')),
                'today'=>count(array_filter($all,fn($r)=>substr((string)($r['created_at']??''),0,10)===date('Y-m-d')))];
        }else{
            $summary=eh_overview($filters);$total=$summary['total'];$stats=$summary['stats'];$types=$summary['types'];
        }
        ['perPage'=>$perPage,'page'=>$page,'offset'=>$offset]=table_page('jerrors',$total);
        $items=$demo?array_slice($filtered,$offset,$perPage):eh_page($filters,$offset,$perPage,$total);
        $pageTitle = 'Журнал ошибок';
        include __DIR__ . '/../../views/errors/journal.php';
    }

    public function client(): void {
        $demo = class_exists('Demo', false) && Demo::enabled();
        if (!$demo) $this->ensureHandler();
        csrf_check();
        if ((int)($_SERVER['CONTENT_LENGTH'] ?? 0)>65536) {http_response_code(413);exit;}
        foreach (['type','message','file','line','column','stack','page_url'] as $field) {
            if (isset($_POST[$field]) && !is_string($_POST[$field])) {http_response_code(400);exit;}
        }
        $bytes=0;
        foreach ($_POST as $value) if (is_string($value)) $bytes+=strlen($value);
        if ($bytes>65536) {http_response_code(413);exit;}
        if ($demo ? Demo::reserveTelemetryAttempt() > 0 : !eh_client_rate_limit((string)($_SERVER['REMOTE_ADDR'] ?? 'unknown'))) {
            http_response_code(429);
            header('Retry-After: 60');
            exit;
        }

        // Общий администратор публичного демо не должен читать IP-адреса, браузеры и сообщения ошибок посетителей.
        if ($demo) { http_response_code(204); exit; }

        $allowed = ['JS_ERROR', 'CONSOLE_ERROR', 'UNHANDLED_REJECTION', 'RESOURCE_ERROR'];
        $type = in_array($_POST['type'] ?? '', $allowed, true) ? $_POST['type'] : 'JS_ERROR';
        $message = trim((string)($_POST['message'] ?? ''));
        if ($message === '') {
            http_response_code(204);
            exit;
        }
        eh_write(
            $type,
            $message,
            trim((string)($_POST['file'] ?? '')),
            (int)($_POST['line'] ?? 0),
            [
                'source' => 'javascript',
                'column' => (int)($_POST['column'] ?? 0),
                'details' => trim((string)($_POST['stack'] ?? '')),
                'url' => trim((string)($_POST['page_url'] ?? ($_SERVER['HTTP_REFERER'] ?? ''))),
            ]
        );
        http_response_code(204);
    }

    public function clear(): void {
        $this->requireGlobalAdmin();
        csrf_check();
        $this->ensureHandler();
        $count = eh_clear();
        Auth::audit('errors.clear', 'system_error', 0, 'Удалено записей: ' . $count);
        flash('success', 'Журнал ошибок очищен. Удалено записей: ' . $count);
        redirect('/journals/errors');
    }
}
