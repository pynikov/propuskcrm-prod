<?php
$pageTitle = $pageTitle ?? APP_NAME;
$notifCount = Auth::check() ? notifications_count() : 0;
$user = Auth::user();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="<?= h(csrf_token()) ?>">
  <title><?= h($pageTitle) ?> — <?= h(APP_NAME) ?></title>
  <link rel="stylesheet" href="/assets/vendor/bootstrap/bootstrap.min.css">
  <link rel="stylesheet" href="/assets/vendor/bootstrap-icons/bootstrap-icons.min.css">
  <link rel="icon" type="image/svg+xml" href="/assets/images/propuskcrm-mark.svg?v=<?= h(APP_VERSION) ?>">
  <script src="/assets/js/error-capture.js" defer></script>
  <?php if(function_exists('is_demo_mode')&&is_demo_mode()): ?><script src="/assets/js/demo-mode.js?v=<?= h(APP_VERSION) ?>" defer></script><?php endif; ?>
  <style>
    /* ══════════════════════════════════════════
       ДИЗАЙН-СИСТЕМА — Система согласования пропусков
       ══════════════════════════════════════════ */
    :root {
      --c-navy:      #1a2332;
      --c-navy-2:    #2e3f56;
      --c-navy-3:    #3d5170;
      --c-gold:      #f0c040;
      --c-gold-dark: #d4a012;
      --c-bg:        #f0f2f5;
      --c-surface:   #ffffff;
      --c-border:    #e2e8f0;
      --c-text:      #1e293b;
      --c-muted:     #64748b;
      --c-success:   #16a34a;
      --c-warning:   #d97706;
      --c-danger:    #dc2626;
      --c-info:      #0284c7;
      --sidebar-w:   248px;
      --radius:      10px;
      --shadow-sm:   0 1px 3px rgba(0,0,0,.07), 0 1px 8px rgba(0,0,0,.04);
      --shadow-md:   0 4px 12px rgba(0,0,0,.08), 0 1px 3px rgba(0,0,0,.05);
    }

    /* ─── Базовые ─── */
    *, *::before, *::after { box-sizing: border-box; }
    body { background: var(--c-bg); font-size: .875rem; color: var(--c-text); font-family: -apple-system,BlinkMacSystemFont,'Segoe UI',sans-serif; }

    /* ─── Сайдбар ─── */
    .sidebar {
      width: var(--sidebar-w); min-height: 100vh;
      background: var(--c-navy);
      position: fixed; top: 0; left: 0; z-index: 100;
      display: flex; flex-direction: column;
      transition: width .25s; overflow: hidden;
      box-shadow: 2px 0 12px rgba(0,0,0,.15);
    }
    .sidebar .brand {
      padding: 1.1rem 1.25rem; color: #fff;
      font-weight: 700; font-size: 1rem;
      border-bottom: 1px solid rgba(255,255,255,.07);
      display: flex; align-items: center; gap: .6rem;
      white-space: nowrap; flex-shrink: 0;
    }
    .sidebar .brand-icon {
      width: 34px; height: 34px; border-radius: 9px; flex-shrink: 0;
      background: linear-gradient(135deg,var(--c-gold),var(--c-gold-dark));
      display: flex; align-items: center; justify-content: center;
      color: var(--c-navy); font-size: 1.1rem;
    }
    .sidebar .brand-text { line-height: 1.2; }
    .sidebar .brand-text small { display: block; font-weight: 400; font-size: .65rem; color: rgba(255,255,255,.4); }
    .sidebar nav { flex: 1; overflow-y: auto; padding: .5rem 0; scrollbar-width: thin; scrollbar-color: #2e3f56 transparent; }
    .nav-section {
      color: rgba(255,255,255,.28); font-size: .65rem; font-weight: 700;
      text-transform: uppercase; letter-spacing: .1em;
      padding: 1rem 1.25rem .3rem; white-space: nowrap;
    }
    .sidebar .nav-link {
      color: rgba(255,255,255,.55); padding: .5rem 1.25rem;
      display: flex; align-items: center; gap: .65rem;
      transition: color .15s, background .15s;
      font-size: .83rem; text-decoration: none;
      border-radius: 0; white-space: nowrap;
      position: relative;
    }
    .sidebar .nav-link i { width: 18px; text-align: center; font-size: .95rem; flex-shrink: 0; }
    .sidebar .nav-link:hover { color: #fff; background: rgba(255,255,255,.07); }
    .sidebar .nav-link.active {
      color: #fff; background: rgba(240,192,64,.12);
      border-left: 3px solid var(--c-gold);
      padding-left: calc(1.25rem - 3px);
    }
    .sidebar .nav-link.active i { color: var(--c-gold); }
    .sidebar-footer {
      padding: .75rem 1.25rem; border-top: 1px solid rgba(255,255,255,.07);
      color: rgba(255,255,255,.2); font-size: .68rem; flex-shrink: 0;
    }

    /* ─── Основной контент ─── */
    .main-content { margin-left: var(--sidebar-w); min-height: 100vh; display: flex; flex-direction: column; }
    .topbar {
      background: var(--c-surface); padding: .65rem 1.5rem;
      display: flex; align-items: center; justify-content: space-between;
      position: sticky; top: 0; z-index: 99;
      border-bottom: 1px solid var(--c-border);
      box-shadow: var(--shadow-sm);
      gap: 1rem;
    }
    .topbar-breadcrumb {
      display: flex; align-items: center; gap: .5rem;
      color: var(--c-muted); font-size: .8rem;
    }
    .topbar-breadcrumb strong { color: var(--c-text); }
    .topbar-actions { display: flex; align-items: center; gap: 1rem; }
    .topbar-notif {
      position: relative; color: var(--c-muted);
      text-decoration: none; display: flex; align-items: center;
      transition: color .15s;
    }
    .topbar-notif:hover { color: var(--c-navy); }
    .topbar-notif .badge {
      position: absolute; top: -5px; right: -6px;
      font-size: .6rem; padding: .2em .4em; min-width: 16px;
    }
    .topbar-user { display: flex; align-items: center; gap: .5rem; cursor: pointer; }
    .topbar-avatar {
      width: 32px; height: 32px; border-radius: 50%;
      background: linear-gradient(135deg,var(--c-navy-2),var(--c-navy-3));
      color: #fff; display: flex; align-items: center; justify-content: center;
      font-size: .75rem; font-weight: 700; flex-shrink: 0;
    }
    .content-area { flex: 1; padding: 1.5rem; max-width: 1400px; }

    /* ─── Карточки ─── */
    .card {
      border: 1px solid var(--c-border) !important;
      border-radius: var(--radius) !important;
      box-shadow: var(--shadow-sm) !important;
      background: var(--c-surface);
      overflow: hidden;
    }
    .card-header {
      background: var(--c-surface) !important;
      border-bottom: 1px solid var(--c-border) !important;
      padding: .85rem 1.1rem !important;
      font-weight: 600; font-size: .875rem;
      display: flex; align-items: center;
      border-radius: 0 !important;
    }
    .card-header.bg-primary  { background: var(--c-navy) !important; color: #fff !important; border-bottom-color: transparent !important; }
    .card-header.bg-success  { background: var(--c-success) !important; color: #fff !important; border-bottom-color: transparent !important; }
    .card-header.bg-warning  { background: var(--c-warning) !important; color: #fff !important; border-bottom-color: transparent !important; }
    .card-header.bg-danger   { background: var(--c-danger)  !important; color: #fff !important; border-bottom-color: transparent !important; }
    .card-header.bg-info     { background: var(--c-info)    !important; color: #fff !important; border-bottom-color: transparent !important; }
    .card-header.bg-secondary{ background: #64748b !important; color: #fff !important; border-bottom-color: transparent !important; }
    .card-header.bg-light    { background: #f8fafc !important; color: var(--c-text) !important; }
    .card-body { padding: 1.1rem; }
    .card-body.p-0 { padding: 0 !important; }

    /* ─── Статистические карточки ─── */
    .stat-card {
      border: 1px solid var(--c-border);
      border-radius: var(--radius);
      background: var(--c-surface);
      padding: 1.1rem 1.25rem;
      box-shadow: var(--shadow-sm);
      transition: box-shadow .15s, transform .15s;
    }
    .stat-card:hover { box-shadow: var(--shadow-md); transform: translateY(-1px); }
    .stat-card .stat-value { font-size: 2rem; font-weight: 700; line-height: 1; }
    .stat-card .stat-label { font-size: .75rem; color: var(--c-muted); margin-top: .25rem; }
    .stat-card .stat-icon {
      width: 42px; height: 42px; border-radius: 10px;
      display: flex; align-items: center; justify-content: center; font-size: 1.2rem;
    }

    /* ─── Таблицы ─── */
    .table { margin: 0; }
    .table th {
      font-size: .73rem; font-weight: 700;
      text-transform: uppercase; letter-spacing: .05em;
      color: var(--c-muted); background: #f8fafc !important;
      border-bottom: 1px solid var(--c-border) !important;
      padding: .65rem .9rem; white-space: nowrap;
    }
    .table td { padding: .65rem .9rem; vertical-align: middle; border-color: var(--c-border); }
    .table-hover tbody tr:hover { background: #f8fafc; }
    .table-sm th, .table-sm td { padding: .5rem .8rem; }

    /* ─── Формы ─── */
    .form-control, .form-select {
      border: 1px solid var(--c-border);
      border-radius: 8px; font-size: .875rem;
      color: var(--c-text); background: #fff;
      padding: .5rem .75rem;
      transition: border-color .15s, box-shadow .15s;
    }
    .form-control:focus, .form-select:focus {
      border-color: #3b82f6; outline: none;
      box-shadow: 0 0 0 3px rgba(59,130,246,.12);
    }
    .form-control-sm, .form-select-sm { padding: .35rem .65rem; font-size: .8rem; border-radius: 6px; }
    .form-control-lg { padding: .65rem .9rem; font-size: .95rem; }
    .form-label { font-weight: 600; font-size: .8rem; color: var(--c-muted); text-transform: uppercase; letter-spacing: .04em; margin-bottom: .4rem; }
    .input-group .input-group-text {
      background: #f8fafc; border: 1px solid var(--c-border);
      color: var(--c-muted); border-radius: 8px 0 0 8px;
    }
    .input-group .form-control { border-left: none; border-radius: 0 8px 8px 0; }
    .input-group .form-control:focus { border-color: #3b82f6; }
    .form-check-input:checked { background-color: var(--c-navy); border-color: var(--c-navy); }

    /* ─── Кнопки ─── */
    .btn {
      font-weight: 600; border-radius: 8px; font-size: .83rem;
      padding: .45rem .9rem; border: none; transition: all .15s;
      display: inline-flex; align-items: center; gap: .3rem;
    }
    .btn-lg { padding: .65rem 1.4rem; font-size: .95rem; border-radius: 10px; }
    .btn-sm { padding: .3rem .7rem; font-size: .78rem; border-radius: 7px; }
    .btn-primary   { background: var(--c-navy);    color: #fff; }
    .btn-primary:hover { background: var(--c-navy-2); color: #fff; }
    .btn-success   { background: var(--c-success);  color: #fff; }
    .btn-success:hover { background: #15803d; color: #fff; }
    .btn-danger    { background: var(--c-danger);   color: #fff; }
    .btn-danger:hover  { background: #b91c1c; color: #fff; }
    .btn-warning   { background: var(--c-warning);  color: #fff; }
    .btn-warning:hover { background: #b45309; color: #fff; }
    .btn-info      { background: var(--c-info);     color: #fff; }
    .btn-info:hover    { background: #0369a1; color: #fff; }
    .btn-outline-primary   { border: 1.5px solid var(--c-navy);   color: var(--c-navy);   background: transparent; }
    .btn-outline-primary:hover   { background: var(--c-navy);   color: #fff; }
    .btn-outline-secondary { border: 1.5px solid var(--c-border); color: var(--c-muted); background: transparent; }
    .btn-outline-secondary:hover { background: #f1f5f9; color: var(--c-text); }
    .btn-outline-success   { border: 1.5px solid var(--c-success); color: var(--c-success); background: transparent; }
    .btn-outline-success:hover   { background: var(--c-success); color: #fff; }
    .btn-outline-danger    { border: 1.5px solid var(--c-danger);  color: var(--c-danger);  background: transparent; }
    .btn-outline-danger:hover    { background: var(--c-danger);  color: #fff; }
    .btn-outline-dark      { border: 1.5px solid #334155; color: #334155; background: transparent; }
    .btn-outline-dark:hover      { background: #334155; color: #fff; }
    .btn-light { background: #f1f5f9; color: var(--c-text); border: 1px solid var(--c-border); }
    .btn-light:hover { background: #e2e8f0; }

    /* ─── Бейджи ─── */
    .badge {
      font-size: .72rem; font-weight: 600; padding: .3em .6em;
      border-radius: 6px; letter-spacing: .02em;
    }
    .badge.bg-success   { background: #dcfce7 !important; color: #15803d !important; }
    .badge.bg-danger    { background: #fee2e2 !important; color: #b91c1c !important; }
    .badge.bg-warning   { background: #fef3c7 !important; color: #92400e !important; }
    .badge.bg-info      { background: #e0f2fe !important; color: #0369a1 !important; }
    .badge.bg-secondary { background: #f1f5f9 !important; color: #475569 !important; }
    .badge.bg-primary   { background: #dbeafe !important; color: #1e40af !important; }
    .badge.bg-dark      { background: #1e293b !important; color: #f8fafc !important; }
    .badge.bg-light     { background: #f8fafc !important; color: #475569 !important; border: 1px solid var(--c-border); }
    /* Ярлык-предупреждение для навигации */
    .nav-badge {
      margin-left: auto; background: #fee2e2; color: #b91c1c;
      font-size: .6rem; padding: .15em .45em; border-radius: 4px; font-weight: 700;
    }

    /* ─── Алерты ─── */
    .alert { border: none; border-radius: var(--radius); padding: .85rem 1rem; font-size: .85rem; }
    .alert-success { background: #dcfce7; color: #15803d; border-left: 4px solid var(--c-success); }
    .alert-danger  { background: #fee2e2; color: #b91c1c; border-left: 4px solid var(--c-danger); }
    .alert-warning { background: #fef3c7; color: #92400e; border-left: 4px solid var(--c-warning); }
    .alert-info    { background: #e0f2fe; color: #0369a1; border-left: 4px solid var(--c-info); }

    /* ─── Модальные окна ─── */
    .modal-content { border: none; border-radius: 14px; box-shadow: 0 20px 60px rgba(0,0,0,.2); }
    .modal-header { border-bottom: 1px solid var(--c-border); padding: 1rem 1.25rem; }
    .modal-footer { border-top: 1px solid var(--c-border); padding: .85rem 1.25rem; }
    .modal-title { font-weight: 700; font-size: .95rem; }

    /* ─── Список-группа ─── */
    .list-group-item { border-color: var(--c-border); padding: .75rem 1rem; font-size: .85rem; }
    .list-group-flush .list-group-item { border-left: none; border-right: none; }
    .list-group-flush .list-group-item:first-child { border-top: none; }

    /* ─── Выпадающие меню ─── */
    .dropdown-menu {
      border: 1px solid var(--c-border); border-radius: 10px;
      box-shadow: var(--shadow-md); padding: .4rem;
    }
    .dropdown-item { border-radius: 7px; padding: .45rem .75rem; font-size: .83rem; }
    .dropdown-item:hover { background: #f1f5f9; }
    .dropdown-header { font-size: .72rem; color: var(--c-muted); padding: .3rem .75rem; }
    .dropdown-divider { margin: .3rem 0; border-color: var(--c-border); }

    /* ─── Страница входа ─── */
    .notif-badge { position: relative; }

    /* ─── Страница КПП ─── */
    .kpp-card { border-left: 4px solid var(--c-info) !important; }
    .kpp-card.status-active { border-left-color: var(--c-success) !important; }
    .kpp-card.status-expired { border-left-color: var(--c-muted) !important; }
    .kpp-card.status-revoked { border-left-color: var(--c-danger) !important; }

    /* ─── Пагинация ─── */
    .pagination .page-link {
      border: 1px solid var(--c-border); color: var(--c-text);
      border-radius: 7px; margin: 0 2px; font-size: .8rem;
      padding: .35rem .65rem;
    }
    .pagination .page-item.active .page-link { background: var(--c-navy); border-color: var(--c-navy); color: #fff; }
    .pagination .page-link:hover { background: #f1f5f9; }

    /* ─── Заголовки страниц ─── */
    .page-header { margin-bottom: 1.25rem; }
    .page-header h4 { font-size: 1.1rem; font-weight: 700; color: var(--c-text); }
    .page-header .text-muted { font-size: .8rem; }

    /* ─── Карточки быстрого доступа ─── */
    a.card {
      text-decoration: none; color: var(--c-text);
      transition: box-shadow .15s, transform .15s, border-color .15s;
    }
    a.card:hover { box-shadow: var(--shadow-md) !important; transform: translateY(-1px); border-color: #cbd5e1 !important; }

    /* ─── Пустые состояния ─── */
    .empty-state { padding: 3rem 1rem; text-align: center; color: var(--c-muted); }
    .empty-state i { font-size: 3rem; opacity: .3; display: block; margin-bottom: 1rem; }
    .empty-state p { font-size: .9rem; margin-bottom: 1rem; }

    /* ─── Уведомление в верхней панели ─── */
    .topbar-notif i { font-size: 1.15rem; }

    /* ─── Фильтр-панель ─── */
    .filter-card { background: #f8fafc; border: 1px solid var(--c-border); border-radius: var(--radius); padding: .85rem 1rem; margin-bottom: 1rem; }

    /* ─── Строки таблицы — действия ─── */
    .table td .btn { padding: .25rem .55rem; font-size: .75rem; border-radius: 6px; }
    td.actions { white-space: nowrap; }

    /* ─── Подвал карточки ─── */
    .card-footer { background: #f8fafc; border-top: 1px solid var(--c-border); padding: .65rem 1rem; font-size: .8rem; }

    /* ─── Заголовок страницы ─── */
    h4.fw-bold { font-size: 1.1rem; color: var(--c-text); }

    /* ─── Инфо-строки в карточках ─── */
    .info-row { display: grid; grid-template-columns: 1fr 1fr; gap: .5rem 1.5rem; }
    .info-row .info-item .label { font-size: .72rem; font-weight: 700; text-transform: uppercase; letter-spacing: .05em; color: var(--c-muted); }
    .info-row .info-item .value { font-size: .875rem; color: var(--c-text); font-weight: 500; margin-top: .1rem; }

    /* ─── Переключатели ролей ─── */
    .passtype-opt {
      border: 1.5px solid var(--c-border) !important;
      border-radius: 8px; padding: .6rem 1rem;
      transition: border-color .15s, background .15s;
    }
    .passtype-opt.border-primary {
      border-color: var(--c-navy) !important;
      background: rgba(26,35,50,.06) !important;
    }

    /* ─── Автоскрытие алертов ─── */
    .alert-auto-hide { transition: opacity .4s; }

    /* ─── Текст-ссылки в таблицах ─── */
    .table a { color: var(--c-navy); text-decoration: none; font-weight: 600; }
    .table a:hover { color: var(--c-navy-2); text-decoration: underline; }

    /* Горизонтальный разделитель. */
    hr { border-color: var(--c-border); }

    /* ─── Адаптив ─── */
    /* Единый компактный светлый интерфейс. */
    :root {
      --c-navy:#2563eb; --c-navy-2:#1d4ed8; --c-navy-3:#3b82f6;
      --c-gold:#2563eb; --c-gold-dark:#1d4ed8;
      --c-bg:#f4f7fb; --c-surface:#fff; --c-border:#dfe6ef;
      --c-text:#172033; --c-muted:#66758b; --sidebar-w:216px; --radius:9px;
      --shadow-sm:0 1px 2px rgba(15,23,42,.04),0 3px 12px rgba(15,23,42,.035);
      --shadow-md:0 8px 24px rgba(15,23,42,.09);
    }
    html { background:var(--c-bg); }
    body { line-height:1.4; overflow-x:hidden; }
    .sidebar {
      background:#fff; border-right:1px solid var(--c-border);
      box-shadow:2px 0 12px rgba(15,23,42,.035); overflow:hidden;
    }
    .sidebar .brand {
      min-height:58px; padding:.7rem .85rem; color:var(--c-text);
      border-bottom-color:var(--c-border);
    }
    .sidebar .brand-icon {
      width:42px; height:42px; border-radius:0;
      background:transparent; color:#079b9d; box-shadow:none;
    }
    .sidebar .brand-icon img { width:100%; height:100%; object-fit:contain; display:block; }
    .sidebar .brand-text {
      white-space:normal; font-size:.68rem; line-height:1.2;
      text-transform:uppercase; letter-spacing:.015em;
    }
    .sidebar .brand-text small {
      color:var(--c-muted); font-size:.58rem; line-height:1.2;
      text-transform:none; letter-spacing:0; margin-top:.18rem;
    }
    .sidebar nav { padding:.35rem .55rem .7rem; scrollbar-color:#cbd5e1 transparent; }
    .nav-section { color:#94a3b8; padding:.85rem .65rem .25rem; font-size:.61rem; }
    .sidebar .nav-link {
      color:#526178; padding:.47rem .65rem; gap:.55rem; font-size:.8rem;
      border-radius:7px; margin:1px 0;
    }
    .sidebar .nav-link i { color:#718096; }
    .sidebar .nav-link:hover { color:#1d4ed8; background:#f3f7ff; }
    .sidebar .nav-link:hover i { color:#2563eb; }
    .sidebar .nav-link.active {
      color:#1d4ed8; background:#eaf1ff; border-left:0;
      padding-left:.65rem; font-weight:650;
    }
    .sidebar .nav-link.active i { color:#2563eb; }
    .sidebar-footer {
      padding:.55rem .9rem; border-top-color:var(--c-border);
      color:#94a3b8; background:#fbfcfe;
    }
    .topbar { min-height:58px; padding:.55rem 1.15rem; box-shadow:none; }
    .topbar-breadcrumb { font-size:.78rem; }
    .topbar-actions { gap:.85rem; }
    .topbar-notif {
      width:32px; height:32px; justify-content:center; border-radius:8px;
    }
    .topbar-notif:hover { color:#2563eb; background:#f1f5fb; }
    .topbar-avatar {
      width:31px; height:31px; background:#eaf1ff; color:#1d4ed8;
      border:1px solid #d6e4ff;
    }
    .content-area { width:100%; max-width:1600px; padding:1rem 1.15rem 1.5rem; }
    .page-header { margin-bottom:.85rem; }
    .page-header h4, h4.fw-bold { font-size:1.04rem; letter-spacing:-.01em; }
    .card { box-shadow:var(--shadow-sm) !important; }
    .card-header { min-height:43px; padding:.65rem .85rem !important; font-size:.84rem; }
    .card-header.bg-primary, .card-header.bg-success, .card-header.bg-warning,
    .card-header.bg-danger, .card-header.bg-info, .card-header.bg-secondary,
    .card-header[style*="background:var(--c-navy)"] {
      background:#f8faff !important; color:var(--c-text) !important;
      border-bottom-color:var(--c-border) !important;
    }
    .card-header.bg-primary i { color:#2563eb; }
    .card-header.bg-success i { color:var(--c-success); }
    .card-header.bg-warning i { color:var(--c-warning); }
    .card-header.bg-danger i { color:var(--c-danger); }
    .card-header.bg-info i { color:var(--c-info); }
    .card-body { padding:.85rem; }
    .card-footer { padding:.55rem .85rem; }
    .stat-card { padding:.82rem .9rem; }
    .stat-card .stat-value { font-size:1.55rem; }
    .stat-card .stat-icon { width:38px; height:38px; border-radius:9px; font-size:1.05rem; }
    .table { font-size:.81rem; }
    .table th {
      font-size:.67rem; letter-spacing:.045em; padding:.52rem .68rem;
      background:#f7f9fc !important;
    }
    .table td { padding:.52rem .68rem; }
    .table-sm th, .table-sm td { padding:.42rem .6rem; }
    .table-hover > tbody > tr:hover > * { --bs-table-bg-state:#f7faff; }
    .table-responsive { scrollbar-width:thin; scrollbar-color:#cbd5e1 transparent; }
    .card-body.p-0 { overflow-x:auto; }
    .content-area > .d-flex.align-items-center.justify-content-between.mb-3 {
      margin-bottom:.85rem !important;
    }
    .form-control, .form-select {
      min-height:36px; border-color:#d7e0eb; border-radius:7px;
      font-size:.83rem; padding:.4rem .65rem;
    }
    textarea.form-control { min-height:72px; }
    .form-control-sm, .form-select-sm { min-height:31px; padding:.28rem .55rem; }
    .form-label { font-size:.72rem; letter-spacing:.035em; margin-bottom:.3rem; }
    .btn { min-height:34px; border-radius:7px; font-size:.79rem; padding:.38rem .72rem; }
    .btn-sm { min-height:29px; padding:.25rem .58rem; font-size:.74rem; }
    .btn-lg { min-height:42px; padding:.55rem 1.05rem; font-size:.88rem; }
    .btn-primary { box-shadow:0 2px 5px rgba(37,99,235,.18); }
    .btn-outline-primary, .btn-outline-secondary, .btn-outline-success,
    .btn-outline-danger, .btn-outline-dark { border-width:1px; }
    .filter-card { padding:.65rem .75rem; margin-bottom:.75rem; background:#fbfcfe; }
    .alert { padding:.68rem .85rem; font-size:.81rem; }
    .badge { font-size:.68rem; border-radius:5px; }
    .modal-content { border:1px solid var(--c-border); border-radius:11px; }
    .modal-header { padding:.75rem 1rem; }
    .modal-header.bg-danger {
      background:#fff1f2 !important; color:#be123c !important;
      border-bottom-color:#fecdd3;
    }
    .modal-header.bg-danger .btn-close-white { filter:none; }
    .modal-body { padding:1rem; }
    .modal-footer { padding:.65rem 1rem; }
    .dropdown-menu { border-radius:9px; }
    .empty-state { padding:2.25rem 1rem; }
    .passtype-opt.border-primary { background:#eef4ff !important; }
    .visitor-card {
      border-color:#dce5f0 !important;
      box-shadow:0 1px 3px rgba(15,23,42,.035);
    }
    .visitor-number {
      width:27px; height:27px; border-radius:8px;
      display:inline-flex; align-items:center; justify-content:center;
      background:#eaf1ff; color:#1d4ed8;
      font-size:.76rem; font-weight:700;
    }
    .visitor-card .form-label { margin-bottom:.22rem; }
    .visitor-card hr { opacity:.7; }
    .sidebar-backdrop {
      position:fixed; inset:0; z-index:99; background:rgba(15,23,42,.36);
      opacity:0; visibility:hidden; transition:opacity .2s,visibility .2s;
    }
    @media (max-width:1199.98px) and (min-width:992px) {
      :root { --sidebar-w:204px; }
      .content-area { padding-inline:.9rem; }
      .sidebar .nav-link { font-size:.77rem; }
      .table th, .table td { padding-left:.55rem; padding-right:.55rem; }
    }
    @media (max-width:991.98px) {
      .sidebar { width:0; z-index:101; transition:width .22s; }
      .sidebar.show { width:var(--sidebar-w); }
      .sidebar.show + .sidebar-backdrop { opacity:1; visibility:visible; }
      .main-content { margin-left:0; }
      .content-area { max-width:none; padding:.85rem; }
    }
    @media (max-width:767.98px) {
      .topbar { padding-inline:.75rem; }
      .topbar-breadcrumb span, .topbar-breadcrumb > i { display:none; }
      .topbar-breadcrumb strong {
        display:block; max-width:55vw; overflow:hidden;
        text-overflow:ellipsis; white-space:nowrap;
      }
      .content-area { padding:.7rem .65rem 1rem; }
      .page-header { gap:.55rem; align-items:flex-start !important; }
      .page-header .btn { white-space:nowrap; }
      .card-body { padding:.75rem; }
      .info-row { grid-template-columns:1fr; gap:.55rem; }
      .input-group:has(> .form-control):has(> .form-select) { flex-wrap:wrap; }
      .input-group:has(> .form-control):has(> .form-select) > .input-group-text {
        border-radius:7px 0 0 7px;
      }
      .input-group:has(> .form-control):has(> .form-select) > .form-control {
        flex:1 1 calc(100% - 40px);
        border-radius:0 7px 7px 0;
      }
      .input-group:has(> .form-control):has(> .form-select) > .form-select {
        flex:1 1 65%; max-width:none !important;
        margin-top:.4rem; border-radius:7px 0 0 7px !important;
      }
      .input-group:has(> .form-control):has(> .form-select) > .btn {
        margin-top:.4rem;
      }
    }
    @media (max-width:575.98px) {
      .page-header, .page-header > .d-flex { flex-wrap:wrap; }
      .content-area > .d-flex.align-items-center.justify-content-between.mb-3 {
        align-items:flex-start !important; flex-wrap:wrap; gap:.55rem;
      }
      .content-area > .d-flex.align-items-center.justify-content-between.mb-3 > .d-flex {
        flex-wrap:wrap;
      }
      .filter-card .row > [class*="col-"] { margin-bottom:.35rem; }
      .btn { gap:.2rem; }
      .stat-card .stat-value { font-size:1.4rem; }
    }

    /* Нейтральная фирменная тема PropuskCRM. */
    :root {
      --c-navy:#079b9d; --c-navy-2:#087f82; --c-navy-3:#65bfc0;
      --c-gold:#079b9d; --c-gold-dark:#087f82;
      --bs-primary:#079b9d; --bs-primary-rgb:7,155,157;
      --bs-link-color:#087f82; --bs-link-hover-color:#066c6f;
    }
    .sidebar .nav-link:hover { color:#087f82; background:#f0fafa; }
    .sidebar .nav-link:hover i { color:#079b9d; }
    .sidebar .nav-link.active { color:#087f82; background:#e5f7f7; }
    .sidebar .nav-link.active i { color:#079b9d; }
    .topbar-notif:hover { color:#079b9d; background:#f0fafa; }
    .topbar-avatar { background:#e5f7f7; color:#087f82; border-color:#c8e9e9; }
    .btn-primary {
      --bs-btn-bg:#079b9d; --bs-btn-border-color:#079b9d;
      --bs-btn-hover-bg:#087f82; --bs-btn-hover-border-color:#087f82;
      --bs-btn-active-bg:#066c6f; --bs-btn-active-border-color:#066c6f;
      --bs-btn-disabled-bg:#079b9d; --bs-btn-disabled-border-color:#079b9d;
      box-shadow:0 2px 5px rgba(7,155,157,.18);
    }
    .btn-outline-primary {
      --bs-btn-color:#079b9d; --bs-btn-border-color:#079b9d;
      --bs-btn-hover-bg:#079b9d; --bs-btn-hover-border-color:#079b9d;
      --bs-btn-active-bg:#087f82; --bs-btn-active-border-color:#087f82;
    }
    .text-primary { color:#079b9d !important; }
    .bg-primary { background-color:#079b9d !important; }
    .visitor-number { background:#e5f7f7; color:#087f82; }
    .form-control:focus, .form-select:focus {
      border-color:#65bfc0; box-shadow:0 0 0 .2rem rgba(7,155,157,.12);
    }

    /* Доступные элементы управления и читаемые цвета основных действий. */
    :root {
      --c-navy:#087f82; --c-navy-2:#066c6f; --c-gold:#087f82; --c-gold-dark:#066c6f;
      --c-success:#15803d; --c-warning:#b45309; --c-info:#0369a1;
      --bs-primary:#087f82; --bs-primary-rgb:8,127,130;
    }
    .btn-primary { background:#087f82; color:#fff; --bs-btn-bg:#087f82; --bs-btn-border-color:#087f82; }
    .btn-primary:hover, .btn-primary:active { background:#066c6f; color:#fff; }
    .btn-outline-primary { color:#087f82; border-color:#087f82; }
    .btn-outline-primary:hover { background:#087f82; color:#fff; }
    .text-primary { color:#087f82 !important; }
    .bg-primary { background-color:#087f82 !important; }
    .badge.bg-primary { background:#dbeafe !important; color:#1e40af !important; }
    .sidebar .nav-link.active, .sidebar .nav-link:hover { color:#066c6f; }
    .nav-section, .sidebar-footer { color:#66758b; }
    .topbar-user { border:0; background:transparent; color:inherit; padding:.2rem; text-align:left; border-radius:7px; font:inherit; }
    .topbar-user .user-details { display:flex; flex-direction:column; }
    .btn:focus-visible, a:focus-visible, button:focus-visible { outline:3px solid #087f82; outline-offset:3px; }
    .form-control::placeholder { color:#66758b; opacity:1; }
    .admin-users-heading { flex-wrap:wrap; }
    .admin-users-heading > div { min-width:0; }
    .admin-users-actions { display:flex; align-items:center; gap:.75rem; flex-wrap:wrap; }
    @media (max-width:575.98px) {
      .admin-users-heading > div, .admin-users-actions { width:100%; }
      .admin-users-actions > .btn { white-space:normal; max-width:100%; }
      .content-area { overflow-wrap:anywhere; }
    }

    /* ─── Печать ─── */
    @media print {
      .sidebar, .topbar, .no-print, .btn, .alert { display: none !important; }
      .main-content { margin: 0; }
      .content-area { padding: 0; }
      .card { box-shadow: none !important; border: 1px solid #ddd !important; }
      .table th { background: #f5f5f5 !important; }
    }
  .table-row-number { width:3rem; white-space:nowrap; color:#64748b; font-variant-numeric:tabular-nums; }
    .table-page-size { min-width:0; max-width:100%; }
    .table-page-size select { min-width:4.75rem; max-width:100%; }
    @media(max-width:575.98px) { .table-pagination nav { max-width:100%; } .table-pagination .pagination { row-gap:.35rem; } }
  </style>
  <link rel="stylesheet" href="/assets/css/public-brand.css?v=<?= h(APP_VERSION) ?>">
</head>
<?php
$initials = '';
if(!empty($user['full_name'])) {
    $parts = explode(' ', $user['full_name']);
    $initials = mb_strtoupper(mb_substr($parts[0],0,1).( isset($parts[1]) ? mb_substr($parts[1],0,1) : ''));
}
?>
<body data-demo-readonly="<?= function_exists('is_demo_mode')&&is_demo_mode() ? 'true' : 'false' ?>">
<div class="sidebar" id="sidebar">
  <div class="brand">
    <div class="brand-icon"><img src="/assets/images/propuskcrm-mark.svg?v=<?= h(APP_VERSION) ?>" alt="Логотип <?= h(APP_NAME) ?>"></div>
    <div class="brand-text">
      <?= h(APP_NAME) ?>
      <small><?= h(function_exists('branding_company_name') ? branding_company_name() : 'Управление допусками') ?></small>
    </div>
  </div>
  <?php include __DIR__.'/nav.php'; ?>
  <div class="sidebar-footer">v<?= APP_VERSION ?> &nbsp;·&nbsp; <?= date('d.m.Y') ?></div>
</div>
<div class="sidebar-backdrop" id="sidebarBackdrop" aria-hidden="true"></div>

<div class="main-content">
  <div class="topbar">
    <div class="d-flex align-items-center gap-2">
      <button class="btn btn-sm btn-light d-lg-none" id="sidebarToggle" type="button" aria-label="Открыть меню" aria-controls="sidebar" aria-expanded="false">
        <i class="bi bi-list fs-5"></i>
      </button>
      <div class="topbar-breadcrumb">
        <i class="bi bi-house text-muted" style="font-size:.8rem"></i>
        <span class="text-muted">/</span>
        <strong><?= h($pageTitle) ?></strong>
      </div>
    </div>
    <div class="topbar-actions">
      <a href="/notifications" class="topbar-notif" aria-label="Уведомления<?= $notifCount > 0 ? ': непрочитанных '.(int)$notifCount : '' ?>">
        <i class="bi bi-bell" aria-hidden="true"></i>
        <?php if($notifCount > 0): ?>
        <span class="badge bg-danger rounded-pill"><?= $notifCount ?></span>
        <?php endif; ?>
      </a>
      <div class="dropdown">
        <button type="button" class="topbar-user" id="userMenuToggle" data-bs-toggle="dropdown" aria-expanded="false" aria-controls="userMenu" aria-label="Меню пользователя <?= h($user['full_name'] ?? '') ?>">
          <span class="topbar-avatar" aria-hidden="true"><?= h($initials) ?></span>
          <span class="user-details d-none d-md-flex">
            <span style="font-size:.8rem;font-weight:600;line-height:1.2"><?= h(explode(' ',$user['full_name']??'')[0]) ?></span>
            <span style="font-size:.7rem;color:var(--c-muted)"><?= h($user['role_name'] ?? (Auth::isGlobalAdmin() ? 'Глоб. администратор' : '')) ?></span>
          </span>
          <i class="bi bi-chevron-down d-none d-md-block" style="font-size:.65rem;color:var(--c-muted)" aria-hidden="true"></i>
        </button>
        <ul class="dropdown-menu dropdown-menu-end" id="userMenu" aria-labelledby="userMenuToggle" style="min-width:200px">
          <li>
            <div class="px-3 py-2 border-bottom mb-1">
              <div style="font-size:.85rem;font-weight:600"><?= h($user['full_name'] ?? '') ?></div>
              <div style="font-size:.75rem;color:var(--c-muted)"><?= h($user['email'] ?? '') ?></div>
            </div>
          </li>
          <li>
            <form method="post" action="/logout" class="m-0">
              <?= csrf_field() ?>
              <button class="dropdown-item text-danger" type="submit">
                <i class="bi bi-box-arrow-right me-2"></i>Выйти из системы
              </button>
            </form>
          </li>
        </ul>
      </div>
    </div>
  </div>
  <div class="content-area">
  <?php include __DIR__.'/_demo_notice.php'; ?>
