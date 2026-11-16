<p align="center"><img src="web/assets/favicon.svg" width="112" alt="Проверка контрагентов — фирменный знак щита"></p>

<h1 align="center">Проверка контрагентов</h1>

<p align="center">Сервис помогает специалистам искать реквизиты контрагентов и просматривать отчёты о проверках.</p>

<p align="center">Демонстрационная веб-платформа · Версия 1.0.0</p>

<p align="center"><a href="https://proverka.wdsr.ru/"><strong>🚀 Открыть</strong></a> · <a href="#demo"><strong>🔑 Демонстрация</strong></a> · <a href="docs/INSTALL.md"><strong>🛠️ Установка</strong></a> · <a href="docs/INDEX.md"><strong>📚 Документация</strong></a></p>

<a id="sections"></a>

### Разделы

<table align="center" width="100%">
<tr>
<td align="center" width="25%"><a href="#overview"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/01-mobile.svg"><img src="docs/assets/menu/01.svg" width="160" alt="📌 Обзор"></picture></a></td>
<td align="center" width="25%"><a href="#demo"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/demo-mobile.svg"><img src="docs/assets/menu/demo.svg" width="160" alt="🔑 Демо"></picture></a></td>
<td align="center" width="25%"><a href="#install"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/install-mobile.svg"><img src="docs/assets/menu/install.svg" width="160" alt="🛠️ Установка"></picture></a></td>
<td align="center" width="25%"><a href="#screens"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/02-mobile.svg"><img src="docs/assets/menu/02.svg" width="160" alt="💻 Экраны"></picture></a></td>
</tr>
<tr>
<td align="center" width="25%"><a href="#architecture"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/03-mobile.svg"><img src="docs/assets/menu/03.svg" width="160" alt="🧭 Архитектура"></picture></a></td>
<td align="center" width="25%"><a href="#structure"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/04-mobile.svg"><img src="docs/assets/menu/04.svg" width="160" alt="📂 Структура"></picture></a></td>
<td align="center" width="25%"><a href="#public"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/05-mobile.svg"><img src="docs/assets/menu/05.svg" width="160" alt="🌐 Публичная часть"></picture></a></td>
<td align="center" width="25%"><a href="#accounts"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/06-mobile.svg"><img src="docs/assets/menu/06.svg" width="160" alt="👥 Кабинеты"></picture></a></td>
</tr>
<tr>
<td align="center" width="25%"><a href="#admin"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/07-mobile.svg"><img src="docs/assets/menu/07.svg" width="160" alt="🔐 Управление"></picture></a></td>
<td align="center" width="25%"><a href="#components"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/08-mobile.svg"><img src="docs/assets/menu/08.svg" width="160" alt="🔧 Компоненты"></picture></a></td>
<td align="center" width="25%"><a href="#stack"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/09-mobile.svg"><img src="docs/assets/menu/09.svg" width="160" alt="🧰 Технологии"></picture></a></td>
<td align="center" width="25%"><a href="#data"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/10-mobile.svg"><img src="docs/assets/menu/10.svg" width="160" alt="💾 Данные"></picture></a></td>
</tr>
<tr>
<td align="center" width="25%"><a href="#history"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/11-mobile.svg"><img src="docs/assets/menu/11.svg" width="160" alt="🕘 История"></picture></a></td>
<td align="center" width="25%"><a href="#docs"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/12-mobile.svg"><img src="docs/assets/menu/12.svg" width="160" alt="📚 Документация"></picture></a></td>
</tr>
</table>

---

<a id="overview"></a>
<a id="-описание-приложения"></a>

## 📌 Обзор

**Проверка контрагентов** объединяет готовые сведения о компаниях, отчёты и историю обращений. Посетитель находит пример по названию, ИНН, ОГРН или сайту; клиент возвращается к своим проверкам, а администратор просматривает общий состав сервиса.

**Рабочий путь:** поиск компании → готовый отчёт → пять разделов → история клиента → обращение в поддержку.

<table width="100%"><thead><tr><th width="330" align="left">Напра&shy;вление</th><th width="670" align="left">Что делает поль&shy;зова&shy;тель</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%">Рекви&shy;зиты и поиск</td><td align="left" valign="top" width="67%">Находит сохра&shy;нённый отчёт по компа&shy;нии, ИНН, ОГРН или адресу сайта.</td></tr>
<tr><td align="left" valign="top" width="33%">Пять разде&shy;лов отчёта</td><td align="left" valign="top" width="67%">Изучает откры&shy;тые рекви&shy;зиты и исто&shy;чники, конт&shy;екст запроса, вопросы для сверки, доку&shy;менты и даль&shy;нейшие дей&shy;ствия.</td></tr>
<tr><td align="left" valign="top" width="33%">История клиента</td><td align="left" valign="top" width="67%">Откры&shy;вает свои отчёты, сле&shy;дующую стра&shy;ницу подбо&shy;рки, опе&shy;рации оплаты и историю входов.</td></tr>
<tr><td align="left" valign="top" width="33%">Обра&shy;щения</td><td align="left" valign="top" width="67%">Читает карто&shy;чку обра&shy;щения, прио&shy;ритет, статус и соо&shy;бщения уча&shy;стников.</td></tr>
<tr><td align="left" valign="top" width="33%">Соде&shy;ржание</td><td align="left" valign="top" width="67%">Адми&shy;нистра&shy;тор про&shy;сма&shy;тривает стра&shy;ницы, черно&shy;вики, инфо&shy;рма&shy;ционные блоки и шаблоны пяти разде&shy;лов.</td></tr>
<tr><td align="left" valign="top" width="33%">Реестры и наст&shy;ройки</td><td align="left" valign="top" width="67%">Адми&shy;нистра&shy;тор откры&shy;вает клие&shy;нтов, отчёты, журналы, мета&shy;данные и формы наст&shy;ройки.</td></tr>
</tbody></table>

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="demo"></a>
<a id="-демонстрация"></a>

