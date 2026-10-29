<?php include __DIR__.'/../layout/header.php'; ?>

<div class="d-flex align-items-center justify-content-between mb-4">
  <div>
    <h4 class="mb-0 fw-bold"><i class="bi bi-speedometer2 me-2 text-primary"></i>Дашборд</h4>
    <div class="text-muted small mt-1">
      <?= h(Auth::user()['full_name']) ?>
      <?php if($isGlobal): ?>
        &nbsp;·&nbsp; <span class="badge bg-danger">Глобальный администратор</span>
      <?php else: ?>
        &nbsp;·&nbsp; <?= h(Auth::user()['role_name'] ?? '') ?>
      <?php endif; ?>
    </div>
  </div>
  <span class="text-muted small"><?= date('d.m.Y, H:i') ?></span>
</div>

<!-- ═══ СТАТИСТИКА ═══ -->
<div class="row g-3 mb-4">
  <?php if($isGlobal): ?>
  <div class="col-6 col-lg-2">
    <div class="stat-card d-flex align-items-center gap-3">
      <div class="stat-icon" style="background:#dbeafe;color:#1d4ed8"><i class="bi bi-globe2"></i></div>
      <div><div class="stat-value text-primary"><?= $stats['companies']??0 ?></div><div class="stat-label">Компаний</div></div>
    </div>
  </div>
  <div class="col-6 col-lg-2">
    <div class="stat-card d-flex align-items-center gap-3">
      <div class="stat-icon" style="background:#f1f5f9;color:#475569"><i class="bi bi-people"></i></div>
      <div><div class="stat-value" style="color:#475569"><?= $stats['users_total']??0 ?></div><div class="stat-label">Пользователей</div></div>
    </div>
  </div>
  <?php endif; ?>
  <div class="col-6 col-lg">
    <div class="stat-card d-flex align-items-center gap-3">
      <div class="stat-icon" style="background:#dbeafe;color:#1d4ed8"><i class="bi bi-file-earmark-text"></i></div>
      <div><div class="stat-value text-primary"><?= $stats['requests_total']??0 ?></div><div class="stat-label">Всего заявок</div></div>
    </div>
  </div>
  <div class="col-6 col-lg">
    <div class="stat-card d-flex align-items-center gap-3">
      <div class="stat-icon" style="background:#fef3c7;color:#92400e"><i class="bi bi-hourglass-split"></i></div>
      <div><div class="stat-value" style="color:#d97706"><?= $stats['requests_pending']??0 ?></div><div class="stat-label">На согласовании</div></div>
    </div>
  </div>
  <div class="col-6 col-lg">
    <div class="stat-card d-flex align-items-center gap-3">
      <div class="stat-icon" style="background:#dcfce7;color:#15803d"><i class="bi bi-card-checklist"></i></div>
      <div><div class="stat-value text-success"><?= $stats['passes_active']??0 ?></div><div class="stat-label">Активных пропусков</div></div>
    </div>
  </div>
  <?php if(isset($stats['events_today'])): ?>
  <div class="col-6 col-lg">
    <div class="stat-card d-flex align-items-center gap-3">
      <div class="stat-icon" style="background:#e0f2fe;color:#0369a1"><i class="bi bi-door-open"></i></div>
      <div><div class="stat-value text-info"><?= $stats['events_today'] ?></div><div class="stat-label">Событий сегодня</div></div>
    </div>
  </div>
  <?php endif; ?>
</div>

<?php if($isGlobal): ?>
<!-- ════════════════════════════════
     ГЛОБАЛЬНЫЙ АДМИНИСТРАТОР
     ════════════════════════════════ -->

<!-- Быстрые действия -->
<div class="row g-3 mb-4">
  <div class="col-6 col-md-4">
    <a href="/admin/companies" class="card p-3 d-flex flex-row align-items-center gap-3 h-100">
      <div style="width:44px;height:44px;border-radius:10px;background:#fee2e2;color:#dc2626;display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:1.2rem">
        <i class="bi bi-plus-circle"></i>
      </div>
      <div>
        <div class="fw-semibold">Создать компанию</div>
        <div class="text-muted small">Новый клиент платформы</div>
      </div>
    </a>
  </div>
  <div class="col-6 col-md-4">
    <a href="/admin/users" class="card p-3 d-flex flex-row align-items-center gap-3 h-100">
      <div style="width:44px;height:44px;border-radius:10px;background:#dbeafe;color:#1d4ed8;display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:1.2rem">
        <i class="bi bi-people"></i>
      </div>
      <div>
        <div class="fw-semibold">Все пользователи</div>
        <div class="text-muted small"><?= ($stats['users_total']??0) ?> активных</div>
      </div>
    </a>
  </div>
  <div class="col-6 col-md-4">
    <a href="/journals/audit" class="card p-3 d-flex flex-row align-items-center gap-3 h-100">
      <div style="width:44px;height:44px;border-radius:10px;background:#dcfce7;color:#15803d;display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:1.2rem">
        <i class="bi bi-shield-check"></i>
      </div>
      <div>
        <div class="fw-semibold">Журнал аудита</div>
        <div class="text-muted small">Все действия</div>
      </div>
    </a>
  </div>
