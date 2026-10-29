# База данных Пропуск.CRM 1.4.1

Чистая схема содержит 27 таблиц, 224 столбца и 54 физических внешних ключа. Источник — [database/schema.sql](../database/schema.sql). Имена и определения ниже получены из этой схемы; рабочие дампы и данные пользователей в репозиторий не включаются.

Состав таблиц включает связи ролей и разрешений, назначения на площадки и КПП, заявки, состав пропусков, события, вложения, уведомления и аудит. Полиморфные поля уведомлений и аудита связывают объекты логически; их нельзя считать дополнительными внешними ключами SQL.

<p align="center"><a href="assets/readme-er.svg"><img src="assets/readme-er.svg" width="1000" alt="Обзор основных связей базы: 12 из 27 таблиц"></a></p>

<table width="100%">
<thead><tr>
<th align="left" width="270">Таблица</th>
<th align="left" width="100">Столбцов</th>
<th align="left" width="630">Назначение</th>
</tr></thead>
<tbody>
<tr><td><code>companies</code></td><td>11</td><td>Компании, реквизиты, активность и настройки организаций.</td></tr>
<tr><td><code>permissions</code></td><td>4</td><td>Справочник разрешений на действия и разделы CRM.</td></tr>
<tr><td><code>auth_login_throttle</code></td><td>5</td><td>Серверные лимиты попыток входа в рабочей установке.</td></tr>
<tr><td><code>branches</code></td><td>7</td><td>Площадки и филиалы компании с контактами и признаком активности.</td></tr>
<tr><td><code>roles</code></td><td>5</td><td>Системные шаблоны и роли, принадлежащие отдельным компаниям.</td></tr>
<tr><td><code>system_settings</code></td><td>4</td><td>Параметры платформы и компаний, состояние установки и маркеры учебного набора.</td></tr>
<tr><td><code>visit_purposes</code></td><td>4</td><td>Справочник целей визита.</td></tr>
<tr><td><code>buildings</code></td><td>5</td><td>Здания, относящиеся к компании и площадке.</td></tr>
<tr><td><code>checkpoints</code></td><td>7</td><td>Пешеходные, автомобильные и комбинированные контрольно-пропускные пункты.</td></tr>
<tr><td><code>role_permissions</code></td><td>2</td><td>Связь ролей с разрешениями.</td></tr>
<tr><td><code>users</code></td><td>15</td><td>Пользователи, защищённые хеши паролей, роль, компания и данные сотрудника.</td></tr>
<tr><td><code>audit_log</code></td><td>12</td><td>Аудит действий с пользователем, компанией и связанным объектом.</td></tr>
<tr><td><code>notifications</code></td><td>10</td><td>Внутренние уведомления пользователей о заявках и пропусках.</td></tr>
<tr><td><code>rooms</code></td><td>5</td><td>Помещения внутри зданий.</td></tr>
<tr><td><code>user_branch_access</code></td><td>2</td><td>Назначения пользователей на доступные площадки.</td></tr>
<tr><td><code>user_checkpoint_access</code></td><td>2</td><td>Назначения сотрудников охраны на доступные КПП.</td></tr>
<tr><td><code>pass_requests</code></td><td>30</td><td>Заявки на визит, принимающий сотрудник, места назначения, сроки и решения.</td></tr>
<tr><td><code>pass_request_comments</code></td><td>5</td><td>Комментарии к заявкам.</td></tr>
<tr><td><code>pass_request_files</code></td><td>9</td><td>Метаданные защищённых вложений заявки и имена файлов в приватном хранилище.</td></tr>
<tr><td><code>pass_request_history</code></td><td>8</td><td>История переходов заявки между статусами и комментарии решений.</td></tr>
<tr><td><code>pass_request_visitors</code></td><td>22</td><td>Участники заявки, их организации, контакты и документы.</td></tr>
<tr><td><code>passes</code></td><td>18</td><td>Выпущенные пропуска, условия допуска, срок и состояние.</td></tr>
<tr><td><code>pass_request_vehicles</code></td><td>12</td><td>Автомобили заявки, водитель, прицеп, груз и примечания.</td></tr>
<tr><td><code>pass_visitors</code></td><td>2</td><td>Состав посетителей, включённых в выпущенный пропуск.</td></tr>
<tr><td><code>pass_expiry_reminders</code></td><td>4</td><td>Учёт уже созданных напоминаний об окончании пропусков.</td></tr>
<tr><td><code>pass_events</code></td><td>12</td><td>Входы, выходы, въезды и выезды с указанием КПП и сотрудника охраны.</td></tr>
<tr><td><code>pass_vehicles</code></td><td>2</td><td>Состав транспорта, включённого в выпущенный пропуск.</td></tr>
</tbody>
</table>

<details>
<summary><strong>💾 companies · 11 столбцов</strong></summary>

Компании, реквизиты, активность и настройки организаций.

<table width="100%">
<thead><tr>
<th align="left" width="300">Столбец</th>
<th align="left" width="700">Определение в чистой схеме</th>
</tr></thead>
<tbody>
<tr><td><code>id</code></td><td><code>int NOT NULL AUTO_INCREMENT</code></td></tr>
<tr><td><code>name</code></td><td><code>varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL</code></td></tr>
<tr><td><code>inn</code></td><td><code>varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
<tr><td><code>address</code></td><td><code>text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci</code></td></tr>
<tr><td><code>phone</code></td><td><code>varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
<tr><td><code>email</code></td><td><code>varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
<tr><td><code>logo</code></td><td><code>varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
<tr><td><code>is_active</code></td><td><code>tinyint(1) DEFAULT &#x27;1&#x27;</code></td></tr>
<tr><td><code>settings</code></td><td><code>longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin</code></td></tr>
<tr><td><code>created_at</code></td><td><code>timestamp NULL DEFAULT CURRENT_TIMESTAMP</code></td></tr>
<tr><td><code>updated_at</code></td><td><code>timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>💾 permissions · 4 столбцов</strong></summary>

