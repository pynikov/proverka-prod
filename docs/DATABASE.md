# База данных

MySQL 8.0 · 17 таблиц · 165 столбцов · 4 внешних ключа SQL. Дамп содержит 271 демонстрационную запись. Полная структура — [schema.sql](../database/schema.sql), данные и структура — [demo.sql](../database/demo.sql).


<details>
<summary><strong><code>ad_blocks</code> · 6 столбцов · 4 записей</strong></summary>

Информационные и рекламные блоки страниц.

<table width="100%"><thead><tr><th width="330" align="left">Столбец</th><th width="670" align="left">Опре&shy;деление</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL AUTO_INCREMENT</code></td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="block_number">block…er</a></td><td align="left" valign="top" width="67%"><code>int NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>ad_code</code></td><td align="left" valign="top" width="67%"><code>text</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>is_active</code></td><td align="left" valign="top" width="67%"><code>tinyint(1) DEFAULT &#x27;1&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="created_at">created at</a></td><td align="left" valign="top" width="67%"><code>timestamp NULL DEFAULT CURRENT_TIMESTAMP</code></td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="updated_at">updated at</a></td><td align="left" valign="top" width="67%"><code>timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP</code></td></tr>
</tbody></table>

</details>

<details>
<summary><strong><code>admin_notes</code> · 6 столбцов · 6 записей</strong></summary>

Заметки и задачи администратора.

<table width="100%"><thead><tr><th width="330" align="left">Столбец</th><th width="670" align="left">Опре&shy;деление</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL AUTO_INCREMENT</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>admin_id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>note_text</code></td><td align="left" valign="top" width="67%"><code>text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="is_completed">is_co…ed</a></td><td align="left" valign="top" width="67%"><code>tinyint(1) DEFAULT &#x27;0&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="created_at">created at</a></td><td align="left" valign="top" width="67%"><code>timestamp NULL DEFAULT CURRENT_TIMESTAMP</code></td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="updated_at">updated at</a></td><td align="left" valign="top" width="67%"><code>timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP</code></td></tr>
</tbody></table>

</details>

<details>
<summary><strong><code>auth_logs</code> · 6 столбцов · 36 записей</strong></summary>

История входов и выходов пользователей.

<table width="100%"><thead><tr><th width="330" align="left">Столбец</th><th width="670" align="left">Опре&shy;деление</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL AUTO_INCREMENT</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>user_id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="login_time">login time</a></td><td align="left" valign="top" width="67%"><code>datetime NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="ip_address">ip address</a></td><td align="left" valign="top" width="67%"><code>varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="user_agent">user agent</a></td><td align="left" valign="top" width="67%"><code>text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>action</code></td><td align="left" valign="top" width="67%"><code>varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT &#x27;login&#x27;</code></td></tr>
</tbody></table>

Физические связи:

