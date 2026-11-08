# База данных

MySQL 8.0 · 17 таблиц · 165 столбцов · 4 внешних ключа SQL. Дамп содержит 271 демонстрационную запись. Полная структура — [schema.sql](../database/schema.sql), данные и структура — [demo.sql](../database/demo.sql).


<details>
<summary><strong><code>ad_blocks</code> · 6 столбцов · 4 записей</strong></summary>

Информационные и рекламные блоки страниц.

<table width="100%"><thead><tr><th align="left" width="330">Столбец</th><th align="left" width="670">Определение</th></tr></thead><tbody>
<tr><td><code>id</code></td><td><code>int NOT NULL AUTO_INCREMENT</code></td></tr>
<tr><td><code>block_number</code></td><td><code>int NOT NULL</code></td></tr>
<tr><td><code>ad_code</code></td><td><code>text</code></td></tr>
<tr><td><code>is_active</code></td><td><code>tinyint(1) DEFAULT &#x27;1&#x27;</code></td></tr>
<tr><td><code>created_at</code></td><td><code>timestamp NULL DEFAULT CURRENT_TIMESTAMP</code></td></tr>
<tr><td><code>updated_at</code></td><td><code>timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP</code></td></tr>
</tbody></table>

</details>

<details>
<summary><strong><code>admin_notes</code> · 6 столбцов · 6 записей</strong></summary>

Заметки и задачи администратора.

<table width="100%"><thead><tr><th align="left" width="330">Столбец</th><th align="left" width="670">Определение</th></tr></thead><tbody>
<tr><td><code>id</code></td><td><code>int NOT NULL AUTO_INCREMENT</code></td></tr>
<tr><td><code>admin_id</code></td><td><code>int NOT NULL</code></td></tr>
<tr><td><code>note_text</code></td><td><code>text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL</code></td></tr>
<tr><td><code>is_completed</code></td><td><code>tinyint(1) DEFAULT &#x27;0&#x27;</code></td></tr>
<tr><td><code>created_at</code></td><td><code>timestamp NULL DEFAULT CURRENT_TIMESTAMP</code></td></tr>
<tr><td><code>updated_at</code></td><td><code>timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP</code></td></tr>
</tbody></table>

</details>

<details>
<summary><strong><code>auth_logs</code> · 6 столбцов · 36 записей</strong></summary>

История входов и выходов пользователей.

<table width="100%"><thead><tr><th align="left" width="330">Столбец</th><th align="left" width="670">Определение</th></tr></thead><tbody>
<tr><td><code>id</code></td><td><code>int NOT NULL AUTO_INCREMENT</code></td></tr>
<tr><td><code>user_id</code></td><td><code>int NOT NULL</code></td></tr>
<tr><td><code>login_time</code></td><td><code>datetime NOT NULL</code></td></tr>
<tr><td><code>ip_address</code></td><td><code>varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
<tr><td><code>user_agent</code></td><td><code>text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci</code></td></tr>
<tr><td><code>action</code></td><td><code>varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT &#x27;login&#x27;</code></td></tr>
</tbody></table>

Физические связи:

