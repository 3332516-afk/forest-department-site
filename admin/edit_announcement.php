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

$id = filter_var(
    $_GET['id'] ?? $_POST['id'] ?? '',
    FILTER_VALIDATE_INT
);

if ($id === false || $id === null || $id <= 0) {
    header('Location: announcements.php');
    exit;
}

// Получаем объявление из базы данных
$stmt = $pdo->prepare(
    "SELECT * FROM announcements WHERE id = ?"
);
$stmt->execute([$id]);

$announcement = $stmt->fetch();

if (!$announcement) {
    exit('Объявление не найдено.');
}

// Обработка сохранения изменений
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (
        !isset($_POST['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
    ) {
        $error = 'Ошибка проверки безопасности.';
    } else {

        $title = trim($_POST['title'] ?? '');
        $content = trim($_POST['content'] ?? '');
        $status = $_POST['status'] ?? '';

        if ($title === '' || $content === '') {
            $error = 'Заполните все поля.';
        } elseif (!in_array($status, ['draft', 'published'], true)) {
            $error = 'Некорректный статус объявления.';
        } else {

            $stmt = $pdo->prepare(
                "UPDATE announcements
                 SET title = ?, content = ?, status = ?
                 WHERE id = ?"
            );

            $stmt->execute([$title, $content, $status, $id]);

            header('Location: announcements.php');
            exit;
        }
    }

    // Сохраняем введённые данные при ошибке
    $announcement['title'] = $title;
    $announcement['content'] = $content;
    $announcement['status'] = $status;
}
?>

<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Редактировать объявление</title>

    <style>
        body {
            max-width: 700px;
            margin: 40px auto;
            padding: 30px;
            background: #F3F5F3;
            color: #333333;
            font-family: "Times New Roman", serif;
            font-size: 16px;
        }

        .container {
            background: #FFFFFF;
            padding: 30px;
            border-radius: 8px;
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

        a {
            color: #245B3A;
        }

        .error {
            color: red;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Редактировать объявление</h1>

    <p>
        <a href="announcements.php">Вернуться к объявлениям</a>
    </p>

    <?php if ($error !== ''): ?>
        <p class="error">
            <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
        </p>
    <?php endif; ?>

    <form method="post" action="">

        <input type="hidden" name="id" value="<?= (int)$id ?>">

        <input
            type="hidden"
            name="csrf_token"
            value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>"
        >

        <p>
            <label for="title">Название объявления:</label>
            <input
                type="text"
                id="title"
                name="title"
                value="<?= htmlspecialchars($announcement['title'], ENT_QUOTES, 'UTF-8') ?>"
                required
            >
        </p>

        <p>
            <label for="content">Текст объявления:</label>
            <textarea
                id="content"
                name="content"
                rows="8"
                required
            ><?= htmlspecialchars($announcement['content'], ENT_QUOTES, 'UTF-8') ?></textarea>
        </p>

        <p>
            <label for="status">Статус:</label>
            <select id="status" name="status">
                <option value="draft"
                    <?= $announcement['status'] === 'draft' ? 'selected' : '' ?>>
                    Черновик
                </option>

                <option value="published"
                    <?= $announcement['status'] === 'published' ? 'selected' : '' ?>>
                    Опубликовано
                </option>
            </select>
        </p>

        <button type="submit">Сохранить изменения</button>

    </form>

</div>

</body>
</html>