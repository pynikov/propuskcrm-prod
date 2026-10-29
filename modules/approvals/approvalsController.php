<?php
class ApprovalsController {
    public function index(): void {
        Auth::requirePermission('request.approve');
        $cid = Auth::companyId();
        $pendingTotal = (int)DB::fetch("SELECT COUNT(*) n FROM pass_requests WHERE company_id=? AND status='pending'",[$cid])['n'];
        $status = query_text('status', 'pending', 30);
        $search = query_text('q');
        $where = "pr.company_id=?"; $params=[$cid];
        if($status) { $where .= " AND pr.status=?"; $params[]=$status; }
        if($search) { $where .= " AND (pr.request_number LIKE ? OR u.full_name LIKE ?)"; $params=[...$params,"%$search%","%$search%"]; }
        $total   = DB::fetch("SELECT COUNT(*) c FROM pass_requests pr LEFT JOIN users u ON pr.initiator_id=u.id WHERE $where",$params)['c'];
        ['perPage'=>$perPage,'page'=>$page,'offset'=>$offset] = table_page('approvals', (int)$total);
        $requests = DB::fetchAll("SELECT pr.*,u.full_name as initiator_name,b.name as branch_name FROM pass_requests pr LEFT JOIN users u ON pr.initiator_id=u.id LEFT JOIN branches b ON pr.branch_id=b.id WHERE $where ORDER BY pr.submitted_at DESC,pr.id DESC LIMIT $perPage OFFSET $offset",$params);
        $pageTitle='Согласование заявок';
        include __DIR__.'/../../views/approvals/list.php';
    }
    public function view(): void {
        Auth::requirePermission('request.approve');
        $id=query_id('id');
        $cid=Auth::companyId();
        $req=DB::fetch("SELECT pr.*,b.name as branch_name,cp.name as checkpoint_name,u.full_name as initiator_name,bld.name as building_name,rm.name as room_name FROM pass_requests pr LEFT JOIN branches b ON pr.branch_id=b.id LEFT JOIN checkpoints cp ON pr.checkpoint_id=cp.id LEFT JOIN users u ON pr.initiator_id=u.id LEFT JOIN buildings bld ON pr.building_id=bld.id LEFT JOIN rooms rm ON pr.room_id=rm.id WHERE pr.id=? AND pr.company_id=?",[$id,$cid]);
        if(!$req){flash('error','Заявка не найдена');redirect(table_return('approvals','/approvals'));}
        $visitors=DB::fetchAll("SELECT * FROM pass_request_visitors WHERE request_id=?",[$id]);
        $vehicles=DB::fetchAll("SELECT * FROM pass_request_vehicles WHERE request_id=?",[$id]);
        $historyTotal=(int)DB::fetch('SELECT COUNT(*) n FROM pass_request_history WHERE request_id=?',[$id])['n'];
        ['perPage'=>$historyPerPage,'page'=>$historyPage,'offset'=>$historyOffset]=table_page('approval_history',$historyTotal,10,'history_page','history_per_page');
        $history=DB::fetchAll("SELECT h.*,u.full_name FROM pass_request_history h LEFT JOIN users u ON h.user_id=u.id WHERE h.request_id=? ORDER BY h.created_at DESC,h.id DESC LIMIT $historyPerPage OFFSET $historyOffset",[$id]);
        Auth::audit('view.passport','pass_request',$id,'approver view');
        $pageTitle='Заявка '.$req['request_number'];
        include __DIR__.'/../../views/approvals/view.php';
    }
    public function approve(): void {
        Auth::requirePermission('request.approve');
        csrf_check();
        $id=post_id('id'); $cid=Auth::companyId();
        $raw=$_POST['comment']??'';
        if($error=business_text_error($raw,'Комментарий к согласованию')){request_form_remember('approval-approve-'.$id,['comment'=>is_scalar($raw)?(string)$raw:'']);flash('error',$error);redirect('/approvals/view?id='.$id);}
        $message=trim((string)$raw);
        try {
        $passNum=DB::transaction(function() use($id,$cid,$message){
            $req=DB::fetch(
                "SELECT * FROM pass_requests
                 WHERE id=? AND company_id=? AND status='pending' FOR UPDATE",
                [$id,$cid]
            );
            if(!$req) return null;
            require_once __DIR__.'/../requests/requestsController.php';
            if($error=(new RequestsController())->validateStored($req,(int)$cid))throw new DomainException($error);
            if(DB::fetch("SELECT id FROM passes WHERE request_id=? LIMIT 1",[$id])){
                throw new DomainException('Для заявки уже существует пропуск');
            }
            $visitors=DB::fetchAll("SELECT id FROM pass_request_visitors WHERE request_id=?",[$id]);
            if(!$visitors) throw new DomainException('Нельзя согласовать заявку без посетителей');
            if(in_array($req['access_type'],['vehicle','combined'],true)
                && !DB::fetch("SELECT id FROM pass_request_vehicles WHERE request_id=? LIMIT 1",[$id])){
                throw new DomainException('Для транспортного доступа не указан автомобиль');
            }
            DB::execute("UPDATE pass_requests SET status='approved',approver_id=?,approved_at=NOW(),updated_at=NOW() WHERE id=?",[Auth::id(),$id]);
            DB::execute("INSERT INTO pass_request_history (request_id,user_id,action,old_status,new_status,comment) VALUES (?,?,?,?,?,?)",[$id,Auth::id(),'Согласовано','pending','approved',$message]);
            $passNum='ПРОПУСК-'.date('Y').'-'.str_pad($id,5,'0',STR_PAD_LEFT);
            $pid=DB::insert("INSERT INTO passes (request_id,company_id,branch_id,checkpoint_id,pass_number,pass_type,access_type,date_from,date_to,time_from,time_to,status) VALUES (?,?,?,?,?,?,?,?,?,?,?,'active')",[$id,$cid,$req['branch_id'],$req['checkpoint_id'],$passNum,$req['pass_type'],$req['access_type'],$req['date_from'],$req['date_to'],$req['time_from'],$req['time_to']]);
            foreach($visitors as $v) DB::execute("INSERT INTO pass_visitors (pass_id,visitor_id) VALUES (?,?)",[$pid,$v['id']]);
            $vehicles=DB::fetchAll("SELECT id FROM pass_request_vehicles WHERE request_id=?",[$id]);
            foreach($vehicles as $v) DB::execute("INSERT INTO pass_vehicles (pass_id,vehicle_id) VALUES (?,?)",[$pid,$v['id']]);
            DB::execute("INSERT INTO notifications (company_id,user_id,title,body,type,related_type,related_id) VALUES (?,?,?,?,?,?,?)",[$cid,$req['initiator_id'],"Заявка {$req['request_number']} согласована","Пропуск $passNum создан и активен",'success','request',$id]);
            Auth::audit('request.approve','pass_request',$id);
            return $passNum;
        });
        }catch(DomainException $e){flash('error',$e->getMessage());redirect('/approvals/view?id='.$id);}
        if(!$passNum){flash('error','Заявка уже обработана или недоступна');redirect(table_return('approvals','/approvals'));}
        flash('success',"Заявка согласована. Пропуск $passNum создан.");
        redirect(table_return('approvals','/approvals'));
    }
    public function reject(): void {
        Auth::requirePermission('request.reject');csrf_check();
        $id=post_id('id');$cid=Auth::companyId();$raw=$_POST['reason']??'';
        if($error=business_text_error($raw,'Причина отклонения')){request_form_remember('approval-reject-'.$id,['reason'=>is_scalar($raw)?(string)$raw:'']);flash('error',$error);redirect('/approvals/view?id='.$id);}
        $message=trim((string)$raw);
        if($message===''){flash('error','Укажите причину или комментарий');redirect('/approvals/view?id='.$id);}
        try{
            DB::transaction(function()use($id,$cid,$message){
                $req=DB::fetch("SELECT * FROM pass_requests WHERE id=? AND company_id=? FOR UPDATE",[$id,$cid]);
                if(!$req || $req['status']!=='pending')throw new DomainException('Заявка уже обработана или недоступна');
                DB::execute("UPDATE pass_requests SET status='rejected',approver_id=?,rejection_reason=?,updated_at=NOW() WHERE id=?",[Auth::id(),$message,$id]);
                DB::execute("INSERT INTO pass_request_history(request_id,user_id,action,old_status,new_status,comment)VALUES(?,?,?,?,?,?)",[$id,Auth::id(),'Отклонено','pending','rejected',$message]);
                DB::execute("INSERT INTO notifications(company_id,user_id,title,body,type,related_type,related_id)VALUES(?,?,?,?,?,?,?)",[$cid,$req['initiator_id'],'Заявка '.$req['request_number'].' отклонена',$message,'warning','request',$id]);
                Auth::audit('request.reject','pass_request',$id,$message);
            });
            flash('success','Решение сохранено');
        }catch(DomainException $e){flash('error',$e->getMessage());}
        redirect(table_return('approvals','/approvals'));
    }

