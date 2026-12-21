<?php
$pageTitle = 'Пожарная безопасность';

include __DIR__ . '/includes/header.php';

$imageBase = isset($baseUrlHtml) ? $baseUrlHtml : '';
?>

<style>
    .fire-page {
        padding-bottom: 40px;
    }

    .fire-hero {
        display: grid;
        grid-template-columns: 1.1fr 0.9fr;
        gap: 30px;
        align-items: center;
        margin: 25px 0 40px;
        padding: 30px;
        background: #EAF2EA;
        border-radius: 16px;
    }

    .fire-hero h1 {
        color: #245B3A;
        font-size: 32px;
        margin-top: 0;
        margin-bottom: 18px;
    }

    .fire-hero p {
        font-size: 17px;
        line-height: 1.7;
        color: #333333;
    }

    .fire-hero img {
        width: 100%;
        height: 300px;
        object-fit: cover;
        border-radius: 12px;
        display: block;
    }

    .fire-section-title {
        color: #245B3A;
        font-size: 26px;
        margin: 35px 0 20px;
    }

    .fire-intro {
        font-size: 16px;
        line-height: 1.7;
        color: #333333;
        margin-bottom: 25px;
    }

    .fire-cards {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 22px;
        margin: 25px 0 40px;
    }

    .fire-card {
        background: #FFFFFF;
        border: 1px solid #DCE7DC;
        border-radius: 14px;
        padding: 24px;
        box-shadow: 0 3px 12px rgba(0, 0, 0, 0.06);
    }

    .fire-card h3 {
        color: #245B3A;
        font-size: 20px;
        margin-top: 0;
        margin-bottom: 12px;
    }

    .fire-card p,
    .fire-card li {
        color: #333333;
        font-size: 15px;
        line-height: 1.7;
    }

    .fire-card ul,
    .fire-card ol {
        padding-left: 22px;
        margin-bottom: 0;
    }

    .fire-card li {
        margin-bottom: 8px;
    }

    .fire-card-wide {
        grid-column: 1 / -1;
    }

    .fire-steps {
        background: #F3F5F3;
        border-left: 5px solid #3D7A50;
        border-radius: 10px;
        padding: 25px 30px;
        margin: 30px 0;
    }

    .fire-steps h2 {
        color: #245B3A;
        margin-top: 0;
    }

    .fire-steps p {
        color: #333333;
        line-height: 1.7;
    }

    .fire-advice {
        background: #EAF2EA;
        border-radius: 14px;
        padding: 25px;
        margin-top: 30px;
    }

    .fire-advice h2 {
        color: #245B3A;
        margin-top: 0;
    }

    .fire-advice p {
        color: #333333;
        line-height: 1.7;
        margin-bottom: 0;
    }

    /* Режим для слабовидящих */
    body.accessibility-mode .fire-hero,
    body.accessibility-mode .fire-card,
    body.accessibility-mode .fire-steps,
    body.accessibility-mode .fire-advice {
        background: #000000;
        color: #FFFFFF;
        border: 2px solid #FFFFFF;
        box-shadow: none;
    }

    body.accessibility-mode .fire-hero h1,
    body.accessibility-mode .fire-section-title,
    body.accessibility-mode .fire-card h3,
    body.accessibility-mode .fire-steps h2,
    body.accessibility-mode .fire-advice h2 {
        color: #FFFFFF;
    }

    body.accessibility-mode .fire-hero p,
    body.accessibility-mode .fire-intro,
    body.accessibility-mode .fire-card p,
    body.accessibility-mode .fire-card li,
    body.accessibility-mode .fire-steps p,
    body.accessibility-mode .fire-advice p {
        color: #FFFFFF;
    }

    body.accessibility-mode .fire-steps {
        border-left: 5px solid #FFFF00;
    }

    @media (max-width: 768px) {
        .fire-hero {
            grid-template-columns: 1fr;
            padding: 20px;
        }

        .fire-hero h1 {
            font-size: 26px;
        }

        .fire-hero img {
            height: 230px;
        }

        .fire-cards {
            grid-template-columns: 1fr;
        }

        .fire-card-wide {
            grid-column: auto;
        }

        .fire-section-title {
            font-size: 23px;
        }

        .fire-steps {
            padding: 20px;
        }
    }
</style>

