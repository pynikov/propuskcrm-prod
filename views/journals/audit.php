<?php include __DIR__.'/../layout/header.php'; ?>
<?php
$qs = http_build_query(array_filter(['date_from'=>$df,'date_to'=>$dt,'q'=>$qu]));
$filtered = $items;

// Цвет бейджа по типу действия
function audit_badge(string $action): string {
    $map = [
        'login'        => ['Вход',              'success'],
        'logout'       => ['Выход',             'secondary'],
        'login_failed' => ['Неверный пароль',   'danger'],
        'request.create'  => ['Заявка создана',    'primary'],
        'request.submit'  => ['Отправлена',        'info'],
        'request.approve' => ['Согласована',        'success'],
        'request.reject'  => ['Отклонена',          'danger'],
        'request.revise'  => ['На доработку',       'warning'],
        'user.create'  => ['Польз. создан',     'primary'],
        'user.edit'    => ['Польз. изменён',    'secondary'],
        'user.toggle'  => ['Статус польз.',     'warning'],
        'pass.revoke'  => ['Пропуск отозван',   'danger'],
        'company.create' => ['Компания создана','primary'],
        'company.save'   => ['Компания изм.',   'secondary'],
    ];
    [$label, $color] = $map[$action] ?? [$action, 'secondary'];
    return "<span class='badge bg-{$color}'>" . h($label) . "</span>";
}
?>

<div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
  <div>
    <h4 class="mb-0 fw-bold"><i class="bi bi-shield-exclamation me-2" style="color:var(--c-info)"></i><?= h($pageTitle) ?></h4>
    <div class="text-muted" style="font-size:.78rem;margin-top:.15rem">Показано: <?= count($items) ?> из <?= (int)$total ?></div>
  </div>
  <?php if(Auth::can('journal.print')): ?>
  <div class="d-flex gap-2 no-print">
    <a href="?<?= h($qs) ?>&amp;export=csv" class="btn btn-success btn-sm"><i class="bi bi-filetype-csv me-1"></i>CSV</a>
    <button onclick="window.print()" class="btn btn-outline-dark btn-sm"><i class="bi bi-printer me-1"></i>Печать</button>
  </div>
  <?php endif; ?>
</div>

<div class="filter-card no-print">
  <form method="get" class="row g-2 align-items-end">
    <div class="col-auto">
      <label class="form-label small fw-semibold mb-1">Период с</label>
      <input type="date" name="date_from" class="form-control form-control-sm" value="<?= h($df) ?>">
    </div>
    <div class="col-auto">
      <label class="form-label small fw-semibold mb-1">по</label>
      <input type="date" name="date_to" class="form-control form-control-sm" value="<?= h($dt) ?>">
    </div>
    <div class="col-md-3">
      <label class="form-label small fw-semibold mb-1">Поиск</label>
      <input type="text" name="q" class="form-control form-control-sm" placeholder="Пользователь, действие, IP…" value="<?= h($qu) ?>">
    </div>
    <div class="col-auto d-flex gap-2">
      <button class="btn btn-primary btn-sm"><i class="bi bi-funnel me-1"></i>Применить</button>
      <a href="/journals/audit" class="btn btn-outline-secondary btn-sm">Сбросить</a>
    </div>
    <div class="col-auto"><?= per_page_selector('jaudit','/journals/audit') ?></div>
    <!-- Быстрые диапазоны -->
    <div class="col-auto ms-auto d-flex gap-1 flex-wrap">
      <?php
      $ranges = ['Сегодня'=>[date('Y-m-d'),date('Y-m-d')], '7 дней'=>[date('Y-m-d',strtotime('-7 days')),date('Y-m-d')], '30 дней'=>[date('Y-m-d',strtotime('-30 days')),date('Y-m-d')], 'Месяц'=>[date('Y-m-01'),date('Y-m-d')]];
      foreach($ranges as $label=>[$f,$t]): $active = $df===$f && $dt===$t; ?>
      <a href="?date_from=<?= $f ?>&date_to=<?= $t ?>" class="btn btn-sm <?= $active?'btn-primary':'btn-outline-secondary' ?>"><?= $label ?></a>
      <?php endforeach; ?>
    </div>
  </form>
</div>

<div class="card">
  <div class="table-responsive">
    <table class="table table-sm table-hover mb-0">
      <thead>
        <tr>
          <th scope="col" class="table-row-number">№</th><th style="width:140px">Дата и время</th>
          <?php if(Auth::isGlobalAdmin()): ?><th>Компания</th><?php endif; ?>
          <th>Пользователь</th>
          <th>Действие</th>
          <th>Объект</th>
          <th>IP-адрес</th>
        </tr>
      </thead>
      <tbody>
      <?php foreach($filtered as $tableIndex=>$r): ?>
      <tr>
<td class="table-row-number"><?= (int)$offset + $tableIndex + 1 ?></td>
        <td>
          <div class="fw-semibold" style="font-size:.8rem"><?= date('d.m.Y', strtotime($r['created_at'])) ?></div>
          <div class="text-muted" style="font-size:.78rem"><?= date('H:i:s', strtotime($r['created_at'])) ?></div>
        </td>
        <?php if(Auth::isGlobalAdmin()): ?>
        <td class="text-muted small"><?= h($r['company_name'] ?? '—') ?></td>
        <?php endif; ?>
        <td>
          <div style="font-size:.83rem"><?= h($r['full_name'] ?? '—') ?></div>
        </td>
        <td><?= audit_badge($r['action']) ?></td>
        <td class="text-muted" style="font-size:.78rem">
          <?php if($r['entity_type']??''): ?>
          <code style="background:#f1f5f9;padding:.1em .3em;border-radius:4px"><?= h($r['entity_type']) ?></code>
          <?php if($r['entity_id']??''): ?> #<?= h($r['entity_id']) ?><?php endif; ?>
          <?php else: ?>—<?php endif; ?>
        </td>
        <td class="text-muted" style="font-size:.78rem"><?= h($r['ip_address'] ?? '—') ?></td>
      </tr>
      <?php endforeach; ?>
      <?php if(empty($filtered)): ?>
      <tr><td colspan="<?= Auth::isGlobalAdmin()?7:6 ?>">
        <div class="empty-state">
          <i class="bi bi-shield-check"></i>
          <p>За выбранный период записей нет</p>
        </div>
      </td></tr>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
  <div class="card-footer d-flex justify-content-between align-items-center flex-wrap gap-2">
    <span class="text-muted small">Период: <?= date('d.m.Y',strtotime($df)) ?> — <?= date('d.m.Y',strtotime($dt)) ?> &nbsp;·&nbsp; Показано <?= count($filtered) ?> из <?= $total ?></span>
    <?= pagination($total,$page,$perPage,'/journals/audit') ?>
  </div>
</div>
<?php include __DIR__.'/../layout/footer.php'; ?>
