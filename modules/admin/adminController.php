<?php
class AdminController {
    private function cid(){return Auth::companyId();}
    private function directoryPost(): array {
        foreach ($_POST as $value) if (!is_scalar($value) && $value!==null) {http_response_code(400);exit('Проверьте поля формы');}
        return $_POST;
    }
    private function validateTextLimits(array $fields,array $limits): void {
        foreach ($limits as $field=>[$label,$limit]) {
            $error=business_text_error($fields[$field] ?? '',$label,$limit);
            if ($error!==null) throw new InvalidArgumentException($error);
        }
        // MySQL TEXT ограничен байтами, даже когда многобайтовый адрес помещается в HTML maxlength.
        if (array_key_exists('address',$fields)) {
            $error=business_text_error($fields['address'],'Адрес');
            if ($error!==null) throw new InvalidArgumentException($error);
        }
    }
    private function saveDirectory(string $table,int $id,?int $cid,array $fields,string $entity,string $return): void {
        if (!$cid) forbidden();
        if (!in_array($table,['branches','checkpoints','buildings','visit_purposes'],true)) throw new LogicException('Unknown directory');
        try {
            if ($id<0) throw new InvalidArgumentException('Проверьте значения полей');
            $this->validateTextLimits($fields,['name'=>['Название',255],'phone'=>['Телефон',50]]);
            DB::transaction(function() use($table,$id,$cid,$fields,$entity): void {
                $old=$id ? DB::fetch("SELECT * FROM {$table} WHERE id=? AND company_id=? FOR UPDATE",[$id,$cid]) : null;
                if ($id && !$old) throw new InvalidArgumentException('Запись недоступна');
                $columns=array_keys($fields);$params=array_values($fields);
                if ($id) DB::execute("UPDATE {$table} SET ".implode(',',array_map(fn($key)=>$key.'=?',$columns)).' WHERE id=? AND company_id=?',array_merge($params,[$id,$cid]));
                else $id=DB::insert("INSERT INTO {$table} (company_id,".implode(',',$columns).') VALUES ('.implode(',',array_fill(0,count($params)+1,'?')).')',array_merge([$cid],$params));
                Auth::audit($entity.($old ? '.edit' : '.create'),$entity,$id,'', $old ? array_intersect_key($old,$fields) : [],$fields);
            });
        } catch (InvalidArgumentException $e) {flash('error',$e->getMessage());redirect(table_return(['branches'=>'abranches','checkpoints'=>'acheckpoints','buildings'=>'abuildings','visit_purposes'=>'apurposes'][$table],$return));}
    }
    // ===== USERS =====
    public function users(): void {
        Auth::requirePermission('admin.users');
        $cid = $this->cid();
        $global = Auth::isGlobalAdmin();
        $where = $global ? "(u.is_global_admin=1 OR r.code='company_admin')" : 'u.company_id=?';
        $params = $global ? [] : [$cid];
        $from = ' FROM users u LEFT JOIN roles r ON u.role_id=r.id LEFT JOIN companies c ON u.company_id=c.id';
        $total = (int)DB::fetch('SELECT COUNT(*) n'.$from.' WHERE '.$where, $params)['n'];
        ['perPage'=>$perPage,'page'=>$page,'offset'=>$offset] = table_page('ausers', $total);
        $users = DB::fetchAll("SELECT u.*,r.name role_name,r.code role_code,c.name company_name $from WHERE $where ORDER BY u.is_global_admin DESC,c.name,u.full_name,u.id LIMIT $perPage OFFSET $offset", $params);
        $pageTitle='Пользователи'; include __DIR__.'/../../views/admin/users.php';
    }
    public function user_create_form(): void {
        Auth::requirePermission('admin.users');
        if(Auth::isGlobalAdmin()){
            $companies=DB::fetchAll("SELECT id,name FROM companies WHERE is_active=1 ORDER BY name");
            $roles=DB::fetchAll("SELECT r.*,c.name company_name FROM roles r JOIN companies c ON c.id=r.company_id WHERE r.code='company_admin' ORDER BY c.name");
            $branches=[]; $checkpoints=[];
        } else {
            $roles=DB::fetchAll("SELECT * FROM roles WHERE company_id=? ORDER BY name",[$this->cid()]);
            $branches=DB::fetchAll("SELECT * FROM branches WHERE company_id=? AND is_active=1 ORDER BY name",[$this->cid()]);
            $checkpoints=DB::fetchAll("SELECT cp.*,b.name bn FROM checkpoints cp JOIN branches b ON cp.branch_id=b.id WHERE cp.company_id=? ORDER BY b.name,cp.name",[$this->cid()]);
        }
        $editUser=null; $pageTitle='Новый пользователь';
        include __DIR__.'/../../views/admin/user_form.php';
    }
    public function user_edit_form(): void {
        Auth::requirePermission('admin.users');
        $id=query_id('id');
        $editUser=Auth::isGlobalAdmin()
            ? DB::fetch("SELECT * FROM users WHERE id=? AND (is_global_admin=1 OR company_id IS NOT NULL)",[$id])
            : DB::fetch("SELECT * FROM users WHERE id=? AND company_id=?",[$id,$this->cid()]);
        if(!$editUser){flash('error','Пользователь не найден');redirect(table_return('ausers','/admin/users'));}
        if(Auth::isGlobalAdmin()){
            $companies=DB::fetchAll("SELECT id,name FROM companies WHERE is_active=1 ORDER BY name");
            $roles=DB::fetchAll("SELECT r.*,c.name company_name FROM roles r JOIN companies c ON c.id=r.company_id WHERE r.code='company_admin' ORDER BY c.name");
            $branches=[]; $checkpoints=[];
        } else {
            $roles=DB::fetchAll("SELECT * FROM roles WHERE company_id=? ORDER BY name",[$this->cid()]);
            $branches=DB::fetchAll("SELECT * FROM branches WHERE company_id=? AND is_active=1 ORDER BY name",[$this->cid()]);
            $checkpoints=DB::fetchAll("SELECT cp.*,b.name bn FROM checkpoints cp JOIN branches b ON cp.branch_id=b.id WHERE cp.company_id=? ORDER BY b.name,cp.name",[$this->cid()]);
        }
        $userBranches=array_column(DB::fetchAll("SELECT branch_id FROM user_branch_access WHERE user_id=?",[$id]),'branch_id');
        $userCPs=array_column(DB::fetchAll("SELECT checkpoint_id FROM user_checkpoint_access WHERE user_id=?",[$id]),'checkpoint_id');
        $pageTitle='Редактировать пользователя';
        include __DIR__.'/../../views/admin/user_form.php';
    }
    private function assignmentIds(mixed $value): array {
        if (!is_array($value) || count($value)>200) throw new InvalidArgumentException('Проверьте назначения площадок и КПП');
        $ids=[];
        foreach ($value as $id) {
            if (!is_scalar($id) || filter_var($id,FILTER_VALIDATE_INT)===false || (int)$id<=0) throw new InvalidArgumentException('Выбрано некорректное назначение');
            $ids[]=(int)$id;
        }
        return array_values(array_unique($ids));
    }

