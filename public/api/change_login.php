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

    
   

  

    json_response(array(
        "success" => true
    )); 

