<?php
session_start();
// Если в сессии нет отметки 'YES', значит пользователь не входил
if (!isset($_SESSION['Login']) || $_SESSION['Login'] !== 'YES') {
    // Выкидываем его обратно на страницу входа
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Секретная страница</title>
</head>
<body>
    <h1 style="color: green;">Этот документ защищён!</h1>
    <p>Привет, <b><?= $_SESSION['user_name'] ?></b>! Вы успешно вошли в систему.</p>
    <p>Только авторизованные пользователи могут видеть этот текст.</p> 
    <br>
    <a href="logout.php">Выйти из системы</a>
</body>
</html>