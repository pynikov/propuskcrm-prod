<?php include __DIR__.'/../layout/header.php'; ?>

<div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
  <div>
    <h4 class="mb-0 fw-bold"><i class="bi bi-file-earmark-text me-2" style="color:var(--c-navy)"></i>Заявки</h4>
    <div class="text-muted" style="font-size:.78rem;margin-top:.15rem">Всего: <?= $total ?></div>
  </div>
  <?php if(Auth::can('request.create')): ?>
  <a href="/requests/create" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Новая заявка</a>
  <?php endif; ?>
</div>

<?php if($s=flash('success')): ?><div class="alert alert-success alert-dismissible alert-auto-hide mb-3"><button type="button" class="btn-close" data-bs-dismiss="alert"></button><?= h($s) ?></div><?php endif; ?>
<?php if($e=flash('error')):   ?><div class="alert alert-danger  alert-dismissible alert-auto-hide mb-3"><button type="button" class="btn-close" data-bs-dismiss="alert"></button><?= h($e) ?></div><?php endif; ?>

<!-- Фильтры -->
<div class="filter-card">
  <form method="get" class="row g-2 align-items-end">
    <div class="col-md-5">
      <div class="input-group">
        <span class="input-group-text"><i class="bi bi-search"></i></span>
        <input type="text" name="q" class="form-control" placeholder="Номер, цель визита, принимающий…" value="<?= h($_GET['q']??'') ?>">
      </div>
    </div>
    <div class="col-md-3">
      <select name="status" class="form-select">
        <option value="">Все статусы</option>
        <?php foreach(['draft'=>'Черновик','pending'=>'На согласовании','revision'=>'На доработке','approved'=>'Согласована','rejected'=>'Отклонена','cancelled'=>'Отменена','archived'=>'Архивная'] as $k=>$v): ?>
        <option value="<?= $k ?>" <?= ($_GET['status']??'')===$k?'selected':'' ?>><?= $v ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-auto d-flex gap-2">
      <button class="btn btn-primary" type="submit"><i class="bi bi-funnel me-1"></i>Применить</button>
      <a href="/requests" class="btn btn-outline-secondary">Сбросить</a>
    </div>
    <div class="col-auto ms-auto"><?= per_page_selector('requests','/requests') ?></div>
  </form>
</div>

<div class="card">
  <div class="table-responsive">
    <table class="table table-hover mb-0">
      <thead>
        <tr>
          <th scope="col" class="table-row-number">№</th><th>Номер / Заявка</th>
          <th>Тип</th>
          <th>Принимающий</th>
          <th>Период</th>
          <th>Статус</th>
          <th style="width:80px"></th>
        </tr>
      </thead>
      <tbody>
        <?php foreach($requests as $tableIndex=>$r): ?>
        <tr style="cursor:pointer" onclick="location='/requests/view?id=<?= $r['id'] ?>'">
<td class="table-row-number"><?= (int)$offset + $tableIndex + 1 ?></td>
          <td>
            <div class="fw-semibold" style="color:var(--c-navy)"><?= h($r['request_number'] ?: '— черновик —') ?></div>
            <div class="text-muted" style="font-size:.75rem"><?= h($r['initiator_name']) ?> &nbsp;·&nbsp; <?= h($r['branch_name']) ?></div>
          </td>
          <td>
            <?= pass_type_label($r['pass_type']) ?><br>
            <span class="text-muted" style="font-size:.75rem"><?= access_type_label($r['access_type']) ?></span>
          </td>
          <td class="text-muted small"><?= h($r['host_employee_name']??'—') ?></td>
          <td class="text-muted small"><?= format_date($r['date_from']) ?> — <?= format_date($r['date_to']) ?></td>
          <td><?= status_label($r['status']) ?></td>
          <td class="actions" onclick="event.stopPropagation()">
            <a href="/requests/view?id=<?= $r['id'] ?>" class="btn btn-outline-primary btn-sm" title="Открыть"><i class="bi bi-eye"></i></a>
            <a href="/requests/copy?id=<?= $r['id'] ?>" class="btn btn-outline-secondary btn-sm" title="Копировать"><i class="bi bi-copy"></i></a>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php if(empty($requests)): ?>
        <tr><td colspan="7">
          <div class="empty-state">
            <i class="bi bi-inbox"></i>
            <p>Заявок не найдено</p>
            <?php if(Auth::can('request.create')): ?>
            <a href="/requests/create" class="btn btn-primary"><i class="bi bi-plus me-1"></i>Создать первую заявку</a>
            <?php endif; ?>
          </div>
        </td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <div class="card-footer d-flex justify-content-between align-items-center flex-wrap gap-2">
    <?= pagination($total,$page,$perPage,'/requests') ?>
  </div>

</div>

<?php include __DIR__.'/../layout/footer.php'; ?>