</div>

<!-- Таблица компаний -->
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
    <span class="fw-semibold"><i class="bi bi-globe2 me-2 text-muted"></i>Компании на платформе</span><?= per_page_selector('dashboard_companies','/dashboard') ?>
    <a href="/admin/companies" class="btn btn-sm btn-primary"><i class="bi bi-plus me-1"></i>Добавить</a>
  </div>
  <?php if(!empty($companies)): ?>
  <div class="table-responsive">
    <table class="table table-hover mb-0">
      <thead class="table-light">
        <tr>
          <th scope="col" class="table-row-number">№</th><th>Компания</th>
          <th>Администратор</th>
          <th class="text-center" title="Активных пользователей">Польз.</th>
          <th class="text-center" title="Всего заявок">Заявок</th>
          <th class="text-center" title="Заявок ожидают согласования">Ожидают</th>
          <th class="text-center" title="Активных пропусков">Пропусков</th>
          <th style="width:70px"></th>
        </tr>
      </thead>
      <tbody>
      <?php foreach($companies as $tableIndex=>$co): ?>
      <tr>
<td class="table-row-number"><?= $offset+$tableIndex+1 ?></td>
        <td>
          <div class="fw-semibold"><?= h($co['name']) ?></div>
          <?php if($co['inn']??''): ?>
          <div class="text-muted" style="font-size:.75rem">ИНН: <?= h($co['inn']) ?></div>
          <?php endif; ?>
        </td>
        <td>
          <?php if($co['admin_name']??''): ?>
          <span class="small"><?= h($co['admin_name']) ?></span>
          <?php else: ?>
          <span class="badge bg-danger" style="font-size:.7rem">не назначен</span>
          <?php endif; ?>
        </td>
        <td class="text-center">
          <span class="badge bg-secondary"><?= (int)$co['users_count'] ?></span>
        </td>
        <td class="text-center text-muted small"><?= (int)$co['req_total'] ?: '—' ?></td>
        <td class="text-center">
          <?php if($co['req_pending'] > 0): ?>
          <span class="badge bg-warning"><?= $co['req_pending'] ?></span>
          <?php else: ?><span class="text-muted">—</span><?php endif; ?>
        </td>
        <td class="text-center">
          <?php if($co['passes_active'] > 0): ?>
          <span class="badge bg-success"><?= $co['passes_active'] ?></span>
          <?php else: ?><span class="text-muted">—</span><?php endif; ?>
        </td>
        <td>
          <a href="/admin/users" class="btn btn-sm btn-outline-primary" title="Пользователи">
            <i class="bi bi-people"></i>
          </a>
        </td>
      </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php else: ?>
  <div class="empty-state">
    <i class="bi bi-globe2"></i>
    <p>Компаний пока нет</p>
    <a href="/admin/companies" class="btn btn-primary"><i class="bi bi-plus me-1"></i>Создать первую компанию</a>
  </div>
  <?php endif; ?>
  <?= pagination($total,$page,$perPage,'/dashboard') ?>
</div>

<?php else: ?>
<!-- ════════════════════════════════
     РОЛИ ВНУТРИ КОМПАНИИ
     ════════════════════════════════ -->

