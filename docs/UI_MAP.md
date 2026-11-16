# Карта интерфейса

Версия 1.0.0. Перечень включает публичные страницы, два клиентских профиля и администратора, вложенные вкладки, формы и колонки таблиц. Общие формы входа/выхода и повторяющиеся действия строк сгруппированы; значения паролей и полей записей здесь не публикуются.

<details>
<summary><strong>Главная страница · Посетитель</strong></summary>

Роль: **Посетитель** · адрес `/`.

**Форма 1: `GET /search.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или действие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / варианты</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>q</code></td><td align="left" valign="top">text</td><td align="left" valign="top">Компания или реквизиты</td></tr>
<tr><td align="left" valign="top"><code>button</code></td><td align="left" valign="top">button</td><td align="left" valign="top">Очистить поиск</td></tr>
<tr><td align="left" valign="top"><code>button</code></td><td align="left" valign="top">submit</td><td align="left" valign="top">Найти отчёт</td></tr>
<tr><td align="left" valign="top"><code>search_type</code></td><td align="left" valign="top">radio</td><td align="left" valign="top">ИНН/ОГРН</td></tr>
<tr><td align="left" valign="top"><code>search_type</code></td><td align="left" valign="top">radio</td><td align="left" valign="top">Сайт компании</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>Выбор кабинета · Посетитель</strong></summary>

Роль: **Посетитель** · адрес `/login.php`.

**Форма 1: `POST /login.php`** · 3 повторения в строках

<table width="100%"><thead><tr><th width="250" align="left">Поле или действие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / варианты</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>csrf</code></td><td align="left" valign="top">hidden</td><td align="left" valign="top">csrf</td></tr>
<tr><td align="left" valign="top"><code>demo_role</code></td><td align="left" valign="top">hidden</td><td align="left" valign="top">demo_role</td></tr>
<tr><td align="left" valign="top"><code>button</code></td><td align="left" valign="top">submit</td><td align="left" valign="top">Открыть демо</td></tr>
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

<table width="100%"><thead><tr><th width="250" align="left">Поле или действие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / варианты</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>q</code></td><td align="left" valign="top">search</td><td align="left" valign="top">Компания или реквизиты</td></tr>
<tr><td align="left" valign="top"><code>button</code></td><td align="left" valign="top">submit</td><td align="left" valign="top">Найти</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>Поиск по ИНН · Посетитель</strong></summary>

Роль: **Посетитель** · адрес `/search.php?q=7707083893`.

**Форма 1: `GET /search.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или действие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / варианты</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>q</code></td><td align="left" valign="top">search</td><td align="left" valign="top">Компания или реквизиты</td></tr>
<tr><td align="left" valign="top"><code>button</code></td><td align="left" valign="top">submit</td><td align="left" valign="top">Найти</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>Пустая выдача поиска · Посетитель</strong></summary>

Роль: **Посетитель** · адрес `/search.php?q=нетсовпадений 8274`.

**Форма 1: `GET /search.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или действие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / варианты</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>q</code></td><td align="left" valign="top">search</td><td align="left" valign="top">Компания или реквизиты</td></tr>
<tr><td align="left" valign="top"><code>button</code></td><td align="left" valign="top">submit</td><td align="left" valign="top">Найти</td></tr>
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

<table width="100%"><thead><tr><th width="250" align="left">Поле или действие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / варианты</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>csrf</code></td><td align="left" valign="top">hidden</td><td align="left" valign="top">csrf</td></tr>
<tr><td align="left" valign="top"><code>button</code></td><td align="left" valign="top">submit</td><td align="left" valign="top">Выйти</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>Следующая страница отчётов · Клиент</strong></summary>

Роль: **Клиент** · адрес `/user-dashboard.php?page=2`.

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или действие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / варианты</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>csrf</code></td><td align="left" valign="top">hidden</td><td align="left" valign="top">csrf</td></tr>
<tr><td align="left" valign="top"><code>button</code></td><td align="left" valign="top">submit</td><td align="left" valign="top">Выйти</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>История оплат · Клиент</strong></summary>

Роль: **Клиент** · адрес `/user-dashboard.php?tab=payments`.

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или действие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / варианты</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>csrf</code></td><td align="left" valign="top">hidden</td><td align="left" valign="top">csrf</td></tr>
<tr><td align="left" valign="top"><code>button</code></td><td align="left" valign="top">submit</td><td align="left" valign="top">Выйти</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>Профиль клиента · Клиент</strong></summary>

Роль: **Клиент** · адрес `/user-dashboard.php?tab=profile`.

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или действие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / варианты</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>csrf</code></td><td align="left" valign="top">hidden</td><td align="left" valign="top">csrf</td></tr>
<tr><td align="left" valign="top"><code>button</code></td><td align="left" valign="top">submit</td><td align="left" valign="top">Выйти</td></tr>
</tbody></table>

**Форма 2: `POST ?tab=profile`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или действие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / варианты</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>action</code></td><td align="left" valign="top">hidden</td><td align="left" valign="top">action</td></tr>
<tr><td align="left" valign="top"><code>email</code></td><td align="left" valign="top">email</td><td align="left" valign="top">Электронная почта</td></tr>
<tr><td align="left" valign="top"><code>button</code></td><td align="left" valign="top">submit</td><td align="left" valign="top">Сохранить изменения</td></tr>
</tbody></table>

**Форма 3: `POST ?tab=profile`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или действие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / варианты</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>action</code></td><td align="left" valign="top">hidden</td><td align="left" valign="top">action</td></tr>
<tr><td align="left" valign="top"><code>current_password</code></td><td align="left" valign="top">password</td><td align="left" valign="top">Текущий пароль</td></tr>
<tr><td align="left" valign="top"><code>new_password</code></td><td align="left" valign="top">password</td><td align="left" valign="top">Новый пароль</td></tr>
<tr><td align="left" valign="top"><code>confirm_password</code></td><td align="left" valign="top">password</td><td align="left" valign="top">Подтвердите новый пароль</td></tr>
<tr><td align="left" valign="top"><code>button</code></td><td align="left" valign="top">submit</td><td align="left" valign="top">Изменить пароль</td></tr>
</tbody></table>

**Форма 4: `POST ?tab=profile`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или действие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / варианты</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>action</code></td><td align="left" valign="top">hidden</td><td align="left" valign="top">action</td></tr>
<tr><td align="left" valign="top"><code>confirm_delete</code></td><td align="left" valign="top">checkbox</td><td align="left" valign="top">Я понимаю последствия и хочу удалить профиль</td></tr>
<tr><td align="left" valign="top"><code>delete_password</code></td><td align="left" valign="top">password</td><td align="left" valign="top">Введите пароль для подтверждения:</td></tr>
<tr><td align="left" valign="top"><code>button</code></td><td align="left" valign="top">button</td><td align="left" valign="top">Отмена</td></tr>
<tr><td align="left" valign="top"><code>button</code></td><td align="left" valign="top">submit</td><td align="left" valign="top">Удалить профиль</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>История входов · Клиент</strong></summary>

Роль: **Клиент** · адрес `/user-dashboard.php?tab=logs`.

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или действие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / варианты</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>csrf</code></td><td align="left" valign="top">hidden</td><td align="left" valign="top">csrf</td></tr>
<tr><td align="left" valign="top"><code>button</code></td><td align="left" valign="top">submit</td><td align="left" valign="top">Выйти</td></tr>
</tbody></table>

**Таблица 1:** `Дата и время`, `Действие`, `IP адрес`, `Браузер`, `ОС`, `Устройство`.


</details>

<details>
<summary><strong>Обращения клиента · Клиент</strong></summary>

Роль: **Клиент** · адрес `/support.php`.

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или действие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / варианты</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>csrf</code></td><td align="left" valign="top">hidden</td><td align="left" valign="top">csrf</td></tr>
<tr><td align="left" valign="top"><code>button</code></td><td align="left" valign="top">submit</td><td align="left" valign="top">Выйти</td></tr>
</tbody></table>

**Форма 2: `POST /support.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или действие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / варианты</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>category</code></td><td align="left" valign="top">select-one</td><td align="left" valign="top">category · Общие вопросы, Техническая проблема, Вопрос по оплате, Ошибка на сайте</td></tr>
<tr><td align="left" valign="top"><code>subject</code></td><td align="left" valign="top">text</td><td align="left" valign="top">Кратко опишите проблему</td></tr>
<tr><td align="left" valign="top"><code>message</code></td><td align="left" valign="top">textarea</td><td align="left" valign="top">Опишите вашу проблему или вопрос подробно...</td></tr>
<tr><td align="left" valign="top"><code>create_ticket</code></td><td align="left" valign="top">submit</td><td align="left" valign="top">create_ticket</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>Переписка по обращению · Клиент</strong></summary>

