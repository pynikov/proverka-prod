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

<table width="100%"><thead><tr><th width="330" align="left">Напра<wbr>вление</th><th width="670" align="left">Что делает поль<wbr>зова<wbr>тель</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%">Рекви<wbr>зиты и поиск</td><td align="left" valign="top" width="67%">Находит сохра<wbr>нённый отчёт по компа<wbr>нии,<wbr> ИНН,<wbr> ОГРН или адресу сайта.</td></tr>
<tr><td align="left" valign="top" width="33%">Пять разде<wbr>лов отчёта</td><td align="left" valign="top" width="67%">Изучает откры<wbr>тые рекви<wbr>зиты и исто<wbr>чники,<wbr> конт<wbr>екст запроса,<wbr> вопросы для сверки,<wbr> доку<wbr>менты и даль<wbr>нейшие дей<wbr>ствия.</td></tr>
<tr><td align="left" valign="top" width="33%">История клиента</td><td align="left" valign="top" width="67%">Откры<wbr>вает свои отчёты,<wbr> сле<wbr>дующую стра<wbr>ницу подбо<wbr>рки,<wbr> опе<wbr>рации оплаты и историю входов.</td></tr>
<tr><td align="left" valign="top" width="33%">Обра<wbr>щения</td><td align="left" valign="top" width="67%">Читает карто<wbr>чку обра<wbr>щения,<wbr> прио<wbr>ритет,<wbr> статус и соо<wbr>бщения уча<wbr>стников.</td></tr>
<tr><td align="left" valign="top" width="33%">Соде<wbr>ржание</td><td align="left" valign="top" width="67%">Адми<wbr>нистра<wbr>тор про<wbr>сма<wbr>тривает стра<wbr>ницы,<wbr> черно<wbr>вики,<wbr> инфо<wbr>рма<wbr>ционные блоки и шаблоны пяти разде<wbr>лов.</td></tr>
<tr><td align="left" valign="top" width="33%">Реестры и наст<wbr>ройки</td><td align="left" valign="top" width="67%">Адми<wbr>нистра<wbr>тор откры<wbr>вает клие<wbr>нтов,<wbr> отчёты,<wbr> журналы,<wbr> мета<wbr>данные и формы наст<wbr>ройки.</td></tr>
</tbody></table>

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="demo"></a>
<a id="-демонстрация"></a>

## 🔑 Демонстрация

Выберите роль на странице входа, чтобы посмотреть доступные ей экраны и действия.

<details>
<summary><strong>👥 Роли и доступ · 3 роли</strong></summary>

<table width="100%"><thead><tr><th width="250" align="left">Роль</th><th width="250" align="left">Рабочее про<wbr>стра<wbr>нство</th><th width="500" align="left">Вход</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%">Посе<wbr>титель</td><td align="left" valign="top" width="25%">Публи<wbr>чные стра<wbr>ницы,<wbr> поиск и два обще<wbr>досту<wbr>пных отчёта.</td><td align="left" valign="top" width="50%">Без входа</td></tr>
<tr><td align="left" valign="top" width="25%">Клиент</td><td align="left" valign="top" width="25%">Собс<wbr>твенные отчёты,<wbr> история оплат,<wbr> профиль и обра<wbr>щения. Два профиля имеют разде<wbr>льные данные.</td><td align="left" valign="top" width="50%">Кнопки «Кабинет клиента» и «Другой клиент»</td></tr>
<tr><td align="left" valign="top" width="25%">Адми<wbr>нистра<wbr>тор</td><td align="left" valign="top" width="25%">Общая панель,<wbr> все отчёты,<wbr> клиенты,<wbr> соде<wbr>ржание и наст<wbr>ройки.</td><td align="left" valign="top" width="50%">Кнопка «Адми<wbr>нистра<wbr>тор»</td></tr>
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
<tr><td align="left" valign="top" width="33%">Посе<wbr>титель</td><td align="left" valign="top" width="67%">Публи<wbr>чные стра<wbr>ницы и спе<wbr>циально опу<wbr>бли<wbr>кова<wbr>нные примеры.</td></tr>
<tr><td align="left" valign="top" width="33%">Кабинет клиента</td><td align="left" valign="top" width="67%">Отчёты,<wbr> профиль,<wbr> история оплат и обра<wbr>щения своего поль<wbr>зова<wbr>теля.</td></tr>
<tr><td align="left" valign="top" width="33%">Адми<wbr>нистра<wbr>тивная панель</td><td align="left" valign="top" width="67%">Общие реестры,<wbr> соде<wbr>ржание,<wbr> наст<wbr>ройки и журналы.</td></tr>
<tr><td align="left" valign="top" width="33%">Защита доступа</td><td align="left" valign="top" width="67%">Сессия,<wbr> роль,<wbr> вла<wbr>делец отчёта,<wbr> защи<wbr>тный код и исто<wbr>чник формы.</td></tr>
<tr><td align="left" valign="top" width="33%">Серве<wbr>рные пре<wbr>дста<wbr>вления</td><td align="left" valign="top" width="67%">PHP форми<wbr>рует HTML и огра<wbr>ниче<wbr>нные JSON-ответы; браузер отве<wbr>чает за вкладки,<wbr> таблицы и графики.</td></tr>
<tr><td align="left" valign="top" width="33%">Хра<wbr>нилище</td><td align="left" valign="top" width="67%">MySQL соде<wbr>ржит 17 таблиц; внешний файл хранит подклю<wbr>чение,<wbr> отде<wbr>льный каталог — сессии.</td></tr>
</tbody></table>

