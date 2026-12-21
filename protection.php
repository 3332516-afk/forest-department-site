
<?php

$pageTitle = 'Охрана и защита лесов';

include __DIR__ . '/includes/header.php';

$imageBase = isset($baseUrlHtml) ? $baseUrlHtml : '';

?>

<style>

/* Вступительный блок */

.protection-hero {
    display: grid;
    grid-template-columns: 1fr 1fr;
    align-items: center;
    gap: 30px;
    padding: 25px;
    margin-bottom: 35px;
    background: #EAF2EA;
    border-left: 5px solid #245B3A;
    border-radius: 7px;
}

.protection-hero img {
    width: 100%;
    height: 280px;
    object-fit: cover;
    border-radius: 7px;
}

.protection-hero p {
    line-height: 1.7;
    font-size: 17px;
}

.protection-hero h1 {
    font-size: 30px;
    line-height: 1.3;
}

/* Информационные материалы */

.protection-articles {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 22px;
    margin: 25px 0 35px;
}

.protection-article {
    padding: 25px;
    background: #FFFFFF;
    border: 1px solid #D5E2D5;
    border-radius: 7px;
    border-top: 4px solid #3D7A50;
    box-shadow: 0 3px 10px rgba(0, 0, 0, 0.05);
}

.protection-article h3 {
    color: #245B3A;
    font-size: 21px;
    margin-bottom: 14px;
}

.protection-article p {
    line-height: 1.7;
    margin-bottom: 10px;
}

.protection-number {
    display: inline-block;
    margin-bottom: 12px;
    color: #3D7A50;
    font-weight: bold;
    font-size: 14px;
}

/* Рекомендации посетителям */

.protection-advice {
    padding: 25px;
    margin: 35px 0;
    background: #EAF2EA;
    border-left: 5px solid #245B3A;
    border-radius: 6px;
}

.protection-advice h2 {
    margin-top: 0;
}

.protection-advice li {
    margin-bottom: 12px;
    line-height: 1.6;
}

/* Режим для слабовидящих */

body.accessibility-mode .protection-hero,
body.accessibility-mode .protection-article,
body.accessibility-mode .protection-advice {
    background: #000000;
    color: #FFFFFF;
    border: 2px solid #FFFFFF;
}

body.accessibility-mode .protection-hero h1,
body.accessibility-mode .protection-hero p,
body.accessibility-mode .protection-article h3,
body.accessibility-mode .protection-article p,
body.accessibility-mode .protection-advice h2,
body.accessibility-mode .protection-advice li {
    color: #FFFFFF;
}

body.accessibility-mode .protection-number {
    color: #FFFF00;
}

/* Мобильная адаптация */

@media (max-width: 750px) {

    .protection-hero {
        grid-template-columns: 1fr;
    }

    .protection-hero img {
        height: 230px;
    }

    .protection-articles {
        grid-template-columns: 1fr;
    }

}

@media (max-width: 500px) {

    .protection-hero {
        padding: 18px;
    }

    .protection-hero h1 {
        font-size: 25px;
    }

    .protection-article {
        padding: 18px;
    }

}

</style>


