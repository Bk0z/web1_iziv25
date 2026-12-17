<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Регистрация</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter+Tight:ital,wght@0,100..900;1,100..900&family=Inter:ital,opsz,wght@0;14..32,100..900;1,100..900&family=Petrona:ital,wght@0,100..900;1,100..900&family=Pixelify+Sans:wght@400..700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body class="body">
    <?php require 'header.html'; ?>
    <header>
        <div class="input0range">
        <h1>Авторизация</h1>
        </div>
    </header>
    <?php
    $host = 'localhost';
    $db = 'web1_iziv';
    $user = 'root'; 
    $pass = '';

    $mysqli = new mysqli($host, $user, $pass, $db);
    if ($mysqli->connect_error) {
        die("Ошибка подключения: " . $mysqli->connect_error);
    }

    if (isset($_POST['LOGIN'], $_POST['PASSWORD'])) {
        $l = $_POST['LOGIN'];
        $p = $_POST['PASSWORD'];

        $stmt = $mysqli->prepare('SELECT LOGIN FROM auth WHERE LOGIN = ? AND PASSWORD = ?');
        $stmt->bind_param('ss', $l, $p);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($account = $result->fetch_assoc()) {
            $_SESSION['login'] = $account['LOGIN'];
            echo "<p>Вход выполнен</p>";
            echo '<p><a href="publish_news.php">Опубликовать новость</a></p>';
        } else {
            echo "<p>Неверный логин или пароль</p>";
        }

        if ($result) {
            $result->close();
        }
    }

    $mysqli->close();
    ?>
    <?php
            ?>
    <?php require 'footer.html'; ?>
</body>
</html>
