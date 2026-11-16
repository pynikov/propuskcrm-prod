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
<tr><td align="left" valign="top" width="25%"><code>/login</code></td><td align="left" valign="top" width="25%">Показы&shy;вает форму входа; в публич&shy;ной демон&shy;страции — выбор компании и кабинета.</td><td align="left" valign="top" width="50%"><a href="../modules/auth/authController.php"><code>authController.php</code></a> → <code>login_form</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/403</code></td><td align="left" valign="top" width="25%">Показы&shy;вает страницу отказа в доступе.</td><td align="left" valign="top" width="50%"><a href="../modules/auth/authController.php"><code>authController.php</code></a> → <code>forbidden</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/dashboard</code></td><td align="left" valign="top" width="25%">Показы&shy;вает показа&shy;тели и доступ&shy;ные действия текущей роли.</td><td align="left" valign="top" width="50%"><a href="../modules/auth/authController.php"><code>authController.php</code></a> → <code>dashboard</code></td></tr>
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
<tr><td align="left" valign="top" width="25%"><code>/requests</code></td><td align="left" valign="top" width="25%">Показы&shy;вает доступ&shy;ные заявки с поиском, стату&shy;сами и страни&shy;цами.</td><td align="left" valign="top" width="50%"><a href="../modules/requests/requestsController.php"><code>requestsController.php</code></a> → <code>index</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/requests/create</code></td><td align="left" valign="top" width="25%">Откры&shy;вает форму новой заявки с посети&shy;телями, доку&shy;ментами и транс&shy;портом.</td><td align="left" valign="top" width="50%"><a href="../modules/requests/requestsController.php"><code>requestsController.php</code></a> → <code>create_form</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/requests/edit</code></td><td align="left" valign="top" width="25%">Откры&shy;вает раз&shy;решён&shy;ную для измене&shy;ния заявку.</td><td align="left" valign="top" width="50%"><a href="../modules/requests/requestsController.php"><code>requestsController.php</code></a> → <code>edit_form</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/requests/view</code></td><td align="left" valign="top" width="25%">Показы&shy;вает карточку, участ&shy;ников, машины, вложения, коммен&shy;тарии и историю.</td><td align="left" valign="top" width="50%"><a href="../modules/requests/requestsController.php"><code>requestsController.php</code></a> → <code>view</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/requests/copy</code></td><td align="left" valign="top" width="25%">Откры&shy;вает новую форму на основе доступ&shy;ной заявки; копия сохра&shy;няется отдель&shy;ным дей&shy;ствием.</td><td align="left" valign="top" width="50%"><a href="../modules/requests/requestsController.php"><code>requestsController.php</code></a> → <code>copy</code></td></tr>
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
<tr><td align="left" valign="top" width="25%"><code>/approvals/view</code></td><td align="left" valign="top" width="25%">Показы&shy;вает матери&shy;алы заявки и доступ&shy;ные решения согла&shy;сующего.</td><td align="left" valign="top" width="50%"><a href="../modules/approvals/approvalsController.php"><code>approvalsController.php</code></a> → <code>view</code></td></tr>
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
<tr><td align="left" valign="top" width="25%"><code>/passes</code></td><td align="left" valign="top" width="25%">Показы&shy;вает реестр пропус&shy;ков, поиск и фильтры состоя&shy;ний.</td><td align="left" valign="top" width="50%"><a href="../modules/passes/passesController.php"><code>passesController.php</code></a> → <code>index</code></td></tr>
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
<tr><td align="left" valign="top" width="25%"><code>/kpp</code></td><td align="left" valign="top" width="25%">Показы&shy;вает рабочее место доступ&shy;ного КПП, посети&shy;телей и автомо&shy;били.</td><td align="left" valign="top" width="50%"><a href="../modules/kpp/kppController.php"><code>kppController.php</code></a> → <code>index</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/kpp/view</code></td><td align="left" valign="top" width="25%">Показы&shy;вает пропуск охране и индиви&shy;дуаль&shy;ные или группо&shy;вые действия.</td><td align="left" valign="top" width="50%"><a href="../modules/kpp/kppController.php"><code>kppController.php</code></a> → <code>view</code></td></tr>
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
<tr><td align="left" valign="top" width="25%"><code>/journals/requests</code></td><td align="left" valign="top" width="25%">Показы&shy;вает журнал заявок; раз&shy;решён&shy;ный CSV учиты&shy;вает фильтры и права.</td><td align="left" valign="top" width="50%"><a href="../modules/journals/journalsController.php"><code>journalsController.php</code></a> → <code>requests</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/journals/visits</code></td><td align="left" valign="top" width="25%">Показы&shy;вает события входа и выхода людей.</td><td align="left" valign="top" width="50%"><a href="../modules/journals/journalsController.php"><code>journalsController.php</code></a> → <code>visits</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/journals/transport</code></td><td align="left" valign="top" width="25%">Показы&shy;вает события въезда и выезда автомо&shy;билей.</td><td align="left" valign="top" width="50%"><a href="../modules/journals/journalsController.php"><code>journalsController.php</code></a> → <code>transport</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/journals/audit</code></td><td align="left" valign="top" width="25%">Показы&shy;вает аудит действий в раз&shy;решён&shy;ном контуре.</td><td align="left" valign="top" width="50%"><a href="../modules/journals/journalsController.php"><code>journalsController.php</code></a> → <code>audit</code></td></tr>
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
<tr><td align="left" valign="top" width="25%"><code>/journals/errors</code></td><td align="left" valign="top" width="25%">Показы&shy;вает журнал ошибок админи&shy;страто&shy;ру плат&shy;формы; публич&shy;ное демо исполь&shy;зует примеры.</td><td align="left" valign="top" width="50%"><a href="../modules/errors/errorsController.php"><code>errorsController.php</code></a> → <code>index</code></td></tr>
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
<tr><td align="left" valign="top" width="25%"><code>/notifications</code></td><td align="left" valign="top" width="25%">Показы&shy;вает уведом&shy;ления текущего пользо&shy;вателя и доступ&shy;ные переходы.</td><td align="left" valign="top" width="50%"><a href="../modules/notifications/notificationsController.php"><code>notificationsController.php</code></a> → <code>index</code></td></tr>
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
<tr><td align="left" valign="top" width="25%"><code>/files/download</code></td><td align="left" valign="top" width="25%">Выдаёт раз&shy;решён&shy;ное вложение после проверки пользо&shy;вателя, компании и заявки.</td><td align="left" valign="top" width="50%"><a href="../modules/files/filesController.php"><code>filesController.php</code></a> → <code>download</code></td></tr>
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
<tr><td align="left" valign="top" width="25%"><code>/admin/users</code></td><td align="left" valign="top" width="25%">Показы&shy;вает пользо&shy;вателей плат&shy;формы либо текущей компании.</td><td align="left" valign="top" width="50%"><a href="../modules/admin/adminController.php"><code>adminController.php</code></a> → <code>users</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/admin/users/create</code></td><td align="left" valign="top" width="25%">Откры&shy;вает создание пользо&shy;вателя с ролью и назна&shy;чениями.</td><td align="left" valign="top" width="50%"><a href="../modules/admin/adminController.php"><code>adminController.php</code></a> → <code>user_create_form</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/admin/users/edit</code></td><td align="left" valign="top" width="25%">Откры&shy;вает измене&shy;ние пользо&shy;вателя, роли, актив&shy;ности и назна&shy;чений.</td><td align="left" valign="top" width="50%"><a href="../modules/admin/adminController.php"><code>adminController.php</code></a> → <code>user_edit_form</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/admin/roles</code></td><td align="left" valign="top" width="25%">Показы&shy;вает роли и матрицу разре&shy;шений; назна&shy;чение роли выпол&shy;няется в карточке пользо&shy;вателя.</td><td align="left" valign="top" width="50%"><a href="../modules/admin/adminController.php"><code>adminController.php</code></a> → <code>roles</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/admin/branches</code></td><td align="left" valign="top" width="25%">Показы&shy;вает площадки и формы их создания и измене&shy;ния.</td><td align="left" valign="top" width="50%"><a href="../modules/admin/adminController.php"><code>adminController.php</code></a> → <code>branches</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/admin/checkpoints</code></td><td align="left" valign="top" width="25%">Показы&shy;вает КПП, тип доступа и привязку к площадке.</td><td align="left" valign="top" width="50%"><a href="../modules/admin/adminController.php"><code>adminController.php</code></a> → <code>checkpoints</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/admin/buildings</code></td><td align="left" valign="top" width="25%">Показы&shy;вает здания и помеще&shy;ния с отдель&shy;ными страни&shy;цами списков.</td><td align="left" valign="top" width="50%"><a href="../modules/admin/adminController.php"><code>adminController.php</code></a> → <code>buildings</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/admin/purposes</code></td><td align="left" valign="top" width="25%">Показы&shy;вает цели визита и формы редак&shy;тирова&shy;ния спра&shy;вочника.</td><td align="left" valign="top" width="50%"><a href="../modules/admin/adminController.php"><code>adminController.php</code></a> → <code>purposes</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/admin/companies</code></td><td align="left" valign="top" width="25%">Показы&shy;вает компании и формы управ&shy;ления для админи&shy;страто&shy;ра плат&shy;формы.</td><td align="left" valign="top" width="50%"><a href="../modules/admin/adminController.php"><code>adminController.php</code></a> → <code>companies</code></td></tr>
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
<tr><td align="left" valign="top" width="25%"><a href="../install.php">../install.php</a></td><td align="left" valign="top" width="25%">Владелец новой уста&shy;новки</td><td align="left" valign="top" width="50%">Под&shy;твер&shy;ждение вла&shy;дельца, проверка хостинга, БД, админи&shy;страто&shy;ра, выбор напол&shy;нения, завер&shy;шение.</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="../help.html">../help.html</a></td><td align="left" valign="top" width="25%">Пользо&shy;ватель или админи&shy;стратор</td><td align="left" valign="top" width="50%">Руко&shy;водство по ролям, заявкам, согла&shy;сованию, КПП и настройке компании.</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="../INSTALL.html">../INSTALL.html</a></td><td align="left" valign="top" width="25%">Владелец новой уста&shy;новки</td><td align="left" valign="top" width="50%">Офлайн-инструкция, вклю&shy;чённая в архив для хостинга.</td></tr>
</tbody>
</table>

