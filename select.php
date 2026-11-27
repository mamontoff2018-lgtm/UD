<?php
require_once 'config.php';
$results = [];
if (!empty($_GET['city'])) {
    $stmt = $pdo->prepare("SELECT * FROM CLIENTS WHERE CITY = ?");
    $stmt->execute([$_GET['city']]);
    $results = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Выборка</title>
</head>
<body>
    <form method="GET">
        Город клиента:
        <input type="text" name="city" value="<?=htmlspecialchars($_GET['city'] ?? '')?>">
        <input type="submit" value="Найти">
    </form>
    <?php if (!empty($results)): ?>
        <table border="1">
            <tr>
                <th>C_NO</th><th>FIO</th><th>ADDR</th><th>CITY</th><th>PHONE</th>
            </tr>
            <?php foreach ($results as $r): ?>
                <tr>
                    <td><?=$r['C_NO']?></td>
                    <td><?=$r['FIO']?></td>
                    <td><?=$r['ADDR']?></td>
                    <td><?=$r['CITY']?></td>
                    <td><?=$r['PHONE']?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
</body>
</html>