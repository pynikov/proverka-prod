# База данных

MySQL 8.0 · 17 таблиц · 165 столбцов · 4 внешних ключа SQL. Дамп содержит 271 демонстрационную запись. Полная структура — [schema.sql](../database/schema.sql), данные и структура — [demo.sql](../database/demo.sql).


<details>
<summary><strong><code>ad_blocks</code> · 6 столбцов · 4 записей</strong></summary>

Информационные и рекламные блоки страниц.

<table width="100%"><thead><tr><th width="330" align="left">Столбец</th><th width="670" align="left">Опре<wbr>деление</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL AUTO_<wbr>INCRE<wbr>MENT</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>block_<wbr>number</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>ad_<wbr>code</code></td><td align="left" valign="top" width="67%"><code>text</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>is_<wbr>active</code></td><td align="left" valign="top" width="67%"><code>tinyint<wbr>(<wbr>1) DEFAULT &#x27;1&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>creat<wbr>ed_<wbr>at</code></td><td align="left" valign="top" width="67%"><code>times<wbr>tamp NULL DEFAULT CURRE<wbr>NT_<wbr>TIMES<wbr>TAMP</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>updat<wbr>ed_<wbr>at</code></td><td align="left" valign="top" width="67%"><code>times<wbr>tamp NULL DEFAULT CURRE<wbr>NT_<wbr>TIMES<wbr>TAMP ON UPDATE CURRE<wbr>NT_<wbr>TIMES<wbr>TAMP</code></td></tr>
</tbody></table>

</details>

<details>
<summary><strong><code>admin_notes</code> · 6 столбцов · 6 записей</strong></summary>

Заметки и задачи администратора.

<table width="100%"><thead><tr><th width="330" align="left">Столбец</th><th width="670" align="left">Опре<wbr>деление</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL AUTO_<wbr>INCRE<wbr>MENT</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>admin_<wbr>id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>note_<wbr>text</code></td><td align="left" valign="top" width="67%"><code>text CHARA<wbr>CTER SET utf8mb4 COLLATE utf8m<wbr>b4_<wbr>unico<wbr>de_<wbr>ci NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>is_<wbr>compl<wbr>eted</code></td><td align="left" valign="top" width="67%"><code>tinyint<wbr>(<wbr>1) DEFAULT &#x27;0&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>creat<wbr>ed_<wbr>at</code></td><td align="left" valign="top" width="67%"><code>times<wbr>tamp NULL DEFAULT CURRE<wbr>NT_<wbr>TIMES<wbr>TAMP</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>updat<wbr>ed_<wbr>at</code></td><td align="left" valign="top" width="67%"><code>times<wbr>tamp NULL DEFAULT CURRE<wbr>NT_<wbr>TIMES<wbr>TAMP ON UPDATE CURRE<wbr>NT_<wbr>TIMES<wbr>TAMP</code></td></tr>
</tbody></table>

</details>

<details>
<summary><strong><code>auth_logs</code> · 6 столбцов · 36 записей</strong></summary>

История входов и выходов пользователей.

<table width="100%"><thead><tr><th width="330" align="left">Столбец</th><th width="670" align="left">Опре<wbr>деление</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL AUTO_<wbr>INCRE<wbr>MENT</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>user_<wbr>id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>login_<wbr>time</code></td><td align="left" valign="top" width="67%"><code>datet<wbr>ime NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>ip_<wbr>address</code></td><td align="left" valign="top" width="67%"><code>varchar<wbr>(<wbr>45) CHARA<wbr>CTER SET utf8mb4 COLLATE utf8m<wbr>b4_<wbr>unico<wbr>de_<wbr>ci DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>user_<wbr>agent</code></td><td align="left" valign="top" width="67%"><code>text CHARA<wbr>CTER SET utf8mb4 COLLATE utf8m<wbr>b4_<wbr>unico<wbr>de_<wbr>ci</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>action</code></td><td align="left" valign="top" width="67%"><code>varchar<wbr>(<wbr>20) CHARA<wbr>CTER SET utf8mb4 COLLATE utf8m<wbr>b4_<wbr>unico<wbr>de_<wbr>ci DEFAULT &#x27;login&#x27;</code></td></tr>
</tbody></table>

Физические связи:

