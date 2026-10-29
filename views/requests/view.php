<?php include __DIR__.'/../layout/header.php'; ?>
<?php if($s=flash('success')): ?><div class="alert alert-success alert-dismissible alert-auto-hide"><button type="button" class="btn-close" data-bs-dismiss="alert"></button><?= h($s) ?></div><?php endif; ?>
<?php if($e=flash('error')): ?><div class="alert alert-danger alert-dismissible alert-auto-hide"><button type="button" class="btn-close" data-bs-dismiss="alert"></button><?= h($e) ?></div><?php endif; ?>

<div class="d-flex align-items-center justify-content-between mb-3">
  <div>
    <a href="<?= h(table_return('requests','/requests')) ?>" class="btn btn-outline-secondary btn-sm me-2"><i class="bi bi-arrow-left"></i></a>
    <h4 class="d-inline mb-0 fw-bold"><?= h($req['request_number']?:'Черновик #'.$req['id']) ?></h4>
    <span class="ms-2"><?= status_label($req['status']) ?></span>
  </div>
  <div class="d-flex gap-2 flex-wrap no-print">
    <?php
    $isOwner   = $req['initiator_id'] == Auth::id();
    $isAdmin   = Auth::isCompanyAdmin();
    $canAct    = $isOwner || $isAdmin;
    $status    = $req['status'];
    $editable  = in_array($status, ['draft','revision']);
    $canEdit   = $editable && $canAct && Auth::can('request.edit_own');
    $canSubmit = $editable && ($isOwner || $isAdmin) && Auth::can('request.submit');
    $canRecall = $status === 'pending' && $canAct && Auth::can('request.submit');
    $canCancel = in_array($status, ['draft','revision','rejected']) && $canAct;
    $canDelete = $status === 'draft' && $isAdmin;
    ?>

    <?php if($canEdit): ?>
    <a href="/requests/edit?id=<?= $req['id'] ?>" class="btn btn-outline-primary btn-sm">
      <i class="bi bi-pencil me-1"></i>Редактировать
    </a>
    <?php endif; ?>

    <?php if($canSubmit): ?>
    <form method="post" action="/requests/submit">
      <input type="hidden" name="id" value="<?= $req['id'] ?>"><?= csrf_field() ?>
      <button class="btn btn-primary btn-sm"><i class="bi bi-send me-1"></i>На согласование</button>
    </form>
    <?php endif; ?>

    <?php if($canRecall): ?>
    <form method="post" action="/requests/recall" onsubmit="return confirm('Отозвать заявку из согласования?\nОна вернётся в статус Черновик.')">
      <input type="hidden" name="id" value="<?= $req['id'] ?>"><?= csrf_field() ?>
      <button class="btn btn-outline-warning btn-sm"><i class="bi bi-arrow-counterclockwise me-1"></i>Отозвать</button>
    </form>
    <?php endif; ?>

    <?php if($canCancel): ?>
    <form method="post" action="/requests/cancel" onsubmit="return confirm('Отменить заявку? Действие нельзя отменить.')">
      <input type="hidden" name="id" value="<?= $req['id'] ?>"><?= csrf_field() ?>
      <button class="btn btn-outline-danger btn-sm"><i class="bi bi-x-circle me-1"></i>Отменить</button>
    </form>
    <?php endif; ?>

    <?php if($canDelete): ?>
    <form method="post" action="/requests/delete" onsubmit="return confirm('Удалить черновик безвозвратно?')">
      <input type="hidden" name="id" value="<?= $req['id'] ?>"><?= csrf_field() ?>
      <button class="btn btn-danger btn-sm"><i class="bi bi-trash me-1"></i>Удалить</button>
    </form>
    <?php endif; ?>

    <?php if(Auth::can('request.approve') && $status==='pending'): ?>
    <a href="/approvals/view?id=<?= $req['id'] ?>" class="btn btn-warning btn-sm">
      <i class="bi bi-clipboard-check me-1"></i>Рассмотреть
    </a>
    <?php endif; ?>

    <?php if(Auth::can('request.create') && ($isOwner || $isAdmin)): ?>
    <a href="/requests/copy?id=<?= $req['id'] ?>" class="btn btn-outline-secondary btn-sm">
      <i class="bi bi-copy me-1"></i>Копировать
    </a>
    <?php endif; ?>
    <button onclick="window.print()" class="btn btn-outline-dark btn-sm"><i class="bi bi-printer me-1"></i></button>
  </div>
</div>

