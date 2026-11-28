<?php
declare(strict_types=1);

/**
 * Форматирует и очищает строку с датой последнего посещения.
 *
 * @param string|null $cookieDate Значение из cookie.
 * @return string Отформатированная дата.
 */
function getFormattedDate(?string $cookieDate): string
{
    if ($cookieDate === null) {
        return date('d-m-Y H:i:s'); // Если cookie нет, ставим текущее время
    }
    // Очищаем данные, полученные из куки
    return htmlspecialchars(trim($cookieDate), ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Последний визит</title>
</head>
<body>

<h1>Последний визит</h1>

<?php
// 1. Инициализируем переменную для подсчета посещений
$visits = isset($_COOKIE['visits']) ? (int)$_COOKIE['visits'] : 0;

// 2. Наращиваем счетчик
$visits++;

// 3. Инициализируем переменную для последнего посещения и фильтруем данные из cookie
$lastVisit = getFormattedDate($_COOKIE['last_visit'] ?? null);

// Текущее время для записи в новую куку
$currentDate = date('d-m-Y H:i:s');

// 4. Устанавливаем куки на 1 сутки (86400 секунд)
setcookie('visits', (string)$visits, time() + 86400, '/');
setcookie('last_visit', $currentDate, time() + 86400, '/');

// ЗАДАНИЕ 2: Выводим информацию
if ($visits === 1) {
    echo "<p><strong>Добро пожаловать!</strong></p>";
} else {
    echo "<p>Вы зашли на страницу <strong>{$visits}</strong> раз(а).</p>";
}
echo "<p>Последнее посещение: <strong>{$lastVisit}</strong></p>";
?>

</body>
</html>