## 🔑 Демонстрация

Выберите роль на странице входа, чтобы посмотреть доступные ей экраны и действия.

<details>
<summary><strong>👥 Роли и доступ · 3 роли</strong></summary>

<table width="100%"><thead><tr><th width="250" align="left">Роль</th><th width="250" align="left">Рабочее про&shy;стра&shy;нство</th><th width="500" align="left">Вход</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%">Посе&shy;титель</td><td align="left" valign="top" width="25%">Публи&shy;чные стра&shy;ницы, поиск и два обще&shy;досту&shy;пных отчёта.</td><td align="left" valign="top" width="50%">Без входа</td></tr>
<tr><td align="left" valign="top" width="25%">Клиент</td><td align="left" valign="top" width="25%">Собс&shy;твенные отчёты, история оплат, профиль и обра&shy;щения. Два профиля имеют разде&shy;льные данные.</td><td align="left" valign="top" width="50%">Кнопки «Кабинет клиента» и «Другой клиент»</td></tr>
<tr><td align="left" valign="top" width="25%">Адми&shy;нистра&shy;тор</td><td align="left" valign="top" width="25%">Общая панель, все отчёты, клиенты, соде&shy;ржание и наст&shy;ройки.</td><td align="left" valign="top" width="50%">Кнопка «Адми&shy;нистра&shy;тор»</td></tr>
</tbody></table>

Кабинеты этой поставки работают для просмотра. Поиск, фильтры, вкладки и окна доступны; создание, сохранение и удаление общих записей, генерация новых проверок, оплата и внешние отправки не выполняются. Пароль для выбора кабинета не нужен.

Реквизиты компаний в примерах открытые; пользователи, запросы, расчёты и переписка вымышлены.

</details>

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="install"></a>
<a id="-установка"></a>

## 🛠️ Установка

[Подготовка базы, настройка приложения и проверка запуска](docs/INSTALL.md).

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="screens"></a>
<a id="-основные-экраны"></a>

## 💻 Основные экраны

Снимки версии 1.0.0 от 08.11.2026 показывают реальные страницы приложения с демонстрационным наполнением.

[Полный каталог 79 снимков](docs/SCREENSHOTS.md) · [Карта интерфейса: 51 состояние, вкладки, формы и таблицы](docs/UI_MAP.md).

<details>
<summary><strong>💻 Главная страница</strong></summary>

Поиск, направления проверки и показатели набора.

<p align="center"><a href="screenshots/1.0.0/guest/home-1440.png"><img src="screenshots/1.0.0/guest/home-1440.png" width="900" alt="Главная страница — Посетитель"></a></p>

*Посетитель. Версия 1.0.0 · 08.11.2026 · 1440 px.*

</details>

<details>
<summary><strong>💻 Выбор кабинета</strong></summary>

Клиент, другой клиент и администратор.

<p align="center"><a href="screenshots/1.0.0/guest/login-1440.png"><img src="screenshots/1.0.0/guest/login-1440.png" width="900" alt="Выбор кабинета — Посетитель"></a></p>

*Посетитель. Версия 1.0.0 · 08.11.2026 · 1440 px.*

</details>

<details>
<summary><strong>💻 Кабинет клиента</strong></summary>

Подборка отчётов и переходы к личной истории.

<p align="center"><a href="screenshots/1.0.0/client/dashboard-1440.png"><img src="screenshots/1.0.0/client/dashboard-1440.png" width="900" alt="Кабинет клиента — Клиент"></a></p>

*Клиент. Версия 1.0.0 · 08.11.2026 · 1440 px.*

</details>

<details>
<summary><strong>💻 Панель администратора</strong></summary>

Показатели, графики, задачи и административное меню.

<p align="center"><a href="screenshots/1.0.0/admin/dashboard-1440.png"><img src="screenshots/1.0.0/admin/dashboard-1440.png" width="900" alt="Панель администратора — Администратор"></a></p>

*Администратор. Версия 1.0.0 · 08.11.2026 · 1440 px.*

</details>

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="architecture"></a>
<a id="-архитектура-комплекса"></a>

## 🧭 Архитектура

Публичный поиск, клиентские отчёты и рабочие страницы администратора используют серверное приложение и учебную базу компаний.

<p align="center"><a href="docs/assets/readme-platform-architecture.svg"><img src="docs/assets/readme-platform-architecture.svg" width="1000" alt="Роли, интерфейсы, модули и данные Проверки контрагентов"></a></p>

<details>
<summary><strong>🧩 Компоненты платформы · 6 компонентов</strong></summary>

<table width="100%"><thead><tr><th width="330" align="left">Компонент</th><th width="670" align="left">Назначение</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%">Посе&shy;титель</td><td align="left" valign="top" width="67%">Публи&shy;чные стра&shy;ницы и спе&shy;циально опу&shy;бли&shy;кова&shy;нные примеры.</td></tr>
<tr><td align="left" valign="top" width="33%">Кабинет клиента</td><td align="left" valign="top" width="67%">Отчёты, профиль, история оплат и обра&shy;щения своего поль&shy;зова&shy;теля.</td></tr>
<tr><td align="left" valign="top" width="33%">Адми&shy;нистра&shy;тивная панель</td><td align="left" valign="top" width="67%">Общие реестры, соде&shy;ржание, наст&shy;ройки и журналы.</td></tr>
<tr><td align="left" valign="top" width="33%">Защита доступа</td><td align="left" valign="top" width="67%">Сессия, роль, вла&shy;делец отчёта, защи&shy;тный код и исто&shy;чник формы.</td></tr>
<tr><td align="left" valign="top" width="33%">Серве&shy;рные пре&shy;дста&shy;вления</td><td align="left" valign="top" width="67%">PHP форми&shy;рует HTML и огра&shy;ниче&shy;нные JSON-ответы; браузер отве&shy;чает за вкладки, таблицы и графики.</td></tr>
<tr><td align="left" valign="top" width="33%">Хра&shy;нилище</td><td align="left" valign="top" width="67%">MySQL соде&shy;ржит 17 таблиц; внешний файл хранит подклю&shy;чение, отде&shy;льный каталог — сессии.</td></tr>
</tbody></table>

