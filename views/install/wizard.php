<?php
/* Standalone installer view: application configuration does not exist yet. */
$escape = static fn($value): string => htmlspecialchars(is_scalar($value) ? (string)$value : '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$steps = [
    'welcome' => 'Владелец сайта', 'requirements' => 'Проверка хостинга',
    'database' => 'База и настройки', 'administrator' => 'Администратор',
    'review' => 'Подтверждение', 'success' => 'Готово',
];
$step = is_string($view['step'] ?? null) ? $view['step'] : 'welcome';
if (!isset($steps[$step]) && $step !== 'locked') $step = 'locked';
$position = array_search($step, array_keys($steps), true);
$position = $position === false ? 0 : $position;
$values = is_array($view['values'] ?? null) ? $view['values'] : [];
$value = static fn(string $key, string $default = ''): string => is_scalar($values[$key] ?? null) ? (string)$values[$key] : $default;
$csrf = $escape($view['csrf'] ?? '');
$version = $escape($view['app_version'] ?? '1.3.0');
$assetVersion = $escape(rawurlencode(is_scalar($view['app_version'] ?? null) ? (string)$view['app_version'] : '1.3.0'));
$errors = is_array($view['errors'] ?? null) ? $view['errors'] : [];
$checks = is_array($view['checks'] ?? null) ? $view['checks'] : [];
$info = is_array($view['info'] ?? null) ? $view['info'] : [];
$keyFile = is_string($view['key_file_content'] ?? null) ? $view['key_file_content'] : '';
$challenge = is_string($view['setup_challenge'] ?? null) ? $view['setup_challenge'] : '';
if ($challenge === '' && preg_match('/[a-f0-9]{64}/i', $keyFile, $match)) $challenge = $match[0];
$loginUrl = is_string($view['login_url'] ?? null) ? $view['login_url'] : './login';
if (!preg_match('~^(?:https?://[^\s]+|\.?\.?/[^\s]*|/[^/\s][^\s]*)$~i', $loginUrl)) $loginUrl = './login';
$titles = [
    'welcome' => 'Подтвердим, что сайт ваш',
    'requirements' => 'Подготовим хостинг к работе',
    'database' => 'Подключим базу данных',
    'administrator' => 'Создайте свой доступ',
    'review' => 'Проверьте перед установкой',
    'success' => 'Система готова к работе',
    'locked' => 'Установщик закрыт',
];
$descriptions = [
    'welcome' => 'Скачайте готовый файл и загрузите его на хостинг. Так мы проверим, что установку запускает владелец сайта. Ключи и команды вводить не нужно.',
    'requirements' => 'Проверим версию PHP, расширения и доступ к нужным папкам. Если что-то нужно изменить, рядом будет подсказка.',
    'database' => 'Сначала создайте пустую базу и пользователя в панели хостинга. Затем перенесите сюда выданные параметры подключения.',
    'administrator' => 'Вы получите полный доступ к настройкам и пользователям. Для входа используется электронная почта.',
    'review' => 'Пароли здесь не показываются. Вернуться и изменить настройки можно до начала установки.',
    'success' => 'Войдите под своей электронной почтой и настройте компании, объекты и права сотрудников.',
    'locked' => 'Повторная установка недоступна. Это защищает существующую базу и настройки сайта.',
];
$installationFailed = $step === 'locked' && !empty($view['installation_failed']);
if ($installationFailed) {
    $titles['locked'] = 'Установка остановлена';
    $descriptions['locked'] = 'Автоматическое продолжение отключено, чтобы сохранить текущее состояние. Прочитайте сообщение ниже перед восстановлением.';
}
$renderChecks = static function (array $checks) use ($escape): void {
    $formatValue = static function ($value, string $label): string {
        if (!is_scalar($value)) return '';
        $text = trim((string)$value);
        if (in_array($label, ['upload_max_filesize', 'post_max_size', 'memory_limit'], true)) {
            if ($text === '-1') return 'Без ограничения';
            if (ctype_digit($text) && (float)$text >= 1024) {
                $number = (float)$text;
                foreach ([1073741824 => 'G', 1048576 => 'M', 1024 => 'K'] as $factor => $unit) {
                    if ($number >= $factor) return rtrim(rtrim(number_format($number / $factor, 2, '.', ''), '0'), '.') . $unit;
                }
            }
        }
        return $text;
    };
    $buckets = ['required' => [], 'recommended' => []];
    $passed = 0; $requiredFailed = 0; $recommendedFailed = 0; $total = 0;
    foreach ($checks as $check) {
        if (!is_array($check)) continue;
        $severity = (string)($check['severity'] ?? 'error');
        $required = array_key_exists('required', $check) ? (bool)$check['required'] : !in_array($severity, ['warning', 'recommendation', 'info'], true);
        $category = is_scalar($check['group'] ?? null) && trim((string)$check['group']) !== '' ? (string)$check['group'] : 'Общие проверки';
        $buckets[$required ? 'required' : 'recommended'][$category][] = $check;
        $total++;
        if (!empty($check['ok'])) $passed++; elseif ($required) $requiredFailed++; else $recommendedFailed++;
    }
    if (!$total) { ?>
      <p class="notice notice--info">Нажмите «Проверить и продолжить», чтобы проверить среду этого хостинга.</p>
    <?php return; } ?>
      <section class="requirements-summary<?= $requiredFailed ? ' requirements-summary--error' : '' ?>" aria-label="Итог проверки">
        <h2><?= $requiredFailed ? 'Есть требования, которые нужно исправить' : 'Обязательные проверки пройдены' ?></h2>
        <div class="requirements-totals"><span>Пройдено: <strong><?= $passed ?> из <?= $total ?></strong></span><span class="<?= $requiredFailed ? 'total--error' : '' ?>">Обязательных проблем: <strong><?= $requiredFailed ?></strong></span><span>Рекомендаций: <strong><?= $recommendedFailed ?></strong></span></div>
        <p><?= $requiredFailed ? 'Проблемные группы раскрыты ниже. Исправьте настройки и повторите проверку.' : ($recommendedFailed ? 'Можно продолжить. Рекомендации помогут настроить хостинг для стабильной работы.' : 'Можно продолжить. Полный список проверок доступен в свёрнутых группах ниже.') ?></p>
      </section>
      <?php foreach ($buckets as $kind => $categories): if (!$categories) continue; $recommended = $kind === 'recommended'; ?>
      <section class="requirements-group" aria-labelledby="requirements-<?= $kind ?>">
        <h2 id="requirements-<?= $kind ?>"><?= $recommended ? 'Рекомендации' : 'Обязательные требования' ?></h2>
        <?php foreach ($categories as $category => $group):
            $failed = array_filter($group, static fn(array $check): bool => empty($check['ok']));
            usort($group, static fn(array $a, array $b): int => (int)!empty($a['ok']) <=> (int)!empty($b['ok']));
        ?>
        <details class="requirements-bucket<?= $failed ? ' has-issues' : ' all-passed' ?>"<?= $failed ? ' open' : '' ?>>
          <summary><span class="bucket-title"><?= $escape($category) ?></span><span class="bucket-status"><?= $failed ? ($recommended ? 'Рекомендаций: ' : 'Исправить: ') . count($failed) : '✓ ' . count($group) . ' из ' . count($group) ?></span></summary>
          <div class="checks-list">
            <?php foreach ($group as $check):
                $ok = !empty($check['ok']); $label = is_scalar($check['label'] ?? null) ? (string)$check['label'] : 'Проверка среды';
                $current = $formatValue($check['current'] ?? null, $label); $expected = $formatValue($check['expected'] ?? null, $label);
                $detail = is_scalar($check['detail'] ?? null) ? trim((string)$check['detail']) : '';
                if ($detail !== '' && (in_array($detail, array_filter([$current, $expected, is_scalar($check['current'] ?? null) ? (string)$check['current'] : '', is_scalar($check['expected'] ?? null) ? (string)$check['expected'] : '']), true)
                    || ($ok && in_array($detail, ['Доступно', 'Доступна', 'Поддерживается', 'Проверена'], true)))) $detail = '';
            ?>
            <article class="check-row <?= $ok ? 'check-row--ok' : ($recommended ? 'check-row--warning' : 'check-row--error') ?>">
              <span class="check-symbol" aria-hidden="true"><?= $ok ? '✓' : ($recommended ? '!' : '×') ?></span>
              <div class="check-content"><div class="check-heading"><h3><?= $escape($label) ?></h3><span class="check-status"><?= $ok ? 'Готово' : ($recommended ? 'Рекомендация' : 'Нужно исправить') ?></span></div>
                <?php if ($current !== '' || $expected !== ''): ?><dl class="check-values"><?php if ($current !== ''): ?><div><dt>Сейчас</dt><dd><?= $escape($current) ?></dd></div><?php endif; ?><?php if ($expected !== ''): ?><div><dt>Нужно</dt><dd><?= $escape($expected) ?></dd></div><?php endif; ?></dl><?php endif; ?>
                <?php if ($detail !== ''): ?><p><?= $escape($detail) ?></p><?php endif; ?>
                <?php if (!$ok && !empty($check['remedy'])): ?><p class="check-remedy"><strong>Как исправить:</strong> <?= $escape($check['remedy']) ?></p><?php endif; ?>
              </div>
            </article>
            <?php endforeach; ?>
          </div>
        </details>
        <?php endforeach; ?>
      </section>
      <?php endforeach; ?>
<?php };