Справочник разрешений на действия и разделы CRM.

<table width="100%">
<thead><tr>
<th align="left" width="300">Столбец</th>
<th align="left" width="700">Определение в чистой схеме</th>
</tr></thead>
<tbody>
<tr><td><code>id</code></td><td><code>int NOT NULL AUTO_INCREMENT</code></td></tr>
<tr><td><code>code</code></td><td><code>varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL</code></td></tr>
<tr><td><code>name</code></td><td><code>varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL</code></td></tr>
<tr><td><code>module</code></td><td><code>varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>💾 auth_login_throttle · 5 столбцов</strong></summary>

Серверные лимиты попыток входа в рабочей установке.

<table width="100%">
<thead><tr>
<th align="left" width="300">Столбец</th>
<th align="left" width="700">Определение в чистой схеме</th>
</tr></thead>
<tbody>
<tr><td><code>bucket_key</code></td><td><code>CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL</code></td></tr>
<tr><td><code>window_started</code></td><td><code>BIGINT UNSIGNED NOT NULL</code></td></tr>
<tr><td><code>attempts</code></td><td><code>INT UNSIGNED NOT NULL DEFAULT 0</code></td></tr>
<tr><td><code>blocked_until</code></td><td><code>BIGINT UNSIGNED NOT NULL DEFAULT 0</code></td></tr>
<tr><td><code>updated_at</code></td><td><code>BIGINT UNSIGNED NOT NULL</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>💾 branches · 7 столбцов</strong></summary>

Площадки и филиалы компании с контактами и признаком активности.

<table width="100%">
<thead><tr>
<th align="left" width="300">Столбец</th>
<th align="left" width="700">Определение в чистой схеме</th>
</tr></thead>
<tbody>
<tr><td><code>id</code></td><td><code>int NOT NULL AUTO_INCREMENT</code></td></tr>
<tr><td><code>company_id</code></td><td><code>int NOT NULL</code></td></tr>
<tr><td><code>name</code></td><td><code>varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL</code></td></tr>
<tr><td><code>address</code></td><td><code>text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci</code></td></tr>
<tr><td><code>phone</code></td><td><code>varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
<tr><td><code>is_active</code></td><td><code>tinyint(1) DEFAULT &#x27;1&#x27;</code></td></tr>
<tr><td><code>created_at</code></td><td><code>timestamp NULL DEFAULT CURRENT_TIMESTAMP</code></td></tr>
</tbody>
</table>

<table width="100%">
<thead><tr>
<th align="left" width="330">Столбцы</th>
<th align="left" width="340">Связанная таблица</th>
<th align="left" width="330">Её столбцы</th>
</tr></thead>
<tbody>
<tr><td><code>`company_id`</code></td><td><code>companies</code></td><td><code>`id`</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>💾 roles · 5 столбцов</strong></summary>

Системные шаблоны и роли, принадлежащие отдельным компаниям.

<table width="100%">
<thead><tr>
<th align="left" width="300">Столбец</th>
<th align="left" width="700">Определение в чистой схеме</th>
</tr></thead>
<tbody>
<tr><td><code>id</code></td><td><code>int NOT NULL AUTO_INCREMENT</code></td></tr>
<tr><td><code>company_id</code></td><td><code>int DEFAULT NULL</code></td></tr>
<tr><td><code>code</code></td><td><code>varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL</code></td></tr>
<tr><td><code>name</code></td><td><code>varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL</code></td></tr>
<tr><td><code>is_system</code></td><td><code>tinyint(1) DEFAULT &#x27;0&#x27;</code></td></tr>
</tbody>
</table>

<table width="100%">
<thead><tr>
<th align="left" width="330">Столбцы</th>
<th align="left" width="340">Связанная таблица</th>
<th align="left" width="330">Её столбцы</th>
</tr></thead>
<tbody>
<tr><td><code>`company_id`</code></td><td><code>companies</code></td><td><code>`id`</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>💾 system_settings · 4 столбцов</strong></summary>

Параметры платформы и компаний, состояние установки и маркеры учебного набора.

<table width="100%">
<thead><tr>
<th align="left" width="300">Столбец</th>
<th align="left" width="700">Определение в чистой схеме</th>
</tr></thead>
<tbody>
<tr><td><code>id</code></td><td><code>int NOT NULL AUTO_INCREMENT</code></td></tr>
<tr><td><code>company_id</code></td><td><code>int DEFAULT NULL</code></td></tr>
<tr><td><code>setting_key</code></td><td><code>varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL</code></td></tr>
<tr><td><code>setting_value</code></td><td><code>text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci</code></td></tr>
</tbody>
</table>

<table width="100%">
<thead><tr>
<th align="left" width="330">Столбцы</th>
<th align="left" width="340">Связанная таблица</th>
<th align="left" width="330">Её столбцы</th>
</tr></thead>
<tbody>
<tr><td><code>`company_id`</code></td><td><code>companies</code></td><td><code>`id`</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>💾 visit_purposes · 4 столбцов</strong></summary>

Справочник целей визита.

<table width="100%">
<thead><tr>
<th align="left" width="300">Столбец</th>
<th align="left" width="700">Определение в чистой схеме</th>
</tr></thead>
<tbody>
<tr><td><code>id</code></td><td><code>int NOT NULL AUTO_INCREMENT</code></td></tr>
<tr><td><code>company_id</code></td><td><code>int DEFAULT NULL</code></td></tr>
<tr><td><code>name</code></td><td><code>varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL</code></td></tr>
<tr><td><code>is_active</code></td><td><code>tinyint(1) DEFAULT &#x27;1&#x27;</code></td></tr>
</tbody>
</table>

