<?php
session_start();

if (!isset($_SESSION['login'])) {
    header('Location: auth_login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require 'db.php';

    $stmt = $mysqli->prepare('INSERT INTO news (author, title, body) VALUES (?, ?, ?)');
    $stmt->bind_param('sss', $_SESSION['login'], $_POST['title'], $_POST['body']);
    $stmt->execute();

    header('Location: news.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Публикация новости</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="body">
    <?php require 'header.html'; ?>
    <main>
        <h1>Публикация новости</h1>
        <form class="inputBorderForm" method="post">
            <label for="title">Заголовок</label>
            <input class="input0range" type="text" name="title" id="title" maxlength="255" required>
            <label for="body">Текст новости</label>
            <textarea class="input0range" name="body" id="body" rows="6" required></textarea>
            <input type="submit" value="Опубликовать">
        </form>
    </main>
    <?php require 'footer.html'; ?>
</body>
</html>
