<?php include __DIR__ . '/../layout/header.php'; ?>
<?php
$sourceLabels = ['php' => 'PHP / сервер', 'javascript' => 'JavaScript / браузер'];
$dateFrom = $filters['date_from'];
$dateTo = $filters['date_to'];
?>

<div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
  <div>
    <h4 class="mb-0 fw-bold"><i class="bi bi-bug me-2 text-danger"></i>Журнал ошибок</h4>
    <div class="text-muted" style="font-size:.78rem;margin-top:.15rem">PHP, JavaScript, Promise, console.error и ошибки загрузки ресурсов</div>
  </div>
  <form method="post" action="/journals/errors/clear" class="no-print">
    <?= csrf_field() ?>
    <button class="btn btn-outline-danger btn-sm" type="submit" data-confirm="Очистить весь журнал ошибок, включая архивные файлы?">
      <i class="bi bi-trash3 me-1"></i>Очистить журнал
    </button>
  </form>
</div>

<?php if ($message = flash('success')): ?>
<div class="alert alert-success alert-auto-hide"><i class="bi bi-check-circle me-1"></i><?= h($message) ?></div>
<?php endif; ?>

<div class="row g-2 mb-3">
  <?php foreach ([
    ['Всего записей',$stats['total'],'bi-database','#66758b'],
    ['PHP / сервер',$stats['php'],'bi-filetype-php','#dc2626'],
    ['JavaScript',$stats['javascript'],'bi-braces','#d97706'],
    ['Сегодня',$stats['today'],'bi-calendar-day','#079b9d'],
  ] as [$label,$value,$icon,$color]): ?>
  <div class="col-6 col-lg-3">
    <div class="stat-card h-100">
      <div><div class="stat-value"><?= (int)$value ?></div><div class="stat-label"><?= h($label) ?></div></div>
      <div class="stat-icon" style="background:<?= h($color) ?>18;color:<?= h($color) ?>"><i class="bi <?= h($icon) ?>"></i></div>
    </div>
  </div>
  <?php endforeach; ?>
</div>

<div class="filter-card no-print">
  <form method="get" class="row g-2 align-items-end">
    <div class="col-auto">
      <label class="form-label">Период с</label>
      <input type="date" name="date_from" class="form-control form-control-sm" value="<?= h($dateFrom) ?>">
    </div>
    <div class="col-auto">
      <label class="form-label">по</label>
      <input type="date" name="date_to" class="form-control form-control-sm" value="<?= h($dateTo) ?>">
    </div>
    <div class="col-md-2">
      <label class="form-label">Источник</label>
      <select name="source" class="form-select form-select-sm">
        <option value="">Все</option>
        <?php foreach ($sourceLabels as $value => $label): ?>
        <option value="<?= h($value) ?>" <?= $filters['source']===$value?'selected':'' ?>><?= h($label) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-2">
      <label class="form-label">Тип</label>
      <select name="type" class="form-select form-select-sm">
        <option value="">Все типы</option>
        <?php foreach ($types as $type): ?>
        <option value="<?= h($type) ?>" <?= $filters['type']===$type?'selected':'' ?>><?= h($type) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-3">
      <label class="form-label">Поиск</label>
      <input type="search" name="q" class="form-control form-control-sm" value="<?= h($filters['q']) ?>" placeholder="Сообщение, файл, URL, пользователь, IP">
    </div>
    <div class="col-auto d-flex gap-2">
      <button class="btn btn-primary btn-sm"><i class="bi bi-funnel me-1"></i>Применить</button>
      <a href="/journals/errors" class="btn btn-outline-secondary btn-sm">Сбросить</a>
    </div>
    <div class="col-auto ms-auto"><?= per_page_selector('jerrors','/journals/errors') ?></div>
  </form>
</div>

<div class="card">
  <div class="table-responsive">
    <table class="table table-sm table-hover mb-0 align-middle">
      <thead><tr><th scope="col" class="table-row-number">№</th><th style="width:145px">Дата и время</th><th style="width:145px">Источник / тип</th><th>Ошибка</th><th style="width:190px">Пользователь / IP</th></tr></thead>
      <tbody>
      <?php foreach ($items as $tableIndex=>$r): ?>
      <tr>
<td class="table-row-number"><?= $offset+$tableIndex+1 ?></td>
        <td>
          <div class="fw-semibold"><?= h(date('d.m.Y', strtotime($r['created_at'] ?? 'now'))) ?></div>
          <div class="text-muted small"><?= h(date('H:i:s', strtotime($r['created_at'] ?? 'now'))) ?> · <code><?= h($r['id'] ?? '') ?></code></div>
        </td>
        <td>
          <span class="badge <?= ($r['source']??'')==='javascript'?'bg-warning text-dark':'bg-danger' ?>"><?= h($sourceLabels[$r['source'] ?? ''] ?? ($r['source'] ?? 'PHP')) ?></span>
          <div class="mt-1"><code><?= h($r['type'] ?? '') ?></code></div>
        </td>
        <td style="min-width:360px">
          <div class="fw-semibold text-break"><?= h($r['message'] ?? '') ?></div>
          <?php if (($r['file'] ?? '') !== ''): ?><div class="text-muted small text-break mt-1"><i class="bi bi-file-code me-1"></i><?= h($r['file']) ?><?= !empty($r['line']) ? ':' . (int)$r['line'] : '' ?><?= !empty($r['column']) ? ':' . (int)$r['column'] : '' ?></div><?php endif; ?>
          <?php if (($r['url'] ?? '') !== ''): ?><div class="text-muted small text-break"><i class="bi bi-link-45deg me-1"></i><?= h($r['url']) ?></div><?php endif; ?>
          <?php if (($r['details'] ?? '') !== ''): ?><details class="mt-1"><summary class="small text-muted">Стек и подробности</summary><pre class="small bg-light border rounded p-2 mt-1 mb-0 text-wrap" style="max-height:260px;overflow:auto"><?= h($r['details']) ?></pre></details><?php endif; ?>
        </td>
        <td>
          <div><?= h($r['user_email'] ?? 'guest') ?></div>
          <div class="text-muted small"><?= h($r['ip'] ?? '') ?></div>
        </td>
      </tr>
      <?php endforeach; ?>
      <?php if (!$items): ?>
      <tr><td colspan="5"><div class="empty-state"><i class="bi bi-shield-check"></i><p>Ошибок по выбранным условиям нет</p></div></td></tr>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
  <div class="card-footer d-flex justify-content-between align-items-center flex-wrap gap-2">
    <span class="text-muted small">Показано <?= count($items) ?> из <?= $total ?></span>
    <?= pagination($total,$page,$perPage,'/journals/errors') ?>
  </div>
</div>
<?php include __DIR__ . '/../layout/footer.php'; ?>
