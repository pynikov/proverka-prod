<?php require_once __DIR__.'/includes/config.php';$pageTitle='Как это работает';require __DIR__.'/includes/public-header.php';?>
<main class="container py-5 pf-public-page">
<h1>Как это работает</h1><p class="lead mb-4">От поиска компании до просмотра истории — три шага.</p>
<div class="row g-4">
<div class="col-md-4"><article class="card h-100"><div class="card-body p-4"><span class="badge bg-primary mb-3">Шаг 1</span><h2 class="h4">Найдите компанию</h2><p>Укажите название, ИНН, ОГРН или сайт. Например, найдите «Сбербанк» по ИНН 7707083893 или «Яндекс» по названию.</p></div></article></div>
<div class="col-md-4"><article class="card h-100"><div class="card-body p-4"><span class="badge bg-primary mb-3">Шаг 2</span><h2 class="h4">Откройте отчёт</h2><p>Просмотрите реквизиты и ссылки на источники, затем последовательно изучите разделы. Для публичных примеров вход в кабинет не требуется.</p></div></article></div>
<div class="col-md-4"><article class="card h-100"><div class="card-body p-4"><span class="badge bg-primary mb-3">Шаг 3</span><h2 class="h4">Посмотрите историю</h2><p>Выберите демонстрационный кабинет клиента. Здесь находятся сохранённые проверки, история запросов, оплаты и обращения в поддержку.</p></div></article></div>
</div><div class="d-flex flex-wrap gap-3 mt-4"><a href="/search.php" class="btn btn-primary">Начать с примеров</a><a href="/login.php" class="btn btn-outline-primary">Выбрать кабинет</a></div>
<section class="mt-5"><h2 class="h3">Что важно при просмотре</h2><p>Отчёт показывает сведения на дату подготовки. Открытые реквизиты компаний в примерах отделены от вымышленных запросов, оплат и переписки. Демоверсия не проводит оплату и не отправляет внешние письма.</p><a href="/page.php?slug=demo-data">Подробнее о данных демоверсии</a></section>
</main>
<?php require __DIR__.'/includes/public-footer.php';?>
