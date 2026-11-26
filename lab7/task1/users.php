<?php
declare(strict_types=1);

require __DIR__ . '/src/Classes/User.php';

$user1 = new User();
$user1->name = 'Иван';
$user1->login = 'ivan';
$user1->password = 'pass1';

$user2 = new User();
$user2->name = 'Пётр';
$user2->login = 'petr';
$user2->password = 'pass2';

$user3 = new User();
$user3->name = 'Анна';
$user3->login = 'anna';
$user3->password = 'pass3';

$user1->showInfo();
$user2->showInfo();
$user3->showInfo();