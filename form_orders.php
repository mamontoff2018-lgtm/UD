<?php
require_once 'config.php';
$clients = $pdo->query("SELECT * FROM CLIENTS")->fetchAll();
$tools = $pdo->query("SELECT * FROM TOOLS")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Заказ</title>
</head>
<body>
    <form action="insert_order.php" method="POST">
        Дата: <input type="date" name="date"><br>
        Клиент:
        <select name="c_no">
            <?php foreach ($clients as $c): ?>
                <option value="<?=$c['C_NO']?>"><?=$c['FIO']?></option>
            <?php endforeach; ?>
        </select><br>
        Инструмент:
        <select name="t_no">
            <?php foreach ($tools as $t): ?>
                <option value="<?=$t['T_NO']?>">
                    <?=$t['DSEC']?> цена <?=$t['PRICE']?>
                </option>
            <?php endforeach; ?>
        </select><br>
        Количество: <input type="number" name="quantity" value="1"><br>
        <input type="submit" value="Оформить заказ">
    </form>
</body>
</html>