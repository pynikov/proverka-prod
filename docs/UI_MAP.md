# Карта интерфейса

Версия 1.0.0. Перечень включает публичные страницы, два клиентских профиля и администратора, вложенные вкладки, формы и колонки таблиц. Общие формы входа/выхода и повторяющиеся действия строк сгруппированы; значения паролей и полей записей здесь не публикуются.

<details>
<summary><strong>Главная страница · Посетитель</strong></summary>

Роль: **Посетитель** · адрес `/`.

**Форма 1: `GET /search.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или дей<wbr>ствие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / вари<wbr>анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%"><code>q</code></td><td align="left" valign="top" width="25%">text</td><td align="left" valign="top" width="50%">Компа<wbr>ния или рекви<wbr>зиты</td></tr>
<tr><td align="left" valign="top" width="25%"><code>button</code></td><td align="left" valign="top" width="25%">button</td><td align="left" valign="top" width="50%">Очи<wbr>стить поиск</td></tr>
<tr><td align="left" valign="top" width="25%"><code>button</code></td><td align="left" valign="top" width="25%">submit</td><td align="left" valign="top" width="50%">Найти отчёт</td></tr>
<tr><td align="left" valign="top" width="25%"><code>search_<wbr>type</code></td><td align="left" valign="top" width="25%">radio</td><td align="left" valign="top" width="50%">ИНН/ОГРН</td></tr>
<tr><td align="left" valign="top" width="25%"><code>search_<wbr>type</code></td><td align="left" valign="top" width="25%">radio</td><td align="left" valign="top" width="50%">Сайт компа<wbr>нии</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>Выбор кабинета · Посетитель</strong></summary>

Роль: **Посетитель** · адрес `/login.php`.

**Форма 1: `POST /login.php`** · 3 повторения в строках

<table width="100%"><thead><tr><th width="250" align="left">Поле или дей<wbr>ствие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / вари<wbr>анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%"><code>csrf</code></td><td align="left" valign="top" width="25%">hidden</td><td align="left" valign="top" width="50%">csrf</td></tr>
<tr><td align="left" valign="top" width="25%"><code>demo_<wbr>role</code></td><td align="left" valign="top" width="25%">hidden</td><td align="left" valign="top" width="50%">demo_<wbr>role</td></tr>
<tr><td align="left" valign="top" width="25%"><code>button</code></td><td align="left" valign="top" width="25%">submit</td><td align="left" valign="top" width="50%">Открыть демо</td></tr>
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

<table width="100%"><thead><tr><th width="250" align="left">Поле или дей<wbr>ствие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / вари<wbr>анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%"><code>q</code></td><td align="left" valign="top" width="25%">search</td><td align="left" valign="top" width="50%">Компа<wbr>ния или рекви<wbr>зиты</td></tr>
<tr><td align="left" valign="top" width="25%"><code>button</code></td><td align="left" valign="top" width="25%">submit</td><td align="left" valign="top" width="50%">Найти</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>Поиск по ИНН · Посетитель</strong></summary>

Роль: **Посетитель** · адрес `/search.php?q=7707083893`.

**Форма 1: `GET /search.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или дей<wbr>ствие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / вари<wbr>анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%"><code>q</code></td><td align="left" valign="top" width="25%">search</td><td align="left" valign="top" width="50%">Компа<wbr>ния или рекви<wbr>зиты</td></tr>
<tr><td align="left" valign="top" width="25%"><code>button</code></td><td align="left" valign="top" width="25%">submit</td><td align="left" valign="top" width="50%">Найти</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>Пустая выдача поиска · Посетитель</strong></summary>

Роль: **Посетитель** · адрес `/search.php?q=нетсовпадений 8274`.

**Форма 1: `GET /search.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или дей<wbr>ствие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / вари<wbr>анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%"><code>q</code></td><td align="left" valign="top" width="25%">search</td><td align="left" valign="top" width="50%">Компа<wbr>ния или рекви<wbr>зиты</td></tr>
<tr><td align="left" valign="top" width="25%"><code>button</code></td><td align="left" valign="top" width="25%">submit</td><td align="left" valign="top" width="50%">Найти</td></tr>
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

<table width="100%"><thead><tr><th width="250" align="left">Поле или дей<wbr>ствие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / вари<wbr>анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%"><code>csrf</code></td><td align="left" valign="top" width="25%">hidden</td><td align="left" valign="top" width="50%">csrf</td></tr>
<tr><td align="left" valign="top" width="25%"><code>button</code></td><td align="left" valign="top" width="25%">submit</td><td align="left" valign="top" width="50%">Выйти</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>Следующая страница отчётов · Клиент</strong></summary>

Роль: **Клиент** · адрес `/user-dashboard.php?page=2`.

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или дей<wbr>ствие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / вари<wbr>анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%"><code>csrf</code></td><td align="left" valign="top" width="25%">hidden</td><td align="left" valign="top" width="50%">csrf</td></tr>
<tr><td align="left" valign="top" width="25%"><code>button</code></td><td align="left" valign="top" width="25%">submit</td><td align="left" valign="top" width="50%">Выйти</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>История оплат · Клиент</strong></summary>

Роль: **Клиент** · адрес `/user-dashboard.php?tab=payments`.

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или дей<wbr>ствие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / вари<wbr>анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%"><code>csrf</code></td><td align="left" valign="top" width="25%">hidden</td><td align="left" valign="top" width="50%">csrf</td></tr>
<tr><td align="left" valign="top" width="25%"><code>button</code></td><td align="left" valign="top" width="25%">submit</td><td align="left" valign="top" width="50%">Выйти</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>Профиль клиента · Клиент</strong></summary>

Роль: **Клиент** · адрес `/user-dashboard.php?tab=profile`.

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или дей<wbr>ствие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / вари<wbr>анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%"><code>csrf</code></td><td align="left" valign="top" width="25%">hidden</td><td align="left" valign="top" width="50%">csrf</td></tr>
<tr><td align="left" valign="top" width="25%"><code>button</code></td><td align="left" valign="top" width="25%">submit</td><td align="left" valign="top" width="50%">Выйти</td></tr>
</tbody></table>

**Форма 2: `POST ?tab=profile`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или дей<wbr>ствие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / вари<wbr>анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%"><code>action</code></td><td align="left" valign="top" width="25%">hidden</td><td align="left" valign="top" width="50%">action</td></tr>
<tr><td align="left" valign="top" width="25%"><code>email</code></td><td align="left" valign="top" width="25%">email</td><td align="left" valign="top" width="50%">Эле<wbr>ктро<wbr>нная почта</td></tr>
<tr><td align="left" valign="top" width="25%"><code>button</code></td><td align="left" valign="top" width="25%">submit</td><td align="left" valign="top" width="50%">Сохра<wbr>нить изме<wbr>нения</td></tr>
</tbody></table>

**Форма 3: `POST ?tab=profile`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или дей<wbr>ствие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / вари<wbr>анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%"><code>action</code></td><td align="left" valign="top" width="25%">hidden</td><td align="left" valign="top" width="50%">action</td></tr>
<tr><td align="left" valign="top" width="25%"><code>curre<wbr>nt_<wbr>passw<wbr>ord</code></td><td align="left" valign="top" width="25%">passw<wbr>ord</td><td align="left" valign="top" width="50%">Текущий пароль</td></tr>
<tr><td align="left" valign="top" width="25%"><code>new_<wbr>passw<wbr>ord</code></td><td align="left" valign="top" width="25%">passw<wbr>ord</td><td align="left" valign="top" width="50%">Новый пароль</td></tr>
<tr><td align="left" valign="top" width="25%"><code>confi<wbr>rm_<wbr>passw<wbr>ord</code></td><td align="left" valign="top" width="25%">passw<wbr>ord</td><td align="left" valign="top" width="50%">Подтве<wbr>рдите новый пароль</td></tr>
<tr><td align="left" valign="top" width="25%"><code>button</code></td><td align="left" valign="top" width="25%">submit</td><td align="left" valign="top" width="50%">Изме<wbr>нить пароль</td></tr>
</tbody></table>

**Форма 4: `POST ?tab=profile`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или дей<wbr>ствие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / вари<wbr>анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%"><code>action</code></td><td align="left" valign="top" width="25%">hidden</td><td align="left" valign="top" width="50%">action</td></tr>
<tr><td align="left" valign="top" width="25%"><code>confi<wbr>rm_<wbr>delete</code></td><td align="left" valign="top" width="25%">check<wbr>box</td><td align="left" valign="top" width="50%">Я понимаю после<wbr>дствия и хочу удалить профиль</td></tr>
<tr><td align="left" valign="top" width="25%"><code>delete_<wbr>passw<wbr>ord</code></td><td align="left" valign="top" width="25%">passw<wbr>ord</td><td align="left" valign="top" width="50%">Введите пароль для подтве<wbr>рждения:</td></tr>
<tr><td align="left" valign="top" width="25%"><code>button</code></td><td align="left" valign="top" width="25%">button</td><td align="left" valign="top" width="50%">Отмена</td></tr>
<tr><td align="left" valign="top" width="25%"><code>button</code></td><td align="left" valign="top" width="25%">submit</td><td align="left" valign="top" width="50%">Удалить профиль</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>История входов · Клиент</strong></summary>

Роль: **Клиент** · адрес `/user-dashboard.php?tab=logs`.

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или дей<wbr>ствие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / вари<wbr>анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%"><code>csrf</code></td><td align="left" valign="top" width="25%">hidden</td><td align="left" valign="top" width="50%">csrf</td></tr>
<tr><td align="left" valign="top" width="25%"><code>button</code></td><td align="left" valign="top" width="25%">submit</td><td align="left" valign="top" width="50%">Выйти</td></tr>
</tbody></table>

**Таблица 1:** `Дата и время`, `Действие`, `IP адрес`, `Браузер`, `ОС`, `Устройство`.


</details>

<details>
<summary><strong>Обращения клиента · Клиент</strong></summary>

Роль: **Клиент** · адрес `/support.php`.

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или дей<wbr>ствие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / вари<wbr>анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%"><code>csrf</code></td><td align="left" valign="top" width="25%">hidden</td><td align="left" valign="top" width="50%">csrf</td></tr>
<tr><td align="left" valign="top" width="25%"><code>button</code></td><td align="left" valign="top" width="25%">submit</td><td align="left" valign="top" width="50%">Выйти</td></tr>
</tbody></table>

**Форма 2: `POST /support.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или дей<wbr>ствие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / вари<wbr>анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%"><code>categ<wbr>ory</code></td><td align="left" valign="top" width="25%">select-<wbr>one</td><td align="left" valign="top" width="50%">categ<wbr>ory · Общие вопросы,<wbr> Техни<wbr>ческая про<wbr>блема,<wbr> Вопрос по оплате,<wbr> Ошибка на сайте</td></tr>
<tr><td align="left" valign="top" width="25%"><code>subject</code></td><td align="left" valign="top" width="25%">text</td><td align="left" valign="top" width="50%">Кратко опишите про<wbr>блему</td></tr>
<tr><td align="left" valign="top" width="25%"><code>message</code></td><td align="left" valign="top" width="25%">texta<wbr>rea</td><td align="left" valign="top" width="50%">Опишите вашу про<wbr>блему или вопрос подро<wbr>бно...</td></tr>
<tr><td align="left" valign="top" width="25%"><code>create_<wbr>ticket</code></td><td align="left" valign="top" width="25%">submit</td><td align="left" valign="top" width="50%">create_<wbr>ticket</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>Переписка по обращению · Клиент</strong></summary>