<div class="row g-3">
  <div class="col-md-8">
    <!-- Основная информация -->
    <div class="card mb-3">
      <div class="card-header bg-primary text-white">Основная информация</div>
      <div class="card-body">
        <div class="row g-2">
          <div class="col-6"><span class="text-muted small">Тип пропуска</span><div><?= pass_type_label($req['pass_type']) ?></div></div>
          <div class="col-6"><span class="text-muted small">Тип доступа</span><div><?= access_type_label($req['access_type']) ?></div></div>
          <div class="col-6"><span class="text-muted small">Площадка / филиал</span><div><?= h($req['branch_name']) ?></div></div>
          <div class="col-6"><span class="text-muted small">КПП</span><div><?= h($req['checkpoint_name']?:'Не указан') ?></div></div>
          <div class="col-6"><span class="text-muted small">Дата с</span><div><?= format_date($req['date_from']) ?></div></div>
          <div class="col-6"><span class="text-muted small">Дата по</span><div><?= format_date($req['date_to']) ?></div></div>
          <?php if($req['time_from'] || $req['time_to']): ?>
          <div class="col-6"><span class="text-muted small">Время с</span><div><?= $req['time_from'] ? h(substr($req['time_from'],0,5)) : 'Без ограничения' ?></div></div>
          <div class="col-6"><span class="text-muted small">Время по</span><div><?= $req['time_to'] ? h(substr($req['time_to'],0,5)) : 'Без ограничения' ?></div></div>
          <?php endif; ?>
          <div class="col-6"><span class="text-muted small">Цель посещения</span><div><?= h($req['purpose']) ?></div></div>
          <div class="col-6"><span class="text-muted small">Принимающее лицо</span><div><?= h($req['host_employee_name']) ?></div></div>
          <div class="col-6"><span class="text-muted small">Телефон принимающего</span><div><?= h($req['host_employee_phone']) ?></div></div>
          <?php if($req['host_employee_position']??''): ?><div class="col-6"><span class="text-muted small">Должность принимающего</span><div><?= h($req['host_employee_position']) ?></div></div><?php endif; ?>
          <?php if($req['host_employee_department']??''): ?><div class="col-6"><span class="text-muted small">Подразделение</span><div><?= h($req['host_employee_department']) ?></div></div><?php endif; ?>
          <div class="col-6"><span class="text-muted small">Место назначения</span><div><?= h($req['building_name'].' '.($req['room_name']??'')) ?></div></div>
          <?php if($req['additional_info']): ?>
          <div class="col-12"><span class="text-muted small">Доп. информация</span><div><?= h($req['additional_info']) ?></div></div>
          <?php endif; ?>
          <?php if($req['rejection_reason']): ?>
          <div class="col-12"><span class="text-muted small text-danger">Причина отклонения</span><div class="text-danger"><?= h($req['rejection_reason']) ?></div></div>
          <?php endif; ?>
          <?php if($req['revision_comment']): ?>
          <div class="col-12"><span class="text-muted small text-warning">Комментарий к доработке</span><div class="text-warning"><?= h($req['revision_comment']) ?></div></div>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <!-- Посетители -->
    <div class="card mb-3">
      <div class="card-header bg-info text-white">Посетители (<?= count($visitors) ?>)</div>
      <div class="card-body p-0">
        <?php foreach($visitors as $i=>$v): ?>
        <div class="p-3 <?= $i>0?'border-top':'' ?>">
          <div class="fw-semibold"><?= h($v['last_name'].' '.$v['first_name'].' '.($v['middle_name']??'')) ?> <span class="badge bg-light text-dark ms-1"><?= visitor_type_label($v['visitor_type']) ?></span></div>
          <div class="row g-1 mt-1 small text-muted">
            <?php if($v['organization_name']): ?><div class="col-6">Орг.: <?= h($v['organization_name']) ?></div><?php endif; ?>
            <?php if($v['organization_inn']??''): ?><div class="col-6">ИНН: <?= h($v['organization_inn']) ?></div><?php endif; ?>
            <?php if($v['position']): ?><div class="col-6">Должность: <?= h($v['position']) ?></div><?php endif; ?>
            <div class="col-6">Документ: <?= h(visitor_document_label($v)) ?> <?= h(visitor_document_number($v)) ?></div>
            <?php if($v['passport_issued_by']??''): ?><div class="col-6">Выдан: <?= h($v['passport_issued_by']) ?> <?= format_date($v['passport_issue_date']) ?></div><?php endif; ?>
            <?php if($v['passport_dept_code']??''): ?><div class="col-6">Код подразделения: <?= h($v['passport_dept_code']) ?></div><?php endif; ?>
            <?php if($v['document_country']??''): ?><div class="col-6">Страна выдачи: <?= h($v['document_country']) ?></div><?php endif; ?>
            <?php if($v['document_expiry_date']??''): ?><div class="col-6">Действителен до: <?= format_date($v['document_expiry_date']) ?></div><?php endif; ?>
            <?php if($v['document_categories']??''): ?><div class="col-6">Категории ВУ: <?= h($v['document_categories']) ?></div><?php endif; ?>
            <?php if($v['birth_date']): ?><div class="col-6">Д.р.: <?= format_date($v['birth_date']) ?></div><?php endif; ?>
            <?php if($v['phone']): ?><div class="col-6">Тел.: <?= h($v['phone']) ?></div><?php endif; ?>
            <?php if($v['comment']??''): ?><div class="col-12">Комментарий: <?= h($v['comment']) ?></div><?php endif; ?>
          </div>
        </div>
        <?php endforeach; ?>
        <?php if(empty($visitors)): ?><div class="p-3 text-muted">Посетители не указаны</div><?php endif; ?>
      </div>
    </div>

    <!-- Транспорт -->
    <?php if(!empty($vehicles)): ?>
    <div class="card mb-3">
      <div class="card-header bg-secondary text-white">Транспортные средства (<?= count($vehicles) ?>)</div>
      <div class="card-body p-0">
        <?php foreach($vehicles as $v): ?>
        <div class="p-3">
          <div class="fw-semibold fs-5 text-primary"><i class="bi bi-truck me-1"></i><?= h($v['plate_number']) ?></div>
          <div class="small text-muted"><?= h($v['vehicle_type']) ?> <?= h($v['brand']) ?> <?= h($v['model']) ?> <?= h($v['color']?'('.$v['color'].')':'') ?></div>
          <?php if($v['organization_name']): ?><div class="small text-muted">Орг.: <?= h($v['organization_name']) ?></div><?php endif; ?>
          <?php if($v['trailer_number']??''): ?><div class="small text-muted">Прицеп: <?= h($v['trailer_number']) ?></div><?php endif; ?>
          <?php if($v['cargo_description']??''): ?><div class="small text-muted">Груз: <?= h($v['cargo_description']) ?></div><?php endif; ?>
          <?php if($v['comment']??''): ?><div class="small text-muted">Примечание: <?= h($v['comment']) ?></div><?php endif; ?>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endif; ?>
  </div>

  <div class="col-md-4">
    <!-- Пропуск -->
    <?php if($pass): ?>
    <div class="card mb-3 border-success">
      <div class="card-header bg-success text-white"><i class="bi bi-card-checklist me-2"></i>Пропуск выдан</div>
      <div class="card-body">
        <div class="fw-bold"><?= h($pass['pass_number']) ?></div>
        <div class="small text-muted">Действует: <?= format_date($pass['date_from']) ?> — <?= format_date($pass['date_to']) ?></div>
        <div class="mt-1"><?= status_label($pass['status']) ?></div>
        <a href="/passes/view?id=<?= $pass['id'] ?>" class="btn btn-outline-success btn-sm mt-2 w-100">Просмотр пропуска</a>
      </div>
    </div>
    <?php endif; ?>

    <!-- История -->
    <div class="card">
      <div class="card-header bg-white d-flex justify-content-between align-items-center flex-wrap gap-2"><strong>История (<?= (int)$historyTotal ?>)</strong><?= per_page_selector('request_history','/requests/view','history_page','history_per_page') ?></div>
      <div class="list-group list-group-flush">
        <?php foreach($history as $historyIndex=>$h): ?>
        <div class="list-group-item px-3 py-2">
          <span class="text-muted small">№ <?= $historyOffset+$historyIndex+1 ?></span>
          <div class="small fw-semibold"><?= h($h['action']) ?></div>
          <?php if($h['new_status']): ?><div><?= status_label($h['new_status']) ?></div><?php endif; ?>
          <?php if($h['comment']): ?><div class="small text-muted"><?= h($h['comment']) ?></div><?php endif; ?>
          <div class="small text-muted"><?= h($h['full_name']) ?> • <?= format_datetime($h['created_at']) ?></div>
        </div>
        <?php endforeach; ?>
        <?php if(!$history): ?><div class="list-group-item text-muted">История пока пуста</div><?php endif; ?>
      </div>
      <div class="card-footer"><?= pagination($historyTotal,$historyPage,$historyPerPage,'/requests/view','history_page') ?></div>
    </div>
  </div>
</div>
<?php $attachmentRequestId=(int)$req['id']; include __DIR__.'/_attachments.php'; ?>
<?php include __DIR__.'/../layout/footer.php'; ?>