Роль: **Клиент** · адрес `/support.php?view=1`.

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или действие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / варианты</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>csrf</code></td><td align="left" valign="top">hidden</td><td align="left" valign="top">csrf</td></tr>
<tr><td align="left" valign="top"><code>button</code></td><td align="left" valign="top">submit</td><td align="left" valign="top">Выйти</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>Отчёт клиента · Клиент</strong></summary>

Роль: **Клиент** · адрес `/report.php?id=43cb914504d5a8206d2fe4ab582adaff`.

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или действие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / варианты</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>csrf</code></td><td align="left" valign="top">hidden</td><td align="left" valign="top">csrf</td></tr>
<tr><td align="left" valign="top"><code>button</code></td><td align="left" valign="top">submit</td><td align="left" valign="top">Выйти</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>Выход из кабинета · Клиент</strong></summary>

Роль: **Клиент** · адрес `/logout.php`.

**Форма 1: `POST /logout.php`** · 2 повторения в строках

<table width="100%"><thead><tr><th width="250" align="left">Поле или действие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / варианты</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>csrf</code></td><td align="left" valign="top">hidden</td><td align="left" valign="top">csrf</td></tr>
<tr><td align="left" valign="top"><code>button</code></td><td align="left" valign="top">submit</td><td align="left" valign="top">Выйти</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>Состояние отчёта: pending · Клиент</strong></summary>

Роль: **Клиент** · адрес `/report.php?id=bd2989914f8c594745ea2ce26d45e718`.

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или действие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / варианты</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>csrf</code></td><td align="left" valign="top">hidden</td><td align="left" valign="top">csrf</td></tr>
<tr><td align="left" valign="top"><code>button</code></td><td align="left" valign="top">submit</td><td align="left" valign="top">Выйти</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>Состояние отчёта: processing · Клиент</strong></summary>

Роль: **Клиент** · адрес `/report.php?id=87709cb1a6cecf46cd02f9a9478bd92a`.

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или действие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / варианты</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>csrf</code></td><td align="left" valign="top">hidden</td><td align="left" valign="top">csrf</td></tr>
<tr><td align="left" valign="top"><code>button</code></td><td align="left" valign="top">submit</td><td align="left" valign="top">Выйти</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>Приостановленный отчёт · Клиент</strong></summary>

Роль: **Клиент** · адрес `/report.php?id=9bd272d537c49a2530a4f46f7207ccd2`.

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или действие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / варианты</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>csrf</code></td><td align="left" valign="top">hidden</td><td align="left" valign="top">csrf</td></tr>
<tr><td align="left" valign="top"><code>button</code></td><td align="left" valign="top">submit</td><td align="left" valign="top">Выйти</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>Кабинет другого клиента · Клиент — другой профиль</strong></summary>

Роль: **Клиент — другой профиль** · адрес `/user-dashboard.php`.

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или действие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / варианты</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>csrf</code></td><td align="left" valign="top">hidden</td><td align="left" valign="top">csrf</td></tr>
<tr><td align="left" valign="top"><code>button</code></td><td align="left" valign="top">submit</td><td align="left" valign="top">Выйти</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>Отчёт с ошибкой · Клиент — другой профиль</strong></summary>

Роль: **Клиент — другой профиль** · адрес `/report.php?id=d1dea7b7e880bb8c042872b1205bd19c`.

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или действие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / варианты</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>csrf</code></td><td align="left" valign="top">hidden</td><td align="left" valign="top">csrf</td></tr>
<tr><td align="left" valign="top"><code>button</code></td><td align="left" valign="top">submit</td><td align="left" valign="top">Выйти</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>Панель администратора · Администратор</strong></summary>

Роль: **Администратор** · адрес `/admin-dashboard.php`.

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или действие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / варианты</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>csrf</code></td><td align="left" valign="top">hidden</td><td align="left" valign="top">csrf</td></tr>
<tr><td align="left" valign="top"><code>button</code></td><td align="left" valign="top">submit</td><td align="left" valign="top">Выйти</td></tr>
</tbody></table>

**Форма 2: `POST /admin-dashboard.php`** · 6 повторений в строках

<table width="100%"><thead><tr><th width="250" align="left">Поле или действие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / варианты</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>note_id</code></td><td align="left" valign="top">hidden</td><td align="left" valign="top">note_id</td></tr>
<tr><td align="left" valign="top"><code>toggle_note</code></td><td align="left" valign="top">submit</td><td align="left" valign="top">Изменить статус заметки</td></tr>
</tbody></table>

**Форма 3: `POST /admin-dashboard.php`** · 6 повторений в строках

<table width="100%"><thead><tr><th width="250" align="left">Поле или действие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / варианты</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>note_id</code></td><td align="left" valign="top">hidden</td><td align="left" valign="top">note_id</td></tr>
<tr><td align="left" valign="top"><code>delete_note</code></td><td align="left" valign="top">submit</td><td align="left" valign="top">Удалить заметку</td></tr>
</tbody></table>

