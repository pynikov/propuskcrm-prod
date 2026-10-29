<p align="center"><img src="assets/images/propuskcrm-identity.png" width="112" alt="Пропуск.CRM — охранник у КПП со шлагбаумом"></p>

<h1 align="center">Пропуск.CRM · PropuskCRM</h1>

<p align="center"><strong>Заявки на визит · Согласование · Пропуска · Контроль КПП</strong></p>

<p align="center"><strong>Версия 1.4.2</strong> &nbsp; · &nbsp; Веб-платформа для нескольких компаний</p>

<p align="center"><a href="https://propuskcrm.wdsr.ru/login"><strong>🚀 Открыть демонстрацию</strong></a> &nbsp; · &nbsp; <a href="https://github.com/pynikov/propuskcrm-prod/releases/latest"><strong>📦 Скачать установщик</strong></a> &nbsp; · &nbsp; <a href="https://propuskcrm.wdsr.ru/help.html"><strong>📖 Руководство по CRM</strong></a></p>


<a name="sections"></a>

### Разделы

<table align="center" width="100%">
<tr><td align="center" width="250"><a href="#overview">📌<br><strong>Обзор</strong></a></td><td align="center" width="250"><a href="#demo">🔑<br><strong>Демо и пароли</strong></a></td><td align="center" width="250"><a href="#installation">🛠️<br><strong>Установка</strong></a></td><td align="center" width="250"><a href="#screens">💻<br><strong>Основные экраны</strong></a></td></tr>
<tr><td align="center" width="250"><a href="#architecture">🧭<br><strong>Архитектура</strong></a></td><td align="center" width="250"><a href="#structure">📂<br><strong>Структура</strong></a></td><td align="center" width="250"><a href="#public">🌐<br><strong>Публичная часть</strong></a></td><td align="center" width="250"><a href="#workspaces">👥<br><strong>Кабинеты</strong></a></td></tr>
<tr><td align="center" width="250"><a href="#administration">🔐<br><strong>Администрирование</strong></a></td><td align="center" width="250"><a href="#backend">🔧<br><strong>Серверная часть</strong></a></td><td align="center" width="250"><a href="#technologies">🧰<br><strong>Технологии</strong></a></td><td align="center" width="250"><a href="#database">💾<br><strong>База данных</strong></a></td></tr>
<tr><td align="center" width="250"><a href="#history">🕘<br><strong>История</strong></a></td><td align="center" width="250"><a href="docs/INDEX.md">📚<br><strong>Документация</strong></a></td><td align="center" width="250"><a href="https://github.com/pynikov/propuskcrm-prod/releases/latest">📦<br><strong>Скачать версию</strong></a></td><td align="center" width="250"><a href="https://propuskcrm.wdsr.ru/login">🚀<br><strong>Открыть демо</strong></a></td></tr>
</table>

На телефоне широкие таблицы и меню можно прокручивать по горизонтали.

---


<a name="overview"></a>

## 📌 Описание приложения

**Пропуск.CRM** — система для оформления визитов людей и транспорта, согласования доступа и учёта проходов через контрольно-пропускные пункты. Она подходит организациям с одной или несколькими площадками, а также нескольким независимым компаниям в одной установке.

Инициатор оформляет заявку: выбирает площадку и КПП, сроки, принимающего сотрудника, добавляет посетителей, документы и при необходимости автомобили. Согласующий проверяет материалы и принимает решение. После согласования охрана проверяет пропуск и отмечает вход, выход, въезд или выезд. Участники видят историю и уведомления в пределах своих прав.

**Рабочий путь:** заявка → согласование → пропуск → проверка на КПП → события посещения и журналы.

<table width="100%">
<thead><tr>
<th align="left" width="330">Направление</th>
<th align="left" width="670">Что делает пользователь</th>
</tr></thead>
<tbody>
<tr><td>Несколько компаний</td><td>Одна установка и один домен; каждая компания ведёт свои площадки, сотрудников, заявки и пропуска.</td></tr>
<tr><td>Заявки на визит</td><td>Разовые и многоразовые посещения; люди, транспорт и комбинированный доступ; принимающий сотрудник, здание, помещение и цель визита.</td></tr>
<tr><td>Согласование</td><td>Черновик, отправка, возврат на доработку, отклонение, согласование и выпуск пропуска с историей решений.</td></tr>
<tr><td>Контрольно-пропускной пункт</td><td>Проверка сроков и состава пропуска, индивидуальный или групповой вход и выход, въезд и выезд транспорта.</td></tr>
<tr><td>Документы и вложения</td><td>Данные документов посетителей и закрытые PDF/JPEG/PNG, которые скачиваются после проверки доступа.</td></tr>
<tr><td>Журналы и уведомления</td><td>Поиск и фильтры, серверные страницы списков, выгрузка по разрешению роли, аудит и уведомления внутри CRM.</td></tr>
</tbody>
</table>

<details>
<summary><strong>👥 Роли и доступ · 6 ролей</strong></summary>

<table width="100%">
<thead><tr>
<th align="left" width="260">Роль</th>
<th align="left" width="170">Код</th>
<th align="left" width="570">Рабочее пространство</th>
</tr></thead>
<tbody>
<tr><td>Администратор платформы</td><td><code>global_admin</code></td><td>Создаёт компании с их администраторами, управляет пользователями платформы, смотрит общий аудит и журнал ошибок.</td></tr>
<tr><td>Администратор компании</td><td><code>company_admin</code></td><td>Настраивает свою компанию: сотрудников, площадки, КПП, здания, помещения и цели визита; работает с заявками, согласованием, пропусками и журналами в пределах выданных прав.</td></tr>
<tr><td>Инициатор</td><td><code>initiator</code></td><td>Оформляет собственные заявки, прикладывает документы, отправляет на согласование, исправляет замечания и следит за результатом.</td></tr>
<tr><td>Согласующий</td><td><code>approver</code></td><td>Проверяет заявки своей компании, согласовывает, отклоняет с причиной или возвращает на доработку.</td></tr>
<tr><td>Охранник</td><td><code>guard</code></td><td>Проверяет пропуска и фиксирует проходы людей и проезды транспорта только на назначенных КПП.</td></tr>
<tr><td>Старший охраны</td><td><code>senior_guard</code></td><td>Контролирует доступные КПП компании, просматривает пропуска и журналы и выполняет разрешённые операции охраны.</td></tr>
</tbody>
</table>

Роли действуют внутри компании. Инициатор ограничен собственными заявками, охрана — назначенными КПП; административный просмотр зависит от разрешений. Роль назначается в карточке сотрудника, её состав виден в матрице ролей. Право на CSV и штатную печать журнала проверяется отдельно.

</details>

<p align="right"><a href="#sections">↑ К разделам</a></p>

---


<a name="demo"></a>

## 🔑 Демонстрация и доступы

