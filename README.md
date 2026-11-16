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

<table width="100%"><thead><tr><th width="330" align="left">Направление</th><th width="670" align="left">Что делает пользователь</th></tr></thead><tbody>
<tr><td align="left" valign="top">Реквизиты и поиск</td><td align="left" valign="top">Находит сохранённый отчёт по компании, ИНН, ОГРН или адресу сайта.</td></tr>
<tr><td align="left" valign="top">Пять разделов отчёта</td><td align="left" valign="top">Изучает открытые реквизиты и источники, контекст запроса, вопросы для сверки, документы и дальнейшие действия.</td></tr>
<tr><td align="left" valign="top">История клиента</td><td align="left" valign="top">Открывает свои отчёты, следующую страницу подборки, операции оплаты и историю входов.</td></tr>
<tr><td align="left" valign="top">Обращения</td><td align="left" valign="top">Читает карточку обращения, приоритет, статус и сообщения участников.</td></tr>
<tr><td align="left" valign="top">Содержание</td><td align="left" valign="top">Администратор просматривает страницы, черновики, информационные блоки и шаблоны пяти разделов.</td></tr>
<tr><td align="left" valign="top">Реестры и настройки</td><td align="left" valign="top">Администратор открывает клиентов, отчёты, журналы, метаданные и формы настройки.</td></tr>
</tbody></table>

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="demo"></a>
<a id="-демонстрация"></a>

## 🔑 Демонстрация

Выберите роль на странице входа, чтобы посмотреть доступные ей экраны и действия.

<details>
<summary><strong>👥 Роли и доступ · 3 роли</strong></summary>

<table width="100%"><thead><tr><th width="250" align="left">Роль</th><th width="250" align="left">Рабочее пространство</th><th width="500" align="left">Вход</th></tr></thead><tbody>
<tr><td align="left" valign="top">Посетитель</td><td align="left" valign="top">Публичные страницы, поиск и два общедоступных отчёта.</td><td align="left" valign="top">Без входа</td></tr>
<tr><td align="left" valign="top">Клиент</td><td align="left" valign="top">Собственные отчёты, история оплат, профиль и обращения. Два профиля имеют раздельные данные.</td><td align="left" valign="top">Кнопки «Кабинет клиента» и «Другой клиент»</td></tr>
<tr><td align="left" valign="top">Администратор</td><td align="left" valign="top">Общая панель, все отчёты, клиенты, содержание и настройки.</td><td align="left" valign="top">Кнопка «Администратор»</td></tr>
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

<table width="100%"><thead><tr><th width="330" align="left">Компонент</th><th width="670" align="left">Ответственность</th></tr></thead><tbody>
<tr><td align="left" valign="top">Посетитель</td><td align="left" valign="top">Публичные страницы и специально опубликованные примеры.</td></tr>
<tr><td align="left" valign="top">Кабинет клиента</td><td align="left" valign="top">Отчёты, профиль, история оплат и обращения своего пользователя.</td></tr>
<tr><td align="left" valign="top">Административная панель</td><td align="left" valign="top">Общие реестры, содержание, настройки и журналы.</td></tr>
<tr><td align="left" valign="top">Защита доступа</td><td align="left" valign="top">Сессия, роль, владелец отчёта, защитный код и источник формы.</td></tr>
<tr><td align="left" valign="top">Серверные представления</td><td align="left" valign="top">PHP формирует HTML и ограниченные JSON-ответы; браузер отвечает за вкладки, таблицы и графики.</td></tr>
<tr><td align="left" valign="top">Хранилище</td><td align="left" valign="top">MySQL содержит 17 таблиц; внешний файл хранит подключение, отдельный каталог — сессии.</td></tr>
</tbody></table>

</details>

<p align="center"><a href="docs/assets/readme-server-architecture.svg"><img src="docs/assets/readme-server-architecture.svg" width="1000" alt="Nginx, PHP-FPM, приложение, MySQL и внешняя приватная конфигурация"></a></p>

