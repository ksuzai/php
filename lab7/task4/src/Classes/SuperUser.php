<?php
declare(strict_types=1);

namespace App\Classes;

require_once __DIR__ . '/User.php';

/**
 * Класс SuperUser описывает суперпользователя с ролью.
 */
class SuperUser extends User
{
    /**
     * @var string Роль суперпользователя.
     */
    public string $role;

    /**
     * @param string $name     Имя пользователя.
     * @param string $login    Логин пользователя.
     * @param string $password Пароль пользователя.
     * @param string $role     Роль пользователя.
     */
    public function __construct(
        string $name,
        string $login,
        string $password,
        string $role
    ) {
        parent::__construct($name, $login, $password);
        $this->role = $role;
    }

    /**
     * Выводит информацию о суперпользователе.
     *
     * @return void
     */
    public function showInfo(): void
    {
        parent::showInfo();
        echo "Роль: {$this->role}<br>";
    }
}