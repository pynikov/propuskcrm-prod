# Все HTTP-маршруты Пропуск.CRM 1.4.2

В роутере зарегистрированы 58 маршрутов: 31 GET и 27 POST. Это адреса страниц и действий браузерного приложения. Источник — [index.php](../index.php). Вложения выдаются контроллером после авторизации, изменяющие формы проверяют CSRF. В публичном демо сервер запрещает изменения до контроллеров.

## GET · 31 маршрутов
<table width="100%">
<thead><tr>
<th align="left" width="260">Адрес</th>
<th align="left" width="460">Назначение</th>
<th align="left" width="280">Обработчик</th>
</tr></thead>
<tbody>
<tr><td><code>/</code></td><td>Открывает стартовую страницу с учётом авторизации пользователя.</td><td><a href="../modules/auth/authController.php">../modules/auth/authController.php</a> → <code>dashboard</code></td></tr>
<tr><td><code>/login</code></td><td>Показывает форму входа; в публичной демонстрации — выбор компании и кабинета.</td><td><a href="../modules/auth/authController.php">../modules/auth/authController.php</a> → <code>login_form</code></td></tr>
<tr><td><code>/403</code></td><td>Показывает страницу отказа в доступе.</td><td><a href="../modules/auth/authController.php">../modules/auth/authController.php</a> → <code>forbidden</code></td></tr>
<tr><td><code>/dashboard</code></td><td>Показывает показатели и доступные действия текущей роли.</td><td><a href="../modules/auth/authController.php">../modules/auth/authController.php</a> → <code>dashboard</code></td></tr>
<tr><td><code>/requests</code></td><td>Показывает доступные заявки с поиском, статусами и страницами.</td><td><a href="../modules/requests/requestsController.php">../modules/requests/requestsController.php</a> → <code>index</code></td></tr>
<tr><td><code>/requests/create</code></td><td>Открывает форму новой заявки с посетителями, документами и транспортом.</td><td><a href="../modules/requests/requestsController.php">../modules/requests/requestsController.php</a> → <code>create_form</code></td></tr>
<tr><td><code>/requests/edit</code></td><td>Открывает разрешённую для изменения заявку.</td><td><a href="../modules/requests/requestsController.php">../modules/requests/requestsController.php</a> → <code>edit_form</code></td></tr>
<tr><td><code>/requests/view</code></td><td>Показывает карточку, участников, машины, вложения, комментарии и историю.</td><td><a href="../modules/requests/requestsController.php">../modules/requests/requestsController.php</a> → <code>view</code></td></tr>
<tr><td><code>/requests/copy</code></td><td>Открывает новую форму на основе доступной заявки; копия сохраняется отдельным действием.</td><td><a href="../modules/requests/requestsController.php">../modules/requests/requestsController.php</a> → <code>copy</code></td></tr>
<tr><td><code>/approvals</code></td><td>Показывает очередь заявок для согласования и фильтры.</td><td><a href="../modules/approvals/approvalsController.php">../modules/approvals/approvalsController.php</a> → <code>index</code></td></tr>
<tr><td><code>/approvals/view</code></td><td>Показывает материалы заявки и доступные решения согласующего.</td><td><a href="../modules/approvals/approvalsController.php">../modules/approvals/approvalsController.php</a> → <code>view</code></td></tr>
<tr><td><code>/passes</code></td><td>Показывает реестр пропусков, поиск и фильтры состояний.</td><td><a href="../modules/passes/passesController.php">../modules/passes/passesController.php</a> → <code>index</code></td></tr>
<tr><td><code>/passes/view</code></td><td>Показывает состав пропуска, условия и историю проходов.</td><td><a href="../modules/passes/passesController.php">../modules/passes/passesController.php</a> → <code>view</code></td></tr>
<tr><td><code>/kpp</code></td><td>Показывает рабочее место доступного КПП, посетителей и автомобили.</td><td><a href="../modules/kpp/kppController.php">../modules/kpp/kppController.php</a> → <code>index</code></td></tr>
<tr><td><code>/kpp/view</code></td><td>Показывает пропуск охране и индивидуальные или групповые действия.</td><td><a href="../modules/kpp/kppController.php">../modules/kpp/kppController.php</a> → <code>view</code></td></tr>
<tr><td><code>/journals/requests</code></td><td>Показывает журнал заявок; разрешённый CSV учитывает фильтры и права.</td><td><a href="../modules/journals/journalsController.php">../modules/journals/journalsController.php</a> → <code>requests</code></td></tr>
<tr><td><code>/journals/visits</code></td><td>Показывает события входа и выхода людей.</td><td><a href="../modules/journals/journalsController.php">../modules/journals/journalsController.php</a> → <code>visits</code></td></tr>
<tr><td><code>/journals/transport</code></td><td>Показывает события въезда и выезда автомобилей.</td><td><a href="../modules/journals/journalsController.php">../modules/journals/journalsController.php</a> → <code>transport</code></td></tr>
<tr><td><code>/journals/audit</code></td><td>Показывает аудит действий в разрешённом контуре.</td><td><a href="../modules/journals/journalsController.php">../modules/journals/journalsController.php</a> → <code>audit</code></td></tr>
<tr><td><code>/journals/errors</code></td><td>Показывает журнал ошибок администратору платформы; публичное демо использует примеры.</td><td><a href="../modules/errors/errorsController.php">../modules/errors/errorsController.php</a> → <code>index</code></td></tr>
<tr><td><code>/notifications</code></td><td>Показывает уведомления текущего пользователя и доступные переходы.</td><td><a href="../modules/notifications/notificationsController.php">../modules/notifications/notificationsController.php</a> → <code>index</code></td></tr>
<tr><td><code>/files/download</code></td><td>Выдаёт разрешённое вложение после проверки пользователя, компании и заявки.</td><td><a href="../modules/files/filesController.php">../modules/files/filesController.php</a> → <code>download</code></td></tr>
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

