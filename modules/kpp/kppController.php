<?php
class KppController {
    private function getAccessibleCheckpoints(): array {
        $cid=Auth::companyId();
        $cpIds=accessible_checkpoint_ids();
        if(empty($cpIds)) return [];
        $in=implode(',',array_fill(0,count($cpIds),'?'));
        return DB::fetchAll(
            "SELECT cp.*,b.name branch_name
             FROM checkpoints cp
             JOIN branches b ON cp.branch_id=b.id
             WHERE cp.company_id=? AND cp.id IN ($in) AND cp.is_active=1
             ORDER BY b.name,cp.name",
            array_merge([$cid],$cpIds)
        );
    }

    private function assertCheckpointAccess(array $pass): void {
        if (!in_array((int)$pass['checkpoint_id'], accessible_checkpoint_ids(), true)) {
            forbidden();
        }
    }

    private function requiredPermission(string $type): string {
        return match($type) {
            'visitor_entry' => 'kpp.mark_entry',
            'visitor_exit' => 'kpp.mark_exit',
            'vehicle_entry' => 'kpp.mark_vehicle_entry',
            'vehicle_exit' => 'kpp.mark_vehicle_exit',
            default => '',
        };
    }

    private function lastEvent(int $passId, string $kind, int $entityId): ?string {
        $column = $kind === 'visitor' ? 'visitor_id' : 'vehicle_id';
        $events=$kind==='visitor'?"'visitor_entry','visitor_exit'":"'vehicle_entry','vehicle_exit'";
        $row = DB::fetch(
            "SELECT event_type FROM pass_events
             WHERE pass_id=? AND {$column}=? AND event_type IN ({$events})
             ORDER BY event_time DESC,id DESC LIMIT 1",
            [$passId,$entityId]
        );
        return $row['event_type'] ?? null;
    }

    private function isEntryAllowed(array $pass): bool {
        return business_entry_allowed($pass);
    }

    private function lockedPass(int $id, int $cid): array {
        $pass=DB::fetch("SELECT * FROM passes WHERE id=? AND company_id=? FOR UPDATE",[$id,$cid]);
        if(!$pass)throw new DomainException('Пропуск не найден');
        $this->assertCheckpointAccess($pass);
        return $pass;
    }

    private function recordEntityEvent(array $pass,string $kind,int $id,string $direction,?string $comment,bool $skipDuplicate=false): bool {
        $passId=(int)$pass['id'];$visitor=$kind==='visitor';
        $table=$visitor?'pass_visitors':'pass_vehicles';$column=$visitor?'visitor_id':'vehicle_id';
        if(!$id || !DB::fetch("SELECT 1 ok FROM {$table} WHERE pass_id=? AND {$column}=?",[$passId,$id]))throw new DomainException('Посетитель или автомобиль не относится к этому пропуску');
        $last=$this->lastEvent($passId,$kind,$id);
        $inside=$last===$kind.'_entry';$entry=$direction==='entry';
        if(($entry&&$inside)||(!$entry&&!$inside)){
            if($skipDuplicate)return false;
            throw new DomainException($entry?'Вход уже отмечен':'Нельзя отметить выход без входа');
        }
        if($entry){
            if(!$this->isEntryAllowed($pass))throw new DomainException('Пропуск сейчас недействителен');
            if($pass['pass_type']==='single' && $last===$kind.'_exit'){
                if($skipDuplicate)return false;
                throw new DomainException('Разовый визит этого посетителя или автомобиля уже завершён');
            }
            $request=DB::fetch("SELECT status FROM pass_requests WHERE id=? AND company_id=?",[$pass['request_id'],$pass['company_id']]);
            if(($request['status']??'')!=='approved')throw new DomainException('Исходная заявка не согласована');
            $cp=DB::fetch("SELECT type FROM checkpoints WHERE id=? AND company_id=? AND branch_id=? AND is_active=1",[$pass['checkpoint_id'],$pass['company_id'],$pass['branch_id']]);
            if(!$cp)throw new DomainException('КПП недоступен');
            if(!$visitor && (!in_array($pass['access_type'],['vehicle','combined'],true)||!in_array($cp['type'],['vehicle','combined'],true)))throw new DomainException('Этот пропуск или КПП не разрешает въезд автомобиля');
            if($visitor && $pass['access_type']==='pedestrian' && !in_array($cp['type'],['pedestrian','combined'],true))throw new DomainException('КПП не разрешает пешеходный доступ');
        }
        DB::execute("INSERT INTO pass_events(pass_id,visitor_id,vehicle_id,company_id,branch_id,checkpoint_id,event_type,guard_user_id,comment)VALUES(?,?,?,?,?,?,?,?,?)",[$passId,$visitor?$id:null,$visitor?null:$id,$pass['company_id'],$pass['branch_id'],$pass['checkpoint_id'],$kind.'_'.$direction,Auth::id(),$comment]);
        return true;
    }