<details>
<summary><strong>🔧 Серверные потоки · 7 потоков</strong></summary>

<table width="100%"><thead><tr><th width="330" align="left">Поток</th><th width="670" align="left">Результат</th></tr></thead><tbody>
<tr><td align="left" valign="top">Браузер → Nginx</td><td align="left" valign="top">HTTPS, статика и русские страницы ошибок.</td></tr>
<tr><td align="left" valign="top">Nginx → PHP-FPM</td><td align="left" valign="top">Разрешённый PHP-обработчик получает запрос; служебные пути закрыты.</td></tr>
<tr><td align="left" valign="top">Конфигурация → приложение</td><td align="left" valign="top">Внешний файл задаёт подключение, базовый URL и каталог сессий.</td></tr>
<tr><td align="left" valign="top">Запрос → сессия и доступ</td><td align="left" valign="top">Проверяются роль и принадлежность данных; вход и выход защищены кодом формы.</td></tr>
<tr><td align="left" valign="top">PHP → MySQL</td><td align="left" valign="top">Параметризованные запросы читают демонстрационные сведения.</td></tr>
<tr><td align="left" valign="top">PHP → браузер</td><td align="left" valign="top">HTML интерфейса или JSON состояния отчёта.</td></tr>
<tr><td align="left" valign="top">Оператор → пустая база</td><td align="left" valign="top">Отдельный CLI-импорт создаёт исходный демонстрационный набор.</td></tr>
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
Состав выпуска **1.0.0**: **395 файлов** и **34 каталога** без корня. Полный список соответствует файлам поставки в ветке <code>main</code>.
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

<table width="100%"><thead><tr><th width="250" align="left">Модуль</th><th width="250" align="left">Назначение</th><th width="500" align="left">Исходник</th></tr></thead><tbody>
<tr><td align="left" valign="top">Главная</td><td align="left" valign="top">Поиск, примеры, направления проверки, показатели и порядок работы.</td><td align="left" valign="top"><a href="web/index.php"><code>index.php</code></a></td></tr>
<tr><td align="left" valign="top">Поиск отчётов</td><td align="left" valign="top">Компания, ИНН, ОГРН или сайт; карточки результатов и пустая выдача.</td><td align="left" valign="top"><a href="web/search.php"><code>search.php</code></a></td></tr>
<tr><td align="left" valign="top">Два публичных отчёта</td><td align="left" valign="top">Открытые примеры Сбербанка и Яндекса с пятью разделами.</td><td align="left" valign="top"><a href="web/report.php"><code>report.php</code></a></td></tr>
<tr><td align="left" valign="top">Возможности</td><td align="left" valign="top">Карточки возможностей и переходы к примерам и кабинету.</td><td align="left" valign="top"><a href="web/services.php"><code>services.php</code></a></td></tr>
<tr><td align="left" valign="top">Как это работает</td><td align="left" valign="top">Три шага: поиск, отчёт и история.</td><td align="left" valign="top"><a href="web/how-it-works.php"><code>how-it-works.php</code></a></td></tr>
<tr><td align="left" valign="top">Вопросы и ответы</td><td align="left" valign="top">Семь раскрывающихся ответов.</td><td align="left" valign="top"><a href="web/faq.php"><code>faq.php</code></a></td></tr>
<tr><td align="left" valign="top">Публикуемые материалы</td><td align="left" valign="top">О проекте, демонстрационные данные и поддержка; черновик закрыт.</td><td align="left" valign="top"><a href="web/page.php"><code>page.php</code></a></td></tr>
<tr><td align="left" valign="top">Вход</td><td align="left" valign="top">Выбор двух клиентских профилей и администратора.</td><td align="left" valign="top"><a href="web/login.php"><code>login.php</code></a></td></tr>
<tr><td align="left" valign="top">Обслуживание</td><td align="left" valign="top">Отдельный экран с параметрами из базы.</td><td align="left" valign="top"><a href="web/maintenance.php"><code>maintenance.php</code></a></td></tr>
<tr><td align="left" valign="top">Индексация</td><td align="left" valign="top">Правила для публичных страниц и закрытых разделов.</td><td align="left" valign="top"><a href="web/robots.txt"><code>robots.txt</code></a></td></tr>
<tr><td align="left" valign="top">Карта сайта</td><td align="left" valign="top">Список основных индексируемых адресов.</td><td align="left" valign="top"><a href="web/sitemap.xml"><code>sitemap.xml</code></a></td></tr>
</tbody></table>

