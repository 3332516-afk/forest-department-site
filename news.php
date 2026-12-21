
<?php
require_once __DIR__ . '/includes/db.php';

$pageTitle = 'Новости';

$stmt = $pdo->prepare(
    "SELECT title, content, created_at
     FROM posts
     WHERE status = 'published'
     ORDER BY created_at DESC"
);

$stmt->execute();
$news = $stmt->fetchAll();

include __DIR__ . '/includes/header.php';

$imageBase = isset($baseUrlHtml) ? $baseUrlHtml : '';
?>

<style>
    .news-page {
        padding-bottom: 45px;
    }

    .news-hero {
        display: grid;
        grid-template-columns: 1fr 0.8fr;
        gap: 30px;
        align-items: center;
        background: #EAF2EA;
        border-radius: 16px;
        padding: 30px;
        margin: 25px 0 35px;
    }

    .news-hero h1 {
        color: #245B3A;
        font-size: 32px;
        margin-top: 0;
        margin-bottom: 18px;
    }

    .news-hero p {
        color: #333333;
        font-size: 17px;
        line-height: 1.7;
        margin-bottom: 0;
    }

    .news-hero img {
        width: 100%;
        height: 240px;
        object-fit: cover;
        border-radius: 12px;
        display: block;
    }

    .news-section-title {
        color: #245B3A;
        font-size: 26px;
        margin: 35px 0 20px;
    }

    .news-list {
        display: grid;
        grid-template-columns: 1fr;
        gap: 22px;
        margin-top: 25px;
    }

    .news-card {
        background: #FFFFFF;
        border: 1px solid #DCE7DC;
        border-left: 5px solid #3D7A50;
        border-radius: 12px;
        padding: 25px;
        box-shadow: 0 3px 12px rgba(0, 0, 0, 0.05);
        overflow-wrap: anywhere;
    }

    .news-date {
        display: inline-block;
        color: #245B3A;
        background: #EAF2EA;
        padding: 7px 13px;
        border-radius: 20px;
        font-size: 14px;
        font-weight: bold;
        margin-top: 0;
        margin-bottom: 14px;
    }

    .news-card h2 {
        color: #245B3A;
        font-size: 22px;
        line-height: 1.4;
        margin-top: 0;
        margin-bottom: 15px;
    }

    .news-content {
        color: #333333;
        font-size: 16px;
        line-height: 1.8;
        margin-bottom: 0;
        overflow-wrap: anywhere;
    }

    .news-empty {
        background: #F3F5F3;
        border: 1px solid #DCE7DC;
        border-radius: 12px;
        padding: 30px;
        text-align: center;
        margin-top: 25px;
    }

    .news-empty h2 {
        color: #245B3A;
        margin-top: 0;
    }

    .news-empty p {
        color: #333333;
        line-height: 1.7;
        margin-bottom: 0;
    }

    .news-count {
        color: #555555;
        font-size: 14px;
        margin-bottom: 20px;
    }

    /* Режим для слабовидящих */
    body.accessibility-mode .news-hero,
    body.accessibility-mode .news-card,
    body.accessibility-mode .news-empty {
        background: #000000;
        color: #FFFFFF;
        border: 2px solid #FFFFFF;
        box-shadow: none;
    }

    body.accessibility-mode .news-card {
        border-left: 5px solid #FFFF00;
    }

    body.accessibility-mode .news-hero h1,
    body.accessibility-mode .news-section-title,
    body.accessibility-mode .news-card h2,
    body.accessibility-mode .news-empty h2 {
        color: #FFFFFF;
    }

    body.accessibility-mode .news-hero p,
    body.accessibility-mode .news-content,
    body.accessibility-mode .news-empty p,
    body.accessibility-mode .news-count {
        color: #FFFFFF;
    }

    body.accessibility-mode .news-date {
        background: #000000;
        color: #FFFF00;
        border: 1px solid #FFFF00;
    }

    @media (max-width: 768px) {
        .news-hero {
            grid-template-columns: 1fr;
            padding: 20px;
        }

        .news-hero h1 {
            font-size: 26px;
        }

        .news-hero img {
            height: 220px;
        }

        .news-card {
            padding: 20px;
        }

        .news-card h2 {
            font-size: 20px;
        }

        .news-section-title {
            font-size: 23px;
        }
    }
</style>

<main class="container news-page">

    <section class="news-hero">
        <div>
            <h1>Новости лесного хозяйства</h1>

            <p>
                В данном разделе размещаются информационные материалы
                о событиях, мероприятиях и актуальных вопросах
                лесного хозяйства Краснодарского края.

                Новости позволяют посетителям знакомиться
                с опубликованными материалами и следить
                за информацией о сохранении лесных ресурсов.
            </p>
        </div>

        <img
            src="<?= $imageBase ?>/assets/images/forest-main.jpg"
            alt="Лесные территории Краснодарского края"
        >
    </section>

    <h2 class="news-section-title">Последние новости</h2>

    <p class="news-count">
        Всего опубликовано материалов: <?= count($news) ?>
    </p>

    <?php if (count($news) > 0): ?>

        <section class="news-list">

            <?php foreach ($news as $item): ?>

                <article class="news-card">

                    <p class="news-date">
                        <?= htmlspecialchars(
                            date('d.m.Y', strtotime($item['created_at'])),
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>
                    </p>

                    <h2>
                        <?= htmlspecialchars(
                            $item['title'],
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>
                    </h2>

                    <p class="news-content">
                        <?= nl2br(htmlspecialchars(
                            $item['content'],
                            ENT_QUOTES,
                            'UTF-8'
                        )) ?>
                    </p>

                </article>

            <?php endforeach; ?>

        </section>

    <?php else: ?>

        <section class="news-empty">
            <h2>Пока нет опубликованных новостей</h2>

            <p>
                В этом разделе появятся новые информационные материалы
                после их публикации администратором сайта.
            </p>
        </section>

    <?php endif; ?>

</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
