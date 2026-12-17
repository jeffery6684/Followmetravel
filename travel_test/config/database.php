<?php
$host = '127.0.0.1';
$dbname = 'travel_test';
$username = 'root';
$password = '@Bb93780889'; // 若 MariaDB root 有密碼，填在這裡

try {
    $pdo = new PDO(
        "mysql:host={$host};dbname={$dbname};charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $e) {
    // 不把資料庫錯誤細節顯示給網站訪客
    exit('資料庫連線失敗，請檢查設定。');
}