<?php

    function find_user_by_login($conn, $login){

        $sql = "SELECT id, login, password, role, last_act, online, to_char(reg_date, 'dd.mm.yyyy') as reg_date, to_char(reg_date, 'hh24:mi:ss') as reg_time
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



    function find_user_by_id($conn, $id){

        $sql = "SELECT id, login, password, role, last_act, online, to_char(reg_date, 'dd.mm.yyyy') as reg_date, to_char(reg_date, 'hh24:mi:ss') as reg_time
                FROM users 
                WHERE id = $1
                LIMIT 1
        ";
        $params = array($id);

        $result = pg_query_params($conn, $sql, $params);

        if(!$result){ return false; }

        $user = pg_fetch_assoc($result);

        if ($user === false) { return null; }

        return $user;

    }



    function get_all_users($conn){

        $sql = "SELECT id, login, role, 
                CASE
                    WHEN online = 1 AND last_act > now() - interval '5 minutes'
                    THEN 1 
                    ELSE 0
                END AS online, 
                to_char(last_act, 'dd.mm.yyyy hh24:mi') as last_act, 
                to_char(reg_date, 'dd.mm.yyyy') as reg_date
                FROM users
        ";

        $result = pg_query($conn, $sql);

        if(!$result){ return false; }

        $users = array();

        while ($row = pg_fetch_assoc($result)) {
            $row['id']      = (int)$row['id'];
            $row['login']   = (string)$row['login'];
            $row['role']    = (int)$row['role'];
            $row['online']    = (int)$row['online'];
            $row['last_act']= (string)$row['last_act'];
            $row['reg_date']= (string)$row['reg_date'];

            $users[] = $row;
        }

        return $users;
    }



    function create_user($conn, $login, $password, $rights = 0){

        $sql = 'INSERT INTO users (login, "password", role, reg_date) 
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



    function update_user_password($conn, $id, $password){

        $sql = 'UPDATE users SET "password" = $2 WHERE id = $1';

        $params = array($id, password_hash($password, PASSWORD_BCRYPT));

        $result = pg_query_params($conn, $sql, $params);

        if(!$result){ return false; }
        return pg_affected_rows($result) > 0;
    }



    function update_user_login($conn, $id, $login){

        $sql = 'UPDATE users SET login = $2 WHERE id = $1';

        $params = array($id, trim($login));

        $result = pg_query_params($conn, $sql, $params);

        if(!$result){ return false; }
        return pg_affected_rows($result) > 0;
    }



    function set_user_last_activity($conn, $id){
        $sql = 'UPDATE users SET last_act = now() WHERE id = $1';

        $params = array($id);

        $result = pg_query_params($conn, $sql, $params);

        if(!$result){ return false; }
        return pg_affected_rows($result) > 0;
    }



    function set_user_online($conn, $id){

        $sql = 'UPDATE users SET online = 1, last_act = now() WHERE id = $1';

        $params = array($id);

        $result = pg_query_params($conn, $sql, $params);

        if(!$result){ return false; }
        return pg_affected_rows($result) > 0;
    }

    

    function set_user_offline($conn, $id){

        $sql = 'UPDATE users SET online = 0 WHERE id = $1';

        $params = array($id);

        $result = pg_query_params($conn, $sql, $params);

        if(!$result){ return false; }
        return pg_affected_rows($result) > 0;
    }
