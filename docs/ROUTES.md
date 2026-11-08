# HTTP-обработчики

Права и режим доступа определены в [README](../README.md#overview). Вход и выход принимают <code>POST</code> с защитным кодом; остальные изменяющие запросы отклоняются общим серверным ограничением.


<table width="100%"><thead><tr><th align="left" width="220">Адрес</th><th align="left" width="250">Доступ</th><th align="left" width="330">Назначение</th><th align="left" width="200">Исходник</th></tr></thead><tbody>
<tr><td><code>/admin-ads.php</code></td><td>Администратор</td><td>Четыре позиции, содержимое, активность и предпросмотр.</td><td><a href="../web/admin-ads.php"><code>admin-ads.php</code></a></td></tr>
<tr><td><code>/admin-antivirus.php</code></td><td>Администратор</td><td>Сохранённые метаданные снимков и формы сравнения/очистки.</td><td><a href="../web/admin-antivirus.php"><code>admin-antivirus.php</code></a></td></tr>
<tr><td><code>/admin-dashboard.php</code></td><td>Администратор</td><td>Периоды день/неделя/месяц/квартал/год, показатели, графики и заметки.</td><td><a href="../web/admin-dashboard.php"><code>admin-dashboard.php</code></a></td></tr>
<tr><td><code>/admin-logs.php</code></td><td>Администратор</td><td>Все записи, сегодня, неделя и месяц.</td><td><a href="../web/admin-logs.php"><code>admin-logs.php</code></a></td></tr>
<tr><td><code>/admin-maintenance.php</code></td><td>Администратор</td><td>Параметры текста, времени и видимости страницы.</td><td><a href="../web/admin-maintenance.php"><code>admin-maintenance.php</code></a></td></tr>
<tr><td><code>/admin-pages.php</code></td><td>Администратор</td><td>Список, форма, адрес, метаданные и статус публикации.</td><td><a href="../web/admin-pages.php"><code>admin-pages.php</code></a></td></tr>
<tr><td><code>/admin-payment.php</code></td><td>Администратор</td><td>Форма параметров и таблица истории транзакций.</td><td><a href="../web/admin-payment.php"><code>admin-payment.php</code></a></td></tr>
<tr><td><code>/admin-prompts.php</code></td><td>Администратор</td><td>Наборы из пяти полей, список и форма.</td><td><a href="../web/admin-prompts.php"><code>admin-prompts.php</code></a></td></tr>
<tr><td><code>/admin-report-view.php</code></td><td>Администратор</td><td>Исходный запрос и пять отдельных результатов.</td><td><a href="../web/admin-report-view.php"><code>admin-report-view.php</code></a></td></tr>
<tr><td><code>/admin-reports.php</code></td><td>Администратор</td><td>Поиск, статус, даты, список, карточка и действия строк.</td><td><a href="../web/admin-reports.php"><code>admin-reports.php</code></a></td></tr>
<tr><td><code>/admin-security.php</code></td><td>Администратор</td><td>Период, поиск, тип, детали записи и сводные показатели.</td><td><a href="../web/admin-security.php"><code>admin-security.php</code></a></td></tr>
<tr><td><code>/admin-seo-settings.php</code></td><td>Администратор</td><td>Вкладки метаданных, robots.txt и .htaccess.</td><td><a href="../web/admin-seo-settings.php"><code>admin-seo-settings.php</code></a></td></tr>
<tr><td><code>/admin-sitemap.php</code></td><td>Администратор</td><td>Обзор включённых публичных адресов и XML.</td><td><a href="../web/admin-sitemap.php"><code>admin-sitemap.php</code></a></td></tr>
<tr><td><code>/admin-smtp-settings.php</code></td><td>Администратор</td><td>Основная форма параметров отправителя и отдельная тестовая форма.</td><td><a href="../web/admin-smtp-settings.php"><code>admin-smtp-settings.php</code></a></td></tr>
<tr><td><code>/admin-tickets.php</code></td><td>Администратор</td><td>Список, фильтры, карточка, статус, приоритет и переписка.</td><td><a href="../web/admin-tickets.php"><code>admin-tickets.php</code></a></td></tr>
<tr><td><code>/admin-users.php</code></td><td>Администратор</td><td>Таблица, поиск, формы аккаунта и окно просмотра.</td><td><a href="../web/admin-users.php"><code>admin-users.php</code></a></td></tr>
<tr><td><code>/faq.php</code></td><td>Посетитель</td><td>Семь раскрывающихся ответов.</td><td><a href="../web/faq.php"><code>faq.php</code></a></td></tr>
<tr><td><code>/how-it-works.php</code></td><td>Посетитель</td><td>Три шага: поиск, отчёт и история.</td><td><a href="../web/how-it-works.php"><code>how-it-works.php</code></a></td></tr>
<tr><td><code>/index.php</code></td><td>Посетитель</td><td>Поиск, примеры, направления проверки, показатели и порядок работы.</td><td><a href="../web/index.php"><code>index.php</code></a></td></tr>
<tr><td><code>/login.php</code></td><td>Посетитель</td><td>Выбор двух клиентских профилей и администратора.</td><td><a href="../web/login.php"><code>login.php</code></a></td></tr>
<tr><td><code>/logout.php</code></td><td>Авторизованная роль</td><td>GET:подтверждение;POST:завершение сессии</td><td><a href="../web/logout.php"><code>logout.php</code></a></td></tr>
<tr><td><code>/maintenance-preview.php</code></td><td>Посетитель / клиент / администратор</td><td>403 — завершённый поток</td><td><a href="../web/maintenance-preview.php"><code>maintenance-preview.php</code></a></td></tr>
<tr><td><code>/maintenance.php</code></td><td>Посетитель</td><td>Отдельный экран с параметрами из базы.</td><td><a href="../web/maintenance.php"><code>maintenance.php</code></a></td></tr>
<tr><td><code>/page.php</code></td><td>Посетитель</td><td>О проекте, демонстрационные данные и поддержка; черновик закрыт.</td><td><a href="../web/page.php"><code>page.php</code></a></td></tr>
<tr><td><code>/payment-choice.php</code></td><td>Посетитель / клиент / администратор</td><td>403 — завершённый поток</td><td><a href="../web/payment-choice.php"><code>payment-choice.php</code></a></td></tr>
<tr><td><code>/payment-fail.php</code></td><td>Посетитель / клиент / администратор</td><td>403 — завершённый поток</td><td><a href="../web/payment-fail.php"><code>payment-fail.php</code></a></td></tr>
<tr><td><code>/payment-guest.php</code></td><td>Посетитель / клиент / администратор</td><td>403 — завершённый поток</td><td><a href="../web/payment-guest.php"><code>payment-guest.php</code></a></td></tr>
<tr><td><code>/payment-process.php</code></td><td>Посетитель / клиент / администратор</td><td>403 — завершённый поток</td><td><a href="../web/payment-process.php"><code>payment-process.php</code></a></td></tr>
<tr><td><code>/payment-result.php</code></td><td>Посетитель / клиент / администратор</td><td>403 — завершённый поток</td><td><a href="../web/payment-result.php"><code>payment-result.php</code></a></td></tr>
<tr><td><code>/payment-success.php</code></td><td>Посетитель / клиент / администратор</td><td>403 — завершённый поток</td><td><a href="../web/payment-success.php"><code>payment-success.php</code></a></td></tr>
<tr><td><code>/process-payment.php</code></td><td>Посетитель / клиент / администратор</td><td>403 — завершённый поток</td><td><a href="../web/process-payment.php"><code>process-payment.php</code></a></td></tr>
<tr><td><code>/process.php</code></td><td>Посетитель / клиент / администратор</td><td>403 — завершённый поток</td><td><a href="../web/process.php"><code>process.php</code></a></td></tr>
<tr><td><code>/register.php</code></td><td>Посетитель / клиент / администратор</td><td>403 — завершённый поток</td><td><a href="../web/register.php"><code>register.php</code></a></td></tr>
<tr><td><code>/report.php</code></td><td>Публичный пример / владелец / администратор</td><td>Доступный отчёт или 404/403</td><td><a href="../web/report.php"><code>report.php</code></a></td></tr>
<tr><td><code>/search-init.php</code></td><td>Посетитель / клиент / администратор</td><td>403 — завершённый поток</td><td><a href="../web/search-init.php"><code>search-init.php</code></a></td></tr>
<tr><td><code>/search.php</code></td><td>Посетитель</td><td>Компания, ИНН, ОГРН или сайт; карточки результатов и пустая выдача.</td><td><a href="../web/search.php"><code>search.php</code></a></td></tr>
<tr><td><code>/services.php</code></td><td>Посетитель</td><td>Карточки возможностей и переходы к примерам и кабинету.</td><td><a href="../web/services.php"><code>services.php</code></a></td></tr>
<tr><td><code>/support.php</code></td><td>Клиент</td><td>Собственный кабинет или обращения</td><td><a href="../web/support.php"><code>support.php</code></a></td></tr>
<tr><td><code>/user-dashboard-logs.php</code></td><td>Внутренний компонент</td><td>404 при прямом запросе; подключается вкладкой кабинета</td><td><a href="../web/user-dashboard-logs.php"><code>user-dashboard-logs.php</code></a></td></tr>
<tr><td><code>/user-dashboard-payments.php</code></td><td>Внутренний компонент</td><td>404 при прямом запросе; подключается вкладкой кабинета</td><td><a href="../web/user-dashboard-payments.php"><code>user-dashboard-payments.php</code></a></td></tr>
<tr><td><code>/user-dashboard-profile.php</code></td><td>Внутренний компонент</td><td>404 при прямом запросе; подключается вкладкой кабинета</td><td><a href="../web/user-dashboard-profile.php"><code>user-dashboard-profile.php</code></a></td></tr>
<tr><td><code>/user-dashboard-reports.php</code></td><td>Внутренний компонент</td><td>404 при прямом запросе; подключается вкладкой кабинета</td><td><a href="../web/user-dashboard-reports.php"><code>user-dashboard-reports.php</code></a></td></tr>
<tr><td><code>/user-dashboard.php</code></td><td>Клиент</td><td>Собственный кабинет или обращения</td><td><a href="../web/user-dashboard.php"><code>user-dashboard.php</code></a></td></tr>
</tbody></table>

## Дополнительные адреса

<table width="100%"><thead><tr><th align="left" width="330">Адрес</th><th align="left" width="670">Поведение</th></tr></thead><tbody>
<tr><td><code>/</code></td><td>Главная</td></tr>
<tr><td><code>/logout</code></td><td>Совместимый адрес logout.php с сохранением метода <code>POST</code></td></tr>
<tr><td><code>/admin/</code></td><td>Перенаправление в административную панель после проверки входа</td></tr>
<tr><td><code>/api/check-progress.php?id=…</code></td><td>JSON состояния доступного отчёта</td></tr>
<tr><td><code>/api/process-prompts.php</code></td><td>JSON 403</td></tr>
<tr><td><code>/page.php?slug=…</code></td><td>Только опубликованные страницы</td></tr>
<tr><td><code>/user-dashboard.php?tab=…</code></td><td>reports / payments / profile / logs</td></tr>
</tbody></table>

## Вложенные вкладки и формы

Полный перечень полей, действий и колонок приведён в [UI_MAP.md](UI_MAP.md). Сведения совпадают с картой 51 состояния интерфейса, а полный перечень исходников — с [FILE_CATALOG.md](FILE_CATALOG.md).