<table width="100%">
<thead><tr>
<th align="left" width="330">Столбцы</th>
<th align="left" width="340">Связанная таблица</th>
<th align="left" width="330">Её столбцы</th>
</tr></thead>
<tbody>
<tr><td><code>`company_id`</code></td><td><code>companies</code></td><td><code>`id`</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>💾 buildings · 5 столбцов</strong></summary>

Здания, относящиеся к компании и площадке.

<table width="100%">
<thead><tr>
<th align="left" width="300">Столбец</th>
<th align="left" width="700">Определение в чистой схеме</th>
</tr></thead>
<tbody>
<tr><td><code>id</code></td><td><code>int NOT NULL AUTO_INCREMENT</code></td></tr>
<tr><td><code>company_id</code></td><td><code>int NOT NULL</code></td></tr>
<tr><td><code>branch_id</code></td><td><code>int NOT NULL</code></td></tr>
<tr><td><code>name</code></td><td><code>varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL</code></td></tr>
<tr><td><code>is_active</code></td><td><code>tinyint(1) DEFAULT &#x27;1&#x27;</code></td></tr>
</tbody>
</table>

<table width="100%">
<thead><tr>
<th align="left" width="330">Столбцы</th>
<th align="left" width="340">Связанная таблица</th>
<th align="left" width="330">Её столбцы</th>
</tr></thead>
<tbody>
<tr><td><code>`company_id`</code></td><td><code>companies</code></td><td><code>`id`</code></td></tr>
<tr><td><code>`branch_id`</code></td><td><code>branches</code></td><td><code>`id`</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>💾 checkpoints · 7 столбцов</strong></summary>

Пешеходные, автомобильные и комбинированные контрольно-пропускные пункты.

