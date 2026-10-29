<?php include __DIR__.'/../layout/header.php'; ?>
<div class="d-flex align-items-center justify-content-between mb-3">
  <h4 class="mb-0 fw-bold"><i class="bi bi-bell me-2"></i>Уведомления</h4>
  <?= per_page_selector('notifications','/notifications') ?>
  <form method="post" action="/notifications/read"><?= csrf_field() ?><button class="btn btn-outline-secondary btn-sm">Прочитать все</button></form>
</div>
<div class="card"><div class="list-group list-group-flush">
  <?php foreach($items as $tableIndex=>$n): ?>
  <div class="list-group-item px-4 py-3 <?= $n['is_read'] ? '' : 'bg-light fw-semibold' ?>">
    <div class="d-flex justify-content-between">
      <span class="table-row-number me-2"><?= $offset+$tableIndex+1 ?>.</span><span class="<?= $n['type']==='success'?'text-success':($n['type']==='danger'?'text-danger':($n['type']==='warning'?'text-warning':'')) ?>"><?= h($n['title']) ?></span>
      <span class="text-muted small"><?= format_datetime($n['created_at']) ?></span>
    </div>
    <?php if($n['body']): ?><div class="small text-muted mt-1"><?= h($n['body']) ?></div><?php endif; ?>
    <?php if($n['link_href']): ?>
    <a href="<?= h($n['link_href']) ?>" class="small"><?= h($n['link_label']) ?> &rarr;</a>
    <?php endif; ?>
  </div>
  <?php endforeach; ?>
  <?php if(empty($items)): ?><div class="list-group-item text-center text-muted py-5">Нет уведомлений</div><?php endif; ?>
</div></div>
<?= pagination($total,$page,$perPage,'/notifications') ?>
<?php include __DIR__.'/../layout/footer.php'; ?>
