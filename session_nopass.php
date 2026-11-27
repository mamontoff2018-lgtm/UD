<?php
session_start();
if (!isset($_SESSION['visits'])) {
    $_SESSION['visits'] = 1;
    $_SESSION['start_time'] = date("H:i:s");
} else {
    // Если есть, увеличиваем на 1
    $_SESSION['visits']++;
}
echo "<h2>Сессия без пароля</h2>";
echo "Вы зашли на эту страницу <b>" . $_SESSION['visits'] . "</b> раз(а).<br>";
echo "Время начала сессии: <b>" . $_SESSION['start_time'] . "</b><br><br>";
echo "<a href='session_nopass.php'>Обновить страницу</a><br>";
echo "<a href='destroy.php'>Завершить сессию (Выйти)</a>";
?>