</details>

<details>
<summary><strong>🗂️ Сохранённые адреса завершённых потоков · 12 обработчиков</strong></summary>

<table width="100%"><thead><tr><th width="330" align="left">Файл</th><th width="670" align="left">Текущее поведение</th></tr></thead><tbody>
<tr><td align="left" valign="top"><a href="web/register.php"><code>register.php</code></a></td><td align="left" valign="top">Ответ 403; прикладная операция не запускается.</td></tr>
<tr><td align="left" valign="top"><a href="web/search-init.php"><code>search-init.php</code></a></td><td align="left" valign="top">Ответ 403; прикладная операция не запускается.</td></tr>
<tr><td align="left" valign="top"><a href="web/process.php"><code>process.php</code></a></td><td align="left" valign="top">Ответ 403; прикладная операция не запускается.</td></tr>
<tr><td align="left" valign="top"><a href="web/process-payment.php"><code>process-payment.php</code></a></td><td align="left" valign="top">Ответ 403; прикладная операция не запускается.</td></tr>
<tr><td align="left" valign="top"><a href="web/payment-process.php"><code>payment-process.php</code></a></td><td align="left" valign="top">Ответ 403; прикладная операция не запускается.</td></tr>
<tr><td align="left" valign="top"><a href="web/payment-result.php"><code>payment-result.php</code></a></td><td align="left" valign="top">Ответ 403; прикладная операция не запускается.</td></tr>
<tr><td align="left" valign="top"><a href="web/payment-choice.php"><code>payment-choice.php</code></a></td><td align="left" valign="top">Ответ 403; прикладная операция не запускается.</td></tr>
<tr><td align="left" valign="top"><a href="web/payment-guest.php"><code>payment-guest.php</code></a></td><td align="left" valign="top">Ответ 403; прикладная операция не запускается.</td></tr>
<tr><td align="left" valign="top"><a href="web/payment-success.php"><code>payment-success.php</code></a></td><td align="left" valign="top">Ответ 403; прикладная операция не запускается.</td></tr>
<tr><td align="left" valign="top"><a href="web/payment-fail.php"><code>payment-fail.php</code></a></td><td align="left" valign="top">Ответ 403; прикладная операция не запускается.</td></tr>
<tr><td align="left" valign="top"><a href="web/maintenance-preview.php"><code>maintenance-preview.php</code></a></td><td align="left" valign="top">Ответ 403; прикладная операция не запускается.</td></tr>
<tr><td align="left" valign="top"><a href="web/api/process-prompts.php"><code>api/process-prompts.php</code></a></td><td align="left" valign="top">Ответ 403; прикладная операция не запускается.</td></tr>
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