    private function validateAssignments(int $cid,array $branches,array $checkpoints): void {
        if ($branches) {
            $rows=DB::fetchAll('SELECT id FROM branches WHERE company_id=? AND is_active=1 AND id IN ('.implode(',',array_fill(0,count($branches),'?')).') FOR UPDATE',array_merge([$cid],$branches));
            if (count($rows)!==count($branches)) throw new InvalidArgumentException('Выбрана недоступная площадка');
        }
        if ($checkpoints) {
            $rows=DB::fetchAll('SELECT cp.id,cp.branch_id FROM checkpoints cp JOIN branches b ON b.id=cp.branch_id WHERE cp.company_id=? AND b.company_id=? AND cp.is_active=1 AND b.is_active=1 AND cp.id IN ('.implode(',',array_fill(0,count($checkpoints),'?')).') FOR UPDATE',array_merge([$cid,$cid],$checkpoints));
            if (count($rows)!==count($checkpoints)) throw new InvalidArgumentException('Выбран недоступный КПП');
            foreach ($rows as $row) if (!in_array((int)$row['branch_id'],$branches,true)) throw new InvalidArgumentException('Для каждого КПП выберите соответствующую площадку');
        }
    }

    public function user_save(): void {
        Auth::requirePermission('admin.users');
        csrf_check();
        $p=$_POST;
        $id=filter_var($p['id'] ?? 0,FILTER_VALIDATE_INT);
        if ($id===false || $id<0) { http_response_code(400);exit('Проверьте данные пользователя'); }
        $return=$id ? '/admin/users/edit?id='.$id : '/admin/users/create';
        try {
            foreach (['full_name','email','phone','position','department','employee_number','password'] as $field) if (isset($p[$field]) && !is_string($p[$field])) throw new InvalidArgumentException('Проверьте поля пользователя');
            $cid=Auth::isGlobalAdmin() ? (filter_var($p['company_id'] ?? 0,FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]) ?: 0) : (int)$this->cid();
            $name=trim($p['full_name'] ?? '');$email=trim($p['email'] ?? '');$phone=trim($p['phone'] ?? '');
            $position=trim($p['position'] ?? '');$department=trim($p['department'] ?? '');$number=trim($p['employee_number'] ?? '');
            $roleId=filter_var($p['role_id'] ?? 0,FILTER_VALIDATE_INT);$pass=$p['password'] ?? '';
            // До записи сверяем все входные поля с ограничениями столбцов VARCHAR таблицы пользователей.
            foreach (['ФИО'=>[$name,255], 'Email'=>[$email,100], 'Телефон'=>[$phone,50],
                'Должность'=>[$position,150], 'Подразделение / отдел'=>[$department,180],
                'Табельный / внутренний номер'=>[$number,60]] as $label=>[$value,$limit]) {
                $error=business_text_error($value,$label,$limit);
                if ($error!==null) throw new InvalidArgumentException($error);
            }
            if (!$name || !filter_var($email,FILTER_VALIDATE_EMAIL) || !$cid || !$roleId) throw new InvalidArgumentException('Заполните обязательные поля корректно');
            $passwordError=business_text_error($pass,'Пароль');
            if ($passwordError!==null) throw new InvalidArgumentException($passwordError);
            if (($pass!=='' && (mb_strlen($pass,'UTF-8')<8 || strlen($pass)>72)) || (!$id && $pass==='')) throw new InvalidArgumentException('Пароль: от 8 символов до 72 байт.');
            $branches=Auth::isGlobalAdmin() ? [] : $this->assignmentIds($p['branch_access'] ?? []);
            $checkpoints=Auth::isGlobalAdmin() ? [] : $this->assignmentIds($p['cp_access'] ?? []);
            DB::transaction(function() use($id,$cid,$name,$email,$phone,$position,$department,$number,$roleId,$pass,$branches,$checkpoints): void {
                $priorCompany=$id ? DB::fetch('SELECT company_id FROM users WHERE id=?',[$id]) : null;
                $companyLocks=array_values(array_unique(array_filter([$cid,(int)($priorCompany['company_id'] ?? 0)])));
                sort($companyLocks,SORT_NUMERIC);
                foreach ($companyLocks as $companyLock) {
                    $company=DB::fetch('SELECT id,is_active FROM companies WHERE id=? FOR UPDATE',[$companyLock]);
                    if (!$company || ($companyLock===$cid && (int)$company['is_active']!==1)) throw new InvalidArgumentException('Компания недоступна');
                }
                $role=DB::fetch('SELECT id,code FROM roles WHERE id=? AND company_id=? FOR UPDATE',[$roleId,$cid]);
                if (!$role || (Auth::isGlobalAdmin() && $role['code']!=='company_admin')) throw new InvalidArgumentException('Выбрана недоступная роль');
                if ($id===Auth::id() && ($cid!==Auth::companyId() || $role['code']!==Auth::roleCode())) throw new InvalidArgumentException('Нельзя изменить собственную роль или компанию');
                $existing=null;
                if ($id) {
                    $existing=Auth::isGlobalAdmin()
                        ? DB::fetch('SELECT u.*,r.code role_code FROM users u LEFT JOIN roles r ON r.id=u.role_id WHERE u.id=? AND u.company_id IS NOT NULL AND u.is_global_admin=0 FOR UPDATE',[$id])
                        : DB::fetch('SELECT u.*,r.code role_code FROM users u LEFT JOIN roles r ON r.id=u.role_id WHERE u.id=? AND u.company_id=? AND u.is_global_admin=0 FOR UPDATE',[$id,$cid]);
                    if (!$existing) throw new InvalidArgumentException('Пользователь недоступен');
                    if ($existing['role_code']==='company_admin' && (int)$existing['is_active']===1
                        && ($role['code']!=='company_admin' || (int)$existing['company_id']!==$cid)) {
                        $others=DB::fetch("SELECT COUNT(*) n FROM users u JOIN roles r ON r.id=u.role_id WHERE u.company_id=? AND u.id<>? AND u.is_active=1 AND r.code='company_admin'",[$existing['company_id'],$id]);
                        if (!(int)$others['n']) throw new InvalidArgumentException('Сначала назначьте другого администратора этой компании');
                    }
                }
                if (DB::fetch('SELECT id FROM users WHERE email=? AND id<>? FOR UPDATE',[$email,$id])) throw new InvalidArgumentException('Пользователь с таким email уже существует');
                $this->validateAssignments($cid,$branches,$checkpoints);
                $hash=$pass!=='' ? password_hash($pass,PASSWORD_BCRYPT,['cost'=>12]) : null;
                if ($existing) {
                    $sql='UPDATE users SET company_id=?,full_name=?,email=?,phone=?,position=?,department=?,employee_number=?,role_id=?,updated_at=NOW()';
                    $params=[$cid,$name,$email,$phone,$position,$department,$number,$roleId];
                    if ($hash!==null) {$sql.=',password_hash=?';$params[]=$hash;}
                    $params[]=$id;DB::execute($sql.' WHERE id=?',$params);
                } else $id=DB::insert('INSERT INTO users (company_id,role_id,full_name,email,phone,position,department,employee_number,password_hash) VALUES (?,?,?,?,?,?,?,?,?)',[$cid,$roleId,$name,$email,$phone,$position,$department,$number,$hash]);
                DB::execute('DELETE FROM user_branch_access WHERE user_id=?',[$id]);
                DB::execute('DELETE FROM user_checkpoint_access WHERE user_id=?',[$id]);
                foreach ($branches as $branch) DB::execute('INSERT INTO user_branch_access (user_id,branch_id) VALUES (?,?)',[$id,$branch]);
                foreach ($checkpoints as $checkpoint) DB::execute('INSERT INTO user_checkpoint_access (user_id,checkpoint_id) VALUES (?,?)',[$id,$checkpoint]);
                Auth::audit($existing ? 'user.edit' : 'user.create','user',$id,json_encode([
                    'old_company_id'=>$existing['company_id'] ?? null,'company_id'=>$cid,
                    'old_role_id'=>$existing['role_id'] ?? null,'role_id'=>$roleId,
                    'branch_ids'=>$branches,'checkpoint_ids'=>$checkpoints,'password_changed'=>$hash!==null,
                ],JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR));
            });
        } catch (InvalidArgumentException $e) {
            flash('error',$e->getMessage());redirect($return);
        } catch (PDOException $e) {
            if ($e->getCode()!=='23000') throw $e;
            flash('error','Не удалось сохранить пользователя: проверьте уникальность email и назначения');redirect($return);
        }
        flash('success','Пользователь сохранён');redirect(table_return('ausers','/admin/users'));
    }

    public function user_toggle(): void {
        Auth::requirePermission('admin.users');csrf_check();
        $id=filter_var($_POST['id'] ?? 0,FILTER_VALIDATE_INT);
        if (!$id || $id<0) {http_response_code(400);exit('Проверьте пользователя');}
        if ($id===Auth::id()) {flash('error','Нельзя заблокировать собственную учётную запись');redirect(table_return('ausers','/admin/users'));}
        try {
            DB::transaction(function() use($id): void {
                $scope=Auth::isGlobalAdmin()
                    ? DB::fetch('SELECT company_id FROM users WHERE id=? AND company_id IS NOT NULL AND is_global_admin=0',[$id])
                    : DB::fetch('SELECT company_id FROM users WHERE id=? AND company_id=? AND is_global_admin=0',[$id,$this->cid()]);
                if (!$scope) throw new InvalidArgumentException('Пользователь недоступен');
                DB::fetch('SELECT id FROM companies WHERE id=? FOR UPDATE',[$scope['company_id']]);
                $u=Auth::isGlobalAdmin()
                    ? DB::fetch('SELECT u.*,r.code role_code FROM users u LEFT JOIN roles r ON r.id=u.role_id WHERE u.id=? AND u.company_id=? AND u.is_global_admin=0 FOR UPDATE',[$id,$scope['company_id']])
                    : DB::fetch('SELECT u.*,r.code role_code FROM users u LEFT JOIN roles r ON r.id=u.role_id WHERE u.id=? AND u.company_id=? AND u.is_global_admin=0 FOR UPDATE',[$id,$this->cid()]);
                if (!$u) throw new InvalidArgumentException('Пользователь недоступен');
                if ($u['role_code']==='company_admin' && (int)$u['is_active']===1) {
                    $others=DB::fetch("SELECT COUNT(*) n FROM users u JOIN roles r ON r.id=u.role_id WHERE u.company_id=? AND u.id<>? AND u.is_active=1 AND r.code='company_admin'",[$u['company_id'],$id]);
                    if (!(int)$others['n']) throw new InvalidArgumentException('Нельзя заблокировать последнего администратора компании');
                }
                $active=(int)$u['is_active']===1 ? 0 : 1;
                DB::execute('UPDATE users SET is_active=?,updated_at=NOW() WHERE id=?',[$active,$id]);
                Auth::audit($active ? 'user.unblock' : 'user.block','user',$id,json_encode(['company_id'=>(int)$u['company_id'],'old_is_active'=>(int)$u['is_active'],'is_active'=>$active],JSON_THROW_ON_ERROR));
            });
        } catch (InvalidArgumentException $e) {flash('error',$e->getMessage());redirect(table_return('ausers','/admin/users'));}
        flash('success','Статус обновлён');redirect(table_return('ausers','/admin/users'));
    }

    // ===== BRANCHES =====
    public function branches(): void {
        Auth::requirePermission('admin.directories');
        if(Auth::isGlobalAdmin()) redirect('/dashboard');
        $cid=$this->cid();
        $total=(int)DB::fetch('SELECT COUNT(*) n FROM branches WHERE company_id=?',[$cid])['n'];
        ['perPage'=>$perPage,'page'=>$page,'offset'=>$offset]=table_page('abranches',$total);
        $items=DB::fetchAll("SELECT b.*,(SELECT COUNT(*) FROM checkpoints cp WHERE cp.branch_id=b.id AND cp.company_id=b.company_id) cp_count FROM branches b WHERE b.company_id=? ORDER BY b.name,b.id LIMIT $perPage OFFSET $offset",[$cid]);
        $pageTitle='Филиалы'; include __DIR__.'/../../views/admin/branches.php';
    }
    public function branch_save(): void {
        Auth::requirePermission('admin.directories'); csrf_check();
        $p=$this->directoryPost(); $cid=$this->cid();
        $name=trim($p['name']??'');
        if(!$name){flash('error','Укажите название площадки');redirect(table_return('abranches','/admin/branches'));}
        $this->saveDirectory('branches',(int)($p['id']??0),$cid,['name'=>$name,'address'=>trim($p['address']??''),'phone'=>trim($p['phone']??'')],'branch','/admin/branches');
        flash('success','Сохранено'); redirect(table_return('abranches','/admin/branches'));
    }
    // ===== CHECKPOINTS =====
    public function checkpoints(): void {
        Auth::requirePermission('admin.directories');
        if(Auth::isGlobalAdmin()) redirect('/dashboard');
        $cid=$this->cid();
        $from=' FROM checkpoints cp JOIN branches b ON cp.branch_id=b.id AND b.company_id=cp.company_id WHERE cp.company_id=?';
        $total=(int)DB::fetch('SELECT COUNT(*) n'.$from,[$cid])['n'];
        ['perPage'=>$perPage,'page'=>$page,'offset'=>$offset]=table_page('acheckpoints',$total);
        $items=DB::fetchAll("SELECT cp.*,b.name branch_name $from ORDER BY b.name,cp.name,cp.id LIMIT $perPage OFFSET $offset",[$cid]);
        $branches=DB::fetchAll('SELECT id,name FROM branches WHERE company_id=? AND is_active=1 ORDER BY name,id',[$cid]);
        $pageTitle='КПП'; include __DIR__.'/../../views/admin/checkpoints.php';
    }
    public function checkpoint_save(): void {
        Auth::requirePermission('admin.directories'); csrf_check();
        $p=$this->directoryPost(); $cid=$this->cid();
        $name=trim($p['name']??''); $branchId=(int)($p['branch_id']??0); $type=$p['type']??'';
        if(!$name||!in_array($type,['pedestrian','vehicle','combined'],true)||!DB::fetch("SELECT id FROM branches WHERE id=? AND company_id=? AND is_active=1",[$branchId,$cid])){
            flash('error','Проверьте название, площадку и тип КПП');redirect(table_return('acheckpoints','/admin/checkpoints'));
        }
        $this->saveDirectory('checkpoints',(int)($p['id']??0),$cid,['name'=>$name,'branch_id'=>$branchId,'type'=>$type],'checkpoint','/admin/checkpoints');
        flash('success','Сохранено'); redirect(table_return('acheckpoints','/admin/checkpoints'));
    }
    // ===== BUILDINGS =====
    public function buildings(): void {
        Auth::requirePermission('admin.directories');
        if(Auth::isGlobalAdmin()) redirect('/dashboard');
        $cid=$this->cid();
        $from=' FROM buildings bld JOIN branches b ON bld.branch_id=b.id AND b.company_id=bld.company_id WHERE bld.company_id=?';
        $total=(int)DB::fetch('SELECT COUNT(*) n'.$from,[$cid])['n'];
        ['perPage'=>$perPage,'page'=>$page,'offset'=>$offset]=table_page('abuildings',$total);
        $items=DB::fetchAll("SELECT bld.*,b.name branch_name,(SELECT COUNT(*) FROM rooms r WHERE r.building_id=bld.id AND r.is_active=1) room_count $from ORDER BY b.name,bld.name,bld.id LIMIT $perPage OFFSET $offset",[$cid]);
        // Полные наборы разрешённых вариантов нужны для выбора любого доступного здания.
        $all=DB::fetchAll('SELECT bld.id,bld.name,b.name branch_name'.$from.' ORDER BY b.name,bld.name,bld.id',[$cid]);
        $branches=DB::fetchAll('SELECT id,name FROM branches WHERE company_id=? AND is_active=1 ORDER BY name,id',[$cid]);
        $roomFrom=' FROM rooms r JOIN buildings bld ON bld.id=r.building_id WHERE bld.company_id=?';
        $roomsTotal=(int)DB::fetch('SELECT COUNT(*) n'.$roomFrom,[$cid])['n'];
        ['perPage'=>$roomsPerPage,'page'=>$roomsPage,'offset'=>$roomsOffset]=table_page('arooms',$roomsTotal,25,'rooms_page','rooms_per_page');
        $rooms=DB::fetchAll("SELECT r.*,bld.name building_name $roomFrom ORDER BY bld.name,r.name,r.id LIMIT $roomsPerPage OFFSET $roomsOffset",[$cid]);
        $pageTitle='Корпуса и кабинеты'; include __DIR__.'/../../views/admin/buildings.php';
    }
    public function building_save(): void {
        Auth::requirePermission('admin.directories'); csrf_check();
        $p=$this->directoryPost(); $cid=$this->cid();
        $name=trim($p['name']??''); $branchId=(int)($p['branch_id']??0);
        if(!$name||!DB::fetch("SELECT id FROM branches WHERE id=? AND company_id=? AND is_active=1",[$branchId,$cid])){
            flash('error','Проверьте название и площадку');redirect(table_return('abuildings','/admin/buildings'));
        }
        $this->saveDirectory('buildings',(int)($p['id']??0),$cid,['name'=>$name,'branch_id'=>$branchId],'building','/admin/buildings');
        flash('success','Сохранено'); redirect(table_return('abuildings','/admin/buildings'));
    }
    public function room_save(): void {
        Auth::requirePermission('admin.directories'); csrf_check();
        $p=$this->directoryPost(); $cid=$this->cid();
        $buildingId=(int)($p['building_id']??0);
        $name=trim($p['name']??''); $floor=trim($p['floor']??'');
        if(!$name || !DB::fetch("SELECT id FROM buildings WHERE id=? AND company_id=?",[$buildingId,$cid])){
            flash('error','Укажите корректное здание и название помещения'); redirect(table_return('arooms','/admin/buildings'));
        }
        $id=(int)($p['id']??0);
        try {
            if ($id<0) throw new InvalidArgumentException('Проверьте значения полей');
            $this->validateTextLimits(['name'=>$name,'floor'=>$floor],['name'=>['Название помещения',255],'floor'=>['Этаж',20]]);
            DB::transaction(function() use($id,$name,$floor,$buildingId,$cid): void {
                $old=$id ? DB::fetch('SELECT r.* FROM rooms r JOIN buildings b ON b.id=r.building_id WHERE r.id=? AND b.company_id=? FOR UPDATE',[$id,$cid]) : null;
                if ($id && !$old) throw new InvalidArgumentException('Помещение недоступно');
                if ($id) DB::execute('UPDATE rooms SET name=?,floor=?,building_id=? WHERE id=?',[$name,$floor,$buildingId,$id]);
                else $id=DB::insert('INSERT INTO rooms (building_id,name,floor) VALUES (?,?,?)',[$buildingId,$name,$floor]);
                Auth::audit($old ? 'room.edit' : 'room.create','room',$id,'',$old ? array_intersect_key($old,['name'=>1,'floor'=>1,'building_id'=>1]) : [],['name'=>$name,'floor'=>$floor,'building_id'=>$buildingId]);
            });
        } catch (InvalidArgumentException $e) {flash('error',$e->getMessage());redirect(table_return('arooms','/admin/buildings'));}
        flash('success','Помещение сохранено'); redirect(table_return('arooms','/admin/buildings'));
    }
    // ===== PURPOSES =====
    public function purposes(): void {
        Auth::requirePermission('admin.directories');
        if(Auth::isGlobalAdmin()) redirect('/dashboard');
        $cid=$this->cid();
        $total=(int)DB::fetch('SELECT COUNT(*) n FROM visit_purposes WHERE company_id=?',[$cid])['n'];
        ['perPage'=>$perPage,'page'=>$page,'offset'=>$offset]=table_page('apurposes',$total);
        $items=DB::fetchAll("SELECT * FROM visit_purposes WHERE company_id=? ORDER BY name,id LIMIT $perPage OFFSET $offset",[$cid]);
        $pageTitle='Справочник: Цели посещения'; include __DIR__.'/../../views/admin/purposes.php';
    }
    public function purpose_save(): void {
        Auth::requirePermission('admin.directories'); csrf_check();
        $p=$this->directoryPost(); $cid=$this->cid();
        $name=trim($p['name']??'');
        if(!$name){flash('error','Укажите цель посещения');redirect(table_return('apurposes','/admin/purposes'));}
        $this->saveDirectory('visit_purposes',(int)($p['id']??0),$cid,['name'=>$name],'purpose','/admin/purposes');
        flash('success','Сохранено'); redirect(table_return('apurposes','/admin/purposes'));
    }
    // ===== КОМПАНИИ — ТОЛЬКО АДМИНИСТРАТОР ПЛАТФОРМЫ =====
    public function companies(): void {
        if(!Auth::isGlobalAdmin()){redirect('/dashboard');}
        $total=(int)DB::fetch('SELECT COUNT(*) n FROM companies')['n'];
        ['perPage'=>$perPage,'page'=>$page,'offset'=>$offset]=table_page('acompanies',$total);
        $items=DB::fetchAll(
            "SELECT c.*,
                (SELECT COUNT(*) FROM users u WHERE u.company_id=c.id AND u.is_active=1) uc,
                (SELECT COUNT(*) FROM pass_requests r WHERE r.company_id=c.id) req_total,
                (SELECT COUNT(*) FROM pass_requests r WHERE r.company_id=c.id AND r.status='pending') req_pending,
                (SELECT COUNT(*) FROM passes p WHERE p.company_id=c.id AND p.status='active' AND p.date_to>=CURDATE()) passes_active,
                (SELECT u2.full_name FROM users u2 JOIN roles r2 ON u2.role_id=r2.id WHERE u2.company_id=c.id AND r2.code='company_admin' ORDER BY u2.is_active DESC,u2.id LIMIT 1) admin_name
             FROM companies c ORDER BY c.name,c.id LIMIT $perPage OFFSET $offset");
        $pageTitle='Компании'; include __DIR__.'/../../views/admin/companies.php';
    }
    public function company_save(): void {
        if(!Auth::isGlobalAdmin()){redirect('/dashboard');}
        csrf_check(); $p=$this->directoryPost();
        $name=trim($p['name']??'');
        if(!$name){flash('error','Укажите название компании');redirect(table_return('acompanies','/admin/companies'));}
        $fields=['name'=>$name,'inn'=>trim($p['inn']??''),'address'=>trim($p['address']??''),'phone'=>trim($p['phone']??''),'email'=>trim($p['email']??'')];
        try {
            $this->validateTextLimits($fields,['name'=>['Название компании',255],'inn'=>['ИНН',20],'phone'=>['Телефон',50],'email'=>['Email',100]]);
        } catch (InvalidArgumentException $e) {flash('error',$e->getMessage());redirect(table_return('acompanies','/admin/companies'));}
        if($p['id']??0) {
            $id=(int)$p['id'];
            $old=DB::fetch('SELECT id,name,inn,address,phone,email FROM companies WHERE id=?',[$id]);
            if (!$old) {flash('error','Компания не найдена');redirect(table_return('acompanies','/admin/companies'));}
            DB::transaction(function() use($id,$old,$fields): void {
                DB::execute('UPDATE companies SET name=?,inn=?,address=?,phone=?,email=? WHERE id=?',array_merge(array_values($fields),[$id]));
                Auth::audit('company.edit','company',$id,'',array_intersect_key($old,$fields),$fields);
            });
        } else {
            $adminName=trim($p['admin_name']??'');
            $adminEmail=trim($p['admin_email']??'');
            $adminPassword=$p['admin_password']??'';
            try {
                $this->validateTextLimits(['admin_name'=>$adminName,'admin_email'=>$adminEmail],['admin_name'=>['ФИО администратора',255],'admin_email'=>['Email администратора',100]]);
                $passwordError=business_text_error($adminPassword,'Пароль администратора');
                if ($passwordError!==null) throw new InvalidArgumentException($passwordError);
            } catch (InvalidArgumentException $e) {flash('error',$e->getMessage());redirect(table_return('acompanies','/admin/companies'));}
            if(!$adminName||!filter_var($adminEmail,FILTER_VALIDATE_EMAIL)||mb_strlen($adminPassword)<8||strlen($adminPassword)>72){
                flash('error','Для новой компании укажите администратора, корректный email и пароль не короче 8 символов');
                redirect(table_return('acompanies','/admin/companies'));
            }
            if(DB::fetch("SELECT id FROM users WHERE email=?",[$adminEmail])){
                flash('error','Пользователь с таким email уже существует');redirect(table_return('acompanies','/admin/companies'));
            }
            DB::transaction(function() use($fields,$adminName,$adminEmail,$adminPassword){
                $cid=DB::insert("INSERT INTO companies (name,inn,address,phone,email) VALUES (?,?,?,?,?)",array_values($fields));
                $templates=DB::fetchAll("SELECT id,code,name,is_system FROM roles WHERE company_id IS NULL AND is_system=1 AND code IN ('company_admin','initiator','approver','guard','senior_guard') ORDER BY id");
                if(count($templates)!==5){
                    // Установки 1.1 сохраняют текущие правила ролей до выполнения миграции.
                    $templates=DB::fetchAll("SELECT id,code,name,is_system FROM roles WHERE company_id=(SELECT MIN(company_id) FROM roles WHERE company_id IS NOT NULL) AND code IN ('company_admin','initiator','approver','guard','senior_guard') ORDER BY id");
                }
                if(count($templates)!==5)throw new RuntimeException('Не найдены пять системных шаблонов ролей. Проверьте установку.');
                $adminRoleId=0;
                foreach($templates as $template){
                    $newRoleId=DB::insert("INSERT INTO roles (company_id,code,name,is_system) VALUES (?,?,?,?)",[$cid,$template['code'],$template['name'],$template['is_system']]);
                    DB::execute(
                        "INSERT INTO role_permissions (role_id,permission_id)
                         SELECT ?,permission_id FROM role_permissions WHERE role_id=?",
                        [$newRoleId,$template['id']]
                    );
                    if($template['code']==='company_admin') $adminRoleId=$newRoleId;
                }
                if(!$adminRoleId) throw new RuntimeException('Не найден шаблон роли администратора компании');
                DB::insert(
                    "INSERT INTO users (company_id,role_id,full_name,email,password_hash) VALUES (?,?,?,?,?)",
                    [$cid,$adminRoleId,$adminName,$adminEmail,password_hash($adminPassword,PASSWORD_BCRYPT,['cost'=>12])]
                );
                Auth::audit('company.create','company',$cid);
            });
        }
        flash('success','Сохранено'); redirect(table_return('acompanies','/admin/companies'));
    }
    // ===== ROLES =====
    public function roles(): void {
        Auth::requirePermission('admin.roles');
        if(Auth::isGlobalAdmin()) redirect('/dashboard');
        $total=(int)DB::fetch('SELECT COUNT(*) n FROM roles WHERE company_id=?',[$this->cid()])['n'];
        ['perPage'=>$perPage,'page'=>$page,'offset'=>$offset]=table_page('aroles',$total);
        $items=DB::fetchAll(
            "SELECT r.*,GROUP_CONCAT(p.name ORDER BY p.module,p.name SEPARATOR '||') permission_names
             FROM roles r
             LEFT JOIN role_permissions rp ON rp.role_id=r.id
             LEFT JOIN permissions p ON p.id=rp.permission_id
             WHERE r.company_id=? GROUP BY r.id ORDER BY r.name,r.id LIMIT $perPage OFFSET $offset",[$this->cid()]);
        $pageTitle='Роли'; include __DIR__.'/../../views/admin/roles.php';
    }

}
