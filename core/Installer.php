<?php
/** Hosting installer: no shell, no public first-claim token, no automatic reset. */
final class PropuskInstaller {
    private string $root;
    private array $state=[];
    private array $errors=[];
    private array $info=[];
    private array $checks=[];
    private const VERSION='1.4.1';
    private const TTL=1800;

    public function __construct(string $root){$this->root=rtrim(str_replace('\\','/',realpath($root)?:$root),'/');require_once $this->root.'/config/env.php';require_once $this->root.'/core/Storage.php';}
    private function configured(): bool {
        return (getenv('PROPUSK_ENV_FILE')!==false&&getenv('PROPUSK_ENV_FILE')!=='')||getenv('PROPUSK_DB_NAME')!==false
            ||file_exists($this->root.'/config/installed.php')||is_link($this->root.'/config/installed.php')||file_exists($this->root.'/config/installer.lock')||is_link($this->root.'/config/installer.lock');
    }
    private function https(): bool{return in_array(strtolower((string)($_SERVER['HTTPS']??'')),['on','1'],true)||(int)($_SERVER['SERVER_PORT']??0)===443;}
    private function loopback(): bool {
        $host=parse_url('http://'.(string)($_SERVER['HTTP_HOST']??''),PHP_URL_HOST);
        return in_array($_SERVER['REMOTE_ADDR']??'',['127.0.0.1','::1'],true)&&in_array($host,['localhost','127.0.0.1','[::1]','::1'],true);
    }
    private function defaults(): array {
        $host=(string)($_SERVER['HTTP_HOST']??'localhost');
        if(!preg_match('/\A(?:[a-zA-Z0-9.-]+|\[[0-9a-fA-F:]+\])(?::[0-9]{1,5})?\z/D',$host))$host='localhost';
        $public=$_SERVER['DOCUMENT_ROOT']??$this->root;$public=is_string($public)&&is_dir($public)?(realpath($public)?:$this->root):$this->root;
        return ['db_host'=>'localhost','db_port'=>'3306','db_name'=>'','db_user'=>'','app_url'=>($this->https()?'https':'http').'://'.$host,
            'storage_mode'=>'auto','storage_dir'=>str_replace('\\','/',dirname($public)).'/propuskcrm-private-'.substr(hash('sha256',$this->root),0,8),'timezone'=>'Europe/Moscow',
            'admin_name'=>'','admin_email'=>'','seed_demo'=>false,'delete_installer'=>true];
    }
    private function start(): bool {
        if(!function_exists('session_start')||!function_exists('random_bytes')){http_response_code(503);$this->errors[]='Включите расширение session и функцию random_bytes в панели PHP.';return false;}
        if(!$this->https()&&!$this->loopback()){http_response_code(403);$this->errors[]='Откройте установщик по HTTPS. HTTP разрешён только для локальной проверки.';return false;}
        if(session_status()!==PHP_SESSION_NONE){$this->errors[]='Обнаружена посторонняя PHP-сессия. Используйте отдельную точку install.php.';return false;}
        ini_set('session.use_strict_mode','1');ini_set('session.gc_maxlifetime',(string)self::TTL);session_name('PROPUSK_INSTALL');
        session_set_cookie_params(['lifetime'=>0,'path'=>'/','secure'=>$this->https(),'httponly'=>true,'samesite'=>'Strict']);
        if(!@session_start()){$this->errors[]='PHP не может сохранить сессию. Проверьте session.save_path и его права в панели хостинга.';return false;}
        $state=$_SESSION['propusk_installer']??null;
        if(!is_array($state)||($state['root']??'')!==hash('sha256',$this->root)||($state['expires']??0)<time()){
            $state=['root'=>hash('sha256',$this->root),'step'=>'welcome','challenge'=>bin2hex(random_bytes(32)),'csrf'=>bin2hex(random_bytes(32)),
                'expires'=>time()+self::TTL,'unlocked'=>false,'values'=>$this->defaults()];
        }
        $this->state=$state;return true;
    }
    private function key(): ?string {
        $path=$this->root.'/config/installer-key.php';
        if(!is_file($path)||is_link($path)||filesize($path)>512)return null;
        $raw=@file_get_contents($path);
        return is_string($raw)&&preg_match("~\\A\\s*<\\?php\\s+return\\s+(['\"])([a-f0-9]{64})\\1\\s*;\\s*(?:\\?>\\s*)?\\z~D",$raw,$match)?$match[2]:null;
    }
    private function owned(): bool {
        $key=$this->key();return ($this->state['unlocked']??false)&&is_string($key)&&hash_equals($this->state['challenge'],$key);
    }
    private function rate(string $kind,int $limit): void {
        $directory=rtrim(sys_get_temp_dir(),'/\\').'/propusk-installer-'.substr(hash('sha256',$this->root),0,24);
        if(is_link($directory))throw new RuntimeException('Небезопасный временный каталог установщика. Обратитесь к администратору хостинга.');
        if(!is_dir($directory)&&!@mkdir($directory,0700))throw new RuntimeException('PHP не может создать приватный временный каталог установщика.');
        if(PHP_OS_FAMILY!=='Windows'&&((fileperms($directory)&0077)!==0||(function_exists('posix_geteuid')&&fileowner($directory)!==posix_geteuid())))throw new RuntimeException('Временный каталог установщика должен принадлежать PHP и иметь права 0700.');
        $path=$directory.'/budget.json';if(is_link($path))throw new RuntimeException('Небезопасный файл ограничений установщика.');
        $handle=@fopen($path,'c+b');if(!$handle)throw new RuntimeException('Не удалось сохранить ограничения попыток.');
        try{
            @chmod($path,0600);if(!flock($handle,LOCK_EX))throw new RuntimeException('Не удалось заблокировать счётчик попыток.');
            $raw=stream_get_contents($handle,131073);$data=strlen($raw)<=131072?json_decode($raw,true):null;if(!is_array($data))$data=[];
            $now=time();foreach($data as $key=>$value)if(!is_array($value)||($value['start']??0)<$now-900)unset($data[$key]);
            $key=hash('sha256',$kind.':'.(string)($_SERVER['REMOTE_ADDR']??'unknown'));$bucket=$data[$key]??['start'=>$now,'count'=>0];
            if($bucket['count']>=$limit||count($data)>256){http_response_code(429);throw new RuntimeException('Слишком много попыток. Подождите 15 минут.');}
            $bucket['count']++;$data[$key]=$bucket;rewind($handle);ftruncate($handle,0);fwrite($handle,json_encode($data,JSON_THROW_ON_ERROR));fflush($handle);
        }finally{flock($handle,LOCK_UN);fclose($handle);}
    }
    private function add(string $label,bool $ok,string $detail,string $group='PHP',bool $required=true,string $remedy='',mixed $current=null,mixed $expected=null): void {
        $this->checks[]=['label'=>$label,'ok'=>$ok,'detail'=>$detail,'group'=>$group,'required'=>$required,'severity'=>$required?'required':'warning','remedy'=>$remedy,'current'=>$current,'expected'=>$expected];
    }
    private function size(string $value): int {
        $value=trim($value);if($value==='-1')return PHP_INT_MAX;if($value==='')return 0;$number=(float)$value;$suffix=strtolower(substr($value,-1));
        return (int)($number*match($suffix){'g'=>1073741824,'m'=>1048576,'k'=>1024,default=>1});
    }
    private function runtimeChecks(): bool {
        $this->checks=[];$this->add('Версия PHP',PHP_VERSION_ID>=80300,PHP_VERSION,'PHP',true,'В панели хостинга выберите PHP 8.3 или новее.',PHP_VERSION,'8.3+');
        foreach(['pdo','pdo_mysql','mbstring','fileinfo','openssl','dom','json','session','filter','hash','ctype'] as $ext)$this->add('Расширение '.$ext,extension_loaded($ext),extension_loaded($ext)?'Доступно':'Не включено','Расширения',true,'В панели PHP включите расширение '.$ext.'.');
        foreach(['password_hash','password_verify','random_bytes','ob_start','ob_get_clean','ob_get_level','ob_end_clean','mb_strlen','mb_substr','mb_check_encoding','mb_scrub'] as $fn)$this->add('Функция '.$fn,function_exists($fn),function_exists($fn)?'Доступна':'Отключена','Функции',true,'Разрешите эту стандартную функцию PHP в панели или обратитесь к поддержке.');
        if(function_exists('password_hash')&&function_exists('password_verify')&&function_exists('random_bytes')){try{$probe=bin2hex(random_bytes(16));$hash=password_hash($probe,PASSWORD_BCRYPT,['cost'=>4]);$ok=password_verify($probe,$hash);}catch(Throwable){$ok=false;}$this->add('Криптографическая проверка',$ok,$ok?'Генерация случайных данных и bcrypt работают':'Проверка не выполнена','Функции',true,'Проверьте стандартные функции криптографии PHP.');}
        if(class_exists('finfo')){try{$probe=new finfo(FILEINFO_MIME_TYPE);$ok=is_string($probe->buffer("%PDF-1.4\n"));}catch(Throwable){$ok=false;}$this->add('Определение типа файла',$ok,$ok?'finfo работает':'Проверка finfo не выполнена','Функции',true,'Включите fileinfo в панели PHP.');}
        if(function_exists('ob_start')&&function_exists('ob_get_clean')){$level=ob_get_level();$ok=false;try{if(ob_start()){echo 'propusk-ob-probe';$ok=ob_get_clean()==='propusk-ob-probe';}}catch(Throwable){}finally{while(ob_get_level()>$level)ob_end_clean();}$this->add('Фактическая буферизация вывода',$ok,'Собственный PHP output buffer приложения '.($ok?'работает':'не работает'),'PHP',true,'Разрешите ob_start/ob_get_clean. output_buffering=Off сам по себе допустим.');}
        $this->add('PHP.ini output_buffering',true,'Текущее значение: '.(string)ini_get('output_buffering').'; приложение использует собственный буфер.','PHP',false,'Off допустим при успешной фактической проверке.');
        $this->add('Загрузка файлов',(bool)ini_get('file_uploads'),'file_uploads='.(string)ini_get('file_uploads'),'Лимиты',true,'Включите file_uploads в настройках PHP.');
        foreach(['upload_max_filesize'=>10485760,'post_max_size'=>12582912,'memory_limit'=>134217728] as $name=>$target){$value=(string)ini_get($name);$this->add($name,$this->size($value)>=$target,$value,'Лимиты',$name!=='memory_limit','Настройте PHP: '.$name.' не ниже '.($name==='memory_limit'?'128M':($name==='post_max_size'?'12M':'10M')).'.',$value,$target);}
        $vars=(int)ini_get('max_input_vars');$this->add('max_input_vars',$vars>=10000,(string)$vars,'Лимиты',true,'Для полных групп без обрезания полей установите max_input_vars=10000 в панели PHP.',$vars,10000);
        $seconds=(int)ini_get('max_execution_time');$this->add('Время выполнения',$seconds===0||$seconds>=30,(string)$seconds,'Лимиты',false,'Рекомендуется max_execution_time от30 секунд; 0 означает без лимита.');
        $this->add('open_basedir',true,(string)(ini_get('open_basedir')?:'Не ограничен'),'Каталоги',false,'Если включён, добавьте внешний приватный каталог и временный каталог PHP в разрешённые пути.');
        $this->add('Каталог config доступен для записи',is_dir($this->root.'/config')&&is_writable($this->root.'/config'),'Нужен для создания указателя без секретов и install lock.','Каталоги',true,'Дайте пользователю PHP запись только в принадлежащий вам config; не используйте 777.');
        $this->add('Временный каталог PHP',is_dir(sys_get_temp_dir())&&is_writable(sys_get_temp_dir()),sys_get_temp_dir(),'Каталоги',true,'Настройте writable временный каталог PHP, доступный в open_basedir.');
        $uploadTemporary=(string)ini_get('upload_tmp_dir');if($uploadTemporary==='')$uploadTemporary=sys_get_temp_dir();
        $this->add('Временный каталог загрузки файлов',@is_dir($uploadTemporary)&&@is_writable($uploadTemporary),$uploadTemporary,'Каталоги',true,'В панели PHP задайте upload_tmp_dir: существующий каталог, доступный пользователю PHP для записи и разрешённый в open_basedir. Не используйте 777.',$uploadTemporary,'Существующий writable каталог');
        $handler=(string)ini_get('session.save_handler');$save=(string)ini_get('session.save_path');$sessionDir=$save!==''?substr($save,strrpos(';'.$save,';')):sys_get_temp_dir();
        $this->add('Хранилище installer-сессии',session_status()===PHP_SESSION_ACTIVE&&($handler!=='files'||(is_dir($sessionDir)&&is_writable($sessionDir))),$handler==='files'?$sessionDir:$handler,'Каталоги',true,'Проверьте session.save_path/session.save_handler в панели PHP.');
        try{require_once $this->root.'/core/Attribution.php';Attribution::verify();$ok=true;}catch(Throwable){$ok=false;}$this->add('Подпись сборки',$ok,$ok?'Проверена':'Не подтверждена','Сборка',true,'Загрузите неизменённые LICENSE, NOTICE, index.php, core/Attribution.php и resources из официальной сборки.');
        $keyFile=$this->root.'/config/installer-key.php';if(is_file($keyFile)&&PHP_OS_FAMILY!=='Windows')$this->add('Права файла подтверждения',(fileperms($keyFile)&0007)===0,'Рекомендуются 0600/0640; PHP-файл не исполняется установщиком.','Каталоги',false,'Ограничьте чтение installer-key.php через файловый менеджер, затем удалите его после установки.');
        return $this->checksPass();
    }
    private function checksPass(): bool {foreach($this->checks as $check)if($check['required']&&!$check['ok'])return false;return true;}
    private function scalar(string $name,int $bytes=4096): string {
        $value=$_POST[$name]??'';if(!is_string($value)||strlen($value)>$bytes||str_contains($value,"\0")||preg_match('//u',$value)!==1)throw new InvalidArgumentException('Проверьте поле '.$name.': нужен корректный текст без нулевых байтов.');return $value;
    }
    private function path(string $input): string {
        if(str_contains($input,"\0")||preg_match('//u',$input)!==1||preg_match('~(?:^|[\\\\/])\.\.(?:[\\\\/]|$)~',$input))throw new InvalidArgumentException('Укажите полный путь к новому приватному каталогу без ..');
        if(PHP_OS_FAMILY!=='Windows'&&!str_starts_with($input,'/'))throw new InvalidArgumentException('Нужен абсолютный серверный путь, например /home/account/propusk-private.');
        $normalized=str_replace('\\','/',$input);$parts=explode('/',trim($normalized,'/'));$cursor=str_starts_with($normalized,'/')?'/':'';
        foreach($parts as $part){if($part==='')continue;$cursor=rtrim($cursor,'/').'/'.$part;if(is_link($cursor))throw new InvalidArgumentException('Не используйте символические ссылки в пути приватного каталога.');}
        $path=propusk_normalize_path($input);$public=$_SERVER['DOCUMENT_ROOT']??'';
        if(propusk_path_inside($path,$this->root)||(is_string($public)&&$public!==''&&is_dir($public)&&propusk_path_inside($path,$public)))throw new InvalidArgumentException('Приватный каталог должен находиться вне document root, а не внутри public_html или каталога сайта.');
        if(is_dir($path)){
            if(file_exists($path.'/.install.lock')){$this->state['step']='locked';unset($this->state['db_password'],$this->state['admin_hash']);http_response_code(410);throw new RuntimeException('В приватном каталоге найдена блокировка предыдущей установки. Повторный запуск запрещён; сохраните данные и выполните ручное восстановление.');}
            if(is_link($path)||count(array_diff(scandir($path)?:[],['.','..']))!==0)throw new InvalidArgumentException('Выберите новый пустой приватный каталог. Существующие данные не изменяются.');
            if(!is_writable($path)||(PHP_OS_FAMILY!=='Windows'&&((fileperms($path)&0077)!==0||(function_exists('posix_geteuid')&&fileowner($path)!==posix_geteuid()))))throw new InvalidArgumentException('Для существующего пустого приватного каталога задайте владельца PHP и права 0700 через панель хостинга.');
        }elseif(file_exists($path)||!is_dir(dirname($path))||!is_writable(dirname($path)))throw new InvalidArgumentException('Родитель приватного каталога должен существовать и быть доступен PHP для создания нового каталога. Проверьте open_basedir и права.');
        return $path;
    }
    private function dbValues(): void {
        $v=$this->state['values'];foreach(['db_host','db_port','db_name','db_user','app_url','storage_dir','timezone'] as $key)$v[$key]=trim($this->scalar($key));
        $v['storage_mode']=trim($this->scalar('storage_mode',32))?:'auto';$v['storage_http_verified']=false;
        $this->state['values']=$v;
        if(!preg_match('/\A[a-zA-Z0-9_.:\[\]-]{1,255}\z/D',$v['db_host']))throw new InvalidArgumentException('Проверьте имя сервера MySQL.');
        if(!ctype_digit($v['db_port'])||(int)$v['db_port']<1||(int)$v['db_port']>65535)throw new InvalidArgumentException('Порт MySQL должен быть от1 до65535.');
        if(!preg_match('/\A[a-zA-Z0-9_]{1,64}\z/D',$v['db_name'])||$v['db_user']===''||strlen($v['db_user'])>128)throw new InvalidArgumentException('Укажите корректные имя базы и пользователя MySQL.');
        $url=rtrim($v['app_url'],'/');$p=parse_url($url);
        if(!filter_var($url,FILTER_VALIDATE_URL)||!$p||!in_array($p['scheme']??'',['https','http'],true)||empty($p['host'])||isset($p['user'])||isset($p['pass'])||isset($p['query'])||isset($p['fragment'])||!empty($p['path'])||($p['scheme']==='http'&&!in_array($p['host'],['localhost','127.0.0.1','[::1]','::1'],true)))throw new InvalidArgumentException('Адрес приложения должен быть HTTPS origin без подпапки, логина или параметров. HTTP доступен только localhost.');
        if(!in_array($v['timezone'],DateTimeZone::listIdentifiers(DateTimeZone::ALL_WITH_BC),true))throw new InvalidArgumentException('Выберите существующий часовой пояс PHP.');
        $v['app_url']=$url;$this->state['values']=$v;$this->selectStorage();
        $password=$this->scalar('db_pass');if($password!==''||!array_key_exists('db_password',$this->state))$this->state['db_password']=$password;
    }
    private function selectStorage(bool $install=false): void {
        $v=$this->state['values'];$mode=$v['storage_mode']??'auto';
        if(!in_array($mode,['auto','external','inside'],true))throw new InvalidArgumentException('Выберите один из предложенных вариантов хранения файлов.');
        if($mode==='inside'){
            foreach(['stream_socket_client','stream_context_create','stream_set_timeout'] as $fn)$this->add('Внутренняя папка: '.$fn,function_exists($fn),function_exists($fn)?'Доступна':'Отключена','Защита хранилища',true,'Разрешите эту функцию PHP для проверки HTTP-защиты либо выберите внешнюю папку.');
            if(!$this->checksPass())throw new RuntimeException('Для внутренней папки необходима фактическая HTTP-проверка. Исправьте отмеченные требования либо выберите автоматическую внешнюю папку.');
            $candidate=$this->state['inside_candidate']??null;$storage=PropuskStorage::prepare($this->root,is_string($candidate)?$candidate:null);$this->state['inside_candidate']=$storage;
            if(file_exists($storage.'/.install.lock')||is_link($storage.'/.install.lock'))throw new RuntimeException('В этой папке уже начата установка. Сохраните данные и используйте безопасное ручное восстановление.');
            $hash=PropuskStorage::verifyHttp($this->root,$storage);$this->state['inside_guard']=$hash;
            $v['storage_http_verified']=true;$v['storage_notice']='Вы явно выбрали папку внутри сайта. HTTP-запреты проверены для документов, журналов, сессий и временных файлов. При переносе сайта или изменении веб-сервера защиту необходимо проверить снова.';
            $this->add('HTTP-защита внутренней папки',true,'Публичный контроль 200; все приватные пробы 403/404; секреты до проверки не записывались.','Защита хранилища');
            $v['storage_selected_mode']='inside';
        }else{
            $input=$mode==='auto'?$this->defaults()['storage_dir']:$v['storage_dir'];
            try{$storage=$this->path($input);}catch(InvalidArgumentException $error){if($mode!=='auto')throw $error;throw new InvalidArgumentException('Не удалось автоматически создать папку вне сайта: проверьте разрешения хостинга или выберите вариант «Защищённая папка внутри сайта». Другой вариант — указать внешний путь в дополнительных настройках.');}
            $v['storage_http_verified']=false;$v['storage_selected_mode']='external';$v['storage_notice']='Файлы будут храниться вне папки сайта. HTTP-проверка для этого варианта не требуется.';
        }
        $v['storage_dir']=$storage;$v['storage_selected_path']=$storage;$this->state['values']=$v;
    }
    private function connect(): PDO {
        $v=$this->state['values'];$pdo=new PDO('mysql:host='.$v['db_host'].';port='.$v['db_port'].';dbname='.$v['db_name'].';charset=utf8mb4',$v['db_user'],$this->state['db_password']??'',
            [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false,PDO::ATTR_TIMEOUT=>5]);
        $offset=(new DateTimeImmutable('now',new DateTimeZone($v['timezone'])))->format('P');$pdo->exec('SET SESSION time_zone = '.$pdo->quote($offset));return $pdo;
    }
    private function databaseErrorMessage(PDOException $error): string {
        $code = is_array($error->errorInfo) ? (int)($error->errorInfo[1] ?? 0) : 0;
        return match ($code) {
            1045, 1698 => 'MySQL не принял имя пользователя или пароль. Откройте раздел «Базы данных» в панели хостинга и скопируйте именно данные пользователя этой базы. Пароль входа в CRM здесь не подходит.',
            1049 => 'База с таким именем не найдена. Скопируйте полное имя из панели хостинга, включая префикс аккаунта. Если базы ещё нет, сначала создайте новую пустую базу.',
            1044, 1142, 1227 => 'У пользователя MySQL нет нужного доступа к базе. В разделе «Базы данных» панели хостинга назначьте этому пользователю доступ к выбранной базе и повторите проверку.',
            2002, 2003, 2005, 2006, 2013 => 'Не удалось связаться с MySQL. Сверьте поле «Сервер базы данных» с панелью хостинга. Нестандартный порт можно указать в «Дополнительных настройках сайта и базы».',
            default => 'Проверка MySQL не выполнена. Сверьте имя базы, пользователя, пароль и сервер с разделом «Базы данных» панели хостинга. Пароль и текст SQL в сообщении не выводятся.',
        };
    }
    private function databaseChecks(PDO $pdo): bool {
        $version=(string)$pdo->query('SELECT VERSION()')->fetchColumn();preg_match('/\d+\.\d+\.\d+/',$version,$m);$minimum=stripos($version,'MariaDB')!==false?'10.6.0':'8.0.0';
        $this->add('Версия MySQL/MariaDB',isset($m[0])&&version_compare($m[0],$minimum,'>='),$version,'База данных',true,'Выберите MySQL 8.0+ либо MariaDB 10.6+.');
        $this->add('Пустая база',$pdo->query('SHOW TABLES')->fetchColumn()===false,'Установщик не перезаписывает существующие таблицы.','База данных',true,'Создайте отдельную пустую базу в панели хостинга.');
        $innodb=false;foreach($pdo->query('SHOW ENGINES')->fetchAll() as $engine)if(strcasecmp($engine['Engine'],'InnoDB')===0&&in_array(strtoupper($engine['Support']),['YES','DEFAULT'],true))$innodb=true;
        $this->add('InnoDB',$innodb,$innodb?'Поддерживается':'Не доступен','База данных',true,'Включите InnoDB или выберите совместимый MySQL-хостинг.');
        $this->add('utf8mb4',$pdo->query("SHOW CHARACTER SET LIKE 'utf8mb4'")->fetchColumn()!==false,'Проверка кодировки сервера','База данных',true,'Нужна кодировка utf8mb4.');
        $v=$this->state['values'];$offset=(new DateTimeImmutable('now',new DateTimeZone($v['timezone'])))->format('P');$this->add('Часовой пояс PDO',$pdo->query('SELECT @@SESSION.time_zone')->fetchColumn()===$offset,$offset,'База данных',true,'У пользователя MySQL должно работать SET SESSION time_zone; GLOBAL не меняется.');
        $grants=$pdo->query('SHOW GRANTS')->fetchAll(PDO::FETCH_COLUMN);$rights=[];$ambiguous=false;
        foreach($grants as $grant){
            if(!preg_match('/\AGRANT (.+) ON (.+) TO /',$grant,$match)){$ambiguous=true;continue;}
            $scope=str_replace('`','',$match[2]);if($scope!=='*.*'&&$scope!==$v['db_name'].'.*'){if(str_contains($scope,'%')||str_contains($scope,'\\_'))$ambiguous=true;continue;}
            foreach(explode(', ',$match[1]) as $right)$rights[$right]=true;
        }
        $needed=['CREATE','REFERENCES','SELECT','INSERT','UPDATE','DELETE'];$missing=[];foreach($needed as $right)if(!isset($rights[$right])&&!isset($rights['ALL PRIVILEGES']))$missing[]=$right;
        $this->add('Права пользователя MySQL',!$missing||$ambiguous,$missing?'Не удалось подтвердить: '.implode(', ',$missing):'CREATE, REFERENCES и CRUD подтверждены','База данных',!$ambiguous,'Назначьте пользователю CREATE/REFERENCES и SELECT/INSERT/UPDATE/DELETE только в этой базе. Фактические DDL/CRUD будут проверены установкой.');
        return $this->checksPass();
    }
    private function administrator(): void {
        unset($this->state['admin_hash']);
        $name=trim($this->scalar('admin_name',2048));$email=trim($this->scalar('admin_email',512));$password=$this->scalar('admin_password',1024);$confirm=$this->scalar('admin_password_confirm',1024);
        $this->state['values']['admin_name']=$name;$this->state['values']['admin_email']=$email;
        if($name===''||mb_strlen($name,'UTF-8')>255||!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($email)>100)throw new InvalidArgumentException('Укажите имя до255 символов и корректный email до100 байт. Email используется как логин.');
        if(mb_strlen($password,'UTF-8')<12||strlen($password)>72||trim($password)==='')throw new InvalidArgumentException('Пароль должен содержать не менее12 символов и не более72 UTF-8 байт.');
        if(!hash_equals($password,$confirm))throw new InvalidArgumentException('Подтверждение пароля не совпадает.');
        $this->state['admin_hash']=password_hash($password,PASSWORD_BCRYPT,['cost'=>12]);unset($_POST['admin_password'],$_POST['admin_password_confirm']);$this->state['step']='review';
    }
    private function durable($handle,array $data): void {
        rewind($handle);if(!ftruncate($handle,0))throw new RuntimeException('Не удалось сохранить блокировку установки.');$text=json_encode($data,JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR);if(fwrite($handle,$text)!==strlen($text)||!fflush($handle))throw new RuntimeException('Не удалось сохранить блокировку установки.');if(function_exists('fsync')&&!fsync($handle))throw new RuntimeException('Не удалось синхронизировать блокировку установки.');
    }
    private function publish(string $path,string $data): void {
        if(file_exists($path)||is_link($path))throw new RuntimeException('Файл конфигурации уже существует; перезапись запрещена.');
        $temporary=$path.'.new-'.bin2hex(random_bytes(12));$h=@fopen($temporary,'xb');if(!$h)throw new RuntimeException('PHP не может создать конфигурацию. Проверьте права config и приватного каталога.');
        try{chmod($temporary,0600);if(fwrite($h,$data)!==strlen($data)||!fflush($h)||(function_exists('fsync')&&!fsync($h)))throw new RuntimeException('Не удалось надёжно записать конфигурацию.');}finally{fclose($h);}
        if(function_exists('link')&&@link($temporary,$path)){unlink($temporary);return;}
        $reservation=@fopen($path,'xb');if(!$reservation)throw new RuntimeException('Файл конфигурации уже появился; перезапись запрещена.');chmod($path,0600);$own=fstat($reservation);fclose($reservation);$current=lstat($path);
        if(is_link($path)||!$current||$current['ino']!==$own['ino']||!@rename($temporary,$path))throw new RuntimeException('Не удалось атомарно опубликовать конфигурацию. Сохранены данные для ручного восстановления.');
    }
    private function install(): array {
        if(($this->state['step']??'')!=='review'||empty($this->state['database_validated'])||!isset($this->state['admin_hash'],$this->state['db_password']))throw new InvalidArgumentException('Сначала заполните параметры базы и администратора.');
        if(!$this->runtimeChecks())throw new RuntimeException('Исправьте обязательные требования перед установкой.');
        $v=$this->state['values'];$v['seed_demo']=($_POST['seed_demo']??'')==='1';$v['delete_installer']=($_POST['delete_installer']??'')==='1';$this->state['values']=$v;$this->selectStorage(true);$v=$this->state['values'];
        date_default_timezone_set($v['timezone']);
        $pdo=$this->connect();$name='propusk-install-'.substr(hash('sha256',strtolower($v['db_name'])),0,40);$stmt=$pdo->prepare('SELECT GET_LOCK(?,0)');$stmt->execute([$name]);
        if((int)$stmt->fetchColumn()!==1)throw new RuntimeException('Другой установщик работает с этой базой. Повторите проверку после его завершения.');
        $local=null;$outside=null;$changed=false;$id=bin2hex(random_bytes(16));$credentials=[];
        try{
            if($this->configured()||$pdo->query('SHOW TABLES')->fetchColumn()!==false)throw new RuntimeException('Установка уже начата либо база не пуста. Повторная установка запрещена.');
            $local=@fopen($this->root.'/config/installer.lock','xb');if(!$local)throw new RuntimeException('Не удалось создать install lock. Проверьте права config.');chmod($this->root.'/config/installer.lock',0600);$changed=true;
            $lock=['installation_id'=>$id,'phase'=>'preparing','created_at'=>gmdate('c'),'private_path'=>$v['storage_dir'],'training'=>$v['seed_demo']];$this->durable($local,$lock);
            $storage=$v['storage_dir'];if(!is_dir($storage)&&!@mkdir($storage,0700))throw new RuntimeException('PHP не может создать приватный каталог. Проверьте владельца, права и open_basedir.');
            foreach(['attachments','logs','sessions','tmp'] as $dir)if(($v['storage_selected_mode']??'external')==='inside'){if(!is_dir($storage.'/'.$dir))throw new RuntimeException('Защищённый подкаталог исчез после проверки.');}elseif(!@mkdir($storage.'/'.$dir,0700))throw new RuntimeException('Не удалось создать приватные подкаталоги. Не используйте каталог с существующими данными.');
            $outside=@fopen($storage.'/.install.lock','xb');if(!$outside)throw new RuntimeException('Внешняя блокировка уже существует или не может быть создана.');chmod($storage.'/.install.lock',0600);$this->durable($outside,$lock);
            require_once $this->root.'/config/checks.php';$schema=file_get_contents($this->root.'/database/schema.sql');if(!is_string($schema))throw new RuntimeException('В сборке отсутствует схема базы.');
            $lock['phase']='schema';$this->durable($local,$lock);$this->durable($outside,$lock);foreach(propusk_schema_statements($schema) as $sql)$pdo->exec($sql);
            $pdo->beginTransaction();$role=$pdo->query("SELECT id FROM roles WHERE company_id IS NULL AND code='global_admin'")->fetchColumn();if(!$role)throw new RuntimeException('Не удалось создать системные роли.');
            $stmt=$pdo->prepare('INSERT INTO users(company_id,role_id,full_name,email,password_hash,is_global_admin,is_active)VALUES(NULL,?,?,?,?,1,1)');$stmt->execute([(int)$role,$v['admin_name'],$v['admin_email'],$this->state['admin_hash']]);$adminId=(int)$pdo->lastInsertId();
            if($v['seed_demo']){require_once $this->root.'/core/InstallDemo.php';$training=PropuskInstallDemo::seed($pdo,$storage.'/attachments',$adminId);$credentials=$training['credentials'];}
            $stmt=$pdo->prepare('INSERT INTO system_settings(company_id,setting_key,setting_value)VALUES(NULL,?,?)');foreach(['install.version'=>self::VERSION,'install.schema.sha256'=>hash('sha256',$schema),'install.completed_at'=>gmdate('c'),'install.id'=>$id,'install.mode'=>$v['seed_demo']?'training':'clean'] as $key=>$value)$stmt->execute([$key,$value]);$pdo->commit();
            $lock['phase']='configuration';$this->durable($local,$lock);$this->durable($outside,$lock);
            $settings=['APP_URL'=>$v['app_url'],'APP_NAME'=>'PropuskCRM','DB_HOST'=>$v['db_host'],'DB_PORT'=>$v['db_port'],'DB_NAME'=>$v['db_name'],'DB_USER'=>$v['db_user'],'DB_PASS'=>$this->state['db_password'],'STORAGE_DIR'=>$storage,'STORAGE_MODE'=>$v['storage_selected_mode'],'TIMEZONE'=>$v['timezone'],'DEMO_MODE'=>'0'];
            if($v['storage_selected_mode']==='inside'){$settings['STORAGE_GUARD']=$this->state['inside_guard'];PropuskStorage::assertInside($this->root,$storage,$settings['STORAGE_GUARD']);$env=PropuskStorage::envelope($settings);$envFile=$storage.'/environment.php';}
            else{$env='';foreach($settings as $key=>$value)$env.='PROPUSK_'.$key.'='.json_encode($value,JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR)."\n";$envFile=$storage.'/app.env';}
            $this->publish($envFile,$env);$this->publish($this->root.'/config/installed.php',"<?php return 'base64:".base64_encode($envFile)."';\n");
            $lock['phase']='complete';$lock['completed_at']=gmdate('c');$this->durable($outside,$lock);$this->durable($local,$lock);
            $deleted=false;$keyDeleted=false;if($v['delete_installer']){$file=$this->root.'/install.php';if(is_file($file)&&!is_link($file))$deleted=@unlink($file);$ownedKey=$this->key();if(is_string($ownedKey)&&hash_equals($this->state['challenge'],$ownedKey))$keyDeleted=@unlink($this->root.'/config/installer-key.php');}
            $result=['step'=>'success','csrf'=>'','errors'=>[],'checks'=>$this->checks,'info'=>[$v['seed_demo']?'Установка завершена. Сохраните пароли ролей сейчас: повторно они не показываются.':'Установка завершена. Войдите под созданной учётной записью администратора.'],'values'=>['admin_email'=>$v['admin_email'],'seed_demo'=>$v['seed_demo']],
                'app_version'=>self::VERSION,'login_url'=>$v['app_url'].'/login','installer_deleted'=>$deleted,'key_deleted'=>$keyDeleted,'demo_credentials'=>$credentials,'installation_id'=>$id];
            unset($_SESSION['propusk_installer']);$this->state=[];session_regenerate_id(true);return $result;
        }catch(Throwable $error){
            if($pdo->inTransaction())$pdo->rollBack();
            if($changed){$failure=['installation_id'=>$id,'phase'=>'failed','failed_at'=>gmdate('c'),'private_path'=>$v['storage_dir'],'training'=>$v['seed_demo'],'training_files'=>'Any created synthetic PDFs are preserved in private_path/attachments','recovery'=>'Preserve database and private storage; manual recovery required'];foreach([$local,$outside] as $h)if(is_resource($h))try{$this->durable($h,$failure);}catch(Throwable){}
                unset($this->state['db_password'],$this->state['admin_hash']);$this->state['step']='locked';$this->state['installation_failed']=true;http_response_code(410);$this->errors[]='Установка остановлена после начала изменений. MySQL DDL не откатывается. Данные и блокировки сохранены; повторный запуск запрещён. Сохраните резервную копию и выполните ручное восстановление либо используйте новую пустую базу и отдельный каталог.';
                return $this->view('locked');
            }
            throw $error;
        }finally{foreach([$local,$outside] as $h)if(is_resource($h))fclose($h);try{$stmt=$pdo->prepare('SELECT RELEASE_LOCK(?)');$stmt->execute([$name]);}catch(Throwable){}}
    }
    private function view(?string $step=null): array {
        $challenge=$this->state['challenge']??'';
        return ['step'=>$step??($this->state['step']??'requirements'),'csrf'=>$this->state['csrf']??'','errors'=>$this->errors,'info'=>$this->info,'checks'=>$this->checks,
            'values'=>$this->state['values']??$this->defaults(),'app_version'=>self::VERSION,'key_file_content'=>$challenge!==''?"<?php return '".$challenge."';\n":'',
            'setup_challenge'=>$challenge,'db_password_saved'=>array_key_exists('db_password',$this->state),'login_url'=>'','installer_deleted'=>false,'key_deleted'=>false,'demo_credentials'=>[],'installation_failed'=>$this->state['installation_failed']??false];
    }
    public function handle(): array {
        header('Cache-Control: no-store, private');header('Referrer-Policy: no-referrer');
        if($this->configured()){
            http_response_code(410);$lock=$this->root.'/config/installer.lock';
            if(is_file($lock)&&!is_link($lock)&&filesize($lock)<=8192){$data=json_decode((string)file_get_contents($lock),true);$this->state['installation_failed']=!is_array($data)||($data['phase']??'unknown')!=='complete';}
            if($this->state['installation_failed']??false)$this->errors[]='Предыдущая установка не завершена. MySQL DDL не откатывается; сохраните базу и приватный каталог и выполните ручное восстановление. Не удаляйте блокировку для повторной установки поверх таблиц.';
            else $this->errors[]='Установщик отключён: найдена конфигурация или блокировка установки. Для обновления используйте штатную процедуру; существующие данные не переустанавливаются.';
            return $this->view('locked');
        }
        if(!$this->start()){$this->runtimeChecks();return $this->view('requirements');}
        try{
            if(($_SERVER['REQUEST_METHOD']??'GET')==='POST'){
                $csrf=$_POST['csrf']??null;if(!is_string($csrf)||!hash_equals($this->state['csrf'],$csrf)){http_response_code(403);throw new RuntimeException('Форма устарела или не подтверждена. Обновите страницу и повторите действие.');}
                $this->rate('post',60);$action=$this->scalar('action',32);
                if($action==='unlock'){
                    $this->rate('unlock',10);$key=$this->scalar('setup_key',128);$file=$this->key();
                    if(!is_string($file)||!preg_match('/\A[a-f0-9]{64}\z/D',$key)||!hash_equals($this->state['challenge'],$key)||!hash_equals($file,$key)){http_response_code(403);throw new RuntimeException('Ключ не подтверждён. Создайте config/installer-key.php из кода именно этой сессии через FTP/файловый менеджер и введите его ключ.');}
                    session_regenerate_id(true);$this->state['csrf']=bin2hex(random_bytes(32));$this->state['unlocked']=true;$this->state['expires']=time()+self::TTL;$this->state['step']='requirements';$this->runtimeChecks();
                }else{
                    if(!$this->owned()){http_response_code(403);throw new RuntimeException('Сначала подтвердите владение файлами сайта.');}
                    if($action==='check'){$this->state['step']=$this->runtimeChecks()?'database':'requirements';}
                    elseif($action==='database'){
                        $this->state['step']='database';$this->state['database_validated']=false;unset($this->state['admin_hash']);if(!$this->runtimeChecks())throw new RuntimeException('Исправьте обязательные требования PHP.');$this->dbValues();$pdo=$this->connect();if($this->databaseChecks($pdo)){$this->state['database_validated']=true;$this->state['step']='administrator';}
                    }elseif($action==='administrator'){
                        if(empty($this->state['database_validated'])){http_response_code(400);throw new RuntimeException('Сначала проверьте базу данных.');}$this->state['step']='administrator';$this->administrator();
                    }elseif($action==='install'){return $this->install();}
                    elseif($action==='back'){$target=$this->scalar('target',32);if(!in_array($target,['requirements','database','administrator','review'],true)||($target==='review'&&!isset($this->state['admin_hash']))){http_response_code(400);throw new RuntimeException('Недоступный шаг установщика.');}$this->state['step']=$target;}
                    else{http_response_code(400);throw new RuntimeException('Неизвестное действие установщика.');}
                }
            }elseif(!in_array($_SERVER['REQUEST_METHOD']??'GET',['GET','HEAD'],true)){http_response_code(405);$this->errors[]='Разрешены GET и POST.';}
        }catch(PDOException $error){$this->errors[]=$this->databaseErrorMessage($error);}
        catch(InvalidArgumentException $error){$this->errors[]=$error->getMessage();}
        catch(RuntimeException $error){$this->errors[]=$error->getMessage();}
        catch(Throwable $error){$this->errors[]='Проверка остановлена. Проверьте требования PHP и права каталогов; секреты не выводятся.';}
        finally{if($this->state)$_SESSION['propusk_installer']=$this->state;}
        return $this->view();
    }
}
