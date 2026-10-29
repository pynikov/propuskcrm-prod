<?php include __DIR__.'/../layout/header.php'; ?>
<?php if($s=flash('success')): ?><div class="alert alert-success alert-auto-hide alert-dismissible"><button class="btn-close" data-bs-dismiss="alert"></button><?= h($s) ?></div><?php endif; ?>
<?php if($e=flash('error')): ?><div class="alert alert-danger alert-dismissible"><button class="btn-close" data-bs-dismiss="alert"></button><?= h($e) ?></div><?php endif; ?>

<!-- Заголовок -->
<div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
  <div class="d-flex align-items-center gap-2">
    <a href="<?= h(table_return('kpp','/kpp')) ?>" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i></a>
    <div>
      <h4 class="mb-0 fw-bold" style="font-family:monospace;color:var(--c-navy)"><?= h($pass['pass_number']) ?></h4>
      <div class="d-flex gap-1 flex-wrap mt-1">
        <?= status_label($pass['status']) ?>
        <?= pass_type_label($pass['pass_type'])==='Разовый'
            ? '<span class="badge bg-secondary">Разовый</span>'
            : '<span class="badge bg-info">Многоразовый</span>' ?>
        <?php $at=$pass['pr_access_type']??$pass['access_type']??'pedestrian'; ?>
        <?php if($at==='pedestrian'): ?><span class="badge" style="background:#2563eb"><i class="bi bi-person-walking me-1"></i>Пеший</span>
        <?php elseif($at==='vehicle'): ?><span class="badge" style="background:#b45309"><i class="bi bi-truck me-1"></i>Транспорт</span>
        <?php else: ?><span class="badge" style="background:#7c3aed"><i class="bi bi-intersect me-1"></i>Комбо</span><?php endif; ?>
      </div>
    </div>
  </div>
  <?php if(($pass['request_number']??'') && Auth::can('request.view_all')): ?>
  <a href="/requests/view?id=<?= $pass['request_id'] ?>" class="btn btn-outline-secondary btn-sm">
    <i class="bi bi-file-earmark-text me-1"></i>Заявка <?= h($pass['request_number']) ?>
  </a>
  <?php endif; ?>
</div>

