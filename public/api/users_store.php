<?php 
    require __DIR__ . '/db.php';
    require __DIR__ . '/response.php';
    require __DIR__ . '/user.php';

    session_start();

    $conn = db();
    if (!$conn) {
        json_response(array(
            "success" => false,
            "message" => "База данных недоступна!"
        ));
    }

    $role = isset($_SESSION['role']) ? (int)$_SESSION['role'] : 0;

    if(empty($_SESSION['uid']) || $role != 1){
        json_response(array(
            "success" => false,
            "message" => "Доступ запрещен!"
        ));
    }

    $users = get_all_users($conn);
    if ($users === false) {
        json_response(array(
            "success" => false,
            "message" => "Ошибка при загрузке пользователей!"
        ));
    }

    json_response(array(
            "success" => true,
            "users" => $users
        ));