    public function revise(): void {
        Auth::requirePermission('request.revise');csrf_check();
        $id=post_id('id');$cid=Auth::companyId();$raw=$_POST['comment']??'';
        if($error=business_text_error($raw,'Комментарий к доработке')){request_form_remember('approval-revise-'.$id,['comment'=>is_scalar($raw)?(string)$raw:'']);flash('error',$error);redirect('/approvals/view?id='.$id);}
        $message=trim((string)$raw);
        if($message===''){flash('error','Укажите причину или комментарий');redirect('/approvals/view?id='.$id);}
        try{
            DB::transaction(function()use($id,$cid,$message){
                $req=DB::fetch("SELECT * FROM pass_requests WHERE id=? AND company_id=? FOR UPDATE",[$id,$cid]);
                if(!$req || $req['status']!=='pending')throw new DomainException('Заявка уже обработана или недоступна');
                DB::execute("UPDATE pass_requests SET status='revision',approver_id=?,revision_comment=?,updated_at=NOW() WHERE id=?",[Auth::id(),$message,$id]);
                DB::execute("INSERT INTO pass_request_history(request_id,user_id,action,old_status,new_status,comment)VALUES(?,?,?,?,?,?)",[$id,Auth::id(),'Возвращено на доработку','pending','revision',$message]);
                DB::execute("INSERT INTO notifications(company_id,user_id,title,body,type,related_type,related_id)VALUES(?,?,?,?,?,?,?)",[$cid,$req['initiator_id'],'Заявка '.$req['request_number'].' требует доработки',$message,'warning','request',$id]);
                Auth::audit('request.revise','pass_request',$id,$message);
            });
            flash('success','Решение сохранено');
        }catch(DomainException $e){flash('error',$e->getMessage());}
        redirect(table_return('approvals','/approvals'));
    }

}
