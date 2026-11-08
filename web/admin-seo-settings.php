<?php
require_once __DIR__.'/includes/config.php';
require_once __DIR__.'/includes/config.php';
require_once __DIR__.'/includes/functions.php';

$pageTitle = 'SEO Настройки';

$conn = connectDB();
$success = '';
$errors = [];

// Обработка сохранения мета-тегов
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_meta'])) {
    $meta_title = trim($_POST['meta_title'] ?? '');
    $meta_description = trim($_POST['meta_description'] ?? '');
    $meta_keywords = trim($_POST['meta_keywords'] ?? '');
    
    if (empty($meta_title)) {
        $errors[] = 'Укажите Meta Title';
    }
    
    if (empty($errors)) {
        // Проверка существования таблицы
        $check = $conn->query("SHOW TABLES LIKE 'meta_settings'");
        if ($check->num_rows == 0) {
            // Создаем таблицу если не существует
            $conn->query("CREATE TABLE meta_settings (
                id INT PRIMARY KEY AUTO_INCREMENT,
                page_name VARCHAR(255) UNIQUE,
                meta_title VARCHAR(255),
                meta_description TEXT,
                meta_keywords TEXT
            )");
            $conn->query("INSERT INTO meta_settings (page_name, meta_title, meta_description, meta_keywords) 
                         VALUES ('index', '', '', '')");
        }
        
        $stmt = $conn->prepare("UPDATE meta_settings SET meta_title = ?, meta_description = ?, meta_keywords = ? WHERE page_name = 'index'");
        $stmt->bind_param("sss", $meta_title, $meta_description, $meta_keywords);
        
        if ($stmt->execute()) {
            $success = 'Мета-теги успешно обновлены!';
        } else {
            $errors[] = 'Ошибка при сохранении мета-тегов';
        }
    }
}

// Обработка сохранения robots.txt
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_robots'])) {
    $robots_content = $_POST['robots_content'] ?? '';
    $robots_file = __DIR__ . '/robots.txt';
    
    if (file_put_contents($robots_file, $robots_content) !== false) {
        $success = 'robots.txt успешно обновлен!';
    } else {
        $errors[] = 'Ошибка при сохранении robots.txt';
    }
}

// Обработка сохранения .htaccess
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_htaccess'])) {
    $htaccess_content = $_POST['htaccess_content'] ?? '';
    $htaccess_file = __DIR__ . '/.htaccess';
    
    if (file_put_contents($htaccess_file, $htaccess_content) !== false) {
        $success = '.htaccess успешно обновлен!';
    } else {
        $errors[] = 'Ошибка при сохранении .htaccess';
    }
}

// Получение текущих настроек
$check_table = $conn->query("SHOW TABLES LIKE 'meta_settings'");
if ($check_table->num_rows > 0) {
    $meta_result = $conn->query("SELECT * FROM meta_settings WHERE page_name = 'index'");
    if ($meta_result && $meta_result->num_rows > 0) {
        $meta_data = $meta_result->fetch_assoc();
    } else {
        $meta_data = ['meta_title' => '', 'meta_description' => '', 'meta_keywords' => ''];
    }
} else {
    $meta_data = ['meta_title' => '', 'meta_description' => '', 'meta_keywords' => ''];
}

// Чтение файлов
$robots_content = file_exists(__DIR__ . '/robots.txt') ? file_get_contents(__DIR__ . '/robots.txt') : '';
$htaccess_content = file_exists(__DIR__ . '/.htaccess') ? file_get_contents(__DIR__ . '/.htaccess') : '';


// НЕ закрываем $conn здесь - он нужен для admin-layout-start.php
require_once __DIR__.'/includes/admin-layout-start.php';

?>

<!-- Breadcrumb -->
<div class="admin-breadcrumb">
    <ul>
        <li><a href="admin-dashboard.php"><i class="fas fa-home"></i> Главная</a></li>
        <li>SEO Настройки</li>
    </ul>
</div>

<!-- Page Header -->
<div class="page-header">
    <h1><i class="fas fa-cog me-3"></i>SEO Настройки</h1>
    <p>Управление мета-тегами, robots.txt и .htaccess для оптимизации сайта</p>
</div>

<?php if ($success): ?>
    <div class="alert alert-success">
        <i class="fas fa-check-circle me-2"></i><?php echo htmlspecialchars($success); ?>
    </div>
<?php endif; ?>

<?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
        <i class="fas fa-exclamation-circle me-2"></i>
        <ul style="margin: 0; padding-left: 20px;">
            <?php foreach ($errors as $error): ?>
                <li><?php echo htmlspecialchars($error); ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<!-- Tabs -->
