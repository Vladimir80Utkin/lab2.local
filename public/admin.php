<?php
    session_start();
    if (empty($_SESSION['uid']) || empty($_SESSION['role'])) {
        header('Location:/index.php');
        exit;
    }
    else {
        if ($_SESSION['role'] != 1) {
            header('Location:/index.php');
            exit;
        }
    }
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Страница администратора</title>

    <link rel="stylesheet" type="text/css" href="/libs/ext4/resources/css/ext-all-neptune.css">
    <link rel="stylesheet" type="text/css" href="css/style.css">

    <script type="text/javascript" src="/libs/ext4/ext-all.js"></script>
    <script type="text/javascript" src="/libs/ext4/ext-theme-neptune.js"></script>
    <script type="text/javascript" src="/libs/ext4/locale/ext-lang-ru.js"></script>

    <script type="text/javascript">
        var CURRENT_USER = {
            id:     <?php echo isset($_SESSION['uid']) ? (int)$_SESSION['uid'] : 0 ;?>,
            login:  <?php echo json_encode( isset($_SESSION['login']) ? (string)$_SESSION['login'] : '', JSON_UNESCAPED_UNICODE) ;?>,
            role:   <?php echo isset($_SESSION['role']) ? (int)$_SESSION['role'] : 0;?>,
            reg_date:   <?php echo json_encode(isset($_SESSION['reg_date']) ? (string)$_SESSION['reg_date'] : '', JSON_UNESCAPED_UNICODE);?>,
            reg_time:   <?php echo json_encode(isset($_SESSION['reg_time']) ? (string)$_SESSION['reg_time'] : '', JSON_UNESCAPED_UNICODE);?>
        };
    </script>

    <link rel="stylesheet" type="text/css" href="libs/sweetalert2/dist/sweetalert2.min.css">
    <script type="text/javascript" src="libs/sweetalert2/dist/sweetalert2.all.min.js"></script>

    <script type="text/javascript" src="js/common.js"></script>

    <script type="text/javascript" src="js/admin.js"></script>
</head>
<body>
</body>
</html>