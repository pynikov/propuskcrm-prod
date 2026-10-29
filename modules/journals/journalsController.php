<?php
class JournalsController {
    private function cid(){return Auth::companyId();}
    private function queryText(string $key,string $default=''): string {
        $value=$_GET[$key] ?? $default;
        if (!is_string($value) || str_contains($value,"\0") || !mb_check_encoding($value,'UTF-8') || mb_strlen($value)>1000) {http_response_code(400);exit('Проверьте фильтры журнала');}
        return trim($value);
    }
    private function dateRange(string $from,string $to): array {
        $df=$this->queryText('date_from',$from);$dt=$this->queryText('date_to',$to);
        foreach ([$df,$dt] as $date) {
            $parsed=DateTimeImmutable::createFromFormat('!Y-m-d',$date);
            if (!$parsed || $parsed->format('Y-m-d')!==$date) {http_response_code(400);exit('Проверьте даты журнала');}
        }
        if ($df>$dt) {http_response_code(400);exit('Дата окончания должна быть не раньше даты начала');}
        return [$df,$dt];
    }
    private function queryId(string $key): int {
        $value=$this->queryText($key,'0');
        $id=filter_var($value,FILTER_VALIDATE_INT,['options'=>['min_range'=>0,'max_range'=>1000000000]]);
        if ($id===false) {http_response_code(400);exit('Проверьте фильтры журнала');}
        return $id;
    }
    private function page(): int {
        $page=$this->queryId('page');
        if ($page>1000000) {http_response_code(400);exit('Проверьте номер страницы');}
        return max(1,$page);
    }

    private function restrictRequests(string &$where, array &$params, string $alias='pr'): void {
        if(!Auth::can('request.view_all')){
            $where.=" AND {$alias}.initiator_id=?";
            $params[]=Auth::id();
        }
    }