    private function finishSinglePassIfOutside(int $passId): void {
        $pass=DB::fetch("SELECT pass_type FROM passes WHERE id=?",[$passId]);
        if(($pass['pass_type']??'')!=='single') return;
        $state=DB::fetch(
            "SELECT
                (SELECT COUNT(*) FROM pass_visitors WHERE pass_id=?) +
                (SELECT COUNT(*) FROM pass_vehicles WHERE pass_id=?) expected_count,
                (SELECT COUNT(*) FROM pass_visitors pv
                   WHERE pv.pass_id=? AND
                     (SELECT e.event_type FROM pass_events e
                      WHERE e.pass_id=pv.pass_id AND e.visitor_id=pv.visitor_id AND e.event_type IN ('visitor_entry','visitor_exit')
                      ORDER BY e.event_time DESC,e.id DESC LIMIT 1)='visitor_exit') +
                (SELECT COUNT(*) FROM pass_vehicles pv
                   WHERE pv.pass_id=? AND
                     (SELECT e.event_type FROM pass_events e
                      WHERE e.pass_id=pv.pass_id AND e.vehicle_id=pv.vehicle_id AND e.event_type IN ('vehicle_entry','vehicle_exit')
                      ORDER BY e.event_time DESC,e.id DESC LIMIT 1)='vehicle_exit') completed_count",
            [$passId,$passId,$passId,$passId]
        );
        if((int)($state['expected_count']??0)>0
            && (int)$state['expected_count']===(int)($state['completed_count']??0)) {
            DB::execute("UPDATE passes SET status='used',updated_at=NOW() WHERE id=? AND status='active'",[$passId]);
        }
    }

    public function index(): void {
        Auth::requirePermission('kpp.view');
        $cid=Auth::companyId();
        sync_expired_passes($cid);
        $q=preg_replace('/\s+/u',' ',query_text('q'));
        $cpFilter=query_id('cp');
        $today=date('Y-m-d');
        $mode=query_text('mode','active',10);
        if(!in_array($mode,['active','history'],true))$mode='active';
        $histFrom=query_text('hist_from',date('Y-m-d',strtotime('-30 days')),10);
        $histTo=query_text('hist_to',$today,10);
        if($mode==='history'&&(!business_valid_date($histFrom)||!business_valid_date($histTo)||$histFrom>$histTo)){
            http_response_code(400);exit('Проверьте даты архива: дата окончания должна быть не раньше даты начала');
        }
        $checkpoints=$this->getAccessibleCheckpoints();
        $cpIds=array_map('intval',array_column($checkpoints,'id'));
        if($cpFilter&&!in_array($cpFilter,$cpIds,true)){http_response_code(400);exit('Недоступный фильтр КПП');}
        if(empty($cpIds)){
            $passes=[];$total=0;
            ['perPage'=>$perPage,'page'=>$page,'offset'=>$offset]=table_page('kpp',$total);
            $pageTitle='Пост охраны КПП';include __DIR__.'/../../views/kpp/index.php';return;
        }
        $inIds=implode(',',array_fill(0,count($cpIds),'?'));
        $where="p.company_id=? AND p.checkpoint_id IN ($inIds)";$params=array_merge([$cid],$cpIds);
        if($mode==='history'){
            $where.=" AND p.status IN ('used','expired','revoked') AND p.date_to BETWEEN ? AND ?";
            $params[]=$histFrom;$params[]=$histTo;
        }else{
            $where.=" AND p.status='active' AND p.date_from<=? AND p.date_to>=?";
            $params[]=$today;$params[]=$today;
        }
        if($cpFilter){$where.=' AND p.checkpoint_id=?';$params[]=$cpFilter;}
        if($q!==''){
            $term='%'.strtr($q,['!'=>'!!','%'=>'!%','_'=>'!_']).'%';
            $where.=" AND (CONCAT_WS(' ',pr.purpose,pr.host_employee_name,pr.request_number) LIKE ? ESCAPE '!'
                OR EXISTS (SELECT 1 FROM pass_visitors pv JOIN pass_request_visitors v ON v.id=pv.visitor_id
                    WHERE pv.pass_id=p.id AND CONCAT_WS(' ',NULLIF(v.last_name,''),NULLIF(v.first_name,''),NULLIF(v.middle_name,''),NULLIF(v.passport_number,''),NULLIF(v.organization_name,''),NULLIF(v.phone,'')) LIKE ? ESCAPE '!')
                OR EXISTS (SELECT 1 FROM pass_vehicles pv JOIN pass_request_vehicles v ON v.id=pv.vehicle_id
                    WHERE pv.pass_id=p.id AND v.plate_number LIKE ? ESCAPE '!'))";
            array_push($params,$term,$term,$term);
        }
        $from=" FROM passes p
             JOIN branches b ON p.branch_id=b.id AND b.company_id=p.company_id
             JOIN checkpoints cp ON p.checkpoint_id=cp.id AND cp.company_id=p.company_id
             LEFT JOIN pass_requests pr ON p.request_id=pr.id AND pr.company_id=p.company_id
             LEFT JOIN users ui ON pr.initiator_id=ui.id
             LEFT JOIN buildings bld ON pr.building_id=bld.id
             LEFT JOIN rooms rm ON pr.room_id=rm.id WHERE $where";
        $total=(int)DB::fetch('SELECT COUNT(*) n'.$from,$params)['n'];
        ['perPage'=>$perPage,'page'=>$page,'offset'=>$offset]=table_page('kpp',$total);
        $passes=DB::fetchAll("SELECT p.*,b.name branch_name,cp.name cp_name,
                    pr.purpose,pr.host_employee_name,pr.host_employee_phone,
                    pr.host_employee_position,pr.host_employee_department,
                    pr.destination_info,pr.access_type pr_access_type,
                    pr.additional_info,pr.request_number,
                    pr.initiator_id,ui.full_name initiator_name,
                    bld.name building_name,rm.name room_name
                    $from ORDER BY p.date_from,cp.name,p.id LIMIT $perPage OFFSET $offset",$params);
        foreach($passes as &$pass){
            $pass['visitors']=DB::fetchAll('SELECT v.* FROM pass_request_visitors v JOIN pass_visitors pv ON pv.visitor_id=v.id WHERE pv.pass_id=? ORDER BY v.id',[$pass['id']]);
            $pass['vehicles']=DB::fetchAll('SELECT v.* FROM pass_request_vehicles v JOIN pass_vehicles pv ON pv.vehicle_id=v.id WHERE pv.pass_id=? ORDER BY v.id',[$pass['id']]);
            $pass['last_events']=DB::fetchAll('SELECT e.*,u.full_name guard_name FROM pass_events e LEFT JOIN users u ON e.guard_user_id=u.id WHERE e.pass_id=? ORDER BY e.event_time DESC,e.id DESC LIMIT 3',[$pass['id']]);
        }
        unset($pass);
        $pageTitle='Пост охраны КПП';include __DIR__.'/../../views/kpp/index.php';
    }