Роль: **Клиент** · адрес `/support.php?view=1`.

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или дей<wbr>ствие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / вари<wbr>анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%"><code>csrf</code></td><td align="left" valign="top" width="25%">hidden</td><td align="left" valign="top" width="50%">csrf</td></tr>
<tr><td align="left" valign="top" width="25%"><code>button</code></td><td align="left" valign="top" width="25%">submit</td><td align="left" valign="top" width="50%">Выйти</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>Отчёт клиента · Клиент</strong></summary>

Роль: **Клиент** · адрес `/report.php?id=43cb914504d5a8206d2fe4ab582adaff`.

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или дей<wbr>ствие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / вари<wbr>анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%"><code>csrf</code></td><td align="left" valign="top" width="25%">hidden</td><td align="left" valign="top" width="50%">csrf</td></tr>
<tr><td align="left" valign="top" width="25%"><code>button</code></td><td align="left" valign="top" width="25%">submit</td><td align="left" valign="top" width="50%">Выйти</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>Выход из кабинета · Клиент</strong></summary>

Роль: **Клиент** · адрес `/logout.php`.

**Форма 1: `POST /logout.php`** · 2 повторения в строках

<table width="100%"><thead><tr><th width="250" align="left">Поле или дей<wbr>ствие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / вари<wbr>анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%"><code>csrf</code></td><td align="left" valign="top" width="25%">hidden</td><td align="left" valign="top" width="50%">csrf</td></tr>
<tr><td align="left" valign="top" width="25%"><code>button</code></td><td align="left" valign="top" width="25%">submit</td><td align="left" valign="top" width="50%">Выйти</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>Состояние отчёта: pending · Клиент</strong></summary>

Роль: **Клиент** · адрес `/report.php?id=bd2989914f8c594745ea2ce26d45e718`.

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или дей<wbr>ствие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / вари<wbr>анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%"><code>csrf</code></td><td align="left" valign="top" width="25%">hidden</td><td align="left" valign="top" width="50%">csrf</td></tr>
<tr><td align="left" valign="top" width="25%"><code>button</code></td><td align="left" valign="top" width="25%">submit</td><td align="left" valign="top" width="50%">Выйти</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>Состояние отчёта: processing · Клиент</strong></summary>

Роль: **Клиент** · адрес `/report.php?id=87709cb1a6cecf46cd02f9a9478bd92a`.

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или дей<wbr>ствие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / вари<wbr>анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%"><code>csrf</code></td><td align="left" valign="top" width="25%">hidden</td><td align="left" valign="top" width="50%">csrf</td></tr>
<tr><td align="left" valign="top" width="25%"><code>button</code></td><td align="left" valign="top" width="25%">submit</td><td align="left" valign="top" width="50%">Выйти</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>Приостановленный отчёт · Клиент</strong></summary>

Роль: **Клиент** · адрес `/report.php?id=9bd272d537c49a2530a4f46f7207ccd2`.

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или дей<wbr>ствие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / вари<wbr>анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%"><code>csrf</code></td><td align="left" valign="top" width="25%">hidden</td><td align="left" valign="top" width="50%">csrf</td></tr>
<tr><td align="left" valign="top" width="25%"><code>button</code></td><td align="left" valign="top" width="25%">submit</td><td align="left" valign="top" width="50%">Выйти</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>Кабинет другого клиента · Клиент — другой профиль</strong></summary>

Роль: **Клиент — другой профиль** · адрес `/user-dashboard.php`.

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или дей<wbr>ствие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / вари<wbr>анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%"><code>csrf</code></td><td align="left" valign="top" width="25%">hidden</td><td align="left" valign="top" width="50%">csrf</td></tr>
<tr><td align="left" valign="top" width="25%"><code>button</code></td><td align="left" valign="top" width="25%">submit</td><td align="left" valign="top" width="50%">Выйти</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>Отчёт с ошибкой · Клиент — другой профиль</strong></summary>

Роль: **Клиент — другой профиль** · адрес `/report.php?id=d1dea7b7e880bb8c042872b1205bd19c`.

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или дей<wbr>ствие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / вари<wbr>анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%"><code>csrf</code></td><td align="left" valign="top" width="25%">hidden</td><td align="left" valign="top" width="50%">csrf</td></tr>
<tr><td align="left" valign="top" width="25%"><code>button</code></td><td align="left" valign="top" width="25%">submit</td><td align="left" valign="top" width="50%">Выйти</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>Панель администратора · Администратор</strong></summary>

Роль: **Администратор** · адрес `/admin-dashboard.php`.

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или дей<wbr>ствие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / вари<wbr>анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%"><code>csrf</code></td><td align="left" valign="top" width="25%">hidden</td><td align="left" valign="top" width="50%">csrf</td></tr>
<tr><td align="left" valign="top" width="25%"><code>button</code></td><td align="left" valign="top" width="25%">submit</td><td align="left" valign="top" width="50%">Выйти</td></tr>
</tbody></table>

**Форма 2: `POST /admin-dashboard.php`** · 6 повторений в строках

<table width="100%"><thead><tr><th width="250" align="left">Поле или дей<wbr>ствие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / вари<wbr>анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%"><code>note_<wbr>id</code></td><td align="left" valign="top" width="25%">hidden</td><td align="left" valign="top" width="50%">note_<wbr>id</td></tr>
<tr><td align="left" valign="top" width="25%"><code>toggle_<wbr>note</code></td><td align="left" valign="top" width="25%">submit</td><td align="left" valign="top" width="50%">Изме<wbr>нить статус заметки</td></tr>
</tbody></table>

**Форма 3: `POST /admin-dashboard.php`** · 6 повторений в строках

<table width="100%"><thead><tr><th width="250" align="left">Поле или дей<wbr>ствие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / вари<wbr>анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%"><code>note_<wbr>id</code></td><td align="left" valign="top" width="25%">hidden</td><td align="left" valign="top" width="50%">note_<wbr>id</td></tr>
<tr><td align="left" valign="top" width="25%"><code>delete_<wbr>note</code></td><td align="left" valign="top" width="25%">submit</td><td align="left" valign="top" width="50%">Удалить заметку</td></tr>
</tbody></table>

**Форма 4: `POST /admin-dashboard.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или дей<wbr>ствие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / вари<wbr>анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%"><code>note_<wbr>text</code></td><td align="left" valign="top" width="25%">text</td><td align="left" valign="top" width="50%">Новая заметка...</td></tr>
<tr><td align="left" valign="top" width="25%"><code>add_<wbr>note</code></td><td align="left" valign="top" width="25%">submit</td><td align="left" valign="top" width="50%">add_<wbr>note</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>Показатели за год · Администратор</strong></summary>

Роль: **Администратор** · адрес `/admin-dashboard.php?period=year`.

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или дей<wbr>ствие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / вари<wbr>анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%"><code>csrf</code></td><td align="left" valign="top" width="25%">hidden</td><td align="left" valign="top" width="50%">csrf</td></tr>
<tr><td align="left" valign="top" width="25%"><code>button</code></td><td align="left" valign="top" width="25%">submit</td><td align="left" valign="top" width="50%">Выйти</td></tr>
</tbody></table>

**Форма 2: `POST /admin-dashboard.php`** · 6 повторений в строках

<table width="100%"><thead><tr><th width="250" align="left">Поле или дей<wbr>ствие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / вари<wbr>анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%"><code>note_<wbr>id</code></td><td align="left" valign="top" width="25%">hidden</td><td align="left" valign="top" width="50%">note_<wbr>id</td></tr>
<tr><td align="left" valign="top" width="25%"><code>toggle_<wbr>note</code></td><td align="left" valign="top" width="25%">submit</td><td align="left" valign="top" width="50%">Изме<wbr>нить статус заметки</td></tr>
</tbody></table>

**Форма 3: `POST /admin-dashboard.php`** · 6 повторений в строках

<table width="100%"><thead><tr><th width="250" align="left">Поле или дей<wbr>ствие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / вари<wbr>анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%"><code>note_<wbr>id</code></td><td align="left" valign="top" width="25%">hidden</td><td align="left" valign="top" width="50%">note_<wbr>id</td></tr>
<tr><td align="left" valign="top" width="25%"><code>delete_<wbr>note</code></td><td align="left" valign="top" width="25%">submit</td><td align="left" valign="top" width="50%">Удалить заметку</td></tr>
</tbody></table>

**Форма 4: `POST /admin-dashboard.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или дей<wbr>ствие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / вари<wbr>анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%"><code>note_<wbr>text</code></td><td align="left" valign="top" width="25%">text</td><td align="left" valign="top" width="50%">Новая заметка...</td></tr>
<tr><td align="left" valign="top" width="25%"><code>add_<wbr>note</code></td><td align="left" valign="top" width="25%">submit</td><td align="left" valign="top" width="50%">add_<wbr>note</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>Все отчёты · Администратор</strong></summary>