<table width="100%"><thead><tr><th width="250" align="left">Модуль</th><th width="250" align="left">Что доступно</th><th width="500" align="left">Исходник</th></tr></thead><tbody>
<tr><td align="left" valign="top">Отчёты</td><td align="left" valign="top">Собственные карточки, статусы, количество и постраничный просмотр.</td><td align="left" valign="top"><a href="web/user-dashboard.php"><code>user-dashboard.php</code></a></td></tr>
<tr><td align="left" valign="top">История оплат</td><td align="left" valign="top">Суммы, даты, статусы и связанные проверки.</td><td align="left" valign="top"><a href="web/user-dashboard-payments.php"><code>user-dashboard-payments.php</code></a></td></tr>
<tr><td align="left" valign="top">Профиль</td><td align="left" valign="top">Контакты, пароль и отдельное окно удаления аккаунта.</td><td align="left" valign="top"><a href="web/user-dashboard-profile.php"><code>user-dashboard-profile.php</code></a></td></tr>
<tr><td align="left" valign="top">История входов</td><td align="left" valign="top">Дата, действие, IP и сведения об устройстве.</td><td align="left" valign="top"><a href="web/user-dashboard-logs.php"><code>user-dashboard-logs.php</code></a></td></tr>
<tr><td align="left" valign="top">Поддержка</td><td align="left" valign="top">Список обращений, карточка, приоритет, сообщения и форма ответа.</td><td align="left" valign="top"><a href="web/support.php"><code>support.php</code></a></td></tr>
<tr><td align="left" valign="top">Карточка отчёта</td><td align="left" valign="top">Пять разделов, источники, дата и состояния готовности.</td><td align="left" valign="top"><a href="web/report.php"><code>report.php</code></a></td></tr>
<tr><td align="left" valign="top">Выход</td><td align="left" valign="top">Подтверждение, сохранение сессии при <code>GET</code> и завершение через <code>POST</code>.</td><td align="left" valign="top"><a href="web/logout.php"><code>logout.php</code></a></td></tr>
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

<table width="100%"><thead><tr><th width="250" align="left">Раздел</th><th width="250" align="left">Назначение</th><th width="500" align="left">Исходник</th></tr></thead><tbody>
<tr><td align="left" valign="top">Обзор</td><td align="left" valign="top">Периоды день/неделя/месяц/квартал/год, показатели, графики и заметки.</td><td align="left" valign="top"><a href="web/admin-dashboard.php"><code>admin-dashboard.php</code></a></td></tr>
<tr><td align="left" valign="top">Отчёты</td><td align="left" valign="top">Поиск, статус, даты, список, карточка и действия строк.</td><td align="left" valign="top"><a href="web/admin-reports.php"><code>admin-reports.php</code></a></td></tr>
<tr><td align="left" valign="top">Редактор отчёта</td><td align="left" valign="top">Исходный запрос и пять отдельных результатов.</td><td align="left" valign="top"><a href="web/admin-report-view.php"><code>admin-report-view.php</code></a></td></tr>
<tr><td align="left" valign="top">Клиенты</td><td align="left" valign="top">Таблица, поиск, формы аккаунта и окно просмотра.</td><td align="left" valign="top"><a href="web/admin-users.php"><code>admin-users.php</code></a></td></tr>
<tr><td align="left" valign="top">Регистрации</td><td align="left" valign="top">Все записи, сегодня, неделя и месяц.</td><td align="left" valign="top"><a href="web/admin-logs.php"><code>admin-logs.php</code></a></td></tr>
<tr><td align="left" valign="top">Страницы</td><td align="left" valign="top">Список, форма, адрес, метаданные и статус публикации.</td><td align="left" valign="top"><a href="web/admin-pages.php"><code>admin-pages.php</code></a></td></tr>
<tr><td align="left" valign="top">Шаблоны</td><td align="left" valign="top">Наборы из пяти полей, список и форма.</td><td align="left" valign="top"><a href="web/admin-prompts.php"><code>admin-prompts.php</code></a></td></tr>
<tr><td align="left" valign="top">Информационные блоки</td><td align="left" valign="top">Четыре позиции, содержимое, активность и предпросмотр.</td><td align="left" valign="top"><a href="web/admin-ads.php"><code>admin-ads.php</code></a></td></tr>
<tr><td align="left" valign="top">Почта</td><td align="left" valign="top">Основная форма параметров отправителя и отдельная тестовая форма.</td><td align="left" valign="top"><a href="web/admin-smtp-settings.php"><code>admin-smtp-settings.php</code></a></td></tr>
<tr><td align="left" valign="top">Расчёты</td><td align="left" valign="top">Форма параметров и таблица истории транзакций.</td><td align="left" valign="top"><a href="web/admin-payment.php"><code>admin-payment.php</code></a></td></tr>
<tr><td align="left" valign="top">Метаданные</td><td align="left" valign="top">Вкладки метаданных, robots.txt и .htaccess.</td><td align="left" valign="top"><a href="web/admin-seo-settings.php"><code>admin-seo-settings.php</code></a></td></tr>
<tr><td align="left" valign="top">Карта сайта</td><td align="left" valign="top">Обзор включённых публичных адресов и XML.</td><td align="left" valign="top"><a href="web/admin-sitemap.php"><code>admin-sitemap.php</code></a></td></tr>
<tr><td align="left" valign="top">Обслуживание</td><td align="left" valign="top">Параметры текста, времени и видимости страницы.</td><td align="left" valign="top"><a href="web/admin-maintenance.php"><code>admin-maintenance.php</code></a></td></tr>
<tr><td align="left" valign="top">Запросы</td><td align="left" valign="top">Период, поиск, тип, детали записи и сводные показатели.</td><td align="left" valign="top"><a href="web/admin-security.php"><code>admin-security.php</code></a></td></tr>
<tr><td align="left" valign="top">Контроль файлов</td><td align="left" valign="top">Сохранённые метаданные снимков и формы сравнения/очистки.</td><td align="left" valign="top"><a href="web/admin-antivirus.php"><code>admin-antivirus.php</code></a></td></tr>
<tr><td align="left" valign="top">Обращения</td><td align="left" valign="top">Список, фильтры, карточка, статус, приоритет и переписка.</td><td align="left" valign="top"><a href="web/admin-tickets.php"><code>admin-tickets.php</code></a></td></tr>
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