<table width="100%"><thead><tr><th align="left" width="1000">Ограничение</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>CONSTRAINT `auth_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE</code></td></tr>
</tbody></table>

</details>

<details>
<summary><strong><code>file_snapshots</code> · 6 столбцов · 12 записей</strong></summary>

Метаданные сохранённых снимков кода.

<table width="100%"><thead><tr><th width="330" align="left">Столбец</th><th width="670" align="left">Опре&shy;деление</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL AUTO_INCREMENT</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>file_path</code></td><td align="left" valign="top" width="67%"><code>varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>file_hash</code></td><td align="left" valign="top" width="67%"><code>varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>file_size</code></td><td align="left" valign="top" width="67%"><code>bigint NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="snapshot_date">snaps…te</a></td><td align="left" valign="top" width="67%"><code>datetime NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="is_deleted">is deleted</a></td><td align="left" valign="top" width="67%"><code>tinyint(1) DEFAULT &#x27;0&#x27;</code></td></tr>
</tbody></table>

</details>

<details>
<summary><strong><code>maintenance_settings</code> · 9 столбцов · 1 записей</strong></summary>

Параметры страницы обслуживания.

<table width="100%"><thead><tr><th width="330" align="left">Столбец</th><th width="670" align="left">Опре&shy;деление</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL AUTO_INCREMENT</code></td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="is_enabled">is enabled</a></td><td align="left" valign="top" width="67%"><code>tinyint(1) DEFAULT &#x27;0&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>title</code></td><td align="left" valign="top" width="67%"><code>varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT &#x27;Технические работы&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>message</code></td><td align="left" valign="top" width="67%"><code>text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci</code></td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="estimated_time">estim…me</a></td><td align="left" valign="top" width="67%"><code>datetime DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="allow_admin">allow admin</a></td><td align="left" valign="top" width="67%"><code>tinyint(1) DEFAULT &#x27;1&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="meta_description">meta_…on</a></td><td align="left" valign="top" width="67%"><code>varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="created_at">created at</a></td><td align="left" valign="top" width="67%"><code>datetime DEFAULT CURRENT_TIMESTAMP</code></td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="updated_at">updated at</a></td><td align="left" valign="top" width="67%"><code>datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP</code></td></tr>
</tbody></table>

</details>

<details>
<summary><strong><code>meta_settings</code> · 7 столбцов · 1 записей</strong></summary>

Заголовок и метаданные главной страницы.

<table width="100%"><thead><tr><th width="330" align="left">Столбец</th><th width="670" align="left">Опре&shy;деление</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL AUTO_INCREMENT</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>page_name</code></td><td align="left" valign="top" width="67%"><code>varchar(100) NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="meta_title">meta title</a></td><td align="left" valign="top" width="67%"><code>varchar(255) DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="meta_description">meta_…on</a></td><td align="left" valign="top" width="67%"><code>text</code></td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="meta_keywords">meta_…ds</a></td><td align="left" valign="top" width="67%"><code>text</code></td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="created_at">created at</a></td><td align="left" valign="top" width="67%"><code>timestamp NULL DEFAULT CURRENT_TIMESTAMP</code></td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="updated_at">updated at</a></td><td align="left" valign="top" width="67%"><code>timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP</code></td></tr>
</tbody></table>

</details>

<details>
<summary><strong><code>pages</code> · 10 столбцов · 4 записей</strong></summary>

Публикуемые страницы и черновики.

<table width="100%"><thead><tr><th width="330" align="left">Столбец</th><th width="670" align="left">Опре&shy;деление</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL AUTO_INCREMENT</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>title</code></td><td align="left" valign="top" width="67%"><code>varchar(255) NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>slug</code></td><td align="left" valign="top" width="67%"><code>varchar(255) NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>content</code></td><td align="left" valign="top" width="67%"><code>text</code></td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="meta_title">meta title</a></td><td align="left" valign="top" width="67%"><code>varchar(255) DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="meta_description">meta_…on</a></td><td align="left" valign="top" width="67%"><code>text</code></td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="meta_keywords">meta_…ds</a></td><td align="left" valign="top" width="67%"><code>varchar(255) DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>status</code></td><td align="left" valign="top" width="67%"><code>enum(&#x27;published&#x27;, &#x27;draft&#x27;) DEFAULT &#x27;draft&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="created_at">created at</a></td><td align="left" valign="top" width="67%"><code>timestamp NULL DEFAULT CURRENT_TIMESTAMP</code></td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="updated_at">updated at</a></td><td align="left" valign="top" width="67%"><code>timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP</code></td></tr>
</tbody></table>

</details>

<details>
<summary><strong><code>payment_settings</code> · 12 столбцов · 1 записей</strong></summary>

Параметры интерфейса расчётов и стоимость отчёта.

<table width="100%"><thead><tr><th width="330" align="left">Столбец</th><th width="670" align="left">Опре&shy;деление</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL AUTO_INCREMENT</code></td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="merchant_login">merch…in</a></td><td align="left" valign="top" width="67%"><code>varchar(255) NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>password1</code></td><td align="left" valign="top" width="67%"><code>varchar(255) NOT NULL COMMENT &#x27;Пароль #1 для формирования подписи&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>password2</code></td><td align="left" valign="top" width="67%"><code>varchar(255) NOT NULL COMMENT &#x27;Пароль #2 для проверки результата оплаты&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>test_mode</code></td><td align="left" valign="top" width="67%"><code>tinyint(1) DEFAULT &#x27;1&#x27; COMMENT &#x27;Тестовый режим&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>is_active</code></td><td align="left" valign="top" width="67%"><code>tinyint(1) DEFAULT &#x27;0&#x27; COMMENT &#x27;Включена ли оплата&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="report_price">repor…ce</a></td><td align="left" valign="top" width="67%"><code>decimal(10, 2) DEFAULT &#x27;500.00&#x27; COMMENT &#x27;Стоимость одного отчета&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="result_url">result url</a></td><td align="left" valign="top" width="67%"><code>varchar(255) DEFAULT &#x27;&#x27; COMMENT &#x27;Result URL&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="success_url">success url</a></td><td align="left" valign="top" width="67%"><code>varchar(255) DEFAULT &#x27;&#x27; COMMENT &#x27;Success URL&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>fail_url</code></td><td align="left" valign="top" width="67%"><code>varchar(255) DEFAULT &#x27;&#x27; COMMENT &#x27;Fail URL&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="created_at">created at</a></td><td align="left" valign="top" width="67%"><code>timestamp NULL DEFAULT CURRENT_TIMESTAMP</code></td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="updated_at">updated at</a></td><td align="left" valign="top" width="67%"><code>timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP</code></td></tr>
</tbody></table>

</details>

<details>
<summary><strong><code>payment_transactions</code> · 15 столбцов · 36 записей</strong></summary>

Демонстрационная история операций оплаты.

<table width="100%"><thead><tr><th width="330" align="left">Столбец</th><th width="670" align="left">Опре&shy;деление</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL AUTO_INCREMENT</code></td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="invoice_id">invoice id</a></td><td align="left" valign="top" width="67%"><code>varchar(100) NOT NULL COMMENT &#x27;Номер заказа&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>amount</code></td><td align="left" valign="top" width="67%"><code>decimal(10, 2) NOT NULL COMMENT &#x27;Сумма платежа&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>user_id</code></td><td align="left" valign="top" width="67%"><code>int DEFAULT NULL COMMENT &#x27;ID пользователя&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>email</code></td><td align="left" valign="top" width="67%"><code>varchar(255) DEFAULT NULL COMMENT &#x27;Email плательщика&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>description</code></td><td align="left" valign="top" width="67%"><code>text COMMENT &#x27;Описание платежа&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="input_type">input type</a></td><td align="left" valign="top" width="67%"><code>varchar(50) DEFAULT NULL COMMENT &#x27;website или inn&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="input_value">input value</a></td><td align="left" valign="top" width="67%"><code>varchar(255) DEFAULT NULL COMMENT &#x27;значение для поиска&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>report_id</code></td><td align="left" valign="top" width="67%"><code>varchar(100) DEFAULT NULL COMMENT &#x27;ID созданного отчета&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>status</code></td><td align="left" valign="top" width="67%"><code>varchar(50) DEFAULT &#x27;pending&#x27; COMMENT &#x27;pending, success, failed, cancelled&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="robokassa_invoice_id">robok…id</a></td><td align="left" valign="top" width="67%"><code>varchar(100) DEFAULT NULL COMMENT &#x27;InvId от Robokassa&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="payment_method">payme…od</a></td><td align="left" valign="top" width="67%"><code>varchar(100) DEFAULT NULL COMMENT &#x27;Способ оплаты&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>paid_at</code></td><td align="left" valign="top" width="67%"><code>datetime DEFAULT NULL COMMENT &#x27;Дата оплаты&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="created_at">created at</a></td><td align="left" valign="top" width="67%"><code>timestamp NULL DEFAULT CURRENT_TIMESTAMP</code></td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="updated_at">updated at</a></td><td align="left" valign="top" width="67%"><code>timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP</code></td></tr>
</tbody></table>

</details>

<details>
<summary><strong><code>prompts</code> · 10 столбцов · 3 записей</strong></summary>

Наборы из пяти шаблонов анализа.

<table width="100%"><thead><tr><th width="330" align="left">Столбец</th><th width="670" align="left">Опре&shy;деление</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL AUTO_INCREMENT</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>name</code></td><td align="left" valign="top" width="67%"><code>varchar(255) NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>prompt_1</code></td><td align="left" valign="top" width="67%"><code>text</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>prompt_2</code></td><td align="left" valign="top" width="67%"><code>text</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>prompt_3</code></td><td align="left" valign="top" width="67%"><code>text</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>prompt_4</code></td><td align="left" valign="top" width="67%"><code>text</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>prompt_5</code></td><td align="left" valign="top" width="67%"><code>text</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>is_active</code></td><td align="left" valign="top" width="67%"><code>tinyint(1) DEFAULT &#x27;1&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="created_at">created at</a></td><td align="left" valign="top" width="67%"><code>timestamp NULL DEFAULT CURRENT_TIMESTAMP</code></td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="updated_at">updated at</a></td><td align="left" valign="top" width="67%"><code>timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP</code></td></tr>
</tbody></table>

</details>

<details>
<summary><strong><code>reports</code> · 22 столбцов · 38 записей</strong></summary>

Реквизиты, результаты пяти разделов и состояния отчётов.

<table width="100%"><thead><tr><th width="330" align="left">Столбец</th><th width="670" align="left">Опре&shy;деление</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL AUTO_INCREMENT</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>user_id</code></td><td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>report_id</code></td><td align="left" valign="top" width="67%"><code>varchar(32) NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="input_type">input type</a></td><td align="left" valign="top" width="67%"><code>enum(&#x27;inn&#x27;, &#x27;website&#x27;) NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="input_value">input value</a></td><td align="left" valign="top" width="67%"><code>varchar(255) NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="company_name">compa…me</a></td><td align="left" valign="top" width="67%"><code>varchar(500) DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>inn</code></td><td align="left" valign="top" width="67%"><code>varchar(20) DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="query_type">query type</a></td><td align="left" valign="top" width="67%"><code>varchar(20) DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="prompt_set_id">promp…id</a></td><td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>result_1</code></td><td align="left" valign="top" width="67%"><code>text</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>result_2</code></td><td align="left" valign="top" width="67%"><code>text</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>result_3</code></td><td align="left" valign="top" width="67%"><code>text</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>result_4</code></td><td align="left" valign="top" width="67%"><code>text</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>result_5</code></td><td align="left" valign="top" width="67%"><code>text</code></td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="final_report">final…rt</a></td><td align="left" valign="top" width="67%"><code>longtext</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>status</code></td><td align="left" valign="top" width="67%"><code>enum(&#x27;pending&#x27;, &#x27;processing&#x27;, &#x27;completed&#x27;, &#x27;failed&#x27;) DEFAULT &#x27;pending&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>is_frozen</code></td><td align="left" valign="top" width="67%"><code>tinyint(1) DEFAULT &#x27;0&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="error_message">error…ge</a></td><td align="left" valign="top" width="67%"><code>text</code></td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="processing_time">proce…me</a></td><td align="left" valign="top" width="67%"><code>int DEFAULT &#x27;0&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="created_at">created at</a></td><td align="left" valign="top" width="67%"><code>timestamp NULL DEFAULT CURRENT_TIMESTAMP</code></td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="updated_at">updated at</a></td><td align="left" valign="top" width="67%"><code>timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP</code></td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="scenario_title">scena…le</a></td><td align="left" valign="top" width="67%"><code>varchar(255) NOT NULL DEFAULT &#x27;&#x27;</code></td></tr>
</tbody></table>

</details>

<details>
<summary><strong><code>request_logs</code> · 10 столбцов · 72 записей</strong></summary>

Примеры истории запросов.

<table width="100%"><thead><tr><th width="330" align="left">Столбец</th><th width="670" align="left">Опре&shy;деление</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL AUTO_INCREMENT</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>user_id</code></td><td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="user_email">user email</a></td><td align="left" valign="top" width="67%"><code>varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="ip_address">ip address</a></td><td align="left" valign="top" width="67%"><code>varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="user_agent">user agent</a></td><td align="left" valign="top" width="67%"><code>text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci</code></td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="requested_url">reque…rl</a></td><td align="left" valign="top" width="67%"><code>varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="requested_inn">reque…nn</a></td><td align="left" valign="top" width="67%"><code>varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="request_type">reque…pe</a></td><td align="left" valign="top" width="67%"><code>varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT &#x27;search, report_view, payment, etc&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="request_data">reque…ta</a></td><td align="left" valign="top" width="67%"><code>text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT &#x27;Дополнительные данные в JSON&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="created_at">created at</a></td><td align="left" valign="top" width="67%"><code>timestamp NULL DEFAULT CURRENT_TIMESTAMP</code></td></tr>
</tbody></table>

Физические связи:

<table width="100%"><thead><tr><th align="left" width="1000">Ограничение</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>CONSTRAINT `request_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL</code></td></tr>
</tbody></table>

