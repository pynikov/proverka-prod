# Карта интерфейса

Версия 1.0.0. Перечень включает публичные страницы, два клиентских профиля и администратора, вложенные вкладки, формы и колонки таблиц. Общие формы входа/выхода и повторяющиеся действия строк сгруппированы; значения паролей и полей записей здесь не публикуются.

<details>
<summary><strong>Главная страница · Посетитель</strong></summary>

Роль: **Посетитель** · адрес `/`.

**Форма 1: `GET /search.php`**

<table width="100%"><thead><tr><th width="330" align="left">Поле или дей&shy;ствие</th><th width="670" align="left">Тип и вари&shy;анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>q</code></td><td align="left" valign="top" width="67%">text · Компа&shy;ния или рекви&shy;зиты</td></tr>
<tr><td align="left" valign="top" width="33%"><code>button</code></td><td align="left" valign="top" width="67%">button · Очи&shy;стить поиск</td></tr>
<tr><td align="left" valign="top" width="33%"><code>button</code></td><td align="left" valign="top" width="67%">submit · Найти отчёт</td></tr>
<tr><td align="left" valign="top" width="33%"><code>search_type</code></td><td align="left" valign="top" width="67%">radio · ИНН/ОГРН</td></tr>
<tr><td align="left" valign="top" width="33%"><code>search_type</code></td><td align="left" valign="top" width="67%">radio · Сайт компа&shy;нии</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>Выбор кабинета · Посетитель</strong></summary>

Роль: **Посетитель** · адрес `/login.php`.

**Форма 1: `POST /login.php`** · 3 повторения в строках

<table width="100%"><thead><tr><th width="330" align="left">Поле или дей&shy;ствие</th><th width="670" align="left">Тип и вари&shy;анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>csrf</code></td><td align="left" valign="top" width="67%">hidden · csrf</td></tr>
<tr><td align="left" valign="top" width="33%"><code>demo_role</code></td><td align="left" valign="top" width="67%">hidden · demo_role</td></tr>
<tr><td align="left" valign="top" width="33%"><code>button</code></td><td align="left" valign="top" width="67%">submit · Открыть демо</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>Возможности сервиса · Посетитель</strong></summary>

Роль: **Посетитель** · адрес `/services.php`.


</details>

<details>
<summary><strong>Как это работает · Посетитель</strong></summary>

Роль: **Посетитель** · адрес `/how-it-works.php`.


</details>

<details>
<summary><strong>Вопросы и ответы · Посетитель</strong></summary>

Роль: **Посетитель** · адрес `/faq.php`.


</details>

<details>
<summary><strong>О проекте · Посетитель</strong></summary>

Роль: **Посетитель** · адрес `/page.php?slug=about`.


</details>

<details>
<summary><strong>Демонстрационные данные · Посетитель</strong></summary>

Роль: **Посетитель** · адрес `/page.php?slug=demo-data`.


</details>

<details>
<summary><strong>Информация о поддержке · Посетитель</strong></summary>

Роль: **Посетитель** · адрес `/page.php?slug=support-info`.


</details>

<details>
<summary><strong>Публичные отчёты · Посетитель</strong></summary>

Роль: **Посетитель** · адрес `/search.php`.

**Форма 1: `GET /search.php`**

<table width="100%"><thead><tr><th width="330" align="left">Поле или дей&shy;ствие</th><th width="670" align="left">Тип и вари&shy;анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>q</code></td><td align="left" valign="top" width="67%">search · Компа&shy;ния или рекви&shy;зиты</td></tr>
<tr><td align="left" valign="top" width="33%"><code>button</code></td><td align="left" valign="top" width="67%">submit · Найти</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>Поиск по ИНН · Посетитель</strong></summary>

Роль: **Посетитель** · адрес `/search.php?q=7707083893`.

**Форма 1: `GET /search.php`**

<table width="100%"><thead><tr><th width="330" align="left">Поле или дей&shy;ствие</th><th width="670" align="left">Тип и вари&shy;анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>q</code></td><td align="left" valign="top" width="67%">search · Компа&shy;ния или рекви&shy;зиты</td></tr>
<tr><td align="left" valign="top" width="33%"><code>button</code></td><td align="left" valign="top" width="67%">submit · Найти</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>Пустая выдача поиска · Посетитель</strong></summary>

Роль: **Посетитель** · адрес `/search.php?q=нетсовпадений 8274`.

**Форма 1: `GET /search.php`**

<table width="100%"><thead><tr><th width="330" align="left">Поле или дей&shy;ствие</th><th width="670" align="left">Тип и вари&shy;анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>q</code></td><td align="left" valign="top" width="67%">search · Компа&shy;ния или рекви&shy;зиты</td></tr>
<tr><td align="left" valign="top" width="33%"><code>button</code></td><td align="left" valign="top" width="67%">submit · Найти</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>Публичный отчёт · Посетитель</strong></summary>

Роль: **Посетитель** · адрес `/report.php?id=babe4a87a8d1f7425af25307ae78b81b`.


</details>

<details>
<summary><strong>Страница обслуживания · Посетитель</strong></summary>

Роль: **Посетитель** · адрес `/maintenance.php`.


</details>

<details>
<summary><strong>Страница не найдена · Посетитель</strong></summary>

Роль: **Посетитель** · адрес `/report.php?id=missing`.


</details>

<details>
<summary><strong>Экран недоступного действия · Посетитель</strong></summary>

Роль: **Посетитель** · адрес `/register.php`.


</details>

<details>
<summary><strong>Кабинет клиента · Клиент</strong></summary>

Роль: **Клиент** · адрес `/user-dashboard.php`.

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th width="330" align="left">Поле или дей&shy;ствие</th><th width="670" align="left">Тип и вари&shy;анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>csrf</code></td><td align="left" valign="top" width="67%">hidden · csrf</td></tr>
<tr><td align="left" valign="top" width="33%"><code>button</code></td><td align="left" valign="top" width="67%">submit · Выйти</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>Следующая страница отчётов · Клиент</strong></summary>

Роль: **Клиент** · адрес `/user-dashboard.php?page=2`.

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th width="330" align="left">Поле или дей&shy;ствие</th><th width="670" align="left">Тип и вари&shy;анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>csrf</code></td><td align="left" valign="top" width="67%">hidden · csrf</td></tr>
<tr><td align="left" valign="top" width="33%"><code>button</code></td><td align="left" valign="top" width="67%">submit · Выйти</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>История оплат · Клиент</strong></summary>

Роль: **Клиент** · адрес `/user-dashboard.php?tab=payments`.

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th width="330" align="left">Поле или дей&shy;ствие</th><th width="670" align="left">Тип и вари&shy;анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>csrf</code></td><td align="left" valign="top" width="67%">hidden · csrf</td></tr>
<tr><td align="left" valign="top" width="33%"><code>button</code></td><td align="left" valign="top" width="67%">submit · Выйти</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>Профиль клиента · Клиент</strong></summary>

Роль: **Клиент** · адрес `/user-dashboard.php?tab=profile`.

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th width="330" align="left">Поле или дей&shy;ствие</th><th width="670" align="left">Тип и вари&shy;анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>csrf</code></td><td align="left" valign="top" width="67%">hidden · csrf</td></tr>
<tr><td align="left" valign="top" width="33%"><code>button</code></td><td align="left" valign="top" width="67%">submit · Выйти</td></tr>
</tbody></table>

**Форма 2: `POST ?tab=profile`**

<table width="100%"><thead><tr><th width="330" align="left">Поле или дей&shy;ствие</th><th width="670" align="left">Тип и вари&shy;анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>action</code></td><td align="left" valign="top" width="67%">hidden · action</td></tr>
<tr><td align="left" valign="top" width="33%"><code>email</code></td><td align="left" valign="top" width="67%">email · Эле&shy;ктро&shy;нная почта</td></tr>
<tr><td align="left" valign="top" width="33%"><code>button</code></td><td align="left" valign="top" width="67%">submit · Сохра&shy;нить изме&shy;нения</td></tr>
</tbody></table>

**Форма 3: `POST ?tab=profile`**