    public function view(): void {
        Auth::requirePermission('kpp.view');
        $id=query_id('id'); $cid=Auth::companyId();
        sync_expired_passes($cid);
        $pass=DB::fetch(
            "SELECT p.*,b.name branch_name,cp.name cp_name,
                    pr.purpose,pr.host_employee_name,pr.host_employee_phone,
                    pr.destination_info,pr.access_type pr_access_type,
                    pr.additional_info,pr.request_number,
                    ui.full_name initiator_name,
                    bld.name building_name,rm.name room_name
             FROM passes p
             JOIN branches b ON p.branch_id=b.id
             JOIN checkpoints cp ON p.checkpoint_id=cp.id
             LEFT JOIN pass_requests pr ON p.request_id=pr.id
             LEFT JOIN users ui ON pr.initiator_id=ui.id
             LEFT JOIN buildings bld ON pr.building_id=bld.id
             LEFT JOIN rooms rm ON pr.room_id=rm.id
             WHERE p.id=? AND p.company_id=?",
            [$id,$cid]
        );
        if(!$pass){flash('error','Пропуск не найден');redirect(table_return('kpp','/kpp'));}
        $this->assertCheckpointAccess($pass);
        $visitors=DB::fetchAll("SELECT v.* FROM pass_request_visitors v JOIN pass_visitors pv ON pv.visitor_id=v.id WHERE pv.pass_id=?",[$id]);
        $vehicles=DB::fetchAll("SELECT v.* FROM pass_request_vehicles v JOIN pass_vehicles pv ON pv.vehicle_id=v.id WHERE pv.pass_id=?",[$id]);
        $eventsTotal=(int)DB::fetch('SELECT COUNT(*) n FROM pass_events WHERE pass_id=?',[$id])['n'];
        ['perPage'=>$eventsPerPage,'page'=>$eventsPage,'offset'=>$eventsOffset]=table_page('kpp_events',$eventsTotal,10,'events_page','events_per_page');
        $events=DB::fetchAll("SELECT e.*,u.full_name guard_name FROM pass_events e LEFT JOIN users u ON e.guard_user_id=u.id WHERE e.pass_id=? ORDER BY e.event_time DESC,e.id DESC LIMIT $eventsPerPage OFFSET $eventsOffset",[$id]);
        // Рабочее состояние пропуска не зависит от страницы истории, которую смотрит охранник.
        $visitorStates=[];$vehicleStates=[];
        foreach(['visitor','vehicle'] as $kind){
            $column=$kind.'_id';$types=$kind==='visitor'?"'visitor_entry','visitor_exit'":"'vehicle_entry','vehicle_exit'";
            $latest=DB::fetchAll("SELECT $column,event_type FROM (
                SELECT $column,event_type,ROW_NUMBER() OVER (PARTITION BY $column ORDER BY event_time DESC,id DESC) event_rank
                FROM pass_events WHERE pass_id=? AND $column IS NOT NULL AND event_type IN ($types)
            ) current_events WHERE event_rank=1",[$id]);
            foreach($latest as $event){
                if($kind==='visitor')$visitorStates[(int)$event[$column]]=$event['event_type'];
                else $vehicleStates[(int)$event[$column]]=$event['event_type'];
            }
        }
        $hasInside=(bool)array_filter(
            array_merge($visitorStates,$vehicleStates),
            fn($type)=>in_array($type,['visitor_entry','vehicle_entry'],true)
        );
        $entryAllowed=$this->isEntryAllowed($pass);
        $pageTitle='КПП — '.$pass['pass_number'];
        include __DIR__.'/../../views/kpp/view.php';
    }