</details>

<p align="center"><a href="docs/assets/readme-server-architecture.svg"><img src="docs/assets/readme-server-architecture.svg" width="1000" alt="Nginx, PHP-FPM, приложение, MySQL и внешняя приватная конфигурация"></a></p>

<details>
<summary><strong>🔧 Серверные потоки · 7 потоков</strong></summary>

<table width="100%"><thead><tr><th width="330" align="left">Поток</th><th width="670" align="left">Резу&shy;льтат</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%">Браузер → Nginx</td><td align="left" valign="top" width="67%">HTTPS, статика и русские стра&shy;ницы ошибок.</td></tr>
<tr><td align="left" valign="top" width="33%">Nginx → PHP-FPM</td><td align="left" valign="top" width="67%">Разре&shy;шённый PHP-обра&shy;ботчик полу&shy;чает запрос; слу&shy;жебные пути закрыты.</td></tr>
<tr><td align="left" valign="top" width="33%">Конфи&shy;гурация → при&shy;ложение</td><td align="left" valign="top" width="67%">Внешний файл задаёт подклю&shy;чение, базовый URL и каталог сессий.</td></tr>
<tr><td align="left" valign="top" width="33%">Запрос → сессия и доступ</td><td align="left" valign="top" width="67%">Про&shy;веря&shy;ются роль и при&shy;надле&shy;жность данных; вход и выход защи&shy;щены кодом формы.</td></tr>
<tr><td align="left" valign="top" width="33%">PHP → MySQL</td><td align="left" valign="top" width="67%">Пара&shy;метри&shy;зова&shy;нные запросы читают демо&shy;нстра&shy;ционные све&shy;дения.</td></tr>
<tr><td align="left" valign="top" width="33%">PHP → браузер</td><td align="left" valign="top" width="67%">HTML инте&shy;рфейса или JSON состо&shy;яния отчёта.</td></tr>
<tr><td align="left" valign="top" width="33%">Опе&shy;ратор → пустая база</td><td align="left" valign="top" width="67%">Отде&shy;льный CLI-импорт создаёт исхо&shy;дный демо&shy;нстра&shy;ционный набор.</td></tr>
</tbody></table>

</details>

Примеры развёртывания находятся в [deploy](deploy), порядок установки — в [docs/INSTALL.md](docs/INSTALL.md).

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="structure"></a>
<a id="-структура-проекта"></a>

## 📂 Структура проекта

Главные точки входа и каталоги показывают, где искать код приложения, конфигурацию и документацию.

<!-- repository-counts:start -->
Состав выпуска **1.0.0**: **396 файлов** и **34 каталога** без корня. Полный список соответствует файлам поставки в ветке <code>main</code>.
<!-- repository-counts:end -->

<p align="center"><a href="docs/assets/readme-structure.svg"><img src="docs/assets/readme-structure.svg" width="1000" alt="Структура полного состава выпуска 1.0.0"></a></p>

[Все файлы и их назначение](docs/FILE_CATALOG.md) · [Каждый каталог: прямые и рекурсивные количества](docs/DIRECTORY_CATALOG.md) · [Машинный реестр](docs/REPOSITORY_INVENTORY.json).

Корень учитывается отдельной строкой, а не дополнительным каталогом. Сессии, конфиги с подключением, пользовательские вложения и рабочие резервные копии в состав не входят.

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="public"></a>
<a id="-публичная-часть"></a>

## 🌐 Публичная часть

На публичных страницах можно найти компанию и открыть пример отчёта по контрагенту.

<details>
<summary><strong>🌐 Публичные страницы и ресурсы · 11 записей</strong></summary>

<table width="100%"><thead><tr><th width="250" align="left">Модуль</th><th width="250" align="left">Назна&shy;чение</th><th width="500" align="left">Исхо&shy;дник</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%">Главная</td><td align="left" valign="top" width="25%">Поиск, примеры, напра&shy;вления про&shy;верки, пока&shy;затели и порядок работы.</td><td align="left" valign="top" width="50%"><a href="web/index.php" title="index.php">index</a></td></tr>
<tr><td align="left" valign="top" width="25%">Поиск отчётов</td><td align="left" valign="top" width="25%">Компа&shy;ния, ИНН, ОГРН или сайт; карто&shy;чки резу&shy;льтатов и пустая выдача.</td><td align="left" valign="top" width="50%"><a href="web/search.php" title="search.php">search</a></td></tr>
<tr><td align="left" valign="top" width="25%">Два публи&shy;чных отчёта</td><td align="left" valign="top" width="25%">Откры&shy;тые примеры Сбе&shy;рбанка и Яндекса с пятью разде&shy;лами.</td><td align="left" valign="top" width="50%"><a href="web/report.php" title="report.php">report</a></td></tr>
<tr><td align="left" valign="top" width="25%">Возмо&shy;жности</td><td align="left" valign="top" width="25%">Карто&shy;чки возмо&shy;жностей и пере&shy;ходы к при&shy;мерам и каби&shy;нету.</td><td align="left" valign="top" width="50%"><a href="web/services.php" title="services.php">services</a></td></tr>
<tr><td align="left" valign="top" width="25%">Как это рабо&shy;тает</td><td align="left" valign="top" width="25%">Три шага: поиск, отчёт и история.</td><td align="left" valign="top" width="50%"><a href="web/how-it-works.php" title="how-it-works.php">how-i…ks</a></td></tr>
<tr><td align="left" valign="top" width="25%">Вопросы и ответы</td><td align="left" valign="top" width="25%">Семь раскры&shy;ваю&shy;щихся ответов.</td><td align="left" valign="top" width="50%"><a href="web/faq.php"><code>faq.php</code></a></td></tr>
<tr><td align="left" valign="top" width="25%">Публи&shy;куемые мате&shy;риалы</td><td align="left" valign="top" width="25%">О проекте, демо&shy;нстра&shy;ционные данные и подде&shy;ржка; черно&shy;вик закрыт.</td><td align="left" valign="top" width="50%"><a href="web/page.php" title="page.php">page</a></td></tr>
<tr><td align="left" valign="top" width="25%">Вход</td><td align="left" valign="top" width="25%">Выбор двух клие&shy;нтских про&shy;филей и адми&shy;нистра&shy;тора.</td><td align="left" valign="top" width="50%"><a href="web/login.php" title="login.php">login</a></td></tr>
<tr><td align="left" valign="top" width="25%">Обслу&shy;живание</td><td align="left" valign="top" width="25%">Отде&shy;льный экран с пара&shy;метрами из базы.</td><td align="left" valign="top" width="50%"><a href="web/maintenance.php" title="maintenance.php">maint…ce</a></td></tr>
<tr><td align="left" valign="top" width="25%">Инде&shy;ксация</td><td align="left" valign="top" width="25%">Правила для публи&shy;чных страниц и закры&shy;тых разде&shy;лов.</td><td align="left" valign="top" width="50%"><a href="web/robots.txt" title="robots.txt">robots</a></td></tr>
<tr><td align="left" valign="top" width="25%">Карта сайта</td><td align="left" valign="top" width="25%">Список осно&shy;вных инде&shy;кси&shy;руемых адресов.</td><td align="left" valign="top" width="50%"><a href="web/sitemap.xml" title="sitemap.xml">sitemap</a></td></tr>
</tbody></table>