**Форма 4: `POST /admin-dashboard.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или действие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / варианты</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>note_text</code></td><td align="left" valign="top">text</td><td align="left" valign="top">Новая заметка...</td></tr>
<tr><td align="left" valign="top"><code>add_note</code></td><td align="left" valign="top">submit</td><td align="left" valign="top">add_note</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>Показатели за год · Администратор</strong></summary>

Роль: **Администратор** · адрес `/admin-dashboard.php?period=year`.

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или действие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / варианты</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>csrf</code></td><td align="left" valign="top">hidden</td><td align="left" valign="top">csrf</td></tr>
<tr><td align="left" valign="top"><code>button</code></td><td align="left" valign="top">submit</td><td align="left" valign="top">Выйти</td></tr>
</tbody></table>

**Форма 2: `POST /admin-dashboard.php`** · 6 повторений в строках

<table width="100%"><thead><tr><th width="250" align="left">Поле или действие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / варианты</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>note_id</code></td><td align="left" valign="top">hidden</td><td align="left" valign="top">note_id</td></tr>
<tr><td align="left" valign="top"><code>toggle_note</code></td><td align="left" valign="top">submit</td><td align="left" valign="top">Изменить статус заметки</td></tr>
</tbody></table>

**Форма 3: `POST /admin-dashboard.php`** · 6 повторений в строках

<table width="100%"><thead><tr><th width="250" align="left">Поле или действие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / варианты</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>note_id</code></td><td align="left" valign="top">hidden</td><td align="left" valign="top">note_id</td></tr>
<tr><td align="left" valign="top"><code>delete_note</code></td><td align="left" valign="top">submit</td><td align="left" valign="top">Удалить заметку</td></tr>
</tbody></table>

**Форма 4: `POST /admin-dashboard.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или действие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / варианты</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>note_text</code></td><td align="left" valign="top">text</td><td align="left" valign="top">Новая заметка...</td></tr>
<tr><td align="left" valign="top"><code>add_note</code></td><td align="left" valign="top">submit</td><td align="left" valign="top">add_note</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>Все отчёты · Администратор</strong></summary>

Роль: **Администратор** · адрес `/admin-reports.php`.

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или действие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / варианты</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>csrf</code></td><td align="left" valign="top">hidden</td><td align="left" valign="top">csrf</td></tr>
<tr><td align="left" valign="top"><code>button</code></td><td align="left" valign="top">submit</td><td align="left" valign="top">Выйти</td></tr>
</tbody></table>

**Форма 2: `GET /admin-reports.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или действие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / варианты</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>status</code></td><td align="left" valign="top">select-one</td><td align="left" valign="top">status · Все статусы, Ожидание, Обработка, Завершено, Ошибка</td></tr>
<tr><td align="left" valign="top"><code>frozen</code></td><td align="left" valign="top">select-one</td><td align="left" valign="top">frozen · Все, Активные, Замороженные</td></tr>
<tr><td align="left" valign="top"><code>search</code></td><td align="left" valign="top">text</td><td align="left" valign="top">ИНН, сайт или ID отчета</td></tr>
<tr><td align="left" valign="top"><code>button</code></td><td align="left" valign="top">submit</td><td align="left" valign="top">Найти</td></tr>
</tbody></table>

**Форма 3: `POST /admin-reports.php`** · 25 повторений в строках

<table width="100%"><thead><tr><th width="250" align="left">Поле или действие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / варианты</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>report_id</code></td><td align="left" valign="top">hidden</td><td align="left" valign="top">report_id</td></tr>
<tr><td align="left" valign="top"><code>action</code></td><td align="left" valign="top">submit</td><td align="left" valign="top">action</td></tr>
<tr><td align="left" valign="top"><code>action</code></td><td align="left" valign="top">submit</td><td align="left" valign="top">action</td></tr>
</tbody></table>

**Таблица 1:** `ID`, `Входные данные`, `Тип`, `Статус`, `Дата создания`, `Время`, `Ссылка`, `Действия`.


</details>

<details>
<summary><strong>Карточка отчёта · Администратор</strong></summary>

Роль: **Администратор** · адрес `/admin-report-view.php?id=43cb914504d5a8206d2fe4ab582adaff`.

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или действие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / варианты</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>csrf</code></td><td align="left" valign="top">hidden</td><td align="left" valign="top">csrf</td></tr>
<tr><td align="left" valign="top"><code>button</code></td><td align="left" valign="top">submit</td><td align="left" valign="top">Выйти</td></tr>
</tbody></table>

**Форма 2: `POST /admin-report-view.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или действие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / варианты</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>input_value</code></td><td align="left" valign="top">text</td><td align="left" valign="top">input_value</td></tr>
<tr><td align="left" valign="top"><code>button</code></td><td align="left" valign="top">button</td><td align="left" valign="top">Раздел 1</td></tr>
<tr><td align="left" valign="top"><code>button</code></td><td align="left" valign="top">button</td><td align="left" valign="top">Раздел 2</td></tr>
<tr><td align="left" valign="top"><code>button</code></td><td align="left" valign="top">button</td><td align="left" valign="top">Раздел 3</td></tr>
<tr><td align="left" valign="top"><code>button</code></td><td align="left" valign="top">button</td><td align="left" valign="top">Раздел 4</td></tr>
<tr><td align="left" valign="top"><code>button</code></td><td align="left" valign="top">button</td><td align="left" valign="top">Раздел 5</td></tr>
<tr><td align="left" valign="top"><code>result_1</code></td><td align="left" valign="top">textarea</td><td align="left" valign="top">result_1</td></tr>
<tr><td align="left" valign="top"><code>result_2</code></td><td align="left" valign="top">textarea</td><td align="left" valign="top">result_2</td></tr>
<tr><td align="left" valign="top"><code>result_3</code></td><td align="left" valign="top">textarea</td><td align="left" valign="top">result_3</td></tr>
<tr><td align="left" valign="top"><code>result_4</code></td><td align="left" valign="top">textarea</td><td align="left" valign="top">result_4</td></tr>
<tr><td align="left" valign="top"><code>result_5</code></td><td align="left" valign="top">textarea</td><td align="left" valign="top">result_5</td></tr>
<tr><td align="left" valign="top"><code>save_report</code></td><td align="left" valign="top">submit</td><td align="left" valign="top">save_report</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>Клиенты · Администратор</strong></summary>

Роль: **Администратор** · адрес `/admin-users.php`.

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или действие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / варианты</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>csrf</code></td><td align="left" valign="top">hidden</td><td align="left" valign="top">csrf</td></tr>
<tr><td align="left" valign="top"><code>button</code></td><td align="left" valign="top">submit</td><td align="left" valign="top">Выйти</td></tr>
</tbody></table>

**Форма 2: `POST /admin-users.php`** · 24 повторения в строках

<table width="100%"><thead><tr><th width="250" align="left">Поле или действие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / варианты</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>action</code></td><td align="left" valign="top">hidden</td><td align="left" valign="top">action</td></tr>
<tr><td align="left" valign="top"><code>user_id</code></td><td align="left" valign="top">hidden</td><td align="left" valign="top">user_id</td></tr>
<tr><td align="left" valign="top"><code>button</code></td><td align="left" valign="top">submit</td><td align="left" valign="top"></td></tr>
</tbody></table>

