<?php include __DIR__.'/../layout/header.php'; ?>

<div class="d-flex align-items-center justify-content-between mb-3">
  <div>
    <h4 class="mb-0 fw-bold"><i class="bi bi-door-open me-2" style="color:var(--c-info)"></i>Пост охраны КПП</h4>
    <div class="text-muted" style="font-size:.78rem;margin-top:.15rem"><?= date('d.m.Y, H:i') ?> &nbsp;·&nbsp; Сегодня: <?= format_date(date('Y-m-d')) ?></div>
  </div>
</div>

<!-- Вкладки: Активные / Архив -->
<div class="d-flex align-items-center gap-2 mb-3 flex-wrap">
  <a href="/kpp?mode=active" class="btn <?= ($mode??'active')==='active' ? 'btn-primary' : 'btn-outline-secondary' ?> btn-sm fw-bold">
    <i class="bi bi-door-open me-1"></i>Активные пропуска
  </a>
  <a href="/kpp?mode=history" class="btn <?= ($mode??'active')==='history' ? 'btn-secondary' : 'btn-outline-secondary' ?> btn-sm fw-bold">
    <i class="bi bi-clock-history me-1"></i>Архив (истёкшие)
  </a>
</div>

<!-- Поиск и фильтры -->
<div class="card mb-3" style="border-color:var(--c-navy)!important">
  <div class="card-body py-2">
    <form method="get" id="kpp-filters">
      <input type="hidden" name="mode" value="<?= h($mode??'active') ?>">
      <div class="row g-2 align-items-center">
        <div class="col">
          <div class="input-group">
            <span class="input-group-text" style="background:var(--c-navy);color:#fff;border-color:var(--c-navy)">
              <i class="bi bi-search" style="font-size:1.1rem"></i>
            </span>
            <input type="text" name="q" class="form-control" aria-label="Поиск пропуска" style="font-size:1rem;padding:.55rem .9rem"
                   placeholder="ФИО, номер паспорта, гос. номер авто, цель…"
                   value="<?= h($q) ?>" autofocus>
            <?php if(!empty($checkpoints)): ?>
            <select name="cp" class="form-select" aria-label="КПП" style="max-width:200px">
              <option value="">Все КПП</option>
              <?php foreach($checkpoints as $cp): ?>
              <option value="<?= $cp['id'] ?>" <?= $cpFilter===(int)$cp['id']?'selected':'' ?>>
                <?= h($cp['branch_name'].' / '.$cp['name']) ?>
              </option>
              <?php endforeach; ?>
            </select>
            <?php endif; ?>
            <button class="btn btn-primary px-3 fw-bold">Найти</button>
            <?php if($q!==''): ?>
            <a href="/kpp?mode=<?= h($mode??'active') ?>" class="btn btn-outline-secondary" aria-label="Сбросить поиск и фильтры">✕</a>
            <?php endif; ?>
          </div>
        </div>
        <?php if(($mode??'active')==='history'): ?>
        <div class="col-auto d-flex gap-1 align-items-center flex-wrap">
          <span class="text-muted small">Период:</span>
          <input type="date" name="hist_from" class="form-control form-control-sm" aria-label="Архив с даты" style="width:140px" value="<?= h($histFrom) ?>">
          <span class="text-muted">—</span>
          <input type="date" name="hist_to" class="form-control form-control-sm" aria-label="Архив по дату" style="width:140px" value="<?= h($histTo) ?>">
        </div>
        <?php endif; ?>
      </div>
    </form>
  </div>
</div>

<?php
// helper: тип доступа
function access_badge(string $t): string {
    return match($t) {
        'pedestrian' => '<span class="badge" style="background:#2563eb"><i class="bi bi-person-walking me-1"></i>Пеший</span>',
        'vehicle'    => '<span class="badge" style="background:#b45309"><i class="bi bi-truck me-1"></i>Транспорт</span>',
        'combined'   => '<span class="badge" style="background:#7c3aed"><i class="bi bi-intersect me-1"></i>Комбо</span>',
        default      => '',
    };
}
// Дней до конца действия
function days_left(string $dateTo): string {
    $diff = (int)(new DateTimeImmutable('today'))->diff(new DateTimeImmutable($dateTo))->format('%r%a');
    if($diff < 0)  return '<span class="badge bg-danger">просрочен</span>';
    if($diff === 0) return '<span class="badge bg-warning text-dark">последний день</span>';
    return '<span class="badge bg-success">ещё '.((int)$diff+1).' дн.</span>';
}
?>

