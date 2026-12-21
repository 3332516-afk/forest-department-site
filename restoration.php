<?php
$pageTitle = 'Лесовосстановление';

include __DIR__ . '/includes/header.php';

$imageBase = isset($baseUrlHtml) ? $baseUrlHtml : '';
?>

<style>
    .restoration-page {
        padding-bottom: 40px;
    }

    .restoration-hero {
        display: grid;
        grid-template-columns: 1.1fr 0.9fr;
        gap: 30px;
        align-items: center;
        margin: 25px 0 40px;
        padding: 30px;
        background: #EAF2EA;
        border-radius: 16px;
    }

    .restoration-hero h1 {
        color: #245B3A;
        font-size: 32px;
        margin-top: 0;
        margin-bottom: 18px;
    }

    .restoration-hero p {
        font-size: 17px;
        line-height: 1.7;
        color: #333333;
    }

    .restoration-hero img {
        width: 100%;
        height: 300px;
        object-fit: cover;
        border-radius: 12px;
        display: block;
    }

    .restoration-section-title {
        color: #245B3A;
        font-size: 26px;
        margin: 35px 0 20px;
    }

    .restoration-intro {
        font-size: 16px;
        line-height: 1.7;
        color: #333333;
        margin-bottom: 25px;
    }

    .restoration-cards {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 22px;
        margin: 25px 0 40px;
    }

    .restoration-card {
        background: #FFFFFF;
        border: 1px solid #DCE7DC;
        border-radius: 14px;
        padding: 24px;
        box-shadow: 0 3px 12px rgba(0, 0, 0, 0.06);
    }

    .restoration-card h3 {
        color: #245B3A;
        font-size: 20px;
        margin-top: 0;
        margin-bottom: 12px;
    }

    .restoration-card p {
        color: #333333;
        font-size: 15px;
        line-height: 1.7;
        margin-bottom: 0;
    }

    .restoration-card-wide {
        grid-column: 1 / -1;
    }

    .restoration-card img {
        width: 100%;
        max-height: 240px;
        object-fit: cover;
        border-radius: 10px;
        margin-top: 16px;
    }

    .restoration-steps {
        background: #F3F5F3;
        border-left: 5px solid #3D7A50;
        border-radius: 10px;
        padding: 25px 30px;
        margin: 30px 0;
    }

    .restoration-steps h2 {
        color: #245B3A;
        margin-top: 0;
    }

    .restoration-steps ol {
        padding-left: 24px;
        margin-bottom: 0;
    }

    .restoration-steps li {
        color: #333333;
        line-height: 1.8;
        margin-bottom: 10px;
    }

    .restoration-advice {
        background: #EAF2EA;
        border-radius: 14px;
        padding: 25px;
        margin-top: 30px;
    }

    .restoration-advice h2 {
        color: #245B3A;
        margin-top: 0;
    }

    .restoration-advice p {
        color: #333333;
        line-height: 1.7;
        margin-bottom: 0;
    }

    /* Режим для слабовидящих */
    body.accessibility-mode .restoration-hero,
    body.accessibility-mode .restoration-card,
    body.accessibility-mode .restoration-steps,
    body.accessibility-mode .restoration-advice {
        background: #000000;
        color: #FFFFFF;
        border: 2px solid #FFFFFF;
        box-shadow: none;
    }

    body.accessibility-mode .restoration-hero h1,
    body.accessibility-mode .restoration-section-title,
    body.accessibility-mode .restoration-card h3,
    body.accessibility-mode .restoration-steps h2,
    body.accessibility-mode .restoration-advice h2 {
        color: #FFFFFF;
    }

    body.accessibility-mode .restoration-hero p,
    body.accessibility-mode .restoration-intro,
    body.accessibility-mode .restoration-card p,
    body.accessibility-mode .restoration-steps li,
    body.accessibility-mode .restoration-advice p {
        color: #FFFFFF;
    }

    body.accessibility-mode .restoration-steps {
        border-left: 5px solid #FFFF00;
    }

    @media (max-width: 768px) {
        .restoration-hero {
            grid-template-columns: 1fr;
            padding: 20px;
        }

        .restoration-hero h1 {
            font-size: 26px;
        }

        .restoration-hero img {
            height: 230px;
        }

        .restoration-cards {
            grid-template-columns: 1fr;
        }

        .restoration-card-wide {
            grid-column: auto;
        }

        .restoration-section-title {
            font-size: 23px;
        }

        .restoration-steps {
            padding: 20px;
        }
    }
