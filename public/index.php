<?php 
    session_start();
    if(!empty($_SESSION['uid'])){
        header('Location:/main.php');
        exit;
    }
    // die;
// Страница входа.
// Если пользователь уже авторизован - можно сразу отправлять на welcome.php
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Вход</title>

    <link rel="stylesheet" type="text/css" href="/libs/ext4/resources/css/ext-all-neptune.css">

    <link rel="stylesheet" type="text/css" href="css/style.css">

    <script type="text/javascript" src="/libs/ext4/ext-all.js"></script>
    <script type="text/javascript" src="/libs/ext4/ext-theme-neptune.js"></script>
    <script type="text/javascript" src="/libs/ext4/locale/ext-lang-ru.js"></script>


    <link rel="stylesheet" type="text/css" href="libs/sweetalert2/dist/sweetalert2.min.css">
    <script type="text/javascript" src="libs/sweetalert2/dist/sweetalert2.all.min.js"></script>

    
    <script type="text/javascript" src="js/common.js"></script>

    <script type="text/javascript" src="js/authorization.js"></script>
</head>
<body></body>
</html>
