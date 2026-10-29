<?php include __DIR__.'/../layout/header.php'; ?>

<?php $s=flash('success'); $e=flash('error'); ?>
<?php if($s): ?><div class="alert alert-success alert-auto-hide mb-3"><?= h($s) ?></div><?php endif; ?>
<?php if($e): ?><div class="alert alert-danger  alert-auto-hide mb-3"><?= h($e) ?></div><?php endif; ?>

<div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
  <div>
    <h4 class="mb-0 fw-bold"><i class="bi bi-globe2 me-2" style="color:var(--c-navy)"></i>Компании на платформе</h4>
    <div class="text-muted" style="font-size:.78rem;margin-top:.15rem">Всего: <?= (int)$total ?></div>
  </div>
  <?= per_page_selector('acompanies','/admin/companies') ?>
  <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#editModal" onclick="openModal()">
    <i class="bi bi-plus-lg me-1"></i>Новая компания
  </button>
</div>

<?php if($items): ?>
<div class="card">
  <div class="table-responsive">
    <table class="table table-hover mb-0">
      <thead>
        <tr>
          <th scope="col" class="table-row-number">№</th><th>Компания</th>
          <th>Администратор</th>
          <th class="text-center">Польз.</th>
          <th class="text-center">Заявок</th>
          <th class="text-center">Ожидают</th>
          <th class="text-center">Активных<br>пропусков</th>
          <th style="width:100px"></th>
        </tr>
      </thead>
      <tbody>
      <?php foreach($items as $tableIndex=>$row): ?>
      <tr>
<td class="table-row-number"><?= (int)$offset + $tableIndex + 1 ?></td>
        <td>
          <div class="fw-semibold"><?= h($row['name']) ?></div>
          <div class="text-muted" style="font-size:.75rem">
            <?php if($row['inn']??''): ?>ИНН: <?= h($row['inn']) ?><?php endif; ?>
            <?php if($row['email']??''): ?>&nbsp;·&nbsp; <?= h($row['email']) ?><?php endif; ?>
            <?php if($row['phone']??''): ?>&nbsp;·&nbsp; <?= h($row['phone']) ?><?php endif; ?>
          </div>
          <?php if($row['address']??''): ?>
          <div class="text-muted" style="font-size:.72rem"><i class="bi bi-geo-alt me-1"></i><?= h($row['address']) ?></div>
          <?php endif; ?>
        </td>
        <td>
          <?php if($row['admin_name']??''): ?>
          <div style="font-size:.83rem"><?= h($row['admin_name']) ?></div>
          <?php else: ?>
          <span class="badge bg-danger">не назначен</span>
          <?php endif; ?>
        </td>
        <td class="text-center">
          <a href="/admin/users" class="badge bg-secondary text-decoration-none" title="Пользователи">
            <?= (int)$row['uc'] ?>
          </a>
        </td>
        <td class="text-center text-muted small"><?= (int)$row['req_total'] ?: '—' ?></td>
        <td class="text-center">
          <?php if($row['req_pending'] > 0): ?>
          <span class="badge bg-warning"><?= $row['req_pending'] ?></span>
          <?php else: ?><span class="text-muted">—</span><?php endif; ?>
        </td>
        <td class="text-center">
          <?php if($row['passes_active'] > 0): ?>
          <span class="badge bg-success"><?= $row['passes_active'] ?></span>
          <?php else: ?><span class="text-muted">—</span><?php endif; ?>
        </td>
        <td>
          <button class="btn btn-sm btn-outline-primary"
                  data-bs-toggle="modal" data-bs-target="#editModal"
                  onclick="openModal(<?= (int)$row['id'] ?>,<?= js_arg($row['name']) ?>,<?= js_arg($row['inn']??'') ?>,<?= js_arg($row['address']??'') ?>,<?= js_arg($row['phone']??'') ?>,<?= js_arg($row['email']??'') ?>)"
                  title="Редактировать">
            <i class="bi bi-pencil"></i>
          </button>
          <a href="/admin/users" class="btn btn-sm btn-outline-secondary" title="Пользователи компании">
            <i class="bi bi-people"></i>
          </a>
        </td>
      </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php else: ?>
