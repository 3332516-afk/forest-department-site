<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require_once '../includes/db.php';

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (
        !isset($_POST['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
    ) {
        $error = 'Ошибка проверки безопасности.';
    } else {

        $title = trim($_POST['title'] ?? '');
        $content = trim($_POST['content'] ?? '');
        $status = $_POST['status'] ?? 'draft';

        if ($title === '' || $content === '') {
            $error = 'Заполните все поля.';
        } elseif (!in_array($status, ['draft', 'published'], true)) {
            $error = 'Некорректный статус объявления.';
        } else {

            $stmt = $pdo->prepare(
                "INSERT INTO announcements (title, content, status)
                 VALUES (?, ?, ?)"
            );

            $stmt->execute([$title, $content, $status]);

            header('Location: announcements.php');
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
    <title>Добавить объявление</title>
    <style>
    html {
        background: #F3F5F3;
    }

    body {
        max-width: 700px;
        margin: 40px auto;
        padding: 30px;
        background: #FFFFFF;
        color: #333333;
        font-family: "Times New Roman", serif;
        font-size: 16px;
        border-radius: 8px;
        box-shadow: 0 3px 12px rgba(0, 0, 0, 0.1);
    }

    h1 {
        color: #245B3A;
        text-align: center;
    }

    input, textarea, select {
        width: 100%;
        padding: 12px;
        margin-top: 8px;
        border: 1px solid #999999;
        border-radius: 4px;
        box-sizing: border-box;
        font-family: inherit;
        font-size: 16px;
    }

    button {
        padding: 12px 22px;
        background: #245B3A;
        color: #FFFFFF;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        font-size: 16px;
    }

    button:hover {
        background: #3D7A50;
    }

    a {
        color: #245B3A;
    }

    @media (max-width: 600px) {
        body {
            margin: 15px;
            padding: 20px;
        }
    }
</style>
</head>

<body>

<h1>Добавить объявление</h1>

<p>
    <a href="announcements.php">Вернуться к объявлениям</a>
</p>

<?php if ($error !== ''): ?>
    <p style="color: red;">
        <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
    </p>
<?php endif; ?>

<form method="post" action="">

    <input
        type="hidden"
        name="csrf_token"
        value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>"
    >

    <p>
        <label for="title">Название объявления:</label><br>
        <input type="text" id="title" name="title" required>
    </p>

    <p>
        <label for="content">Текст объявления:</label><br>
        <textarea id="content" name="content" rows="8" required></textarea>
    </p>

    <p>
        <label for="status">Статус:</label><br>
        <select id="status" name="status">
            <option value="draft">Черновик</option>
            <option value="published">Опубликовано</option>
        </select>
    </p>

    <button type="submit">Сохранить объявление</button>

</form>

</body>
</html>