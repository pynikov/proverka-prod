<?php
// Подключаем конфигурацию
require_once __DIR__ . '/config.php';

// Запускаем сессию, если она еще не запущена
if (session_status() === PHP_SESSION_NONE) {
    if (session_status() === PHP_SESSION_NONE) session_start();
}

// Получаем мета-теги из базы данных
$meta_title = '';
$meta_description = '';
$meta_keywords = '';

// Определяем текущую страницу
$current_page = basename($_SERVER['PHP_SELF'], '.php');
if ($current_page == 'index') {
    // Для главной страницы
    $conn = connectDB();
    $stmt = $conn->prepare("SELECT * FROM meta_settings WHERE page_name = 'index'");
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $meta_data = $result->fetch_assoc();
        $meta_title = $meta_data['meta_title'];
        $meta_description = $meta_data['meta_description'];
        $meta_keywords = $meta_data['meta_keywords'];
    }
    $conn->close();
}

// Если мета-теги не найдены, используем значения по умолчанию
if (empty($meta_title)) {
    $meta_title = isset($pageTitle) ? $pageTitle . ' - Проверка контрагентов' : 'Проверка контрагентов - Безопасность вашего бизнеса';
}
if (empty($meta_description)) {
    $meta_description = 'Реквизиты компаний, примеры отчётов, история запросов и личный кабинет сервиса проверки контрагентов.';
}
$publicCanonicalPaths = [
    'index.php' => '/',
    'services.php' => '/services.php',
    'how-it-works.php' => '/how-it-works.php',
    'faq.php' => '/faq.php',
    'search.php' => '/search.php',
];
$publicCanonical = rtrim(BASE_URL, '/') . ($publicCanonicalPaths[$GLOBALS['portfolio_route'] ?? ''] ?? '/');

$presentationHome=in_array(parse_url($_SERVER['REQUEST_URI']??'/',PHP_URL_PATH)?:'/',['/','/index.php'],true)&&(http_response_code()?:200)===200;
$presentationName='Проверка контрагентов';
$presentationTitle='Проверка контрагентов — примеры отчётов · демоверсия';
$presentationDescription='Демонстрация сервиса проверки контрагентов: открытые реквизиты компаний, примеры отчётов и кабинеты. Ранний прототип 2024–2025 годов в режиме просмотра.';
$presentationKeywords='проверка контрагентов, реквизиты компаний, примеры отчётов, демоверсия, портфолио';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($presentationHome?$presentationTitle:$meta_title,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8'); ?></title>
    <meta name="description" content="<?php echo htmlspecialchars($presentationHome?$presentationDescription:$meta_description,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8'); ?>">
    <?php if ($presentationHome||!empty($meta_keywords)): ?>
    <meta name="keywords" content="<?php echo htmlspecialchars($presentationHome?$presentationKeywords:$meta_keywords,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8'); ?>">
    <?php endif; ?>
    <link rel="stylesheet" href="/assets/vendor/bootstrap.min.css">
    <link rel="stylesheet" href="/assets/vendor/fontawesome/css/all.min.css">
    <link rel="stylesheet" href="<?php echo rtrim(BASE_URL,'/'); ?>/css/style.css">
    <link rel="stylesheet" href="<?php echo rtrim(BASE_URL,'/'); ?>/css/new-stats-style.css">
    <link rel="icon" href="/assets/favicon.svg" type="image/svg+xml"><?php if(in_array($GLOBALS['portfolio_route']??'', ['search.php','services.php','how-it-works.php','faq.php'],true)): ?><link rel="stylesheet" href="/css/ui-audit.css?v=20261108-1"><?php endif; ?>
<link rel="stylesheet" href="/css/demo-access.css"><link rel="canonical" href="<?=sanitize($publicCanonical)?>"><script src="/assets/vendor/bootstrap.bundle.min.js" defer></script><script src="/js/demo-access.js" defer></script><link rel="stylesheet" href="/css/demo-rail.css"><script src="/js/demo-rail.js" defer></script><?php if($presentationHome): ?>
<meta name="robots" content="index, follow, max-image-preview:large">
<meta property="og:type" content="website"><meta property="og:locale" content="ru_RU">
<meta property="og:site_name" content="<?=sanitize($presentationName)?>">
<meta property="og:title" content="<?=sanitize($presentationTitle)?>">
<meta property="og:description" content="<?=sanitize($presentationDescription)?>">
<meta property="og:url" content="<?=sanitize(BASE_URL)?>">
<link rel="stylesheet" href="/css/demo-presentation.css?v=20261108-1">
<script src="/js/demo-presentation.js?v=20261201-notice" defer></script>
<?php endif; ?>
</head>
<body>
<?php if($presentationHome): ?>
<dialog id="demo-presentation" aria-modal="false" aria-labelledby="presentation-title" aria-describedby="presentation-description">
 <button type="button" class="presentation-close" data-presentation-close aria-label="Закрыть окно"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18"/></svg></button>
 <p class="presentation-eyebrow">Ранний прототип · 2024–2025</p>
 <h2 id="presentation-title">Проверка контрагентов</h2>
 <p class="presentation-description" id="presentation-description">Сайт сохранён для презентации интерфейсов и возможностей проекта в портфолио.</p>
 <div class="presentation-mode"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="5" y="10" width="14" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3M12 14v3"/></svg><div><strong>Только просмотр</strong><p>Сохранение, удаление и отправка данных отключены.</p></div></div>
 <div class="presentation-actions"><button type="button" class="presentation-action" data-presentation-close>Смотреть сайт</button><a class="presentation-action presentation-secondary" href="/login.php">Кабинеты</a></div>
</dialog>
<?php endif; ?>
<?php require __DIR__."/demo-access.php"; ?>
    <header class="bg-dark text-white py-3">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-4 col-md-6 text-center text-md-start mb-3 mb-md-0">
                    <a href="<?php echo BASE_URL; ?>" class="text-decoration-none">
                        <span class="h3 text-white mb-0">
                            <i class="fas fa-shield-alt me-2"></i>
                            <span class="fw-bold text-primary">Проверка</span>Контрагентов
                        </span>
                    </a>
                </div>
                <div class="col-lg-8 col-md-6 d-flex justify-content-center justify-content-md-end">
                    <a class="support-badge text-decoration-none" href="/support.php" aria-label="Обратиться в поддержку"><i class="fas fa-headset support-icon" aria-hidden="true"></i><span class="support-text">Поддержка в личном кабинете</span><i class="fas fa-arrow-right ms-2" aria-hidden="true"></i></a>
                </div>
            </div>
        </div>
    </header>
    
    <?php require __DIR__.'/public-menu.php'; ?>
    
