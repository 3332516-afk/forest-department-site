
<?php
$pageTitle = 'О департаменте';

include __DIR__ . '/includes/header.php';

$imageBase = isset($baseUrlHtml) ? $baseUrlHtml : '';
?>

<style>
    .about-page {
        padding-bottom: 40px;
    }

    .about-hero {
        display: grid;
        grid-template-columns: 1.1fr 0.9fr;
        gap: 30px;
        align-items: center;
        margin: 25px 0 40px;
        padding: 30px;
        background: #EAF2EA;
        border-radius: 16px;
    }

    .about-hero h1 {
        color: #245B3A;
        font-size: 32px;
        margin-top: 0;
        margin-bottom: 18px;
    }

    .about-hero p {
        font-size: 17px;
        line-height: 1.7;
        color: #333333;
    }

    .about-hero img {
        width: 100%;
        height: 300px;
        object-fit: cover;
        border-radius: 12px;
        display: block;
    }

    .about-section-title {
        color: #245B3A;
        font-size: 26px;
        margin: 35px 0 20px;
    }

    .about-intro {
        font-size: 16px;
        line-height: 1.7;
        color: #333333;
        margin-bottom: 25px;
    }

    .about-cards {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 22px;
        margin: 25px 0 40px;
    }

    .about-card {
        background: #FFFFFF;
        border: 1px solid #DCE7DC;
        border-radius: 14px;
        padding: 24px;
        box-shadow: 0 3px 12px rgba(0, 0, 0, 0.06);
    }

    .about-card h3 {
        color: #245B3A;
        font-size: 20px;
        margin-top: 0;
        margin-bottom: 12px;
    }

    .about-card p {
        color: #333333;
        font-size: 15px;
        line-height: 1.7;
        margin-bottom: 0;
    }

    .about-card-wide {
        grid-column: 1 / -1;
    }

    .about-info {
        background: #F3F5F3;
        border-left: 5px solid #3D7A50;
        border-radius: 10px;
        padding: 25px 30px;
        margin: 30px 0;
    }

    .about-info h2 {
        color: #245B3A;
        margin-top: 0;
    }

    .about-info p {
        color: #333333;
        line-height: 1.7;
    }

    .about-note {
        background: #EAF2EA;
        border-radius: 14px;
        padding: 25px;
        margin-top: 30px;
    }

    .about-note h2 {
        color: #245B3A;
        margin-top: 0;
    }

    .about-note p {
        color: #333333;
        line-height: 1.7;
        margin-bottom: 0;
    }

    /* Режим для слабовидящих */
    body.accessibility-mode .about-hero,
    body.accessibility-mode .about-card,
    body.accessibility-mode .about-info,
    body.accessibility-mode .about-note {
        background: #000000;
        color: #FFFFFF;
        border: 2px solid #FFFFFF;
        box-shadow: none;
    }

    body.accessibility-mode .about-hero h1,
    body.accessibility-mode .about-section-title,
    body.accessibility-mode .about-card h3,
    body.accessibility-mode .about-info h2,
    body.accessibility-mode .about-note h2 {
        color: #FFFFFF;
    }

    body.accessibility-mode .about-hero p,
    body.accessibility-mode .about-intro,
    body.accessibility-mode .about-card p,
    body.accessibility-mode .about-info p,
    body.accessibility-mode .about-note p {
        color: #FFFFFF;
    }

    body.accessibility-mode .about-info {
        border-left: 5px solid #FFFF00;
    }

    @media (max-width: 768px) {
        .about-hero {
            grid-template-columns: 1fr;
            padding: 20px;
        }

        .about-hero h1 {
            font-size: 26px;
        }

        .about-hero img {
            height: 230px;
        }

        .about-cards {
            grid-template-columns: 1fr;
        }

        .about-card-wide {
            grid-column: auto;
        }

        .about-section-title {
            font-size: 23px;
        }

        .about-info {
            padding: 20px;
        }
    }
</style>

<main class="container about-page">

    <section class="about-hero">
        <div>
            <h1>О департаменте</h1>

            <p>
                Данный раздел учебного информационного сайта посвящён
                организации лесного хозяйства Краснодарского края,
                основным направлениям деятельности и задачам
                в сфере сохранения лесных ресурсов.
            </p>

            <p>
                Леса имеют большое экологическое, природоохранное
                и социальное значение. Их сохранение требует
                комплексного подхода, включающего охрану,
                защиту и воспроизводство лесных насаждений.
            </p>
        </div>

        <img
            src="<?= $imageBase ?>/assets/images/forest-main.jpg"
            alt="Лесные территории Краснодарского края"
        >
    </section>

    <h2 class="about-section-title">
        Основные направления деятельности
    </h2>

    <p class="about-intro">
        Лесное хозяйство включает различные мероприятия,
        направленные на рациональное использование лесных ресурсов,
        поддержание состояния лесных экосистем и предупреждение
        негативного воздействия на окружающую среду.
    </p>

    <section class="about-cards">

        <article class="about-card">
            <h3>1. Охрана лесов</h3>

            <p>
                Охрана лесов связана с предупреждением незаконных рубок,
                выявлением нарушений лесного законодательства
                и информированием населения о необходимости
                бережного отношения к лесным территориям.
            </p>
        </article>

        <article class="about-card">
            <h3>2. Защита лесных насаждений</h3>

            <p>
                Защита лесов предполагает наблюдение за состоянием
                древесной растительности, выявление признаков
                распространения вредителей и болезней, а также
                проведение соответствующих защитных мероприятий.
            </p>
        </article>

        <article class="about-card">
            <h3>3. Лесовосстановление</h3>

            <p>
                Восстановление лесов включает естественное возобновление,
                посадку молодых деревьев, подбор посадочного материала
                и уход за лесными культурами. Эти мероприятия помогают
                сохранять и воспроизводить лесные ресурсы региона.
            </p>
        </article>

        <article class="about-card">
            <h3>4. Пожарная безопасность</h3>

            <p>
                Предупреждение лесных пожаров предусматривает
                профилактическую работу, информирование посетителей
                леса, наблюдение за лесными территориями и соблюдение
                противопожарных требований.
            </p>
        </article>

        <article class="about-card about-card-wide">
            <h3>5. Информационная работа и экологическое просвещение</h3>

            <p>
                Важной частью сохранения лесов является распространение
                полезной информации о правилах поведения в лесу,
                способах предотвращения пожаров, мероприятиях
                по восстановлению лесов и бережном отношении
                к природным ресурсам.
            </p>
        </article>

    </section>

    <section class="about-info">
        <h2>Цели и задачи информационного сайта</h2>

        <p>
            Основная цель данного учебного проекта — предоставить
            посетителям удобный доступ к материалам о лесном хозяйстве
            Краснодарского края.
        </p>

        <p>
            К задачам сайта относятся систематизация тематической
            информации, публикация новостей и объявлений, предоставление
            контактных сведений, а также обеспечение удобной навигации
            и доступности материалов для разных категорий пользователей.
        </p>
    </section>

    <section class="about-note">
        <h2>Информационные материалы сайта</h2>

        <p>
            На страницах проекта размещаются справочные материалы
            об охране и защите лесов, лесовосстановлении и пожарной
            безопасности. Также предусмотрены разделы с новостями,
            контактной информацией и дополнительными возможностями
            взаимодействия с посетителями.
        </p>

        <p>
            Сайт создан в учебных целях и не является официальным
            интернет-ресурсом органа государственной власти.
        </p>
    </section>

</main>

<?php include __DIR__ . '/includes/footer.php'; ?>

