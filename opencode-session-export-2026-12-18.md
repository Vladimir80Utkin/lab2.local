# Экспорт сессии (OpenCode / Big Pickle)

## Метаданные
- Дата экспорта: 2026-12-18
- Корень проекта (пример на исходной машине): `<OpenServer>/home/lab1.local`
- Web root проекта: `public/` (`.osp/project.ini`: `web_root = {base_dir}/public`, `php_engine = PHP-8.0`)
- Стек: Ext JS 4 (Neptune), PHP 8.0 (OpenServer), PostgreSQL (`pg_*`)

> Примечание: абсолютные пути зависят от устройства. Ниже используются пути относительно корня проекта.

## Резюме контекста

### Цель
- Сделать страницы входа/регистрации на Ext JS 4 в `public/` (OpenServer, PHP 8.0) с хранением пользователей в PostgreSQL через `pg_*`, по шагам.

### Требования
- Ext JS 4 (локальная библиотека `public/libs/ext4`, тема Neptune), проект должен разворачиваться на OpenServer.
- PostgreSQL (не JSON/файлы, не PDO); предпочтительно `pg_connect` / `pg_query` / `pg_query_params`.
- Нужен поток login + registration; пользователь хочет практику и объяснения.

### Решения
- Отдельные страницы: `public/index.php` (вход) и `public/registration.php`; общие стили в `public/css/style.css`; общие JS-правила/хелперы в `public/js/common.js`.
- Клиентская валидация: Ext JS `VTypes` (`login`, `password`) в `public/js/common.js`; подтверждение пароля — через `validator` поля (`submitValue: false`).
- Доступ к PostgreSQL через `pg_*`: `public/api/config.php`, `public/api/db.php` (`db()` возвращает ресурс `pg_connect()`), `public/api/validator.php`, `public/api/response.php`, `public/api/user.php`, `public/api/register.php`.
- `$conn` передаётся параметром функции (не `global`).

### Состояние
**Готово**
- Включён `extension=pgsql` в PHP-8.0 (OpenServer), подключение к БД работает.
- Собраны UI-страницы (`public/index.php`, `public/registration.php`, `public/js/authorization.js`, `public/js/registration.js`, `public/js/common.js`, `public/css/style.css`).
- Созданы API-файлы: `public/api/config.php`, `public/api/db.php`, `public/api/validator.php`, `public/api/response.php`, `public/api/user.php`, `public/api/register.php`.

**В работе (шаг 4 — регистрация)**
- `public/api/db.php` — проверка подключения реализована (возвращает `null` при неудаче; есть `@pg_connect` и `connect_timeout=5`).
- `public/api/register.php` — есть проверка недоступности БД, но сообщение повреждено кодировкой; логика регистрации (валидация, поиск дубля, `password_hash`, INSERT, JSON-ответ) не дописана.
- `public/api/user.php` — требует очистки/доработки (лишний `require`, тестовый код, опечатка `$s1` -> `$1`, нет `create_user()`).
- `public/js/registration.js` — submit-обработчик нужно привести к `getForm()` + `form.submit({url, success, failure})`.

**Следующий шаг после регистрации**
- `public/api/login.php`, `password_verify`, сессия PHP, `public/welcome.php`, logout.

## Текущие фрагменты кода

### `public/api/db.php`
```php
<?php
    function db(){

        static $conn = null;
        if ($conn) { return $conn; }
        else{
            $config = require __DIR__ . "/config.php";

            $result = @pg_connect(
                sprintf(
                    'host=%s port=%s dbname=%s user=%s password=%s connect_timeout=5',
                    $config['host'],
                    $config['port'],
                    $config['db_name'],
                    $config['user'],
                    $config['password']
                )
            );

            if (!$result) { return null; }
            else{
                $conn = $result;
                return $conn;
            }
        }
    }
```

### `public/api/register.php`
```php
<?php
    require __DIR__ . '/db.php';
    require __DIR__ . '/validator.php';
    require __DIR__ . '/response.php';

    $conn = db();
    if (!$conn) {
        json_response(array(
            'success' => false,
            'message' => '�'������ �?���?�?�<�: �?�� �?�?�?�'�?���?��.'
        ));
    }
```

### `public/api/user.php` (нужна доработка)
```php
<?php

    require __DIR__ . '/db.php';

function find_user_by_login($conn, $login){

    $sql = 'SELECT * FROM users WHERE lower(login) = lower($s1)';
    $params = array($login);

    $result = pg_query_params($conn, $sql, $params);

    if(!$result){ return false; }

    $user = pg_fetch_assoc($result);

    if ($user === false) { return null; }

    return $user;
}

// find_user_by_login(db(),'Select * from users');

// function create_user($conn, $password, $password_hash, $rights, $registration_date){

// }
```

## Что делать дальше
1. **Почистить `public/api/user.php`**: убрать лишний `require`, тестовый код; исправить `$s1` -> `$1`; выбрать конкретные поля (`id, login, "password", prava`) и добавить `LIMIT 1`; реализовать `create_user(...)` через `pg_query_params`.
2. **Дописать `public/api/register.php`**: подключить `user.php`; прочитать `$_POST['login']`/`$_POST['password']`; проверить формат (`isValidLogin`/`isValidPassword`); проверить дубль через `find_user_by_login()`; захешировать пароль `password_hash($password, PASSWORD_DEFAULT)`; вставить пользователя; вернуть JSON (`success`, при ошибках `errors`/`message`). Исправить строку сообщения о недоступной БД (UTF-8).
3. **Поправить `public/js/registration.js`**:
   ```js
   var form = this.up('form').getForm();
   if (!form.isValid()) { return; }
   form.submit({
       url: 'api/register.php',
       success: function () { window.location.href = 'index.php?registered=1'; },
       failure: function (form, action) {
           var message = (action.result && action.result.message) || 'Ошибка регистрации.';
           Ext.Msg.alert('Ошибка', message);
       }
   });
   ```
4. **Проверить end-to-end**: пользователь создаётся, в `"password"` хранится хеш `$2y$...`, повторная регистрация того же логина отклоняется. Рекомендация для БД:
   ```sql
   CREATE UNIQUE INDEX IF NOT EXISTS users_login_lower_uq ON users (lower(login));
   ```
5. **Шаг 5 (вход)**: `public/api/login.php`, `password_verify()`, PHP-сессия, `public/welcome.php`, `logout.php`, обработчик входа в `public/js/authorization.js`.

## Ключевые заметки
- `pg_query_params()` предпочтительнее ручной подстановки/`pg_escape_string()` (меньше риск SQL-инъекции и ошибок экранирования).
- В PostgreSQL `"password"` (двойные кавычки) — имя колонки, `'password'` (одинарные) — строка.
- Проверку недоступности БД достаточно делать на границе API-обработчика (`register.php`, `login.php`), а не внутри каждой DB-функции.
- Пароли хранить только как `password_hash()` (не plaintext).