<table width="100%"><thead><tr><th width="330" align="left">Поле или дей&shy;ствие</th><th width="670" align="left">Тип и вари&shy;анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>action</code></td><td align="left" valign="top" width="67%">hidden · action</td></tr>
<tr><td align="left" valign="top" width="33%"><code>current_password</code></td><td align="left" valign="top" width="67%">password · Текущий пароль</td></tr>
<tr><td align="left" valign="top" width="33%"><code>new_password</code></td><td align="left" valign="top" width="67%">password · Новый пароль</td></tr>
<tr><td align="left" valign="top" width="33%"><code>confirm_password</code></td><td align="left" valign="top" width="67%">password · Подтве&shy;рдите новый пароль</td></tr>
<tr><td align="left" valign="top" width="33%"><code>button</code></td><td align="left" valign="top" width="67%">submit · Изме&shy;нить пароль</td></tr>
</tbody></table>

**Форма 4: `POST ?tab=profile`**

<table width="100%"><thead><tr><th width="330" align="left">Поле или дей&shy;ствие</th><th width="670" align="left">Тип и вари&shy;анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>action</code></td><td align="left" valign="top" width="67%">hidden · action</td></tr>
<tr><td align="left" valign="top" width="33%"><code>confirm_delete</code></td><td align="left" valign="top" width="67%">checkbox · Я понимаю после&shy;дствия и хочу удалить профиль</td></tr>
<tr><td align="left" valign="top" width="33%"><code>delete_password</code></td><td align="left" valign="top" width="67%">password · Введите пароль для подтве&shy;рждения:</td></tr>
<tr><td align="left" valign="top" width="33%"><code>button</code></td><td align="left" valign="top" width="67%">button · Отмена</td></tr>
<tr><td align="left" valign="top" width="33%"><code>button</code></td><td align="left" valign="top" width="67%">submit · Удалить профиль</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>История входов · Клиент</strong></summary>

Роль: **Клиент** · адрес `/user-dashboard.php?tab=logs`.

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th width="330" align="left">Поле или дей&shy;ствие</th><th width="670" align="left">Тип и вари&shy;анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>csrf</code></td><td align="left" valign="top" width="67%">hidden · csrf</td></tr>
<tr><td align="left" valign="top" width="33%"><code>button</code></td><td align="left" valign="top" width="67%">submit · Выйти</td></tr>
</tbody></table>

**Таблица 1:** `Дата и время`, `Действие`, `IP адрес`, `Браузер`, `ОС`, `Устройство`.


</details>

<details>
<summary><strong>Обращения клиента · Клиент</strong></summary>

Роль: **Клиент** · адрес `/support.php`.

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th width="330" align="left">Поле или дей&shy;ствие</th><th width="670" align="left">Тип и вари&shy;анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>csrf</code></td><td align="left" valign="top" width="67%">hidden · csrf</td></tr>
<tr><td align="left" valign="top" width="33%"><code>button</code></td><td align="left" valign="top" width="67%">submit · Выйти</td></tr>
</tbody></table>

**Форма 2: `POST /support.php`**

<table width="100%"><thead><tr><th width="330" align="left">Поле или дей&shy;ствие</th><th width="670" align="left">Тип и вари&shy;анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>category</code></td><td align="left" valign="top" width="67%">select-one · category · Общие вопросы, Техни&shy;ческая про&shy;блема, Вопрос по оплате, Ошибка на сайте</td></tr>
<tr><td align="left" valign="top" width="33%"><code>subject</code></td><td align="left" valign="top" width="67%">text · Кратко опишите про&shy;блему</td></tr>
<tr><td align="left" valign="top" width="33%"><code>message</code></td><td align="left" valign="top" width="67%">textarea · Опишите вашу про&shy;блему или вопрос подро&shy;бно...</td></tr>
<tr><td align="left" valign="top" width="33%"><code>create_ticket</code></td><td align="left" valign="top" width="67%">submit · create_ticket</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>Переписка по обращению · Клиент</strong></summary>

Роль: **Клиент** · адрес `/support.php?view=1`.

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th width="330" align="left">Поле или дей&shy;ствие</th><th width="670" align="left">Тип и вари&shy;анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>csrf</code></td><td align="left" valign="top" width="67%">hidden · csrf</td></tr>
<tr><td align="left" valign="top" width="33%"><code>button</code></td><td align="left" valign="top" width="67%">submit · Выйти</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>Отчёт клиента · Клиент</strong></summary>

Роль: **Клиент** · адрес `/report.php?id=43cb914504d5a8206d2fe4ab582adaff`.

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th width="330" align="left">Поле или дей&shy;ствие</th><th width="670" align="left">Тип и вари&shy;анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>csrf</code></td><td align="left" valign="top" width="67%">hidden · csrf</td></tr>
<tr><td align="left" valign="top" width="33%"><code>button</code></td><td align="left" valign="top" width="67%">submit · Выйти</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>Выход из кабинета · Клиент</strong></summary>

Роль: **Клиент** · адрес `/logout.php`.

**Форма 1: `POST /logout.php`** · 2 повторения в строках

<table width="100%"><thead><tr><th width="330" align="left">Поле или дей&shy;ствие</th><th width="670" align="left">Тип и вари&shy;анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>csrf</code></td><td align="left" valign="top" width="67%">hidden · csrf</td></tr>
<tr><td align="left" valign="top" width="33%"><code>button</code></td><td align="left" valign="top" width="67%">submit · Выйти</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>Состояние отчёта: pending · Клиент</strong></summary>

Роль: **Клиент** · адрес `/report.php?id=bd2989914f8c594745ea2ce26d45e718`.

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th width="330" align="left">Поле или дей&shy;ствие</th><th width="670" align="left">Тип и вари&shy;анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>csrf</code></td><td align="left" valign="top" width="67%">hidden · csrf</td></tr>
<tr><td align="left" valign="top" width="33%"><code>button</code></td><td align="left" valign="top" width="67%">submit · Выйти</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>Состояние отчёта: processing · Клиент</strong></summary>

Роль: **Клиент** · адрес `/report.php?id=87709cb1a6cecf46cd02f9a9478bd92a`.

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th width="330" align="left">Поле или дей&shy;ствие</th><th width="670" align="left">Тип и вари&shy;анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>csrf</code></td><td align="left" valign="top" width="67%">hidden · csrf</td></tr>
<tr><td align="left" valign="top" width="33%"><code>button</code></td><td align="left" valign="top" width="67%">submit · Выйти</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>Приостановленный отчёт · Клиент</strong></summary>

Роль: **Клиент** · адрес `/report.php?id=9bd272d537c49a2530a4f46f7207ccd2`.

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th width="330" align="left">Поле или дей&shy;ствие</th><th width="670" align="left">Тип и вари&shy;анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>csrf</code></td><td align="left" valign="top" width="67%">hidden · csrf</td></tr>
<tr><td align="left" valign="top" width="33%"><code>button</code></td><td align="left" valign="top" width="67%">submit · Выйти</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>Кабинет другого клиента · Клиент — другой профиль</strong></summary>

Роль: **Клиент — другой профиль** · адрес `/user-dashboard.php`.

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th width="330" align="left">Поле или дей&shy;ствие</th><th width="670" align="left">Тип и вари&shy;анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>csrf</code></td><td align="left" valign="top" width="67%">hidden · csrf</td></tr>
<tr><td align="left" valign="top" width="33%"><code>button</code></td><td align="left" valign="top" width="67%">submit · Выйти</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>Отчёт с ошибкой · Клиент — другой профиль</strong></summary>

Роль: **Клиент — другой профиль** · адрес `/report.php?id=d1dea7b7e880bb8c042872b1205bd19c`.

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th width="330" align="left">Поле или дей&shy;ствие</th><th width="670" align="left">Тип и вари&shy;анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>csrf</code></td><td align="left" valign="top" width="67%">hidden · csrf</td></tr>
<tr><td align="left" valign="top" width="33%"><code>button</code></td><td align="left" valign="top" width="67%">submit · Выйти</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>Панель администратора · Администратор</strong></summary>

Роль: **Администратор** · адрес `/admin-dashboard.php`.

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th width="330" align="left">Поле или дей&shy;ствие</th><th width="670" align="left">Тип и вари&shy;анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>csrf</code></td><td align="left" valign="top" width="67%">hidden · csrf</td></tr>
<tr><td align="left" valign="top" width="33%"><code>button</code></td><td align="left" valign="top" width="67%">submit · Выйти</td></tr>
</tbody></table>

**Форма 2: `POST /admin-dashboard.php`** · 6 повторений в строках

