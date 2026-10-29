<?php
/** Shared fictional fixtures for a fresh owned installation or the guarded public CLI seeder. */
final class PropuskInstallDemo {
    private static bool $publicDemo=false;
    private static ?string $publicHash=null;
    private static function person(int $number): array {
        $male=['Иванов','Петров','Соколов','Кузнецов','Смирнов','Морозов','Лебедев','Новиков','Волков','Соловьёв','Васильев','Медведев','Никитин','Орлов','Белов','Фёдоров'];
        $female=['Иванова','Петрова','Соколова','Кузнецова','Смирнова','Морозова','Лебедева','Новикова','Волкова','Соловьёва','Васильева','Медведева','Никитина','Орлова','Белова','Фёдорова'];
        $maleFirst=['Иван','Александр','Дмитрий','Михаил','Николай','Сергей','Андрей','Павел','Алексей','Роман','Виктор','Максим'];
        $femaleFirst=['Анна','Мария','Елена','Ольга','Анастасия','Ирина','Екатерина','Виктория','Наталья','Светлана','Татьяна','Дарья'];
        $maleMiddle=['Иванович','Александрович','Дмитриевич','Михайлович','Николаевич','Сергеевич','Андреевич','Павлович','Алексеевич','Романович','Викторович','Максимович'];
        $femaleMiddle=['Ивановна','Александровна','Дмитриевна','Михайловна','Николаевна','Сергеевна','Андреевна','Павловна','Алексеевна','Романовна','Викторовна','Максимовна'];
        $woman=$number%2===1;$last=($woman?$female:$male)[random_int(0,15)];$first=($woman?$femaleFirst:$maleFirst)[random_int(0,11)];$middle=($woman?$femaleMiddle:$maleMiddle)[random_int(0,11)];
        return ['last'=>$last,'first'=>$first,'middle'=>$middle,'name'=>$last.' '.$first.' '.$middle];
    }
    private static function phone(int $number): string {
        $digits=(string)(1000000+($number*7919)%8999999);
        return '+7 (900) '.substr($digits,0,3).'-'.substr($digits,3,2).'-'.substr($digits,5,2);
    }
    private static function exampleEmail(string $email,string $ownerEmail): string {
        if(strcasecmp($email,$ownerEmail)!==0)return $email;
        [$local,$domain]=explode('@',$email,2);
        return $local.'-example@'.$domain;
    }
    private static function profile(string $role): array {
        return match($role){
            'company_admin'=>['Администратор компании','Административный отдел'],
            'approver','extra_approver'=>['Руководитель отдела','Административный отдел'],
            'guard'=>['Инспектор службы охраны','Служба безопасности'],
            'senior_guard'=>['Старший смены охраны','Служба безопасности'],
            default=>['Менеджер по работе с партнёрами','Коммерческий отдел'],
        };
    }
    private static function catalog(): array {
        $items=[];
        foreach(['alpha'=>'Альфа','beta'=>'Бета'] as $companyKey=>$company){
            foreach(['company_admin'=>'Администратор компании','initiator'=>'Инициатор','approver'=>'Согласующий','guard'=>'Охранник','senior_guard'=>'Старший охраны'] as $role=>$label){
                $items[]=['key'=>$companyKey.'-'.$role,'company_key'=>$companyKey,'role'=>$role,'label'=>$label,'email'=>str_replace('_','-',$role).'@'.$companyKey.'.demo.invalid'];
            }
        }
        return $items;
    }
    private static function credentialHash(array $account,array &$credentials): string {
        if(self::$publicDemo)return self::$publicHash??=password_hash(Demo::password(),PASSWORD_BCRYPT,['cost'=>12]);
        $password=bin2hex(random_bytes(16));
        $credentials[]=['email'=>$account['email'],'password'=>$password,'label'=>($account['company_key']==='alpha'?'Альфа':'Бета').' · '.$account['label']];
        return password_hash($password,PASSWORD_BCRYPT,['cost'=>12]);
    }
private static function query(PDO $pdo, string $sql, array $values = []): PDOStatement { $stmt=$pdo->prepare($sql);$stmt->execute($values);return $stmt; }
private static function insert(PDO $pdo, string $table, array $row): int {
    $keys=array_keys($row);
    self::query($pdo, 'INSERT INTO `'.$table.'` (`'.implode('`,`',$keys).'`) VALUES ('.implode(',',array_fill(0,count($keys),'?')).')', array_values($row));
    return (int)$pdo->lastInsertId();
}
private static function pdf(string $scenario): string {
    $text="BT /F1 20 Tf 40 760 Td (VISIT CONFIRMATION) Tj 0 -35 Td /F1 12 Tf (".$scenario.") Tj 0 -25 Td (Example attachment. All information is fictional.) Tj ET";
    $objects=['<< /Type /Catalog /Pages 2 0 R >>','<< /Type /Pages /Kids [3 0 R] /Count 1 >>',
        '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Resources << /Font << /F1 4 0 R >> >> /Contents 5 0 R >>',
        '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>','<< /Length '.strlen($text)." >>\nstream\n".$text."\nendstream"];
    $pdf="%PDF-1.4\n";$offset=[0];foreach($objects as $i=>$object){$offset[]=strlen($pdf);$pdf.=($i+1)." 0 obj\n".$object."\nendobj\n";}
    $xref=strlen($pdf);$pdf.="xref\n0 6\n0000000000 65535 f \n";foreach(array_slice($offset,1) as $pos)$pdf.=sprintf("%010d 00000 n \n",$pos);
    return $pdf."trailer\n<< /Size 6 /Root 1 0 R >>\nstartxref\n".$xref."\n%%EOF\n";
}

