<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>Результат</title></head>
<body>
    <b>Ваши любимые Web-сайты:</b><br>
    <?php
    if (isset($_POST['Websites'])) {
        // nl2br переносит строки в HTML-теги <br>
        echo nl2br(htmlspecialchars($_POST['Websites']));
    }
    ?>
</body>
</html>