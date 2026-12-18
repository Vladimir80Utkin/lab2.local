<?php
    require __DIR__ . '/db.php';
    require __DIR__ . '/validator.php';
    require __DIR__ . '/response.php';

    $conn = db();
    if (!$conn) {
        json_response(array(
            'success' => false,
            'message' => 'База данных не доступна.'
        ));
    }

  

