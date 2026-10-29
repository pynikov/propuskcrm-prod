<?php include __DIR__.'/../layout/header.php'; ?>
<?php $qs=http_build_query(['date_from'=>$df,'date_to'=>$dt]); ?>
<div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
  <h4 class="mb-0 fw-bold"><i class="bi bi-truck me-2 text-info"></i><?= h($pageTitle) ?> <span class="badge bg-secondary"><?= (int)$total ?></span></h4>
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
  <div class="col-auto"><button class="btn btn-primary btn-sm"><i class="bi bi-funnel me-1"></i>Применить</button></div>
    <div class="col-auto ms-auto"><?= per_page_selector('jtransport','/journals/transport') ?></div>
</form></div></div>

<div class="card"><div class="card-body p-0"><div class="table-responsive">
<table class="table table-sm table-hover mb-0">
<thead>
  <tr>
    <th scope="col" class="table-row-number">№</th><th style="width:110px">Время</th>
    <th>Событие</th>
    <th>Гос. номер</th>
    <th>ТС / Марка / Цвет</th>
    <th>Прицеп / Груз</th>
    <th>КПП</th>
    <th>Охрана</th>
  </tr>
</thead>
<tbody>
<?php foreach($items as $tableIndex=>$r): ?>
<?php
$evBg = match($r['event_type']) {
    'vehicle_entry' => '#f0fdf4',
    'vehicle_exit'  => '#fff5f5',
    default         => '',
};
?>
<tr <?= $evBg?"style='background:$evBg'" : '' ?>>
<td class="table-row-number"><?= (int)$offset + $tableIndex + 1 ?></td>
  <td>
    <div class="fw-semibold" style="font-size:.8rem"><?= date('d.m.Y',strtotime($r['event_time'])) ?></div>
    <div class="text-muted" style="font-size:.78rem"><?= date('H:i:s',strtotime($r['event_time'])) ?></div>
  </td>
  <td><?= event_type_label($r['event_type']) ?></td>
  <td class="fw-bold" style="font-family:monospace;font-size:1rem;color:var(--c-navy)"><?= h($r['plate_number']) ?></td>
  <td>
    <div style="font-size:.82rem"><?= h($r['vehicle_type']) ?></div>
    <?php if($r['brand']??''): ?><div class="text-muted" style="font-size:.75rem"><?= h(trim($r['brand'].' '.($r['model']??''))) ?></div><?php endif; ?>
    <?php if($r['color']??''): ?><div class="text-muted" style="font-size:.72rem"><?= h($r['color']) ?></div><?php endif; ?>
  </td>
  <td class="text-muted" style="font-size:.75rem">
    <?php if($r['trailer_number']??''): ?><div><i class="bi bi-truck me-1"></i><?= h($r['trailer_number']) ?></div><?php endif; ?>
    <?php if($r['cargo_description']??''): ?><div><i class="bi bi-box me-1"></i><?= h(mb_substr($r['cargo_description'],0,40)) ?></div><?php endif; ?>
    <?php if(!($r['trailer_number']??'') && !($r['cargo_description']??'')): ?>—<?php endif; ?>
  </td>
  <td class="small"><?= h($r['cp_name']) ?></td>
  <td class="small text-muted"><?= h($r['guard_name']) ?></td>
</tr>
<?php endforeach; ?>
<?php if(empty($items)): ?><tr><td colspan="8" class="text-center text-muted py-3">Записей нет</td></tr><?php endif; ?>
</tbody></table></div></div></div>
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3">
  <span class="text-muted small">Показано <?= count($items) ?> из <?= $total ?> | <?= date('d.m.Y H:i') ?></span>
  <?= pagination($total,$page,$perPage,'/journals/transport') ?>
</div>
<?php include __DIR__.'/../layout/footer.php'; ?>
