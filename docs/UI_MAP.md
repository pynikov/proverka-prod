# Карта интерфейса

Версия 1.0.0. Перечень включает публичные страницы, два клиентских профиля и администратора, вложенные вкладки, формы и колонки таблиц. Общие формы входа/выхода и повторяющиеся действия строк сгруппированы; значения паролей и полей записей здесь не публикуются.

<details>
<summary><strong>Главная страница · Посетитель</strong></summary>

Роль: **Посетитель** · адрес `/`.

**Форма 1: `GET http://127.0.0.1:19184/search.php`**

<table width="100%"><thead><tr><th align="left" width="250">Поле или действие</th><th align="left" width="450">Тип</th><th align="left" width="300">Подпись / варианты</th></tr></thead><tbody>
<tr><td><code>q</code></td><td>text</td><td>Компания или реквизиты</td></tr>
<tr><td><code>button</code></td><td>button</td><td>Очистить поиск</td></tr>
<tr><td><code>button</code></td><td>submit</td><td>Найти отчёт</td></tr>
<tr><td><code>search_type</code></td><td>radio</td><td>ИНН/ОГРН</td></tr>
<tr><td><code>search_type</code></td><td>radio</td><td>Сайт компании</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>Выбор кабинета · Посетитель</strong></summary>

Роль: **Посетитель** · адрес `/login.php`.

**Форма 1: `POST /login.php`** · 3 повторений в строках

<table width="100%"><thead><tr><th align="left" width="250">Поле или действие</th><th align="left" width="450">Тип</th><th align="left" width="300">Подпись / варианты</th></tr></thead><tbody>
<tr><td><code>csrf</code></td><td>hidden</td><td>csrf</td></tr>
<tr><td><code>demo_role</code></td><td>hidden</td><td>demo_role</td></tr>
<tr><td><code>button</code></td><td>submit</td><td>Открыть демо</td></tr>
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

<table width="100%"><thead><tr><th align="left" width="250">Поле или действие</th><th align="left" width="450">Тип</th><th align="left" width="300">Подпись / варианты</th></tr></thead><tbody>
<tr><td><code>q</code></td><td>search</td><td>Компания или реквизиты</td></tr>
<tr><td><code>button</code></td><td>submit</td><td>Найти</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>Поиск по ИНН · Посетитель</strong></summary>

Роль: **Посетитель** · адрес `/search.php?q=7707083893`.

**Форма 1: `GET /search.php`**

<table width="100%"><thead><tr><th align="left" width="250">Поле или действие</th><th align="left" width="450">Тип</th><th align="left" width="300">Подпись / варианты</th></tr></thead><tbody>
<tr><td><code>q</code></td><td>search</td><td>Компания или реквизиты</td></tr>
<tr><td><code>button</code></td><td>submit</td><td>Найти</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>Пустая выдача поиска · Посетитель</strong></summary>

Роль: **Посетитель** · адрес `/search.php?q=нетсовпадений 8274`.

**Форма 1: `GET /search.php`**

<table width="100%"><thead><tr><th align="left" width="250">Поле или действие</th><th align="left" width="450">Тип</th><th align="left" width="300">Подпись / варианты</th></tr></thead><tbody>
<tr><td><code>q</code></td><td>search</td><td>Компания или реквизиты</td></tr>
<tr><td><code>button</code></td><td>submit</td><td>Найти</td></tr>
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

<table width="100%"><thead><tr><th align="left" width="250">Поле или действие</th><th align="left" width="450">Тип</th><th align="left" width="300">Подпись / варианты</th></tr></thead><tbody>
<tr><td><code>csrf</code></td><td>hidden</td><td>csrf</td></tr>
<tr><td><code>button</code></td><td>submit</td><td>Выйти</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>Следующая страница отчётов · Клиент</strong></summary>

Роль: **Клиент** · адрес `/user-dashboard.php?page=2`.

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th align="left" width="250">Поле или действие</th><th align="left" width="450">Тип</th><th align="left" width="300">Подпись / варианты</th></tr></thead><tbody>
<tr><td><code>csrf</code></td><td>hidden</td><td>csrf</td></tr>
<tr><td><code>button</code></td><td>submit</td><td>Выйти</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>История оплат · Клиент</strong></summary>

Роль: **Клиент** · адрес `/user-dashboard.php?tab=payments`.

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th align="left" width="250">Поле или действие</th><th align="left" width="450">Тип</th><th align="left" width="300">Подпись / варианты</th></tr></thead><tbody>
<tr><td><code>csrf</code></td><td>hidden</td><td>csrf</td></tr>
<tr><td><code>button</code></td><td>submit</td><td>Выйти</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>Профиль клиента · Клиент</strong></summary>

Роль: **Клиент** · адрес `/user-dashboard.php?tab=profile`.

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th align="left" width="250">Поле или действие</th><th align="left" width="450">Тип</th><th align="left" width="300">Подпись / варианты</th></tr></thead><tbody>
<tr><td><code>csrf</code></td><td>hidden</td><td>csrf</td></tr>
<tr><td><code>button</code></td><td>submit</td><td>Выйти</td></tr>
</tbody></table>
**Форма 2: `POST ?tab=profile`**

<table width="100%"><thead><tr><th align="left" width="250">Поле или действие</th><th align="left" width="450">Тип</th><th align="left" width="300">Подпись / варианты</th></tr></thead><tbody>
<tr><td><code>action</code></td><td>hidden</td><td>action</td></tr>
<tr><td><code>email</code></td><td>email</td><td>Электронная почта</td></tr>
<tr><td><code>button</code></td><td>submit</td><td>Сохранить изменения</td></tr>
</tbody></table>
**Форма 3: `POST ?tab=profile`**

<table width="100%"><thead><tr><th align="left" width="250">Поле или действие</th><th align="left" width="450">Тип</th><th align="left" width="300">Подпись / варианты</th></tr></thead><tbody>
<tr><td><code>action</code></td><td>hidden</td><td>action</td></tr>
<tr><td><code>current_password</code></td><td>password</td><td>Текущий пароль</td></tr>
<tr><td><code>new_password</code></td><td>password</td><td>Новый пароль</td></tr>
<tr><td><code>confirm_password</code></td><td>password</td><td>Подтвердите новый пароль</td></tr>
<tr><td><code>button</code></td><td>submit</td><td>Изменить пароль</td></tr>
</tbody></table>
**Форма 4: `POST ?tab=profile`**

<table width="100%"><thead><tr><th align="left" width="250">Поле или действие</th><th align="left" width="450">Тип</th><th align="left" width="300">Подпись / варианты</th></tr></thead><tbody>
<tr><td><code>action</code></td><td>hidden</td><td>action</td></tr>
<tr><td><code>confirm_delete</code></td><td>checkbox</td><td>Я понимаю последствия и хочу удалить профиль</td></tr>
<tr><td><code>delete_password</code></td><td>password</td><td>Введите пароль для подтверждения: </td></tr>
<tr><td><code>button</code></td><td>button</td><td>Отмена</td></tr>
<tr><td><code>button</code></td><td>submit</td><td>Удалить профиль</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>История входов · Клиент</strong></summary>

