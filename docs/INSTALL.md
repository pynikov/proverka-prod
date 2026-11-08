# Установка демонстрационной версии

## Требования

- PHP 8.3 с `mysqli`, `mbstring`, `DOM`, `session`, `json`, `filter`, `hash`.
- MySQL 8.0: схема использует InnoDB, utf8mb4 и сопоставления MySQL 8.
- Для импорта — MySQL CLI и Python 3. Для запросов приложения Python, Node.js, Composer и npm не нужны.
- Пустая база, внешний приватный конфиг и каталог сессий.

## 1. Код и база

Разместите репозиторий, например, в `/srv/proverka`. Публичным корнем должен быть только `/srv/proverka/web`, а не весь репозиторий. Создайте **новую пустую** базу, например `proverka_demo`, с `utf8mb4`.

Сохраните параметры установочного MySQL-пользователя во внешнем файле с правами 0600:

```ini
[client]
host=127.0.0.1
user=YOUR_INSTALL_USER
password=YOUR_PRIVATE_INSTALL_PASSWORD
```

Проверьте план и импортируйте полный демонстрационный набор:

```sh
python3 tools/import-demo.py --database proverka_demo --defaults-file /secure/mysql-client.cnf
python3 tools/import-demo.py --database proverka_demo --defaults-file /secure/mysql-client.cnf --apply
```

Инструмент сверяет SQL с манифестом, отказывается от непустой базы и после импорта проверяет все 17 таблиц и 271 запись. При сбое он не очищает частично созданные таблицы. Для повторной установки подготовьте другую пустую базу.

Для веб-приложения создайте отдельного пользователя с правом `SELECT` только на эту базу. Установочный пользователь не используется PHP.

## 2. Внешняя конфигурация

Скопируйте `deploy/private-config.php.example` в `/etc/proverka/portfolio-demo.php` либо другой внешний путь. Заполните локальные параметры базы, адрес установки и абсолютный путь сессий. Все шесть полей обязательны: `host`, `database`, `username`, `password`, `base_url`, `session_path`.

Указанный каталог сессий нужно создать заранее. Он должен быть доступен PHP для записи и располагаться вне `web/`. Пример для отдельного пользователя PHP:

```sh
sudo install -d -m0700 -o www-data -g www-data /var/lib/proverka/sessions
sudo chown root:www-data /etc/proverka/portfolio-demo.php
sudo chmod 0640 /etc/proverka/portfolio-demo.php
```

Задайте PHP переменную `PROVERKA_DEMO_CONFIG` с путём к файлу. При отсутствии переменной используется `/etc/proverka/portfolio-demo.php`. Имя базы выбирает владелец; связь с конкретным именем серверной базы отсутствует.

## 3. Веб-сервер

Для Nginx/PHP-FPM адаптируйте примеры [nginx.conf.example](../deploy/nginx.conf.example) и [php-fpm.conf.example](../deploy/php-fpm.conf.example). Статические русские ошибки берутся из `deploy/error-pages/`; внутренние PHP-компоненты и приватные форматы закрываются правилами сервера. Для внешнего домена подключите HTTPS и установите его точный адрес в `base_url`.

Для локального просмотра задайте `base_url` равным `http://127.0.0.1:8080` и выполните из корня проекта:

```sh
export PROVERKA_DEMO_CONFIG=/etc/proverka/portfolio-demo.php
php -S 127.0.0.1:8080 -t web deploy/router.php
```

Встроенный сервер нужен для локального просмотра, а не для открытой публикации.

## 4. Проверка

```sh
php tools/check-environment.php
python3 tools/smoke.py --base-url http://127.0.0.1:8080
python3 tools/check-docs.py
```

Ожидаются 17 таблиц и 271 запись. Проверьте главную, два публичных отчёта, оба клиентских профиля и администратора. В интерфейсе должны оставаться видимые сведения WDSR.RU.

## Адреса установки

Приложение устанавливается в корень отдельного сайта. Внешний конфиг не принимает логин/пароль в URL, query, fragment или подпапку в `base_url`. При другом домене обновите абсолютные адреса в `web/robots.txt` и `web/sitemap.xml`. Сессии, параметры MySQL и приватные копии остаются вне Git.
