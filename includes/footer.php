
<?php

// Используем базовый адрес, определённый в header.php
$footerBaseUrl = isset($baseUrlHtml)
    ? $baseUrlHtml
    : '';
?>

<footer class="footer">

    <p>
        Департамент лесного хозяйства Краснодарского края
    </p>

    <p>
        Учебный проект. Не является официальным сайтом
        органа государственной власти.
    </p>

    <p>
        © 2026
    </p>

    <p>
        <a href="<?= $footerBaseUrl ?>/sitemap.php">
            Карта сайта
        </a>
    </p>

</footer>

<script src="<?= $footerBaseUrl ?>/assets/js/script.js"></script>

</body>
</html>
