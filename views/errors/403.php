<?php
// Если пользователь авторизован — показываем страницу внутри layout
// Если нет — редиректим на логин
if (!isset($_SESSION['user'])) {
    header('Location: /login');
    exit;
}
$pageTitle = '403 — Доступ запрещён';
include __DIR__ . '/../layout/header.php';
?>

<div class="d-flex align-items-center justify-content-center" style="min-height:60vh">
  <div class="text-center" style="max-width:420px">
    <div style="font-size:5rem;line-height:1;color:#e2e8f0">
      <i class="bi bi-shield-exclamation"></i>
    </div>
    <h1 class="fw-bold mt-3" style="font-size:3rem;color:var(--c-navy)">403</h1>
    <h5 class="fw-semibold mb-2">Доступ запрещён</h5>
    <p class="text-muted mb-4">
      У вас нет прав для просмотра этой страницы.<br>
      Если считаете это ошибкой — обратитесь к администратору.
    </p>
    <div class="d-flex gap-2 justify-content-center">
      <a href="/dashboard" class="btn btn-primary">
        <i class="bi bi-house me-1"></i>На главную
      </a>
      <a href="javascript:history.back()" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Назад
      </a>
    </div>
  </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>