?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex, nofollow, noarchive">
  <meta name="color-scheme" content="light">
  <title><?= $escape($titles[$step]) ?> — установка PropuskCRM</title>
  <link rel="icon" type="image/svg+xml" href="assets/images/propuskcrm-mark.svg?v=<?= $assetVersion ?>">
  <link rel="stylesheet" href="assets/css/installer.css?v=<?= $assetVersion ?>">
  <script src="assets/js/installer.js?v=<?= $assetVersion ?>" defer></script>
</head>
<body>
<a class="skip-link" href="#installer-main">Перейти к установке</a>
<div class="installer-shell">
  <header class="installer-header">
    <div class="installer-brand">
      <img src="assets/images/propuskcrm-mark.svg?v=<?= $assetVersion ?>" width="46" height="46" alt="">
      <div><span class="brand-title">Пропуск<span class="brand-dot">.</span><span lang="en">CRM</span></span><span class="brand-caption">PropuskCRM · управление заявками и допусками</span></div>
    </div>
    <div class="installer-header-actions"><a class="installer-help-link" href="help.html" target="_blank" rel="noopener noreferrer">Руководство по CRM <span aria-hidden="true">↗</span></a><span class="version-badge">Установка <span class="nowrap">v<?= $version ?></span></span></div>
  </header>

  <div class="installer-card<?= $step === 'locked' ? ' installer-card--locked' : '' ?>">
    <?php if ($step !== 'locked'): ?>
    <aside class="installer-sidebar" aria-label="Ход установки">
      <p class="sidebar-eyebrow">Несколько простых шагов</p>
      <p class="mobile-progress">Шаг <?= $position + 1 ?> из <?= count($steps) ?> · <?= $escape($steps[$step]) ?></p>
      <ol class="installer-progress">
        <?php $index = 0; foreach ($steps as $key => $label): ?>
        <li class="<?= $index === $position ? 'is-current' : ($index < $position ? 'is-complete' : '') ?>"<?= $index === $position ? ' aria-current="step"' : '' ?>>
          <span class="step-marker" aria-hidden="true"><?= $index < $position ? '✓' : $index + 1 ?></span>
          <span class="step-label"><?= $escape($label) ?><?php if ($index < $position): ?><span class="sr-only"> — завершено</span><?php endif; ?></span>
        </li>
        <?php $index++; endforeach; ?>
      </ol>
      <img class="installer-illustration" src="assets/images/propuskcrm-identity.png?v=<?= $assetVersion ?>" width="240" height="240" alt="Сотрудник охраны у контрольно-пропускного пункта">
      <p class="sidebar-note">Всё в браузере.<br>Командная строка не понадобится.</p>
    </aside>
    <?php endif; ?>

    <main class="installer-main" id="installer-main" tabindex="-1">
      <div class="page-heading">
        <span class="section-label"><?= $step === 'locked' ? 'Доступ защищён' : ($step === 'success' ? 'Установка завершена' : 'Установка на ваш хостинг') ?></span>
        <h1><?= $escape($titles[$step]) ?></h1>
        <p class="lead"><?= $escape($descriptions[$step]) ?></p>
      </div>

      <?php if ($errors): ?>
      <section class="notice notice--error" role="alert" tabindex="-1" id="installer-errors" aria-labelledby="error-heading">
        <h2 id="error-heading"><?= $step === 'locked' ? 'Сообщение установщика' : 'Нужно исправить' ?></h2>
        <ul><?php foreach ($errors as $error): ?><li><?= $escape($error) ?></li><?php endforeach; ?></ul>
        <?php if ($step !== 'locked'): ?><p>Безопасные значения сохранены. Пароли при необходимости введите заново.</p><?php endif; ?>
      </section>
      <?php endif; ?>
      <?php if ($step !== 'locked' && !empty($view['message'])): ?>
      <p class="notice notice--info"><?= $escape($view['message']) ?></p>
      <?php endif; ?>
      <?php if ($step !== 'locked' && $info): ?>
      <ul class="notice notice--info"><?php foreach ($info as $item): ?><li><?= $escape($item) ?></li><?php endforeach; ?></ul>
      <?php endif; ?>

      <?php if (in_array($step, ['database', 'administrator', 'review'], true) && $checks):
          $failedChecks = array_filter($checks, static fn($check): bool => is_array($check) && empty($check['ok']) && (!array_key_exists('required', $check) || !empty($check['required'])));
      ?>
      <details class="help-details check-results"<?= $failedChecks ? ' open' : '' ?>>
        <summary><?= $failedChecks ? 'Исправьте требования перед продолжением' : 'Результаты проверки хостинга и базы' ?></summary>
        <?php $renderChecks($checks); ?>
      </details>
      <?php endif; ?>

      <?php if ($step === 'welcome'): ?>
      <ol class="ownership-instructions owner-simple">
        <li><strong>Скачайте готовый файл</strong><p class="field-hint">Файл называется <code>installer-key.php</code>. Сохраните его как есть, без изменений.</p><button class="button button--primary" type="button" data-download-installer-key data-download-source="owner-key-file">Скачать installer-key.php <span aria-hidden="true">↓</span></button><p class="field-hint" role="status" aria-live="polite" data-download-status></p></li>
        <li><strong>Загрузите его в папку config на хостинге</strong><p class="field-hint">Откройте файловый менеджер в панели хостинга → папку вашего сайта → <code>config</code> → «Загрузить». Выберите скачанный файл. Также можно использовать FTP.</p><p class="owner-destination">Должно получиться: <code>config/installer-key.php</code></p></li>
        <li><strong>Вернитесь сюда и нажмите проверку</strong><p class="field-hint">Мы проверим файл. База и рабочие данные на этом шаге не изменяются.</p></li>
      </ol>
      <form method="post" class="installer-form" autocomplete="off">
        <input type="hidden" name="csrf" value="<?= $csrf ?>"><input type="hidden" name="action" value="unlock"><input type="hidden" name="setup_key" value="<?= $escape($challenge) ?>">
        <div class="form-actions"><button type="submit" class="button button--primary">Файл загружен — проверить <span aria-hidden="true">→</span></button></div>
      </form>
      <details class="help-details owner-fallback"><summary>Скачивание не работает? Создать файл вручную</summary><p>В файловом менеджере откройте папку <code>config</code>, создайте файл <code>installer-key.php</code> и вставьте в него весь текст ниже. Сохраните файл и нажмите «Файл загружен — проверить».</p><label class="sr-only" for="owner-key-file">Содержимое файла config/installer-key.php</label><textarea class="code-field" id="owner-key-file" rows="3" readonly spellcheck="false" autocomplete="off"><?= $escape($keyFile) ?></textarea><div class="copy-row"><button class="button button--subtle button--small" type="button" data-copy-target="owner-key-file">Скопировать текст файла</button><span class="copy-status field-hint" role="status" aria-live="polite"></span></div></details>
      <noscript><p class="notice notice--info">Для скачивания готового файла нужен JavaScript. Вы можете создать файл вручную по инструкции выше; проверка работает и без JavaScript.</p></noscript>
      <p class="privacy-note">Файл одноразовый и относится к этой установке. Не используйте файл из другой вкладки или старой сессии. До проверки владельца сведения о сервере и подключение к базе недоступны посетителям.</p>

      <?php elseif ($step === 'requirements'): ?>
      <?php $renderChecks($checks); ?>
      <details class="help-details"><summary>Где изменить PHP и права папок</summary><p>В панели хостинга откройте настройки PHP для этого сайта: выберите нужную версию, включите перечисленные расширения и сохраните изменения. Если настройка недоступна, передайте сообщение из проверки поддержке хостинга.</p><p>Обычно мастер сам подбирает приватную папку вне сайта. Если хостинг не разрешает такой вариант, на следующем шаге можно явно выбрать защищённую папку сайта с проверкой доступа по HTTP. Для ручного внешнего пути используйте папку, принадлежащую вашему пользователю хостинга. Права <code>0700</code> подходят, если PHP работает от этого же пользователя. Установщик проверит запись; он не может сменить владельца файлов. Не выставляйте права <code>777</code>.</p><p>Выключенный <code>output_buffering</code> в php.ini сам по себе не мешает работе, если программная буферизация вывода доступна. Решение показывается в проверке.</p></details>
      <form method="post" class="form-actions"><input type="hidden" name="csrf" value="<?= $csrf ?>"><input type="hidden" name="action" value="check"><button type="submit" class="button button--primary">Проверить и продолжить <span aria-hidden="true">→</span></button></form>

      <?php elseif ($step === 'database'): ?>
      <?php $storageMode = $value('storage_mode', 'auto'); if (!in_array($storageMode, ['auto', 'inside', 'external'], true)) $storageMode = 'auto'; ?>
      <form method="post" class="installer-form" autocomplete="off">
        <input type="hidden" name="csrf" value="<?= $csrf ?>"><input type="hidden" name="action" value="database">
        <fieldset><legend>База из панели хостинга</legend>
          <p class="field-hint database-intro">В панели хостинга откройте «Базы данных» → создайте пустую базу и пользователя → скопируйте их данные сюда. Пользователю нужен доступ к этой базе.</p>
          <div class="field"><label for="db-name">Имя базы данных <span class="required-mark" aria-hidden="true">*</span></label><input id="db-name" name="db_name" value="<?= $escape($value('db_name')) ?>" required maxlength="64" spellcheck="false" autocapitalize="off" aria-describedby="db-name-hint"><p class="field-hint" id="db-name-hint">Точное имя из панели, включая префикс аккаунта, если он есть.</p></div>
          <div class="field"><label for="db-user">Пользователь базы данных <span class="required-mark" aria-hidden="true">*</span></label><input id="db-user" name="db_user" value="<?= $escape($value('db_user')) ?>" required maxlength="128" spellcheck="false" autocapitalize="off" autocomplete="off" aria-describedby="db-user-hint"><p class="field-hint" id="db-user-hint">Отдельный пользователь MySQL. Это не email для входа в CRM.</p></div>
          <div class="field"><label for="db-pass">Пароль пользователя базы</label><div class="password-control"><input id="db-pass" name="db_pass" type="password" autocomplete="new-password" aria-describedby="db-pass-hint"><button type="button" class="password-toggle" data-toggle-password="db-pass" aria-controls="db-pass" aria-pressed="false" aria-label="Показать пароль базы данных">Показать</button></div><p class="field-hint" id="db-pass-hint">Пароль из панели хостинга. Если возвращаетесь на этот шаг, оставьте поле пустым, чтобы сохранить ранее проверенный пароль.</p></div>
          <div class="field"><label for="db-host">Сервер базы данных <span class="required-mark" aria-hidden="true">*</span></label><input id="db-host" name="db_host" value="<?= $escape($value('db_host', 'localhost')) ?>" required maxlength="255" spellcheck="false" autocapitalize="off" aria-describedby="db-host-hint"><p class="field-hint" id="db-host-hint">Обычно <code>localhost</code> — можно оставить. Если панель хостинга указала другой сервер, замените его.</p></div>
        </fieldset>
        <fieldset class="storage-options"><legend>Где хранить документы</legend><p class="field-hint storage-intro">Обычно достаточно первого варианта. Полный путь вводить не нужно.</p>
          <label class="storage-choice" for="storage-auto"><input id="storage-auto" name="storage_mode" type="radio" value="auto"<?= $storageMode === 'auto' ? ' checked' : '' ?> aria-describedby="storage-auto-hint"><span><strong>Автоматически вне папки сайта <span class="recommended-tag">Рекомендуется</span></strong><span class="option-description" id="storage-auto-hint">Установщик сам выберет приватную папку. Если хостинг не разрешит её создать, вы увидите понятную подсказку и сможете выбрать вариант ниже.</span></span></label>
          <label class="storage-choice" for="storage-inside"><input id="storage-inside" name="storage_mode" type="radio" value="inside"<?= $storageMode === 'inside' ? ' checked' : '' ?> aria-describedby="storage-inside-hint"><span><strong>В защищённой папке сайта</strong><span class="option-description" id="storage-inside-hint">Если хостинг не даёт доступ к папке вне сайта. Мастер создаст защиту и проверит по HTTP, что приватные файлы недоступны посетителям. Если проверка не пройдёт, установка не продолжится.</span></span></label>
          <details class="help-details storage-advanced"<?= $storageMode === 'external' ? ' open' : '' ?>><summary>Дополнительно: указать внешний путь вручную</summary><label class="storage-choice" for="storage-external"><input id="storage-external" name="storage_mode" type="radio" value="external"<?= $storageMode === 'external' ? ' checked' : '' ?> aria-describedby="storage-external-hint"><span><strong>Моя внешняя папка</strong><span class="option-description" id="storage-external-hint">Для администратора, которому известны полный путь и права хостинга.</span></span></label><div class="field storage-external-path" data-storage-external><label for="storage-dir">Полный путь к новой приватной папке</label><input id="storage-dir" name="storage_dir" value="<?= $escape($storageMode === 'external' ? $value('storage_dir') : '') ?>" maxlength="4096" spellcheck="false" autocapitalize="off" aria-describedby="storage-dir-hint"><p class="field-hint" id="storage-dir-hint">Заполняется только для варианта «Моя внешняя папка». Папка должна быть вне публичной директории сайта. Не используйте 777; права и доступ проверит мастер.</p></div></details>
        </fieldset>
        <details class="help-details database-advanced"<?= $errors ? ' open' : '' ?>><summary>Дополнительные настройки сайта и базы</summary><p class="field-hint">Готовые значения обычно подходят. При необходимости измените их до проверки подключения.</p>
          <div class="field"><label for="app-url">Адрес сайта</label><input id="app-url" name="app_url" type="url" value="<?= $escape($value('app_url')) ?>" required maxlength="2048" placeholder="https://example.ru" spellcheck="false" autocapitalize="off" aria-describedby="app-url-hint"><p class="field-hint" id="app-url-hint">Полный HTTPS-адрес без подпапки и параметров. Определён автоматически; проверьте, что это адрес вашего сайта.</p></div>
          <div class="field"><label for="db-port">Порт базы данных</label><input id="db-port" name="db_port" type="number" value="<?= $escape($value('db_port', '3306')) ?>" required min="1" max="65535" inputmode="numeric"><p class="field-hint">Обычно 3306. Меняйте только по данным панели хостинга.</p></div>
          <div class="field"><label for="timezone">Часовой пояс</label><input id="timezone" name="timezone" value="<?= $escape($value('timezone', 'Europe/Moscow')) ?>" list="timezone-examples" required maxlength="100" spellcheck="false" autocapitalize="off" aria-describedby="timezone-hint"><datalist id="timezone-examples"><option value="Europe/Moscow"><option value="Europe/Kaliningrad"><option value="Asia/Yekaterinburg"><option value="Asia/Novosibirsk"><option value="Asia/Vladivostok"><option value="UTC"></datalist><p class="field-hint" id="timezone-hint">Время заявок и событий КПП. По умолчанию Europe/Moscow; можно указать другой часовой пояс PHP.</p></div>
        </details>
        <div class="form-actions"><button type="submit" class="button button--primary">Проверить подключение <span aria-hidden="true">→</span></button><button type="submit" name="action" value="back" form="back-to-requirements" class="button button--secondary">Назад</button></div>
      </form>
      <form id="back-to-requirements" method="post"><input type="hidden" name="csrf" value="<?= $csrf ?>"><input type="hidden" name="target" value="requirements"></form>

      <?php elseif ($step === 'administrator'): ?>
      <form method="post" class="installer-form" data-admin-form autocomplete="off">
        <input type="hidden" name="csrf" value="<?= $csrf ?>"><input type="hidden" name="action" value="administrator">
        <div class="field"><label for="admin-name">Ваше имя <span class="required-mark" aria-hidden="true">*</span></label><input id="admin-name" name="admin_name" value="<?= $escape($value('admin_name')) ?>" required maxlength="255" autocomplete="name"></div>
        <div class="field"><label for="admin-email">Электронная почта — логин <span class="required-mark" aria-hidden="true">*</span></label><input id="admin-email" name="admin_email" type="email" value="<?= $escape($value('admin_email')) ?>" required maxlength="100" autocomplete="username" spellcheck="false" autocapitalize="off" aria-describedby="admin-email-hint"><p class="field-hint" id="admin-email-hint">Укажите свой адрес. Отдельное имя пользователя для входа не требуется.</p></div>
        <div class="field"><label for="admin-password">Пароль администратора <span class="required-mark" aria-hidden="true">*</span></label><div class="password-control"><input id="admin-password" name="admin_password" type="password" required minlength="12" maxlength="72" autocomplete="new-password" aria-describedby="admin-password-hint"><button type="button" class="password-toggle" data-toggle-password="admin-password" aria-controls="admin-password" aria-pressed="false" aria-label="Показать пароль администратора">Показать</button></div><p class="field-hint" id="admin-password-hint">Не менее 12 символов, максимум 72 байта UTF-8. Используйте длинную уникальную фразу или пароль из менеджера паролей. Кириллический символ обычно занимает 2 байта.</p></div>
        <div class="field"><label for="admin-password-confirm">Повторите пароль <span class="required-mark" aria-hidden="true">*</span></label><div class="password-control"><input id="admin-password-confirm" name="admin_password_confirm" type="password" required minlength="12" maxlength="72" autocomplete="new-password" aria-describedby="admin-confirm-hint"><button type="button" class="password-toggle" data-toggle-password="admin-password-confirm" aria-controls="admin-password-confirm" aria-pressed="false" aria-label="Показать повтор пароля">Показать</button></div><p class="field-hint" id="admin-confirm-hint">Сохраните пароль в надёжном месте. На следующих шагах он не будет показан.</p></div>
        <div class="form-actions"><button type="submit" class="button button--primary">Далее <span aria-hidden="true">→</span></button><button type="submit" name="action" value="back" form="back-to-database" class="button button--secondary">Назад</button></div>
      </form>
      <form id="back-to-database" method="post"><input type="hidden" name="csrf" value="<?= $csrf ?>"><input type="hidden" name="target" value="database"></form>

      <?php elseif ($step === 'review'): ?>
      <dl class="review-summary">
        <div><dt>Сайт</dt><dd><?= $escape($value('app_url')) ?></dd></div>
        <div><dt>База данных</dt><dd><?= $escape($value('db_name')) ?> <span class="summary-secondary">на <?= $escape($value('db_host')) ?>:<?= $escape($value('db_port', '3306')) ?></span></dd></div>
        <div><dt>Пользователь базы</dt><dd><?= $escape($value('db_user')) ?></dd></div>
        <?php $selectedStorageMode = $value('storage_selected_mode', $value('storage_mode') === 'inside' ? 'inside' : 'external'); $selectedStoragePath = $value('storage_selected_path', $value('storage_dir')); ?>
        <div><dt>Хранилище</dt><dd><?= $selectedStorageMode === 'inside' ? 'Защищённая папка сайта' : ($value('storage_mode', 'auto') === 'auto' ? 'Внешняя папка · выбрана автоматически' : 'Внешняя папка · указана вручную') ?><code class="storage-review-path"><?= $escape($selectedStoragePath) ?></code><?php if ($selectedStorageMode === 'inside'): ?><span class="summary-secondary"><?= !empty($values['storage_http_verified']) ? 'HTTP-проверки запрета доступа пройдены.' : 'Перед установкой обязательна HTTP-проверка запрета доступа.' ?></span><?php endif; ?><?php if ($value('storage_notice') !== ''): ?><span class="summary-secondary"><?= $escape($value('storage_notice')) ?></span><?php endif; ?></dd></div>
        <div><dt>Часовой пояс</dt><dd><?= $escape($value('timezone')) ?></dd></div>
        <div><dt>Администратор</dt><dd><?= $escape($value('admin_name')) ?><span class="summary-secondary"><?= $escape($value('admin_email')) ?> — логин</span></dd></div>
      </dl>
      <form method="post" class="installer-form" data-install-form>
        <input type="hidden" name="csrf" value="<?= $csrf ?>"><input type="hidden" name="action" value="install">
        <fieldset><legend>С какими данными начать</legend>
          <div class="clean-default"><span class="clean-badge">По умолчанию</span><h3>Чистая система</h3><p>Только ваш администратор. Вы сами добавите компании, сотрудников и первые заявки.</p></div>
          <label class="option-card" for="seed-demo"><input id="seed-demo" name="seed_demo" type="checkbox" value="1"<?= !empty($values['seed_demo']) ? ' checked' : '' ?> aria-describedby="seed-demo-hint"><span><strong>Добавить учебные данные</strong><span id="seed-demo-hint" class="option-description">Две компании с обычными вымышленными ФИО, машинами и документами: по 280 заявок и 140 пропусков, все статусы и пользователи пяти ролей в каждой компании. Их можно изменять и удалять. Это учебная рабочая копия, а не публичное демо только для чтения. У вашего администратора сохранится полный доступ; уникальные учебные пароли появятся после установки.</span></span></label>
        </fieldset>
        <fieldset><legend>Завершение установки</legend>
          <label class="option-card" for="delete-installer"><input id="delete-installer" name="delete_installer" type="checkbox" value="1"<?= !array_key_exists('delete_installer', $values) || !empty($values['delete_installer']) ? ' checked' : '' ?> aria-describedby="delete-installer-hint"><span><strong>Удалить установщик и одноразовый ключ</strong><span id="delete-installer-hint" class="option-description">Рекомендуется. Будут удалены только <code>install.php</code> и <code>config/installer-key.php</code>. Если хостинг не разрешит удаление, покажем инструкцию для файлового менеджера.</span></span></label>
        </fieldset>
        <p class="notice notice--warning">Установка создаст таблицы и сохранит конфигурацию сайта. Не закрывайте страницу, пока не появится результат.</p>
        <p class="submit-status" role="status" aria-live="polite" data-install-status></p>
        <div class="form-actions"><button type="submit" class="button button--primary" data-install-button><span data-button-label>Установить PropuskCRM</span><span aria-hidden="true">→</span></button><button type="submit" name="action" value="back" form="back-to-administrator" class="button button--secondary">Назад</button></div>
      </form>
      <form id="back-to-administrator" method="post"><input type="hidden" name="csrf" value="<?= $csrf ?>"><input type="hidden" name="target" value="administrator"></form>

      <?php elseif ($step === 'success'): ?>
      <div class="success-banner"><span class="success-icon" aria-hidden="true">✓</span><div><h2>Добро пожаловать в Пропуск.CRM</h2><p>Ваша установка готова. Начните с входа под своим администратором.</p></div></div>
      <dl class="review-summary"><div><dt>Ваш логин</dt><dd><?= $escape($value('admin_email')) ?></dd></div><div><dt>Пароль</dt><dd>Тот, который вы задали при установке</dd></div></dl>
      <?php $demoCredentials = is_array($view['demo_credentials'] ?? null) ? $view['demo_credentials'] : []; ?>
      <?php if ($demoCredentials): ?>
      <section class="training-credentials" aria-labelledby="training-heading"><h2 id="training-heading">Доступы для учебных ролей</h2><p>Сохраните их сейчас: эти уникальные пароли показываются только при завершении установки. Учебные данные можно редактировать. Для постоянной работы создайте реальные учётные записи и удалите ненужные примеры.</p>
        <?php foreach ($demoCredentials as $credentialIndex => $credential): if (!is_array($credential)) continue; $credentialId = 'training-password-' . (int)$credentialIndex; ?>
        <article class="credential-card"><h3><?= $escape($credential['label'] ?? 'Учебная учётная запись') ?></h3><dl><div><dt>Логин</dt><dd><?= $escape($credential['email'] ?? '') ?></dd></div></dl><label for="<?= $credentialId ?>">Пароль</label><div class="password-control"><input id="<?= $credentialId ?>" type="password" value="<?= $escape($credential['password'] ?? '') ?>" readonly autocomplete="off" spellcheck="false"><button type="button" class="password-toggle" data-toggle-password="<?= $credentialId ?>" aria-controls="<?= $credentialId ?>" aria-pressed="false" aria-label="Показать пароль учебной учётной записи <?= $escape($credential['email'] ?? '') ?>">Показать</button></div><div class="copy-row"><button type="button" class="button button--subtle button--small" data-copy-target="<?= $credentialId ?>">Скопировать пароль</button><span class="copy-status field-hint" role="status" aria-live="polite"></span></div></article>
        <?php endforeach; ?>
      </section>
      <?php endif; ?>
      <?php $installerDeleted = !empty($view['installer_deleted']); $keyDeleted = !empty($view['key_deleted']); ?>
      <section class="cleanup-panel" aria-labelledby="cleanup-heading"><h2 id="cleanup-heading">Завершите защиту сайта</h2><ul class="cleanup-list"><li><span class="cleanup-status<?= $installerDeleted ? ' is-ok' : '' ?>"><?= $installerDeleted ? '✓ Удалён' : '! Удалите вручную' ?></span><code>install.php</code></li><li><span class="cleanup-status<?= $keyDeleted ? ' is-ok' : '' ?>"><?= $keyDeleted ? '✓ Удалён' : '! Удалите вручную' ?></span><code>config/installer-key.php</code></li></ul>
        <?php if (!$installerDeleted || !$keyDeleted): ?><div class="notice notice--warning"><strong>Обязательно удалите оставшиеся файлы.</strong><p>Откройте файловый менеджер хостинга или FTP и удалите только отмеченные выше файлы из папки сайта. Это также нужно сделать, если автоматическое удаление было отключено. Настройки, базу данных, хранилище и папки приложения оставьте на месте.</p></div><?php else: ?><p class="field-hint">Установщик и одноразовый ключ удалены. Сохранённая установка защищена от повторного запуска.</p><?php endif; ?>
      </section>
      <div class="form-actions"><a class="button button--primary" href="<?= $escape($loginUrl) ?>">Открыть вход в систему <span aria-hidden="true">→</span></a></div>

      <?php else: ?>
      <?php if ($installationFailed): ?>
      <div class="locked-panel"><span class="lock-symbol" aria-hidden="true">&#128274;</span><p>Потребуется ручная проверка базы и конфигурации через панель хостинга или помощь специалиста. Сохраните текущее состояние базы и файлов перед восстановлением.</p><p class="field-hint">Не удаляйте блокировку установки и не запускайте установщик повторно поверх уже созданных таблиц. Сначала выполните проверку по сообщению выше.</p></div>
      <?php else: ?>
      <div class="locked-panel"><span class="lock-symbol" aria-hidden="true">&#128274;</span><p>Если вы уже установили PropuskCRM, откройте страницу входа. Для новой независимой установки используйте отдельную папку и пустую базу данных.</p><p class="field-hint">Оставшиеся <code>install.php</code> и <code>config/installer-key.php</code> удалите через файловый менеджер или FTP. Не удаляйте конфигурацию работающей системы.</p></div>
      <div class="form-actions"><a class="button button--primary" href="<?= $escape($loginUrl) ?>">Открыть вход в систему <span aria-hidden="true">→</span></a></div>
      <?php endif; ?>
      <?php endif; ?>
    </main>
  </div>
  <div class="installer-attribution"><?php if (function_exists('attribution_html')) echo attribution_html('installer'); ?></div>
</div>
</body>
</html>
