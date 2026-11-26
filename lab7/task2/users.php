<?php
declare(strict_types=1);

require __DIR__ . '/src/Classes/User.php';

$user1 = new User('Иван', 'ivan', 'pass1');
$user2 = new User('Пётр', 'petr', 'pass2');
$user3 = new User('Анна', 'anna', 'pass3');

$user1->showInfo();
$user2->showInfo();
$user3->showInfo();