</details>

<details>
<summary><strong><code>smtp_settings</code> · 9 столбцов · 1 записей</strong></summary>

Поля настройки отправителя и почтового сервера.

<table width="100%"><thead><tr><th width="330" align="left">Столбец</th><th width="670" align="left">Опре&shy;деление</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL AUTO_INCREMENT</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>smtp_host</code></td><td align="left" valign="top" width="67%"><code>varchar(255) NOT NULL DEFAULT &#x27;smtp.gmail.com&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>smtp_port</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL DEFAULT &#x27;587&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="smtp_username">smtp_…me</a></td><td align="left" valign="top" width="67%"><code>varchar(255) NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="smtp_password">smtp_…rd</a></td><td align="left" valign="top" width="67%"><code>varchar(255) NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="smtp_secure">smtp secure</a></td><td align="left" valign="top" width="67%"><code>varchar(10) NOT NULL DEFAULT &#x27;tls&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="admin_email">admin email</a></td><td align="left" valign="top" width="67%"><code>varchar(255) NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>from_name</code></td><td align="left" valign="top" width="67%"><code>varchar(255) NOT NULL DEFAULT &#x27;Система проверки&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="updated_at">updated at</a></td><td align="left" valign="top" width="67%"><code>timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP</code></td></tr>
</tbody></table>