Роль: **Клиент** · адрес `/user-dashboard.php?tab=logs`.

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th align="left" width="250">Поле или действие</th><th align="left" width="450">Тип</th><th align="left" width="300">Подпись / варианты</th></tr></thead><tbody>
<tr><td><code>csrf</code></td><td>hidden</td><td>csrf</td></tr>
<tr><td><code>button</code></td><td>submit</td><td>Выйти</td></tr>
</tbody></table>
**Таблица 1:** `Дата и время`, `Действие`, `IP адрес`, `Браузер`, `ОС`, `Устройство`.


</details>

<details>
<summary><strong>Обращения клиента · Клиент</strong></summary>

Роль: **Клиент** · адрес `/support.php`.

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th align="left" width="250">Поле или действие</th><th align="left" width="450">Тип</th><th align="left" width="300">Подпись / варианты</th></tr></thead><tbody>
<tr><td><code>csrf</code></td><td>hidden</td><td>csrf</td></tr>
<tr><td><code>button</code></td><td>submit</td><td>Выйти</td></tr>
</tbody></table>
**Форма 2: `POST /support.php`**

<table width="100%"><thead><tr><th align="left" width="250">Поле или действие</th><th align="left" width="450">Тип</th><th align="left" width="300">Подпись / варианты</th></tr></thead><tbody>
<tr><td><code>category</code></td><td>select-one</td><td>category · Общие вопросы, Техническая проблема, Вопрос по оплате, Ошибка на сайте</td></tr>
<tr><td><code>subject</code></td><td>text</td><td>Кратко опишите проблему</td></tr>
<tr><td><code>message</code></td><td>textarea</td><td>Опишите вашу проблему или вопрос подробно...</td></tr>
<tr><td><code>create_ticket</code></td><td>submit</td><td>create_ticket</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>Переписка по обращению · Клиент</strong></summary>

Роль: **Клиент** · адрес `/support.php?view=1`.

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th align="left" width="250">Поле или действие</th><th align="left" width="450">Тип</th><th align="left" width="300">Подпись / варианты</th></tr></thead><tbody>
<tr><td><code>csrf</code></td><td>hidden</td><td>csrf</td></tr>
<tr><td><code>button</code></td><td>submit</td><td>Выйти</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>Отчёт клиента · Клиент</strong></summary>

Роль: **Клиент** · адрес `/report.php?id=43cb914504d5a8206d2fe4ab582adaff`.

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th align="left" width="250">Поле или действие</th><th align="left" width="450">Тип</th><th align="left" width="300">Подпись / варианты</th></tr></thead><tbody>
<tr><td><code>csrf</code></td><td>hidden</td><td>csrf</td></tr>
<tr><td><code>button</code></td><td>submit</td><td>Выйти</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>Выход из кабинета · Клиент</strong></summary>

Роль: **Клиент** · адрес `/logout.php`.

**Форма 1: `POST /logout.php`** · 2 повторений в строках

<table width="100%"><thead><tr><th align="left" width="250">Поле или действие</th><th align="left" width="450">Тип</th><th align="left" width="300">Подпись / варианты</th></tr></thead><tbody>
<tr><td><code>csrf</code></td><td>hidden</td><td>csrf</td></tr>
<tr><td><code>button</code></td><td>submit</td><td>Выйти</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>Состояние отчёта: pending · Клиент</strong></summary>

Роль: **Клиент** · адрес `/report.php?id=bd2989914f8c594745ea2ce26d45e718`.

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th align="left" width="250">Поле или действие</th><th align="left" width="450">Тип</th><th align="left" width="300">Подпись / варианты</th></tr></thead><tbody>
<tr><td><code>csrf</code></td><td>hidden</td><td>csrf</td></tr>
<tr><td><code>button</code></td><td>submit</td><td>Выйти</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>Состояние отчёта: processing · Клиент</strong></summary>

Роль: **Клиент** · адрес `/report.php?id=87709cb1a6cecf46cd02f9a9478bd92a`.

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th align="left" width="250">Поле или действие</th><th align="left" width="450">Тип</th><th align="left" width="300">Подпись / варианты</th></tr></thead><tbody>
<tr><td><code>csrf</code></td><td>hidden</td><td>csrf</td></tr>
<tr><td><code>button</code></td><td>submit</td><td>Выйти</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>Приостановленный отчёт · Клиент</strong></summary>

Роль: **Клиент** · адрес `/report.php?id=9bd272d537c49a2530a4f46f7207ccd2`.

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th align="left" width="250">Поле или действие</th><th align="left" width="450">Тип</th><th align="left" width="300">Подпись / варианты</th></tr></thead><tbody>
<tr><td><code>csrf</code></td><td>hidden</td><td>csrf</td></tr>
<tr><td><code>button</code></td><td>submit</td><td>Выйти</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>Кабинет другого клиента · Клиент — другой профиль</strong></summary>

Роль: **Клиент — другой профиль** · адрес `/user-dashboard.php`.

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th align="left" width="250">Поле или действие</th><th align="left" width="450">Тип</th><th align="left" width="300">Подпись / варианты</th></tr></thead><tbody>
<tr><td><code>csrf</code></td><td>hidden</td><td>csrf</td></tr>
<tr><td><code>button</code></td><td>submit</td><td>Выйти</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>Отчёт с ошибкой · Клиент — другой профиль</strong></summary>

Роль: **Клиент — другой профиль** · адрес `/report.php?id=d1dea7b7e880bb8c042872b1205bd19c`.

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th align="left" width="250">Поле или действие</th><th align="left" width="450">Тип</th><th align="left" width="300">Подпись / варианты</th></tr></thead><tbody>
<tr><td><code>csrf</code></td><td>hidden</td><td>csrf</td></tr>
<tr><td><code>button</code></td><td>submit</td><td>Выйти</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>Панель администратора · Администратор</strong></summary>

Роль: **Администратор** · адрес `/admin-dashboard.php`.

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th align="left" width="250">Поле или действие</th><th align="left" width="450">Тип</th><th align="left" width="300">Подпись / варианты</th></tr></thead><tbody>
<tr><td><code>csrf</code></td><td>hidden</td><td>csrf</td></tr>
<tr><td><code>button</code></td><td>submit</td><td>Выйти</td></tr>
</tbody></table>
**Форма 2: `POST /admin-dashboard.php`** · 6 повторений в строках

<table width="100%"><thead><tr><th align="left" width="250">Поле или действие</th><th align="left" width="450">Тип</th><th align="left" width="300">Подпись / варианты</th></tr></thead><tbody>
<tr><td><code>note_id</code></td><td>hidden</td><td>note_id</td></tr>
<tr><td><code>toggle_note</code></td><td>submit</td><td>Изменить статус заметки</td></tr>
</tbody></table>
**Форма 3: `POST /admin-dashboard.php`** · 6 повторений в строках

