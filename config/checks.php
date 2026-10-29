<?php
function propusk_prepare_storage(): void {
    $inside=defined('PRIVATE_STORAGE_MODE')&&PRIVATE_STORAGE_MODE==='inside';
    if($inside){require_once dirname(__DIR__).'/core/Storage.php';PropuskStorage::assertInside(dirname(__DIR__),PRIVATE_STORAGE_DIR,propusk_env('STORAGE_GUARD'));}
    foreach([PRIVATE_STORAGE_DIR,PRIVATE_STORAGE_DIR.'/attachments',PRIVATE_STORAGE_DIR.'/logs',PRIVATE_STORAGE_DIR.'/sessions',PRIVATE_STORAGE_DIR.'/tmp'] as $dir){
        if(!is_dir($dir)&&!mkdir($dir,0700,true)&&!is_dir($dir))throw new RuntimeException('Cannot create private storage directories');
        if(!$inside&&propusk_path_inside($dir,dirname(__DIR__)))throw new RuntimeException('Private storage resolved inside document root');
    }
}
function propusk_preflight(bool $preInstall=false): array {
    $checks=[];
    $add=function(string $name,bool $ok,string $detail='')use(&$checks){$checks[$name]=['ok'=>$ok,'detail'=>$detail];};
    $add('php',PHP_VERSION_ID>=80300,PHP_VERSION);
    foreach(['pdo','pdo_mysql','mbstring','fileinfo','openssl','dom','json','session','filter','hash'] as $extension)$add('extension_'.$extension,extension_loaded($extension),$extension);
    try{require_once dirname(__DIR__).'/core/Attribution.php';Attribution::verify();$add('attribution',true,'Release signature verified');}catch(Throwable){$add('attribution',false,'Release integrity validation failed');}
    foreach(['attachments','logs','sessions','tmp'] as $subdir){
        $dir=PRIVATE_STORAGE_DIR.'/'.$subdir;$ok=is_dir($dir)&&is_writable($dir);
        if($ok){$probe=$dir.'/.check-'.bin2hex(random_bytes(12));$handle=@fopen($probe,'x');$ok=is_resource($handle);if($ok){@chmod($probe,0600);fwrite($handle,'probe');fclose($handle);$ok=@unlink($probe);}}
        $add('storage_'.$subdir,$ok,$ok?'Private directory writable':'Missing or unwritable private directory');
    }
    if(!extension_loaded('pdo_mysql'))return $checks;
    try{
        require_once dirname(__DIR__).'/core/DB.php';$pdo=DB::getInstance();$version=(string)$pdo->query('SELECT VERSION()')->fetchColumn();
        $isMaria=stripos($version,'MariaDB')!==false;preg_match('/\d+\.\d+\.\d+/',$version,$m);$minimum=$isMaria?'10.6.0':'8.0.0';
        $add('database_version',isset($m[0])&&version_compare($m[0],$minimum,'>='),$version);
        $tables=$pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
        if($preInstall){$add('empty_database',count($tables)===0,'Existing tables: '.count($tables));$add('database_connection',true,'Connected; schema creation/CRUD is verified during installation');}
        elseif(DEMO_MODE){$add('database_read',((int)$pdo->query('SELECT 1')->fetchColumn())===1,'Demo connection checked; CRUD intentionally disabled');}
        elseif(in_array('system_settings',$tables,true)){
            $pdo->beginTransaction();
            try{
                $key='install.check.'.bin2hex(random_bytes(12));
                $stmt=$pdo->prepare('INSERT INTO system_settings(company_id,setting_key,setting_value)VALUES(NULL,?,?)');$stmt->execute([$key,'first']);$id=(int)$pdo->lastInsertId();
                $stmt=$pdo->prepare('SELECT setting_value FROM system_settings WHERE id=?');$stmt->execute([$id]);$read=$stmt->fetchColumn()==='first';
                $stmt=$pdo->prepare('UPDATE system_settings SET setting_value=? WHERE id=?');$stmt->execute(['updated',$id]);$update=$stmt->rowCount()===1;
                $stmt=$pdo->prepare('DELETE FROM system_settings WHERE id=?');$stmt->execute([$id]);$delete=$stmt->rowCount()===1;
                $add('database_crud',$read&&$update&&$delete,'Transactional synthetic probe; transaction rolled back');
            }finally{if($pdo->inTransaction())$pdo->rollBack();}
        }else{$add('database_schema',false,'Application schema absent; run CLI installation on an empty database');}
    }catch(Throwable $e){$add('database',false,'Database check failed (code '.preg_replace('/[^A-Za-z0-9_-]/','',(string)$e->getCode()).'); credentials are not printed');}
    return $checks;
}
function propusk_checks_pass(array $checks): bool {foreach($checks as $check)if(!$check['ok'])return false;return true;}
/** Разделяет комплектную SQL-схему с учётом строк и комментариев. Произвольный SQL не принимается. */
function propusk_schema_statements(string $sql): array {
    $statements=[];$part='';$quote=null;$line=false;$block=false;$n=strlen($sql);
    for($i=0;$i<$n;$i++){
        $c=$sql[$i];$next=$sql[$i+1]??'';
        if($line){if($c==="\n"){$line=false;$part.="\n";}continue;}
        if($block){if($c==='*'&&$next==='/'){$block=false;$i++;}continue;}
        if($quote!==null){$part.=$c;if($c==='\\'&&$i+1<$n){$part.=$sql[++$i];continue;}if($c===$quote){if($next===$quote){$part.=$next;$i++;}else{$quote=null;}}continue;}
        if(($c==='-'&&$next==='-'&&ctype_space($sql[$i+2]??' '))||$c==='#'){$line=true;if($c==='-')$i++;continue;}
        if($c==='/'&&$next==='*'){$block=true;$i++;continue;}
        if(in_array($c,["'",'"','`'],true)){$quote=$c;$part.=$c;continue;}
        if($c===';'){if(trim($part)!=='')$statements[]=trim($part);$part='';}else{$part.=$c;}
    }
    if($quote!==null||$block)throw new RuntimeException('Malformed bundled SQL');
    if(trim($part)!=='')$statements[]=trim($part);return $statements;
}