<table width="100%"><thead><tr><th align="left" width="1000">Ограничение</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>CONSTRAINT `auth_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE</code></td></tr>
</tbody></table>

</details>

<details>
<summary><strong><code>file_snapshots</code> · 6 столбцов · 12 записей</strong></summary>

Метаданные сохранённых снимков кода.

<table width="100%"><thead><tr><th width="330" align="left">Столбец</th><th width="670" align="left">Опре<wbr>деление</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL AUTO_<wbr>INCRE<wbr>MENT</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>file_<wbr>path</code></td><td align="left" valign="top" width="67%"><code>varchar<wbr>(<wbr>500) CHARA<wbr>CTER SET utf8mb4 COLLATE utf8m<wbr>b4_<wbr>gener<wbr>al_<wbr>ci NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>file_<wbr>hash</code></td><td align="left" valign="top" width="67%"><code>varchar<wbr>(<wbr>64) CHARA<wbr>CTER SET utf8mb4 COLLATE utf8m<wbr>b4_<wbr>gener<wbr>al_<wbr>ci NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>file_<wbr>size</code></td><td align="left" valign="top" width="67%"><code>bigint NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>snaps<wbr>hot_<wbr>date</code></td><td align="left" valign="top" width="67%"><code>datet<wbr>ime NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>is_<wbr>deleted</code></td><td align="left" valign="top" width="67%"><code>tinyint<wbr>(<wbr>1) DEFAULT &#x27;0&#x27;</code></td></tr>
</tbody></table>

</details>

<details>
<summary><strong><code>maintenance_settings</code> · 9 столбцов · 1 записей</strong></summary>

Параметры страницы обслуживания.

<table width="100%"><thead><tr><th width="330" align="left">Столбец</th><th width="670" align="left">Опре<wbr>деление</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL AUTO_<wbr>INCRE<wbr>MENT</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>is_<wbr>enabled</code></td><td align="left" valign="top" width="67%"><code>tinyint<wbr>(<wbr>1) DEFAULT &#x27;0&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>title</code></td><td align="left" valign="top" width="67%"><code>varchar<wbr>(<wbr>255) CHARA<wbr>CTER SET utf8mb4 COLLATE utf8m<wbr>b4_<wbr>gener<wbr>al_<wbr>ci DEFAULT &#x27;Техни<wbr>ческие работы&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>message</code></td><td align="left" valign="top" width="67%"><code>text CHARA<wbr>CTER SET utf8mb4 COLLATE utf8m<wbr>b4_<wbr>gener<wbr>al_<wbr>ci</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>estim<wbr>ated_<wbr>time</code></td><td align="left" valign="top" width="67%"><code>datet<wbr>ime DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>allow_<wbr>admin</code></td><td align="left" valign="top" width="67%"><code>tinyint<wbr>(<wbr>1) DEFAULT &#x27;1&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>meta_<wbr>descr<wbr>iptio<wbr>n</code></td><td align="left" valign="top" width="67%"><code>varchar<wbr>(<wbr>500) CHARA<wbr>CTER SET utf8mb4 COLLATE utf8m<wbr>b4_<wbr>gener<wbr>al_<wbr>ci DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>creat<wbr>ed_<wbr>at</code></td><td align="left" valign="top" width="67%"><code>datet<wbr>ime DEFAULT CURRE<wbr>NT_<wbr>TIMES<wbr>TAMP</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>updat<wbr>ed_<wbr>at</code></td><td align="left" valign="top" width="67%"><code>datet<wbr>ime DEFAULT CURRE<wbr>NT_<wbr>TIMES<wbr>TAMP ON UPDATE CURRE<wbr>NT_<wbr>TIMES<wbr>TAMP</code></td></tr>
</tbody></table>

</details>

<details>
<summary><strong><code>meta_settings</code> · 7 столбцов · 1 записей</strong></summary>

Заголовок и метаданные главной страницы.

<table width="100%"><thead><tr><th width="330" align="left">Столбец</th><th width="670" align="left">Опре<wbr>деление</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL AUTO_<wbr>INCRE<wbr>MENT</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>page_<wbr>name</code></td><td align="left" valign="top" width="67%"><code>varchar<wbr>(<wbr>100) NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>meta_<wbr>title</code></td><td align="left" valign="top" width="67%"><code>varchar<wbr>(<wbr>255) DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>meta_<wbr>descr<wbr>iptio<wbr>n</code></td><td align="left" valign="top" width="67%"><code>text</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>meta_<wbr>keywo<wbr>rds</code></td><td align="left" valign="top" width="67%"><code>text</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>creat<wbr>ed_<wbr>at</code></td><td align="left" valign="top" width="67%"><code>times<wbr>tamp NULL DEFAULT CURRE<wbr>NT_<wbr>TIMES<wbr>TAMP</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>updat<wbr>ed_<wbr>at</code></td><td align="left" valign="top" width="67%"><code>times<wbr>tamp NULL DEFAULT CURRE<wbr>NT_<wbr>TIMES<wbr>TAMP ON UPDATE CURRE<wbr>NT_<wbr>TIMES<wbr>TAMP</code></td></tr>
</tbody></table>

</details>

<details>
<summary><strong><code>pages</code> · 10 столбцов · 4 записей</strong></summary>

Публикуемые страницы и черновики.

<table width="100%"><thead><tr><th width="330" align="left">Столбец</th><th width="670" align="left">Опре<wbr>деление</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL AUTO_<wbr>INCRE<wbr>MENT</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>title</code></td><td align="left" valign="top" width="67%"><code>varchar<wbr>(<wbr>255) NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>slug</code></td><td align="left" valign="top" width="67%"><code>varchar<wbr>(<wbr>255) NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>content</code></td><td align="left" valign="top" width="67%"><code>text</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>meta_<wbr>title</code></td><td align="left" valign="top" width="67%"><code>varchar<wbr>(<wbr>255) DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>meta_<wbr>descr<wbr>iptio<wbr>n</code></td><td align="left" valign="top" width="67%"><code>text</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>meta_<wbr>keywo<wbr>rds</code></td><td align="left" valign="top" width="67%"><code>varchar<wbr>(<wbr>255) DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>status</code></td><td align="left" valign="top" width="67%"><code>enum<wbr>(<wbr>&#x27;publi<wbr>shed&#x27;,<wbr>&#x27;draft&#x27;) DEFAULT &#x27;draft&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>creat<wbr>ed_<wbr>at</code></td><td align="left" valign="top" width="67%"><code>times<wbr>tamp NULL DEFAULT CURRE<wbr>NT_<wbr>TIMES<wbr>TAMP</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>updat<wbr>ed_<wbr>at</code></td><td align="left" valign="top" width="67%"><code>times<wbr>tamp NULL DEFAULT CURRE<wbr>NT_<wbr>TIMES<wbr>TAMP ON UPDATE CURRE<wbr>NT_<wbr>TIMES<wbr>TAMP</code></td></tr>
</tbody></table>

</details>

<details>
<summary><strong><code>payment_settings</code> · 12 столбцов · 1 записей</strong></summary>

Параметры интерфейса расчётов и стоимость отчёта.

<table width="100%"><thead><tr><th width="330" align="left">Столбец</th><th width="670" align="left">Опре<wbr>деление</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL AUTO_<wbr>INCRE<wbr>MENT</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>merch<wbr>ant_<wbr>login</code></td><td align="left" valign="top" width="67%"><code>varchar<wbr>(<wbr>255) NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>passw<wbr>ord1</code></td><td align="left" valign="top" width="67%"><code>varchar<wbr>(<wbr>255) NOT NULL COMMENT &#x27;Пароль #1 для форми<wbr>рования подписи&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>passw<wbr>ord2</code></td><td align="left" valign="top" width="67%"><code>varchar<wbr>(<wbr>255) NOT NULL COMMENT &#x27;Пароль #2 для про<wbr>верки резу<wbr>льтата оплаты&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>test_<wbr>mode</code></td><td align="left" valign="top" width="67%"><code>tinyint<wbr>(<wbr>1) DEFAULT &#x27;1&#x27; COMMENT &#x27;Тесто<wbr>вый режим&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>is_<wbr>active</code></td><td align="left" valign="top" width="67%"><code>tinyint<wbr>(<wbr>1) DEFAULT &#x27;0&#x27; COMMENT &#x27;Вклю<wbr>чена ли оплата&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>report_<wbr>price</code></td><td align="left" valign="top" width="67%"><code>decimal<wbr>(<wbr>10,<wbr> 2) DEFAULT &#x27;500.00&#x27; COMMENT &#x27;Стои<wbr>мость одного отчета&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>result_<wbr>url</code></td><td align="left" valign="top" width="67%"><code>varchar<wbr>(<wbr>255) DEFAULT &#x27;&#x27; COMMENT &#x27;Result URL&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>succe<wbr>ss_<wbr>url</code></td><td align="left" valign="top" width="67%"><code>varchar<wbr>(<wbr>255) DEFAULT &#x27;&#x27; COMMENT &#x27;Success URL&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>fail_<wbr>url</code></td><td align="left" valign="top" width="67%"><code>varchar<wbr>(<wbr>255) DEFAULT &#x27;&#x27; COMMENT &#x27;Fail URL&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>creat<wbr>ed_<wbr>at</code></td><td align="left" valign="top" width="67%"><code>times<wbr>tamp NULL DEFAULT CURRE<wbr>NT_<wbr>TIMES<wbr>TAMP</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>updat<wbr>ed_<wbr>at</code></td><td align="left" valign="top" width="67%"><code>times<wbr>tamp NULL DEFAULT CURRE<wbr>NT_<wbr>TIMES<wbr>TAMP ON UPDATE CURRE<wbr>NT_<wbr>TIMES<wbr>TAMP</code></td></tr>
</tbody></table>

</details>

<details>
<summary><strong><code>payment_transactions</code> · 15 столбцов · 36 записей</strong></summary>

Демонстрационная история операций оплаты.

<table width="100%"><thead><tr><th width="330" align="left">Столбец</th><th width="670" align="left">Опре<wbr>деление</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL AUTO_<wbr>INCRE<wbr>MENT</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>invoi<wbr>ce_<wbr>id</code></td><td align="left" valign="top" width="67%"><code>varchar<wbr>(<wbr>100) NOT NULL COMMENT &#x27;Номер заказа&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>amount</code></td><td align="left" valign="top" width="67%"><code>decimal<wbr>(<wbr>10,<wbr> 2) NOT NULL COMMENT &#x27;Сумма платежа&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>user_<wbr>id</code></td><td align="left" valign="top" width="67%"><code>int DEFAULT NULL COMMENT &#x27;ID поль<wbr>зова<wbr>теля&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>email</code></td><td align="left" valign="top" width="67%"><code>varchar<wbr>(<wbr>255) DEFAULT NULL COMMENT &#x27;Email пла<wbr>тель<wbr>щика&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>descr<wbr>iptio<wbr>n</code></td><td align="left" valign="top" width="67%"><code>text COMMENT &#x27;Опи<wbr>сание платежа&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>input_<wbr>type</code></td><td align="left" valign="top" width="67%"><code>varchar<wbr>(<wbr>50) DEFAULT NULL COMMENT &#x27;website или inn&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>input_<wbr>value</code></td><td align="left" valign="top" width="67%"><code>varchar<wbr>(<wbr>255) DEFAULT NULL COMMENT &#x27;зна<wbr>чение для поиска&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>report_<wbr>id</code></td><td align="left" valign="top" width="67%"><code>varchar<wbr>(<wbr>100) DEFAULT NULL COMMENT &#x27;ID созда<wbr>нного отчета&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>status</code></td><td align="left" valign="top" width="67%"><code>varchar<wbr>(<wbr>50) DEFAULT &#x27;pending&#x27; COMMENT &#x27;pending,<wbr> success,<wbr> failed,<wbr> cance<wbr>lled&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>robok<wbr>assa_<wbr>invoi<wbr>ce_<wbr>id</code></td><td align="left" valign="top" width="67%"><code>varchar<wbr>(<wbr>100) DEFAULT NULL COMMENT &#x27;InvId от Robok<wbr>assa&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>payme<wbr>nt_<wbr>method</code></td><td align="left" valign="top" width="67%"><code>varchar<wbr>(<wbr>100) DEFAULT NULL COMMENT &#x27;Способ оплаты&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>paid_<wbr>at</code></td><td align="left" valign="top" width="67%"><code>datet<wbr>ime DEFAULT NULL COMMENT &#x27;Дата оплаты&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>creat<wbr>ed_<wbr>at</code></td><td align="left" valign="top" width="67%"><code>times<wbr>tamp NULL DEFAULT CURRE<wbr>NT_<wbr>TIMES<wbr>TAMP</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>updat<wbr>ed_<wbr>at</code></td><td align="left" valign="top" width="67%"><code>times<wbr>tamp NULL DEFAULT CURRE<wbr>NT_<wbr>TIMES<wbr>TAMP ON UPDATE CURRE<wbr>NT_<wbr>TIMES<wbr>TAMP</code></td></tr>
</tbody></table>

</details>

<details>
<summary><strong><code>prompts</code> · 10 столбцов · 3 записей</strong></summary>

Наборы из пяти шаблонов анализа.

<table width="100%"><thead><tr><th width="330" align="left">Столбец</th><th width="670" align="left">Опре<wbr>деление</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL AUTO_<wbr>INCRE<wbr>MENT</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>name</code></td><td align="left" valign="top" width="67%"><code>varchar<wbr>(<wbr>255) NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>prompt_<wbr>1</code></td><td align="left" valign="top" width="67%"><code>text</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>prompt_<wbr>2</code></td><td align="left" valign="top" width="67%"><code>text</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>prompt_<wbr>3</code></td><td align="left" valign="top" width="67%"><code>text</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>prompt_<wbr>4</code></td><td align="left" valign="top" width="67%"><code>text</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>prompt_<wbr>5</code></td><td align="left" valign="top" width="67%"><code>text</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>is_<wbr>active</code></td><td align="left" valign="top" width="67%"><code>tinyint<wbr>(<wbr>1) DEFAULT &#x27;1&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>creat<wbr>ed_<wbr>at</code></td><td align="left" valign="top" width="67%"><code>times<wbr>tamp NULL DEFAULT CURRE<wbr>NT_<wbr>TIMES<wbr>TAMP</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>updat<wbr>ed_<wbr>at</code></td><td align="left" valign="top" width="67%"><code>times<wbr>tamp NULL DEFAULT CURRE<wbr>NT_<wbr>TIMES<wbr>TAMP ON UPDATE CURRE<wbr>NT_<wbr>TIMES<wbr>TAMP</code></td></tr>
</tbody></table>

</details>

<details>
<summary><strong><code>reports</code> · 22 столбцов · 38 записей</strong></summary>

Реквизиты, результаты пяти разделов и состояния отчётов.

<table width="100%"><thead><tr><th width="330" align="left">Столбец</th><th width="670" align="left">Опре<wbr>деление</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL AUTO_<wbr>INCRE<wbr>MENT</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>user_<wbr>id</code></td><td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>report_<wbr>id</code></td><td align="left" valign="top" width="67%"><code>varchar<wbr>(<wbr>32) NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>input_<wbr>type</code></td><td align="left" valign="top" width="67%"><code>enum<wbr>(<wbr>&#x27;inn&#x27;,<wbr>&#x27;website&#x27;) NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>input_<wbr>value</code></td><td align="left" valign="top" width="67%"><code>varchar<wbr>(<wbr>255) NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>compa<wbr>ny_<wbr>name</code></td><td align="left" valign="top" width="67%"><code>varchar<wbr>(<wbr>500) DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>inn</code></td><td align="left" valign="top" width="67%"><code>varchar<wbr>(<wbr>20) DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>query_<wbr>type</code></td><td align="left" valign="top" width="67%"><code>varchar<wbr>(<wbr>20) DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>prompt_<wbr>set_<wbr>id</code></td><td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>result_<wbr>1</code></td><td align="left" valign="top" width="67%"><code>text</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>result_<wbr>2</code></td><td align="left" valign="top" width="67%"><code>text</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>result_<wbr>3</code></td><td align="left" valign="top" width="67%"><code>text</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>result_<wbr>4</code></td><td align="left" valign="top" width="67%"><code>text</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>result_<wbr>5</code></td><td align="left" valign="top" width="67%"><code>text</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>final_<wbr>report</code></td><td align="left" valign="top" width="67%"><code>longt<wbr>ext</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>status</code></td><td align="left" valign="top" width="67%"><code>enum<wbr>(<wbr>&#x27;pending&#x27;,<wbr>&#x27;proce<wbr>ssing&#x27;,<wbr>&#x27;compl<wbr>eted&#x27;,<wbr>&#x27;failed&#x27;) DEFAULT &#x27;pending&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>is_<wbr>frozen</code></td><td align="left" valign="top" width="67%"><code>tinyint<wbr>(<wbr>1) DEFAULT &#x27;0&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>error_<wbr>message</code></td><td align="left" valign="top" width="67%"><code>text</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>proce<wbr>ssing<wbr>_<wbr>time</code></td><td align="left" valign="top" width="67%"><code>int DEFAULT &#x27;0&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>creat<wbr>ed_<wbr>at</code></td><td align="left" valign="top" width="67%"><code>times<wbr>tamp NULL DEFAULT CURRE<wbr>NT_<wbr>TIMES<wbr>TAMP</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>updat<wbr>ed_<wbr>at</code></td><td align="left" valign="top" width="67%"><code>times<wbr>tamp NULL DEFAULT CURRE<wbr>NT_<wbr>TIMES<wbr>TAMP ON UPDATE CURRE<wbr>NT_<wbr>TIMES<wbr>TAMP</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>scena<wbr>rio_<wbr>title</code></td><td align="left" valign="top" width="67%"><code>varchar<wbr>(<wbr>255) NOT NULL DEFAULT &#x27;&#x27;</code></td></tr>
</tbody></table>

</details>

<details>
<summary><strong><code>request_logs</code> · 10 столбцов · 72 записей</strong></summary>

Примеры истории запросов.

<table width="100%"><thead><tr><th width="330" align="left">Столбец</th><th width="670" align="left">Опре<wbr>деление</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL AUTO_<wbr>INCRE<wbr>MENT</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>user_<wbr>id</code></td><td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>user_<wbr>email</code></td><td align="left" valign="top" width="67%"><code>varchar<wbr>(<wbr>255) CHARA<wbr>CTER SET utf8mb4 COLLATE utf8m<wbr>b4_<wbr>unico<wbr>de_<wbr>ci DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>ip_<wbr>address</code></td><td align="left" valign="top" width="67%"><code>varchar<wbr>(<wbr>45) CHARA<wbr>CTER SET utf8mb4 COLLATE utf8m<wbr>b4_<wbr>unico<wbr>de_<wbr>ci NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>user_<wbr>agent</code></td><td align="left" valign="top" width="67%"><code>text CHARA<wbr>CTER SET utf8mb4 COLLATE utf8m<wbr>b4_<wbr>unico<wbr>de_<wbr>ci</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>reque<wbr>sted_<wbr>url</code></td><td align="left" valign="top" width="67%"><code>varchar<wbr>(<wbr>500) CHARA<wbr>CTER SET utf8mb4 COLLATE utf8m<wbr>b4_<wbr>unico<wbr>de_<wbr>ci DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>reque<wbr>sted_<wbr>inn</code></td><td align="left" valign="top" width="67%"><code>varchar<wbr>(<wbr>50) CHARA<wbr>CTER SET utf8mb4 COLLATE utf8m<wbr>b4_<wbr>unico<wbr>de_<wbr>ci DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>reque<wbr>st_<wbr>type</code></td><td align="left" valign="top" width="67%"><code>varchar<wbr>(<wbr>50) CHARA<wbr>CTER SET utf8mb4 COLLATE utf8m<wbr>b4_<wbr>unico<wbr>de_<wbr>ci NOT NULL COMMENT &#x27;search,<wbr> report_<wbr>view,<wbr> payment,<wbr> etc&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>reque<wbr>st_<wbr>data</code></td><td align="left" valign="top" width="67%"><code>text CHARA<wbr>CTER SET utf8mb4 COLLATE utf8m<wbr>b4_<wbr>unico<wbr>de_<wbr>ci COMMENT &#x27;Допо<wbr>лни<wbr>тельные данные в JSON&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>creat<wbr>ed_<wbr>at</code></td><td align="left" valign="top" width="67%"><code>times<wbr>tamp NULL DEFAULT CURRE<wbr>NT_<wbr>TIMES<wbr>TAMP</code></td></tr>
</tbody></table>

Физические связи:

<table width="100%"><thead><tr><th align="left" width="1000">Ограничение</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>CONSTRAINT `request_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL</code></td></tr>
</tbody></table>