<table width="100%"><thead><tr><th align="left" width="250">Поле или действие</th><th align="left" width="450">Тип</th><th align="left" width="300">Подпись / варианты</th></tr></thead><tbody>
<tr><td><code>note_id</code></td><td>hidden</td><td>note_id</td></tr>
<tr><td><code>delete_note</code></td><td>submit</td><td>Удалить заметку</td></tr>
</tbody></table>
**Форма 4: `POST /admin-dashboard.php`**

<table width="100%"><thead><tr><th align="left" width="250">Поле или действие</th><th align="left" width="450">Тип</th><th align="left" width="300">Подпись / варианты</th></tr></thead><tbody>
<tr><td><code>note_text</code></td><td>text</td><td>Новая заметка...</td></tr>
<tr><td><code>add_note</code></td><td>submit</td><td>add_note</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>Показатели за год · Администратор</strong></summary>

Роль: **Администратор** · адрес `/admin-dashboard.php?period=year`.

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th align="left" width="250">Поле или действие</th><th align="left" width="450">Тип</th><th align="left" width="300">Подпись / варианты</th></tr></thead><tbody>
<tr><td><code>csrf</code></td><td>hidden</td><td>csrf</td></tr>
<tr><td><code>button</code></td><td>submit</td><td>Выйти</td></tr>
</tbody></table>
**Форма 2: `POST /admin-dashboard.php`** · 6 повторений в строках

<table width="100%"><thead><tr><th align="left" width="250">Поле или действие</th><th align="left" width="450">Тип</th><th align="left" width="300">Подпись / варианты</th></tr></thead><tbody>
<tr><td><code>note_id</code></td><td>hidden</td><td>note_id</td></tr>
<tr><td><code>toggle_note</code></td><td>submit</td><td>Изменить статус заметки</td></tr>
</tbody></table>
**Форма 3: `POST /admin-dashboard.php`** · 6 повторений в строках

<table width="100%"><thead><tr><th align="left" width="250">Поле или действие</th><th align="left" width="450">Тип</th><th align="left" width="300">Подпись / варианты</th></tr></thead><tbody>
<tr><td><code>note_id</code></td><td>hidden</td><td>note_id</td></tr>
<tr><td><code>delete_note</code></td><td>submit</td><td>Удалить заметку</td></tr>
</tbody></table>
**Форма 4: `POST /admin-dashboard.php`**

<table width="100%"><thead><tr><th align="left" width="250">Поле или действие</th><th align="left" width="450">Тип</th><th align="left" width="300">Подпись / варианты</th></tr></thead><tbody>
<tr><td><code>note_text</code></td><td>text</td><td>Новая заметка...</td></tr>
<tr><td><code>add_note</code></td><td>submit</td><td>add_note</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>Все отчёты · Администратор</strong></summary>

Роль: **Администратор** · адрес `/admin-reports.php`.

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th align="left" width="250">Поле или действие</th><th align="left" width="450">Тип</th><th align="left" width="300">Подпись / варианты</th></tr></thead><tbody>
<tr><td><code>csrf</code></td><td>hidden</td><td>csrf</td></tr>
<tr><td><code>button</code></td><td>submit</td><td>Выйти</td></tr>
</tbody></table>
**Форма 2: `GET /admin-reports.php`**

<table width="100%"><thead><tr><th align="left" width="250">Поле или действие</th><th align="left" width="450">Тип</th><th align="left" width="300">Подпись / варианты</th></tr></thead><tbody>
<tr><td><code>status</code></td><td>select-one</td><td>status · Все статусы, Ожидание, Обработка, Завершено, Ошибка</td></tr>
<tr><td><code>frozen</code></td><td>select-one</td><td>frozen · Все, Активные, Замороженные</td></tr>
<tr><td><code>search</code></td><td>text</td><td>ИНН, сайт или ID отчета</td></tr>
<tr><td><code>button</code></td><td>submit</td><td>Найти</td></tr>
</tbody></table>
**Форма 3: `POST /admin-reports.php`** · 25 повторений в строках

<table width="100%"><thead><tr><th align="left" width="250">Поле или действие</th><th align="left" width="450">Тип</th><th align="left" width="300">Подпись / варианты</th></tr></thead><tbody>
<tr><td><code>report_id</code></td><td>hidden</td><td>report_id</td></tr>
<tr><td><code>action</code></td><td>submit</td><td>action</td></tr>
<tr><td><code>action</code></td><td>submit</td><td>action</td></tr>
</tbody></table>
**Таблица 1:** `ID`, `Входные данные`, `Тип`, `Статус`, `Дата создания`, `Время`, `Ссылка`, `Действия`.


</details>

<details>
<summary><strong>Карточка отчёта · Администратор</strong></summary>

Роль: **Администратор** · адрес `/admin-report-view.php?id=43cb914504d5a8206d2fe4ab582adaff`.

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th align="left" width="250">Поле или действие</th><th align="left" width="450">Тип</th><th align="left" width="300">Подпись / варианты</th></tr></thead><tbody>
<tr><td><code>csrf</code></td><td>hidden</td><td>csrf</td></tr>
<tr><td><code>button</code></td><td>submit</td><td>Выйти</td></tr>
</tbody></table>
**Форма 2: `POST /admin-report-view.php`**

<table width="100%"><thead><tr><th align="left" width="250">Поле или действие</th><th align="left" width="450">Тип</th><th align="left" width="300">Подпись / варианты</th></tr></thead><tbody>
<tr><td><code>input_value</code></td><td>text</td><td>input_value</td></tr>
<tr><td><code>button</code></td><td>button</td><td>Раздел 1</td></tr>
<tr><td><code>button</code></td><td>button</td><td>Раздел 2</td></tr>
<tr><td><code>button</code></td><td>button</td><td>Раздел 3</td></tr>
<tr><td><code>button</code></td><td>button</td><td>Раздел 4</td></tr>
<tr><td><code>button</code></td><td>button</td><td>Раздел 5</td></tr>
<tr><td><code>result_1</code></td><td>textarea</td><td>result_1</td></tr>
<tr><td><code>result_2</code></td><td>textarea</td><td>result_2</td></tr>
<tr><td><code>result_3</code></td><td>textarea</td><td>result_3</td></tr>
<tr><td><code>result_4</code></td><td>textarea</td><td>result_4</td></tr>
<tr><td><code>result_5</code></td><td>textarea</td><td>result_5</td></tr>
<tr><td><code>save_report</code></td><td>submit</td><td>save_report</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>Клиенты · Администратор</strong></summary>

