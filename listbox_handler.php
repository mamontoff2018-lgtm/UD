<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>Результат</title></head>
<body>
    <?php
    if (isset($_POST['Tech'])) {
        echo "Бытовая техника: <b>" . htmlspecialchars($_POST['Tech']) . "</b><br>";
    }  
    echo "Фирма производитель: ";
    if (isset($_POST['Production']) && is_array($_POST['Production'])) {
        // Перебираем массив выбранных фирм
        foreach ($_POST['Production'] as $firm) {
            echo htmlspecialchars($firm) . " ";
        }
    } else {
        echo "не выбрана.";
    }
    ?>
</body>
</html>