    public static function seed(PDO $pdo,string $storage,int $adminId,bool $publicDemo=false): array {
        if($publicDemo&&(PHP_SAPI!=='cli'||!class_exists('Demo',false)||!Demo::enabled()))throw new RuntimeException('Public fixtures require explicitly enabled CLI demo mode');
        self::$publicDemo=$publicDemo;self::$publicHash=null;
        if(!$pdo->inTransaction())throw new RuntimeException('Training seed requires installation transaction');
        $templates=$pdo->query("SELECT * FROM roles WHERE company_id IS NULL AND is_system=1")->fetchAll(PDO::FETCH_ASSOC);
        $templateMap=[];foreach($templates as $role)$templateMap[$role['code']]=$role;
        foreach(['global_admin','company_admin','initiator','approver','guard','senior_guard'] as $code)if(!isset($templateMap[$code]))throw new RuntimeException('Missing role template');
        if((int)$pdo->query('SELECT COUNT(*) FROM companies')->fetchColumn()!==0||(int)$pdo->query('SELECT COUNT(*) FROM users')->fetchColumn()!==1)throw new RuntimeException('Training requires a new installation with one administrator');
        $emptyTables=['companies','users','branches','checkpoints','buildings','rooms','visit_purposes','pass_requests','passes','pass_request_visitors','pass_request_vehicles','pass_visitors','pass_vehicles','pass_events','pass_request_history','pass_request_comments','pass_request_files','audit_log','notifications','user_branch_access','user_checkpoint_access','pass_expiry_reminders','auth_login_throttle'];
        foreach($emptyTables as $table)if((int)$pdo->query('SELECT COUNT(*) FROM `'.$table.'`')->fetchColumn()!==($table==='users'?1:0))throw new RuntimeException('Examples require a fresh installation');
        if((int)$pdo->query('SELECT COUNT(*) FROM roles WHERE company_id IS NOT NULL')->fetchColumn()!==0)throw new RuntimeException('Company roles already exist');
        $ownerEmail=self::query($pdo,'SELECT email FROM users WHERE id=? AND company_id IS NULL AND is_global_admin=1 AND is_active=1',[$adminId])->fetchColumn();
        if(!is_string($ownerEmail))throw new RuntimeException('Installation administrator not found');
        if(!is_dir($storage)||is_link($storage)||!is_writable($storage))throw new RuntimeException('Attachment storage unavailable');
        $createdFiles=[];

    try {
    $catalog=self::catalog();$credentials=[];$ids=['companies'=>[],'users'=>[],'requests'=>[],'passes'=>[],'files'=>[]];
    $ids['users']['global']=$adminId;
    foreach(['alpha'=>'Альфа','beta'=>'Бета'] as $companyKey=>$companyName){
        $companyIndex=$companyKey==='alpha'?0:1;
        $cid=self::insert($pdo,'companies',['name'=>$companyName,'inn'=>$companyIndex?'5029164738':'7719463285','address'=>($companyIndex?'г. Ярославль':'г. Тула').', ул. Центральная, д. '.(24+$companyIndex),'phone'=>self::phone(100+$companyIndex),
            'email'=>'office@'.$companyKey.'.demo.invalid','settings'=>json_encode(['demo'=>true,'synthetic_only'=>true]),'is_active'=>1]);
        $ids['companies'][$companyKey]=$cid;$roleIds=[];
        foreach(['company_admin','initiator','approver','guard','senior_guard'] as $code){
            $role=$templateMap[$code];$rid=self::insert($pdo,'roles',['company_id'=>$cid,'code'=>$code,'name'=>$role['name'],'is_system'=>1]);$roleIds[$code]=$rid;
            self::query($pdo,'INSERT INTO role_permissions(role_id,permission_id) SELECT ?,permission_id FROM role_permissions WHERE role_id=?',[$rid,$role['id']]);
        }
        $userIds=[];$people=[];$unpublishedHash=password_hash(bin2hex(random_bytes(32)),PASSWORD_BCRYPT,['cost'=>12]);
        foreach($catalog as $account){if($account['company_key']!==$companyKey)continue;
            $account['email']=self::exampleEmail($account['email'],$ownerEmail);
            $person=self::person(count($people)+$companyIndex);if($companyKey==='alpha'&&$account['role']==='company_admin')$person['name']='Иванов Иван Иванович';
            [$position,$department]=self::profile($account['role']);$phone=self::phone(200+$companyIndex*100+count($people));
            $uid=self::insert($pdo,'users',['company_id'=>$cid,'role_id'=>$roleIds[$account['role']],'full_name'=>$person['name'],
                'email'=>$account['email'],'password_hash'=>self::credentialHash($account,$credentials),'is_active'=>1,'phone'=>$phone,'position'=>$position,'department'=>$department,'employee_number'=>sprintf('%02d-%04d',$cid,count($people)+1)]);
            $userIds[$account['role']]=$uid;$ids['users'][$account['key']]=$uid;$people[$uid]=['name'=>$person['name'],'phone'=>$phone,'position'=>$position,'department'=>$department];
        }
        for($employee=0;$employee<25;$employee++){
            $code=$employee===0?'initiator':($employee===1?'approver':($employee%2?'initiator':'approver'));
            $person=self::person($employee+$companyIndex);[$position,$department]=self::profile($code);$phone=self::phone(400+$companyIndex*100+$employee);
            $email=self::exampleEmail($employee<2?'extra-'.$code.'@'.$companyKey.'.demo.invalid':($employee===24?'inactive@'.$companyKey.'.demo.invalid':'employee-'.($employee+1).'@'.$companyKey.'.demo.invalid'),$ownerEmail);
            $uid=self::insert($pdo,'users',['company_id'=>$cid,'role_id'=>$roleIds[$code],'full_name'=>$person['name'],'email'=>$email,
                'password_hash'=>$unpublishedHash,'position'=>$position,'department'=>$department,'phone'=>$phone,'employee_number'=>sprintf('%02d-%04d',$cid,$employee+6),'is_active'=>$employee===24?0:1]);
            $people[$uid]=['name'=>$person['name'],'phone'=>$phone,'position'=>$position,'department'=>$department];
            if($employee<2){$userIds['extra_'.$code]=$uid;$ids['users'][$companyKey.'-extra_'.$code]=$uid;}
        }
        $sites=[];
        for($site=0;$site<26;$site++){
            $name=['Производственная площадка','Складской комплекс','Офисный центр','Сервисный центр'][$site%4].' №'.str_pad((string)($site+1),2,'0',STR_PAD_LEFT);
            $branch=self::insert($pdo,'branches',['company_id'=>$cid,'name'=>$name,'address'=>($companyIndex?'г. Ярославль':'г. Тула').', ул. Промышленная, д. '.($site+3),'phone'=>self::phone(1000+$companyIndex*100+$site)]);
            $cp=self::insert($pdo,'checkpoints',['company_id'=>$cid,'branch_id'=>$branch,'name'=>'Главный КПП №'.($site+1),'type'=>'combined']);
            $secondCp=self::insert($pdo,'checkpoints',['company_id'=>$cid,'branch_id'=>$branch,'name'=>'Проходная №'.($site+1),'type'=>'pedestrian']);
            $building=self::insert($pdo,'buildings',['company_id'=>$cid,'branch_id'=>$branch,'name'=>'Административный корпус №'.($site+1)]);
            $room=self::insert($pdo,'rooms',['building_id'=>$building,'name'=>'Переговорная '.(100+$site),'floor'=>(string)(1+$site%3)]);
            self::insert($pdo,'rooms',['building_id'=>$building,'name'=>'Зона приёмки '.($site+1),'floor'=>'1']);
            $sites[]=compact('branch','cp','secondCp','building','room');
        }
        foreach($people as $uid=>$person)foreach($sites as $siteIndex=>$site){
            // Regular guard sees only one assigned checkpoint; senior guard sees both branches.
            if($uid===$userIds['guard']&&$siteIndex!==0)continue;
            self::insert($pdo,'user_branch_access',['user_id'=>$uid,'branch_id'=>$site['branch']]);
            self::insert($pdo,'user_checkpoint_access',['user_id'=>$uid,'checkpoint_id'=>$site['cp']]);
            if($uid!==$userIds['guard'])self::insert($pdo,'user_checkpoint_access',['user_id'=>$uid,'checkpoint_id'=>$site['secondCp']]);
        }
        $purposes=['Деловая встреча','Доставка оборудования','Техническое обслуживание','Монтаж оборудования','Приёмка товара','Собеседование','Согласование договора','Проведение инструктажа','Сервисное обслуживание','Проверка инженерных систем','Доставка материалов','Забор документов','Плановое совещание','Консультация специалиста','Обучение сотрудников','Аудит качества','Обслуживание связи','Настройка программного обеспечения','Инвентаризация склада','Осмотр помещений','Замена расходных материалов','Пусконаладочные работы','Уборка помещений','Доставка корреспонденции','Ремонт оборудования','Проверка пожарной сигнализации','Согласование проекта','Поставка мебели','Погрузочные работы','Приём посетителей'];
        foreach($purposes as $name)self::insert($pdo,'visit_purposes',['company_id'=>$cid,'name'=>$name]);
        $scenarios=[['draft',null,'pedestrian'],['pending',null,'combined'],['revision',null,'pedestrian'],['rejected',null,'vehicle'],
            ['cancelled',null,'pedestrian'],['archived',null,'combined'],['approved','active','pedestrian'],['approved','active','combined'],
            ['approved','active','combined'],['approved','expired','combined'],['approved','revoked','pedestrian'],['approved','used','combined'],
            ['approved','active','vehicle'],['pending',null,'pedestrian']];
        for($n=0;$n<280;$n++){
            $scenario=$n%count($scenarios);[$status,$passStatus,$access]=$scenarios[$scenario];
            $siteIndex=$n%count($sites);$site=$sites[$siteIndex];$historical=in_array($passStatus,['expired','used','revoked'],true);
            $dateFrom=date('Y-m-d',strtotime($historical?'-14 days':'-2 days'));$dateTo=date('Y-m-d',strtotime($historical?'-7 days':'+'.(7+$n%54).' days'));
            $initiator=$scenario===13?$userIds['extra_initiator']:$userIds['initiator'];
            $serial=$companyIndex*280+$n+1;$number='З-'.date('Y').'-'.str_pad((string)$serial,5,'0',STR_PAD_LEFT);$host=$people[$userIds['company_admin']];$passType=$passStatus==='used'||($passStatus===null&&$n%3===0)||($passStatus==='active'&&in_array($scenario,[6,12],true))?'single':'multi';
            $request=self::insert($pdo,'pass_requests',['company_id'=>$cid,'branch_id'=>$site['branch'],'checkpoint_id'=>$site['cp'],
                'initiator_id'=>$initiator,'approver_id'=>in_array($status,['approved','rejected','revision'],true)?$userIds['approver']:null,
                'request_number'=>$number,'pass_type'=>$passType,'access_type'=>$access,
                'purpose'=>$purposes[$n%count($purposes)],
                'host_employee_id'=>$userIds['company_admin'],'host_employee_name'=>$host['name'],'host_employee_phone'=>$host['phone'],'host_employee_position'=>$host['position'],
                'host_employee_department'=>$host['department'],'building_id'=>$site['building'],'room_id'=>$site['room'],'destination_info'=>'Встреча у стойки администратора, кабинет '.(100+$siteIndex),
                'date_from'=>$dateFrom,'date_to'=>$dateTo,'time_from'=>'00:00:00','time_to'=>'23:59:59','status'=>$status,
                'additional_info'=>['Прибытие согласовано с принимающим сотрудником.','При себе необходимо иметь документ, указанный в заявке.','Разгрузка со стороны грузового въезда.','После прибытия обратиться на главный КПП.'][$n%4],
                'rejection_reason'=>$status==='rejected'?'Посещение на указанную дату не согласовано. Выберите другое время.':null,
                'revision_comment'=>$status==='revision'?'Уточните состав посетителей и номер автомобиля.':null,
                'submitted_at'=>in_array($status,['draft','cancelled','archived'],true)?null:date('Y-m-d H:i:s',strtotime($historical?'-15 days':'-3 days')),
                'approved_at'=>$status==='approved'?date('Y-m-d H:i:s',strtotime($historical?'-14 days':'-2 days')):null,
                'created_at'=>date('Y-m-d H:i:s',strtotime($historical?'-16 days':'-4 days'))]);
            $ids['requests'][$companyKey.'-'.($n+1)]=$request;$visitors=[];
            for($v=0;$v<($scenario===7?3:($access==='pedestrian'&&$n%4===0?2:1));$v++){
                $person=self::person($serial+$v);$visitorType=$access!=='pedestrian'&&$v===0?'driver':['org_rep','individual','ip','courier','contractor','other'][($n+$v)%6];
                $document=['Паспорт РФ','Загранпаспорт','Водительское удостоверение','Иное'][($n+$v)%4];
                $visitors[]=self::insert($pdo,'pass_request_visitors',['request_id'=>$request,'visitor_type'=>$visitorType,
                    'last_name'=>$person['last'],'first_name'=>$person['first'],'middle_name'=>$person['middle'],
                    'organization_name'=>['ООО «Вектор Сервис»','ООО «Горизонт Логистика»','ООО «Спектр Групп»','ООО «Северные системы»'][($n+$v)%4],
                    'organization_inn'=>(string)(7000000000+(($serial+$v)*3571)%999999999),'position'=>$visitorType==='driver'?'Водитель-экспедитор':['Инженер','Менеджер','Специалист по снабжению','Техник'][($n+$v)%4],
                    'phone'=>self::phone(2000+$serial*3+$v),'document_type'=>$document,'document_name'=>$document==='Иное'?'Служебное удостоверение':$document,
                    'passport_series'=>(string)(1000+($serial*13+$v)%8999),'passport_number'=>(string)(100000+($serial*7919+$v*17)%899999),
                    'passport_issued_by'=>'Отдел по вопросам миграции по месту регистрации','passport_issue_date'=>date('Y-m-d',strtotime('-5 years')),'passport_dept_code'=>sprintf('%03d-%03d',100+$serial%700,100+$serial%899),
                    'document_country'=>'Россия','document_expiry_date'=>in_array($document,['Загранпаспорт','Водительское удостоверение'],true)?date('Y-m-d',strtotime('+4 years')):null,
                    'document_categories'=>$document==='Водительское удостоверение'?'B, C':null,'birth_date'=>sprintf('%04d-%02d-%02d',(int)date('Y')-46+$serial%22,1+$serial%12,1+$serial%27),
                    'comment'=>['Прибывает самостоятельно.','Контактное лицо указано в заявке.','Проход в сопровождении принимающего сотрудника.'][$n%3]]);
            }
            $vehicle=null;
            if($access!=='pedestrian'){
                $models=[['Toyota','Camry'],['LADA','Vesta'],['Skoda','Octavia'],['Kia','Rio'],['ГАЗ','Газель Next'],['Hyundai','Solaris'],['Volkswagen','Transporter']];[$brand,$model]=$models[$n%count($models)];
                $letters=['А','В','Е','К','М','Н','О','Р','С','Т','У','Х'];$plate=$letters[$serial%12].(100+$serial%899).$letters[intdiv($serial,12)%12].$letters[intdiv($serial,144)%12].($companyIndex?'76':'71');
                $vehicle=self::insert($pdo,'pass_request_vehicles',['request_id'=>$request,'driver_visitor_id'=>$visitors[0],'plate_number'=>$plate,
                    'vehicle_type'=>$brand==='ГАЗ'?'Грузовой':'Легковой','brand'=>$brand,'model'=>$model,'color'=>['Серебристый','Белый','Синий','Чёрный','Красный','Серый'][$n%6],
                    'trailer_number'=>$n%5===0?'АВ'.(1000+$serial).($companyIndex?'76':'71'):null,'organization_name'=>'ООО «Горизонт Логистика»',
                    'cargo_description'=>['Офисное оборудование, 3 места.','Запасные части для планового обслуживания.','Упакованные расходные материалы, 8 коробок.','Документы по договору поставки.'][$n%4],
                    'comment'=>'Парковка и разгрузка по указанию сотрудника охраны.']);
            }
            self::insert($pdo,'pass_request_history',['request_id'=>$request,'user_id'=>$initiator,'action'=>'create','new_status'=>'draft','comment'=>'Заявка создана.','created_at'=>date('Y-m-d H:i:s',strtotime($historical?'-16 days':'-4 days'))]);
            if(in_array($status,['pending','approved','revision','rejected'],true))self::insert($pdo,'pass_request_history',['request_id'=>$request,'user_id'=>$initiator,
                'action'=>'submit','old_status'=>'draft','new_status'=>'pending','comment'=>'Направлено на согласование.','created_at'=>date('Y-m-d H:i:s',strtotime($historical?'-15 days':'-3 days'))]);
            if(in_array($status,['approved','revision','rejected'],true))self::insert($pdo,'pass_request_history',['request_id'=>$request,'user_id'=>$userIds['approver'],
                'action'=>['approved'=>'approve','revision'=>'revision','rejected'=>'reject'][$status],'old_status'=>'pending','new_status'=>$status,
                'comment'=>['approved'=>'Посещение согласовано.','revision'=>'Запрошено уточнение сведений.','rejected'=>'Посещение не согласовано.'][$status],'created_at'=>date('Y-m-d H:i:s',strtotime($historical?'-14 days':'-2 days'))]);
            if(in_array($status,['cancelled','archived'],true))self::insert($pdo,'pass_request_history',['request_id'=>$request,'user_id'=>$status==='cancelled'?$initiator:$userIds['company_admin'],
                'action'=>$status==='cancelled'?'cancel':'archive','old_status'=>'draft','new_status'=>$status,'comment'=>$status==='cancelled'?'Посещение отменено инициатором.':'Заявка перенесена в архив.','created_at'=>date('Y-m-d H:i:s',strtotime('-2 days'))]);
            self::insert($pdo,'pass_request_comments',['request_id'=>$request,'user_id'=>$userIds['approver'],'comment'=>'Просьба предупредить о прибытии за 15 минут.','created_at'=>date('Y-m-d H:i:s',strtotime($historical?'-14 days':'-2 days'))]);
            $pdf=self::pdf(date('Y').'-'.str_pad((string)$serial,5,'0',STR_PAD_LEFT).' - Visit confirmation');$stored=bin2hex(random_bytes(24)).'.pdf';$filePath=$storage.'/'.$stored;
            $handle=@fopen($filePath,'xb');if(!$handle)throw new RuntimeException('Cannot create example attachment.');$createdFiles[]=$filePath;
            try{if(!chmod($filePath,0600)||fwrite($handle,$pdf)!==strlen($pdf)||!fflush($handle))throw new RuntimeException('Cannot write example attachment.');}finally{fclose($handle);}
            $fileId=self::insert($pdo,'pass_request_files',['request_id'=>$request,'user_id'=>$initiator,'original_name'=>'Подтверждение посещения '.$number.'.pdf',
                'stored_name'=>$stored,'file_size'=>strlen($pdf),'mime_type'=>'application/pdf','description'=>'Подтверждение даты, цели и условий посещения.']);$ids['files'][$companyKey.'-'.($n+1)]=$fileId;
            if($passStatus){
                $pass=self::insert($pdo,'passes',['request_id'=>$request,'company_id'=>$cid,'branch_id'=>$site['branch'],'checkpoint_id'=>$site['cp'],
                    'pass_number'=>'ПР-'.date('Y').'-'.str_pad((string)$serial,5,'0',STR_PAD_LEFT),'pass_type'=>$passType,'access_type'=>$access,'date_from'=>$dateFrom,'date_to'=>$dateTo,
                    'time_from'=>'00:00:00','time_to'=>'23:59:59','status'=>$passStatus,'revoked_reason'=>$passStatus==='revoked'?'Посещение отменено по обращению принимающего сотрудника.':null,
                    'revoked_by'=>$passStatus==='revoked'?$userIds['company_admin']:null,'revoked_at'=>$passStatus==='revoked'?date('Y-m-d H:i:s',strtotime('-8 days')):null,
                    'created_at'=>date('Y-m-d H:i:s',strtotime($historical?'-14 days':'-2 days'))]);
                $ids['passes'][$companyKey.'-'.($n+1)]=$pass;
                foreach($visitors as $visitor)self::insert($pdo,'pass_visitors',['pass_id'=>$pass,'visitor_id'=>$visitor]);
                if($vehicle)self::insert($pdo,'pass_vehicles',['pass_id'=>$pass,'vehicle_id'=>$vehicle]);
                if(in_array($scenario,[7,8,9,11],true))foreach(array_merge(array_map(static fn($id)=>['visitor',$id],$visitors),$vehicle?[['vehicle',$vehicle]]:[]) as [$kind,$entity]){
                    foreach($scenario===7?['entry']:['entry','exit'] as $direction)self::insert($pdo,'pass_events',['pass_id'=>$pass,
                        'visitor_id'=>$kind==='visitor'?$entity:null,'vehicle_id'=>$kind==='vehicle'?$entity:null,'company_id'=>$cid,'branch_id'=>$site['branch'],
                        'checkpoint_id'=>$site['cp'],'event_type'=>$kind.'_'.$direction,'event_time'=>date('Y-m-d H:i:s',strtotime(($historical?'-8 days':'-1 day').' '.($direction==='entry'?'08:00':'08:30'))),
                        'guard_user_id'=>$siteIndex===0?$userIds['guard']:$userIds['senior_guard'],'comment'=>$direction==='entry'?'Допуск проверен, вход разрешён.':'Территория покинута.']);
                }
            }
            self::insert($pdo,'audit_log',['company_id'=>$cid,'user_id'=>$initiator,'action'=>'request.create','entity_type'=>'pass_request','entity_id'=>$request,
                'ip_address'=>'192.0.2.10','user_agent'=>'Mozilla/5.0','comment'=>'Создание заявки на посещение.','created_at'=>date('Y-m-d H:i:s',strtotime($historical?'-16 days':'-4 days'))]);
        }
        foreach($userIds as $code=>$uid)for($notice=0;$notice<30;$notice++){$read=$notice%2;self::insert($pdo,'notifications',['company_id'=>$cid,'user_id'=>$uid,
            'title'=>$read?'Карточка заявки обновлена':'Заявка ожидает внимания','body'=>'Проверьте сведения о предстоящем посещении в карточке заявки.',
            'type'=>$read?'info':'warning','is_read'=>$read,'related_type'=>'request','related_id'=>$ids['requests'][$companyKey.'-'.($code==='extra_initiator'?14:($code==='guard'?27:($code==='senior_guard'?8:2)))]]);}
    }
    $counts=[];foreach($emptyTables as $table)$counts[$table]=(int)$pdo->query('SELECT COUNT(*) FROM `'.$table.'`')->fetchColumn();
    $marker=['dataset'=>'propusk-training-1.4-readable','synthetic_only'=>true,'seeded_at'=>date(DATE_ATOM),'counts'=>$counts,'fixtures'=>$ids];
    if(!$publicDemo)self::insert($pdo,'system_settings',['company_id'=>null,'setting_key'=>'training.dataset','setting_value'=>json_encode($marker,JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR)]);

        return ['credentials'=>$credentials,'counts'=>$counts,'files'=>count($createdFiles),'fixtures'=>$ids,'created_files'=>$createdFiles];
        }catch(Throwable $error){foreach($createdFiles as $file)if(is_file($file)&&!is_link($file))@unlink($file);throw $error;}
    }
}
