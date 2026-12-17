
<?php
if (!isset($pageTitle)) {
    $pageTitle = 'Главная';
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?> | Департамент лесного хозяйства Краснодарского края</title>
    <link rel="stylesheet" href="/forest_department/assets/css/style.css">
</head>
<body>

<header class="header">
    <div class="header-container">
        <div class="site-title">
            Департамент лесного хозяйства Краснодарского края
        </div>
    </div>
    <div class="accessibility-control">
        <button type="button" id="accessibility-toggle">
        Версия для слабовидящих
        </button>
    </div>
</header>

<nav class="navigation">
    <ul>
        <li><a href="/forest_department/index.php">Главная</a></li>
        <li><a href="/forest_department/about.php">О департаменте</a></li>
        <li><a href="/forest_department/protection.php">Охрана и защита лесов</a></li>
        <li><a href="/forest_department/restoration.php">Лесовосстановление</a></li>
        <li><a href="/forest_department/fire-safety.php">Пожарная безопасность</a></li>
        <li><a href="/forest_department/news.php">Новости</a></li>
        <li><a href="/forest_department/contacts.php">Контакты</a></li>
        <li><a href="/forest_department/search.php">Поиск</a></li>
    </ul>
</nav>
