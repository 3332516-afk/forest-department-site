
<?php
require_once 'includes/db.php';

$pageTitle = 'Главная';

$stmt = $pdo->prepare(
    "SELECT title, content, created_at
     FROM announcements
     WHERE status = 'published'
     ORDER BY created_at DESC"
);

$stmt->execute();
$announcements = $stmt->fetchAll();

include 'includes/header.php';
?>

<main class="container">

    <section class="welcome">
        <h1>Лесное хозяйство Краснодарского края</h1>
        <p>
            Информационный ресурс, посвящённый вопросам
            сохранения, охраны, защиты и воспроизводства
            лесов Краснодарского края.
        </p>
        <p>
            На сайте представлены информационные материалы
            о лесовосстановлении, пожарной безопасности
            и защите лесных ресурсов.
        </p>
    </section>

    <h2 class="section-title">Основные направления деятельности</h2>

    <section class="cards">

        <article class="card">
            <h3>Охрана и защита лесов</h3>
            <p>Информация о мероприятиях по сохранению лесных ресурсов и защите лесов.</p>
            <a href="protection.php">Подробнее</a>
        </article>

        <article class="card">
            <h3>Лесовосстановление</h3>
            <p>Материалы о восстановлении лесных насаждений и посадке деревьев.</p>
            <a href="restoration.php">Подробнее</a>
        </article>

        <article class="card">
            <h3>Пожарная безопасность</h3>
            <p>Правила поведения в лесу и меры предупреждения лесных пожаров.</p>
            <a href="fire-safety.php">Подробнее</a>
        </article>

        <article class="card">
            <h3>Новости</h3>
            <p>Информационные сообщения и события в сфере лесного хозяйства.</p>
            <a href="news.php">Все новости</a>
        </article>

    </section>

        <?php if (count($announcements) > 0): ?>

        <section class="announcements-section">

            <h2 class="section-title">Важные объявления</h2>

            <?php foreach ($announcements as $item): ?>

                <article class="card">
                    <h3>
                        <?= htmlspecialchars($item['title'], ENT_QUOTES, 'UTF-8') ?>
                    </h3>

                    <p>
                        <?= nl2br(htmlspecialchars($item['content'], ENT_QUOTES, 'UTF-8')) ?>
                    </p>

                    <p>
                        <small>
                            Дата:
                            <?= htmlspecialchars(date('d.m.Y', strtotime($item['created_at'])), ENT_QUOTES, 'UTF-8') ?>
                        </small>
                    </p>
                </article>

            <?php endforeach; ?>

        </section>

    <?php endif; ?>

    <h2 class="section-title">Последние новости</h2>

    <ul class="news-list">
        <li>Охрана лесов от незаконных рубок.</li>
        <li>Сохранение и восстановление лесных насаждений.</li>
        <li>Профилактика нарушений правил пожарной безопасности в лесах.</li>
    </ul>

</main>

<?php include 'includes/footer.php'; ?>