</details>

<details>
<summary><strong>🗂️ Сохранённые адреса завершённых потоков · 12 обработчиков</strong></summary>

<table width="100%"><thead><tr><th width="330" align="left">Файл</th><th width="670" align="left">Текущее пове&shy;дение</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><a href="web/register.php" title="register.php">register</a></td><td align="left" valign="top" width="67%">Ответ 403; при&shy;кладная опе&shy;рация не запу&shy;скается.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="web/search-init.php" title="search-init.php">searc…it</a></td><td align="left" valign="top" width="67%">Ответ 403; при&shy;кладная опе&shy;рация не запу&shy;скается.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="web/process.php" title="process.php">process</a></td><td align="left" valign="top" width="67%">Ответ 403; при&shy;кладная опе&shy;рация не запу&shy;скается.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="web/process-payment.php" title="process-payment.php">proce…nt</a></td><td align="left" valign="top" width="67%">Ответ 403; при&shy;кладная опе&shy;рация не запу&shy;скается.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="web/payment-process.php" title="payment-process.php">payme…ss</a></td><td align="left" valign="top" width="67%">Ответ 403; при&shy;кладная опе&shy;рация не запу&shy;скается.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="web/payment-result.php" title="payment-result.php">payme…lt</a></td><td align="left" valign="top" width="67%">Ответ 403; при&shy;кладная опе&shy;рация не запу&shy;скается.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="web/payment-choice.php" title="payment-choice.php">payme…ce</a></td><td align="left" valign="top" width="67%">Ответ 403; при&shy;кладная опе&shy;рация не запу&shy;скается.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="web/payment-guest.php" title="payment-guest.php">payme…st</a></td><td align="left" valign="top" width="67%">Ответ 403; при&shy;кладная опе&shy;рация не запу&shy;скается.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="web/payment-success.php" title="payment-success.php">payme…ss</a></td><td align="left" valign="top" width="67%">Ответ 403; при&shy;кладная опе&shy;рация не запу&shy;скается.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="web/payment-fail.php" title="payment-fail.php">payme…il</a></td><td align="left" valign="top" width="67%">Ответ 403; при&shy;кладная опе&shy;рация не запу&shy;скается.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="web/maintenance-preview.php" title="maintenance-preview.php">maint…ew</a></td><td align="left" valign="top" width="67%">Ответ 403; при&shy;кладная опе&shy;рация не запу&shy;скается.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="web/api/process-prompts.php" title="api/process-prompts.php">proce…ts</a></td><td align="left" valign="top" width="67%">Ответ 403; при&shy;кладная опе&shy;рация не запу&shy;скается.</td></tr>
</tbody></table>

</details>

[Полный каталог HTTP-обработчиков и прав](docs/ROUTES.md).

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="accounts"></a>
<a id="workspaces"></a>
<a id="-кабинеты-пользователей"></a>

## 👥 Кабинеты пользователей

Разделы клиента открываются через общий кабинет. Вкладки `reports`, `payments`, `profile`, `logs` используют одну проверенную сессию.

<details>
<summary><strong>👥 Рабочие инструменты клиента · 7 модулей</strong></summary>

