# База данных Пропуск.CRM 1.4.2

Чистая схема содержит 27 таблиц, 224 столбца и 54 физических внешних ключа. Источник — [database/schema.sql](../database/schema.sql). Имена и определения ниже получены из этой схемы; рабочие дампы и данные пользователей в репозиторий не включаются.

Состав таблиц включает связи ролей и разрешений, назначения на площадки и КПП, заявки, состав пропусков, события, вложения, уведомления и аудит. Полиморфные поля уведомлений и аудита связывают объекты логически; их нельзя считать дополнительными внешними ключами SQL.

<p align="center"><a href="assets/readme-er.svg"><img src="assets/readme-er.svg" width="1000" alt="Обзор основных связей базы: 12 из 27 таблиц"></a></p>

<table width="100%">
<thead><tr>
<th width="250" align="left">Таблица</th>
<th width="250" align="left">Столбцов</th>
<th width="500" align="left">Назначение</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="25%"><code>companies</code></td><td align="right" valign="top" width="25%">11</td><td align="left" valign="top" width="50%">Компании, рекви&shy;зиты, акти&shy;вность и настройки органи&shy;заций.</td></tr>
<tr><td align="left" valign="top" width="25%"><code>permissions</code></td><td align="right" valign="top" width="25%">4</td><td align="left" valign="top" width="50%">Справо&shy;чник разре&shy;шений на действия и разделы CRM.</td></tr>
<tr><td align="left" valign="top" width="25%"><code>auth_login_throttle</code></td><td align="right" valign="top" width="25%">5</td><td align="left" valign="top" width="50%">Серве&shy;рные лимиты попыток входа в рабочей устано&shy;вке.</td></tr>
<tr><td align="left" valign="top" width="25%"><code>branches</code></td><td align="right" valign="top" width="25%">7</td><td align="left" valign="top" width="50%">Площадки и филиалы компании с конта&shy;ктами и призна&shy;ком акти&shy;вности.</td></tr>
<tr><td align="left" valign="top" width="25%"><code>roles</code></td><td align="right" valign="top" width="25%">5</td><td align="left" valign="top" width="50%">Систе&shy;мные шаблоны и роли, прина&shy;длежа&shy;щие отде&shy;льным компа&shy;ниям.</td></tr>
<tr><td align="left" valign="top" width="25%"><code>system_settings</code></td><td align="right" valign="top" width="25%">4</td><td align="left" valign="top" width="50%">Параме&shy;тры платфо&shy;рмы и компаний, состоя&shy;ние устано&shy;вки и маркеры учебного набора.</td></tr>
<tr><td align="left" valign="top" width="25%"><code>visit_purposes</code></td><td align="right" valign="top" width="25%">4</td><td align="left" valign="top" width="50%">Справо&shy;чник целей визита.</td></tr>
<tr><td align="left" valign="top" width="25%"><code>buildings</code></td><td align="right" valign="top" width="25%">5</td><td align="left" valign="top" width="50%">Здания, относя&shy;щиеся к компании и площадке.</td></tr>
<tr><td align="left" valign="top" width="25%"><code>checkpoints</code></td><td align="right" valign="top" width="25%">7</td><td align="left" valign="top" width="50%">Пешехо&shy;дные, автомо&shy;бильные и комби&shy;нирова&shy;нные контро&shy;льно-пропу&shy;скные пункты.</td></tr>
<tr><td align="left" valign="top" width="25%"><code>role_permissions</code></td><td align="right" valign="top" width="25%">2</td><td align="left" valign="top" width="50%">Связь ролей с разре&shy;шениями.</td></tr>
<tr><td align="left" valign="top" width="25%"><code>users</code></td><td align="right" valign="top" width="25%">15</td><td align="left" valign="top" width="50%">Пользо&shy;ватели, защищё&shy;нные хеши паролей, роль, компания и данные сотру&shy;дника.</td></tr>
<tr><td align="left" valign="top" width="25%"><code>audit_log</code></td><td align="right" valign="top" width="25%">12</td><td align="left" valign="top" width="50%">Аудит действий с пользо&shy;вателем, компа&shy;нией и связа&shy;нным объектом.</td></tr>
<tr><td align="left" valign="top" width="25%"><code>notifications</code></td><td align="right" valign="top" width="25%">10</td><td align="left" valign="top" width="50%">Внутре&shy;нние уведо&shy;мления пользо&shy;вателей о заявках и пропу&shy;сках.</td></tr>
<tr><td align="left" valign="top" width="25%"><code>rooms</code></td><td align="right" valign="top" width="25%">5</td><td align="left" valign="top" width="50%">Помеще&shy;ния внутри зданий.</td></tr>
<tr><td align="left" valign="top" width="25%"><code>user_branch_access</code></td><td align="right" valign="top" width="25%">2</td><td align="left" valign="top" width="50%">Назна&shy;чения пользо&shy;вателей на досту&shy;пные площадки.</td></tr>
<tr><td align="left" valign="top" width="25%"><code>user_checkpoint_access</code></td><td align="right" valign="top" width="25%">2</td><td align="left" valign="top" width="50%">Назна&shy;чения сотру&shy;дников охраны на досту&shy;пные КПП.</td></tr>
<tr><td align="left" valign="top" width="25%"><code>pass_requests</code></td><td align="right" valign="top" width="25%">30</td><td align="left" valign="top" width="50%">Заявки на визит, прини&shy;мающий сотру&shy;дник, места назна&shy;чения, сроки и решения.</td></tr>
<tr><td align="left" valign="top" width="25%"><code>pass_request_comments</code></td><td align="right" valign="top" width="25%">5</td><td align="left" valign="top" width="50%">Комме&shy;нтарии к заявкам.</td></tr>
<tr><td align="left" valign="top" width="25%"><code>pass_request_files</code></td><td align="right" valign="top" width="25%">9</td><td align="left" valign="top" width="50%">Метада&shy;нные защищё&shy;нных вложений заявки и имена файлов в прива&shy;тном храни&shy;лище.</td></tr>
<tr><td align="left" valign="top" width="25%"><code>pass_request_history</code></td><td align="right" valign="top" width="25%">8</td><td align="left" valign="top" width="50%">История перехо&shy;дов заявки между стату&shy;сами и комме&shy;нтарии решений.</td></tr>
<tr><td align="left" valign="top" width="25%"><code>pass_request_visitors</code></td><td align="right" valign="top" width="25%">22</td><td align="left" valign="top" width="50%">Уча&shy;стники заявки, их органи&shy;зации, контакты и докуме&shy;нты.</td></tr>
<tr><td align="left" valign="top" width="25%"><code>passes</code></td><td align="right" valign="top" width="25%">18</td><td align="left" valign="top" width="50%">Выпуще&shy;нные пропуска, условия допуска, срок и состоя&shy;ние.</td></tr>
<tr><td align="left" valign="top" width="25%"><code>pass_request_vehicles</code></td><td align="right" valign="top" width="25%">12</td><td align="left" valign="top" width="50%">Автомо&shy;били заявки, водитель, прицеп, груз и приме&shy;чания.</td></tr>
<tr><td align="left" valign="top" width="25%"><code>pass_visitors</code></td><td align="right" valign="top" width="25%">2</td><td align="left" valign="top" width="50%">Состав посети&shy;телей, включё&shy;нных в выпуще&shy;нный пропуск.</td></tr>
<tr><td align="left" valign="top" width="25%"><code>pass_expiry_reminders</code></td><td align="right" valign="top" width="25%">4</td><td align="left" valign="top" width="50%">Учёт уже созда&shy;нных напоми&shy;наний об оконча&shy;нии пропу&shy;сков.</td></tr>
<tr><td align="left" valign="top" width="25%"><code>pass_events</code></td><td align="right" valign="top" width="25%">12</td><td align="left" valign="top" width="50%">Входы, выходы, въезды и выезды с указа&shy;нием КПП и сотру&shy;дника охраны.</td></tr>
<tr><td align="left" valign="top" width="25%"><code>pass_vehicles</code></td><td align="right" valign="top" width="25%">2</td><td align="left" valign="top" width="50%">Состав тра&shy;нспорта, включё&shy;нного в выпуще&shy;нный пропуск.</td></tr>
</tbody>
</table>

