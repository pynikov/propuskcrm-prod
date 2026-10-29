<?php include __DIR__.'/../layout/header.php'; ?>
<div class="d-flex align-items-center justify-content-between mb-3">
  <h4 class="mb-0 fw-bold"><i class="bi bi-person-gear me-2 text-primary"></i><?= h($pageTitle) ?></h4>
  <a href="<?= h(table_return('ausers','/admin/users')) ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>К списку</a>
</div>
<?php $e=flash('error'); if($e): ?><div class="alert alert-danger py-2"><?= h($e) ?></div><?php endif; ?>
<form method="post" action="/admin/users/save">
  <?= csrf_field() ?>
  <input type="hidden" name="id" value="<?= (int)($editUser['id']??0) ?>">
  <div class="row g-3">
    <div class="col-md-6">
      <div class="card">
        <div class="card-header bg-primary text-white py-2">Основные данные</div>
        <div class="card-body">
          <div class="mb-3">
            <label class="form-label fw-semibold">ФИО <span class="text-danger">*</span></label>
            <input type="text" name="full_name" class="form-control" required maxlength="255"
                   value="<?= h($editUser['full_name']??'') ?>" placeholder="Иванов Иван Иванович">
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
            <input type="email" name="email" class="form-control" required maxlength="100"
                   value="<?= h($editUser['email']??'') ?>">
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Телефон</label>
            <input type="tel" name="phone" class="form-control" maxlength="50"
                   value="<?= h($editUser['phone']??'') ?>" placeholder="+7 900 000-00-00">
          </div>
          <div class="row g-2 mb-3">
            <div class="col-md-6">
              <label class="form-label fw-semibold">Должность</label>
              <input type="text" name="position" class="form-control" maxlength="150"
                     value="<?= h($editUser['position']??'') ?>" placeholder="Менеджер, инженер, охранник">
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold">Подразделение / отдел</label>
              <input type="text" name="department" class="form-control" maxlength="180"
                     value="<?= h($editUser['department']??'') ?>" placeholder="Отдел снабжения">
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Табельный / внутренний номер</label>
            <input type="text" name="employee_number" class="form-control" maxlength="60"
                   value="<?= h($editUser['employee_number']??'') ?>" placeholder="Необязательно">
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold" for="userPassword">Пароль <?= $editUser?'<span class="text-muted small">(оставьте пустым чтобы не менять)</span>':'<span class="text-danger">*</span>' ?></label>
            <input type="password" name="password" id="userPassword" class="form-control" minlength="8" maxlength="72" aria-describedby="userPasswordHelp" <?= $editUser?'':'required' ?>
                   placeholder="Минимум 8 символов">
            <div class="form-text small" id="userPasswordHelp">От 8 символов, не более 72 байт. Буквы кириллицы занимают по 2 байта.</div>
          </div>
          <div class="mb-0">
            <?php if(Auth::isGlobalAdmin()): ?>
            <label class="form-label fw-semibold">Компания <span class="text-danger">*</span></label>
            <select name="company_id" id="companyId" class="form-select mb-3" required onchange="filterRoles()">
              <option value="">— выберите компанию —</option>
              <?php foreach($companies as $company): ?>
              <option value="<?= (int)$company['id'] ?>" <?= ($editUser['company_id']??'')==$company['id']?'selected':'' ?>><?= h($company['name']) ?></option>
              <?php endforeach; ?>
            </select>
            <?php endif; ?>
            <label class="form-label fw-semibold">Роль</label>
            <select name="role_id" id="roleId" class="form-select">
              <option value="">— без роли —</option>
              <?php foreach($roles as $r): ?>
              <option value="<?= (int)$r['id'] ?>" data-company="<?= (int)$r['company_id'] ?>" <?= ($editUser['role_id']??'')==$r['id']?'selected':'' ?>><?= h(($r['company_name']??'') ? $r['company_name'].' — '.$r['name'] : $r['name']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>
      </div>
    </div>
    <?php if(!Auth::isGlobalAdmin()): ?>
    <div class="col-md-6">
      <div class="card mb-3">
        <div class="card-header bg-light py-2">Доступ к филиалам</div>
        <div class="card-body" style="max-height:180px;overflow-y:auto">
          <?php foreach($branches as $b): ?>
          <div class="form-check">
            <input class="form-check-input" type="checkbox" name="branch_access[]"
                   value="<?= $b['id'] ?>" id="b<?= $b['id'] ?>"
                   <?= in_array($b['id'],$userBranches??[])?'checked':'' ?>>
            <label class="form-check-label" for="b<?= $b['id'] ?>"><?= h($b['name']) ?></label>
          </div>
          <?php endforeach; ?>
          <?php if(!$branches): ?><div class="text-muted small">Нет филиалов</div><?php endif; ?>
        </div>
      </div>
      <div class="card">
        <div class="card-header bg-light py-2">Доступ к КПП</div>
        <div class="card-body" style="max-height:180px;overflow-y:auto">
          <?php foreach($checkpoints as $cp): ?>
          <div class="form-check">
            <input class="form-check-input" type="checkbox" name="cp_access[]"
                   value="<?= $cp['id'] ?>" id="cp<?= $cp['id'] ?>"
                   <?= in_array($cp['id'],$userCPs??[])?'checked':'' ?>>
            <label class="form-check-label" for="cp<?= $cp['id'] ?>"><?= h($cp['bn'].' / '.$cp['name']) ?></label>
          </div>
          <?php endforeach; ?>
          <?php if(!$checkpoints): ?><div class="text-muted small">Нет КПП</div><?php endif; ?>
        </div>
      </div>
    </div>
    <?php endif; ?>
    <div class="col-12 d-flex gap-2 justify-content-end">
      <a href="<?= h(table_return('ausers','/admin/users')) ?>" class="btn btn-outline-secondary">Отмена</a>
      <button type="submit" class="btn btn-primary fw-semibold"><i class="bi bi-check-lg me-1"></i>Сохранить</button>
    </div>
  </div>
</form>
<?php if(Auth::isGlobalAdmin()): ?>
<script>
function filterRoles(){
  const company=document.getElementById('companyId').value;
  const roles=document.getElementById('roleId');
  [...roles.options].forEach((option,index)=>{
    if(index===0) return;
    option.hidden=option.dataset.company!==company;
    option.disabled=option.hidden;
  });
  if(roles.selectedOptions[0]?.disabled) roles.value='';
}
filterRoles();
</script>
<?php endif; ?>
<?php include __DIR__.'/../layout/footer.php'; ?>
