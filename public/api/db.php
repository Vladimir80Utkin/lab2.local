<?php
    function db(){

        static $conn = null;
        if ($conn) { return $conn; }
        else{
            $config = require __DIR__ . "/config.php";

            $result = @pg_connect(
                sprintf(
                    'host=%s port=%s dbname=%s user=%s password=%s connect_timeout=1',
                    $config['host'],
                    $config['port'],
                    $config['db_name'],
                    $config['user'],
                    $config['password']
                )
            );

            if (!$result) { return null; }
            else{
                $conn = $result;
                return $conn;
            }
        }
    }