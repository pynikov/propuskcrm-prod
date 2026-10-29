<?php
class PassesController {
    public function index(): void {
        Auth::requirePermission('pass.view');
        $cid=Auth::companyId();
        sync_expired_passes($cid);
        $s=query_text('status', '', 30); $q=query_text('q');
        $where="p.company_id=?"; $params=[$cid];
        if(!Auth::can('request.view_all')){
            if(Auth::can('kpp.view')){
                $ids=accessible_checkpoint_ids();
                if(!$ids) $where.=" AND 1=0";
                else {
                    $where.=" AND p.checkpoint_id IN (".implode(',',array_fill(0,count($ids),'?')).")";
                    array_push($params,...$ids);
                }
            } else {
                $where.=" AND EXISTS (
                    SELECT 1 FROM pass_requests pr
                    WHERE pr.id=p.request_id AND pr.initiator_id=?
                )";
                $params[]=Auth::id();
            }
        }
        if($s){$where.=" AND p.status=?";$params[]=$s;}
        if($q){$where.=" AND p.pass_number LIKE ?";$params[]="%$q%";}
        $total   = DB::fetch("SELECT COUNT(*) c FROM passes p WHERE $where",$params)['c'];
        ['perPage'=>$perPage,'page'=>$page,'offset'=>$offset] = table_page('passes', (int)$total);
        $passes=DB::fetchAll("SELECT p.*,b.name branch_name,cp.name cp_name FROM passes p LEFT JOIN branches b ON p.branch_id=b.id LEFT JOIN checkpoints cp ON p.checkpoint_id=cp.id WHERE $where ORDER BY p.created_at DESC,p.id DESC LIMIT $perPage OFFSET $offset",$params);
        $pageTitle='Пропуска'; include __DIR__.'/../../views/passes/list.php';
    }
    public function view(): void {
        Auth::requirePermission('pass.view');
        $id=query_id('id'); $cid=Auth::companyId();
        sync_expired_passes($cid);
        $where="p.id=? AND p.company_id=?";
        $params=[$id,$cid];
        if(!Auth::can('request.view_all')){
            if(Auth::can('kpp.view')){
                $ids=accessible_checkpoint_ids();
                if(!$ids) $where.=" AND 1=0";
                else {
                    $where.=" AND p.checkpoint_id IN (".implode(',',array_fill(0,count($ids),'?')).")";
                    array_push($params,...$ids);
                }
            } else {
                $where.=" AND EXISTS (
                    SELECT 1 FROM pass_requests pr
                    WHERE pr.id=p.request_id AND pr.initiator_id=?
                )";
                $params[]=Auth::id();
            }
        }
        $pass=DB::fetch("SELECT p.*,b.name branch_name,cp.name cp_name FROM passes p LEFT JOIN branches b ON p.branch_id=b.id LEFT JOIN checkpoints cp ON p.checkpoint_id=cp.id WHERE $where",$params);
        if(!$pass){flash('error','Пропуск не найден');redirect(table_return('passes','/passes'));}
        $visitors=DB::fetchAll("SELECT v.* FROM pass_request_visitors v JOIN pass_visitors pv ON pv.visitor_id=v.id WHERE pv.pass_id=?",[$id]);
        $vehicles=DB::fetchAll("SELECT v.* FROM pass_request_vehicles v JOIN pass_vehicles pv ON pv.vehicle_id=v.id WHERE pv.pass_id=?",[$id]);
        $eventsTotal=(int)DB::fetch('SELECT COUNT(*) n FROM pass_events WHERE pass_id=?',[$id])['n'];
        ['perPage'=>$eventsPerPage,'page'=>$eventsPage,'offset'=>$eventsOffset]=table_page('pass_events',$eventsTotal,10,'events_page','events_per_page');
        $events=DB::fetchAll("SELECT e.*,u.full_name guard_name FROM pass_events e LEFT JOIN users u ON e.guard_user_id=u.id WHERE e.pass_id=? ORDER BY e.event_time DESC,e.id DESC LIMIT $eventsPerPage OFFSET $eventsOffset",[$id]);
        $req=DB::fetch("SELECT * FROM pass_requests WHERE id=?",[$pass['request_id']]);
        $pageTitle='Пропуск '.$pass['pass_number']; include __DIR__.'/../../views/passes/view.php';
    }
    public function revoke(): void {
        Auth::requirePermission('pass.revoke');csrf_check();
        $id=post_id('id');$raw=$_POST['reason']??'';
        if($error=business_text_error($raw,'Причина аннулирования')){request_form_remember('pass-revoke-'.$id,['reason'=>is_scalar($raw)?(string)$raw:'']);flash('error',$error);redirect('/passes/view?id='.$id);}
        $reason=trim((string)$raw);
        if($reason===''){flash('error','Укажите причину аннулирования');redirect('/passes/view?id='.$id);}
        try{
            DB::transaction(function()use($id,$reason){
                $pass=DB::fetch("SELECT * FROM passes WHERE id=? AND company_id=? FOR UPDATE",[$id,Auth::companyId()]);
                if(!$pass||$pass['status']!=='active')throw new DomainException('Пропуск уже обработан или недоступен');
                DB::execute("UPDATE passes SET status='revoked',revoked_reason=?,revoked_by=?,revoked_at=NOW(),updated_at=NOW() WHERE id=?",[$reason,Auth::id(),$id]);
                Auth::audit('pass.revoke','pass',$id,$reason);
            });
            flash('success','Пропуск аннулирован');
        }catch(DomainException $e){flash('error',$e->getMessage());}
        redirect('/passes/view?id='.$id);
    }
}