<table width="100%"><thead><tr><th align="left" width="1000">Ограничение</th></tr></thead><tbody>
<tr><td><code>CONSTRAINT `auth_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE</code></td></tr>
</tbody></table>

</details>

<details>
<summary><strong><code>file_snapshots</code> · 6 столбцов · 12 записей</strong></summary>

Метаданные сохранённых снимков кода.

<table width="100%"><thead><tr><th align="left" width="330">Столбец</th><th align="left" width="670">Определение</th></tr></thead><tbody>
<tr><td><code>id</code></td><td><code>int NOT NULL AUTO_INCREMENT</code></td></tr>
<tr><td><code>file_path</code></td><td><code>varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL</code></td></tr>
<tr><td><code>file_hash</code></td><td><code>varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL</code></td></tr>
<tr><td><code>file_size</code></td><td><code>bigint NOT NULL</code></td></tr>
<tr><td><code>snapshot_date</code></td><td><code>datetime NOT NULL</code></td></tr>
<tr><td><code>is_deleted</code></td><td><code>tinyint(1) DEFAULT &#x27;0&#x27;</code></td></tr>
</tbody></table>

</details>

<details>
<summary><strong><code>maintenance_settings</code> · 9 столбцов · 1 записей</strong></summary>

Параметры страницы обслуживания.

<table width="100%"><thead><tr><th align="left" width="330">Столбец</th><th align="left" width="670">Определение</th></tr></thead><tbody>
<tr><td><code>id</code></td><td><code>int NOT NULL AUTO_INCREMENT</code></td></tr>
<tr><td><code>is_enabled</code></td><td><code>tinyint(1) DEFAULT &#x27;0&#x27;</code></td></tr>
<tr><td><code>title</code></td><td><code>varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT &#x27;Технические работы&#x27;</code></td></tr>
<tr><td><code>message</code></td><td><code>text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci</code></td></tr>
<tr><td><code>estimated_time</code></td><td><code>datetime DEFAULT NULL</code></td></tr>
<tr><td><code>allow_admin</code></td><td><code>tinyint(1) DEFAULT &#x27;1&#x27;</code></td></tr>
<tr><td><code>meta_description</code></td><td><code>varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL</code></td></tr>
<tr><td><code>created_at</code></td><td><code>datetime DEFAULT CURRENT_TIMESTAMP</code></td></tr>
<tr><td><code>updated_at</code></td><td><code>datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP</code></td></tr>
</tbody></table>

</details>

<details>
<summary><strong><code>meta_settings</code> · 7 столбцов · 1 записей</strong></summary>

Заголовок и метаданные главной страницы.

<table width="100%"><thead><tr><th align="left" width="330">Столбец</th><th align="left" width="670">Определение</th></tr></thead><tbody>
<tr><td><code>id</code></td><td><code>int NOT NULL AUTO_INCREMENT</code></td></tr>
<tr><td><code>page_name</code></td><td><code>varchar(100) NOT NULL</code></td></tr>
<tr><td><code>meta_title</code></td><td><code>varchar(255) DEFAULT NULL</code></td></tr>
<tr><td><code>meta_description</code></td><td><code>text</code></td></tr>
<tr><td><code>meta_keywords</code></td><td><code>text</code></td></tr>
<tr><td><code>created_at</code></td><td><code>timestamp NULL DEFAULT CURRENT_TIMESTAMP</code></td></tr>
<tr><td><code>updated_at</code></td><td><code>timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP</code></td></tr>
</tbody></table>

</details>

<details>
<summary><strong><code>pages</code> · 10 столбцов · 4 записей</strong></summary>

Публикуемые страницы и черновики.

<table width="100%"><thead><tr><th align="left" width="330">Столбец</th><th align="left" width="670">Определение</th></tr></thead><tbody>
<tr><td><code>id</code></td><td><code>int NOT NULL AUTO_INCREMENT</code></td></tr>
<tr><td><code>title</code></td><td><code>varchar(255) NOT NULL</code></td></tr>
<tr><td><code>slug</code></td><td><code>varchar(255) NOT NULL</code></td></tr>
<tr><td><code>content</code></td><td><code>text</code></td></tr>
<tr><td><code>meta_title</code></td><td><code>varchar(255) DEFAULT NULL</code></td></tr>
<tr><td><code>meta_description</code></td><td><code>text</code></td></tr>
<tr><td><code>meta_keywords</code></td><td><code>varchar(255) DEFAULT NULL</code></td></tr>
<tr><td><code>status</code></td><td><code>enum(&#x27;published&#x27;,&#x27;draft&#x27;) DEFAULT &#x27;draft&#x27;</code></td></tr>
<tr><td><code>created_at</code></td><td><code>timestamp NULL DEFAULT CURRENT_TIMESTAMP</code></td></tr>
<tr><td><code>updated_at</code></td><td><code>timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP</code></td></tr>
</tbody></table>

</details>

<details>
<summary><strong><code>payment_settings</code> · 12 столбцов · 1 записей</strong></summary>

Параметры интерфейса расчётов и стоимость отчёта.

<table width="100%"><thead><tr><th align="left" width="330">Столбец</th><th align="left" width="670">Определение</th></tr></thead><tbody>
<tr><td><code>id</code></td><td><code>int NOT NULL AUTO_INCREMENT</code></td></tr>
<tr><td><code>merchant_login</code></td><td><code>varchar(255) NOT NULL</code></td></tr>
<tr><td><code>password1</code></td><td><code>varchar(255) NOT NULL COMMENT &#x27;Пароль #1 для формирования подписи&#x27;</code></td></tr>
<tr><td><code>password2</code></td><td><code>varchar(255) NOT NULL COMMENT &#x27;Пароль #2 для проверки результата оплаты&#x27;</code></td></tr>
<tr><td><code>test_mode</code></td><td><code>tinyint(1) DEFAULT &#x27;1&#x27; COMMENT &#x27;Тестовый режим&#x27;</code></td></tr>
<tr><td><code>is_active</code></td><td><code>tinyint(1) DEFAULT &#x27;0&#x27; COMMENT &#x27;Включена ли оплата&#x27;</code></td></tr>
<tr><td><code>report_price</code></td><td><code>decimal(10, 2) DEFAULT &#x27;500.00&#x27; COMMENT &#x27;Стоимость одного отчета&#x27;</code></td></tr>
<tr><td><code>result_url</code></td><td><code>varchar(255) DEFAULT &#x27;&#x27; COMMENT &#x27;Result URL&#x27;</code></td></tr>
<tr><td><code>success_url</code></td><td><code>varchar(255) DEFAULT &#x27;&#x27; COMMENT &#x27;Success URL&#x27;</code></td></tr>
<tr><td><code>fail_url</code></td><td><code>varchar(255) DEFAULT &#x27;&#x27; COMMENT &#x27;Fail URL&#x27;</code></td></tr>
<tr><td><code>created_at</code></td><td><code>timestamp NULL DEFAULT CURRENT_TIMESTAMP</code></td></tr>
<tr><td><code>updated_at</code></td><td><code>timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP</code></td></tr>
</tbody></table>

</details>

<details>
<summary><strong><code>payment_transactions</code> · 15 столбцов · 36 записей</strong></summary>

Демонстрационная история операций оплаты.

<table width="100%"><thead><tr><th align="left" width="330">Столбец</th><th align="left" width="670">Определение</th></tr></thead><tbody>
<tr><td><code>id</code></td><td><code>int NOT NULL AUTO_INCREMENT</code></td></tr>
<tr><td><code>invoice_id</code></td><td><code>varchar(100) NOT NULL COMMENT &#x27;Номер заказа&#x27;</code></td></tr>
<tr><td><code>amount</code></td><td><code>decimal(10, 2) NOT NULL COMMENT &#x27;Сумма платежа&#x27;</code></td></tr>
<tr><td><code>user_id</code></td><td><code>int DEFAULT NULL COMMENT &#x27;ID пользователя&#x27;</code></td></tr>
<tr><td><code>email</code></td><td><code>varchar(255) DEFAULT NULL COMMENT &#x27;Email плательщика&#x27;</code></td></tr>
<tr><td><code>description</code></td><td><code>text COMMENT &#x27;Описание платежа&#x27;</code></td></tr>
<tr><td><code>input_type</code></td><td><code>varchar(50) DEFAULT NULL COMMENT &#x27;website или inn&#x27;</code></td></tr>
<tr><td><code>input_value</code></td><td><code>varchar(255) DEFAULT NULL COMMENT &#x27;значение для поиска&#x27;</code></td></tr>
<tr><td><code>report_id</code></td><td><code>varchar(100) DEFAULT NULL COMMENT &#x27;ID созданного отчета&#x27;</code></td></tr>
<tr><td><code>status</code></td><td><code>varchar(50) DEFAULT &#x27;pending&#x27; COMMENT &#x27;pending, success, failed, cancelled&#x27;</code></td></tr>
<tr><td><code>robokassa_invoice_id</code></td><td><code>varchar(100) DEFAULT NULL COMMENT &#x27;InvId от Robokassa&#x27;</code></td></tr>
<tr><td><code>payment_method</code></td><td><code>varchar(100) DEFAULT NULL COMMENT &#x27;Способ оплаты&#x27;</code></td></tr>
<tr><td><code>paid_at</code></td><td><code>datetime DEFAULT NULL COMMENT &#x27;Дата оплаты&#x27;</code></td></tr>
<tr><td><code>created_at</code></td><td><code>timestamp NULL DEFAULT CURRENT_TIMESTAMP</code></td></tr>
<tr><td><code>updated_at</code></td><td><code>timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP</code></td></tr>
</tbody></table>

</details>

<details>
<summary><strong><code>prompts</code> · 10 столбцов · 3 записей</strong></summary>

Наборы из пяти шаблонов анализа.

<table width="100%"><thead><tr><th align="left" width="330">Столбец</th><th align="left" width="670">Определение</th></tr></thead><tbody>
<tr><td><code>id</code></td><td><code>int NOT NULL AUTO_INCREMENT</code></td></tr>
<tr><td><code>name</code></td><td><code>varchar(255) NOT NULL</code></td></tr>
<tr><td><code>prompt_1</code></td><td><code>text</code></td></tr>
<tr><td><code>prompt_2</code></td><td><code>text</code></td></tr>
<tr><td><code>prompt_3</code></td><td><code>text</code></td></tr>
<tr><td><code>prompt_4</code></td><td><code>text</code></td></tr>
<tr><td><code>prompt_5</code></td><td><code>text</code></td></tr>
<tr><td><code>is_active</code></td><td><code>tinyint(1) DEFAULT &#x27;1&#x27;</code></td></tr>
<tr><td><code>created_at</code></td><td><code>timestamp NULL DEFAULT CURRENT_TIMESTAMP</code></td></tr>
<tr><td><code>updated_at</code></td><td><code>timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP</code></td></tr>
</tbody></table>

</details>

<details>
<summary><strong><code>reports</code> · 22 столбцов · 38 записей</strong></summary>

Реквизиты, результаты пяти разделов и состояния отчётов.

<table width="100%"><thead><tr><th align="left" width="330">Столбец</th><th align="left" width="670">Определение</th></tr></thead><tbody>
<tr><td><code>id</code></td><td><code>int NOT NULL AUTO_INCREMENT</code></td></tr>
<tr><td><code>user_id</code></td><td><code>int DEFAULT NULL</code></td></tr>
<tr><td><code>report_id</code></td><td><code>varchar(32) NOT NULL</code></td></tr>
<tr><td><code>input_type</code></td><td><code>enum(&#x27;inn&#x27;,&#x27;website&#x27;) NOT NULL</code></td></tr>
<tr><td><code>input_value</code></td><td><code>varchar(255) NOT NULL</code></td></tr>
<tr><td><code>company_name</code></td><td><code>varchar(500) DEFAULT NULL</code></td></tr>
<tr><td><code>inn</code></td><td><code>varchar(20) DEFAULT NULL</code></td></tr>
<tr><td><code>query_type</code></td><td><code>varchar(20) DEFAULT NULL</code></td></tr>
<tr><td><code>prompt_set_id</code></td><td><code>int DEFAULT NULL</code></td></tr>
<tr><td><code>result_1</code></td><td><code>text</code></td></tr>
<tr><td><code>result_2</code></td><td><code>text</code></td></tr>
<tr><td><code>result_3</code></td><td><code>text</code></td></tr>
<tr><td><code>result_4</code></td><td><code>text</code></td></tr>
<tr><td><code>result_5</code></td><td><code>text</code></td></tr>
<tr><td><code>final_report</code></td><td><code>longtext</code></td></tr>
<tr><td><code>status</code></td><td><code>enum(&#x27;pending&#x27;,&#x27;processing&#x27;,&#x27;completed&#x27;,&#x27;failed&#x27;) DEFAULT &#x27;pending&#x27;</code></td></tr>
<tr><td><code>is_frozen</code></td><td><code>tinyint(1) DEFAULT &#x27;0&#x27;</code></td></tr>
<tr><td><code>error_message</code></td><td><code>text</code></td></tr>
<tr><td><code>processing_time</code></td><td><code>int DEFAULT &#x27;0&#x27;</code></td></tr>
<tr><td><code>created_at</code></td><td><code>timestamp NULL DEFAULT CURRENT_TIMESTAMP</code></td></tr>
<tr><td><code>updated_at</code></td><td><code>timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP</code></td></tr>
<tr><td><code>scenario_title</code></td><td><code>varchar(255) NOT NULL DEFAULT &#x27;&#x27;</code></td></tr>
</tbody></table>

</details>

<details>
<summary><strong><code>request_logs</code> · 10 столбцов · 72 записей</strong></summary>

Примеры истории запросов.

<table width="100%"><thead><tr><th align="left" width="330">Столбец</th><th align="left" width="670">Определение</th></tr></thead><tbody>
<tr><td><code>id</code></td><td><code>int NOT NULL AUTO_INCREMENT</code></td></tr>
<tr><td><code>user_id</code></td><td><code>int DEFAULT NULL</code></td></tr>
<tr><td><code>user_email</code></td><td><code>varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
<tr><td><code>ip_address</code></td><td><code>varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL</code></td></tr>
<tr><td><code>user_agent</code></td><td><code>text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci</code></td></tr>
<tr><td><code>requested_url</code></td><td><code>varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
<tr><td><code>requested_inn</code></td><td><code>varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
<tr><td><code>request_type</code></td><td><code>varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT &#x27;search, report_view, payment, etc&#x27;</code></td></tr>
<tr><td><code>request_data</code></td><td><code>text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT &#x27;Дополнительные данные в JSON&#x27;</code></td></tr>
<tr><td><code>created_at</code></td><td><code>timestamp NULL DEFAULT CURRENT_TIMESTAMP</code></td></tr>
</tbody></table>

Физические связи:

<table width="100%"><thead><tr><th align="left" width="1000">Ограничение</th></tr></thead><tbody>
<tr><td><code>CONSTRAINT `request_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL</code></td></tr>
</tbody></table>

