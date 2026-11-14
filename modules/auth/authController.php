<?php
class AuthController {
    public function login_form(): void {
        if (Auth::check()) { redirect('/dashboard'); }
        $pageTitle = 'Вход в систему';
        include __DIR__.'/../../views/auth/login.php';
    }
    public function login(): void {
        csrf_check();
        $email = is_string($_POST['email'] ?? null) ? trim($_POST['email']) : '';
        $pass = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
        if (strlen($email)>255 || strlen($pass)>4096) {
            http_response_code(400);
            flash('error','Проверьте данные формы входа');
            $pageTitle='Вход в систему';
            include __DIR__.'/../../views/auth/login.php';
            return;
        }
        if (Auth::login($email, $pass)) {
            redirect('/dashboard');
        }
        if (Auth::retryAfter()>0) {
            http_response_code(429);
            header('Retry-After: '.Auth::retryAfter());
            flash('error','Слишком много попыток входа. Подождите и повторите попытку позже.');
            $pageTitle='Вход в систему';
            include __DIR__.'/../../views/auth/login.php';
            return;
        }
        flash('error', 'Неверный логин или пароль');
        $pageTitle='Вход в систему';
        include __DIR__.'/../../views/auth/login.php';
    }
    public function logout(): void { csrf_check(); Auth::logout(); }
    public function forbidden(): void { forbidden(); }
    public function dashboard(): void {
        if (!Auth::check() && parse_url((string)($_SERVER['REQUEST_URI'] ?? ''), PHP_URL_PATH) === '/') { $this->login_form(); return; }
        Auth::require();
        $user      = Auth::user();
        $cid       = Auth::companyId();
        $isGlobal  = Auth::isGlobalAdmin();
        sync_expired_passes($cid);

        if ($isGlobal) {
            // Глобальный админ — статистика по всей системе
            $stats['companies']       = DB::fetch("SELECT COUNT(*) c FROM companies")['c'];
            $stats['requests_total']  = DB::fetch("SELECT COUNT(*) c FROM pass_requests")['c'];
            $stats['requests_pending']= DB::fetch("SELECT COUNT(*) c FROM pass_requests WHERE status='pending'")['c'];
            $stats['passes_active']   = DB::fetch("SELECT COUNT(*) c FROM passes WHERE status='active' AND date_to >= CURDATE()")['c'];
            $stats['users_total']     = DB::fetch("SELECT COUNT(*) c FROM users WHERE is_active=1 AND is_global_admin=0")['c'];
            ['perPage'=>$perPage,'page'=>$page,'offset'=>$offset]=table_page('dashboard_companies',(int)$stats['companies']);
            $total=(int)$stats['companies'];
            // Таблица компаний с их показателями
            $companies = DB::fetchAll(
                "SELECT c.*,
                    (SELECT COUNT(*) FROM users u WHERE u.company_id=c.id AND u.is_active=1) users_count,
                    (SELECT COUNT(*) FROM pass_requests r WHERE r.company_id=c.id) req_total,
                    (SELECT COUNT(*) FROM pass_requests r WHERE r.company_id=c.id AND r.status='pending') req_pending,
                    (SELECT COUNT(*) FROM passes p WHERE p.company_id=c.id AND p.status='active' AND p.date_to>=CURDATE()) passes_active,
                    (SELECT u.full_name FROM users u JOIN roles r ON u.role_id=r.id WHERE u.company_id=c.id AND r.code='company_admin' LIMIT 1) admin_name
                 FROM companies c ORDER BY c.name,c.id LIMIT $perPage OFFSET $offset");
            $recentRequests = [];
        } elseif ($cid) {
            if(Auth::can('request.view_all')){
                $scope='company_id=?'; $scopeParams=[$cid];
            } else {
                $scope='company_id=? AND initiator_id=?'; $scopeParams=[$cid,Auth::id()];
            }
            $stats['requests_total']  = DB::fetch("SELECT COUNT(*) c FROM pass_requests WHERE $scope",$scopeParams)['c'];
            $stats['requests_pending']= DB::fetch("SELECT COUNT(*) c FROM pass_requests WHERE $scope AND status='pending'",$scopeParams)['c'];
            if(Auth::can('request.view_all')){
                $stats['passes_active']=DB::fetch("SELECT COUNT(*) c FROM passes WHERE company_id=? AND status='active' AND date_to>=CURDATE()",[$cid])['c'];
            } elseif(Auth::can('kpp.view')){
                $cpIds=accessible_checkpoint_ids();
                if($cpIds){
                    $marks=implode(',',array_fill(0,count($cpIds),'?'));
                    $stats['passes_active']=DB::fetch("SELECT COUNT(*) c FROM passes WHERE company_id=? AND checkpoint_id IN ($marks) AND status='active' AND date_to>=CURDATE()",array_merge([$cid],$cpIds))['c'];
                } else $stats['passes_active']=0;
            } else {
                $stats['passes_active']=DB::fetch("SELECT COUNT(*) c FROM passes p JOIN pass_requests r ON r.id=p.request_id WHERE p.company_id=? AND r.initiator_id=? AND p.status='active' AND p.date_to>=CURDATE()",[$cid,Auth::id()])['c'];
            }
            if (Auth::can('kpp.view')) {
                $cpIds=$cpIds??accessible_checkpoint_ids();
                if($cpIds){
                    $marks=implode(',',array_fill(0,count($cpIds),'?'));
                    $stats['events_today']=DB::fetch("SELECT COUNT(*) c FROM pass_events WHERE company_id=? AND checkpoint_id IN ($marks) AND DATE(event_time)=CURDATE()",array_merge([$cid],$cpIds))['c'];
                } else $stats['events_today']=0;
            }
            $total=(int)$stats['requests_total'];
            ['perPage'=>$perPage,'page'=>$page,'offset'=>$offset]=table_page('dashboard_requests',$total,10);
            $recentScope=str_replace(['company_id','initiator_id'],['pr.company_id','pr.initiator_id'],$scope);
            $recentRequests = DB::fetchAll(
                "SELECT pr.*, u.full_name initiator_name FROM pass_requests pr
                 LEFT JOIN users u ON pr.initiator_id=u.id
                 WHERE $recentScope ORDER BY pr.created_at DESC,pr.id DESC LIMIT $perPage OFFSET $offset",$scopeParams);
        }

        $notifications  = DB::fetchAll(
            "SELECT * FROM notifications WHERE user_id=? ORDER BY created_at DESC LIMIT 5",[Auth::id()]);
        $recentRequests = $recentRequests ?? [];
        $companies      = $companies ?? [];
        $stats          = $stats ?? [];
        $pageTitle = 'Дашборд';
        include __DIR__.'/../../views/dashboard/index.php';
    }
}