<table width="100%"><thead><tr><th width="330" align="left">Поле или дей&shy;ствие</th><th width="670" align="left">Тип и вари&shy;анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>note_id</code></td><td align="left" valign="top" width="67%">hidden · note_id</td></tr>
<tr><td align="left" valign="top" width="33%"><code>toggle_note</code></td><td align="left" valign="top" width="67%">submit · Изме&shy;нить статус заметки</td></tr>
</tbody></table>

**Форма 3: `POST /admin-dashboard.php`** · 6 повторений в строках

<table width="100%"><thead><tr><th width="330" align="left">Поле или дей&shy;ствие</th><th width="670" align="left">Тип и вари&shy;анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>note_id</code></td><td align="left" valign="top" width="67%">hidden · note_id</td></tr>
<tr><td align="left" valign="top" width="33%"><code>delete_note</code></td><td align="left" valign="top" width="67%">submit · Удалить заметку</td></tr>
</tbody></table>

**Форма 4: `POST /admin-dashboard.php`**

<table width="100%"><thead><tr><th width="330" align="left">Поле или дей&shy;ствие</th><th width="670" align="left">Тип и вари&shy;анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>note_text</code></td><td align="left" valign="top" width="67%">text · Новая заметка...</td></tr>
<tr><td align="left" valign="top" width="33%"><code>add_note</code></td><td align="left" valign="top" width="67%">submit · add_note</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>Показатели за год · Администратор</strong></summary>

Роль: **Администратор** · адрес `/admin-dashboard.php?period=year`.

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th width="330" align="left">Поле или дей&shy;ствие</th><th width="670" align="left">Тип и вари&shy;анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>csrf</code></td><td align="left" valign="top" width="67%">hidden · csrf</td></tr>
<tr><td align="left" valign="top" width="33%"><code>button</code></td><td align="left" valign="top" width="67%">submit · Выйти</td></tr>
</tbody></table>

**Форма 2: `POST /admin-dashboard.php`** · 6 повторений в строках

<table width="100%"><thead><tr><th width="330" align="left">Поле или дей&shy;ствие</th><th width="670" align="left">Тип и вари&shy;анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>note_id</code></td><td align="left" valign="top" width="67%">hidden · note_id</td></tr>
<tr><td align="left" valign="top" width="33%"><code>toggle_note</code></td><td align="left" valign="top" width="67%">submit · Изме&shy;нить статус заметки</td></tr>
</tbody></table>

**Форма 3: `POST /admin-dashboard.php`** · 6 повторений в строках

<table width="100%"><thead><tr><th width="330" align="left">Поле или дей&shy;ствие</th><th width="670" align="left">Тип и вари&shy;анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>note_id</code></td><td align="left" valign="top" width="67%">hidden · note_id</td></tr>
<tr><td align="left" valign="top" width="33%"><code>delete_note</code></td><td align="left" valign="top" width="67%">submit · Удалить заметку</td></tr>
</tbody></table>

**Форма 4: `POST /admin-dashboard.php`**

<table width="100%"><thead><tr><th width="330" align="left">Поле или дей&shy;ствие</th><th width="670" align="left">Тип и вари&shy;анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>note_text</code></td><td align="left" valign="top" width="67%">text · Новая заметка...</td></tr>
<tr><td align="left" valign="top" width="33%"><code>add_note</code></td><td align="left" valign="top" width="67%">submit · add_note</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>Все отчёты · Администратор</strong></summary>

Роль: **Администратор** · адрес `/admin-reports.php`.

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th width="330" align="left">Поле или дей&shy;ствие</th><th width="670" align="left">Тип и вари&shy;анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>csrf</code></td><td align="left" valign="top" width="67%">hidden · csrf</td></tr>
<tr><td align="left" valign="top" width="33%"><code>button</code></td><td align="left" valign="top" width="67%">submit · Выйти</td></tr>
</tbody></table>

**Форма 2: `GET /admin-reports.php`**

<table width="100%"><thead><tr><th width="330" align="left">Поле или дей&shy;ствие</th><th width="670" align="left">Тип и вари&shy;анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>status</code></td><td align="left" valign="top" width="67%">select-one · status · Все статусы, Ожи&shy;дание, Обра&shy;ботка, Заве&shy;ршено, Ошибка</td></tr>
<tr><td align="left" valign="top" width="33%"><code>frozen</code></td><td align="left" valign="top" width="67%">select-one · frozen · Все, Акти&shy;вные, Замо&shy;роже&shy;нные</td></tr>
<tr><td align="left" valign="top" width="33%"><code>search</code></td><td align="left" valign="top" width="67%">text · ИНН, сайт или ID отчета</td></tr>
<tr><td align="left" valign="top" width="33%"><code>button</code></td><td align="left" valign="top" width="67%">submit · Найти</td></tr>
</tbody></table>

**Форма 3: `POST /admin-reports.php`** · 25 повторений в строках

<table width="100%"><thead><tr><th width="330" align="left">Поле или дей&shy;ствие</th><th width="670" align="left">Тип и вари&shy;анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>report_id</code></td><td align="left" valign="top" width="67%">hidden · report_id</td></tr>
<tr><td align="left" valign="top" width="33%"><code>action</code></td><td align="left" valign="top" width="67%">submit · action</td></tr>
<tr><td align="left" valign="top" width="33%"><code>action</code></td><td align="left" valign="top" width="67%">submit · action</td></tr>
</tbody></table>

**Таблица 1:** `ID`, `Входные данные`, `Тип`, `Статус`, `Дата создания`, `Время`, `Ссылка`, `Действия`.


</details>

<details>
<summary><strong>Карточка отчёта · Администратор</strong></summary>

Роль: **Администратор** · адрес `/admin-report-view.php?id=43cb914504d5a8206d2fe4ab582adaff`.

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th width="330" align="left">Поле или дей&shy;ствие</th><th width="670" align="left">Тип и вари&shy;анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>csrf</code></td><td align="left" valign="top" width="67%">hidden · csrf</td></tr>
<tr><td align="left" valign="top" width="33%"><code>button</code></td><td align="left" valign="top" width="67%">submit · Выйти</td></tr>
</tbody></table>

**Форма 2: `POST /admin-report-view.php`**

<table width="100%"><thead><tr><th width="330" align="left">Поле или дей&shy;ствие</th><th width="670" align="left">Тип и вари&shy;анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>input_value</code></td><td align="left" valign="top" width="67%">text · input_value</td></tr>
<tr><td align="left" valign="top" width="33%"><code>button</code></td><td align="left" valign="top" width="67%">button · Раздел 1</td></tr>
<tr><td align="left" valign="top" width="33%"><code>button</code></td><td align="left" valign="top" width="67%">button · Раздел 2</td></tr>
<tr><td align="left" valign="top" width="33%"><code>button</code></td><td align="left" valign="top" width="67%">button · Раздел 3</td></tr>
<tr><td align="left" valign="top" width="33%"><code>button</code></td><td align="left" valign="top" width="67%">button · Раздел 4</td></tr>
<tr><td align="left" valign="top" width="33%"><code>button</code></td><td align="left" valign="top" width="67%">button · Раздел 5</td></tr>
<tr><td align="left" valign="top" width="33%"><code>result_1</code></td><td align="left" valign="top" width="67%">textarea · result_1</td></tr>
<tr><td align="left" valign="top" width="33%"><code>result_2</code></td><td align="left" valign="top" width="67%">textarea · result_2</td></tr>
<tr><td align="left" valign="top" width="33%"><code>result_3</code></td><td align="left" valign="top" width="67%">textarea · result_3</td></tr>
<tr><td align="left" valign="top" width="33%"><code>result_4</code></td><td align="left" valign="top" width="67%">textarea · result_4</td></tr>
<tr><td align="left" valign="top" width="33%"><code>result_5</code></td><td align="left" valign="top" width="67%">textarea · result_5</td></tr>
<tr><td align="left" valign="top" width="33%"><code>save_report</code></td><td align="left" valign="top" width="67%">submit · save_report</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>Клиенты · Администратор</strong></summary>

Роль: **Администратор** · адрес `/admin-users.php`.

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th width="330" align="left">Поле или дей&shy;ствие</th><th width="670" align="left">Тип и вари&shy;анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>csrf</code></td><td align="left" valign="top" width="67%">hidden · csrf</td></tr>
<tr><td align="left" valign="top" width="33%"><code>button</code></td><td align="left" valign="top" width="67%">submit · Выйти</td></tr>
</tbody></table>

