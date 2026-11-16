# Карта интерфейса Пропуск.CRM 1.4.2

Карта связывает реализованные адреса, назначение страниц и файлы интерфейса. Она включает 31 маршрут GET, 37 PHP-представлений, два HTML-руководства и браузерный установщик. `HEAD` использует тот же обработчик, что и соответствующий `GET`. POST-действия перечислены отдельно в полном [каталоге маршрутов](ROUTES.md).

Доступ к странице определяется сессией, ролью, компанией, владельцем заявки и назначением КПП. Публичная демонстрация позволяет изучать страницы и формы, но запрещает изменение данных. [Каталог 35 снимков](SCREENSHOTS.md).

## Вход и дашборд
<table width="100%">
<thead><tr>
<th width="250" align="left">Адрес</th>
<th width="250" align="left">Действие пользователя</th>
<th width="500" align="left">Обработчик</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="25%"><code>/</code></td><td align="left" valign="top" width="25%">Откры&shy;вает старто&shy;вую страницу с учётом автори&shy;зации пользо&shy;вателя.</td><td align="left" valign="top" width="50%"><a href="../modules/auth/authController.php"><code>authController.php</code></a> → <code>dashboard</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/login</code></td><td align="left" valign="top" width="25%">Показы&shy;вает форму входа; в публи&shy;чной демо&shy;нстра&shy;ции — выбор компании и кабинета.</td><td align="left" valign="top" width="50%"><a href="../modules/auth/authController.php"><code>authController.php</code></a> → <code>login_form</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/403</code></td><td align="left" valign="top" width="25%">Показы&shy;вает страницу отказа в доступе.</td><td align="left" valign="top" width="50%"><a href="../modules/auth/authController.php"><code>authController.php</code></a> → <code>forbidden</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/dashboard</code></td><td align="left" valign="top" width="25%">Показы&shy;вает показа&shy;тели и досту&shy;пные действия текущей роли.</td><td align="left" valign="top" width="50%"><a href="../modules/auth/authController.php"><code>authController.php</code></a> → <code>dashboard</code></td></tr>
</tbody>
</table>

## Заявки
<table width="100%">
<thead><tr>
<th width="250" align="left">Адрес</th>
<th width="250" align="left">Действие пользователя</th>
<th width="500" align="left">Обработчик</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="25%"><code>/requests</code></td><td align="left" valign="top" width="25%">Показы&shy;вает досту&shy;пные заявки с поиском, стату&shy;сами и страни&shy;цами.</td><td align="left" valign="top" width="50%"><a href="../modules/requests/requestsController.php"><code>requestsController.php</code></a> → <code>index</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/requests/create</code></td><td align="left" valign="top" width="25%">Откры&shy;вает форму новой заявки с посети&shy;телями, докуме&shy;нтами и тра&shy;нспо&shy;ртом.</td><td align="left" valign="top" width="50%"><a href="../modules/requests/requestsController.php"><code>requestsController.php</code></a> → <code>create_form</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/requests/edit</code></td><td align="left" valign="top" width="25%">Откры&shy;вает разре&shy;шённую для измене&shy;ния заявку.</td><td align="left" valign="top" width="50%"><a href="../modules/requests/requestsController.php"><code>requestsController.php</code></a> → <code>edit_form</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/requests/view</code></td><td align="left" valign="top" width="25%">Показы&shy;вает карточку, уча&shy;стников, машины, вложения, комме&shy;нтарии и историю.</td><td align="left" valign="top" width="50%"><a href="../modules/requests/requestsController.php"><code>requestsController.php</code></a> → <code>view</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/requests/copy</code></td><td align="left" valign="top" width="25%">Откры&shy;вает новую форму на основе досту&shy;пной заявки; копия сохра&shy;няется отде&shy;льным действием.</td><td align="left" valign="top" width="50%"><a href="../modules/requests/requestsController.php"><code>requestsController.php</code></a> → <code>copy</code></td></tr>
</tbody>
</table>

