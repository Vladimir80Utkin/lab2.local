<?php
    require __DIR__ . '/db.php';
    require __DIR__ . '/response.php';
    require __DIR__ . '/user.php';
    require __DIR__ . '/validator.php';

    session_start();

    $conn = db();
    if (!$conn) {
        json_response(array(
            "success" => false,
            "message" => "База данных недоступна!"
        ));
    }

    $user_id = isset($_SESSION['uid']) ? $_SESSION['uid'] : null;
    $user_id = filter_var($user_id, FILTER_VALIDATE_INT, array(
        'options' => array('min_range' => 1),
        'flags' => FILTER_NULL_ON_FAILURE
    ));

    if ($user_id === null) {
        json_response(array(
            "success" => false,
            "message" => "Пользователь не определен!"
        ));
    }
    
    $user = find_user_by_id($conn, $user_id);
    if ($user === false) {
        json_response(array(
            "success" => false,
            "message" => "Ошибка при проверке пользователя!"
        ));
    }

    if ($user === null) {
        json_response(array(
            "success" => false,
            "message" => "Не удалось найти пользователя!"
        ));
    }

    $current_password = isset($_POST['current_password']) && is_string($_POST['current_password']) ? $_POST['current_password'] : null;
    if ($current_password === null) {
        json_response(array(
            "success" => false,
            "message" => "Не введен текущий пароль!"
        ));
    }

    if (!password_verify($current_password, $user['password'])){
        json_response(array(
            "success" => false,
            "message" => "Текущий пароль введен неверно!"
        ));
    }

    $new_password = isset($_POST['password']) && is_string($_POST['password']) ? $_POST['password'] : '';

    if ($new_password === $current_password) {
         json_response(array(
            "success" => false,
            "message" => "Новый пароль соответствует старому!"
        ));
    }

    if(!isValidPassword($new_password)){
        json_response(array(
            "success" => false,
            "message" => "Новый пароль не соответствует требованиям!"
        ));
    }

    $updated = update_user_password($conn, $user_id, $new_password);
    if(!$updated){
        json_response(array(
            "success" => false,
            "message" => "Не удалось сменить пароль!"
        ));
    }

    json_response(array(
            "success" => true,
            "message" => "Пароль успешно изменен!"
    ));