**Форма 2: `POST /admin-users.php`** · 24 повторения в строках

<table width="100%"><thead><tr><th width="330" align="left">Поле или дей&shy;ствие</th><th width="670" align="left">Тип и вари&shy;анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>action</code></td><td align="left" valign="top" width="67%">hidden · action</td></tr>
<tr><td align="left" valign="top" width="33%"><code>user_id</code></td><td align="left" valign="top" width="67%">hidden · user_id</td></tr>
<tr><td align="left" valign="top" width="33%"><code>button</code></td><td align="left" valign="top" width="67%">submit · </td></tr>
</tbody></table>

**Форма 3: `POST /admin-users.php`**

<table width="100%"><thead><tr><th width="330" align="left">Поле или дей&shy;ствие</th><th width="670" align="left">Тип и вари&shy;анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>action</code></td><td align="left" valign="top" width="67%">hidden · action</td></tr>
<tr><td align="left" valign="top" width="33%"><code>user_id</code></td><td align="left" valign="top" width="67%">hidden · user_id</td></tr>
<tr><td align="left" valign="top" width="33%"><code>email</code></td><td align="left" valign="top" width="67%">email · email</td></tr>
<tr><td align="left" valign="top" width="33%"><code>password</code></td><td align="left" valign="top" width="67%">password · Оста&shy;вьте пустым, чтобы не менять</td></tr>
<tr><td align="left" valign="top" width="33%"><code>role</code></td><td align="left" valign="top" width="67%">select-one · role · Поль&shy;зова&shy;тель, Адми&shy;нистра&shy;тор</td></tr>
<tr><td align="left" valign="top" width="33%"><code>status</code></td><td align="left" valign="top" width="67%">select-one · status · Активен, Забло&shy;кирован</td></tr>
<tr><td align="left" valign="top" width="33%"><code>button</code></td><td align="left" valign="top" width="67%">button · Закрыть</td></tr>
<tr><td align="left" valign="top" width="33%"><code>button</code></td><td align="left" valign="top" width="67%">submit · Сохра&shy;нить изме&shy;нения</td></tr>
</tbody></table>

**Таблица 1:** `ID`, `Email`, `Роль`, `Статус`, `Отчетов`, `Входов`, `Последний вход`, `Регистрация`, `Действия`.


</details>

<details>
<summary><strong>Журнал регистраций · Администратор</strong></summary>

Роль: **Администратор** · адрес `/admin-logs.php`.

<table width="100%"><thead><tr><th width="330" align="left">Вкладка</th><th width="670" align="left">Иде&shy;нти&shy;фикатор</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%">Все реги&shy;страции</td><td align="left" valign="top" width="67%"><code>tab-all</code></td></tr>
<tr><td align="left" valign="top" width="33%">Сегодня</td><td align="left" valign="top" width="67%"><code>tab-today</code></td></tr>
<tr><td align="left" valign="top" width="33%">Неделя</td><td align="left" valign="top" width="67%"><code>tab-week</code></td></tr>
<tr><td align="left" valign="top" width="33%">Месяц</td><td align="left" valign="top" width="67%"><code>tab-month</code></td></tr>
</tbody></table>

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th width="330" align="left">Поле или дей&shy;ствие</th><th width="670" align="left">Тип и вари&shy;анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>csrf</code></td><td align="left" valign="top" width="67%">hidden · csrf</td></tr>
<tr><td align="left" valign="top" width="33%"><code>button</code></td><td align="left" valign="top" width="67%">submit · Выйти</td></tr>
</tbody></table>

**Таблица 1:** `ID`, `Email`, `Роль`, `Статус`, `Дата регистрации`.

**Таблица 2:** `ID`, `Email`, `Роль`, `Статус`, `Время`.

**Таблица 3:** `ID`, `Email`, `Роль`, `Статус`, `Дата регистрации`.

**Таблица 4:** `ID`, `Email`, `Роль`, `Статус`, `Дата регистрации`.


</details>

<details>
<summary><strong>Настройки почты · Администратор</strong></summary>

Роль: **Администратор** · адрес `/admin-smtp-settings.php`.

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th width="330" align="left">Поле или дей&shy;ствие</th><th width="670" align="left">Тип и вари&shy;анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>csrf</code></td><td align="left" valign="top" width="67%">hidden · csrf</td></tr>
<tr><td align="left" valign="top" width="33%"><code>button</code></td><td align="left" valign="top" width="67%">submit · Выйти</td></tr>
</tbody></table>

**Форма 2: `POST /admin-smtp-settings.php`**

<table width="100%"><thead><tr><th width="330" align="left">Поле или дей&shy;ствие</th><th width="670" align="left">Тип и вари&shy;анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>smtp_host</code></td><td align="left" valign="top" width="67%">text · SMTP Сервер</td></tr>
<tr><td align="left" valign="top" width="33%"><code>smtp_port</code></td><td align="left" valign="top" width="67%">number · SMTP Порт</td></tr>
<tr><td align="left" valign="top" width="33%"><code>smtp_secure</code></td><td align="left" valign="top" width="67%">select-one · Тип шифро&shy;вания · TLS, SSL</td></tr>
<tr><td align="left" valign="top" width="33%"><code>smtp_username</code></td><td align="left" valign="top" width="67%">email · SMTP Логин (Email)</td></tr>
<tr><td align="left" valign="top" width="33%"><code>smtp_password</code></td><td align="left" valign="top" width="67%">password · SMTP Пароль</td></tr>
<tr><td align="left" valign="top" width="33%"><code>admin_email</code></td><td align="left" valign="top" width="67%">email · Email адми&shy;нистра&shy;тора</td></tr>
<tr><td align="left" valign="top" width="33%"><code>from_name</code></td><td align="left" valign="top" width="67%">text · Имя отпра&shy;вителя</td></tr>
<tr><td align="left" valign="top" width="33%"><code>save_smtp</code></td><td align="left" valign="top" width="67%">submit · save_smtp</td></tr>
</tbody></table>

**Форма 3: `POST /admin-smtp-settings.php`**

<table width="100%"><thead><tr><th width="330" align="left">Поле или дей&shy;ствие</th><th width="670" align="left">Тип и вари&shy;анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>test_email</code></td><td align="left" valign="top" width="67%">email · Email полу&shy;чателя</td></tr>
<tr><td align="left" valign="top" width="33%"><code>test_smtp</code></td><td align="left" valign="top" width="67%">submit · test_smtp</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>Платежные настройки · Администратор</strong></summary>

Роль: **Администратор** · адрес `/admin-payment.php`.

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th width="330" align="left">Поле или дей&shy;ствие</th><th width="670" align="left">Тип и вари&shy;анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>csrf</code></td><td align="left" valign="top" width="67%">hidden · csrf</td></tr>
<tr><td align="left" valign="top" width="33%"><code>button</code></td><td align="left" valign="top" width="67%">submit · Выйти</td></tr>
</tbody></table>

**Форма 2: `POST /admin-payment.php`**

<table width="100%"><thead><tr><th width="330" align="left">Поле или дей&shy;ствие</th><th width="670" align="left">Тип и вари&shy;анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>merchant_login</code></td><td align="left" valign="top" width="67%">text · merchant_login</td></tr>
<tr><td align="left" valign="top" width="33%"><code>password1</code></td><td align="left" valign="top" width="67%">text · password1</td></tr>
<tr><td align="left" valign="top" width="33%"><code>password2</code></td><td align="left" valign="top" width="67%">text · password2</td></tr>
<tr><td align="left" valign="top" width="33%"><code>result_url</code></td><td align="left" valign="top" width="67%">text · /payment-result.php</td></tr>
<tr><td align="left" valign="top" width="33%"><code>success_url</code></td><td align="left" valign="top" width="67%">text · /payment-success.php</td></tr>
<tr><td align="left" valign="top" width="33%"><code>fail_url</code></td><td align="left" valign="top" width="67%">text · /payment-fail.php</td></tr>
<tr><td align="left" valign="top" width="33%"><code>report_price</code></td><td align="left" valign="top" width="67%">number · report_price</td></tr>
<tr><td align="left" valign="top" width="33%"><code>test_mode</code></td><td align="left" valign="top" width="67%">checkbox · test_mode</td></tr>
<tr><td align="left" valign="top" width="33%"><code>is_active</code></td><td align="left" valign="top" width="67%">checkbox · is_active</td></tr>
<tr><td align="left" valign="top" width="33%"><code>save_settings</code></td><td align="left" valign="top" width="67%">submit · save_settings</td></tr>
</tbody></table>

