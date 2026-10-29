<?php $revokeOld=request_form_restore('pass-revoke-'.(int)$pass['id'])??[]; include __DIR__.'/../layout/header.php'; ?>
<?php if($s=flash('success')): ?><div class="alert alert-success alert-auto-hide alert-dismissible"><button class="btn-close" data-bs-dismiss="alert"></button><?= h($s) ?></div><?php endif; ?>
<?php if($e=flash('error')): ?><div class="alert alert-danger alert-dismissible"><button class="btn-close" data-bs-dismiss="alert"></button><?= h($e) ?></div><?php endif; ?>
<div class="d-flex align-items-center justify-content-between mb-3">
  <div><a href="<?= h(table_return('passes','/passes')) ?>" class="btn btn-outline-secondary btn-sm me-2"><i class="bi bi-arrow-left"></i></a>
  <h4 class="d-inline fw-bold"><?= h($pass['pass_number']) ?></h4> <?= status_label($pass['status']) ?></div>
  <div class="d-flex gap-2 no-print">
    <?php if($pass['status']==='active' && Auth::can('pass.revoke')): ?>
    <button class="btn btn-outline-danger btn-sm" data-bs-toggle="modal" data-bs-target="#revokeModal"><i class="bi bi-x-circle me-1"></i>Аннулировать</button>
    <?php endif; ?>
    <button onclick="window.print()" class="btn btn-outline-dark btn-sm"><i class="bi bi-printer"></i></button>
  </div>