**Форма 3: `POST /admin-users.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или действие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / варианты</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>action</code></td><td align="left" valign="top">hidden</td><td align="left" valign="top">action</td></tr>
<tr><td align="left" valign="top"><code>user_id</code></td><td align="left" valign="top">hidden</td><td align="left" valign="top">user_id</td></tr>
<tr><td align="left" valign="top"><code>email</code></td><td align="left" valign="top">email</td><td align="left" valign="top">email</td></tr>
<tr><td align="left" valign="top"><code>password</code></td><td align="left" valign="top">password</td><td align="left" valign="top">Оставьте пустым, чтобы не менять</td></tr>
<tr><td align="left" valign="top"><code>role</code></td><td align="left" valign="top">select-one</td><td align="left" valign="top">role · Пользователь, Администратор</td></tr>
<tr><td align="left" valign="top"><code>status</code></td><td align="left" valign="top">select-one</td><td align="left" valign="top">status · Активен, Заблокирован</td></tr>
<tr><td align="left" valign="top"><code>button</code></td><td align="left" valign="top">button</td><td align="left" valign="top">Закрыть</td></tr>
<tr><td align="left" valign="top"><code>button</code></td><td align="left" valign="top">submit</td><td align="left" valign="top">Сохранить изменения</td></tr>
</tbody></table>

**Таблица 1:** `ID`, `Email`, `Роль`, `Статус`, `Отчетов`, `Входов`, `Последний вход`, `Регистрация`, `Действия`.


</details>

<details>
<summary><strong>Журнал регистраций · Администратор</strong></summary>

Роль: **Администратор** · адрес `/admin-logs.php`.

<table width="100%"><thead><tr><th width="330" align="left">Вкладка</th><th width="670" align="left">Идентификатор</th></tr></thead><tbody>
<tr><td align="left" valign="top">Все регистрации</td><td align="left" valign="top"><code>tab-all</code></td></tr>
<tr><td align="left" valign="top">Сегодня</td><td align="left" valign="top"><code>tab-today</code></td></tr>
<tr><td align="left" valign="top">Неделя</td><td align="left" valign="top"><code>tab-week</code></td></tr>
<tr><td align="left" valign="top">Месяц</td><td align="left" valign="top"><code>tab-month</code></td></tr>
</tbody></table>

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или действие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / варианты</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>csrf</code></td><td align="left" valign="top">hidden</td><td align="left" valign="top">csrf</td></tr>
<tr><td align="left" valign="top"><code>button</code></td><td align="left" valign="top">submit</td><td align="left" valign="top">Выйти</td></tr>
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

<table width="100%"><thead><tr><th width="250" align="left">Поле или действие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / варианты</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>csrf</code></td><td align="left" valign="top">hidden</td><td align="left" valign="top">csrf</td></tr>
<tr><td align="left" valign="top"><code>button</code></td><td align="left" valign="top">submit</td><td align="left" valign="top">Выйти</td></tr>
</tbody></table>

**Форма 2: `POST /admin-smtp-settings.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или действие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / варианты</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>smtp_host</code></td><td align="left" valign="top">text</td><td align="left" valign="top">SMTP Сервер</td></tr>
<tr><td align="left" valign="top"><code>smtp_port</code></td><td align="left" valign="top">number</td><td align="left" valign="top">SMTP Порт</td></tr>
<tr><td align="left" valign="top"><code>smtp_secure</code></td><td align="left" valign="top">select-one</td><td align="left" valign="top">Тип шифрования · TLS, SSL</td></tr>
<tr><td align="left" valign="top"><code>smtp_username</code></td><td align="left" valign="top">email</td><td align="left" valign="top">SMTP Логин (Email)</td></tr>
<tr><td align="left" valign="top"><code>smtp_password</code></td><td align="left" valign="top">password</td><td align="left" valign="top">SMTP Пароль</td></tr>
<tr><td align="left" valign="top"><code>admin_email</code></td><td align="left" valign="top">email</td><td align="left" valign="top">Email администратора</td></tr>
<tr><td align="left" valign="top"><code>from_name</code></td><td align="left" valign="top">text</td><td align="left" valign="top">Имя отправителя</td></tr>
<tr><td align="left" valign="top"><code>save_smtp</code></td><td align="left" valign="top">submit</td><td align="left" valign="top">save_smtp</td></tr>
</tbody></table>

**Форма 3: `POST /admin-smtp-settings.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или действие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / варианты</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>test_email</code></td><td align="left" valign="top">email</td><td align="left" valign="top">Email получателя</td></tr>
<tr><td align="left" valign="top"><code>test_smtp</code></td><td align="left" valign="top">submit</td><td align="left" valign="top">test_smtp</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>Платежные настройки · Администратор</strong></summary>

Роль: **Администратор** · адрес `/admin-payment.php`.

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или действие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / варианты</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>csrf</code></td><td align="left" valign="top">hidden</td><td align="left" valign="top">csrf</td></tr>
<tr><td align="left" valign="top"><code>button</code></td><td align="left" valign="top">submit</td><td align="left" valign="top">Выйти</td></tr>
</tbody></table>

**Форма 2: `POST /admin-payment.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или действие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / варианты</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>merchant_login</code></td><td align="left" valign="top">text</td><td align="left" valign="top">merchant_login</td></tr>
<tr><td align="left" valign="top"><code>password1</code></td><td align="left" valign="top">text</td><td align="left" valign="top">password1</td></tr>
<tr><td align="left" valign="top"><code>password2</code></td><td align="left" valign="top">text</td><td align="left" valign="top">password2</td></tr>
<tr><td align="left" valign="top"><code>result_url</code></td><td align="left" valign="top">text</td><td align="left" valign="top">/payment-result.php</td></tr>
<tr><td align="left" valign="top"><code>success_url</code></td><td align="left" valign="top">text</td><td align="left" valign="top">/payment-success.php</td></tr>
<tr><td align="left" valign="top"><code>fail_url</code></td><td align="left" valign="top">text</td><td align="left" valign="top">/payment-fail.php</td></tr>
<tr><td align="left" valign="top"><code>report_price</code></td><td align="left" valign="top">number</td><td align="left" valign="top">report_price</td></tr>
<tr><td align="left" valign="top"><code>test_mode</code></td><td align="left" valign="top">checkbox</td><td align="left" valign="top">test_mode</td></tr>
<tr><td align="left" valign="top"><code>is_active</code></td><td align="left" valign="top">checkbox</td><td align="left" valign="top">is_active</td></tr>
<tr><td align="left" valign="top"><code>save_settings</code></td><td align="left" valign="top">submit</td><td align="left" valign="top">save_settings</td></tr>
</tbody></table>

**Таблица 1:** `ID заказа`, `Сумма`, `Email`, `Статус`, `Дата создания`, `Дата оплаты`.


</details>

<details>
<summary><strong>Шаблоны анализа · Администратор</strong></summary>

Роль: **Администратор** · адрес `/admin-prompts.php`.

<table width="100%"><thead><tr><th width="330" align="left">Вкладка</th><th width="670" align="left">Идентификатор</th></tr></thead><tbody>
<tr><td align="left" valign="top">Все наборы промтов</td><td align="left" valign="top"><code>tab-list</code></td></tr>
<tr><td align="left" valign="top">Создать набор</td><td align="left" valign="top"><code>tab-create</code></td></tr>
</tbody></table>

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или действие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / варианты</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>csrf</code></td><td align="left" valign="top">hidden</td><td align="left" valign="top">csrf</td></tr>
<tr><td align="left" valign="top"><code>button</code></td><td align="left" valign="top">submit</td><td align="left" valign="top">Выйти</td></tr>
</tbody></table>

