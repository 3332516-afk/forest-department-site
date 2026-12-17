<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require_once '../includes/db.php';
// Создание CSRF-токена
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Обработка отметки обращения как прочитанного
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (
        !isset($_POST['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
    ) {
        exit('Ошибка проверки безопасности.');
    }

    $messageId = filter_var(
        $_POST['message_id'] ?? '',
        FILTER_VALIDATE_INT
    );

    if ($messageId === false || $messageId === null || $messageId <= 0) {
        exit('Некорректный номер обращения.');
    }

    $stmt = $pdo->prepare(
        "UPDATE messages SET status = 'read' WHERE id = ?"
    );

    $stmt->execute([$messageId]);

    header('Location: messages.php');
    exit;
}

$stmt = $pdo->query(
    "SELECT id, name, email, subject, message, status, created_at
     FROM messages
     ORDER BY created_at DESC"
);

$messages = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Обращения пользователей</title>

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
            background: #FFFFFF;
            padding: 25px;
            border-radius: 8px;
        }

        h1 {
            color: #245B3A;
        }

        .message-card {
            border: 1px solid #D5E2D5;
            border-left: 5px solid #3D7A50;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 5px;
        }

        .message-card p {
            overflow-wrap: anywhere;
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

    <h1>Обращения пользователей</h1>

    <p>
        <a href="index.php">Вернуться в панель управления</a>
    </p>

    <?php if (count($messages) > 0): ?>

        <?php foreach ($messages as $item): ?>

            <div class="message-card">

                <h2>
                    <?= htmlspecialchars($item['subject'], ENT_QUOTES, 'UTF-8') ?>
                </h2>

                <p>
                    <strong>Имя:</strong>
                    <?= htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8') ?>
                </p>

                <p>
                    <strong>Email:</strong>
                    <?= htmlspecialchars($item['email'], ENT_QUOTES, 'UTF-8') ?>
                </p>

                <p>
                    <strong>Сообщение:</strong><br>
                    <?= nl2br(htmlspecialchars($item['message'], ENT_QUOTES, 'UTF-8')) ?>
                </p>

                <p>
                    <strong>Дата:</strong>
                    <?= htmlspecialchars($item['created_at'], ENT_QUOTES, 'UTF-8') ?>
                </p>

                <p class="status">
                    Статус:
                    <?= htmlspecialchars($item['status'], ENT_QUOTES, 'UTF-8') ?>
                </p>
                <?php if ($item['status'] === 'new'): ?>

    <form method="post" action="messages.php">

        <input
            type="hidden"
            name="csrf_token"
            value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>"
        >

        <input
            type="hidden"
            name="message_id"
            value="<?= (int)$item['id'] ?>"
        >

        <button type="submit">Отметить как прочитанное</button>

    </form>

<?php endif; ?>

            </div>

        <?php endforeach; ?>

    <?php else: ?>

        <p>Обращений пока нет.</p>

    <?php endif; ?>

</div>

</body>
</html>