<?php $formVisitors = !empty($copyVisitors) ? $copyVisitors : [[]]; ?>
<div class="card mb-3">
  <div class="card-header bg-primary text-white py-2 d-flex justify-content-between align-items-center">
    <span><i class="bi bi-people me-1"></i> Люди и документы</span>
    <button type="button" class="btn btn-sm btn-light" onclick="addVisitor()">
      <i class="bi bi-plus-lg me-1"></i>Добавить человека
    </button>
  </div>
  <div class="card-body">
    <div class="d-grid gap-3" id="visitorCards">
      <?php foreach($formVisitors as $index=>$vi): ?>
      <div class="visitor-card border rounded p-3 bg-white">
        <input type="hidden" name="visitors[client_id][]" value="<?= h($vi['client_id'] ?? (isset($vi['id']) ? 'saved_'.$vi['id'] : 'row_'.$index)) ?>">
        <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
          <div class="d-flex align-items-center gap-2">
            <div class="visitor-number"><?= $index+1 ?></div>
            <strong>Посетитель</strong>
          </div>
          <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeVisitor(this)" title="Удалить посетителя">
            <i class="bi bi-trash3"></i>
          </button>
        </div>
        <div class="row g-2">
          <div class="col-lg-3 col-md-6">
            <label class="form-label">Тип посетителя</label>
            <select name="visitors[visitor_type][]" class="form-select form-select-sm">
              <?php foreach([
                'org_rep'=>'Представитель организации','individual'=>'Физическое лицо',
                'ip'=>'ИП','driver'=>'Водитель','courier'=>'Курьер',
                'contractor'=>'Подрядчик','other'=>'Иной'
              ] as $value=>$label): ?>
              <option value="<?= $value ?>" <?= ($vi['visitor_type']??'org_rep')===$value?'selected':'' ?>><?= $label ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-lg-3 col-md-6">
            <label class="form-label">Фамилия <span class="text-danger">*</span></label>
            <input type="text" name="visitors[last_name][]" maxlength="100" class="form-control form-control-sm" value="<?= h($vi['last_name']??'') ?>">
          </div>
          <div class="col-lg-3 col-md-6">
            <label class="form-label">Имя <span class="text-danger">*</span></label>
            <input type="text" name="visitors[first_name][]" maxlength="100" class="form-control form-control-sm" value="<?= h($vi['first_name']??'') ?>">
          </div>
          <div class="col-lg-3 col-md-6">
            <label class="form-label">Отчество</label>
            <input type="text" name="visitors[middle_name][]" maxlength="100" class="form-control form-control-sm" value="<?= h($vi['middle_name']??'') ?>">
          </div>

          <div class="col-lg-4 col-md-6">
            <label class="form-label">Организация</label>
            <input type="text" name="visitors[organization_name][]" maxlength="255" class="form-control form-control-sm" value="<?= h($vi['organization_name']??'') ?>">
          </div>
          <div class="col-lg-2 col-md-6">
            <label class="form-label">ИНН организации</label>
            <input type="text" name="visitors[organization_inn][]" maxlength="20" class="form-control form-control-sm" value="<?= h($vi['organization_inn']??'') ?>" inputmode="numeric">
          </div>
          <div class="col-lg-3 col-md-6">
            <label class="form-label">Должность</label>
            <input type="text" name="visitors[position][]" maxlength="100" class="form-control form-control-sm" value="<?= h($vi['position']??'') ?>">
          </div>
          <div class="col-lg-3 col-md-6">
            <label class="form-label">Телефон</label>
            <input type="tel" name="visitors[phone][]" maxlength="50" class="form-control form-control-sm" value="<?= h($vi['phone']??'') ?>" placeholder="+7...">
          </div>

          <div class="col-12"><hr class="my-1"></div>
          <div class="col-lg-3 col-md-6">
            <label class="form-label">Документ <span class="text-danger">*</span></label>
            <select name="visitors[document_type][]" class="form-select form-select-sm document-type" onchange="onDocumentType(this)">
              <?php foreach(['Паспорт РФ','Загранпаспорт','Водительское удостоверение','Иное'] as $dt): ?>
              <option value="<?= $dt ?>" <?= ($vi['document_type']??'Паспорт РФ')===$dt?'selected':'' ?>><?= $dt ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-lg-3 col-md-6 doc-field" data-doc-field="other-name">
            <label class="form-label">Название документа <span class="text-danger">*</span></label>
            <input type="text" name="visitors[document_name][]" maxlength="150" class="form-control form-control-sm" value="<?= h($vi['document_name']??'') ?>" placeholder="Удостоверение, вид на жительство">
          </div>
          <div class="col-lg-2 col-md-4">
            <label class="form-label">Серия</label>
            <input type="text" name="visitors[passport_series][]" maxlength="10" class="form-control form-control-sm" value="<?= h($vi['passport_series']??'') ?>">
          </div>
          <div class="col-lg-2 col-md-4">
            <label class="form-label">Номер <span class="text-danger">*</span></label>
            <input type="text" name="visitors[passport_number][]" maxlength="20" class="form-control form-control-sm" value="<?= h($vi['passport_number']??'') ?>">
          </div>
          <div class="col-lg-2 col-md-4">
            <label class="form-label">Дата рождения</label>
            <input type="date" name="visitors[birth_date][]" class="form-control form-control-sm" value="<?= h($vi['birth_date']??'') ?>">
          </div>
          <div class="col-lg-5 col-md-8">
            <label class="form-label">Кем выдан</label>
            <input type="text" name="visitors[passport_issued_by][]" maxlength="65535" class="form-control form-control-sm" value="<?= h($vi['passport_issued_by']??'') ?>">
          </div>
          <div class="col-lg-2 col-md-4">
            <label class="form-label">Дата выдачи <span class="text-danger">*</span></label>
            <input type="date" name="visitors[passport_issue_date][]" class="form-control form-control-sm" value="<?= h($vi['passport_issue_date']??'') ?>">
          </div>
          <div class="col-lg-2 col-md-4 doc-field" data-doc-field="dept-code">
            <label class="form-label">Код подразделения</label>
            <input type="text" name="visitors[passport_dept_code][]" maxlength="10" class="form-control form-control-sm" value="<?= h($vi['passport_dept_code']??'') ?>" placeholder="000-000">
          </div>
          <div class="col-lg-3 col-md-4 doc-field" data-doc-field="country">
            <label class="form-label">Страна выдачи <span class="text-danger">*</span></label>
            <input type="text" name="visitors[document_country][]" maxlength="100" class="form-control form-control-sm" value="<?= h($vi['document_country']??'') ?>">
          </div>
          <div class="col-lg-2 col-md-4 doc-field" data-doc-field="expiry">
            <label class="form-label">Действителен до <span class="text-danger">*</span></label>
            <input type="date" name="visitors[document_expiry_date][]" class="form-control form-control-sm" value="<?= h($vi['document_expiry_date']??'') ?>">
          </div>
          <div class="col-lg-3 col-md-4 doc-field" data-doc-field="categories">
            <label class="form-label">Категории ВУ</label>
            <input type="text" name="visitors[document_categories][]" maxlength="100" class="form-control form-control-sm" value="<?= h($vi['document_categories']??'') ?>" placeholder="B, C">
          </div>
          <div class="col-12">
            <label class="form-label">Комментарий</label>
            <input type="text" name="visitors[comment][]" maxlength="65535" class="form-control form-control-sm" value="<?= h($vi['comment']??'') ?>" placeholder="Особые сведения для согласующего или охраны">
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>