</details>

<details>
<summary><strong><code>smtp_settings</code> · 9 столбцов · 1 записей</strong></summary>

Поля настройки отправителя и почтового сервера.

<table width="100%"><thead><tr><th width="330" align="left">Столбец</th><th width="670" align="left">Опре<wbr>деление</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL AUTO_<wbr>INCRE<wbr>MENT</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>smtp_<wbr>host</code></td><td align="left" valign="top" width="67%"><code>varchar<wbr>(<wbr>255) NOT NULL DEFAULT &#x27;smtp.<wbr>gmail.<wbr>com&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>smtp_<wbr>port</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL DEFAULT &#x27;587&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>smtp_<wbr>usern<wbr>ame</code></td><td align="left" valign="top" width="67%"><code>varchar<wbr>(<wbr>255) NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>smtp_<wbr>passw<wbr>ord</code></td><td align="left" valign="top" width="67%"><code>varchar<wbr>(<wbr>255) NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>smtp_<wbr>secure</code></td><td align="left" valign="top" width="67%"><code>varchar<wbr>(<wbr>10) NOT NULL DEFAULT &#x27;tls&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>admin_<wbr>email</code></td><td align="left" valign="top" width="67%"><code>varchar<wbr>(<wbr>255) NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>from_<wbr>name</code></td><td align="left" valign="top" width="67%"><code>varchar<wbr>(<wbr>255) NOT NULL DEFAULT &#x27;Система про<wbr>верки&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>updat<wbr>ed_<wbr>at</code></td><td align="left" valign="top" width="67%"><code>times<wbr>tamp NULL DEFAULT CURRE<wbr>NT_<wbr>TIMES<wbr>TAMP ON UPDATE CURRE<wbr>NT_<wbr>TIMES<wbr>TAMP</code></td></tr>
</tbody></table>