</details>

<p align="center"><a href="docs/assets/readme-server-architecture.svg"><img src="docs/assets/readme-server-architecture.svg" width="1000" alt="Nginx, PHP-FPM, приложение, MySQL и внешняя приватная конфигурация"></a></p>

<details>
<summary><strong>🔧 Серверные потоки · 7 потоков</strong></summary>

<table width="100%"><thead><tr><th width="330" align="left">Поток</th><th width="670" align="left">Резу<wbr>льтат</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%">Браузер → Nginx</td><td align="left" valign="top" width="67%">HTTPS,<wbr> статика и русские стра<wbr>ницы ошибок.</td></tr>
<tr><td align="left" valign="top" width="33%">Nginx → PHP-<wbr>FPM</td><td align="left" valign="top" width="67%">Разре<wbr>шённый PHP-обра<wbr>ботчик полу<wbr>чает запрос; слу<wbr>жебные пути закрыты.</td></tr>
<tr><td align="left" valign="top" width="33%">Конфи<wbr>гурация → при<wbr>ложение</td><td align="left" valign="top" width="67%">Внешний файл задаёт подклю<wbr>чение,<wbr> базовый URL и каталог сессий.</td></tr>
<tr><td align="left" valign="top" width="33%">Запрос → сессия и доступ</td><td align="left" valign="top" width="67%">Про<wbr>веря<wbr>ются роль и при<wbr>надле<wbr>жность данных; вход и выход защи<wbr>щены кодом формы.</td></tr>
<tr><td align="left" valign="top" width="33%">PHP → MySQL</td><td align="left" valign="top" width="67%">Пара<wbr>метри<wbr>зова<wbr>нные запросы читают демо<wbr>нстра<wbr>ционные све<wbr>дения.</td></tr>
<tr><td align="left" valign="top" width="33%">PHP → браузер</td><td align="left" valign="top" width="67%">HTML инте<wbr>рфейса или JSON состо<wbr>яния отчёта.</td></tr>
<tr><td align="left" valign="top" width="33%">Опе<wbr>ратор → пустая база</td><td align="left" valign="top" width="67%">Отде<wbr>льный CLI-импорт создаёт исхо<wbr>дный демо<wbr>нстра<wbr>ционный набор.</td></tr>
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