<table width="100%"><thead><tr><th width="250" align="left">Модуль</th><th width="250" align="left">Что досту&shy;пно</th><th width="500" align="left">Исхо&shy;дник</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%">Отчёты</td><td align="left" valign="top" width="25%">Собс&shy;твенные карто&shy;чки, статусы, коли&shy;чество и постра&shy;ничный про&shy;смотр.</td><td align="left" valign="top" width="50%"><a href="web/user-dashboard.php" title="user-dashboard.php">user-…rd</a></td></tr>
<tr><td align="left" valign="top" width="25%">История оплат</td><td align="left" valign="top" width="25%">Суммы, даты, статусы и свя&shy;занные про&shy;верки.</td><td align="left" valign="top" width="50%"><a href="web/user-dashboard-payments.php" title="user-dashboard-payments.php">user-…ts</a></td></tr>
<tr><td align="left" valign="top" width="25%">Профиль</td><td align="left" valign="top" width="25%">Конта&shy;кты, пароль и отде&shy;льное окно уда&shy;ления акка&shy;унта.</td><td align="left" valign="top" width="50%"><a href="web/user-dashboard-profile.php" title="user-dashboard-profile.php">user-…le</a></td></tr>
<tr><td align="left" valign="top" width="25%">История входов</td><td align="left" valign="top" width="25%">Дата, дей&shy;ствие, IP и све&shy;дения об устрой&shy;стве.</td><td align="left" valign="top" width="50%"><a href="web/user-dashboard-logs.php" title="user-dashboard-logs.php">user-…gs</a></td></tr>
<tr><td align="left" valign="top" width="25%">Подде&shy;ржка</td><td align="left" valign="top" width="25%">Список обра&shy;щений, карто&shy;чка, прио&shy;ритет, соо&shy;бщения и форма ответа.</td><td align="left" valign="top" width="50%"><a href="web/support.php" title="support.php">support</a></td></tr>
<tr><td align="left" valign="top" width="25%">Карто&shy;чка отчёта</td><td align="left" valign="top" width="25%">Пять разде&shy;лов, исто&shy;чники, дата и состо&shy;яния гото&shy;вности.</td><td align="left" valign="top" width="50%"><a href="web/report.php" title="report.php">report</a></td></tr>
<tr><td align="left" valign="top" width="25%">Выход</td><td align="left" valign="top" width="25%">Подтве&shy;рждение, сохра&shy;нение сессии при <code>GET</code> и заве&shy;ршение через <code>POST</code>.</td><td align="left" valign="top" width="50%"><a href="web/logout.php" title="logout.php">logout</a></td></tr>
</tbody></table>

</details>

Формы профиля, удаления аккаунта, обращения и ответа, а также все колонки и состояния перечислены в [карте интерфейса](docs/UI_MAP.md). Прямые адреса четырёх файлов вкладок возвращают 404: они подключаются внутри `user-dashboard.php`.

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="admin"></a>
<a id="administration"></a>
<a id="-административный-раздел"></a>

## 🔐 Администрирование

Административное меню объединяет обзор, содержание, настройки и журналы.

<details>
<summary><strong>🔐 Все административные модули · 16 записей</strong></summary>

<table width="100%"><thead><tr><th width="250" align="left">Раздел</th><th width="250" align="left">Назна&shy;чение</th><th width="500" align="left">Исхо&shy;дник</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%">Обзор</td><td align="left" valign="top" width="25%">Периоды день/неделя/месяц/квартал/год, пока&shy;затели, графики и заметки.</td><td align="left" valign="top" width="50%"><a href="web/admin-dashboard.php" title="admin-dashboard.php">admin…rd</a></td></tr>
<tr><td align="left" valign="top" width="25%">Отчёты</td><td align="left" valign="top" width="25%">Поиск, статус, даты, список, карто&shy;чка и дей&shy;ствия строк.</td><td align="left" valign="top" width="50%"><a href="web/admin-reports.php" title="admin-reports.php">admin…ts</a></td></tr>
<tr><td align="left" valign="top" width="25%">Реда&shy;ктор отчёта</td><td align="left" valign="top" width="25%">Исхо&shy;дный запрос и пять отде&shy;льных резу&shy;льтатов.</td><td align="left" valign="top" width="50%"><a href="web/admin-report-view.php" title="admin-report-view.php">admin…ew</a></td></tr>
<tr><td align="left" valign="top" width="25%">Клиенты</td><td align="left" valign="top" width="25%">Таблица, поиск, формы акка&shy;унта и окно про&shy;смотра.</td><td align="left" valign="top" width="50%"><a href="web/admin-users.php" title="admin-users.php">admin…rs</a></td></tr>
<tr><td align="left" valign="top" width="25%">Реги&shy;страции</td><td align="left" valign="top" width="25%">Все записи, сегодня, неделя и месяц.</td><td align="left" valign="top" width="50%"><a href="web/admin-logs.php" title="admin-logs.php">admin…gs</a></td></tr>
<tr><td align="left" valign="top" width="25%">Стра&shy;ницы</td><td align="left" valign="top" width="25%">Список, форма, адрес, мета&shy;данные и статус публи&shy;кации.</td><td align="left" valign="top" width="50%"><a href="web/admin-pages.php" title="admin-pages.php">admin…es</a></td></tr>
<tr><td align="left" valign="top" width="25%">Шаблоны</td><td align="left" valign="top" width="25%">Наборы из пяти полей, список и форма.</td><td align="left" valign="top" width="50%"><a href="web/admin-prompts.php" title="admin-prompts.php">admin…ts</a></td></tr>
<tr><td align="left" valign="top" width="25%">Инфо&shy;рма&shy;ционные блоки</td><td align="left" valign="top" width="25%">Четыре позиции, соде&shy;ржимое, акти&shy;вность и пре&shy;дпро&shy;смотр.</td><td align="left" valign="top" width="50%"><a href="web/admin-ads.php" title="admin-ads.php">admin-ads</a></td></tr>
<tr><td align="left" valign="top" width="25%">Почта</td><td align="left" valign="top" width="25%">Осно&shy;вная форма пара&shy;метров отпра&shy;вителя и отде&shy;льная тесто&shy;вая форма.</td><td align="left" valign="top" width="50%"><a href="web/admin-smtp-settings.php" title="admin-smtp-settings.php">admin…gs</a></td></tr>
<tr><td align="left" valign="top" width="25%">Расчёты</td><td align="left" valign="top" width="25%">Форма пара&shy;метров и таблица истории тра&shy;нзакций.</td><td align="left" valign="top" width="50%"><a href="web/admin-payment.php" title="admin-payment.php">admin…nt</a></td></tr>
<tr><td align="left" valign="top" width="25%">Мета&shy;данные</td><td align="left" valign="top" width="25%">Вкладки мета&shy;данных, robots.txt и .htaccess.</td><td align="left" valign="top" width="50%"><a href="web/admin-seo-settings.php" title="admin-seo-settings.php">admin…gs</a></td></tr>
<tr><td align="left" valign="top" width="25%">Карта сайта</td><td align="left" valign="top" width="25%">Обзор вклю&shy;чённых публи&shy;чных адресов и XML.</td><td align="left" valign="top" width="50%"><a href="web/admin-sitemap.php" title="admin-sitemap.php">admin…ap</a></td></tr>
<tr><td align="left" valign="top" width="25%">Обслу&shy;живание</td><td align="left" valign="top" width="25%">Пара&shy;метры текста, времени и види&shy;мости стра&shy;ницы.</td><td align="left" valign="top" width="50%"><a href="web/admin-maintenance.php" title="admin-maintenance.php">admin…ce</a></td></tr>
<tr><td align="left" valign="top" width="25%">Запросы</td><td align="left" valign="top" width="25%">Период, поиск, тип, детали записи и сводные пока&shy;затели.</td><td align="left" valign="top" width="50%"><a href="web/admin-security.php" title="admin-security.php">admin…ty</a></td></tr>
<tr><td align="left" valign="top" width="25%">Конт&shy;роль файлов</td><td align="left" valign="top" width="25%">Сохра&shy;нённые мета&shy;данные снимков и формы сра&shy;внения/очистки.</td><td align="left" valign="top" width="50%"><a href="web/admin-antivirus.php" title="admin-antivirus.php">admin…us</a></td></tr>
<tr><td align="left" valign="top" width="25%">Обра&shy;щения</td><td align="left" valign="top" width="25%">Список, фильтры, карто&shy;чка, статус, прио&shy;ритет и пере&shy;писка.</td><td align="left" valign="top" width="50%"><a href="web/admin-tickets.php" title="admin-tickets.php">admin…ts</a></td></tr>
</tbody></table>