</details>

<details>
<summary><strong><code>smtp_settings</code> · 9 столбцов · 1 записей</strong></summary>

Поля настройки отправителя и почтового сервера.

<table width="100%"><thead><tr><th align="left" width="330">Столбец</th><th align="left" width="670">Определение</th></tr></thead><tbody>
<tr><td><code>id</code></td><td><code>int NOT NULL AUTO_INCREMENT</code></td></tr>
<tr><td><code>smtp_host</code></td><td><code>varchar(255) NOT NULL DEFAULT &#x27;smtp.gmail.com&#x27;</code></td></tr>
<tr><td><code>smtp_port</code></td><td><code>int NOT NULL DEFAULT &#x27;587&#x27;</code></td></tr>
<tr><td><code>smtp_username</code></td><td><code>varchar(255) NOT NULL</code></td></tr>
<tr><td><code>smtp_password</code></td><td><code>varchar(255) NOT NULL</code></td></tr>
<tr><td><code>smtp_secure</code></td><td><code>varchar(10) NOT NULL DEFAULT &#x27;tls&#x27;</code></td></tr>
<tr><td><code>admin_email</code></td><td><code>varchar(255) NOT NULL</code></td></tr>
<tr><td><code>from_name</code></td><td><code>varchar(255) NOT NULL DEFAULT &#x27;Система проверки&#x27;</code></td></tr>
<tr><td><code>updated_at</code></td><td><code>timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP</code></td></tr>
</tbody></table>

