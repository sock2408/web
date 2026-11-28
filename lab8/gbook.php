<?php
declare(strict_types=1);

// Подключаем конфигурацию
require_once __DIR__ . '/config.php';

/**
 * Устанавливает соединение с базой данных MySQL.
 *
 * @return mysqli Объект соединения.
 */
function getDbConnection(): mysqli
{
    $link = mysqli_connect(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);
    
    if (!$link) {
        die('Ошибка подключения: ' . mysqli_connect_error());
    }
    
    // Установка кодировки
    mysqli_set_charset($link, DB_CHARSET);
    
    return $link;
}

$link = getDbConnection();

// ЗАДАНИЕ 1: Прием и вставка данных
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $msg = trim($_POST['msg'] ?? '');

    if ($name !== '' && $email !== '' && $msg !== '') {
        // Фильтрация данных
        $nameSafe = htmlspecialchars(mysqli_real_escape_string($link, $name), ENT_QUOTES, 'UTF-8');
        $emailSafe = htmlspecialchars(mysqli_real_escape_string($link, $email), ENT_QUOTES, 'UTF-8');
        $msgSafe = htmlspecialchars(mysqli_real_escape_string($link, $msg), ENT_QUOTES, 'UTF-8');

        // SQL-оператор на вставку
        $query = "INSERT INTO msgs (name, email, msg) VALUES ('$nameSafe', '$emailSafe', '$msgSafe')";
        mysqli_query($link, $query);

        // Перезапрос страницы
        header('Location: ' . $_SERVER['PHP_SELF']);
        exit;
    }
}

// ЗАДАНИЕ 3: Удаление записи (GET)
if (isset($_GET['del'])) {
    // Фильтрация данных (приводим к целому числу)
    $id = abs((int)$_GET['del']);
    
    if ($id > 0) {
        $query = "DELETE FROM msgs WHERE id = $id";
        mysqli_query($link, $query);
        
        // Перезапрос страницы
        header('Location: ' . $_SERVER['PHP_SELF']);
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Гостевая книга</title>
    <style>
        .msg-box { border: 1px solid #ccc; padding: 10px; margin-bottom: 15px; border-radius: 5px; }
        .msg-header { font-size: 0.9em; color: #555; margin-bottom: 10px; }
        .del-link { color: red; font-size: 0.8em; text-decoration: none; }
    </style>
</head>
<body>

<h1>Гостевая книга</h1>

<form action="<?= htmlspecialchars($_SERVER['PHP_SELF'], ENT_QUOTES, 'UTF-8') ?>" method="post">
    Ваше имя:<br>
    <input type="text" name="name" required><br>
    Ваш E-mail:<br>
    <input type="email" name="email" required><br>
    Сообщение:<br>
    <textarea name="msg" cols="50" rows="5" required></textarea><br>
    <br>
    <input type="submit" value="Добавить!">
</form>

<hr>

<?php
// ЗАДАНИЕ 2: Выборка и вывод данных
$query = "SELECT * FROM msgs ORDER BY id DESC";
$result = mysqli_query($link, $query);

if ($result) {
    // Получаем количество рядов
    $count = mysqli_num_rows($result);
    echo "<p>Всего сообщений: <strong>{$count}</strong></p>";

    // Цикл вывода сообщений
    while ($row = mysqli_fetch_assoc($result)) {
        // Так как мы сохраняли данные уже с htmlspecialchars, выводим их как есть
        echo "<div class='msg-box'>";
        echo "<div class='msg-header'>";
        echo "<strong>{$row['name']}</strong> ({$row['email']})";
        echo "</div>";
        echo "<p>" . nl2br($row['msg']) . "</p>";
        
        // Ссылка на удаление с подтверждением
        $delUrl = "?del=" . $row['id'];
        echo "<a href='{$delUrl}' class='del-link' onclick=\"return confirm('Вы уверены, что хотите удалить это сообщение?');\">[Удалить]</a>";
        echo "</div>";
    }
}

// Закрываем соединение с БД
mysqli_close($link);
?>

</body>
</html>
