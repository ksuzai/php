<?php
declare(strict_types=1);

/**
 * Сохраняет путь текущей страницы в сессионный массив посещённых страниц.
 * Если массив ещё не создан — инициализирует его.
 *
 * @return void
 */
function saveVisitedPage(): void
{
    if (!isset($_SESSION['visited_pages']) || !is_array($_SESSION['visited_pages'])) {
        $_SESSION['visited_pages'] = [];
    }
    $_SESSION['visited_pages'][] = $_SERVER['REQUEST_URI'];
}

saveVisitedPage();
?>