<table width="100%"><thead><tr><th width="250" align="left">Компонент</th><th width="250" align="left">Задача</th><th width="500" align="left">Расположение</th></tr></thead><tbody>
<tr><td align="left" valign="top">Внешняя конфигурация</td><td align="left" valign="top">Подключение и адрес установки без привязки к серверному имени базы.</td><td align="left" valign="top"><a href="web/includes/config.php"><code>web/includes/config.php</code></a></td></tr>
<tr><td align="left" valign="top">Общие ограничения</td><td align="left" valign="top">Сессия, роль, принадлежность, CSRF, заголовки и разрешённый HTML.</td><td align="left" valign="top"><a href="web/includes/portfolio.php"><code>web/includes/portfolio.php</code></a></td></tr>
<tr><td align="left" valign="top">Общие представления</td><td align="left" valign="top">Шапки, меню, подвал, панель администратора и блок разработчика.</td><td align="left" valign="top"><a href="web/includes/"><code>web/includes/</code></a></td></tr>
<tr><td align="left" valign="top">JSON-состояние</td><td align="left" valign="top">Статус, текущий шаг и сообщение состояния доступного отчёта.</td><td align="left" valign="top"><a href="web/api/check-progress.php"><code>web/api/check-progress.php</code></a></td></tr>
<tr><td align="left" valign="top">Клиентский JavaScript</td><td align="left" valign="top">Вкладки, графики, выбор роли, поиск в таблицах и окна.</td><td align="left" valign="top"><a href="web/js/"><code>web/js/</code></a></td></tr>
<tr><td align="left" valign="top">Локальные библиотеки</td><td align="left" valign="top">Bootstrap, Chart.js, Font Awesome и шрифты.</td><td align="left" valign="top"><a href="web/assets/vendor/"><code>web/assets/vendor/</code></a></td></tr>
<tr><td align="left" valign="top">Установка и сопровождение</td><td align="left" valign="top">Импорт, проверка окружения, HTTP-контракты и каталоги.</td><td align="left" valign="top"><a href="tools/"><code>tools/</code></a></td></tr>
</tbody></table>

<details>
<summary><strong>🌐 Все JSON-обработчики · 2 записи</strong></summary>