Роль: **Администратор** · адрес `/admin-reports.php`.

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или дей<wbr>ствие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / вари<wbr>анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%"><code>csrf</code></td><td align="left" valign="top" width="25%">hidden</td><td align="left" valign="top" width="50%">csrf</td></tr>
<tr><td align="left" valign="top" width="25%"><code>button</code></td><td align="left" valign="top" width="25%">submit</td><td align="left" valign="top" width="50%">Выйти</td></tr>
</tbody></table>

**Форма 2: `GET /admin-reports.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или дей<wbr>ствие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / вари<wbr>анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%"><code>status</code></td><td align="left" valign="top" width="25%">select-<wbr>one</td><td align="left" valign="top" width="50%">status · Все статусы,<wbr> Ожи<wbr>дание,<wbr> Обра<wbr>ботка,<wbr> Заве<wbr>ршено,<wbr> Ошибка</td></tr>
<tr><td align="left" valign="top" width="25%"><code>frozen</code></td><td align="left" valign="top" width="25%">select-<wbr>one</td><td align="left" valign="top" width="50%">frozen · Все,<wbr> Акти<wbr>вные,<wbr> Замо<wbr>роже<wbr>нные</td></tr>
<tr><td align="left" valign="top" width="25%"><code>search</code></td><td align="left" valign="top" width="25%">text</td><td align="left" valign="top" width="50%">ИНН,<wbr> сайт или ID отчета</td></tr>
<tr><td align="left" valign="top" width="25%"><code>button</code></td><td align="left" valign="top" width="25%">submit</td><td align="left" valign="top" width="50%">Найти</td></tr>
</tbody></table>

**Форма 3: `POST /admin-reports.php`** · 25 повторений в строках

<table width="100%"><thead><tr><th width="250" align="left">Поле или дей<wbr>ствие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / вари<wbr>анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%"><code>report_<wbr>id</code></td><td align="left" valign="top" width="25%">hidden</td><td align="left" valign="top" width="50%">report_<wbr>id</td></tr>
<tr><td align="left" valign="top" width="25%"><code>action</code></td><td align="left" valign="top" width="25%">submit</td><td align="left" valign="top" width="50%">action</td></tr>
<tr><td align="left" valign="top" width="25%"><code>action</code></td><td align="left" valign="top" width="25%">submit</td><td align="left" valign="top" width="50%">action</td></tr>
</tbody></table>

**Таблица 1:** `ID`, `Входные данные`, `Тип`, `Статус`, `Дата создания`, `Время`, `Ссылка`, `Действия`.


</details>

<details>
<summary><strong>Карточка отчёта · Администратор</strong></summary>

Роль: **Администратор** · адрес `/admin-report-view.php?id=43cb914504d5a8206d2fe4ab582adaff`.

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или дей<wbr>ствие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / вари<wbr>анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%"><code>csrf</code></td><td align="left" valign="top" width="25%">hidden</td><td align="left" valign="top" width="50%">csrf</td></tr>
<tr><td align="left" valign="top" width="25%"><code>button</code></td><td align="left" valign="top" width="25%">submit</td><td align="left" valign="top" width="50%">Выйти</td></tr>
</tbody></table>

**Форма 2: `POST /admin-report-view.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или дей<wbr>ствие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / вари<wbr>анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%"><code>input_<wbr>value</code></td><td align="left" valign="top" width="25%">text</td><td align="left" valign="top" width="50%">input_<wbr>value</td></tr>
<tr><td align="left" valign="top" width="25%"><code>button</code></td><td align="left" valign="top" width="25%">button</td><td align="left" valign="top" width="50%">Раздел 1</td></tr>
<tr><td align="left" valign="top" width="25%"><code>button</code></td><td align="left" valign="top" width="25%">button</td><td align="left" valign="top" width="50%">Раздел 2</td></tr>
<tr><td align="left" valign="top" width="25%"><code>button</code></td><td align="left" valign="top" width="25%">button</td><td align="left" valign="top" width="50%">Раздел 3</td></tr>
<tr><td align="left" valign="top" width="25%"><code>button</code></td><td align="left" valign="top" width="25%">button</td><td align="left" valign="top" width="50%">Раздел 4</td></tr>
<tr><td align="left" valign="top" width="25%"><code>button</code></td><td align="left" valign="top" width="25%">button</td><td align="left" valign="top" width="50%">Раздел 5</td></tr>
<tr><td align="left" valign="top" width="25%"><code>result_<wbr>1</code></td><td align="left" valign="top" width="25%">texta<wbr>rea</td><td align="left" valign="top" width="50%">result_<wbr>1</td></tr>
<tr><td align="left" valign="top" width="25%"><code>result_<wbr>2</code></td><td align="left" valign="top" width="25%">texta<wbr>rea</td><td align="left" valign="top" width="50%">result_<wbr>2</td></tr>
<tr><td align="left" valign="top" width="25%"><code>result_<wbr>3</code></td><td align="left" valign="top" width="25%">texta<wbr>rea</td><td align="left" valign="top" width="50%">result_<wbr>3</td></tr>
<tr><td align="left" valign="top" width="25%"><code>result_<wbr>4</code></td><td align="left" valign="top" width="25%">texta<wbr>rea</td><td align="left" valign="top" width="50%">result_<wbr>4</td></tr>
<tr><td align="left" valign="top" width="25%"><code>result_<wbr>5</code></td><td align="left" valign="top" width="25%">texta<wbr>rea</td><td align="left" valign="top" width="50%">result_<wbr>5</td></tr>
<tr><td align="left" valign="top" width="25%"><code>save_<wbr>report</code></td><td align="left" valign="top" width="25%">submit</td><td align="left" valign="top" width="50%">save_<wbr>report</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>Клиенты · Администратор</strong></summary>

Роль: **Администратор** · адрес `/admin-users.php`.

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или дей<wbr>ствие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / вари<wbr>анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%"><code>csrf</code></td><td align="left" valign="top" width="25%">hidden</td><td align="left" valign="top" width="50%">csrf</td></tr>
<tr><td align="left" valign="top" width="25%"><code>button</code></td><td align="left" valign="top" width="25%">submit</td><td align="left" valign="top" width="50%">Выйти</td></tr>
</tbody></table>

**Форма 2: `POST /admin-users.php`** · 24 повторения в строках

<table width="100%"><thead><tr><th width="250" align="left">Поле или дей<wbr>ствие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / вари<wbr>анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%"><code>action</code></td><td align="left" valign="top" width="25%">hidden</td><td align="left" valign="top" width="50%">action</td></tr>
<tr><td align="left" valign="top" width="25%"><code>user_<wbr>id</code></td><td align="left" valign="top" width="25%">hidden</td><td align="left" valign="top" width="50%">user_<wbr>id</td></tr>
<tr><td align="left" valign="top" width="25%"><code>button</code></td><td align="left" valign="top" width="25%">submit</td><td align="left" valign="top" width="50%"></td></tr>
</tbody></table>

