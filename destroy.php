<?php
session_start();
session_destroy(); // Уничтожаем все данные сессии
echo "Сессия уничтожена. <a href='session_nopass.php'>Начать заново</a>";
?>