</details>

<details>
<summary><strong><code>ticket_replies</code> · 6 столбцов · 32 записей</strong></summary>

Сообщения участников обращения.

<table width="100%"><thead><tr><th width="330" align="left">Столбец</th><th width="670" align="left">Опре<wbr>деление</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL AUTO_<wbr>INCRE<wbr>MENT</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>ticket_<wbr>id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL COMMENT &#x27;ID тикета&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>user_<wbr>id</code></td><td align="left" valign="top" width="67%"><code>int DEFAULT NULL COMMENT &#x27;ID поль<wbr>зова<wbr>теля <wbr>(<wbr>NULL если админ)&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>message</code></td><td align="left" valign="top" width="67%"><code>text NOT NULL COMMENT &#x27;Текст ответа&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>is_<wbr>admin</code></td><td align="left" valign="top" width="67%"><code>tinyint<wbr>(<wbr>1) DEFAULT &#x27;0&#x27; COMMENT &#x27;Ответ от адми<wbr>нистра<wbr>тора&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>creat<wbr>ed_<wbr>at</code></td><td align="left" valign="top" width="67%"><code>times<wbr>tamp NULL DEFAULT CURRE<wbr>NT_<wbr>TIMES<wbr>TAMP</code></td></tr>
</tbody></table>

