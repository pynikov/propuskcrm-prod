<?php
$approvalOld=request_form_restore('approval-approve-'.(int)$req['id'])??[];
$revisionOld=request_form_restore('approval-revise-'.(int)$req['id'])??[];
$rejectionOld=request_form_restore('approval-reject-'.(int)$req['id'])??[];
include __DIR__.'/../layout/header.php';
?>
<?php if($e=flash('error')): ?><div class="alert alert-danger alert-dismissible alert-auto-hide"><button class="btn-close" data-bs-dismiss="alert"></button><?= h($e) ?></div><?php endif; ?>
<div class="d-flex align-items-center justify-content-between mb-3">
  <div><a href="<?= h(table_return('approvals','/approvals')) ?>" class="btn btn-outline-secondary btn-sm me-2"><i class="bi bi-arrow-left"></i></a>
  <h4 class="d-inline fw-bold"><?= h($req['request_number']) ?></h4> <?= status_label($req['status']) ?></div>
  <button onclick="window.print()" class="btn btn-outline-dark btn-sm no-print"><i class="bi bi-printer"></i></button>
</div>
<div class="row g-3">
  <div class="col-md-8">
    <div class="card mb-3"><div class="card-header bg-primary text-white">Параметры заявки</div><div class="card-body">
      <div class="row g-2">
        <div class="col-6"><span class="text-muted small">Инициатор</span><div class="fw-semibold"><?= h($req['initiator_name']) ?></div></div>
        <div class="col-6"><span class="text-muted small">Филиал / КПП</span><div><?= h($req['branch_name']) ?> <?= !empty($req['checkpoint_name']) ? '/ '.h($req['checkpoint_name']) : '' ?></div></div>
        <div class="col-6"><span class="text-muted small">Тип</span><div><?= pass_type_label($req['pass_type']) ?> / <?= access_type_label($req['access_type']) ?></div></div>
        <div class="col-6"><span class="text-muted small">Период</span><div><?= format_date($req['date_from']) ?> — <?= format_date($req['date_to']) ?></div></div>
        <?php if(!empty($req['time_from'])||!empty($req['time_to'])): ?>
        <div class="col-6"><span class="text-muted small">Время допуска</span><div class="fw-semibold">
          <?php if(!empty($req['time_from'])): ?>с <?= h(substr($req['time_from'],0,5)) ?><?php endif; ?>
          <?php if(!empty($req['time_to'])): ?> до <?= h(substr($req['time_to'],0,5)) ?><?php endif; ?>
        </div></div>
        <?php endif; ?>
        <div class="col-6"><span class="text-muted small">Цель</span><div><?= h($req['purpose']) ?></div></div>
        <div class="col-6"><span class="text-muted small">Принимающее лицо</span><div><?= h($req['host_employee_name']) ?> <?= h($req['host_employee_phone']??'') ?></div>
          <?php if($req['host_employee_position']??''): ?><div class="small text-muted"><?= h($req['host_employee_position']) ?><?= ($req['host_employee_department']??'')?' · '.h($req['host_employee_department']):'' ?></div><?php endif; ?>
        </div>
        <div class="col-6"><span class="text-muted small">Место</span><div><?= h($req['building_name']??'') ?> <?= h($req['room_name']??'') ?></div></div>
        <?php if($req['additional_info']): ?><div class="col-12"><span class="text-muted small">Доп. инфо</span><div><?= h($req['additional_info']) ?></div></div><?php endif; ?>
      </div>
    </div></div>
    <?php $attachmentRequestId=(int)$req['id']; include __DIR__.'/../requests/_attachments.php'; ?>
    <div class="card mb-3"><div class="card-header bg-info text-white">Посетители (<?= count($visitors) ?>)</div><div class="card-body p-0">
      <?php foreach($visitors as $i=>$v): ?>
      <div class="p-3 <?= $i>0?'border-top':'' ?>">
        <div class="fw-semibold"><?= h($v['last_name'].' '.$v['first_name'].' '.($v['middle_name']??'')) ?> <span class="badge bg-secondary ms-1"><?= visitor_type_label($v['visitor_type']) ?></span></div>
        <div class="row g-1 small text-muted mt-1">
          <?php if($v['organization_name']): ?><div class="col-6">Орг.: <?= h($v['organization_name']) ?></div><?php endif; ?>
          <?php if($v['position']??''): ?><div class="col-6">Должность: <?= h($v['position']) ?></div><?php endif; ?>
          <div class="col-6">Документ: <?= h(visitor_document_label($v)) ?> <?= h(visitor_document_number($v)) ?></div>
          <div class="col-6">Выдан: <?= h($v['passport_issued_by']) ?> <?= format_date($v['passport_issue_date']) ?></div>
          <?php if($v['passport_dept_code']??''): ?><div class="col-6">Код: <?= h($v['passport_dept_code']) ?></div><?php endif; ?>
          <?php if($v['document_country']??''): ?><div class="col-6">Страна: <?= h($v['document_country']) ?></div><?php endif; ?>
          <?php if($v['document_expiry_date']??''): ?><div class="col-6">Действителен до: <?= format_date($v['document_expiry_date']) ?></div><?php endif; ?>
          <?php if($v['document_categories']??''): ?><div class="col-6">Категории: <?= h($v['document_categories']) ?></div><?php endif; ?>
          <?php if($v['birth_date']): ?><div class="col-6">Д.р.: <?= format_date($v['birth_date']) ?></div><?php endif; ?>
        </div>
      </div>
      <?php endforeach; ?>
    </div></div>
    <?php if(!empty($vehicles)): ?>
    <div class="card mb-3"><div class="card-header bg-secondary text-white">Транспорт</div><div class="card-body">
      <?php foreach($vehicles as $v): ?>
      <div class="d-flex align-items-center gap-3 mb-2">
        <span class="fs-5 fw-bold text-primary"><i class="bi bi-truck me-1"></i><?= h($v['plate_number']) ?></span>
        <span class="text-muted small"><?= h($v['vehicle_type']) ?> <?= h($v['brand']) ?> <?= h($v['model']) ?> <?= h($v['color']?'('.$v['color'].')':'') ?></span>
      </div>
          <?php if($v['trailer_number']??''): ?><div class="small text-muted">Прицеп: <?= h($v['trailer_number']) ?></div><?php endif; ?>
          <?php if($v['cargo_description']??''): ?><div class="small text-muted">Груз: <?= h($v['cargo_description']) ?></div><?php endif; ?>
          <?php if($v['comment']??''): ?><div class="small text-muted">Примечание: <?= h($v['comment']) ?></div><?php endif; ?>
      <?php endforeach; ?>
    </div></div>
    <?php endif; ?>
  </div>
  <div class="col-md-4">
    <?php if($req['status']==='pending'): ?>
    <div class="card mb-3 border-warning no-print">
      <div class="card-header bg-warning">Принять решение</div>
      <div class="card-body">
        <form method="post" action="/approvals/approve" class="mb-2">
          <?= csrf_field() ?><input type="hidden" name="id" value="<?= $req['id'] ?>">
          <label class="form-label" for="approvalComment">Комментарий к согласованию</label>
          <textarea name="comment" id="approvalComment" class="form-control form-control-sm mb-2" rows="2" maxlength="65535" placeholder="Комментарий (необязательно)"><?= h($approvalOld['comment']??'') ?></textarea>
          <button class="btn btn-success w-100"><i class="bi bi-check-circle me-1"></i>Согласовать</button>
        </form>
        <form method="post" action="/approvals/revise" class="mb-2">
          <?= csrf_field() ?><input type="hidden" name="id" value="<?= $req['id'] ?>">
          <label class="form-label" for="revisionComment">Что доработать? *</label>
          <textarea name="comment" id="revisionComment" class="form-control form-control-sm mb-2" rows="2" maxlength="65535" placeholder="Что доработать? *" required><?= h($revisionOld['comment']??'') ?></textarea>
          <button class="btn btn-warning w-100"><i class="bi bi-arrow-return-left me-1"></i>На доработку</button>
        </form>
        <form method="post" action="/approvals/reject">
          <?= csrf_field() ?><input type="hidden" name="id" value="<?= $req['id'] ?>">
          <label class="form-label" for="rejectionReason">Причина отклонения *</label>
          <textarea name="reason" id="rejectionReason" class="form-control form-control-sm mb-2" rows="2" maxlength="65535" placeholder="Причина отклонения *" required><?= h($rejectionOld['reason']??'') ?></textarea>
          <button class="btn btn-danger w-100"><i class="bi bi-x-circle me-1"></i>Отклонить</button>
        </form>
      </div>
    </div>
    <?php endif; ?>
    <div class="card">
      <div class="card-header bg-white d-flex justify-content-between align-items-center flex-wrap gap-2"><strong>История (<?= (int)$historyTotal ?>)</strong><?= per_page_selector('approval_history','/approvals/view','history_page','history_per_page') ?></div>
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
      <div class="card-footer"><?= pagination($historyTotal,$historyPage,$historyPerPage,'/approvals/view','history_page') ?></div>
    </div>
  </div>
</div>
<?php include __DIR__.'/../layout/footer.php'; ?>