<table width="100%"><thead><tr><th width="250" align="left">Модуль</th><th width="250" align="left">Назна<wbr>чение</th><th width="500" align="left">Исхо<wbr>дник</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%">Главная</td><td align="left" valign="top" width="25%">Поиск,<wbr> примеры,<wbr> напра<wbr>вления про<wbr>верки,<wbr> пока<wbr>затели и порядок работы.</td><td align="left" valign="top" width="50%"><a href="web/index.php"><code>index.<wbr>php</code></a></td></tr>
<tr><td align="left" valign="top" width="25%">Поиск отчётов</td><td align="left" valign="top" width="25%">Компа<wbr>ния,<wbr> ИНН,<wbr> ОГРН или сайт; карто<wbr>чки резу<wbr>льтатов и пустая выдача.</td><td align="left" valign="top" width="50%"><a href="web/search.php"><code>search.<wbr>php</code></a></td></tr>
<tr><td align="left" valign="top" width="25%">Два публи<wbr>чных отчёта</td><td align="left" valign="top" width="25%">Откры<wbr>тые примеры Сбе<wbr>рбанка и Яндекса с пятью разде<wbr>лами.</td><td align="left" valign="top" width="50%"><a href="web/report.php"><code>report.<wbr>php</code></a></td></tr>
<tr><td align="left" valign="top" width="25%">Возмо<wbr>жности</td><td align="left" valign="top" width="25%">Карто<wbr>чки возмо<wbr>жностей и пере<wbr>ходы к при<wbr>мерам и каби<wbr>нету.</td><td align="left" valign="top" width="50%"><a href="web/services.php"><code>servi<wbr>ces.<wbr>php</code></a></td></tr>
<tr><td align="left" valign="top" width="25%">Как это рабо<wbr>тает</td><td align="left" valign="top" width="25%">Три шага: поиск,<wbr> отчёт и история.</td><td align="left" valign="top" width="50%"><a href="web/how-it-works.php"><code>how-<wbr>it-<wbr>works.<wbr>php</code></a></td></tr>
<tr><td align="left" valign="top" width="25%">Вопросы и ответы</td><td align="left" valign="top" width="25%">Семь раскры<wbr>ваю<wbr>щихся ответов.</td><td align="left" valign="top" width="50%"><a href="web/faq.php"><code>faq.<wbr>php</code></a></td></tr>
<tr><td align="left" valign="top" width="25%">Публи<wbr>куемые мате<wbr>риалы</td><td align="left" valign="top" width="25%">О проекте,<wbr> демо<wbr>нстра<wbr>ционные данные и подде<wbr>ржка; черно<wbr>вик закрыт.</td><td align="left" valign="top" width="50%"><a href="web/page.php"><code>page.<wbr>php</code></a></td></tr>
<tr><td align="left" valign="top" width="25%">Вход</td><td align="left" valign="top" width="25%">Выбор двух клие<wbr>нтских про<wbr>филей и адми<wbr>нистра<wbr>тора.</td><td align="left" valign="top" width="50%"><a href="web/login.php"><code>login.<wbr>php</code></a></td></tr>
<tr><td align="left" valign="top" width="25%">Обслу<wbr>живание</td><td align="left" valign="top" width="25%">Отде<wbr>льный экран с пара<wbr>метрами из базы.</td><td align="left" valign="top" width="50%"><a href="web/maintenance.php"><code>maint<wbr>enanc<wbr>e.<wbr>php</code></a></td></tr>
<tr><td align="left" valign="top" width="25%">Инде<wbr>ксация</td><td align="left" valign="top" width="25%">Правила для публи<wbr>чных страниц и закры<wbr>тых разде<wbr>лов.</td><td align="left" valign="top" width="50%"><a href="web/robots.txt"><code>robots.<wbr>txt</code></a></td></tr>
<tr><td align="left" valign="top" width="25%">Карта сайта</td><td align="left" valign="top" width="25%">Список осно<wbr>вных инде<wbr>кси<wbr>руемых адресов.</td><td align="left" valign="top" width="50%"><a href="web/sitemap.xml"><code>sitem<wbr>ap.<wbr>xml</code></a></td></tr>
</tbody></table>

</details>

<details>
<summary><strong>🗂️ Сохранённые адреса завершённых потоков · 12 обработчиков</strong></summary>

<table width="100%"><thead><tr><th width="330" align="left">Файл</th><th width="670" align="left">Текущее пове<wbr>дение</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><a href="web/register.php"><code>regis<wbr>ter.<wbr>php</code></a></td><td align="left" valign="top" width="67%">Ответ 403; при<wbr>кладная опе<wbr>рация не запу<wbr>скается.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="web/search-init.php"><code>search-<wbr>init.<wbr>php</code></a></td><td align="left" valign="top" width="67%">Ответ 403; при<wbr>кладная опе<wbr>рация не запу<wbr>скается.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="web/process.php"><code>proce<wbr>ss.<wbr>php</code></a></td><td align="left" valign="top" width="67%">Ответ 403; при<wbr>кладная опе<wbr>рация не запу<wbr>скается.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="web/process-payment.php"><code>proce<wbr>ss-<wbr>payme<wbr>nt.<wbr>php</code></a></td><td align="left" valign="top" width="67%">Ответ 403; при<wbr>кладная опе<wbr>рация не запу<wbr>скается.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="web/payment-process.php"><code>payme<wbr>nt-<wbr>proce<wbr>ss.<wbr>php</code></a></td><td align="left" valign="top" width="67%">Ответ 403; при<wbr>кладная опе<wbr>рация не запу<wbr>скается.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="web/payment-result.php"><code>payme<wbr>nt-<wbr>result.<wbr>php</code></a></td><td align="left" valign="top" width="67%">Ответ 403; при<wbr>кладная опе<wbr>рация не запу<wbr>скается.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="web/payment-choice.php"><code>payme<wbr>nt-<wbr>choice.<wbr>php</code></a></td><td align="left" valign="top" width="67%">Ответ 403; при<wbr>кладная опе<wbr>рация не запу<wbr>скается.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="web/payment-guest.php"><code>payme<wbr>nt-<wbr>guest.<wbr>php</code></a></td><td align="left" valign="top" width="67%">Ответ 403; при<wbr>кладная опе<wbr>рация не запу<wbr>скается.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="web/payment-success.php"><code>payme<wbr>nt-<wbr>succe<wbr>ss.<wbr>php</code></a></td><td align="left" valign="top" width="67%">Ответ 403; при<wbr>кладная опе<wbr>рация не запу<wbr>скается.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="web/payment-fail.php"><code>payme<wbr>nt-<wbr>fail.<wbr>php</code></a></td><td align="left" valign="top" width="67%">Ответ 403; при<wbr>кладная опе<wbr>рация не запу<wbr>скается.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="web/maintenance-preview.php"><code>maint<wbr>enanc<wbr>e-<wbr>previ<wbr>ew.<wbr>php</code></a></td><td align="left" valign="top" width="67%">Ответ 403; при<wbr>кладная опе<wbr>рация не запу<wbr>скается.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="web/api/process-prompts.php"><code>api/<wbr>proce<wbr>ss-<wbr>promp<wbr>ts.<wbr>php</code></a></td><td align="left" valign="top" width="67%">Ответ 403; при<wbr>кладная опе<wbr>рация не запу<wbr>скается.</td></tr>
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