<table width="100%"><thead><tr><th width="250" align="left">Обработчик</th><th width="250" align="left">Вход и доступ</th><th width="500" align="left">Ответ</th></tr></thead><tbody>
<tr><td align="left" valign="top">GET <code>/api/check-progress.php?id=…</code></td><td align="left" valign="top">32-значный идентификатор; сессия и доступ к отчёту.</td><td align="left" valign="top">JSON: <code>status</code>, <code>current_step</code>, <code>error</code>;401/403/404 при отказе.</td></tr>
<tr><td align="left" valign="top">POST <code>/api/process-prompts.php</code></td><td align="left" valign="top">Сохранённый адрес генерации.</td><td align="left" valign="top">JSON 403; внешний вызов не выполняется.</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>🧰 Инструменты сопровождения</strong></summary>

<table width="100%"><thead><tr><th width="330" align="left">Инструмент</th><th width="670" align="left">Результат</th></tr></thead><tbody>
<tr><td align="left" valign="top"><a href="tools/import-demo.py"><code>tools/import-demo.py</code></a></td><td align="left" valign="top">Проверка пустой базы и полный импорт 17 таблиц с контролем записей.</td></tr>
<tr><td align="left" valign="top"><a href="tools/check-environment.php"><code>tools/check-environment.php</code></a></td><td align="left" valign="top">Расширения PHP, чтение структуры и количества записей.</td></tr>
<tr><td align="left" valign="top"><a href="tools/check-configuration.php"><code>tools/check-configuration.php</code></a></td><td align="left" valign="top">Допустимые и ошибочные внешние конфиги без обращения к базе.</td></tr>
<tr><td align="left" valign="top"><a href="tools/smoke.py"><code>tools/smoke.py</code></a></td><td align="left" valign="top">Публичные страницы, роли, принадлежность, формы входа/выхода и закрытые пути.</td></tr>
<tr><td align="left" valign="top"><a href="tools/catalog.py"><code>tools/catalog.py</code></a></td><td align="left" valign="top">Полный состав, каталоги и контрольные суммы выпуска.</td></tr>
<tr><td align="left" valign="top"><a href="tools/build-diagrams.py"><code>tools/build-diagrams.py</code></a></td><td align="left" valign="top">Пять локальных SVG-схем.</td></tr>
<tr><td align="left" valign="top"><a href="tools/check-docs.py"><code>tools/check-docs.py</code></a></td><td align="left" valign="top">Ссылки, изображения, разделы, инвентаризация и контрольные суммы.</td></tr>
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
<summary>Технологии и их применение</summary>

<table width="100%">
<thead><tr><th width="330" align="left">Технология</th><th width="670" align="left">Применение</th></tr></thead>
<tbody>
<tr><td align="left" valign="top">PHP</td><td align="left" valign="top">8.3 · проверено 8.3.6. Серверное приложение и CLI.</td></tr>
<tr><td align="left" valign="top">MySQL</td><td align="left" valign="top">8.0 · проверено 8.0.46. 17 таблиц, InnoDB, utf8mb4 и подготовленные запросы.</td></tr>
<tr><td align="left" valign="top">mysqli / mysqlnd</td><td align="left" valign="top">Расширение PHP. Запросы и получение результатов.</td></tr>
<tr><td align="left" valign="top">DOM / mbstring</td><td align="left" valign="top">Расширения PHP. Ограничение HTML и работа с UTF-8.</td></tr>
<tr><td align="left" valign="top">session / JSON / filter / hash</td><td align="left" valign="top">Расширения PHP. Сессии, форматы и контрольные суммы.</td></tr>
<tr><td align="left" valign="top">Nginx / PHP-FPM</td><td align="left" valign="top">Nginx 1.30.6 в исходной установке. Статика, закрытые пути и выполнение PHP.</td></tr>
<tr><td align="left" valign="top">HTML5 / CSS3 / JavaScript</td><td align="left" valign="top">Браузер. Адаптивные страницы, формы, вкладки и окна.</td></tr>
<tr><td align="left" valign="top">Bootstrap</td><td align="left" valign="top">5.3.8. Стили и браузерные компоненты.</td></tr>
<tr><td align="left" valign="top">Chart.js</td><td align="left" valign="top">4.5.1. Графики административной панели.</td></tr>
<tr><td align="left" valign="top">Font Awesome Free</td><td align="left" valign="top">6.7.2. Локальные иконки и шрифты.</td></tr>
<tr><td align="left" valign="top">Linux</td><td align="left" valign="top">Серверное окружение. Права файлов и службы PHP-FPM.</td></tr>
<tr><td align="left" valign="top">Python</td><td align="left" valign="top">3.12 для инструментов. Импорт, каталогизация и проверка документации.</td></tr>
<tr><td align="left" valign="top">Node.js</td><td align="left" valign="top">24 для проверок. Синтаксис JavaScript.</td></tr>
<tr><td align="left" valign="top">Git / GitHub Actions</td><td align="left" valign="top">Исходники и автоматические проверки. PHP, документы и импорт SQL в изолированную MySQL.</td></tr>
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

