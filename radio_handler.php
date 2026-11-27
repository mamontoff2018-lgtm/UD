<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>Результат</title></head>
<body>
    <?php
    if (isset($_GET['Question'])) {
        echo "Вы выбрали ответ: <b>" . htmlspecialchars($_GET['Question']) . "</b>";
    } else {
        echo "Вы не выбрали ответ.";
    }
    ?>
</body>
</html>