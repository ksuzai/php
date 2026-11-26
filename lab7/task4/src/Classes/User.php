<?php
declare(strict_types=1);

namespace App\Classes;

/**
 * Класс User описывает обычного пользователя.
 */
class User
{
    /**
     * @param string $name     Имя пользователя.
     * @param string $login    Логин пользователя.
     * @param string $password Пароль пользователя.
     */
    public function __construct(
        public string $name,
        public string $login,
        private string $password
    ) {}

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
     * Деструктор. Выводит сообщение об удалении пользователя.
     *
     * @return void
     */
    public function __destruct()
    {
        echo "Пользователь {$this->login} удален.<br>";
    }
}