Роль: **Администратор** · адрес `/admin-users.php`.

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th align="left" width="250">Поле или действие</th><th align="left" width="450">Тип</th><th align="left" width="300">Подпись / варианты</th></tr></thead><tbody>
<tr><td><code>csrf</code></td><td>hidden</td><td>csrf</td></tr>
<tr><td><code>button</code></td><td>submit</td><td>Выйти</td></tr>
</tbody></table>
**Форма 2: `POST /admin-users.php`** · 24 повторений в строках

<table width="100%"><thead><tr><th align="left" width="250">Поле или действие</th><th align="left" width="450">Тип</th><th align="left" width="300">Подпись / варианты</th></tr></thead><tbody>
<tr><td><code>action</code></td><td>hidden</td><td>action</td></tr>
<tr><td><code>user_id</code></td><td>hidden</td><td>user_id</td></tr>
<tr><td><code>button</code></td><td>submit</td><td></td></tr>
</tbody></table>
**Форма 3: `POST /admin-users.php`**

<table width="100%"><thead><tr><th align="left" width="250">Поле или действие</th><th align="left" width="450">Тип</th><th align="left" width="300">Подпись / варианты</th></tr></thead><tbody>
<tr><td><code>action</code></td><td>hidden</td><td>action</td></tr>
<tr><td><code>user_id</code></td><td>hidden</td><td>user_id</td></tr>
<tr><td><code>email</code></td><td>email</td><td>email</td></tr>
<tr><td><code>password</code></td><td>password</td><td>Оставьте пустым, чтобы не менять</td></tr>
<tr><td><code>role</code></td><td>select-one</td><td>role · Пользователь, Администратор</td></tr>
<tr><td><code>status</code></td><td>select-one</td><td>status · Активен, Заблокирован</td></tr>
<tr><td><code>button</code></td><td>button</td><td>Закрыть</td></tr>
<tr><td><code>button</code></td><td>submit</td><td>Сохранить изменения</td></tr>
</tbody></table>
**Таблица 1:** `ID`, `Email`, `Роль`, `Статус`, `Отчетов`, `Входов`, `Последний вход`, `Регистрация`, `Действия`.


</details>

<details>
<summary><strong>Журнал регистраций · Администратор</strong></summary>

Роль: **Администратор** · адрес `/admin-logs.php`.

<table width="100%"><thead><tr><th align="left" width="330">Вкладка</th><th align="left" width="670">Идентификатор</th></tr></thead><tbody>
<tr><td>Все регистрации</td><td><code>tab-all</code></td></tr>
<tr><td>Сегодня</td><td><code>tab-today</code></td></tr>
<tr><td>Неделя</td><td><code>tab-week</code></td></tr>
<tr><td>Месяц</td><td><code>tab-month</code></td></tr>
</tbody></table>
**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th align="left" width="250">Поле или действие</th><th align="left" width="450">Тип</th><th align="left" width="300">Подпись / варианты</th></tr></thead><tbody>
<tr><td><code>csrf</code></td><td>hidden</td><td>csrf</td></tr>
<tr><td><code>button</code></td><td>submit</td><td>Выйти</td></tr>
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

<table width="100%"><thead><tr><th align="left" width="250">Поле или действие</th><th align="left" width="450">Тип</th><th align="left" width="300">Подпись / варианты</th></tr></thead><tbody>
<tr><td><code>csrf</code></td><td>hidden</td><td>csrf</td></tr>
<tr><td><code>button</code></td><td>submit</td><td>Выйти</td></tr>
</tbody></table>
**Форма 2: `POST /admin-smtp-settings.php`**

<table width="100%"><thead><tr><th align="left" width="250">Поле или действие</th><th align="left" width="450">Тип</th><th align="left" width="300">Подпись / варианты</th></tr></thead><tbody>
<tr><td><code>smtp_host</code></td><td>text</td><td>SMTP Сервер</td></tr>
<tr><td><code>smtp_port</code></td><td>number</td><td>SMTP Порт</td></tr>
<tr><td><code>smtp_secure</code></td><td>select-one</td><td>Тип шифрования · TLS, SSL</td></tr>
<tr><td><code>smtp_username</code></td><td>email</td><td>SMTP Логин (Email)</td></tr>
<tr><td><code>smtp_password</code></td><td>password</td><td>SMTP Пароль</td></tr>
<tr><td><code>admin_email</code></td><td>email</td><td>Email администратора</td></tr>
<tr><td><code>from_name</code></td><td>text</td><td>Имя отправителя</td></tr>
<tr><td><code>save_smtp</code></td><td>submit</td><td>save_smtp</td></tr>
</tbody></table>
**Форма 3: `POST /admin-smtp-settings.php`**

<table width="100%"><thead><tr><th align="left" width="250">Поле или действие</th><th align="left" width="450">Тип</th><th align="left" width="300">Подпись / варианты</th></tr></thead><tbody>
<tr><td><code>test_email</code></td><td>email</td><td>Email получателя</td></tr>
<tr><td><code>test_smtp</code></td><td>submit</td><td>test_smtp</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>Платежные настройки · Администратор</strong></summary>

Роль: **Администратор** · адрес `/admin-payment.php`.

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th align="left" width="250">Поле или действие</th><th align="left" width="450">Тип</th><th align="left" width="300">Подпись / варианты</th></tr></thead><tbody>
<tr><td><code>csrf</code></td><td>hidden</td><td>csrf</td></tr>
<tr><td><code>button</code></td><td>submit</td><td>Выйти</td></tr>
</tbody></table>
**Форма 2: `POST /admin-payment.php`**

<table width="100%"><thead><tr><th align="left" width="250">Поле или действие</th><th align="left" width="450">Тип</th><th align="left" width="300">Подпись / варианты</th></tr></thead><tbody>
<tr><td><code>merchant_login</code></td><td>text</td><td>merchant_login</td></tr>
<tr><td><code>password1</code></td><td>text</td><td>password1</td></tr>
<tr><td><code>password2</code></td><td>text</td><td>password2</td></tr>
<tr><td><code>result_url</code></td><td>text</td><td>http://127.0.0.1:19184/payment-result.php</td></tr>
<tr><td><code>success_url</code></td><td>text</td><td>http://127.0.0.1:19184/payment-success.php</td></tr>
<tr><td><code>fail_url</code></td><td>text</td><td>http://127.0.0.1:19184/payment-fail.php</td></tr>
<tr><td><code>report_price</code></td><td>number</td><td>report_price</td></tr>
<tr><td><code>test_mode</code></td><td>checkbox</td><td>test_mode</td></tr>
<tr><td><code>is_active</code></td><td>checkbox</td><td>is_active</td></tr>
<tr><td><code>save_settings</code></td><td>submit</td><td>save_settings</td></tr>
</tbody></table>
**Таблица 1:** `ID заказа`, `Сумма`, `Email`, `Статус`, `Дата создания`, `Дата оплаты`.


</details>

<details>
<summary><strong>Шаблоны анализа · Администратор</strong></summary>

Роль: **Администратор** · адрес `/admin-prompts.php`.

