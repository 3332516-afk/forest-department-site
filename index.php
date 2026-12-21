
<?php

require_once __DIR__ . '/includes/db.php';

$pageTitle = 'Главная';

// Получение опубликованных объявлений из базы данных
$stmt = $pdo->prepare(
    "SELECT title, content, created_at
     FROM announcements
     WHERE status = 'published'
     ORDER BY created_at DESC"
);

$stmt->execute();
$announcements = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Подключение общей шапки сайта
include __DIR__ . '/includes/header.php';

// Базовый путь к изображениям
$imageBase = isset($baseUrlHtml) ? $baseUrlHtml : '';

?>

<style>

/* Главный экран */

.home-hero {
    display: grid;
    grid-template-columns: 1.15fr 0.85fr;
    align-items: center;
    gap: 30px;
    padding: 30px;
    margin-bottom: 35px;
    background: #EAF2EA;
    border-left: 5px solid #245B3A;
    border-radius: 6px;
}

.home-hero h1 {
    font-size: 32px;
    line-height: 1.3;
    margin-bottom: 18px;
}

.home-hero p {
    font-size: 17px;
    line-height: 1.7;
}

.home-hero img {
    display: block;
    width: 100%;
    height: 300px;
    object-fit: cover;
    border-radius: 8px;
}

.home-label {
    display: inline-block;
    margin-bottom: 12px;
    color: #245B3A;
    font-weight: bold;
    font-size: 14px;
    text-transform: uppercase;
    letter-spacing: 1px;
}

/* Кнопка главного экрана */

.home-main-link {
    display: inline-block;
    margin-top: 10px;
    padding: 12px 22px;
    background: #245B3A;
    color: #FFFFFF;
    text-decoration: none;
    font-weight: bold;
    border-radius: 5px;
}

.home-main-link:hover {
    background: #3D7A50;
    color: #FFFFFF;
}

/* Карточки направлений */

.home-direction-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 22px;
    margin: 25px 0 40px;
}

.home-direction-card {
    background: #FFFFFF;
    border: 1px solid #D5E2D5;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 3px 12px rgba(0, 0, 0, 0.06);
}

.home-direction-card img {
    display: block;
    width: 100%;
    height: 190px;
    object-fit: cover;
}

.home-direction-content {
    padding: 20px;
}

.home-direction-content h3 {
    color: #245B3A;
    font-size: 20px;
    margin-bottom: 12px;
}

.home-direction-content p {
    line-height: 1.6;
}

.home-direction-content a {
    display: inline-block;
    margin-top: 8px;
    color: #245B3A;
    font-weight: bold;
}

/* Блок новостей */

.home-news-block {
    display: grid;
    grid-template-columns: 1fr 1fr;
    align-items: center;
    gap: 25px;
    margin: 35px 0;
    padding: 25px;
    background: #EAF2EA;
    border-radius: 8px;
}

.home-news-block img {
    width: 100%;
    height: 220px;
    object-fit: cover;
    border-radius: 6px;
}

.home-news-block h2 {
    margin-top: 0;
}

/* Объявления */

.home-announcement {
    padding: 22px;
    margin-bottom: 18px;
    background: #FFFFFF;
    border: 1px solid #D5E2D5;
    border-left: 5px solid #3D7A50;
    border-radius: 5px;
}

.home-announcement h3 {
    color: #245B3A;
    margin-bottom: 12px;
}

.home-announcement-date {
    color: #666666;
    font-size: 14px;
}

/* Полезные разделы */

.home-useful-list {
    padding-left: 25px;
    margin-bottom: 35px;
}

.home-useful-list li {
    margin-bottom: 12px;
    line-height: 1.6;
}

/* Режим для слабовидящих */

body.accessibility-mode .home-hero,
body.accessibility-mode .home-direction-card,
body.accessibility-mode .home-news-block,
body.accessibility-mode .home-announcement {
    background: #000000;
    color: #FFFFFF;
    border: 2px solid #FFFFFF;
}

body.accessibility-mode .home-hero h1,
body.accessibility-mode .home-hero p,
body.accessibility-mode .home-direction-content h3,
body.accessibility-mode .home-direction-content p,
body.accessibility-mode .home-news-block h2,
body.accessibility-mode .home-news-block p,
body.accessibility-mode .home-announcement h3,
body.accessibility-mode .home-announcement p {
    color: #FFFFFF;
}

body.accessibility-mode .home-label,
body.accessibility-mode .home-direction-content a,
body.accessibility-mode .home-useful-list a {
    color: #FFFF00;
}

body.accessibility-mode .home-announcement-date {
    color: #FFFFFF;
}

body.accessibility-mode .home-main-link {
    background: #000000;
    color: #FFFF00;
    border: 2px solid #FFFF00;
}

/* Адаптация для телефонов и планшетов */

@media (max-width: 800px) {

    .home-hero {
        grid-template-columns: 1fr;
        padding: 20px;
    }

    .home-hero img {
        height: 240px;
    }

    .home-direction-grid {
        grid-template-columns: repeat(2, 1fr);
    }

    .home-news-block {
        grid-template-columns: 1fr;
    }

}

