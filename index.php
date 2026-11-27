<?php
require_once 'config.php';
$clients = $pdo->query("SELECT * FROM CLIENTS")->fetchAll();
$tools = $pdo->query("SELECT * FROM TOOLS")->fetchAll();
$orders = $pdo->query("SELECT * FROM ORDERS")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Лаб 6 УД</title>
</head>
<body>
    <h2>Клиенты</h2>
    <a href="form_clients.php">Добавить клиента</a>
    <table border="1">
        <tr>
            <th>C_NO</th><th>FIO</th><th>ADDR</th><th>CITY</th><th>PHONE</th>
        </tr>
        <?php foreach ($clients as $r): ?>
            <tr>
                <td><?=$r['C_NO']?></td>
                <td><?=$r['FIO']?></td>
                <td><?=$r['ADDR']?></td>
                <td><?=$r['CITY']?></td>
                <td><?=$r['PHONE']?></td>
            </tr>
        <?php endforeach; ?>
    </table>
    <h2>Инструменты</h2>
    <a href="form_tools.php">Добавить инструмент</a>
    <table border="1">
        <tr>
            <th>T_NO</th><th>DSEC</th><th>PRICE</th><th>QTY</th>
        </tr>
        <?php foreach ($tools as $r): ?>
            <tr>
                <td><?=$r['T_NO']?></td>
                <td><?=$r['DSEC']?></td>
                <td><?=$r['PRICE']?></td>
                <td><?=$r['QTY']?></td>
            </tr>
        <?php endforeach; ?>
    </table>
    <h2>Заказы</h2>
    <a href="form_orders.php">Добавить заказ</a> |
    <a href="select.php">Выборка по условию</a>
    <table border="1">
        <tr>
            <th>O_NO</th><th>DATE</th><th>C_NO</th>
            <th>T_NO</th><th>QUANTITY</th><th>AMOUNT</th>
        </tr>
        <?php foreach ($orders as $r): ?>
            <tr>
                <td><?=$r['O_NO']?></td>
                <td><?=$r['DATE']?></td>
                <td><?=$r['C_NO']?></td>
                <td><?=$r['T_NO']?></td>
                <td><?=$r['QUANTITY']?></td>
                <td><?=$r['AMOUNT']?></td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>