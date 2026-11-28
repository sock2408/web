<?php
declare(strict_types=1);

namespace App\Classes;

/**
 * Класс Суперпользователя, наследующий базовый класс User.
 */
class SuperUser extends User
{
    public string $role;

    /**
     * Конструктор класса SuperUser.
     *
     * @param string $name Имя пользователя.
     * @param string $login Логин.
     * @param string $password Пароль.
     * @param string $role Роль пользователя.
     */
    public function __construct(string $name, string $login, string $password, string $role)
    {
        // Вызов конструктора родительского класса
        parent::__construct($name, $login, $password);
        $this->role = $role;
    }

    /**
     * Переопределенный метод вывода информации о пользователе.
     *
     * @return void
     */
    public function showInfo(): void
    {
        parent::showInfo();
        echo "Роль: {$this->role}<br>";
    }
}
