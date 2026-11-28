<?php
declare(strict_types=1);

namespace App\Classes;

/**
 * Базовый класс, описывающий пользователя.
 */
class User
{
    public string $name;
    public string $login;
    private string $password;

    /**
     * Конструктор класса User.
     *
     * @param string $name Имя пользователя.
     * @param string $login Логин.
     * @param string $password Пароль.
     */
    public function __construct(string $name, string $login, string $password)
    {
        $this->name = $name;
        $this->login = $login;
        $this->password = $password;
    }

    /**
     * Выводит информацию о пользователе.
     *
     * @return void
     */
    public function showInfo(): void
    {
        echo "Имя: {$this->name}, Логин: {$this->login}<br>";
    }

    /**
     * Деструктор класса User. Выводит сообщение об удалении.
     */
    public function __destruct()
    {
        echo "Пользователь {$this->login} удален.<br>";
    }
}