<table width="100%"><thead><tr><th width="250" align="left">Модуль</th><th width="250" align="left">Что досту<wbr>пно</th><th width="500" align="left">Исхо<wbr>дник</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%">Отчёты</td><td align="left" valign="top" width="25%">Собс<wbr>твенные карто<wbr>чки,<wbr> статусы,<wbr> коли<wbr>чество и постра<wbr>ничный про<wbr>смотр.</td><td align="left" valign="top" width="50%"><a href="web/user-dashboard.php"><code>user-<wbr>dashb<wbr>oard.<wbr>php</code></a></td></tr>
<tr><td align="left" valign="top" width="25%">История оплат</td><td align="left" valign="top" width="25%">Суммы,<wbr> даты,<wbr> статусы и свя<wbr>занные про<wbr>верки.</td><td align="left" valign="top" width="50%"><a href="web/user-dashboard-payments.php"><code>user-<wbr>dashb<wbr>oard-<wbr>payme<wbr>nts.<wbr>php</code></a></td></tr>
<tr><td align="left" valign="top" width="25%">Профиль</td><td align="left" valign="top" width="25%">Конта<wbr>кты,<wbr> пароль и отде<wbr>льное окно уда<wbr>ления акка<wbr>унта.</td><td align="left" valign="top" width="50%"><a href="web/user-dashboard-profile.php"><code>user-<wbr>dashb<wbr>oard-<wbr>profi<wbr>le.<wbr>php</code></a></td></tr>
<tr><td align="left" valign="top" width="25%">История входов</td><td align="left" valign="top" width="25%">Дата,<wbr> дей<wbr>ствие,<wbr> IP и све<wbr>дения об устрой<wbr>стве.</td><td align="left" valign="top" width="50%"><a href="web/user-dashboard-logs.php"><code>user-<wbr>dashb<wbr>oard-<wbr>logs.<wbr>php</code></a></td></tr>
<tr><td align="left" valign="top" width="25%">Подде<wbr>ржка</td><td align="left" valign="top" width="25%">Список обра<wbr>щений,<wbr> карто<wbr>чка,<wbr> прио<wbr>ритет,<wbr> соо<wbr>бщения и форма ответа.</td><td align="left" valign="top" width="50%"><a href="web/support.php"><code>suppo<wbr>rt.<wbr>php</code></a></td></tr>
<tr><td align="left" valign="top" width="25%">Карто<wbr>чка отчёта</td><td align="left" valign="top" width="25%">Пять разде<wbr>лов,<wbr> исто<wbr>чники,<wbr> дата и состо<wbr>яния гото<wbr>вности.</td><td align="left" valign="top" width="50%"><a href="web/report.php"><code>report.<wbr>php</code></a></td></tr>
<tr><td align="left" valign="top" width="25%">Выход</td><td align="left" valign="top" width="25%">Подтве<wbr>рждение,<wbr> сохра<wbr>нение сессии при <code>GET</code> и заве<wbr>ршение через <code>POST</code>.</td><td align="left" valign="top" width="50%"><a href="web/logout.php"><code>logout.<wbr>php</code></a></td></tr>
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

