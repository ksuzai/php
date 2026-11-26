<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';

$link = mysqli_connect(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);
if (!$link) {
    die('Ошибка подключения: ' . mysqli_connect_error());
}

mysqli_set_charset($link, DB_CHARSET);

/**
 * Очищает данные формы.
 *
 * @param mysqli $link Соединение с БД.
 * @param string $data Входные данные.
 * @return string Очищенные данные.
 */
function cleanInput(mysqli $link, string $data): string
{
    $data = trim($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return mysqli_real_escape_string($link, $data);
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = cleanInput($link, $_POST['name'] ?? '');
    $email = cleanInput($link, $_POST['email'] ?? '');
    $msg   = cleanInput($link, $_POST['msg'] ?? '');

    $query = "INSERT INTO msgs (name, email, msg) VALUES ('$name', '$email', '$msg')";
    mysqli_query($link, $query);

    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}


if (isset($_GET['del'])) {
    $delId = (int) $_GET['del'];

    if ($delId > 0) {
        $queryDelete = "DELETE FROM msgs WHERE id = $delId";
        mysqli_query($link, $queryDelete);
        
        header('Location: ' . $_SERVER['PHP_SELF']);
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Гостевая книга</title>
</head>
<body>

<h1>Гостевая книга</h1>

<form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
    Ваше имя:<br>
    <input type="text" name="name" required><br>
    Ваш E-mail:<br>
    <input type="email" name="email" required><br>
    Сообщение:<br>
    <textarea name="msg" cols="50" rows="5" required></textarea><br>
    <br>
    <input type="submit" value="Добавить!">
</form>

<hr>

<?php
$querySelect = "SELECT * FROM msgs ORDER BY id DESC";
$result = mysqli_query($link, $querySelect);

if ($result) {
    $count = mysqli_num_rows($result);
    echo "<p>Всего сообщений: {$count}</p>";

    while ($row = mysqli_fetch_assoc($result)) {
        echo "<div style='border:1px solid #ccc; margin:10px 0; padding:10px;'>";
        echo "<strong>" . $row['name'] . "</strong> (" . $row['email'] . ")<br>";
        echo "<p>" . $row['msg'] . "</p>";
        echo "<a href='?del=" . $row['id'] . "' onclick=\"return confirm('Удалить сообщение?');\">Удалить</a>";
        echo "</div>";
    }
}

mysqli_close($link);
?>

</body>
</html>