    public function event(): void {
        Auth::require();csrf_check();
        $passId=post_id('pass_id');$type=$_POST['event_type']??'';
        if(!is_string($type))forbidden();
        $permission=$this->requiredPermission($type);
        if(!$permission || !Auth::can($permission))forbidden();
        $visitorId=post_id('visitor_id');$vehicleId=post_id('vehicle_id');
        $visitor=str_starts_with($type,'visitor_');$cid=(int)Auth::companyId();
        try{
            if(($visitor && $vehicleId)||(!$visitor && $visitorId))throw new DomainException('Для события укажите только посетителя либо только автомобиль');
            $raw=$_POST['comment']??'';
            if($error=business_text_error($raw,'Комментарий к отметке КПП'))throw new DomainException($error);
            $comment=trim((string)$raw)?:null;
            DB::transaction(function()use($passId,$cid,$visitor,$visitorId,$vehicleId,$type,$comment){
                $pass=$this->lockedPass($passId,$cid);
                $direction=str_ends_with($type,'_entry')?'entry':'exit';
                $this->recordEntityEvent($pass,$visitor?'visitor':'vehicle',$visitor?$visitorId:$vehicleId,$direction,$comment);
                if($direction==='exit')$this->finishSinglePassIfOutside($passId);
                Auth::audit('kpp.'.$type,'pass',$passId);
            });
            flash('success','Отметка зафиксирована');
        }catch(DomainException $e){flash('error',$e->getMessage());}
        redirect('/kpp/view?id='.$passId);
    }

    public function group_event(): void {
        Auth::requirePermission('kpp.view');csrf_check();
        $passId=post_id('pass_id');$direction=$_POST['direction']??'';
        if(!is_string($direction))forbidden();
        if(!in_array($direction,['entry','exit'],true))forbidden();
        $cid=(int)Auth::companyId();
        try{
            $created=DB::transaction(function()use($passId,$direction,$cid){
                $pass=$this->lockedPass($passId,$cid);$count=0;
                if($direction==='entry'&&!$this->isEntryAllowed($pass))throw new DomainException('Пропуск сейчас недействителен');
                foreach(['visitor','vehicle'] as $kind){
                    $permission=$kind==='visitor'?($direction==='entry'?'kpp.mark_entry':'kpp.mark_exit'):($direction==='entry'?'kpp.mark_vehicle_entry':'kpp.mark_vehicle_exit');
                    if(!Auth::can($permission))continue;
                    $table=$kind==='visitor'?'pass_visitors':'pass_vehicles';$column=$kind.'_id';
                    $items=DB::fetchAll("SELECT {$column} id FROM {$table} WHERE pass_id=? ORDER BY {$column}",[$passId]);
                    foreach($items as $item)if($this->recordEntityEvent($pass,$kind,(int)$item['id'],$direction,'Групповая отметка',true))$count++;
                }
                if($direction==='exit')$this->finishSinglePassIfOutside($passId);
                if($count)Auth::audit('kpp.group_'.$direction,'pass',$passId);
                return $count;
            });
            flash($created?'success':'error',$created?'Группа отмечена':'Нет объектов для отметки');
        }catch(DomainException $e){flash('error',$e->getMessage());}
        redirect('/kpp/view?id='.$passId);
    }
}
