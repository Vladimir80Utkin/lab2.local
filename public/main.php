<?php
    session_start();
    if (empty($_SESSION['uid'])) {
        header('Location:/index.php');
        exit;
    }
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Главная страница</title>

    <link rel="stylesheet" type="text/css" href="/libs/ext4/resources/css/ext-all-neptune.css">
    <link rel="stylesheet" type="text/css" href="css/style.css">

    <script type="text/javascript" src="/libs/ext4/ext-all.js"></script>
    <script type="text/javascript" src="/libs/ext4/ext-theme-neptune.js"></script>
    <script type="text/javascript" src="/libs/ext4/locale/ext-lang-ru.js"></script>

    <script type="text/javascript">
        var CURRENT_USER = {
            id:     <?php echo  (int)   ($_SESSION['uid'] ?? 0); ?>,
            login:  <?php echo  (string)($_SESSION['login'] ?? ''); ?>,
            prava:  <?php echo  (int)   ($_SESSION['role'] ?? 0); ?>
        };
    </script>

    <script type="text/javascript" src="js/main.js"></script>
</head>
<body>
</body>
</html>