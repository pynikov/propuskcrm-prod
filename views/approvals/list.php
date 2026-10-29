<?php include __DIR__.'/../layout/header.php'; ?>
<?php
$pending = $pendingTotal;
$s=flash('success'); $e=flash('error');
?>
<?php if($s): ?><div class="alert alert-success alert-auto-hide alert-dismissible mb-3"><button class="btn-close" data-bs-dismiss="alert"></button><?= h($s) ?></div><?php endif; ?>
<?php if($e): ?><div class="alert alert-danger  alert-auto-hide alert-dismissible mb-3"><button class="btn-close" data-bs-dismiss="alert"></button><?= h($e) ?></div><?php endif; ?>

<div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
  <div>
    <h4 class="mb-0 fw-bold"><i class="bi bi-clipboard-check me-2" style="color:var(--c-warning)"></i>Согласование заявок</h4>
    <div class="text-muted" style="font-size:.78rem;margin-top:.15rem">
      <?php if($pending > 0): ?>
        <span style="color:var(--c-warning);font-weight:600"><?= (int)$pending ?> ожидают решения в компании</span>
      <?php else: ?> Все заявки обработаны <?php endif; ?>
    </div>
  </div>
</div>

<div class="filter-card">
  <form method="get" class="row g-2 align-items-end">
    <div class="col-md-5">
      <div class="input-group">
        <span class="input-group-text"><i class="bi bi-search"></i></span>
        <input type="text" name="q" class="form-control" placeholder="Поиск по номеру или инициатору…" value="<?= h($_GET['q']??'') ?>">
      </div>
    </div>
    <div class="col-md-3">
      <select name="status" class="form-select">
        <option value="pending" <?= ($_GET['status']??'pending')==='pending'?'selected':'' ?>>На согласовании</option>
        <option value="" <?= ($_GET['status']??'pending')===''?'selected':'' ?>>Все статусы</option>
        <option value="approved" <?= ($_GET['status']??'')==='approved'?'selected':'' ?>>Согласованные</option>
        <option value="rejected" <?= ($_GET['status']??'')==='rejected'?'selected':'' ?>>Отклонённые</option>
        <option value="revision" <?= ($_GET['status']??'')==='revision'?'selected':'' ?>>На доработке</option>
      </select>
    </div>
    <div class="col-auto">
      <button class="btn btn-primary" type="submit"><i class="bi bi-funnel me-1"></i>Применить</button>
    </div>
    <div class="col-auto ms-auto"><?= per_page_selector('approvals','/approvals') ?></div>
  </form>
</div>

<div class="card">
  <div class="table-responsive">
    <table class="table table-hover mb-0">
      <thead>
        <tr><th scope="col" class="table-row-number">№</th><th>Заявка</th><th>Инициатор</th><th>Цель / Период</th><th>Статус</th><th>Поступила</th><th style="width:130px"></th></tr>
      </thead>
      <tbody>
      <?php foreach($requests as $tableIndex=>$r): ?>
      <tr style="cursor:pointer" onclick="location='/approvals/view?id=<?= $r['id'] ?>'">
<td class="table-row-number"><?= (int)$offset + $tableIndex + 1 ?></td>
        <td>
          <div class="fw-semibold" style="color:var(--c-navy)"><?= h($r['request_number'] ?: '#'.$r['id']) ?></div>
          <div class="text-muted" style="font-size:.75rem"><?= pass_type_label($r['pass_type']) ?> &nbsp;·&nbsp; <?= h($r['branch_name']) ?></div>
        </td>
        <td class="text-muted small"><?= h($r['initiator_name']) ?></td>
        <td class="text-muted small">
          <div><?= h($r['purpose']??'—') ?></div>
          <div><?= format_date($r['date_from']) ?> — <?= format_date($r['date_to']) ?></div>
        </td>
        <td><?= status_label($r['status']) ?></td>
        <td class="text-muted small"><?= format_datetime($r['submitted_at']) ?></td>
        <td class="actions" onclick="event.stopPropagation()">
          <a href="/approvals/view?id=<?= $r['id'] ?>"
             class="btn btn-sm <?= $r['status']==='pending' ? 'btn-warning' : 'btn-outline-secondary' ?>">
            <i class="bi bi-<?= $r['status']==='pending' ? 'check-circle' : 'eye' ?> me-1"></i>
            <?= $r['status']==='pending' ? 'Рассмотреть' : 'Просмотр' ?>
          </a>
        </td>
      </tr>
      <?php endforeach; ?>
      <?php if(empty($requests)): ?>
      <tr><td colspan="7">
        <div class="empty-state">
          <i class="bi bi-check-circle"></i>
          <p>Заявок для рассмотрения нет</p>
        </div>
      </td></tr>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3">
  <?= pagination($total,$page,$perPage,'/approvals') ?>
</div>

<?php include __DIR__.'/../layout/footer.php'; ?>