</details>

<details>
<summary><strong><code>ticket_replies</code> · 6 столбцов · 32 записей</strong></summary>

Сообщения участников обращения.

<table width="100%"><thead><tr><th align="left" width="330">Столбец</th><th align="left" width="670">Определение</th></tr></thead><tbody>
<tr><td><code>id</code></td><td><code>int NOT NULL AUTO_INCREMENT</code></td></tr>
<tr><td><code>ticket_id</code></td><td><code>int NOT NULL COMMENT &#x27;ID тикета&#x27;</code></td></tr>
<tr><td><code>user_id</code></td><td><code>int DEFAULT NULL COMMENT &#x27;ID пользователя (NULL если админ)&#x27;</code></td></tr>
<tr><td><code>message</code></td><td><code>text NOT NULL COMMENT &#x27;Текст ответа&#x27;</code></td></tr>
<tr><td><code>is_admin</code></td><td><code>tinyint(1) DEFAULT &#x27;0&#x27; COMMENT &#x27;Ответ от администратора&#x27;</code></td></tr>
<tr><td><code>created_at</code></td><td><code>timestamp NULL DEFAULT CURRENT_TIMESTAMP</code></td></tr>
</tbody></table>

Физические связи:

<table width="100%"><thead><tr><th align="left" width="1000">Ограничение</th></tr></thead><tbody>
<tr><td><code>CONSTRAINT `ticket_replies_ibfk_1` FOREIGN KEY (`ticket_id`) REFERENCES `tickets` (`id`) ON DELETE CASCADE</code></td></tr>
</tbody></table>

