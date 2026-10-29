<?php http_response_code(404); ?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="<?= h(csrf_token()) ?>">
  <title>404 — Страница не найдена — <?= h(APP_NAME) ?></title>
  <link rel="stylesheet" href="/assets/vendor/bootstrap/bootstrap.min.css">
  <link rel="stylesheet" href="/assets/vendor/bootstrap-icons/bootstrap-icons.min.css">
  <link rel="icon" type="image/svg+xml" href="/assets/images/propuskcrm-mark.svg?v=<?= h(APP_VERSION) ?>">
  <link rel="stylesheet" href="/assets/css/public-brand.css?v=<?= h(APP_VERSION) ?>">
  <script src="/assets/js/error-capture.js" defer></script>
</head>
<body class="public-error-page">
  <main class="public-error-main"><div>
    <img class="public-error-logo" src="/assets/images/propuskcrm-mark.svg?v=<?= h(APP_VERSION) ?>" alt="Логотип <?= h(APP_NAME) ?>">
    <div class="fw-semibold"><?= h(APP_NAME) ?></div>
    <i class="bi bi-file-earmark-x text-muted" style="font-size:5rem"></i>
    <h1 class="display-4 fw-bold mt-3">404</h1>
    <p class="text-muted fs-5">Страница не найдена</p>
    <p class="text-muted small">Запрошенный адрес <code><?= htmlspecialchars($_SERVER['REQUEST_URI'] ?? '') ?></code> не существует.</p>
    <a href="/dashboard" class="btn btn-primary mt-2"><i class="bi bi-house me-1"></i>На главную</a>
  </div></main>
  <div class="public-attribution-container"><?php if(function_exists('attribution_html')) echo attribution_html('footer'); ?></div>
</body>
</html>
