<?php
/** Однократно создаёт вымышленные примеры в явно указанной пустой демонстрационной базе. Данные не сбрасывает. */
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../core/Demo.php';
$options = getopt('', ['database:', 'confirm-fresh-demo:', 'operator-credentials:']);
$database = (string)($options['database'] ?? '');
if (!Demo::enabled() || $database !== DB_NAME || !preg_match('/\A[a-zA-Z0-9]+(?:_[a-zA-Z0-9]+)*_demo(?:_[a-zA-Z0-9]+)*\z/D', $database)
    || ($options['confirm-fresh-demo'] ?? '') !== $database) {
    fwrite(STDERR, "Refused: enable DEMO_MODE and supply --database=<explicit_demo_name> --confirm-fresh-demo=<same_name>. No data changed.\n"); exit(2);
}
$operator = ['user'=>DB_USER, 'password'=>DB_PASS];
if (isset($options['operator-credentials'])) {
    $file = realpath((string)$options['operator-credentials']);
    $root = realpath(__DIR__.'/..');
    if (!$file || !is_file($file) || str_starts_with(str_replace('\\','/',$file), str_replace('\\','/',$root).'/')
        || (PHP_OS_FAMILY !== 'Windows' && (fileperms($file) & 0077) !== 0)) {
        fwrite(STDERR, "Refused: operator credentials must be private and outside document root.\n"); exit(2);
    }
    $operator = json_decode((string)file_get_contents($file), true, 8, JSON_THROW_ON_ERROR);
    if (!is_array($operator) || !is_string($operator['user'] ?? null) || !is_string($operator['password'] ?? null)) {
        fwrite(STDERR, "Invalid operator credentials format (user/password).\n"); exit(2);
    }
}
try {
    $pdo = new PDO('mysql:host='.DB_HOST.';port='.(defined('DB_PORT')?DB_PORT:3306).';dbname='.$database.';charset=utf8mb4',
        $operator['user'], $operator['password'], [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC, PDO::ATTR_EMULATE_PREPARES=>false]);
    $offset = (new DateTimeImmutable('now', new DateTimeZone(TIMEZONE)))->format('P');
    $pdo->exec('SET SESSION time_zone = ' . $pdo->quote($offset));
} catch (PDOException $e) { fwrite(STDERR, "Demo database connection failed. Credentials are not printed.\n"); exit(1); }
unset($operator);
function demo_seed_query(PDO $pdo,string $sql,array $values=[]): PDOStatement { $stmt=$pdo->prepare($sql);$stmt->execute($values);return $stmt; }
$lockName='propusk-demo-seed-'.substr(hash('sha256',$database),0,32);
if((int)demo_seed_query($pdo,'SELECT GET_LOCK(?,0)',[$lockName])->fetchColumn()!==1){fwrite(STDERR,"Another seed is running.\n");exit(3);}
$createdFiles=[];
try{
    if($pdo->query('SHOW TABLES')->fetchColumn()===false){
        require_once __DIR__.'/../config/checks.php';$schema=file_get_contents(__DIR__.'/../database/schema.sql');
        if(!is_string($schema))throw new RuntimeException('Bundled clean schema unavailable');
        foreach(propusk_schema_statements($schema) as $statement)$pdo->exec($statement);
    }
    $markers=demo_seed_query($pdo,"SELECT setting_value FROM system_settings WHERE company_id IS NULL AND setting_key='demo_dataset'")->fetchAll();
    if($markers){
        $marker=count($markers)===1?json_decode($markers[0]['setting_value'],true):null;
        if(!is_array($marker)||($marker['dataset']??'')!==Demo::DATASET||($marker['synthetic_only']??false)!==true)throw new RuntimeException('Existing marker does not identify this demo');
        echo json_encode(['ok'=>true,'already_seeded'=>true,'dataset'=>Demo::DATASET,'seeded_at'=>$marker['seeded_at']??null],JSON_UNESCAPED_UNICODE).PHP_EOL;exit(0);
    }
    $tables=['companies','users','branches','checkpoints','buildings','rooms','visit_purposes','pass_requests','passes','pass_request_visitors','pass_request_vehicles','pass_visitors','pass_vehicles','pass_events','pass_request_history','pass_request_comments','pass_request_files','audit_log','notifications','user_branch_access','user_checkpoint_access','pass_expiry_reminders','auth_login_throttle'];
    foreach($tables as $table)if((int)$pdo->query('SELECT COUNT(*) FROM `'.$table.'`')->fetchColumn()!==0)throw new RuntimeException('Refusing nonempty database');
    if((int)$pdo->query('SELECT COUNT(*) FROM roles WHERE company_id IS NOT NULL')->fetchColumn()!==0)throw new RuntimeException('Company roles already exist');
    $storage=rtrim(UPLOAD_DIR,'/\\');$root=realpath(__DIR__.'/..');
    if(!is_dir($storage)&&!mkdir($storage,0700,true))throw new RuntimeException('Cannot prepare attachment storage');
    $resolved=realpath($storage);
    if(!$resolved||is_link($storage)||str_starts_with(str_replace('\\','/',$resolved).'/',str_replace('\\','/',$root).'/'))throw new RuntimeException('Public demo storage must be outside document root');
    if(!chmod($storage,0700))throw new RuntimeException('Cannot protect attachment storage');
    $pdo->beginTransaction();
    $role=$pdo->query("SELECT id FROM roles WHERE company_id IS NULL AND code='global_admin' AND is_system=1")->fetchColumn();
    if(!$role)throw new RuntimeException('Missing global role template');
    $stmt=$pdo->prepare('INSERT INTO users(role_id,full_name,email,password_hash,is_global_admin,is_active,position,department)VALUES(?,?,?,?,1,1,?,?)');
    $stmt->execute([(int)$role,'Савельева Виктория Ивановна','global@demo.invalid',password_hash(Demo::password(),PASSWORD_BCRYPT,['cost'=>12]),'Системный администратор','Административный отдел']);$adminId=(int)$pdo->lastInsertId();
    require_once __DIR__.'/../core/InstallDemo.php';
    $seed=PropuskInstallDemo::seed($pdo,$storage,$adminId,true);$createdFiles=$seed['created_files'];
    $marker=['dataset'=>Demo::DATASET,'synthetic_only'=>true,'seeded_at'=>date(DATE_ATOM),'counts'=>$seed['counts'],'fixtures'=>$seed['fixtures']];
    demo_seed_query($pdo,'INSERT INTO system_settings(company_id,setting_key,setting_value)VALUES(NULL,?,?)',['demo_dataset',json_encode($marker,JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR)]);
    $pdo->commit();
    echo json_encode(['ok'=>true,'dataset'=>Demo::DATASET,'counts'=>$seed['counts'],'fixtures'=>$seed['fixtures']],JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR).PHP_EOL;
}catch(Throwable $error){
    if($pdo->inTransaction())$pdo->rollBack();foreach($createdFiles as $file)if(is_file($file)&&!is_link($file))@unlink($file);
    fwrite(STDERR,'Demo seed refused or failed ('.get_class($error).'). Existing data was not removed. Inspect prerequisites and schema.'.PHP_EOL);exit(1);
}finally{demo_seed_query($pdo,'SELECT RELEASE_LOCK(?)',[$lockName]);}
