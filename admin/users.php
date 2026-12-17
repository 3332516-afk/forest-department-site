<?php
session_start();

// Проверяем, выполнен ли вход
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Проверяем, является ли пользователь администратором
if ($_SESSION['role'] !== 'admin') {
    exit('Доступ запрещён. Эта страница доступна только администратору.');
}

require_once '../includes/db.php';

// Получаем список пользователей
$stmt = $pdo->query(
    "SELECT id, username, role, created_at
     FROM users
     ORDER BY id ASC"
);

$users = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Управление пользователями</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<main class="container">

    <h1>Управление пользователями</h1>

    <p>
        <a href="index.php">Вернуться в панель управления</a>
    </p>

    <h2>Список пользователей</h2>
    
    <p>
    <a href="add_user.php">Добавить редактора</a>
    </p>

    <?php if (count($users) > 0): ?>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Логин</th>
                    <th>Роль</th>
                    <th>Дата создания</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?= htmlspecialchars($user['id']) ?></td>
                        <td><?= htmlspecialchars($user['username']) ?></td>
                        <td>
                            <?= $user['role'] === 'admin'
                                ? 'Администратор'
                                : 'Редактор' ?>
                        </td>
                        <td><?= htmlspecialchars($user['created_at']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

    <?php else: ?>

        <p>Пользователи пока не добавлены.</p>

    <?php endif; ?>

</main>

</body>
</html>