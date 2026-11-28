<?php
$id = strtolower(strip_tags(trim($_GET['id'] ?? '')));
$title = 'Сайт нашей школы';

switch($id){
    case 'contact':
        $title = 'Контакты';
        break;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title><?=$title?></title>
</head>
<body>
    <nav>
        <a href="index.php">Главная</a> | 
        <a href="index.php?id=contact">Контакты</a> | 
        <a href="calculator.php">Калькулятор</a>
    </nav>
    
    <!-- Область основного контента -->
    <main>
        <?php
        if ($id === 'contact') {
            include 'contact.php';
        } else {
            echo "<h1>Добро пожаловать на главную страницу!</h1>";
        }
        ?>
    </main>
</body>
</html>