</details>

[Вложенные вкладки, поля всех форм и колонки таблиц](docs/UI_MAP.md) · [HTTP-обработчики](docs/ROUTES.md).

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="components"></a>
<a id="backend"></a>
<a id="-серверная-часть"></a>

## 🔧 Компоненты

PHP-обработчики формируют отчёты, обслуживают запросы кабинета и проверяют права пользователя.

<table width="100%"><thead><tr><th width="250" align="left">Компо&shy;нент</th><th width="250" align="left">Задача</th><th width="500" align="left">Распо&shy;ложение</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%">Внешняя конфи&shy;гурация</td><td align="left" valign="top" width="25%">Подклю&shy;чение и адрес уста&shy;новки без при&shy;вязки к серве&shy;рному имени базы.</td><td align="left" valign="top" width="50%"><a href="web/includes/config.php" title="web/includes/config.php">config</a></td></tr>
<tr><td align="left" valign="top" width="25%">Общие огра&shy;ничения</td><td align="left" valign="top" width="25%">Сессия, роль, при&shy;надле&shy;жность, CSRF, заго&shy;ловки и разре&shy;шённый HTML.</td><td align="left" valign="top" width="50%"><a href="web/includes/portfolio.php" title="web/includes/portfolio.php">portfolio</a></td></tr>
<tr><td align="left" valign="top" width="25%">Общие пре&shy;дста&shy;вления</td><td align="left" valign="top" width="25%">Шапки, меню, подвал, панель адми&shy;нистра&shy;тора и блок разра&shy;ботчика.</td><td align="left" valign="top" width="50%"><a href="web/includes/" title="web/includes/">includes</a></td></tr>
<tr><td align="left" valign="top" width="25%">JSON-состо&shy;яние</td><td align="left" valign="top" width="25%">Статус, текущий шаг и соо&shy;бщение состо&shy;яния досту&shy;пного отчёта.</td><td align="left" valign="top" width="50%"><a href="web/api/check-progress.php" title="web/api/check-progress.php">check…ss</a></td></tr>
<tr><td align="left" valign="top" width="25%">Клие&shy;нтский JavaScript</td><td align="left" valign="top" width="25%">Вкладки, графики, выбор роли, поиск в табли&shy;цах и окна.</td><td align="left" valign="top" width="50%"><a href="web/js/"><code>web/js/</code></a></td></tr>
<tr><td align="left" valign="top" width="25%">Лока&shy;льные библи&shy;отеки</td><td align="left" valign="top" width="25%">Bootstrap, Chart.js, Font Awesome и шрифты.</td><td align="left" valign="top" width="50%"><a href="web/assets/vendor/" title="web/assets/vendor/">vendor</a></td></tr>
<tr><td align="left" valign="top" width="25%">Уста&shy;новка и сопро&shy;вожде&shy;ние</td><td align="left" valign="top" width="25%">Импорт, про&shy;верка окру&shy;жения, HTTP-контра&shy;кты и ката&shy;логи.</td><td align="left" valign="top" width="50%"><a href="tools/"><code>tools/</code></a></td></tr>
</tbody></table>

<details>
<summary><strong>🌐 Все JSON-обработчики · 2 записи</strong></summary>

<table width="100%"><thead><tr><th width="330" align="left">Обра&shy;ботчик</th><th width="670" align="left">Запрос и ответ</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%">GET <a href="web/api/check-progress.php" title="/api/check-progress.php?id=…">Открыть</a></td><td align="left" valign="top" width="67%">32-значный иде&shy;нти&shy;фикатор; сессия и доступ к отчёту. · JSON: <code>status</code>, <code>current_step</code>, <code>error</code>. HTTP 401, 403 или 404 при отказе.</td></tr>
<tr><td align="left" valign="top" width="33%">POST <a href="web/api/process-prompts.php" title="/api/process-prompts.php">proce…ts</a></td><td align="left" valign="top" width="67%">Сохра&shy;нённый адрес гене&shy;рации. · JSON 403; внешний вызов не выпо&shy;лняется.</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>🧰 Инструменты сопровождения</strong></summary>

