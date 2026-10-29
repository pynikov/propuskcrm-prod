<?php include __DIR__.'/../layout/header.php'; ?>
<?php $s=flash('success'); $e=flash('error'); ?>
<?php if($s): ?><div class="alert alert-success alert-auto-hide alert-dismissible mb-3"><button class="btn-close" data-bs-dismiss="alert"></button><?= h($s) ?></div><?php endif; ?>
<?php if($e): ?><div class="alert alert-danger  alert-auto-hide alert-dismissible mb-3"><button class="btn-close" data-bs-dismiss="alert"></button><?= h($e) ?></div><?php endif; ?>

<div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
  <div>
    <h4 class="mb-0 fw-bold"><i class="bi bi-card-checklist me-2" style="color:var(--c-success)"></i>Пропуска</h4>
    <div class="text-muted" style="font-size:.78rem;margin-top:.15rem">Всего: <?= (int)$total ?></div>
  </div>
</div>

<div class="filter-card">
  <form method="get" class="row g-2 align-items-end">
    <div class="col-md-4">
      <div class="input-group">
        <span class="input-group-text"><i class="bi bi-search"></i></span>
        <input type="text" name="q" class="form-control" placeholder="Номер пропуска…" value="<?= h($_GET['q']??'') ?>">
      </div>
    </div>
    <div class="col-md-3">
      <select name="status" class="form-select">
        <option value="">Все статусы</option>
        <option value="active"  <?= ($_GET['status']??'')==='active' ?'selected':'' ?>>Активные</option>
        <option value="expired" <?= ($_GET['status']??'')==='expired'?'selected':'' ?>>Истёкшие</option>
        <option value="revoked" <?= ($_GET['status']??'')==='revoked'?'selected':'' ?>>Аннулированные</option>
        <option value="used" <?= ($_GET['status']??'')==='used'?'selected':'' ?>>Использованные</option>
      </select>
    </div>
    <div class="col-auto d-flex gap-2">
      <button class="btn btn-primary" type="submit"><i class="bi bi-funnel me-1"></i>Применить</button>
      <a href="/passes" class="btn btn-outline-secondary">Сбросить</a>
    </div>
    <div class="col-auto ms-auto"><?= per_page_selector('passes','/passes') ?></div>
  </form>
</div>

<div class="card">
  <div class="table-responsive">
    <table class="table table-hover mb-0">
      <thead>
        <tr><th scope="col" class="table-row-number">№</th><th>Номер пропуска</th><th>Кратность / Тип</th><th>Период действия</th><th>КПП</th><th>Статус</th><th style="width:60px"></th></tr>
      </thead>
      <tbody>
      <?php foreach($passes as $tableIndex=>$p): ?>
      <tr style="cursor:pointer" onclick="location='/passes/view?id=<?= $p['id'] ?>'">
<td class="table-row-number"><?= (int)$offset + $tableIndex + 1 ?></td>
        <td>
          <div class="fw-semibold" style="color:var(--c-navy)"><?= h($p['pass_number']) ?></div>
          <div class="text-muted" style="font-size:.75rem"><?= h($p['branch_name']) ?></div>
        </td>
        <td class="text-muted small">
          <?= pass_type_label($p['pass_type']) ?><br>
          <?= access_type_label($p['access_type']) ?>
        </td>
        <td class="text-muted small">
          <?= format_date($p['date_from']) ?> — <?= format_date($p['date_to']) ?>
          <?php if($p['time_from']): ?><br><?= substr($p['time_from'],0,5).' – '.substr($p['time_to']??'',0,5) ?><?php endif; ?>
        </td>
        <td class="text-muted small"><?= h($p['cp_name']??'—') ?></td>
        <td><?= status_label($p['status']) ?></td>
        <td class="actions" onclick="event.stopPropagation()">
          <a href="/passes/view?id=<?= $p['id'] ?>" class="btn btn-outline-primary btn-sm" title="Открыть"><i class="bi bi-eye"></i></a>
        </td>
      </tr>
      <?php endforeach; ?>
      <?php if(empty($passes)): ?>
      <tr><td colspan="7">
        <div class="empty-state">
          <i class="bi bi-card-checklist"></i>
          <p>Пропусков не найдено</p>
        </div>
      </td></tr>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3">
  <?= pagination($total,$page,$perPage,'/passes') ?>
</div>

<?php include __DIR__.'/../layout/footer.php'; ?>