<div class="card">
  <div class="empty-state">
    <i class="bi bi-globe2"></i>
    <p>Компаний пока нет. Создайте первую компанию-клиента.</p>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#editModal" onclick="openModal()">
      <i class="bi bi-plus me-1"></i>Создать компанию
    </button>
  </div>
</div>
<?php endif; ?>

<!-- Модальное окно создания/редактирования -->
<div class="modal fade" id="editModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form method="post" action="/admin/companies/save"><?= csrf_field() ?>
        <input type="hidden" name="id" id="fId">
        <div class="modal-header">
          <h5 class="modal-title fw-bold" id="modalTitle">
            <i class="bi bi-globe2 me-2" style="color:var(--c-navy)"></i>Компания
          </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="row g-3">
            <div class="col-md-8">
              <label class="form-label">Название компании <span class="text-danger">*</span></label>
              <input type="text" name="name" id="fName" class="form-control" required maxlength="255" placeholder="ООО «Название»">
            </div>
            <div class="col-md-4">
              <label class="form-label">ИНН</label>
              <input type="text" name="inn" id="fInn" class="form-control" placeholder="1234567890" maxlength="20">
            </div>
            <div class="col-12">
              <label class="form-label">Юридический адрес</label>
              <input type="text" name="address" id="fAddress" class="form-control" maxlength="65535" placeholder="г. Москва, ул. …">
            </div>
            <div class="col-md-6">
              <label class="form-label">Телефон</label>
              <input type="tel" name="phone" id="fPhone" class="form-control" maxlength="50" placeholder="+7 (999) 000-00-00">
            </div>
            <div class="col-md-6">
              <label class="form-label">Email</label>
              <input type="email" name="email" id="fEmail" class="form-control" maxlength="100" placeholder="info@company.ru">
            </div>
          </div>
          <div class="mt-3 p-3 rounded" style="background:#f8fafc;border:1px solid var(--c-border)">
            <div id="newCompanyAdmin">
              <div class="fw-semibold mb-2"><i class="bi bi-person-badge me-1"></i>Первый администратор компании</div>
              <div class="row g-2">
                <div class="col-md-5">
                  <label class="form-label">ФИО</label>
                  <input type="text" name="admin_name" id="fAdminName" class="form-control" maxlength="255">
                </div>
                <div class="col-md-4">
                  <label class="form-label">Email для входа</label>
                  <input type="email" name="admin_email" id="fAdminEmail" class="form-control" maxlength="100">
                </div>
                <div class="col-md-3">
                  <label class="form-label" for="fAdminPassword">Пароль</label>
                  <input type="password" name="admin_password" id="fAdminPassword" class="form-control" minlength="8" maxlength="72" aria-describedby="fAdminPasswordHelp">
                  <div class="form-text small" id="fAdminPasswordHelp">От 8 символов, не более 72 байт. Буквы кириллицы занимают по 2 байта.</div>
                </div>
              </div>
              <div class="text-muted small mt-2">Роли и права будут созданы автоматически.</div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Отмена</button>
          <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Сохранить</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?= pagination($total,$page,$perPage,'/admin/companies') ?>
<?php include __DIR__.'/../layout/footer.php'; ?>
<script>
function openModal(id='',name='',inn='',address='',phone='',email=''){
  document.getElementById('fId').value      = id;
  document.getElementById('fName').value    = name;
  document.getElementById('fInn').value     = inn;
  document.getElementById('fAddress').value = address;
  document.getElementById('fPhone').value   = phone;
  document.getElementById('fEmail').value   = email;
  document.getElementById('newCompanyAdmin').style.display = id ? 'none' : 'block';
  for (const field of ['fAdminName','fAdminEmail','fAdminPassword']) {
    document.getElementById(field).required = !id;
    if (id) document.getElementById(field).value = '';
  }
  document.getElementById('modalTitle').innerHTML =
    '<i class="bi bi-globe2 me-2" style="color:var(--c-navy)"></i>' +
    (id ? 'Редактировать компанию' : 'Новая компания');
}
</script>