Откройте [демонстрационную платформу](https://propuskcrm.wdsr.ru/login), выберите компанию и кабинет. Для ручного входа используйте таблицу ниже. Все логины и пароли в этой таблице предназначены для отдельного публичного демо.

**Общий пароль публичных аккаунтов:** `создаётся случайно`

Публичная версия работает только для просмотра: можно изучать кабинеты, формы, карточки, журналы и разрешённые выгрузки. Сохранение, согласование, загрузка, удаление и отметки проходов запрещены сервером. Данные вымышлены; реальные документы посетителей сюда загружать не следует.

<details>
<summary><strong>🔑 Все демонстрационные доступы · 11 учётных записей</strong></summary>

<table width="100%">
<thead><tr>
<th align="left" width="140">Контур</th>
<th align="left" width="240">Кабинет</th>
<th align="left" width="390">Email для входа</th>
<th align="left" width="230">Пароль</th>
</tr></thead>
<tbody>
<tr><td>Платформа</td><td>Администратор платформы</td><td><code>global@demo.invalid</code></td><td><code>создаётся случайно</code></td></tr>
<tr><td>Альфа</td><td>Администратор компании</td><td><code>company-admin@alpha.demo.invalid</code></td><td><code>создаётся случайно</code></td></tr>
<tr><td>Альфа</td><td>Инициатор</td><td><code>initiator@alpha.demo.invalid</code></td><td><code>создаётся случайно</code></td></tr>
<tr><td>Альфа</td><td>Согласующий</td><td><code>approver@alpha.demo.invalid</code></td><td><code>создаётся случайно</code></td></tr>
<tr><td>Альфа</td><td>Охранник</td><td><code>guard@alpha.demo.invalid</code></td><td><code>создаётся случайно</code></td></tr>
<tr><td>Альфа</td><td>Старший охраны</td><td><code>senior-guard@alpha.demo.invalid</code></td><td><code>создаётся случайно</code></td></tr>
<tr><td>Бета</td><td>Администратор компании</td><td><code>company-admin@beta.demo.invalid</code></td><td><code>создаётся случайно</code></td></tr>
<tr><td>Бета</td><td>Инициатор</td><td><code>initiator@beta.demo.invalid</code></td><td><code>создаётся случайно</code></td></tr>
<tr><td>Бета</td><td>Согласующий</td><td><code>approver@beta.demo.invalid</code></td><td><code>создаётся случайно</code></td></tr>
<tr><td>Бета</td><td>Охранник</td><td><code>guard@beta.demo.invalid</code></td><td><code>создаётся случайно</code></td></tr>
<tr><td>Бета</td><td>Старший охраны</td><td><code>senior-guard@beta.demo.invalid</code></td><td><code>создаётся случайно</code></td></tr>
</tbody>
</table>

</details>

### Учебные данные в собственной установке

Если при установке включить учебное наполнение, мастер создаст **две компании, 560 заявок, 280 пропусков, 740 посетителей, 320 автомобилей и 560 PDF-вложений**. Используются обычные вымышленные ФИО, компании, телефоны и номера документов. Представлены все статусы, типы доступа и пользователи всех ролей; количества достаточно для проверки следующих страниц даже при размере списка 100 записей.

Учебная установка **позволяет изменения**. Выбранные вами email и пароль администратора сохраняются. Десять учебных аккаунтов получают разные случайные пароли, показанные один раз после установки. Общий пароль публичного демо в такую установку не переносится.

Для рабочего запуска без примеров оставьте выбор «Чистая система». [Подробности демонстрационного режима](docs/DEMO.md).


<p align="right"><a href="#sections">↑ К разделам</a></p>

---


<a name="installation"></a>

## 🛠️ Установка

### Установка через браузер на обычный хостинг

1. Скачайте **PropuskCRM-1.4.2-hosting.zip** из [релиза](https://github.com/pynikov/propuskcrm-prod/releases/latest).
2. В панели хостинга подключите отдельный домен с HTTPS и выберите PHP 8.3 или новее. Создайте пустую базу MySQL 8.0 или новее и пользователя с доступом к ней.
3. Распакуйте **весь архив** в папку сайта, включая скрытые `.htaccess` и `.user.ini`.
4. Откройте адрес своего сайта. `index.php` сам откроет мастер. Нажмите **«Начать установку»**.
5. Пройдите проверку хостинга и введите имя базы, пользователя и пароль из панели. Остальные параметры мастер предложит сам.
6. Укажите своё имя, email и пароль администратора. На итоговом шаге выберите чистую систему или учебные данные и нажмите **«Установить PropuskCRM»**.
7. Дождитесь завершения. При учебном наполнении сохраните показанные пароли дополнительных ролей.
8. Нажмите **«Открыть вход в систему»** и войдите с выбранными email и паролем.

После успеха мастер сам удаляет `install.php`. Если хостинг запретит удаление, он попросит удалить **только этот файл** через файловый менеджер. Повторная установка в любом случае заблокирована; сайт уже открывает рабочую CRM.

<details>
<summary><strong>🛠️ Как начинается установка 1.4.2</strong></summary>

После загрузки архива сайт сам открывает этот экран. Достаточно нажать «Начать установку».

<p><a href="screenshots/1.4.2/00-installer-start.jpg"><img src="screenshots/1.4.2/00-installer-start.jpg" width="900" alt="Начало обычной установки Пропуск.CRM 1.4.2"></a></p>

</details>

Стандартного пароля владельца нет. Пароль администратора должен содержать не менее 12 символов и не более 72 байт UTF-8. Установщик не очищает существующую базу: для первого развёртывания нужна новая пустая база. Программа устанавливается в корень отдельного домена; размещение в подпапке не поддерживается.

### Где хранить файлы

<table width="100%">
<thead><tr>
<th align="left" width="330">Вариант</th>
<th align="left" width="670">Что выбирает пользователь</th>
</tr></thead>
<tbody>
<tr><td>Автоматический выбор</td><td>По умолчанию. Мастер сначала проверяет внешнюю папку; при ограничениях хостинга сам выбирает защищённую папку сайта и проверяет HTTP-защиту.</td></tr>
<tr><td>В защищённой папке сайта</td><td>Вариант для ограниченного хостинга. Мастер проверяет по HTTP, что приватные файлы недоступны; при неуспехе не продолжает установку.</td></tr>
<tr><td>Внешний путь вручную</td><td>Дополнительная настройка для администратора, которому известен разрешённый абсолютный путь.</td></tr>
</tbody>
</table>

Не выставляйте права 777. Каталоги и файлы создаются с ограниченным доступом. Для Nginx учитываются правила веб-сервера; `.htaccess` работает в Apache и не настраивает Nginx. После переноса сайта закрытость хранилища следует проверить снова.

<details>
<summary><strong>🛠️ Требования хостинга и библиотеки</strong></summary>

<table width="100%">
<thead><tr>
<th align="left" width="330">Требование</th>
<th align="left" width="670">Что проверяется мастером</th>
</tr></thead>
<tbody>
<tr><td>PHP 8.3+</td><td>Версия, сессии, случайные данные, bcrypt, буферизация вывода и необходимые функции.</td></tr>
<tr><td>Расширения PHP</td><td>PDO, pdo_mysql, mbstring, fileinfo, OpenSSL, DOM, JSON, session, filter, hash, ctype.</td></tr>
<tr><td>MySQL 8.0+</td><td>Доступ к пустой базе, InnoDB, utf8mb4, создание таблиц и внешних ключей, чтение и изменение данных.</td></tr>
<tr><td>Лимиты</td><td>Рекомендуемые upload_max_filesize=10M, post_max_size=12M, max_input_vars=10000; фактические значения и доступность временных папок проверяются.</td></tr>
<tr><td>Буферизация</td><td>output_buffering=Off допустим, если работает программный ob_start.</td></tr>
<tr><td>Папки</td><td>Запись конфигурации, сессий, временных файлов и приватных вложений.</td></tr>
<tr><td>Веб-сервер</td><td>Nginx/PHP-FPM либо Apache с обработчиком PHP, правилами маршрутизации и запретом служебных папок.</td></tr>
</tbody>
</table>

</details>

**После установки:** администратор платформы создаёт компании и их администраторов. Администратор компании добавляет площадки, КПП, справочники и сотрудников. Затем можно проверить цепочку «заявка → согласование → вход → выход» и настроить почасовую фоновую задачу из [серверного раздела](#backend).

[Подробная инструкция и CLI-вариант](docs/INSTALL.md) · [Руководство по работе](https://propuskcrm.wdsr.ru/help.html) · [Требования безопасности](SECURITY.md).


<p align="right"><a href="#sections">↑ К разделам</a></p>

---


<a name="screens"></a>

## 💻 Основные экраны

Основные рабочие пространства Пропуск.CRM. Кабинеты показаны на снимках версии 1.4.1; новый мастер установки — на снимках 1.4.2. Каждый снимок раскрывается отдельно и открывается в полном размере. Набор получен 29.10.2026; кабинеты показывают публичную демонстрацию с вымышленными данными. Экраны мастера показывают установку с учебным наполнением.

[Скриншоты: 41 снимок с ролями и состояниями](docs/SCREENSHOTS.md) · [Полная карта интерфейса](docs/UI_MAP.md).

<details>
<summary><strong>💻 Вход в систему</strong></summary>

Выбор демонстрационной компании и одного из шести кабинетов.

<p align="center"><a href="screenshots/1.4.1/00-login.jpg"><img src="screenshots/1.4.1/00-login.jpg" width="900" alt="Вход в систему — Гость"></a></p>

*Гость. Версия 1.4.1 · 29.10.2026. Публичное демо, вымышленные данные, только просмотр.*

</details>

<details>
<summary><strong>💻 Кабинет администратора платформы</strong></summary>

Обзор компаний, пользователей и административных действий.

<p align="center"><a href="screenshots/1.4.1/01-global-dashboard.jpg"><img src="screenshots/1.4.1/01-global-dashboard.jpg" width="900" alt="Кабинет администратора платформы — Администратор платформы"></a></p>

*Администратор платформы. Версия 1.4.1 · 29.10.2026. Публичное демо, вымышленные данные, только просмотр.*

</details>

<details>
<summary><strong>💻 Дашборд компании</strong></summary>

Показатели заявок и пропусков, быстрые действия и уведомления.

<p align="center"><a href="screenshots/1.4.1/02-company-dashboard.jpg"><img src="screenshots/1.4.1/02-company-dashboard.jpg" width="900" alt="Дашборд компании — Администратор компании"></a></p>

*Администратор компании. Версия 1.4.1 · 29.10.2026. Публичное демо, вымышленные данные, только просмотр.*

</details>

<details>
<summary><strong>💻 Кабинет инициатора</strong></summary>

Собственные заявки и результаты согласования.

<p align="center"><a href="screenshots/1.4.1/03-initiator-dashboard.jpg"><img src="screenshots/1.4.1/03-initiator-dashboard.jpg" width="900" alt="Кабинет инициатора — Инициатор"></a></p>

*Инициатор. Версия 1.4.1 · 29.10.2026. Публичное демо, вымышленные данные, только просмотр.*

</details>

<details>
<summary><strong>💻 Кабинет согласующего</strong></summary>

Заявки и доступные действия согласования.

<p align="center"><a href="screenshots/1.4.1/04-approver-dashboard.jpg"><img src="screenshots/1.4.1/04-approver-dashboard.jpg" width="900" alt="Кабинет согласующего — Согласующий"></a></p>

*Согласующий. Версия 1.4.1 · 29.10.2026. Публичное демо, вымышленные данные, только просмотр.*

</details>

<details>
<summary><strong>💻 Рабочее место охранника</strong></summary>

Выбран назначенный КПП, показаны доступные пропуска.

<p align="center"><a href="screenshots/1.4.1/05-guard-kpp.jpg"><img src="screenshots/1.4.1/05-guard-kpp.jpg" width="900" alt="Рабочее место охранника — Охранник"></a></p>

*Охранник. Версия 1.4.1 · 29.10.2026. Публичное демо, вымышленные данные, только просмотр.*

</details>

<details>
<summary><strong>💻 Рабочее место старшего охраны</strong></summary>

Общий контроль доступных КПП компании.

<p align="center"><a href="screenshots/1.4.1/06-senior-kpp.jpg"><img src="screenshots/1.4.1/06-senior-kpp.jpg" width="900" alt="Рабочее место старшего охраны — Старший охраны"></a></p>

*Старший охраны. Версия 1.4.1 · 29.10.2026. Публичное демо, вымышленные данные, только просмотр.*

</details>

<details>
<summary><strong>💻 Карточка заявки</strong></summary>

Условия визита, участники, транспорт, документы и история.

<p align="center"><a href="screenshots/1.4.1/08-request-card.jpg"><img src="screenshots/1.4.1/08-request-card.jpg" width="900" alt="Карточка заявки — Администратор компании"></a></p>

*Администратор компании. Версия 1.4.1 · 29.10.2026. Публичное демо, вымышленные данные, только просмотр.*

</details>

<details>
<summary><strong>💻 Проверка требований установщика</strong></summary>

Проверка PHP, расширений и прав доступа к папкам.

<p align="center"><a href="screenshots/1.4.2/01-installer-requirements.jpg"><img src="screenshots/1.4.2/01-installer-requirements.jpg" width="900" alt="Проверка требований установщика — Владелец новой установки"></a></p>

*Владелец новой установки. Версия 1.4.2 · 29.10.2026. Проверка требований хостинга.*

</details>


<p align="right"><a href="#sections">↑ К разделам</a></p>

---


<a name="architecture"></a>

## 🧭 Архитектура комплекса

<p align="center"><a href="docs/assets/readme-platform-architecture.svg"><img src="docs/assets/readme-platform-architecture.svg" width="1000" alt="Архитектура платформы Пропуск.CRM:  роли, кабинеты, деловые операции и данные компаний"></a></p>

<details>
<summary><strong>🧩 Компоненты платформы · 6 компонентов</strong></summary>

<table width="100%">
<thead><tr>
<th align="left" width="330">Компонент</th>
<th align="left" width="670">Назначение</th>
</tr></thead>
<tbody>
<tr><td>Роли</td><td>Разграничивают платформу, компанию, инициирование, согласование и охрану.</td></tr>
<tr><td>Кабинеты браузера</td><td>Дают формы, карточки, таблицы, фильтры и уведомления.</td></tr>
<tr><td>Заявки и решения</td><td>Сохраняют участников визита и историю согласования.</td></tr>
<tr><td>Пропуска и КПП</td><td>Определяют условия допуска и фактические события людей и машин.</td></tr>
<tr><td>Авторизация</td><td>Проверяет сессию, разрешение, компанию, владельца и назначенный КПП.</td></tr>
<tr><td>Данные и файлы</td><td>Хранят сведения в MySQL, а вложения — в закрытом хранилище.</td></tr>
</tbody>
</table>

</details>

<p align="center"><a href="docs/assets/readme-server-architecture.svg"><img src="docs/assets/readme-server-architecture.svg" width="1000" alt="Серверная архитектура: Nginx или Apache, PHP, MySQL, приватные файлы и фоновая задача"></a></p>

<details>
<summary><strong>🔧 Потоки серверной части · 9 потоков</strong></summary>

<table width="100%">
<thead><tr>
<th align="left" width="330">Поток</th>
<th align="left" width="670">Результат</th>
</tr></thead>
<tbody>
<tr><td>Браузер→веб-сервер</td><td>HTTPS доставляет страницы, формы и разрешённые файлы.</td></tr>
<tr><td>Веб-сервер→PHP</td><td>Маршрутизация передаёт прикладные запросы обработчику PHP, закрывает служебные папки.</td></tr>
<tr><td>Роутер→сессия</td><td>Определяется пользователь и проверяются права до деловых операций.</td></tr>
<tr><td>Контроллеры→MySQL</td><td>Подготовленные запросы и транзакции сохраняют решения и события.</td></tr>
<tr><td>Форма→приватные вложения</td><td>MIME, размер, квота и доступ проверяются перед сохранением.</td></tr>
<tr><td>Карточка→скачивание</td><td>Контроллер повторно проверяет доступ и выдаёт разрешённый файл.</td></tr>
<tr><td>Заявка→уведомления</td><td>Участники получают внутренние сообщения с доступными ссылками.</td></tr>
<tr><td>Расписание→housekeeping</td><td>Почасовая задача синхронизирует истечение, напоминания и очистку бесхозных файлов.</td></tr>
<tr><td>Ошибки→приватный журнал</td><td>Диагностика хранится отдельно; значения аргументов функций в стек не записываются.</td></tr>
</tbody>
</table>

</details>

Схемы описывают поставляемое приложение и варианты установки. Правила для Nginx и PHP-FPM доступны в [deploy](deploy); Apache использует корневой [.htaccess](.htaccess).

<p align="right"><a href="#sections">↑ К разделам</a></p>

---


<a name="structure"></a>

## 📂 Структура проекта

Репозиторий Пропуск.CRM 1.4.2 содержит **196 отслеживаемых файлов** и **49 каталогов** без корня. Источник подсчёта — список файлов ветки `main`, сохранённый в [полном реестре](docs/REPOSITORY_INVENTORY.json). Рабочие данные, логи, сессии, вложения посетителей, `.env` и резервные копии в эти числа не входят.

<p align="center"><a href="docs/assets/readme-structure.svg"><img src="docs/assets/readme-structure.svg" width="1000" alt="Структура Пропуск.CRM: 196 файлов, 49 каталогов"></a></p>

На иллюстрации количество файлов и вложенных каталогов в поддеревьях подсчитано рекурсивно. В таблице ниже количества **прямые**: файлы и подкаталоги непосредственно в указанном каталоге. Корень учтён отдельной строкой, а не дополнительным каталогом.

<details>
<summary><strong>📂 Все 49 каталогов и корень</strong></summary>

<table width="100%"><thead><tr><th width="600">Каталог</th><th width="200">Файлов напрямую</th><th width="200">Подкаталогов напрямую</th></tr></thead><tbody>
<tr><td><code>.</code></td><td>16</td><td>14</td></tr>
<tr><td><code>.github/</code></td><td>0</td><td>1</td></tr>
<tr><td><code>.github/workflows/</code></td><td>2</td><td>0</td></tr>
<tr><td><code>assets/</code></td><td>0</td><td>5</td></tr>
<tr><td><code>assets/css/</code></td><td>3</td><td>0</td></tr>
<tr><td><code>assets/icons/</code></td><td>4</td><td>0</td></tr>
<tr><td><code>assets/images/</code></td><td>2</td><td>0</td></tr>
<tr><td><code>assets/js/</code></td><td>6</td><td>0</td></tr>
<tr><td><code>assets/vendor/</code></td><td>0</td><td>2</td></tr>
<tr><td><code>assets/vendor/bootstrap/</code></td><td>4</td><td>0</td></tr>
<tr><td><code>assets/vendor/bootstrap-icons/</code></td><td>2</td><td>1</td></tr>
<tr><td><code>assets/vendor/bootstrap-icons/fonts/</code></td><td>2</td><td>0</td></tr>
<tr><td><code>bin/</code></td><td>4</td><td>0</td></tr>
<tr><td><code>config/</code></td><td>3</td><td>0</td></tr>
<tr><td><code>core/</code></td><td>11</td><td>0</td></tr>
<tr><td><code>database/</code></td><td>1</td><td>0</td></tr>
<tr><td><code>deploy/</code></td><td>2</td><td>0</td></tr>
<tr><td><code>docs/</code></td><td>14</td><td>1</td></tr>
<tr><td><code>docs/assets/</code></td><td>5</td><td>1</td></tr>
<tr><td><code>docs/assets/technology-logos/</code></td><td>16</td><td>0</td></tr>
<tr><td><code>migrations/</code></td><td>2</td><td>0</td></tr>
<tr><td><code>modules/</code></td><td>0</td><td>10</td></tr>
<tr><td><code>modules/admin/</code></td><td>1</td><td>0</td></tr>
<tr><td><code>modules/approvals/</code></td><td>1</td><td>0</td></tr>
<tr><td><code>modules/auth/</code></td><td>1</td><td>0</td></tr>
<tr><td><code>modules/errors/</code></td><td>1</td><td>0</td></tr>
<tr><td><code>modules/files/</code></td><td>1</td><td>0</td></tr>
<tr><td><code>modules/journals/</code></td><td>1</td><td>0</td></tr>
<tr><td><code>modules/kpp/</code></td><td>1</td><td>0</td></tr>
<tr><td><code>modules/notifications/</code></td><td>1</td><td>0</td></tr>
<tr><td><code>modules/passes/</code></td><td>1</td><td>0</td></tr>
<tr><td><code>modules/requests/</code></td><td>1</td><td>0</td></tr>
<tr><td><code>resources/</code></td><td>3</td><td>0</td></tr>
<tr><td><code>screenshots/</code></td><td>0</td><td>2</td></tr>
<tr><td><code>screenshots/1.4.1/</code></td><td>35</td><td>0</td></tr>
<tr><td><code>screenshots/1.4.2/</code></td><td>6</td><td>0</td></tr>
<tr><td><code>tests/</code></td><td>6</td><td>0</td></tr>
<tr><td><code>views/</code></td><td>0</td><td>12</td></tr>
<tr><td><code>views/admin/</code></td><td>8</td><td>0</td></tr>
<tr><td><code>views/approvals/</code></td><td>2</td><td>0</td></tr>
<tr><td><code>views/auth/</code></td><td>2</td><td>0</td></tr>
<tr><td><code>views/dashboard/</code></td><td>1</td><td>0</td></tr>
<tr><td><code>views/errors/</code></td><td>3</td><td>0</td></tr>
<tr><td><code>views/install/</code></td><td>1</td><td>0</td></tr>
<tr><td><code>views/journals/</code></td><td>4</td><td>0</td></tr>
<tr><td><code>views/kpp/</code></td><td>2</td><td>0</td></tr>
<tr><td><code>views/layout/</code></td><td>4</td><td>0</td></tr>
<tr><td><code>views/notifications/</code></td><td>1</td><td>0</td></tr>
<tr><td><code>views/passes/</code></td><td>2</td><td>0</td></tr>
<tr><td><code>views/requests/</code></td><td>7</td><td>0</td></tr>
</tbody></table>

</details>

<p align="right"><a href="#sections">↑ К разделам</a></p>

---


<a name="public"></a>

## 🌐 Публичная часть

Посетитель может открыть вход и сопроводительные руководства. В рабочей установке учётную запись создаёт администратор. Публичная демонстрация добавляет выбор готового кабинета и не заменяет рабочую регистрацию сотрудников.

<details>
<summary><strong>🌐 Доступные без рабочего кабинета страницы · 5 записей</strong></summary>

<table width="100%">
<thead><tr>
<th align="left" width="250">Страница</th>
<th align="left" width="450">Назначение</th>
<th align="left" width="300">Файл</th>
</tr></thead>
<tbody>
<tr><td><code>/login</code></td><td>Вход по email ипаролю; публичная демонстрация показывает готовые кабинеты.</td><td><a href="views/auth/login.php">views/auth/login.php</a></td></tr>
<tr><td><code>/help.html</code></td><td>Руководство по ролям, визитам, согласованию и КПП.</td><td><a href="help.html">help.html</a></td></tr>
<tr><td><code>/INSTALL.html</code></td><td>Инструкция, поставляемая вместе с файлами системы.</td><td><a href="INSTALL.html">INSTALL.html</a></td></tr>
<tr><td><code>/install.php</code></td><td>Мастер новой установки после подтверждения владельца; после успеха удаляется или блокируется.</td><td><a href="install.php">install.php</a></td></tr>
<tr><td><code>/403</code> /404</td><td>Служебные экраны отказа доступа или отсутствующей страницы.</td><td><a href="views/errors/403.php">views/errors/403.php</a> / <a href="views/errors/404.php">views/errors/404.php</a></td></tr>
</tbody>
</table>

</details>

Сведения разработчика, лицензия и уведомления сторонних компонентов включены в поставку: [LICENSE](LICENSE), [NOTICE](NOTICE), [THIRD_PARTY_NOTICES.md](THIRD_PARTY_NOTICES.md). Установщик и открытые руководства не обходят авторизацию рабочих данных.


<p align="right"><a href="#sections">↑ К разделам</a></p>

---


<a name="workspaces"></a>

## 👥 Кабинеты компаний и пользователей

Каждый кабинет показывает только доступные ему разделы. Таблицы используют серверные страницы 10, 25, 50 или 100 записей; размер сохраняется в текущей PHP-сессии отдельно для списка. Нумерация продолжается на следующей странице, изменение фильтра сбрасывает страницу на первую.

<details>
<summary><strong>👥 Заявки · 10 функций</strong></summary>

<table width="100%">
<thead><tr>
<th align="left" width="230">Функция</th>
<th align="left" width="520">Что делает пользователь</th>
<th align="left" width="250">Адрес</th>
</tr></thead>
<tbody>
<tr><td>Реестр</td><td>Поиск, статусы, период, площадка, инициатор и согласующий позволяют найти нужный визит.</td><td><code>/requests</code></td></tr>
<tr><td>Создание</td><td>Площадка, КПП, здание, помещение, цель, даты, время и принимающий сотрудник.</td><td><code>/requests/create</code></td></tr>
<tr><td>Посетители</td><td>Несколько участников: тип посетителя, ФИО, организация, должность, контакты и документы.</td><td><code>/requests/create</code></td></tr>
<tr><td>Транспорт</td><td>Марка, модель, номер, цвет, водитель из состава участников, прицеп, груз и примечание.</td><td><code>/requests/create</code></td></tr>
<tr><td>Черновики</td><td>Сохранение без отправки, редактирование, копирование и дальнейшая подача.</td><td><code>/requests/edit</code></td></tr>
<tr><td>Доработка</td><td>Замечание согласующего, исправление и повторная отправка.</td><td><code>/requests/edit</code></td></tr>
<tr><td>Карточка</td><td>Состав визита, вложения, комментарии и история переходов статуса.</td><td><code>/requests/view</code></td></tr>
<tr><td>Копирование</td><td>Форма нового визита на основе доступной заявки; дальнейшее сохранение создаёт отдельную заявку.</td><td><code>/requests/copy</code></td></tr>
<tr><td>Отзыв и отмена</td><td>Возврат ожидающей заявки в черновик или отмена по правилам статуса.</td><td><code>/requests/recall</code></td></tr>
<tr><td>Удаление</td><td>Отдельное право и проверка состояния, одного разрешения на просмотр недостаточно.</td><td><code>/requests/delete</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>👥 Согласование · 5 функций</strong></summary>

<table width="100%">
<thead><tr>
<th align="left" width="230">Функция</th>
<th align="left" width="520">Что делает пользователь</th>
<th align="left" width="250">Адрес</th>
</tr></thead>
<tbody>
<tr><td>Очередь</td><td>Поиск, фильтры и список заявок компании, доступных согласующему.</td><td><code>/approvals</code></td></tr>
<tr><td>Проверка материалов</td><td>Посетители, документы, автомобили, принимающий сотрудник и условия визита.</td><td><code>/approvals/view</code></td></tr>
<tr><td>Согласовать</td><td>Решение и выпуск пропуска в транзакции.</td><td><code>/approvals/approve</code></td></tr>
<tr><td>Отклонить</td><td>Отказ с обязательной причиной.</td><td><code>/approvals/reject</code></td></tr>
<tr><td>На доработку</td><td>Возврат с замечанием для инициатора.</td><td><code>/approvals/revise</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>👥 Пропуска · 5 функций</strong></summary>

<table width="100%">
<thead><tr>
<th align="left" width="230">Функция</th>
<th align="left" width="520">Что делает пользователь</th>
<th align="left" width="250">Адрес</th>
</tr></thead>
<tbody>
<tr><td>Реестр</td><td>Поиск, фильтры статусов и общий счётчик доступных пропусков.</td><td><code>/passes</code></td></tr>
<tr><td>Карточка</td><td>Срок, тип доступа, посетители и транспорт, история фактических событий.</td><td><code>/passes/view</code></td></tr>
<tr><td>Аннулирование</td><td>Отзыв действующего допуска с основанием при наличии разрешения.</td><td><code>/passes/revoke</code></td></tr>
<tr><td>Истечение</td><td>Сроки контролируются приложением и фоновой задачей.</td><td><code>/passes</code></td></tr>
<tr><td>Разовый визит</td><td>Использование допуска учитывает выход всех участников и транспорта.</td><td><code>/passes/view</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>👥 КПП · 6 функций</strong></summary>

<table width="100%">
<thead><tr>
<th align="left" width="230">Функция</th>
<th align="left" width="520">Что делает пользователь</th>
<th align="left" width="250">Адрес</th>
</tr></thead>
<tbody>
<tr><td>Выбор поста</td><td>Показываются только назначенные охраннику КПП.</td><td><code>/kpp</code></td></tr>
<tr><td>Поиск</td><td>Проверка номера пропуска, посетителя и транспорта в доступном контуре.</td><td><code>/kpp</code></td></tr>
<tr><td>Проверка визита</td><td>Состав, сроки, ограничения, документы и вложения после выпуска пропуска.</td><td><code>/kpp/view</code></td></tr>
<tr><td>Индивидуальная отметка</td><td>Вход или выход человека, въезд или выезд машины.</td><td><code>/kpp/event</code></td></tr>
<tr><td>Групповая отметка</td><td>Вход или выход состава пропуска без двойной записи одного события.</td><td><code>/kpp/group-event</code></td></tr>
<tr><td>Обновление списка</td><td>Актуализация рабочего списка КПП без смены компании или расширения прав.</td><td><code>/kpp</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>👥 Документы и уведомления · 5 функций</strong></summary>

<table width="100%">
<thead><tr>
<th align="left" width="230">Функция</th>
<th align="left" width="520">Что делает пользователь</th>
<th align="left" width="250">Адрес</th>
</tr></thead>
<tbody>
<tr><td>Файлы</td><td>PDF, JPEG и PNG, не более 10 файлов и 50 МБ на заявку; один файл до 10 МБ с поправкой на лимит хостинга.</td><td><code>/files/upload</code></td></tr>
<tr><td>Скачивание</td><td>Выдача через авторизованный контроллер; публичной ссылки на приватную папку нет.</td><td><code>/files/download</code></td></tr>
<tr><td>Удаление вложения</td><td>Только в разрешённом состоянии заявки с проверкой прав.</td><td><code>/files/delete</code></td></tr>
<tr><td>Уведомления</td><td>Новые заявки, решения, доработка и напоминания об окончании пропуска.</td><td><code>/notifications</code></td></tr>
<tr><td>Прочитано</td><td>Пользователь отмечает только собственные сообщения.</td><td><code>/notifications/read</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>👥 Журналы · 5 функций</strong></summary>

<table width="100%">
<thead><tr>
<th align="left" width="230">Функция</th>
<th align="left" width="520">Что делает пользователь</th>
<th align="left" width="250">Адрес</th>
</tr></thead>
<tbody>
<tr><td>Заявки</td><td>Данные визитов, статусы, инициаторы и согласующие.</td><td><code>/journals/requests</code></td></tr>
<tr><td>Посещения</td><td>Люди, документы, время, входы и выходы, КПП и охранник.</td><td><code>/journals/visits</code></td></tr>
<tr><td>Транспорт</td><td>Автомобили, водители, прицепы, груз, въезды и выезды.</td><td><code>/journals/transport</code></td></tr>
<tr><td>Аудит</td><td>Действия пользователей с проверкой административного права.</td><td><code>/journals/audit</code></td></tr>
<tr><td>CSV и печать</td><td>Отдельное разрешение journal.print; выгрузка учитывает всю выборку фильтров.</td><td><code>/journals/requests</code></td></tr>
</tbody>
</table>

</details>

Полный [каталог HTTP-действий](docs/ROUTES.md) содержит каждый GET- и POST-обработчик, включая вложенные формы и действия карточек.

<p align="right"><a href="#sections">↑ К разделам</a></p>

---


<a name="administration"></a>

## 🔐 Административный раздел

Администратор платформы управляет компаниями; администратор компании работает в контуре своей организации. Пользователи не получают доступ к чужим данным из-за известного им идентификатора или ссылки.

<details>
<summary><strong>🔐 Все административные страницы и инструменты · 13 функций</strong></summary>

<table width="100%">
<thead><tr>
<th align="left" width="230">Инструмент</th>
<th align="left" width="520">Назначение</th>
<th align="left" width="250">Адрес</th>
</tr></thead>
<tbody>
<tr><td>Компании</td><td>Создание и изменение реквизитов, активности, ролей компании и её первого администратора.</td><td><code>/admin/companies</code></td></tr>
<tr><td>Пользователи</td><td>Реестр, поиск и фильтры учётных записей доступной компании или платформы.</td><td><code>/admin/users</code></td></tr>
<tr><td>Новый сотрудник</td><td>Создание учётной записи, назначение роли, площадок и КПП.</td><td><code>/admin/users/create</code></td></tr>
<tr><td>Карточка сотрудника</td><td>Изменение имени, контактов, роли, назначений и пароля по правам администратора.</td><td><code>/admin/users/edit</code></td></tr>
<tr><td>Блокировка</td><td>Включение и отключение пользователя; прежняя сессия после изменения прав отзывается.</td><td><code>/admin/users/toggle</code></td></tr>
<tr><td>Роли и разрешения</td><td>Просмотр матрицы существующих ролей; выбор роли в карточке пользователя.</td><td><code>/admin/roles</code></td></tr>
<tr><td>Площадки</td><td>Создание и изменение филиалов, адресов и контактов.</td><td><code>/admin/branches</code></td></tr>
<tr><td>КПП</td><td>Создание и изменение постов, типа прохода и площадки.</td><td><code>/admin/checkpoints</code></td></tr>
<tr><td>Здания</td><td>Привязка здания к площадке, активность и название.</td><td><code>/admin/buildings</code></td></tr>
<tr><td>Помещения</td><td>Отдельный список и форма комнат в зданиях.</td><td><code>/admin/rooms/save</code></td></tr>
<tr><td>Цели визита</td><td>Справочник для выбора в заявках.</td><td><code>/admin/purposes</code></td></tr>
<tr><td>Аудит</td><td>Действия в контуре доступа пользователя.</td><td><code>/journals/audit</code></td></tr>
<tr><td>Журнал ошибок</td><td>Просмотр диагностики и очистка администратором платформы; в публичном демо показываются примеры.</td><td><code>/journals/errors</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>🔐 Все административные обработчики сохранения · 8 действий</strong></summary>

<table width="100%">
<thead><tr>
<th align="left" width="400">Метод и адрес</th>
<th align="left" width="600">Результат</th>
</tr></thead>
<tbody>
<tr><td><code>POST /admin/users/save</code></td><td>Создаёт или изменяет пользователя, роль и назначения на площадки и КПП.</td></tr>
<tr><td><code>POST /admin/users/toggle</code></td><td>Включает или блокирует пользователя с проверкой административных ограничений.</td></tr>
<tr><td><code>POST /admin/branches/save</code></td><td>Сохраняет площадку текущей компании.</td></tr>
<tr><td><code>POST /admin/checkpoints/save</code></td><td>Сохраняет КПП с проверкой компании и площадки.</td></tr>
<tr><td><code>POST /admin/buildings/save</code></td><td>Сохраняет здание в разрешённой площадке.</td></tr>
<tr><td><code>POST /admin/rooms/save</code></td><td>Сохраняет помещение в разрешённом здании.</td></tr>
<tr><td><code>POST /admin/purposes/save</code></td><td>Сохраняет цель визита.</td></tr>
<tr><td><code>POST /admin/companies/save</code></td><td>Создаёт или изменяет компанию; при создании формирует её роли и администратора.</td></tr>
</tbody>
</table>

</details>

<p align="right"><a href="#sections">↑ К разделам</a></p>

---


<a name="backend"></a>

## 🔧 Серверная часть

<table width="100%">
<thead><tr>
<th align="left" width="330">Компонент</th>
<th align="left" width="670">Назначение</th>
</tr></thead>
<tbody>
<tr><td><code>index.php</code></td><td>Маршрутизация запросов, загрузка конфигурации, защита сессии и демонстрационного режима.</td></tr>
<tr><td><code>core/Auth.php</code></td><td>Вход, права, ограничение контуров и срок сессии.</td></tr>
<tr><td><code>core/Branding.php</code></td><td>Название текущей компании и контекст оформления кабинета.</td></tr>
<tr><td><code>core/DB.php</code></td><td>Подготовленные SQL-запросы и транзакции.</td></tr>
<tr><td><code>core/helpers.php</code></td><td>Формы, проверки, пагинация, статусы, события и уведомления.</td></tr>
<tr><td><code>core/Installer.php / core/InstallDemo.php</code></td><td>Мастер новой установки и генератор обычных вымышленных примеров.</td></tr>
<tr><td><code>core/Storage.php / core/attachments.php</code></td><td>Приватное хранилище, HTTP-проверка защиты, лимиты и выдача вложений.</td></tr>
<tr><td><code>core/Demo.php</code></td><td>Отдельный публичный режим просмотра с серверным запретом изменений.</td></tr>
<tr><td><code>core/Attribution.php</code></td><td>Локальная проверка подписанных сведений разработчика.</td></tr>
<tr><td><code>core/error_handler.php</code></td><td>Приватная диагностика PHP и ограниченный приём клиентских ошибок.</td></tr>
<tr><td><code>config/</code></td><td>Безопасная загрузка внешних настроек, проверки путей и окружения.</td></tr>
<tr><td><code>modules/ / views/</code></td><td>Контроллеры и представления реализованных разделов.</td></tr>
<tr><td><code>database/ / migrations/</code></td><td>Чистая схема новой установки и отдельные существующие миграции.</td></tr>
</tbody>
</table>

<details>
<summary><strong>🌐 Все внешние браузерные сценарии · 6 файлов</strong></summary>

<table width="100%">
<thead><tr>
<th align="left" width="400">Сценарий</th>
<th align="left" width="600">Назначение</th>
</tr></thead>
<tbody>
<tr><td><a href="assets/js/demo-mode.js">assets/js/demo-mode.js</a></td><td>Выбор публичного кабинета и подсказки режима просмотра.</td></tr>
<tr><td><a href="assets/js/error-capture.js">assets/js/error-capture.js</a></td><td>Ограниченная передача клиентских ошибок в защищённый обработчик.</td></tr>
<tr><td><a href="assets/js/help.js">assets/js/help.js</a></td><td>Поиск по руководству и навигация между его разделами.</td></tr>
<tr><td><a href="assets/js/installer.js">assets/js/installer.js</a></td><td>Переключатели пароля и хранилища, защита повторной отправки установки.</td></tr>
<tr><td><a href="assets/js/kpp-refresh.js">assets/js/kpp-refresh.js</a></td><td>Обновление списка рабочего места КПП.</td></tr>
<tr><td><a href="assets/js/table-controls.js">assets/js/table-controls.js</a></td><td>Переходы при выборе числа записей на странице.</td></tr>
</tbody>
</table>

Динамические поля посетителей и транспорта также находятся в представлениях форм заявки; они перечислены в [карте интерфейса](docs/UI_MAP.md).

</details>

<details>
<summary><strong>🔧 Все CLI-инструменты · 4 скрипта</strong></summary>

<table width="100%">
<thead><tr>
<th align="left" width="260">Скрипт</th>
<th align="left" width="300">Кто и как запускает</th>
<th align="left" width="440">Вход и результат</th>
</tr></thead>
<tbody>
<tr><td><a href="bin/install.php">bin/install.php</a></td><td>Администратор через PHP CLI</td><td>Проверяет пустую БД и настройки, принимает данные первого администратора, устанавливает схему.</td></tr>
<tr><td><a href="bin/check.php">bin/check.php</a></td><td>Администратор при установке и обслуживании</td><td>Проверяет PHP, хранилище и доступ к базе без вывода паролей.</td></tr>
<tr><td><a href="bin/seed-demo.php">bin/seed-demo.php</a></td><td>Оператор отдельной публичной демонстрации</td><td>Требует явного имени пустой demo-БД и подтверждения; создаёт вымышленный набор, не накладывает его поверх рабочих данных.</td></tr>
<tr><td><a href="bin/housekeeping.php">bin/housekeeping.php</a></td><td>Расписание хостинга либо администратор</td><td>Сроки пропусков, идемпотентные напоминания и очистка старых бесхозных вложений; есть dry-run.</td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>🕒 Рекомендуемое расписание · 1 задача</strong></summary>

<table width="100%">
<thead><tr>
<th align="left" width="190">Время</th>
<th align="left" width="170">Выражение cron</th>
<th align="left" width="250">Задание</th>
<th align="left" width="390">Назначение</th>
</tr></thead>
<tbody>
<tr><td>Каждый час в 00 минут</td><td><code>0 * * * *</code></td><td><code>php /путь/к/сайту/bin/housekeeping.php</code></td><td>Синхронизация истечения, напоминания за 0–3 дня и очистка бесхозных файлов старше 24 часов.</td></tr>
</tbody>
</table>

Добавьте задачу в планировщик панели хостинга. Часовой пояс приложения задаётся `PROPUSK_TIMEZONE`, по умолчанию `Europe/Moscow`. Блокировка файла защищает от параллельного запуска, напоминания не размножаются повторно. В публичном демо задача пропускается. Отдельные таймеры systemd для работы CRM не обязательны.


</details>

<details>
<summary><strong>🔧 Все GET-маршруты · 31 обработчик</strong></summary>

<table width="100%">
<thead><tr>
<th align="left" width="250">Адрес</th>
<th align="left" width="460">Результат</th>
<th align="left" width="290">Контроллер</th>
</tr></thead>
<tbody>
<tr><td><code>/</code></td><td>Открывает стартовую страницу с учётом авторизации пользователя.</td><td><a href="modules/auth/authController.php">modules/auth/authController.php</a> → <code>dashboard</code></td></tr>
<tr><td><code>/login</code></td><td>Показывает форму входа; в публичной демонстрации — выбор компании и кабинета.</td><td><a href="modules/auth/authController.php">modules/auth/authController.php</a> → <code>login_form</code></td></tr>
<tr><td><code>/403</code></td><td>Показывает страницу отказа в доступе.</td><td><a href="modules/auth/authController.php">modules/auth/authController.php</a> → <code>forbidden</code></td></tr>
<tr><td><code>/dashboard</code></td><td>Показывает показатели и доступные действия текущей роли.</td><td><a href="modules/auth/authController.php">modules/auth/authController.php</a> → <code>dashboard</code></td></tr>
<tr><td><code>/requests</code></td><td>Показывает доступные заявки с поиском, статусами и страницами.</td><td><a href="modules/requests/requestsController.php">modules/requests/requestsController.php</a> → <code>index</code></td></tr>
<tr><td><code>/requests/create</code></td><td>Открывает форму новой заявки с посетителями, документами и транспортом.</td><td><a href="modules/requests/requestsController.php">modules/requests/requestsController.php</a> → <code>create_form</code></td></tr>
<tr><td><code>/requests/edit</code></td><td>Открывает разрешённую для изменения заявку.</td><td><a href="modules/requests/requestsController.php">modules/requests/requestsController.php</a> → <code>edit_form</code></td></tr>
<tr><td><code>/requests/view</code></td><td>Показывает карточку, участников, машины, вложения, комментарии и историю.</td><td><a href="modules/requests/requestsController.php">modules/requests/requestsController.php</a> → <code>view</code></td></tr>
<tr><td><code>/requests/copy</code></td><td>Открывает новую форму на основе доступной заявки; копия сохраняется отдельным действием.</td><td><a href="modules/requests/requestsController.php">modules/requests/requestsController.php</a> → <code>copy</code></td></tr>
<tr><td><code>/approvals</code></td><td>Показывает очередь заявок для согласования и фильтры.</td><td><a href="modules/approvals/approvalsController.php">modules/approvals/approvalsController.php</a> → <code>index</code></td></tr>
<tr><td><code>/approvals/view</code></td><td>Показывает материалы заявки и доступные решения согласующего.</td><td><a href="modules/approvals/approvalsController.php">modules/approvals/approvalsController.php</a> → <code>view</code></td></tr>
<tr><td><code>/passes</code></td><td>Показывает реестр пропусков, поиск и фильтры состояний.</td><td><a href="modules/passes/passesController.php">modules/passes/passesController.php</a> → <code>index</code></td></tr>
<tr><td><code>/passes/view</code></td><td>Показывает состав пропуска, условия и историю проходов.</td><td><a href="modules/passes/passesController.php">modules/passes/passesController.php</a> → <code>view</code></td></tr>
<tr><td><code>/kpp</code></td><td>Показывает рабочее место доступного КПП, посетителей и автомобили.</td><td><a href="modules/kpp/kppController.php">modules/kpp/kppController.php</a> → <code>index</code></td></tr>
<tr><td><code>/kpp/view</code></td><td>Показывает пропуск охране и индивидуальные или групповые действия.</td><td><a href="modules/kpp/kppController.php">modules/kpp/kppController.php</a> → <code>view</code></td></tr>
<tr><td><code>/journals/requests</code></td><td>Показывает журнал заявок; разрешённый CSV учитывает фильтры и права.</td><td><a href="modules/journals/journalsController.php">modules/journals/journalsController.php</a> → <code>requests</code></td></tr>
<tr><td><code>/journals/visits</code></td><td>Показывает события входа и выхода людей.</td><td><a href="modules/journals/journalsController.php">modules/journals/journalsController.php</a> → <code>visits</code></td></tr>
<tr><td><code>/journals/transport</code></td><td>Показывает события въезда и выезда автомобилей.</td><td><a href="modules/journals/journalsController.php">modules/journals/journalsController.php</a> → <code>transport</code></td></tr>
<tr><td><code>/journals/audit</code></td><td>Показывает аудит действий в разрешённом контуре.</td><td><a href="modules/journals/journalsController.php">modules/journals/journalsController.php</a> → <code>audit</code></td></tr>
<tr><td><code>/journals/errors</code></td><td>Показывает журнал ошибок администратору платформы; публичное демо использует примеры.</td><td><a href="modules/errors/errorsController.php">modules/errors/errorsController.php</a> → <code>index</code></td></tr>
<tr><td><code>/notifications</code></td><td>Показывает уведомления текущего пользователя и доступные переходы.</td><td><a href="modules/notifications/notificationsController.php">modules/notifications/notificationsController.php</a> → <code>index</code></td></tr>
<tr><td><code>/files/download</code></td><td>Выдаёт разрешённое вложение после проверки пользователя, компании и заявки.</td><td><a href="modules/files/filesController.php">modules/files/filesController.php</a> → <code>download</code></td></tr>
<tr><td><code>/admin/users</code></td><td>Показывает пользователей платформы либо текущей компании.</td><td><a href="modules/admin/adminController.php">modules/admin/adminController.php</a> → <code>users</code></td></tr>
<tr><td><code>/admin/users/create</code></td><td>Открывает создание пользователя с ролью и назначениями.</td><td><a href="modules/admin/adminController.php">modules/admin/adminController.php</a> → <code>user_create_form</code></td></tr>
<tr><td><code>/admin/users/edit</code></td><td>Открывает изменение пользователя, роли, активности и назначений.</td><td><a href="modules/admin/adminController.php">modules/admin/adminController.php</a> → <code>user_edit_form</code></td></tr>
<tr><td><code>/admin/roles</code></td><td>Показывает роли и матрицу разрешений; назначение роли выполняется в карточке пользователя.</td><td><a href="modules/admin/adminController.php">modules/admin/adminController.php</a> → <code>roles</code></td></tr>
<tr><td><code>/admin/branches</code></td><td>Показывает площадки и формы их создания и изменения.</td><td><a href="modules/admin/adminController.php">modules/admin/adminController.php</a> → <code>branches</code></td></tr>
<tr><td><code>/admin/checkpoints</code></td><td>Показывает КПП, тип доступа и привязку к площадке.</td><td><a href="modules/admin/adminController.php">modules/admin/adminController.php</a> → <code>checkpoints</code></td></tr>
<tr><td><code>/admin/buildings</code></td><td>Показывает здания и помещения с отдельными страницами списков.</td><td><a href="modules/admin/adminController.php">modules/admin/adminController.php</a> → <code>buildings</code></td></tr>
<tr><td><code>/admin/purposes</code></td><td>Показывает цели визита и формы редактирования справочника.</td><td><a href="modules/admin/adminController.php">modules/admin/adminController.php</a> → <code>purposes</code></td></tr>
<tr><td><code>/admin/companies</code></td><td>Показывает компании и формы управления для администратора платформы.</td><td><a href="modules/admin/adminController.php">modules/admin/adminController.php</a> → <code>companies</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>🔧 Все POST-маршруты · 27 обработчиков</strong></summary>

<table width="100%">
<thead><tr>
<th align="left" width="250">Адрес</th>
<th align="left" width="460">Результат</th>
<th align="left" width="290">Контроллер</th>
</tr></thead>
<tbody>
<tr><td><code>/login</code></td><td>Проверяет email и пароль, лимиты входа и создаёт сессию.</td><td><a href="modules/auth/authController.php">modules/auth/authController.php</a> → <code>login</code></td></tr>
<tr><td><code>/logout</code></td><td>Завершает текущую сессию.</td><td><a href="modules/auth/authController.php">modules/auth/authController.php</a> → <code>logout</code></td></tr>
<tr><td><code>/requests/create</code></td><td>Сохраняет новую заявку как черновик либо отправляет на согласование.</td><td><a href="modules/requests/requestsController.php">modules/requests/requestsController.php</a> → <code>create</code></td></tr>
<tr><td><code>/requests/edit</code></td><td>Сохраняет разрешённые изменения и повторную подачу после доработки.</td><td><a href="modules/requests/requestsController.php">modules/requests/requestsController.php</a> → <code>edit</code></td></tr>
<tr><td><code>/requests/submit</code></td><td>Отправляет черновик на согласование.</td><td><a href="modules/requests/requestsController.php">modules/requests/requestsController.php</a> → <code>submit</code></td></tr>
<tr><td><code>/requests/cancel</code></td><td>Отменяет доступную заявку по правилам её состояния.</td><td><a href="modules/requests/requestsController.php">modules/requests/requestsController.php</a> → <code>cancel</code></td></tr>
<tr><td><code>/requests/recall</code></td><td>Возвращает ожидающую согласования заявку в черновик.</td><td><a href="modules/requests/requestsController.php">modules/requests/requestsController.php</a> → <code>recall</code></td></tr>
<tr><td><code>/requests/delete</code></td><td>Удаляет заявку при отдельном разрешении и допустимом состоянии.</td><td><a href="modules/requests/requestsController.php">modules/requests/requestsController.php</a> → <code>delete</code></td></tr>
<tr><td><code>/approvals/approve</code></td><td>Согласовывает заявку и выпускает пропуск в транзакции.</td><td><a href="modules/approvals/approvalsController.php">modules/approvals/approvalsController.php</a> → <code>approve</code></td></tr>
<tr><td><code>/approvals/reject</code></td><td>Отклоняет заявку с причиной.</td><td><a href="modules/approvals/approvalsController.php">modules/approvals/approvalsController.php</a> → <code>reject</code></td></tr>
<tr><td><code>/approvals/revise</code></td><td>Возвращает заявку на доработку с замечанием.</td><td><a href="modules/approvals/approvalsController.php">modules/approvals/approvalsController.php</a> → <code>revise</code></td></tr>
<tr><td><code>/passes/revoke</code></td><td>Аннулирует пропуск с указанием причины.</td><td><a href="modules/passes/passesController.php">modules/passes/passesController.php</a> → <code>revoke</code></td></tr>
<tr><td><code>/kpp/event</code></td><td>Записывает индивидуальный проход или проезд с проверкой КПП и текущего состояния.</td><td><a href="modules/kpp/kppController.php">modules/kpp/kppController.php</a> → <code>event</code></td></tr>
<tr><td><code>/kpp/group-event</code></td><td>Записывает вход или выход группы по пропуску без повторного учёта события.</td><td><a href="modules/kpp/kppController.php">modules/kpp/kppController.php</a> → <code>group_event</code></td></tr>
<tr><td><code>/admin/users/save</code></td><td>Создаёт или изменяет пользователя, роль и назначения на площадки и КПП.</td><td><a href="modules/admin/adminController.php">modules/admin/adminController.php</a> → <code>user_save</code></td></tr>
<tr><td><code>/admin/users/toggle</code></td><td>Включает или блокирует пользователя с проверкой административных ограничений.</td><td><a href="modules/admin/adminController.php">modules/admin/adminController.php</a> → <code>user_toggle</code></td></tr>
<tr><td><code>/admin/branches/save</code></td><td>Сохраняет площадку текущей компании.</td><td><a href="modules/admin/adminController.php">modules/admin/adminController.php</a> → <code>branch_save</code></td></tr>
<tr><td><code>/admin/checkpoints/save</code></td><td>Сохраняет КПП с проверкой компании и площадки.</td><td><a href="modules/admin/adminController.php">modules/admin/adminController.php</a> → <code>checkpoint_save</code></td></tr>
<tr><td><code>/admin/buildings/save</code></td><td>Сохраняет здание в разрешённой площадке.</td><td><a href="modules/admin/adminController.php">modules/admin/adminController.php</a> → <code>building_save</code></td></tr>
<tr><td><code>/admin/rooms/save</code></td><td>Сохраняет помещение в разрешённом здании.</td><td><a href="modules/admin/adminController.php">modules/admin/adminController.php</a> → <code>room_save</code></td></tr>
<tr><td><code>/admin/purposes/save</code></td><td>Сохраняет цель визита.</td><td><a href="modules/admin/adminController.php">modules/admin/adminController.php</a> → <code>purpose_save</code></td></tr>
<tr><td><code>/admin/companies/save</code></td><td>Создаёт или изменяет компанию; при создании формирует её роли и администратора.</td><td><a href="modules/admin/adminController.php">modules/admin/adminController.php</a> → <code>company_save</code></td></tr>
<tr><td><code>/notifications/read</code></td><td>Отмечает прочитанными уведомления текущего пользователя.</td><td><a href="modules/notifications/notificationsController.php">modules/notifications/notificationsController.php</a> → <code>mark_read</code></td></tr>
<tr><td><code>/files/upload</code></td><td>Проверяет содержимое PDF/JPEG/PNG, лимиты и сохраняет вложение в закрытой папке.</td><td><a href="modules/files/filesController.php">modules/files/filesController.php</a> → <code>upload</code></td></tr>
<tr><td><code>/files/delete</code></td><td>Удаляет разрешённое вложение с согласованным изменением метаданных и файла.</td><td><a href="modules/files/filesController.php">modules/files/filesController.php</a> → <code>delete</code></td></tr>
<tr><td><code>/errors/client</code></td><td>Принимает ограниченные CSRF-защищённые сообщения клиентских ошибок.</td><td><a href="modules/errors/errorsController.php">modules/errors/errorsController.php</a> → <code>client</code></td></tr>
<tr><td><code>/journals/errors/clear</code></td><td>Очищает журнал ошибок только администратору платформы в рабочем режиме.</td><td><a href="modules/errors/errorsController.php">modules/errors/errorsController.php</a> → <code>clear</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>🔧 Конфигурация и рабочие данные · 6 групп</strong></summary>

<table width="100%">
<thead><tr>
<th align="left" width="330">Группа</th>
<th align="left" width="670">Размещение и назначение</th>
</tr></thead>
<tbody>
<tr><td>Пример внешних настроек</td><td><a href=".env.example">.env.example</a> — шаблон без рабочих секретов.</td></tr>
<tr><td>Настройки установленной системы</td><td>Внешний .env или защищённый environment.php, созданный мастером; в Git не публикуется.</td></tr>
<tr><td>Вложения</td><td>Закрытая папка attachments в приватном хранилище, метаданные в MySQL.</td></tr>
<tr><td>Сессии и временные данные</td><td>Приватные каталоги системы; не часть репозитория.</td></tr>
<tr><td>Логи и аудит</td><td>Аудит в БД, закрытые диагностические логи в хранилище; публичное демо не открывает телеметрию.</td></tr>
<tr><td>Резервные копии</td><td>Оператор сохраняет БД, настройки и вложения по собственной политике и проверяет восстановление.</td></tr>
</tbody>
</table>

</details>

<p align="right"><a href="#sections">↑ К разделам</a></p>

---


<a name="technologies"></a>

## 🧰 Технологии разработки

<p align="center"><a href="docs/assets/readme-technologies.svg"><img src="docs/assets/readme-technologies.svg" width="1000" alt="14 локальных логотипов технологий Пропуск.CRM"></a></p>

Панель показывает основные технологии, а в полной таблице перечислены также обязательные расширения и вложенные зависимости. Composer и Node.js для обычной веб-установки не нужны: браузерные библиотеки уже включены в поставку.

<details>
<summary><strong>🧰 Технологии, версии и применение · 19 записей</strong></summary>

<table width="100%">
<thead><tr>
<th align="left" width="260">Технология</th>
<th align="left" width="260">Версия или статус</th>
<th align="left" width="480">Применение</th>
</tr></thead>
<tbody>
<tr><td>PHP</td><td><code>8.3+</code></td><td>Серверное приложение, сессии, проверки, загрузка и выдача файлов.</td></tr>
<tr><td>MySQL /InnoDB</td><td><code>8.0+ /utf8mb4</code></td><td>Таблицы, связи, подготовленные запросы, транзакции и блокировки.</td></tr>
<tr><td>PDO MySQL</td><td><code>Расширение PHP</code></td><td>Подключениек MySQL, параметризованные запросы.</td></tr>
<tr><td>mbstring</td><td><code>Расширение PHP</code></td><td>UTF-8, ФИО и текстовые границы.</td></tr>
<tr><td>fileinfo</td><td><code>Расширение PHP</code></td><td>Проверка MIME содержимого PDF/JPEG/PNG.</td></tr>
<tr><td>OpenSSL /DOM</td><td><code>Расширения PHP</code></td><td>Подпись атрибуции и проверка HTML-ответа.</td></tr>
<tr><td>session, JSON, filter, hash, ctype</td><td><code>Расширения PHP</code></td><td>Сессии, форматы, валидация, хеширование.</td></tr>
<tr><td>JavaScript</td><td><code>Браузерный код без сборки</code></td><td>Формы заявок, таблицы, пост охраны, мастер и руководство.</td></tr>
<tr><td>HTML5 /CSS3</td><td><code>Формы и стили</code></td><td>Адаптивный интерфейс кабинетов и входа.</td></tr>
<tr><td>Bootstrap</td><td><code>5.3.2</code></td><td>Локальная библиотека интерфейса.</td></tr>
<tr><td>Bootstrap Icons</td><td><code>1.11.3</code></td><td>Локальные иконки и шрифты.</td></tr>
<tr><td>Popper</td><td><code>2.11.8, в Bootstrap bundle</code></td><td>Позиционирование выпадающих элементов.</td></tr>
<tr><td>Nginx</td><td><code>Пример конфигурации в deploy/</code></td><td>HTTPS, маршруты и доступ к служебным папкам.</td></tr>
<tr><td>Apache</td><td><code>Совместимый хостинг PHP</code></td><td>Rewrite и .htaccess, в том числе проверяемое внутреннее хранилище.</td></tr>
<tr><td>Linux</td><td><code>Серверная операционная система</code></td><td>Файловые права, PHP-FPM и расписание хостинга.</td></tr>
<tr><td>Python3</td><td><code>Проверки исходников и документации</code></td><td>Сверкасхем, маршрутов, атрибуции и документации; для web-установки не нужен.</td></tr>
<tr><td>Node.js</td><td><code>Проверка JavaScript в CI</code></td><td>Синтаксис браузерных скриптов; для web-установки не нужен.</td></tr>
<tr><td>Git /GitHub</td><td><code>Исходники и релизы</code></td><td>Версии, файлы поставки и документация.</td></tr>
<tr><td>GitHub Actions</td><td><code>Source checks /Documentation consistency</code></td><td>Проверки опубликованного коммита.</td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>📚 Поставляемые библиотеки · 3 зависимости</strong></summary>

<table width="100%">
<thead><tr>
<th align="left" width="250">Библиотека</th>
<th align="left" width="450">Версия</th>
<th align="left" width="300">Размещение</th>
</tr></thead>
<tbody>
<tr><td>Bootstrap</td><td>5.3.2</td><td><a href="assets/vendor/bootstrap/bootstrap.min.css">assets/vendor/bootstrap/bootstrap.min.css</a> / <a href="assets/vendor/bootstrap/bootstrap.bundle.min.js">assets/vendor/bootstrap/bootstrap.bundle.min.js</a></td></tr>
<tr><td>Bootstrap Icons</td><td>1.11.3</td><td><a href="assets/vendor/bootstrap-icons/bootstrap-icons.min.css">assets/vendor/bootstrap-icons/bootstrap-icons.min.css</a></td></tr>
<tr><td>Popper</td><td>2.11.8</td><td>Включён в Bootstrap bundle; лицензия в<a href="assets/vendor/bootstrap/POPPER-LICENSE">assets/vendor/bootstrap/POPPER-LICENSE</a></td></tr>
</tbody>
</table>

</details>

Логотипы — [Devicon](https://github.com/devicons/devicon/tree/54cfe13ac10eaa1ef817a343ab0a9437eb3c2e08), MIT. [Исходные SVG, лицензия и ссылки](docs/assets/technology-logos). Все изображения панели локальные; она читабельна в светлой и тёмной теме. [Уведомления сторонних компонентов](THIRD_PARTY_NOTICES.md).

<p align="right"><a href="#sections">↑ К разделам</a></p>

---


<a name="database"></a>

## 💾 ER-диаграмма проекта

<p align="center"><a href="docs/assets/readme-er.svg"><img src="docs/assets/readme-er.svg" width="1000" alt="Основные связи Пропуск.CRM: 12 из 27 таблиц, полная схема в каталоге БД"></a></p>

Обзор показывает ключевые деловые связи. Полная чистая схема содержит **27 таблиц, 224 столбца и 54 внешних ключа**. Физические связи и полиморфные ссылки уведомлений не объединяются в несуществующие ключи SQL.

<details>
<summary><strong>💾 Все 27 таблиц базы данных</strong></summary>

<table width="100%">
<thead><tr>
<th align="left" width="280">Таблица</th>
<th align="left" width="110">Столбцов</th>
<th align="left" width="610">Назначение</th>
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

</details>

[Все столбцы и внешние ключи](docs/DATABASE.md) · [Исходная чистая схема](database/schema.sql). Чистая установка добавляет справочник из 21 разрешения и 6 системных шаблонов ролей, но данные работающих компаний в схему не включены.

<p align="right"><a href="#sections">↑ К разделам</a></p>

---


<a name="history"></a>

## 🕘 История изменений

История выпусков Пропуск.CRM. Откройте нужную версию, чтобы посмотреть изменения.

<details>
<summary><strong>📦 1.4.2 — 29.10.2026</strong></summary>

- Обычная установка через браузер: загрузка всего архива, открытие сайта и кнопка «Начать установку». Дополнительный файл подтверждения больше не требуется.
- Автоматический выбор защищённого хранилища: сначала внешняя папка, при ограничениях хостинга — закрытая папка сайта с обязательной HTTP-проверкой до записи секретов.
- Расширенные настройки хранилища свёрнуты. Для стандартной установки достаточно параметров базы, имени, email и пароля администратора.
- После успеха мастер всегда пробует удалить install.php. Если хостинг запрещает удаление, выводит инструкцию для одного файла; постоянная блокировка защищает от переустановки.

</details>

<details>
<summary><strong>📦 1.4.1 — 29.10.2026</strong></summary>

- Учебное наполнение установщика: две вымышленные компании, 560 заявок, 280 пропусков, естественные ФИО, реквизиты, документы, автомобили и описания. Разные статусы, роли и объём для проверки страниц по 100 записей.
- Общий генератор примеров для учебной установки и отдельной публичной демонстрации. Веб-мастер сохраняет выбранного администратора и выдаёт десять уникальных случайных паролей учебных ролей; чистая установка остаётся вариантом по умолчанию.
- Сохранение и копирование номера прицепа и комментария к автомобилю, включая согласованный пропуск и карточки охраны.
- Проверка отдельного права на выгрузку и печать журналов, корректные общий счётчик и фильтры статусов пропусков.
- Строгая проверка типов параметров событий КПП без предупреждений PHP при некорректном запросе.
- Ссылки уведомлений открывают доступную роли карточку заявки, согласования или КПП; недоступные и удалённые объекты не получают ссылку.
- Диагностические стеки ошибок больше не содержат значения аргументов функций, независимо от настроек PHP хостинга.
- Время хранения PHP-сессий согласовано с настроенным сроком сессии CRM.

</details>

<details>
<summary><strong>📦 1.4.0 — 26.10.2026</strong></summary>

- Упрощённое подтверждение владельца: готовый файл и проверка без ручного ввода длинного ключа.
- Автоматическое внешнее хранилище, явный защищённый внутренний вариант с реальными HTTP-пробами, ручной путь в дополнительных настройках.
- Универсальное оформленное руководство по CRM, ролям и сценариям со ссылками из мастера и входа.
- Единая атрибуция «Создание сайтов WDSR.RU».
- Единые ограниченные серверные страницы, сквозная нумерация и сохраняемые в сессии селекторы для реестров и подробных историй; исправлены фильтры аудита/CSV и возврат после сохранения.
- Текущий журнал ошибок читается потоково целиком без обрезания на 5000 строках. Исправлены границы UTF-8 и описаний вложений, гонка скачивания/удаления, обработка некорректных ID и преждевременное завершение разового пропуска при импортированной истории.

</details>

<details>
<summary><strong>📦 1.3.0 — 26.10.2026</strong></summary>

- Браузерный мастер для установки на хостинг без SSH: окружение, БД, администратор, итоговая проверка.
- Одноразовая проверка владельца сайта, приватная конфигурация, защита повторной установки и удаление установщика.
- Чистая установка либо учебные компании и сценарии с индивидуальными паролями ролей.
- Отдельный компактный hosting-архив с пользовательской HTML-инструкцией.

</details>

<details>
<summary><strong>📦 1.2.2 — 25.10.2026</strong></summary>

- Увеличена английская подпись PropuskCRM; номер версии выровнен рядом с ней отдельным читаемым элементом.

</details>

<details>
<summary><strong>📦 1.2.1 — 25.10.2026</strong></summary>

- Новое оформление входа: «Пропуск.CRM» / PropuskCRM, версия из APP_VERSION, подзаголовок и краткое описание.
- Собственная иллюстрация охранника у КПП со шлагбаумом на прозрачном фоне, обновлённый SVG-знак.
- Адаптивная композиция заголовка; текст остаётся доступным для чтения и масштабирования.

</details>

<details>
<summary><strong>📦 1.2.0 — 25.10.2026</strong></summary>

- Универсальное оформление PropuskCRM и собственный нейтральный SVG-логотип.
- Настраиваемое имя продукта и контекст компании вместо организации-заказчика.
- Переносимая внешняя конфигурация, чистая схема и безопасный CLI installer.
- Системные шаблоны ролей для первой и последующих независимых компаний.
- Публичный режим просмотра: отдельная синтетическая БД, все шесть ролей,
  серверный запрет изменений и SELECT-only runtime.
- Синтетические заявки, пропуска, посетители, транспорт, события, PDF,
  уведомления и журналы двух демонстрационных компаний.
- Локальная проверка подписи и обязательной атрибуции WDSR.RU, лицензия,
  уведомления сторонних компонентов и контроль целостности файлов.
- Примеры nginx/PHP-FPM/Apache, документация установки, демо и безопасности.
- Исправление высоты мобильной карточки с длинным списком демо-кабинетов.
- Автоматическая проверка синтаксиса, установщика и атрибуции в GitHub Actions.

</details>

<details>
<summary><strong>📦 1.1.0 — 25.10.2026</strong></summary>

Исправлены конкурентные решения и события прохода, валидация дат и
документов, водитель, сохранение формы, поиск, статусы, сессии, CSRF,
аудит, CSV и права. Добавлены вложения, уведомления об истечении,
автообновление КПП и дополнительные фильтры журналов.

</details>

<details>
<summary><strong>📦 Исправления версии 1.4.1 · 2 пункта</strong></summary>

<table width="100%">
<thead><tr>
<th align="left" width="330">Исправление</th>
<th align="left" width="670">Результат</th>
</tr></thead>
<tbody>
<tr><td>Конфликт email владельца</td><td>При совпадении почты первого администратора с учебной учётной записью переименовывается только пример; выбранные логин и пароль владельца сохраняются.</td></tr>
<tr><td>Сообщение после чистой установки</td><td>Предложение сохранять учебные пароли выводится только при выбранном учебном наполнении. При сбое генерации созданные PDF очищаются вместе с откатом транзакции.</td></tr>
</tbody>
</table>

</details>

[Полная история изменений](CHANGELOG.md) · [Установка и требования к хостингу](docs/INSTALL.md)

**Создание сайтов [WDSR.RU](https://wdsr.ru/).**

© 2026 Общество с ограниченной ответственностью «Веб Девелопмент Систем Рус». ИНН 5043091883 · КПП 504301001 · ОГРН 1255000092995.

Программа поставляется по [WDSR Attribution License](LICENSE) с обязательным сохранением видимых сведений разработчика. Использование, изменение деловой логики и установка для разных компаний разрешены на условиях этой лицензии. [Сведения об атрибуции](docs/ATTRIBUTION.md), [безопасность](SECURITY.md) и [индекс документации](docs/INDEX.md).

<p align="right"><a href="#sections">↑ К разделам</a></p>

---
