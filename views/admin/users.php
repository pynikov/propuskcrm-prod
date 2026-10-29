<?php include __DIR__.'/../layout/header.php'; ?>
<?php $s=flash('success'); $e=flash('error'); ?>
<?php if($s): ?><div class="alert alert-success alert-auto-hide mb-3"><?= h($s) ?></div><?php endif; ?>
<?php if($e): ?><div class="alert alert-danger  alert-auto-hide mb-3"><?= h($e) ?></div><?php endif; ?>

<?php if(Auth::isGlobalAdmin()): ?>
<!-- Пояснение для глобального админа -->
<div class="d-flex align-items-start justify-content-between mb-3 gap-3 admin-users-heading">
  <div>
    <h4 class="mb-0 fw-bold"><i class="bi bi-person-badge me-2" style="color:var(--c-navy)"></i>Администраторы компаний</h4>
    <div class="text-muted mt-1" style="font-size:.8rem;max-width:560px">
      Здесь только <strong>глобальные администраторы</strong> и <strong>администраторы компаний</strong>.
      Рядовых сотрудников (инициаторов, согласующих, охрану) создаёт и управляет
      <strong>администратор каждой компании</strong> в своём разделе.
    </div>
  </div>
  <div class="admin-users-actions">
    <?= per_page_selector('ausers','/admin/users') ?>
    <a href="/admin/users/create" class="btn btn-primary flex-shrink-0">
      <i class="bi bi-plus-lg me-1"></i>Назначить администратора
    </a>
  </div>
</div>
<?php else: ?>
<div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2 gap-3 admin-users-heading">
  <div>
    <h4 class="mb-0 fw-bold"><i class="bi bi-people me-2" style="color:var(--c-navy)"></i>Пользователи</h4>
    <div class="text-muted" style="font-size:.78rem;margin-top:.15rem">Всего: <?= $total ?></div>
  </div>
  <div class="admin-users-actions">
    <?= per_page_selector('ausers','/admin/users') ?>
    <a href="/admin/users/create" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i>Добавить</a>
  </div>
</div>
<?php endif; ?>
<div class="card">
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover mb-0">
        <thead class="table-light">
          <tr>
            <th scope="col" class="table-row-number">№</th><th>ФИО</th>
            <th>Email</th>
            <?php if(Auth::isGlobalAdmin()): ?><th>Компания</th><?php endif; ?>
            <th>Роль</th>
            <th>Статус</th>
            <th style="width:90px"></th>
          </tr>
        </thead>
        <tbody>
          <?php foreach($users as $tableIndex=>$u): ?>
          <tr>
<td class="table-row-number"><?= (int)$offset + $tableIndex + 1 ?></td>
            <td>
              <div class="fw-semibold"><?= h($u['full_name']) ?></div>
              <?php if($u['position']??''): ?><div class="text-muted small"><?= h($u['position']) ?><?= ($u['department']??'') ? ' · '.h($u['department']) : '' ?></div><?php endif; ?>
              <?php if($u['phone']??''): ?><div class="text-muted small"><?= h($u['phone']) ?></div><?php endif; ?>
            </td>
            <td class="text-muted small"><?= h($u['email']) ?></td>
            <?php if(Auth::isGlobalAdmin()): ?>
            <td class="text-muted small"><?= h($u['company_name'] ?? '—') ?></td>
            <?php endif; ?>
            <td>
              <?php if($u['is_global_admin']): ?>
              <span class="badge bg-danger">Глоб. администратор</span>
              <?php else: ?>
              <span class="text-muted small"><?= h($u['role_name'] ?? '—') ?></span>
              <?php endif; ?>
            </td>
            <td>
              <span class="badge bg-<?= $u['is_active'] ? 'success' : 'secondary' ?>">
                <?= $u['is_active'] ? 'Активен' : 'Заблокирован' ?>
              </span>
            </td>
            <td>
              <?php if(!$u['is_global_admin']): ?>
              <a href="/admin/users/edit?id=<?= $u['id'] ?>" class="btn btn-sm btn-outline-primary" title="Редактировать"><i class="bi bi-pencil"></i></a>
              <form method="post" action="/admin/users/toggle" class="d-inline"><?= csrf_field() ?>
                <input type="hidden" name="id" value="<?= $u['id'] ?>">
                <button class="btn btn-sm btn-outline-<?= $u['is_active']?'warning':'success' ?>"
                        title="<?= $u['is_active']?'Заблокировать':'Активировать' ?>"
                        onclick="return confirm('Изменить статус пользователя?')">
                  <i class="bi bi-<?= $u['is_active']?'slash-circle':'check-circle' ?>"></i>
                </button>
              </form>
              <?php endif; ?>
            </td>
          </tr>
          <?php endforeach; ?>
          <?php if(!$users): ?>
          <tr><td colspan="<?= Auth::isGlobalAdmin()?7:6 ?>" class="text-center text-muted py-4">
            <i class="bi bi-people d-block fs-2 mb-2 opacity-25"></i>Нет пользователей
          </td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3">
  <?= pagination($total,$page,$perPage,'/admin/users') ?>
</div>

<?php include __DIR__.'/../layout/footer.php'; ?>
