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

    $user = find_user_by_login($conn, $_POST['login']);
    if ($user === false) {
        json_response(array(
            "success" => false,
            "message" => "Ошибка при проверке пользователя!"
        ));
    }


    if ($user === null || !password_verify($_POST['password'], $user['password'])) {
        json_response(array(
            "success" => false,
            "message" => "Неверный логин или пароль!"
        ));
    }

    session_start();
    $_SESSION['uid'] = $user['id'];
    $_SESSION['login'] = $user['login'];
    $_SESSION['role'] = $user['prava'];


    json_response(array(
        "success" => true
    )); 