</details>

<details>
<summary><strong><code>tickets</code> · 13 столбцов · 12 записей</strong></summary>

Обращения клиентов, статусы и приоритеты.

<table width="100%"><thead><tr><th align="left" width="330">Столбец</th><th align="left" width="670">Определение</th></tr></thead><tbody>
<tr><td><code>id</code></td><td><code>int NOT NULL AUTO_INCREMENT</code></td></tr>
<tr><td><code>ticket_number</code></td><td><code>varchar(20) NOT NULL COMMENT &#x27;Номер тикета&#x27;</code></td></tr>
<tr><td><code>user_id</code></td><td><code>int NOT NULL COMMENT &#x27;ID пользователя&#x27;</code></td></tr>
<tr><td><code>subject</code></td><td><code>varchar(255) NOT NULL COMMENT &#x27;Тема обращения&#x27;</code></td></tr>
<tr><td><code>message</code></td><td><code>text NOT NULL COMMENT &#x27;Сообщение&#x27;</code></td></tr>
<tr><td><code>category</code></td><td><code>varchar(50) DEFAULT &#x27;general&#x27; COMMENT &#x27;Категория: general, technical, payment, bug&#x27;</code></td></tr>
<tr><td><code>status</code></td><td><code>varchar(20) DEFAULT &#x27;open&#x27; COMMENT &#x27;Статус: open, answered, closed&#x27;</code></td></tr>
<tr><td><code>priority</code></td><td><code>varchar(20) DEFAULT &#x27;normal&#x27; COMMENT &#x27;Приоритет: low, normal, high, urgent&#x27;</code></td></tr>
<tr><td><code>last_reply_at</code></td><td><code>datetime DEFAULT NULL COMMENT &#x27;Дата последнего ответа&#x27;</code></td></tr>
<tr><td><code>admin_read</code></td><td><code>tinyint(1) DEFAULT &#x27;0&#x27; COMMENT &#x27;Прочитано админом&#x27;</code></td></tr>
<tr><td><code>user_read</code></td><td><code>tinyint(1) DEFAULT &#x27;1&#x27; COMMENT &#x27;Прочитано пользователем&#x27;</code></td></tr>
<tr><td><code>created_at</code></td><td><code>timestamp NULL DEFAULT CURRENT_TIMESTAMP</code></td></tr>
<tr><td><code>updated_at</code></td><td><code>timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP</code></td></tr>
</tbody></table>

