<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require_once '../includes/db.php';
// Создаём защитный токен
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Обработка удаления объявления
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (
        !isset($_POST['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
    ) {
        exit('Ошибка проверки безопасности.');
    }

    $id = filter_var(
        $_POST['announcement_id'] ?? '',
        FILTER_VALIDATE_INT
    );

    if ($id === false || $id === null || $id <= 0) {
        exit('Некорректный номер объявления.');
    }

    $stmt = $pdo->prepare(
        "DELETE FROM announcements WHERE id = ?"
    );

    $stmt->execute([$id]);

    header('Location: announcements.php');
    exit;
}

$stmt = $pdo->query(
    "SELECT id, title, content, status, created_at
     FROM announcements
     ORDER BY created_at DESC"
);

$announcements = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Управление объявлениями</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #F3F5F3;
            color: #333333;
            margin: 0;
            padding: 25px;
        }

        .container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 25px;
            background: #FFFFFF;
            border-radius: 8px;
        }

        h1, h2 {
            color: #245B3A;
        }

        .announcement-card {
            padding: 20px;
            margin-bottom: 20px;
            border: 1px solid #D5E2D5;
            border-left: 5px solid #3D7A50;
            border-radius: 5px;
        }

        .status {
            font-weight: bold;
        }

        a {
            color: #245B3A;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Управление объявлениями</h1>

    <p>
        <a href="index.php">Вернуться в панель управления</a>
    </p>

    <p>
        <a href="add_announcement.php">Добавить объявление</a>
    </p>

    <?php if (count($announcements) > 0): ?>

        <?php foreach ($announcements as $item): ?>

            <div class="announcement-card">

                <h2>
                    <?= htmlspecialchars($item['title'], ENT_QUOTES, 'UTF-8') ?>
                </h2>

                <p>
                    <?= nl2br(htmlspecialchars($item['content'], ENT_QUOTES, 'UTF-8')) ?>
                </p>

                <p class="status">
                    Статус:
                    <?= htmlspecialchars($item['status'], ENT_QUOTES, 'UTF-8') ?>
                </p>

                <p>
                    Дата создания:
                    <?= htmlspecialchars($item['created_at'], ENT_QUOTES, 'UTF-8') ?>
                </p>

                <p>
                    <a href="edit_announcement.php?id=<?= (int)$item['id'] ?>">
                       Редактировать объявление
                    </a>
</p>

<form method="post" action="announcements.php"
      onsubmit="return confirm('Вы действительно хотите удалить это объявление?');">

    <input
        type="hidden"
        name="csrf_token"
        value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>"
    >

    <input
        type="hidden"
        name="announcement_id"
        value="<?= (int)$item['id'] ?>"
    >

    <button type="submit">Удалить объявление</button>

</form>

            </div>

        <?php endforeach; ?>

    <?php else: ?>

        <p>Объявлений пока нет.</p>

    <?php endif; ?>

</div>

</body>
</html>