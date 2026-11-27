<?php
require_once 'config.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare(
        "INSERT INTO TOOLS (DSEC, PRICE, QTY) VALUES (?, ?, ?)"
    );
    $stmt->execute([
        $_POST['dsec'],
        $_POST['price'],
        $_POST['qty']
    ]);
    header('Location: index.php');
}