<main class="container fire-page">

    <section class="fire-hero">
        <div>
            <h1>Пожарная безопасность в лесах</h1>

            <p>
                Лесные пожары представляют серьёзную угрозу для природных
                экосистем, животного мира и населённых пунктов.
                Предупреждение возгораний и соблюдение правил пожарной
                безопасности являются важными условиями сохранения
                лесов Краснодарского края.
            </p>

            <p>
                Профилактика пожаров включает информирование населения,
                наблюдение за лесными территориями и соблюдение правил
                поведения при посещении леса.
            </p>
        </div>

        <img
            src="<?= $imageBase ?>/assets/images/forest-firefighter.jpg"
            alt="Работа по обеспечению пожарной безопасности в лесу"
        >
    </section>

    <h2 class="fire-section-title">
        Основные направления пожарной безопасности
    </h2>

    <p class="fire-intro">
        Предупреждение лесных пожаров требует внимательного отношения
        к природе, соблюдения установленных ограничений и своевременного
        информирования о любых признаках возгорания.
    </p>

    <section class="fire-cards">

        <article class="fire-card">
            <h3>1. Основные причины лесных пожаров</h3>

            <p>
                Возгорания могут возникать по вине человека или
                в результате природных факторов. К распространённым
                причинам относятся:
            </p>

            <ul>
                <li>Неосторожное обращение с огнём.</li>
                <li>Непотушенные костры и тлеющие угли.</li>
                <li>Брошенные горящие спички и окурки.</li>
                <li>Сжигание сухой растительности с нарушением правил.</li>
                <li>Удары молнии и другие природные факторы.</li>
            </ul>
        </article>

        <article class="fire-card">
            <h3>2. Правила пожарной безопасности</h3>

            <p>
                При посещении лесных территорий необходимо соблюдать
                правила безопасного поведения:
            </p>

            <ul>
                <li>Не разводить костры в запрещённых местах.</li>
                <li>Не оставлять непотушенные источники огня.</li>
                <li>Не бросать окурки и спички на землю.</li>
                <li>Не сжигать сухую траву и мусор в лесу.</li>
                <li>Учитывать временные ограничения на посещение лесов.</li>
            </ul>
        </article>

        <article class="fire-card">
            <h3>3. Профилактика лесных пожаров</h3>

            <p>
                Профилактические мероприятия направлены на снижение
                риска возникновения возгораний. Они включают
                информационную работу с населением, наблюдение
                за состоянием лесов и содержание противопожарной
                инфраструктуры.
            </p>
        </article>

        <article class="fire-card">
            <h3>4. Обнаружение и сообщение о возгорании</h3>

            <p>
                При обнаружении дыма или огня в лесу важно как можно
                быстрее сообщить о происшествии. Необходимо указать
                известное местоположение возгорания и сообщить
                о ситуации по номеру 112.
            </p>

            <p>
                Не следует приближаться к крупному пожару или пытаться
                самостоятельно его тушить. В первую очередь нужно
                отойти на безопасное расстояние.
            </p>
        </article>

        <article class="fire-card fire-card-wide">
            <h3>5. Ответственное отношение к природе</h3>

            <p>
                Сохранение лесов зависит не только от работы
                специализированных служб, но и от поведения каждого
                посетителя. Соблюдение правил пожарной безопасности,
                участие в экологических мероприятиях и бережное
                отношение к окружающей среде помогают предотвращать
                чрезвычайные ситуации и сохранять природные богатства
                Краснодарского края.
            </p>
        </article>

    </section>

    <section class="fire-steps">
        <h2>Что делать при обнаружении лесного пожара?</h2>

        <p>
            Если вы заметили дым или огонь в лесу, сохраняйте спокойствие.
            Не приближайтесь к очагу возгорания и не подвергайте себя
            опасности. Отойдите в безопасное место и сообщите о пожаре
            по единому номеру вызова экстренных служб 112.
        </p>

        <p>
            При сообщении постарайтесь описать местоположение возгорания
            и доступные ориентиры. Не возвращайтесь к месту пожара
            до устранения опасности.
        </p>
    </section>

    <section class="fire-advice">
        <h2>Берегите лес от пожаров!</h2>

        <p>
            Даже небольшое возгорание может привести к серьёзным
            последствиям для природы. Ответственное поведение,
            соблюдение противопожарных требований и своевременное
            сообщение об обнаруженном огне помогают защитить лесные
            экосистемы и населённые пункты региона.
        </p>
    </section>

</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