@media (max-width: 550px) {

    .home-direction-grid {
        grid-template-columns: 1fr;
    }

    .home-hero h1 {
        font-size: 25px;
    }

    .home-hero img {
        height: 200px;
    }

}

</style>


<main class="container">

    <!-- Главный экран с фотографией леса -->

    <section class="home-hero">

        <div>

            <span class="home-label">
                Информационный учебный проект
            </span>

            <h1>
                Лесное хозяйство Краснодарского края
            </h1>

            <p>
                Сохранение, охрана, защита и воспроизводство
                лесных ресурсов Краснодарского края.
            </p>

            <p>
                Информационные материалы о состоянии лесов,
                лесовосстановлении, природоохранных мероприятиях
                и пожарной безопасности.
            </p>

            <a href="about.php" class="home-main-link">
                О нашем проекте
            </a>

        </div>

        <div>

            <img
                src="<?= $imageBase ?>/assets/images/forest-main.jpg"
                alt="Зелёный лесной массив"
                fetchpriority="high"
            >

        </div>

    </section>


    <!-- Основные направления -->

    <h2 class="section-title">
        Основные направления деятельности
    </h2>

    <section class="home-direction-grid">

        <article class="home-direction-card">

            <img
                src="<?= $imageBase ?>/assets/images/forest-main.jpg"
                alt="Лесной массив и природные территории"
                loading="lazy"
            >

            <div class="home-direction-content">

                <h3>Охрана и защита лесов</h3>

                <p>
                    Сохранение лесных ресурсов, защита
                    насаждений от вредителей, болезней
                    и незаконных рубок.
                </p>

                <a href="protection.php">
                    Подробнее
                </a>

            </div>

        </article>


        <article class="home-direction-card">

            <img
                src="<?= $imageBase ?>/assets/images/forest-seedling.jpg"
                alt="Молодой лесной росток"
                loading="lazy"
            >

            <div class="home-direction-content">

                <h3>Лесовосстановление</h3>

                <p>
                    Восстановление лесных насаждений,
                    посадка деревьев и сохранение
                    природного разнообразия.
                </p>

                <a href="restoration.php">
                    Подробнее
                </a>

            </div>

        </article>


        <article class="home-direction-card">

            <img
                src="<?= $imageBase ?>/assets/images/forest-firefighter.jpg"
                alt="Работа по обеспечению пожарной безопасности леса"
                loading="lazy"
            >

            <div class="home-direction-content">

                <h3>Пожарная безопасность</h3>

                <p>
                    Предупреждение лесных пожаров,
                    правила поведения в лесу
                    и меры пожарной безопасности.
                </p>

                <a href="fire-safety.php">
                    Подробнее
                </a>

            </div>

        </article>

    </section>


    <!-- Информационный блок новостей -->

    <section class="home-news-block">

        <div>

            <h2>Новости лесного хозяйства</h2>

            <p>
                В этом разделе размещаются информационные
                сообщения, публикации и материалы
                о событиях в сфере лесного хозяйства
                Краснодарского края.
            </p>

            <a href="news.php" class="home-main-link">
                Перейти к новостям
            </a>

        </div>

        <div>

            <img
                src="<?= $imageBase ?>/assets/images/forest-restoration.jpg"
                alt="Молодые хвойные деревья"
                loading="lazy"
            >

        </div>

    </section>


    <!-- Важные объявления из базы данных -->

    <section class="announcements-section">

        <h2 class="section-title">
            Важные объявления
        </h2>

        <?php if (!empty($announcements)): ?>

            <?php foreach ($announcements as $item): ?>

                <article class="home-announcement">

                    <h3>
                        <?= htmlspecialchars(
                            $item['title'],
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>
                    </h3>

                    <p>
                        <?= nl2br(htmlspecialchars(
                            $item['content'],
                            ENT_QUOTES,
                            'UTF-8'
                        )) ?>
                    </p>

                    <?php if (!empty($item['created_at'])): ?>

                        <p class="home-announcement-date">

                            Дата публикации:

                            <?= htmlspecialchars(
                                date(
                                    'd.m.Y',
                                    strtotime($item['created_at'])
                                ),
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>

                        </p>

                    <?php endif; ?>

                </article>

            <?php endforeach; ?>

        <?php else: ?>

            <p>
                На данный момент опубликованных объявлений нет.
            </p>

        <?php endif; ?>

    </section>


    <!-- Полезная информация -->

    <h2 class="section-title">
        Полезная информация для посетителей
    </h2>

    <ul class="home-useful-list">

        <li>
            <a href="protection.php">
                Как сохранить и защитить лесные территории
            </a>
        </li>

        <li>
            <a href="restoration.php">
                Почему важно восстанавливать лесные насаждения
            </a>
        </li>

        <li>
            <a href="fire-safety.php">
                Правила пожарной безопасности в лесу
            </a>
        </li>

        <li>
            <a href="contacts.php">
                Как направить обращение через сайт
            </a>
        </li>

    </ul>

</main>


<?php include __DIR__ . '/includes/footer.php'; ?>

