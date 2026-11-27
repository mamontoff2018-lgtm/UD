<?php
require_once 'config.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $t = $pdo->prepare("SELECT PRICE FROM TOOLS WHERE T_NO = ?");
    $t->execute([$_POST['t_no']]);
    $price = $t->fetch()['PRICE'];
    $amount = $price * $_POST['quantity'];

    $stmt = $pdo->prepare(
        "INSERT INTO ORDERS (DATE, C_NO, T_NO, QUANTITY, AMOUNT)
         VALUES (?, ?, ?, ?, ?)"
    );
    $stmt->execute([
        $_POST['date'],
        $_POST['c_no'],
        $_POST['t_no'],
        $_POST['quantity'],
        $amount
    ]);
    header('Location: index.php');
}