**Таблица 1:** `ID заказа`, `Сумма`, `Email`, `Статус`, `Дата создания`, `Дата оплаты`.


</details>

<details>
<summary><strong>Шаблоны анализа · Администратор</strong></summary>

Роль: **Администратор** · адрес `/admin-prompts.php`.

<table width="100%"><thead><tr><th width="330" align="left">Вкладка</th><th width="670" align="left">Иде&shy;нти&shy;фикатор</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%">Все наборы промтов</td><td align="left" valign="top" width="67%"><code>tab-list</code></td></tr>
<tr><td align="left" valign="top" width="33%">Создать набор</td><td align="left" valign="top" width="67%"><code>tab-create</code></td></tr>
</tbody></table>

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th width="330" align="left">Поле или дей&shy;ствие</th><th width="670" align="left">Тип и вари&shy;анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>csrf</code></td><td align="left" valign="top" width="67%">hidden · csrf</td></tr>
<tr><td align="left" valign="top" width="33%"><code>button</code></td><td align="left" valign="top" width="67%">submit · Выйти</td></tr>
</tbody></table>

**Форма 2: `POST /admin-prompts.php`**

<table width="100%"><thead><tr><th width="330" align="left">Поле или дей&shy;ствие</th><th width="670" align="left">Тип и вари&shy;анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>name</code></td><td align="left" valign="top" width="67%">text · Напри&shy;мер: Анализ компа&shy;нии по ИНН</td></tr>
<tr><td align="left" valign="top" width="33%"><code>prompt_1</code></td><td align="left" valign="top" width="67%">textarea · Введите первый промт для анализа...</td></tr>
<tr><td align="left" valign="top" width="33%"><code>prompt_2</code></td><td align="left" valign="top" width="67%">textarea · Введите второй промт (нео&shy;бяза&shy;тельно)...</td></tr>
<tr><td align="left" valign="top" width="33%"><code>prompt_3</code></td><td align="left" valign="top" width="67%">textarea · Введите третий промт (нео&shy;бяза&shy;тельно)...</td></tr>
<tr><td align="left" valign="top" width="33%"><code>prompt_4</code></td><td align="left" valign="top" width="67%">textarea · Введите четве&shy;ртый промт (нео&shy;бяза&shy;тельно)...</td></tr>
<tr><td align="left" valign="top" width="33%"><code>prompt_5</code></td><td align="left" valign="top" width="67%">textarea · Введите пятый промт (нео&shy;бяза&shy;тельно)...</td></tr>
<tr><td align="left" valign="top" width="33%"><code>is_active</code></td><td align="left" valign="top" width="67%">checkbox · Акти&shy;вный набор</td></tr>
<tr><td align="left" valign="top" width="33%"><code>save_prompts</code></td><td align="left" valign="top" width="67%">submit · save_prompts</td></tr>
</tbody></table>

**Таблица 1:** `ID`, `Название`, `Количество промтов`, `Статус`, `Дата создания`, `Действия`.


</details>

<details>
<summary><strong>Форма шаблона · Администратор</strong></summary>

Роль: **Администратор** · адрес `/admin-prompts.php?edit=1`.

<table width="100%"><thead><tr><th width="330" align="left">Вкладка</th><th width="670" align="left">Иде&shy;нти&shy;фикатор</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%">Все наборы промтов</td><td align="left" valign="top" width="67%"><code>tab-list</code></td></tr>
<tr><td align="left" valign="top" width="33%">Реда&shy;кти&shy;ровать</td><td align="left" valign="top" width="67%"><code>tab-create</code></td></tr>
</tbody></table>

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th width="330" align="left">Поле или дей&shy;ствие</th><th width="670" align="left">Тип и вари&shy;анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>csrf</code></td><td align="left" valign="top" width="67%">hidden · csrf</td></tr>
<tr><td align="left" valign="top" width="33%"><code>button</code></td><td align="left" valign="top" width="67%">submit · Выйти</td></tr>
</tbody></table>

**Форма 2: `POST /admin-prompts.php`**

<table width="100%"><thead><tr><th width="330" align="left">Поле или дей&shy;ствие</th><th width="670" align="left">Тип и вари&shy;анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>prompt_id</code></td><td align="left" valign="top" width="67%">hidden · prompt_id</td></tr>
<tr><td align="left" valign="top" width="33%"><code>name</code></td><td align="left" valign="top" width="67%">text · Напри&shy;мер: Анализ компа&shy;нии по ИНН</td></tr>
<tr><td align="left" valign="top" width="33%"><code>prompt_1</code></td><td align="left" valign="top" width="67%">textarea · Введите первый промт для анализа...</td></tr>
<tr><td align="left" valign="top" width="33%"><code>prompt_2</code></td><td align="left" valign="top" width="67%">textarea · Введите второй промт (нео&shy;бяза&shy;тельно)...</td></tr>
<tr><td align="left" valign="top" width="33%"><code>prompt_3</code></td><td align="left" valign="top" width="67%">textarea · Введите третий промт (нео&shy;бяза&shy;тельно)...</td></tr>
<tr><td align="left" valign="top" width="33%"><code>prompt_4</code></td><td align="left" valign="top" width="67%">textarea · Введите четве&shy;ртый промт (нео&shy;бяза&shy;тельно)...</td></tr>
<tr><td align="left" valign="top" width="33%"><code>prompt_5</code></td><td align="left" valign="top" width="67%">textarea · Введите пятый промт (нео&shy;бяза&shy;тельно)...</td></tr>
<tr><td align="left" valign="top" width="33%"><code>is_active</code></td><td align="left" valign="top" width="67%">checkbox · Акти&shy;вный набор</td></tr>
<tr><td align="left" valign="top" width="33%"><code>save_prompts</code></td><td align="left" valign="top" width="67%">submit · save_prompts</td></tr>
</tbody></table>

**Таблица 1:** `ID`, `Название`, `Количество промтов`, `Статус`, `Дата создания`, `Действия`.


</details>

<details>
<summary><strong>Страницы · Администратор</strong></summary>

Роль: **Администратор** · адрес `/admin-pages.php`.

<table width="100%"><thead><tr><th width="330" align="left">Вкладка</th><th width="670" align="left">Иде&shy;нти&shy;фикатор</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%">Все стра&shy;ницы</td><td align="left" valign="top" width="67%"><code>tab-list</code></td></tr>
<tr><td align="left" valign="top" width="33%">Создать стра&shy;ницу</td><td align="left" valign="top" width="67%"><code>tab-create</code></td></tr>
</tbody></table>

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th width="330" align="left">Поле или дей&shy;ствие</th><th width="670" align="left">Тип и вари&shy;анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>csrf</code></td><td align="left" valign="top" width="67%">hidden · csrf</td></tr>
<tr><td align="left" valign="top" width="33%"><code>button</code></td><td align="left" valign="top" width="67%">submit · Выйти</td></tr>
</tbody></table>

**Форма 2: `POST /admin-pages.php`**

<table width="100%"><thead><tr><th width="330" align="left">Поле или дей&shy;ствие</th><th width="670" align="left">Тип и вари&shy;анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>title</code></td><td align="left" valign="top" width="67%">text · Введите заго&shy;ловок</td></tr>
<tr><td align="left" valign="top" width="33%"><code>slug</code></td><td align="left" valign="top" width="67%">text · url-stranitsy</td></tr>
<tr><td align="left" valign="top" width="33%"><code>content</code></td><td align="left" valign="top" width="67%">textarea · content</td></tr>
<tr><td align="left" valign="top" width="33%"><code>status</code></td><td align="left" valign="top" width="67%">select-one · status · Черно&shy;вик, Опу&shy;бли&shy;ковано</td></tr>
<tr><td align="left" valign="top" width="33%"><code>meta_title</code></td><td align="left" valign="top" width="67%">text · SEO заго&shy;ловок</td></tr>
<tr><td align="left" valign="top" width="33%"><code>meta_description</code></td><td align="left" valign="top" width="67%">textarea · SEO опи&shy;сание</td></tr>
<tr><td align="left" valign="top" width="33%"><code>meta_keywords</code></td><td align="left" valign="top" width="67%">text · ключ 1, ключ 2</td></tr>
<tr><td align="left" valign="top" width="33%"><code>save_page</code></td><td align="left" valign="top" width="67%">submit · save_page</td></tr>
</tbody></table>

