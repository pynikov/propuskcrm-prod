<?php
// Точка входа должна разбираться и старым PHP; основной код загружается после проверки версии 8.3.
ini_set('display_errors','0');
header('Content-Type: text/html; charset=UTF-8');
header('Cache-Control: no-store, private');
header('Referrer-Policy: no-referrer');
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header("Content-Security-Policy: frame-ancestors 'none'; form-action 'self'; base-uri 'none'");
function propusk_install_fallback_footer(){
    return '<footer style="margin-top:2rem;border-top:1px solid #ddd;padding:1rem"><a href="https://wdsr.ru/">Создание сайтов WDSR.RU</a><p>© 2026 Общество с ограниченной ответственностью «Веб Девелопмент Систем Рус»</p><p>ИНН 5043091883 · КПП 504301001 · ОГРН 1255000092995</p></footer>';
}
$blocked=array();
if(PHP_VERSION_ID<80300)$blocked[]='PHP '.PHP_VERSION.': выберите PHP 8.3 или новее в панели хостинга.';
foreach(array('openssl_verify'=>'OpenSSL','random_bytes'=>'random_bytes','session_start'=>'session','session_regenerate_id'=>'session','json_decode'=>'JSON','json_encode'=>'JSON','hash'=>'hash','hash_equals'=>'hash','ob_start'=>'буферизация вывода','ob_get_clean'=>'буферизация вывода','ob_get_level'=>'буферизация вывода','ob_end_clean'=>'буферизация вывода') as $function=>$setting){
    if(!function_exists($function))$blocked[]='Недоступно '.$function.': включите '.$setting.' и разрешите функцию в разделе PHP / Расширения панели хостинга.';
}
if(!class_exists('DOMDocument'))$blocked[]='Недоступен DOMDocument: включите расширение DOM (XML) в разделе PHP / Расширения.';
if($blocked){
    http_response_code(503);
    echo '<!doctype html><html lang="ru"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Требования установщика</title><body style="font-family:system-ui;max-width:860px;margin:3rem auto;padding:1rem"><h1>Установка недоступна: исправьте требования PHP</h1><ul>';
    foreach($blocked as $message)echo '<li>'.htmlspecialchars($message,ENT_QUOTES,'UTF-8').'</li>';
    echo '</ul><p>После изменения настроек обновите страницу. Конфигурация, хранилище и база данных не создавались.</p>'.propusk_install_fallback_footer().'</body></html>';
    exit;
}
try{
    require_once __DIR__.'/core/Attribution.php';
    Attribution::bootstrap();
    require_once __DIR__.'/core/Installer.php';
    $view=(new PropuskInstaller(__DIR__))->handle();
    require __DIR__.'/views/install/wizard.php';
}catch(Throwable $error){
    http_response_code(503);
    echo '<!doctype html><html lang="ru"><meta charset="utf-8"><title>Установка приостановлена</title><h1>Не удалось открыть установщик</h1><p>Проверьте PHP 8.3, OpenSSL, DOM и целостность файлов сборки. Пароли и данные не выведены; рабочая база не изменена.</p>';
    if(class_exists('Attribution',false)){try{echo Attribution::render();}catch(Throwable $ignored){echo propusk_install_fallback_footer();}}else{echo propusk_install_fallback_footer();}
    echo '</html>';
}
