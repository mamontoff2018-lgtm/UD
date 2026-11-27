<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Инструмент</title>
</head>
<body>
    <form action="insert_tool.php" method="POST">
        Название: <input type="text" name="dsec"><br>
        Цена: <input type="number" step="0.01" name="price"><br>
        Количество: <input type="number" name="qty" value="1"><br>
        <input type="submit" value="Сохранить">
    </form>
</body>
</html>