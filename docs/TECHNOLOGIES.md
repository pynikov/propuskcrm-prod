# Технологии и зависимости

Панель показывает основные технологии, а в полной таблице перечислены также обязательные расширения и вложенные зависимости. Composer и Node.js для обычной веб-установки не нужны: браузерные библиотеки уже включены в поставку.

<details>
<summary><strong>🧰 Технологии, версии и применение · 19 записей</strong></summary>

<table width="100%">
<thead><tr>
<th width="250" align="left">Технология</th>
<th width="250" align="left">Версия или статус</th>
<th width="500" align="left">Применение</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="25%">PHP</td><td align="left" valign="top" width="25%"><code>8.3+</code></td><td align="left" valign="top" width="50%">Сервер&shy;ное прило&shy;жение, сессии, проверки, загрузка и выдача файлов.</td></tr>
<tr><td align="left" valign="top" width="25%">MySQL /InnoDB</td><td align="left" valign="top" width="25%"><code>8.0+ /utf8mb4</code></td><td align="left" valign="top" width="50%">Таблицы, связи, подго&shy;товлен&shy;ные запросы, тран&shy;закции и блоки&shy;ровки.</td></tr>
<tr><td align="left" valign="top" width="25%">PDO MySQL</td><td align="left" valign="top" width="25%"><code>Расширение PHP</code></td><td align="left" valign="top" width="50%">Подклю&shy;чение к MySQL, пара&shy;метри&shy;зован&shy;ные запросы.</td></tr>
<tr><td align="left" valign="top" width="25%">mbstring</td><td align="left" valign="top" width="25%"><code>Расширение PHP</code></td><td align="left" valign="top" width="50%">UTF-8, ФИО и тексто&shy;вые границы.</td></tr>
<tr><td align="left" valign="top" width="25%">fileinfo</td><td align="left" valign="top" width="25%"><code>Расширение PHP</code></td><td align="left" valign="top" width="50%">Проверка MIME содер&shy;жимого PDF/JPEG/PNG.</td></tr>
<tr><td align="left" valign="top" width="25%">OpenSSL /DOM</td><td align="left" valign="top" width="25%"><code>Расширения PHP</code></td><td align="left" valign="top" width="50%">Подпись атрибу&shy;ции и проверка HTML-ответа.</td></tr>
<tr><td align="left" valign="top" width="25%">session, JSON, filter, hash, ctype</td><td align="left" valign="top" width="25%"><code>Расширения PHP</code></td><td align="left" valign="top" width="50%">Сессии, форматы, валида&shy;ция, хеширо&shy;вание.</td></tr>
<tr><td align="left" valign="top" width="25%">JavaScript</td><td align="left" valign="top" width="25%"><code>Браузерный код без сборки</code></td><td align="left" valign="top" width="50%">Формы заявок, таблицы, пост охраны, мастер и руко&shy;водство.</td></tr>
<tr><td align="left" valign="top" width="25%">HTML5 /CSS3</td><td align="left" valign="top" width="25%"><code>Формы и стили</code></td><td align="left" valign="top" width="50%">Адап&shy;тивный интер&shy;фейс кабине&shy;тов и входа.</td></tr>
<tr><td align="left" valign="top" width="25%">Bootstrap</td><td align="right" valign="top" width="25%"><code>5.3.2</code></td><td align="left" valign="top" width="50%">Локаль&shy;ная библио&shy;тека интер&shy;фейса.</td></tr>
<tr><td align="left" valign="top" width="25%">Bootstrap Icons</td><td align="right" valign="top" width="25%"><code>1.11.3</code></td><td align="left" valign="top" width="50%">Локаль&shy;ные иконки и шрифты.</td></tr>
<tr><td align="left" valign="top" width="25%">Popper</td><td align="left" valign="top" width="25%"><code>2.11.8, в Bootstrap bundle</code></td><td align="left" valign="top" width="50%">Позици&shy;ониро&shy;вание выпада&shy;ющих элемен&shy;тов.</td></tr>
<tr><td align="left" valign="top" width="25%">Nginx</td><td align="left" valign="top" width="25%"><code>Пример конфигурации в deploy/</code></td><td align="left" valign="top" width="50%">HTTPS, маршруты и доступ к служеб&shy;ным папкам.</td></tr>
<tr><td align="left" valign="top" width="25%">Apache</td><td align="left" valign="top" width="25%"><code>Совместимый хостинг PHP</code></td><td align="left" valign="top" width="50%">Rewrite и .htaccess, в том числе прове&shy;ряемое вну&shy;треннее храни&shy;лище.</td></tr>
<tr><td align="left" valign="top" width="25%">Linux</td><td align="left" valign="top" width="25%"><code>Серверная операционная система</code></td><td align="left" valign="top" width="50%">Файловые права, PHP-FPM и распи&shy;сание хостинга.</td></tr>
<tr><td align="left" valign="top" width="25%">Python3</td><td align="left" valign="top" width="25%"><code>Проверки исходников и документации</code></td><td align="left" valign="top" width="50%">Сверка схем, маршру&shy;тов, атрибу&shy;ции и доку&shy;мента&shy;ции; для web-уста&shy;новки не нужен.</td></tr>
<tr><td align="left" valign="top" width="25%">Node.js</td><td align="left" valign="top" width="25%"><code>Проверка JavaScript в CI</code></td><td align="left" valign="top" width="50%">Синтак&shy;сис брау&shy;зерных скриптов; для web-уста&shy;новки не нужен.</td></tr>
<tr><td align="left" valign="top" width="25%">Git /GitHub</td><td align="left" valign="top" width="25%"><code>Исходники и релизы</code></td><td align="left" valign="top" width="50%">Версии, файлы поставки и доку&shy;мента&shy;ция.</td></tr>
<tr><td align="left" valign="top" width="25%">GitHub Actions</td><td align="left" valign="top" width="25%"><code>Source checks /Documentation consistency</code></td><td align="left" valign="top" width="50%">Проверки опубли&shy;кован&shy;ного коммита.</td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>📚 Поставляемые библиотеки · 3 зависимости</strong></summary>