**Форма 2: `POST /admin-prompts.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или действие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / варианты</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>name</code></td><td align="left" valign="top">text</td><td align="left" valign="top">Например: Анализ компании по ИНН</td></tr>
<tr><td align="left" valign="top"><code>prompt_1</code></td><td align="left" valign="top">textarea</td><td align="left" valign="top">Введите первый промт для анализа...</td></tr>
<tr><td align="left" valign="top"><code>prompt_2</code></td><td align="left" valign="top">textarea</td><td align="left" valign="top">Введите второй промт (необязательно)...</td></tr>
<tr><td align="left" valign="top"><code>prompt_3</code></td><td align="left" valign="top">textarea</td><td align="left" valign="top">Введите третий промт (необязательно)...</td></tr>
<tr><td align="left" valign="top"><code>prompt_4</code></td><td align="left" valign="top">textarea</td><td align="left" valign="top">Введите четвертый промт (необязательно)...</td></tr>
<tr><td align="left" valign="top"><code>prompt_5</code></td><td align="left" valign="top">textarea</td><td align="left" valign="top">Введите пятый промт (необязательно)...</td></tr>
<tr><td align="left" valign="top"><code>is_active</code></td><td align="left" valign="top">checkbox</td><td align="left" valign="top">Активный набор</td></tr>
<tr><td align="left" valign="top"><code>save_prompts</code></td><td align="left" valign="top">submit</td><td align="left" valign="top">save_prompts</td></tr>
</tbody></table>

**Таблица 1:** `ID`, `Название`, `Количество промтов`, `Статус`, `Дата создания`, `Действия`.


</details>

<details>
<summary><strong>Форма шаблона · Администратор</strong></summary>

Роль: **Администратор** · адрес `/admin-prompts.php?edit=1`.

<table width="100%"><thead><tr><th width="330" align="left">Вкладка</th><th width="670" align="left">Идентификатор</th></tr></thead><tbody>
<tr><td align="left" valign="top">Все наборы промтов</td><td align="left" valign="top"><code>tab-list</code></td></tr>
<tr><td align="left" valign="top">Редактировать</td><td align="left" valign="top"><code>tab-create</code></td></tr>
</tbody></table>

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или действие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / варианты</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>csrf</code></td><td align="left" valign="top">hidden</td><td align="left" valign="top">csrf</td></tr>
<tr><td align="left" valign="top"><code>button</code></td><td align="left" valign="top">submit</td><td align="left" valign="top">Выйти</td></tr>
</tbody></table>

**Форма 2: `POST /admin-prompts.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или действие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / варианты</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>prompt_id</code></td><td align="left" valign="top">hidden</td><td align="left" valign="top">prompt_id</td></tr>
<tr><td align="left" valign="top"><code>name</code></td><td align="left" valign="top">text</td><td align="left" valign="top">Например: Анализ компании по ИНН</td></tr>
<tr><td align="left" valign="top"><code>prompt_1</code></td><td align="left" valign="top">textarea</td><td align="left" valign="top">Введите первый промт для анализа...</td></tr>
<tr><td align="left" valign="top"><code>prompt_2</code></td><td align="left" valign="top">textarea</td><td align="left" valign="top">Введите второй промт (необязательно)...</td></tr>
<tr><td align="left" valign="top"><code>prompt_3</code></td><td align="left" valign="top">textarea</td><td align="left" valign="top">Введите третий промт (необязательно)...</td></tr>
<tr><td align="left" valign="top"><code>prompt_4</code></td><td align="left" valign="top">textarea</td><td align="left" valign="top">Введите четвертый промт (необязательно)...</td></tr>
<tr><td align="left" valign="top"><code>prompt_5</code></td><td align="left" valign="top">textarea</td><td align="left" valign="top">Введите пятый промт (необязательно)...</td></tr>
<tr><td align="left" valign="top"><code>is_active</code></td><td align="left" valign="top">checkbox</td><td align="left" valign="top">Активный набор</td></tr>
<tr><td align="left" valign="top"><code>save_prompts</code></td><td align="left" valign="top">submit</td><td align="left" valign="top">save_prompts</td></tr>
</tbody></table>

**Таблица 1:** `ID`, `Название`, `Количество промтов`, `Статус`, `Дата создания`, `Действия`.


</details>

<details>
<summary><strong>Страницы · Администратор</strong></summary>

Роль: **Администратор** · адрес `/admin-pages.php`.

<table width="100%"><thead><tr><th width="330" align="left">Вкладка</th><th width="670" align="left">Идентификатор</th></tr></thead><tbody>
<tr><td align="left" valign="top">Все страницы</td><td align="left" valign="top"><code>tab-list</code></td></tr>
<tr><td align="left" valign="top">Создать страницу</td><td align="left" valign="top"><code>tab-create</code></td></tr>
</tbody></table>

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или действие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / варианты</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>csrf</code></td><td align="left" valign="top">hidden</td><td align="left" valign="top">csrf</td></tr>
<tr><td align="left" valign="top"><code>button</code></td><td align="left" valign="top">submit</td><td align="left" valign="top">Выйти</td></tr>
</tbody></table>

**Форма 2: `POST /admin-pages.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или действие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / варианты</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>title</code></td><td align="left" valign="top">text</td><td align="left" valign="top">Введите заголовок</td></tr>
<tr><td align="left" valign="top"><code>slug</code></td><td align="left" valign="top">text</td><td align="left" valign="top">url-stranitsy</td></tr>
<tr><td align="left" valign="top"><code>content</code></td><td align="left" valign="top">textarea</td><td align="left" valign="top">content</td></tr>
<tr><td align="left" valign="top"><code>status</code></td><td align="left" valign="top">select-one</td><td align="left" valign="top">status · Черновик, Опубликовано</td></tr>
<tr><td align="left" valign="top"><code>meta_title</code></td><td align="left" valign="top">text</td><td align="left" valign="top">SEO заголовок</td></tr>
<tr><td align="left" valign="top"><code>meta_description</code></td><td align="left" valign="top">textarea</td><td align="left" valign="top">SEO описание</td></tr>
<tr><td align="left" valign="top"><code>meta_keywords</code></td><td align="left" valign="top">text</td><td align="left" valign="top">ключ 1, ключ 2</td></tr>
<tr><td align="left" valign="top"><code>save_page</code></td><td align="left" valign="top">submit</td><td align="left" valign="top">save_page</td></tr>
</tbody></table>

**Таблица 1:** `ID`, `Заголовок`, `Адрес страницы`, `Статус`, `Дата создания`, `Действия`.


</details>

<details>
<summary><strong>Редактор страницы · Администратор</strong></summary>

Роль: **Администратор** · адрес `/admin-pages.php?edit=4`.

<table width="100%"><thead><tr><th width="330" align="left">Вкладка</th><th width="670" align="left">Идентификатор</th></tr></thead><tbody>
<tr><td align="left" valign="top">Все страницы</td><td align="left" valign="top"><code>tab-list</code></td></tr>
<tr><td align="left" valign="top">Редактировать</td><td align="left" valign="top"><code>tab-create</code></td></tr>
</tbody></table>

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или действие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / варианты</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>csrf</code></td><td align="left" valign="top">hidden</td><td align="left" valign="top">csrf</td></tr>
<tr><td align="left" valign="top"><code>button</code></td><td align="left" valign="top">submit</td><td align="left" valign="top">Выйти</td></tr>
</tbody></table>

**Форма 2: `POST /admin-pages.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или действие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / варианты</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>page_id</code></td><td align="left" valign="top">hidden</td><td align="left" valign="top">page_id</td></tr>
<tr><td align="left" valign="top"><code>title</code></td><td align="left" valign="top">text</td><td align="left" valign="top">Введите заголовок</td></tr>
<tr><td align="left" valign="top"><code>slug</code></td><td align="left" valign="top">text</td><td align="left" valign="top">url-stranitsy</td></tr>
<tr><td align="left" valign="top"><code>content</code></td><td align="left" valign="top">textarea</td><td align="left" valign="top">content</td></tr>
<tr><td align="left" valign="top"><code>status</code></td><td align="left" valign="top">select-one</td><td align="left" valign="top">status · Черновик, Опубликовано</td></tr>
<tr><td align="left" valign="top"><code>meta_title</code></td><td align="left" valign="top">text</td><td align="left" valign="top">SEO заголовок</td></tr>
<tr><td align="left" valign="top"><code>meta_description</code></td><td align="left" valign="top">textarea</td><td align="left" valign="top">SEO описание</td></tr>
<tr><td align="left" valign="top"><code>meta_keywords</code></td><td align="left" valign="top">text</td><td align="left" valign="top">ключ 1, ключ 2</td></tr>
<tr><td align="left" valign="top"><code>save_page</code></td><td align="left" valign="top">submit</td><td align="left" valign="top">save_page</td></tr>
</tbody></table>