<main class="container">

    <!-- Вступительный блок -->

    <section class="protection-hero">

        <div>

            <h1>Охрана и защита лесов</h1>

            <p>
                Охрана и защита лесов являются важными направлениями
                лесного хозяйства Краснодарского края. Их основная
                задача — сохранение лесных ресурсов, предупреждение
                нарушений и поддержание благоприятного состояния
                лесных экосистем.
            </p>

            <p>
                Сохранение лесов требует постоянного внимания,
                профилактической работы и ответственного отношения
                общества к природным территориям.
            </p>

        </div>

        <div>

            <img
                src="<?= $imageBase ?>/assets/images/forest-main.jpg"
                alt="Зелёный лесной массив"
                loading="lazy"
            >

        </div>

    </section>


    <h2 class="section-title">
        Основные направления охраны лесов
    </h2>

    <p>
        Сохранение лесных территорий включает несколько
        взаимосвязанных направлений. Каждое из них направлено
        на предупреждение негативного воздействия на лесные
        насаждения и природную среду.
    </p>


    <!-- Пять информационных материалов -->

    <section class="protection-articles">


        <article class="protection-article">

            <span class="protection-number">
                ИНФОРМАЦИОННЫЙ МАТЕРИАЛ 01
            </span>

            <h3>
                Предупреждение незаконных рубок
            </h3>

            <p>
                Незаконная вырубка деревьев приводит к сокращению
                лесных ресурсов, нарушению естественных мест
                обитания животных и изменению природного ландшафта.
            </p>

            <p>
                Важную роль в сохранении лесов играют контроль
                за состоянием лесных территорий, предупреждение
                нарушений и информирование населения
                о необходимости соблюдения лесного законодательства.
            </p>

        </article>


        <article class="protection-article">

            <span class="protection-number">
                ИНФОРМАЦИОННЫЙ МАТЕРИАЛ 02
            </span>

            <h3>
                Защита лесов от вредителей и болезней
            </h3>

            <p>
                Лесные насаждения могут подвергаться воздействию
                насекомых-вредителей, грибковых заболеваний
                и других неблагоприятных факторов.
            </p>

            <p>
                Для сохранения здоровья лесов необходимо наблюдать
                за состоянием деревьев, выявлять признаки
                повреждений и своевременно организовывать
                соответствующие защитные мероприятия.
            </p>

        </article>


        <article class="protection-article">

            <span class="protection-number">
                ИНФОРМАЦИОННЫЙ МАТЕРИАЛ 03
            </span>

            <h3>
                Мониторинг состояния лесных насаждений
            </h3>

            <p>
                Наблюдение за состоянием лесов позволяет выявлять
                изменения растительности, повреждения деревьев
                и другие признаки неблагоприятного воздействия.
            </p>

            <p>
                Систематический мониторинг помогает определять
                участки, требующие дополнительного внимания,
                и планировать необходимые природоохранные работы.
            </p>

        </article>


        <article class="protection-article">

            <span class="protection-number">
                ИНФОРМАЦИОННЫЙ МАТЕРИАЛ 04
            </span>

            <h3>
                Защита лесов от загрязнения
            </h3>

            <p>
                Загрязнение лесных территорий бытовыми отходами
                отрицательно влияет на состояние окружающей среды,
                почву, растительность и животных.
            </p>

            <p>
                Сохранение чистоты лесов предполагает организацию
                профилактической работы, экологическое
                просвещение и ответственное поведение посетителей.
            </p>

        </article>


        <article class="protection-article">

            <span class="protection-number">
                ИНФОРМАЦИОННЫЙ МАТЕРИАЛ 05
            </span>

            <h3>
                Экологическое просвещение населения
            </h3>

            <p>
                Формирование бережного отношения к природе
                является важным условием сохранения лесных
                ресурсов для будущих поколений.
            </p>

            <p>
                Информирование граждан о правилах поведения
                в лесу, необходимости предотвращения загрязнения
                и соблюдения требований безопасности способствует
                снижению негативного воздействия на природные территории.
            </p>

        </article>


    </section>


    <!-- Практические рекомендации -->

    <section class="protection-advice">

        <h2>Полезные рекомендации посетителям леса</h2>

        <ul>

            <li>
                Не оставляйте бытовой мусор на лесных территориях.
            </li>

            <li>
                Не повреждайте деревья, кустарники и другие растения.
            </li>

            <li>
                Не разводите костры в запрещённых местах.
            </li>

            <li>
                Соблюдайте установленные правила посещения лесов.
            </li>

            <li>
                Не допускайте загрязнения водоёмов и почвы.
            </li>

            <li>
                При обнаружении признаков нарушения правил
                сообщайте в соответствующие компетентные службы.
            </li>

        </ul>

    </section>


    <p>
        Сохранение лесных ресурсов зависит не только от
        природоохранных мероприятий, но и от ответственного
        отношения каждого человека к окружающей среде.
    </p>


</main>


<?php include __DIR__ . '/includes/footer.php'; ?>

