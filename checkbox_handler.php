<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>Результат</title></head>
<body>
    <p>Вы выбрали:</p>
    <?php
    if (isset($_POST['Choice1'])) echo $_POST['Choice1'] . "<br>";
    if (isset($_POST['Choice2'])) echo $_POST['Choice2'] . "<br>";
    if (isset($_POST['Choice3'])) echo $_POST['Choice3'] . "<br>";
    ?>
</body>
</html>