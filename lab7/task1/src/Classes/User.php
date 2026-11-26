<?php
declare(strict_types=1);

/**
 * Класс User описывает обычного пользователя.
 */
class User
{
    /**
     * @var string Имя пользователя.
     */
    public string $name;

    /**
     * @var string Логин пользователя.
     */
    public string $login;

    /**
     * @var string Пароль пользователя. 
     * (Временно public, чтобы можно было задать извне, как в задании).
     */
    public string $password;

    /**
     * Выводит информацию о пользователе.
     *
     * @return void
     */
    public function showInfo(): void
    {
        echo "Имя: {$this->name}, Логин: {$this->login}<br>";
    }
}