## POST · 27 маршрутов
<table width="100%">
<thead><tr>
<th align="left" width="260">Адрес</th>
<th align="left" width="460">Назначение</th>
<th align="left" width="280">Обработчик</th>
</tr></thead>
<tbody>
<tr><td><code>/login</code></td><td>Проверяет email и пароль, лимиты входа и создаёт сессию.</td><td><a href="../modules/auth/authController.php">../modules/auth/authController.php</a> → <code>login</code></td></tr>
<tr><td><code>/logout</code></td><td>Завершает текущую сессию.</td><td><a href="../modules/auth/authController.php">../modules/auth/authController.php</a> → <code>logout</code></td></tr>
<tr><td><code>/requests/create</code></td><td>Сохраняет новую заявку как черновик либо отправляет на согласование.</td><td><a href="../modules/requests/requestsController.php">../modules/requests/requestsController.php</a> → <code>create</code></td></tr>
<tr><td><code>/requests/edit</code></td><td>Сохраняет разрешённые изменения и повторную подачу после доработки.</td><td><a href="../modules/requests/requestsController.php">../modules/requests/requestsController.php</a> → <code>edit</code></td></tr>
<tr><td><code>/requests/submit</code></td><td>Отправляет черновик на согласование.</td><td><a href="../modules/requests/requestsController.php">../modules/requests/requestsController.php</a> → <code>submit</code></td></tr>
<tr><td><code>/requests/cancel</code></td><td>Отменяет доступную заявку по правилам её состояния.</td><td><a href="../modules/requests/requestsController.php">../modules/requests/requestsController.php</a> → <code>cancel</code></td></tr>
<tr><td><code>/requests/recall</code></td><td>Возвращает ожидающую согласования заявку в черновик.</td><td><a href="../modules/requests/requestsController.php">../modules/requests/requestsController.php</a> → <code>recall</code></td></tr>
<tr><td><code>/requests/delete</code></td><td>Удаляет заявку при отдельном разрешении и допустимом состоянии.</td><td><a href="../modules/requests/requestsController.php">../modules/requests/requestsController.php</a> → <code>delete</code></td></tr>
<tr><td><code>/approvals/approve</code></td><td>Согласовывает заявку и выпускает пропуск в транзакции.</td><td><a href="../modules/approvals/approvalsController.php">../modules/approvals/approvalsController.php</a> → <code>approve</code></td></tr>
<tr><td><code>/approvals/reject</code></td><td>Отклоняет заявку с причиной.</td><td><a href="../modules/approvals/approvalsController.php">../modules/approvals/approvalsController.php</a> → <code>reject</code></td></tr>
<tr><td><code>/approvals/revise</code></td><td>Возвращает заявку на доработку с замечанием.</td><td><a href="../modules/approvals/approvalsController.php">../modules/approvals/approvalsController.php</a> → <code>revise</code></td></tr>
<tr><td><code>/passes/revoke</code></td><td>Аннулирует пропуск с указанием причины.</td><td><a href="../modules/passes/passesController.php">../modules/passes/passesController.php</a> → <code>revoke</code></td></tr>
<tr><td><code>/kpp/event</code></td><td>Записывает индивидуальный проход или проезд с проверкой КПП и текущего состояния.</td><td><a href="../modules/kpp/kppController.php">../modules/kpp/kppController.php</a> → <code>event</code></td></tr>
<tr><td><code>/kpp/group-event</code></td><td>Записывает вход или выход группы по пропуску без повторного учёта события.</td><td><a href="../modules/kpp/kppController.php">../modules/kpp/kppController.php</a> → <code>group_event</code></td></tr>
<tr><td><code>/admin/users/save</code></td><td>Создаёт или изменяет пользователя, роль и назначения на площадки и КПП.</td><td><a href="../modules/admin/adminController.php">../modules/admin/adminController.php</a> → <code>user_save</code></td></tr>
<tr><td><code>/admin/users/toggle</code></td><td>Включает или блокирует пользователя с проверкой административных ограничений.</td><td><a href="../modules/admin/adminController.php">../modules/admin/adminController.php</a> → <code>user_toggle</code></td></tr>
<tr><td><code>/admin/branches/save</code></td><td>Сохраняет площадку текущей компании.</td><td><a href="../modules/admin/adminController.php">../modules/admin/adminController.php</a> → <code>branch_save</code></td></tr>
<tr><td><code>/admin/checkpoints/save</code></td><td>Сохраняет КПП с проверкой компании и площадки.</td><td><a href="../modules/admin/adminController.php">../modules/admin/adminController.php</a> → <code>checkpoint_save</code></td></tr>
<tr><td><code>/admin/buildings/save</code></td><td>Сохраняет здание в разрешённой площадке.</td><td><a href="../modules/admin/adminController.php">../modules/admin/adminController.php</a> → <code>building_save</code></td></tr>
<tr><td><code>/admin/rooms/save</code></td><td>Сохраняет помещение в разрешённом здании.</td><td><a href="../modules/admin/adminController.php">../modules/admin/adminController.php</a> → <code>room_save</code></td></tr>
<tr><td><code>/admin/purposes/save</code></td><td>Сохраняет цель визита.</td><td><a href="../modules/admin/adminController.php">../modules/admin/adminController.php</a> → <code>purpose_save</code></td></tr>
<tr><td><code>/admin/companies/save</code></td><td>Создаёт или изменяет компанию; при создании формирует её роли и администратора.</td><td><a href="../modules/admin/adminController.php">../modules/admin/adminController.php</a> → <code>company_save</code></td></tr>
<tr><td><code>/notifications/read</code></td><td>Отмечает прочитанными уведомления текущего пользователя.</td><td><a href="../modules/notifications/notificationsController.php">../modules/notifications/notificationsController.php</a> → <code>mark_read</code></td></tr>
<tr><td><code>/files/upload</code></td><td>Проверяет содержимое PDF/JPEG/PNG, лимиты и сохраняет вложение в закрытой папке.</td><td><a href="../modules/files/filesController.php">../modules/files/filesController.php</a> → <code>upload</code></td></tr>
<tr><td><code>/files/delete</code></td><td>Удаляет разрешённое вложение с согласованным изменением метаданных и файла.</td><td><a href="../modules/files/filesController.php">../modules/files/filesController.php</a> → <code>delete</code></td></tr>
<tr><td><code>/errors/client</code></td><td>Принимает ограниченные CSRF-защищённые сообщения клиентских ошибок.</td><td><a href="../modules/errors/errorsController.php">../modules/errors/errorsController.php</a> → <code>client</code></td></tr>
<tr><td><code>/journals/errors/clear</code></td><td>Очищает журнал ошибок только администратору платформы в рабочем режиме.</td><td><a href="../modules/errors/errorsController.php">../modules/errors/errorsController.php</a> → <code>clear</code></td></tr>
</tbody>
</table>

## Дополнительные точки входа

<table width="100%">
<thead><tr>
<th align="left" width="250">Адрес или файл</th>
<th align="left" width="450">Запуск</th>
<th align="left" width="300">Результат</th>
</tr></thead>
<tbody>
<tr><td><code>/install.php</code></td><td>Браузер владельца новой установки</td><td>Отдельный защищённый мастер; после успеха удаляется или блокируется.</td></tr>
<tr><td><code>/help.html</code></td><td>Браузер</td><td>Открывает пользовательское руководство.</td></tr>
<tr><td><code>/INSTALL.html</code></td><td>Браузер либо локальный файл из архива</td><td>Открывает инструкцию установки.</td></tr>
<tr><td><code>HEAD</code></td><td>Веб-сервер и клиент</td><td>Использует соответствующий GET-обработчик без отдельного маршрута.</td></tr>
<tr><td><code>GET ?export=csv</code></td><td>Пользователь с journal.print</td><td>Выгружает разрешённый журнал по всем выбранным фильтрам, а не только страницу.</td></tr>
</tbody>
</table>
