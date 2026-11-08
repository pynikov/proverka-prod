<?php
require_once __DIR__.'/includes/config.php';
require_once __DIR__.'/includes/config.php';

// Получение slug из URL
$slug = $_GET['slug'] ?? '';

if (empty($slug)) {
    portfolio_error(404,'Страница не найдена.');
}

// Подключение к БД
$conn = connectDB();

// Получение страницы
$stmt = $conn->prepare("SELECT * FROM pages WHERE slug = ? AND status = 'published'");
$stmt->bind_param("s", $slug);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    $conn->close();portfolio_error(404,'Страница не найдена.');
}

$page = $result->fetch_assoc();
$conn->close();

// Установка мета-тегов
$pageTitle = !empty($page['meta_title']) ? $page['meta_title'] : $page['title'];
$metaDescription = $page['meta_description'] ?? '';
$metaKeywords = $page['meta_keywords'] ?? '';

// Подключение header
include_once __DIR__.'/includes/header.php';
?>

<div class="container" style="padding: 40px 20px; max-width: 1200px; margin: 0 auto;">
    <div class="page-content" style="background: white; padding: 40px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
        <h1 style="margin-bottom: 30px; color: #1a1a1a; font-size: 2.5rem; font-weight: 700;">
            <?php echo htmlspecialchars($page['title']); ?>
        </h1>
        
        <div class="page-meta" style="margin-bottom: 30px; padding-bottom: 20px; border-bottom: 2px solid #e0e0e0; color: #6c757d; font-size: 0.9rem;">
            <i class="fas fa-calendar-alt"></i> Опубликовано: <?php echo date('d.m.Y', strtotime($page['created_at'])); ?>
            <?php if ($page['updated_at'] != $page['created_at']): ?>
                | <i class="fas fa-edit"></i> Обновлено: <?php echo date('d.m.Y', strtotime($page['updated_at'])); ?>
            <?php endif; ?>
        </div>
        
        <div class="page-body" style="line-height: 1.8; font-size: 1.1rem; color: #333;">
            <?php echo portfolio_safe_html((string)$page['content']); ?>
        </div>
    </div>
    
    <div style="margin-top: 30px; text-align: center;">
        <a href="index.php" class="btn" style="display: inline-block; padding: 12px 30px; background: #1a1a1a; color: white; text-decoration: none; border-radius: 4px; transition: all 0.3s;">
            <i class="fas fa-arrow-left me-2"></i>На главную
        </a>
    </div>
</div>

<style>
.page-body h1, .page-body h2, .page-body h3, .page-body h4, .page-body h5, .page-body h6 {
    margin-top: 30px;
    margin-bottom: 15px;
    font-weight: 600;
    color: #1a1a1a;
}

.page-body h2 { font-size: 2rem; }
.page-body h3 { font-size: 1.75rem; }
.page-body h4 { font-size: 1.5rem; }
.page-body h5 { font-size: 1.25rem; }
.page-body h6 { font-size: 1.1rem; }

.page-body p {
    margin-bottom: 20px;
}

.page-body ul, .page-body ol {
    margin-bottom: 20px;
    padding-left: 30px;
}

.page-body li {
    margin-bottom: 10px;
}

.page-body a {
    color: #007bff;
    text-decoration: none;
    border-bottom: 1px solid #007bff;
    transition: all 0.3s;
}

.page-body a:hover {
    color: #0056b3;
    border-bottom-color: #0056b3;
}

.page-body img {
    max-width: 100%;
    height: auto;
    border-radius: 8px;
    margin: 20px 0;
}

.page-body code {
    background: #f8f9fa;
    padding: 2px 6px;
    border-radius: 3px;
    font-family: 'Courier New', monospace;
    font-size: 0.9em;
    color: #d63384;
}

.page-body blockquote {
    border-left: 4px solid #007bff;
    padding-left: 20px;
    margin: 20px 0;
    color: #6c757d;
    font-style: italic;
}

.page-body strong {
    font-weight: 600;
}

.page-body em {
    font-style: italic;
}

.btn:hover {
    background: #2d2d2d !important;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}
</style>

<?php include_once __DIR__.'/includes/footer.php'; ?>
