
<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$username = htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8');
$role = $_SESSION['role'];
$isAdmin = ($role === 'admin');
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Административная панель</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<main class="container">
    <h1>Административная панель</h1>

    <p>Здравствуйте, <?= $username ?>!</p>

    <p>
        Ваша роль:
        <?= $role === 'admin' ? 'Администратор' : 'Редактор' ?>
    </p>

    <h2>Управление сайтом</h2>

    <ul>
        <li><a href="posts.php">Управление публикациями</a></li>
        <li><a href="messages.php">Обращения пользователей</a></li>
        <li><a href="announcements.php">Управление объявлениями</a></li>

        <?php if ($isAdmin): ?>
            <li><a href="users.php">Управление пользователями</a></li>
        <?php endif; ?>
        <li><a href="../news.php">Просмотр новостей</a></li>
        <li><a href="../index.php">Перейти на главную страницу</a></li>
    </ul>

    <p><a href="logout.php">Выйти из системы</a></p>
</main>

</body>
</html>
