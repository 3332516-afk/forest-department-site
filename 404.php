
<?php
$pageTitle = 'Страница не найдена';
include 'includes/header.php';
?>

<main class="container error-page">

    <div class="error-number">404</div>

    <h1>Страница не найдена</h1>

    <p>
        К сожалению, запрашиваемая страница не существует,
        была перемещена или её адрес указан неправильно.
    </p>

    <p>
        Вы можете вернуться на главную страницу
        или воспользоваться картой сайта.
    </p>

    <div class="error-links">
        <a href="index.php" class="home-button">Вернуться на главную</a>
        <a href="sitemap.php">Открыть карту сайта</a>
    </div>

</main>

<?php include 'includes/footer.php'; ?>
