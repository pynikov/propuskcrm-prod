<?php include __DIR__.'/../layout/header.php'; ?>
<?php $qs=http_build_query(array_filter(['date_from'=>$df,'date_to'=>$dt,'status'=>$st,'q'=>$q,'branch_id'=>$branchId,'initiator_id'=>$initiatorId,'approver_id'=>$approverId])); ?>
<div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
  <h4 class="mb-0 fw-bold"><i class="bi bi-journal-richtext me-2 text-info"></i><?= h($pageTitle) ?> <span class="badge bg-secondary"><?= (int)$total ?></span></h4>
  <?php if(Auth::can('journal.print')): ?>
  <div class="d-flex gap-2 no-print">
    <a href="?<?= h($qs) ?>&amp;export=csv" class="btn btn-success btn-sm"><i class="bi bi-filetype-csv me-1"></i>CSV</a>
    <button onclick="window.print()" class="btn btn-outline-dark btn-sm"><i class="bi bi-printer me-1"></i>Печать</button>
  </div>
  <?php endif; ?>

</div>
<div class="card mb-3 no-print"><div class="card-body py-2">
<form method="get" class="row g-2 align-items-end">
  <div class="col-auto"><label class="form-label small fw-semibold mb-1">С</label><input type="date" name="date_from" class="form-control form-control-sm" value="<?= h($df) ?>"></div>
  <div class="col-auto"><label class="form-label small fw-semibold mb-1">По</label><input type="date" name="date_to" class="form-control form-control-sm" value="<?= h($dt) ?>"></div>
  <div class="col-auto"><label class="form-label small fw-semibold mb-1">Статус</label>
    <select name="status" class="form-select form-select-sm">
      <option value="">Все</option>
      <?php foreach(['draft'=>'Черновик','pending'=>'На согласовании','approved'=>'Согласована','rejected'=>'Отклонена','revision'=>'На доработке','cancelled'=>'Отменена','archived'=>'Архивная'] as $v=>$l): ?>
      <option value="<?= $v ?>" <?= $st===$v?'selected':'' ?>><?= $l ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="col-auto"><label for="journal-branch" class="form-label small fw-semibold mb-1">Филиал</label>
    <select id="journal-branch" name="branch_id" class="form-select form-select-sm">
      <option value="0">Все филиалы</option>
      <?php foreach($journalBranches as $option): ?><option value="<?= (int)$option['id'] ?>" <?= $branchId===(int)$option['id']?'selected':'' ?>><?= h($option['name']) ?></option><?php endforeach; ?>
    </select>
  </div>
  <?php if(Auth::can('request.view_all')): ?>
  <div class="col-auto"><label for="journal-initiator" class="form-label small fw-semibold mb-1">Инициатор</label>
    <select id="journal-initiator" name="initiator_id" class="form-select form-select-sm">
      <option value="0">Все инициаторы</option>
      <?php foreach($journalUsers as $option): ?><option value="<?= (int)$option['id'] ?>" <?= $initiatorId===(int)$option['id']?'selected':'' ?>><?= h($option['full_name']) ?></option><?php endforeach; ?>
    </select>
  </div>
  <?php endif; ?>
  <div class="col-auto"><label for="journal-approver" class="form-label small fw-semibold mb-1">Согласующий</label>
    <select id="journal-approver" name="approver_id" class="form-select form-select-sm">
      <option value="0">Все согласующие</option>
      <?php foreach($journalApprovers as $option): ?><option value="<?= (int)$option['id'] ?>" <?= $approverId===(int)$option['id']?'selected':'' ?>><?= h($option['full_name']) ?></option><?php endforeach; ?>
    </select>
  </div>
  <div class="col-auto"><label class="form-label small fw-semibold mb-1">Поиск</label><input type="text" name="q" class="form-control form-control-sm" placeholder="Номер / цель / принимающий" value="<?= h($q) ?>" style="min-width:200px"></div>
  <div class="col-auto"><button class="btn btn-primary btn-sm"><i class="bi bi-funnel me-1"></i>Применить</button></div>
    <div class="col-auto ms-auto"><?= per_page_selector('jrequests','/journals/requests') ?></div>
</form></div></div>

<div class="card"><div class="card-body p-0"><div class="table-responsive">
<table class="table table-sm table-hover mb-0">
<thead><tr><th scope="col" class="table-row-number">№</th><th>Номер</th><th>Инициатор</th><th>Согласующий</th><th>Цель / Принимающий</th><th>Тип доступа</th><th>Период</th><th>Статус</th><th>Создана</th></tr></thead>
<tbody>
<?php foreach($items as $tableIndex=>$r): ?>
<tr>
<td class="table-row-number"><?= (int)$offset + $tableIndex + 1 ?></td>
  <td><a href="/requests/view?id=<?= $r['id'] ?>" class="fw-semibold"><?= h($r['request_number']?:'#'.$r['id']) ?></a>
    <div class="text-muted" style="font-size:.72rem"><?= h($r['branch_name']) ?></div>
  </td>
  <td style="font-size:.82rem"><?= h($r['initiator_name']) ?></td>
  <td style="font-size:.82rem"><?= h($r['approver_name'] ?: '—') ?></td>
  <td>
    <?php if($r['purpose']??''): ?><div style="font-size:.82rem;font-weight:500"><?= h(mb_substr($r['purpose'],0,50)) ?><?= mb_strlen($r['purpose'])>50?'…':'' ?></div><?php endif; ?>
    <?php if($r['host_employee_name']??''): ?><div class="text-muted" style="font-size:.75rem"><i class="bi bi-person-check me-1"></i><?= h($r['host_employee_name']) ?></div><?php endif; ?>
  </td>
  <td>
    <?php $at=$r['access_type']??'pedestrian'; ?>
    <?php if($at==='pedestrian'): ?><span class="badge" style="background:#2563eb;font-size:.7rem">Пеший</span>
    <?php elseif($at==='vehicle'): ?><span class="badge" style="background:#b45309;font-size:.7rem">Транспорт</span>
    <?php else: ?><span class="badge" style="background:#7c3aed;font-size:.7rem">Комбо</span><?php endif; ?>
    <span class="badge bg-secondary ms-1" style="font-size:.68rem"><?= pass_type_label($r['pass_type']) ?></span>
  </td>
  <td class="small"><?= format_date($r['date_from']) ?>—<?= format_date($r['date_to']) ?></td>
  <td><?= status_label($r['status']) ?></td>
  <td class="text-muted small"><?= format_datetime($r['created_at']) ?></td>
</tr>
<?php endforeach; ?>
<?php if(empty($items)): ?><tr><td colspan="9" class="text-center text-muted py-3">Записей нет</td></tr><?php endif; ?>
</tbody>
</table></div></div></div>

<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3">
  <?= pagination($total,$page,$perPage,'/journals/requests') ?>
</div>

<?php include __DIR__.'/../layout/footer.php'; ?>