<details>
<summary><strong>💾 companies · 11 столбцов</strong></summary>

Компании, реквизиты, активность и настройки организаций.

<table width="100%">
<thead><tr>
<th width="330" align="left">Столбец</th>
<th width="670" align="left">Определение в чистой схеме</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="33%"><code>id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL AUTO_INCREMENT</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>name</code></td><td align="left" valign="top" width="67%"><code>varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>inn</code></td><td align="left" valign="top" width="67%"><code>varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>address</code></td><td align="left" valign="top" width="67%"><code>text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>phone</code></td><td align="left" valign="top" width="67%"><code>varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>email</code></td><td align="left" valign="top" width="67%"><code>varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>logo</code></td><td align="left" valign="top" width="67%"><code>varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>is_active</code></td><td align="left" valign="top" width="67%"><code>tinyint(1) DEFAULT &#x27;1&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>settings</code></td><td align="left" valign="top" width="67%"><code>longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>created_at</code></td><td align="left" valign="top" width="67%"><code>timestamp NULL DEFAULT CURRENT_TIMESTAMP</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>updated_at</code></td><td align="left" valign="top" width="67%"><code>timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>💾 permissions · 4 столбцов</strong></summary>

Справочник разрешений на действия и разделы CRM.

<table width="100%">
<thead><tr>
<th width="330" align="left">Столбец</th>
<th width="670" align="left">Определение в чистой схеме</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="33%"><code>id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL AUTO_INCREMENT</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>code</code></td><td align="left" valign="top" width="67%"><code>varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>name</code></td><td align="left" valign="top" width="67%"><code>varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>module</code></td><td align="left" valign="top" width="67%"><code>varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>💾 auth_login_throttle · 5 столбцов</strong></summary>

Серверные лимиты попыток входа в рабочей установке.

<table width="100%">
<thead><tr>
<th width="330" align="left">Столбец</th>
<th width="670" align="left">Определение в чистой схеме</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="33%"><code>bucket_key</code></td><td align="left" valign="top" width="67%"><code>CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>window_started</code></td><td align="left" valign="top" width="67%"><code>BIGINT UNSIGNED NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>attempts</code></td><td align="left" valign="top" width="67%"><code>INT UNSIGNED NOT NULL DEFAULT 0</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>blocked_until</code></td><td align="left" valign="top" width="67%"><code>BIGINT UNSIGNED NOT NULL DEFAULT 0</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>updated_at</code></td><td align="left" valign="top" width="67%"><code>BIGINT UNSIGNED NOT NULL</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>💾 branches · 7 столбцов</strong></summary>

Площадки и филиалы компании с контактами и признаком активности.

<table width="100%">
<thead><tr>
<th width="330" align="left">Столбец</th>
<th width="670" align="left">Определение в чистой схеме</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="33%"><code>id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL AUTO_INCREMENT</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>company_id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>name</code></td><td align="left" valign="top" width="67%"><code>varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>address</code></td><td align="left" valign="top" width="67%"><code>text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>phone</code></td><td align="left" valign="top" width="67%"><code>varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>is_active</code></td><td align="left" valign="top" width="67%"><code>tinyint(1) DEFAULT &#x27;1&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>created_at</code></td><td align="left" valign="top" width="67%"><code>timestamp NULL DEFAULT CURRENT_TIMESTAMP</code></td></tr>
</tbody>
</table>

