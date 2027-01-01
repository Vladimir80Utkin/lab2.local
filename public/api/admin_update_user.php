<?php
    require __DIR__ . '/db.php';
    require __DIR__ . '/response.php';
    require __DIR__ . '/user.php';
    require __DIR__ . '/validator.php';

    session_start();

    $role = isset($_SESSION['role']) ? (int)$_SESSION['role'] : 0;
    if(empty($_SESSION['uid']) || $role != 1){
        json_response(array(
            "success" => false,
            "message" => "Доступ запрещен!"
        ));
    }

    $conn = db();
    if (!$conn) {
        json_response(array(
            "success" => false,
            "message" => "База данных недоступна!"
        ));
    }

    $user_id = isset($_POST['id']) ? $_POST['id'] : null;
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

    if ($user['role'] == 1 && $user['id'] != $_SESSION['uid']) {
        json_response(array(
            "success" => false,
            "message" => "Вы не можете редактировать администратора!"
        ));
    }

    $login = isset($_POST['login']) && is_string($_POST['login']) ? trim($_POST['login']) : '';
    if (!isValidLogin($login)) {
        json_response(array(
            "success" => false,
            "message" => "Новый логин не соответствует требованиям!"
        ));
    }

    $existingUser = find_user_by_login($conn, $login);
    if ($existingUser === false) {
        json_response(array(
            "success" => false,
            "message" => "Не удалось проверить логин!"
        ));
    }

    if ($existingUser !== null && (int)$existingUser['id'] !== (int)$user_id ) {
        json_response(array(
            "success" => false,
            "message" => "Логин уже используется другим пользователем!"
        ));
    }
    

    $user_new_role = isset($_POST['role']) ? $_POST['role'] : null;
    $user_new_role = filter_var($user_new_role, FILTER_VALIDATE_INT, array(
        'options' => array('min_range' => 0, 'max_range' => 1),
        'flags' => FILTER_NULL_ON_FAILURE
    ));

    if ($user_new_role === null) {
        json_response(array(
            "success" => false,
            "message" => "Роль пользователя не определена!"
        ));
    }

    if($user_id === (int)$_SESSION['uid'] && (int)$user_new_role !== (int)$_SESSION['role']){
        json_response(array(
            "success" => false,
            "message" => "Вы не можете изменить себе роль!"
        ));
    }


    $sql = 'UPDATE users SET login = $2, role = $3 WHERE id = $1';
    $result = pg_query_params($conn, $sql, array($user_id, $login, $user_new_role));
    if (!$result) { 
        json_response(array(
            "success" => false,
            "message" => "Не удалось изменить данные пользователя!"
        ));
    }

    if($user_id === (int)$_SESSION['uid']) { (int)$_SESSION['login'] = $login; }

    json_response(array(
            "success" => true,
            "message" => "Данные успешно обновлены!"
    ));