<table width="100%"><thead><tr><th width="250" align="left">Таблица</th><th width="250" align="left">Столбцов / записей</th><th width="500" align="left">Назначение</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>ad_blocks</code></td><td align="left" valign="top">6 / 4</td><td align="left" valign="top">Информационные блоки</td></tr>
<tr><td align="left" valign="top"><code>admin_notes</code></td><td align="left" valign="top">6 / 6</td><td align="left" valign="top">Заметки администратора</td></tr>
<tr><td align="left" valign="top"><code>auth_logs</code></td><td align="left" valign="top">6 / 36</td><td align="left" valign="top">История входов</td></tr>
<tr><td align="left" valign="top"><code>file_snapshots</code></td><td align="left" valign="top">6 / 12</td><td align="left" valign="top">Метаданные снимков</td></tr>
<tr><td align="left" valign="top"><code>maintenance_settings</code></td><td align="left" valign="top">9 / 1</td><td align="left" valign="top">Обслуживание</td></tr>
<tr><td align="left" valign="top"><code>meta_settings</code></td><td align="left" valign="top">7 / 1</td><td align="left" valign="top">Метаданные главной</td></tr>
<tr><td align="left" valign="top"><code>pages</code></td><td align="left" valign="top">10 / 4</td><td align="left" valign="top">Страницы и черновик</td></tr>
<tr><td align="left" valign="top"><code>payment_settings</code></td><td align="left" valign="top">12 / 1</td><td align="left" valign="top">Параметры расчётов</td></tr>
<tr><td align="left" valign="top"><code>payment_transactions</code></td><td align="left" valign="top">15 / 36</td><td align="left" valign="top">История оплат</td></tr>
<tr><td align="left" valign="top"><code>prompts</code></td><td align="left" valign="top">10 / 3</td><td align="left" valign="top">Шаблоны пяти разделов</td></tr>
<tr><td align="left" valign="top"><code>reports</code></td><td align="left" valign="top">22 / 38</td><td align="left" valign="top">Отчёты и реквизиты</td></tr>
<tr><td align="left" valign="top"><code>request_logs</code></td><td align="left" valign="top">10 / 72</td><td align="left" valign="top">История запросов</td></tr>
<tr><td align="left" valign="top"><code>smtp_settings</code></td><td align="left" valign="top">9 / 1</td><td align="left" valign="top">Параметры почты</td></tr>
<tr><td align="left" valign="top"><code>ticket_replies</code></td><td align="left" valign="top">6 / 32</td><td align="left" valign="top">Сообщения обращений</td></tr>
<tr><td align="left" valign="top"><code>tickets</code></td><td align="left" valign="top">13 / 12</td><td align="left" valign="top">Обращения</td></tr>
<tr><td align="left" valign="top"><code>user_activity</code></td><td align="left" valign="top">7 / 0</td><td align="left" valign="top">Структура активности</td></tr>
<tr><td align="left" valign="top"><code>users</code></td><td align="left" valign="top">11 / 12</td><td align="left" valign="top">Пользователи</td></tr>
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