<div class="d-flex align-items-center gap-2 flex-wrap mb-3 no-print">
  <button type="button" class="btn btn-outline-secondary btn-sm" id="kpp-refresh">Обновить список</button>
  <span id="kpp-refresh-status" class="small text-muted" role="status" aria-live="polite">Автообновление каждые 30 секунд</span>
  <time id="kpp-last-updated" class="small text-muted" datetime="<?= date('c') ?>">Проверено <?= date('H:i:s') ?></time>
</div>
<div class="mb-3"><?= per_page_selector('kpp','/kpp') ?></div>
<div id="kpp-results">
<?php if($q!=='' && empty($passes)): ?>
<div class="card">
  <div class="empty-state">
    <i class="bi bi-search"></i>
    <p>Ничего не найдено по запросу «<?= h($q) ?>»</p>
    <a href="/kpp" class="btn btn-outline-secondary">Показать все пропуска</a>
  </div>
</div>
<?php elseif(empty($passes)): ?>
<div class="card">
  <div class="empty-state">
    <i class="bi bi-<?= ($mode??'active')==='history' ? 'archive' : 'door-closed' ?>"></i>
    <p><?= ($mode??'active')==='history' ? 'Нет истёкших пропусков за выбранный период' : 'Нет активных пропусков на сегодня' ?></p>
    <div class="text-muted small mt-1"><?= ($mode??'active')==='active' ? 'Пропуска появятся здесь, когда заявки будут согласованы' : '' ?></div>
  </div>
</div>
<?php else: ?>

<!-- счётчик -->
<div class="d-flex align-items-center gap-3 mb-3 flex-wrap">
  <span class="fw-semibold" style="color:var(--c-navy)"><?= (int)$total ?> <?= ($mode??'active')==='history' ? 'пропусков в архиве' : 'активных пропусков' ?></span>
  <span class="text-muted small">на <?= date('d.m.Y') ?>, <?= date('H:i') ?></span>
</div>

<div class="row g-3">
<?php foreach($passes as $tableIndex=>$p):
  $isHistory   = ($mode ?? 'active') === 'history';
  $borderColor = $isHistory
    ? match($p['status']) { 'revoked' => 'var(--c-danger)', default => '#9ca3af' }
    : 'var(--c-success)';
  $at = $p['pr_access_type'] ?? $p['access_type'] ?? 'pedestrian';
