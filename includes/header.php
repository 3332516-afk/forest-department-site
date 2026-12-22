
<?php

if (!isset($pageTitle)) {
    $pageTitle = 'Главная';
}

// Автоматическое определение пути сайта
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

    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?> | Департамент лесного хозяйства Краснодарского края</title>

    <link rel="stylesheet"
          href="<?= $baseUrlHtml ?>/assets/css/style.css?v=4">

    <style>
        .accessibility-control {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 8px;
            width: 100%;
            padding: 10px 25px 10px 10px;
            box-sizing: border-box;
        }

        #accessibility-toggle {
            order: 2;
        }

        .accessibility-text-controls {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            order: 1;
        }

        .accessibility-control button {
            padding: 8px 13px;
            border: 1px solid #245B3A;
            border-radius: 5px;
            background: #FFFFFF;
            color: #245B3A;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
        }

        .accessibility-control button:hover {
            background: #EAF2EA;
        }

        .accessibility-control button:focus-visible {
            outline: 3px solid #D99B00;
            outline-offset: 3px;
        }

        .accessibility-control button:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        [hidden] {
            display: none !important;
        }

        body.accessibility-mode .accessibility-control button {
            background: #000000;
            color: #FFFFFF;
            border: 2px solid #FFFFFF;
        }

        body.accessibility-mode #font-increase {
            color: #FFFF00;
            border-color: #FFFF00;
        }

        @media (max-width: 768px) {
            .accessibility-control {
                justify-content: flex-end;
                padding-right: 15px;
            }
        }
    </style>
</head>

<body>

<header class="header">

    <div class="header-container">

        <div class="site-title">
            Департамент лесного хозяйства Краснодарского края
        </div>

    </div>

    <div class="accessibility-control">

        <div
            class="accessibility-text-controls"
            id="accessibility-text-controls"
            aria-label="Настройка размера текста"
            hidden>

            <button
                type="button"
                id="font-decrease"
                aria-label="Уменьшить размер текста">
                А−
            </button>

            <button
                type="button"
                id="font-reset"
                aria-label="Обычный размер текста">
                А
            </button>

            <button
                type="button"
                id="font-increase"
                aria-label="Увеличить размер текста">
                А+
            </button>

        </div>

        <button
            type="button"
            id="accessibility-toggle"
            aria-pressed="false">
            Версия для слабовидящих
        </button>

    </div>

</header>

<nav class="navigation">

    <ul>
        <li><a href="<?= $baseUrlHtml ?>/index.php">Главная</a></li>
        <li><a href="<?= $baseUrlHtml ?>/about.php">О департаменте</a></li>
        <li><a href="<?= $baseUrlHtml ?>/protection.php">Охрана и защита лесов</a></li>
        <li><a href="<?= $baseUrlHtml ?>/restoration.php">Лесовосстановление</a></li>
        <li><a href="<?= $baseUrlHtml ?>/fire-safety.php">Пожарная безопасность</a></li>
        <li><a href="<?= $baseUrlHtml ?>/news.php">Новости</a></li>
        <li><a href="<?= $baseUrlHtml ?>/contacts.php">Контакты</a></li>
        <li><a href="<?= $baseUrlHtml ?>/search.php">Поиск</a></li>
    </ul>

</nav>
