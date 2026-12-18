
<?php

session_start();

require_once __DIR__ . '/includes/db.php';

$pageTitle = 'Контакты и обращения';

$error = '';
$success = '';

if (isset($_SESSION['success'])) {
    $success = $_SESSION['success'];
    unset($_SESSION['success']);
}

// Создание CSRF-токена
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Значения полей формы
$name = '';
$email = '';
$subject = '';
$message = '';

// Обработка отправки формы
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $submittedToken = $_POST['csrf_token'] ?? '';

    if (
        !is_string($submittedToken) ||
        !hash_equals($_SESSION['csrf_token'], $submittedToken)
    ) {
        $error = 'Ошибка проверки безопасности. Обновите страницу и попробуйте снова.';

    } else {

        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $subject = trim($_POST['subject'] ?? '');
        $message = trim($_POST['message'] ?? '');

        if (
            $name === '' ||
            $email === '' ||
            $subject === '' ||
            $message === ''
        ) {
            $error = 'Заполните все поля формы.';

        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Введите корректный адрес электронной почты.';

        } else {

            try {

                $stmt = $pdo->prepare(
                    "INSERT INTO messages (name, email, subject, message)
                     VALUES (?, ?, ?, ?)"
                );

                $stmt->execute([
                    $name,
                    $email,
                    $subject,
                    $message
                ]);

                $_SESSION['success'] = 'Ваше сообщение успешно отправлено!';

                unset($_SESSION['csrf_token']);

                header('Location: contacts.php');
                exit;

            } catch (PDOException $e) {

                error_log($e->getMessage());

                $error = 'Не удалось отправить сообщение. Попробуйте позже.';
            }
        }
    }
}

include __DIR__ . '/includes/header.php';

?>

<?php if ($success !== ''): ?>

    <div class="popup-overlay" id="successPopup">

        <div class="popup-window">

            <div class="popup-icon">✓</div>

            <h2>Сообщение отправлено!</h2>

            <p>
                Ваше обращение успешно сохранено.
            </p>

            <button
                type="button"
                onclick="closePopup()"
            >
                Закрыть
            </button>

        </div>

    </div>

<?php endif; ?>


<main class="container">

    <h1>Контакты и обращения</h1>

    <p>
        В этом разделе посетители могут ознакомиться
        с информацией о способах связи и направить
        сообщение через форму обратной связи.
    </p>


    <h2>Контактная информация</h2>

    <div class="contact-info">

        <p>
            <strong>Тема проекта:</strong>
            лесное хозяйство Краснодарского края
        </p>

        <p>
            <strong>Назначение:</strong>
            информационный учебный ресурс
        </p>

        <p>
            <strong>Регион:</strong>
            Краснодарский край
        </p>

        <p>
            <strong>Электронная почта:</strong>
            контактные данные уточняются
        </p>

    </div>


    <h2>Форма обратной связи</h2>

    <?php if ($error !== ''): ?>

        <p class="notice" role="alert">
            <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
        </p>

    <?php endif; ?>


    <form
        class="feedback-form"
        action="contacts.php"
        method="post"
    >

        <input
            type="hidden"
            name="csrf_token"
            value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>"
        >

        <label for="name">Ваше имя:</label>

        <input
            type="text"
            id="name"
            name="name"
            value="<?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>"
            maxlength="150"
            required
        >


        <label for="email">Электронная почта:</label>

        <input
            type="email"
            id="email"
            name="email"
            value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>"
            maxlength="255"
            required
        >


        <label for="subject">Тема обращения:</label>

        <input
            type="text"
            id="subject"
            name="subject"
            value="<?= htmlspecialchars($subject, ENT_QUOTES, 'UTF-8') ?>"
            maxlength="255"
            required
        >


        <label for="message">Текст сообщения:</label>

        <textarea
            id="message"
            name="message"
            rows="6"
            required
        ><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></textarea>


        <button type="submit">
            Отправить сообщение
        </button>

    </form>


    <p class="notice">
        Учебный проект. Не является официальным сайтом
        органа государственной власти.
    </p>

</main>


<?php include __DIR__ . '/includes/footer.php'; ?>