<table width="100%"><thead><tr><th align="left" width="330">Вкладка</th><th align="left" width="670">Идентификатор</th></tr></thead><tbody>
<tr><td>Все наборы промтов</td><td><code>tab-list</code></td></tr>
<tr><td>Создать набор</td><td><code>tab-create</code></td></tr>
</tbody></table>
**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th align="left" width="250">Поле или действие</th><th align="left" width="450">Тип</th><th align="left" width="300">Подпись / варианты</th></tr></thead><tbody>
<tr><td><code>csrf</code></td><td>hidden</td><td>csrf</td></tr>
<tr><td><code>button</code></td><td>submit</td><td>Выйти</td></tr>
</tbody></table>
**Форма 2: `POST /admin-prompts.php`**

<table width="100%"><thead><tr><th align="left" width="250">Поле или действие</th><th align="left" width="450">Тип</th><th align="left" width="300">Подпись / варианты</th></tr></thead><tbody>
<tr><td><code>name</code></td><td>text</td><td>Например: Анализ компании по ИНН</td></tr>
<tr><td><code>prompt_1</code></td><td>textarea</td><td>Введите первый промт для анализа...</td></tr>
<tr><td><code>prompt_2</code></td><td>textarea</td><td>Введите второй промт (необязательно)...</td></tr>
<tr><td><code>prompt_3</code></td><td>textarea</td><td>Введите третий промт (необязательно)...</td></tr>
<tr><td><code>prompt_4</code></td><td>textarea</td><td>Введите четвертый промт (необязательно)...</td></tr>
<tr><td><code>prompt_5</code></td><td>textarea</td><td>Введите пятый промт (необязательно)...</td></tr>
<tr><td><code>is_active</code></td><td>checkbox</td><td>Активный набор</td></tr>
<tr><td><code>save_prompts</code></td><td>submit</td><td>save_prompts</td></tr>
</tbody></table>
**Таблица 1:** `ID`, `Название`, `Количество промтов`, `Статус`, `Дата создания`, `Действия`.


</details>

<details>
<summary><strong>Форма шаблона · Администратор</strong></summary>

Роль: **Администратор** · адрес `/admin-prompts.php?edit=1`.

<table width="100%"><thead><tr><th align="left" width="330">Вкладка</th><th align="left" width="670">Идентификатор</th></tr></thead><tbody>
<tr><td>Все наборы промтов</td><td><code>tab-list</code></td></tr>
<tr><td>Редактировать</td><td><code>tab-create</code></td></tr>
</tbody></table>
**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th align="left" width="250">Поле или действие</th><th align="left" width="450">Тип</th><th align="left" width="300">Подпись / варианты</th></tr></thead><tbody>
<tr><td><code>csrf</code></td><td>hidden</td><td>csrf</td></tr>
<tr><td><code>button</code></td><td>submit</td><td>Выйти</td></tr>
</tbody></table>
**Форма 2: `POST /admin-prompts.php`**

<table width="100%"><thead><tr><th align="left" width="250">Поле или действие</th><th align="left" width="450">Тип</th><th align="left" width="300">Подпись / варианты</th></tr></thead><tbody>
<tr><td><code>prompt_id</code></td><td>hidden</td><td>prompt_id</td></tr>
<tr><td><code>name</code></td><td>text</td><td>Например: Анализ компании по ИНН</td></tr>
<tr><td><code>prompt_1</code></td><td>textarea</td><td>Введите первый промт для анализа...</td></tr>
<tr><td><code>prompt_2</code></td><td>textarea</td><td>Введите второй промт (необязательно)...</td></tr>
<tr><td><code>prompt_3</code></td><td>textarea</td><td>Введите третий промт (необязательно)...</td></tr>
<tr><td><code>prompt_4</code></td><td>textarea</td><td>Введите четвертый промт (необязательно)...</td></tr>
<tr><td><code>prompt_5</code></td><td>textarea</td><td>Введите пятый промт (необязательно)...</td></tr>
<tr><td><code>is_active</code></td><td>checkbox</td><td>Активный набор</td></tr>
<tr><td><code>save_prompts</code></td><td>submit</td><td>save_prompts</td></tr>
</tbody></table>
**Таблица 1:** `ID`, `Название`, `Количество промтов`, `Статус`, `Дата создания`, `Действия`.


</details>

<details>
<summary><strong>Страницы · Администратор</strong></summary>

Роль: **Администратор** · адрес `/admin-pages.php`.

<table width="100%"><thead><tr><th align="left" width="330">Вкладка</th><th align="left" width="670">Идентификатор</th></tr></thead><tbody>
<tr><td>Все страницы</td><td><code>tab-list</code></td></tr>
<tr><td>Создать страницу</td><td><code>tab-create</code></td></tr>
</tbody></table>
**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th align="left" width="250">Поле или действие</th><th align="left" width="450">Тип</th><th align="left" width="300">Подпись / варианты</th></tr></thead><tbody>
<tr><td><code>csrf</code></td><td>hidden</td><td>csrf</td></tr>
<tr><td><code>button</code></td><td>submit</td><td>Выйти</td></tr>
</tbody></table>
**Форма 2: `POST /admin-pages.php`**

<table width="100%"><thead><tr><th align="left" width="250">Поле или действие</th><th align="left" width="450">Тип</th><th align="left" width="300">Подпись / варианты</th></tr></thead><tbody>
<tr><td><code>title</code></td><td>text</td><td>Введите заголовок</td></tr>
<tr><td><code>slug</code></td><td>text</td><td>url-stranitsy</td></tr>
<tr><td><code>content</code></td><td>textarea</td><td>content</td></tr>
<tr><td><code>status</code></td><td>select-one</td><td>status · Черновик, Опубликовано</td></tr>
<tr><td><code>meta_title</code></td><td>text</td><td>SEO заголовок</td></tr>
<tr><td><code>meta_description</code></td><td>textarea</td><td>SEO описание</td></tr>
<tr><td><code>meta_keywords</code></td><td>text</td><td>ключ 1, ключ 2</td></tr>
<tr><td><code>save_page</code></td><td>submit</td><td>save_page</td></tr>
</tbody></table>
**Таблица 1:** `ID`, `Заголовок`, `Адрес страницы`, `Статус`, `Дата создания`, `Действия`.


</details>

<details>
<summary><strong>Редактор страницы · Администратор</strong></summary>

Роль: **Администратор** · адрес `/admin-pages.php?edit=4`.

<table width="100%"><thead><tr><th align="left" width="330">Вкладка</th><th align="left" width="670">Идентификатор</th></tr></thead><tbody>
<tr><td>Все страницы</td><td><code>tab-list</code></td></tr>
<tr><td>Редактировать</td><td><code>tab-create</code></td></tr>
</tbody></table>
**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th align="left" width="250">Поле или действие</th><th align="left" width="450">Тип</th><th align="left" width="300">Подпись / варианты</th></tr></thead><tbody>
<tr><td><code>csrf</code></td><td>hidden</td><td>csrf</td></tr>
<tr><td><code>button</code></td><td>submit</td><td>Выйти</td></tr>
</tbody></table>
**Форма 2: `POST /admin-pages.php`**