Физические связи:

<table width="100%"><thead><tr><th align="left" width="1000">Ограничение</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>CONSTRAINT `ticket_replies_ibfk_1` FOREIGN KEY (`ticket_id`) REFERENCES `tickets` (`id`) ON DELETE CASCADE</code></td></tr>
</tbody></table>

</details>

<details>
<summary><strong><code>tickets</code> · 13 столбцов · 12 записей</strong></summary>

Обращения клиентов, статусы и приоритеты.

<table width="100%"><thead><tr><th width="330" align="left">Столбец</th><th width="670" align="left">Опре<wbr>деление</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL AUTO_<wbr>INCRE<wbr>MENT</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>ticket_<wbr>number</code></td><td align="left" valign="top" width="67%"><code>varchar<wbr>(<wbr>20) NOT NULL COMMENT &#x27;Номер тикета&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>user_<wbr>id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL COMMENT &#x27;ID поль<wbr>зова<wbr>теля&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>subject</code></td><td align="left" valign="top" width="67%"><code>varchar<wbr>(<wbr>255) NOT NULL COMMENT &#x27;Тема обра<wbr>щения&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>message</code></td><td align="left" valign="top" width="67%"><code>text NOT NULL COMMENT &#x27;Соо<wbr>бщение&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>categ<wbr>ory</code></td><td align="left" valign="top" width="67%"><code>varchar<wbr>(<wbr>50) DEFAULT &#x27;general&#x27; COMMENT &#x27;Кате<wbr>гория: general,<wbr> techn<wbr>ical,<wbr> payment,<wbr> bug&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>status</code></td><td align="left" valign="top" width="67%"><code>varchar<wbr>(<wbr>20) DEFAULT &#x27;open&#x27; COMMENT &#x27;Статус: open,<wbr> answe<wbr>red,<wbr> closed&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>prior<wbr>ity</code></td><td align="left" valign="top" width="67%"><code>varchar<wbr>(<wbr>20) DEFAULT &#x27;normal&#x27; COMMENT &#x27;Прио<wbr>ритет: low,<wbr> normal,<wbr> high,<wbr> urgent&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>last_<wbr>reply_<wbr>at</code></td><td align="left" valign="top" width="67%"><code>datet<wbr>ime DEFAULT NULL COMMENT &#x27;Дата после<wbr>днего ответа&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>admin_<wbr>read</code></td><td align="left" valign="top" width="67%"><code>tinyint<wbr>(<wbr>1) DEFAULT &#x27;0&#x27; COMMENT &#x27;Про<wbr>читано админом&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>user_<wbr>read</code></td><td align="left" valign="top" width="67%"><code>tinyint<wbr>(<wbr>1) DEFAULT &#x27;1&#x27; COMMENT &#x27;Про<wbr>читано поль<wbr>зова<wbr>телем&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>creat<wbr>ed_<wbr>at</code></td><td align="left" valign="top" width="67%"><code>times<wbr>tamp NULL DEFAULT CURRE<wbr>NT_<wbr>TIMES<wbr>TAMP</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>updat<wbr>ed_<wbr>at</code></td><td align="left" valign="top" width="67%"><code>times<wbr>tamp NULL DEFAULT CURRE<wbr>NT_<wbr>TIMES<wbr>TAMP ON UPDATE CURRE<wbr>NT_<wbr>TIMES<wbr>TAMP</code></td></tr>
</tbody></table>