**Таблица 1:** `ID`, `Заголовок`, `Адрес страницы`, `Статус`, `Дата создания`, `Действия`.


</details>

<details>
<summary><strong>Редактор страницы · Администратор</strong></summary>

Роль: **Администратор** · адрес `/admin-pages.php?edit=4`.

<table width="100%"><thead><tr><th width="330" align="left">Вкладка</th><th width="670" align="left">Иде&shy;нти&shy;фикатор</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%">Все стра&shy;ницы</td><td align="left" valign="top" width="67%"><code>tab-list</code></td></tr>
<tr><td align="left" valign="top" width="33%">Реда&shy;кти&shy;ровать</td><td align="left" valign="top" width="67%"><code>tab-create</code></td></tr>
</tbody></table>

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th width="330" align="left">Поле или дей&shy;ствие</th><th width="670" align="left">Тип и вари&shy;анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>csrf</code></td><td align="left" valign="top" width="67%">hidden · csrf</td></tr>
<tr><td align="left" valign="top" width="33%"><code>button</code></td><td align="left" valign="top" width="67%">submit · Выйти</td></tr>
</tbody></table>

**Форма 2: `POST /admin-pages.php`**

<table width="100%"><thead><tr><th width="330" align="left">Поле или дей&shy;ствие</th><th width="670" align="left">Тип и вари&shy;анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>page_id</code></td><td align="left" valign="top" width="67%">hidden · page_id</td></tr>
<tr><td align="left" valign="top" width="33%"><code>title</code></td><td align="left" valign="top" width="67%">text · Введите заго&shy;ловок</td></tr>
<tr><td align="left" valign="top" width="33%"><code>slug</code></td><td align="left" valign="top" width="67%">text · url-stranitsy</td></tr>
<tr><td align="left" valign="top" width="33%"><code>content</code></td><td align="left" valign="top" width="67%">textarea · content</td></tr>
<tr><td align="left" valign="top" width="33%"><code>status</code></td><td align="left" valign="top" width="67%">select-one · status · Черно&shy;вик, Опу&shy;бли&shy;ковано</td></tr>
<tr><td align="left" valign="top" width="33%"><code>meta_title</code></td><td align="left" valign="top" width="67%">text · SEO заго&shy;ловок</td></tr>
<tr><td align="left" valign="top" width="33%"><code>meta_description</code></td><td align="left" valign="top" width="67%">textarea · SEO опи&shy;сание</td></tr>
<tr><td align="left" valign="top" width="33%"><code>meta_keywords</code></td><td align="left" valign="top" width="67%">text · ключ 1, ключ 2</td></tr>
<tr><td align="left" valign="top" width="33%"><code>save_page</code></td><td align="left" valign="top" width="67%">submit · save_page</td></tr>
</tbody></table>

**Таблица 1:** `ID`, `Заголовок`, `Адрес страницы`, `Статус`, `Дата создания`, `Действия`.


</details>

<details>
<summary><strong>Черновик страницы · Администратор</strong></summary>

Роль: **Администратор** · адрес `/admin-pages.php?edit=7`.

<table width="100%"><thead><tr><th width="330" align="left">Вкладка</th><th width="670" align="left">Иде&shy;нти&shy;фикатор</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%">Все стра&shy;ницы</td><td align="left" valign="top" width="67%"><code>tab-list</code></td></tr>
<tr><td align="left" valign="top" width="33%">Реда&shy;кти&shy;ровать</td><td align="left" valign="top" width="67%"><code>tab-create</code></td></tr>
</tbody></table>

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th width="330" align="left">Поле или дей&shy;ствие</th><th width="670" align="left">Тип и вари&shy;анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>csrf</code></td><td align="left" valign="top" width="67%">hidden · csrf</td></tr>
<tr><td align="left" valign="top" width="33%"><code>button</code></td><td align="left" valign="top" width="67%">submit · Выйти</td></tr>
</tbody></table>

**Форма 2: `POST /admin-pages.php`**

<table width="100%"><thead><tr><th width="330" align="left">Поле или дей&shy;ствие</th><th width="670" align="left">Тип и вари&shy;анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>page_id</code></td><td align="left" valign="top" width="67%">hidden · page_id</td></tr>
<tr><td align="left" valign="top" width="33%"><code>title</code></td><td align="left" valign="top" width="67%">text · Введите заго&shy;ловок</td></tr>
<tr><td align="left" valign="top" width="33%"><code>slug</code></td><td align="left" valign="top" width="67%">text · url-stranitsy</td></tr>
<tr><td align="left" valign="top" width="33%"><code>content</code></td><td align="left" valign="top" width="67%">textarea · content</td></tr>
<tr><td align="left" valign="top" width="33%"><code>status</code></td><td align="left" valign="top" width="67%">select-one · status · Черно&shy;вик, Опу&shy;бли&shy;ковано</td></tr>
<tr><td align="left" valign="top" width="33%"><code>meta_title</code></td><td align="left" valign="top" width="67%">text · SEO заго&shy;ловок</td></tr>
<tr><td align="left" valign="top" width="33%"><code>meta_description</code></td><td align="left" valign="top" width="67%">textarea · SEO опи&shy;сание</td></tr>
<tr><td align="left" valign="top" width="33%"><code>meta_keywords</code></td><td align="left" valign="top" width="67%">text · ключ 1, ключ 2</td></tr>
<tr><td align="left" valign="top" width="33%"><code>save_page</code></td><td align="left" valign="top" width="67%">submit · save_page</td></tr>
</tbody></table>

**Таблица 1:** `ID`, `Заголовок`, `Адрес страницы`, `Статус`, `Дата создания`, `Действия`.


</details>

<details>
<summary><strong>Рекламные блоки · Администратор</strong></summary>

Роль: **Администратор** · адрес `/admin-ads.php`.

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th width="330" align="left">Поле или дей&shy;ствие</th><th width="670" align="left">Тип и вари&shy;анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>csrf</code></td><td align="left" valign="top" width="67%">hidden · csrf</td></tr>
<tr><td align="left" valign="top" width="33%"><code>button</code></td><td align="left" valign="top" width="67%">submit · Выйти</td></tr>
</tbody></table>

**Форма 2: `POST /admin-ads.php`**

<table width="100%"><thead><tr><th width="330" align="left">Поле или дей&shy;ствие</th><th width="670" align="left">Тип и вари&shy;анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>is_active_1</code></td><td align="left" valign="top" width="67%">checkbox · </td></tr>
<tr><td align="left" valign="top" width="33%"><code>ad_code_1</code></td><td align="left" valign="top" width="67%">textarea · HTML, JavaScript или iframe рекла&shy;много блока. <a href="UI_CATALOG.json">Полный пример</a></td></tr>
<tr><td align="left" valign="top" width="33%"><code>is_active_2</code></td><td align="left" valign="top" width="67%">checkbox · </td></tr>
<tr><td align="left" valign="top" width="33%"><code>ad_code_2</code></td><td align="left" valign="top" width="67%">textarea · HTML, JavaScript или iframe рекла&shy;много блока. <a href="UI_CATALOG.json">Полный пример</a></td></tr>
<tr><td align="left" valign="top" width="33%"><code>is_active_3</code></td><td align="left" valign="top" width="67%">checkbox · </td></tr>
<tr><td align="left" valign="top" width="33%"><code>ad_code_3</code></td><td align="left" valign="top" width="67%">textarea · HTML, JavaScript или iframe рекла&shy;много блока. <a href="UI_CATALOG.json">Полный пример</a></td></tr>
<tr><td align="left" valign="top" width="33%"><code>is_active_4</code></td><td align="left" valign="top" width="67%">checkbox · </td></tr>
<tr><td align="left" valign="top" width="33%"><code>ad_code_4</code></td><td align="left" valign="top" width="67%">textarea · HTML, JavaScript или iframe рекла&shy;много блока. <a href="UI_CATALOG.json">Полный пример</a></td></tr>
<tr><td align="left" valign="top" width="33%"><code>is_active_5</code></td><td align="left" valign="top" width="67%">checkbox · </td></tr>
<tr><td align="left" valign="top" width="33%"><code>ad_code_5</code></td><td align="left" valign="top" width="67%">textarea · HTML, JavaScript или iframe рекла&shy;много блока. <a href="UI_CATALOG.json">Полный пример</a></td></tr>
<tr><td align="left" valign="top" width="33%"><code>save_ads</code></td><td align="left" valign="top" width="67%">submit · save_ads</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>Контроль файлов · Администратор</strong></summary>

