<?php
require_once __DIR__ . '/../../core/attachments.php';
$attachmentRequest = attachment_request((int)($attachmentRequestId ?? 0));
if ($attachmentRequest && attachment_can_read($attachmentRequest)):
$attachmentFiles = DB::fetchAll('SELECT id,original_name,file_size,description FROM pass_request_files WHERE request_id=? ORDER BY id', [$attachmentRequest['id']]);
$attachmentEditable = attachment_can_edit($attachmentRequest);
?>
<section class="card mb-3" aria-labelledby="attachments-heading">
  <div class="card-header" id="attachments-heading"><i class="bi bi-paperclip me-1" aria-hidden="true"></i>Вложения</div>
  <div class="card-body">
    <?php if (!$attachmentFiles): ?><p class="text-muted mb-2">Вложений пока нет.</p><?php endif; ?>
    <ul class="list-unstyled mb-0">
      <?php foreach ($attachmentFiles as $attachmentFile): ?>
      <li class="d-flex flex-wrap align-items-center gap-2 mb-2">
        <a class="text-break" href="/files/download?id=<?= (int)$attachmentFile['id'] ?>"><?= h($attachmentFile['original_name']) ?></a>
        <span class="text-muted small"><?= h(number_format((int)$attachmentFile['file_size'] / 1024, 1, ',', ' ')) ?> КБ</span>
        <?php if ($attachmentFile['description']): ?><span class="small text-break"><?= h($attachmentFile['description']) ?></span><?php endif; ?>
        <?php if ($attachmentEditable): ?>
        <form method="post" action="/files/delete" onsubmit="return confirm('Удалить это вложение?')">
          <?= csrf_field() ?><input type="hidden" name="request_id" value="<?= (int)$attachmentRequest['id'] ?>"><input type="hidden" name="id" value="<?= (int)$attachmentFile['id'] ?>">
          <button class="btn btn-outline-danger btn-sm" aria-label="Удалить вложение <?= h($attachmentFile['original_name']) ?>">Удалить</button>
        </form>
        <?php endif; ?>
      </li>
      <?php endforeach; ?>
    </ul>
    <?php if ($attachmentEditable): ?>
    <form method="post" action="/files/upload" enctype="multipart/form-data" class="mt-3">
      <?= csrf_field() ?><input type="hidden" name="request_id" value="<?= (int)$attachmentRequest['id'] ?>">
      <label class="form-label" for="request-attachment">Добавить документ</label>
      <input class="form-control" id="request-attachment" name="attachment" type="file" accept=".pdf,.jpg,.jpeg,.png" required aria-describedby="attachment-help">
      <div class="form-text" id="attachment-help">PDF, JPG или PNG до 10 МБ. До 10 файлов и 50 МБ на заявку. После отправки на согласование вложения доступны только для чтения.</div>
      <label class="form-label mt-2" for="attachment-description">Описание файла</label>
      <input class="form-control" id="attachment-description" name="description" maxlength="255">
      <button class="btn btn-primary btn-sm mt-2">Добавить вложение</button>
    </form>
    <?php endif; ?>
  </div>
</section>
<?php endif; ?>