Физические связи:

<table width="100%"><thead><tr><th align="left" width="1000">Ограничение</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>CONSTRAINT `tickets_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE</code></td></tr>
</tbody></table>

</details>

<details>
<summary><strong><code>user_activity</code> · 7 столбцов · 0 записей</strong></summary>

Структура учёта активности; в наборе записей нет.

<table width="100%"><thead><tr><th width="330" align="left">Столбец</th><th width="670" align="left">Опре<wbr>деление</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL AUTO_<wbr>INCRE<wbr>MENT</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>user_<wbr>id</code></td><td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>sessi<wbr>on_<wbr>id</code></td><td align="left" valign="top" width="67%"><code>varchar<wbr>(<wbr>255) CHARA<wbr>CTER SET utf8mb4 COLLATE utf8m<wbr>b4_<wbr>unico<wbr>de_<wbr>ci NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>ip_<wbr>address</code></td><td align="left" valign="top" width="67%"><code>varchar<wbr>(<wbr>45) CHARA<wbr>CTER SET utf8mb4 COLLATE utf8m<wbr>b4_<wbr>unico<wbr>de_<wbr>ci NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>user_<wbr>agent</code></td><td align="left" valign="top" width="67%"><code>text CHARA<wbr>CTER SET utf8mb4 COLLATE utf8m<wbr>b4_<wbr>unico<wbr>de_<wbr>ci</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>last_<wbr>activ<wbr>ity</code></td><td align="left" valign="top" width="67%"><code>times<wbr>tamp NULL DEFAULT CURRE<wbr>NT_<wbr>TIMES<wbr>TAMP ON UPDATE CURRE<wbr>NT_<wbr>TIMES<wbr>TAMP</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>creat<wbr>ed_<wbr>at</code></td><td align="left" valign="top" width="67%"><code>times<wbr>tamp NULL DEFAULT CURRE<wbr>NT_<wbr>TIMES<wbr>TAMP</code></td></tr>
</tbody></table>

</details>

<details>
<summary><strong><code>users</code> · 11 столбцов · 12 записей</strong></summary>

Демонстрационные пользователи и роли.

<table width="100%"><thead><tr><th width="330" align="left">Столбец</th><th width="670" align="left">Опре<wbr>деление</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>id</code></td><td align="left" valign="top" width="67%"><code>int NOT NULL AUTO_<wbr>INCRE<wbr>MENT</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>email</code></td><td align="left" valign="top" width="67%"><code>varchar<wbr>(<wbr>255) NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>passw<wbr>ord</code></td><td align="left" valign="top" width="67%"><code>varchar<wbr>(<wbr>255) NOT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>role</code></td><td align="left" valign="top" width="67%"><code>enum<wbr>(<wbr>&#x27;user&#x27;,<wbr>&#x27;admin&#x27;) DEFAULT &#x27;user&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>creat<wbr>ed_<wbr>at</code></td><td align="left" valign="top" width="67%"><code>times<wbr>tamp NULL DEFAULT CURRE<wbr>NT_<wbr>TIMES<wbr>TAMP</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>updat<wbr>ed_<wbr>at</code></td><td align="left" valign="top" width="67%"><code>times<wbr>tamp NULL DEFAULT CURRE<wbr>NT_<wbr>TIMES<wbr>TAMP ON UPDATE CURRE<wbr>NT_<wbr>TIMES<wbr>TAMP</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>delet<wbr>ed_<wbr>at</code></td><td align="left" valign="top" width="67%"><code>times<wbr>tamp NULL DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>last_<wbr>login</code></td><td align="left" valign="top" width="67%"><code>times<wbr>tamp NULL DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>status</code></td><td align="left" valign="top" width="67%"><code>enum<wbr>(<wbr>&#x27;active&#x27;,<wbr>&#x27;blocked&#x27;) DEFAULT &#x27;active&#x27;</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>usern<wbr>ame</code></td><td align="left" valign="top" width="67%"><code>varchar<wbr>(<wbr>64) DEFAULT NULL</code></td></tr>
<tr><td align="left" valign="top" width="33%"><code>displ<wbr>ay_<wbr>name</code></td><td align="left" valign="top" width="67%"><code>varchar<wbr>(<wbr>120) DEFAULT NULL</code></td></tr>
</tbody></table>

</details>

## Связи приложения

Отдельно от FOREIGN KEY используются `reports.user_id`, `payment_transactions.user_id/report_id`, `admin_notes.admin_id`, `user_activity.user_id`, `reports.prompt_set_id` и автор сообщения `ticket_replies.user_id`. Эти поля не объявляются физическими внешними ключами на обзорной схеме.
