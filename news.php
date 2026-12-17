<?php
session_start();
require 'db.php';

$news = $mysqli->query('SELECT author, published_at, title, body FROM news ORDER BY published_at DESC, id DESC');
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Новости</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="body">
    <?php require 'header.html'; ?>
    <main>
        <h1>Новости</h1>
        <?php if (isset($_SESSION['login'])): ?>
            <p><a href="publish_news.php">Опубликовать новость</a></p>
        <?php endif; ?>
        <?php if ($news->num_rows === 0): ?>
            <p>Новостей пока нет.</p>
        <?php endif; ?>
        <?php while ($item = $news->fetch_assoc()): ?>
            <article>
                <h2><?= htmlspecialchars($item['title']) ?></h2>
                <p><?= htmlspecialchars($item['author']) ?> · <?= $item['published_at'] ?></p>
                <p><?= nl2br(htmlspecialchars($item['body'])) ?></p>
            </article>
        <?php endwhile; ?>
    </main>
    <?php require 'footer.html'; ?>
</body>
</html>
