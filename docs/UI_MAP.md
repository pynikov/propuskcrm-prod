# Карта интерфейса Пропуск.CRM 1.4.2

Карта связывает реализованные адреса, назначение страниц и файлы интерфейса. Она включает 31 маршрут GET, 37 PHP-представлений, два HTML-руководства и браузерный установщик. `HEAD` использует тот же обработчик, что и соответствующий `GET`. POST-действия перечислены отдельно в полном [каталоге маршрутов](ROUTES.md).

Доступ к странице определяется сессией, ролью, компанией, владельцем заявки и назначением КПП. Публичная демонстрация позволяет изучать страницы и формы, но запрещает изменение данных. [Каталог 35 снимков](SCREENSHOTS.md).

## Вход и дашборд
<table width="100%">
<thead><tr>
<th align="left" width="250">Адрес</th>
<th align="left" width="450">Действие пользователя</th>
<th align="left" width="300">Обработчик</th>
</tr></thead>
<tbody>
<tr><td><code>/</code></td><td>Открывает стартовую страницу с учётом авторизации пользователя.</td><td><a href="../modules/auth/authController.php">../modules/auth/authController.php</a> → <code>dashboard</code></td></tr>
<tr><td><code>/login</code></td><td>Показывает форму входа; в публичной демонстрации — выбор компании и кабинета.</td><td><a href="../modules/auth/authController.php">../modules/auth/authController.php</a> → <code>login_form</code></td></tr>
<tr><td><code>/403</code></td><td>Показывает страницу отказа в доступе.</td><td><a href="../modules/auth/authController.php">../modules/auth/authController.php</a> → <code>forbidden</code></td></tr>
<tr><td><code>/dashboard</code></td><td>Показывает показатели и доступные действия текущей роли.</td><td><a href="../modules/auth/authController.php">../modules/auth/authController.php</a> → <code>dashboard</code></td></tr>
</tbody>
</table>

## Заявки
<table width="100%">
<thead><tr>
<th align="left" width="250">Адрес</th>
<th align="left" width="450">Действие пользователя</th>
<th align="left" width="300">Обработчик</th>
</tr></thead>
<tbody>
<tr><td><code>/requests</code></td><td>Показывает доступные заявки с поиском, статусами и страницами.</td><td><a href="../modules/requests/requestsController.php">../modules/requests/requestsController.php</a> → <code>index</code></td></tr>
<tr><td><code>/requests/create</code></td><td>Открывает форму новой заявки с посетителями, документами и транспортом.</td><td><a href="../modules/requests/requestsController.php">../modules/requests/requestsController.php</a> → <code>create_form</code></td></tr>
<tr><td><code>/requests/edit</code></td><td>Открывает разрешённую для изменения заявку.</td><td><a href="../modules/requests/requestsController.php">../modules/requests/requestsController.php</a> → <code>edit_form</code></td></tr>
<tr><td><code>/requests/view</code></td><td>Показывает карточку, участников, машины, вложения, комментарии и историю.</td><td><a href="../modules/requests/requestsController.php">../modules/requests/requestsController.php</a> → <code>view</code></td></tr>
<tr><td><code>/requests/copy</code></td><td>Открывает новую форму на основе доступной заявки; копия сохраняется отдельным действием.</td><td><a href="../modules/requests/requestsController.php">../modules/requests/requestsController.php</a> → <code>copy</code></td></tr>
</tbody>
</table>

## Согласование
<table width="100%">
<thead><tr>
<th align="left" width="250">Адрес</th>
<th align="left" width="450">Действие пользователя</th>
<th align="left" width="300">Обработчик</th>
</tr></thead>
<tbody>
<tr><td><code>/approvals</code></td><td>Показывает очередь заявок для согласования и фильтры.</td><td><a href="../modules/approvals/approvalsController.php">../modules/approvals/approvalsController.php</a> → <code>index</code></td></tr>
<tr><td><code>/approvals/view</code></td><td>Показывает материалы заявки и доступные решения согласующего.</td><td><a href="../modules/approvals/approvalsController.php">../modules/approvals/approvalsController.php</a> → <code>view</code></td></tr>
</tbody>
</table>

## Пропуска
<table width="100%">
<thead><tr>
<th align="left" width="250">Адрес</th>
<th align="left" width="450">Действие пользователя</th>
<th align="left" width="300">Обработчик</th>
</tr></thead>
<tbody>
<tr><td><code>/passes</code></td><td>Показывает реестр пропусков, поиск и фильтры состояний.</td><td><a href="../modules/passes/passesController.php">../modules/passes/passesController.php</a> → <code>index</code></td></tr>
<tr><td><code>/passes/view</code></td><td>Показывает состав пропуска, условия и историю проходов.</td><td><a href="../modules/passes/passesController.php">../modules/passes/passesController.php</a> → <code>view</code></td></tr>
</tbody>
</table>

