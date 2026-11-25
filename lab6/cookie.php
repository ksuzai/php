<?php
declare(strict_types=1);

/**
 * Инициализирует счётчик посещений.
 * Если в cookie есть значение 'visits', приводит его к int,
 * иначе начинает с 0. Затем увеличивает счётчик на 1.
 *
 * @return int Актуальное количество посещений.
 */
function getVisitsCount(): int
{
    $visits = 0;
    if (isset($_COOKIE['visits'])) {
        $visits = (int) $_COOKIE['visits'];
    }
    return ++$visits;
}

/**
 * Возвращает отфильтрованное значение последнего посещения из cookie.
 * Использует trim() и htmlspecialchars() для безопасности.
 *
 * @return string Дата последнего посещения или пустая строка.
 */
function getLastVisit(): string
{
    if (isset($_COOKIE['last_visit'])) {
        return htmlspecialchars(trim((string) $_COOKIE['last_visit']), ENT_QUOTES, 'UTF-8');
    }
    return '';
}

/**
 * Устанавливает cookie 'visits' и 'last_visit' сроком на 1 сутки.
 * Для даты используется текущее время через date().
 *
 * @param int $visits Количество посещений.
 * @return void
 */
function setVisitCookies(int $visits): void
{
    $expire = time() + 86400; // 1 сутки = 86400 секунд
    setcookie('visits', (string) $visits, $expire, '/');
    setcookie('last_visit', date('d-m-Y H:i:s'), $expire, '/');
}

$visits    = getVisitsCount();
$lastVisit = getLastVisit();

setVisitCookies($visits);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Последний визит</title>
</head>
<body>
<h1>Последний визит</h1>

<?php
/**
 * Выводит информацию о количестве посещений и дате последнего визита.
 *
 * @param int    $visits    Количество посещений.
 * @param string $lastVisit Дата последнего посещения.
 * @return void
 */
function renderVisitInfo(int $visits, string $lastVisit): void
{
    if ($lastVisit === '') {
        echo '<p>Добро пожаловать!</p>';
    } else {
        echo '<p>Вы зашли на страницу ' . $visits . ' раз</p>';
        echo '<p>Последнее посещение: ' . $lastVisit . '</p>';
    }
}

renderVisitInfo($visits, $lastVisit);
?>

</body>
</html>