<table width="100%"><thead><tr><th align="left" width="250">Поле или действие</th><th align="left" width="450">Тип</th><th align="left" width="300">Подпись / варианты</th></tr></thead><tbody>
<tr><td><code>page_id</code></td><td>hidden</td><td>page_id</td></tr>
<tr><td><code>title</code></td><td>text</td><td>Введите заголовок</td></tr>
<tr><td><code>slug</code></td><td>text</td><td>url-stranitsy</td></tr>
<tr><td><code>content</code></td><td>textarea</td><td>content</td></tr>
<tr><td><code>status</code></td><td>select-one</td><td>status · Черновик, Опубликовано</td></tr>
<tr><td><code>meta_title</code></td><td>text</td><td>SEO заголовок</td></tr>
<tr><td><code>meta_description</code></td><td>textarea</td><td>SEO описание</td></tr>
<tr><td><code>meta_keywords</code></td><td>text</td><td>ключ 1, ключ 2</td></tr>
<tr><td><code>save_page</code></td><td>submit</td><td>save_page</td></tr>
</tbody></table>
**Таблица 1:** `ID`, `Заголовок`, `Адрес страницы`, `Статус`, `Дата создания`, `Действия`.


</details>

<details>
<summary><strong>Черновик страницы · Администратор</strong></summary>

Роль: **Администратор** · адрес `/admin-pages.php?edit=7`.

<table width="100%"><thead><tr><th align="left" width="330">Вкладка</th><th align="left" width="670">Идентификатор</th></tr></thead><tbody>
<tr><td>Все страницы</td><td><code>tab-list</code></td></tr>
<tr><td>Редактировать</td><td><code>tab-create</code></td></tr>
</tbody></table>
**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th align="left" width="250">Поле или действие</th><th align="left" width="450">Тип</th><th align="left" width="300">Подпись / варианты</th></tr></thead><tbody>
<tr><td><code>csrf</code></td><td>hidden</td><td>csrf</td></tr>
<tr><td><code>button</code></td><td>submit</td><td>Выйти</td></tr>
</tbody></table>
**Форма 2: `POST /admin-pages.php`**

<table width="100%"><thead><tr><th align="left" width="250">Поле или действие</th><th align="left" width="450">Тип</th><th align="left" width="300">Подпись / варианты</th></tr></thead><tbody>
<tr><td><code>page_id</code></td><td>hidden</td><td>page_id</td></tr>
<tr><td><code>title</code></td><td>text</td><td>Введите заголовок</td></tr>
<tr><td><code>slug</code></td><td>text</td><td>url-stranitsy</td></tr>
<tr><td><code>content</code></td><td>textarea</td><td>content</td></tr>
<tr><td><code>status</code></td><td>select-one</td><td>status · Черновик, Опубликовано</td></tr>
<tr><td><code>meta_title</code></td><td>text</td><td>SEO заголовок</td></tr>
<tr><td><code>meta_description</code></td><td>textarea</td><td>SEO описание</td></tr>
<tr><td><code>meta_keywords</code></td><td>text</td><td>ключ 1, ключ 2</td></tr>
<tr><td><code>save_page</code></td><td>submit</td><td>save_page</td></tr>
</tbody></table>
**Таблица 1:** `ID`, `Заголовок`, `Адрес страницы`, `Статус`, `Дата создания`, `Действия`.


</details>

<details>
<summary><strong>Рекламные блоки · Администратор</strong></summary>

Роль: **Администратор** · адрес `/admin-ads.php`.

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th align="left" width="250">Поле или действие</th><th align="left" width="450">Тип</th><th align="left" width="300">Подпись / варианты</th></tr></thead><tbody>
<tr><td><code>csrf</code></td><td>hidden</td><td>csrf</td></tr>
<tr><td><code>button</code></td><td>submit</td><td>Выйти</td></tr>
</tbody></table>
**Форма 2: `POST /admin-ads.php`**

<table width="100%"><thead><tr><th align="left" width="250">Поле или действие</th><th align="left" width="450">Тип</th><th align="left" width="300">Подпись / варианты</th></tr></thead><tbody>
<tr><td><code>is_active_1</code></td><td>checkbox</td><td></td></tr>
<tr><td><code>ad_code_1</code></td><td>textarea</td><td>Вставьте сюда код рекламного блока (HTML, JavaScript, iframe и т.д.)

Например:
&lt;img src=&#x27;https://gifterzz.com/wp-content/uploads/2021/01/Clothing-Woman-Cate-Banner.jpg&#x27; style=&#x27;width: 100%; max-width: 1270px; height: auto;&#x27;&gt;</td></tr>
<tr><td><code>is_active_2</code></td><td>checkbox</td><td></td></tr>
<tr><td><code>ad_code_2</code></td><td>textarea</td><td>Вставьте сюда код рекламного блока (HTML, JavaScript, iframe и т.д.)

Например:
&lt;img src=&#x27;https://gifterzz.com/wp-content/uploads/2021/01/Clothing-Woman-Cate-Banner.jpg&#x27; style=&#x27;width: 100%; max-width: 1270px; height: auto;&#x27;&gt;</td></tr>
<tr><td><code>is_active_3</code></td><td>checkbox</td><td></td></tr>
<tr><td><code>ad_code_3</code></td><td>textarea</td><td>Вставьте сюда код рекламного блока (HTML, JavaScript, iframe и т.д.)

Например:
&lt;img src=&#x27;https://gifterzz.com/wp-content/uploads/2021/01/Clothing-Woman-Cate-Banner.jpg&#x27; style=&#x27;width: 100%; max-width: 1270px; height: auto;&#x27;&gt;</td></tr>
<tr><td><code>is_active_4</code></td><td>checkbox</td><td></td></tr>
<tr><td><code>ad_code_4</code></td><td>textarea</td><td>Вставьте сюда код рекламного блока (HTML, JavaScript, iframe и т.д.)

Например:
&lt;img src=&#x27;https://gifterzz.com/wp-content/uploads/2021/01/Clothing-Woman-Cate-Banner.jpg&#x27; style=&#x27;width: 100%; max-width: 1270px; height: auto;&#x27;&gt;</td></tr>
<tr><td><code>is_active_5</code></td><td>checkbox</td><td></td></tr>
<tr><td><code>ad_code_5</code></td><td>textarea</td><td>Вставьте сюда код рекламного блока (HTML, JavaScript, iframe и т.д.)

Например:
&lt;img src=&#x27;https://gifterzz.com/wp-content/uploads/2021/01/Clothing-Woman-Cate-Banner.jpg&#x27; style=&#x27;width: 100%; max-width: 1270px; height: auto;&#x27;&gt;</td></tr>
<tr><td><code>save_ads</code></td><td>submit</td><td>save_ads</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>Контроль файлов · Администратор</strong></summary>