## Работа КПП
<table width="100%">
<thead><tr>
<th align="left" width="250">Адрес</th>
<th align="left" width="450">Действие пользователя</th>
<th align="left" width="300">Обработчик</th>
</tr></thead>
<tbody>
<tr><td><code>/kpp</code></td><td>Показывает рабочее место доступного КПП, посетителей и автомобили.</td><td><a href="../modules/kpp/kppController.php">../modules/kpp/kppController.php</a> → <code>index</code></td></tr>
<tr><td><code>/kpp/view</code></td><td>Показывает пропуск охране и индивидуальные или групповые действия.</td><td><a href="../modules/kpp/kppController.php">../modules/kpp/kppController.php</a> → <code>view</code></td></tr>
</tbody>
</table>

## Журналы
<table width="100%">
<thead><tr>
<th align="left" width="250">Адрес</th>
<th align="left" width="450">Действие пользователя</th>
<th align="left" width="300">Обработчик</th>
</tr></thead>
<tbody>
<tr><td><code>/journals/requests</code></td><td>Показывает журнал заявок; разрешённый CSV учитывает фильтры и права.</td><td><a href="../modules/journals/journalsController.php">../modules/journals/journalsController.php</a> → <code>requests</code></td></tr>
<tr><td><code>/journals/visits</code></td><td>Показывает события входа и выхода людей.</td><td><a href="../modules/journals/journalsController.php">../modules/journals/journalsController.php</a> → <code>visits</code></td></tr>
<tr><td><code>/journals/transport</code></td><td>Показывает события въезда и выезда автомобилей.</td><td><a href="../modules/journals/journalsController.php">../modules/journals/journalsController.php</a> → <code>transport</code></td></tr>
<tr><td><code>/journals/audit</code></td><td>Показывает аудит действий в разрешённом контуре.</td><td><a href="../modules/journals/journalsController.php">../modules/journals/journalsController.php</a> → <code>audit</code></td></tr>
</tbody>
</table>

## Журнал ошибок
<table width="100%">
<thead><tr>
<th align="left" width="250">Адрес</th>
<th align="left" width="450">Действие пользователя</th>
<th align="left" width="300">Обработчик</th>
</tr></thead>
<tbody>
<tr><td><code>/journals/errors</code></td><td>Показывает журнал ошибок администратору платформы; публичное демо использует примеры.</td><td><a href="../modules/errors/errorsController.php">../modules/errors/errorsController.php</a> → <code>index</code></td></tr>
</tbody>
</table>

## Уведомления
<table width="100%">
<thead><tr>
<th align="left" width="250">Адрес</th>
<th align="left" width="450">Действие пользователя</th>
<th align="left" width="300">Обработчик</th>
</tr></thead>
<tbody>
<tr><td><code>/notifications</code></td><td>Показывает уведомления текущего пользователя и доступные переходы.</td><td><a href="../modules/notifications/notificationsController.php">../modules/notifications/notificationsController.php</a> → <code>index</code></td></tr>
</tbody>
</table>

## Получение вложений
<table width="100%">
<thead><tr>
<th align="left" width="250">Адрес</th>
<th align="left" width="450">Действие пользователя</th>
<th align="left" width="300">Обработчик</th>
</tr></thead>
<tbody>
<tr><td><code>/files/download</code></td><td>Выдаёт разрешённое вложение после проверки пользователя, компании и заявки.</td><td><a href="../modules/files/filesController.php">../modules/files/filesController.php</a> → <code>download</code></td></tr>
</tbody>
</table>

