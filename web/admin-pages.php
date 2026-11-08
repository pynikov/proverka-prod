<?php
require_once __DIR__.'/includes/config.php';
require_once __DIR__.'/includes/config.php';
require_once __DIR__.'/includes/functions.php';

$pageTitle = 'Управление страницами';

$conn = connectDB();
$success = '';
$errors = [];

// Функция транслитерации для slug
function transliterate($text) {
    $converter = array(
        'а' => 'a', 'б' => 'b', 'в' => 'v', 'г' => 'g', 'д' => 'd',
        'е' => 'e', 'ё' => 'e', 'ж' => 'zh', 'з' => 'z', 'и' => 'i',
        'й' => 'y', 'к' => 'k', 'л' => 'l', 'м' => 'm', 'н' => 'n',
        'о' => 'o', 'п' => 'p', 'р' => 'r', 'с' => 's', 'т' => 't',
        'у' => 'u', 'ф' => 'f', 'х' => 'h', 'ц' => 'c', 'ч' => 'ch',
        'ш' => 'sh', 'щ' => 'sch', 'ь' => '', 'ы' => 'y', 'ъ' => '',
        'э' => 'e', 'ю' => 'yu', 'я' => 'ya',
    );
    
    $text = mb_strtolower($text);
    $text = strtr($text, $converter);
    $text = preg_replace('/[^a-z0-9\s-]/', '', $text);
    $text = preg_replace('/[\s-]+/', '-', $text);
    $text = trim($text, '-');
    
    return $text;
}

// Удаление страницы
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $conn->query("DELETE FROM pages WHERE id = $id");
    $success = 'Страница успешно удалена!';
}

// Изменение статуса
if (isset($_GET['action']) && $_GET['action'] === 'toggle_status' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $conn->query("UPDATE pages SET status = IF(status = 'published', 'draft', 'published') WHERE id = $id");
    $success = 'Статус страницы изменен!';
}

// Сохранение/обновление страницы
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_page'])) {
    $id = isset($_POST['page_id']) ? (int)$_POST['page_id'] : 0;
    $title = trim($_POST['title'] ?? '');
    $slug = trim($_POST['slug'] ?? '');
    $content = $_POST['content'] ?? '';
    $meta_title = trim($_POST['meta_title'] ?? '');
    $meta_description = trim($_POST['meta_description'] ?? '');
    $meta_keywords = trim($_POST['meta_keywords'] ?? '');
    $status = $_POST['status'] ?? 'draft';
    
    // Автогенерация slug если пустой
    if (empty($slug) && !empty($title)) {
        $slug = transliterate($title);
    }
    
    if (empty($title)) {
        $errors[] = 'Укажите заголовок страницы';
    }
    
    if (empty($slug)) {
        $errors[] = 'Укажите slug (ЧПУ URL)';
    }
    
    if (empty($errors)) {
        if ($id > 0) {
            // Обновление
            $stmt = $conn->prepare("UPDATE pages SET title = ?, slug = ?, content = ?, meta_title = ?, meta_description = ?, meta_keywords = ?, status = ? WHERE id = ?");
            $stmt->bind_param("sssssssi", $title, $slug, $content, $meta_title, $meta_description, $meta_keywords, $status, $id);
        } else {
            // Создание
            $stmt = $conn->prepare("INSERT INTO pages (title, slug, content, meta_title, meta_description, meta_keywords, status) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("sssssss", $title, $slug, $content, $meta_title, $meta_description, $meta_keywords, $status);
        }
        
        if ($stmt->execute()) {
            $success = $id > 0 ? 'Страница успешно обновлена!' : 'Страница успешно создана!';
        } else {
            $errors[] = 'Ошибка при сохранении: ' . $stmt->error;
        }
    }
}

// Получение всех страниц
$pages_result = $conn->query("SELECT * FROM pages ORDER BY created_at DESC");