Роль: **Администратор** · адрес `/admin-antivirus.php`.

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th width="330" align="left">Поле или дей&shy;ствие</th><th width="670" align="left">Тип и вари&shy;анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>csrf</code></td><td align="left" valign="top" width="67%">hidden · csrf</td></tr>
<tr><td align="left" valign="top" width="33%"><code>button</code></td><td align="left" valign="top" width="67%">submit · Выйти</td></tr>
</tbody></table>

**Форма 2: `POST /admin-antivirus.php`**

<table width="100%"><thead><tr><th width="330" align="left">Поле или дей&shy;ствие</th><th width="670" align="left">Тип и вари&shy;анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>create_snapshot</code></td><td align="left" valign="top" width="67%">submit · create_snapshot</td></tr>
</tbody></table>

**Форма 3: `POST /admin-antivirus.php`**

<table width="100%"><thead><tr><th width="330" align="left">Поле или дей&shy;ствие</th><th width="670" align="left">Тип и вари&shy;анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>check_changes</code></td><td align="left" valign="top" width="67%">submit · check_changes</td></tr>
</tbody></table>

**Форма 4: `POST /admin-antivirus.php`**

<table width="100%"><thead><tr><th width="330" align="left">Поле или дей&shy;ствие</th><th width="670" align="left">Тип и вари&shy;анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>clear_snapshots</code></td><td align="left" valign="top" width="67%">submit · clear_snapshots</td></tr>
</tbody></table>

**Таблица 1:** `Дата создания`, `Файлов`, `Общий размер`.


</details>

<details>
<summary><strong>История запросов · Администратор</strong></summary>

Роль: **Администратор** · адрес `/admin-security.php`.

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th width="330" align="left">Поле или дей&shy;ствие</th><th width="670" align="left">Тип и вари&shy;анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>csrf</code></td><td align="left" valign="top" width="67%">hidden · csrf</td></tr>
<tr><td align="left" valign="top" width="33%"><code>button</code></td><td align="left" valign="top" width="67%">submit · Выйти</td></tr>
</tbody></table>

**Форма 2: `GET /admin-security.php`**

<table width="100%"><thead><tr><th width="330" align="left">Поле или дей&shy;ствие</th><th width="670" align="left">Тип и вари&shy;анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>date_from</code></td><td align="left" valign="top" width="67%">date · date_from</td></tr>
<tr><td align="left" valign="top" width="33%"><code>date_to</code></td><td align="left" valign="top" width="67%">date · date_to</td></tr>
<tr><td align="left" valign="top" width="33%"><code>ip</code></td><td align="left" valign="top" width="67%">text · 192.168.1.1</td></tr>
<tr><td align="left" valign="top" width="33%"><code>user</code></td><td align="left" valign="top" width="67%">text · Email или ID</td></tr>
<tr><td align="left" valign="top" width="33%"><code>type</code></td><td align="left" valign="top" width="67%">select-one · type · Все типы, Поиск, Созда&shy;ние отчета, Про&shy;смотр отчета, Ини&shy;циация оплаты, Успе&shy;шная оплата, Авто&shy;ризация, Реги&shy;страция</td></tr>
<tr><td align="left" valign="top" width="33%"><code>button</code></td><td align="left" valign="top" width="67%">submit · Фильтр</td></tr>
</tbody></table>

**Форма 3: `POST /admin-security.php`**

<table width="100%"><thead><tr><th width="330" align="left">Поле или дей&shy;ствие</th><th width="670" align="left">Тип и вари&shy;анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>button</code></td><td align="left" valign="top" width="67%">button · </td></tr>
<tr><td align="left" valign="top" width="33%"><code>clear_period</code></td><td align="left" valign="top" width="67%">radio · Очи&shy;стить всю историю</td></tr>
<tr><td align="left" valign="top" width="33%"><code>clear_period</code></td><td align="left" valign="top" width="67%">radio · Удалить записи старше</td></tr>
<tr><td align="left" valign="top" width="33%"><code>days</code></td><td align="left" valign="top" width="67%">number · days</td></tr>
<tr><td align="left" valign="top" width="33%"><code>clear_period</code></td><td align="left" valign="top" width="67%">radio · Удалить за период</td></tr>
<tr><td align="left" valign="top" width="33%"><code>clear_date_from</code></td><td align="left" valign="top" width="67%">date · С</td></tr>
<tr><td align="left" valign="top" width="33%"><code>clear_date_to</code></td><td align="left" valign="top" width="67%">date · По</td></tr>
<tr><td align="left" valign="top" width="33%"><code>button</code></td><td align="left" valign="top" width="67%">button · Отмена</td></tr>
<tr><td align="left" valign="top" width="33%"><code>clear_history</code></td><td align="left" valign="top" width="67%">submit · clear_history</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>Метаданные и служебные файлы · Администратор</strong></summary>

Роль: **Администратор** · адрес `/admin-seo-settings.php`.

<table width="100%"><thead><tr><th width="330" align="left">Вкладка</th><th width="670" align="left">Иде&shy;нти&shy;фикатор</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%">Мета-теги</td><td align="left" valign="top" width="67%"><code>tab-meta</code></td></tr>
<tr><td align="left" valign="top" width="33%">robots.txt</td><td align="left" valign="top" width="67%"><code>tab-robots</code></td></tr>
<tr><td align="left" valign="top" width="33%">.htaccess</td><td align="left" valign="top" width="67%"><code>tab-htaccess</code></td></tr>
</tbody></table>

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th width="330" align="left">Поле или дей&shy;ствие</th><th width="670" align="left">Тип и вари&shy;анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>csrf</code></td><td align="left" valign="top" width="67%">hidden · csrf</td></tr>
<tr><td align="left" valign="top" width="33%"><code>button</code></td><td align="left" valign="top" width="67%">submit · Выйти</td></tr>
</tbody></table>

**Форма 2: `POST /admin-seo-settings.php`**

<table width="100%"><thead><tr><th width="330" align="left">Поле или дей&shy;ствие</th><th width="670" align="left">Тип и вари&shy;анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>meta_title</code></td><td align="left" valign="top" width="67%">text · Заго&shy;ловок стра&shy;ницы для пои&shy;сковых систем</td></tr>
<tr><td align="left" valign="top" width="33%"><code>meta_description</code></td><td align="left" valign="top" width="67%">textarea · Опи&shy;сание стра&shy;ницы для пои&shy;сковых систем</td></tr>
<tr><td align="left" valign="top" width="33%"><code>meta_keywords</code></td><td align="left" valign="top" width="67%">text · Клю&shy;чевые слова через запятую</td></tr>
<tr><td align="left" valign="top" width="33%"><code>save_meta</code></td><td align="left" valign="top" width="67%">submit · save_meta</td></tr>
</tbody></table>

**Форма 3: `POST /admin-seo-settings.php`**

<table width="100%"><thead><tr><th width="330" align="left">Поле или дей&shy;ствие</th><th width="670" align="left">Тип и вари&shy;анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>robots_content</code></td><td align="left" valign="top" width="67%">textarea · robots_content</td></tr>
<tr><td align="left" valign="top" width="33%"><code>save_robots</code></td><td align="left" valign="top" width="67%">submit · save_robots</td></tr>
</tbody></table>

**Форма 4: `POST /admin-seo-settings.php`**

<table width="100%"><thead><tr><th width="330" align="left">Поле или дей&shy;ствие</th><th width="670" align="left">Тип и вари&shy;анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>htaccess_content</code></td><td align="left" valign="top" width="67%">textarea · htaccess_content</td></tr>
<tr><td align="left" valign="top" width="33%"><code>save_htaccess</code></td><td align="left" valign="top" width="67%">submit · save_htaccess</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>Все обращения · Администратор</strong></summary>

