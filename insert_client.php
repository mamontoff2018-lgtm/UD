<?php
require_once 'config.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare(
        "INSERT INTO CLIENTS (FIO, ADDR, CITY, PHONE) VALUES (?, ?, ?, ?)"
    );
    $stmt->execute([
        $_POST['fio'],
        $_POST['addr'],
        $_POST['city'],
        $_POST['phone']
    ]);
    header('Location: index.php');
}