## Согласование
<table width="100%">
<thead><tr>
<th width="250" align="left">Адрес</th>
<th width="250" align="left">Действие пользователя</th>
<th width="500" align="left">Обработчик</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="25%"><code>/approvals</code></td><td align="left" valign="top" width="25%">Показы&shy;вает очередь заявок для согла&shy;сования и фильтры.</td><td align="left" valign="top" width="50%"><a href="../modules/approvals/approvalsController.php"><code>approvalsController.php</code></a> → <code>index</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/approvals/view</code></td><td align="left" valign="top" width="25%">Показы&shy;вает мате&shy;риалы заявки и досту&shy;пные решения согла&shy;сующего.</td><td align="left" valign="top" width="50%"><a href="../modules/approvals/approvalsController.php"><code>approvalsController.php</code></a> → <code>view</code></td></tr>
</tbody>
</table>

## Пропуска
<table width="100%">
<thead><tr>
<th width="250" align="left">Адрес</th>
<th width="250" align="left">Действие пользователя</th>
<th width="500" align="left">Обработчик</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="25%"><code>/passes</code></td><td align="left" valign="top" width="25%">Показы&shy;вает реестр пропу&shy;сков, поиск и фильтры состоя&shy;ний.</td><td align="left" valign="top" width="50%"><a href="../modules/passes/passesController.php"><code>passesController.php</code></a> → <code>index</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/passes/view</code></td><td align="left" valign="top" width="25%">Показы&shy;вает состав пропуска, условия и историю проходов.</td><td align="left" valign="top" width="50%"><a href="../modules/passes/passesController.php"><code>passesController.php</code></a> → <code>view</code></td></tr>
</tbody>
</table>

## Работа КПП
<table width="100%">
<thead><tr>
<th width="250" align="left">Адрес</th>
<th width="250" align="left">Действие пользователя</th>
<th width="500" align="left">Обработчик</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="25%"><code>/kpp</code></td><td align="left" valign="top" width="25%">Показы&shy;вает рабочее место досту&shy;пного КПП, посети&shy;телей и автомо&shy;били.</td><td align="left" valign="top" width="50%"><a href="../modules/kpp/kppController.php"><code>kppController.php</code></a> → <code>index</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/kpp/view</code></td><td align="left" valign="top" width="25%">Показы&shy;вает пропуск охране и индиви&shy;дуа&shy;льные или группо&shy;вые действия.</td><td align="left" valign="top" width="50%"><a href="../modules/kpp/kppController.php"><code>kppController.php</code></a> → <code>view</code></td></tr>
</tbody>
</table>

## Журналы
<table width="100%">
<thead><tr>
<th width="250" align="left">Адрес</th>
<th width="250" align="left">Действие пользователя</th>
<th width="500" align="left">Обработчик</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="25%"><code>/journals/requests</code></td><td align="left" valign="top" width="25%">Показы&shy;вает журнал заявок; разре&shy;шённый CSV учиты&shy;вает фильтры и права.</td><td align="left" valign="top" width="50%"><a href="../modules/journals/journalsController.php"><code>journalsController.php</code></a> → <code>requests</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/journals/visits</code></td><td align="left" valign="top" width="25%">Показы&shy;вает события входа и выхода людей.</td><td align="left" valign="top" width="50%"><a href="../modules/journals/journalsController.php"><code>journalsController.php</code></a> → <code>visits</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/journals/transport</code></td><td align="left" valign="top" width="25%">Показы&shy;вает события въезда и выезда автомо&shy;билей.</td><td align="left" valign="top" width="50%"><a href="../modules/journals/journalsController.php"><code>journalsController.php</code></a> → <code>transport</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/journals/audit</code></td><td align="left" valign="top" width="25%">Показы&shy;вает аудит действий в разре&shy;шённом контуре.</td><td align="left" valign="top" width="50%"><a href="../modules/journals/journalsController.php"><code>journalsController.php</code></a> → <code>audit</code></td></tr>
</tbody>
</table>

## Журнал ошибок
<table width="100%">
<thead><tr>
<th width="250" align="left">Адрес</th>
<th width="250" align="left">Действие пользователя</th>
<th width="500" align="left">Обработчик</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="25%"><code>/journals/errors</code></td><td align="left" valign="top" width="25%">Показы&shy;вает журнал ошибок админи&shy;стра&shy;тору платфо&shy;рмы; публи&shy;чное демо испо&shy;льзует примеры.</td><td align="left" valign="top" width="50%"><a href="../modules/errors/errorsController.php"><code>errorsController.php</code></a> → <code>index</code></td></tr>
</tbody>
</table>