**Таблица 1:** `ID`, `Заголовок`, `Адрес страницы`, `Статус`, `Дата создания`, `Действия`.


</details>

<details>
<summary><strong>Черновик страницы · Администратор</strong></summary>

Роль: **Администратор** · адрес `/admin-pages.php?edit=7`.

<table width="100%"><thead><tr><th width="330" align="left">Вкладка</th><th width="670" align="left">Идентификатор</th></tr></thead><tbody>
<tr><td align="left" valign="top">Все страницы</td><td align="left" valign="top"><code>tab-list</code></td></tr>
<tr><td align="left" valign="top">Редактировать</td><td align="left" valign="top"><code>tab-create</code></td></tr>
</tbody></table>

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или действие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / варианты</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>csrf</code></td><td align="left" valign="top">hidden</td><td align="left" valign="top">csrf</td></tr>
<tr><td align="left" valign="top"><code>button</code></td><td align="left" valign="top">submit</td><td align="left" valign="top">Выйти</td></tr>
</tbody></table>

**Форма 2: `POST /admin-pages.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или действие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / варианты</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>page_id</code></td><td align="left" valign="top">hidden</td><td align="left" valign="top">page_id</td></tr>
<tr><td align="left" valign="top"><code>title</code></td><td align="left" valign="top">text</td><td align="left" valign="top">Введите заголовок</td></tr>
<tr><td align="left" valign="top"><code>slug</code></td><td align="left" valign="top">text</td><td align="left" valign="top">url-stranitsy</td></tr>
<tr><td align="left" valign="top"><code>content</code></td><td align="left" valign="top">textarea</td><td align="left" valign="top">content</td></tr>
<tr><td align="left" valign="top"><code>status</code></td><td align="left" valign="top">select-one</td><td align="left" valign="top">status · Черновик, Опубликовано</td></tr>
<tr><td align="left" valign="top"><code>meta_title</code></td><td align="left" valign="top">text</td><td align="left" valign="top">SEO заголовок</td></tr>
<tr><td align="left" valign="top"><code>meta_description</code></td><td align="left" valign="top">textarea</td><td align="left" valign="top">SEO описание</td></tr>
<tr><td align="left" valign="top"><code>meta_keywords</code></td><td align="left" valign="top">text</td><td align="left" valign="top">ключ 1, ключ 2</td></tr>
<tr><td align="left" valign="top"><code>save_page</code></td><td align="left" valign="top">submit</td><td align="left" valign="top">save_page</td></tr>
</tbody></table>

**Таблица 1:** `ID`, `Заголовок`, `Адрес страницы`, `Статус`, `Дата создания`, `Действия`.


</details>

<details>
<summary><strong>Рекламные блоки · Администратор</strong></summary>

Роль: **Администратор** · адрес `/admin-ads.php`.

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или действие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / варианты</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>csrf</code></td><td align="left" valign="top">hidden</td><td align="left" valign="top">csrf</td></tr>
<tr><td align="left" valign="top"><code>button</code></td><td align="left" valign="top">submit</td><td align="left" valign="top">Выйти</td></tr>
</tbody></table>

**Форма 2: `POST /admin-ads.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или действие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / варианты</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>is_active_1</code></td><td align="left" valign="top">checkbox</td><td align="left" valign="top"></td></tr>
<tr><td align="left" valign="top"><code>ad_code_1</code></td><td align="left" valign="top">textarea</td><td align="left" valign="top">Вставьте сюда код рекламного блока (HTML, JavaScript, iframe и т.д.)

Например:
&lt;img src=&#x27;https://gifterzz.com/wp-content/uploads/2021/01/Clothing-Woman-Cate-Banner.jpg&#x27; style=&#x27;width: 100%; max-width: 1270px; height: auto;&#x27;&gt;</td></tr>
<tr><td align="left" valign="top"><code>is_active_2</code></td><td align="left" valign="top">checkbox</td><td align="left" valign="top"></td></tr>
<tr><td align="left" valign="top"><code>ad_code_2</code></td><td align="left" valign="top">textarea</td><td align="left" valign="top">Вставьте сюда код рекламного блока (HTML, JavaScript, iframe и т.д.)

Например:
&lt;img src=&#x27;https://gifterzz.com/wp-content/uploads/2021/01/Clothing-Woman-Cate-Banner.jpg&#x27; style=&#x27;width: 100%; max-width: 1270px; height: auto;&#x27;&gt;</td></tr>
<tr><td align="left" valign="top"><code>is_active_3</code></td><td align="left" valign="top">checkbox</td><td align="left" valign="top"></td></tr>
<tr><td align="left" valign="top"><code>ad_code_3</code></td><td align="left" valign="top">textarea</td><td align="left" valign="top">Вставьте сюда код рекламного блока (HTML, JavaScript, iframe и т.д.)

Например:
&lt;img src=&#x27;https://gifterzz.com/wp-content/uploads/2021/01/Clothing-Woman-Cate-Banner.jpg&#x27; style=&#x27;width: 100%; max-width: 1270px; height: auto;&#x27;&gt;</td></tr>
<tr><td align="left" valign="top"><code>is_active_4</code></td><td align="left" valign="top">checkbox</td><td align="left" valign="top"></td></tr>
<tr><td align="left" valign="top"><code>ad_code_4</code></td><td align="left" valign="top">textarea</td><td align="left" valign="top">Вставьте сюда код рекламного блока (HTML, JavaScript, iframe и т.д.)

Например:
&lt;img src=&#x27;https://gifterzz.com/wp-content/uploads/2021/01/Clothing-Woman-Cate-Banner.jpg&#x27; style=&#x27;width: 100%; max-width: 1270px; height: auto;&#x27;&gt;</td></tr>
<tr><td align="left" valign="top"><code>is_active_5</code></td><td align="left" valign="top">checkbox</td><td align="left" valign="top"></td></tr>
<tr><td align="left" valign="top"><code>ad_code_5</code></td><td align="left" valign="top">textarea</td><td align="left" valign="top">Вставьте сюда код рекламного блока (HTML, JavaScript, iframe и т.д.)