<div class="admin-tabs">
    <ul class="admin-tabs-nav">
        <li><a href="#" class="admin-tab-link active" data-tab="tab-meta">
            <i class="fas fa-tags me-2"></i>Мета-теги
        </a></li>
        <li><a href="#" class="admin-tab-link" data-tab="tab-robots">
            <i class="fas fa-robot me-2"></i>robots.txt
        </a></li>
        <li><a href="#" class="admin-tab-link" data-tab="tab-htaccess">
            <i class="fas fa-file-code me-2"></i>.htaccess
        </a></li>
    </ul>
    
    <!-- Tab: Meta Tags -->
    <div id="tab-meta" class="admin-tab-content active">
        <form method="POST">
            <div class="form-group">
                <label class="form-label">
                    <i class="fas fa-heading me-2"></i>Meta Title
                </label>
                <input type="text" name="meta_title" class="form-control" value="<?php echo htmlspecialchars($meta_data['meta_title']); ?>" placeholder="Заголовок страницы для поисковых систем">
                <small class="form-text">Рекомендуемая длина: 50-60 символов</small>
            </div>
            
            <div class="form-group">
                <label class="form-label">
                    <i class="fas fa-align-left me-2"></i>Meta Description
                </label>
                <textarea name="meta_description" class="form-control" rows="4" placeholder="Описание страницы для поисковых систем"><?php echo htmlspecialchars($meta_data['meta_description']); ?></textarea>
                <small class="form-text">Рекомендуемая длина: 150-160 символов</small>
            </div>
            
            <div class="form-group">
                <label class="form-label">
                    <i class="fas fa-key me-2"></i>Meta Keywords
                </label>
                <input type="text" name="meta_keywords" class="form-control" value="<?php echo htmlspecialchars($meta_data['meta_keywords']); ?>" placeholder="Ключевые слова через запятую">
                <small class="form-text">Укажите основные ключевые слова, разделенные запятыми</small>
            </div>
            
            <div class="alert alert-info">
                <strong><i class="fas fa-info-circle me-2"></i>Совет:</strong>
                Мета-теги помогают поисковым системам лучше понять содержимое вашей страницы и могут повлиять на CTR в результатах поиска.
            </div>
            
            <button type="submit" name="save_meta" class="btn btn-primary">
                <i class="fas fa-save me-2"></i>Сохранить мета-теги
            </button>
        </form>
    </div>
    
    <!-- Tab: robots.txt -->
    <div id="tab-robots" class="admin-tab-content">
        <form method="POST">
            <div class="form-group">
                <label class="form-label">
                    <i class="fas fa-robot me-2"></i>Содержимое robots.txt
                </label>
                <textarea name="robots_content" class="form-control code-editor" rows="15" style="font-family: monospace;"><?php echo htmlspecialchars($robots_content); ?></textarea>
                <small class="form-text">Этот файл указывает поисковым роботам, какие страницы индексировать</small>
            </div>
            
            <div class="alert alert-info">
                <strong><i class="fas fa-lightbulb me-2"></i>Пример:</strong>
                <pre style="background: white; padding: 10px; border-radius: 4px; margin-top: 10px;">User-agent: *
Disallow: /admin/
Disallow: /includes/
Allow: /

Sitemap: <?php echo rtrim(BASE_URL, '/'); ?>/sitemap.xml</pre>
            </div>
            
            <button type="submit" name="save_robots" class="btn btn-primary">
                <i class="fas fa-save me-2"></i>Сохранить robots.txt
            </button>
        </form>
    </div>
    
    <!-- Tab: .htaccess -->
    <div id="tab-htaccess" class="admin-tab-content">
        <form method="POST">
            <div class="form-group">
                <label class="form-label">
                    <i class="fas fa-file-code me-2"></i>Содержимое .htaccess
                </label>
                <textarea name="htaccess_content" class="form-control code-editor" rows="20" style="font-family: monospace;"><?php echo htmlspecialchars($htaccess_content); ?></textarea>
                <small class="form-text">Файл конфигурации Apache для редиректов, кеширования и безопасности</small>
            </div>
            
            <div class="alert alert-danger">
                <strong><i class="fas fa-exclamation-triangle me-2"></i>Внимание!</strong>
                Неправильная настройка .htaccess может сделать сайт недоступным. Будьте осторожны при редактировании.
            </div>
            
            <button type="submit" name="save_htaccess" class="btn btn-primary">
                <i class="fas fa-save me-2"></i>Сохранить .htaccess
            </button>
        </form>
    </div>
</div>

<!-- Информационные карточки -->
<div class="row mt-30">
    <div class="col-md-4 mb-20">
        <div class="stat-box">
            <div class="stat-icon" style="background: #28a745;">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="stat-content">
                <div class="stat-label">robots.txt</div>
                <div class="stat-value" style="font-size: 1.2rem;">
                    <?php echo file_exists(__DIR__ . '/robots.txt') ? 'Настроен' : 'Не найден'; ?>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4 mb-20">
        <div class="stat-box">
            <div class="stat-icon" style="background: #17a2b8;">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="stat-content">
                <div class="stat-label">.htaccess</div>
                <div class="stat-value" style="font-size: 1.2rem;">
                    <?php echo file_exists(__DIR__ . '/.htaccess') ? 'Настроен' : 'Не найден'; ?>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4 mb-20">
        <div class="stat-box">
            <div class="stat-icon" style="background: #ffc107; color: #1a1a1a;">
                <i class="fas fa-tags"></i>
            </div>
            <div class="stat-content">
                <div class="stat-label">Мета-теги</div>
                <div class="stat-value" style="font-size: 1.2rem;">
                    <?php echo !empty($meta_data['meta_title']) ? 'Настроены' : 'Не заданы'; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__.'/includes/admin-layout-end.php'; ?>
