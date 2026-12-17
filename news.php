
<?php
require_once 'includes/db.php';

$pageTitle = 'Новости';

$stmt = $pdo->prepare(
    "SELECT title, content, created_at
     FROM posts
     WHERE status = 'published'
     ORDER BY created_at DESC"
);

$stmt->execute();
$news = $stmt->fetchAll();

include 'includes/header.php';
?>

<main class="container">

    <h1>Новости лесного хозяйства</h1>

    <p>
        В данном разделе размещаются информационные материалы
        о событиях, мероприятиях и актуальных вопросах
        лесного хозяйства Краснодарского края.
    </p>


    <?php if (count($news) > 0): ?>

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

                <p>
                    <?= nl2br(htmlspecialchars(
                        $item['content'],
                        ENT_QUOTES,
                        'UTF-8'
                    )) ?>
                </p>

            </article>

        <?php endforeach; ?>

    <?php else: ?>

        <p>Опубликованных материалов пока нет.</p>

    <?php endif; ?>

</main>

<?php include 'includes/footer.php'; ?>