Например:
&lt;img src=&#x27;https://gifterzz.com/wp-content/uploads/2021/01/Clothing-Woman-Cate-Banner.jpg&#x27; style=&#x27;width: 100%; max-width: 1270px; height: auto;&#x27;&gt;</td></tr>
<tr><td align="left" valign="top"><code>save_ads</code></td><td align="left" valign="top">submit</td><td align="left" valign="top">save_ads</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>Контроль файлов · Администратор</strong></summary>

Роль: **Администратор** · адрес `/admin-antivirus.php`.

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или действие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / варианты</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>csrf</code></td><td align="left" valign="top">hidden</td><td align="left" valign="top">csrf</td></tr>
<tr><td align="left" valign="top"><code>button</code></td><td align="left" valign="top">submit</td><td align="left" valign="top">Выйти</td></tr>
</tbody></table>

**Форма 2: `POST /admin-antivirus.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или действие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / варианты</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>create_snapshot</code></td><td align="left" valign="top">submit</td><td align="left" valign="top">create_snapshot</td></tr>
</tbody></table>

**Форма 3: `POST /admin-antivirus.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или действие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / варианты</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>check_changes</code></td><td align="left" valign="top">submit</td><td align="left" valign="top">check_changes</td></tr>
</tbody></table>

**Форма 4: `POST /admin-antivirus.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или действие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / варианты</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>clear_snapshots</code></td><td align="left" valign="top">submit</td><td align="left" valign="top">clear_snapshots</td></tr>
</tbody></table>

**Таблица 1:** `Дата создания`, `Файлов`, `Общий размер`.


</details>

<details>
<summary><strong>История запросов · Администратор</strong></summary>

Роль: **Администратор** · адрес `/admin-security.php`.

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или действие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / варианты</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>csrf</code></td><td align="left" valign="top">hidden</td><td align="left" valign="top">csrf</td></tr>
<tr><td align="left" valign="top"><code>button</code></td><td align="left" valign="top">submit</td><td align="left" valign="top">Выйти</td></tr>
</tbody></table>

**Форма 2: `GET /admin-security.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или действие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / варианты</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>date_from</code></td><td align="left" valign="top">date</td><td align="left" valign="top">date_from</td></tr>
<tr><td align="left" valign="top"><code>date_to</code></td><td align="left" valign="top">date</td><td align="left" valign="top">date_to</td></tr>
<tr><td align="left" valign="top"><code>ip</code></td><td align="left" valign="top">text</td><td align="left" valign="top">192.168.1.1</td></tr>
<tr><td align="left" valign="top"><code>user</code></td><td align="left" valign="top">text</td><td align="left" valign="top">Email или ID</td></tr>
<tr><td align="left" valign="top"><code>type</code></td><td align="left" valign="top">select-one</td><td align="left" valign="top">type · Все типы, Поиск, Создание отчета, Просмотр отчета, Инициация оплаты, Успешная оплата, Авторизация, Регистрация</td></tr>
<tr><td align="left" valign="top"><code>button</code></td><td align="left" valign="top">submit</td><td align="left" valign="top">Фильтр</td></tr>
</tbody></table>

**Форма 3: `POST /admin-security.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или действие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / варианты</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>button</code></td><td align="left" valign="top">button</td><td align="left" valign="top"></td></tr>
<tr><td align="left" valign="top"><code>clear_period</code></td><td align="left" valign="top">radio</td><td align="left" valign="top">Очистить всю историю</td></tr>
<tr><td align="left" valign="top"><code>clear_period</code></td><td align="left" valign="top">radio</td><td align="left" valign="top">Удалить записи старше</td></tr>
<tr><td align="left" valign="top"><code>days</code></td><td align="left" valign="top">number</td><td align="left" valign="top">days</td></tr>
<tr><td align="left" valign="top"><code>clear_period</code></td><td align="left" valign="top">radio</td><td align="left" valign="top">Удалить за период</td></tr>
<tr><td align="left" valign="top"><code>clear_date_from</code></td><td align="left" valign="top">date</td><td align="left" valign="top">С</td></tr>
<tr><td align="left" valign="top"><code>clear_date_to</code></td><td align="left" valign="top">date</td><td align="left" valign="top">По</td></tr>
<tr><td align="left" valign="top"><code>button</code></td><td align="left" valign="top">button</td><td align="left" valign="top">Отмена</td></tr>
<tr><td align="left" valign="top"><code>clear_history</code></td><td align="left" valign="top">submit</td><td align="left" valign="top">clear_history</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>Метаданные и служебные файлы · Администратор</strong></summary>

Роль: **Администратор** · адрес `/admin-seo-settings.php`.

<table width="100%"><thead><tr><th width="330" align="left">Вкладка</th><th width="670" align="left">Идентификатор</th></tr></thead><tbody>
<tr><td align="left" valign="top">Мета-теги</td><td align="left" valign="top"><code>tab-meta</code></td></tr>
<tr><td align="left" valign="top">robots.txt</td><td align="left" valign="top"><code>tab-robots</code></td></tr>
<tr><td align="left" valign="top">.htaccess</td><td align="left" valign="top"><code>tab-htaccess</code></td></tr>
</tbody></table>

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или действие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / варианты</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>csrf</code></td><td align="left" valign="top">hidden</td><td align="left" valign="top">csrf</td></tr>
<tr><td align="left" valign="top"><code>button</code></td><td align="left" valign="top">submit</td><td align="left" valign="top">Выйти</td></tr>
</tbody></table>

**Форма 2: `POST /admin-seo-settings.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или действие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / варианты</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>meta_title</code></td><td align="left" valign="top">text</td><td align="left" valign="top">Заголовок страницы для поисковых систем</td></tr>
<tr><td align="left" valign="top"><code>meta_description</code></td><td align="left" valign="top">textarea</td><td align="left" valign="top">Описание страницы для поисковых систем</td></tr>
<tr><td align="left" valign="top"><code>meta_keywords</code></td><td align="left" valign="top">text</td><td align="left" valign="top">Ключевые слова через запятую</td></tr>
<tr><td align="left" valign="top"><code>save_meta</code></td><td align="left" valign="top">submit</td><td align="left" valign="top">save_meta</td></tr>
</tbody></table>

**Форма 3: `POST /admin-seo-settings.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или действие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / варианты</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>robots_content</code></td><td align="left" valign="top">textarea</td><td align="left" valign="top">robots_content</td></tr>
<tr><td align="left" valign="top"><code>save_robots</code></td><td align="left" valign="top">submit</td><td align="left" valign="top">save_robots</td></tr>
</tbody></table>

**Форма 4: `POST /admin-seo-settings.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или действие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / варианты</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>htaccess_content</code></td><td align="left" valign="top">textarea</td><td align="left" valign="top">htaccess_content</td></tr>
<tr><td align="left" valign="top"><code>save_htaccess</code></td><td align="left" valign="top">submit</td><td align="left" valign="top">save_htaccess</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>Все обращения · Администратор</strong></summary>