## Уведомления
<table width="100%">
<thead><tr>
<th width="250" align="left">Адрес</th>
<th width="250" align="left">Действие пользователя</th>
<th width="500" align="left">Обработчик</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="25%"><code>/notifications</code></td><td align="left" valign="top" width="25%">Показы&shy;вает уведо&shy;мления текущего пользо&shy;вателя и досту&shy;пные переходы.</td><td align="left" valign="top" width="50%"><a href="../modules/notifications/notificationsController.php"><code>notificationsController.php</code></a> → <code>index</code></td></tr>
</tbody>
</table>

## Получение вложений
<table width="100%">
<thead><tr>
<th width="250" align="left">Адрес</th>
<th width="250" align="left">Действие пользователя</th>
<th width="500" align="left">Обработчик</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="25%"><code>/files/download</code></td><td align="left" valign="top" width="25%">Выдаёт разре&shy;шённое вложение после проверки пользо&shy;вателя, компании и заявки.</td><td align="left" valign="top" width="50%"><a href="../modules/files/filesController.php"><code>filesController.php</code></a> → <code>download</code></td></tr>
</tbody>
</table>

## Администрирование
<table width="100%">
<thead><tr>
<th width="250" align="left">Адрес</th>
<th width="250" align="left">Действие пользователя</th>
<th width="500" align="left">Обработчик</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="25%"><code>/admin/users</code></td><td align="left" valign="top" width="25%">Показы&shy;вает пользо&shy;вателей платфо&shy;рмы либо текущей компании.</td><td align="left" valign="top" width="50%"><a href="../modules/admin/adminController.php"><code>adminController.php</code></a> → <code>users</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/admin/users/create</code></td><td align="left" valign="top" width="25%">Откры&shy;вает создание пользо&shy;вателя с ролью и назна&shy;чениями.</td><td align="left" valign="top" width="50%"><a href="../modules/admin/adminController.php"><code>adminController.php</code></a> → <code>user_create_form</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/admin/users/edit</code></td><td align="left" valign="top" width="25%">Откры&shy;вает измене&shy;ние пользо&shy;вателя, роли, акти&shy;вности и назна&shy;чений.</td><td align="left" valign="top" width="50%"><a href="../modules/admin/adminController.php"><code>adminController.php</code></a> → <code>user_edit_form</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/admin/roles</code></td><td align="left" valign="top" width="25%">Показы&shy;вает роли и матрицу разре&shy;шений; назна&shy;чение роли выпо&shy;лняется в карточке пользо&shy;вателя.</td><td align="left" valign="top" width="50%"><a href="../modules/admin/adminController.php"><code>adminController.php</code></a> → <code>roles</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/admin/branches</code></td><td align="left" valign="top" width="25%">Показы&shy;вает площадки и формы их создания и измене&shy;ния.</td><td align="left" valign="top" width="50%"><a href="../modules/admin/adminController.php"><code>adminController.php</code></a> → <code>branches</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/admin/checkpoints</code></td><td align="left" valign="top" width="25%">Показы&shy;вает КПП, тип доступа и привязку к площадке.</td><td align="left" valign="top" width="50%"><a href="../modules/admin/adminController.php"><code>adminController.php</code></a> → <code>checkpoints</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/admin/buildings</code></td><td align="left" valign="top" width="25%">Показы&shy;вает здания и помеще&shy;ния с отде&shy;льными страни&shy;цами списков.</td><td align="left" valign="top" width="50%"><a href="../modules/admin/adminController.php"><code>adminController.php</code></a> → <code>buildings</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/admin/purposes</code></td><td align="left" valign="top" width="25%">Показы&shy;вает цели визита и формы реда&shy;ктиро&shy;вания справо&shy;чника.</td><td align="left" valign="top" width="50%"><a href="../modules/admin/adminController.php"><code>adminController.php</code></a> → <code>purposes</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/admin/companies</code></td><td align="left" valign="top" width="25%">Показы&shy;вает компании и формы упра&shy;вления для админи&shy;стра&shy;тора платфо&shy;рмы.</td><td align="left" valign="top" width="50%"><a href="../modules/admin/adminController.php"><code>adminController.php</code></a> → <code>companies</code></td></tr>
</tbody>
</table>