Физические связи:

<table width="100%"><thead><tr><th align="left" width="1000">Ограничение</th></tr></thead><tbody>
<tr><td><code>CONSTRAINT `tickets_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE</code></td></tr>
</tbody></table>

</details>

<details>
<summary><strong><code>user_activity</code> · 7 столбцов · 0 записей</strong></summary>

Структура учёта активности; в наборе записей нет.

<table width="100%"><thead><tr><th align="left" width="330">Столбец</th><th align="left" width="670">Определение</th></tr></thead><tbody>
<tr><td><code>id</code></td><td><code>int NOT NULL AUTO_INCREMENT</code></td></tr>
<tr><td><code>user_id</code></td><td><code>int DEFAULT NULL</code></td></tr>
<tr><td><code>session_id</code></td><td><code>varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL</code></td></tr>
<tr><td><code>ip_address</code></td><td><code>varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL</code></td></tr>
<tr><td><code>user_agent</code></td><td><code>text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci</code></td></tr>
<tr><td><code>last_activity</code></td><td><code>timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP</code></td></tr>
<tr><td><code>created_at</code></td><td><code>timestamp NULL DEFAULT CURRENT_TIMESTAMP</code></td></tr>
</tbody></table>

</details>

<details>
<summary><strong><code>users</code> · 11 столбцов · 12 записей</strong></summary>

Демонстрационные пользователи и роли.

<table width="100%"><thead><tr><th align="left" width="330">Столбец</th><th align="left" width="670">Определение</th></tr></thead><tbody>
<tr><td><code>id</code></td><td><code>int NOT NULL AUTO_INCREMENT</code></td></tr>
<tr><td><code>email</code></td><td><code>varchar(255) NOT NULL</code></td></tr>
<tr><td><code>password</code></td><td><code>varchar(255) NOT NULL</code></td></tr>
<tr><td><code>role</code></td><td><code>enum(&#x27;user&#x27;,&#x27;admin&#x27;) DEFAULT &#x27;user&#x27;</code></td></tr>
<tr><td><code>created_at</code></td><td><code>timestamp NULL DEFAULT CURRENT_TIMESTAMP</code></td></tr>
<tr><td><code>updated_at</code></td><td><code>timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP</code></td></tr>
<tr><td><code>deleted_at</code></td><td><code>timestamp NULL DEFAULT NULL</code></td></tr>
<tr><td><code>last_login</code></td><td><code>timestamp NULL DEFAULT NULL</code></td></tr>
<tr><td><code>status</code></td><td><code>enum(&#x27;active&#x27;,&#x27;blocked&#x27;) DEFAULT &#x27;active&#x27;</code></td></tr>
<tr><td><code>username</code></td><td><code>varchar(64) DEFAULT NULL</code></td></tr>
<tr><td><code>display_name</code></td><td><code>varchar(120) DEFAULT NULL</code></td></tr>
</tbody></table>

</details>

## Связи приложения

Отдельно от FOREIGN KEY используются `reports.user_id`, `payment_transactions.user_id/report_id`, `admin_notes.admin_id`, `user_activity.user_id`, `reports.prompt_set_id` и автор сообщения `ticket_replies.user_id`. Эти поля не объявляются физическими внешними ключами на обзорной схеме.
