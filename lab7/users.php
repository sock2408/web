<?php
declare(strict_types=1);

// Используем пространства имен
use App\Classes\User;
use App\Classes\SuperUser;

// Реализация автозагрузки классов
spl_autoload_register(function (string $className): void {
    $prefix = 'App\\';
    $baseDir = __DIR__ . '/src/';

    // Проверяем, что класс принадлежит пространству имен App
    $len = strlen($prefix);
    if (strncmp($prefix, $className, $len) !== 0) {
        return;
    }

    $relativeClass = substr($className, $len);
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';

    if (file_exists($file)) {
        require $file;
    }
});

// Создание объектов
$user1 = new User('Иван', 'ivan_ivanov', 'pass123');
$user2 = new User('Петр', 'petr_petrov', 'qwerty');
$superUser = new SuperUser('Админ', 'admin_root', 'admin123', 'Главный администратор');

echo "<h2>Информация о пользователях:</h2>";
$user1->showInfo();
$user2->showInfo();
$superUser->showInfo();

echo "<hr><h3>Принудительное удаление объектов (срабатывают деструкторы):</h3>";
// Принудительно удаляем объекты, чтобы деструкторы сработали прямо сейчас, а не в конце скрипта
unset($user1);
unset($user2);
unset($superUser);
