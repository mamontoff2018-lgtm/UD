<?php
session_start();
// Проверяем логин и пароль
if ($_POST['username'] === 'admin' && $_POST['password'] === '123') {
    // Если верно — записываем в сессию, что пользователь вошел
    $_SESSION['Login'] = 'YES';
    $_SESSION['user_name'] = $_POST['username']; 
    // Перекидываем на защищенную страницу
    header('Location: document.php');
    exit;
} else {
    // Если неверно
    $_SESSION['Login'] = 'NO';
    echo "<h3 style='color:red;'>Неверный логин или пароль!</h3>";
    echo "<a href='login.php'>Попробовать снова</a>";
}
?>