<table width="100%"><thead><tr><th width="250" align="left">Раздел</th><th width="250" align="left">Назна<wbr>чение</th><th width="500" align="left">Исхо<wbr>дник</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%">Обзор</td><td align="left" valign="top" width="25%">Периоды день/неделя/месяц/квартал/год,<wbr> пока<wbr>затели,<wbr> графики и заметки.</td><td align="left" valign="top" width="50%"><a href="web/admin-dashboard.php"><code>admin-<wbr>dashb<wbr>oard.<wbr>php</code></a></td></tr>
<tr><td align="left" valign="top" width="25%">Отчёты</td><td align="left" valign="top" width="25%">Поиск,<wbr> статус,<wbr> даты,<wbr> список,<wbr> карто<wbr>чка и дей<wbr>ствия строк.</td><td align="left" valign="top" width="50%"><a href="web/admin-reports.php"><code>admin-<wbr>repor<wbr>ts.<wbr>php</code></a></td></tr>
<tr><td align="left" valign="top" width="25%">Реда<wbr>ктор отчёта</td><td align="left" valign="top" width="25%">Исхо<wbr>дный запрос и пять отде<wbr>льных резу<wbr>льтатов.</td><td align="left" valign="top" width="50%"><a href="web/admin-report-view.php"><code>admin-<wbr>report-<wbr>view.<wbr>php</code></a></td></tr>
<tr><td align="left" valign="top" width="25%">Клиенты</td><td align="left" valign="top" width="25%">Таблица,<wbr> поиск,<wbr> формы акка<wbr>унта и окно про<wbr>смотра.</td><td align="left" valign="top" width="50%"><a href="web/admin-users.php"><code>admin-<wbr>users.<wbr>php</code></a></td></tr>
<tr><td align="left" valign="top" width="25%">Реги<wbr>страции</td><td align="left" valign="top" width="25%">Все записи,<wbr> сегодня,<wbr> неделя и месяц.</td><td align="left" valign="top" width="50%"><a href="web/admin-logs.php"><code>admin-<wbr>logs.<wbr>php</code></a></td></tr>
<tr><td align="left" valign="top" width="25%">Стра<wbr>ницы</td><td align="left" valign="top" width="25%">Список,<wbr> форма,<wbr> адрес,<wbr> мета<wbr>данные и статус публи<wbr>кации.</td><td align="left" valign="top" width="50%"><a href="web/admin-pages.php"><code>admin-<wbr>pages.<wbr>php</code></a></td></tr>
<tr><td align="left" valign="top" width="25%">Шаблоны</td><td align="left" valign="top" width="25%">Наборы из пяти полей,<wbr> список и форма.</td><td align="left" valign="top" width="50%"><a href="web/admin-prompts.php"><code>admin-<wbr>promp<wbr>ts.<wbr>php</code></a></td></tr>
<tr><td align="left" valign="top" width="25%">Инфо<wbr>рма<wbr>ционные блоки</td><td align="left" valign="top" width="25%">Четыре позиции,<wbr> соде<wbr>ржимое,<wbr> акти<wbr>вность и пре<wbr>дпро<wbr>смотр.</td><td align="left" valign="top" width="50%"><a href="web/admin-ads.php"><code>admin-<wbr>ads.<wbr>php</code></a></td></tr>
<tr><td align="left" valign="top" width="25%">Почта</td><td align="left" valign="top" width="25%">Осно<wbr>вная форма пара<wbr>метров отпра<wbr>вителя и отде<wbr>льная тесто<wbr>вая форма.</td><td align="left" valign="top" width="50%"><a href="web/admin-smtp-settings.php"><code>admin-<wbr>smtp-<wbr>setti<wbr>ngs.<wbr>php</code></a></td></tr>
<tr><td align="left" valign="top" width="25%">Расчёты</td><td align="left" valign="top" width="25%">Форма пара<wbr>метров и таблица истории тра<wbr>нзакций.</td><td align="left" valign="top" width="50%"><a href="web/admin-payment.php"><code>admin-<wbr>payme<wbr>nt.<wbr>php</code></a></td></tr>
<tr><td align="left" valign="top" width="25%">Мета<wbr>данные</td><td align="left" valign="top" width="25%">Вкладки мета<wbr>данных,<wbr> robots.<wbr>txt и .htacc<wbr>ess.</td><td align="left" valign="top" width="50%"><a href="web/admin-seo-settings.php"><code>admin-<wbr>seo-<wbr>setti<wbr>ngs.<wbr>php</code></a></td></tr>
<tr><td align="left" valign="top" width="25%">Карта сайта</td><td align="left" valign="top" width="25%">Обзор вклю<wbr>чённых публи<wbr>чных адресов и XML.</td><td align="left" valign="top" width="50%"><a href="web/admin-sitemap.php"><code>admin-<wbr>sitem<wbr>ap.<wbr>php</code></a></td></tr>
<tr><td align="left" valign="top" width="25%">Обслу<wbr>живание</td><td align="left" valign="top" width="25%">Пара<wbr>метры текста,<wbr> времени и види<wbr>мости стра<wbr>ницы.</td><td align="left" valign="top" width="50%"><a href="web/admin-maintenance.php"><code>admin-<wbr>maint<wbr>enanc<wbr>e.<wbr>php</code></a></td></tr>
<tr><td align="left" valign="top" width="25%">Запросы</td><td align="left" valign="top" width="25%">Период,<wbr> поиск,<wbr> тип,<wbr> детали записи и сводные пока<wbr>затели.</td><td align="left" valign="top" width="50%"><a href="web/admin-security.php"><code>admin-<wbr>secur<wbr>ity.<wbr>php</code></a></td></tr>
<tr><td align="left" valign="top" width="25%">Конт<wbr>роль файлов</td><td align="left" valign="top" width="25%">Сохра<wbr>нённые мета<wbr>данные снимков и формы сра<wbr>внения/очистки.</td><td align="left" valign="top" width="50%"><a href="web/admin-antivirus.php"><code>admin-<wbr>antiv<wbr>irus.<wbr>php</code></a></td></tr>
<tr><td align="left" valign="top" width="25%">Обра<wbr>щения</td><td align="left" valign="top" width="25%">Список,<wbr> фильтры,<wbr> карто<wbr>чка,<wbr> статус,<wbr> прио<wbr>ритет и пере<wbr>писка.</td><td align="left" valign="top" width="50%"><a href="web/admin-tickets.php"><code>admin-<wbr>ticke<wbr>ts.<wbr>php</code></a></td></tr>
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

