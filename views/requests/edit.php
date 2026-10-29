<?php
// Адаптируем под редактирование: подставляем $req как $copyFrom
$copyFrom     = $req;
$copyVisitors = $visitors;
$copyVehicles = $vehicles ?? [];
?>
<?php include __DIR__.'/../layout/header.php'; ?>

<?php if($req['revision_comment'] ?? ''): ?>
<div class="alert alert-warning mb-3">
  <i class="bi bi-exclamation-triangle me-2"></i>
  <strong>Комментарий согласующего к доработке:</strong> <?= h($req['revision_comment']) ?>
</div>
<?php endif; ?>

<div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
  <div>
    <h4 class="mb-0 fw-bold"><i class="bi bi-pencil-square me-2" style="color:var(--c-navy)"></i><?= h($pageTitle) ?></h4>
    <div class="text-muted small mt-1">Заявка <strong><?= h($req['request_number'] ?: 'Черновик #'.$req['id']) ?></strong></div>
  </div>
  <a href="<?= h(table_return('requests','/requests')) ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>К списку</a>
</div>

<?php $flash = flash('error'); if($flash): ?>
<div class="alert alert-danger"><?= h($flash) ?></div>
<?php endif; ?>

<div class="alert alert-info py-2">Вложения можно добавить после сохранения черновика на странице заявки.</div>

<form method="post" action="/requests/edit" id="requestForm">
<input type="hidden" name="id" value="<?= $req['id'] ?>">
<?= csrf_field() ?>