Роль: **Администратор** · адрес `/admin-antivirus.php`.

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th align="left" width="250">Поле или действие</th><th align="left" width="450">Тип</th><th align="left" width="300">Подпись / варианты</th></tr></thead><tbody>
<tr><td><code>csrf</code></td><td>hidden</td><td>csrf</td></tr>
<tr><td><code>button</code></td><td>submit</td><td>Выйти</td></tr>
</tbody></table>
**Форма 2: `POST /admin-antivirus.php`**

<table width="100%"><thead><tr><th align="left" width="250">Поле или действие</th><th align="left" width="450">Тип</th><th align="left" width="300">Подпись / варианты</th></tr></thead><tbody>
<tr><td><code>create_snapshot</code></td><td>submit</td><td>create_snapshot</td></tr>
</tbody></table>
**Форма 3: `POST /admin-antivirus.php`**

<table width="100%"><thead><tr><th align="left" width="250">Поле или действие</th><th align="left" width="450">Тип</th><th align="left" width="300">Подпись / варианты</th></tr></thead><tbody>
<tr><td><code>check_changes</code></td><td>submit</td><td>check_changes</td></tr>
</tbody></table>
**Форма 4: `POST /admin-antivirus.php`**

<table width="100%"><thead><tr><th align="left" width="250">Поле или действие</th><th align="left" width="450">Тип</th><th align="left" width="300">Подпись / варианты</th></tr></thead><tbody>
<tr><td><code>clear_snapshots</code></td><td>submit</td><td>clear_snapshots</td></tr>
</tbody></table>
**Таблица 1:** `Дата создания`, `Файлов`, `Общий размер`.


</details>

<details>
<summary><strong>История запросов · Администратор</strong></summary>

Роль: **Администратор** · адрес `/admin-security.php`.

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th align="left" width="250">Поле или действие</th><th align="left" width="450">Тип</th><th align="left" width="300">Подпись / варианты</th></tr></thead><tbody>
<tr><td><code>csrf</code></td><td>hidden</td><td>csrf</td></tr>
<tr><td><code>button</code></td><td>submit</td><td>Выйти</td></tr>
</tbody></table>
**Форма 2: `GET /admin-security.php`**

<table width="100%"><thead><tr><th align="left" width="250">Поле или действие</th><th align="left" width="450">Тип</th><th align="left" width="300">Подпись / варианты</th></tr></thead><tbody>
<tr><td><code>date_from</code></td><td>date</td><td>date_from</td></tr>
<tr><td><code>date_to</code></td><td>date</td><td>date_to</td></tr>
<tr><td><code>ip</code></td><td>text</td><td>192.168.1.1</td></tr>
<tr><td><code>user</code></td><td>text</td><td>Email или ID</td></tr>
<tr><td><code>type</code></td><td>select-one</td><td>type · Все типы, Поиск, Создание отчета, Просмотр отчета, Инициация оплаты, Успешная оплата, Авторизация, Регистрация</td></tr>
<tr><td><code>button</code></td><td>submit</td><td>Фильтр</td></tr>
</tbody></table>
**Форма 3: `POST /admin-security.php`**

<table width="100%"><thead><tr><th align="left" width="250">Поле или действие</th><th align="left" width="450">Тип</th><th align="left" width="300">Подпись / варианты</th></tr></thead><tbody>
<tr><td><code>button</code></td><td>button</td><td></td></tr>
<tr><td><code>clear_period</code></td><td>radio</td><td>Очистить всю историю</td></tr>
<tr><td><code>clear_period</code></td><td>radio</td><td>Удалить записи старше</td></tr>
<tr><td><code>days</code></td><td>number</td><td>days</td></tr>
<tr><td><code>clear_period</code></td><td>radio</td><td>Удалить за период</td></tr>
<tr><td><code>clear_date_from</code></td><td>date</td><td>С</td></tr>
<tr><td><code>clear_date_to</code></td><td>date</td><td>По</td></tr>
<tr><td><code>button</code></td><td>button</td><td>Отмена</td></tr>
<tr><td><code>clear_history</code></td><td>submit</td><td>clear_history</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>Метаданные и служебные файлы · Администратор</strong></summary>

Роль: **Администратор** · адрес `/admin-seo-settings.php`.

<table width="100%"><thead><tr><th align="left" width="330">Вкладка</th><th align="left" width="670">Идентификатор</th></tr></thead><tbody>
<tr><td>Мета-теги</td><td><code>tab-meta</code></td></tr>
<tr><td>robots.txt</td><td><code>tab-robots</code></td></tr>
<tr><td>.htaccess</td><td><code>tab-htaccess</code></td></tr>
</tbody></table>
**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th align="left" width="250">Поле или действие</th><th align="left" width="450">Тип</th><th align="left" width="300">Подпись / варианты</th></tr></thead><tbody>
<tr><td><code>csrf</code></td><td>hidden</td><td>csrf</td></tr>
<tr><td><code>button</code></td><td>submit</td><td>Выйти</td></tr>
</tbody></table>
**Форма 2: `POST /admin-seo-settings.php`**

<table width="100%"><thead><tr><th align="left" width="250">Поле или действие</th><th align="left" width="450">Тип</th><th align="left" width="300">Подпись / варианты</th></tr></thead><tbody>
<tr><td><code>meta_title</code></td><td>text</td><td>Заголовок страницы для поисковых систем</td></tr>
<tr><td><code>meta_description</code></td><td>textarea</td><td>Описание страницы для поисковых систем</td></tr>
<tr><td><code>meta_keywords</code></td><td>text</td><td>Ключевые слова через запятую</td></tr>
<tr><td><code>save_meta</code></td><td>submit</td><td>save_meta</td></tr>
</tbody></table>
**Форма 3: `POST /admin-seo-settings.php`**

<table width="100%"><thead><tr><th align="left" width="250">Поле или действие</th><th align="left" width="450">Тип</th><th align="left" width="300">Подпись / варианты</th></tr></thead><tbody>
<tr><td><code>robots_content</code></td><td>textarea</td><td>robots_content</td></tr>
<tr><td><code>save_robots</code></td><td>submit</td><td>save_robots</td></tr>
</tbody></table>
**Форма 4: `POST /admin-seo-settings.php`**

<table width="100%"><thead><tr><th align="left" width="250">Поле или действие</th><th align="left" width="450">Тип</th><th align="left" width="300">Подпись / варианты</th></tr></thead><tbody>
<tr><td><code>htaccess_content</code></td><td>textarea</td><td>htaccess_content</td></tr>
<tr><td><code>save_htaccess</code></td><td>submit</td><td>save_htaccess</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>Все обращения · Администратор</strong></summary>