**Форма 3: `POST /admin-users.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или дей<wbr>ствие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / вари<wbr>анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%"><code>action</code></td><td align="left" valign="top" width="25%">hidden</td><td align="left" valign="top" width="50%">action</td></tr>
<tr><td align="left" valign="top" width="25%"><code>user_<wbr>id</code></td><td align="left" valign="top" width="25%">hidden</td><td align="left" valign="top" width="50%">user_<wbr>id</td></tr>
<tr><td align="left" valign="top" width="25%"><code>email</code></td><td align="left" valign="top" width="25%">email</td><td align="left" valign="top" width="50%">email</td></tr>
<tr><td align="left" valign="top" width="25%"><code>passw<wbr>ord</code></td><td align="left" valign="top" width="25%">passw<wbr>ord</td><td align="left" valign="top" width="50%">Оста<wbr>вьте пустым,<wbr> чтобы не менять</td></tr>
<tr><td align="left" valign="top" width="25%"><code>role</code></td><td align="left" valign="top" width="25%">select-<wbr>one</td><td align="left" valign="top" width="50%">role · Поль<wbr>зова<wbr>тель,<wbr> Адми<wbr>нистра<wbr>тор</td></tr>
<tr><td align="left" valign="top" width="25%"><code>status</code></td><td align="left" valign="top" width="25%">select-<wbr>one</td><td align="left" valign="top" width="50%">status · Активен,<wbr> Забло<wbr>кирован</td></tr>
<tr><td align="left" valign="top" width="25%"><code>button</code></td><td align="left" valign="top" width="25%">button</td><td align="left" valign="top" width="50%">Закрыть</td></tr>
<tr><td align="left" valign="top" width="25%"><code>button</code></td><td align="left" valign="top" width="25%">submit</td><td align="left" valign="top" width="50%">Сохра<wbr>нить изме<wbr>нения</td></tr>
</tbody></table>

**Таблица 1:** `ID`, `Email`, `Роль`, `Статус`, `Отчетов`, `Входов`, `Последний вход`, `Регистрация`, `Действия`.


</details>

<details>
<summary><strong>Журнал регистраций · Администратор</strong></summary>

Роль: **Администратор** · адрес `/admin-logs.php`.

<table width="100%"><thead><tr><th width="330" align="left">Вкладка</th><th width="670" align="left">Иде<wbr>нти<wbr>фикатор</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%">Все реги<wbr>страции</td><td align="left" valign="top" width="67%"><code>tab-<wbr>all</code></td></tr>
<tr><td align="left" valign="top" width="33%">Сегодня</td><td align="left" valign="top" width="67%"><code>tab-<wbr>today</code></td></tr>
<tr><td align="left" valign="top" width="33%">Неделя</td><td align="left" valign="top" width="67%"><code>tab-<wbr>week</code></td></tr>
<tr><td align="left" valign="top" width="33%">Месяц</td><td align="left" valign="top" width="67%"><code>tab-<wbr>month</code></td></tr>
</tbody></table>

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или дей<wbr>ствие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / вари<wbr>анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%"><code>csrf</code></td><td align="left" valign="top" width="25%">hidden</td><td align="left" valign="top" width="50%">csrf</td></tr>
<tr><td align="left" valign="top" width="25%"><code>button</code></td><td align="left" valign="top" width="25%">submit</td><td align="left" valign="top" width="50%">Выйти</td></tr>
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

<table width="100%"><thead><tr><th width="250" align="left">Поле или дей<wbr>ствие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / вари<wbr>анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%"><code>csrf</code></td><td align="left" valign="top" width="25%">hidden</td><td align="left" valign="top" width="50%">csrf</td></tr>
<tr><td align="left" valign="top" width="25%"><code>button</code></td><td align="left" valign="top" width="25%">submit</td><td align="left" valign="top" width="50%">Выйти</td></tr>
</tbody></table>

**Форма 2: `POST /admin-smtp-settings.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или дей<wbr>ствие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / вари<wbr>анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%"><code>smtp_<wbr>host</code></td><td align="left" valign="top" width="25%">text</td><td align="left" valign="top" width="50%">SMTP Сервер</td></tr>
<tr><td align="left" valign="top" width="25%"><code>smtp_<wbr>port</code></td><td align="left" valign="top" width="25%">number</td><td align="left" valign="top" width="50%">SMTP Порт</td></tr>
<tr><td align="left" valign="top" width="25%"><code>smtp_<wbr>secure</code></td><td align="left" valign="top" width="25%">select-<wbr>one</td><td align="left" valign="top" width="50%">Тип шифро<wbr>вания · TLS,<wbr> SSL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>smtp_<wbr>usern<wbr>ame</code></td><td align="left" valign="top" width="25%">email</td><td align="left" valign="top" width="50%">SMTP Логин <wbr>(<wbr>Email)</td></tr>
<tr><td align="left" valign="top" width="25%"><code>smtp_<wbr>passw<wbr>ord</code></td><td align="left" valign="top" width="25%">passw<wbr>ord</td><td align="left" valign="top" width="50%">SMTP Пароль</td></tr>
<tr><td align="left" valign="top" width="25%"><code>admin_<wbr>email</code></td><td align="left" valign="top" width="25%">email</td><td align="left" valign="top" width="50%">Email адми<wbr>нистра<wbr>тора</td></tr>
<tr><td align="left" valign="top" width="25%"><code>from_<wbr>name</code></td><td align="left" valign="top" width="25%">text</td><td align="left" valign="top" width="50%">Имя отпра<wbr>вителя</td></tr>
<tr><td align="left" valign="top" width="25%"><code>save_<wbr>smtp</code></td><td align="left" valign="top" width="25%">submit</td><td align="left" valign="top" width="50%">save_<wbr>smtp</td></tr>
</tbody></table>

**Форма 3: `POST /admin-smtp-settings.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или дей<wbr>ствие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / вари<wbr>анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%"><code>test_<wbr>email</code></td><td align="left" valign="top" width="25%">email</td><td align="left" valign="top" width="50%">Email полу<wbr>чателя</td></tr>
<tr><td align="left" valign="top" width="25%"><code>test_<wbr>smtp</code></td><td align="left" valign="top" width="25%">submit</td><td align="left" valign="top" width="50%">test_<wbr>smtp</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>Платежные настройки · Администратор</strong></summary>

Роль: **Администратор** · адрес `/admin-payment.php`.

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или дей<wbr>ствие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / вари<wbr>анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%"><code>csrf</code></td><td align="left" valign="top" width="25%">hidden</td><td align="left" valign="top" width="50%">csrf</td></tr>
<tr><td align="left" valign="top" width="25%"><code>button</code></td><td align="left" valign="top" width="25%">submit</td><td align="left" valign="top" width="50%">Выйти</td></tr>
</tbody></table>

**Форма 2: `POST /admin-payment.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или дей<wbr>ствие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / вари<wbr>анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%"><code>merch<wbr>ant_<wbr>login</code></td><td align="left" valign="top" width="25%">text</td><td align="left" valign="top" width="50%">merch<wbr>ant_<wbr>login</td></tr>
<tr><td align="left" valign="top" width="25%"><code>passw<wbr>ord1</code></td><td align="left" valign="top" width="25%">text</td><td align="left" valign="top" width="50%">passw<wbr>ord1</td></tr>
<tr><td align="left" valign="top" width="25%"><code>passw<wbr>ord2</code></td><td align="left" valign="top" width="25%">text</td><td align="left" valign="top" width="50%">passw<wbr>ord2</td></tr>
<tr><td align="left" valign="top" width="25%"><code>result_<wbr>url</code></td><td align="left" valign="top" width="25%">text</td><td align="left" valign="top" width="50%">/payme<wbr>nt-<wbr>result.<wbr>php</td></tr>
<tr><td align="left" valign="top" width="25%"><code>succe<wbr>ss_<wbr>url</code></td><td align="left" valign="top" width="25%">text</td><td align="left" valign="top" width="50%">/payme<wbr>nt-<wbr>succe<wbr>ss.<wbr>php</td></tr>
<tr><td align="left" valign="top" width="25%"><code>fail_<wbr>url</code></td><td align="left" valign="top" width="25%">text</td><td align="left" valign="top" width="50%">/payme<wbr>nt-<wbr>fail.<wbr>php</td></tr>
<tr><td align="left" valign="top" width="25%"><code>report_<wbr>price</code></td><td align="left" valign="top" width="25%">number</td><td align="left" valign="top" width="50%">report_<wbr>price</td></tr>
<tr><td align="left" valign="top" width="25%"><code>test_<wbr>mode</code></td><td align="left" valign="top" width="25%">check<wbr>box</td><td align="left" valign="top" width="50%">test_<wbr>mode</td></tr>
<tr><td align="left" valign="top" width="25%"><code>is_<wbr>active</code></td><td align="left" valign="top" width="25%">check<wbr>box</td><td align="left" valign="top" width="50%">is_<wbr>active</td></tr>
<tr><td align="left" valign="top" width="25%"><code>save_<wbr>setti<wbr>ngs</code></td><td align="left" valign="top" width="25%">submit</td><td align="left" valign="top" width="50%">save_<wbr>setti<wbr>ngs</td></tr>
</tbody></table>

**Таблица 1:** `ID заказа`, `Сумма`, `Email`, `Статус`, `Дата создания`, `Дата оплаты`.


</details>

<details>
<summary><strong>Шаблоны анализа · Администратор</strong></summary>

Роль: **Администратор** · адрес `/admin-prompts.php`.

<table width="100%"><thead><tr><th width="330" align="left">Вкладка</th><th width="670" align="left">Иде<wbr>нти<wbr>фикатор</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%">Все наборы промтов</td><td align="left" valign="top" width="67%"><code>tab-<wbr>list</code></td></tr>
<tr><td align="left" valign="top" width="33%">Создать набор</td><td align="left" valign="top" width="67%"><code>tab-<wbr>create</code></td></tr>
</tbody></table>

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или дей<wbr>ствие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / вари<wbr>анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%"><code>csrf</code></td><td align="left" valign="top" width="25%">hidden</td><td align="left" valign="top" width="50%">csrf</td></tr>
<tr><td align="left" valign="top" width="25%"><code>button</code></td><td align="left" valign="top" width="25%">submit</td><td align="left" valign="top" width="50%">Выйти</td></tr>
</tbody></table>