    private function restrictEvents(string &$where, array &$params, string $alias='e'): void {
        if(Auth::can('request.view_all')) return;
        if(Auth::can('kpp.view')){
            $ids=accessible_checkpoint_ids();
            if(!$ids){
                $where.=" AND 1=0";
                return;
            }
            $where.=" AND {$alias}.checkpoint_id IN (".implode(',',array_fill(0,count($ids),'?')).")";
            array_push($params,...$ids);
            return;
        }
        $where.=" AND EXISTS (
            SELECT 1 FROM passes ps
            JOIN pass_requests rq ON rq.id=ps.request_id
            WHERE ps.id={$alias}.pass_id AND rq.initiator_id=?
        )";
        $params[]=Auth::id();
    }

    private function csvRows(callable $mapper, iterable $rows): iterable {
        foreach($rows as $row) yield $mapper($row);
    }
    private function exportRequested(): bool {
        $export=$this->queryText('export')==='csv';
        if($export) Auth::requirePermission('journal.print');
        return $export;
    }
    private function listRows(string $sql, array $params, bool $export): iterable {
        if($export){
            DB::getInstance()->setAttribute(PDO::MYSQL_ATTR_USE_BUFFERED_QUERY,false);
            return DB::query($sql,$params);
        }
        return DB::fetchAll($sql,$params);
    }

    private function exportCsv(iterable $rows, array $headers, string $filename): void {
        header('Content-Type: text/csv; charset=utf-8');
        $filename=preg_replace('/[^a-zA-Z0-9_.-]/','_',$filename);
        header('Content-Disposition: attachment; filename="'.$filename.'.csv"');
        header('Cache-Control: no-store');
        $out = fopen('php://output','w');
        fprintf($out, chr(0xEF).chr(0xBB).chr(0xBF)); // UTF-8 BOM для Excel
        fputcsv($out,array_map('security_csv_cell',$headers),';','"','');
        foreach($rows as $r) fputcsv($out,array_map('security_csv_cell',$r),';','"','');
        fclose($out);
        exit;
    }

    public function requests(): void {
        Auth::requirePermission('journal.view');
        $cid=$this->cid();
        [$df,$dt]=$this->dateRange(date('Y-m-01'),date('Y-m-d'));
        $st=$this->queryText('status');$q=$this->queryText('q');
        $branchId=$this->queryId('branch_id');$initiatorId=$this->queryId('initiator_id');$approverId=$this->queryId('approver_id');
        $journalBranches=DB::fetchAll('SELECT id,name FROM branches WHERE company_id=? ORDER BY name',[$cid]);
        $journalUsers=Auth::can('request.view_all')
            ? DB::fetchAll('SELECT id,full_name FROM users WHERE company_id=? ORDER BY full_name',[$cid])
            : DB::fetchAll('SELECT id,full_name FROM users WHERE id=? AND company_id=?',[Auth::id(),$cid]);
        $journalApprovers=DB::fetchAll("SELECT u.id,u.full_name FROM users u WHERE u.company_id=? AND (
            EXISTS (SELECT 1 FROM role_permissions rp JOIN permissions p ON p.id=rp.permission_id WHERE rp.role_id=u.role_id AND p.code='request.approve')
            OR EXISTS (SELECT 1 FROM pass_requests pr WHERE pr.company_id=? AND pr.approver_id=u.id)) ORDER BY u.full_name",[$cid,$cid]);
        foreach ([[$branchId,$journalBranches],[$initiatorId,$journalUsers],[$approverId,$journalApprovers]] as [$selected,$options]) {
            if ($selected && !in_array($selected,array_map('intval',array_column($options,'id')),true)) {http_response_code(400);exit('Недоступный фильтр журнала');}
        }
        $where="pr.company_id=? AND DATE(pr.created_at) BETWEEN ? AND ?"; $p=[$cid,$df,$dt];
        $this->restrictRequests($where,$p);
        foreach (['branch_id'=>$branchId,'initiator_id'=>$initiatorId,'approver_id'=>$approverId] as $field=>$selected) if ($selected) {$where.=" AND pr.{$field}=?";$p[]=$selected;}
        if($st){$where.=" AND pr.status=?";$p[]=$st;}
        if($q){$where.=" AND (pr.request_number LIKE ? OR pr.purpose LIKE ? OR pr.host_employee_name LIKE ?)";$p[]="%$q%";$p[]="%$q%";$p[]="%$q%";}
        $total=DB::fetch("SELECT COUNT(*) c FROM pass_requests pr WHERE $where",$p)['c'];
        $export=$this->exportRequested();
        if(!$export){['perPage'=>$perPage,'page'=>$page,'offset'=>$offset]=table_page('jrequests',(int)$total);}
        else{$perPage=25;$page=1;$offset=0;}
        $limit=$export?'':" LIMIT $perPage OFFSET $offset";
        $items=$this->listRows("SELECT pr.*,u.full_name initiator_name,au.full_name approver_name,b.name branch_name FROM pass_requests pr LEFT JOIN users u ON pr.initiator_id=u.id LEFT JOIN users au ON au.id=pr.approver_id LEFT JOIN branches b ON pr.branch_id=b.id WHERE $where ORDER BY pr.created_at DESC,pr.id DESC$limit",$p,$export);
        if($export){
            $rows=$this->csvRows(fn($r)=>[$r['request_number'],$r['branch_name'],$r['initiator_name'],$r['approver_name'],$r['purpose'],$r['host_employee_name'],$r['date_from'],$r['date_to'],status_label_plain($r['status']),$r['created_at']],$items);
            $this->exportCsv($rows,['Номер','Филиал','Инициатор','Согласующий','Цель','Принимающий','Дата с','Дата по','Статус','Создана'],'journal_requests_'.$df.'_'.$dt);
        }
        $pageTitle='Журнал заявок'; include __DIR__.'/../../views/journals/requests.php';
    }

    public function visits(): void {
        Auth::requirePermission('journal.view');
        $cid=$this->cid();
        [$df,$dt]=$this->dateRange(date('Y-m-d',strtotime('-30 days')),date('Y-m-d'));
        // Считаем только visitor_entry/visitor_exit
        $where="e.company_id=? AND e.event_type IN ('visitor_entry','visitor_exit') AND DATE(e.event_time) BETWEEN ? AND ?";
        $params=[$cid,$df,$dt];
        $this->restrictEvents($where,$params);
        $total=DB::fetch("SELECT COUNT(*) c FROM pass_events e WHERE $where",$params)['c'];
        $export=$this->exportRequested();
        if(!$export){['perPage'=>$perPage,'page'=>$page,'offset'=>$offset]=table_page('jvisits',(int)$total);}
        else{$perPage=25;$page=1;$offset=0;}
        $limit=$export?'':" LIMIT $perPage OFFSET $offset";
        // Когда visitor_id не задан — берём первого посетителя пропуска через pass_visitors
        $items=$this->listRows(
            "SELECT e.*,b.name branch_name,cp.name cp_name,u.full_name guard_name,p.pass_number,
                    v.last_name,v.first_name,v.middle_name,v.passport_series,v.passport_number,
                    v.organization_name,v.organization_inn,v.phone,v.document_type,v.document_name,
                    v.passport_issued_by,v.passport_issue_date,v.passport_dept_code,
                    v.document_country,v.document_expiry_date,v.document_categories,
                    v.birth_date,v.position
             FROM pass_events e
             LEFT JOIN branches b ON e.branch_id=b.id
             LEFT JOIN checkpoints cp ON e.checkpoint_id=cp.id
             LEFT JOIN users u ON e.guard_user_id=u.id
             LEFT JOIN passes p ON p.id=e.pass_id
             LEFT JOIN pass_request_visitors v ON v.id=COALESCE(
                 e.visitor_id,
                 (SELECT pv.visitor_id FROM pass_visitors pv WHERE pv.pass_id=e.pass_id ORDER BY pv.visitor_id LIMIT 1)
             )
             WHERE $where
             ORDER BY e.event_time DESC,e.id DESC$limit",
            $params
        ,$export);
        if($export){
            $rows=$this->csvRows(fn($r)=>[
                $r['event_time'],strip_tags(event_type_label($r['event_type'])),
                trim($r['last_name'].' '.$r['first_name'].' '.($r['middle_name']??'')),
                $r['position']??'',visitor_document_label($r),visitor_document_number($r),
                $r['passport_issued_by']??'',$r['passport_issue_date']??'',
                $r['document_expiry_date']??'',$r['organization_name']??'',
                $r['organization_inn']??'',$r['phone']??'',$r['cp_name'],$r['guard_name']
            ],$items);
            $this->exportCsv($rows,[
                'Время','Событие','ФИО','Должность','Тип документа','Серия и номер',
                'Кем выдан','Дата выдачи','Действителен до','Организация','ИНН',
                'Телефон','КПП','Охрана'
            ],'journal_visits_'.$df.'_'.$dt);
        }
        $pageTitle='Журнал посещений'; include __DIR__.'/../../views/journals/visits.php';
    }

    public function transport(): void {
        Auth::requirePermission('journal.view');
        $cid=$this->cid();
        [$df,$dt]=$this->dateRange(date('Y-m-d',strtotime('-30 days')),date('Y-m-d'));
        // Фильтр по event_type, а не vehicle_id (vehicle_id может быть NULL при ручной отметке)
        $where="e.company_id=? AND e.event_type IN ('vehicle_entry','vehicle_exit') AND DATE(e.event_time) BETWEEN ? AND ?";
        $params=[$cid,$df,$dt];
        $this->restrictEvents($where,$params);
        $total=DB::fetch("SELECT COUNT(*) c FROM pass_events e WHERE $where",$params)['c'];
        $export=$this->exportRequested();
        if(!$export){['perPage'=>$perPage,'page'=>$page,'offset'=>$offset]=table_page('jtransport',(int)$total);}
        else{$perPage=25;$page=1;$offset=0;}
        $limit=$export?'':" LIMIT $perPage OFFSET $offset";
        // Берём данные авто: сначала через e.vehicle_id, если NULL — через первый автомобиль пропуска
        $items=$this->listRows(
            "SELECT e.*,b.name branch_name,cp.name cp_name,u.full_name guard_name,p.pass_number,
                    v.plate_number,v.vehicle_type,v.brand,v.model,v.color,v.trailer_number,v.cargo_description,v.organization_name
             FROM pass_events e
             LEFT JOIN branches b ON e.branch_id=b.id
             LEFT JOIN checkpoints cp ON e.checkpoint_id=cp.id
             LEFT JOIN users u ON e.guard_user_id=u.id
             LEFT JOIN passes p ON p.id=e.pass_id
             LEFT JOIN pass_request_vehicles v ON v.id=COALESCE(
                 e.vehicle_id,
                 (SELECT pv.vehicle_id FROM pass_vehicles pv WHERE pv.pass_id=e.pass_id ORDER BY pv.vehicle_id LIMIT 1)
             )
             WHERE $where
             ORDER BY e.event_time DESC,e.id DESC$limit",
            $params
        ,$export);
        if($export){
            $rows=$this->csvRows(fn($r)=>[$r['event_time'],strip_tags(event_type_label($r['event_type'])),$r['plate_number']??'',$r['vehicle_type']??'',$r['brand'].' '.($r['model']??''),$r['color']??'',$r['trailer_number']??'',$r['cargo_description']??'',$r['cp_name'],$r['guard_name']],$items);
            $this->exportCsv($rows,['Время','Событие','Гос. номер','Тип ТС','Марка/Модель','Цвет','Прицеп','Груз','КПП','Охрана'],'journal_transport_'.$df.'_'.$dt);
        }
        $pageTitle='Журнал транспорта'; include __DIR__.'/../../views/journals/transport.php';
    }

    public function audit(): void {
        Auth::requirePermission('admin.audit');
        $cid=$this->cid();
        [$df,$dt]=$this->dateRange(date('Y-m-d',strtotime('-30 days')),date('Y-m-d'));
        $qu=$this->queryText('q');
        $where='DATE(a.created_at) BETWEEN ? AND ?';$params=[$df,$dt];
        if(!Auth::isGlobalAdmin()){$where.=' AND a.company_id=?';$params[]=$cid;}
        if($qu!==''){
            $like='%'.strtr($qu,['!'=>'!!','%'=>'!%','_'=>'!_']).'%';
            $where.=" AND (u.full_name LIKE ? ESCAPE '!' OR a.action LIKE ? ESCAPE '!' OR a.ip_address LIKE ? ESCAPE '!' OR c.name LIKE ? ESCAPE '!')";
            array_push($params,$like,$like,$like,$like);
        }
        $from=' FROM audit_log a LEFT JOIN users u ON a.user_id=u.id LEFT JOIN companies c ON a.company_id=c.id WHERE '.$where;
        $total=(int)DB::fetch('SELECT COUNT(*) n'.$from,$params)['n'];
        $export=$this->exportRequested();
        if(!$export){['perPage'=>$perPage,'page'=>$page,'offset'=>$offset]=table_page('jaudit',(int)$total);}
        else{$perPage=25;$page=1;$offset=0;}
        $limit=$export?'':" LIMIT $perPage OFFSET $offset";
        $items=$this->listRows('SELECT a.*,u.full_name,c.name company_name'.$from.' ORDER BY a.created_at DESC,a.id DESC'.$limit,$params,$export);
        if($export){
            $rows=$this->csvRows(fn($r)=>[$r['created_at'],$r['company_name']??'',$r['full_name'],$r['action'],$r['entity_type'],$r['entity_id'],$r['ip_address']],$items);
            $this->exportCsv($rows,['Время','Компания','Пользователь','Действие','Объект','ID','IP'],'journal_audit_'.$df.'_'.$dt);
        }
        $pageTitle='Журнал аудита';include __DIR__.'/../../views/journals/audit.php';
    }

}
