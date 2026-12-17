
<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require_once '../includes/db.php';

function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    exit('Не указан номер публикации.');
}

$stmt = $pdo->prepare("SELECT * FROM posts WHERE id = ?");
$stmt->execute([$id]);
$post = $stmt->fetch();

if (!$post) {
    exit('Публикация не найдена.');
}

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
        $message = 'Недопустимый статус.';
    } else {
        $stmt = $pdo->prepare(
            "UPDATE posts
             SET title = ?, content = ?, status = ?
             WHERE id = ?"
        );

        $stmt->execute([$title, $content, $status, $id]);

        header('Location: posts.php');
        exit;
    }
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Редактирование публикации</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<main class="container">
    <h1>Редактирование публикации</h1>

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
            <input
                type="text"
                id="title"
                name="title"
                maxlength="255"
                value="<?= h($_POST['title'] ?? $post['title']) ?>"
                required
            >
        </p>

        <p>
            <label for="content">Текст публикации:</label><br>
            <textarea id="content" name="content" rows="10" required><?= h($_POST['content'] ?? $post['content']) ?></textarea>
        </p>

        <p>
            <label for="status">Статус:</label><br>
            <select id="status" name="status">
                <option value="draft"
                    <?= ($_POST['status'] ?? $post['status']) === 'draft' ? 'selected' : '' ?>>
                    Черновик
                </option>

                <option value="published"
                    <?= ($_POST['status'] ?? $post['status']) === 'published' ? 'selected' : '' ?>>
                    Опубликовано
                </option>
            </select>
        </p>

        <button type="submit">Сохранить изменения</button>
    </form>

    <p><a href="posts.php">Вернуться к списку публикаций</a></p>
</main>

</body>
</html>