**Форма 2: `POST /admin-prompts.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или дей<wbr>ствие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / вари<wbr>анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%"><code>name</code></td><td align="left" valign="top" width="25%">text</td><td align="left" valign="top" width="50%">Напри<wbr>мер: Анализ компа<wbr>нии по ИНН</td></tr>
<tr><td align="left" valign="top" width="25%"><code>prompt_<wbr>1</code></td><td align="left" valign="top" width="25%">texta<wbr>rea</td><td align="left" valign="top" width="50%">Введите первый промт для анализа...</td></tr>
<tr><td align="left" valign="top" width="25%"><code>prompt_<wbr>2</code></td><td align="left" valign="top" width="25%">texta<wbr>rea</td><td align="left" valign="top" width="50%">Введите второй промт <wbr>(<wbr>нео<wbr>бяза<wbr>тельно)...</td></tr>
<tr><td align="left" valign="top" width="25%"><code>prompt_<wbr>3</code></td><td align="left" valign="top" width="25%">texta<wbr>rea</td><td align="left" valign="top" width="50%">Введите третий промт <wbr>(<wbr>нео<wbr>бяза<wbr>тельно)...</td></tr>
<tr><td align="left" valign="top" width="25%"><code>prompt_<wbr>4</code></td><td align="left" valign="top" width="25%">texta<wbr>rea</td><td align="left" valign="top" width="50%">Введите четве<wbr>ртый промт <wbr>(<wbr>нео<wbr>бяза<wbr>тельно)...</td></tr>
<tr><td align="left" valign="top" width="25%"><code>prompt_<wbr>5</code></td><td align="left" valign="top" width="25%">texta<wbr>rea</td><td align="left" valign="top" width="50%">Введите пятый промт <wbr>(<wbr>нео<wbr>бяза<wbr>тельно)...</td></tr>
<tr><td align="left" valign="top" width="25%"><code>is_<wbr>active</code></td><td align="left" valign="top" width="25%">check<wbr>box</td><td align="left" valign="top" width="50%">Акти<wbr>вный набор</td></tr>
<tr><td align="left" valign="top" width="25%"><code>save_<wbr>prompts</code></td><td align="left" valign="top" width="25%">submit</td><td align="left" valign="top" width="50%">save_<wbr>prompts</td></tr>
</tbody></table>

**Таблица 1:** `ID`, `Название`, `Количество промтов`, `Статус`, `Дата создания`, `Действия`.


</details>

<details>
<summary><strong>Форма шаблона · Администратор</strong></summary>

Роль: **Администратор** · адрес `/admin-prompts.php?edit=1`.

<table width="100%"><thead><tr><th width="330" align="left">Вкладка</th><th width="670" align="left">Иде<wbr>нти<wbr>фикатор</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%">Все наборы промтов</td><td align="left" valign="top" width="67%"><code>tab-<wbr>list</code></td></tr>
<tr><td align="left" valign="top" width="33%">Реда<wbr>кти<wbr>ровать</td><td align="left" valign="top" width="67%"><code>tab-<wbr>create</code></td></tr>
</tbody></table>

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или дей<wbr>ствие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / вари<wbr>анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%"><code>csrf</code></td><td align="left" valign="top" width="25%">hidden</td><td align="left" valign="top" width="50%">csrf</td></tr>
<tr><td align="left" valign="top" width="25%"><code>button</code></td><td align="left" valign="top" width="25%">submit</td><td align="left" valign="top" width="50%">Выйти</td></tr>
</tbody></table>

**Форма 2: `POST /admin-prompts.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или дей<wbr>ствие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / вари<wbr>анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%"><code>prompt_<wbr>id</code></td><td align="left" valign="top" width="25%">hidden</td><td align="left" valign="top" width="50%">prompt_<wbr>id</td></tr>
<tr><td align="left" valign="top" width="25%"><code>name</code></td><td align="left" valign="top" width="25%">text</td><td align="left" valign="top" width="50%">Напри<wbr>мер: Анализ компа<wbr>нии по ИНН</td></tr>
<tr><td align="left" valign="top" width="25%"><code>prompt_<wbr>1</code></td><td align="left" valign="top" width="25%">texta<wbr>rea</td><td align="left" valign="top" width="50%">Введите первый промт для анализа...</td></tr>
<tr><td align="left" valign="top" width="25%"><code>prompt_<wbr>2</code></td><td align="left" valign="top" width="25%">texta<wbr>rea</td><td align="left" valign="top" width="50%">Введите второй промт <wbr>(<wbr>нео<wbr>бяза<wbr>тельно)...</td></tr>
<tr><td align="left" valign="top" width="25%"><code>prompt_<wbr>3</code></td><td align="left" valign="top" width="25%">texta<wbr>rea</td><td align="left" valign="top" width="50%">Введите третий промт <wbr>(<wbr>нео<wbr>бяза<wbr>тельно)...</td></tr>
<tr><td align="left" valign="top" width="25%"><code>prompt_<wbr>4</code></td><td align="left" valign="top" width="25%">texta<wbr>rea</td><td align="left" valign="top" width="50%">Введите четве<wbr>ртый промт <wbr>(<wbr>нео<wbr>бяза<wbr>тельно)...</td></tr>
<tr><td align="left" valign="top" width="25%"><code>prompt_<wbr>5</code></td><td align="left" valign="top" width="25%">texta<wbr>rea</td><td align="left" valign="top" width="50%">Введите пятый промт <wbr>(<wbr>нео<wbr>бяза<wbr>тельно)...</td></tr>
<tr><td align="left" valign="top" width="25%"><code>is_<wbr>active</code></td><td align="left" valign="top" width="25%">check<wbr>box</td><td align="left" valign="top" width="50%">Акти<wbr>вный набор</td></tr>
<tr><td align="left" valign="top" width="25%"><code>save_<wbr>prompts</code></td><td align="left" valign="top" width="25%">submit</td><td align="left" valign="top" width="50%">save_<wbr>prompts</td></tr>
</tbody></table>

**Таблица 1:** `ID`, `Название`, `Количество промтов`, `Статус`, `Дата создания`, `Действия`.


</details>

<details>
<summary><strong>Страницы · Администратор</strong></summary>

Роль: **Администратор** · адрес `/admin-pages.php`.

<table width="100%"><thead><tr><th width="330" align="left">Вкладка</th><th width="670" align="left">Иде<wbr>нти<wbr>фикатор</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%">Все стра<wbr>ницы</td><td align="left" valign="top" width="67%"><code>tab-<wbr>list</code></td></tr>
<tr><td align="left" valign="top" width="33%">Создать стра<wbr>ницу</td><td align="left" valign="top" width="67%"><code>tab-<wbr>create</code></td></tr>
</tbody></table>

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или дей<wbr>ствие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / вари<wbr>анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%"><code>csrf</code></td><td align="left" valign="top" width="25%">hidden</td><td align="left" valign="top" width="50%">csrf</td></tr>
<tr><td align="left" valign="top" width="25%"><code>button</code></td><td align="left" valign="top" width="25%">submit</td><td align="left" valign="top" width="50%">Выйти</td></tr>
</tbody></table>

**Форма 2: `POST /admin-pages.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или дей<wbr>ствие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / вари<wbr>анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%"><code>title</code></td><td align="left" valign="top" width="25%">text</td><td align="left" valign="top" width="50%">Введите заго<wbr>ловок</td></tr>
<tr><td align="left" valign="top" width="25%"><code>slug</code></td><td align="left" valign="top" width="25%">text</td><td align="left" valign="top" width="50%">url-<wbr>stran<wbr>itsy</td></tr>
<tr><td align="left" valign="top" width="25%"><code>content</code></td><td align="left" valign="top" width="25%">texta<wbr>rea</td><td align="left" valign="top" width="50%">content</td></tr>
<tr><td align="left" valign="top" width="25%"><code>status</code></td><td align="left" valign="top" width="25%">select-<wbr>one</td><td align="left" valign="top" width="50%">status · Черно<wbr>вик,<wbr> Опу<wbr>бли<wbr>ковано</td></tr>
<tr><td align="left" valign="top" width="25%"><code>meta_<wbr>title</code></td><td align="left" valign="top" width="25%">text</td><td align="left" valign="top" width="50%">SEO заго<wbr>ловок</td></tr>
<tr><td align="left" valign="top" width="25%"><code>meta_<wbr>descr<wbr>iptio<wbr>n</code></td><td align="left" valign="top" width="25%">texta<wbr>rea</td><td align="left" valign="top" width="50%">SEO опи<wbr>сание</td></tr>
<tr><td align="left" valign="top" width="25%"><code>meta_<wbr>keywo<wbr>rds</code></td><td align="left" valign="top" width="25%">text</td><td align="left" valign="top" width="50%">ключ 1,<wbr> ключ 2</td></tr>
<tr><td align="left" valign="top" width="25%"><code>save_<wbr>page</code></td><td align="left" valign="top" width="25%">submit</td><td align="left" valign="top" width="50%">save_<wbr>page</td></tr>
</tbody></table>

**Таблица 1:** `ID`, `Заголовок`, `Адрес страницы`, `Статус`, `Дата создания`, `Действия`.


</details>

<details>
<summary><strong>Редактор страницы · Администратор</strong></summary>

Роль: **Администратор** · адрес `/admin-pages.php?edit=4`.

<table width="100%"><thead><tr><th width="330" align="left">Вкладка</th><th width="670" align="left">Иде<wbr>нти<wbr>фикатор</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%">Все стра<wbr>ницы</td><td align="left" valign="top" width="67%"><code>tab-<wbr>list</code></td></tr>
<tr><td align="left" valign="top" width="33%">Реда<wbr>кти<wbr>ровать</td><td align="left" valign="top" width="67%"><code>tab-<wbr>create</code></td></tr>
</tbody></table>

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или дей<wbr>ствие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / вари<wbr>анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%"><code>csrf</code></td><td align="left" valign="top" width="25%">hidden</td><td align="left" valign="top" width="50%">csrf</td></tr>
<tr><td align="left" valign="top" width="25%"><code>button</code></td><td align="left" valign="top" width="25%">submit</td><td align="left" valign="top" width="50%">Выйти</td></tr>
</tbody></table>

**Форма 2: `POST /admin-pages.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или дей<wbr>ствие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / вари<wbr>анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%"><code>page_<wbr>id</code></td><td align="left" valign="top" width="25%">hidden</td><td align="left" valign="top" width="50%">page_<wbr>id</td></tr>
<tr><td align="left" valign="top" width="25%"><code>title</code></td><td align="left" valign="top" width="25%">text</td><td align="left" valign="top" width="50%">Введите заго<wbr>ловок</td></tr>
<tr><td align="left" valign="top" width="25%"><code>slug</code></td><td align="left" valign="top" width="25%">text</td><td align="left" valign="top" width="50%">url-<wbr>stran<wbr>itsy</td></tr>
<tr><td align="left" valign="top" width="25%"><code>content</code></td><td align="left" valign="top" width="25%">texta<wbr>rea</td><td align="left" valign="top" width="50%">content</td></tr>
<tr><td align="left" valign="top" width="25%"><code>status</code></td><td align="left" valign="top" width="25%">select-<wbr>one</td><td align="left" valign="top" width="50%">status · Черно<wbr>вик,<wbr> Опу<wbr>бли<wbr>ковано</td></tr>
<tr><td align="left" valign="top" width="25%"><code>meta_<wbr>title</code></td><td align="left" valign="top" width="25%">text</td><td align="left" valign="top" width="50%">SEO заго<wbr>ловок</td></tr>
<tr><td align="left" valign="top" width="25%"><code>meta_<wbr>descr<wbr>iptio<wbr>n</code></td><td align="left" valign="top" width="25%">texta<wbr>rea</td><td align="left" valign="top" width="50%">SEO опи<wbr>сание</td></tr>
<tr><td align="left" valign="top" width="25%"><code>meta_<wbr>keywo<wbr>rds</code></td><td align="left" valign="top" width="25%">text</td><td align="left" valign="top" width="50%">ключ 1,<wbr> ключ 2</td></tr>
<tr><td align="left" valign="top" width="25%"><code>save_<wbr>page</code></td><td align="left" valign="top" width="25%">submit</td><td align="left" valign="top" width="50%">save_<wbr>page</td></tr>
</tbody></table>

