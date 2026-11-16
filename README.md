<p align="center"><img src="assets/images/propuskcrm-identity.png" width="112" alt="Пропуск.CRM — охранник у КПП со шлагбаумом"></p>
<h1 align="center">Пропуск.CRM · PropuskCRM</h1>
<p align="center">Помогает сотрудникам согласовать визит, а охране — проверить пропуск на КПП.</p>
<p align="center"><strong>Веб-платформа для нескольких компаний · Версия 1.4.2</strong></p>
<p align="center"><a href="https://github.com/pynikov/propuskcrm-prod/releases/latest"><strong>📦 Скачать</strong></a> &nbsp;·&nbsp; <a href="https://propuskcrm.wdsr.ru/"><strong>🔑 Демонстрация</strong></a> &nbsp;·&nbsp; <a href="#install"><strong>🛠️ Установка</strong></a> &nbsp;·&nbsp; <a href="docs/INDEX.md"><strong>📚 Документация</strong></a></p>

<a id="sections"></a>

### Разделы

<table align="center" width="100%">
<tr>
<td align="center" width="25%"><a href="#overview"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/01-mobile.svg"><img src="docs/assets/menu/01.svg" width="160" alt="📌 Обзор"></picture></a></td>
<td align="center" width="25%"><a href="#demo"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/02-mobile.svg"><img src="docs/assets/menu/02.svg" width="160" alt="🔑 Демо"></picture></a></td>
<td align="center" width="25%"><a href="#install"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/03-mobile.svg"><img src="docs/assets/menu/03.svg" width="160" alt="🛠️ Установка"></picture></a></td>
<td align="center" width="25%"><a href="#screens"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/04-mobile.svg"><img src="docs/assets/menu/04.svg" width="160" alt="💻 Экраны"></picture></a></td>
</tr>
<tr>
<td align="center" width="25%"><a href="#architecture"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/05-mobile.svg"><img src="docs/assets/menu/05.svg" width="160" alt="🧭 Архитектура"></picture></a></td>
<td align="center" width="25%"><a href="#structure"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/06-mobile.svg"><img src="docs/assets/menu/06.svg" width="160" alt="📂 Структура"></picture></a></td>
<td align="center" width="25%"><a href="#public"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/07-mobile.svg"><img src="docs/assets/menu/07.svg" width="160" alt="🌐 Публичная часть"></picture></a></td>
<td align="center" width="25%"><a href="#accounts"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/08-mobile.svg"><img src="docs/assets/menu/08.svg" width="160" alt="👥 Кабинеты"></picture></a></td>
</tr>
<tr>
<td align="center" width="25%"><a href="#admin"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/09-mobile.svg"><img src="docs/assets/menu/09.svg" width="160" alt="🔐 Управление"></picture></a></td>
<td align="center" width="25%"><a href="#components"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/10-mobile.svg"><img src="docs/assets/menu/10.svg" width="160" alt="🔧 Компоненты"></picture></a></td>
<td align="center" width="25%"><a href="#stack"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/11-mobile.svg"><img src="docs/assets/menu/11.svg" width="160" alt="🧰 Технологии"></picture></a></td>
<td align="center" width="25%"><a href="#data"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/12-mobile.svg"><img src="docs/assets/menu/12.svg" width="160" alt="💾 Данные"></picture></a></td>
</tr>
<tr>
<td align="center" width="25%"><a href="#history"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/13-mobile.svg"><img src="docs/assets/menu/13.svg" width="160" alt="🕘 История"></picture></a></td>
<td align="center" width="25%"><a href="#docs"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/14-mobile.svg"><img src="docs/assets/menu/14.svg" width="160" alt="📚 Документация"></picture></a></td>
</tr>
</table>

---

<a id="overview"></a>
<a id="-описание-приложения"></a>

## 📌 Обзор

**Пропуск.CRM** — система для оформления визитов людей и транспорта, согласования доступа и учёта проходов через контрольно-пропускные пункты. Она подходит организациям с одной или несколькими площадками, а также нескольким независимым компаниям в одной установке.

Инициатор оформляет заявку: выбирает площадку и КПП, сроки, принимающего сотрудника, добавляет посетителей, документы и при необходимости автомобили. Согласующий проверяет материалы и принимает решение. После согласования охрана проверяет пропуск и отмечает вход, выход, въезд или выезд. Участники видят историю и уведомления в пределах своих прав.

**Рабочий путь:** заявка → согласование → пропуск → проверка на КПП → события посещения и журналы.

<table width="100%">
<thead><tr>
<th width="330" align="left">Направление</th>
<th width="670" align="left">Что делает пользователь</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="33%">Несколько компаний</td><td align="left" valign="top" width="67%">Одна уста&shy;новка и один домен; каждая компания ведёт свои площадки, сотруд&shy;ников, заявки и пропуска.</td></tr>
<tr><td align="left" valign="top" width="33%">Заявки на визит</td><td align="left" valign="top" width="67%">Разовые и много&shy;разовые посеще&shy;ния; люди, транс&shy;порт и комби&shy;ниро&shy;ванный доступ; прини&shy;мающий сотруд&shy;ник, здание, помеще&shy;ние и цель визита.</td></tr>
<tr><td align="left" valign="top" width="33%">Согла&shy;сование</td><td align="left" valign="top" width="67%">Черновик, отправка, возврат на дора&shy;ботку, откло&shy;нение, согла&shy;сование и выпуск пропуска с историей решений.</td></tr>
<tr><td align="left" valign="top" width="33%">Кон&shy;трольно-про&shy;пускной пункт</td><td align="left" valign="top" width="67%">Проверка сроков и состава пропуска, индиви&shy;дуаль&shy;ный или группо&shy;вой вход и выход, въезд и выезд транс&shy;порта.</td></tr>
<tr><td align="left" valign="top" width="33%">Доку&shy;менты и вложения</td><td align="left" valign="top" width="67%">Данные доку&shy;ментов посети&shy;телей и закрытые PDF/JPEG/PNG, которые скачи&shy;ваются после проверки доступа.</td></tr>
<tr><td align="left" valign="top" width="33%">Журналы и уведом&shy;ления</td><td align="left" valign="top" width="67%">Поиск и фильтры, сервер&shy;ные страницы списков, выгрузка по разре&shy;шению роли, аудит и уведом&shy;ления внутри CRM.</td></tr>
</tbody>
</table>

<details>
<summary><strong>👥 Роли и доступ · 6 ролей</strong></summary>

<table width="100%">
<thead><tr>
<th width="250" align="left">Роль</th>
<th width="250" align="left">Код</th>
<th width="500" align="left">Рабочее пространство</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="25%">Админи&shy;стратор плат&shy;формы</td><td align="left" valign="top" width="25%"><code>global_admin</code></td><td align="left" valign="top" width="50%">Создаёт компании с их админи&shy;страто&shy;рами, управ&shy;ляет пользо&shy;вателя&shy;ми плат&shy;формы, смотрит общий аудит и журнал ошибок.</td></tr>
<tr><td align="left" valign="top" width="25%">Админи&shy;стратор компании</td><td align="left" valign="top" width="25%"><code>company_admin</code></td><td align="left" valign="top" width="50%">Настра&shy;ивает свою компанию: сотруд&shy;ников, площадки, КПП, здания, помеще&shy;ния и цели визита; работает с заявками, согла&shy;совани&shy;ем, пропус&shy;ками и журна&shy;лами в пределах выданных прав.</td></tr>
<tr><td align="left" valign="top" width="25%">Инициа&shy;тор</td><td align="left" valign="top" width="25%"><code>initiator</code></td><td align="left" valign="top" width="50%">Оформ&shy;ляет соб&shy;ствен&shy;ные заявки, прикла&shy;дывает доку&shy;менты, отправ&shy;ляет на согла&shy;сование, исправ&shy;ляет замеча&shy;ния и следит за резуль&shy;татом.</td></tr>
<tr><td align="left" valign="top" width="25%">Согла&shy;сующий</td><td align="left" valign="top" width="25%"><code>approver</code></td><td align="left" valign="top" width="50%">Прове&shy;ряет заявки своей компании, согла&shy;совыва&shy;ет, откло&shy;няет с причиной или возвра&shy;щает на дора&shy;ботку.</td></tr>
<tr><td align="left" valign="top" width="25%">Охранник</td><td align="left" valign="top" width="25%"><code>guard</code></td><td align="left" valign="top" width="50%">Прове&shy;ряет пропуска и фикси&shy;рует проходы людей и проезды транс&shy;порта только на назна&shy;ченных КПП.</td></tr>
<tr><td align="left" valign="top" width="25%">Старший охраны</td><td align="left" valign="top" width="25%"><code>senior_guard</code></td><td align="left" valign="top" width="50%">Контро&shy;лирует доступ&shy;ные КПП компании, про&shy;сматри&shy;вает пропуска и журналы и выпол&shy;няет раз&shy;решён&shy;ные операции охраны.</td></tr>
</tbody>
</table>

Роли действуют внутри компании. Инициатор ограничен собственными заявками, охрана — назначенными КПП; административный просмотр зависит от разрешений. Роль назначается в карточке сотрудника, её состав виден в матрице ролей. Право на CSV и штатную печать журнала проверяется отдельно.

</details>

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="demo"></a>
<a id="-демонстрация-и-доступы"></a>

## 🔑 Демонстрация