<div class="row g-3">
  <!-- ─── ЛЕВАЯ КОЛОНКА ─── -->
  <div class="col-lg-7">

    <?php
      $singlePass=($pass['pass_type']??'')==='single';
      $eligibleVisitors=array_filter($visitors,fn($person)=>!in_array($visitorStates[$person['id']]??null,
          $singlePass?['visitor_entry','visitor_exit']:['visitor_entry'],true));
      $eligibleVehicles=array_filter($vehicles,fn($vehicle)=>!in_array($vehicleStates[$vehicle['id']]??null,
          $singlePass?['vehicle_entry','vehicle_exit']:['vehicle_entry'],true));
      $canGroupEntry=(!empty($eligibleVisitors)&&Auth::can('kpp.mark_entry'))||(!empty($eligibleVehicles)&&Auth::can('kpp.mark_vehicle_entry'));
      $canGroupExit=(!empty($visitors)&&Auth::can('kpp.mark_exit'))||(!empty($vehicles)&&Auth::can('kpp.mark_vehicle_exit'));
    ?>
    <?php if(($entryAllowed&&$canGroupEntry) || ($hasInside&&$canGroupExit)): ?>
    <div class="card mb-3 border-primary">
      <div class="card-body">
        <div class="fw-bold mb-1">Быстрая отметка всей группы</div>
        <div class="text-muted small mb-3">Одним действием отмечаются все посетители и автомобили этого пропуска.</div>
        <div class="d-flex gap-2 flex-wrap">
          <?php if($entryAllowed&&$canGroupEntry): ?>
          <form method="post" action="/kpp/group-event">
            <?= csrf_field() ?>
            <input type="hidden" name="pass_id" value="<?= (int)$pass['id'] ?>">
            <input type="hidden" name="direction" value="entry">
            <button class="btn btn-success fw-bold"><i class="bi bi-box-arrow-in-right me-1"></i>Пропустить группу</button>
          </form>
          <?php endif; ?>
          <?php if($hasInside&&$canGroupExit): ?>
          <form method="post" action="/kpp/group-event">
            <?= csrf_field() ?>
            <input type="hidden" name="pass_id" value="<?= (int)$pass['id'] ?>">
            <input type="hidden" name="direction" value="exit">
            <button class="btn btn-danger fw-bold"><i class="bi bi-box-arrow-right me-1"></i>Закрыть визит</button>
          </form>
          <?php endif; ?>
        </div>
      </div>
    </div>
    <?php endif; ?>

    <?php $attachmentRequestId=(int)$pass['request_id']; include __DIR__.'/../requests/_attachments.php'; ?>
    <!-- Параметры пропуска -->
    <div class="card mb-3">
      <div class="card-header fw-semibold" style="background:var(--c-navy);color:#fff">
        <i class="bi bi-card-checklist me-2"></i>Параметры пропуска
      </div>
      <div class="card-body">
        <div class="row g-2">
          <div class="col-sm-6">
            <div class="text-muted small">КПП</div>
            <div class="fw-semibold"><?= h($pass['cp_name']) ?></div>
            <div class="text-muted" style="font-size:.75rem"><?= h($pass['branch_name']) ?></div>
          </div>
          <div class="col-sm-6">
            <div class="text-muted small">Период действия</div>
            <div class="fw-bold" style="font-size:1.05rem"><?= format_date($pass['date_from']) ?> — <?= format_date($pass['date_to']) ?></div>
            <?php if(!empty($pass['time_from'])||!empty($pass['time_to'])): ?>
            <div class="text-muted" style="font-size:.82rem"><i class="bi bi-clock me-1" aria-hidden="true"></i>
              <?php if(!empty($pass['time_from'])): ?>с <?= h(substr($pass['time_from'],0,5)) ?><?php endif; ?>
              <?php if(!empty($pass['time_to'])): ?> до <?= h(substr($pass['time_to'],0,5)) ?><?php endif; ?>
            </div>
            <?php endif; ?>
          </div>
          <?php if($pass['purpose']??''): ?>
          <div class="col-12 pt-1" style="border-top:1px solid var(--c-border)">
            <div class="text-muted small">Цель визита</div>
            <div class="fw-semibold"><?= h($pass['purpose']) ?></div>
          </div>
          <?php endif; ?>
          <?php if($pass['host_employee_name']??''): ?>
          <div class="col-sm-6">
            <div class="text-muted small">Принимающий сотрудник</div>
            <div class="fw-semibold"><i class="bi bi-person-check me-1 text-success"></i><?= h($pass['host_employee_name']) ?></div>
            <?php if($pass['host_employee_position']??''): ?><div class="text-muted" style="font-size:.78rem"><?= h($pass['host_employee_position']) ?><?= ($pass['host_employee_department']??'')?' · '.h($pass['host_employee_department']):'' ?></div><?php endif; ?>
            <?php if($pass['host_employee_phone']??''): ?>
            <div><a href="tel:<?= h($pass['host_employee_phone']) ?>" class="text-muted" style="font-size:.8rem"><i class="bi bi-telephone me-1"></i><?= h($pass['host_employee_phone']) ?></a></div>
            <?php endif; ?>
          </div>
          <?php endif; ?>
          <?php
          $dest='';
          if($pass['building_name']??'') $dest .= $pass['building_name'];
          if($pass['room_name']??'')     $dest .= ($dest?' / ':'').$pass['room_name'];
          if(!$dest && ($pass['destination_info']??'')) $dest = $pass['destination_info'];
          ?>
          <?php if($dest): ?>
          <div class="col-sm-6">
            <div class="text-muted small">Место назначения</div>
            <div class="fw-semibold"><i class="bi bi-geo-alt me-1 text-danger"></i><?= h($dest) ?></div>
          </div>
          <?php endif; ?>
          <?php if($pass['initiator_name']??''): ?>
          <div class="col-sm-6">
            <div class="text-muted small">Инициатор заявки</div>
            <div style="font-size:.85rem"><?= h($pass['initiator_name']) ?></div>
          </div>
          <?php endif; ?>
          <?php if($pass['additional_info']??''): ?>
          <div class="col-12 pt-1" style="border-top:1px solid var(--c-border)">
            <div class="text-muted small">Примечание</div>
            <div style="font-size:.85rem"><?= h($pass['additional_info']) ?></div>
          </div>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <!-- Посетители -->
    <?php foreach($visitors as $i=>$v): ?>
    <div class="card mb-3" style="border-left:4px solid var(--c-navy)">
      <div class="card-header d-flex align-items-center gap-2" style="background:#eef2ff">
        <i class="bi bi-person-vcard" style="color:var(--c-navy);font-size:1.2rem"></i>
        <span class="fw-semibold">Посетитель <?= count($visitors)>1 ? '#'.($i+1) : '' ?></span>
        <?php if($v['visitor_type']??''): ?>
        <span class="badge bg-secondary ms-auto" style="font-size:.7rem"><?= visitor_type_label($v['visitor_type']) ?></span>
        <?php endif; ?>
      </div>
      <div class="card-body">
        <div class="row g-2">
          <div class="col-12">
            <div class="fw-bold" style="font-size:1.25rem"><?= h(trim($v['last_name'].' '.$v['first_name'].' '.($v['middle_name']??''))) ?></div>
            <?php if($v['position']??''): ?><div class="text-muted" style="font-size:.82rem"><?= h($v['position']) ?></div><?php endif; ?>
          </div>
          <div class="col-sm-6">
            <div class="text-muted small"><?= h(visitor_document_label($v)) ?></div>
            <div class="fw-bold" style="font-family:monospace;font-size:1.05rem"><?= h(visitor_document_number($v)) ?></div>
            <?php if($v['birth_date']??''): ?><div class="text-muted" style="font-size:.8rem">Д.р.: <?= date('d.m.Y',strtotime($v['birth_date'])) ?></div><?php endif; ?>
            <?php if($v['document_country']??''): ?><div class="text-muted" style="font-size:.75rem">Страна: <?= h($v['document_country']) ?></div><?php endif; ?>
            <?php if($v['document_expiry_date']??''): ?><div class="text-muted" style="font-size:.75rem">до <?= format_date($v['document_expiry_date']) ?></div><?php endif; ?>
            <?php if($v['document_categories']??''): ?><div class="text-muted" style="font-size:.75rem">Категории: <?= h($v['document_categories']) ?></div><?php endif; ?>
          </div>
          <?php if($v['passport_issued_by']??''): ?>
          <div class="col-sm-6">
            <div class="text-muted small">Кем выдан</div>
            <div style="font-size:.78rem;line-height:1.3"><?= h($v['passport_issued_by']) ?></div>
            <?php if($v['passport_issue_date']??''): ?><div class="text-muted" style="font-size:.75rem">от <?= date('d.m.Y',strtotime($v['passport_issue_date'])) ?></div><?php endif; ?>
            <?php if($v['passport_dept_code']??''): ?><div class="text-muted" style="font-size:.75rem">код <?= h($v['passport_dept_code']) ?></div><?php endif; ?>
          </div>
          <?php endif; ?>
          <?php if($v['organization_name']??''): ?>
          <div class="col-sm-6">
            <div class="text-muted small">Организация</div>
            <div style="font-size:.85rem"><?= h($v['organization_name']) ?></div>
            <?php if($v['organization_inn']??''): ?><div class="text-muted" style="font-size:.75rem">ИНН: <?= h($v['organization_inn']) ?></div><?php endif; ?>
          </div>
          <?php endif; ?>
          <?php if($v['phone']??''): ?>
          <div class="col-sm-6">
            <div class="text-muted small">Телефон</div>
            <div><a href="tel:<?= h($v['phone']) ?>" class="fw-semibold"><i class="bi bi-telephone me-1"></i><?= h($v['phone']) ?></a></div>
          </div>
          <?php endif; ?>
          <?php if($v['comment']??''): ?>
          <div class="col-12">
            <div class="text-muted small">Комментарий</div>
            <div class="text-muted" style="font-size:.82rem"><?= h($v['comment']) ?></div>
          </div>
          <?php endif; ?>
        </div>
        <!-- Кнопки отметки -->
        <?php $visitorInside=in_array($visitorStates[$v['id']]??null,['visitor_entry'],true);
              $visitorFinished=$singlePass&&($visitorStates[$v['id']]??null)==='visitor_exit'; ?>
        <div class="d-flex gap-2 mt-3 flex-wrap">
          <?php if($visitorFinished): ?><span class="badge bg-secondary py-2">Разовый визит завершён</span><?php endif; ?>
          <?php if(!$visitorInside && !$visitorFinished && $entryAllowed && Auth::can('kpp.mark_entry')): ?>
          <form method="post" action="/kpp/event">
            <?= csrf_field() ?><input type="hidden" name="pass_id" value="<?= $pass['id'] ?>">
            <input type="hidden" name="visitor_id" value="<?= $v['id'] ?>">
            <input type="hidden" name="event_type" value="visitor_entry">
            <button class="btn btn-success" style="min-width:120px;font-weight:700">
              <i class="bi bi-box-arrow-in-right me-1"></i>Вход
            </button>
          </form>
          <?php endif; ?>
          <?php if($visitorInside && Auth::can('kpp.mark_exit')): ?>
          <form method="post" action="/kpp/event">
            <?= csrf_field() ?><input type="hidden" name="pass_id" value="<?= $pass['id'] ?>">
            <input type="hidden" name="visitor_id" value="<?= $v['id'] ?>">
            <input type="hidden" name="event_type" value="visitor_exit">
            <button class="btn btn-danger" style="min-width:120px;font-weight:700">
              <i class="bi bi-box-arrow-right me-1"></i>Выход
            </button>
          </form>
          <?php endif; ?>
        </div>
      </div>
    </div>
    <?php endforeach; ?>

    <!-- Транспорт -->
    <?php foreach($vehicles as $v): ?>
    <div class="card mb-3" style="border-left:4px solid #d97706">
      <div class="card-header d-flex align-items-center gap-2" style="background:#fff8e6">
        <i class="bi bi-truck-front-fill" style="color:#d97706;font-size:1.2rem"></i>
        <span class="fw-semibold">Транспортное средство</span>
      </div>
      <div class="card-body">
        <div class="row g-2">
          <div class="col-12">
            <div class="fw-bold" style="font-size:1.8rem;font-family:monospace;color:var(--c-navy);letter-spacing:.1em">
              <?= h($v['plate_number']) ?>
            </div>
            <div class="text-muted">
              <?= h($v['vehicle_type']) ?>
              <?php if($v['brand']||$v['model']): ?> · <?= h(trim($v['brand'].' '.$v['model'])) ?><?php endif; ?>
              <?php if($v['color']??''): ?> · <span class="fw-semibold"><?= h($v['color']) ?></span><?php endif; ?>
            </div>
          </div>
          <?php if($v['trailer_number']??''): ?>
          <div class="col-sm-6">
            <div class="text-muted small">Прицеп</div>
            <div class="fw-bold" style="font-family:monospace"><?= h($v['trailer_number']) ?></div>
          </div>
          <?php endif; ?>
          <?php if($v['cargo_description']??''): ?>
          <div class="col-sm-6">
            <div class="text-muted small">Груз</div>
            <div><?= h($v['cargo_description']) ?></div>
          </div>
          <?php endif; ?>
          <?php if($v['organization_name']??''): ?>
          <div class="col-sm-6">
            <div class="text-muted small">Организация</div>
            <div style="font-size:.85rem"><?= h($v['organization_name']) ?></div>
          </div>
          <?php endif; ?>
          <?php if($v['comment']??''): ?>
          <div class="col-12">
            <div class="text-muted small">Примечание</div>
            <div class="text-muted" style="font-size:.82rem"><?= h($v['comment']) ?></div>
          </div>
          <?php endif; ?>
        </div>
        <?php $vehicleInside=in_array($vehicleStates[$v['id']]??null,['vehicle_entry'],true);
              $vehicleFinished=$singlePass&&($vehicleStates[$v['id']]??null)==='vehicle_exit'; ?>
        <div class="d-flex gap-2 mt-3 flex-wrap">
          <?php if($vehicleFinished): ?><span class="badge bg-secondary py-2">Разовый визит завершён</span><?php endif; ?>
          <?php if(!$vehicleInside && !$vehicleFinished && $entryAllowed && Auth::can('kpp.mark_vehicle_entry')): ?>
          <form method="post" action="/kpp/event">
            <?= csrf_field() ?><input type="hidden" name="pass_id" value="<?= $pass['id'] ?>">
            <input type="hidden" name="vehicle_id" value="<?= $v['id'] ?>">
            <input type="hidden" name="event_type" value="vehicle_entry">
            <button class="btn btn-success" style="min-width:120px;font-weight:700">
              <i class="bi bi-sign-turn-right me-1"></i>Въезд
            </button>
          </form>
          <?php endif; ?>
          <?php if($vehicleInside && Auth::can('kpp.mark_vehicle_exit')): ?>
          <form method="post" action="/kpp/event">
            <?= csrf_field() ?><input type="hidden" name="pass_id" value="<?= $pass['id'] ?>">
            <input type="hidden" name="vehicle_id" value="<?= $v['id'] ?>">
            <input type="hidden" name="event_type" value="vehicle_exit">
            <button class="btn btn-danger" style="min-width:120px;font-weight:700">
              <i class="bi bi-sign-turn-left me-1"></i>Выезд
            </button>
          </form>
          <?php endif; ?>
        </div>
      </div>
    </div>
    <?php endforeach; ?>

  </div><!-- /col-lg-7 -->

  <!-- ─── ПРАВАЯ КОЛОНКА: Журнал событий ─── -->
  <div class="col-lg-5">
    <div class="card" style="position:sticky;top:80px">
      <div class="card-header fw-semibold d-flex justify-content-between align-items-center flex-wrap gap-2">
        <span><i class="bi bi-clock-history me-2"></i>Журнал событий</span>
        <span class="badge bg-secondary"><?= (int)$eventsTotal ?></span><?= per_page_selector('kpp_events','/kpp/view','events_page','events_per_page') ?>
      </div>
      <?php if(empty($events)): ?>
      <div class="card-body text-center text-muted py-4">
        <i class="bi bi-calendar-x d-block fs-3 mb-2 opacity-25"></i>
        Проходов ещё не зафиксировано
      </div>
      <?php else: ?>
      <div class="list-group list-group-flush" style="max-height:70vh;overflow-y:auto">
        <?php foreach($events as $eventsIndex=>$e): ?>
        <?php
        $evBg = match($e['event_type']) {
            'visitor_entry','vehicle_entry' => '#f0fdf4',
            'visitor_exit','vehicle_exit'   => '#fff5f5',
            default                         => '#f8fafc',
        };
        $evIcon = match($e['event_type']) {
            'visitor_entry'  => 'bi-box-arrow-in-right text-success',
            'visitor_exit'   => 'bi-box-arrow-right text-danger',
            'vehicle_entry'  => 'bi-sign-turn-right text-success',
            'vehicle_exit'   => 'bi-sign-turn-left text-danger',
            default          => 'bi-info-circle text-muted',
        };
        ?>
        <div class="list-group-item px-3 py-2" style="background:<?= $evBg ?>">
          <span class="text-muted small">№ <?= $eventsOffset+$eventsIndex+1 ?></span>
          <div class="d-flex justify-content-between align-items-start">
            <div>
              <i class="bi <?= $evIcon ?> me-1"></i>
              <span class="fw-semibold"><?= event_type_label($e['event_type']) ?></span>
            </div>
            <span class="text-muted" style="font-size:.78rem;white-space:nowrap">
              <?= date('d.m H:i:s',strtotime($e['event_time'])) ?>
            </span>
          </div>
          <div class="text-muted" style="font-size:.75rem">
            <i class="bi bi-shield me-1"></i><?= h($e['guard_name']??'—') ?>
            <?php if($e['comment']??''): ?> · <?= h($e['comment']) ?><?php endif; ?>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>
      <div class="card-footer"><?= pagination($eventsTotal,$eventsPage,$eventsPerPage,'/kpp/view','events_page') ?></div>
    </div>
  </div>

</div><!-- /row -->

<?php if(!function_exists('visitor_type_label')): ?>
<?php function visitor_type_label(string $t): string { return match($t){'org_rep'=>'Представитель орг.','individual'=>'Физ. лицо','ip'=>'ИП','driver'=>'Водитель','courier'=>'Курьер','contractor'=>'Подрядчик',default=>'Иное'}; } ?>
<?php endif; ?>

<?php include __DIR__.'/../layout/footer.php'; ?>
