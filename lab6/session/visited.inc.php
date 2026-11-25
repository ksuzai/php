<?php
declare(strict_types=1);

/**
 * Выводит список всех посещённых пользователем страниц.
 * Проверяет наличие массива в сессии и проходит по нему циклом.
 *
 * @return void
 */
function renderVisitedPages(): void
{
    echo '<h2>Список посещённых страниц</h2>';
    echo '<ul>';

    if (isset($_SESSION['visited_pages']) && is_array($_SESSION['visited_pages'])) {
        foreach ($_SESSION['visited_pages'] as $page) {
            echo '<li>' . htmlspecialchars((string) $page, ENT_QUOTES, 'UTF-8') . '</li>';
        }
    } else {
        echo '<li>Пока нет посещённых страниц</li>';
    }

    echo '</ul>';
}

renderVisitedPages();
?>