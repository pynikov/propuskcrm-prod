<?php include __DIR__.'/../layout/header.php'; ?>
<div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
  <h4 class="mb-0 fw-bold"><i class="bi bi-buildings me-2" style="color:var(--c-navy)"></i>Корпуса и здания</h4>
  <div class="d-flex align-items-center flex-wrap gap-2">
    <?= per_page_selector('abuildings','/admin/buildings') ?>
    <button class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#roomModal" onclick="openRoom()"><i class="bi bi-door-closed me-1"></i>Помещение</button>
    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#editModal" onclick="openModal()"><i class="bi bi-plus-lg me-1"></i>Здание</button>
  </div>
</div>
<?php $s=flash('success'); if($s): ?><div class="alert alert-success py-2"><?= h($s) ?></div><?php endif; ?>
<?php $e=flash('error'); if($e): ?><div class="alert alert-danger py-2"><?= h($e) ?></div><?php endif; ?>
<div class="card">
  <div class="card-body p-0 table-responsive">
    <table class="table table-hover mb-0">
      <thead class="table-light"><tr><th scope="col" class="table-row-number">№</th><th>Здание</th><th>Площадка / филиал</th><th>Помещений</th><th>Статус</th><th style="width:60px"></th></tr></thead>
      <tbody>
        <?php foreach($items as $tableIndex=>$row): ?>
        <tr>
<td class="table-row-number"><?= (int)$offset + $tableIndex + 1 ?></td>
          <td><?= h($row['name']) ?></td>
          <td><?= h($row['branch_name']) ?></td>
          <td><span class="badge bg-light text-dark"><?= (int)$row['room_count'] ?></span></td>
          <td><span class="badge bg-<?= $row['is_active']?'success':'secondary' ?>"><?= $row['is_active']?'Активен':'Отключён' ?></span></td>
          <td>
            <button class="btn btn-sm btn-outline-primary py-0"
                    data-bs-toggle="modal" data-bs-target="#editModal"
                    onclick="openModal(<?= (int)$row['id'] ?>,<?= js_arg($row['name']) ?>,<?= (int)$row['branch_id'] ?>)">
              <i class="bi bi-pencil"></i>
            </button>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php if(!$items): ?><tr><td colspan="6" class="text-center text-muted py-4">Нет зданий</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?= pagination($total,$page,$perPage,'/admin/buildings') ?>
<div class="card mt-3">
  <div class="card-header bg-light py-2 d-flex align-items-center justify-content-between flex-wrap gap-2"><strong>Помещения и кабинеты</strong><?= per_page_selector('arooms','/admin/buildings','rooms_page','rooms_per_page') ?></div>
  <div class="list-group list-group-flush">
    <?php foreach($rooms as $roomIndex=>$room): ?>
    <button type="button" class="list-group-item list-group-item-action d-flex justify-content-between"
            data-bs-toggle="modal" data-bs-target="#roomModal"
            onclick="openRoom(<?= (int)$room['id'] ?>,<?= js_arg($room['name']) ?>,<?= js_arg($room['floor']??'') ?>,<?= (int)$room['building_id'] ?>)">
      <span><span class="text-muted small me-2"><?= $roomsOffset+$roomIndex+1 ?>.</span><?= h($room['building_name']) ?> / <strong><?= h($room['name']) ?></strong></span>
      <span class="text-muted small"><?= $room['floor']!==''?'этаж '.h($room['floor']):'' ?></span>
    </button>
    <?php endforeach; ?>
    <?php if(!$rooms): ?><div class="list-group-item text-muted">Помещений пока нет</div><?php endif; ?>
  </div>
  <div class="card-footer"><?= pagination($roomsTotal,$roomsPage,$roomsPerPage,'/admin/buildings','rooms_page') ?></div>
</div>

<div class="modal fade" id="roomModal" tabindex="-1">
  <div class="modal-dialog"><div class="modal-content">
    <form method="post" action="/admin/rooms/save"><?= csrf_field() ?>
      <input type="hidden" name="id" id="rId">
      <div class="modal-header"><h5 class="modal-title" id="roomTitle">Помещение</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
      <div class="modal-body">
        <div class="mb-3"><label class="form-label fw-semibold">Здание *</label>
          <select name="building_id" id="rBuilding" class="form-select" required>
            <option value="">— выберите —</option>
            <?php foreach($all as $building): ?><option value="<?= (int)$building['id'] ?>"><?= h($building['branch_name'].' / '.$building['name']) ?></option><?php endforeach; ?>
          </select>
        </div>
        <div class="row g-3">
          <div class="col-8"><label class="form-label fw-semibold">Название / номер *</label><input name="name" id="rName" class="form-control" required maxlength="255"></div>
          <div class="col-4"><label class="form-label fw-semibold">Этаж</label><input name="floor" id="rFloor" class="form-control" maxlength="20"></div>
        </div>
      </div>
      <div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Отмена</button><button class="btn btn-primary">Сохранить</button></div>
    </form>
  </div></div>
</div>

<div class="modal fade" id="editModal" tabindex="-1">
  <div class="modal-dialog"><div class="modal-content">
    <form method="post" action="/admin/buildings/save"><?= csrf_field() ?>
      <input type="hidden" name="id" id="fId">
      <div class="modal-header"><h5 class="modal-title" id="modalTitle">Здание</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
      <div class="modal-body">
        <div class="mb-3"><label class="form-label fw-semibold">Название *</label><input type="text" name="name" id="fName" class="form-control" required maxlength="255"></div>
        <div class="mb-0">
          <label class="form-label fw-semibold">Филиал *</label>
          <select name="branch_id" id="fBranch" class="form-select" required>
            <option value="">— выберите —</option>
            <?php foreach($branches as $b): ?>
            <option value="<?= $b['id'] ?>"><?= h($b['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Отмена</button>
        <button type="submit" class="btn btn-primary">Сохранить</button>
      </div>
    </form>
  </div></div>
</div>



<?php include __DIR__.'/../layout/footer.php'; ?>
<script>
function openModal(id='',name='',branch=0){
  document.getElementById('fId').value=id;
  document.getElementById('fName').value=name;
  document.getElementById('fBranch').value=branch;
  document.getElementById('modalTitle').textContent=id?'Редактировать здание':'Новое здание';
}
function openRoom(id='',name='',floor='',building=0){
  document.getElementById('rId').value=id;
  document.getElementById('rName').value=name;
  document.getElementById('rFloor').value=floor;
  document.getElementById('rBuilding').value=building;
  document.getElementById('roomTitle').textContent=id?'Редактировать помещение':'Новое помещение';
}
</script>