<table width="100%"><thead><tr><th width="330" align="left">Инстру&shy;мент</th><th width="670" align="left">Резу&shy;льтат</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><a href="tools/import-demo.py" title="tools/import-demo.py">impor…mo</a></td><td align="left" valign="top" width="67%">Про&shy;верка пустой базы и полный импорт 17 таблиц с контро&shy;лем записей.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="tools/check-environment.php" title="tools/check-environment.php">check…nt</a></td><td align="left" valign="top" width="67%">Расши&shy;рения PHP, чтение стру&shy;ктуры и коли&shy;чества записей.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="tools/check-configuration.php" title="tools/check-configuration.php">check…on</a></td><td align="left" valign="top" width="67%">Допу&shy;стимые и оши&shy;бочные внешние конфиги без обра&shy;щения к базе.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="tools/smoke.py" title="tools/smoke.py">smoke</a></td><td align="left" valign="top" width="67%">Публи&shy;чные стра&shy;ницы, роли, при&shy;надле&shy;жность, формы входа/выхода и закры&shy;тые пути.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="tools/catalog.py" title="tools/catalog.py">catalog</a></td><td align="left" valign="top" width="67%">Полный состав, ката&shy;логи и контро&shy;льные суммы выпуска.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="tools/build-diagrams.py" title="tools/build-diagrams.py">build…ms</a></td><td align="left" valign="top" width="67%">Пять лока&shy;льных SVG-схем.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="tools/check-docs.py" title="tools/check-docs.py">check…cs</a></td><td align="left" valign="top" width="67%">Ссылки, изо&shy;бра&shy;жения, разделы, инве&shy;нта&shy;ризация и контро&shy;льные суммы.</td></tr>
</tbody></table>

</details>

Задания cron и таймеры systemd для приложения не требуются. Наследуемые платёжные классы и заглушки поиска сохранены в полном коде, но не являются действующими внешними интеграциями. Пользовательские вложения не поставляются.

[Развёртывание](docs/INSTALL.md) · [Эксплуатация](docs/OPERATIONS.md) · [Безопасность](SECURITY.md).

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="stack"></a>
<a id="technologies"></a>
<a id="-технологии-разработки"></a>

## 🧰 Технологии

PHP читает данные компаний из MySQL и формирует отчёты. Браузерные компоненты отображают формы, вкладки и графики.

<p align="center"><picture>
  <source media="(max-width:600px)" srcset="docs/assets/technologies-mobile.svg">
  <img src="docs/assets/technologies.svg" width="1028" alt="Технологии проекта">
</picture></p>

<details>
<summary>Технология / Применение</summary>

<table width="100%">
<thead><tr><th width="330" align="left">Технология</th><th width="670" align="left">Применение</th></tr></thead>
<tbody>
<tr><td align="left" valign="top" width="33%">PHP</td><td align="left" valign="top" width="67%">8.3 · про&shy;верено 8.3.6. Серве&shy;рное при&shy;ложение и CLI.</td></tr>
<tr><td align="left" valign="top" width="33%">MySQL</td><td align="left" valign="top" width="67%">8.0 · про&shy;верено 8.0.46. 17 таблиц, InnoDB, utf8mb4 и подго&shy;товле&shy;нные запросы.</td></tr>
<tr><td align="left" valign="top" width="33%">mysqli / mysqlnd</td><td align="left" valign="top" width="67%">Расши&shy;рение PHP. Запросы и полу&shy;чение резу&shy;льтатов.</td></tr>
<tr><td align="left" valign="top" width="33%">DOM / mbstring</td><td align="left" valign="top" width="67%">Расши&shy;рения PHP. Огра&shy;ничение HTML и работа с UTF-8.</td></tr>
<tr><td align="left" valign="top" width="33%">session / JSON / filter / hash</td><td align="left" valign="top" width="67%">Расши&shy;рения PHP. Сессии, форматы и контро&shy;льные суммы.</td></tr>
<tr><td align="left" valign="top" width="33%">Nginx / PHP-FPM</td><td align="left" valign="top" width="67%">Nginx 1.30.6 в исхо&shy;дной уста&shy;новке. Статика, закры&shy;тые пути и выпо&shy;лнение PHP.</td></tr>
<tr><td align="left" valign="top" width="33%">HTML5 / CSS3 / JavaScript</td><td align="left" valign="top" width="67%">Браузер. Ада&shy;птивные стра&shy;ницы, формы, вкладки и окна.</td></tr>
<tr><td align="left" valign="top" width="33%">Bootstrap</td><td align="left" valign="top" width="67%">5.3.8. Стили и брау&shy;зерные компо&shy;ненты.</td></tr>
<tr><td align="left" valign="top" width="33%">Chart.js</td><td align="left" valign="top" width="67%">4.5.1. Графики адми&shy;нистра&shy;тивной панели.</td></tr>
<tr><td align="left" valign="top" width="33%">Font Awesome Free</td><td align="left" valign="top" width="67%">6.7.2. Лока&shy;льные иконки и шрифты.</td></tr>
<tr><td align="left" valign="top" width="33%">Linux</td><td align="left" valign="top" width="67%">Серве&shy;рное окру&shy;жение. Права файлов и службы PHP-FPM.</td></tr>
<tr><td align="left" valign="top" width="33%">Python</td><td align="left" valign="top" width="67%">3.12 для инстру&shy;ментов. Импорт, ката&shy;логи&shy;зация и про&shy;верка доку&shy;мента&shy;ции.</td></tr>
<tr><td align="left" valign="top" width="33%">Node.js</td><td align="left" valign="top" width="67%">24 для про&shy;верок. Синта&shy;ксис JavaScript.</td></tr>
<tr><td align="left" valign="top" width="33%">Git / GitHub Actions</td><td align="left" valign="top" width="67%">Исхо&shy;дники и авто&shy;мати&shy;ческие про&shy;верки. PHP, доку&shy;менты и импорт SQL в изо&shy;лиро&shy;ванную MySQL.</td></tr>
</tbody></table>

Библиотеки интерфейса включены в поставку. [Уведомления сторонних компонентов](THIRD_PARTY_NOTICES.md).

</details>

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="data"></a>
<a id="database"></a>
<a id="-база-данных"></a>

## 💾 Данные и хранение

