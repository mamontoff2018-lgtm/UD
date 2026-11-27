<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Запись в базу данных</title>
</head>
<body>
    <h1>Запись в базу данных</h1>
    
    <?php
    // Подключение
    $conn = mysqli_connect("localhost", "root", "", "database");
    mysqli_set_charset($conn, "utf8");
    
    // Получаем данные из формы
    $fio = $_POST['fio'];
    $addr = $_POST['addr'];
    $city = $_POST['city'];
    $phone = $_POST['phone'];
    
    // SQL-запрос на добавление (C_NO не указываем, он сам добавится)
    $query = "INSERT INTO CLIENTS (FIO, ADDR, CITY, PHONE) VALUES ('$fio', '$addr', '$city', '$phone')";
    
    if (mysqli_query($conn, $query)) {
        echo "<p style='color:green;'>Добавлена 1 строка.</p>";
    } else {
        echo "<p style='color:red;'>Ошибка: " . mysqli_error($conn) . "</p>";
    }
    
    mysqli_close($conn);
    ?>
    
    <br>
    <a href="index.php">Вернуться на главную</a>
</body>
</html>