</details>

<details>
<summary><strong><code>ticket_replies</code> · 6 столбцов · 32 записей</strong></summary>

Сообщения участников обращения.

<table width="100%"><thead><tr><th width="330" align="left">Столбец</th><th width="670" align="left">Опре&shy;деление</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL AUTO_INCREMENT</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>ticket_id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL COMMENT &#x27;ID тикета&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>user_id</code></td><td align="left" valign="top" width="67%"><code>int DEFAULT NULL COMMENT &#x27;ID пользователя (NULL если админ)&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>message</code></td><td align="left" valign="top" width="67%"><code>text NOT NULL COMMENT &#x27;Текст ответа&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>is_admin</code></td><td align="left" valign="top" width="67%"><code>tinyint(1) DEFAULT &#x27;0&#x27; COMMENT &#x27;Ответ от администратора&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="created_at">created at</a></td><td align="left" valign="top" width="67%"><code>timestamp NULL DEFAULT CURRENT_TIMESTAMP</code></td></tr>
</tbody></table>

Физические связи:

<table width="100%"><thead><tr><th align="left" width="1000">Ограничение</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>CONSTRAINT `ticket_replies_ibfk_1` FOREIGN KEY (`ticket_id`) REFERENCES `tickets` (`id`) ON DELETE CASCADE</code></td></tr>
</tbody></table>

