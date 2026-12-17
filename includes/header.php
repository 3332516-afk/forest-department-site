
<?php

if (!isset($pageTitle)) {
    $pageTitle = 'Главная';
}

// Автоматическое определение корневого адреса сайта
$projectRoot = realpath(__DIR__ . '/..');
$documentRoot = realpath($_SERVER['DOCUMENT_ROOT'] ?? '');

$baseUrl = '';

if ($projectRoot !== false && $documentRoot !== false) {

    $projectRoot = str_replace('\\', '/', $projectRoot);
    $documentRoot = rtrim(str_replace('\\', '/', $documentRoot), '/');

    if ($projectRoot === $documentRoot) {
        $baseUrl = '';
    } elseif (strpos($projectRoot, $documentRoot . '/') === 0) {
        $baseUrl = substr($projectRoot, strlen($documentRoot));
    }
}

$baseUrl = rtrim($baseUrl, '/');

$baseUrlHtml = htmlspecialchars(
    $baseUrl,
    ENT_QUOTES,
    'UTF-8'
);
?>

<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        <?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?>
        | Департамент лесного хозяйства Краснодарского края
    </title>

    <link
        rel="stylesheet"
        href="<?= $baseUrlHtml ?>/assets/css/style.css"
    >
</head>

<body>

<header class="header">

    <div class="header-container">

        <div class="site-title">
            Департамент лесного хозяйства Краснодарского края
        </div>

    </div>

    <div class="accessibility-control">

        <button
            type="button"
            id="accessibility-toggle"
        >
            Версия для слабовидящих
        </button>

    </div>

</header>

<nav class="navigation">

    <ul>

        <li>
            <a href="<?= $baseUrlHtml ?>/index.php">
                Главная
            </a>
        </li>

        <li>
            <a href="<?= $baseUrlHtml ?>/about.php">
                О департаменте
            </a>
        </li>

        <li>
            <a href="<?= $baseUrlHtml ?>/protection.php">
                Охрана и защита лесов
            </a>
        </li>

        <li>
            <a href="<?= $baseUrlHtml ?>/restoration.php">
                Лесовосстановление
            </a>
        </li>

        <li>
            <a href="<?= $baseUrlHtml ?>/fire-safety.php">
                Пожарная безопасность
            </a>
        </li>

        <li>
            <a href="<?= $baseUrlHtml ?>/news.php">
                Новости
            </a>
        </li>

        <li>
            <a href="<?= $baseUrlHtml ?>/contacts.php">
                Контакты
            </a>
        </li>

        <li>
            <a href="<?= $baseUrlHtml ?>/search.php">
                Поиск
            </a>
        </li>

    </ul>

</nav>