?>
<div class="col-md-6 col-xl-4" data-record-number="<?= $offset+$tableIndex+1 ?>">
<div class="text-muted small mb-1">№ <?= $offset+$tableIndex+1 ?></div>
  <div class="card h-100" style="border-left:5px solid <?= $borderColor ?>;border-radius:10px">
    <div class="card-body p-3">

      <!-- ── ШАПКА ПРОПУСКА ── -->
      <div class="d-flex justify-content-between align-items-start mb-2">
        <div>
          <div class="fw-bold" style="font-size:1.05rem;color:var(--c-navy);font-family:monospace;letter-spacing:.03em">
            <?= h($p['pass_number']) ?>
          </div>
          <div class="d-flex flex-wrap gap-1 mt-1">
            <?= access_badge($at) ?>
            <?= pass_type_label($p['pass_type'])==='Разовый'
                ? '<span class="badge bg-secondary">Разовый</span>'
                : '<span class="badge bg-info">Многоразовый</span>' ?>
            <?= days_left($p['date_to']) ?>
          </div>
        </div>
        <?= status_label($p['status']) ?>
      </div>

      <!-- ── КПП И ФИЛИАЛ ── -->
      <div class="mb-2 pb-2" style="border-bottom:1px solid var(--c-border)">
        <div style="font-size:.78rem">
          <i class="bi bi-door-open me-1 text-muted"></i>
          <span class="fw-semibold"><?= h($p['cp_name'] ?? '—') ?></span>
          <?php if($p['branch_name'] ?? ''): ?>
          <span class="text-muted"> / <?= h($p['branch_name']) ?></span>
          <?php endif; ?>
        </div>
        <!-- Период и время -->
        <div class="text-muted" style="font-size:.75rem;margin-top:.2rem">
          <i class="bi bi-calendar3 me-1"></i>
          <strong><?= format_date($p['date_from']) ?></strong> — <strong><?= format_date($p['date_to']) ?></strong>
          <?php if(!empty($p['time_from'])||!empty($p['time_to'])): ?>
          &nbsp;<i class="bi bi-clock me-1" aria-hidden="true"></i>
          <?php if(!empty($p['time_from'])): ?>с <?= h(substr($p['time_from'],0,5)) ?><?php endif; ?>
          <?php if(!empty($p['time_to'])): ?> до <?= h(substr($p['time_to'],0,5)) ?><?php endif; ?>
          <?php endif; ?>
        </div>
      </div>

      <!-- ── ЦЕЛЬ И ПРИНИМАЮЩИЙ ── -->
      <?php if($p['purpose'] || $p['host_employee_name']): ?>
      <div class="mb-2 pb-2" style="border-bottom:1px solid var(--c-border)">
        <?php if($p['purpose']??''): ?>
        <div style="font-size:.8rem">
          <span class="text-muted">Цель:</span>
          <span class="fw-semibold ms-1"><?= h($p['purpose']) ?></span>
        </div>
        <?php endif; ?>
        <?php if($p['host_employee_name']??''): ?>
        <div style="font-size:.8rem;margin-top:.2rem">
          <i class="bi bi-person-check me-1 text-success"></i>
          <span class="text-muted">К кому:</span>
          <span class="fw-semibold ms-1"><?= h($p['host_employee_name']) ?></span>
          <?php if($p['host_employee_position']??''): ?>
          <span class="text-muted ms-1">(<?= h($p['host_employee_position']) ?><?= ($p['host_employee_department']??'')?' · '.h($p['host_employee_department']):'' ?>)</span>
          <?php endif; ?>
          <?php if($p['host_employee_phone']??''): ?>
          <a href="tel:<?= h($p['host_employee_phone']) ?>" class="ms-1 text-muted" style="font-size:.75rem">
            <i class="bi bi-telephone me-1"></i><?= h($p['host_employee_phone']) ?>
          </a>
          <?php endif; ?>
        </div>
        <?php endif; ?>
        <?php
        $dest = '';
        if($p['building_name']??'') $dest .= $p['building_name'];
        if($p['room_name']??'')     $dest .= ($dest?' / ':'').$p['room_name'];
        if(!$dest && ($p['destination_info']??'')) $dest = $p['destination_info'];
        if($dest): ?>
        <div class="text-muted" style="font-size:.75rem;margin-top:.2rem">
          <i class="bi bi-geo-alt me-1"></i><?= h($dest) ?>
        </div>
        <?php endif; ?>
      </div>
      <?php endif; ?>

      <!-- ── ПОСЕТИТЕЛИ ── -->
      <?php foreach($p['visitors'] as $v): ?>
      <div class="mb-2 p-2 rounded" style="background:#f0f4ff;border-left:3px solid var(--c-navy)">
        <div class="d-flex gap-2 align-items-start">
          <i class="bi bi-person-fill" style="color:var(--c-navy);font-size:1.3rem;margin-top:.1rem;flex-shrink:0"></i>
          <div class="w-100">
            <div class="fw-bold" style="font-size:.95rem"><?= h(trim($v['last_name'].' '.$v['first_name'].' '.($v['middle_name']??''))) ?></div>
            <div class="text-muted" style="font-size:.72rem"><?= visitor_type_label($v['visitor_type']??'other') ?>
              <?php if($v['position']??''): ?> · <?= h($v['position']) ?><?php endif; ?>
            </div>
            <!-- Документ -->
            <div class="mt-1" style="font-size:.78rem">
              <span class="text-muted"><?= h(visitor_document_label($v)) ?>:</span>
              <strong class="ms-1" style="font-family:monospace;font-size:.88rem">
                <?= h(visitor_document_number($v)) ?>
              </strong>
              <?php if($v['birth_date']??''): ?>
              <span class="text-muted ms-2">д.р. <?= date('d.m.Y',strtotime($v['birth_date'])) ?></span>
              <?php endif; ?>
            </div>
            <?php if($v['passport_issued_by']??''): ?>
            <div class="text-muted" style="font-size:.7rem;line-height:1.2"><?= h($v['passport_issued_by']) ?>
              <?php if($v['passport_issue_date']??''): ?>от <?= date('d.m.Y',strtotime($v['passport_issue_date'])) ?><?php endif; ?>
            </div>
            <?php endif; ?>
            <!-- Организация -->
            <?php if($v['organization_name']??''): ?>
            <div style="font-size:.75rem;margin-top:.2rem">
              <i class="bi bi-building me-1 text-muted"></i><?= h($v['organization_name']) ?>
              <?php if($v['organization_inn']??''): ?><span class="text-muted">(ИНН: <?= h($v['organization_inn']) ?>)</span><?php endif; ?>
            </div>
            <?php endif; ?>
            <!-- Телефон -->
            <?php if($v['phone']??''): ?>
            <div style="font-size:.75rem;margin-top:.1rem">
              <a href="tel:<?= h($v['phone']) ?>" class="text-muted"><i class="bi bi-telephone me-1"></i><?= h($v['phone']) ?></a>
            </div>
            <?php endif; ?>
          </div>
        </div>
      </div>
      <?php endforeach; ?>

      <!-- ── ТРАНСПОРТ ── -->
      <?php foreach($p['vehicles'] as $v): ?>
      <div class="mb-2 p-2 rounded" style="background:#fff8e6;border-left:3px solid #d97706">
        <div class="d-flex gap-2 align-items-start">
          <i class="bi bi-truck-front-fill" style="color:#d97706;font-size:1.3rem;flex-shrink:0;margin-top:.1rem"></i>
          <div class="w-100">
            <div class="fw-bold" style="font-size:1.25rem;font-family:monospace;color:var(--c-navy);letter-spacing:.08em">
              <?= h($v['plate_number']) ?>
            </div>
            <div class="text-muted" style="font-size:.78rem">
              <?= h($v['vehicle_type']) ?>
              <?php if($v['brand']||$v['model']): ?> · <?= h(trim($v['brand'].' '.$v['model'])) ?><?php endif; ?>
              <?php if($v['color']??''): ?> · <?= h($v['color']) ?><?php endif; ?>
            </div>
            <?php if($v['trailer_number']??''): ?>
            <div class="text-muted" style="font-size:.75rem"><i class="bi bi-truck me-1"></i>Прицеп: <strong><?= h($v['trailer_number']) ?></strong></div>
            <?php endif; ?>
            <?php if($v['cargo_description']??''): ?>
            <div class="text-muted" style="font-size:.75rem"><i class="bi bi-box me-1"></i>Груз: <?= h($v['cargo_description']) ?></div>
            <?php endif; ?>
            <?php if($v['organization_name']??''): ?>
            <div class="text-muted" style="font-size:.75rem"><i class="bi bi-building me-1"></i><?= h($v['organization_name']) ?></div>
            <?php endif; ?>
          </div>
        </div>
      </div>
      <?php endforeach; ?>

      <!-- ── ПОСЛЕДНИЕ СОБЫТИЯ ── -->
      <?php if(!empty($p['last_events'])): ?>
      <div class="d-flex flex-wrap gap-1 mt-1 mb-2">
        <?php foreach($p['last_events'] as $ev): ?>
        <?php
        $evColor = match($ev['event_type']) {
            'visitor_entry','vehicle_entry' => 'success',
            'visitor_exit','vehicle_exit'   => 'danger',
            default                         => 'secondary',
        };
        ?>
        <span class="badge bg-<?= $evColor ?>">
          <?= event_type_label($ev['event_type']) ?> <?= date('H:i',strtotime($ev['event_time'])) ?>
        </span>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>

      <!-- ── КНОПКА ── -->
      <?php if($isHistory): ?>
      <a href="/kpp/view?id=<?= $p['id'] ?>" class="btn btn-outline-secondary w-100 mt-1" style="font-weight:600">
        <i class="bi bi-eye me-1"></i>Просмотр пропуска
      </a>
      <?php else: ?>
      <a href="/kpp/view?id=<?= $p['id'] ?>" class="btn btn-primary w-100 mt-1" style="font-weight:700">
        <i class="bi bi-box-arrow-in-right me-1"></i>Открыть — зафиксировать проход
      </a>
      <?php endif; ?>

    </div>
  </div>
</div>
<?php endforeach; ?>
</div>

<?php endif; ?>
<?= pagination($total,$page,$perPage,'/kpp') ?>
</div><!-- /kpp-results -->
<?php $extraJs=($extraJs??'').'<script src="/assets/js/kpp-refresh.js" defer></script>'; ?>
<?php include __DIR__.'/../layout/footer.php'; ?>