**Таблица 1:** `ID`, `Заголовок`, `Адрес страницы`, `Статус`, `Дата создания`, `Действия`.


</details>

<details>
<summary><strong>Черновик страницы · Администратор</strong></summary>

Роль: **Администратор** · адрес `/admin-pages.php?edit=7`.

<table width="100%"><thead><tr><th width="330" align="left">Вкладка</th><th width="670" align="left">Иде<wbr>нти<wbr>фикатор</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%">Все стра<wbr>ницы</td><td align="left" valign="top" width="67%"><code>tab-<wbr>list</code></td></tr>
<tr><td align="left" valign="top" width="33%">Реда<wbr>кти<wbr>ровать</td><td align="left" valign="top" width="67%"><code>tab-<wbr>create</code></td></tr>
</tbody></table>

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или дей<wbr>ствие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / вари<wbr>анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%"><code>csrf</code></td><td align="left" valign="top" width="25%">hidden</td><td align="left" valign="top" width="50%">csrf</td></tr>
<tr><td align="left" valign="top" width="25%"><code>button</code></td><td align="left" valign="top" width="25%">submit</td><td align="left" valign="top" width="50%">Выйти</td></tr>
</tbody></table>

**Форма 2: `POST /admin-pages.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или дей<wbr>ствие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / вари<wbr>анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%"><code>page_<wbr>id</code></td><td align="left" valign="top" width="25%">hidden</td><td align="left" valign="top" width="50%">page_<wbr>id</td></tr>
<tr><td align="left" valign="top" width="25%"><code>title</code></td><td align="left" valign="top" width="25%">text</td><td align="left" valign="top" width="50%">Введите заго<wbr>ловок</td></tr>
<tr><td align="left" valign="top" width="25%"><code>slug</code></td><td align="left" valign="top" width="25%">text</td><td align="left" valign="top" width="50%">url-<wbr>stran<wbr>itsy</td></tr>
<tr><td align="left" valign="top" width="25%"><code>content</code></td><td align="left" valign="top" width="25%">texta<wbr>rea</td><td align="left" valign="top" width="50%">content</td></tr>
<tr><td align="left" valign="top" width="25%"><code>status</code></td><td align="left" valign="top" width="25%">select-<wbr>one</td><td align="left" valign="top" width="50%">status · Черно<wbr>вик,<wbr> Опу<wbr>бли<wbr>ковано</td></tr>
<tr><td align="left" valign="top" width="25%"><code>meta_<wbr>title</code></td><td align="left" valign="top" width="25%">text</td><td align="left" valign="top" width="50%">SEO заго<wbr>ловок</td></tr>
<tr><td align="left" valign="top" width="25%"><code>meta_<wbr>descr<wbr>iptio<wbr>n</code></td><td align="left" valign="top" width="25%">texta<wbr>rea</td><td align="left" valign="top" width="50%">SEO опи<wbr>сание</td></tr>
<tr><td align="left" valign="top" width="25%"><code>meta_<wbr>keywo<wbr>rds</code></td><td align="left" valign="top" width="25%">text</td><td align="left" valign="top" width="50%">ключ 1,<wbr> ключ 2</td></tr>
<tr><td align="left" valign="top" width="25%"><code>save_<wbr>page</code></td><td align="left" valign="top" width="25%">submit</td><td align="left" valign="top" width="50%">save_<wbr>page</td></tr>
</tbody></table>

**Таблица 1:** `ID`, `Заголовок`, `Адрес страницы`, `Статус`, `Дата создания`, `Действия`.


</details>

<details>
<summary><strong>Рекламные блоки · Администратор</strong></summary>

Роль: **Администратор** · адрес `/admin-ads.php`.

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или дей<wbr>ствие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / вари<wbr>анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%"><code>csrf</code></td><td align="left" valign="top" width="25%">hidden</td><td align="left" valign="top" width="50%">csrf</td></tr>
<tr><td align="left" valign="top" width="25%"><code>button</code></td><td align="left" valign="top" width="25%">submit</td><td align="left" valign="top" width="50%">Выйти</td></tr>
</tbody></table>

**Форма 2: `POST /admin-ads.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или дей<wbr>ствие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / вари<wbr>анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%"><code>is_<wbr>active_<wbr>1</code></td><td align="left" valign="top" width="25%">check<wbr>box</td><td align="left" valign="top" width="50%"></td></tr>
<tr><td align="left" valign="top" width="25%"><code>ad_<wbr>code_<wbr>1</code></td><td align="left" valign="top" width="25%">texta<wbr>rea</td><td align="left" valign="top" width="50%">Вста<wbr>вьте сюда код рекла<wbr>много блока <wbr>(<wbr>HTML,<wbr> Java<wbr>Script,<wbr> iframe и т.д.)

Напри<wbr>мер:
&lt;img src=<wbr>&#x27;https:<wbr>/<wbr>/<wbr>gifte<wbr>rzz.<wbr>com/<wbr>wp-<wbr>conte<wbr>nt/<wbr>uploa<wbr>ds/<wbr>2021/<wbr>01/<wbr>Cloth<wbr>ing-<wbr>Woman-<wbr>Cate-<wbr>Banner.<wbr>jpg&#x27; style=<wbr>&#x27;width: 100%; max-<wbr>width: 1270px; height: auto;&#x27;&gt;</td></tr>
<tr><td align="left" valign="top" width="25%"><code>is_<wbr>active_<wbr>2</code></td><td align="left" valign="top" width="25%">check<wbr>box</td><td align="left" valign="top" width="50%"></td></tr>
<tr><td align="left" valign="top" width="25%"><code>ad_<wbr>code_<wbr>2</code></td><td align="left" valign="top" width="25%">texta<wbr>rea</td><td align="left" valign="top" width="50%">Вста<wbr>вьте сюда код рекла<wbr>много блока <wbr>(<wbr>HTML,<wbr> Java<wbr>Script,<wbr> iframe и т.д.)

Напри<wbr>мер:
&lt;img src=<wbr>&#x27;https:<wbr>/<wbr>/<wbr>gifte<wbr>rzz.<wbr>com/<wbr>wp-<wbr>conte<wbr>nt/<wbr>uploa<wbr>ds/<wbr>2021/<wbr>01/<wbr>Cloth<wbr>ing-<wbr>Woman-<wbr>Cate-<wbr>Banner.<wbr>jpg&#x27; style=<wbr>&#x27;width: 100%; max-<wbr>width: 1270px; height: auto;&#x27;&gt;</td></tr>
<tr><td align="left" valign="top" width="25%"><code>is_<wbr>active_<wbr>3</code></td><td align="left" valign="top" width="25%">check<wbr>box</td><td align="left" valign="top" width="50%"></td></tr>
<tr><td align="left" valign="top" width="25%"><code>ad_<wbr>code_<wbr>3</code></td><td align="left" valign="top" width="25%">texta<wbr>rea</td><td align="left" valign="top" width="50%">Вста<wbr>вьте сюда код рекла<wbr>много блока <wbr>(<wbr>HTML,<wbr> Java<wbr>Script,<wbr> iframe и т.д.)

Напри<wbr>мер:
&lt;img src=<wbr>&#x27;https:<wbr>/<wbr>/<wbr>gifte<wbr>rzz.<wbr>com/<wbr>wp-<wbr>conte<wbr>nt/<wbr>uploa<wbr>ds/<wbr>2021/<wbr>01/<wbr>Cloth<wbr>ing-<wbr>Woman-<wbr>Cate-<wbr>Banner.<wbr>jpg&#x27; style=<wbr>&#x27;width: 100%; max-<wbr>width: 1270px; height: auto;&#x27;&gt;</td></tr>
<tr><td align="left" valign="top" width="25%"><code>is_<wbr>active_<wbr>4</code></td><td align="left" valign="top" width="25%">check<wbr>box</td><td align="left" valign="top" width="50%"></td></tr>
<tr><td align="left" valign="top" width="25%"><code>ad_<wbr>code_<wbr>4</code></td><td align="left" valign="top" width="25%">texta<wbr>rea</td><td align="left" valign="top" width="50%">Вста<wbr>вьте сюда код рекла<wbr>много блока <wbr>(<wbr>HTML,<wbr> Java<wbr>Script,<wbr> iframe и т.д.)

Напри<wbr>мер:
&lt;img src=<wbr>&#x27;https:<wbr>/<wbr>/<wbr>gifte<wbr>rzz.<wbr>com/<wbr>wp-<wbr>conte<wbr>nt/<wbr>uploa<wbr>ds/<wbr>2021/<wbr>01/<wbr>Cloth<wbr>ing-<wbr>Woman-<wbr>Cate-<wbr>Banner.<wbr>jpg&#x27; style=<wbr>&#x27;width: 100%; max-<wbr>width: 1270px; height: auto;&#x27;&gt;</td></tr>
<tr><td align="left" valign="top" width="25%"><code>is_<wbr>active_<wbr>5</code></td><td align="left" valign="top" width="25%">check<wbr>box</td><td align="left" valign="top" width="50%"></td></tr>
<tr><td align="left" valign="top" width="25%"><code>ad_<wbr>code_<wbr>5</code></td><td align="left" valign="top" width="25%">texta<wbr>rea</td><td align="left" valign="top" width="50%">Вста<wbr>вьте сюда код рекла<wbr>много блока <wbr>(<wbr>HTML,<wbr> Java<wbr>Script,<wbr> iframe и т.д.)

Напри<wbr>мер:
&lt;img src=<wbr>&#x27;https:<wbr>/<wbr>/<wbr>gifte<wbr>rzz.<wbr>com/<wbr>wp-<wbr>conte<wbr>nt/<wbr>uploa<wbr>ds/<wbr>2021/<wbr>01/<wbr>Cloth<wbr>ing-<wbr>Woman-<wbr>Cate-<wbr>Banner.<wbr>jpg&#x27; style=<wbr>&#x27;width: 100%; max-<wbr>width: 1270px; height: auto;&#x27;&gt;</td></tr>
<tr><td align="left" valign="top" width="25%"><code>save_<wbr>ads</code></td><td align="left" valign="top" width="25%">submit</td><td align="left" valign="top" width="50%">save_<wbr>ads</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>Контроль файлов · Администратор</strong></summary>

