<?php
class Auth {
    private static int $retryAfter = 0;
    public static function start(): void {
        if (PHP_SAPI !== 'cli') { header('X-Robots-Tag: noindex, nofollow, noarchive'); }
        if (session_status() === PHP_SESSION_NONE) {
            ini_set('session.use_strict_mode','1');
            ini_set('session.gc_maxlifetime',(string)SESSION_LIFETIME);
            session_set_cookie_params(['lifetime'=>SESSION_LIFETIME,'path'=>'/',
                'secure'=>parse_url(APP_URL,PHP_URL_SCHEME)==='https' || (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS']!=='off'),
                'httponly'=>true,'samesite'=>'Lax']);
            session_start();
        }
        if (isset($_SESSION['last_activity']) && time()-(int)$_SESSION['last_activity']>SESSION_LIFETIME) self::clearSession();
        if (isset($_SESSION['user'])) {
            $user=self::loadUser((int)$_SESSION['user']['id']);
            $signature=$user ? self::securitySignature($user) : '';
            if (!$user || !self::isEnabled($user) || !is_string($_SESSION['auth_signature'] ?? null)
                || !hash_equals($_SESSION['auth_signature'],$signature)) {
                self::securityAudit('session.revoked','',$user ? (int)$user['id'] : null);
                self::clearSession();
                $_SESSION['flash']['error']='Права доступа изменились или сессия завершена. Войдите заново.';
            } else {
                unset($user['password_hash'],$user['company_active']);
                $_SESSION['user']=$user;
            }
        }
        $path=parse_url((string)($_SERVER['REQUEST_URI'] ?? ''),PHP_URL_PATH);
        $background=(($_SERVER['REQUEST_METHOD'] ?? '')==='GET' && $path==='/kpp' && ($_SERVER['HTTP_X_PROPUSK_BACKGROUND'] ?? '')==='1')
            || (($_SERVER['REQUEST_METHOD'] ?? '')==='POST' && $path==='/errors/client');
        if (!$background || !isset($_SESSION['last_activity'])) $_SESSION['last_activity']=time();
    }
    private static function clearSession(): void {
        $_SESSION=[];
        if (session_status()===PHP_SESSION_ACTIVE) session_regenerate_id(true);
    }
    private static function loadUser(int $id): ?array {
        $user=DB::fetch("SELECT u.*,r.code role_code,r.name role_name,c.is_active company_active
            FROM users u LEFT JOIN roles r ON r.id=u.role_id LEFT JOIN companies c ON c.id=u.company_id WHERE u.id=?",[$id]);
        if (!$user) return null;
        $user['permissions']=array_column(DB::fetchAll("SELECT p.code FROM permissions p JOIN role_permissions rp ON rp.permission_id=p.id WHERE rp.role_id=? ORDER BY p.code",[$user['role_id']]),'code');
        return $user;
    }
    private static function isEnabled(array $user): bool {
        return (int)$user['is_active']===1 && ((bool)$user['is_global_admin'] || ((int)($user['company_id'] ?? 0)>0 && (int)($user['company_active'] ?? 0)===1));
    }
    private static function securitySignature(array $user): string {
        return hash('sha256',json_encode([(int)$user['id'],(int)$user['is_active'],(int)($user['company_id'] ?? 0),
            (int)($user['role_id'] ?? 0),(int)$user['is_global_admin'],(string)$user['password_hash'],$user['permissions']],JSON_THROW_ON_ERROR));
    }
    /** До проверки пароля резервируем общий лимит учётной записи и источника под блокировкой строк. */
    private static function reserveLoginAttempt(string $email): bool {
        $now=time();
        $keys=[hash('sha256','account:'.mb_strtolower($email,'UTF-8'))=>5,
            hash('sha256','source:'.($_SERVER['REMOTE_ADDR'] ?? 'unknown'))=>100];
        ksort($keys);
        $retry=DB::transaction(function() use($keys,$now): int {
            $rows=[];
            foreach ($keys as $key=>$limit) {
                DB::execute('INSERT INTO auth_login_throttle (bucket_key,window_started,attempts,blocked_until,updated_at) VALUES (?,?,0,0,?) ON DUPLICATE KEY UPDATE bucket_key=bucket_key',[$key,$now,$now]);
                $row=DB::fetch('SELECT * FROM auth_login_throttle WHERE bucket_key=? FOR UPDATE',[$key]);
                if ((int)$row['blocked_until']>$now) return (int)$row['blocked_until']-$now;
                if ($now-(int)$row['window_started']>=900 || ($limit===5 && (int)$row['blocked_until']>0)) { $row['attempts']=0; $row['window_started']=$now; }
                $rows[$key]=[$row,$limit];
            }
            foreach ($rows as $key=>[$row,$limit]) {
                if ((int)$row['attempts']>=$limit) {
                    $until=$limit===5 ? $now+60 : (int)$row['window_started']+900;
                    DB::execute('UPDATE auth_login_throttle SET blocked_until=?,updated_at=? WHERE bucket_key=?',[$until,$now,$key]);
                    return max(1,$until-$now);
                }
            }
            foreach ($rows as $key=>[$row,$limit]) DB::execute('UPDATE auth_login_throttle SET window_started=?,attempts=?,blocked_until=0,updated_at=? WHERE bucket_key=?',[(int)$row['window_started'],(int)$row['attempts']+1,$now,$key]);
            DB::execute('DELETE FROM auth_login_throttle WHERE updated_at<? LIMIT 500',[$now-86400]);
            return 0;
        });
        self::$retryAfter=$retry;
        return $retry===0;
    }
    public static function retryAfter(): int { return self::$retryAfter; }
    private static function securityAudit(string $action,string $email,?int $userId=null): void {
        if (class_exists('Demo', false) && Demo::enabled()) return;
        DB::execute('INSERT INTO audit_log (user_id,action,entity_type,ip_address,user_agent,comment) VALUES (?,?,?,?,?,?)',
            [$userId,$action,'authentication',substr((string)($_SERVER['REMOTE_ADDR'] ?? ''),0,45),
             mb_substr((string)($_SERVER['HTTP_USER_AGENT'] ?? ''),0,1000,'UTF-8'),
             $email!=='' ? 'account_sha256='.hash('sha256',mb_strtolower($email,'UTF-8')) : null]);
    }
    public static function login(string $email,string $password): bool {
        self::$retryAfter=0;
        $demo = class_exists('Demo', false) && Demo::enabled();
        if ($demo) {
            Demo::ensureReady();
            self::$retryAfter = Demo::reserveLoginAttempt();
            if (self::$retryAfter > 0) return false;
            // В публичном демо не разрешаем вход случайно импортированной рабочей учётной записи.
            if (!in_array($email, array_column(Demo::catalog(), 'email'), true)) return false;
        }
        $row=DB::fetch('SELECT id,email FROM users WHERE email=?',[$email]);
        $identity=$row ? (string)$row['email'] : $email;
        if (!$demo && !self::reserveLoginAttempt($identity)) { self::securityAudit('login.throttled',$identity); return false; }
        $user=$row ? self::loadUser((int)$row['id']) : null;
        $hash=$user['password_hash'] ?? '$2y$12$HaTcNd6l2xP1ZEaQiRDaqeJOeXi9X2YeyYESJirKWuQOVffS/rpNK';
        $valid=password_verify($password,$hash);
        if (!$user || !$valid || !self::isEnabled($user)) { self::securityAudit('login.failed',$identity); return false; }
        if (!$demo) DB::execute('DELETE FROM auth_login_throttle WHERE bucket_key=?',[hash('sha256','account:'.mb_strtolower($identity,'UTF-8'))]);
        self::clearSession();
        $_SESSION['auth_signature']=self::securitySignature($user);
        unset($user['password_hash'],$user['company_active']);
        $_SESSION['user']=$user;
        $_SESSION['last_activity']=time();
        if (!$demo) DB::execute('UPDATE users SET last_login=NOW() WHERE id=?',[$user['id']]);
        self::audit('login','user',(int)$user['id']);
        return true;
    }
    public static function logout(): void {
        if (isset($_SESSION['user'])) self::audit('logout','user',self::id());
        $_SESSION=[];
        if (ini_get('session.use_cookies')) {
            $p=session_get_cookie_params();
            setcookie(session_name(),'', ['expires'=>time()-42000,'path'=>$p['path'],'domain'=>$p['domain'],'secure'=>$p['secure'],'httponly'=>$p['httponly'],'samesite'=>'Lax']);
        }
        session_destroy();header('Location: '.APP_URL.'/');exit;
    }
    public static function user(): ?array { return $_SESSION['user'] ?? null; }
    public static function check(): bool { return isset($_SESSION['user']); }
    public static function require(): void { if (!self::check()) { header('Location: '.APP_URL.'/');exit; } }
    public static function can(string $permission): bool {
        $user=self::user();return $user && ((bool)$user['is_global_admin'] || in_array($permission,$user['permissions'] ?? [],true));
    }
    public static function requirePermission(string $permission): void {
        self::require();if (!self::can($permission)) { http_response_code(403);include __DIR__.'/../views/errors/403.php';exit; }
    }
    public static function id(): int { return (int)($_SESSION['user']['id'] ?? 0); }
    public static function companyId(): ?int { $v=$_SESSION['user']['company_id'] ?? null;return $v ? (int)$v : null; }
    public static function roleCode(): string { return $_SESSION['user']['role_code'] ?? ''; }
    public static function isGlobalAdmin(): bool { return (bool)($_SESSION['user']['is_global_admin'] ?? false); }
    public static function isCompanyAdmin(): bool { return self::roleCode()==='company_admin'; }
    public static function audit(string $action,string $entityType='',int $entityId=0,string $comment='',array $before=[],array $after=[]): void {
        if (class_exists('Demo', false) && Demo::enabled()) return;
        foreach (['password','password_hash','_csrf','auth_signature'] as $secret) {unset($before[$secret],$after[$secret]);}
        DB::execute('INSERT INTO audit_log (company_id,user_id,action,entity_type,entity_id,ip_address,user_agent,comment,old_value,new_value) VALUES (?,?,?,?,?,?,?,?,?,?)',
            [self::companyId(),self::id() ?: null,$action,$entityType,$entityId ?: null,substr((string)($_SERVER['REMOTE_ADDR'] ?? ''),0,45),
             mb_substr((string)($_SERVER['HTTP_USER_AGENT'] ?? ''),0,1000,'UTF-8'),$comment ?: null,
             $before ? json_encode($before,JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR) : null,
             $after ? json_encode($after,JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR) : null]);
    }
}
