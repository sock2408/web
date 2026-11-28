<?php
declare(strict_types=1);

// Убедимся, что сессия открыта (на случай прямого вызова)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Сохраняет информацию о посещенной странице в сессии.
 *
 * @param string $pageName Имя текущей страницы.
 * @return void
 */
function saveVisitedPage(string $pageName): void
{
    // Создаем массив в сессии, если его еще нет
    if (!isset($_SESSION['visited_pages'])) {
        $_SESSION['visited_pages'] = [];
    }
    
    // Добавляем текущую страницу в массив
    $_SESSION['visited_pages'][] = $pageName;
}

// Получаем имя текущего файла и сохраняем его
saveVisitedPage(basename($_SERVER['PHP_SELF']));
?>