Роль: **Администратор** · адрес `/admin-antivirus.php`.

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или дей<wbr>ствие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / вари<wbr>анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%"><code>csrf</code></td><td align="left" valign="top" width="25%">hidden</td><td align="left" valign="top" width="50%">csrf</td></tr>
<tr><td align="left" valign="top" width="25%"><code>button</code></td><td align="left" valign="top" width="25%">submit</td><td align="left" valign="top" width="50%">Выйти</td></tr>
</tbody></table>

**Форма 2: `POST /admin-antivirus.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или дей<wbr>ствие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / вари<wbr>анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%"><code>create_<wbr>snaps<wbr>hot</code></td><td align="left" valign="top" width="25%">submit</td><td align="left" valign="top" width="50%">create_<wbr>snaps<wbr>hot</td></tr>
</tbody></table>

**Форма 3: `POST /admin-antivirus.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или дей<wbr>ствие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / вари<wbr>анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%"><code>check_<wbr>changes</code></td><td align="left" valign="top" width="25%">submit</td><td align="left" valign="top" width="50%">check_<wbr>changes</td></tr>
</tbody></table>

**Форма 4: `POST /admin-antivirus.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или дей<wbr>ствие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / вари<wbr>анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%"><code>clear_<wbr>snaps<wbr>hots</code></td><td align="left" valign="top" width="25%">submit</td><td align="left" valign="top" width="50%">clear_<wbr>snaps<wbr>hots</td></tr>
</tbody></table>

**Таблица 1:** `Дата создания`, `Файлов`, `Общий размер`.


</details>

<details>
<summary><strong>История запросов · Администратор</strong></summary>

Роль: **Администратор** · адрес `/admin-security.php`.

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или дей<wbr>ствие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / вари<wbr>анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%"><code>csrf</code></td><td align="left" valign="top" width="25%">hidden</td><td align="left" valign="top" width="50%">csrf</td></tr>
<tr><td align="left" valign="top" width="25%"><code>button</code></td><td align="left" valign="top" width="25%">submit</td><td align="left" valign="top" width="50%">Выйти</td></tr>
</tbody></table>

**Форма 2: `GET /admin-security.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или дей<wbr>ствие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / вари<wbr>анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%"><code>date_<wbr>from</code></td><td align="left" valign="top" width="25%">date</td><td align="left" valign="top" width="50%">date_<wbr>from</td></tr>
<tr><td align="left" valign="top" width="25%"><code>date_<wbr>to</code></td><td align="left" valign="top" width="25%">date</td><td align="left" valign="top" width="50%">date_<wbr>to</td></tr>
<tr><td align="left" valign="top" width="25%"><code>ip</code></td><td align="left" valign="top" width="25%">text</td><td align="left" valign="top" width="50%">192.<wbr>168.<wbr>1.<wbr>1</td></tr>
<tr><td align="left" valign="top" width="25%"><code>user</code></td><td align="left" valign="top" width="25%">text</td><td align="left" valign="top" width="50%">Email или ID</td></tr>
<tr><td align="left" valign="top" width="25%"><code>type</code></td><td align="left" valign="top" width="25%">select-<wbr>one</td><td align="left" valign="top" width="50%">type · Все типы,<wbr> Поиск,<wbr> Созда<wbr>ние отчета,<wbr> Про<wbr>смотр отчета,<wbr> Ини<wbr>циация оплаты,<wbr> Успе<wbr>шная оплата,<wbr> Авто<wbr>ризация,<wbr> Реги<wbr>страция</td></tr>
<tr><td align="left" valign="top" width="25%"><code>button</code></td><td align="left" valign="top" width="25%">submit</td><td align="left" valign="top" width="50%">Фильтр</td></tr>
</tbody></table>

**Форма 3: `POST /admin-security.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или дей<wbr>ствие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / вари<wbr>анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%"><code>button</code></td><td align="left" valign="top" width="25%">button</td><td align="left" valign="top" width="50%"></td></tr>
<tr><td align="left" valign="top" width="25%"><code>clear_<wbr>period</code></td><td align="left" valign="top" width="25%">radio</td><td align="left" valign="top" width="50%">Очи<wbr>стить всю историю</td></tr>
<tr><td align="left" valign="top" width="25%"><code>clear_<wbr>period</code></td><td align="left" valign="top" width="25%">radio</td><td align="left" valign="top" width="50%">Удалить записи старше</td></tr>
<tr><td align="left" valign="top" width="25%"><code>days</code></td><td align="left" valign="top" width="25%">number</td><td align="left" valign="top" width="50%">days</td></tr>
<tr><td align="left" valign="top" width="25%"><code>clear_<wbr>period</code></td><td align="left" valign="top" width="25%">radio</td><td align="left" valign="top" width="50%">Удалить за период</td></tr>
<tr><td align="left" valign="top" width="25%"><code>clear_<wbr>date_<wbr>from</code></td><td align="left" valign="top" width="25%">date</td><td align="left" valign="top" width="50%">С</td></tr>
<tr><td align="left" valign="top" width="25%"><code>clear_<wbr>date_<wbr>to</code></td><td align="left" valign="top" width="25%">date</td><td align="left" valign="top" width="50%">По</td></tr>
<tr><td align="left" valign="top" width="25%"><code>button</code></td><td align="left" valign="top" width="25%">button</td><td align="left" valign="top" width="50%">Отмена</td></tr>
<tr><td align="left" valign="top" width="25%"><code>clear_<wbr>history</code></td><td align="left" valign="top" width="25%">submit</td><td align="left" valign="top" width="50%">clear_<wbr>history</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>Метаданные и служебные файлы · Администратор</strong></summary>

Роль: **Администратор** · адрес `/admin-seo-settings.php`.

<table width="100%"><thead><tr><th width="330" align="left">Вкладка</th><th width="670" align="left">Иде<wbr>нти<wbr>фикатор</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%">Мета-теги</td><td align="left" valign="top" width="67%"><code>tab-<wbr>meta</code></td></tr>
<tr><td align="left" valign="top" width="33%">robots.<wbr>txt</td><td align="left" valign="top" width="67%"><code>tab-<wbr>robots</code></td></tr>
<tr><td align="left" valign="top" width="33%">.htacc<wbr>ess</td><td align="left" valign="top" width="67%"><code>tab-<wbr>htacc<wbr>ess</code></td></tr>
</tbody></table>

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или дей<wbr>ствие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / вари<wbr>анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%"><code>csrf</code></td><td align="left" valign="top" width="25%">hidden</td><td align="left" valign="top" width="50%">csrf</td></tr>
<tr><td align="left" valign="top" width="25%"><code>button</code></td><td align="left" valign="top" width="25%">submit</td><td align="left" valign="top" width="50%">Выйти</td></tr>
</tbody></table>

**Форма 2: `POST /admin-seo-settings.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или дей<wbr>ствие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / вари<wbr>анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%"><code>meta_<wbr>title</code></td><td align="left" valign="top" width="25%">text</td><td align="left" valign="top" width="50%">Заго<wbr>ловок стра<wbr>ницы для пои<wbr>сковых систем</td></tr>
<tr><td align="left" valign="top" width="25%"><code>meta_<wbr>descr<wbr>iptio<wbr>n</code></td><td align="left" valign="top" width="25%">texta<wbr>rea</td><td align="left" valign="top" width="50%">Опи<wbr>сание стра<wbr>ницы для пои<wbr>сковых систем</td></tr>
<tr><td align="left" valign="top" width="25%"><code>meta_<wbr>keywo<wbr>rds</code></td><td align="left" valign="top" width="25%">text</td><td align="left" valign="top" width="50%">Клю<wbr>чевые слова через запятую</td></tr>
<tr><td align="left" valign="top" width="25%"><code>save_<wbr>meta</code></td><td align="left" valign="top" width="25%">submit</td><td align="left" valign="top" width="50%">save_<wbr>meta</td></tr>
</tbody></table>

**Форма 3: `POST /admin-seo-settings.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или дей<wbr>ствие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / вари<wbr>анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%"><code>robots_<wbr>content</code></td><td align="left" valign="top" width="25%">texta<wbr>rea</td><td align="left" valign="top" width="50%">robots_<wbr>content</td></tr>
<tr><td align="left" valign="top" width="25%"><code>save_<wbr>robots</code></td><td align="left" valign="top" width="25%">submit</td><td align="left" valign="top" width="50%">save_<wbr>robots</td></tr>
</tbody></table>

**Форма 4: `POST /admin-seo-settings.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или дей<wbr>ствие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / вари<wbr>анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%"><code>htacc<wbr>ess_<wbr>content</code></td><td align="left" valign="top" width="25%">texta<wbr>rea</td><td align="left" valign="top" width="50%">htacc<wbr>ess_<wbr>content</td></tr>
<tr><td align="left" valign="top" width="25%"><code>save_<wbr>htacc<wbr>ess</code></td><td align="left" valign="top" width="25%">submit</td><td align="left" valign="top" width="50%">save_<wbr>htacc<wbr>ess</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>Все обращения · Администратор</strong></summary>

Роль: **Администратор** · адрес `/admin-tickets.php`.

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или дей<wbr>ствие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / вари<wbr>анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%"><code>csrf</code></td><td align="left" valign="top" width="25%">hidden</td><td align="left" valign="top" width="50%">csrf</td></tr>
<tr><td align="left" valign="top" width="25%"><code>button</code></td><td align="left" valign="top" width="25%">submit</td><td align="left" valign="top" width="50%">Выйти</td></tr>
</tbody></table>

