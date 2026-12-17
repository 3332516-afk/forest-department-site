
<?php
$pageTitle = 'Поиск по сайту';
include 'includes/header.php';

$pages = [
    [
        'title' => 'О департаменте',
        'description' => 'Общие сведения, цели и задачи лесного хозяйства Краснодарского края.',
        'url' => 'about.php'
    ],
    [
        'title' => 'Охрана и защита лесов',
        'description' => 'Защита лесов от незаконных рубок, вредителей, болезней и нарушений.',
        'url' => 'protection.php'
    ],
    [
        'title' => 'Лесовосстановление',
        'description' => 'Восстановление лесных насаждений, посадка деревьев и уход за лесом.',
        'url' => 'restoration.php'
    ],
    [
        'title' => 'Пожарная безопасность',
        'description' => 'Профилактика лесных пожаров и правила поведения в лесу.',
        'url' => 'fire-safety.php'
    ],
    [
        'title' => 'Новости',
        'description' => 'Новости и информационные материалы о лесном хозяйстве.',
        'url' => 'news.php'
    ],
    [
        'title' => 'Контакты и обращения',
        'description' => 'Контактная информация и форма обратной связи.',
        'url' => 'contacts.php'
    ]
];

$query = trim($_GET['q'] ?? '');
$results = [];

if ($query !== '') {
    foreach ($pages as $page) {
        $text = $page['title'] . ' ' . $page['description'];

        if (mb_stripos($text, $query) !== false) {
            $results[] = $page;
        }
    }
}
?>

<main class="container">

    <h1>Поиск по сайту</h1>

    <form class="search-form" action="search.php" method="get">
        <label for="search-query">Введите поисковый запрос:</label>

        <input
            type="search"
            id="search-query"
            name="q"
            value="<?= htmlspecialchars($query, ENT_QUOTES, 'UTF-8') ?>"
            placeholder="Например, лесовосстановление"
            required
        >

        <button type="submit">Найти</button>
    </form>

    <?php if ($query !== ''): ?>

        <h2>Результаты поиска</h2>

        <?php if (count($results) > 0): ?>

            <?php foreach ($results as $result): ?>
                <article class="search-result">
                    <h3>
                        <a href="<?= htmlspecialchars($result['url']) ?>">
                            <?= htmlspecialchars($result['title']) ?>
                        </a>
                    </h3>

                    <p>
                        <?= htmlspecialchars($result['description']) ?>
                    </p>
                </article>
            <?php endforeach; ?>

        <?php else: ?>

            <p>По вашему запросу ничего не найдено.</p>

        <?php endif; ?>

    <?php endif; ?>

</main>

<?php include 'includes/footer.php'; ?>