<table width="100%">
<thead><tr>
<th align="left" width="300">Столбец</th>
<th align="left" width="700">Определение в чистой схеме</th>
</tr></thead>
<tbody>
<tr><td><code>id</code></td><td><code>int NOT NULL AUTO_INCREMENT</code></td></tr>
<tr><td><code>company_id</code></td><td><code>int NOT NULL</code></td></tr>
<tr><td><code>branch_id</code></td><td><code>int NOT NULL</code></td></tr>
<tr><td><code>name</code></td><td><code>varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL</code></td></tr>
<tr><td><code>type</code></td><td><code>enum(&#x27;pedestrian&#x27;,&#x27;vehicle&#x27;,&#x27;combined&#x27;) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT &#x27;combined&#x27;</code></td></tr>
<tr><td><code>is_active</code></td><td><code>tinyint(1) DEFAULT &#x27;1&#x27;</code></td></tr>
<tr><td><code>created_at</code></td><td><code>timestamp NULL DEFAULT CURRENT_TIMESTAMP</code></td></tr>
</tbody>
</table>

<table width="100%">
<thead><tr>
<th align="left" width="330">Столбцы</th>
<th align="left" width="340">Связанная таблица</th>
<th align="left" width="330">Её столбцы</th>
</tr></thead>
<tbody>
<tr><td><code>`company_id`</code></td><td><code>companies</code></td><td><code>`id`</code></td></tr>
<tr><td><code>`branch_id`</code></td><td><code>branches</code></td><td><code>`id`</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>💾 role_permissions · 2 столбцов</strong></summary>

Связь ролей с разрешениями.

<table width="100%">
<thead><tr>
<th align="left" width="300">Столбец</th>
<th align="left" width="700">Определение в чистой схеме</th>
</tr></thead>
<tbody>
<tr><td><code>role_id</code></td><td><code>int NOT NULL</code></td></tr>
<tr><td><code>permission_id</code></td><td><code>int NOT NULL</code></td></tr>
</tbody>
</table>

<table width="100%">
<thead><tr>
<th align="left" width="330">Столбцы</th>
<th align="left" width="340">Связанная таблица</th>
<th align="left" width="330">Её столбцы</th>
</tr></thead>
<tbody>
<tr><td><code>`role_id`</code></td><td><code>roles</code></td><td><code>`id`</code></td></tr>
<tr><td><code>`permission_id`</code></td><td><code>permissions</code></td><td><code>`id`</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>💾 users · 15 столбцов</strong></summary>

Пользователи, защищённые хеши паролей, роль, компания и данные сотрудника.

<table width="100%">
<thead><tr>
<th align="left" width="300">Столбец</th>
<th align="left" width="700">Определение в чистой схеме</th>
</tr></thead>
<tbody>
<tr><td><code>id</code></td><td><code>int NOT NULL AUTO_INCREMENT</code></td></tr>
<tr><td><code>company_id</code></td><td><code>int DEFAULT NULL</code></td></tr>
<tr><td><code>role_id</code></td><td><code>int DEFAULT NULL</code></td></tr>
<tr><td><code>full_name</code></td><td><code>varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL</code></td></tr>
<tr><td><code>email</code></td><td><code>varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL</code></td></tr>
<tr><td><code>phone</code></td><td><code>varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
<tr><td><code>position</code></td><td><code>varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
<tr><td><code>department</code></td><td><code>varchar(180) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
<tr><td><code>employee_number</code></td><td><code>varchar(60) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
<tr><td><code>password_hash</code></td><td><code>varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL</code></td></tr>
<tr><td><code>is_active</code></td><td><code>tinyint(1) DEFAULT &#x27;1&#x27;</code></td></tr>
<tr><td><code>is_global_admin</code></td><td><code>tinyint(1) DEFAULT &#x27;0&#x27;</code></td></tr>
<tr><td><code>last_login</code></td><td><code>timestamp NULL DEFAULT NULL</code></td></tr>
<tr><td><code>created_at</code></td><td><code>timestamp NULL DEFAULT CURRENT_TIMESTAMP</code></td></tr>
<tr><td><code>updated_at</code></td><td><code>timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP</code></td></tr>
</tbody>
</table>

<table width="100%">
<thead><tr>
<th align="left" width="330">Столбцы</th>
<th align="left" width="340">Связанная таблица</th>
<th align="left" width="330">Её столбцы</th>
</tr></thead>
<tbody>
<tr><td><code>`company_id`</code></td><td><code>companies</code></td><td><code>`id`</code></td></tr>
<tr><td><code>`role_id`</code></td><td><code>roles</code></td><td><code>`id`</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>💾 audit_log · 12 столбцов</strong></summary>

Аудит действий с пользователем, компанией и связанным объектом.

<table width="100%">
<thead><tr>
<th align="left" width="300">Столбец</th>
<th align="left" width="700">Определение в чистой схеме</th>
</tr></thead>
<tbody>
<tr><td><code>id</code></td><td><code>int NOT NULL AUTO_INCREMENT</code></td></tr>
<tr><td><code>company_id</code></td><td><code>int DEFAULT NULL</code></td></tr>
<tr><td><code>user_id</code></td><td><code>int DEFAULT NULL</code></td></tr>
<tr><td><code>action</code></td><td><code>varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL</code></td></tr>
<tr><td><code>entity_type</code></td><td><code>varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
<tr><td><code>entity_id</code></td><td><code>int DEFAULT NULL</code></td></tr>
<tr><td><code>old_value</code></td><td><code>longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin</code></td></tr>
<tr><td><code>new_value</code></td><td><code>longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin</code></td></tr>
<tr><td><code>ip_address</code></td><td><code>varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
<tr><td><code>user_agent</code></td><td><code>text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci</code></td></tr>
<tr><td><code>comment</code></td><td><code>text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci</code></td></tr>
<tr><td><code>created_at</code></td><td><code>timestamp NULL DEFAULT CURRENT_TIMESTAMP</code></td></tr>
</tbody>
</table>

<table width="100%">
<thead><tr>
<th align="left" width="330">Столбцы</th>
<th align="left" width="340">Связанная таблица</th>
<th align="left" width="330">Её столбцы</th>
</tr></thead>
<tbody>
<tr><td><code>`user_id`</code></td><td><code>users</code></td><td><code>`id`</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>💾 notifications · 10 столбцов</strong></summary>

Внутренние уведомления пользователей о заявках и пропусках.

<table width="100%">
<thead><tr>
<th align="left" width="300">Столбец</th>
<th align="left" width="700">Определение в чистой схеме</th>
</tr></thead>
<tbody>
<tr><td><code>id</code></td><td><code>int NOT NULL AUTO_INCREMENT</code></td></tr>
<tr><td><code>company_id</code></td><td><code>int DEFAULT NULL</code></td></tr>
<tr><td><code>user_id</code></td><td><code>int NOT NULL</code></td></tr>
<tr><td><code>title</code></td><td><code>varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL</code></td></tr>
<tr><td><code>body</code></td><td><code>text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci</code></td></tr>
<tr><td><code>type</code></td><td><code>varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT &#x27;info&#x27;</code></td></tr>
<tr><td><code>related_type</code></td><td><code>varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
<tr><td><code>related_id</code></td><td><code>int DEFAULT NULL</code></td></tr>
<tr><td><code>is_read</code></td><td><code>tinyint(1) DEFAULT &#x27;0&#x27;</code></td></tr>
<tr><td><code>created_at</code></td><td><code>timestamp NULL DEFAULT CURRENT_TIMESTAMP</code></td></tr>
</tbody>
</table>

<table width="100%">
<thead><tr>
<th align="left" width="330">Столбцы</th>
<th align="left" width="340">Связанная таблица</th>
<th align="left" width="330">Её столбцы</th>
</tr></thead>
<tbody>
<tr><td><code>`user_id`</code></td><td><code>users</code></td><td><code>`id`</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>💾 rooms · 5 столбцов</strong></summary>

Помещения внутри зданий.

<table width="100%">
<thead><tr>
<th align="left" width="300">Столбец</th>
<th align="left" width="700">Определение в чистой схеме</th>
</tr></thead>
<tbody>
<tr><td><code>id</code></td><td><code>int NOT NULL AUTO_INCREMENT</code></td></tr>
<tr><td><code>building_id</code></td><td><code>int NOT NULL</code></td></tr>
<tr><td><code>name</code></td><td><code>varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL</code></td></tr>
<tr><td><code>floor</code></td><td><code>varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
<tr><td><code>is_active</code></td><td><code>tinyint(1) DEFAULT &#x27;1&#x27;</code></td></tr>
</tbody>
</table>

<table width="100%">
<thead><tr>
<th align="left" width="330">Столбцы</th>
<th align="left" width="340">Связанная таблица</th>
<th align="left" width="330">Её столбцы</th>
</tr></thead>
<tbody>
<tr><td><code>`building_id`</code></td><td><code>buildings</code></td><td><code>`id`</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>💾 user_branch_access · 2 столбцов</strong></summary>

Назначения пользователей на доступные площадки.

<table width="100%">
<thead><tr>
<th align="left" width="300">Столбец</th>
<th align="left" width="700">Определение в чистой схеме</th>
</tr></thead>
<tbody>
<tr><td><code>user_id</code></td><td><code>int NOT NULL</code></td></tr>
<tr><td><code>branch_id</code></td><td><code>int NOT NULL</code></td></tr>
</tbody>
</table>

<table width="100%">
<thead><tr>
<th align="left" width="330">Столбцы</th>
<th align="left" width="340">Связанная таблица</th>
<th align="left" width="330">Её столбцы</th>
</tr></thead>
<tbody>
<tr><td><code>`user_id`</code></td><td><code>users</code></td><td><code>`id`</code></td></tr>
<tr><td><code>`branch_id`</code></td><td><code>branches</code></td><td><code>`id`</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>💾 user_checkpoint_access · 2 столбцов</strong></summary>

Назначения сотрудников охраны на доступные КПП.

<table width="100%">
<thead><tr>
<th align="left" width="300">Столбец</th>
<th align="left" width="700">Определение в чистой схеме</th>
</tr></thead>
<tbody>
<tr><td><code>user_id</code></td><td><code>int NOT NULL</code></td></tr>
<tr><td><code>checkpoint_id</code></td><td><code>int NOT NULL</code></td></tr>
</tbody>
</table>

<table width="100%">
<thead><tr>
<th align="left" width="330">Столбцы</th>
<th align="left" width="340">Связанная таблица</th>
<th align="left" width="330">Её столбцы</th>
</tr></thead>
<tbody>
<tr><td><code>`user_id`</code></td><td><code>users</code></td><td><code>`id`</code></td></tr>
<tr><td><code>`checkpoint_id`</code></td><td><code>checkpoints</code></td><td><code>`id`</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>💾 pass_requests · 30 столбцов</strong></summary>

Заявки на визит, принимающий сотрудник, места назначения, сроки и решения.

<table width="100%">
<thead><tr>
<th align="left" width="300">Столбец</th>
<th align="left" width="700">Определение в чистой схеме</th>
</tr></thead>
<tbody>
<tr><td><code>id</code></td><td><code>int NOT NULL AUTO_INCREMENT</code></td></tr>
<tr><td><code>company_id</code></td><td><code>int NOT NULL</code></td></tr>
<tr><td><code>branch_id</code></td><td><code>int NOT NULL</code></td></tr>
<tr><td><code>checkpoint_id</code></td><td><code>int DEFAULT NULL</code></td></tr>
<tr><td><code>initiator_id</code></td><td><code>int NOT NULL</code></td></tr>
<tr><td><code>approver_id</code></td><td><code>int DEFAULT NULL</code></td></tr>
<tr><td><code>request_number</code></td><td><code>varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
<tr><td><code>pass_type</code></td><td><code>enum(&#x27;single&#x27;,&#x27;multi&#x27;) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT &#x27;single&#x27;</code></td></tr>
<tr><td><code>access_type</code></td><td><code>enum(&#x27;pedestrian&#x27;,&#x27;vehicle&#x27;,&#x27;combined&#x27;) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT &#x27;pedestrian&#x27;</code></td></tr>
<tr><td><code>purpose</code></td><td><code>text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci</code></td></tr>
<tr><td><code>host_employee_id</code></td><td><code>int DEFAULT NULL</code></td></tr>
<tr><td><code>host_employee_name</code></td><td><code>varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
<tr><td><code>host_employee_phone</code></td><td><code>varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
<tr><td><code>host_employee_position</code></td><td><code>varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
<tr><td><code>host_employee_department</code></td><td><code>varchar(180) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
<tr><td><code>building_id</code></td><td><code>int DEFAULT NULL</code></td></tr>
<tr><td><code>room_id</code></td><td><code>int DEFAULT NULL</code></td></tr>
<tr><td><code>destination_info</code></td><td><code>varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
<tr><td><code>date_from</code></td><td><code>date DEFAULT NULL</code></td></tr>
<tr><td><code>date_to</code></td><td><code>date DEFAULT NULL</code></td></tr>
<tr><td><code>time_from</code></td><td><code>time DEFAULT NULL</code></td></tr>
<tr><td><code>time_to</code></td><td><code>time DEFAULT NULL</code></td></tr>
<tr><td><code>status</code></td><td><code>enum(&#x27;draft&#x27;,&#x27;pending&#x27;,&#x27;revision&#x27;,&#x27;rejected&#x27;,&#x27;approved&#x27;,&#x27;cancelled&#x27;,&#x27;archived&#x27;) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT &#x27;draft&#x27;</code></td></tr>
<tr><td><code>rejection_reason</code></td><td><code>text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci</code></td></tr>
<tr><td><code>revision_comment</code></td><td><code>text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci</code></td></tr>
<tr><td><code>additional_info</code></td><td><code>text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci</code></td></tr>
<tr><td><code>created_at</code></td><td><code>timestamp NULL DEFAULT CURRENT_TIMESTAMP</code></td></tr>
<tr><td><code>updated_at</code></td><td><code>timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP</code></td></tr>
<tr><td><code>submitted_at</code></td><td><code>timestamp NULL DEFAULT NULL</code></td></tr>
<tr><td><code>approved_at</code></td><td><code>timestamp NULL DEFAULT NULL</code></td></tr>
</tbody>
</table>

<table width="100%">
<thead><tr>
<th align="left" width="330">Столбцы</th>
<th align="left" width="340">Связанная таблица</th>
<th align="left" width="330">Её столбцы</th>
</tr></thead>
<tbody>
<tr><td><code>`host_employee_id`</code></td><td><code>users</code></td><td><code>`id`</code></td></tr>
<tr><td><code>`company_id`</code></td><td><code>companies</code></td><td><code>`id`</code></td></tr>
<tr><td><code>`branch_id`</code></td><td><code>branches</code></td><td><code>`id`</code></td></tr>
<tr><td><code>`checkpoint_id`</code></td><td><code>checkpoints</code></td><td><code>`id`</code></td></tr>
<tr><td><code>`initiator_id`</code></td><td><code>users</code></td><td><code>`id`</code></td></tr>
<tr><td><code>`approver_id`</code></td><td><code>users</code></td><td><code>`id`</code></td></tr>
<tr><td><code>`building_id`</code></td><td><code>buildings</code></td><td><code>`id`</code></td></tr>
<tr><td><code>`room_id`</code></td><td><code>rooms</code></td><td><code>`id`</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>💾 pass_request_comments · 5 столбцов</strong></summary>

Комментарии к заявкам.

<table width="100%">
<thead><tr>
<th align="left" width="300">Столбец</th>
<th align="left" width="700">Определение в чистой схеме</th>
</tr></thead>
<tbody>
<tr><td><code>id</code></td><td><code>int NOT NULL AUTO_INCREMENT</code></td></tr>
<tr><td><code>request_id</code></td><td><code>int NOT NULL</code></td></tr>
<tr><td><code>user_id</code></td><td><code>int NOT NULL</code></td></tr>
<tr><td><code>comment</code></td><td><code>text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL</code></td></tr>
<tr><td><code>created_at</code></td><td><code>timestamp NULL DEFAULT CURRENT_TIMESTAMP</code></td></tr>
</tbody>
</table>

<table width="100%">
<thead><tr>
<th align="left" width="330">Столбцы</th>
<th align="left" width="340">Связанная таблица</th>
<th align="left" width="330">Её столбцы</th>
</tr></thead>
<tbody>
<tr><td><code>`request_id`</code></td><td><code>pass_requests</code></td><td><code>`id`</code></td></tr>
<tr><td><code>`user_id`</code></td><td><code>users</code></td><td><code>`id`</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>💾 pass_request_files · 9 столбцов</strong></summary>

Метаданные защищённых вложений заявки и имена файлов в приватном хранилище.

<table width="100%">
<thead><tr>
<th align="left" width="300">Столбец</th>
<th align="left" width="700">Определение в чистой схеме</th>
</tr></thead>
<tbody>
<tr><td><code>id</code></td><td><code>int NOT NULL AUTO_INCREMENT</code></td></tr>
<tr><td><code>request_id</code></td><td><code>int NOT NULL</code></td></tr>
<tr><td><code>user_id</code></td><td><code>int NOT NULL</code></td></tr>
<tr><td><code>original_name</code></td><td><code>varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL</code></td></tr>
<tr><td><code>stored_name</code></td><td><code>varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL</code></td></tr>
<tr><td><code>file_size</code></td><td><code>int DEFAULT NULL</code></td></tr>
<tr><td><code>mime_type</code></td><td><code>varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
<tr><td><code>description</code></td><td><code>varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
<tr><td><code>created_at</code></td><td><code>timestamp NULL DEFAULT CURRENT_TIMESTAMP</code></td></tr>
</tbody>
</table>

<table width="100%">
<thead><tr>
<th align="left" width="330">Столбцы</th>
<th align="left" width="340">Связанная таблица</th>
<th align="left" width="330">Её столбцы</th>
</tr></thead>
<tbody>
<tr><td><code>`request_id`</code></td><td><code>pass_requests</code></td><td><code>`id`</code></td></tr>
<tr><td><code>`user_id`</code></td><td><code>users</code></td><td><code>`id`</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>💾 pass_request_history · 8 столбцов</strong></summary>

История переходов заявки между статусами и комментарии решений.

<table width="100%">
<thead><tr>
<th align="left" width="300">Столбец</th>
<th align="left" width="700">Определение в чистой схеме</th>
</tr></thead>
<tbody>
<tr><td><code>id</code></td><td><code>int NOT NULL AUTO_INCREMENT</code></td></tr>
<tr><td><code>request_id</code></td><td><code>int NOT NULL</code></td></tr>
<tr><td><code>user_id</code></td><td><code>int NOT NULL</code></td></tr>
<tr><td><code>action</code></td><td><code>varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL</code></td></tr>
<tr><td><code>old_status</code></td><td><code>varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
<tr><td><code>new_status</code></td><td><code>varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
<tr><td><code>comment</code></td><td><code>text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci</code></td></tr>
<tr><td><code>created_at</code></td><td><code>timestamp NULL DEFAULT CURRENT_TIMESTAMP</code></td></tr>
</tbody>
</table>

<table width="100%">
<thead><tr>
<th align="left" width="330">Столбцы</th>
<th align="left" width="340">Связанная таблица</th>
<th align="left" width="330">Её столбцы</th>
</tr></thead>
<tbody>
<tr><td><code>`request_id`</code></td><td><code>pass_requests</code></td><td><code>`id`</code></td></tr>
<tr><td><code>`user_id`</code></td><td><code>users</code></td><td><code>`id`</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>💾 pass_request_visitors · 22 столбцов</strong></summary>

Участники заявки, их организации, контакты и документы.

<table width="100%">
<thead><tr>
<th align="left" width="300">Столбец</th>
<th align="left" width="700">Определение в чистой схеме</th>
</tr></thead>
<tbody>
<tr><td><code>id</code></td><td><code>int NOT NULL AUTO_INCREMENT</code></td></tr>
<tr><td><code>request_id</code></td><td><code>int NOT NULL</code></td></tr>
<tr><td><code>visitor_type</code></td><td><code>enum(&#x27;org_rep&#x27;,&#x27;individual&#x27;,&#x27;ip&#x27;,&#x27;driver&#x27;,&#x27;courier&#x27;,&#x27;contractor&#x27;,&#x27;other&#x27;) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT &#x27;org_rep&#x27;</code></td></tr>
<tr><td><code>last_name</code></td><td><code>varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL</code></td></tr>
<tr><td><code>first_name</code></td><td><code>varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL</code></td></tr>
<tr><td><code>middle_name</code></td><td><code>varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
<tr><td><code>organization_name</code></td><td><code>varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
<tr><td><code>organization_inn</code></td><td><code>varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
<tr><td><code>position</code></td><td><code>varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
<tr><td><code>phone</code></td><td><code>varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
<tr><td><code>document_type</code></td><td><code>varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT &#x27;Паспорт РФ&#x27;</code></td></tr>
<tr><td><code>document_name</code></td><td><code>varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
<tr><td><code>passport_series</code></td><td><code>varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
<tr><td><code>passport_number</code></td><td><code>varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
<tr><td><code>passport_issued_by</code></td><td><code>text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci</code></td></tr>
<tr><td><code>passport_issue_date</code></td><td><code>date DEFAULT NULL</code></td></tr>
<tr><td><code>passport_dept_code</code></td><td><code>varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
<tr><td><code>document_country</code></td><td><code>varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
<tr><td><code>document_expiry_date</code></td><td><code>date DEFAULT NULL</code></td></tr>
<tr><td><code>document_categories</code></td><td><code>varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
<tr><td><code>birth_date</code></td><td><code>date DEFAULT NULL</code></td></tr>
<tr><td><code>comment</code></td><td><code>text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci</code></td></tr>
</tbody>
</table>

<table width="100%">
<thead><tr>
<th align="left" width="330">Столбцы</th>
<th align="left" width="340">Связанная таблица</th>
<th align="left" width="330">Её столбцы</th>
</tr></thead>
<tbody>
<tr><td><code>`request_id`</code></td><td><code>pass_requests</code></td><td><code>`id`</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>💾 passes · 18 столбцов</strong></summary>

Выпущенные пропуска, условия допуска, срок и состояние.

<table width="100%">
<thead><tr>
<th align="left" width="300">Столбец</th>
<th align="left" width="700">Определение в чистой схеме</th>
</tr></thead>
<tbody>
<tr><td><code>id</code></td><td><code>int NOT NULL AUTO_INCREMENT</code></td></tr>
<tr><td><code>request_id</code></td><td><code>int NOT NULL</code></td></tr>
<tr><td><code>company_id</code></td><td><code>int NOT NULL</code></td></tr>
<tr><td><code>branch_id</code></td><td><code>int NOT NULL</code></td></tr>
<tr><td><code>checkpoint_id</code></td><td><code>int DEFAULT NULL</code></td></tr>
<tr><td><code>pass_number</code></td><td><code>varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
<tr><td><code>pass_type</code></td><td><code>enum(&#x27;single&#x27;,&#x27;multi&#x27;) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT &#x27;single&#x27;</code></td></tr>
<tr><td><code>access_type</code></td><td><code>enum(&#x27;pedestrian&#x27;,&#x27;vehicle&#x27;,&#x27;combined&#x27;) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT &#x27;pedestrian&#x27;</code></td></tr>
<tr><td><code>date_from</code></td><td><code>date DEFAULT NULL</code></td></tr>
<tr><td><code>date_to</code></td><td><code>date DEFAULT NULL</code></td></tr>
<tr><td><code>time_from</code></td><td><code>time DEFAULT NULL</code></td></tr>
<tr><td><code>time_to</code></td><td><code>time DEFAULT NULL</code></td></tr>
<tr><td><code>status</code></td><td><code>enum(&#x27;active&#x27;,&#x27;expired&#x27;,&#x27;revoked&#x27;,&#x27;used&#x27;) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT &#x27;active&#x27;</code></td></tr>
<tr><td><code>revoked_reason</code></td><td><code>text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci</code></td></tr>
<tr><td><code>revoked_by</code></td><td><code>int DEFAULT NULL</code></td></tr>
<tr><td><code>revoked_at</code></td><td><code>timestamp NULL DEFAULT NULL</code></td></tr>
<tr><td><code>created_at</code></td><td><code>timestamp NULL DEFAULT CURRENT_TIMESTAMP</code></td></tr>
<tr><td><code>updated_at</code></td><td><code>timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP</code></td></tr>
</tbody>
</table>

<table width="100%">
<thead><tr>
<th align="left" width="330">Столбцы</th>
<th align="left" width="340">Связанная таблица</th>
<th align="left" width="330">Её столбцы</th>
</tr></thead>
<tbody>
<tr><td><code>`request_id`</code></td><td><code>pass_requests</code></td><td><code>`id`</code></td></tr>
<tr><td><code>`company_id`</code></td><td><code>companies</code></td><td><code>`id`</code></td></tr>
<tr><td><code>`branch_id`</code></td><td><code>branches</code></td><td><code>`id`</code></td></tr>
<tr><td><code>`checkpoint_id`</code></td><td><code>checkpoints</code></td><td><code>`id`</code></td></tr>
<tr><td><code>`revoked_by`</code></td><td><code>users</code></td><td><code>`id`</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>💾 pass_request_vehicles · 12 столбцов</strong></summary>

Автомобили заявки, водитель, прицеп, груз и примечания.

<table width="100%">
<thead><tr>
<th align="left" width="300">Столбец</th>
<th align="left" width="700">Определение в чистой схеме</th>
</tr></thead>
<tbody>
<tr><td><code>id</code></td><td><code>int NOT NULL AUTO_INCREMENT</code></td></tr>
<tr><td><code>request_id</code></td><td><code>int NOT NULL</code></td></tr>
<tr><td><code>driver_visitor_id</code></td><td><code>int DEFAULT NULL</code></td></tr>
<tr><td><code>plate_number</code></td><td><code>varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL</code></td></tr>
<tr><td><code>vehicle_type</code></td><td><code>varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT &#x27;Легковой&#x27;</code></td></tr>
<tr><td><code>brand</code></td><td><code>varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
<tr><td><code>model</code></td><td><code>varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
<tr><td><code>color</code></td><td><code>varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
<tr><td><code>trailer_number</code></td><td><code>varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
<tr><td><code>organization_name</code></td><td><code>varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
<tr><td><code>cargo_description</code></td><td><code>text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci</code></td></tr>
<tr><td><code>comment</code></td><td><code>text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci</code></td></tr>
</tbody>
</table>

<table width="100%">
<thead><tr>
<th align="left" width="330">Столбцы</th>
<th align="left" width="340">Связанная таблица</th>
<th align="left" width="330">Её столбцы</th>
</tr></thead>
<tbody>
<tr><td><code>`request_id`</code></td><td><code>pass_requests</code></td><td><code>`id`</code></td></tr>
<tr><td><code>`driver_visitor_id`</code></td><td><code>pass_request_visitors</code></td><td><code>`id`</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>💾 pass_visitors · 2 столбцов</strong></summary>

Состав посетителей, включённых в выпущенный пропуск.

<table width="100%">
<thead><tr>
<th align="left" width="300">Столбец</th>
<th align="left" width="700">Определение в чистой схеме</th>
</tr></thead>
<tbody>
<tr><td><code>pass_id</code></td><td><code>int NOT NULL</code></td></tr>
<tr><td><code>visitor_id</code></td><td><code>int NOT NULL</code></td></tr>
</tbody>
</table>

<table width="100%">
<thead><tr>
<th align="left" width="330">Столбцы</th>
<th align="left" width="340">Связанная таблица</th>
<th align="left" width="330">Её столбцы</th>
</tr></thead>
<tbody>
<tr><td><code>`pass_id`</code></td><td><code>passes</code></td><td><code>`id`</code></td></tr>
<tr><td><code>`visitor_id`</code></td><td><code>pass_request_visitors</code></td><td><code>`id`</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>💾 pass_expiry_reminders · 4 столбцов</strong></summary>

Учёт уже созданных напоминаний об окончании пропусков.

<table width="100%">
<thead><tr>
<th align="left" width="300">Столбец</th>
<th align="left" width="700">Определение в чистой схеме</th>
</tr></thead>
<tbody>
<tr><td><code>pass_id</code></td><td><code>INT NOT NULL</code></td></tr>
<tr><td><code>user_id</code></td><td><code>INT NOT NULL</code></td></tr>
<tr><td><code>expiry_date</code></td><td><code>DATE NOT NULL</code></td></tr>
<tr><td><code>created_at</code></td><td><code>TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP</code></td></tr>
</tbody>
</table>

<table width="100%">
<thead><tr>
<th align="left" width="330">Столбцы</th>
<th align="left" width="340">Связанная таблица</th>
<th align="left" width="330">Её столбцы</th>
</tr></thead>
<tbody>
<tr><td><code>pass_id</code></td><td><code>passes</code></td><td><code>id</code></td></tr>
<tr><td><code>user_id</code></td><td><code>users</code></td><td><code>id</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>💾 pass_events · 12 столбцов</strong></summary>

Входы, выходы, въезды и выезды с указанием КПП и сотрудника охраны.

<table width="100%">
<thead><tr>
<th align="left" width="300">Столбец</th>
<th align="left" width="700">Определение в чистой схеме</th>
</tr></thead>
<tbody>
<tr><td><code>id</code></td><td><code>int NOT NULL AUTO_INCREMENT</code></td></tr>
<tr><td><code>pass_id</code></td><td><code>int NOT NULL</code></td></tr>
<tr><td><code>visitor_id</code></td><td><code>int DEFAULT NULL</code></td></tr>
<tr><td><code>vehicle_id</code></td><td><code>int DEFAULT NULL</code></td></tr>
<tr><td><code>company_id</code></td><td><code>int NOT NULL</code></td></tr>
<tr><td><code>branch_id</code></td><td><code>int NOT NULL</code></td></tr>
<tr><td><code>checkpoint_id</code></td><td><code>int DEFAULT NULL</code></td></tr>
<tr><td><code>event_type</code></td><td><code>enum(&#x27;visitor_entry&#x27;,&#x27;visitor_exit&#x27;,&#x27;vehicle_entry&#x27;,&#x27;vehicle_exit&#x27;,&#x27;manual_correction&#x27;) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL</code></td></tr>
<tr><td><code>event_time</code></td><td><code>timestamp NULL DEFAULT CURRENT_TIMESTAMP</code></td></tr>
<tr><td><code>guard_user_id</code></td><td><code>int DEFAULT NULL</code></td></tr>
<tr><td><code>comment</code></td><td><code>text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci</code></td></tr>
<tr><td><code>created_at</code></td><td><code>timestamp NULL DEFAULT CURRENT_TIMESTAMP</code></td></tr>
</tbody>
</table>

<table width="100%">
<thead><tr>
<th align="left" width="330">Столбцы</th>
<th align="left" width="340">Связанная таблица</th>
<th align="left" width="330">Её столбцы</th>
</tr></thead>
<tbody>
<tr><td><code>`pass_id`</code></td><td><code>passes</code></td><td><code>`id`</code></td></tr>
<tr><td><code>`visitor_id`</code></td><td><code>pass_request_visitors</code></td><td><code>`id`</code></td></tr>
<tr><td><code>`vehicle_id`</code></td><td><code>pass_request_vehicles</code></td><td><code>`id`</code></td></tr>
<tr><td><code>`company_id`</code></td><td><code>companies</code></td><td><code>`id`</code></td></tr>
<tr><td><code>`branch_id`</code></td><td><code>branches</code></td><td><code>`id`</code></td></tr>
<tr><td><code>`checkpoint_id`</code></td><td><code>checkpoints</code></td><td><code>`id`</code></td></tr>
<tr><td><code>`guard_user_id`</code></td><td><code>users</code></td><td><code>`id`</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>💾 pass_vehicles · 2 столбцов</strong></summary>

Состав транспорта, включённого в выпущенный пропуск.

<table width="100%">
<thead><tr>
<th align="left" width="300">Столбец</th>
<th align="left" width="700">Определение в чистой схеме</th>
</tr></thead>
<tbody>
<tr><td><code>pass_id</code></td><td><code>int NOT NULL</code></td></tr>
<tr><td><code>vehicle_id</code></td><td><code>int NOT NULL</code></td></tr>
</tbody>
</table>

<table width="100%">
<thead><tr>
<th align="left" width="330">Столбцы</th>
<th align="left" width="340">Связанная таблица</th>
<th align="left" width="330">Её столбцы</th>
</tr></thead>
<tbody>
<tr><td><code>`pass_id`</code></td><td><code>passes</code></td><td><code>`id`</code></td></tr>
<tr><td><code>`vehicle_id`</code></td><td><code>pass_request_vehicles</code></td><td><code>`id`</code></td></tr>
</tbody>
</table>

</details>