</details>

<details>
<summary><strong><code>tickets</code> · 13 столбцов · 12 записей</strong></summary>

Обращения клиентов, статусы и приоритеты.

<table width="100%"><thead><tr><th width="330" align="left">Столбец</th><th width="670" align="left">Опре&shy;деление</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL AUTO_INCREMENT</code></td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="ticket_number">ticke…er</a></td><td align="left" valign="top" width="67%"><code>varchar(20) NOT NULL COMMENT &#x27;Номер тикета&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>user_id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL COMMENT &#x27;ID пользователя&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>subject</code></td><td align="left" valign="top" width="67%"><code>varchar(255) NOT NULL COMMENT &#x27;Тема обращения&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>message</code></td><td align="left" valign="top" width="67%"><code>text NOT NULL COMMENT &#x27;Сообщение&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>category</code></td><td align="left" valign="top" width="67%"><code>varchar(50) DEFAULT &#x27;general&#x27; COMMENT &#x27;Категория: general, technical, payment, bug&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>status</code></td><td align="left" valign="top" width="67%"><code>varchar(20) DEFAULT &#x27;open&#x27; COMMENT &#x27;Статус: open, answered, closed&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>priority</code></td><td align="left" valign="top" width="67%"><code>varchar(20) DEFAULT &#x27;normal&#x27; COMMENT &#x27;Приоритет: low, normal, high, urgent&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="last_reply_at">last_…at</a></td><td align="left" valign="top" width="67%"><code>datetime DEFAULT NULL COMMENT &#x27;Дата последнего ответа&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="admin_read">admin read</a></td><td align="left" valign="top" width="67%"><code>tinyint(1) DEFAULT &#x27;0&#x27; COMMENT &#x27;Прочитано админом&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>user_read</code></td><td align="left" valign="top" width="67%"><code>tinyint(1) DEFAULT &#x27;1&#x27; COMMENT &#x27;Прочитано пользователем&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="created_at">created at</a></td><td align="left" valign="top" width="67%"><code>timestamp NULL DEFAULT CURRENT_TIMESTAMP</code></td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="updated_at">updated at</a></td><td align="left" valign="top" width="67%"><code>timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP</code></td></tr>
</tbody></table>