**Форма 2: `GET /admin-tickets.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или дей<wbr>ствие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / вари<wbr>анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%"><code>status</code></td><td align="left" valign="top" width="25%">select-<wbr>one</td><td align="left" valign="top" width="50%">status · Все,<wbr> Откры<wbr>тые,<wbr> Отве<wbr>ченные,<wbr> Закры<wbr>тые</td></tr>
<tr><td align="left" valign="top" width="25%"><code>prior<wbr>ity</code></td><td align="left" valign="top" width="25%">select-<wbr>one</td><td align="left" valign="top" width="50%">prior<wbr>ity · Все,<wbr> Срочные,<wbr> Высокие,<wbr> Обычные,<wbr> Низкие</td></tr>
<tr><td align="left" valign="top" width="25%"><code>categ<wbr>ory</code></td><td align="left" valign="top" width="25%">select-<wbr>one</td><td align="left" valign="top" width="50%">categ<wbr>ory · Все,<wbr> Общие вопросы,<wbr> Техни<wbr>ческие,<wbr> Оплата,<wbr> Ошибки</td></tr>
<tr><td align="left" valign="top" width="25%"><code>per_<wbr>page</code></td><td align="left" valign="top" width="25%">select-<wbr>one</td><td align="left" valign="top" width="50%">per_<wbr>page · 25,<wbr> 50,<wbr> 100,<wbr> 200</td></tr>
</tbody></table>

**Форма 3: `POST /admin-tickets.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или дей<wbr>ствие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / вари<wbr>анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%"><code>button</code></td><td align="left" valign="top" width="25%">button</td><td align="left" valign="top" width="50%"></td></tr>
<tr><td align="left" valign="top" width="25%"><code>delete_<wbr>type</code></td><td align="left" valign="top" width="25%">radio</td><td align="left" valign="top" width="50%">Удалить ВСЕ тикеты
                                Будут удалены все тикеты и все ответы</td></tr>
<tr><td align="left" valign="top" width="25%"><code>delete_<wbr>type</code></td><td align="left" valign="top" width="25%">radio</td><td align="left" valign="top" width="50%">Удалить только закры<wbr>тые тикеты
                                Будут удалены тикеты со ста<wbr>тусом &quot;Закрыт&quot;</td></tr>
<tr><td align="left" valign="top" width="25%"><code>delete_<wbr>type</code></td><td align="left" valign="top" width="25%">radio</td><td align="left" valign="top" width="50%">Удалить тикеты старше N дней</td></tr>
<tr><td align="left" valign="top" width="25%"><code>days</code></td><td align="left" valign="top" width="25%">number</td><td align="left" valign="top" width="50%">days</td></tr>
<tr><td align="left" valign="top" width="25%"><code>button</code></td><td align="left" valign="top" width="25%">button</td><td align="left" valign="top" width="50%">Отмена</td></tr>
<tr><td align="left" valign="top" width="25%"><code>delete_<wbr>all_<wbr>tickets</code></td><td align="left" valign="top" width="25%">submit</td><td align="left" valign="top" width="50%">delete_<wbr>all_<wbr>tickets</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>Переписка администратора · Администратор</strong></summary>

Роль: **Администратор** · адрес `/admin-tickets.php?view=1`.

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или дей<wbr>ствие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / вари<wbr>анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%"><code>csrf</code></td><td align="left" valign="top" width="25%">hidden</td><td align="left" valign="top" width="50%">csrf</td></tr>
<tr><td align="left" valign="top" width="25%"><code>button</code></td><td align="left" valign="top" width="25%">submit</td><td align="left" valign="top" width="50%">Выйти</td></tr>
</tbody></table>

**Форма 2: `POST /admin-tickets.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или дей<wbr>ствие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / вари<wbr>анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%"><code>ticket_<wbr>id</code></td><td align="left" valign="top" width="25%">hidden</td><td align="left" valign="top" width="50%">ticket_<wbr>id</td></tr>
<tr><td align="left" valign="top" width="25%"><code>prior<wbr>ity</code></td><td align="left" valign="top" width="25%">select-<wbr>one</td><td align="left" valign="top" width="50%">prior<wbr>ity · Низкий,<wbr> Обычный,<wbr> Высокий,<wbr> Срочный</td></tr>
<tr><td align="left" valign="top" width="25%"><code>change_<wbr>prior<wbr>ity</code></td><td align="left" valign="top" width="25%">hidden</td><td align="left" valign="top" width="50%">change_<wbr>prior<wbr>ity</td></tr>
</tbody></table>

**Форма 3: `POST /admin-tickets.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или дей<wbr>ствие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / вари<wbr>анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%"><code>button</code></td><td align="left" valign="top" width="25%">button</td><td align="left" valign="top" width="50%"></td></tr>
<tr><td align="left" valign="top" width="25%"><code>delete_<wbr>type</code></td><td align="left" valign="top" width="25%">radio</td><td align="left" valign="top" width="50%">Удалить ВСЕ тикеты
                                Будут удалены все тикеты и все ответы</td></tr>
<tr><td align="left" valign="top" width="25%"><code>delete_<wbr>type</code></td><td align="left" valign="top" width="25%">radio</td><td align="left" valign="top" width="50%">Удалить только закры<wbr>тые тикеты
                                Будут удалены тикеты со ста<wbr>тусом &quot;Закрыт&quot;</td></tr>
<tr><td align="left" valign="top" width="25%"><code>delete_<wbr>type</code></td><td align="left" valign="top" width="25%">radio</td><td align="left" valign="top" width="50%">Удалить тикеты старше N дней</td></tr>
<tr><td align="left" valign="top" width="25%"><code>days</code></td><td align="left" valign="top" width="25%">number</td><td align="left" valign="top" width="50%">days</td></tr>
<tr><td align="left" valign="top" width="25%"><code>button</code></td><td align="left" valign="top" width="25%">button</td><td align="left" valign="top" width="50%">Отмена</td></tr>
<tr><td align="left" valign="top" width="25%"><code>delete_<wbr>all_<wbr>tickets</code></td><td align="left" valign="top" width="25%">submit</td><td align="left" valign="top" width="50%">delete_<wbr>all_<wbr>tickets</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>Карта сайта · Администратор</strong></summary>

Роль: **Администратор** · адрес `/admin-sitemap.php`.

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или дей<wbr>ствие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / вари<wbr>анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%"><code>csrf</code></td><td align="left" valign="top" width="25%">hidden</td><td align="left" valign="top" width="50%">csrf</td></tr>
<tr><td align="left" valign="top" width="25%"><code>button</code></td><td align="left" valign="top" width="25%">submit</td><td align="left" valign="top" width="50%">Выйти</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>Настройки обслуживания · Администратор</strong></summary>

Роль: **Администратор** · адрес `/admin-maintenance.php`.

**Форма 1: `POST /logout.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или дей<wbr>ствие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / вари<wbr>анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%"><code>csrf</code></td><td align="left" valign="top" width="25%">hidden</td><td align="left" valign="top" width="50%">csrf</td></tr>
<tr><td align="left" valign="top" width="25%"><code>button</code></td><td align="left" valign="top" width="25%">submit</td><td align="left" valign="top" width="50%">Выйти</td></tr>
</tbody></table>

**Форма 2: `POST /admin-maintenance.php`**

<table width="100%"><thead><tr><th width="250" align="left">Поле или дей<wbr>ствие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / вари<wbr>анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%"><code>is_<wbr>enabled</code></td><td align="left" valign="top" width="25%">check<wbr>box</td><td align="left" valign="top" width="50%">Вклю<wbr>чить режим обслу<wbr>живания
                                При вклю<wbr>чении сайт будет недо<wbr>ступен для посе<wbr>тителей</td></tr>
<tr><td align="left" valign="top" width="25%"><code>title</code></td><td align="left" valign="top" width="25%">text</td><td align="left" valign="top" width="50%">title</td></tr>
<tr><td align="left" valign="top" width="25%"><code>message</code></td><td align="left" valign="top" width="25%">texta<wbr>rea</td><td align="left" valign="top" width="50%">message</td></tr>
<tr><td align="left" valign="top" width="25%"><code>meta_<wbr>descr<wbr>iptio<wbr>n</code></td><td align="left" valign="top" width="25%">texta<wbr>rea</td><td align="left" valign="top" width="50%">meta_<wbr>descr<wbr>iptio<wbr>n</td></tr>
<tr><td align="left" valign="top" width="25%"><code>estim<wbr>ated_<wbr>time</code></td><td align="left" valign="top" width="25%">datet<wbr>ime-<wbr>local</td><td align="left" valign="top" width="50%">estim<wbr>ated_<wbr>time</td></tr>
<tr><td align="left" valign="top" width="25%"><code>allow_<wbr>admin</code></td><td align="left" valign="top" width="25%">check<wbr>box</td><td align="left" valign="top" width="50%">Разре<wbr>шить доступ адми<wbr>нистра<wbr>торам
                                Адми<wbr>нистра<wbr>торы смогут рабо<wbr>тать с сайтом в режиме обслу<wbr>живания</td></tr>
<tr><td align="left" valign="top" width="25%"><code>save_<wbr>setti<wbr>ngs</code></td><td align="left" valign="top" width="25%">submit</td><td align="left" valign="top" width="50%">save_<wbr>setti<wbr>ngs</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>Выход администратора · Администратор</strong></summary>

Роль: **Администратор** · адрес `/logout.php`.

**Форма 1: `POST /logout.php`** · 2 повторения в строках

<table width="100%"><thead><tr><th width="250" align="left">Поле или дей<wbr>ствие</th><th width="250" align="left">Тип</th><th width="500" align="left">Подпись / вари<wbr>анты</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%"><code>csrf</code></td><td align="left" valign="top" width="25%">hidden</td><td align="left" valign="top" width="50%">csrf</td></tr>
<tr><td align="left" valign="top" width="25%"><code>button</code></td><td align="left" valign="top" width="25%">submit</td><td align="left" valign="top" width="50%">Выйти</td></tr>
</tbody></table>

</details>