<table width="100%">
<thead><tr>
<th width="250" align="left">Библиотека</th>
<th width="250" align="left">Версия</th>
<th width="500" align="left">Размещение</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="25%">Bootstrap</td><td align="right" valign="top" width="25%">5.3.2</td><td align="left" valign="top" width="50%"><a href="../assets/vendor/bootstrap/bootstrap.min.css"><code>bootstrap.min.css</code></a> / <a href="../assets/vendor/bootstrap/bootstrap.bundle.min.js"><code>bootstrap.bundle.min.js</code></a></td></tr>
<tr><td align="left" valign="top" width="25%">Bootstrap Icons</td><td align="right" valign="top" width="25%">1.11.3</td><td align="left" valign="top" width="50%"><a href="../assets/vendor/bootstrap-icons/bootstrap-icons.min.css">bootstrap icons.min.css</a></td></tr>
<tr><td align="left" valign="top" width="25%">Popper</td><td align="right" valign="top" width="25%">2.11.8</td><td align="left" valign="top" width="50%">Включён в Bootstrap bundle; лицензия в<a href="../assets/vendor/bootstrap/POPPER-LICENSE"><code>POPPER-LICENSE</code></a></td></tr>
</tbody>
</table>

</details>

Логотипы — [Devicon](https://github.com/devicons/devicon/tree/54cfe13ac10eaa1ef817a343ab0a9437eb3c2e08), MIT. [Исходные SVG, лицензия и ссылки](assets/technology-logos). Все изображения панели локальные; она читабельна в светлой и тёмной теме. [Уведомления сторонних компонентов](../THIRD_PARTY_NOTICES.md).