В базе хранятся отчёты о компаниях, сведения о запросах и данные учебных кабинетов.

<p align="center"><a href="docs/assets/readme-er.svg"><img src="docs/assets/readme-er.svg" width="1000" alt="Все 17 таблиц и основные физические и логические связи"></a></p>

Схема содержит **17 таблиц, 165 столбцов и 4 внешних ключа SQL**. Полный демонстрационный набор — **271 запись**. Сплошные связи показывают FOREIGN KEY, пунктирные — связи приложения.

<details>
<summary><strong>💾 Все таблицы базы · 17 таблиц</strong></summary>

<table width="100%"><thead><tr><th width="250" align="left">Таблица</th><th width="250" align="left">Сто&shy;лбцов / записей</th><th width="500" align="left">Назна&shy;чение</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%"><code>ad_blocks</code></td><td align="left" valign="top" width="25%">6 / 4</td><td align="left" valign="top" width="50%">Инфо&shy;рма&shy;ционные блоки</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="database/schema.sql#L29" title="admin_notes">admin…es</a></td><td align="left" valign="top" width="25%">6 / 6</td><td align="left" valign="top" width="50%">Заметки адми&shy;нистра&shy;тора</td></tr>
<tr><td align="left" valign="top" width="25%"><code>auth_logs</code></td><td align="left" valign="top" width="25%">6 / 36</td><td align="left" valign="top" width="50%">История входов</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="database/schema.sql#L60" title="file_snapshots">file_…ts</a></td><td align="left" valign="top" width="25%">6 / 12</td><td align="left" valign="top" width="50%">Мета&shy;данные снимков</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="database/schema.sql#L75" title="maintenance_settings">maint…gs</a></td><td align="left" valign="top" width="25%">9 / 1</td><td align="left" valign="top" width="50%">Обслу&shy;живание</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="database/schema.sql#L91" title="meta_settings">meta_…gs</a></td><td align="left" valign="top" width="25%">7 / 1</td><td align="left" valign="top" width="50%">Мета&shy;данные главной</td></tr>
<tr><td align="left" valign="top" width="25%"><code>pages</code></td><td align="left" valign="top" width="25%">10 / 4</td><td align="left" valign="top" width="50%">Стра&shy;ницы и черно&shy;вик</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="database/schema.sql#L124" title="payment_settings">payme…gs</a></td><td align="left" valign="top" width="25%">12 / 1</td><td align="left" valign="top" width="50%">Пара&shy;метры расчё&shy;тов</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="database/schema.sql#L143" title="payment_transactions">payme…ns</a></td><td align="left" valign="top" width="25%">15 / 36</td><td align="left" valign="top" width="50%">История оплат</td></tr>
<tr><td align="left" valign="top" width="25%"><code>prompts</code></td><td align="left" valign="top" width="25%">10 / 3</td><td align="left" valign="top" width="50%">Шаблоны пяти разде&shy;лов</td></tr>
<tr><td align="left" valign="top" width="25%"><code>reports</code></td><td align="left" valign="top" width="25%">22 / 38</td><td align="left" valign="top" width="50%">Отчёты и рекви&shy;зиты</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="database/schema.sql#L217" title="request_logs">reque…gs</a></td><td align="left" valign="top" width="25%">10 / 72</td><td align="left" valign="top" width="50%">История запро&shy;сов</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="database/schema.sql#L239" title="smtp_settings">smtp_…gs</a></td><td align="left" valign="top" width="25%">9 / 1</td><td align="left" valign="top" width="50%">Пара&shy;метры почты</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="database/schema.sql#L255" title="ticket_replies">ticke…es</a></td><td align="left" valign="top" width="25%">6 / 32</td><td align="left" valign="top" width="50%">Соо&shy;бщения обра&shy;щений</td></tr>
<tr><td align="left" valign="top" width="25%"><code>tickets</code></td><td align="left" valign="top" width="25%">13 / 12</td><td align="left" valign="top" width="50%">Обра&shy;щения</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="database/schema.sql#L295" title="user_activity">user_…ty</a></td><td align="left" valign="top" width="25%">7 / 0</td><td align="left" valign="top" width="50%">Стру&shy;ктура акти&shy;вности</td></tr>
<tr><td align="left" valign="top" width="25%"><code>users</code></td><td align="left" valign="top" width="25%">11 / 12</td><td align="left" valign="top" width="50%">Поль&shy;зова&shy;тели</td></tr>
</tbody></table>

</details>

[Все столбцы и ограничения](docs/DATABASE.md) · [Схема](database/schema.sql) · [Полный демонстрационный дамп](database/demo.sql) · [Контрольные суммы и количества](database/MANIFEST.json).

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="history"></a>
<a id="-история-изменений"></a>

## 🕘 История изменений

Изменения сгруппированы по выпускам. Для каждого указаны затронутые функции.

<details>
<summary><strong>📦 1.0.0 · 08.11.2026</strong></summary>

Первый выпуск исходников приложения.

- Полный код публичных страниц, клиентского кабинета и административного раздела.
- База данных: 17 таблиц, 165 столбцов, 271 запись.
- Переносимая внешняя конфигурация и общее подключение страницы обслуживания.
- Проверяемый импорт, локальный запуск и примеры Nginx/PHP-FPM.
- Полные каталоги файлов, экранов, форм, HTTP-обработчиков и столбцов базы.
- Галерея 79 снимков и пять SVG-схем.

[История выпуска](CHANGELOG.md) · [Состав и назначение](docs/RELEASE.md).

</details>

Условия использования — [WDSR Attribution License](LICENSE). [Атрибуция](docs/ATTRIBUTION.md) · [Безопасность](SECURITY.md) · [Документация](docs/INDEX.md).



---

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

Начните с руководства пользователя для повседневных задач. Остальные инструкции собраны в оглавлении.

[Руководство пользователя](docs/USER_GUIDE.md) · [Оглавление руководств](docs/INDEX.md)

<p align="right"><a href="#sections">↑ К разделам</a></p>