Откройте [демонстрационную платформу](https://propuskcrm.wdsr.ru/), выберите компанию и кабинет. Для ручного входа используйте таблицу ниже. Все логины и пароли в этой таблице предназначены для отдельного публичного демо.

Демонстрационные кабинеты открываются кнопкой выбора роли на странице входа. Учебный пароль создаётся при инициализации стенда и хранится в его закрытом хранилище.

Публичная версия работает только для просмотра: можно изучать кабинеты, формы, карточки, журналы и разрешённые выгрузки. Сохранение, согласование, загрузка, удаление и отметки проходов запрещены сервером. Данные вымышлены; реальные документы посетителей сюда загружать не следует.

<details>
<summary><strong>🔑 Все демонстрационные доступы · 11 учётных записей</strong></summary>

<table width="100%">
<thead><tr>
<th align="left" width="140">Контур</th>
<th align="left" width="240">Кабинет</th>
<th align="left" width="390">Email для входа</th>
<th align="left" width="230">Вход</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top">Плат&shy;форма</td><td align="left" valign="top">Админи&shy;стратор плат&shy;формы</td><td align="left" valign="top"><code>global@demo.invalid</code></td><td align="left" valign="top">Кнопка выбора роли</td></tr>
<tr><td align="left" valign="top">Альфа</td><td align="left" valign="top">Админи&shy;стратор компании</td><td align="left" valign="top"><code>company-admin@alpha.demo.invalid</code></td><td align="left" valign="top">Кнопка выбора роли</td></tr>
<tr><td align="left" valign="top">Альфа</td><td align="left" valign="top">Инициа&shy;тор</td><td align="left" valign="top"><code>initiator@alpha.demo.invalid</code></td><td align="left" valign="top">Кнопка выбора роли</td></tr>
<tr><td align="left" valign="top">Альфа</td><td align="left" valign="top">Согла&shy;сующий</td><td align="left" valign="top"><code>approver@alpha.demo.invalid</code></td><td align="left" valign="top">Кнопка выбора роли</td></tr>
<tr><td align="left" valign="top">Альфа</td><td align="left" valign="top">Охранник</td><td align="left" valign="top"><code>guard@alpha.demo.invalid</code></td><td align="left" valign="top">Кнопка выбора роли</td></tr>
<tr><td align="left" valign="top">Альфа</td><td align="left" valign="top">Старший охраны</td><td align="left" valign="top"><code>senior-guard@alpha.demo.invalid</code></td><td align="left" valign="top">Кнопка выбора роли</td></tr>
<tr><td align="left" valign="top">Бета</td><td align="left" valign="top">Админи&shy;стратор компании</td><td align="left" valign="top"><code>company-admin@beta.demo.invalid</code></td><td align="left" valign="top">Кнопка выбора роли</td></tr>
<tr><td align="left" valign="top">Бета</td><td align="left" valign="top">Инициа&shy;тор</td><td align="left" valign="top"><code>initiator@beta.demo.invalid</code></td><td align="left" valign="top">Кнопка выбора роли</td></tr>
<tr><td align="left" valign="top">Бета</td><td align="left" valign="top">Согла&shy;сующий</td><td align="left" valign="top"><code>approver@beta.demo.invalid</code></td><td align="left" valign="top">Кнопка выбора роли</td></tr>
<tr><td align="left" valign="top">Бета</td><td align="left" valign="top">Охранник</td><td align="left" valign="top"><code>guard@beta.demo.invalid</code></td><td align="left" valign="top">Кнопка выбора роли</td></tr>
<tr><td align="left" valign="top">Бета</td><td align="left" valign="top">Старший охраны</td><td align="left" valign="top"><code>senior-guard@beta.demo.invalid</code></td><td align="left" valign="top">Кнопка выбора роли</td></tr>
</tbody>
</table>

</details>

### Учебные данные в собственной установке

Если при установке включить учебное наполнение, мастер создаст **две компании, 560 заявок, 280 пропусков, 740 посетителей, 320 автомобилей и 560 PDF-вложений**. Используются обычные вымышленные ФИО, компании, телефоны и номера документов. Представлены все статусы, типы доступа и пользователи всех ролей; количества достаточно для проверки следующих страниц даже при размере списка 100 записей.

Учебная установка **позволяет изменения**. Выбранные вами email и пароль администратора сохраняются. Десять учебных аккаунтов получают разные случайные пароли, показанные один раз после установки. Общий пароль публичного демо в такую установку не переносится.

Для рабочего запуска без примеров оставьте выбор «Чистая система». [Подробности демонстрационного режима](docs/DEMO.md).

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="install"></a>
<a id="installation"></a>
<a id="-установка"></a>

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
<th width="330" align="left">Вариант</th>
<th width="670" align="left">Что выбирает пользователь</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="33%">Автома&shy;тиче&shy;ский выбор</td><td align="left" valign="top" width="67%">По умолча&shy;нию. Мастер сначала прове&shy;ряет внешнюю папку; при ограни&shy;чениях хостинга сам выбирает защищённую папку сайта и прове&shy;ряет HTTP-защиту.</td></tr>
<tr><td align="left" valign="top" width="33%">В защищённой папке сайта</td><td align="left" valign="top" width="67%">Вариант для ограни&shy;ченного хостинга. Мастер прове&shy;ряет по HTTP, что приват&shy;ные файлы недо&shy;ступны; при неуспехе не продол&shy;жает уста&shy;новку.</td></tr>
<tr><td align="left" valign="top" width="33%">Внешний путь вручную</td><td align="left" valign="top" width="67%">Допол&shy;нитель&shy;ная настройка для админи&shy;страто&shy;ра, которому известен раз&shy;решён&shy;ный абсо&shy;лютный путь.</td></tr>
</tbody>
</table>

Не выставляйте права 777. Каталоги и файлы создаются с ограниченным доступом. Для Nginx учитываются правила веб-сервера; `.htaccess` работает в Apache и не настраивает Nginx. После переноса сайта закрытость хранилища следует проверить снова.

<details>
<summary><strong>🛠️ Требования хостинга и библиотеки</strong></summary>

<table width="100%">
<thead><tr>
<th width="330" align="left">Требование</th>
<th width="670" align="left">Что проверяется мастером</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="33%">PHP 8.3+</td><td align="left" valign="top" width="67%">Версия, сессии, случай&shy;ные данные, bcrypt, буфери&shy;зация вывода и необхо&shy;димые функции.</td></tr>
<tr><td align="left" valign="top" width="33%">Расши&shy;рения PHP</td><td align="left" valign="top" width="67%">PDO, pdo_mysql, mbstring, fileinfo, OpenSSL, DOM, JSON, session, filter, hash, ctype.</td></tr>
<tr><td align="left" valign="top" width="33%">MySQL 8.0+</td><td align="left" valign="top" width="67%">Доступ к пустой базе, InnoDB, utf8mb4, создание таблиц и внешних ключей, чтение и измене&shy;ние данных.</td></tr>
<tr><td align="left" valign="top" width="33%">Лимиты</td><td align="left" valign="top" width="67%">Реко&shy;мендуе&shy;мые upload_max_filesize=10M, post_max_size=12M, max_input_vars=10000; факти&shy;ческие значения и доступ&shy;ность времен&shy;ных папок прове&shy;ряются.</td></tr>
<tr><td align="left" valign="top" width="33%">Буфери&shy;зация</td><td align="left" valign="top" width="67%">output_buffering=Off допустим, если работает про&shy;грамм&shy;ный ob_start.</td></tr>
<tr><td align="left" valign="top" width="33%">Папки</td><td align="left" valign="top" width="67%">Запись конфи&shy;гурации, сессий, времен&shy;ных файлов и приват&shy;ных вложений.</td></tr>
<tr><td align="left" valign="top" width="33%">Веб-сервер</td><td align="left" valign="top" width="67%">Nginx/PHP-FPM либо Apache с обра&shy;ботчи&shy;ком PHP, прави&shy;лами маршру&shy;тизации и запретом служеб&shy;ных папок.</td></tr>
</tbody>
</table>

</details>

**После установки:** администратор платформы создаёт компании и их администраторов. Администратор компании добавляет площадки, КПП, справочники и сотрудников. Затем можно проверить цепочку «заявка → согласование → вход → выход» и настроить почасовую фоновую задачу из [серверного раздела](#backend).

[Подробная инструкция и CLI-вариант](docs/INSTALL.md) · [Руководство по работе](https://propuskcrm.wdsr.ru/help.html) · [Требования безопасности](SECURITY.md).

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="screens"></a>
<a id="-основные-экраны"></a>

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

<a id="architecture"></a>
<a id="-архитектура-комплекса"></a>

## 🧭 Архитектура

Платформа связывает кабинет инициатора, согласование и рабочее место КПП с единым хранилищем заявок.

<p align="center"><a href="docs/assets/readme-platform-architecture.svg"><img src="docs/assets/readme-platform-architecture.svg" width="1000" alt="Архитектура платформы Пропуск.CRM:  роли, кабинеты, деловые операции и данные компаний"></a></p>

<details>
<summary><strong>🧩 Компоненты платформы · 6 компонентов</strong></summary>

<table width="100%">
<thead><tr>
<th width="330" align="left">Компонент</th>
<th width="670" align="left">Назначение</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="33%">Роли</td><td align="left" valign="top" width="67%">Разгра&shy;ничива&shy;ют плат&shy;форму, компанию, иниции&shy;рование, согла&shy;сование и охрану.</td></tr>
<tr><td align="left" valign="top" width="33%">Кабинеты браузера</td><td align="left" valign="top" width="67%">Дают формы, карточки, таблицы, фильтры и уведом&shy;ления.</td></tr>
<tr><td align="left" valign="top" width="33%">Заявки и решения</td><td align="left" valign="top" width="67%">Сохра&shy;няют участ&shy;ников визита и историю согла&shy;сования.</td></tr>
<tr><td align="left" valign="top" width="33%">Пропуска и КПП</td><td align="left" valign="top" width="67%">Опреде&shy;ляют условия допуска и факти&shy;ческие события людей и машин.</td></tr>
<tr><td align="left" valign="top" width="33%">Автори&shy;зация</td><td align="left" valign="top" width="67%">Прове&shy;ряет сессию, разре&shy;шение, компанию, вла&shy;дельца и назна&shy;ченный КПП.</td></tr>
<tr><td align="left" valign="top" width="33%">Данные и файлы</td><td align="left" valign="top" width="67%">Хранят сведения в MySQL, а вложения — в закрытом храни&shy;лище.</td></tr>
</tbody>
</table>

</details>

<p align="center"><a href="docs/assets/readme-server-architecture.svg"><img src="docs/assets/readme-server-architecture.svg" width="1000" alt="Серверная архитектура: Nginx или Apache, PHP, MySQL, приватные файлы и фоновая задача"></a></p>

<details>
<summary><strong>🔧 Потоки серверной части · 9 потоков</strong></summary>

<table width="100%">
<thead><tr>
<th width="330" align="left">Поток</th>
<th width="670" align="left">Результат</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="33%">Браузер→веб-сервер</td><td align="left" valign="top" width="67%">HTTPS достав&shy;ляет страницы, формы и раз&shy;решён&shy;ные файлы.</td></tr>
<tr><td align="left" valign="top" width="33%">Веб-сервер→PHP</td><td align="left" valign="top" width="67%">Маршру&shy;тизация передаёт при&shy;кладные запросы обра&shy;ботчику PHP, закры&shy;вает служеб&shy;ные папки.</td></tr>
<tr><td align="left" valign="top" width="33%">Роутер→сессия</td><td align="left" valign="top" width="67%">Опреде&shy;ляется пользо&shy;ватель и прове&shy;ряются права до деловых операций.</td></tr>
<tr><td align="left" valign="top" width="33%">Кон&shy;тролле&shy;ры→MySQL</td><td align="left" valign="top" width="67%">Подго&shy;товлен&shy;ные запросы и тран&shy;закции сохра&shy;няют решения и события.</td></tr>
<tr><td align="left" valign="top" width="33%">Форма→приват&shy;ные вложения</td><td align="left" valign="top" width="67%">MIME, размер, квота и доступ прове&shy;ряются перед сохра&shy;нением.</td></tr>
<tr><td align="left" valign="top" width="33%">Карточка→скачи&shy;вание</td><td align="left" valign="top" width="67%">Кон&shy;троллер повторно прове&shy;ряет доступ и выдаёт раз&shy;решён&shy;ный файл.</td></tr>
<tr><td align="left" valign="top" width="33%">Заявка→уведом&shy;ления</td><td align="left" valign="top" width="67%">Участ&shy;ники получают вну&shy;тренние сообще&shy;ния с доступ&shy;ными ссылками.</td></tr>
<tr><td align="left" valign="top" width="33%">Распи&shy;сание→housekeeping</td><td align="left" valign="top" width="67%">Почасо&shy;вая задача синхро&shy;низиру&shy;ет истече&shy;ние, напоми&shy;нания и очистку бесхоз&shy;ных файлов.</td></tr>
<tr><td align="left" valign="top" width="33%">Ошибки→приват&shy;ный журнал</td><td align="left" valign="top" width="67%">Диагно&shy;стика хранится отдельно; значения аргу&shy;ментов функций в стек не записы&shy;ваются.</td></tr>
</tbody>
</table>

</details>

Схемы описывают поставляемое приложение и варианты установки. Правила для Nginx и PHP-FPM доступны в [deploy](deploy); Apache использует корневой [.htaccess](.htaccess).

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="structure"></a>
<a id="-структура-проекта"></a>

## 📂 Структура проекта

Маршрутизатор передаёт запросы в модули, а представления формируют экраны соответствующей роли.

<img src="docs/assets/readme-structure.svg" width="1000" alt="Структура проекта: 252 файла, 52 каталога">

**252 файла · 52 каталога.** Прямые количества относятся только к непосредственным файлам и подкаталогам строки; корень учтён отдельно.

<details>
<summary><strong>📂 Все каталоги и корень · строк: 53</strong></summary>

<table width="100%"><thead><tr><th width="250" align="left">Каталог</th><th width="250" align="left">Файлы</th><th width="500" align="left">Подкаталоги</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%"><a href="."><code>.</code></a></td><td align="right" valign="top" width="25%">19</td><td align="right" valign="top" width="50%">15</td></tr>
<tr><td align="left" valign="top" width="25%"><a href=".github"><code>.github</code></a></td><td align="right" valign="top" width="25%">0</td><td align="right" valign="top" width="50%">1</td></tr>
<tr><td align="left" valign="top" width="25%"><a href=".github/workflows"><code>.github/workflows</code></a></td><td align="right" valign="top" width="25%">3</td><td align="right" valign="top" width="50%">0</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="assets"><code>assets</code></a></td><td align="right" valign="top" width="25%">0</td><td align="right" valign="top" width="50%">5</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="assets/css"><code>assets/css</code></a></td><td align="right" valign="top" width="25%">3</td><td align="right" valign="top" width="50%">0</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="assets/icons"><code>assets/icons</code></a></td><td align="right" valign="top" width="25%">4</td><td align="right" valign="top" width="50%">0</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="assets/images"><code>assets/images</code></a></td><td align="right" valign="top" width="25%">2</td><td align="right" valign="top" width="50%">0</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="assets/js"><code>assets/js</code></a></td><td align="right" valign="top" width="25%">6</td><td align="right" valign="top" width="50%">0</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="assets/vendor"><code>assets/vendor</code></a></td><td align="right" valign="top" width="25%">0</td><td align="right" valign="top" width="50%">2</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="assets/vendor/bootstrap"><code>bootstrap</code></a></td><td align="right" valign="top" width="25%">4</td><td align="right" valign="top" width="50%">0</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="assets/vendor/bootstrap-icons"><code>bootstrap-icons</code></a></td><td align="right" valign="top" width="25%">2</td><td align="right" valign="top" width="50%">1</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="assets/vendor/bootstrap-icons/fonts"><code>fonts</code></a></td><td align="right" valign="top" width="25%">2</td><td align="right" valign="top" width="50%">0</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="bin"><code>bin</code></a></td><td align="right" valign="top" width="25%">4</td><td align="right" valign="top" width="50%">0</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="config"><code>config</code></a></td><td align="right" valign="top" width="25%">3</td><td align="right" valign="top" width="50%">0</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="core"><code>core</code></a></td><td align="right" valign="top" width="25%">11</td><td align="right" valign="top" width="50%">0</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="database"><code>database</code></a></td><td align="right" valign="top" width="25%">1</td><td align="right" valign="top" width="50%">0</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="deploy"><code>deploy</code></a></td><td align="right" valign="top" width="25%">2</td><td align="right" valign="top" width="50%">0</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="docs"><code>docs</code></a></td><td align="right" valign="top" width="25%">19</td><td align="right" valign="top" width="50%">1</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="docs/assets"><code>docs/assets</code></a></td><td align="right" valign="top" width="25%">7</td><td align="right" valign="top" width="50%">3</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="docs/assets/menu"><code>docs/assets/menu</code></a></td><td align="right" valign="top" width="25%">32</td><td align="right" valign="top" width="50%">0</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="docs/assets/technology-logos"><code>technology-logos</code></a></td><td align="right" valign="top" width="25%">16</td><td align="right" valign="top" width="50%">0</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="docs/assets/wdsr"><code>docs/assets/wdsr</code></a></td><td align="right" valign="top" width="25%">9</td><td align="right" valign="top" width="50%">0</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="migrations"><code>migrations</code></a></td><td align="right" valign="top" width="25%">2</td><td align="right" valign="top" width="50%">0</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="modules"><code>modules</code></a></td><td align="right" valign="top" width="25%">0</td><td align="right" valign="top" width="50%">10</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="modules/admin"><code>modules/admin</code></a></td><td align="right" valign="top" width="25%">1</td><td align="right" valign="top" width="50%">0</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="modules/approvals"><code>modules/approvals</code></a></td><td align="right" valign="top" width="25%">1</td><td align="right" valign="top" width="50%">0</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="modules/auth"><code>modules/auth</code></a></td><td align="right" valign="top" width="25%">1</td><td align="right" valign="top" width="50%">0</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="modules/errors"><code>modules/errors</code></a></td><td align="right" valign="top" width="25%">1</td><td align="right" valign="top" width="50%">0</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="modules/files"><code>modules/files</code></a></td><td align="right" valign="top" width="25%">1</td><td align="right" valign="top" width="50%">0</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="modules/journals"><code>modules/journals</code></a></td><td align="right" valign="top" width="25%">1</td><td align="right" valign="top" width="50%">0</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="modules/kpp"><code>modules/kpp</code></a></td><td align="right" valign="top" width="25%">1</td><td align="right" valign="top" width="50%">0</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="modules/notifications"><code>notifications</code></a></td><td align="right" valign="top" width="25%">1</td><td align="right" valign="top" width="50%">0</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="modules/passes"><code>modules/passes</code></a></td><td align="right" valign="top" width="25%">1</td><td align="right" valign="top" width="50%">0</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="modules/requests"><code>modules/requests</code></a></td><td align="right" valign="top" width="25%">1</td><td align="right" valign="top" width="50%">0</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="resources"><code>resources</code></a></td><td align="right" valign="top" width="25%">3</td><td align="right" valign="top" width="50%">0</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="screenshots"><code>screenshots</code></a></td><td align="right" valign="top" width="25%">0</td><td align="right" valign="top" width="50%">2</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="screenshots/1.4.1"><code>screenshots/1.4.1</code></a></td><td align="right" valign="top" width="25%">35</td><td align="right" valign="top" width="50%">0</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="screenshots/1.4.2"><code>screenshots/1.4.2</code></a></td><td align="right" valign="top" width="25%">6</td><td align="right" valign="top" width="50%">0</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="tests"><code>tests</code></a></td><td align="right" valign="top" width="25%">7</td><td align="right" valign="top" width="50%">0</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="tools"><code>tools</code></a></td><td align="right" valign="top" width="25%">3</td><td align="right" valign="top" width="50%">0</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="views"><code>views</code></a></td><td align="right" valign="top" width="25%">0</td><td align="right" valign="top" width="50%">12</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="views/admin"><code>views/admin</code></a></td><td align="right" valign="top" width="25%">8</td><td align="right" valign="top" width="50%">0</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="views/approvals"><code>views/approvals</code></a></td><td align="right" valign="top" width="25%">2</td><td align="right" valign="top" width="50%">0</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="views/auth"><code>views/auth</code></a></td><td align="right" valign="top" width="25%">2</td><td align="right" valign="top" width="50%">0</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="views/dashboard"><code>views/dashboard</code></a></td><td align="right" valign="top" width="25%">1</td><td align="right" valign="top" width="50%">0</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="views/errors"><code>views/errors</code></a></td><td align="right" valign="top" width="25%">3</td><td align="right" valign="top" width="50%">0</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="views/install"><code>views/install</code></a></td><td align="right" valign="top" width="25%">1</td><td align="right" valign="top" width="50%">0</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="views/journals"><code>views/journals</code></a></td><td align="right" valign="top" width="25%">4</td><td align="right" valign="top" width="50%">0</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="views/kpp"><code>views/kpp</code></a></td><td align="right" valign="top" width="25%">2</td><td align="right" valign="top" width="50%">0</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="views/layout"><code>views/layout</code></a></td><td align="right" valign="top" width="25%">4</td><td align="right" valign="top" width="50%">0</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="views/notifications"><code>views/notifications</code></a></td><td align="right" valign="top" width="25%">1</td><td align="right" valign="top" width="50%">0</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="views/passes"><code>views/passes</code></a></td><td align="right" valign="top" width="25%">2</td><td align="right" valign="top" width="50%">0</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="views/requests"><code>views/requests</code></a></td><td align="right" valign="top" width="25%">7</td><td align="right" valign="top" width="50%">0</td></tr>
</tbody></table>

</details>

[Все файлы и назначения](docs/GIT_FILES.md) · [Все каталоги](docs/GIT_DIRECTORIES.md) · [Машинный реестр](docs/GIT_TREE.json)

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="public"></a>
<a id="-публичная-часть"></a>

## 🌐 Публичная часть

Посетитель может открыть вход и сопроводительные руководства. В рабочей установке учётную запись создаёт администратор. Публичная демонстрация добавляет выбор готового кабинета и не заменяет рабочую регистрацию сотрудников.

<details>
<summary><strong>🌐 Доступные без рабочего кабинета страницы · 5 записей</strong></summary>

<table width="100%">
<thead><tr>
<th width="250" align="left">Страница</th>
<th width="250" align="left">Назначение</th>
<th width="500" align="left">Файл</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="25%"><code>/login</code></td><td align="left" valign="top" width="25%">Вход по email ипаролю; публич&shy;ная демон&shy;страция показы&shy;вает готовые кабинеты.</td><td align="left" valign="top" width="50%"><a href="views/auth/login.php"><code>login.php</code></a></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/help.html</code></td><td align="left" valign="top" width="25%">Руко&shy;водство по ролям, визитам, согла&shy;сованию и КПП.</td><td align="left" valign="top" width="50%"><a href="help.html">help.html</a></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/INSTALL.html</code></td><td align="left" valign="top" width="25%">Инструкция, постав&shy;ляемая вместе с файлами системы.</td><td align="left" valign="top" width="50%"><a href="INSTALL.html">INSTALL.html</a></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/install.php</code></td><td align="left" valign="top" width="25%">Мастер новой уста&shy;новки после под&shy;твер&shy;ждения вла&shy;дельца; после успеха удаля&shy;ется или блоки&shy;руется.</td><td align="left" valign="top" width="50%"><a href="install.php">install.php</a></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/403</code> /404</td><td align="left" valign="top" width="25%">Служеб&shy;ные экраны отказа доступа или отсут&shy;ствую&shy;щей страницы.</td><td align="left" valign="top" width="50%"><a href="views/errors/403.php"><code>403.php</code></a> / <a href="views/errors/404.php"><code>404.php</code></a></td></tr>
</tbody>
</table>

</details>

Сведения разработчика, лицензия и уведомления сторонних компонентов включены в поставку: [LICENSE](LICENSE), [NOTICE](NOTICE), [THIRD_PARTY_NOTICES.md](THIRD_PARTY_NOTICES.md). Установщик и открытые руководства не обходят авторизацию рабочих данных.

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="accounts"></a>
<a id="workspaces"></a>
<a id="-кабинеты-компаний-и-пользователей"></a>

## 👥 Кабинеты пользователей

Каждый кабинет показывает только доступные ему разделы. Таблицы используют серверные страницы 10, 25, 50 или 100 записей; размер сохраняется в текущей PHP-сессии отдельно для списка. Нумерация продолжается на следующей странице, изменение фильтра сбрасывает страницу на первую.

<details>
<summary><strong>👥 Заявки · 10 функций</strong></summary>

<table width="100%">
<thead><tr>
<th width="250" align="left">Функция</th>
<th width="250" align="left">Что делает пользователь</th>
<th width="500" align="left">Адрес</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="25%">Реестр</td><td align="left" valign="top" width="25%">Поиск, статусы, период, площадка, инициа&shy;тор и согла&shy;сующий позво&shy;ляют найти нужный визит.</td><td align="left" valign="top" width="50%"><code>/requests</code></td></tr>
<tr><td align="left" valign="top" width="25%">Создание</td><td align="left" valign="top" width="25%">Площадка, КПП, здание, помеще&shy;ние, цель, даты, время и прини&shy;мающий сотруд&shy;ник.</td><td align="left" valign="top" width="50%"><code>/requests/create</code></td></tr>
<tr><td align="left" valign="top" width="25%">Посети&shy;тели</td><td align="left" valign="top" width="25%">Несколько участ&shy;ников: тип посети&shy;теля, ФИО, органи&shy;зация, долж&shy;ность, контакты и доку&shy;менты.</td><td align="left" valign="top" width="50%"><code>/requests/create</code></td></tr>
<tr><td align="left" valign="top" width="25%">Транс&shy;порт</td><td align="left" valign="top" width="25%">Марка, модель, номер, цвет, водитель из состава участ&shy;ников, прицеп, груз и приме&shy;чание.</td><td align="left" valign="top" width="50%"><code>/requests/create</code></td></tr>
<tr><td align="left" valign="top" width="25%">Черно&shy;вики</td><td align="left" valign="top" width="25%">Сохра&shy;нение без отправки, редак&shy;тирова&shy;ние, копиро&shy;вание и даль&shy;нейшая подача.</td><td align="left" valign="top" width="50%"><code>/requests/edit</code></td></tr>
<tr><td align="left" valign="top" width="25%">Дора&shy;ботка</td><td align="left" valign="top" width="25%">Замеча&shy;ние согла&shy;сующего, исправ&shy;ление и повтор&shy;ная отправка.</td><td align="left" valign="top" width="50%"><code>/requests/edit</code></td></tr>
<tr><td align="left" valign="top" width="25%">Карточка</td><td align="left" valign="top" width="25%">Состав визита, вложения, коммен&shy;тарии и история перехо&shy;дов статуса.</td><td align="left" valign="top" width="50%"><code>/requests/view</code></td></tr>
<tr><td align="left" valign="top" width="25%">Копиро&shy;вание</td><td align="left" valign="top" width="25%">Форма нового визита на основе доступ&shy;ной заявки; даль&shy;нейшее сохра&shy;нение создаёт отдель&shy;ную заявку.</td><td align="left" valign="top" width="50%"><code>/requests/copy</code></td></tr>
<tr><td align="left" valign="top" width="25%">Отзыв и отмена</td><td align="left" valign="top" width="25%">Возврат ожидаю&shy;щей заявки в черновик или отмена по правилам статуса.</td><td align="left" valign="top" width="50%"><code>/requests/recall</code></td></tr>
<tr><td align="left" valign="top" width="25%">Удаление</td><td align="left" valign="top" width="25%">Отдель&shy;ное право и проверка состоя&shy;ния, одного разре&shy;шения на просмотр недо&shy;статоч&shy;но.</td><td align="left" valign="top" width="50%"><code>/requests/delete</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>👥 Согласование · 5 функций</strong></summary>

<table width="100%">
<thead><tr>
<th width="250" align="left">Функция</th>
<th width="250" align="left">Что делает пользователь</th>
<th width="500" align="left">Адрес</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="25%">Очередь</td><td align="left" valign="top" width="25%">Поиск, фильтры и список заявок компании, доступ&shy;ных согла&shy;сующему.</td><td align="left" valign="top" width="50%"><code>/approvals</code></td></tr>
<tr><td align="left" valign="top" width="25%">Проверка матери&shy;алов</td><td align="left" valign="top" width="25%">Посети&shy;тели, доку&shy;менты, автомо&shy;били, прини&shy;мающий сотруд&shy;ник и условия визита.</td><td align="left" valign="top" width="50%"><code>/approvals/view</code></td></tr>
<tr><td align="left" valign="top" width="25%">Согла&shy;совать</td><td align="left" valign="top" width="25%">Решение и выпуск пропуска в тран&shy;закции.</td><td align="left" valign="top" width="50%"><code>/approvals/approve</code></td></tr>
<tr><td align="left" valign="top" width="25%">Откло&shy;нить</td><td align="left" valign="top" width="25%">Отказ с обяза&shy;тельной причиной.</td><td align="left" valign="top" width="50%"><code>/approvals/reject</code></td></tr>
<tr><td align="left" valign="top" width="25%">На дора&shy;ботку</td><td align="left" valign="top" width="25%">Возврат с замеча&shy;нием для инициа&shy;тора.</td><td align="left" valign="top" width="50%"><code>/approvals/revise</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>👥 Пропуска · 5 функций</strong></summary>

<table width="100%">
<thead><tr>
<th width="250" align="left">Функция</th>
<th width="250" align="left">Что делает пользователь</th>
<th width="500" align="left">Адрес</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="25%">Реестр</td><td align="left" valign="top" width="25%">Поиск, фильтры статусов и общий счётчик доступ&shy;ных пропус&shy;ков.</td><td align="left" valign="top" width="50%"><code>/passes</code></td></tr>
<tr><td align="left" valign="top" width="25%">Карточка</td><td align="left" valign="top" width="25%">Срок, тип доступа, посети&shy;тели и транс&shy;порт, история факти&shy;ческих событий.</td><td align="left" valign="top" width="50%"><code>/passes/view</code></td></tr>
<tr><td align="left" valign="top" width="25%">Аннули&shy;рование</td><td align="left" valign="top" width="25%">Отзыв дей&shy;ствую&shy;щего допуска с основа&shy;нием при наличии разре&shy;шения.</td><td align="left" valign="top" width="50%"><code>/passes/revoke</code></td></tr>
<tr><td align="left" valign="top" width="25%">Истече&shy;ние</td><td align="left" valign="top" width="25%">Сроки контро&shy;лируют&shy;ся прило&shy;жением и фоновой задачей.</td><td align="left" valign="top" width="50%"><code>/passes</code></td></tr>
<tr><td align="left" valign="top" width="25%">Разовый визит</td><td align="left" valign="top" width="25%">Исполь&shy;зование допуска учиты&shy;вает выход всех участ&shy;ников и транс&shy;порта.</td><td align="left" valign="top" width="50%"><code>/passes/view</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>👥 КПП · 6 функций</strong></summary>

<table width="100%">
<thead><tr>
<th width="250" align="left">Функция</th>
<th width="250" align="left">Что делает пользователь</th>
<th width="500" align="left">Адрес</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="25%">Выбор поста</td><td align="left" valign="top" width="25%">Показы&shy;ваются только назна&shy;ченные охран&shy;нику КПП.</td><td align="left" valign="top" width="50%"><code>/kpp</code></td></tr>
<tr><td align="left" valign="top" width="25%">Поиск</td><td align="left" valign="top" width="25%">Проверка номера пропуска, посети&shy;теля и транс&shy;порта в доступ&shy;ном контуре.</td><td align="left" valign="top" width="50%"><code>/kpp</code></td></tr>
<tr><td align="left" valign="top" width="25%">Проверка визита</td><td align="left" valign="top" width="25%">Состав, сроки, ограни&shy;чения, доку&shy;менты и вложения после выпуска пропуска.</td><td align="left" valign="top" width="50%"><code>/kpp/view</code></td></tr>
<tr><td align="left" valign="top" width="25%">Индиви&shy;дуаль&shy;ная отметка</td><td align="left" valign="top" width="25%">Вход или выход человека, въезд или выезд машины.</td><td align="left" valign="top" width="50%"><code>/kpp/event</code></td></tr>
<tr><td align="left" valign="top" width="25%">Группо&shy;вая отметка</td><td align="left" valign="top" width="25%">Вход или выход состава пропуска без двойной записи одного события.</td><td align="left" valign="top" width="50%"><code>/kpp/group-event</code></td></tr>
<tr><td align="left" valign="top" width="25%">Обнов&shy;ление списка</td><td align="left" valign="top" width="25%">Актуа&shy;лизация рабочего списка КПП без смены компании или расши&shy;рения прав.</td><td align="left" valign="top" width="50%"><code>/kpp</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>👥 Документы и уведомления · 5 функций</strong></summary>

<table width="100%">
<thead><tr>
<th width="250" align="left">Функция</th>
<th width="250" align="left">Что делает пользователь</th>
<th width="500" align="left">Адрес</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="25%">Файлы</td><td align="left" valign="top" width="25%">PDF, JPEG и PNG, не более 10 файлов и 50 МБ на заявку; один файл до 10 МБ с поправ&shy;кой на лимит хостинга.</td><td align="left" valign="top" width="50%"><code>/files/upload</code></td></tr>
<tr><td align="left" valign="top" width="25%">Скачи&shy;вание</td><td align="left" valign="top" width="25%">Выдача через автори&shy;зован&shy;ный кон&shy;троллер; публич&shy;ной ссылки на приват&shy;ную папку нет.</td><td align="left" valign="top" width="50%"><code>/files/download</code></td></tr>
<tr><td align="left" valign="top" width="25%">Удаление вложения</td><td align="left" valign="top" width="25%">Только в раз&shy;решён&shy;ном состоя&shy;нии заявки с провер&shy;кой прав.</td><td align="left" valign="top" width="50%"><code>/files/delete</code></td></tr>
<tr><td align="left" valign="top" width="25%">Уведом&shy;ления</td><td align="left" valign="top" width="25%">Новые заявки, решения, дора&shy;ботка и напоми&shy;нания об оконча&shy;нии пропуска.</td><td align="left" valign="top" width="50%"><code>/notifications</code></td></tr>
<tr><td align="left" valign="top" width="25%">Прочи&shy;тано</td><td align="left" valign="top" width="25%">Пользо&shy;ватель отмечает только соб&shy;ствен&shy;ные сообще&shy;ния.</td><td align="left" valign="top" width="50%"><code>/notifications/read</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>👥 Журналы · 5 функций</strong></summary>

<table width="100%">
<thead><tr>
<th width="250" align="left">Функция</th>
<th width="250" align="left">Что делает пользователь</th>
<th width="500" align="left">Адрес</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="25%">Заявки</td><td align="left" valign="top" width="25%">Данные визитов, статусы, инициа&shy;торы и согла&shy;сующие.</td><td align="left" valign="top" width="50%"><code>/journals/requests</code></td></tr>
<tr><td align="left" valign="top" width="25%">Посеще&shy;ния</td><td align="left" valign="top" width="25%">Люди, доку&shy;менты, время, входы и выходы, КПП и охранник.</td><td align="left" valign="top" width="50%"><code>/journals/visits</code></td></tr>
<tr><td align="left" valign="top" width="25%">Транс&shy;порт</td><td align="left" valign="top" width="25%">Автомо&shy;били, водители, прицепы, груз, въезды и выезды.</td><td align="left" valign="top" width="50%"><code>/journals/transport</code></td></tr>
<tr><td align="left" valign="top" width="25%">Аудит</td><td align="left" valign="top" width="25%">Действия пользо&shy;вателей с провер&shy;кой админи&shy;стра&shy;тивного права.</td><td align="left" valign="top" width="50%"><code>/journals/audit</code></td></tr>
<tr><td align="left" valign="top" width="25%">CSV и печать</td><td align="left" valign="top" width="25%">Отдель&shy;ное разре&shy;шение journal.print; выгрузка учиты&shy;вает всю выборку фильтров.</td><td align="left" valign="top" width="50%"><code>/journals/requests</code></td></tr>
</tbody>
</table>

</details>

Полный [каталог HTTP-действий](docs/ROUTES.md) содержит каждый GET- и POST-обработчик, включая вложенные формы и действия карточек.

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="admin"></a>
<a id="administration"></a>
<a id="-административный-раздел"></a>

## 🔐 Администрирование

Администратор платформы управляет компаниями; администратор компании работает в контуре своей организации. Пользователи не получают доступ к чужим данным из-за известного им идентификатора или ссылки.

<details>
<summary><strong>🔐 Все административные страницы и инструменты · 13 функций</strong></summary>

<table width="100%">
<thead><tr>
<th width="250" align="left">Инструмент</th>
<th width="250" align="left">Назначение</th>
<th width="500" align="left">Адрес</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="25%">Компании</td><td align="left" valign="top" width="25%">Создание и измене&shy;ние рекви&shy;зитов, актив&shy;ности, ролей компании и её первого админи&shy;страто&shy;ра.</td><td align="left" valign="top" width="50%"><code>/admin/companies</code></td></tr>
<tr><td align="left" valign="top" width="25%">Пользо&shy;ватели</td><td align="left" valign="top" width="25%">Реестр, поиск и фильтры учётных записей доступ&shy;ной компании или плат&shy;формы.</td><td align="left" valign="top" width="50%"><code>/admin/users</code></td></tr>
<tr><td align="left" valign="top" width="25%">Новый сотруд&shy;ник</td><td align="left" valign="top" width="25%">Создание учётной записи, назна&shy;чение роли, площадок и КПП.</td><td align="left" valign="top" width="50%"><code>/admin/users/create</code></td></tr>
<tr><td align="left" valign="top" width="25%">Карточка сотруд&shy;ника</td><td align="left" valign="top" width="25%">Измене&shy;ние имени, контак&shy;тов, роли, назна&shy;чений и пароля по правам админи&shy;страто&shy;ра.</td><td align="left" valign="top" width="50%"><code>/admin/users/edit</code></td></tr>
<tr><td align="left" valign="top" width="25%">Блоки&shy;ровка</td><td align="left" valign="top" width="25%">Включе&shy;ние и отклю&shy;чение пользо&shy;вателя; прежняя сессия после измене&shy;ния прав отзыва&shy;ется.</td><td align="left" valign="top" width="50%"><code>/admin/users/toggle</code></td></tr>
<tr><td align="left" valign="top" width="25%">Роли и разре&shy;шения</td><td align="left" valign="top" width="25%">Просмотр матрицы суще&shy;ствую&shy;щих ролей; выбор роли в карточке пользо&shy;вателя.</td><td align="left" valign="top" width="50%"><code>/admin/roles</code></td></tr>
<tr><td align="left" valign="top" width="25%">Площадки</td><td align="left" valign="top" width="25%">Создание и измене&shy;ние филиалов, адресов и контак&shy;тов.</td><td align="left" valign="top" width="50%"><code>/admin/branches</code></td></tr>
<tr><td align="left" valign="top" width="25%">КПП</td><td align="left" valign="top" width="25%">Создание и измене&shy;ние постов, типа прохода и площадки.</td><td align="left" valign="top" width="50%"><code>/admin/checkpoints</code></td></tr>
<tr><td align="left" valign="top" width="25%">Здания</td><td align="left" valign="top" width="25%">Привязка здания к площадке, актив&shy;ность и название.</td><td align="left" valign="top" width="50%"><code>/admin/buildings</code></td></tr>
<tr><td align="left" valign="top" width="25%">Помеще&shy;ния</td><td align="left" valign="top" width="25%">Отдель&shy;ный список и форма комнат в зданиях.</td><td align="left" valign="top" width="50%"><code>/admin/rooms/save</code></td></tr>
<tr><td align="left" valign="top" width="25%">Цели визита</td><td align="left" valign="top" width="25%">Спра&shy;вочник для выбора в заявках.</td><td align="left" valign="top" width="50%"><code>/admin/purposes</code></td></tr>
<tr><td align="left" valign="top" width="25%">Аудит</td><td align="left" valign="top" width="25%">Действия в контуре доступа пользо&shy;вателя.</td><td align="left" valign="top" width="50%"><code>/journals/audit</code></td></tr>
<tr><td align="left" valign="top" width="25%">Журнал ошибок</td><td align="left" valign="top" width="25%">Просмотр диагно&shy;стики и очистка админи&shy;страто&shy;ром плат&shy;формы; в публич&shy;ном демо показы&shy;ваются примеры.</td><td align="left" valign="top" width="50%"><code>/journals/errors</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>🔐 Все административные обработчики сохранения · 8 действий</strong></summary>

<table width="100%">
<thead><tr>
<th width="330" align="left">Метод и адрес</th>
<th width="670" align="left">Результат</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="33%"><code>POST /admin/users/save</code></td><td align="left" valign="top" width="67%">Создаёт или изменяет пользо&shy;вателя, роль и назна&shy;чения на площадки и КПП.</td></tr>
<tr><td align="left" valign="top" width="33%"><code>POST /admin/users/toggle</code></td><td align="left" valign="top" width="67%">Включает или блоки&shy;рует пользо&shy;вателя с провер&shy;кой админи&shy;стра&shy;тивных ограни&shy;чений.</td></tr>
<tr><td align="left" valign="top" width="33%"><code>POST /admin/branches/save</code></td><td align="left" valign="top" width="67%">Сохра&shy;няет площадку текущей компании.</td></tr>
<tr><td align="left" valign="top" width="33%"><code>POST /admin/checkpoints/save</code></td><td align="left" valign="top" width="67%">Сохра&shy;няет КПП с провер&shy;кой компании и площадки.</td></tr>
<tr><td align="left" valign="top" width="33%"><code>POST /admin/buildings/save</code></td><td align="left" valign="top" width="67%">Сохра&shy;няет здание в раз&shy;решён&shy;ной площадке.</td></tr>
<tr><td align="left" valign="top" width="33%"><code>POST /admin/rooms/save</code></td><td align="left" valign="top" width="67%">Сохра&shy;няет помеще&shy;ние в раз&shy;решён&shy;ном здании.</td></tr>
<tr><td align="left" valign="top" width="33%"><code>POST /admin/purposes/save</code></td><td align="left" valign="top" width="67%">Сохра&shy;няет цель визита.</td></tr>
<tr><td align="left" valign="top" width="33%"><code>POST /admin/companies/save</code></td><td align="left" valign="top" width="67%">Создаёт или изменяет компанию; при создании форми&shy;рует её роли и админи&shy;страто&shy;ра.</td></tr>
</tbody>
</table>

</details>

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="components"></a>
<a id="backend"></a>
<a id="-серверная-часть"></a>

## 🔧 Компоненты

Обработчики ведут заявку от создания до решения на КПП и сохраняют действия участников в журнале.

<table width="100%">
<thead><tr>
<th width="330" align="left">Компонент</th>
<th width="670" align="left">Назначение</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="33%"><code>index.php</code></td><td align="left" valign="top" width="67%">Маршру&shy;тизация запросов, загрузка конфи&shy;гурации, защита сессии и демон&shy;страци&shy;онного режима.</td></tr>
<tr><td align="left" valign="top" width="33%"><code>core/Auth.php</code></td><td align="left" valign="top" width="67%">Вход, права, ограни&shy;чение контуров и срок сессии.</td></tr>
<tr><td align="left" valign="top" width="33%"><code>core/Branding.php</code></td><td align="left" valign="top" width="67%">Название текущей компании и контекст оформ&shy;ления кабинета.</td></tr>
<tr><td align="left" valign="top" width="33%"><code>core/DB.php</code></td><td align="left" valign="top" width="67%">Подго&shy;товлен&shy;ные SQL-запросы и тран&shy;закции.</td></tr>
<tr><td align="left" valign="top" width="33%"><code>core/helpers.php</code></td><td align="left" valign="top" width="67%">Формы, проверки, пагина&shy;ция, статусы, события и уведом&shy;ления.</td></tr>
<tr><td align="left" valign="top" width="33%"><code>core/Installer.php / core/InstallDemo.php</code></td><td align="left" valign="top" width="67%">Мастер новой уста&shy;новки и генера&shy;тор обычных вымыш&shy;ленных примеров.</td></tr>
<tr><td align="left" valign="top" width="33%"><code>core/Storage.php / core/attachments.php</code></td><td align="left" valign="top" width="67%">Приват&shy;ное храни&shy;лище, HTTP-проверка защиты, лимиты и выдача вложений.</td></tr>
<tr><td align="left" valign="top" width="33%"><code>core/Demo.php</code></td><td align="left" valign="top" width="67%">Отдель&shy;ный публич&shy;ный режим про&shy;смотра с сервер&shy;ным запретом измене&shy;ний.</td></tr>
<tr><td align="left" valign="top" width="33%"><code>core/Attribution.php</code></td><td align="left" valign="top" width="67%">Локаль&shy;ная проверка подпи&shy;санных сведений разра&shy;ботчика.</td></tr>
<tr><td align="left" valign="top" width="33%"><code>core/error_handler.php</code></td><td align="left" valign="top" width="67%">Приват&shy;ная диагно&shy;стика PHP и ограни&shy;ченный приём клиент&shy;ских ошибок.</td></tr>
<tr><td align="left" valign="top" width="33%"><code>config/</code></td><td align="left" valign="top" width="67%">Без&shy;опасная загрузка внешних настроек, проверки путей и окруже&shy;ния.</td></tr>
<tr><td align="left" valign="top" width="33%"><code>modules/ / views/</code></td><td align="left" valign="top" width="67%">Кон&shy;тролле&shy;ры и пред&shy;ставле&shy;ния реали&shy;зован&shy;ных разделов.</td></tr>
<tr><td align="left" valign="top" width="33%"><code>database/ / migrations/</code></td><td align="left" valign="top" width="67%">Чистая схема новой уста&shy;новки и отдель&shy;ные суще&shy;ствую&shy;щие миграции.</td></tr>
</tbody>
</table>

<details>
<summary><strong>🌐 Все внешние браузерные сценарии · 6 файлов</strong></summary>

<table width="100%">
<thead><tr>
<th width="330" align="left">Сценарий</th>
<th width="670" align="left">Назначение</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="33%"><a href="assets/js/demo-mode.js"><code>demo-mode.js</code></a></td><td align="left" valign="top" width="67%">Выбор публич&shy;ного кабинета и под&shy;сказки режима про&shy;смотра.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="assets/js/error-capture.js"><code>error-capture.js</code></a></td><td align="left" valign="top" width="67%">Ограни&shy;ченная передача клиент&shy;ских ошибок в защищённый обра&shy;ботчик.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="assets/js/help.js">assets/js/help.js</a></td><td align="left" valign="top" width="67%">Поиск по руко&shy;водству и навига&shy;ция между его разде&shy;лами.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="assets/js/installer.js"><code>installer.js</code></a></td><td align="left" valign="top" width="67%">Пере&shy;ключа&shy;тели пароля и храни&shy;лища, защита повтор&shy;ной отправки уста&shy;новки.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="assets/js/kpp-refresh.js"><code>kpp-refresh.js</code></a></td><td align="left" valign="top" width="67%">Обнов&shy;ление списка рабочего места КПП.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="assets/js/table-controls.js"><code>table-controls.js</code></a></td><td align="left" valign="top" width="67%">Переходы при выборе числа записей на странице.</td></tr>
</tbody>
</table>

Динамические поля посетителей и транспорта также находятся в представлениях форм заявки; они перечислены в [карте интерфейса](docs/UI_MAP.md).

</details>

<details>
<summary><strong>🔧 Все CLI-инструменты · 4 скрипта</strong></summary>

<table width="100%">
<thead><tr>
<th width="250" align="left">Скрипт</th>
<th width="250" align="left">Кто и как запускает</th>
<th width="500" align="left">Вход и результат</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="25%"><a href="bin/install.php">bin/install.php</a></td><td align="left" valign="top" width="25%">Админи&shy;стратор через PHP CLI</td><td align="left" valign="top" width="50%">Прове&shy;ряет пустую БД и настройки, прини&shy;мает данные первого админи&shy;страто&shy;ра, уста&shy;навли&shy;вает схему.</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="bin/check.php">bin/check.php</a></td><td align="left" valign="top" width="25%">Админи&shy;стратор при уста&shy;новке и обслу&shy;живании</td><td align="left" valign="top" width="50%">Прове&shy;ряет PHP, храни&shy;лище и доступ к базе без вывода паролей.</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="bin/seed-demo.php">bin/seed-demo.php</a></td><td align="left" valign="top" width="25%">Оператор отдель&shy;ной публич&shy;ной демон&shy;страции</td><td align="left" valign="top" width="50%">Требует явного имени пустой demo-БД и под&shy;твер&shy;ждения; создаёт вымыш&shy;ленный набор, не накла&shy;дывает его поверх рабочих данных.</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="bin/housekeeping.php"><code>housekeeping.php</code></a></td><td align="left" valign="top" width="25%">Распи&shy;сание хостинга либо админи&shy;стратор</td><td align="left" valign="top" width="50%">Сроки пропус&shy;ков, идемпо&shy;тентные напоми&shy;нания и очистка старых бесхоз&shy;ных вложений; есть dry-run.</td></tr>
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
<tr><td align="left" valign="top">Каждый час в 00 минут</td><td align="left" valign="top"><code>0 * * * *</code></td><td align="left" valign="top"><code>php /путь/к/сайту/bin/housekeeping.php</code></td><td align="left" valign="top">Синхро&shy;низация истече&shy;ния, напоми&shy;нания за 0–3 дня и очистка бесхоз&shy;ных файлов старше 24 часов.</td></tr>
</tbody>
</table>

Добавьте задачу в планировщик панели хостинга. Часовой пояс приложения задаётся `PROPUSK_TIMEZONE`, по умолчанию `Europe/Moscow`. Блокировка файла защищает от параллельного запуска, напоминания не размножаются повторно. В публичном демо задача пропускается. Отдельные таймеры systemd для работы CRM не обязательны.


</details>

<details>
<summary><strong>🔧 Все GET-маршруты · 31 обработчик</strong></summary>

<table width="100%">
<thead><tr>
<th width="250" align="left">Адрес</th>
<th width="250" align="left">Результат</th>
<th width="500" align="left">Контроллер</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="25%"><code>/</code></td><td align="left" valign="top" width="25%">Откры&shy;вает старто&shy;вую страницу с учётом автори&shy;зации пользо&shy;вателя.</td><td align="left" valign="top" width="50%"><a href="modules/auth/authController.php"><code>authController.php</code></a> → <code>dashboard</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/login</code></td><td align="left" valign="top" width="25%">Показы&shy;вает форму входа; в публич&shy;ной демон&shy;страции — выбор компании и кабинета.</td><td align="left" valign="top" width="50%"><a href="modules/auth/authController.php"><code>authController.php</code></a> → <code>login_form</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/403</code></td><td align="left" valign="top" width="25%">Показы&shy;вает страницу отказа в доступе.</td><td align="left" valign="top" width="50%"><a href="modules/auth/authController.php"><code>authController.php</code></a> → <code>forbidden</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/dashboard</code></td><td align="left" valign="top" width="25%">Показы&shy;вает показа&shy;тели и доступ&shy;ные действия текущей роли.</td><td align="left" valign="top" width="50%"><a href="modules/auth/authController.php"><code>authController.php</code></a> → <code>dashboard</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/requests</code></td><td align="left" valign="top" width="25%">Показы&shy;вает доступ&shy;ные заявки с поиском, стату&shy;сами и страни&shy;цами.</td><td align="left" valign="top" width="50%"><a href="modules/requests/requestsController.php"><code>requestsController.php</code></a> → <code>index</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/requests/create</code></td><td align="left" valign="top" width="25%">Откры&shy;вает форму новой заявки с посети&shy;телями, доку&shy;ментами и транс&shy;портом.</td><td align="left" valign="top" width="50%"><a href="modules/requests/requestsController.php"><code>requestsController.php</code></a> → <code>create_form</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/requests/edit</code></td><td align="left" valign="top" width="25%">Откры&shy;вает раз&shy;решён&shy;ную для измене&shy;ния заявку.</td><td align="left" valign="top" width="50%"><a href="modules/requests/requestsController.php"><code>requestsController.php</code></a> → <code>edit_form</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/requests/view</code></td><td align="left" valign="top" width="25%">Показы&shy;вает карточку, участ&shy;ников, машины, вложения, коммен&shy;тарии и историю.</td><td align="left" valign="top" width="50%"><a href="modules/requests/requestsController.php"><code>requestsController.php</code></a> → <code>view</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/requests/copy</code></td><td align="left" valign="top" width="25%">Откры&shy;вает новую форму на основе доступ&shy;ной заявки; копия сохра&shy;няется отдель&shy;ным дей&shy;ствием.</td><td align="left" valign="top" width="50%"><a href="modules/requests/requestsController.php"><code>requestsController.php</code></a> → <code>copy</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/approvals</code></td><td align="left" valign="top" width="25%">Показы&shy;вает очередь заявок для согла&shy;сования и фильтры.</td><td align="left" valign="top" width="50%"><a href="modules/approvals/approvalsController.php"><code>approvalsController.php</code></a> → <code>index</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/approvals/view</code></td><td align="left" valign="top" width="25%">Показы&shy;вает матери&shy;алы заявки и доступ&shy;ные решения согла&shy;сующего.</td><td align="left" valign="top" width="50%"><a href="modules/approvals/approvalsController.php"><code>approvalsController.php</code></a> → <code>view</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/passes</code></td><td align="left" valign="top" width="25%">Показы&shy;вает реестр пропус&shy;ков, поиск и фильтры состоя&shy;ний.</td><td align="left" valign="top" width="50%"><a href="modules/passes/passesController.php"><code>passesController.php</code></a> → <code>index</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/passes/view</code></td><td align="left" valign="top" width="25%">Показы&shy;вает состав пропуска, условия и историю проходов.</td><td align="left" valign="top" width="50%"><a href="modules/passes/passesController.php"><code>passesController.php</code></a> → <code>view</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/kpp</code></td><td align="left" valign="top" width="25%">Показы&shy;вает рабочее место доступ&shy;ного КПП, посети&shy;телей и автомо&shy;били.</td><td align="left" valign="top" width="50%"><a href="modules/kpp/kppController.php"><code>kppController.php</code></a> → <code>index</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/kpp/view</code></td><td align="left" valign="top" width="25%">Показы&shy;вает пропуск охране и индиви&shy;дуаль&shy;ные или группо&shy;вые действия.</td><td align="left" valign="top" width="50%"><a href="modules/kpp/kppController.php"><code>kppController.php</code></a> → <code>view</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/journals/requests</code></td><td align="left" valign="top" width="25%">Показы&shy;вает журнал заявок; раз&shy;решён&shy;ный CSV учиты&shy;вает фильтры и права.</td><td align="left" valign="top" width="50%"><a href="modules/journals/journalsController.php"><code>journalsController.php</code></a> → <code>requests</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/journals/visits</code></td><td align="left" valign="top" width="25%">Показы&shy;вает события входа и выхода людей.</td><td align="left" valign="top" width="50%"><a href="modules/journals/journalsController.php"><code>journalsController.php</code></a> → <code>visits</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/journals/transport</code></td><td align="left" valign="top" width="25%">Показы&shy;вает события въезда и выезда автомо&shy;билей.</td><td align="left" valign="top" width="50%"><a href="modules/journals/journalsController.php"><code>journalsController.php</code></a> → <code>transport</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/journals/audit</code></td><td align="left" valign="top" width="25%">Показы&shy;вает аудит действий в раз&shy;решён&shy;ном контуре.</td><td align="left" valign="top" width="50%"><a href="modules/journals/journalsController.php"><code>journalsController.php</code></a> → <code>audit</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/journals/errors</code></td><td align="left" valign="top" width="25%">Показы&shy;вает журнал ошибок админи&shy;страто&shy;ру плат&shy;формы; публич&shy;ное демо исполь&shy;зует примеры.</td><td align="left" valign="top" width="50%"><a href="modules/errors/errorsController.php"><code>errorsController.php</code></a> → <code>index</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/notifications</code></td><td align="left" valign="top" width="25%">Показы&shy;вает уведом&shy;ления текущего пользо&shy;вателя и доступ&shy;ные переходы.</td><td align="left" valign="top" width="50%"><a href="modules/notifications/notificationsController.php"><code>notificationsController.php</code></a> → <code>index</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/files/download</code></td><td align="left" valign="top" width="25%">Выдаёт раз&shy;решён&shy;ное вложение после проверки пользо&shy;вателя, компании и заявки.</td><td align="left" valign="top" width="50%"><a href="modules/files/filesController.php"><code>filesController.php</code></a> → <code>download</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/admin/users</code></td><td align="left" valign="top" width="25%">Показы&shy;вает пользо&shy;вателей плат&shy;формы либо текущей компании.</td><td align="left" valign="top" width="50%"><a href="modules/admin/adminController.php"><code>adminController.php</code></a> → <code>users</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/admin/users/create</code></td><td align="left" valign="top" width="25%">Откры&shy;вает создание пользо&shy;вателя с ролью и назна&shy;чениями.</td><td align="left" valign="top" width="50%"><a href="modules/admin/adminController.php"><code>adminController.php</code></a> → <code>user_create_form</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/admin/users/edit</code></td><td align="left" valign="top" width="25%">Откры&shy;вает измене&shy;ние пользо&shy;вателя, роли, актив&shy;ности и назна&shy;чений.</td><td align="left" valign="top" width="50%"><a href="modules/admin/adminController.php"><code>adminController.php</code></a> → <code>user_edit_form</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/admin/roles</code></td><td align="left" valign="top" width="25%">Показы&shy;вает роли и матрицу разре&shy;шений; назна&shy;чение роли выпол&shy;няется в карточке пользо&shy;вателя.</td><td align="left" valign="top" width="50%"><a href="modules/admin/adminController.php"><code>adminController.php</code></a> → <code>roles</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/admin/branches</code></td><td align="left" valign="top" width="25%">Показы&shy;вает площадки и формы их создания и измене&shy;ния.</td><td align="left" valign="top" width="50%"><a href="modules/admin/adminController.php"><code>adminController.php</code></a> → <code>branches</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/admin/checkpoints</code></td><td align="left" valign="top" width="25%">Показы&shy;вает КПП, тип доступа и привязку к площадке.</td><td align="left" valign="top" width="50%"><a href="modules/admin/adminController.php"><code>adminController.php</code></a> → <code>checkpoints</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/admin/buildings</code></td><td align="left" valign="top" width="25%">Показы&shy;вает здания и помеще&shy;ния с отдель&shy;ными страни&shy;цами списков.</td><td align="left" valign="top" width="50%"><a href="modules/admin/adminController.php"><code>adminController.php</code></a> → <code>buildings</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/admin/purposes</code></td><td align="left" valign="top" width="25%">Показы&shy;вает цели визита и формы редак&shy;тирова&shy;ния спра&shy;вочника.</td><td align="left" valign="top" width="50%"><a href="modules/admin/adminController.php"><code>adminController.php</code></a> → <code>purposes</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/admin/companies</code></td><td align="left" valign="top" width="25%">Показы&shy;вает компании и формы управ&shy;ления для админи&shy;страто&shy;ра плат&shy;формы.</td><td align="left" valign="top" width="50%"><a href="modules/admin/adminController.php"><code>adminController.php</code></a> → <code>companies</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>🔧 Все POST-маршруты · 27 обработчиков</strong></summary>

<table width="100%">
<thead><tr>
<th width="250" align="left">Адрес</th>
<th width="250" align="left">Результат</th>
<th width="500" align="left">Контроллер</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="25%"><code>/login</code></td><td align="left" valign="top" width="25%">Прове&shy;ряет email и пароль, лимиты входа и создаёт сессию.</td><td align="left" valign="top" width="50%"><a href="modules/auth/authController.php"><code>authController.php</code></a> → <code>login</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/logout</code></td><td align="left" valign="top" width="25%">Завер&shy;шает текущую сессию.</td><td align="left" valign="top" width="50%"><a href="modules/auth/authController.php"><code>authController.php</code></a> → <code>logout</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/requests/create</code></td><td align="left" valign="top" width="25%">Сохра&shy;няет новую заявку как черновик либо отправ&shy;ляет на согла&shy;сование.</td><td align="left" valign="top" width="50%"><a href="modules/requests/requestsController.php"><code>requestsController.php</code></a> → <code>create</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/requests/edit</code></td><td align="left" valign="top" width="25%">Сохра&shy;няет раз&shy;решён&shy;ные измене&shy;ния и повтор&shy;ную подачу после дора&shy;ботки.</td><td align="left" valign="top" width="50%"><a href="modules/requests/requestsController.php"><code>requestsController.php</code></a> → <code>edit</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/requests/submit</code></td><td align="left" valign="top" width="25%">Отправ&shy;ляет черновик на согла&shy;сование.</td><td align="left" valign="top" width="50%"><a href="modules/requests/requestsController.php"><code>requestsController.php</code></a> → <code>submit</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/requests/cancel</code></td><td align="left" valign="top" width="25%">Отменяет доступ&shy;ную заявку по правилам её состоя&shy;ния.</td><td align="left" valign="top" width="50%"><a href="modules/requests/requestsController.php"><code>requestsController.php</code></a> → <code>cancel</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/requests/recall</code></td><td align="left" valign="top" width="25%">Возвра&shy;щает ожидаю&shy;щую согла&shy;сования заявку в черновик.</td><td align="left" valign="top" width="50%"><a href="modules/requests/requestsController.php"><code>requestsController.php</code></a> → <code>recall</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/requests/delete</code></td><td align="left" valign="top" width="25%">Удаляет заявку при отдель&shy;ном разре&shy;шении и допу&shy;стимом состоя&shy;нии.</td><td align="left" valign="top" width="50%"><a href="modules/requests/requestsController.php"><code>requestsController.php</code></a> → <code>delete</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/approvals/approve</code></td><td align="left" valign="top" width="25%">Согла&shy;совыва&shy;ет заявку и выпус&shy;кает пропуск в тран&shy;закции.</td><td align="left" valign="top" width="50%"><a href="modules/approvals/approvalsController.php"><code>approvalsController.php</code></a> → <code>approve</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/approvals/reject</code></td><td align="left" valign="top" width="25%">Откло&shy;няет заявку с причиной.</td><td align="left" valign="top" width="50%"><a href="modules/approvals/approvalsController.php"><code>approvalsController.php</code></a> → <code>reject</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/approvals/revise</code></td><td align="left" valign="top" width="25%">Возвра&shy;щает заявку на дора&shy;ботку с замеча&shy;нием.</td><td align="left" valign="top" width="50%"><a href="modules/approvals/approvalsController.php"><code>approvalsController.php</code></a> → <code>revise</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/passes/revoke</code></td><td align="left" valign="top" width="25%">Аннули&shy;рует пропуск с указа&shy;нием причины.</td><td align="left" valign="top" width="50%"><a href="modules/passes/passesController.php"><code>passesController.php</code></a> → <code>revoke</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/kpp/event</code></td><td align="left" valign="top" width="25%">Записы&shy;вает индиви&shy;дуаль&shy;ный проход или проезд с провер&shy;кой КПП и текущего состоя&shy;ния.</td><td align="left" valign="top" width="50%"><a href="modules/kpp/kppController.php"><code>kppController.php</code></a> → <code>event</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/kpp/group-event</code></td><td align="left" valign="top" width="25%">Записы&shy;вает вход или выход группы по пропуску без повтор&shy;ного учёта события.</td><td align="left" valign="top" width="50%"><a href="modules/kpp/kppController.php"><code>kppController.php</code></a> → <code>group_event</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/admin/users/save</code></td><td align="left" valign="top" width="25%">Создаёт или изменяет пользо&shy;вателя, роль и назна&shy;чения на площадки и КПП.</td><td align="left" valign="top" width="50%"><a href="modules/admin/adminController.php"><code>adminController.php</code></a> → <code>user_save</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/admin/users/toggle</code></td><td align="left" valign="top" width="25%">Включает или блоки&shy;рует пользо&shy;вателя с провер&shy;кой админи&shy;стра&shy;тивных ограни&shy;чений.</td><td align="left" valign="top" width="50%"><a href="modules/admin/adminController.php"><code>adminController.php</code></a> → <code>user_toggle</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/admin/branches/save</code></td><td align="left" valign="top" width="25%">Сохра&shy;няет площадку текущей компании.</td><td align="left" valign="top" width="50%"><a href="modules/admin/adminController.php"><code>adminController.php</code></a> → <code>branch_save</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/admin/checkpoints/save</code></td><td align="left" valign="top" width="25%">Сохра&shy;няет КПП с провер&shy;кой компании и площадки.</td><td align="left" valign="top" width="50%"><a href="modules/admin/adminController.php"><code>adminController.php</code></a> → <code>checkpoint_save</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/admin/buildings/save</code></td><td align="left" valign="top" width="25%">Сохра&shy;няет здание в раз&shy;решён&shy;ной площадке.</td><td align="left" valign="top" width="50%"><a href="modules/admin/adminController.php"><code>adminController.php</code></a> → <code>building_save</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/admin/rooms/save</code></td><td align="left" valign="top" width="25%">Сохра&shy;няет помеще&shy;ние в раз&shy;решён&shy;ном здании.</td><td align="left" valign="top" width="50%"><a href="modules/admin/adminController.php"><code>adminController.php</code></a> → <code>room_save</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/admin/purposes/save</code></td><td align="left" valign="top" width="25%">Сохра&shy;няет цель визита.</td><td align="left" valign="top" width="50%"><a href="modules/admin/adminController.php"><code>adminController.php</code></a> → <code>purpose_save</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/admin/companies/save</code></td><td align="left" valign="top" width="25%">Создаёт или изменяет компанию; при создании форми&shy;рует её роли и админи&shy;страто&shy;ра.</td><td align="left" valign="top" width="50%"><a href="modules/admin/adminController.php"><code>adminController.php</code></a> → <code>company_save</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/notifications/read</code></td><td align="left" valign="top" width="25%">Отмечает прочи&shy;танными уведом&shy;ления текущего пользо&shy;вателя.</td><td align="left" valign="top" width="50%"><a href="modules/notifications/notificationsController.php"><code>notificationsController.php</code></a> → <code>mark_read</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/files/upload</code></td><td align="left" valign="top" width="25%">Прове&shy;ряет содер&shy;жимое PDF/JPEG/PNG, лимиты и сохра&shy;няет вложение в закрытой папке.</td><td align="left" valign="top" width="50%"><a href="modules/files/filesController.php"><code>filesController.php</code></a> → <code>upload</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/files/delete</code></td><td align="left" valign="top" width="25%">Удаляет раз&shy;решён&shy;ное вложение с согла&shy;сован&shy;ным измене&shy;нием мета&shy;данных и файла.</td><td align="left" valign="top" width="50%"><a href="modules/files/filesController.php"><code>filesController.php</code></a> → <code>delete</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/errors/client</code></td><td align="left" valign="top" width="25%">Прини&shy;мает ограни&shy;ченные CSRF-защищённые сообще&shy;ния клиент&shy;ских ошибок.</td><td align="left" valign="top" width="50%"><a href="modules/errors/errorsController.php"><code>errorsController.php</code></a> → <code>client</code></td></tr>
<tr><td align="left" valign="top" width="25%"><code>/journals/errors/clear</code></td><td align="left" valign="top" width="25%">Очищает журнал ошибок только админи&shy;страто&shy;ру плат&shy;формы в рабочем режиме.</td><td align="left" valign="top" width="50%"><a href="modules/errors/errorsController.php"><code>errorsController.php</code></a> → <code>clear</code></td></tr>
</tbody>
</table>

</details>

<details>
<summary><strong>🔧 Конфигурация и рабочие данные · 6 групп</strong></summary>

<table width="100%">
<thead><tr>
<th width="330" align="left">Группа</th>
<th width="670" align="left">Размещение и назначение</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="33%">Пример внешних настроек</td><td align="left" valign="top" width="67%"><a href=".env.example">.env.example</a> — шаблон без рабочих секретов.</td></tr>
<tr><td align="left" valign="top" width="33%">Настройки уста&shy;новлен&shy;ной системы</td><td align="left" valign="top" width="67%">Внешний .env или защищённый environment.php, создан&shy;ный мастером; в Git не публи&shy;куется.</td></tr>
<tr><td align="left" valign="top" width="33%">Вложения</td><td align="left" valign="top" width="67%">Закрытая папка attachments в приват&shy;ном храни&shy;лище, мета&shy;данные в MySQL.</td></tr>
<tr><td align="left" valign="top" width="33%">Сессии и времен&shy;ные данные</td><td align="left" valign="top" width="67%">Приват&shy;ные каталоги системы; не часть репози&shy;тория.</td></tr>
<tr><td align="left" valign="top" width="33%">Логи и аудит</td><td align="left" valign="top" width="67%">Аудит в БД, закрытые диагно&shy;стиче&shy;ские логи в храни&shy;лище; публич&shy;ное демо не откры&shy;вает теле&shy;метрию.</td></tr>
<tr><td align="left" valign="top" width="33%">Резерв&shy;ные копии</td><td align="left" valign="top" width="67%">Оператор сохра&shy;няет БД, настройки и вложения по соб&shy;ствен&shy;ной политике и прове&shy;ряет восста&shy;новле&shy;ние.</td></tr>
</tbody>
</table>

</details>

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="stack"></a>
<a id="technologies"></a>
<a id="-технологии-разработки"></a>

## 🧰 Технологии

PHP обрабатывает заявки и решения сотрудников КПП. Bootstrap оформляет формы, а MySQL хранит записи при выборе серверного хранилища.

<p align="center"><picture>
  <source media="(max-width:600px)" srcset="docs/assets/technologies-mobile.svg">
  <img src="docs/assets/technologies.svg" width="1028" alt="Технологии проекта">
</picture></p>

<details>
<summary>Технология / Применение</summary>

<table width="100%">
<thead><tr><th width="330" align="left">Технология</th><th width="670" align="left">Применение</th></tr></thead>
<tbody>
<tr><td align="left" valign="top" width="33%">PHP</td><td align="left" valign="top" width="67%">Обраба&shy;тывает HTTP-запросы и форми&shy;рует страницы прило&shy;жения.</td></tr>
<tr><td align="left" valign="top" width="33%">JavaScript</td><td align="left" valign="top" width="67%">Управ&shy;ляет интер&shy;актив&shy;ными элемен&shy;тами в браузере.</td></tr>
<tr><td align="left" valign="top" width="33%">Python</td><td align="left" valign="top" width="67%">Запус&shy;кает сценарии проверки и обра&shy;ботки данных проекта.</td></tr>
<tr><td align="left" valign="top" width="33%">HTML5</td><td align="left" valign="top" width="67%">Задаёт струк&shy;туру страниц и полей форм.</td></tr>
<tr><td align="left" valign="top" width="33%">CSS3</td><td align="left" valign="top" width="67%">Оформ&shy;ляет страницы и адапти&shy;рует интер&shy;фейс к ширине экрана.</td></tr>
<tr><td align="left" valign="top" width="33%">Bootstrap</td><td align="left" valign="top" width="67%">Предо&shy;ставля&shy;ет стили элемен&shy;тов интер&shy;фейса и брау&shy;зерные компо&shy;ненты.</td></tr>
<tr><td align="left" valign="top" width="33%">MySQL</td><td align="left" valign="top" width="67%">Хранит связан&shy;ные записи и выпол&shy;няет SQL-запросы прило&shy;жения.</td></tr>
<tr><td align="left" valign="top" width="33%">Linux</td><td align="left" valign="top" width="67%">Предо&shy;ставля&shy;ет среду выпол&shy;нения PHP и сервер&shy;ных задач.</td></tr>
<tr><td align="left" valign="top" width="33%">Nginx</td><td align="left" valign="top" width="67%">Прини&shy;мает HTTP-запросы и обслу&shy;живает стати&shy;ческие ресурсы.</td></tr>
<tr><td align="left" valign="top" width="33%">Apache</td><td align="left" valign="top" width="67%">Приме&shy;няет правила веб-сервера при разме&shy;щении прило&shy;жения в Apache.</td></tr>
<tr><td align="left" valign="top" width="33%">Git</td><td align="left" valign="top" width="67%">Хранит исходный код и историю измене&shy;ний.</td></tr>
<tr><td align="left" valign="top" width="33%">GitHub</td><td align="left" valign="top" width="67%">Публи&shy;кует исход&shy;ники и руко&shy;водства проекта.</td></tr>
<tr><td align="left" valign="top" width="33%">GitHub Actions</td><td align="left" valign="top" width="67%">Запус&shy;кает проверки исход&shy;ников и доку&shy;мента&shy;ции.</td></tr>
<tr><td align="left" valign="top" width="33%">Node.js</td><td align="left" valign="top" width="67%">Выпол&shy;няет инстру&shy;менты разра&shy;ботки и проверки брау&shy;зерного интер&shy;фейса.</td></tr>
</tbody>
</table>

[Версии и зависимости](docs/TECHNOLOGIES.md).

</details>

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="data"></a>
<a id="database"></a>
<a id="-er-диаграмма-проекта"></a>

## 💾 Данные и хранение

Компания, сотрудники, заявки на визит и решения КПП связаны идентификаторами. Схема ниже показывает эти связи.

<p align="center"><a href="docs/assets/readme-er.svg"><img src="docs/assets/readme-er.svg" width="1000" alt="Основные связи Пропуск.CRM: 12 из 27 таблиц, полная схема в каталоге БД"></a></p>

Обзор показывает ключевые деловые связи. Полная чистая схема содержит **27 таблиц, 224 столбца и 54 внешних ключа**. Физические связи и полиморфные ссылки уведомлений не объединяются в несуществующие ключи SQL.

<details>
<summary><strong>💾 Все 27 таблиц базы данных</strong></summary>

<table width="100%">
<thead><tr>
<th width="250" align="left">Таблица</th>
<th width="250" align="left">Столбцов</th>
<th width="500" align="left">Назначение</th>
</tr></thead>
<tbody>
<tr><td align="left" valign="top" width="25%"><code>companies</code></td><td align="right" valign="top" width="25%">11</td><td align="left" valign="top" width="50%">Компании, рекви&shy;зиты, актив&shy;ность и настройки органи&shy;заций.</td></tr>
<tr><td align="left" valign="top" width="25%"><code>permissions</code></td><td align="right" valign="top" width="25%">4</td><td align="left" valign="top" width="50%">Спра&shy;вочник разре&shy;шений на действия и разделы CRM.</td></tr>
<tr><td align="left" valign="top" width="25%"><code>auth_login_throttle</code></td><td align="right" valign="top" width="25%">5</td><td align="left" valign="top" width="50%">Сервер&shy;ные лимиты попыток входа в рабочей уста&shy;новке.</td></tr>
<tr><td align="left" valign="top" width="25%"><code>branches</code></td><td align="right" valign="top" width="25%">7</td><td align="left" valign="top" width="50%">Площадки и филиалы компании с контак&shy;тами и призна&shy;ком актив&shy;ности.</td></tr>
<tr><td align="left" valign="top" width="25%"><code>roles</code></td><td align="right" valign="top" width="25%">5</td><td align="left" valign="top" width="50%">Систем&shy;ные шаблоны и роли, принад&shy;лежащие отдель&shy;ным компа&shy;ниям.</td></tr>
<tr><td align="left" valign="top" width="25%"><code>system_settings</code></td><td align="right" valign="top" width="25%">4</td><td align="left" valign="top" width="50%">Пара&shy;метры плат&shy;формы и компаний, состоя&shy;ние уста&shy;новки и маркеры учебного набора.</td></tr>
<tr><td align="left" valign="top" width="25%"><code>visit_purposes</code></td><td align="right" valign="top" width="25%">4</td><td align="left" valign="top" width="50%">Спра&shy;вочник целей визита.</td></tr>
<tr><td align="left" valign="top" width="25%"><code>buildings</code></td><td align="right" valign="top" width="25%">5</td><td align="left" valign="top" width="50%">Здания, относя&shy;щиеся к компании и площадке.</td></tr>
<tr><td align="left" valign="top" width="25%"><code>checkpoints</code></td><td align="right" valign="top" width="25%">7</td><td align="left" valign="top" width="50%">Пеше&shy;ходные, автомо&shy;бильные и комби&shy;ниро&shy;ванные кон&shy;трольно-про&shy;пускные пункты.</td></tr>
<tr><td align="left" valign="top" width="25%"><code>role_permissions</code></td><td align="right" valign="top" width="25%">2</td><td align="left" valign="top" width="50%">Связь ролей с разре&shy;шениями.</td></tr>
<tr><td align="left" valign="top" width="25%"><code>users</code></td><td align="right" valign="top" width="25%">15</td><td align="left" valign="top" width="50%">Пользо&shy;ватели, защищённые хеши паролей, роль, компания и данные сотруд&shy;ника.</td></tr>
<tr><td align="left" valign="top" width="25%"><code>audit_log</code></td><td align="right" valign="top" width="25%">12</td><td align="left" valign="top" width="50%">Аудит действий с пользо&shy;вателем, компа&shy;нией и связан&shy;ным объектом.</td></tr>
<tr><td align="left" valign="top" width="25%"><code>notifications</code></td><td align="right" valign="top" width="25%">10</td><td align="left" valign="top" width="50%">Вну&shy;тренние уведом&shy;ления пользо&shy;вателей о заявках и пропус&shy;ках.</td></tr>
<tr><td align="left" valign="top" width="25%"><code>rooms</code></td><td align="right" valign="top" width="25%">5</td><td align="left" valign="top" width="50%">Помеще&shy;ния внутри зданий.</td></tr>
<tr><td align="left" valign="top" width="25%"><code>user_branch_access</code></td><td align="right" valign="top" width="25%">2</td><td align="left" valign="top" width="50%">Назна&shy;чения пользо&shy;вателей на доступ&shy;ные площадки.</td></tr>
<tr><td align="left" valign="top" width="25%"><code>user_checkpoint_access</code></td><td align="right" valign="top" width="25%">2</td><td align="left" valign="top" width="50%">Назна&shy;чения сотруд&shy;ников охраны на доступ&shy;ные КПП.</td></tr>
<tr><td align="left" valign="top" width="25%"><code>pass_requests</code></td><td align="right" valign="top" width="25%">30</td><td align="left" valign="top" width="50%">Заявки на визит, прини&shy;мающий сотруд&shy;ник, места назна&shy;чения, сроки и решения.</td></tr>
<tr><td align="left" valign="top" width="25%"><code>pass_request_comments</code></td><td align="right" valign="top" width="25%">5</td><td align="left" valign="top" width="50%">Коммен&shy;тарии к заявкам.</td></tr>
<tr><td align="left" valign="top" width="25%"><code>pass_request_files</code></td><td align="right" valign="top" width="25%">9</td><td align="left" valign="top" width="50%">Мета&shy;данные защищённых вложений заявки и имена файлов в приват&shy;ном храни&shy;лище.</td></tr>
<tr><td align="left" valign="top" width="25%"><code>pass_request_history</code></td><td align="right" valign="top" width="25%">8</td><td align="left" valign="top" width="50%">История перехо&shy;дов заявки между стату&shy;сами и коммен&shy;тарии решений.</td></tr>
<tr><td align="left" valign="top" width="25%"><code>pass_request_visitors</code></td><td align="right" valign="top" width="25%">22</td><td align="left" valign="top" width="50%">Участ&shy;ники заявки, их органи&shy;зации, контакты и доку&shy;менты.</td></tr>
<tr><td align="left" valign="top" width="25%"><code>passes</code></td><td align="right" valign="top" width="25%">18</td><td align="left" valign="top" width="50%">Выпу&shy;щенные пропуска, условия допуска, срок и состоя&shy;ние.</td></tr>
<tr><td align="left" valign="top" width="25%"><code>pass_request_vehicles</code></td><td align="right" valign="top" width="25%">12</td><td align="left" valign="top" width="50%">Автомо&shy;били заявки, водитель, прицеп, груз и приме&shy;чания.</td></tr>
<tr><td align="left" valign="top" width="25%"><code>pass_visitors</code></td><td align="right" valign="top" width="25%">2</td><td align="left" valign="top" width="50%">Состав посети&shy;телей, вклю&shy;чённых в выпу&shy;щенный пропуск.</td></tr>
<tr><td align="left" valign="top" width="25%"><code>pass_expiry_reminders</code></td><td align="right" valign="top" width="25%">4</td><td align="left" valign="top" width="50%">Учёт уже создан&shy;ных напоми&shy;наний об оконча&shy;нии пропус&shy;ков.</td></tr>
<tr><td align="left" valign="top" width="25%"><code>pass_events</code></td><td align="right" valign="top" width="25%">12</td><td align="left" valign="top" width="50%">Входы, выходы, въезды и выезды с указа&shy;нием КПП и сотруд&shy;ника охраны.</td></tr>
<tr><td align="left" valign="top" width="25%"><code>pass_vehicles</code></td><td align="right" valign="top" width="25%">2</td><td align="left" valign="top" width="50%">Состав транс&shy;порта, вклю&shy;чённого в выпу&shy;щенный пропуск.</td></tr>
</tbody>
</table>

</details>

[Все столбцы и внешние ключи](docs/DATABASE.md) · [Исходная чистая схема](database/schema.sql). Чистая установка добавляет справочник из 21 разрешения и 6 системных шаблонов ролей, но данные работающих компаний в схему не включены.

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="history"></a>
<a id="-история-изменений"></a>

## 🕘 История изменений

Основные изменения возможностей Пропуск.CRM.

<details>
<summary><strong>📦 1.4.2 — 29.10.2026</strong></summary>

- Упрощённая установка через браузер: загрузите архив на хостинг, откройте сайт и следуйте мастеру.
- Автоматическая настройка хранилища файлов и удаление установщика после завершения.

</details>

<details>
<summary><strong>📦 1.4.1 — 29.10.2026</strong></summary>

- Расширенное учебное наполнение: две компании, все роли, заявки, пропуска, посетители, транспорт и документы.

</details>

<details>
<summary><strong>📦 1.4.0 — 26.10.2026</strong></summary>

- Руководство по CRM с описанием ролей и основных рабочих сценариев.
- Нумерация записей, постраничный просмотр и фильтры в реестрах и журналах.

</details>

<details>
<summary><strong>📦 1.3.0 — 26.10.2026</strong></summary>

- Мастер установки на хостинг с проверкой требований и созданием администратора.
- Выбор чистой системы или учебного наполнения при установке.

</details>

<details>
<summary><strong>📦 1.2.0 — 25.10.2026</strong></summary>

- Работа нескольких независимых компаний в одной системе.
- Роли сотрудников и разграничение доступа по компаниям.
- Публичная демонстрация всех ролей в режиме просмотра.

</details>

<details>
<summary><strong>📦 1.1.0 — 25.10.2026</strong></summary>

- Улучшена работа с заявками, согласованием и проходами через КПП.
- Добавлены вложения, уведомления, автообновление КПП и фильтры журналов.

</details>

[История основных изменений](CHANGELOG.md) · [Установка и требования к хостингу](docs/INSTALL.md)

Программа поставляется по [WDSR Attribution License](LICENSE) с обязательным сохранением видимых сведений разработчика. Использование, изменение деловой логики и установка для разных компаний разрешены на условиях этой лицензии. [Сведения об атрибуции](docs/ATTRIBUTION.md), [безопасность](SECURITY.md) и [индекс документации](docs/INDEX.md).



---

[Публичный вход и индексация](docs/PUBLIC_ENTRY.md)

<!-- wdsr-attribution:start -->

<hr>

<p align="center">
  <strong><a href="https://wdsr.ru/">Создание сайтов WDSR.RU</a></strong><br>
  © 2026 Общество с ограниченной ответственностью «Веб Девелопмент Систем Рус»<br>
  <strong>ИНН</strong> 5043091883 &nbsp;·&nbsp; <strong>КПП</strong> 504301001 &nbsp;·&nbsp; <strong>ОГРН</strong> 1255000092995
</p>

<p align="center">
  Разработчик<br>
  <strong>Пыников Дмитрий Дмитриевич</strong> &nbsp;·&nbsp; <a href="https://t.me/pynikovdd">@pynikovdd</a>
</p>

<p align="center">
  <a href="https://vk.com/pynikovdd"><img src="docs/assets/wdsr/vk.svg" width="112" height="32" alt="ВКонтакте — @pynikovdd"></a>
  <a href="https://dzen.ru/pynikovdd"><img src="docs/assets/wdsr/dzen.svg" width="112" height="32" alt="Дзен — @pynikovdd"></a>
  <a href="https://t.me/pynikovdd"><img src="docs/assets/wdsr/telegram.svg" width="112" height="32" alt="Telegram — @pynikovdd"></a>
  <a href="https://max.ru/pynikovdd"><img src="docs/assets/wdsr/max.svg" width="112" height="32" alt="MAX — @pynikovdd"></a>
  <a href="https://x.com/pynikovdd"><img src="docs/assets/wdsr/x.svg" width="112" height="32" alt="X — @pynikovdd"></a>
  <a href="https://www.youtube.com/@pynikovdd"><img src="docs/assets/wdsr/youtube.svg" width="112" height="32" alt="YouTube — @pynikovdd"></a>
  <a href="https://rutube.ru/u/pynikovdd/"><img src="docs/assets/wdsr/rutube.svg" width="112" height="32" alt="RUTUBE — @pynikovdd"></a>
</p>

<p align="center"><a href="NOTICE">Сведения о правообладателе</a></p>

<!-- wdsr-attribution:end -->

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="docs"></a>

## 📚 Документация

Выберите руководство для настройки, работы с сайтом или сопровождения исходников.

[Оглавление руководств](docs/INDEX.md) · [Руководство по работе с CRM](https://propuskcrm.wdsr.ru/help.html)

<p align="right"><a href="#sections">↑ К разделам</a></p>
