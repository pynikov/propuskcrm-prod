<?php
require_once __DIR__.'/env.php';
$propuskEnvironmentFile=getenv('PROPUSK_ENV_FILE')?:propusk_installed_env_file();
propusk_load_env($propuskEnvironmentFile);
define('APP_VERSION','1.4.1');
define('DEMO_MODE',in_array(strtolower(propusk_env('DEMO_MODE','0')),['1','true','yes'],true));
define('APP_NAME',propusk_env('APP_NAME','PropuskCRM'));
$url=rtrim(propusk_env('APP_URL'),'/');$parts=parse_url($url);
if(!filter_var($url,FILTER_VALIDATE_URL)||!$parts||!in_array($parts['scheme']??'',['https','http'],true)||empty($parts['host'])||isset($parts['user'])||isset($parts['pass'])||isset($parts['query'])||isset($parts['fragment'])||!empty($parts['path']))throw new RuntimeException('APP_URL must be an origin URL without credentials or subdirectory');
if($parts['scheme']==='http'&&!in_array($parts['host'],['localhost','127.0.0.1','[::1]','::1'],true)&&propusk_env('ALLOW_INSECURE_HTTP','0')!=='1')throw new RuntimeException('HTTPS is required outside loopback development');
define('APP_URL',$url);
define('DB_HOST',propusk_env('DB_HOST','localhost'));
if(!preg_match('/^[a-zA-Z0-9_.:\[\]-]+$/D',DB_HOST))throw new RuntimeException('Invalid database hostname');
define('DB_PORT',propusk_env_int('DB_PORT',3306,1,65535));
define('DB_NAME',propusk_env('DB_NAME'));
if(!preg_match('/^[a-zA-Z0-9_]{1,64}$/D',DB_NAME))throw new RuntimeException('Invalid database name');
define('DB_USER',propusk_env('DB_USER'));if(DB_USER==='')throw new RuntimeException('Database user is required');
define('DB_PASS',propusk_env('DB_PASS'));define('DB_CHARSET','utf8mb4');
define('PRIVATE_STORAGE_DIR',propusk_normalize_path(propusk_env('STORAGE_DIR',dirname(__DIR__,2).'/propuskcrm-private')));
define('PRIVATE_STORAGE_MODE',propusk_env('STORAGE_MODE','external'));
if(PRIVATE_STORAGE_MODE==='inside'){
    require_once dirname(__DIR__).'/core/Storage.php';
    if($propuskEnvironmentFile!==PRIVATE_STORAGE_DIR.'/environment.php')throw new RuntimeException('Protected storage requires its exact guarded environment file');
    PropuskStorage::assertInside(dirname(__DIR__),PRIVATE_STORAGE_DIR,propusk_env('STORAGE_GUARD'));
}elseif(PRIVATE_STORAGE_MODE!=='external'||propusk_path_inside(PRIVATE_STORAGE_DIR,dirname(__DIR__)))throw new RuntimeException('Private storage must be outside document root or use verified inside mode');
unset($propuskEnvironmentFile);
define('UPLOAD_DIR',PRIVATE_STORAGE_DIR.'/attachments/');
define('UPLOAD_MAX_SIZE',propusk_env_int('UPLOAD_MAX_BYTES',10485760,1024,10485760));
define('ATTACHMENT_STORAGE_QUOTA',propusk_env_int('STORAGE_QUOTA_BYTES',2147483648,10485760,1099511627776));
define('SESSION_LIFETIME',propusk_env_int('SESSION_LIFETIME',7200,600,86400));
define('TIMEZONE',propusk_env('TIMEZONE','Europe/Moscow'));
if(!in_array(TIMEZONE,DateTimeZone::listIdentifiers(DateTimeZone::ALL_WITH_BC),true))throw new RuntimeException('Invalid timezone');
date_default_timezone_set(TIMEZONE);
defined('ERROR_LOG_FILE')||define('ERROR_LOG_FILE',PRIVATE_STORAGE_DIR.'/logs/application_errors.jsonl');
if(PHP_SAPI!=='cli'){ini_set('session.save_path',PRIVATE_STORAGE_DIR.'/sessions');ini_set('display_errors','0');ini_set('log_errors','1');ini_set('error_log',PRIVATE_STORAGE_DIR.'/logs/php_errors.log');}
