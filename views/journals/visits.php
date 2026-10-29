<?php include __DIR__.'/../layout/header.php'; ?>
<?php $qs=http_build_query(['date_from'=>$df,'date_to'=>$dt]); ?>
<div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
  <h4 class="mb-0 fw-bold"><i class="bi bi-journal-text me-2 text-info"></i><?= h($pageTitle) ?> <span class="badge bg-secondary"><?= (int)$total ?></span></h4>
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
  <div class="col-auto"><label class="form-label small mb-1">&nbsp;</label><button class="btn btn-primary btn-sm d-block"><i class="bi bi-funnel me-1"></i>Применить</button></div>
  <div class="col-auto ms-auto d-flex align-items-end"><?= per_page_selector('jvisits','/journals/visits') ?></div>
</form></div></div>

<div class="card"><div class="card-body p-0"><div class="table-responsive">
<table class="table table-sm table-hover mb-0">
<thead>
  <tr>
    <th scope="col" class="table-row-number">№</th><th style="width:110px">Дата / Время</th>
    <th>Событие</th>
    <th>Посетитель</th>
    <th>Документ</th>
    <th>Организация / Тел.</th>
    <th>Пропуск / КПП</th>
    <th>Охрана</th>
  </tr>
</thead>
<tbody>
<?php foreach($items as $tableIndex=>$r):
  $evBg = match($r['event_type']) {
    'visitor_entry' => '#f0fdf4',
    'visitor_exit'  => '#fff5f5',
    default         => '',
  };
  $fio = trim(($r['last_name']??'').' '.($r['first_name']??'').' '.($r['middle_name']??''));
?>
<tr <?= $evBg ? "style='background:$evBg'" : '' ?>>
<td class="table-row-number"><?= (int)$offset + $tableIndex + 1 ?></td>
  <td>
    <div class="fw-semibold" style="font-size:.8rem"><?= date('d.m.Y',strtotime($r['event_time'])) ?></div>
    <div class="text-muted" style="font-size:.78rem"><?= date('H:i:s',strtotime($r['event_time'])) ?></div>
  </td>
  <td><?= event_type_label($r['event_type']) ?></td>
  <td>
    <?php if($fio !== ''): ?>
    <div class="fw-semibold" style="font-size:.85rem"><?= h($fio) ?></div>
    <?php if($r['position']??''): ?><div class="text-muted" style="font-size:.72rem"><?= h($r['position']) ?></div><?php endif; ?>
    <?php else: ?>
    <span class="text-muted">—</span>
    <?php endif; ?>
  </td>
  <td class="text-muted" style="font-size:.78rem">
    <?php if($r['passport_series']||$r['passport_number']): ?>
    <div><?= h(visitor_document_label($r)) ?>:</div>
    <div class="fw-semibold" style="font-family:monospace"><?= h(visitor_document_number($r)) ?></div>
    <?php if($r['birth_date']??''): ?><div>д.р. <?= date('d.m.Y',strtotime($r['birth_date'])) ?></div><?php endif; ?>
    <?php if($r['passport_issue_date']??''): ?><div>выдан <?= format_date($r['passport_issue_date']) ?></div><?php endif; ?>
    <?php if($r['document_expiry_date']??''): ?><div>до <?= format_date($r['document_expiry_date']) ?></div><?php endif; ?>
    <?php else: ?>—<?php endif; ?>
  </td>
  <td class="text-muted" style="font-size:.78rem">
    <?php if($r['organization_name']??''): ?><div><?= h($r['organization_name']) ?></div><?php endif; ?>
    <?php if($r['phone']??''): ?><div><i class="bi bi-telephone me-1"></i><?= h($r['phone']) ?></div><?php endif; ?>
    <?php if(!($r['organization_name']??'') && !($r['phone']??'')): ?>—<?php endif; ?>
  </td>
  <td class="text-muted" style="font-size:.75rem">
    <?php if($r['pass_number']??''): ?><div class="fw-semibold" style="font-family:monospace;color:var(--c-navy)"><?= h($r['pass_number']) ?></div><?php endif; ?>
    <div><?= h($r['cp_name']) ?></div>
  </td>
  <td class="small text-muted"><?= h($r['guard_name']??'—') ?></td>
</tr>
<?php endforeach; ?>
<?php if(empty($items)): ?>
<tr><td colspan="8">
  <div class="empty-state py-4">
    <i class="bi bi-journal-x"></i>
    <p>Записей за выбранный период нет</p>
  </div>
</td></tr>
<?php endif; ?>
</tbody></table></div></div></div>
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3">
  <span class="text-muted small">Показано <?= count($items) ?> из <?= $total ?> | <?= date('d.m.Y H:i') ?></span>
  <?= pagination($total,$page,$perPage,'/journals/visits') ?>
</div>
<?php include __DIR__.'/../layout/footer.php'; ?>
