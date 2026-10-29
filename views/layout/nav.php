<?php
$cur      = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$isGlobal = Auth::isGlobalAdmin();
?>
<nav class="flex-grow-1 py-2 overflow-auto">

  <a href="/dashboard" class="nav-link <?= str_starts_with($cur,'/dashboard')||$cur==='/' ? 'active':'' ?>">
    <i class="bi bi-speedometer2"></i> Дашборд</a>

  <?php if($isGlobal): ?>
  <!-- ══ Глобальный администратор — только управление платформой ══ -->
  <div class="nav-section">Управление платформой</div>
  <a href="/admin/companies" class="nav-link <?= str_starts_with($cur,'/admin/companies')?'active':'' ?>">
    <i class="bi bi-globe2"></i> Компании</a>
  <a href="/admin/users" class="nav-link <?= str_starts_with($cur,'/admin/users')?'active':'' ?>">
    <i class="bi bi-people"></i> Все пользователи</a>
  <a href="/journals/audit" class="nav-link <?= $cur==='/journals/audit'?'active':'' ?>">
    <i class="bi bi-shield-exclamation"></i> Журнал аудита</a>
  <a href="/journals/errors" class="nav-link <?= $cur==='/journals/errors'?'active':'' ?>">
    <i class="bi bi-bug"></i> Журнал ошибок</a>

  <?php else: ?>
  <!-- ══ Обычные роли — разделы по компании ══ -->

  <?php if(Auth::can('request.create') || Auth::can('request.view_all')): ?>
  <div class="nav-section">Заявки</div>
  <?php if(Auth::can('request.create')): ?>
  <a href="/requests" class="nav-link <?= str_starts_with($cur,'/requests')&&!str_starts_with($cur,'/requests/create') ? 'active':'' ?>">
    <i class="bi bi-file-earmark-text"></i> <?= Auth::can('request.view_all')?'Заявки компании':'Мои заявки' ?></a>
  <a href="/requests/create" class="nav-link <?= $cur==='/requests/create'?'active':'' ?>">
    <i class="bi bi-plus-circle"></i> Новая заявка</a>
  <?php endif; ?>
  <?php if(Auth::can('request.approve')): ?>
  <a href="/approvals" class="nav-link <?= str_starts_with($cur,'/approvals') ? 'active':'' ?>">
    <i class="bi bi-clipboard-check"></i> Согласование</a>
  <?php endif; ?>
  <?php endif; ?>

  <?php if(Auth::can('pass.view')): ?>
  <div class="nav-section">Пропуска</div>
  <a href="/passes" class="nav-link <?= str_starts_with($cur,'/passes') ? 'active':'' ?>">
    <i class="bi bi-card-checklist"></i> Пропуска</a>
  <?php endif; ?>

  <?php if(Auth::can('kpp.view')): ?>
  <div class="nav-section">КПП</div>
  <a href="/kpp" class="nav-link <?= str_starts_with($cur,'/kpp') ? 'active':'' ?>">
    <i class="bi bi-door-open"></i> Пост охраны</a>
  <?php endif; ?>

  <?php if(Auth::can('journal.view')): ?>
  <div class="nav-section">Журналы</div>
  <a href="/journals/requests" class="nav-link <?= $cur==='/journals/requests'?'active':'' ?>">
    <i class="bi bi-journal-text"></i> Журнал заявок</a>
  <a href="/journals/visits" class="nav-link <?= $cur==='/journals/visits'?'active':'' ?>">
    <i class="bi bi-journal-richtext"></i> Журнал посещений</a>
  <a href="/journals/transport" class="nav-link <?= $cur==='/journals/transport'?'active':'' ?>">
    <i class="bi bi-truck"></i> Журнал транспорта</a>
  <?php if(Auth::can('admin.audit')): ?>
  <a href="/journals/audit" class="nav-link <?= $cur==='/journals/audit'?'active':'' ?>">
    <i class="bi bi-shield-exclamation"></i> Аудит</a>
  <?php endif; ?>
  <?php endif; ?>

  <?php if(Auth::can('admin.users')): ?>
  <div class="nav-section">Администрирование</div>
  <a href="/admin/users" class="nav-link <?= str_starts_with($cur,'/admin/users')?'active':'' ?>">
    <i class="bi bi-people"></i> Пользователи</a>
  <a href="/admin/branches" class="nav-link <?= str_starts_with($cur,'/admin/branches')?'active':'' ?>">
    <i class="bi bi-building"></i> Площадки / филиалы</a>
  <a href="/admin/checkpoints" class="nav-link <?= str_starts_with($cur,'/admin/checkpoints')?'active':'' ?>">
    <i class="bi bi-door-closed"></i> КПП</a>
  <a href="/admin/buildings" class="nav-link <?= str_starts_with($cur,'/admin/buildings')?'active':'' ?>">
    <i class="bi bi-buildings"></i> Здания / помещения</a>
  <a href="/admin/purposes" class="nav-link <?= str_starts_with($cur,'/admin/purposes')?'active':'' ?>">
    <i class="bi bi-list-ul"></i> Справочники</a>
  <?php endif; ?>
  <?php if(Auth::can('admin.roles')): ?>
  <?php if(!Auth::can('admin.users')): ?><div class="nav-section">Администрирование</div><?php endif; ?>
  <a href="/admin/roles" class="nav-link <?= str_starts_with($cur,'/admin/roles')?'active':'' ?>">
    <i class="bi bi-shield-lock" aria-hidden="true"></i> Роли и права</a>
  <?php endif; ?>

  <?php endif; /* Конец блока администратора платформы. */ ?>

</nav>