<!-- ══════════ 1. ОБЩАЯ ИНФОРМАЦИЯ ══════════ -->
<div class="card mb-3">
  <div class="card-header bg-primary text-white py-2">
    <i class="bi bi-info-circle me-1"></i> Общая информация
  </div>
  <div class="card-body">
    <div class="row g-3">

      <div class="col-md-6">
        <label class="form-label fw-semibold">Кратность пропуска <span class="text-danger">*</span></label>
        <div class="d-flex gap-2">
          <?php $pt = $copyFrom['pass_type'] ?? 'single'; ?>
          <div class="form-check form-check-inline border rounded px-3 py-2 flex-fill text-center passtype-opt <?= $pt==='single'?'border-primary bg-primary bg-opacity-10':'' ?>" style="cursor:pointer">
            <input class="form-check-input" type="radio" name="pass_type" id="ptSingle" value="single" <?= $pt==='single'?'checked':'' ?> onchange="onPassType()">
            <label class="form-check-label fw-semibold" for="ptSingle" style="cursor:pointer"><i class="bi bi-1-circle me-1"></i>Разовый</label>
          </div>
          <div class="form-check form-check-inline border rounded px-3 py-2 flex-fill text-center passtype-opt <?= $pt==='multi'?'border-primary bg-primary bg-opacity-10':'' ?>" style="cursor:pointer">
            <input class="form-check-input" type="radio" name="pass_type" id="ptMulti" value="multi" <?= $pt==='multi'?'checked':'' ?> onchange="onPassType()">
            <label class="form-check-label fw-semibold" for="ptMulti" style="cursor:pointer"><i class="bi bi-arrow-repeat me-1"></i>Многоразовый</label>
          </div>
        </div>
      </div>

      <div class="col-md-6">
        <label class="form-label fw-semibold">Тип доступа <span class="text-danger">*</span></label>
        <select name="access_type" id="accessTypeSel" class="form-select" required onchange="onAccessType()">
          <?php foreach(['pedestrian'=>'Пешеходный','vehicle'=>'Транспортный','combined'=>'Комбинированный (человек + авто)'] as $v=>$l): ?>
          <option value="<?= $v ?>" <?= ($copyFrom['access_type']??'pedestrian')===$v?'selected':'' ?>><?= $l ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="col-md-6">
        <label class="form-label fw-semibold">Площадка / филиал <span class="text-danger">*</span></label>
        <select name="branch_id" id="branchSel" class="form-select" required onchange="filterCheckpoints()">
          <option value="">— выберите площадку —</option>
          <?php foreach($branches as $b): ?>
          <option value="<?= $b['id'] ?>" data-id="<?= $b['id'] ?>"
            <?= ($copyFrom['branch_id']??'')==$b['id']?'selected':'' ?>><?= h($b['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="col-md-6">
        <label class="form-label fw-semibold">КПП <span class="text-danger">*</span></label>
        <select name="checkpoint_id" id="checkpointSel" class="form-select" required>
          <option value="">— выберите КПП —</option>
          <?php foreach($checkpoints as $cp): ?>
          <option value="<?= $cp['id'] ?>" data-branch="<?= $cp['branch_id'] ?>" data-type="<?= h($cp['type']) ?>"
            <?= ($copyFrom['checkpoint_id']??'')==$cp['id']?'selected':'' ?>><?= h($cp['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="col-md-3">
        <label class="form-label fw-semibold">Дата с <span class="text-danger">*</span></label>
        <input type="date" name="date_from" class="form-control" required
               value="<?= h($copyFrom['date_from'] ?? date('Y-m-d')) ?>"
               min="<?= date('Y-m-d') ?>">
      </div>
      <div class="col-md-3">
        <label class="form-label fw-semibold">Дата по</label>
        <input type="date" name="date_to" class="form-control"
               value="<?= h($copyFrom['date_to'] ?? '') ?>"
               min="<?= date('Y-m-d') ?>">
      </div>
      <div class="col-md-3">
        <label class="form-label fw-semibold">Время с</label>
        <input type="time" name="time_from" class="form-control"
               value="<?= h($copyFrom['time_from'] ?? '') ?>">
      </div>
      <div class="col-md-3">
        <label class="form-label fw-semibold">Время по</label>
        <input type="time" name="time_to" class="form-control"
               value="<?= h($copyFrom['time_to'] ?? '') ?>">
      </div>

    </div>
  </div>
</div>

<!-- ══════════ 2. ЦЕЛЬ ВИЗИТА ══════════ -->
<div class="card mb-3">
  <div class="card-header bg-primary text-white py-2">
    <i class="bi bi-chat-text me-1"></i> Цель визита и принимающая сторона
  </div>
  <div class="card-body">
    <div class="row g-3">
      <div class="col-md-6">
        <label class="form-label fw-semibold">Цель посещения <span class="text-danger">*</span></label>
        <select name="purpose" class="form-select" required>
          <option value="">— выберите цель —</option>
          <?php foreach($purposes as $pu): ?>
          <option value="<?= h($pu['name']) ?>" <?= ($copyFrom['purpose']??'')===$pu['name']?'selected':'' ?>><?= h($pu['name']) ?></option>
          <?php endforeach; ?>
          <?php $retainedPurpose=(string)($copyFrom['purpose']??''); if($retainedPurpose!=='' && $retainedPurpose!=='other' && !in_array($retainedPurpose,array_column($purposes,'name'),true)): ?>
          <option value="<?= h($retainedPurpose) ?>" selected><?= h($retainedPurpose) ?></option>
          <?php endif; ?>
          <option value="other" <?= ($copyFrom['purpose']??'')==='other'?'selected':'' ?>>Другое</option>
        </select>
      </div>
      <div class="col-md-6">
        <label class="form-label fw-semibold">Корпус / здание</label>
        <select name="building_id" id="buildingSel" class="form-select" onchange="filterRooms()">
          <option value="">— не указано —</option>
          <?php foreach($buildings as $bld): ?>
          <option value="<?= $bld['id'] ?>" data-id="<?= $bld['id'] ?>" data-branch="<?= $bld['branch_id'] ?>"
            <?= ($copyFrom['building_id']??'')==$bld['id']?'selected':'' ?>><?= h($bld['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <?php include __DIR__.'/_host_employee_form.php'; ?>
      <div class="col-md-3">
        <label class="form-label fw-semibold">Кабинет / помещение</label>
        <select name="room_id" id="roomSel" class="form-select">
          <option value="">— не указано —</option>
          <?php foreach($rooms as $rm): ?>
          <option value="<?= $rm['id'] ?>" data-building="<?= $rm['building_id'] ?>"
            <?= ($copyFrom['room_id']??'')==$rm['id']?'selected':'' ?>><?= h($rm['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-12">
        <label class="form-label fw-semibold">Куда проследует / описание</label>
        <input type="text" name="destination_info" maxlength="255" class="form-control"
               placeholder="Офис №205, отдел кадров"
               value="<?= h($copyFrom['destination_info'] ?? '') ?>">
      </div>
    </div>
  </div>
</div>

<!-- ══════════ 3. ПОСЕТИТЕЛИ ══════════ -->
<?php include __DIR__.'/_visitors_form.php'; ?>

<!-- ══════════ 4. ТРАНСПОРТ ══════════ -->
<div class="card mb-3" id="vehiclesBlock" style="display:none">
  <div class="card-header bg-primary text-white py-2 d-flex justify-content-between align-items-center">
    <span><i class="bi bi-truck me-1"></i> Транспортные средства</span>
    <button type="button" class="btn btn-sm btn-light" onclick="addVehicle()">
      <i class="bi bi-plus-lg me-1"></i>Добавить
    </button>
  </div>
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-sm mb-0">
        <thead class="table-light">
          <tr>
            <th scope="col" class="table-row-number">№</th><th>Гос. номер *</th>
            <th style="min-width:150px">Водитель</th>
            <th style="width:120px">Тип ТС</th>
            <th>Марка</th>
            <th>Модель</th>
            <th>Цвет</th>
            <th>Организация</th>
            <th>Груз</th>
            <th style="min-width:145px">Прицеп</th>
            <th style="min-width:180px">Примечание</th>
            <th style="width:36px"></th>
          </tr>
        </thead>
        <tbody id="vehicleRows" data-number-editable>
          <?php
          $initVehicles = $copyVehicles ?: [[]];
          foreach($initVehicles as $vehicleIndex=>$vi):
          ?>
          <?php
            $driverKey=$vi['driver_client_id']??'';
            foreach($copyVisitors as $personIndex=>$person){
              if(!empty($vi['driver_visitor_id']) && isset($person['id']) && (int)$vi['driver_visitor_id']===(int)$person['id']) $driverKey=$person['client_id']??(isset($person['id'])?'saved_'.$person['id']:'row_'.$personIndex);
            }
          ?>
          <tr class="vehicle-row"><td class="table-row-number" data-editable-row-number><?= $vehicleIndex+1 ?></td>
            <td><input type="text" name="vehicles[plate_number][]" maxlength="30" class="form-control form-control-sm" placeholder="А000АА 777" value="<?= h($vi['plate_number']??'') ?>"></td>
            <td><select name="vehicles[driver_client_id][]" class="form-select form-select-sm driver-select" data-selected="<?= h($driverKey) ?>"></select></td>
            <td>
              <select name="vehicles[vehicle_type][]" class="form-select form-select-sm">
                <?php foreach(['Легковой','Грузовой','Спецтехника','Автобус','Мотоцикл'] as $vt): ?>
                <option value="<?= $vt ?>" <?= ($vi['vehicle_type']??'')===$vt?'selected':'' ?>><?= $vt ?></option>
                <?php endforeach; ?>
              </select>
            </td>
            <td><input type="text" name="vehicles[brand][]" maxlength="100" class="form-control form-control-sm" placeholder="Марка" value="<?= h($vi['brand']??'') ?>"></td>
            <td><input type="text" name="vehicles[model][]" maxlength="100" class="form-control form-control-sm" placeholder="Модель" value="<?= h($vi['model']??'') ?>"></td>
            <td><input type="text" name="vehicles[color][]" maxlength="50" class="form-control form-control-sm" placeholder="Цвет" value="<?= h($vi['color']??'') ?>"></td>
            <td><input type="text" name="vehicles[organization_name][]" maxlength="255" class="form-control form-control-sm" placeholder="Организация" value="<?= h($vi['organization_name']??'') ?>"></td>
            <td><input type="text" name="vehicles[cargo_description][]" maxlength="65535" class="form-control form-control-sm" placeholder="Описание груза" value="<?= h($vi['cargo_description']??'') ?>"></td>
            <td><input type="text" name="vehicles[trailer_number][]" maxlength="30" class="form-control form-control-sm" aria-label="Номер прицепа" placeholder="АА0000 77" value="<?= h($vi['trailer_number']??'') ?>"></td>
            <td><input type="text" name="vehicles[comment][]" maxlength="65535" class="form-control form-control-sm" aria-label="Примечание к автомобилю" placeholder="Примечание" value="<?= h($vi['comment']??'') ?>"></td>
            <td><button type="button" class="btn btn-sm btn-outline-danger px-1" onclick="removeRow(this)" tabindex="-1"><i class="bi bi-trash3"></i></button></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- ══════════ 5. ДОПОЛНИТЕЛЬНО ══════════ -->
<div class="card mb-4">
  <div class="card-header bg-light py-2"><i class="bi bi-chat-left-text me-1"></i> Дополнительные сведения</div>
  <div class="card-body">
    <textarea name="additional_info" maxlength="65535" class="form-control" rows="3"
              placeholder="Особые условия, дополнительные требования..."><?= h($copyFrom['additional_info'] ?? '') ?></textarea>
  </div>
</div>

<!-- ══════════ КНОПКИ ══════════ -->
<div class="d-flex gap-2 justify-content-end flex-wrap mb-4">
  <a href="/requests/view?id=<?= $req['id'] ?>" class="btn btn-outline-secondary fw-semibold">
    <i class="bi bi-x-lg me-1"></i>Отмена
  </a>
  <button type="submit" name="action" value="save" class="btn btn-outline-primary fw-semibold">
    <i class="bi bi-floppy me-1"></i>Сохранить
  </button>
  <button type="submit" name="action" value="submit" class="btn btn-success fw-semibold">
    <i class="bi bi-send me-1"></i>Сохранить и отправить на согласование
  </button>
</div>

</form>

<?php include __DIR__.'/../layout/footer.php'; ?>

<script>
// Подсветка radio-кнопок кратности
function onPassType() {
    document.querySelectorAll('.passtype-opt').forEach(el => {
        const inp = el.querySelector('input');
        el.classList.toggle('border-primary', inp.checked);
        el.classList.toggle('bg-primary', inp.checked);
        el.classList.toggle('bg-opacity-10', inp.checked);
    });
}

// Показ/скрытие блока транспорта по типу доступа
function onAccessType() {
    const v = document.getElementById('accessTypeSel').value;
    document.getElementById('vehiclesBlock').style.display = (v==='vehicle'||v==='combined') ? '' : 'none';
    document.querySelectorAll('#vehiclesBlock input,#vehiclesBlock select,#vehiclesBlock textarea').forEach(field=>field.disabled=(v==='pedestrian'));
    filterCheckpoints();
}

// Фильтр КПП по филиалу
function filterCheckpoints() {
    const bid = document.getElementById('branchSel').value;
    const access = document.getElementById('accessTypeSel').value;
    const sel = document.getElementById('checkpointSel');
    sel.querySelectorAll('option').forEach(o => {
        if (!o.value) return;
        const typeOk = access==='pedestrian'
          ? ['pedestrian','combined'].includes(o.dataset.type)
          : ['vehicle','combined'].includes(o.dataset.type);
        o.style.display = ((!bid || o.dataset.branch === bid) && typeOk) ? '' : 'none';
    });
    // Сбросить выбранное если не подходит
    if (sel.selectedOptions[0]?.style.display === 'none') sel.value = '';
    const buildings=document.getElementById('buildingSel');
    buildings.querySelectorAll('option').forEach(o=>{
      if(!o.value) return;
      o.style.display=(!bid||o.dataset.branch===bid)?'':'none';
    });
    if(buildings.selectedOptions[0]?.style.display==='none') buildings.value='';
    filterRooms();
}

// Фильтр помещений по корпусу
function filterRooms() {
    const bid = document.getElementById('buildingSel').value;
    const sel = document.getElementById('roomSel');
    sel.querySelectorAll('option').forEach(o => {
        if (!o.value) return;
        o.style.display = (!bid || o.dataset.building === bid) ? '' : 'none';
    });
    if (sel.selectedOptions[0]?.style.display === 'none') sel.value = '';
}

function visitorCardHtml() {
    return `<div class="visitor-card border rounded p-3 bg-white">
      <input type="hidden" name="visitors[client_id][]" value="v_${crypto.getRandomValues(new Uint32Array(3)).join('_')}">
      <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
        <div class="d-flex align-items-center gap-2"><div class="visitor-number"></div><strong>Посетитель</strong></div>
        <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeVisitor(this)"><i class="bi bi-trash3"></i></button>
      </div>
      <div class="row g-2">
        <div class="col-lg-3 col-md-6"><label class="form-label">Тип посетителя</label><select name="visitors[visitor_type][]" class="form-select form-select-sm">
          <option value="org_rep">Представитель организации</option><option value="individual">Физическое лицо</option>
          <option value="ip">ИП</option><option value="driver">Водитель</option><option value="courier">Курьер</option>
          <option value="contractor">Подрядчик</option><option value="other">Иной</option>
        </select></div>
        <div class="col-lg-3 col-md-6"><label class="form-label">Фамилия <span class="text-danger">*</span></label><input name="visitors[last_name][]" maxlength="100" class="form-control form-control-sm"></div>
        <div class="col-lg-3 col-md-6"><label class="form-label">Имя <span class="text-danger">*</span></label><input name="visitors[first_name][]" maxlength="100" class="form-control form-control-sm"></div>
        <div class="col-lg-3 col-md-6"><label class="form-label">Отчество</label><input name="visitors[middle_name][]" maxlength="100" class="form-control form-control-sm"></div>
        <div class="col-lg-4 col-md-6"><label class="form-label">Организация</label><input name="visitors[organization_name][]" maxlength="255" class="form-control form-control-sm"></div>
        <div class="col-lg-2 col-md-6"><label class="form-label">ИНН организации</label><input name="visitors[organization_inn][]" maxlength="20" class="form-control form-control-sm" inputmode="numeric"></div>
        <div class="col-lg-3 col-md-6"><label class="form-label">Должность</label><input name="visitors[position][]" maxlength="100" class="form-control form-control-sm"></div>
        <div class="col-lg-3 col-md-6"><label class="form-label">Телефон</label><input type="tel" name="visitors[phone][]" maxlength="50" class="form-control form-control-sm" placeholder="+7..."></div>
        <div class="col-12"><hr class="my-1"></div>
        <div class="col-lg-3 col-md-6"><label class="form-label">Документ <span class="text-danger">*</span></label><select name="visitors[document_type][]" class="form-select form-select-sm document-type" onchange="onDocumentType(this)">
          <option>Паспорт РФ</option><option>Загранпаспорт</option><option>Водительское удостоверение</option><option>Иное</option>
        </select></div>
        <div class="col-lg-3 col-md-6 doc-field" data-doc-field="other-name"><label class="form-label">Название документа <span class="text-danger">*</span></label><input name="visitors[document_name][]" maxlength="150" class="form-control form-control-sm"></div>
        <div class="col-lg-2 col-md-4"><label class="form-label">Серия</label><input name="visitors[passport_series][]" maxlength="10" class="form-control form-control-sm"></div>
        <div class="col-lg-2 col-md-4"><label class="form-label">Номер <span class="text-danger">*</span></label><input name="visitors[passport_number][]" maxlength="20" class="form-control form-control-sm"></div>
        <div class="col-lg-2 col-md-4"><label class="form-label">Дата рождения</label><input type="date" name="visitors[birth_date][]" class="form-control form-control-sm"></div>
        <div class="col-lg-5 col-md-8"><label class="form-label">Кем выдан</label><input name="visitors[passport_issued_by][]" maxlength="65535" class="form-control form-control-sm"></div>
        <div class="col-lg-2 col-md-4"><label class="form-label">Дата выдачи <span class="text-danger">*</span></label><input type="date" name="visitors[passport_issue_date][]" class="form-control form-control-sm"></div>
        <div class="col-lg-2 col-md-4 doc-field" data-doc-field="dept-code"><label class="form-label">Код подразделения</label><input name="visitors[passport_dept_code][]" maxlength="10" class="form-control form-control-sm" placeholder="000-000"></div>
        <div class="col-lg-3 col-md-4 doc-field" data-doc-field="country"><label class="form-label">Страна выдачи <span class="text-danger">*</span></label><input name="visitors[document_country][]" maxlength="100" class="form-control form-control-sm"></div>
        <div class="col-lg-2 col-md-4 doc-field" data-doc-field="expiry"><label class="form-label">Действителен до <span class="text-danger">*</span></label><input type="date" name="visitors[document_expiry_date][]" class="form-control form-control-sm"></div>
        <div class="col-lg-3 col-md-4 doc-field" data-doc-field="categories"><label class="form-label">Категории ВУ</label><input name="visitors[document_categories][]" maxlength="100" class="form-control form-control-sm" placeholder="B, C"></div>
        <div class="col-12"><label class="form-label">Комментарий</label><input name="visitors[comment][]" maxlength="65535" class="form-control form-control-sm"></div>
      </div>
    </div>`;
}

function vehicleRowHtml() {
    return `<tr class="vehicle-row"><td class="table-row-number" data-editable-row-number></td>
        <td><input type="text" name="vehicles[plate_number][]" maxlength="30" class="form-control form-control-sm" placeholder="А000АА 777"></td>
        <td><select name="vehicles[driver_client_id][]" class="form-select form-select-sm driver-select" data-selected=""></select></td>
        <td><select name="vehicles[vehicle_type][]" class="form-select form-select-sm">
            <option>Легковой</option><option>Грузовой</option>
            <option>Спецтехника</option><option>Автобус</option><option>Мотоцикл</option>
        </select></td>
        <td><input type="text" name="vehicles[brand][]" maxlength="100" class="form-control form-control-sm" placeholder="Марка"></td>
        <td><input type="text" name="vehicles[model][]" maxlength="100" class="form-control form-control-sm" placeholder="Модель"></td>
        <td><input type="text" name="vehicles[color][]" maxlength="50" class="form-control form-control-sm" placeholder="Цвет"></td>
        <td><input type="text" name="vehicles[organization_name][]" maxlength="255" class="form-control form-control-sm" placeholder="Организация"></td>
        <td><input type="text" name="vehicles[cargo_description][]" maxlength="65535" class="form-control form-control-sm" placeholder="Груз"></td>
        <td><input type="text" name="vehicles[trailer_number][]" maxlength="30" class="form-control form-control-sm" aria-label="Номер прицепа" placeholder="АА0000 77"></td>
        <td><input type="text" name="vehicles[comment][]" maxlength="65535" class="form-control form-control-sm" aria-label="Примечание к автомобилю" placeholder="Примечание"></td>
        <td><button type="button" class="btn btn-sm btn-outline-danger px-1" onclick="removeRow(this)"><i class="bi bi-trash3"></i></button></td>
    </tr>`;
}

function syncDriverOptions() {
    const people=[...document.querySelectorAll('.visitor-card')].map((row,index)=>{
      const last=row.querySelector('[name="visitors[last_name][]"]')?.value.trim()||'';
      const first=row.querySelector('[name="visitors[first_name][]"]')?.value.trim()||'';
      return {value:row.querySelector('[name="visitors[client_id][]"]').value,label:(`${last} ${first}`.trim()||`Посетитель ${index+1}`)};
    });
    document.querySelectorAll('.driver-select').forEach(select=>{
      const selected=select.value||select.dataset.selected||'';
      select.replaceChildren(new Option('Выберите водителя',''),...people.map(person=>new Option(person.label,person.value)));
      select.value=people.some(person=>person.value===selected)?selected:'';
      select.dataset.selected=select.value;
    });
}

document.getElementById('visitorCards').addEventListener('input',syncDriverOptions);
function renumberVisitors(){ document.querySelectorAll('.visitor-number').forEach((el,index)=>el.textContent=index+1); }
function addVisitor() {
    document.getElementById('visitorCards').insertAdjacentHTML('beforeend', visitorCardHtml());
    const cards=document.querySelectorAll('.visitor-card');
    onDocumentType(cards[cards.length-1].querySelector('.document-type'));
    renumberVisitors();
    syncDriverOptions();
}
function removeVisitor(btn) {
    const cards=document.querySelectorAll('.visitor-card');
    if(cards.length>1) btn.closest('.visitor-card').remove();
    renumberVisitors();
    syncDriverOptions();
}
function onDocumentType(select) {
    const card=select.closest('.visitor-card');
    const type=select.value;
    const visible={
      'other-name':type==='Иное','dept-code':type==='Паспорт РФ',
      'country':type==='Загранпаспорт',
      'expiry':['Загранпаспорт','Водительское удостоверение'].includes(type),
      'categories':type==='Водительское удостоверение'
    };
    card.querySelectorAll('.doc-field').forEach(field=>field.classList.toggle('d-none',!visible[field.dataset.docField]));
}
function selectHostEmployee() {
    const option=document.getElementById('hostEmployeeSel').selectedOptions[0];
    if(!option?.value) return;
    document.getElementById('hostEmployeeName').value=option.dataset.name||'';
    document.getElementById('hostEmployeePhone').value=option.dataset.phone||'';
    document.getElementById('hostEmployeePosition').value=option.dataset.position||'';
    document.getElementById('hostEmployeeDepartment').value=option.dataset.department||'';
}
function addVehicle() { document.getElementById('vehicleRows').insertAdjacentHTML('beforeend', vehicleRowHtml()); syncDriverOptions(); }
function removeRow(btn) {
    const rows = btn.closest('tbody').querySelectorAll('tr');
    if (rows.length > 1) btn.closest('tr').remove();
    syncDriverOptions();
}

// Инит
onPassType();
onAccessType();
filterCheckpoints();
filterRooms();
document.querySelectorAll('.document-type').forEach(onDocumentType);
renumberVisitors();
syncDriverOptions();
</script>
