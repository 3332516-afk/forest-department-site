<?php
session_start();

// Проверяем авторизацию
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Создавать пользователей может только администратор
if ($_SESSION['role'] !== 'admin') {
    exit('Доступ запрещён. Только администратор может создавать пользователей.');
}

require_once '../includes/db.php';

$error = '';
$success = '';
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (
        !isset($_POST['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
    ) {
        $error = 'Ошибка проверки безопасности. Обновите страницу.';
    } else {

        $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    // Проверяем заполнение полей
    if ($username === '' || $password === '') {
        $error = 'Заполните все поля.';
    } elseif (strlen($password) < 12) {
        $error = 'Пароль должен содержать не менее 12 символов.';
    } elseif (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
        $error = 'Логин может содержать только латинские буквы, цифры и знак подчёркивания.';
    } else {

        // Проверяем, существует ли такой логин
        $stmt = $pdo->prepare(
            "SELECT id FROM users WHERE username = ?"
        );
        $stmt->execute([$username]);

        if ($stmt->fetch()) {
            $error = 'Пользователь с таким логином уже существует.';
        } else {

            // Создаём пользователя с ролью редактора
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare(
                "INSERT INTO users (username, password, role)
                 VALUES (?, ?, 'editor')"
            );

            $stmt->execute([$username, $passwordHash]);

            $success = 'Редактор успешно создан.';
        }
    }
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Добавление редактора</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<main class="container">

    <h1>Добавление редактора</h1>

    <p>
        <a href="users.php">Вернуться к списку пользователей</a>
    </p>

    <?php if ($error !== ''): ?>
        <p><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <?php if ($success !== ''): ?>
        <p><?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <form method="POST" action="">
        <input
    type="hidden"
    name="csrf_token"
    value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>"
>

        <p>
            <label for="username">Логин:</label><br>
            <input type="text" id="username" name="username"
                   required>
        </p>

        <p>
            <label for="password">Пароль (не менее 12 символов):</label><br>
            <input type="password" id="password" name="password"
                   minlength="12" required>
        </p>

        <button type="submit">Создать редактора</button>

    </form>

</main>

</body>
</html>