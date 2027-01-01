<?php
    require __DIR__ . '/db.php';
    require __DIR__ . '/user.php';

    if (session_status() !== PHP_SESSION_ACTIVE) { session_start(); }
    
    $uid = isset($_SESSION['uid']) ? (int)$_SESSION['uid'] : 0;
    if (!empty($uid)) {

        $conn = db();
        if ($conn) {
            set_user_last_activity($conn, $uid);
        }
    }
   