Физические связи:

<table width="100%"><thead><tr><th align="left" width="1000">Ограничение</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>CONSTRAINT `tickets_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE</code></td></tr>
</tbody></table>

</details>

<details>
<summary><strong><code>user_activity</code> · 7 столбцов · 0 записей</strong></summary>

Структура учёта активности; в наборе записей нет.

<table width="100%"><thead><tr><th width="330" align="left">Столбец</th><th width="670" align="left">Опре&shy;деление</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL AUTO_INCREMENT</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>user_id</code></td><td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="session_id">session id</a></td><td align="left" valign="top" width="67%"><code>varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="ip_address">ip address</a></td><td align="left" valign="top" width="67%"><code>varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="user_agent">user agent</a></td><td align="left" valign="top" width="67%"><code>text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci</code></td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="last_activity">last_…ty</a></td><td align="left" valign="top" width="67%"><code>timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP</code></td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="created_at">created at</a></td><td align="left" valign="top" width="67%"><code>timestamp NULL DEFAULT CURRENT_TIMESTAMP</code></td></tr>
</tbody></table>

</details>

<details>
<summary><strong><code>users</code> · 11 столбцов · 12 записей</strong></summary>

Демонстрационные пользователи и роли.

<table width="100%"><thead><tr><th width="330" align="left">Столбец</th><th width="670" align="left">Опре&shy;деление</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL AUTO_INCREMENT</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>email</code></td><td align="left" valign="top" width="67%"><code>varchar(255) NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>password</code></td><td align="left" valign="top" width="67%"><code>varchar(255) NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>role</code></td><td align="left" valign="top" width="67%"><code>enum(&#x27;user&#x27;, &#x27;admin&#x27;) DEFAULT &#x27;user&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="created_at">created at</a></td><td align="left" valign="top" width="67%"><code>timestamp NULL DEFAULT CURRENT_TIMESTAMP</code></td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="updated_at">updated at</a></td><td align="left" valign="top" width="67%"><code>timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP</code></td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="deleted_at">deleted at</a></td><td align="left" valign="top" width="67%"><code>timestamp NULL DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="last_login">last login</a></td><td align="left" valign="top" width="67%"><code>timestamp NULL DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>status</code></td><td align="left" valign="top" width="67%"><code>enum(&#x27;active&#x27;, &#x27;blocked&#x27;) DEFAULT &#x27;active&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>username</code></td><td align="left" valign="top" width="67%"><code>varchar(64) DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="display_name">displ…me</a></td><td align="left" valign="top" width="67%"><code>varchar(120) DEFAULT NULL</code></td></tr>
</tbody></table>

</details>

## Связи приложения

Отдельно от FOREIGN KEY используются `reports.user_id`, `payment_transactions.user_id/report_id`, `admin_notes.admin_id`, `user_activity.user_id`, `reports.prompt_set_id` и автор сообщения `ticket_replies.user_id`. Эти поля не объявляются физическими внешними ключами на обзорной схеме.