## Все представления
<table width="100%">
<thead><tr>
<th width="330" align="left">Представление</th>
<th width="670" align="left">Контекст</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="33%"><a href="../views/admin/branches.php"><code>branches.php</code></a></td><td align="left" valign="top" width="67%">Список площадок компании, добав&shy;ление и измене&shy;ние их рекви&shy;зитов и актив&shy;ности.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../views/admin/buildings.php"><code>buildings.php</code></a></td><td align="left" valign="top" width="67%">Здания и помеще&shy;ния площадок: списки, создание и измене&shy;ние доступ&shy;ных объектов.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../views/admin/checkpoints.php"><code>checkpoints.php</code></a></td><td align="left" valign="top" width="67%">Список КПП, привязка к площадке и настройка дей&shy;ствую&shy;щих пунктов контроля.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../views/admin/companies.php"><code>companies.php</code></a></td><td align="left" valign="top" width="67%">Компании плат&shy;формы, их рекви&shy;зиты и создание компании с первым админи&shy;страто&shy;ром.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../views/admin/purposes.php"><code>purposes.php</code></a></td><td align="left" valign="top" width="67%">Спра&shy;вочник целей визита компании: список и формы измене&shy;ния.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../views/admin/roles.php"><code>roles.php</code></a></td><td align="left" valign="top" width="67%">Роли компании, разре&shy;шения действий и права выгрузки журналов.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../views/admin/user_form.php"><code>user_form.php</code></a></td><td align="left" valign="top" width="67%">Создание и измене&shy;ние сотруд&shy;ника, роли, площадок и доступ&shy;ных КПП.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../views/admin/users.php"><code>users.php</code></a></td><td align="left" valign="top" width="67%">Список сотруд&shy;ников с филь&shy;трами и перехо&shy;дами к управ&shy;лению доступом.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../views/approvals/list.php"><code>list.php</code></a></td><td align="left" valign="top" width="67%">Очередь доступ&shy;ных заявок на согла&shy;сование с поиском и филь&shy;трами.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../views/approvals/view.php"><code>view.php</code></a></td><td align="left" valign="top" width="67%">Матери&shy;алы выбран&shy;ной заявки и доступ&shy;ные решения согла&shy;сующего.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../views/auth/_demo_accounts.php"><code>_demo_accounts.php</code></a></td><td align="left" valign="top" width="67%">Выбор компании и готовой роли публич&shy;ной демон&shy;страции.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../views/auth/login.php"><code>login.php</code></a></td><td align="left" valign="top" width="67%">Форма входа с email и паролем; в демон&shy;страции — выбор учебного кабинета.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../views/dashboard/index.php"><code>index.php</code></a></td><td align="left" valign="top" width="67%">Главная текущей роли: показа&shy;тели, доступ&shy;ные действия и послед&shy;ние события.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../views/errors/403.php"><code>403.php</code></a></td><td align="left" valign="top" width="67%">Сообще&shy;ние об отсут&shy;ствии прав на запро&shy;шенное действие или раздел.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../views/errors/404.php"><code>404.php</code></a></td><td align="left" valign="top" width="67%">Сообще&shy;ние о несуще&shy;ствую&shy;щей странице и доступ&shy;ный переход обратно.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../views/errors/journal.php"><code>journal.php</code></a></td><td align="left" valign="top" width="67%">Журнал ошибок для раз&shy;решён&shy;ного админи&shy;страто&shy;ра, поиск и просмотр записей.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../views/install/wizard.php"><code>wizard.php</code></a></td><td align="left" valign="top" width="67%">Формы брау&shy;зерного мастера: требо&shy;вания, БД, хранение, админи&shy;стратор и завер&shy;шение.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../views/journals/audit.php"><code>audit.php</code></a></td><td align="left" valign="top" width="67%">Журнал админи&shy;стра&shy;тивных действий, авторов и измене&shy;ний в доступ&shy;ном контуре.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../views/journals/requests.php"><code>requests.php</code></a></td><td align="left" valign="top" width="67%">Журнал заявок: сроки, участ&shy;ники, состоя&shy;ния и раз&shy;решён&shy;ная выгрузка.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../views/journals/transport.php"><code>transport.php</code></a></td><td align="left" valign="top" width="67%">Журнал въездов и выездов транс&shy;порта с КПП и временем события.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../views/journals/visits.php"><code>visits.php</code></a></td><td align="left" valign="top" width="67%">Журнал входов и выходов посети&shy;телей в пределах раз&shy;решён&shy;ных КПП.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../views/kpp/index.php"><code>index.php</code></a></td><td align="left" valign="top" width="67%">Рабочее место охраны: доступ&shy;ные КПП, поиск и проверка дей&shy;ствую&shy;щих пропус&shy;ков.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../views/kpp/view.php"><code>view.php</code></a></td><td align="left" valign="top" width="67%">Проверка кон&shy;кретно&shy;го пропуска, людей и транс&shy;порта; раз&shy;решён&shy;ные отметки прохода.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../views/layout/_demo_notice.php"><code>_demo_notice.php</code></a></td><td align="left" valign="top" width="67%">Общее преду&shy;прежде&shy;ние о вымыш&shy;ленных данных и режиме про&shy;смотра.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../views/layout/footer.php"><code>footer.php</code></a></td><td align="left" valign="top" width="67%">Общий подвал страницы, сведения разра&shy;ботчика и подклю&shy;чение брау&shy;зерных ресурсов.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../views/layout/header.php"><code>header.php</code></a></td><td align="left" valign="top" width="67%">Общая HTML-шапка, заголо&shy;вок страницы, стили и сведения текущего пользо&shy;вателя.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../views/layout/nav.php"><code>nav.php</code></a></td><td align="left" valign="top" width="67%">Меню доступ&shy;ных разделов в соот&shy;вет&shy;ствии с ролью и разре&shy;шениями пользо&shy;вателя.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../views/notifications/index.php"><code>index.php</code></a></td><td align="left" valign="top" width="67%">Список уведом&shy;лений текущего пользо&shy;вателя и состоя&shy;ние прочте&shy;ния.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../views/passes/list.php"><code>list.php</code></a></td><td align="left" valign="top" width="67%">Реестр доступ&shy;ных пропус&shy;ков с поиском, филь&shy;трами и состоя&shy;ниями допуска.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../views/passes/view.php"><code>view.php</code></a></td><td align="left" valign="top" width="67%">Карточка пропуска: срок, посети&shy;тели, транс&shy;порт и история проходов.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../views/requests/_attachments.php"><code>_attachments.php</code></a></td><td align="left" valign="top" width="67%">Текущие вложения заявки и доступ&shy;ные операции с файлами.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../views/requests/_host_employee_form.php"> host employee form.php</a></td><td align="left" valign="top" width="67%">Поле выбора прини&shy;мающего сотруд&shy;ника и связан&shy;ные сведения.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../views/requests/_visitors_form.php"><code>_visitors_form.php</code></a></td><td align="left" valign="top" width="67%">Формы посети&shy;телей, доку&shy;ментов, автомо&shy;билей, водителя и прицепа.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../views/requests/create.php"><code>create.php</code></a></td><td align="left" valign="top" width="67%">Новая заявка: сроки, площадка, участ&shy;ники, транс&shy;порт и доку&shy;менты.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../views/requests/edit.php"><code>edit.php</code></a></td><td align="left" valign="top" width="67%">Форма измене&shy;ния доступ&shy;ной заявки: сроки, участ&shy;ники, транс&shy;порт и доку&shy;менты.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../views/requests/list.php"><code>list.php</code></a></td><td align="left" valign="top" width="67%">Реестр доступ&shy;ных заявок с поиском, филь&shy;трами, стату&shy;сами и страни&shy;цами.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../views/requests/view.php"><code>view.php</code></a></td><td align="left" valign="top" width="67%">Карточка заявки с участ&shy;никами, доку&shy;ментами, коммен&shy;тариями и историей решений.</td></tr>
</tbody>
</table>