// Получение данных для редактирования
$edit_page = null;
if (isset($_GET['edit']) && $_GET['edit'] > 0) {
    $edit_id = (int)$_GET['edit'];
    $edit_result = $conn->query("SELECT * FROM pages WHERE id = $edit_id");
    if ($edit_result && $edit_result->num_rows > 0) {
        $edit_page = $edit_result->fetch_assoc();
    }
}


// НЕ закрываем $conn здесь - он нужен для admin-layout-start.php
require_once __DIR__.'/includes/admin-layout-start.php';

?>

<!-- Breadcrumb -->
<div class="admin-breadcrumb">
    <ul>
        <li><a href="admin-dashboard.php"><i class="fas fa-home"></i> Главная</a></li>
        <li>Управление страницами</li>
    </ul>
</div>

<!-- Page Header -->
<div class="page-header">
    <h1><i class="fas fa-file-alt me-3"></i>Управление страницами</h1>
    <p>Создание и редактирование статических страниц с SEO оптимизацией</p>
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
        <li><a href="#" class="admin-tab-link <?php echo !$edit_page ? 'active' : ''; ?>" data-tab="tab-list">
            <i class="fas fa-list me-2"></i>Все страницы
        </a></li>
        <li><a href="#" class="admin-tab-link <?php echo $edit_page ? 'active' : ''; ?>" data-tab="tab-create">
            <i class="fas fa-plus me-2"></i><?php echo $edit_page ? 'Редактировать' : 'Создать страницу'; ?>
        </a></li>
    </ul>
    
    <!-- Tab: List -->
    <div id="tab-list" class="admin-tab-content <?php echo !$edit_page ? 'active' : ''; ?>">
        <div class="data-table-wrapper">
            <div class="data-table-header">
                <h3><i class="fas fa-file-alt me-2"></i>Список страниц (<?php echo $pages_result->num_rows; ?>)</h3>
                <div class="data-table-tools">
                    <div class="search-box">
                        <i class="fas fa-search"></i>
                        <input type="text" placeholder="Поиск..." class="search-input">
                    </div>
                </div>
            </div>
            
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Заголовок</th>
                        <th>Адрес страницы</th>
                        <th>Статус</th>
                        <th>Дата создания</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody class="table-searchable">
                    <?php while ($page = $pages_result->fetch_assoc()): ?>
                    <tr>
                        <td><strong>#<?php echo $page['id']; ?></strong></td>
                        <td>
                            <strong><?php echo htmlspecialchars($page['title']); ?></strong>
                            <?php if ($page['status'] === 'published'): ?>
                                <br><small><a href="page.php?slug=<?php echo $page['slug']; ?>" target="_blank" style="color: #007bff;">
                                    <i class="fas fa-external-link-alt"></i> Просмотр
                                </a></small>
                            <?php endif; ?>
                        </td>
                        <td><code><?php echo htmlspecialchars($page['slug']); ?></code></td>
                        <td>
                            <?php if ($page['status'] === 'published'): ?>
                                <span class="badge" style="background: #28a745; color: white;">Опубликовано</span>
                            <?php else: ?>
                                <span class="badge" style="background: #6c757d; color: white;">Черновик</span>
                            <?php endif; ?>
                        </td>
                        <td><?php echo date('d.m.Y H:i', strtotime($page['created_at'])); ?></td>
                        <td>
                            <div class="action-buttons">
                                <a href="?edit=<?php echo $page['id']; ?>" class="btn-action btn-edit" title="Редактировать">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="?action=toggle_status&id=<?php echo $page['id']; ?>" class="btn-action btn-toggle" title="Изменить статус">
                                    <i class="fas fa-exchange-alt"></i>
                                </a>
                                <a href="?action=delete&id=<?php echo $page['id']; ?>" class="btn-action btn-delete" title="Удалить">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- Tab: Create/Edit -->
    <div id="tab-create" class="admin-tab-content <?php echo $edit_page ? 'active' : ''; ?>">
        <form method="POST">
            <?php if ($edit_page): ?>
                <input type="hidden" name="page_id" value="<?php echo $edit_page['id']; ?>">
            <?php endif; ?>
            
            <div class="row">
                <div class="col-md-8">
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-heading me-2"></i>Заголовок страницы *
                        </label>
                        <input type="text" name="title" id="page-title" class="form-control" value="<?php echo $edit_page ? htmlspecialchars($edit_page['title']) : ''; ?>" placeholder="Введите заголовок" required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-link me-2"></i>Адрес страницы *
                        </label>
                        <input type="text" name="slug" id="page-slug" class="form-control" value="<?php echo $edit_page ? htmlspecialchars($edit_page['slug']) : ''; ?>" placeholder="url-stranitsy">
                        <small class="form-text">Оставьте пустым для автогенерации из заголовка</small>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-align-left me-2"></i>Содержимое страницы
                        </label>
                        <div id="editor-container" style="height: 400px; background: white; border: 1px solid #e0e0e0; border-radius: 4px;"></div>
                        <textarea name="content" id="page-content" style="display: none;"><?php echo $edit_page ? htmlspecialchars($edit_page['content']) : ''; ?></textarea>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-toggle-on me-2"></i>Статус публикации
                        </label>
                        <select name="status" class="form-control">
                            <option value="draft" <?php echo ($edit_page && $edit_page['status'] === 'draft') ? 'selected' : ''; ?>>Черновик</option>
                            <option value="published" <?php echo ($edit_page && $edit_page['status'] === 'published') ? 'selected' : ''; ?>>Опубликовано</option>
                        </select>
                    </div>
                    
                    <hr>
                    
                    <h4 style="margin-bottom: 15px;"><i class="fas fa-search me-2"></i>SEO настройки</h4>
                    
                    <div class="form-group">
                        <label class="form-label">Meta Title</label>
                        <input type="text" name="meta_title" class="form-control" value="<?php echo $edit_page ? htmlspecialchars($edit_page['meta_title']) : ''; ?>" placeholder="SEO заголовок">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Meta Description</label>
                        <textarea name="meta_description" class="form-control" rows="3" placeholder="SEO описание"><?php echo $edit_page ? htmlspecialchars($edit_page['meta_description']) : ''; ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Meta Keywords</label>
                        <input type="text" name="meta_keywords" class="form-control" value="<?php echo $edit_page ? htmlspecialchars($edit_page['meta_keywords']) : ''; ?>" placeholder="ключ1, ключ2">
                    </div>
                </div>
            </div>
            
            <div class="form-group" style="margin-top: 20px;">
                <button type="submit" name="save_page" class="btn btn-primary">
                    <i class="fas fa-save me-2"></i><?php echo $edit_page ? 'Обновить страницу' : 'Создать страницу'; ?>
                </button>
                <?php if ($edit_page): ?>
                    <a href="admin-pages.php" class="btn" style="background: #6c757d; color: white; margin-left: 10px;">
                        <i class="fas fa-times me-2"></i>Отмена
                    </a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<!-- Quill.js Editor -->



<style>
.ql-container {
    font-size: 16px;
}
.ql-editor {
    min-height: 350px;
}
.action-buttons {
    display: flex;
    gap: 8px;
}
.btn-action {
    width: 32px;
    height: 32px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 4px;
    color: white;
    text-decoration: none;
    transition: all 0.3s;
}
.btn-edit { background: #007bff; }
.btn-edit:hover { background: #0056b3; }
.btn-toggle { background: #ffc107; }
.btn-toggle:hover { background: #e0a800; }
.btn-delete { background: #dc3545; }
.btn-delete:hover { background: #c82333; }
</style>

<script nonce="<?=sanitize($GLOBALS['portfolio_nonce'])?>">
const source=document.getElementById('page-content');const preview=document.getElementById('editor-container');if(source&&preview){preview.textContent=source.value;preview.style.whiteSpace='pre-wrap';}
</script>

<?php require_once __DIR__.'/includes/admin-layout-end.php'; ?>