Роль: **Администратор** · адрес `/admin-tickets.php`.

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или действие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / варианты</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>csrf</code></td><td align="left" valign="top">hidden</td><td align="left" valign="top">csrf</td></tr>
<tr><td align="left" valign="top"><code>button</code></td><td align="left" valign="top">submit</td><td align="left" valign="top">Выйти</td></tr>
</tbody></table>

**Форма 2: `GET /admin-tickets.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или действие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / варианты</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>status</code></td><td align="left" valign="top">select-one</td><td align="left" valign="top">status · Все, Открытые, Отвеченные, Закрытые</td></tr>
<tr><td align="left" valign="top"><code>priority</code></td><td align="left" valign="top">select-one</td><td align="left" valign="top">priority · Все, Срочные, Высокие, Обычные, Низкие</td></tr>
<tr><td align="left" valign="top"><code>category</code></td><td align="left" valign="top">select-one</td><td align="left" valign="top">category · Все, Общие вопросы, Технические, Оплата, Ошибки</td></tr>
<tr><td align="left" valign="top"><code>per_page</code></td><td align="left" valign="top">select-one</td><td align="left" valign="top">per_page · 25, 50, 100, 200</td></tr>
</tbody></table>

**Форма 3: `POST /admin-tickets.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или действие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / варианты</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>button</code></td><td align="left" valign="top">button</td><td align="left" valign="top"></td></tr>
<tr><td align="left" valign="top"><code>delete_type</code></td><td align="left" valign="top">radio</td><td align="left" valign="top">Удалить ВСЕ тикеты
                                Будут удалены все тикеты и все ответы</td></tr>
<tr><td align="left" valign="top"><code>delete_type</code></td><td align="left" valign="top">radio</td><td align="left" valign="top">Удалить только закрытые тикеты
                                Будут удалены тикеты со статусом &quot;Закрыт&quot;</td></tr>
<tr><td align="left" valign="top"><code>delete_type</code></td><td align="left" valign="top">radio</td><td align="left" valign="top">Удалить тикеты старше N дней</td></tr>
<tr><td align="left" valign="top"><code>days</code></td><td align="left" valign="top">number</td><td align="left" valign="top">days</td></tr>
<tr><td align="left" valign="top"><code>button</code></td><td align="left" valign="top">button</td><td align="left" valign="top">Отмена</td></tr>
<tr><td align="left" valign="top"><code>delete_all_tickets</code></td><td align="left" valign="top">submit</td><td align="left" valign="top">delete_all_tickets</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>Переписка администратора · Администратор</strong></summary>

Роль: **Администратор** · адрес `/admin-tickets.php?view=1`.

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или действие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / варианты</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>csrf</code></td><td align="left" valign="top">hidden</td><td align="left" valign="top">csrf</td></tr>
<tr><td align="left" valign="top"><code>button</code></td><td align="left" valign="top">submit</td><td align="left" valign="top">Выйти</td></tr>
</tbody></table>

**Форма 2: `POST /admin-tickets.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или действие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / варианты</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>ticket_id</code></td><td align="left" valign="top">hidden</td><td align="left" valign="top">ticket_id</td></tr>
<tr><td align="left" valign="top"><code>priority</code></td><td align="left" valign="top">select-one</td><td align="left" valign="top">priority · Низкий, Обычный, Высокий, Срочный</td></tr>
<tr><td align="left" valign="top"><code>change_priority</code></td><td align="left" valign="top">hidden</td><td align="left" valign="top">change_priority</td></tr>
</tbody></table>

**Форма 3: `POST /admin-tickets.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или действие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / варианты</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>button</code></td><td align="left" valign="top">button</td><td align="left" valign="top"></td></tr>
<tr><td align="left" valign="top"><code>delete_type</code></td><td align="left" valign="top">radio</td><td align="left" valign="top">Удалить ВСЕ тикеты
                                Будут удалены все тикеты и все ответы</td></tr>
<tr><td align="left" valign="top"><code>delete_type</code></td><td align="left" valign="top">radio</td><td align="left" valign="top">Удалить только закрытые тикеты
                                Будут удалены тикеты со статусом &quot;Закрыт&quot;</td></tr>
<tr><td align="left" valign="top"><code>delete_type</code></td><td align="left" valign="top">radio</td><td align="left" valign="top">Удалить тикеты старше N дней</td></tr>
<tr><td align="left" valign="top"><code>days</code></td><td align="left" valign="top">number</td><td align="left" valign="top">days</td></tr>
<tr><td align="left" valign="top"><code>button</code></td><td align="left" valign="top">button</td><td align="left" valign="top">Отмена</td></tr>
<tr><td align="left" valign="top"><code>delete_all_tickets</code></td><td align="left" valign="top">submit</td><td align="left" valign="top">delete_all_tickets</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>Карта сайта · Администратор</strong></summary>

Роль: **Администратор** · адрес `/admin-sitemap.php`.

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или действие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / варианты</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>csrf</code></td><td align="left" valign="top">hidden</td><td align="left" valign="top">csrf</td></tr>
<tr><td align="left" valign="top"><code>button</code></td><td align="left" valign="top">submit</td><td align="left" valign="top">Выйти</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>Настройки обслуживания · Администратор</strong></summary>

Роль: **Администратор** · адрес `/admin-maintenance.php`.

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или действие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / варианты</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>csrf</code></td><td align="left" valign="top">hidden</td><td align="left" valign="top">csrf</td></tr>
<tr><td align="left" valign="top"><code>button</code></td><td align="left" valign="top">submit</td><td align="left" valign="top">Выйти</td></tr>
</tbody></table>

**Форма 2: `POST /admin-maintenance.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или действие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / варианты</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>is_enabled</code></td><td align="left" valign="top">checkbox</td><td align="left" valign="top">Включить режим обслуживания
                                При включении сайт будет недоступен для посетителей</td></tr>
<tr><td align="left" valign="top"><code>title</code></td><td align="left" valign="top">text</td><td align="left" valign="top">title</td></tr>
<tr><td align="left" valign="top"><code>message</code></td><td align="left" valign="top">textarea</td><td align="left" valign="top">message</td></tr>
<tr><td align="left" valign="top"><code>meta_description</code></td><td align="left" valign="top">textarea</td><td align="left" valign="top">meta_description</td></tr>
<tr><td align="left" valign="top"><code>estimated_time</code></td><td align="left" valign="top">datetime-local</td><td align="left" valign="top">estimated_time</td></tr>
<tr><td align="left" valign="top"><code>allow_admin</code></td><td align="left" valign="top">checkbox</td><td align="left" valign="top">Разрешить доступ администраторам
                                Администраторы смогут работать с сайтом в режиме обслуживания</td></tr>
<tr><td align="left" valign="top"><code>save_settings</code></td><td align="left" valign="top">submit</td><td align="left" valign="top">save_settings</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>Выход администратора · Администратор</strong></summary>

Роль: **Администратор** · адрес `/logout.php`.

**Форма 1: `POST /logout.php`** · 2 повторения в строках

<table width="100%"><thead><tr><th width="250" align="left">Поле или действие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / варианты</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>csrf</code></td><td align="left" valign="top">hidden</td><td align="left" valign="top">csrf</td></tr>
<tr><td align="left" valign="top"><code>button</code></td><td align="left" valign="top">submit</td><td align="left" valign="top">Выйти</td></tr>
</tbody></table>

</details>
