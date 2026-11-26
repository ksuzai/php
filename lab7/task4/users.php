<?php
declare(strict_types=1);

require __DIR__ . '/src/Classes/User.php';
require __DIR__ . '/src/Classes/SuperUser.php';

use App\Classes\User;
use App\Classes\SuperUser;

$user1 = new User('Иван', 'ivan', 'pass1');
$user2 = new User('Пётр', 'petr', 'pass2');
$user3 = new User('Анна', 'anna', 'pass3');

$user1->showInfo();
$user2->showInfo();
$user3->showInfo();

$user = new SuperUser('Админ', 'admin', 'rootpass', 'administrator');
$user->showInfo();