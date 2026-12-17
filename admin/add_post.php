
<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require_once '../includes/db.php';

$message = '';
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (
        !isset($_POST['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
    ) {
        $message = 'Ошибка проверки безопасности. Обновите страницу.';
    } else {

        $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $status = $_POST['status'] ?? 'draft';

    if ($title === '' || $content === '') {
        $message = 'Заполни название и текст публикации.';
    } elseif (!in_array($status, ['draft', 'published'], true)) {
        $message = 'Выбран недопустимый статус.';
    } else {
        $stmt = $pdo->prepare(
            "INSERT INTO posts (title, content, status, author_id)
             VALUES (?, ?, ?, ?)"
        );

        $stmt->execute([
            $title,
            $content,
            $status,
            $_SESSION['user_id']
        ]);

        header('Location: posts.php');
        exit;
    }
    }
}

function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Добавление публикации</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<main class="container">
    <h1>Добавление публикации</h1>

    <?php if ($message): ?>
        <p><?= h($message) ?></p>
    <?php endif; ?>

    <form method="POST">
        <input
    type="hidden"
    name="csrf_token"
    value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>"
>
        <p>
            <label for="title">Название публикации:</label><br>
            <input type="text" id="title" name="title"
                   maxlength="255" required>
        </p>

        <p>
            <label for="content">Текст публикации:</label><br>
            <textarea id="content" name="content"
                      rows="10" required></textarea>
        </p>

        <p>
            <label for="status">Статус публикации:</label><br>
            <select id="status" name="status">
                <option value="draft">Черновик</option>
                <option value="published">Опубликовано</option>
            </select>
        </p>

        <button type="submit">Сохранить публикацию</button>
    </form>

    <p><a href="posts.php">Вернуться к списку публикаций</a></p>
</main>

</body>
</html>