## Администрирование
<table width="100%">
<thead><tr>
<th align="left" width="250">Адрес</th>
<th align="left" width="450">Действие пользователя</th>
<th align="left" width="300">Обработчик</th>
</tr></thead>
<tbody>
<tr><td><code>/admin/users</code></td><td>Показывает пользователей платформы либо текущей компании.</td><td><a href="../modules/admin/adminController.php">../modules/admin/adminController.php</a> → <code>users</code></td></tr>
<tr><td><code>/admin/users/create</code></td><td>Открывает создание пользователя с ролью и назначениями.</td><td><a href="../modules/admin/adminController.php">../modules/admin/adminController.php</a> → <code>user_create_form</code></td></tr>
<tr><td><code>/admin/users/edit</code></td><td>Открывает изменение пользователя, роли, активности и назначений.</td><td><a href="../modules/admin/adminController.php">../modules/admin/adminController.php</a> → <code>user_edit_form</code></td></tr>
<tr><td><code>/admin/roles</code></td><td>Показывает роли и матрицу разрешений; назначение роли выполняется в карточке пользователя.</td><td><a href="../modules/admin/adminController.php">../modules/admin/adminController.php</a> → <code>roles</code></td></tr>
<tr><td><code>/admin/branches</code></td><td>Показывает площадки и формы их создания и изменения.</td><td><a href="../modules/admin/adminController.php">../modules/admin/adminController.php</a> → <code>branches</code></td></tr>
<tr><td><code>/admin/checkpoints</code></td><td>Показывает КПП, тип доступа и привязку к площадке.</td><td><a href="../modules/admin/adminController.php">../modules/admin/adminController.php</a> → <code>checkpoints</code></td></tr>
<tr><td><code>/admin/buildings</code></td><td>Показывает здания и помещения с отдельными страницами списков.</td><td><a href="../modules/admin/adminController.php">../modules/admin/adminController.php</a> → <code>buildings</code></td></tr>
<tr><td><code>/admin/purposes</code></td><td>Показывает цели визита и формы редактирования справочника.</td><td><a href="../modules/admin/adminController.php">../modules/admin/adminController.php</a> → <code>purposes</code></td></tr>
<tr><td><code>/admin/companies</code></td><td>Показывает компании и формы управления для администратора платформы.</td><td><a href="../modules/admin/adminController.php">../modules/admin/adminController.php</a> → <code>companies</code></td></tr>
</tbody>
</table>

## Установка и руководства
<table width="100%">
<thead><tr>
<th align="left" width="250">Файл</th>
<th align="left" width="450">Кому нужен</th>
<th align="left" width="300">Назначение</th>
</tr></thead>
<tbody>
<tr><td><a href="../install.php">../install.php</a></td><td>Владелец новой установки</td><td>Подтверждение владельца, проверка хостинга, БД, администратора, выбор наполнения, завершение.</td></tr>
<tr><td><a href="../help.html">../help.html</a></td><td>Пользователь или администратор</td><td>Руководство по ролям, заявкам, согласованию, КПП и настройке компании.</td></tr>
<tr><td><a href="../INSTALL.html">../INSTALL.html</a></td><td>Владелец новой установки</td><td>Офлайн-инструкция, включённая в архив для хостинга.</td></tr>
</tbody>
</table>

