<?php
declare(strict_types=1);

use App\Classes\User;
use App\Classes\SuperUser;

/**
 * Автоматическая загрузка классов из пространства имён App\Classes.
 *
 * @param string $className Имя запрашиваемого класса.
 * @return void
 */
spl_autoload_register(function (string $className): void {
    $prefix = 'App\\Classes\\';
    $baseDir = __DIR__ . '/src/Classes/';

    $len = strlen($prefix);
    if (strncmp($className, $prefix, $len) !== 0) {
        return;
    }

    $relativeClass = substr($className, $len);
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';

    if (file_exists($file)) {
        require $file;
    }
});

$user1 = new User('Иван', 'ivan', 'pass1');
$user2 = new User('Пётр', 'petr', 'pass2');
$user3 = new User('Анна', 'anna', 'pass3');

$user1->showInfo();
$user2->showInfo();
$user3->showInfo();

$user = new SuperUser('Админ', 'admin', 'rootpass', 'administrator');
$user->showInfo();