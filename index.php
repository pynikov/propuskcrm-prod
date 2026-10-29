<?php
// Свежая загруженная копия открывает установщик без SSH и настройки переменных пула.
if (PHP_SAPI !== 'cli'
    && in_array($_SERVER['REQUEST_METHOD'] ?? 'GET', ['GET', 'HEAD'], true)
    && !getenv('PROPUSK_ENV_FILE') && !getenv('PROPUSK_DB_NAME')
    && !is_file(__DIR__ . '/config/installed.php') && is_file(__DIR__ . '/install.php')) {
    header('Cache-Control: no-store');
    header('Location: /install.php', true, 302);
    exit;
}
try {
    if (!is_file(__DIR__ . '/core/Attribution.php')) throw new RuntimeException('Missing attribution component');
    require_once __DIR__ . '/core/Attribution.php';
    Attribution::bootstrap();
} catch (Throwable $error) {
    if (class_exists('Attribution', false)) echo Attribution::failurePage();
    else {
        http_response_code(503);
        header('Content-Type: text/plain; charset=UTF-8');
        header('Cache-Control: no-store');
        echo 'Нарушена целостность сборки PropuskCRM. Восстановите защищённые файлы. Создание сайтов WDSR.RU.';
    }
    exit;
}
try {
    require_once __DIR__ . '/config/config.php';
} catch (Throwable $error) {
    http_response_code(503);
    header('Content-Type: text/html; charset=UTF-8');
    header('Cache-Control: no-store');
    error_log('PropuskCRM configuration is incomplete; consult the installation guide');
    echo '<!doctype html><html lang="ru"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Приложение не настроено — PropuskCRM</title><body style="font-family:system-ui;max-width:760px;margin:10vh auto;padding:24px"><h1>Приложение не настроено</h1><p>Администратору необходимо проверить защищённый конфигурационный файл. <a href="/INSTALL.html">Инструкция установки и восстановления</a>. Секреты конфигурации не выводятся.</p>' . attribution_html('footer') . '</body></html>';
    exit;
}
require_once __DIR__ . '/core/error_handler.php';
require_once __DIR__ . '/core/DB.php';
require_once __DIR__ . '/core/Auth.php';
require_once __DIR__ . '/core/helpers.php';
require_once __DIR__ . '/core/Branding.php';
require_once __DIR__ . '/core/Demo.php';

header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('Referrer-Policy: strict-origin-when-cross-origin');
header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
if((!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS']!=='off')
    || ($_SERVER['HTTP_X_FORWARDED_PROTO']??'')==='https'){
    header('Strict-Transport-Security: max-age=31536000; includeSubDomains');
}

Auth::start();

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$uri = rtrim($uri, '/') ?: '/';
$method = $_SERVER['REQUEST_METHOD'];
Demo::enforce($method, $uri);

// Роутер
$routes = [
    'GET'  => [
        '/'                 => ['auth', 'dashboard'],
        '/login'            => ['auth', 'login_form'],
        '/403'              => ['auth', 'forbidden'],
        '/dashboard'        => ['auth', 'dashboard'],

        '/requests'         => ['requests', 'index'],
        '/requests/create'  => ['requests', 'create_form'],
        '/requests/edit'    => ['requests', 'edit_form'],
        '/requests/view'    => ['requests', 'view'],
        '/requests/copy'    => ['requests', 'copy'],

        '/approvals'        => ['approvals', 'index'],
        '/approvals/view'   => ['approvals', 'view'],

        '/passes'           => ['passes', 'index'],
        '/passes/view'      => ['passes', 'view'],

        '/kpp'              => ['kpp', 'index'],
        '/kpp/view'         => ['kpp', 'view'],

        '/journals/requests'  => ['journals', 'requests'],
        '/journals/visits'    => ['journals', 'visits'],
        '/journals/transport' => ['journals', 'transport'],
        '/journals/audit'     => ['journals', 'audit'],
        '/journals/errors'    => ['errors', 'index'],

        '/notifications'    => ['notifications', 'index'],
        '/files/download'   => ['files', 'download'],

        '/admin/users'        => ['admin', 'users'],
        '/admin/users/create' => ['admin', 'user_create_form'],
        '/admin/users/edit'   => ['admin', 'user_edit_form'],
        '/admin/roles'        => ['admin', 'roles'],
        '/admin/branches'     => ['admin', 'branches'],
        '/admin/checkpoints'  => ['admin', 'checkpoints'],
        '/admin/buildings'    => ['admin', 'buildings'],
        '/admin/purposes'     => ['admin', 'purposes'],
        '/admin/companies'    => ['admin', 'companies'],
    ],
    'POST' => [
        '/login'                => ['auth', 'login'],
        '/logout'               => ['auth', 'logout'],
        '/requests/create'      => ['requests', 'create'],
        '/requests/edit'        => ['requests', 'edit'],
        '/requests/submit'      => ['requests', 'submit'],
        '/requests/cancel'      => ['requests', 'cancel'],
        '/requests/recall'      => ['requests', 'recall'],
        '/requests/delete'      => ['requests', 'delete'],
        '/approvals/approve'    => ['approvals', 'approve'],
        '/approvals/reject'     => ['approvals', 'reject'],
        '/approvals/revise'     => ['approvals', 'revise'],
        '/passes/revoke'        => ['passes', 'revoke'],
        '/kpp/event'            => ['kpp', 'event'],
        '/kpp/group-event'      => ['kpp', 'group_event'],
        '/admin/users/save'     => ['admin', 'user_save'],
        '/admin/users/toggle'   => ['admin', 'user_toggle'],
        '/admin/branches/save'  => ['admin', 'branch_save'],
        '/admin/checkpoints/save' => ['admin', 'checkpoint_save'],
        '/admin/buildings/save' => ['admin', 'building_save'],
        '/admin/rooms/save'     => ['admin', 'room_save'],
        '/admin/purposes/save'  => ['admin', 'purpose_save'],
        '/admin/companies/save' => ['admin', 'company_save'],
        '/notifications/read'   => ['notifications', 'mark_read'],
        '/files/upload'          => ['files', 'upload'],
        '/files/delete'          => ['files', 'delete'],
        '/errors/client'         => ['errors', 'client'],
        '/journals/errors/clear' => ['errors', 'clear'],
    ],
];

$handler = $routes[$method === 'HEAD' ? 'GET' : $method][$uri] ?? null;

if (!$handler) {
    http_response_code(404);
    include __DIR__ . '/views/errors/404.php';
    exit;
}

[$module, $action] = $handler;
$controllerFile = __DIR__ . "/modules/{$module}/{$module}Controller.php";

if (!file_exists($controllerFile)) {
    http_response_code(500);
    exit('Ошибка конфигурации приложения');
}

require_once $controllerFile;
$class = ucfirst($module) . 'Controller';
(new $class())->$action();
