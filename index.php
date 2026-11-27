<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Чтение из текстовых файлов</title>
</head>
<body>
    <h2>Полезные ссылки</h2>
    <ul>
    <?php
    // Открываем файл для чтения
    $f = fopen("unitednations.txt", "r");
    // Проверяем, удалось ли открыть файл
    if ($f) {
        // Читаем построчно до конца файла (feof = end of file)
        while (!feof($f)) {
            // Читаем текущую строку
            $line = fgets($f);       
            // Пропускаем пустые строки, если они есть
            if (trim($line) == '') continue;         
            // Разбиваем строку на массив по запятой
            // $arrM[0] — название, $arrM[1] — домен
            $arrM = explode(",", trim($line));          
            // Проверяем, что в строке точно два элемента
            if (count($arrM) >= 2) {
                // Выводим ссылку, используя данные из массива
                echo "<li><a href='http://" . htmlspecialchars($arrM[1]) . "'>" . htmlspecialchars($arrM[0]) . "</a></li>";
            }
        }     
        // закрываем файл
        fclose($f);
    } else {
        echo "<p style='color:red;'>Не удалось открыть файл!</p>";
    }
    ?>
    </ul>
</body>
</html>