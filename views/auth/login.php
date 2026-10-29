<?php
$error = flash('error');
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="<?= h(csrf_token()) ?>">
  <title>Вход — <?= h(APP_NAME) ?></title>
  <link rel="stylesheet" href="/assets/vendor/bootstrap-icons/bootstrap-icons.min.css">
  <link rel="icon" type="image/svg+xml" href="/assets/images/propuskcrm-mark.svg?v=<?= h(APP_VERSION) ?>">
  <script src="/assets/js/error-capture.js" defer></script>
  <?php if(function_exists('is_demo_mode')&&is_demo_mode()): ?><script src="/assets/js/demo-mode.js?v=<?= h(APP_VERSION) ?>" defer></script><?php endif; ?>
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    body {
      min-height: 100vh;
      background: #0d1824;
      background-image:
        radial-gradient(ellipse 80% 60% at 20% 10%, rgba(46,80,130,.55) 0%, transparent 60%),
        radial-gradient(ellipse 60% 50% at 80% 90%, rgba(20,50,90,.6) 0%, transparent 60%);
      display: flex; align-items: center; justify-content: center;
      padding: 2rem 1rem;
      font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    }

    /* Сетка точек на фоне */
    body::before {
      content: '';
      position: fixed; inset: 0; z-index: 0;
      background-image: radial-gradient(rgba(255,255,255,.06) 1px, transparent 1px);
      background-size: 28px 28px;
      pointer-events: none;
    }

    .page-wrap {
      position: relative; z-index: 1;
      width: 100%; max-width: 960px;
    }

    /* Логотип вверху */
    .brand {
      text-align: center;
      margin-bottom: 2rem;
    }
    .brand-shield {
      display: inline-flex; align-items: center; justify-content: center;
      width: 68px; height: 68px; border-radius: 20px;
      background: linear-gradient(145deg, #f0c040, #d4a012);
      box-shadow: 0 0 0 1px rgba(240,192,64,.3), 0 8px 32px rgba(240,192,64,.25);
      font-size: 2rem; color: #0d1824;
      margin-bottom: .9rem;
    }
    .brand h1 {
      font-size: 1.5rem; font-weight: 700; color: #f0f4f8;
      letter-spacing: -.02em;
    }
    .brand p {
      font-size: .82rem; color: rgba(255,255,255,.4);
      margin-top: .25rem;
    }
    .brand-version { display:inline-flex; align-items:center; justify-content:center; flex:0 0 auto; margin:0; padding:.28rem .55rem; color:#416575; background:#eaf3f5; border:1px solid #c4dce1; border-radius:6px; font-size:.88rem; font-weight:600; line-height:1.2; letter-spacing:0; white-space:nowrap; }

    /* Стеклянные панели */
    .glass {
      background: rgba(255,255,255,.04);
      border: 1px solid rgba(255,255,255,.09);
      border-radius: 16px;
      backdrop-filter: blur(20px);
      -webkit-backdrop-filter: blur(20px);
      box-shadow: 0 4px 6px rgba(0,0,0,.2), 0 20px 60px rgba(0,0,0,.3),
                  inset 0 1px 0 rgba(255,255,255,.06);
    }

    /* ─── Панель ролей ─── */
    .roles-panel {
      padding: 1.75rem;
      flex: 1 1 360px; max-width: 480px;
    }
    .roles-panel .panel-title {
      font-size: .7rem; font-weight: 700; letter-spacing: .12em;
      text-transform: uppercase; color: rgba(255,255,255,.35);
      margin-bottom: 1rem;
    }
    .role-item {
      display: grid; grid-template-columns: 40px minmax(0,1fr); align-items: start; gap: .85rem;
      padding: .75rem .85rem;
      border-radius: 10px;
      cursor: pointer;
      transition: background .18s, border-color .18s;
      border: 1px solid transparent;
      margin-bottom: .4rem;
    }
    .role-item:last-child { margin-bottom: 0; }
    .role-item:hover {
      background: rgba(255,255,255,.06);
      border-color: rgba(255,255,255,.1);
    }
    .role-item.active {
      background: rgba(240,192,64,.1);
      border-color: rgba(240,192,64,.35);
    }
    .role-dot {
      width: 40px; height: 40px; min-width:40px; min-height:40px;
      border-radius:10px; margin:0; padding:0;
      position:relative; display:block; overflow:hidden; line-height:0;
    }
    .role-body { min-width: 0; }
    .role-name {
      font-size: .87rem; font-weight: 600; color: #e8edf2;
      line-height: 1.3;
    }
    .role-email {
      font-family: 'SF Mono', 'Fira Code', monospace;
      font-size: .73rem; color: rgba(255,255,255,.38);
      margin-top: .1rem;
    }
    .role-desc {
      font-size: .78rem; color: rgba(255,255,255,.5);
      margin-top: .3rem; line-height: 1.45;
    }
    .roles-hint {
      font-size: .72rem; color: rgba(255,255,255,.28);
      margin-top: 1rem; text-align: center;
    }

    /* ─── Форма входа ─── */
    .login-panel {
      padding: 2rem 1.75rem;
      flex: 1 1 300px; max-width: 380px;
      display: flex; flex-direction: column; justify-content: center;
    }

    .field-label {
      display: block;
      font-size: .75rem; font-weight: 600; letter-spacing: .06em;
      text-transform: uppercase; color: rgba(255,255,255,.45);
      margin-bottom: .5rem;
    }
    .field-wrap {
      position: relative; margin-bottom: 1.1rem;
    }
    .field-icon {
      position: absolute; left: .95rem; top: 50%; transform: translateY(-50%);
      color: rgba(255,255,255,.3); font-size: 1rem; pointer-events: none;
    }
    .field-input {
      width: 100%;
      background: rgba(255,255,255,.06);
      border: 1px solid rgba(255,255,255,.1);
      border-radius: 10px;
      color: #e8edf2;
      font-size: .95rem;
      padding: .75rem 2.8rem .75rem 2.6rem;
      outline: none;
      transition: border-color .2s, background .2s, box-shadow .2s;
    }
    .field-input::placeholder { color: rgba(255,255,255,.2); }
    .field-input:focus {
      border-color: rgba(240,192,64,.6);
      background: rgba(255,255,255,.08);
      box-shadow: 0 0 0 3px rgba(240,192,64,.12);
    }
    .field-input:-webkit-autofill,
    .field-input:-webkit-autofill:focus {
      -webkit-box-shadow: 0 0 0 100px #1a2a3a inset;
      -webkit-text-fill-color: #e8edf2;
      border-color: rgba(240,192,64,.4);
    }
    .toggle-pass {
      position: absolute; right: .85rem; top: 50%; transform: translateY(-50%);
      background: none; border: none; color: rgba(255,255,255,.3);
      cursor: pointer; font-size: 1rem; padding: .2rem;
      transition: color .15s;
    }
    .toggle-pass:hover { color: rgba(255,255,255,.7); }

    .btn-login {
      width: 100%;
      background: linear-gradient(135deg, #f0c040 0%, #d4a012 100%);
      color: #0d1824;
      border: none;
      border-radius: 10px;
      font-size: .95rem; font-weight: 700;
      padding: .82rem;
      cursor: pointer;
      margin-top: .5rem;
      box-shadow: 0 4px 20px rgba(240,192,64,.3);
      transition: transform .15s, box-shadow .15s, filter .15s;
      letter-spacing: .01em;
    }
    .btn-login:hover {
      filter: brightness(1.08);
      box-shadow: 0 6px 28px rgba(240,192,64,.45);
      transform: translateY(-1px);
    }
    .btn-login:active { transform: translateY(0); }
    .btn-login i { margin-right: .5rem; }

    .error-box {
      background: rgba(220,53,69,.15);
      border: 1px solid rgba(220,53,69,.35);
      border-radius: 8px;
      color: #f8a5ad;
      font-size: .83rem;
      padding: .65rem .9rem;
      margin-bottom: 1rem;
      display: flex; align-items: center; gap: .5rem;
    }

    .divider {
      width: 1px;
      background: linear-gradient(to bottom, transparent, rgba(255,255,255,.1) 30%, rgba(255,255,255,.1) 70%, transparent);
      flex-shrink: 0;
    }

    .panels-row {
      display: flex;
      gap: 1.5rem;
      align-items: stretch;
    }

    @media (max-width: 720px) {
      .panels-row { flex-direction: column; }
      .divider { width: 100%; height: 1px;
        background: linear-gradient(to right, transparent, rgba(255,255,255,.1) 30%, rgba(255,255,255,.1) 70%, transparent);
      }
      .roles-panel, .login-panel { max-width: 100%; }
    }

    /* Единое светлое оформление входа. */
    body {
      background:#f4f7fb;
      background-image:
        radial-gradient(circle at 15% 10%,rgba(59,130,246,.11),transparent 32rem),
        radial-gradient(circle at 88% 90%,rgba(37,99,235,.07),transparent 28rem);
      padding:1.25rem;
      color:#172033;
    }
    body::before {
      background-image:radial-gradient(rgba(37,99,235,.12) .7px,transparent .7px);
      background-size:24px 24px;
      opacity:.42;
    }
    .page-wrap { max-width:900px; }
    .brand { margin-bottom:1.25rem; }
    .brand-shield {
      width:76px; height:76px; border-radius:0;
      background:transparent; box-shadow:none;
      margin-bottom:.55rem; overflow:hidden;
    }
    .brand-shield img { width:100%; height:100%; object-fit:contain; display:block; }
    .brand h1 { color:#172033; font-size:1.22rem; text-transform:uppercase; }
    .brand p { color:#66758b; font-size:.8rem; }
    .glass {
      background:#fff;
      border:1px solid #dfe6ef;
      border-radius:14px;
      box-shadow:0 18px 50px rgba(15,23,42,.09),0 2px 8px rgba(15,23,42,.04);
      backdrop-filter:none;
    }
    .panels-row { gap:0; }
    .roles-panel { padding:1.4rem; max-width:500px; background:#f9fbff; }
    .roles-panel .panel-title { color:#718096; margin-bottom:.7rem; }
    .role-item { padding:.65rem .7rem; gap:.75rem; margin-bottom:.25rem; cursor:default; }
    .role-item:hover { background:#f1fbfb; border-color:#cdeaea; }
    .role-dot {
      width:40px !important; height:40px !important;
      min-width:40px; min-height:40px; margin:0 !important; border-radius:10px;
      background:#e5f7f7 !important; color:#079b9d !important;
      font-size:.95rem;
    }
    .role-dot img {
      width:20px; height:20px; display:block; object-fit:contain;
      position:absolute; left:50%; top:50%;
      transform:translate(-50%,-50%); margin:0; padding:0;
    }
    .roles-hint {
      display:flex; align-items:center; justify-content:center; gap:.35rem;
    }
    .roles-hint img {
      width:14px; height:14px; flex:0 0 14px;
      display:block; object-fit:contain;
    }
    .role-name { color:#25324a; font-size:.84rem; }
    .role-desc { color:#66758b; font-size:.75rem; line-height:1.4; }
    .roles-hint { color:#66758b; margin-top:.75rem; }
    .login-panel { padding:1.6rem 1.5rem; max-width:400px; }
    .field-label { color:#66758b; font-size:.7rem; margin-bottom:.35rem; }
    .field-wrap { margin-bottom:.9rem; }
    .field-icon { color:#8a98aa; }
    .field-input {
      min-height:42px; background:#fff; border-color:#d7e0eb; color:#172033;
      border-radius:8px; font-size:.88rem; padding:.65rem 2.8rem .65rem 2.55rem;
    }
    .field-input::placeholder { color:#66758b; }
    .field-input:focus {
      border-color:#079b9d; background:#fff;
      box-shadow:0 0 0 3px rgba(7,155,157,.12);
    }
    .field-input:-webkit-autofill, .field-input:-webkit-autofill:focus {
      -webkit-box-shadow:0 0 0 100px #fff inset;
      -webkit-text-fill-color:#172033;
      border-color:#079b9d;
    }
    .toggle-pass { color:#526178; min-width:32px; min-height:32px; border-radius:5px; }
    .toggle-pass:hover { color:#066c6f; }
    .toggle-pass:focus-visible, .btn-login:focus-visible { outline:3px solid #087f82; outline-offset:3px; }
    .btn-login {
      min-height:43px; background:#087f82; color:#fff; border-radius:8px;
      padding:.65rem; font-size:.88rem; box-shadow:0 5px 14px rgba(7,155,157,.22);
    }
    .btn-login:hover {
      background:#066c6f; filter:none;
      box-shadow:0 7px 18px rgba(7,155,157,.28);
    }
    .error-box {
      background:#fff1f2; border-color:#fecdd3; color:#be123c;
      border-radius:8px; font-size:.8rem;
    }
    .divider { background:#dfe6ef; }
    @media (max-width:720px) {
      body { align-items:flex-start; padding:.85rem; }
      .brand { margin:.35rem 0 1rem; }
      .brand p { display:none; }
      .panels-row { flex-direction:column-reverse; }
      .divider { background:#dfe6ef; }
      .roles-panel, .login-panel { max-width:100%; }
      .roles-panel { padding:1rem; }
      .login-panel { padding:1.25rem; }
    }
    @media (max-width:480px) {
      .brand-shield { width:62px; height:62px; }
      .brand h1 { font-size:1rem; }
      .roles-panel { display:none; }
      .login-panel { min-height:300px; }
    }
  </style>
  <link rel="stylesheet" href="/assets/css/public-brand.css?v=<?= h(APP_VERSION) ?>">
  <style>.login-guide{margin:1rem auto 0;text-align:center;line-height:1.6}.login-guide a{display:inline-flex;align-items:center;gap:.5rem;min-height:44px;color:#066c6f;font-size:.86rem;font-weight:650;text-underline-offset:4px;padding:.35rem .5rem}.login-guide a:hover{color:#054f52}.login-guide a:focus-visible{outline:3px solid #f2b86a;outline-offset:3px;border-radius:5px}.login-guide p{font-size:.72rem;color:#4b6073;margin:.1rem 0 0;line-height:1.6;padding:0 .5rem}</style>
</head>
<body class="public-login" data-demo-readonly="<?= function_exists('is_demo_mode')&&is_demo_mode() ? 'true' : 'false' ?>">
<div class="page-wrap">

  <header class="brand brand-intro" aria-labelledby="product-title">
    <div class="brand-visual">
      <img src="/assets/images/propuskcrm-identity.png?v=<?= h(APP_VERSION) ?>"
           width="1280" height="1280" fetchpriority="high"
           alt="Логотип <?= h(APP_NAME) ?>: охранник у поста КПП с поднятым шлагбаумом">
    </div>
    <div class="brand-copy">
      <div class="brand-wordmark"><?php if(APP_NAME==='PropuskCRM'): ?><span lang="en">Propusk<span class="brand-wordmark-accent">CRM</span></span><?php else: ?>Система управления доступом<?php endif; ?><span class="brand-version" aria-label="Версия <?= h(APP_VERSION) ?>">v<?= h(APP_VERSION) ?></span></div>
      <h1 id="product-title"><?php if(APP_NAME==='PropuskCRM'): ?>Пропуск<span class="brand-title-dot">.</span><span lang="en">CRM</span><?php else: ?><?= h(APP_NAME) ?><?php endif; ?></h1>
      <p class="brand-subtitle">Управление доступом. Просто и понятно.</p>
      <p class="brand-description">Посетители и транспорт, согласования и проход через КПП — всё под контролем вашей команды.</p>
    </div>
  </header>

  <?php include __DIR__.'/../layout/_demo_notice.php'; ?>

  <!-- Панели -->
  <div class="glass panels-row">

    <!-- ═══ РОЛИ ═══ -->
    <div class="roles-panel">
      <div class="panel-title">Как работает система</div>
      <?php foreach ([
        ['icon'=>'request','name'=>'Заявка','desc'=>'Укажите площадку, КПП, время визита, людей и при необходимости автомобиль.'],
        ['icon'=>'approval','name'=>'Согласование','desc'=>'Ответственный проверяет данные и выпускает единый пропуск на визит.'],
        ['icon'=>'access','name'=>'Проход и проезд','desc'=>'Охрана видит только назначенный КПП и отмечает группу одной кнопкой или каждого отдельно.'],
      ] as $item): ?>
      <div class="role-item">
        <div class="role-dot">
          <img src="/assets/icons/<?= h($item['icon']) ?>.svg" alt="" aria-hidden="true">
        </div>
        <div class="role-body">
          <div class="role-name"><?= h($item['name']) ?></div>
          <div class="role-desc"><?= h($item['desc']) ?></div>
        </div>
      </div>
      <?php endforeach; ?>
      <div class="roles-hint"><img src="/assets/icons/lock.svg" alt="" aria-hidden="true"><span>Доступ предоставляется администратором вашей компании</span></div>
    </div>

    <div class="divider"></div>

    <!-- ═══ ФОРМА ═══ -->
    <div class="login-panel">

      <?php if ($error): ?>
      <div class="error-box"><i class="bi bi-exclamation-circle-fill"></i><?= h($error) ?></div>
      <?php endif; ?>

      <?php include __DIR__.'/_demo_accounts.php'; ?>

      <?php if(function_exists('is_demo_mode')&&is_demo_mode()): ?><details class="demo-manual-disclosure" <?= $error ? 'open' : '' ?>><summary>Войти по email и паролю</summary><?php endif; ?>
      <form method="post" action="/login">
        <?= csrf_field() ?>

        <label class="field-label" for="emailField">Email</label>
        <div class="field-wrap">
          <i class="bi bi-envelope field-icon"></i>
          <input type="email" name="email" id="emailField" class="field-input"
                 placeholder="email@example.ru" autocomplete="username" required <?= !(function_exists('is_demo_mode')&&is_demo_mode()) ? 'autofocus' : '' ?>>
        </div>

        <label class="field-label" for="passField">Пароль</label>
        <div class="field-wrap" style="margin-bottom:1.5rem">
          <i class="bi bi-lock field-icon"></i>
          <input type="password" name="password" id="passField" class="field-input"
                 placeholder="••••••••" autocomplete="current-password" required>
          <button type="button" class="toggle-pass" id="togglePassword" onclick="togglePass()" aria-label="Показать пароль" aria-controls="passField" aria-pressed="false">
            <i class="bi bi-eye" id="eyeIcon" aria-hidden="true"></i>
          </button>
        </div>

        <button type="submit" class="btn-login">
          <i class="bi bi-box-arrow-in-right"></i>Войти в систему
        </button>
      </form>
      <?php if(function_exists('is_demo_mode')&&is_demo_mode()): ?></details><?php endif; ?>
    </div>

  </div><!-- /panels-row -->
  <div class="login-guide"><a href="/help.html" target="_blank" rel="noopener noreferrer">Руководство по CRM <span aria-hidden="true">↗</span></a><p>Роли, заявки, согласование и работа КПП — с понятными примерами.</p></div>
  <div class="login-attribution"><?php if(function_exists('attribution_html')) echo attribution_html('login'); ?></div>
</div><!-- /page-wrap -->

<script>
function togglePass() {
    const f = document.getElementById('passField');
    const i = document.getElementById('eyeIcon');
    f.type = f.type === 'password' ? 'text' : 'password';
    i.className = f.type === 'text' ? 'bi bi-eye-slash' : 'bi bi-eye';
    const button = document.getElementById('togglePassword');
    button.setAttribute('aria-label', f.type === 'text' ? 'Скрыть пароль' : 'Показать пароль');
    button.setAttribute('aria-pressed', f.type === 'text' ? 'true' : 'false');
}
</script>
</body>
</html>
