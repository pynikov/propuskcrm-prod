<div class="col-12">
  <label class="form-label fw-semibold">Принимающий сотрудник</label>
  <select name="host_employee_id" id="hostEmployeeSel" class="form-select" onchange="selectHostEmployee()">
    <option value="">— выбрать сотрудника или заполнить вручную —</option>
    <?php foreach($hostEmployees as $employee): ?>
    <option value="<?= (int)$employee['id'] ?>"
            data-name="<?= h($employee['full_name']) ?>"
            data-phone="<?= h($employee['phone']??'') ?>"
            data-position="<?= h($employee['position']??'') ?>"
            data-department="<?= h($employee['department']??'') ?>"
            <?= ($copyFrom['host_employee_id']??0)==$employee['id']?'selected':'' ?>>
      <?= h($employee['full_name']) ?>
      <?= ($employee['position']??'') ? ' — '.h($employee['position']) : '' ?>
      <?= ($employee['department']??'') ? ' / '.h($employee['department']) : '' ?>
    </option>
    <?php endforeach; ?>
  </select>
  <div class="form-text">При выборе сотрудника ФИО, телефон, должность и подразделение заполняются автоматически.</div>
</div>
<div class="col-md-6">
  <label class="form-label fw-semibold">ФИО принимающего <span class="text-danger">*</span></label>
  <input type="text" name="host_employee_name" maxlength="255" id="hostEmployeeName" class="form-control" required
         placeholder="Иванов Иван Иванович" value="<?= h($copyFrom['host_employee_name'] ?? '') ?>">
</div>
<div class="col-md-3">
  <label class="form-label fw-semibold">Телефон</label>
  <input type="tel" name="host_employee_phone" maxlength="50" id="hostEmployeePhone" class="form-control"
         placeholder="+7 900 000-00-00" value="<?= h($copyFrom['host_employee_phone'] ?? '') ?>">
</div>
<div class="col-md-3">
  <label class="form-label fw-semibold">Должность</label>
  <input type="text" name="host_employee_position" maxlength="150" id="hostEmployeePosition" class="form-control"
         value="<?= h($copyFrom['host_employee_position'] ?? '') ?>">
</div>
<div class="col-md-6">
  <label class="form-label fw-semibold">Подразделение / отдел</label>
  <input type="text" name="host_employee_department" maxlength="180" id="hostEmployeeDepartment" class="form-control"
         value="<?= h($copyFrom['host_employee_department'] ?? '') ?>">
</div>
