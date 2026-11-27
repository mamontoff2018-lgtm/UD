<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Передача переменных через URL</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        a { display: block; margin: 10px 0; font-size: 18px; }
    </style>
</head>
<body>
    <?php
    // Проверяем, передана ли переменная 'name' через URL
    if (isset($_GET['name'])) {
        // htmlspecialchars нужна для защиты от взлома (XSS)
        $name = htmlspecialchars($_GET['name']);
        echo "<h1>Hello " . $name . "</h1>";
    } else {
        echo "<h1>Здарова, незнакомец</h1>";
    }
    // Проверяем, передана ли переменная 'age'
    if (isset($_GET['age'])) {
        $age = (int)$_GET['age']; // Приводим к числу для безопасности
        echo "<h1>Тебе " . $age . " лет</h1>";
    }
    ?>
    <hr>
    <h3>Ссылки для проверки (нажми на любую):</h3>
    <a href="page.php?name=Matthew">Передать только имя: page.php?name=Matthew</a>
    <a href="page.php?name=Matthew&age=20">Передать имя и возраст: page.php?name=Matthew&age=20</a>
    <a href="page.php">Открыть страницу без параметров</a>
</body>
</html>