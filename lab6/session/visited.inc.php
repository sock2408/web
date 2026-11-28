<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Выводит в цикле список всех посещённых пользователем страниц.
 *
 * @return void
 */
function renderVisitedPages(): void
{
    // Проверяем, существует ли массив в сессии и не пуст ли он
    if (!isset($_SESSION['visited_pages']) || empty($_SESSION['visited_pages'])) {
        echo '<p>Вы еще не посетили ни одной страницы.</p>';
        return;
    }

    echo '<h3>Список посещённых страниц:</h3>';
    echo '<ol>';
    
    // Выводим в цикле
    foreach ($_SESSION['visited_pages'] as $page) {
        echo '<li>' . htmlspecialchars($page, ENT_QUOTES, 'UTF-8') . '</li>';
    }
    
    echo '</ol>';
}

// Вызываем функцию для вывода
renderVisitedPages();
?>