<table width="100%">
<thead><tr>
<th width="250" align="left">Столбцы</th>
<th width="250" align="left">Связанная таблица</th>
<th width="500" align="left">Её столбцы</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="25%"><code>`company_id`</code></td><td align="left" valign="top" width="25%"><code>companies</code></td><td align="left" valign="top" width="50%"><code>`id`</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>💾 roles · 5 столбцов</strong></summary>

Системные шаблоны и роли, принадлежащие отдельным компаниям.

<table width="100%">
<thead><tr>
<th width="330" align="left">Столбец</th>
<th width="670" align="left">Определение в чистой схеме</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="33%"><code>id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL AUTO_INCREMENT</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>company_id</code></td><td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>code</code></td><td align="left" valign="top" width="67%"><code>varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>name</code></td><td align="left" valign="top" width="67%"><code>varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>is_system</code></td><td align="left" valign="top" width="67%"><code>tinyint(1) DEFAULT &#x27;0&#x27;</code></td></tr>
</tbody>
</table>

<table width="100%">
<thead><tr>
<th width="250" align="left">Столбцы</th>
<th width="250" align="left">Связанная таблица</th>
<th width="500" align="left">Её столбцы</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="25%"><code>`company_id`</code></td><td align="left" valign="top" width="25%"><code>companies</code></td><td align="left" valign="top" width="50%"><code>`id`</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>💾 system_settings · 4 столбцов</strong></summary>

Параметры платформы и компаний, состояние установки и маркеры учебного набора.

<table width="100%">
<thead><tr>
<th width="330" align="left">Столбец</th>
<th width="670" align="left">Определение в чистой схеме</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="33%"><code>id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL AUTO_INCREMENT</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>company_id</code></td><td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>setting_key</code></td><td align="left" valign="top" width="67%"><code>varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>setting_value</code></td><td align="left" valign="top" width="67%"><code>text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci</code></td></tr>
</tbody>
</table>

<table width="100%">
<thead><tr>
<th width="250" align="left">Столбцы</th>
<th width="250" align="left">Связанная таблица</th>
<th width="500" align="left">Её столбцы</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="25%"><code>`company_id`</code></td><td align="left" valign="top" width="25%"><code>companies</code></td><td align="left" valign="top" width="50%"><code>`id`</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>💾 visit_purposes · 4 столбцов</strong></summary>

Справочник целей визита.

<table width="100%">
<thead><tr>
<th width="330" align="left">Столбец</th>
<th width="670" align="left">Определение в чистой схеме</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="33%"><code>id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL AUTO_INCREMENT</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>company_id</code></td><td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>name</code></td><td align="left" valign="top" width="67%"><code>varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>is_active</code></td><td align="left" valign="top" width="67%"><code>tinyint(1) DEFAULT &#x27;1&#x27;</code></td></tr>
</tbody>
</table>

<table width="100%">
<thead><tr>
<th width="250" align="left">Столбцы</th>
<th width="250" align="left">Связанная таблица</th>
<th width="500" align="left">Её столбцы</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="25%"><code>`company_id`</code></td><td align="left" valign="top" width="25%"><code>companies</code></td><td align="left" valign="top" width="50%"><code>`id`</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>💾 buildings · 5 столбцов</strong></summary>

Здания, относящиеся к компании и площадке.

<table width="100%">
<thead><tr>
<th width="330" align="left">Столбец</th>
<th width="670" align="left">Определение в чистой схеме</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="33%"><code>id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL AUTO_INCREMENT</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>company_id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>branch_id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>name</code></td><td align="left" valign="top" width="67%"><code>varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>is_active</code></td><td align="left" valign="top" width="67%"><code>tinyint(1) DEFAULT &#x27;1&#x27;</code></td></tr>
</tbody>
</table>

<table width="100%">
<thead><tr>
<th width="250" align="left">Столбцы</th>
<th width="250" align="left">Связанная таблица</th>
<th width="500" align="left">Её столбцы</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="25%"><code>`company_id`</code></td><td align="left" valign="top" width="25%"><code>companies</code></td><td align="left" valign="top" width="50%"><code>`id`</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>`branch_id`</code></td><td align="left" valign="top" width="25%"><code>branches</code></td><td align="left" valign="top" width="50%"><code>`id`</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>💾 checkpoints · 7 столбцов</strong></summary>

Пешеходные, автомобильные и комбинированные контрольно-пропускные пункты.

