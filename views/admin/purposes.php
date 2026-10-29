<?php include __DIR__.'/../layout/header.php'; ?>
<div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
  <h4 class="mb-0 fw-bold"><i class="bi bi-card-list me-2" style="color:var(--c-navy)"></i>Цели посещения</h4>
  <div class="d-flex align-items-center flex-wrap gap-2">
    <?= per_page_selector('apurposes','/admin/purposes') ?>
    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#editModal" onclick="openModal()">
      <i class="bi bi-plus-lg me-1"></i>Добавить
    </button>
  </div>
</div>
<?php $s=flash('success'); if($s): ?><div class="alert alert-success py-2"><?= h($s) ?></div><?php endif; ?>
<?php $e=flash('error'); if($e): ?><div class="alert alert-danger py-2"><?= h($e) ?></div><?php endif; ?>
<div class="card">
  <div class="card-body p-0 table-responsive">
    <table class="table table-hover mb-0">
      <thead class="table-light"><tr><th scope="col" class="table-row-number">№</th><th>Название</th><th style="width:60px"></th></tr></thead>
      <tbody>
        <?php foreach($items as $tableIndex=>$row): ?>
        <tr>
<td class="table-row-number"><?= (int)$offset + $tableIndex + 1 ?></td>
          <td><?= h($row['name']) ?></td>
          <td>
            <button class="btn btn-sm btn-outline-primary py-0"
                    data-bs-toggle="modal" data-bs-target="#editModal"
                    onclick="openModal(<?= (int)$row['id'] ?>,<?= js_arg($row['name']) ?>)">
              <i class="bi bi-pencil"></i>
            </button>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php if(!$items): ?><tr><td colspan="3" class="text-center text-muted py-4">Нет целей посещения</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="modal fade" id="editModal" tabindex="-1">
  <div class="modal-dialog"><div class="modal-content">
    <form method="post" action="/admin/purposes/save"><?= csrf_field() ?>
      <input type="hidden" name="id" id="fId">
      <div class="modal-header"><h5 class="modal-title" id="modalTitle">Цель посещения</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
      <div class="modal-body">
        <div class="mb-0"><label class="form-label fw-semibold">Название *</label><input type="text" name="name" id="fName" class="form-control" required maxlength="255" placeholder="например: Деловая встреча"></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Отмена</button>
        <button type="submit" class="btn btn-primary">Сохранить</button>
      </div>
    </form>
  </div></div>
</div>

<div class='d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3'>
  <?= pagination($total,$page,$perPage,'/admin/purposes') ?>
</div>

<?php include __DIR__.'/../layout/footer.php'; ?>
<script>
function openModal(id='',name=''){
  document.getElementById('fId').value=id;
  document.getElementById('fName').value=name;
  document.getElementById('modalTitle').textContent=id?'Редактировать':'Новая цель посещения';
}
</script>