<table width="100%"><thead><tr><th width="250" align="left">Компо<wbr>нент</th><th width="250" align="left">Задача</th><th width="500" align="left">Распо<wbr>ложение</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%">Внешняя конфи<wbr>гурация</td><td align="left" valign="top" width="25%">Подклю<wbr>чение и адрес уста<wbr>новки без при<wbr>вязки к серве<wbr>рному имени базы.</td><td align="left" valign="top" width="50%"><a href="web/includes/config.php"><code>web/<wbr>inclu<wbr>des/<wbr>config.<wbr>php</code></a></td></tr>
<tr><td align="left" valign="top" width="25%">Общие огра<wbr>ничения</td><td align="left" valign="top" width="25%">Сессия,<wbr> роль,<wbr> при<wbr>надле<wbr>жность,<wbr> CSRF,<wbr> заго<wbr>ловки и разре<wbr>шённый HTML.</td><td align="left" valign="top" width="50%"><a href="web/includes/portfolio.php"><code>web/<wbr>inclu<wbr>des/<wbr>portf<wbr>olio.<wbr>php</code></a></td></tr>
<tr><td align="left" valign="top" width="25%">Общие пре<wbr>дста<wbr>вления</td><td align="left" valign="top" width="25%">Шапки,<wbr> меню,<wbr> подвал,<wbr> панель адми<wbr>нистра<wbr>тора и блок разра<wbr>ботчика.</td><td align="left" valign="top" width="50%"><a href="web/includes/"><code>web/<wbr>inclu<wbr>des/</code></a></td></tr>
<tr><td align="left" valign="top" width="25%">JSON-состо<wbr>яние</td><td align="left" valign="top" width="25%">Статус,<wbr> текущий шаг и соо<wbr>бщение состо<wbr>яния досту<wbr>пного отчёта.</td><td align="left" valign="top" width="50%"><a href="web/api/check-progress.php"><code>web/<wbr>api/<wbr>check-<wbr>progr<wbr>ess.<wbr>php</code></a></td></tr>
<tr><td align="left" valign="top" width="25%">Клие<wbr>нтский Java<wbr>Script</td><td align="left" valign="top" width="25%">Вкладки,<wbr> графики,<wbr> выбор роли,<wbr> поиск в табли<wbr>цах и окна.</td><td align="left" valign="top" width="50%"><a href="web/js/"><code>web/<wbr>js/</code></a></td></tr>
<tr><td align="left" valign="top" width="25%">Лока<wbr>льные библи<wbr>отеки</td><td align="left" valign="top" width="25%">Boots<wbr>trap,<wbr> Chart.<wbr>js,<wbr> Font Awesome и шрифты.</td><td align="left" valign="top" width="50%"><a href="web/assets/vendor/"><code>web/<wbr>assets/<wbr>vendor/</code></a></td></tr>
<tr><td align="left" valign="top" width="25%">Уста<wbr>новка и сопро<wbr>вожде<wbr>ние</td><td align="left" valign="top" width="25%">Импорт,<wbr> про<wbr>верка окру<wbr>жения,<wbr> HTTP-контра<wbr>кты и ката<wbr>логи.</td><td align="left" valign="top" width="50%"><a href="tools/"><code>tools/</code></a></td></tr>
</tbody></table>

<details>
<summary><strong>🌐 Все JSON-обработчики · 2 записи</strong></summary>

<table width="100%"><thead><tr><th width="250" align="left">Обра<wbr>ботчик</th><th width="250" align="left">Вход и доступ</th><th width="500" align="left">Ответ</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%">GET <code>/api/<wbr>check-<wbr>progr<wbr>ess.<wbr>php?<wbr>id=<wbr>…</code></td><td align="left" valign="top" width="25%">32-значный иде<wbr>нти<wbr>фикатор; сессия и доступ к отчёту.</td><td align="left" valign="top" width="50%">JSON: <code>status</code>,<wbr> <code>curre<wbr>nt_<wbr>step</code>,<wbr> <code>error</code>;401/<wbr>403/<wbr>404 при отказе.</td></tr>
<tr><td align="left" valign="top" width="25%">POST <code>/api/<wbr>proce<wbr>ss-<wbr>promp<wbr>ts.<wbr>php</code></td><td align="left" valign="top" width="25%">Сохра<wbr>нённый адрес гене<wbr>рации.</td><td align="left" valign="top" width="50%">JSON 403; внешний вызов не выпо<wbr>лняется.</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>🧰 Инструменты сопровождения</strong></summary>

