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
    $password   = isset($_POST['password']) && is_string($_POST['password']) ? $_POST['password'] : '';

    $user = find_user_by_login($conn, $login);
    if ($user === false) {
        json_response(array(
            "success" => false,
            "message" => "Ошибка при проверке пользователя!"
        ));
    }


    if ($user === null || !password_verify($password , $user['password'])) {
        json_response(array(
            "success" => false,
            "message" => "Неверный логин или пароль!"
        ));
    }

    set_user_online($conn, $user['id']);

    session_start();
    session_regenerate_id(true);

    $_SESSION['uid'] = $user['id'];
    $_SESSION['login'] = $user['login'];
    $_SESSION['role'] = $user['role'];
    $_SESSION['reg_date'] = $user['reg_date'];
    $_SESSION['reg_time'] = $user['reg_time'];


    json_response(array(
        "success" => true
    )); 

