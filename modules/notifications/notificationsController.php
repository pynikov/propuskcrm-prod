<?php
class NotificationsController {
    public function index(): void {
        Auth::require();
        $total=(int)DB::fetch("SELECT COUNT(*) n FROM notifications WHERE user_id=?",[Auth::id()])['n'];
        ['perPage'=>$perPage,'page'=>$page,'offset'=>$offset]=table_page('notifications',$total);
        $items=DB::fetchAll("SELECT n.*,p.id notification_pass_id,p.checkpoint_id notification_checkpoint_id,
                rq.id notification_request_id,rq.initiator_id notification_initiator_id
            FROM notifications n
            LEFT JOIN passes p ON p.company_id=n.company_id AND p.id=CASE
                WHEN n.related_type='pass' THEN n.related_id
                WHEN n.related_type='request' THEN (SELECT p2.id FROM passes p2 WHERE p2.request_id=n.related_id AND p2.company_id=n.company_id ORDER BY p2.id DESC LIMIT 1)
                ELSE NULL END
            LEFT JOIN pass_requests rq ON rq.company_id=n.company_id AND
                rq.id=CASE WHEN n.related_type='request' THEN n.related_id ELSE p.request_id END
            WHERE n.user_id=? ORDER BY n.created_at DESC,n.id DESC LIMIT $perPage OFFSET $offset",[Auth::id()]);
        $checkpointIds=Auth::can('kpp.view')?accessible_checkpoint_ids():[];
        foreach($items as &$item){
            $item['link_href']=null;$item['link_label']='';
            if(!$item['company_id'] || (int)$item['company_id']!==(int)Auth::companyId())continue;
            $ownRequest=(int)($item['notification_initiator_id']??0)===Auth::id();
            $canReadRequest=Auth::can('request.view_all')||$ownRequest;
            $canUseCheckpoint=in_array((int)($item['notification_checkpoint_id']??0),$checkpointIds,true);
            if($item['related_type']==='request' && $item['notification_request_id'] && $canReadRequest){
                $item['link_href']=(Auth::can('request.approve')?'/approvals/view?id=':'/requests/view?id=').(int)$item['notification_request_id'];
                $item['link_label']='Открыть заявку';
            }elseif($item['notification_pass_id'] && Auth::can('pass.view') && ($canReadRequest||$canUseCheckpoint)){
                $item['link_href']='/passes/view?id='.(int)$item['notification_pass_id'];$item['link_label']='Открыть пропуск';
            }elseif($item['notification_pass_id'] && $canUseCheckpoint){
                $item['link_href']='/kpp/view?id='.(int)$item['notification_pass_id'];$item['link_label']='Открыть на КПП';
            }
        }
        unset($item);
        $pageTitle='Уведомления'; include __DIR__.'/../../views/notifications/index.php';
    }
    public function mark_read(): void {
        Auth::require(); csrf_check();
        DB::execute("UPDATE notifications SET is_read=1 WHERE user_id=?",[Auth::id()]);
        redirect('/notifications');
    }
}