<table width="100%"><thead><tr><th width="330" align="left">Инстру<wbr>мент</th><th width="670" align="left">Резу<wbr>льтат</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><a href="tools/import-demo.py"><code>tools/<wbr>import-<wbr>demo.<wbr>py</code></a></td><td align="left" valign="top" width="67%">Про<wbr>верка пустой базы и полный импорт 17 таблиц с контро<wbr>лем записей.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="tools/check-environment.php"><code>tools/<wbr>check-<wbr>envir<wbr>onmen<wbr>t.<wbr>php</code></a></td><td align="left" valign="top" width="67%">Расши<wbr>рения PHP,<wbr> чтение стру<wbr>ктуры и коли<wbr>чества записей.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="tools/check-configuration.php"><code>tools/<wbr>check-<wbr>confi<wbr>gurat<wbr>ion.<wbr>php</code></a></td><td align="left" valign="top" width="67%">Допу<wbr>стимые и оши<wbr>бочные внешние конфиги без обра<wbr>щения к базе.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="tools/smoke.py"><code>tools/<wbr>smoke.<wbr>py</code></a></td><td align="left" valign="top" width="67%">Публи<wbr>чные стра<wbr>ницы,<wbr> роли,<wbr> при<wbr>надле<wbr>жность,<wbr> формы входа/выхода и закры<wbr>тые пути.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="tools/catalog.py"><code>tools/<wbr>catal<wbr>og.<wbr>py</code></a></td><td align="left" valign="top" width="67%">Полный состав,<wbr> ката<wbr>логи и контро<wbr>льные суммы выпуска.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="tools/build-diagrams.py"><code>tools/<wbr>build-<wbr>diagr<wbr>ams.<wbr>py</code></a></td><td align="left" valign="top" width="67%">Пять лока<wbr>льных SVG-схем.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="tools/check-docs.py"><code>tools/<wbr>check-<wbr>docs.<wbr>py</code></a></td><td align="left" valign="top" width="67%">Ссылки,<wbr> изо<wbr>бра<wbr>жения,<wbr> разделы,<wbr> инве<wbr>нта<wbr>ризация и контро<wbr>льные суммы.</td></tr>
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
<tr><td align="left" valign="top" width="33%">PHP</td><td align="left" valign="top" width="67%">8.3 · про<wbr>верено 8.3.6. Серве<wbr>рное при<wbr>ложение и CLI.</td></tr>
<tr><td align="left" valign="top" width="33%">MySQL</td><td align="left" valign="top" width="67%">8.0 · про<wbr>верено 8.<wbr>0.<wbr>46. 17 таблиц,<wbr> InnoDB,<wbr> utf8mb4 и подго<wbr>товле<wbr>нные запросы.</td></tr>
<tr><td align="left" valign="top" width="33%">mysqli / mysqlnd</td><td align="left" valign="top" width="67%">Расши<wbr>рение PHP. Запросы и полу<wbr>чение резу<wbr>льтатов.</td></tr>
<tr><td align="left" valign="top" width="33%">DOM / mbstr<wbr>ing</td><td align="left" valign="top" width="67%">Расши<wbr>рения PHP. Огра<wbr>ничение HTML и работа с UTF-8.</td></tr>
<tr><td align="left" valign="top" width="33%">session / JSON / filter / hash</td><td align="left" valign="top" width="67%">Расши<wbr>рения PHP. Сессии,<wbr> форматы и контро<wbr>льные суммы.</td></tr>
<tr><td align="left" valign="top" width="33%">Nginx / PHP-<wbr>FPM</td><td align="left" valign="top" width="67%">Nginx 1.30.6 в исхо<wbr>дной уста<wbr>новке. Статика,<wbr> закры<wbr>тые пути и выпо<wbr>лнение PHP.</td></tr>
<tr><td align="left" valign="top" width="33%">HTML5 / CSS3 / Java<wbr>Script</td><td align="left" valign="top" width="67%">Браузер. Ада<wbr>птивные стра<wbr>ницы,<wbr> формы,<wbr> вкладки и окна.</td></tr>
<tr><td align="left" valign="top" width="33%">Boots<wbr>trap</td><td align="left" valign="top" width="67%">5.3.8. Стили и брау<wbr>зерные компо<wbr>ненты.</td></tr>
<tr><td align="left" valign="top" width="33%">Chart.<wbr>js</td><td align="left" valign="top" width="67%">4.5.1. Графики адми<wbr>нистра<wbr>тивной панели.</td></tr>
<tr><td align="left" valign="top" width="33%">Font Awesome Free</td><td align="left" valign="top" width="67%">6.7.2. Лока<wbr>льные иконки и шрифты.</td></tr>
<tr><td align="left" valign="top" width="33%">Linux</td><td align="left" valign="top" width="67%">Серве<wbr>рное окру<wbr>жение. Права файлов и службы PHP-<wbr>FPM.</td></tr>
<tr><td align="left" valign="top" width="33%">Python</td><td align="left" valign="top" width="67%">3.12 для инстру<wbr>ментов. Импорт,<wbr> ката<wbr>логи<wbr>зация и про<wbr>верка доку<wbr>мента<wbr>ции.</td></tr>
<tr><td align="left" valign="top" width="33%">Node.<wbr>js</td><td align="left" valign="top" width="67%">24 для про<wbr>верок. Синта<wbr>ксис Java<wbr>Script.</td></tr>
<tr><td align="left" valign="top" width="33%">Git / GitHub Actions</td><td align="left" valign="top" width="67%">Исхо<wbr>дники и авто<wbr>мати<wbr>ческие про<wbr>верки. PHP,<wbr> доку<wbr>менты и импорт SQL в изо<wbr>лиро<wbr>ванную MySQL.</td></tr>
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