</style>

<main class="container restoration-page">

    <section class="restoration-hero">
        <div>
            <h1>Лесовосстановление</h1>

            <p>
                Лесовосстановление — это комплекс мероприятий,
                направленных на восстановление утраченных или повреждённых
                лесных насаждений. Такая работа помогает сохранять лесные
                ресурсы, поддерживать биологическое разнообразие
                и экологическое равновесие Краснодарского края.
            </p>

            <p>
                Восстановление лесов включает подготовку участков,
                посадку деревьев, содействие естественному возобновлению
                и последующий уход за молодыми насаждениями.
            </p>
        </div>

        <img
            src="<?= $imageBase ?>/assets/images/forest-restoration.jpg"
            alt="Восстановление лесных насаждений"
        >
    </section>

    <h2 class="restoration-section-title">
        Основные направления лесовосстановления
    </h2>

    <p class="restoration-intro">
        Выбор способа восстановления зависит от состояния территории,
        природных условий, наличия семян и возможности естественного
        возобновления древесной растительности.
    </p>

    <section class="restoration-cards">

        <article class="restoration-card">
            <h3>1. Естественное лесовосстановление</h3>

            <p>
                Естественное лесовосстановление происходит за счёт
                природных процессов: прорастания семян, появления
                молодых побегов и развития поросли. Такой способ
                позволяет использовать естественные механизмы
                восстановления лесной растительности.
            </p>
        </article>

        <article class="restoration-card">
            <h3>2. Искусственное лесовосстановление</h3>

            <p>
                Искусственное лесовосстановление предусматривает
                посадку лесных культур с использованием специально
                выращенных сеянцев и саженцев. При выборе посадочного
                материала учитываются природные условия территории
                и особенности древесных пород.
            </p>

            <img
                src="<?= $imageBase ?>/assets/images/forest-seedling.jpg"
                alt="Молодое лесное растение"
            >
        </article>

        <article class="restoration-card">
            <h3>3. Комбинированное лесовосстановление</h3>

            <p>
                Комбинированный способ объединяет естественное
                возобновление леса и дополнительные посадочные работы.
                Он применяется в случаях, когда природного восстановления
                недостаточно для формирования необходимых насаждений.
            </p>
        </article>

        <article class="restoration-card">
            <h3>4. Подготовка территории и посадочного материала</h3>

            <p>
                Перед проведением работ оценивают состояние участка,
                особенности почвы и условия произрастания растений.
                Также подбирают подходящие древесные породы и качественный
                посадочный материал.
            </p>
        </article>

        <article class="restoration-card restoration-card-wide">
            <h3>5. Уход за молодыми лесными насаждениями</h3>

            <p>
                После посадки деревьев необходимо наблюдать за состоянием
                молодых растений, оценивать их приживаемость и развитие.
                Уход за насаждениями помогает выявлять повреждения,
                своевременно принимать необходимые меры и оценивать
                результаты восстановления леса.
            </p>
        </article>

    </section>

    <section class="restoration-steps">
        <h2>Основные этапы проведения работ</h2>

        <ol>
            <li>Обследование территории и оценка состояния участка.</li>
            <li>Определение подходящего способа лесовосстановления.</li>
            <li>Подготовка почвы и выбор древесных пород.</li>
            <li>Заготовка или приобретение посадочного материала.</li>
            <li>Посадка лесных культур или содействие естественному возобновлению.</li>
            <li>Уход за молодыми насаждениями и оценка результатов.</li>
        </ol>
    </section>

    <section class="restoration-advice">
        <h2>Как жители могут помочь восстановлению лесов?</h2>

        <p>
            Жители Краснодарского края могут участвовать в экологических
            акциях, мероприятиях по посадке деревьев и просветительских
            проектах. Важно бережно относиться к молодым насаждениям,
            не повреждать растения и соблюдать правила поведения в лесу.
            Совместные усилия помогают сохранять природные богатства
            региона для будущих поколений.
        </p>
    </section>

</main>

<?php include __DIR__ . '/includes/footer.php'; ?>