## Установка и руководства
<table width="100%">
<thead><tr>
<th width="250" align="left">Файл</th>
<th width="250" align="left">Кому нужен</th>
<th width="500" align="left">Назначение</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="25%"><a href="../install.php">../install.php</a></td><td align="left" valign="top" width="25%">Владелец новой устано&shy;вки</td><td align="left" valign="top" width="50%">Подтве&shy;рждение владе&shy;льца, проверка хостинга, БД, админи&shy;стра&shy;тора, выбор напо&shy;лнения, заве&shy;ршение.</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="../help.html">../help.html</a></td><td align="left" valign="top" width="25%">Пользо&shy;ватель или админи&shy;стратор</td><td align="left" valign="top" width="50%">Руково&shy;дство по ролям, заявкам, согла&shy;сованию, КПП и настройке компании.</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="../INSTALL.html">../INSTALL.html</a></td><td align="left" valign="top" width="25%">Владелец новой устано&shy;вки</td><td align="left" valign="top" width="50%">Офлайн-инстру&shy;кция, включё&shy;нная в архив для хостинга.</td></tr>
</tbody>
</table>

## Все представления
<table width="100%">
<thead><tr>
<th width="330" align="left">Представление</th>
<th width="670" align="left">Контекст</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="33%"><a href="../views/admin/branches.php"><code>branches.php</code></a></td><td align="left" valign="top" width="67%">Список площадок компании, доба&shy;вление и измене&shy;ние их рекви&shy;зитов и акти&shy;вности.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../views/admin/buildings.php"><code>buildings.php</code></a></td><td align="left" valign="top" width="67%">Здания и помеще&shy;ния площадок: списки, создание и измене&shy;ние досту&shy;пных объектов.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../views/admin/checkpoints.php"><code>checkpoints.php</code></a></td><td align="left" valign="top" width="67%">Список КПП, привязка к площадке и настройка действующих пунктов контроля.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../views/admin/companies.php"><code>companies.php</code></a></td><td align="left" valign="top" width="67%">Компании платфо&shy;рмы, их рекви&shy;зиты и создание компании с первым админи&shy;страто&shy;ром.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../views/admin/purposes.php"><code>purposes.php</code></a></td><td align="left" valign="top" width="67%">Справо&shy;чник целей визита компании: список и формы измене&shy;ния.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../views/admin/roles.php"><code>roles.php</code></a></td><td align="left" valign="top" width="67%">Роли компании, разре&shy;шения действий и права выгрузки журналов.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../views/admin/user_form.php"><code>user_form.php</code></a></td><td align="left" valign="top" width="67%">Создание и измене&shy;ние сотру&shy;дника, роли, площадок и досту&shy;пных КПП.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../views/admin/users.php"><code>users.php</code></a></td><td align="left" valign="top" width="67%">Список сотру&shy;дников с фильтрами и перехо&shy;дами к упра&shy;влению доступом.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../views/approvals/list.php"><code>list.php</code></a></td><td align="left" valign="top" width="67%">Очередь досту&shy;пных заявок на согла&shy;сование с поиском и фильтрами.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../views/approvals/view.php"><code>view.php</code></a></td><td align="left" valign="top" width="67%">Мате&shy;риалы выбра&shy;нной заявки и досту&shy;пные решения согла&shy;сующего.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../views/auth/_demo_accounts.php"><code>_demo_accounts.php</code></a></td><td align="left" valign="top" width="67%">Выбор компании и готовой роли публи&shy;чной демо&shy;нстра&shy;ции.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../views/auth/login.php"><code>login.php</code></a></td><td align="left" valign="top" width="67%">Форма входа с email и паролем; в демо&shy;нстра&shy;ции — выбор учебного кабинета.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../views/dashboard/index.php"><code>index.php</code></a></td><td align="left" valign="top" width="67%">Главная текущей роли: показа&shy;тели, досту&shy;пные действия и после&shy;дние события.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../views/errors/403.php"><code>403.php</code></a></td><td align="left" valign="top" width="67%">Сообще&shy;ние об отсу&shy;тствии прав на запро&shy;шенное действие или раздел.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../views/errors/404.php"><code>404.php</code></a></td><td align="left" valign="top" width="67%">Сообще&shy;ние о несуще&shy;ствую&shy;щей странице и досту&shy;пный переход обратно.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../views/errors/journal.php"><code>journal.php</code></a></td><td align="left" valign="top" width="67%">Журнал ошибок для разре&shy;шённого админи&shy;стра&shy;тора, поиск и просмотр записей.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../views/install/wizard.php"><code>wizard.php</code></a></td><td align="left" valign="top" width="67%">Формы браузе&shy;рного мастера: требо&shy;вания, БД, хранение, админи&shy;стратор и заве&shy;ршение.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../views/journals/audit.php"><code>audit.php</code></a></td><td align="left" valign="top" width="67%">Журнал админи&shy;страти&shy;вных действий, авторов и измене&shy;ний в досту&shy;пном контуре.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../views/journals/requests.php"><code>requests.php</code></a></td><td align="left" valign="top" width="67%">Журнал заявок: сроки, уча&shy;стники, состоя&shy;ния и разре&shy;шённая выгрузка.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../views/journals/transport.php"><code>transport.php</code></a></td><td align="left" valign="top" width="67%">Журнал въездов и выездов тра&shy;нспорта с КПП и временем события.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../views/journals/visits.php"><code>visits.php</code></a></td><td align="left" valign="top" width="67%">Журнал входов и выходов посети&shy;телей в пределах разре&shy;шённых КПП.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../views/kpp/index.php"><code>index.php</code></a></td><td align="left" valign="top" width="67%">Рабочее место охраны: досту&shy;пные КПП, поиск и проверка действующих пропу&shy;сков.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../views/kpp/view.php"><code>view.php</code></a></td><td align="left" valign="top" width="67%">Проверка конкре&shy;тного пропуска, людей и тра&shy;нспорта; разре&shy;шённые отметки прохода.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../views/layout/_demo_notice.php"><code>_demo_notice.php</code></a></td><td align="left" valign="top" width="67%">Общее преду&shy;прежде&shy;ние о вымы&shy;шленных данных и режиме просмо&shy;тра.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../views/layout/footer.php"><code>footer.php</code></a></td><td align="left" valign="top" width="67%">Общий подвал страницы, сведения разра&shy;ботчика и подклю&shy;чение браузе&shy;рных ресурсов.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../views/layout/header.php"><code>header.php</code></a></td><td align="left" valign="top" width="67%">Общая HTML-шапка, заголо&shy;вок страницы, стили и сведения текущего пользо&shy;вателя.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../views/layout/nav.php"><code>nav.php</code></a></td><td align="left" valign="top" width="67%">Меню досту&shy;пных разделов в соотве&shy;тствии с ролью и разре&shy;шениями пользо&shy;вателя.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../views/notifications/index.php"><code>index.php</code></a></td><td align="left" valign="top" width="67%">Список уведо&shy;млений текущего пользо&shy;вателя и состоя&shy;ние прочте&shy;ния.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../views/passes/list.php"><code>list.php</code></a></td><td align="left" valign="top" width="67%">Реестр досту&shy;пных пропу&shy;сков с поиском, фильтрами и состоя&shy;ниями допуска.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../views/passes/view.php"><code>view.php</code></a></td><td align="left" valign="top" width="67%">Карточка пропуска: срок, посети&shy;тели, тра&shy;нспорт и история проходов.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../views/requests/_attachments.php"><code>_attachments.php</code></a></td><td align="left" valign="top" width="67%">Текущие вложения заявки и досту&shy;пные операции с файлами.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../views/requests/_host_employee_form.php"> host employee form.php</a></td><td align="left" valign="top" width="67%">Поле выбора прини&shy;мающего сотру&shy;дника и связа&shy;нные сведения.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../views/requests/_visitors_form.php"><code>_visitors_form.php</code></a></td><td align="left" valign="top" width="67%">Формы посети&shy;телей, докуме&shy;нтов, автомо&shy;билей, водителя и прицепа.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../views/requests/create.php"><code>create.php</code></a></td><td align="left" valign="top" width="67%">Новая заявка: сроки, площадка, уча&shy;стники, тра&shy;нспорт и докуме&shy;нты.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../views/requests/edit.php"><code>edit.php</code></a></td><td align="left" valign="top" width="67%">Форма измене&shy;ния досту&shy;пной заявки: сроки, уча&shy;стники, тра&shy;нспорт и докуме&shy;нты.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../views/requests/list.php"><code>list.php</code></a></td><td align="left" valign="top" width="67%">Реестр досту&shy;пных заявок с поиском, фильтрами, стату&shy;сами и страни&shy;цами.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../views/requests/view.php"><code>view.php</code></a></td><td align="left" valign="top" width="67%">Карточка заявки с уча&shy;стни&shy;ками, докуме&shy;нтами, комме&shy;нта&shy;риями и историей решений.</td></tr>
</tbody>
</table>