<table width="100%"><thead><tr><th width="250" align="left">Таблица</th><th width="250" align="left">Сто<wbr>лбцов / записей</th><th width="500" align="left">Назна<wbr>чение</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%"><code>ad_<wbr>blocks</code></td><td align="left" valign="top" width="25%">6 / 4</td><td align="left" valign="top" width="50%">Инфо<wbr>рма<wbr>ционные блоки</td></tr>
<tr><td align="left" valign="top" width="25%"><code>admin_<wbr>notes</code></td><td align="left" valign="top" width="25%">6 / 6</td><td align="left" valign="top" width="50%">Заметки адми<wbr>нистра<wbr>тора</td></tr>
<tr><td align="left" valign="top" width="25%"><code>auth_<wbr>logs</code></td><td align="left" valign="top" width="25%">6 / 36</td><td align="left" valign="top" width="50%">История входов</td></tr>
<tr><td align="left" valign="top" width="25%"><code>file_<wbr>snaps<wbr>hots</code></td><td align="left" valign="top" width="25%">6 / 12</td><td align="left" valign="top" width="50%">Мета<wbr>данные снимков</td></tr>
<tr><td align="left" valign="top" width="25%"><code>maint<wbr>enanc<wbr>e_<wbr>setti<wbr>ngs</code></td><td align="left" valign="top" width="25%">9 / 1</td><td align="left" valign="top" width="50%">Обслу<wbr>живание</td></tr>
<tr><td align="left" valign="top" width="25%"><code>meta_<wbr>setti<wbr>ngs</code></td><td align="left" valign="top" width="25%">7 / 1</td><td align="left" valign="top" width="50%">Мета<wbr>данные главной</td></tr>
<tr><td align="left" valign="top" width="25%"><code>pages</code></td><td align="left" valign="top" width="25%">10 / 4</td><td align="left" valign="top" width="50%">Стра<wbr>ницы и черно<wbr>вик</td></tr>
<tr><td align="left" valign="top" width="25%"><code>payme<wbr>nt_<wbr>setti<wbr>ngs</code></td><td align="left" valign="top" width="25%">12 / 1</td><td align="left" valign="top" width="50%">Пара<wbr>метры расчё<wbr>тов</td></tr>
<tr><td align="left" valign="top" width="25%"><code>payme<wbr>nt_<wbr>trans<wbr>actio<wbr>ns</code></td><td align="left" valign="top" width="25%">15 / 36</td><td align="left" valign="top" width="50%">История оплат</td></tr>
<tr><td align="left" valign="top" width="25%"><code>prompts</code></td><td align="left" valign="top" width="25%">10 / 3</td><td align="left" valign="top" width="50%">Шаблоны пяти разде<wbr>лов</td></tr>
<tr><td align="left" valign="top" width="25%"><code>reports</code></td><td align="left" valign="top" width="25%">22 / 38</td><td align="left" valign="top" width="50%">Отчёты и рекви<wbr>зиты</td></tr>
<tr><td align="left" valign="top" width="25%"><code>reque<wbr>st_<wbr>logs</code></td><td align="left" valign="top" width="25%">10 / 72</td><td align="left" valign="top" width="50%">История запро<wbr>сов</td></tr>
<tr><td align="left" valign="top" width="25%"><code>smtp_<wbr>setti<wbr>ngs</code></td><td align="left" valign="top" width="25%">9 / 1</td><td align="left" valign="top" width="50%">Пара<wbr>метры почты</td></tr>
<tr><td align="left" valign="top" width="25%"><code>ticket_<wbr>replies</code></td><td align="left" valign="top" width="25%">6 / 32</td><td align="left" valign="top" width="50%">Соо<wbr>бщения обра<wbr>щений</td></tr>
<tr><td align="left" valign="top" width="25%"><code>tickets</code></td><td align="left" valign="top" width="25%">13 / 12</td><td align="left" valign="top" width="50%">Обра<wbr>щения</td></tr>
<tr><td align="left" valign="top" width="25%"><code>user_<wbr>activ<wbr>ity</code></td><td align="left" valign="top" width="25%">7 / 0</td><td align="left" valign="top" width="50%">Стру<wbr>ктура акти<wbr>вности</td></tr>
<tr><td align="left" valign="top" width="25%"><code>users</code></td><td align="left" valign="top" width="25%">11 / 12</td><td align="left" valign="top" width="50%">Поль<wbr>зова<wbr>тели</td></tr>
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
