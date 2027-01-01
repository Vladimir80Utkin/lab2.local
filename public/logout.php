<?php
    require __DIR__ . '/api/db.php';
    require __DIR__ . '/api/user.php';

    session_start();

    $uid = isset($_SESSION['uid']) ? (int)$_SESSION['uid'] : 0;

    $conn = db();
    if ($conn && $uid > 0) {
        set_user_offline($conn, $_SESSION['uid']);
    }

    $_SESSION = [];
    session_destroy();
    header('Location:/index.php');
    exit;