<table width="100%">
<thead><tr>
<th width="330" align="left">Столбец</th>
<th width="670" align="left">Определение в чистой схеме</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="33%"><code>id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL AUTO_INCREMENT</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>company_id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>branch_id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>name</code></td><td align="left" valign="top" width="67%"><code>varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>type</code></td><td align="left" valign="top" width="67%"><code>enum(&#x27;pedestrian&#x27;,&#x27;vehicle&#x27;,&#x27;combined&#x27;) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT &#x27;combined&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>is_active</code></td><td align="left" valign="top" width="67%"><code>tinyint(1) DEFAULT &#x27;1&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>created_at</code></td><td align="left" valign="top" width="67%"><code>timestamp NULL DEFAULT CURRENT_TIMESTAMP</code></td></tr>
</tbody>
</table>

<table width="100%">
<thead><tr>
<th width="250" align="left">Столбцы</th>
<th width="250" align="left">Связанная таблица</th>
<th width="500" align="left">Её столбцы</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="25%"><code>`company_id`</code></td><td align="left" valign="top" width="25%"><code>companies</code></td><td align="left" valign="top" width="50%"><code>`id`</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>`branch_id`</code></td><td align="left" valign="top" width="25%"><code>branches</code></td><td align="left" valign="top" width="50%"><code>`id`</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>💾 role_permissions · 2 столбцов</strong></summary>

Связь ролей с разрешениями.

<table width="100%">
<thead><tr>
<th width="330" align="left">Столбец</th>
<th width="670" align="left">Определение в чистой схеме</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="33%"><code>role_id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>permission_id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL</code></td></tr>
</tbody>
</table>

<table width="100%">
<thead><tr>
<th width="250" align="left">Столбцы</th>
<th width="250" align="left">Связанная таблица</th>
<th width="500" align="left">Её столбцы</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="25%"><code>`role_id`</code></td><td align="left" valign="top" width="25%"><code>roles</code></td><td align="left" valign="top" width="50%"><code>`id`</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>`permission_id`</code></td><td align="left" valign="top" width="25%"><code>permissions</code></td><td align="left" valign="top" width="50%"><code>`id`</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>💾 users · 15 столбцов</strong></summary>

Пользователи, защищённые хеши паролей, роль, компания и данные сотрудника.

<table width="100%">
<thead><tr>
<th width="330" align="left">Столбец</th>
<th width="670" align="left">Определение в чистой схеме</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="33%"><code>id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL AUTO_INCREMENT</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>company_id</code></td><td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>role_id</code></td><td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>full_name</code></td><td align="left" valign="top" width="67%"><code>varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>email</code></td><td align="left" valign="top" width="67%"><code>varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>phone</code></td><td align="left" valign="top" width="67%"><code>varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>position</code></td><td align="left" valign="top" width="67%"><code>varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>department</code></td><td align="left" valign="top" width="67%"><code>varchar(180) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>employee_number</code></td><td align="left" valign="top" width="67%"><code>varchar(60) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>password_hash</code></td><td align="left" valign="top" width="67%"><code>varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>is_active</code></td><td align="left" valign="top" width="67%"><code>tinyint(1) DEFAULT &#x27;1&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>is_global_admin</code></td><td align="left" valign="top" width="67%"><code>tinyint(1) DEFAULT &#x27;0&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>last_login</code></td><td align="left" valign="top" width="67%"><code>timestamp NULL DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>created_at</code></td><td align="left" valign="top" width="67%"><code>timestamp NULL DEFAULT CURRENT_TIMESTAMP</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>updated_at</code></td><td align="left" valign="top" width="67%"><code>timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP</code></td></tr>
</tbody>
</table>

<table width="100%">
<thead><tr>
<th width="250" align="left">Столбцы</th>
<th width="250" align="left">Связанная таблица</th>
<th width="500" align="left">Её столбцы</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="25%"><code>`company_id`</code></td><td align="left" valign="top" width="25%"><code>companies</code></td><td align="left" valign="top" width="50%"><code>`id`</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>`role_id`</code></td><td align="left" valign="top" width="25%"><code>roles</code></td><td align="left" valign="top" width="50%"><code>`id`</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>💾 audit_log · 12 столбцов</strong></summary>

Аудит действий с пользователем, компанией и связанным объектом.

<table width="100%">
<thead><tr>
<th width="330" align="left">Столбец</th>
<th width="670" align="left">Определение в чистой схеме</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="33%"><code>id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL AUTO_INCREMENT</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>company_id</code></td><td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>user_id</code></td><td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>action</code></td><td align="left" valign="top" width="67%"><code>varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>entity_type</code></td><td align="left" valign="top" width="67%"><code>varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>entity_id</code></td><td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>old_value</code></td><td align="left" valign="top" width="67%"><code>longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>new_value</code></td><td align="left" valign="top" width="67%"><code>longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>ip_address</code></td><td align="left" valign="top" width="67%"><code>varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>user_agent</code></td><td align="left" valign="top" width="67%"><code>text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>comment</code></td><td align="left" valign="top" width="67%"><code>text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>created_at</code></td><td align="left" valign="top" width="67%"><code>timestamp NULL DEFAULT CURRENT_TIMESTAMP</code></td></tr>
</tbody>
</table>

<table width="100%">
<thead><tr>
<th width="250" align="left">Столбцы</th>
<th width="250" align="left">Связанная таблица</th>
<th width="500" align="left">Её столбцы</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="25%"><code>`user_id`</code></td><td align="left" valign="top" width="25%"><code>users</code></td><td align="left" valign="top" width="50%"><code>`id`</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>💾 notifications · 10 столбцов</strong></summary>

Внутренние уведомления пользователей о заявках и пропусках.

<table width="100%">
<thead><tr>
<th width="330" align="left">Столбец</th>
<th width="670" align="left">Определение в чистой схеме</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="33%"><code>id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL AUTO_INCREMENT</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>company_id</code></td><td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>user_id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>title</code></td><td align="left" valign="top" width="67%"><code>varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>body</code></td><td align="left" valign="top" width="67%"><code>text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>type</code></td><td align="left" valign="top" width="67%"><code>varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT &#x27;info&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>related_type</code></td><td align="left" valign="top" width="67%"><code>varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>related_id</code></td><td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>is_read</code></td><td align="left" valign="top" width="67%"><code>tinyint(1) DEFAULT &#x27;0&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>created_at</code></td><td align="left" valign="top" width="67%"><code>timestamp NULL DEFAULT CURRENT_TIMESTAMP</code></td></tr>
</tbody>
</table>

<table width="100%">
<thead><tr>
<th width="250" align="left">Столбцы</th>
<th width="250" align="left">Связанная таблица</th>
<th width="500" align="left">Её столбцы</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="25%"><code>`user_id`</code></td><td align="left" valign="top" width="25%"><code>users</code></td><td align="left" valign="top" width="50%"><code>`id`</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>💾 rooms · 5 столбцов</strong></summary>

Помещения внутри зданий.

<table width="100%">
<thead><tr>
<th width="330" align="left">Столбец</th>
<th width="670" align="left">Определение в чистой схеме</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="33%"><code>id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL AUTO_INCREMENT</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>building_id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>name</code></td><td align="left" valign="top" width="67%"><code>varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>floor</code></td><td align="left" valign="top" width="67%"><code>varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>is_active</code></td><td align="left" valign="top" width="67%"><code>tinyint(1) DEFAULT &#x27;1&#x27;</code></td></tr>
</tbody>
</table>

<table width="100%">
<thead><tr>
<th width="250" align="left">Столбцы</th>
<th width="250" align="left">Связанная таблица</th>
<th width="500" align="left">Её столбцы</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="25%"><code>`building_id`</code></td><td align="left" valign="top" width="25%"><code>buildings</code></td><td align="left" valign="top" width="50%"><code>`id`</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>💾 user_branch_access · 2 столбцов</strong></summary>

Назначения пользователей на доступные площадки.

<table width="100%">
<thead><tr>
<th width="330" align="left">Столбец</th>
<th width="670" align="left">Определение в чистой схеме</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="33%"><code>user_id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>branch_id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL</code></td></tr>
</tbody>
</table>

<table width="100%">
<thead><tr>
<th width="250" align="left">Столбцы</th>
<th width="250" align="left">Связанная таблица</th>
<th width="500" align="left">Её столбцы</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="25%"><code>`user_id`</code></td><td align="left" valign="top" width="25%"><code>users</code></td><td align="left" valign="top" width="50%"><code>`id`</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>`branch_id`</code></td><td align="left" valign="top" width="25%"><code>branches</code></td><td align="left" valign="top" width="50%"><code>`id`</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>💾 user_checkpoint_access · 2 столбцов</strong></summary>

Назначения сотрудников охраны на доступные КПП.

<table width="100%">
<thead><tr>
<th width="330" align="left">Столбец</th>
<th width="670" align="left">Определение в чистой схеме</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="33%"><code>user_id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>checkpoint_id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL</code></td></tr>
</tbody>
</table>

<table width="100%">
<thead><tr>
<th width="250" align="left">Столбцы</th>
<th width="250" align="left">Связанная таблица</th>
<th width="500" align="left">Её столбцы</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="25%"><code>`user_id`</code></td><td align="left" valign="top" width="25%"><code>users</code></td><td align="left" valign="top" width="50%"><code>`id`</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>`checkpoint_id`</code></td><td align="left" valign="top" width="25%"><code>checkpoints</code></td><td align="left" valign="top" width="50%"><code>`id`</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>💾 pass_requests · 30 столбцов</strong></summary>

Заявки на визит, принимающий сотрудник, места назначения, сроки и решения.

<table width="100%">
<thead><tr>
<th width="330" align="left">Столбец</th>
<th width="670" align="left">Определение в чистой схеме</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="33%"><code>id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL AUTO_INCREMENT</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>company_id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>branch_id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>checkpoint_id</code></td><td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>initiator_id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>approver_id</code></td><td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>request_number</code></td><td align="left" valign="top" width="67%"><code>varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>pass_type</code></td><td align="left" valign="top" width="67%"><code>enum(&#x27;single&#x27;,&#x27;multi&#x27;) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT &#x27;single&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>access_type</code></td><td align="left" valign="top" width="67%"><code>enum(&#x27;pedestrian&#x27;,&#x27;vehicle&#x27;,&#x27;combined&#x27;) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT &#x27;pedestrian&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>purpose</code></td><td align="left" valign="top" width="67%"><code>text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>host_employee_id</code></td><td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>host_employee_name</code></td><td align="left" valign="top" width="67%"><code>varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>host_employee_phone</code></td><td align="left" valign="top" width="67%"><code>varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>host_employee_position</code></td><td align="left" valign="top" width="67%"><code>varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>host_employee_department</code></td><td align="left" valign="top" width="67%"><code>varchar(180) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>building_id</code></td><td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>room_id</code></td><td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>destination_info</code></td><td align="left" valign="top" width="67%"><code>varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>date_from</code></td><td align="left" valign="top" width="67%"><code>date DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>date_to</code></td><td align="left" valign="top" width="67%"><code>date DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>time_from</code></td><td align="left" valign="top" width="67%"><code>time DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>time_to</code></td><td align="left" valign="top" width="67%"><code>time DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>status</code></td><td align="left" valign="top" width="67%"><code>enum(&#x27;draft&#x27;,&#x27;pending&#x27;,&#x27;revision&#x27;,&#x27;rejected&#x27;,&#x27;approved&#x27;,&#x27;cancelled&#x27;,&#x27;archived&#x27;) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT &#x27;draft&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>rejection_reason</code></td><td align="left" valign="top" width="67%"><code>text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>revision_comment</code></td><td align="left" valign="top" width="67%"><code>text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>additional_info</code></td><td align="left" valign="top" width="67%"><code>text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>created_at</code></td><td align="left" valign="top" width="67%"><code>timestamp NULL DEFAULT CURRENT_TIMESTAMP</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>updated_at</code></td><td align="left" valign="top" width="67%"><code>timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>submitted_at</code></td><td align="left" valign="top" width="67%"><code>timestamp NULL DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>approved_at</code></td><td align="left" valign="top" width="67%"><code>timestamp NULL DEFAULT NULL</code></td></tr>
</tbody>
</table>

<table width="100%">
<thead><tr>
<th width="250" align="left">Столбцы</th>
<th width="250" align="left">Связанная таблица</th>
<th width="500" align="left">Её столбцы</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="25%"><code>`host_employee_id`</code></td><td align="left" valign="top" width="25%"><code>users</code></td><td align="left" valign="top" width="50%"><code>`id`</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>`company_id`</code></td><td align="left" valign="top" width="25%"><code>companies</code></td><td align="left" valign="top" width="50%"><code>`id`</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>`branch_id`</code></td><td align="left" valign="top" width="25%"><code>branches</code></td><td align="left" valign="top" width="50%"><code>`id`</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>`checkpoint_id`</code></td><td align="left" valign="top" width="25%"><code>checkpoints</code></td><td align="left" valign="top" width="50%"><code>`id`</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>`initiator_id`</code></td><td align="left" valign="top" width="25%"><code>users</code></td><td align="left" valign="top" width="50%"><code>`id`</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>`approver_id`</code></td><td align="left" valign="top" width="25%"><code>users</code></td><td align="left" valign="top" width="50%"><code>`id`</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>`building_id`</code></td><td align="left" valign="top" width="25%"><code>buildings</code></td><td align="left" valign="top" width="50%"><code>`id`</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>`room_id`</code></td><td align="left" valign="top" width="25%"><code>rooms</code></td><td align="left" valign="top" width="50%"><code>`id`</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>💾 pass_request_comments · 5 столбцов</strong></summary>

Комментарии к заявкам.

<table width="100%">
<thead><tr>
<th width="330" align="left">Столбец</th>
<th width="670" align="left">Определение в чистой схеме</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="33%"><code>id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL AUTO_INCREMENT</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>request_id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>user_id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>comment</code></td><td align="left" valign="top" width="67%"><code>text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>created_at</code></td><td align="left" valign="top" width="67%"><code>timestamp NULL DEFAULT CURRENT_TIMESTAMP</code></td></tr>
</tbody>
</table>

<table width="100%">
<thead><tr>
<th width="250" align="left">Столбцы</th>
<th width="250" align="left">Связанная таблица</th>
<th width="500" align="left">Её столбцы</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="25%"><code>`request_id`</code></td><td align="left" valign="top" width="25%"><code>pass_requests</code></td><td align="left" valign="top" width="50%"><code>`id`</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>`user_id`</code></td><td align="left" valign="top" width="25%"><code>users</code></td><td align="left" valign="top" width="50%"><code>`id`</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>💾 pass_request_files · 9 столбцов</strong></summary>

Метаданные защищённых вложений заявки и имена файлов в приватном хранилище.

<table width="100%">
<thead><tr>
<th width="330" align="left">Столбец</th>
<th width="670" align="left">Определение в чистой схеме</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="33%"><code>id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL AUTO_INCREMENT</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>request_id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>user_id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>original_name</code></td><td align="left" valign="top" width="67%"><code>varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>stored_name</code></td><td align="left" valign="top" width="67%"><code>varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>file_size</code></td><td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>mime_type</code></td><td align="left" valign="top" width="67%"><code>varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>description</code></td><td align="left" valign="top" width="67%"><code>varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>created_at</code></td><td align="left" valign="top" width="67%"><code>timestamp NULL DEFAULT CURRENT_TIMESTAMP</code></td></tr>
</tbody>
</table>

<table width="100%">
<thead><tr>
<th width="250" align="left">Столбцы</th>
<th width="250" align="left">Связанная таблица</th>
<th width="500" align="left">Её столбцы</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="25%"><code>`request_id`</code></td><td align="left" valign="top" width="25%"><code>pass_requests</code></td><td align="left" valign="top" width="50%"><code>`id`</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>`user_id`</code></td><td align="left" valign="top" width="25%"><code>users</code></td><td align="left" valign="top" width="50%"><code>`id`</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>💾 pass_request_history · 8 столбцов</strong></summary>

История переходов заявки между статусами и комментарии решений.

<table width="100%">
<thead><tr>
<th width="330" align="left">Столбец</th>
<th width="670" align="left">Определение в чистой схеме</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="33%"><code>id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL AUTO_INCREMENT</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>request_id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>user_id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>action</code></td><td align="left" valign="top" width="67%"><code>varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>old_status</code></td><td align="left" valign="top" width="67%"><code>varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>new_status</code></td><td align="left" valign="top" width="67%"><code>varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>comment</code></td><td align="left" valign="top" width="67%"><code>text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>created_at</code></td><td align="left" valign="top" width="67%"><code>timestamp NULL DEFAULT CURRENT_TIMESTAMP</code></td></tr>
</tbody>
</table>

<table width="100%">
<thead><tr>
<th width="250" align="left">Столбцы</th>
<th width="250" align="left">Связанная таблица</th>
<th width="500" align="left">Её столбцы</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="25%"><code>`request_id`</code></td><td align="left" valign="top" width="25%"><code>pass_requests</code></td><td align="left" valign="top" width="50%"><code>`id`</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>`user_id`</code></td><td align="left" valign="top" width="25%"><code>users</code></td><td align="left" valign="top" width="50%"><code>`id`</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>💾 pass_request_visitors · 22 столбцов</strong></summary>

Участники заявки, их организации, контакты и документы.

<table width="100%">
<thead><tr>
<th width="330" align="left">Столбец</th>
<th width="670" align="left">Определение в чистой схеме</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="33%"><code>id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL AUTO_INCREMENT</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>request_id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>visitor_type</code></td><td align="left" valign="top" width="67%"><code>enum(&#x27;org_rep&#x27;,&#x27;individual&#x27;,&#x27;ip&#x27;,&#x27;driver&#x27;,&#x27;courier&#x27;,&#x27;contractor&#x27;,&#x27;other&#x27;) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT &#x27;org_rep&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>last_name</code></td><td align="left" valign="top" width="67%"><code>varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>first_name</code></td><td align="left" valign="top" width="67%"><code>varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>middle_name</code></td><td align="left" valign="top" width="67%"><code>varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>organization_name</code></td><td align="left" valign="top" width="67%"><code>varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>organization_inn</code></td><td align="left" valign="top" width="67%"><code>varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>position</code></td><td align="left" valign="top" width="67%"><code>varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>phone</code></td><td align="left" valign="top" width="67%"><code>varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>document_type</code></td><td align="left" valign="top" width="67%"><code>varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT &#x27;Паспорт РФ&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>document_name</code></td><td align="left" valign="top" width="67%"><code>varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>passport_series</code></td><td align="left" valign="top" width="67%"><code>varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>passport_number</code></td><td align="left" valign="top" width="67%"><code>varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>passport_issued_by</code></td><td align="left" valign="top" width="67%"><code>text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>passport_issue_date</code></td><td align="left" valign="top" width="67%"><code>date DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>passport_dept_code</code></td><td align="left" valign="top" width="67%"><code>varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>document_country</code></td><td align="left" valign="top" width="67%"><code>varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>document_expiry_date</code></td><td align="left" valign="top" width="67%"><code>date DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>document_categories</code></td><td align="left" valign="top" width="67%"><code>varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>birth_date</code></td><td align="left" valign="top" width="67%"><code>date DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>comment</code></td><td align="left" valign="top" width="67%"><code>text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci</code></td></tr>
</tbody>
</table>

<table width="100%">
<thead><tr>
<th width="250" align="left">Столбцы</th>
<th width="250" align="left">Связанная таблица</th>
<th width="500" align="left">Её столбцы</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="25%"><code>`request_id`</code></td><td align="left" valign="top" width="25%"><code>pass_requests</code></td><td align="left" valign="top" width="50%"><code>`id`</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>💾 passes · 18 столбцов</strong></summary>

Выпущенные пропуска, условия допуска, срок и состояние.

<table width="100%">
<thead><tr>
<th width="330" align="left">Столбец</th>
<th width="670" align="left">Определение в чистой схеме</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="33%"><code>id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL AUTO_INCREMENT</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>request_id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>company_id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>branch_id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>checkpoint_id</code></td><td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>pass_number</code></td><td align="left" valign="top" width="67%"><code>varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>pass_type</code></td><td align="left" valign="top" width="67%"><code>enum(&#x27;single&#x27;,&#x27;multi&#x27;) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT &#x27;single&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>access_type</code></td><td align="left" valign="top" width="67%"><code>enum(&#x27;pedestrian&#x27;,&#x27;vehicle&#x27;,&#x27;combined&#x27;) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT &#x27;pedestrian&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>date_from</code></td><td align="left" valign="top" width="67%"><code>date DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>date_to</code></td><td align="left" valign="top" width="67%"><code>date DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>time_from</code></td><td align="left" valign="top" width="67%"><code>time DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>time_to</code></td><td align="left" valign="top" width="67%"><code>time DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>status</code></td><td align="left" valign="top" width="67%"><code>enum(&#x27;active&#x27;,&#x27;expired&#x27;,&#x27;revoked&#x27;,&#x27;used&#x27;) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT &#x27;active&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>revoked_reason</code></td><td align="left" valign="top" width="67%"><code>text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>revoked_by</code></td><td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>revoked_at</code></td><td align="left" valign="top" width="67%"><code>timestamp NULL DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>created_at</code></td><td align="left" valign="top" width="67%"><code>timestamp NULL DEFAULT CURRENT_TIMESTAMP</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>updated_at</code></td><td align="left" valign="top" width="67%"><code>timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP</code></td></tr>
</tbody>
</table>

<table width="100%">
<thead><tr>
<th width="250" align="left">Столбцы</th>
<th width="250" align="left">Связанная таблица</th>
<th width="500" align="left">Её столбцы</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="25%"><code>`request_id`</code></td><td align="left" valign="top" width="25%"><code>pass_requests</code></td><td align="left" valign="top" width="50%"><code>`id`</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>`company_id`</code></td><td align="left" valign="top" width="25%"><code>companies</code></td><td align="left" valign="top" width="50%"><code>`id`</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>`branch_id`</code></td><td align="left" valign="top" width="25%"><code>branches</code></td><td align="left" valign="top" width="50%"><code>`id`</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>`checkpoint_id`</code></td><td align="left" valign="top" width="25%"><code>checkpoints</code></td><td align="left" valign="top" width="50%"><code>`id`</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>`revoked_by`</code></td><td align="left" valign="top" width="25%"><code>users</code></td><td align="left" valign="top" width="50%"><code>`id`</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>💾 pass_request_vehicles · 12 столбцов</strong></summary>

Автомобили заявки, водитель, прицеп, груз и примечания.

<table width="100%">
<thead><tr>
<th width="330" align="left">Столбец</th>
<th width="670" align="left">Определение в чистой схеме</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="33%"><code>id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL AUTO_INCREMENT</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>request_id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>driver_visitor_id</code></td><td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>plate_number</code></td><td align="left" valign="top" width="67%"><code>varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>vehicle_type</code></td><td align="left" valign="top" width="67%"><code>varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT &#x27;Легковой&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>brand</code></td><td align="left" valign="top" width="67%"><code>varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>model</code></td><td align="left" valign="top" width="67%"><code>varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>color</code></td><td align="left" valign="top" width="67%"><code>varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>trailer_number</code></td><td align="left" valign="top" width="67%"><code>varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>organization_name</code></td><td align="left" valign="top" width="67%"><code>varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>cargo_description</code></td><td align="left" valign="top" width="67%"><code>text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>comment</code></td><td align="left" valign="top" width="67%"><code>text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci</code></td></tr>
</tbody>
</table>

<table width="100%">
<thead><tr>
<th width="250" align="left">Столбцы</th>
<th width="250" align="left">Связанная таблица</th>
<th width="500" align="left">Её столбцы</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="25%"><code>`request_id`</code></td><td align="left" valign="top" width="25%"><code>pass_requests</code></td><td align="left" valign="top" width="50%"><code>`id`</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>`driver_visitor_id`</code></td><td align="left" valign="top" width="25%"><code>pass_request_visitors</code></td><td align="left" valign="top" width="50%"><code>`id`</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>💾 pass_visitors · 2 столбцов</strong></summary>

Состав посетителей, включённых в выпущенный пропуск.

<table width="100%">
<thead><tr>
<th width="330" align="left">Столбец</th>
<th width="670" align="left">Определение в чистой схеме</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="33%"><code>pass_id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>visitor_id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL</code></td></tr>
</tbody>
</table>

<table width="100%">
<thead><tr>
<th width="250" align="left">Столбцы</th>
<th width="250" align="left">Связанная таблица</th>
<th width="500" align="left">Её столбцы</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="25%"><code>`pass_id`</code></td><td align="left" valign="top" width="25%"><code>passes</code></td><td align="left" valign="top" width="50%"><code>`id`</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>`visitor_id`</code></td><td align="left" valign="top" width="25%"><code>pass_request_visitors</code></td><td align="left" valign="top" width="50%"><code>`id`</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>💾 pass_expiry_reminders · 4 столбцов</strong></summary>

Учёт уже созданных напоминаний об окончании пропусков.

<table width="100%">
<thead><tr>
<th width="330" align="left">Столбец</th>
<th width="670" align="left">Определение в чистой схеме</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="33%"><code>pass_id</code></td><td align="left" valign="top" width="67%"><code>INT NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>user_id</code></td><td align="left" valign="top" width="67%"><code>INT NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>expiry_date</code></td><td align="left" valign="top" width="67%"><code>DATE NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>created_at</code></td><td align="left" valign="top" width="67%"><code>TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP</code></td></tr>
</tbody>
</table>

<table width="100%">
<thead><tr>
<th width="250" align="left">Столбцы</th>
<th width="250" align="left">Связанная таблица</th>
<th width="500" align="left">Её столбцы</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="25%"><code>pass_id</code></td><td align="left" valign="top" width="25%"><code>passes</code></td><td align="left" valign="top" width="50%"><code>id</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>user_id</code></td><td align="left" valign="top" width="25%"><code>users</code></td><td align="left" valign="top" width="50%"><code>id</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>💾 pass_events · 12 столбцов</strong></summary>

Входы, выходы, въезды и выезды с указанием КПП и сотрудника охраны.

<table width="100%">
<thead><tr>
<th width="330" align="left">Столбец</th>
<th width="670" align="left">Определение в чистой схеме</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="33%"><code>id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL AUTO_INCREMENT</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>pass_id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>visitor_id</code></td><td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>vehicle_id</code></td><td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>company_id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>branch_id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>checkpoint_id</code></td><td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>event_type</code></td><td align="left" valign="top" width="67%"><code>enum(&#x27;visitor_entry&#x27;,&#x27;visitor_exit&#x27;,&#x27;vehicle_entry&#x27;,&#x27;vehicle_exit&#x27;,&#x27;manual_correction&#x27;) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>event_time</code></td><td align="left" valign="top" width="67%"><code>timestamp NULL DEFAULT CURRENT_TIMESTAMP</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>guard_user_id</code></td><td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>comment</code></td><td align="left" valign="top" width="67%"><code>text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>created_at</code></td><td align="left" valign="top" width="67%"><code>timestamp NULL DEFAULT CURRENT_TIMESTAMP</code></td></tr>
</tbody>
</table>

<table width="100%">
<thead><tr>
<th width="250" align="left">Столбцы</th>
<th width="250" align="left">Связанная таблица</th>
<th width="500" align="left">Её столбцы</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="25%"><code>`pass_id`</code></td><td align="left" valign="top" width="25%"><code>passes</code></td><td align="left" valign="top" width="50%"><code>`id`</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>`visitor_id`</code></td><td align="left" valign="top" width="25%"><code>pass_request_visitors</code></td><td align="left" valign="top" width="50%"><code>`id`</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>`vehicle_id`</code></td><td align="left" valign="top" width="25%"><code>pass_request_vehicles</code></td><td align="left" valign="top" width="50%"><code>`id`</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>`company_id`</code></td><td align="left" valign="top" width="25%"><code>companies</code></td><td align="left" valign="top" width="50%"><code>`id`</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>`branch_id`</code></td><td align="left" valign="top" width="25%"><code>branches</code></td><td align="left" valign="top" width="50%"><code>`id`</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>`checkpoint_id`</code></td><td align="left" valign="top" width="25%"><code>checkpoints</code></td><td align="left" valign="top" width="50%"><code>`id`</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>`guard_user_id`</code></td><td align="left" valign="top" width="25%"><code>users</code></td><td align="left" valign="top" width="50%"><code>`id`</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>💾 pass_vehicles · 2 столбцов</strong></summary>

Состав транспорта, включённого в выпущенный пропуск.

<table width="100%">
<thead><tr>
<th width="330" align="left">Столбец</th>
<th width="670" align="left">Определение в чистой схеме</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="33%"><code>pass_id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>vehicle_id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL</code></td></tr>
</tbody>
</table>

<table width="100%">
<thead><tr>
<th width="250" align="left">Столбцы</th>
<th width="250" align="left">Связанная таблица</th>
<th width="500" align="left">Её столбцы</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="25%"><code>`pass_id`</code></td><td align="left" valign="top" width="25%"><code>passes</code></td><td align="left" valign="top" width="50%"><code>`id`</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>`vehicle_id`</code></td><td align="left" valign="top" width="25%"><code>pass_request_vehicles</code></td><td align="left" valign="top" width="50%"><code>`id`</code></td></tr>
</tbody>
</table>

</details>
