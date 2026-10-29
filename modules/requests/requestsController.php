<?php
class RequestsController {
    private function companyId(): int {
        $cid=Auth::companyId();
        if(!$cid) forbidden();
        return $cid;
    }

    private function hostEmployees(int $cid): array {
        return DB::fetchAll(
            "SELECT id,full_name,phone,position,department
             FROM users
             WHERE company_id=? AND is_active=1
             ORDER BY full_name",
            [$cid]
        );
    }

    private function visitorValue(array $p, string $field, int $index, mixed $default=''): mixed {
        return $p['visitors'][$field][$index] ?? $default;
    }

    private function saveVisitor(int $requestId, array $p, int $index): int {
        return DB::insert(
            "INSERT INTO pass_request_visitors
             (request_id,visitor_type,last_name,first_name,middle_name,organization_name,
              organization_inn,position,phone,document_type,document_name,passport_series,
              passport_number,passport_issued_by,passport_issue_date,passport_dept_code,
              document_country,document_expiry_date,document_categories,birth_date,comment)
             VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)",
            [
                $requestId,
                $this->visitorValue($p,'visitor_type',$index,'org_rep'),
                trim((string)$this->visitorValue($p,'last_name',$index)),
                trim((string)$this->visitorValue($p,'first_name',$index)),
                trim((string)$this->visitorValue($p,'middle_name',$index)),
                trim((string)$this->visitorValue($p,'organization_name',$index)),
                trim((string)$this->visitorValue($p,'organization_inn',$index)),
                trim((string)$this->visitorValue($p,'position',$index)),
                trim((string)$this->visitorValue($p,'phone',$index)),
                $this->visitorValue($p,'document_type',$index,'Паспорт РФ'),
                trim((string)$this->visitorValue($p,'document_name',$index)),
                trim((string)$this->visitorValue($p,'passport_series',$index)),
                trim((string)$this->visitorValue($p,'passport_number',$index)),
                trim((string)$this->visitorValue($p,'passport_issued_by',$index)),
                $this->visitorValue($p,'passport_issue_date',$index) ?: null,
                trim((string)$this->visitorValue($p,'passport_dept_code',$index)),
                trim((string)$this->visitorValue($p,'document_country',$index)),
                $this->visitorValue($p,'document_expiry_date',$index) ?: null,
                trim((string)$this->visitorValue($p,'document_categories',$index)),
                $this->visitorValue($p,'birth_date',$index) ?: null,
                trim((string)$this->visitorValue($p,'comment',$index)),
            ]
        );
    }

    private function myWhere(): array {
        $cid = $this->companyId();
        if(Auth::can('request.view_all')) return ["company_id=?",$cid];
        return ["company_id=? AND initiator_id=?", $cid, Auth::id()];
    }

    private function validateRequest(array $p, int $cid, bool $complete=true): ?string {
        foreach($p as $field=>$value){
            if(in_array($field,['visitors','vehicles'],true)){
                if(!is_array($value)) return 'Некорректная структура данных формы';
                foreach($value as $values){if(!is_array($values))return 'Некорректная структура данных формы';foreach($values as $item)if(!is_scalar($item)&&$item!==null)return 'Некорректная структура данных формы';}
            }elseif(!is_scalar($value)&&$value!==null){return 'Некорректная структура данных формы';}
        }
        if(count($p['visitors']['last_name']??[])>100 || count($p['vehicles']['plate_number']??[])>100)return 'В одной заявке допускается не более 100 посетителей и автомобилей';
        foreach(['host_employee_name'=>[255,'Принимающее лицо'],'host_employee_phone'=>[50,'Телефон принимающего'],'host_employee_position'=>[150,'Должность принимающего'],'host_employee_department'=>[180,'Подразделение принимающего'],'destination_info'=>[255,'Место назначения'],'purpose'=>[null,'Цель визита'],'additional_info'=>[null,'Дополнительная информация']] as $field=>[$limit,$label]){
            if($error=business_text_error($p[$field]??'',$label,$limit))return $error;
        }
        foreach(($p['visitors']??[]) as $values)foreach(array_keys($values) as $key)if(!is_int($key) && !ctype_digit((string)$key))return 'Некорректный индекс посетителя';
        if(isset($p['action'])&&!in_array($p['action'],['draft','save','submit'],true))return 'Неизвестное действие формы';
        $branchId = (int)($p['branch_id'] ?? 0);
        $checkpointId = (int)($p['checkpoint_id'] ?? 0);
        $buildingId = (int)($p['building_id'] ?? 0);
        $roomId = (int)($p['room_id'] ?? 0);
        if (!in_array($p['pass_type'] ?? '', ['single', 'multi'], true)) {
            return 'Выберите корректный тип пропуска';
        }
        if (!in_array($p['access_type'] ?? '', ['pedestrian', 'vehicle', 'combined'], true)) {
            return 'Выберите корректный тип доступа';
        }
        if (!$branchId || !DB::fetch(
            "SELECT id FROM branches WHERE id=? AND company_id=? AND is_active=1",
            [$branchId, $cid]
        )) {
            return 'Выбран недоступный филиал';
        }
        $checkpoint = $checkpointId ? DB::fetch(
            "SELECT id,type FROM checkpoints
             WHERE id=? AND company_id=? AND branch_id=? AND is_active=1",
            [$checkpointId, $cid, $branchId]
        ) : null;
        if (!$checkpoint) {
            return 'Выбран недоступный КПП';
        }
        $accessType=$p['access_type'];
        if($accessType==='pedestrian' && !in_array($checkpoint['type'],['pedestrian','combined'],true)){
            return 'Для пешехода выберите пешеходный или универсальный КПП';
        }
        if(in_array($accessType,['vehicle','combined'],true)
            && !in_array($checkpoint['type'],['vehicle','combined'],true)){
            return 'Для автомобиля выберите автомобильный или универсальный КПП';
        }
        if ($buildingId && !DB::fetch(
            "SELECT id FROM buildings
             WHERE id=? AND company_id=? AND branch_id=? AND is_active=1",
            [$buildingId, $cid, $branchId]
        )) {
            return 'Выбрано недоступное здание';
        }
        if ($roomId && (!$buildingId || !DB::fetch(
            "SELECT r.id FROM rooms r
             JOIN buildings b ON b.id=r.building_id
             WHERE r.id=? AND r.building_id=? AND b.company_id=? AND r.is_active=1",
            [$roomId, $buildingId, $cid]
        ))) {
            return 'Выбран недоступный кабинет';
        }
        if($error=business_period_error($p,$complete)) return $error;
        if ($complete && (trim($p['purpose'] ?? '') === '' || trim($p['host_employee_name'] ?? '') === '')) {
            return 'Укажите цель визита и принимающее лицо';
        }
        $hostEmployeeId=(int)($p['host_employee_id']??0);
        if($hostEmployeeId && !DB::fetch(
            "SELECT id FROM users WHERE id=? AND company_id=? AND is_active=1",
            [$hostEmployeeId,$cid]
        )){
            return 'Выбран недоступный принимающий сотрудник';
        }
        $hasVisitor = false; $visitorKeys=[];
        foreach (($p['visitors']['last_name'] ?? []) as $i => $lastName) {
            if (trim((string)$lastName) === '') {
                foreach(($p['visitors']??[]) as $field=>$values){
                    if(in_array($field,['client_id','visitor_type','document_type'],true))continue;
                    if(trim((string)($values[$i]??''))!=='')return 'Для каждого заполненного посетителя укажите фамилию';
                }
                continue;
            }
            if(!in_array((string)$this->visitorValue($p,'visitor_type',$i,'org_rep'),['org_rep','individual','ip','driver','courier','contractor','other'],true))return 'Выберите корректный тип посетителя';
            foreach(['last_name'=>[100,'Фамилия посетителя'],'first_name'=>[100,'Имя посетителя'],'middle_name'=>[100,'Отчество посетителя'],'organization_name'=>[255,'Организация посетителя'],'organization_inn'=>[20,'ИНН посетителя'],'position'=>[100,'Должность посетителя'],'phone'=>[50,'Телефон посетителя'],'document_type'=>[50,'Тип документа'],'document_name'=>[150,'Название документа'],'passport_series'=>[10,'Серия документа'],'passport_number'=>[20,'Номер документа'],'passport_dept_code'=>[10,'Код подразделения'],'document_country'=>[100,'Страна выдачи'],'document_categories'=>[100,'Категории документа'],'passport_issued_by'=>[null,'Кем выдан документ'],'comment'=>[null,'Комментарий к посетителю']] as $field=>[$limit,$label]){
                if($error=business_text_error($this->visitorValue($p,$field,$i),$label,$limit))return $error;
            }
            $clientKey=(string)($p['visitors']['client_id'][$i]??('row_'.$i));
            if(!preg_match('/^[a-zA-Z0-9_-]{1,80}$/D',$clientKey)||isset($visitorKeys[$clientKey]))return 'Некорректный идентификатор посетителя';
            $visitorKeys[$clientKey]=true;
            foreach(['birth_date','passport_issue_date','document_expiry_date'] as $field){$value=$this->visitorValue($p,$field,$i);if($value!==''&&$value!==null&&!business_valid_date($value))return 'Укажите существующую дату в документе посетителя';}
            $issued=$this->visitorValue($p,'passport_issue_date',$i);$expiry=$this->visitorValue($p,'document_expiry_date',$i);$birth=$this->visitorValue($p,'birth_date',$i);
            if($issued && $issued>date('Y-m-d'))return 'Дата выдачи документа не может быть в будущем';
            if($birth && ($birth>date('Y-m-d') || ($issued && $issued<$birth)))return 'Проверьте дату рождения и дату выдачи документа';
            if($expiry && (($issued && $expiry<$issued)||($complete && $expiry<(($p['date_to']??'')?:$p['date_from']))))return 'Документ должен действовать весь период посещения';
            if ($complete && trim((string)($p['visitors']['first_name'][$i] ?? '')) === '') {
                return 'Для каждого посетителя укажите имя и фамилию';
            }
            if($complete){
                $documentType=(string)$this->visitorValue($p,'document_type',$i,'');
                $documentNumber=trim((string)$this->visitorValue($p,'passport_number',$i));
                $documentSeries=trim((string)$this->visitorValue($p,'passport_series',$i));
                $issueDate=(string)$this->visitorValue($p,'passport_issue_date',$i);
                if(!in_array($documentType,['Паспорт РФ','Загранпаспорт','Водительское удостоверение','Иное'],true)){
                    return 'Выберите корректный тип документа для каждого посетителя';
                }
                if($documentNumber==='') return 'Укажите номер документа для каждого посетителя';
                if($documentType==='Паспорт РФ' && $documentSeries===''){
                    return 'Для паспорта РФ укажите серию';
                }
                if($issueDate==='') return 'Укажите дату выдачи документа для каждого посетителя';
                if($documentType==='Загранпаспорт'){
                    if(trim((string)$this->visitorValue($p,'document_country',$i))===''){
                        return 'Для загранпаспорта укажите страну выдачи';
                    }
                    if(!$this->visitorValue($p,'document_expiry_date',$i)){
                        return 'Для загранпаспорта укажите срок действия';
                    }
                }
                if($documentType==='Водительское удостоверение'
                    && !$this->visitorValue($p,'document_expiry_date',$i)){
                    return 'Для водительского удостоверения укажите срок действия';
                }
                if($documentType==='Иное'
                    && trim((string)$this->visitorValue($p,'document_name',$i))===''){
                    return 'Для иного документа укажите его название';
                }
            }
            $hasVisitor = true;
        }
        if ($complete && !$hasVisitor) return 'Добавьте хотя бы одного посетителя';
        if ($complete && in_array($p['access_type'], ['vehicle', 'combined'], true)) {
            $plates = array_filter(
                array_map('trim', $p['vehicles']['plate_number'] ?? []),
                fn($v) => $v !== ''
            );
            if (!$plates) return 'Для транспортного доступа добавьте автомобиль';
        }
        foreach(($p['vehicles']['plate_number']??[]) as $i=>$plate){
            if(trim((string)$plate)===''){
                foreach(['driver_client_id','brand','model','color','trailer_number','organization_name','cargo_description','comment'] as $field){
                    if(trim((string)($p['vehicles'][$field][$i]??''))!=='')return 'Укажите государственный номер для каждого заполненного автомобиля';
                }
                continue;
            }
            if($p['access_type']==='pedestrian')return 'Для пешеходного доступа уберите автомобили или выберите транспортный тип доступа';
            if($error=business_text_error($plate,'Государственный номер',30))return $error;
            if(!in_array((string)($p['vehicles']['vehicle_type'][$i]??'Легковой'),['Легковой','Грузовой','Спецтехника','Автобус','Мотоцикл'],true))return 'Выберите корректный тип транспортного средства';
            foreach(['brand'=>[100,'Марка автомобиля'],'model'=>[100,'Модель автомобиля'],'color'=>[50,'Цвет автомобиля'],'trailer_number'=>[30,'Номер прицепа'],'comment'=>[null,'Комментарий к автомобилю'],'organization_name'=>[255,'Организация автомобиля'],'cargo_description'=>[null,'Описание груза']] as $field=>[$limit,$label]){
                if($error=business_text_error($p['vehicles'][$field][$i]??'',$label,$limit))return $error;
            }

            $key=(string)($p['vehicles']['driver_client_id'][$i]??('row_'.($p['vehicles']['driver_index'][$i]??'')));
            if(!isset($visitorKeys[$key]))return 'Для каждого автомобиля выберите действующего посетителя-водителя';
        }
        return null;
    }

    public function validateStored(array $request, int $cid): ?string {
        $visitors=DB::fetchAll("SELECT * FROM pass_request_visitors WHERE request_id=? ORDER BY id",[$request['id']]);
        $request['visitors']=[];
        foreach($visitors as $i=>$visitor)foreach($visitor as $field=>$value)$request['visitors'][$field][$i]=$value;
        $request['visitors']['client_id']=array_map(fn($v)=>'saved_'.$v['id'],$visitors);
        $cars=DB::fetchAll("SELECT * FROM pass_request_vehicles WHERE request_id=?",[$request['id']]);
        $request['vehicles']=[];
        foreach($cars as $i=>$car)foreach($car as $field=>$value)$request['vehicles'][$field][$i]=$value;
        $request['vehicles']['driver_client_id']=array_map(fn($v)=>'saved_'.$v['driver_visitor_id'],$cars);
        return $this->validateRequest($request,$cid);
    }

    private function lockedRequest(int $id, int $cid, array $allowed): array {
        $request=DB::fetch("SELECT * FROM pass_requests WHERE id=? AND company_id=? FOR UPDATE",[$id,$cid]);
        if(!$request || !in_array($request['status'],$allowed,true))throw new DomainException('Заявка уже обработана или недоступна');
        if(!Auth::isCompanyAdmin() && (int)$request['initiator_id']!==Auth::id())throw new DomainException('Заявка недоступна');
        return $request;
    }

    public function index(): void {
        Auth::requirePermission('request.create');
        $cid = $this->companyId();
        $status = query_text('status', '', 30);
        $search = query_text('q');
        $where = Auth::can('request.view_all') ? "pr.company_id=?" : "pr.company_id=? AND pr.initiator_id=?";
        $params = Auth::can('request.view_all') ? [$cid] : [$cid, Auth::id()];
        if($status) { $where .= " AND pr.status=?"; $params[] = $status; }
        if($search) { $where .= " AND (pr.request_number LIKE ? OR pr.purpose LIKE ? OR pr.host_employee_name LIKE ?)"; $params = array_merge($params, ["%$search%","%$search%","%$search%"]); }
        $total = DB::fetch("SELECT COUNT(*) c FROM pass_requests pr WHERE $where", $params)['c'];
        ['perPage'=>$perPage,'page'=>$page,'offset'=>$offset] = table_page('requests', (int)$total);
        $requests = DB::fetchAll("SELECT pr.*,u.full_name as initiator_name,b.name as branch_name FROM pass_requests pr LEFT JOIN users u ON pr.initiator_id=u.id LEFT JOIN branches b ON pr.branch_id=b.id WHERE $where ORDER BY pr.created_at DESC,pr.id DESC LIMIT $perPage OFFSET $offset", $params);
        $pageTitle = Auth::can('request.view_all') ? 'Заявки компании' : 'Мои заявки';
        include __DIR__.'/../../views/requests/list.php';
    }

    public function create_form(): void {
        Auth::requirePermission('request.create');
        $cid = $this->companyId();
        $branches    = DB::fetchAll("SELECT * FROM branches WHERE company_id=? AND is_active=1 ORDER BY name",[$cid]);
        $checkpoints = DB::fetchAll("SELECT * FROM checkpoints WHERE company_id=? AND is_active=1 ORDER BY name",[$cid]);
        $buildings   = DB::fetchAll("SELECT * FROM buildings WHERE company_id=? AND is_active=1 ORDER BY name",[$cid]);
        $rooms       = DB::fetchAll("SELECT r.* FROM rooms r JOIN buildings b ON r.building_id=b.id WHERE b.company_id=? AND r.is_active=1 ORDER BY r.name",[$cid]);
        $purposes    = DB::fetchAll("SELECT * FROM visit_purposes WHERE (company_id=? OR company_id IS NULL) AND is_active=1 ORDER BY name",[$cid]);
        $hostEmployees = $this->hostEmployees($cid);
        $copyFrom = null; $copyVisitors = []; $copyVehicles = [];
        $restoredForm=request_form_restore('create');
        if($restoredForm){$copyFrom=$restoredForm+['request_number'=>null];$copyVisitors=request_form_rows($restoredForm,'visitors');$copyVehicles=request_form_rows($restoredForm,'vehicles');}
        $pageTitle = 'Новая заявка';
        include __DIR__.'/../../views/requests/create.php';
    }

    public function create(): void {
        Auth::requirePermission('request.create');
        csrf_check();
        $cid = $this->companyId();
        $p = $_POST + ['checkpoint_id'=>'','purpose'=>'','host_employee_id'=>'','host_employee_name'=>'','host_employee_phone'=>'','building_id'=>'','room_id'=>'','destination_info'=>'','date_to'=>'','time_from'=>'','time_to'=>''];
        $action = $p['action'] ?? 'draft';
        if($action==='submit')Auth::requirePermission('request.submit');
        if ($error = $this->validateRequest($p, $cid, $action === 'submit')) {
            request_form_remember('create',$p);
            flash('error', $error);
            redirect('/requests/create');
        }
        $status = ($action === 'submit') ? 'pending' : 'draft';
        $number = null;
        $pdo=DB::getInstance();
        $pdo->beginTransaction();
        try {
        $rid = DB::insert(
            "INSERT INTO pass_requests (company_id,branch_id,checkpoint_id,initiator_id,request_number,pass_type,access_type,purpose,host_employee_id,host_employee_name,host_employee_phone,host_employee_position,host_employee_department,building_id,room_id,destination_info,date_from,date_to,time_from,time_to,status,additional_info,submitted_at) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)",
            [$cid,$p['branch_id'],$p['checkpoint_id']?:null,Auth::id(),$number,$p['pass_type'],$p['access_type'],$p['purpose'],$p['host_employee_id']?:null,$p['host_employee_name'],$p['host_employee_phone'],$p['host_employee_position']??null,$p['host_employee_department']??null,$p['building_id']?:null,$p['room_id']?:null,$p['destination_info'],$p['date_from'],$p['date_to']?:$p['date_from'],$p['time_from']?:null,$p['time_to']?:null,$status,$p['additional_info']??null, $status==='pending'?date('Y-m-d H:i:s'):null]
        );
        if ($status === 'pending') {
            $number = generate_number('ЗАЯ', $rid);
            DB::execute("UPDATE pass_requests SET request_number=? WHERE id=?", [$number, $rid]);
        }
        // Посетители
        $visitorIds = [];
        $lastNames = $p['visitors']['last_name'] ?? [];
        foreach($lastNames as $i => $ln) {
            if(trim((string)$ln)==='') continue;
            $visitorIds[(string)($p['visitors']['client_id'][$i] ?? ('row_'.$i))] = $this->saveVisitor($rid,$p,$i);
        }
        // Транспорт
        $plates = $p['vehicles']['plate_number'] ?? [];
        foreach($plates as $i => $plate) {
            if(trim((string)$plate)==='') continue;
            $driverKey=(string)($p['vehicles']['driver_client_id'][$i] ?? ('row_'.($p['vehicles']['driver_index'][$i]??'')));
            DB::execute("INSERT INTO pass_request_vehicles (request_id,driver_visitor_id,plate_number,vehicle_type,brand,model,color,organization_name,cargo_description,trailer_number,comment) VALUES (?,?,?,?,?,?,?,?,?,?,?)",
                [$rid,$visitorIds[$driverKey] ?? null,$plate,$p['vehicles']['vehicle_type'][$i]??'Легковой',$p['vehicles']['brand'][$i]??'',$p['vehicles']['model'][$i]??'',$p['vehicles']['color'][$i]??'',$p['vehicles']['organization_name'][$i]??'',$p['vehicles']['cargo_description'][$i]??'',trim((string)($p['vehicles']['trailer_number'][$i]??''))?:null,$p['vehicles']['comment'][$i]??null]);
        }
        DB::execute("INSERT INTO pass_request_history (request_id,user_id,action,new_status) VALUES (?,?,?,?)",[$rid,Auth::id(),$status==='pending'?'Отправлена на согласование':'Создана как черновик',$status]);
        Auth::audit('request.create','pass_request',$rid);
        if($status === 'pending') {
            // Уведомить согласующих
            $approvers = DB::fetchAll("SELECT id FROM users WHERE company_id=? AND role_id=(SELECT id FROM roles WHERE company_id=? AND code='approver' LIMIT 1)",[$cid,$cid]);
            foreach($approvers as $ap) {
                DB::execute("INSERT INTO notifications (company_id,user_id,title,body,type,related_type,related_id) VALUES (?,?,?,?,?,?,?)",[$cid,$ap['id'],"Новая заявка $number","Поступила заявка от ".Auth::user()['full_name'],'info','request',$rid]);
            }
        }
        $pdo->commit();
        } catch(Throwable $e) {
            if($pdo->inTransaction()) $pdo->rollBack();
            throw $e;
        }
        flash('success','Заявка '.($status==='pending'?'отправлена на согласование':'сохранена как черновик'));
        redirect('/requests/view?id='.$rid);
    }

    public function submit(): void {
        Auth::requirePermission('request.submit');csrf_check();
        $id=post_id('id');$cid=$this->companyId();
        try {
            DB::transaction(function()use($id,$cid){
                $req=$this->lockedRequest($id,$cid,['draft','revision']);
                if($error=$this->validateStored($req,$cid))throw new DomainException($error);
                $number=$req['request_number']?:generate_number('ЗАЯ',$id);
                DB::execute("UPDATE pass_requests SET status='pending',request_number=?,submitted_at=NOW(),updated_at=NOW() WHERE id=?",[$number,$id]);
                DB::execute("INSERT INTO pass_request_history(request_id,user_id,action,old_status,new_status)VALUES(?,?,?,?,?)",[$id,Auth::id(),'Отправлена на согласование',$req['status'],'pending']);
                $approvers=DB::fetchAll("SELECT u.id FROM users u JOIN roles r ON r.id=u.role_id WHERE u.company_id=? AND u.is_active=1 AND r.code='approver'",[$cid]);
                foreach($approvers as $ap)DB::execute("INSERT INTO notifications(company_id,user_id,title,body,type,related_type,related_id)VALUES(?,?,?,?,?,?,?)",[$cid,$ap['id'],"Новая заявка $number",'Поступила заявка на согласование','info','request',$id]);
                Auth::audit('request.submit','pass_request',$id);
            });
            flash('success','Заявка отправлена на согласование');
        }catch(DomainException $e){flash('error',$e->getMessage());}
        redirect('/requests/view?id='.$id);
    }

    public function edit_form(): void {
        Auth::requirePermission('request.edit_own');
        $id  = query_id('id');
        $cid = $this->companyId();
        $req = DB::fetch("SELECT * FROM pass_requests WHERE id=? AND company_id=?", [$id, $cid]);
        if (!$req) { flash('error', 'Заявка не найдена'); redirect(table_return('requests','/requests')); }
        if (!in_array($req['status'], ['draft', 'revision'])) { flash('error', 'Нельзя редактировать заявку в статусе «' . $req['status'] . '»'); redirect('/requests/view?id=' . $id); }
        // Инициатор — только свою; company_admin — любую
        if (!Auth::can('request.view_all') && $req['initiator_id'] != Auth::id()) { forbidden(); }
        $branches    = DB::fetchAll("SELECT * FROM branches WHERE company_id=? AND is_active=1 ORDER BY name", [$cid]);
        $checkpoints = DB::fetchAll("SELECT * FROM checkpoints WHERE company_id=? AND is_active=1 ORDER BY name", [$cid]);
        $buildings   = DB::fetchAll("SELECT * FROM buildings WHERE company_id=? AND is_active=1 ORDER BY name", [$cid]);
        $rooms       = DB::fetchAll("SELECT r.* FROM rooms r JOIN buildings b ON r.building_id=b.id WHERE b.company_id=? AND r.is_active=1 ORDER BY r.name", [$cid]);
        $purposes    = DB::fetchAll("SELECT * FROM visit_purposes WHERE (company_id=? OR company_id IS NULL) AND is_active=1 ORDER BY name", [$cid]);
        $hostEmployees = $this->hostEmployees($cid);
        $visitors    = DB::fetchAll("SELECT * FROM pass_request_visitors WHERE request_id=?", [$id]);
        $vehicles    = DB::fetchAll("SELECT * FROM pass_request_vehicles WHERE request_id=?", [$id]);
        $restoredForm=request_form_restore('edit-'.$id);
        if($restoredForm){$req=array_replace($req,$restoredForm);$visitors=request_form_rows($restoredForm,'visitors');$vehicles=request_form_rows($restoredForm,'vehicles');}
        $pageTitle   = 'Редактировать заявку';
        include __DIR__ . '/../../views/requests/edit.php';
    }

    /** Сохранение редактирования */
    public function edit(): void {
        Auth::requirePermission('request.edit_own');
        csrf_check();
        $id  = post_id('id');
        $cid = $this->companyId();
        $req = DB::fetch("SELECT * FROM pass_requests WHERE id=? AND company_id=?", [$id, $cid]);
        if (!$req || !in_array($req['status'], ['draft', 'revision'])) { flash('error', 'Нельзя изменить'); redirect(table_return('requests','/requests')); }
        if (!Auth::isCompanyAdmin() && $req['initiator_id'] != Auth::id()) { forbidden(); }
        $p = $_POST + ['checkpoint_id'=>'','purpose'=>'','host_employee_id'=>'','host_employee_name'=>'','host_employee_phone'=>'','building_id'=>'','room_id'=>'','destination_info'=>'','date_to'=>'','time_from'=>'','time_to'=>''];
        $action    = $p['action'] ?? 'save';
        if($action==='submit')Auth::requirePermission('request.submit');
        if ($error = $this->validateRequest($p, $cid, $action === 'submit')) {
            request_form_remember('edit-'.$id,$p);
            flash('error', $error);
            redirect('/requests/edit?id=' . $id);
        }
        $newStatus = ($action === 'submit') ? 'pending' : $req['status'];
        $number    = $req['request_number'];
        if ($newStatus === 'pending' && !$number) $number = generate_number('ЗАЯ', $id);
        $submittedSql = ($newStatus === 'pending') ? 'NOW()' : 'submitted_at';
        $pdo=DB::getInstance();
        $pdo->beginTransaction();
        try {
        $locked=DB::fetch("SELECT * FROM pass_requests WHERE id=? AND company_id=? FOR UPDATE",[$id,$cid]);
        if(!$locked || !in_array($locked['status'],['draft','revision'],true))throw new DomainException('Заявка уже обработана; изменения не сохранены');
        if(!Auth::isCompanyAdmin() && (int)$locked['initiator_id']!==Auth::id())throw new DomainException('Заявка недоступна');
        $req=$locked;
        $newStatus=($action==='submit')?'pending':$req['status'];
        $number=$req['request_number']?:($newStatus==='pending'?generate_number('ЗАЯ',$id):null);
        DB::execute(
            "UPDATE pass_requests SET branch_id=?,checkpoint_id=?,pass_type=?,access_type=?,purpose=?,host_employee_id=?,host_employee_name=?,host_employee_phone=?,host_employee_position=?,host_employee_department=?,building_id=?,room_id=?,destination_info=?,date_from=?,date_to=?,time_from=?,time_to=?,additional_info=?,status=?,request_number=?,submitted_at=$submittedSql,updated_at=NOW() WHERE id=?",
            [$p['branch_id'],$p['checkpoint_id']?:null,$p['pass_type'],$p['access_type'],$p['purpose'],$p['host_employee_id']?:null,$p['host_employee_name'],$p['host_employee_phone'],$p['host_employee_position']??null,$p['host_employee_department']??null,$p['building_id']?:null,$p['room_id']?:null,$p['destination_info']?:null,$p['date_from'],$p['date_to']?:$p['date_from'],$p['time_from']?:null,$p['time_to']?:null,$p['additional_info']??null,$newStatus,$number,$id]
        );
        // Сначала удаляем транспорт: он ссылается на посетителя-водителя.
        DB::execute("DELETE FROM pass_request_vehicles WHERE request_id=?", [$id]);
        DB::execute("DELETE FROM pass_request_visitors WHERE request_id=?", [$id]);
        $visitorIds = [];
        foreach ($p['visitors']['last_name'] ?? [] as $i => $ln) {
            if(trim((string)$ln)==='') continue;
            $visitorIds[(string)($p['visitors']['client_id'][$i] ?? ('row_'.$i))] = $this->saveVisitor($id,$p,$i);
        }
        // Обновляем транспорт
        foreach ($p['vehicles']['plate_number'] ?? [] as $i => $plate) {
            if(trim((string)$plate)==='') continue;
            $driverKey=(string)($p['vehicles']['driver_client_id'][$i] ?? ('row_'.($p['vehicles']['driver_index'][$i]??'')));
            DB::execute("INSERT INTO pass_request_vehicles (request_id,driver_visitor_id,plate_number,vehicle_type,brand,model,color,organization_name,cargo_description,trailer_number,comment) VALUES (?,?,?,?,?,?,?,?,?,?,?)",
                [$id,$visitorIds[$driverKey] ?? null,$plate,$p['vehicles']['vehicle_type'][$i]??'Легковой',$p['vehicles']['brand'][$i]??'',$p['vehicles']['model'][$i]??'',$p['vehicles']['color'][$i]??'',$p['vehicles']['organization_name'][$i]??'',$p['vehicles']['cargo_description'][$i]??'',trim((string)($p['vehicles']['trailer_number'][$i]??''))?:null,$p['vehicles']['comment'][$i]??null]);
        }
        DB::execute("INSERT INTO pass_request_history (request_id,user_id,action,old_status,new_status) VALUES (?,?,?,?,?)", [$id, Auth::id(), $action==='submit'?'Изменена и отправлена':'Отредактирована', $req['status'], $newStatus]);
        Auth::audit('request.edit', 'pass_request', $id);
        if ($newStatus === 'pending') {
            $approvers = DB::fetchAll("SELECT id FROM users WHERE company_id=? AND role_id=(SELECT id FROM roles WHERE company_id=? AND code='approver' LIMIT 1)", [$cid, $cid]);
            foreach ($approvers as $ap) DB::execute("INSERT INTO notifications (company_id,user_id,title,body,type,related_type,related_id) VALUES (?,?,?,?,?,?,?)", [$cid,$ap['id'],"Заявка $number изменена и отправлена","Инициатор обновил заявку",'info','request',$id]);
        }
        $pdo->commit();
        } catch(Throwable $e) {
            if($pdo->inTransaction()) $pdo->rollBack();
            if($e instanceof DomainException){request_form_remember('edit-'.$id,$p);flash('error',$e->getMessage());redirect('/requests/edit?id='.$id);}
            throw $e;
        }
        flash('success', $action==='submit' ? 'Заявка сохранена и отправлена на согласование' : 'Заявка сохранена');
        redirect('/requests/view?id=' . $id);
    }

    /** Отозвать заявку из согласования (pending → draft) */
    public function recall(): void {
        Auth::requirePermission('request.submit');csrf_check();
        $id=post_id('id');$cid=$this->companyId();
        try{
            DB::transaction(function()use($id,$cid){
                $this->lockedRequest($id,$cid,['pending']);
                DB::execute("UPDATE pass_requests SET status='draft',updated_at=NOW() WHERE id=?",[$id]);
                DB::execute("INSERT INTO pass_request_history(request_id,user_id,action,old_status,new_status)VALUES(?,?,?,?,?)",[$id,Auth::id(),'Отозвана из согласования','pending','draft']);
                Auth::audit('request.recall','pass_request',$id);
            });
            flash('success','Заявка отозвана — можно редактировать');
        }catch(DomainException $e){flash('error',$e->getMessage());}
        redirect('/requests/view?id='.$id);
    }

    public function delete(): void {
        Auth::require();if(!Auth::isCompanyAdmin())forbidden();csrf_check();
        $id=post_id('id');$cid=$this->companyId();
        try{
            DB::transaction(function()use($id,$cid){
                $this->lockedRequest($id,$cid,['draft']);
                DB::execute('DELETE FROM pass_requests WHERE id=?',[$id]);
                Auth::audit('request.delete','pass_request',$id,'Черновик удалён администратором');
            });
            flash('success','Черновик удалён');
        }catch(DomainException $e){flash('error',$e->getMessage());}
        redirect(table_return('requests','/requests'));
    }

    public function cancel(): void {
        Auth::require();csrf_check();$id=post_id('id');$cid=$this->companyId();
        try{
            DB::transaction(function()use($id,$cid){
                $req=$this->lockedRequest($id,$cid,['draft','revision','rejected']);
                DB::execute("UPDATE pass_requests SET status='cancelled',updated_at=NOW() WHERE id=?",[$id]);
                DB::execute("INSERT INTO pass_request_history(request_id,user_id,action,old_status,new_status)VALUES(?,?,?,?,?)",[$id,Auth::id(),'Отменена',$req['status'],'cancelled']);
                Auth::audit('request.cancel','pass_request',$id);
            });
            flash('success','Заявка отменена');
        }catch(DomainException $e){flash('error',$e->getMessage());}
        redirect(table_return('requests','/requests'));
    }

    public function view(): void {
        Auth::require();
        $id = query_id('id');
        $cid = $this->companyId();
        $req = DB::fetch("SELECT pr.*,b.name as branch_name,cp.name as checkpoint_name,u.full_name as initiator_name,a.full_name as approver_name,bld.name as building_name,r.name as room_name FROM pass_requests pr LEFT JOIN branches b ON pr.branch_id=b.id LEFT JOIN checkpoints cp ON pr.checkpoint_id=cp.id LEFT JOIN users u ON pr.initiator_id=u.id LEFT JOIN users a ON pr.approver_id=a.id LEFT JOIN buildings bld ON pr.building_id=bld.id LEFT JOIN rooms r ON pr.room_id=r.id WHERE pr.id=? AND pr.company_id=?",[$id,$cid]);
        if(!$req) { flash('error','Заявка не найдена'); redirect(table_return('requests','/requests')); }
        if(!Auth::can('request.view_all') && $req['initiator_id'] != Auth::id()) { forbidden(); }
        $visitors = DB::fetchAll("SELECT * FROM pass_request_visitors WHERE request_id=?",[$id]);
        $vehicles = DB::fetchAll("SELECT * FROM pass_request_vehicles WHERE request_id=?",[$id]);
        $historyTotal=(int)DB::fetch('SELECT COUNT(*) n FROM pass_request_history WHERE request_id=?',[$id])['n'];
        ['perPage'=>$historyPerPage,'page'=>$historyPage,'offset'=>$historyOffset]=table_page('request_history',$historyTotal,10,'history_page','history_per_page');
        $history  = DB::fetchAll("SELECT h.*,u.full_name FROM pass_request_history h LEFT JOIN users u ON h.user_id=u.id WHERE h.request_id=? ORDER BY h.created_at DESC,h.id DESC LIMIT $historyPerPage OFFSET $historyOffset",[$id]);
        $pass = DB::fetch("SELECT * FROM passes WHERE request_id=? ORDER BY id DESC LIMIT 1",[$id]);
        Auth::audit('view.passport','pass_request',$id);
        $pageTitle = 'Заявка '.$req['request_number'];
        include __DIR__.'/../../views/requests/view.php';
    }

    public function copy(): void {
        Auth::requirePermission('request.create');
        $id = query_id('id');
        $cid = $this->companyId();
        $req = DB::fetch("SELECT * FROM pass_requests WHERE id=? AND company_id=?",[$id,$cid]);
        if(!$req) redirect(table_return('requests','/requests'));
        if (!Auth::isCompanyAdmin() && $req['initiator_id'] != Auth::id()) forbidden();
        // Показываем форму с предзаполненными данными
        $branches    = DB::fetchAll("SELECT * FROM branches WHERE company_id=? AND is_active=1 ORDER BY name",[$cid]);
        $checkpoints = DB::fetchAll("SELECT * FROM checkpoints WHERE company_id=? AND is_active=1 ORDER BY name",[$cid]);
        $buildings   = DB::fetchAll("SELECT * FROM buildings WHERE company_id=? AND is_active=1 ORDER BY name",[$cid]);
        $rooms       = DB::fetchAll("SELECT r.* FROM rooms r JOIN buildings b ON r.building_id=b.id WHERE b.company_id=? AND r.is_active=1 ORDER BY r.name",[$cid]);
        $purposes    = DB::fetchAll("SELECT * FROM visit_purposes WHERE (company_id=? OR company_id IS NULL) AND is_active=1 ORDER BY name",[$cid]);
        $hostEmployees = $this->hostEmployees($cid);
        $copyFrom = $req;
        $copyVisitors = DB::fetchAll("SELECT * FROM pass_request_visitors WHERE request_id=?",[$id]);
        $copyVehicles = DB::fetchAll("SELECT * FROM pass_request_vehicles WHERE request_id=?",[$id]);
        $pageTitle = 'Копия заявки';
        include __DIR__.'/../../views/requests/create.php';
    }
}