Роль: **Администратор** · адрес `/admin-tickets.php`.

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th align="left" width="250">Поле или действие</th><th align="left" width="450">Тип</th><th align="left" width="300">Подпись / варианты</th></tr></thead><tbody>
<tr><td><code>csrf</code></td><td>hidden</td><td>csrf</td></tr>
<tr><td><code>button</code></td><td>submit</td><td>Выйти</td></tr>
</tbody></table>
**Форма 2: `GET /admin-tickets.php`**

<table width="100%"><thead><tr><th align="left" width="250">Поле или действие</th><th align="left" width="450">Тип</th><th align="left" width="300">Подпись / варианты</th></tr></thead><tbody>
<tr><td><code>status</code></td><td>select-one</td><td>status · Все, Открытые, Отвеченные, Закрытые</td></tr>
<tr><td><code>priority</code></td><td>select-one</td><td>priority · Все, Срочные, Высокие, Обычные, Низкие</td></tr>
<tr><td><code>category</code></td><td>select-one</td><td>category · Все, Общие вопросы, Технические, Оплата, Ошибки</td></tr>
<tr><td><code>per_page</code></td><td>select-one</td><td>per_page · 25, 50, 100, 200</td></tr>
</tbody></table>
**Форма 3: `POST /admin-tickets.php`**

<table width="100%"><thead><tr><th align="left" width="250">Поле или действие</th><th align="left" width="450">Тип</th><th align="left" width="300">Подпись / варианты</th></tr></thead><tbody>
<tr><td><code>button</code></td><td>button</td><td></td></tr>
<tr><td><code>delete_type</code></td><td>radio</td><td>Удалить ВСЕ тикеты
                                Будут удалены все тикеты и все ответы</td></tr>
<tr><td><code>delete_type</code></td><td>radio</td><td>Удалить только закрытые тикеты
                                Будут удалены тикеты со статусом &quot;Закрыт&quot;</td></tr>
<tr><td><code>delete_type</code></td><td>radio</td><td>Удалить тикеты старше N дней</td></tr>
<tr><td><code>days</code></td><td>number</td><td>days</td></tr>
<tr><td><code>button</code></td><td>button</td><td>Отмена</td></tr>
<tr><td><code>delete_all_tickets</code></td><td>submit</td><td>delete_all_tickets</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>Переписка администратора · Администратор</strong></summary>

Роль: **Администратор** · адрес `/admin-tickets.php?view=1`.

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th align="left" width="250">Поле или действие</th><th align="left" width="450">Тип</th><th align="left" width="300">Подпись / варианты</th></tr></thead><tbody>
<tr><td><code>csrf</code></td><td>hidden</td><td>csrf</td></tr>
<tr><td><code>button</code></td><td>submit</td><td>Выйти</td></tr>
</tbody></table>
**Форма 2: `POST /admin-tickets.php`**

<table width="100%"><thead><tr><th align="left" width="250">Поле или действие</th><th align="left" width="450">Тип</th><th align="left" width="300">Подпись / варианты</th></tr></thead><tbody>
<tr><td><code>ticket_id</code></td><td>hidden</td><td>ticket_id</td></tr>
<tr><td><code>priority</code></td><td>select-one</td><td>priority · Низкий, Обычный, Высокий, Срочный</td></tr>
<tr><td><code>change_priority</code></td><td>hidden</td><td>change_priority</td></tr>
</tbody></table>
**Форма 3: `POST /admin-tickets.php`**

<table width="100%"><thead><tr><th align="left" width="250">Поле или действие</th><th align="left" width="450">Тип</th><th align="left" width="300">Подпись / варианты</th></tr></thead><tbody>
<tr><td><code>button</code></td><td>button</td><td></td></tr>
<tr><td><code>delete_type</code></td><td>radio</td><td>Удалить ВСЕ тикеты
                                Будут удалены все тикеты и все ответы</td></tr>
<tr><td><code>delete_type</code></td><td>radio</td><td>Удалить только закрытые тикеты
                                Будут удалены тикеты со статусом &quot;Закрыт&quot;</td></tr>
<tr><td><code>delete_type</code></td><td>radio</td><td>Удалить тикеты старше N дней</td></tr>
<tr><td><code>days</code></td><td>number</td><td>days</td></tr>
<tr><td><code>button</code></td><td>button</td><td>Отмена</td></tr>
<tr><td><code>delete_all_tickets</code></td><td>submit</td><td>delete_all_tickets</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>Карта сайта · Администратор</strong></summary>

Роль: **Администратор** · адрес `/admin-sitemap.php`.

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th align="left" width="250">Поле или действие</th><th align="left" width="450">Тип</th><th align="left" width="300">Подпись / варианты</th></tr></thead><tbody>
<tr><td><code>csrf</code></td><td>hidden</td><td>csrf</td></tr>
<tr><td><code>button</code></td><td>submit</td><td>Выйти</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>Настройки обслуживания · Администратор</strong></summary>

Роль: **Администратор** · адрес `/admin-maintenance.php`.

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th align="left" width="250">Поле или действие</th><th align="left" width="450">Тип</th><th align="left" width="300">Подпись / варианты</th></tr></thead><tbody>
<tr><td><code>csrf</code></td><td>hidden</td><td>csrf</td></tr>
<tr><td><code>button</code></td><td>submit</td><td>Выйти</td></tr>
</tbody></table>
**Форма 2: `POST /admin-maintenance.php`**

<table width="100%"><thead><tr><th align="left" width="250">Поле или действие</th><th align="left" width="450">Тип</th><th align="left" width="300">Подпись / варианты</th></tr></thead><tbody>
<tr><td><code>is_enabled</code></td><td>checkbox</td><td>Включить режим обслуживания
                                При включении сайт будет недоступен для посетителей</td></tr>
<tr><td><code>title</code></td><td>text</td><td>title</td></tr>
<tr><td><code>message</code></td><td>textarea</td><td>message</td></tr>
<tr><td><code>meta_description</code></td><td>textarea</td><td>meta_description</td></tr>
<tr><td><code>estimated_time</code></td><td>datetime-local</td><td>estimated_time</td></tr>
<tr><td><code>allow_admin</code></td><td>checkbox</td><td>Разрешить доступ администраторам
                                Администраторы смогут работать с сайтом в режиме обслуживания</td></tr>
<tr><td><code>save_settings</code></td><td>submit</td><td>save_settings</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>Выход администратора · Администратор</strong></summary>

Роль: **Администратор** · адрес `/logout.php`.

**Форма 1: `POST /logout.php`** · 2 повторений в строках

<table width="100%"><thead><tr><th align="left" width="250">Поле или действие</th><th align="left" width="450">Тип</th><th align="left" width="300">Подпись / варианты</th></tr></thead><tbody>
<tr><td><code>csrf</code></td><td>hidden</td><td>csrf</td></tr>
<tr><td><code>button</code></td><td>submit</td><td>Выйти</td></tr>
</tbody></table>

</details>
