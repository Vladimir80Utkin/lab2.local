<?php
    require __DIR__ . '/db.php';
    require __DIR__ . '/validator.php';
    require __DIR__ . '/response.php';
    require __DIR__ . '/user.php';

    $conn = db();
    if (!$conn) {
        json_response(array(
            "success" => false,
            "message" => "База данных недоступна!"
        ));
    }

    $login  = isset($_POST['login']) && is_string($_POST['login']) ? trim($_POST['login']) : '';
    if(!isValidLogin($login)){
        json_response(array(
            "success" => false,
            "message" => "Логин не соответствует требованиям!"
        ));
    }

    $password   = isset($_POST['password']) && is_string($_POST['password']) ? $_POST['password'] : '';
    if(!isValidPassword($password)){
        json_response(array(
            "success" => false,
            "message" => "Пароль не соответствует требованиям!"
        ));
    }

    $existingUser = find_user_by_login($conn, $login);
    if ($existingUser === false) {
        json_response(array(
            "success" => false,
            "message" => "Ошибка при проверке логина!"
        ));
    }
    
    if ($existingUser !== null) {
        json_response(array(
            "success" => false,
            "message" => "Пользователь '{$login}' уже существует!"
        ));
    }

    $createdUser = create_user($conn, $login, $password);
    if ($createdUser === false) {
        json_response(array(
            "success" => false,
            "message" => "Не удалось создать пользователя!"
        ));
    }

    json_response(array(
        "success" => true,
        "message" => "Пользователь '{$login}' зарегистрирован!")
    );
    