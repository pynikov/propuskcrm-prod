<?php include __DIR__.'/../layout/header.php'; ?>
<div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
  <h4 class="mb-0 fw-bold"><i class="bi bi-shield-lock me-2 text-primary"></i>Роли и права</h4>
  <?= per_page_selector('aroles','/admin/roles') ?>
</div>
<?php $s=flash('success'); if($s): ?><div class="alert alert-success py-2"><?= h($s) ?></div><?php endif; ?>
<div class="card">
  <div class="card-body p-0 table-responsive">
    <table class="table table-hover mb-0">
      <thead class="table-light"><tr><th scope="col" class="table-row-number">№</th><th>Роль</th><th>Разрешённые действия</th></tr></thead>
      <tbody>
        <?php foreach($items as $tableIndex=>$row): ?>
        <tr>
<td class="table-row-number"><?= (int)$offset + $tableIndex + 1 ?></td>
          <td><div class="fw-semibold"><?= h($row['name']) ?></div><code><?= h($row['code']) ?></code></td>
          <td>
            <?php foreach(array_filter(explode('||',$row['permission_names']??'')) as $permission): ?>
              <span class="badge bg-light text-dark border me-1 mb-1"><?= h($permission) ?></span>
            <?php endforeach; ?>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php if(!$items): ?><tr><td colspan="3" class="text-center text-muted py-4">Нет ролей</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?= pagination($total,$page,$perPage,'/admin/roles') ?>
<div class="alert alert-info mt-3"><i class="bi bi-info-circle me-2"></i>Права системных ролей показаны для контроля. Доступ охраны к конкретным КПП задаётся отдельно в карточке пользователя.</div>
<?php include __DIR__.'/../layout/footer.php'; ?>
