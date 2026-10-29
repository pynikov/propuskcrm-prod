<?php
if(PHP_SAPI!=='cli'){http_response_code(404);exit;}
if(in_array('--help',$argv,true)){echo "Fresh database only. Usage: PROPUSK_ENV_FILE=/external/app.env PROPUSK_ADMIN_EMAIL=admin@example.org php bin/install.php --yes [--password-stdin]\nPassword is read from PROPUSK_ADMIN_PASSWORD or a hidden terminal prompt; never argv.\n";exit;}
$pdo=null;$locked=false;$adminPassword=null;
try{
    foreach(array_slice($argv,1) as $arg)if(!in_array($arg,['--yes','--password-stdin'],true))throw new RuntimeException('Unknown argument; passwords must not be passed on the command line');
    if(!in_array('--yes',$argv,true))throw new RuntimeException('Read docs/INSTALL.md and pass --yes for a fresh installation');
    require dirname(__DIR__).'/config/config.php';require dirname(__DIR__).'/config/checks.php';
    if(DEMO_MODE)throw new RuntimeException('Normal installation is disabled in demo mode; use the dedicated synthetic demo seeder');
    $email=trim(propusk_env('ADMIN_EMAIL'));$name=trim(propusk_env('ADMIN_NAME','Administrator'));
    if(!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($email)>100||$name===''||mb_strlen($name)>255)throw new RuntimeException('Set a valid PROPUSK_ADMIN_EMAIL and PROPUSK_ADMIN_NAME');
    $adminPassword=getenv('PROPUSK_ADMIN_PASSWORD');
    if($adminPassword===false){
        if(in_array('--password-stdin',$argv,true)){$adminPassword=rtrim((string)fgets(STDIN),"\r\n");}
        elseif(PHP_OS_FAMILY!=='Windows'&&stream_isatty(STDIN)){
            fwrite(STDERR,'First administrator password (hidden): ');$state=trim((string)shell_exec('stty -g'));
            if($state==='')throw new RuntimeException('Cannot enable hidden input; use PROPUSK_ADMIN_PASSWORD');
            shell_exec('stty -echo');try{$adminPassword=rtrim((string)fgets(STDIN),"\r\n");}finally{shell_exec('stty '.escapeshellarg($state));fwrite(STDERR,PHP_EOL);}
        }else{throw new RuntimeException('Provide PROPUSK_ADMIN_PASSWORD or --password-stdin; password arguments are not accepted');}
    }
    if(mb_strlen($adminPassword)<12||strlen($adminPassword)>72)throw new RuntimeException('Administrator password must contain at least12 characters and at most72 bytes');
    putenv('PROPUSK_ADMIN_PASSWORD');unset($_ENV['PROPUSK_ADMIN_PASSWORD'],$_SERVER['PROPUSK_ADMIN_PASSWORD']);
    propusk_prepare_storage();$checks=propusk_preflight(true);
    if(!propusk_checks_pass($checks)){echo json_encode(['ok'=>false,'checks'=>$checks],JSON_UNESCAPED_UNICODE|JSON_PRETTY_PRINT).PHP_EOL;exit(1);}
    require_once dirname(__DIR__).'/core/DB.php';$pdo=DB::getInstance();$lockName='propusk-install-'.substr(hash('sha256',DB_NAME),0,40);
    $lock=$pdo->prepare('SELECT GET_LOCK(?,0)');$lock->execute([$lockName]);if((int)$lock->fetchColumn()!==1)throw new RuntimeException('Another installer is active');$locked=true;
    if($pdo->query('SHOW TABLES')->fetchColumn()!==false)throw new RuntimeException('Refusing nonempty database. Existing installations must use reviewed migrations, never reinstall');
    $schema=file_get_contents(dirname(__DIR__).'/database/schema.sql');if(!is_string($schema))throw new RuntimeException('Bundled schema missing');
    foreach(propusk_schema_statements($schema) as $statement)$pdo->exec($statement);
    $pdo->beginTransaction();
    $role=$pdo->query("SELECT id FROM roles WHERE company_id IS NULL AND code='global_admin'")->fetchColumn();if(!$role)throw new RuntimeException('System role bootstrap failed');
    $stmt=$pdo->prepare('INSERT INTO users(company_id,role_id,full_name,email,password_hash,is_global_admin)VALUES(NULL,?,?,?,?,1)');$stmt->execute([(int)$role,$name,$email,password_hash($adminPassword,PASSWORD_BCRYPT,['cost'=>12])]);$adminId=(int)$pdo->lastInsertId();$adminPassword=null;
    $stmt=$pdo->prepare('INSERT INTO system_settings(company_id,setting_key,setting_value)VALUES(NULL,?,?)');
    foreach(['install.version'=>APP_VERSION,'install.schema.sha256'=>hash('sha256',$schema),'install.completed_at'=>gmdate('c')] as $key=>$value)$stmt->execute([$key,$value]);
    $pdo->commit();$checks=propusk_preflight(false);if(!propusk_checks_pass($checks))throw new RuntimeException('Post-install preflight failed; preserve the database and inspect bin/check.php');
    echo json_encode(['ok'=>true,'version'=>APP_VERSION,'tables'=>count($pdo->query('SHOW TABLES')->fetchAll()),'administrator_id'=>$adminId,'administrator_email'=>$email,'companies'=>0,'demo_data'=>false,'checks'=>$checks],JSON_UNESCAPED_UNICODE|JSON_PRETTY_PRINT).PHP_EOL;
}catch(Throwable $e){if($pdo instanceof PDO&&$pdo->inTransaction())$pdo->rollBack();fwrite(STDERR,'Installation stopped: '.($e instanceof PDOException?'database operation failed (SQLSTATE '.(string)$e->getCode().'); credentials are not printed':$e->getMessage()).PHP_EOL);fwrite(STDERR,"MySQL DDL is not transactional. Never erase or retry a nonempty database automatically; use a new empty database or restore a verified backup.\n");exit(1);}
finally{if($locked&&$pdo instanceof PDO){$stmt=$pdo->prepare('SELECT RELEASE_LOCK(?)');$stmt->execute([$lockName]);}$adminPassword=null;}