Роль: **Администратор** · адрес `/admin-tickets.php`.

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th width="330" align="left">Поле или дей&shy;ствие</th><th width="670" align="left">Тип и вари&shy;анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>csrf</code></td><td align="left" valign="top" width="67%">hidden · csrf</td></tr>
<tr><td align="left" valign="top" width="33%"><code>button</code></td><td align="left" valign="top" width="67%">submit · Выйти</td></tr>
</tbody></table>

**Форма 2: `GET /admin-tickets.php`**

<table width="100%"><thead><tr><th width="330" align="left">Поле или дей&shy;ствие</th><th width="670" align="left">Тип и вари&shy;анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>status</code></td><td align="left" valign="top" width="67%">select-one · status · Все, Откры&shy;тые, Отве&shy;ченные, Закры&shy;тые</td></tr>
<tr><td align="left" valign="top" width="33%"><code>priority</code></td><td align="left" valign="top" width="67%">select-one · priority · Все, Срочные, Высокие, Обычные, Низкие</td></tr>
<tr><td align="left" valign="top" width="33%"><code>category</code></td><td align="left" valign="top" width="67%">select-one · category · Все, Общие вопросы, Техни&shy;ческие, Оплата, Ошибки</td></tr>
<tr><td align="left" valign="top" width="33%"><code>per_page</code></td><td align="left" valign="top" width="67%">select-one · per_page · 25, 50, 100, 200</td></tr>
</tbody></table>

**Форма 3: `POST /admin-tickets.php`**

<table width="100%"><thead><tr><th width="330" align="left">Поле или дей&shy;ствие</th><th width="670" align="left">Тип и вари&shy;анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>button</code></td><td align="left" valign="top" width="67%">button · </td></tr>
<tr><td align="left" valign="top" width="33%"><code>delete_type</code></td><td align="left" valign="top" width="67%">radio · Удалить ВСЕ тикеты
                                Будут удалены все тикеты и все ответы</td></tr>
<tr><td align="left" valign="top" width="33%"><code>delete_type</code></td><td align="left" valign="top" width="67%">radio · Удалить только закры&shy;тые тикеты
                                Будут удалены тикеты со ста&shy;тусом &quot;Закрыт&quot;</td></tr>
<tr><td align="left" valign="top" width="33%"><code>delete_type</code></td><td align="left" valign="top" width="67%">radio · Удалить тикеты старше N дней</td></tr>
<tr><td align="left" valign="top" width="33%"><code>days</code></td><td align="left" valign="top" width="67%">number · days</td></tr>
<tr><td align="left" valign="top" width="33%"><code>button</code></td><td align="left" valign="top" width="67%">button · Отмена</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="UI_CATALOG.json" title="delete_all_tickets">Удалить все</a></td><td align="left" valign="top" width="67%">submit · Уда&shy;ление всех обра&shy;щений</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>Переписка администратора · Администратор</strong></summary>

Роль: **Администратор** · адрес `/admin-tickets.php?view=1`.

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th width="330" align="left">Поле или дей&shy;ствие</th><th width="670" align="left">Тип и вари&shy;анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>csrf</code></td><td align="left" valign="top" width="67%">hidden · csrf</td></tr>
<tr><td align="left" valign="top" width="33%"><code>button</code></td><td align="left" valign="top" width="67%">submit · Выйти</td></tr>
</tbody></table>

**Форма 2: `POST /admin-tickets.php`**

<table width="100%"><thead><tr><th width="330" align="left">Поле или дей&shy;ствие</th><th width="670" align="left">Тип и вари&shy;анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>ticket_id</code></td><td align="left" valign="top" width="67%">hidden · ticket_id</td></tr>
<tr><td align="left" valign="top" width="33%"><code>priority</code></td><td align="left" valign="top" width="67%">select-one · priority · Низкий, Обычный, Высокий, Срочный</td></tr>
<tr><td align="left" valign="top" width="33%"><code>change_priority</code></td><td align="left" valign="top" width="67%">hidden · change_priority</td></tr>
</tbody></table>

**Форма 3: `POST /admin-tickets.php`**

<table width="100%"><thead><tr><th width="330" align="left">Поле или дей&shy;ствие</th><th width="670" align="left">Тип и вари&shy;анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>button</code></td><td align="left" valign="top" width="67%">button · </td></tr>
<tr><td align="left" valign="top" width="33%"><code>delete_type</code></td><td align="left" valign="top" width="67%">radio · Удалить ВСЕ тикеты
                                Будут удалены все тикеты и все ответы</td></tr>
<tr><td align="left" valign="top" width="33%"><code>delete_type</code></td><td align="left" valign="top" width="67%">radio · Удалить только закры&shy;тые тикеты
                                Будут удалены тикеты со ста&shy;тусом &quot;Закрыт&quot;</td></tr>
<tr><td align="left" valign="top" width="33%"><code>delete_type</code></td><td align="left" valign="top" width="67%">radio · Удалить тикеты старше N дней</td></tr>
<tr><td align="left" valign="top" width="33%"><code>days</code></td><td align="left" valign="top" width="67%">number · days</td></tr>
<tr><td align="left" valign="top" width="33%"><code>button</code></td><td align="left" valign="top" width="67%">button · Отмена</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="UI_CATALOG.json" title="delete_all_tickets">Удалить все</a></td><td align="left" valign="top" width="67%">submit · Уда&shy;ление всех обра&shy;щений</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>Карта сайта · Администратор</strong></summary>

Роль: **Администратор** · адрес `/admin-sitemap.php`.

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th width="330" align="left">Поле или дей&shy;ствие</th><th width="670" align="left">Тип и вари&shy;анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>csrf</code></td><td align="left" valign="top" width="67%">hidden · csrf</td></tr>
<tr><td align="left" valign="top" width="33%"><code>button</code></td><td align="left" valign="top" width="67%">submit · Выйти</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>Настройки обслуживания · Администратор</strong></summary>

Роль: **Администратор** · адрес `/admin-maintenance.php`.

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th width="330" align="left">Поле или дей&shy;ствие</th><th width="670" align="left">Тип и вари&shy;анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>csrf</code></td><td align="left" valign="top" width="67%">hidden · csrf</td></tr>
<tr><td align="left" valign="top" width="33%"><code>button</code></td><td align="left" valign="top" width="67%">submit · Выйти</td></tr>
</tbody></table>

**Форма 2: `POST /admin-maintenance.php`**

<table width="100%"><thead><tr><th width="330" align="left">Поле или дей&shy;ствие</th><th width="670" align="left">Тип и вари&shy;анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>is_enabled</code></td><td align="left" valign="top" width="67%">checkbox · Вклю&shy;чить режим обслу&shy;живания
                                При вклю&shy;чении сайт будет недо&shy;ступен для посе&shy;тителей</td></tr>
<tr><td align="left" valign="top" width="33%"><code>title</code></td><td align="left" valign="top" width="67%">text · title</td></tr>
<tr><td align="left" valign="top" width="33%"><code>message</code></td><td align="left" valign="top" width="67%">textarea · message</td></tr>
<tr><td align="left" valign="top" width="33%"><code>meta_description</code></td><td align="left" valign="top" width="67%">textarea · meta_description</td></tr>
<tr><td align="left" valign="top" width="33%"><code>estimated_time</code></td><td align="left" valign="top" width="67%">datetime-local · estimated_time</td></tr>
<tr><td align="left" valign="top" width="33%"><code>allow_admin</code></td><td align="left" valign="top" width="67%">checkbox · Разре&shy;шить доступ адми&shy;нистра&shy;торам
                                Адми&shy;нистра&shy;торы смогут рабо&shy;тать с сайтом в режиме обслу&shy;живания</td></tr>
<tr><td align="left" valign="top" width="33%"><code>save_settings</code></td><td align="left" valign="top" width="67%">submit · save_settings</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>Выход администратора · Администратор</strong></summary>

Роль: **Администратор** · адрес `/logout.php`.

**Форма 1: `POST /logout.php`** · 2 повторения в строках

<table width="100%"><thead><tr><th width="330" align="left">Поле или дей&shy;ствие</th><th width="670" align="left">Тип и вари&shy;анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>csrf</code></td><td align="left" valign="top" width="67%">hidden · csrf</td></tr>
<tr><td align="left" valign="top" width="33%"><code>button</code></td><td align="left" valign="top" width="67%">submit · Выйти</td></tr>
</tbody></table>

</details>
