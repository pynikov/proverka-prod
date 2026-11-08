<?php
require_once __DIR__.'/includes/config.php';
$pageTitle='Карта публичных страниц';require __DIR__.'/includes/admin-layout-start.php';
?>
<h1 class="pf-page-title">Карта публичных страниц</h1><p>В sitemap включены только описание проекта и общедоступные материалы. Кабинеты и отчёты закрыты от индексации.</p><div class="card p-4"><ul><li><a href="/">Главная</a></li><li><a href="/page.php?slug=about">О проекте</a></li><li><a href="/page.php?slug=demo-data">Демонстрационные данные</a></li></ul><a href="/sitemap.xml">Открыть sitemap.xml</a></div>
<?php require __DIR__.'/includes/admin-layout-end.php'; ?>
