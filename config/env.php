<?php
/** Загрузка внешних настроек без подстановки переменных, запуска команд и файлов в публичной папке. */
function propusk_normalize_path(string $path): string {
    $path=str_replace('\\','/',$path);$windows=(bool)preg_match('~^[A-Za-z]:/~',$path);
    if(!$windows&&!str_starts_with($path,'/'))throw new RuntimeException('Storage/config paths must be absolute');
    $prefix=$windows?substr($path,0,3):'/';$parts=[];
    foreach(explode('/',$windows?substr($path,3):substr($path,1)) as $part){if($part===''||$part==='.')continue;if($part==='..'){if(!$parts)throw new RuntimeException('Invalid absolute path');array_pop($parts);}else{$parts[]=$part;}}
    $path=rtrim($prefix,'/').'/'.implode('/',$parts);$existing=$path;$suffix=[];
    while(!file_exists($existing)&&dirname($existing)!==$existing){array_unshift($suffix,basename($existing));$existing=dirname($existing);}
    $resolved=realpath($existing);
    return $resolved!==false?rtrim(str_replace('\\','/',$resolved),'/').($suffix?'/'.implode('/',$suffix):''):$path;
}
function propusk_path_inside(string $path,string $root): bool {
    $path=rtrim(propusk_normalize_path($path),'/');$root=rtrim(propusk_normalize_path($root),'/');
    if(PHP_OS_FAMILY==='Windows'){$path=strtolower($path);$root=strtolower($root);}
    return $path===$root||str_starts_with($path,$root.'/');
}
function propusk_load_env(?string $file): void {
    if($file===null||$file==='')return;
    $path=propusk_normalize_path($file);
    if(propusk_path_inside($path,dirname(__DIR__))){
        require_once dirname(__DIR__).'/core/Storage.php';
        foreach(PropuskStorage::readEnvelope(dirname(__DIR__),$path) as $key=>$value)if(getenv($key)===false)putenv($key.'='.$value);
        return;
    }
    $publicRoot=$_SERVER['DOCUMENT_ROOT']??'';
    if(is_string($publicRoot)&&$publicRoot!==''&&is_dir($publicRoot)&&propusk_path_inside($path,$publicRoot))throw new RuntimeException('External environment file must be outside document root');
    if(!is_file($path)||!is_readable($path))throw new RuntimeException('External environment file is not readable');
    if(PHP_OS_FAMILY!=='Windows'&&((fileperms($path)&0007)!==0))throw new RuntimeException('Environment file must use mode0600/0640');
    $seen=[];
    foreach(file($path,FILE_IGNORE_NEW_LINES)?:[] as $line){
        $line=trim($line);if($line===''||str_starts_with($line,'#'))continue;
        if(str_contains($line,"\0")||!preg_match('/^(PROPUSK_[A-Z0-9_]+)\s*=\s*(.*)$/D',$line,$m))throw new RuntimeException('Invalid environment syntax');
        [$all,$key,$value]=$m;if(isset($seen[$key]))throw new RuntimeException('Duplicate environment key: '.$key);$seen[$key]=true;
        if(str_starts_with($value,'"')){$value=json_decode($value,true,flags:JSON_THROW_ON_ERROR);if(!is_string($value))throw new RuntimeException('Invalid quoted environment value');}
        elseif(str_starts_with($value,"'")){if(strlen($value)<2||!str_ends_with($value,"'"))throw new RuntimeException('Invalid quoted environment value');$value=substr($value,1,-1);}
        if(getenv($key)===false)putenv($key.'='.$value);
    }
}
function propusk_env(string $key,?string $default=null): string {
    $value=getenv('PROPUSK_'.$key);
    if($value===false){if($default===null)throw new RuntimeException('Required setting PROPUSK_'.$key.' is missing');return $default;}
    return $value;
}
function propusk_env_int(string $key,int $default,int $min,int $max): int {
    $value=propusk_env($key,(string)$default);
    if(!ctype_digit($value)||(int)$value<$min||(int)$value>$max)throw new RuntimeException('Invalid integer PROPUSK_'.$key);
    return (int)$value;
}

/** Созданный указатель читается как данные; PHP-код из него не подключается и не выполняется. */
function propusk_installed_env_file(): ?string {
    $pointer=__DIR__.'/installed.php';
    if(!file_exists($pointer)&&!is_link($pointer))return null;
    if(is_link($pointer)||!is_file($pointer)||filesize($pointer)>8192)throw new RuntimeException('Invalid installed configuration pointer');
    $data=file_get_contents($pointer);
    if(!is_string($data)||!preg_match("~\\A<\\?php\\s+return\\s+'base64:([A-Za-z0-9+/]+={0,2})';\\s*\\z~D",$data,$match))throw new RuntimeException('Invalid installed configuration pointer');
    $path=base64_decode($match[1],true);
    if(!is_string($path)||$path===''||str_contains($path,"\0")||base64_encode($path)!==$match[1])throw new RuntimeException('Invalid installed configuration path');
    $path=propusk_normalize_path($path);
    if(propusk_path_inside($path,dirname(__DIR__))){
        require_once dirname(__DIR__).'/core/Storage.php';
        if(basename($path)!=='environment.php')throw new RuntimeException('Invalid installed environment path');
        PropuskStorage::assertInside(dirname(__DIR__),dirname($path));return $path;
    }
    $publicRoot=$_SERVER['DOCUMENT_ROOT']??'';
    if(is_string($publicRoot)&&$publicRoot!==''&&is_dir($publicRoot)&&propusk_path_inside($path,$publicRoot))throw new RuntimeException('Installed environment must be outside document root');
    return $path;
}
