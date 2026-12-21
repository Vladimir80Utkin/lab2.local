<?php

function find_user_by_login($conn, $login){

    $sql = "SELECT id, login, password, prava, last_act, online, to_char(reg_date, 'dd.mm.yyyy') as reg_date, to_char(reg_date, 'hh24:mi:ss') as reg_time
            FROM users 
            WHERE lower(login) = lower($1)
            LIMIT 1
    ";
    $params = array($login);

    $result = pg_query_params($conn, $sql, $params);

    if(!$result){ return false; }

    $user = pg_fetch_assoc($result);

    if ($user === false) { return null; }

    return $user;
}

function create_user($conn, $login, $password, $rights = 0){

    $sql = 'INSERT INTO users (login, "password", prava, reg_date)
            VALUES ($1, $2, $3, now() )
    ';

    $params = array(
        $login,
        password_hash($password, PASSWORD_BCRYPT),
        $rights
    );

    $result = pg_query_params($conn, $sql, $params);

    if(!$result){ return false; }
    return true;
}