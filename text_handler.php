<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>Результат</title></head>
<body>
    <b>Ваш любимый автор:</b>
    <?php
    if (isset($_GET['Author'])) {
        echo htmlspecialchars($_GET['Author']);
    } else {
        echo "Вы ничего не ввели.";
    }
    ?>
</body>
</html>