<!-- Быстрые действия -->
<div class="row g-3 mb-4">
  <?php if(Auth::can('request.create')): ?>
  <div class="col-6 col-md-3">
    <a href="/requests/create" class="card p-3 d-flex flex-row align-items-center gap-3 h-100">
      <div style="width:44px;height:44px;border-radius:10px;background:#dbeafe;color:#1d4ed8;display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:1.2rem">
        <i class="bi bi-plus-circle"></i>
      </div>
      <div><div class="fw-semibold">Новая заявка</div><div class="text-muted small">Создать</div></div>
    </a>
  </div>
  <?php endif; ?>
  <?php if(Auth::can('request.approve') && ($stats['requests_pending']??0) > 0): ?>
  <div class="col-6 col-md-3">
    <a href="/approvals" class="card p-3 d-flex flex-row align-items-center gap-3 h-100">
      <div style="width:44px;height:44px;border-radius:10px;background:#fef3c7;color:#92400e;display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:1.2rem">
        <i class="bi bi-clipboard-check"></i>
      </div>
      <div>
        <div class="fw-semibold">Согласование</div>
        <div style="font-size:.78rem;color:var(--c-warning);font-weight:600"><?= $stats['requests_pending'] ?> ожидает</div>
      </div>
    </a>
  </div>
  <?php endif; ?>
  <?php if(Auth::can('kpp.view')): ?>
  <div class="col-6 col-md-3">
    <a href="/kpp" class="card p-3 d-flex flex-row align-items-center gap-3 h-100">
      <div style="width:44px;height:44px;border-radius:10px;background:#e0f2fe;color:#0369a1;display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:1.2rem">
        <i class="bi bi-door-open"></i>
      </div>
      <div><div class="fw-semibold">Пост охраны</div><div class="text-muted small">КПП</div></div>
    </a>
  </div>
  <?php endif; ?>
  <?php if(Auth::can('admin.users')): ?>
  <div class="col-6 col-md-3">
    <a href="/admin/users" class="card p-3 d-flex flex-row align-items-center gap-3 h-100">
      <div style="width:44px;height:44px;border-radius:10px;background:#f1f5f9;color:#475569;display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:1.2rem">
        <i class="bi bi-people"></i>
      </div>
      <div><div class="fw-semibold">Пользователи</div><div class="text-muted small">Управление</div></div>
    </a>
  </div>
  <?php endif; ?>
</div>

<div class="row g-3">
  <!-- Последние заявки -->
  <?php $canSeeRequests=Auth::can('request.create') || Auth::can('request.view_all');
        $requestListUrl=Auth::can('request.create') ? '/requests' : '/approvals'; ?>
  <?php if($canSeeRequests): ?>
  <div class="col-md-7">
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
        <span class="fw-semibold"><i class="bi bi-clock-history me-2 text-muted"></i>Заявки</span>
        <?= per_page_selector('dashboard_requests','/dashboard') ?><a href="<?= h($requestListUrl) ?>" class="btn btn-sm btn-outline-primary">Полный журнал</a>
      </div>
      <div class="card-body p-0">
        <?php if(!empty($recentRequests)): ?>
        <div class="table-responsive">
          <table class="table table-hover table-sm mb-0">
            <thead class="table-light">
              <tr><th scope="col" class="table-row-number">№</th><th>Номер / Инициатор</th><th>Тип</th><th>Статус</th><th>Дата</th></tr>
            </thead>
            <tbody>
            <?php foreach($recentRequests as $tableIndex=>$r): ?>
            <tr style="cursor:pointer" onclick="location='<?= h($requestListUrl) ?>/view?id=<?= (int)$r['id'] ?>'">
<td class="table-row-number"><?= $offset+$tableIndex+1 ?></td>
              <td>
                <a class="fw-semibold" href="<?= h($requestListUrl) ?>/view?id=<?= (int)$r['id'] ?>"><?= h($r['request_number'] ?: '# '.$r['id']) ?></a>
                <div class="text-muted" style="font-size:.75rem"><?= h($r['initiator_name']??'') ?></div>
              </td>
              <td class="small"><?= pass_type_label($r['pass_type']) ?></td>
              <td><?= status_label($r['status']) ?></td>
              <td class="text-muted small"><?= format_date($r['date_from']) ?></td>
            </tr>
            <?php endforeach; ?>
            </tbody>
          </table>
        </div>
        <?php else: ?>
        <div class="empty-state">
          <i class="bi bi-inbox"></i>
          <p>Заявок пока нет</p>
          <?php if(Auth::can('request.create')): ?>
          <a href="/requests/create" class="btn btn-primary btn-sm"><i class="bi bi-plus me-1"></i>Создать заявку</a>
          <?php endif; ?>
        </div>
        <?php endif; ?>
        <?= pagination($total,$page,$perPage,'/dashboard') ?>
      </div>
    </div>
  </div>
  <?php endif; ?>

  <!-- Уведомления -->
  <div class="<?= $canSeeRequests ? 'col-md-5' : 'col-12' ?>">
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
        <span class="fw-semibold"><i class="bi bi-bell me-2 text-muted"></i>Уведомления</span>
        <a href="/notifications" class="btn btn-sm btn-outline-secondary">Все</a>
      </div>
      <div class="list-group list-group-flush">
        <?php foreach($notifications as $n): ?>
        <div class="list-group-item <?= $n['is_read']?'':'bg-light fw-semibold' ?> px-3 py-2">
          <div class="small"><?= h($n['title']) ?></div>
          <div class="text-muted" style="font-size:.72rem"><?= format_datetime($n['created_at']) ?></div>
        </div>
        <?php endforeach; ?>
        <?php if(empty($notifications)): ?>
        <div class="list-group-item text-muted text-center py-4">
          <i class="bi bi-check-circle text-success me-1"></i>Нет новых уведомлений
        </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<?php endif; ?>

<?php include __DIR__.'/../layout/footer.php'; ?>
