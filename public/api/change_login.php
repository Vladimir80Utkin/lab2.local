<?php

    require __DIR__ . '/db.php';
    require __DIR__ . '/validator.php';
    require __DIR__ . '/response.php';
    require __DIR__ . '/user.php';

    if($_SERVER['REQUEST_METHOD'] !== 'POST'){
        json_response(array(
            "success" => false,
            "message" => "Метод запроса не поддерживается сервером!"
        ));
    }

    session_start();

    $user_id = isset($_SESSION['uid']) ? $_SESSION['uid'] : null;
    $user_id = filter_var($user_id, FILTER_VALIDATE_INT, array(
        'options'   => array('min_range' => 1),
        'flags'     => FILTER_NULL_ON_FAILURE
    ));

    if($user_id === null){
        json_response(array(
            "success" => false,
            "message" => "Пользователь не определен!"
        ));
    }

    $conn = db();
    if (!$conn) {
        json_response(array(
            "success" => false,
            "message" => "База данных недоступна!"
        ));
    }

    $user = find_user_by_id($conn, $user_id);
    if ($user === false || $user === null) {
        json_response(array(
            "success" => false,
            "message" => "Не удалось определить пользователя!"
        ));
    }

    $login = isset($_POST['login']) && is_string($_POST['login']) ? trim($_POST['login']) : '';
    if (!isValidLogin($login)) {
        json_response(array(
            "success" => false,
            "message" => "Логин не соответствует требованиям!"
        ));
    }

    $existingUser = find_user_by_login($conn, $login);
    if($existingUser === false){
        json_response(array(
            "success" => false,
            "message" => "Ошибка при проверке логина!"
        ));
    }

    if($existingUser !== null && (int)$user_id !== (int)$existingUser['id']){
        json_response(array(
            "success" => false,
            "message" => "Логин занят!"
        ));
    }

    if($existingUser !== null && (int)$user_id === (int)$existingUser['id']){
        json_response(array(
            "success" => false,
            "message" => "Вы уже используете этот логин!"
        ));
    }

    $updated = update_user_login($conn, $user_id, $login);
    if(!$updated){
        json_response(array(
            "success" => false,
            "message" => "Не удалось сменить логин!"
        ));
    }
    
   $_SESSION['login'] = $login;

  

    json_response(array(
        "success" => true,
        "login" => $login,
        "message" => "Логин успешно изменен!"
    )); 

