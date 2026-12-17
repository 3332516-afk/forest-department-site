
<?php
session_start();

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require_once '../includes/db.php';

$stmt = $pdo->query(
    "SELECT posts.id, posts.title, posts.status,
            posts.created_at, users.username
     FROM posts
     JOIN users ON posts.author_id = users.id
     ORDER BY posts.created_at DESC"
);

$posts = $stmt->fetchAll();

function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Управление публикациями</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<main class="container">
    <h1>Управление публикациями</h1>

    <p>
        Пользователь: <?= h($_SESSION['username']) ?>
    </p>

    <p>
        <a href="index.php">Вернуться в панель управления</a>
    </p>

    <p>
        <a href="add_post.php">Добавить публикацию</a>
    </p>

    <h2>Список публикаций</h2>

    <?php if (count($posts) > 0): ?>

        <table border="1" cellpadding="10">
            <tr>
                <th>ID</th>
                <th>Название</th>
                <th>Автор</th>
                <th>Статус</th>
                <th>Дата создания</th>
                <th>Действия</th>
            </tr>

            <?php foreach ($posts as $post): ?>
                <tr>
                    <td><?= h($post['id']) ?></td>
                    <td><?= h($post['title']) ?></td>
                    <td><?= h($post['username']) ?></td>
                    <td>
                        <?= $post['status'] === 'published'
                            ? 'Опубликовано'
                            : 'Черновик' ?>
                    </td>
                    <td><?= h($post['created_at']) ?></td>
                    <td>
                        <a href="edit_post.php?id=<?= h($post['id']) ?>">
                           Редактировать
                        </a>

                        <form method="POST" action="delete_post.php"
                              onsubmit="return confirm('Точно удалить эту публикацию?');">

                            <input type="hidden" name="csrf_token"
                                   value="<?= h($_SESSION['csrf_token']) ?>">
                             <input type="hidden" name="id"
                                   value="<?= h($post['id']) ?>">

                            <button type="submit">Удалить</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>

    <?php else: ?>

        <p>Публикаций пока нет.</p>

    <?php endif; ?>

</main>

</body>
</html>