</div>
<div class="row g-3">
  <div class="col-md-7">
    <div class="card mb-3 kpp-card status-<?= $pass['status'] ?>">
      <div class="card-header bg-success text-white">Параметры пропуска</div>
      <div class="card-body">
        <div class="row g-2">
          <div class="col-6"><span class="text-muted small">Тип</span><div><?= pass_type_label($pass['pass_type']) ?> / <?= access_type_label($pass['access_type']) ?></div></div>
          <div class="col-6"><span class="text-muted small">Филиал</span><div><?= h($pass['branch_name']) ?></div></div>
          <div class="col-6"><span class="text-muted small">Период</span><div class="fw-semibold"><?= format_date($pass['date_from']) ?> — <?= format_date($pass['date_to']) ?></div></div>
          <?php if(!empty($pass['time_from'])||!empty($pass['time_to'])): ?><div class="col-6"><span class="text-muted small">Время допуска</span><div>
            <?php if(!empty($pass['time_from'])): ?>с <?= h(substr($pass['time_from'],0,5)) ?><?php endif; ?>
            <?php if(!empty($pass['time_to'])): ?> до <?= h(substr($pass['time_to'],0,5)) ?><?php endif; ?>
          </div></div><?php endif; ?>
          <?php if($pass['revoked_reason']): ?><div class="col-12 text-danger"><span class="text-muted small">Причина аннулирования</span><div><?= h($pass['revoked_reason']) ?></div></div><?php endif; ?>
        </div>
      </div>
    </div>
    <?php $attachmentRequestId=(int)$pass['request_id']; include __DIR__.'/../requests/_attachments.php'; ?>
    <div class="card mb-3"><div class="card-header bg-info text-white">Посетители</div><div class="card-body p-0">
      <?php foreach($visitors as $i=>$v): ?>
      <div class="p-3 <?= $i>0?'border-top':'' ?>">
        <div class="fw-semibold"><?= h($v['last_name'].' '.$v['first_name'].' '.($v['middle_name']??'')) ?></div>
        <?php if($v['position']??''): ?><div class="small text-muted"><?= h($v['position']) ?><?= ($v['organization_name']??'')?' · '.h($v['organization_name']):'' ?></div><?php endif; ?>
        <div class="small text-muted"><?= h(visitor_document_label($v)) ?> <?= h(visitor_document_number($v)) ?></div>
        <?php if($v['document_expiry_date']??''): ?><div class="small text-muted">Действителен до <?= format_date($v['document_expiry_date']) ?></div><?php endif; ?>
      </div>
      <?php endforeach; ?>
    </div></div>
    <?php if(!empty($vehicles)): ?>
    <div class="card mb-3"><div class="card-header bg-secondary text-white">Транспорт</div><div class="card-body">
      <?php foreach($vehicles as $v): ?><div class="mb-3"><div class="fs-5 fw-bold text-primary"><i class="bi bi-truck me-1"></i><?= h($v['plate_number']) ?> <span class="fs-6 fw-normal text-muted"><?= h($v['vehicle_type']) ?></span></div>
          <?php if($v['trailer_number']??''): ?><div class="small text-muted">Прицеп: <?= h($v['trailer_number']) ?></div><?php endif; ?>
          <?php if($v['cargo_description']??''): ?><div class="small text-muted">Груз: <?= h($v['cargo_description']) ?></div><?php endif; ?>
          <?php if($v['comment']??''): ?><div class="small text-muted">Примечание: <?= h($v['comment']) ?></div><?php endif; ?>
      </div><?php endforeach; ?>
    </div></div>
    <?php endif; ?>
    <div class="card"><div class="card-header">Заявка</div><div class="card-body">
      <?php if($req && (Auth::can('request.view_all') || $req['initiator_id']==Auth::id())): ?><a href="/requests/view?id=<?= $req['id'] ?>" class="btn btn-outline-primary btn-sm"><i class="bi bi-file-earmark-text me-1"></i>Просмотр заявки <?= h($req['request_number']) ?></a><?php endif; ?>
    </div></div>
  </div>
  <div class="col-md-5">
    <div class="card"><div class="card-header d-flex align-items-center justify-content-between flex-wrap gap-2"><strong>Журнал событий (<?= (int)$eventsTotal ?>)</strong><?= per_page_selector('pass_events','/passes/view','events_page','events_per_page') ?></div><div class="list-group list-group-flush">
      <?php foreach($events as $eventsIndex=>$e): ?>
      <div class="list-group-item px-3 py-2">
        <span class="text-muted small">№ <?= $eventsOffset+$eventsIndex+1 ?></span>
        <div class="d-flex justify-content-between"><span class="fw-semibold"><?= event_type_label($e['event_type']) ?></span><span class="text-muted small"><?= format_datetime($e['event_time']) ?></span></div>
        <div class="small text-muted">Охрана: <?= h($e['guard_name']??'—') ?></div>
        <?php if($e['comment']): ?><div class="small text-muted"><?= h($e['comment']) ?></div><?php endif; ?>
      </div>
      <?php endforeach; ?>
      <?php if(empty($events)): ?><div class="list-group-item text-muted text-center">Событий нет</div><?php endif; ?>
    </div><div class="card-footer"><?= pagination($eventsTotal,$eventsPage,$eventsPerPage,'/passes/view','events_page') ?></div></div>
  </div>
</div>
<?php if($pass['status']==='active' && Auth::can('pass.revoke')): ?>
<div class="modal fade" id="revokeModal" tabindex="-1"><div class="modal-dialog"><div class="modal-content">
  <div class="modal-header bg-danger text-white"><h5 class="modal-title">Аннулирование пропуска</h5><button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button></div>
  <form method="post" action="/passes/revoke">
    <?= csrf_field() ?><input type="hidden" name="id" value="<?= $pass['id'] ?>">
    <div class="modal-body"><label class="fw-semibold" for="revokeReason">Причина аннулирования *</label><textarea name="reason" id="revokeReason" class="form-control" rows="3" maxlength="65535" required><?= h($revokeOld['reason']??'') ?></textarea></div>
    <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button><button class="btn btn-danger">Аннулировать</button></div>
  </form>
</div></div></div>
<?php endif; ?>
<?php include __DIR__.'/../layout/footer.php'; ?>
