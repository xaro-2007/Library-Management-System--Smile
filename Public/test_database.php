<?php

require_once __DIR__ . '/../core/Database.php';

try {

    // Kết nối database
    $db = Database::connect();

    // Kiểm tra kết nối
    if ($db instanceof PDO) {
        echo "KET NOI DATABASE THANH CONG!";
    }

} catch (PDOException $e) {

    echo "KET NOI THAT BAI: " . $e->getMessage();

}