## Все представления
<table width="100%">
<thead><tr>
<th align="left" width="580">Представление</th>
<th align="left" width="420">Контекст</th>
</tr></thead>
<tbody>
<tr><td><a href="../views/admin/branches.php">../views/admin/branches.php</a></td><td>Список площадок компании, добавление и изменение их реквизитов и активности.</td></tr>
<tr><td><a href="../views/admin/buildings.php">../views/admin/buildings.php</a></td><td>Здания и помещения площадок: списки, создание и изменение доступных объектов.</td></tr>
<tr><td><a href="../views/admin/checkpoints.php">../views/admin/checkpoints.php</a></td><td>Список КПП, привязка к площадке и настройка действующих пунктов контроля.</td></tr>
<tr><td><a href="../views/admin/companies.php">../views/admin/companies.php</a></td><td>Компании платформы, их реквизиты и создание компании с первым администратором.</td></tr>
<tr><td><a href="../views/admin/purposes.php">../views/admin/purposes.php</a></td><td>Справочник целей визита компании: список и формы изменения.</td></tr>
<tr><td><a href="../views/admin/roles.php">../views/admin/roles.php</a></td><td>Роли компании, разрешения действий и права выгрузки журналов.</td></tr>
<tr><td><a href="../views/admin/user_form.php">../views/admin/user_form.php</a></td><td>Создание и изменение сотрудника, роли, площадок и доступных КПП.</td></tr>
<tr><td><a href="../views/admin/users.php">../views/admin/users.php</a></td><td>Список сотрудников с фильтрами и переходами к управлению доступом.</td></tr>
<tr><td><a href="../views/approvals/list.php">../views/approvals/list.php</a></td><td>Очередь доступных заявок на согласование с поиском и фильтрами.</td></tr>
<tr><td><a href="../views/approvals/view.php">../views/approvals/view.php</a></td><td>Материалы выбранной заявки и доступные решения согласующего.</td></tr>
<tr><td><a href="../views/auth/_demo_accounts.php">../views/auth/_demo_accounts.php</a></td><td>Выбор компании и готовой роли публичной демонстрации.</td></tr>
<tr><td><a href="../views/auth/login.php">../views/auth/login.php</a></td><td>Форма входа с email и паролем; в демонстрации — выбор учебного кабинета.</td></tr>
<tr><td><a href="../views/dashboard/index.php">../views/dashboard/index.php</a></td><td>Главная текущей роли: показатели, доступные действия и последние события.</td></tr>
<tr><td><a href="../views/errors/403.php">../views/errors/403.php</a></td><td>Сообщение об отсутствии прав на запрошенное действие или раздел.</td></tr>
<tr><td><a href="../views/errors/404.php">../views/errors/404.php</a></td><td>Сообщение о несуществующей странице и доступный переход обратно.</td></tr>
<tr><td><a href="../views/errors/journal.php">../views/errors/journal.php</a></td><td>Журнал ошибок для разрешённого администратора, поиск и просмотр записей.</td></tr>
<tr><td><a href="../views/install/wizard.php">../views/install/wizard.php</a></td><td>Формы браузерного мастера: требования, БД, хранение, администратор и завершение.</td></tr>
<tr><td><a href="../views/journals/audit.php">../views/journals/audit.php</a></td><td>Журнал административных действий, авторов и изменений в доступном контуре.</td></tr>
<tr><td><a href="../views/journals/requests.php">../views/journals/requests.php</a></td><td>Журнал заявок: сроки, участники, состояния и разрешённая выгрузка.</td></tr>
<tr><td><a href="../views/journals/transport.php">../views/journals/transport.php</a></td><td>Журнал въездов и выездов транспорта с КПП и временем события.</td></tr>
<tr><td><a href="../views/journals/visits.php">../views/journals/visits.php</a></td><td>Журнал входов и выходов посетителей в пределах разрешённых КПП.</td></tr>
<tr><td><a href="../views/kpp/index.php">../views/kpp/index.php</a></td><td>Рабочее место охраны: доступные КПП, поиск и проверка действующих пропусков.</td></tr>
<tr><td><a href="../views/kpp/view.php">../views/kpp/view.php</a></td><td>Проверка конкретного пропуска, людей и транспорта; разрешённые отметки прохода.</td></tr>
<tr><td><a href="../views/layout/_demo_notice.php">../views/layout/_demo_notice.php</a></td><td>Общее предупреждение о вымышленных данных и режиме просмотра.</td></tr>
<tr><td><a href="../views/layout/footer.php">../views/layout/footer.php</a></td><td>Общий подвал страницы, сведения разработчика и подключение браузерных ресурсов.</td></tr>
<tr><td><a href="../views/layout/header.php">../views/layout/header.php</a></td><td>Общая HTML-шапка, заголовок страницы, стили и сведения текущего пользователя.</td></tr>
<tr><td><a href="../views/layout/nav.php">../views/layout/nav.php</a></td><td>Меню доступных разделов в соответствии с ролью и разрешениями пользователя.</td></tr>
<tr><td><a href="../views/notifications/index.php">../views/notifications/index.php</a></td><td>Список уведомлений текущего пользователя и состояние прочтения.</td></tr>
<tr><td><a href="../views/passes/list.php">../views/passes/list.php</a></td><td>Реестр доступных пропусков с поиском, фильтрами и состояниями допуска.</td></tr>
<tr><td><a href="../views/passes/view.php">../views/passes/view.php</a></td><td>Карточка пропуска: срок, посетители, транспорт и история проходов.</td></tr>
<tr><td><a href="../views/requests/_attachments.php">../views/requests/_attachments.php</a></td><td>Текущие вложения заявки и доступные операции с файлами.</td></tr>
<tr><td><a href="../views/requests/_host_employee_form.php">../views/requests/_host_employee_form.php</a></td><td>Поле выбора принимающего сотрудника и связанные сведения.</td></tr>
<tr><td><a href="../views/requests/_visitors_form.php">../views/requests/_visitors_form.php</a></td><td>Формы посетителей, документов, автомобилей, водителя и прицепа.</td></tr>
<tr><td><a href="../views/requests/create.php">../views/requests/create.php</a></td><td>Новая заявка: сроки, площадка, участники, транспорт и документы.</td></tr>
<tr><td><a href="../views/requests/edit.php">../views/requests/edit.php</a></td><td>Форма изменения доступной заявки: сроки, участники, транспорт и документы.</td></tr>
<tr><td><a href="../views/requests/list.php">../views/requests/list.php</a></td><td>Реестр доступных заявок с поиском, фильтрами, статусами и страницами.</td></tr>
<tr><td><a href="../views/requests/view.php">../views/requests/view.php</a></td><td>Карточка заявки с участниками, документами, комментариями и историей решений.</td></tr>
</tbody>
</table>
