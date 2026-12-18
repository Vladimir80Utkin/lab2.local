<?php

function find_user_by_login($conn, $login){

    $sql = 'SELECT * 
            FROM users 
            WHERE lower(login) = lower($1)
            LIMIT 1
    ';
    $params = array($login);

    $result = pg_query_params($conn, $sql, $params);

    if(!$result){ return false; }

    $user = pg_fetch_assoc($result);

    if ($user === false) { return null; }

    return $user;
}

function create_user($conn, $password, $password_hash, $rights, $registration_date){

}