<?php
require_once __DIR__.'/includes/config.php';
require_once __DIR__.'/includes/config.php';
require_once __DIR__.'/includes/functions.php';

$pageTitle = 'Поисковые промты';

$conn = connectDB();
$success = '';
$errors = [];

// Удаление набора промтов
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $conn->query("DELETE FROM prompts WHERE id = $id");
    $success = 'Набор промтов успешно удален!';
}

// Изменение статуса активности
if (isset($_GET['action']) && $_GET['action'] === 'toggle_active' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $conn->query("UPDATE prompts SET is_active = IF(is_active = 1, 0, 1) WHERE id = $id");
    $success = 'Статус набора промтов изменен!';
}

// Сохранение/обновление набора промтов
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_prompts'])) {
    $id = isset($_POST['prompt_id']) ? (int)$_POST['prompt_id'] : 0;
    $name = trim($_POST['name'] ?? '');
    $prompt_1 = trim($_POST['prompt_1'] ?? '');
    $prompt_2 = trim($_POST['prompt_2'] ?? '');
    $prompt_3 = trim($_POST['prompt_3'] ?? '');
    $prompt_4 = trim($_POST['prompt_4'] ?? '');
    $prompt_5 = trim($_POST['prompt_5'] ?? '');
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    
    if (empty($name)) {
        $errors[] = 'Укажите название набора промтов';
    }
    
    if (empty($prompt_1)) {
        $errors[] = 'Промт 1 обязателен для заполнения';
    }
    
    if (empty($errors)) {
        if ($id > 0) {
            // Обновление
            $stmt = $conn->prepare("UPDATE prompts SET name = ?, prompt_1 = ?, prompt_2 = ?, prompt_3 = ?, prompt_4 = ?, prompt_5 = ?, is_active = ? WHERE id = ?");
            $stmt->bind_param("ssssssii", $name, $prompt_1, $prompt_2, $prompt_3, $prompt_4, $prompt_5, $is_active, $id);
        } else {
            // Создание
            $stmt = $conn->prepare("INSERT INTO prompts (name, prompt_1, prompt_2, prompt_3, prompt_4, prompt_5, is_active) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssssi", $name, $prompt_1, $prompt_2, $prompt_3, $prompt_4, $prompt_5, $is_active);
        }
        
        if ($stmt->execute()) {
            $success = $id > 0 ? 'Набор промтов успешно обновлен!' : 'Набор промтов успешно создан!';
            $_GET['edit'] = null; // Сбрасываем режим редактирования
        } else {
            $errors[] = 'Ошибка при сохранении: ' . $stmt->error;
        }
    }
}

// Получение всех наборов промтов
$prompts_result = $conn->query("SELECT * FROM prompts ORDER BY created_at DESC");

// Получение данных для редактирования
$edit_prompt = null;
if (isset($_GET['edit']) && $_GET['edit'] > 0) {
    $edit_id = (int)$_GET['edit'];
    $edit_result = $conn->query("SELECT * FROM prompts WHERE id = $edit_id");
    if ($edit_result && $edit_result->num_rows > 0) {
        $edit_prompt = $edit_result->fetch_assoc();
    }
}


// НЕ закрываем $conn здесь - он нужен для admin-layout-start.php
require_once __DIR__.'/includes/admin-layout-start.php';

?>

<!-- Breadcrumb -->
<div class="admin-breadcrumb">
    <ul>
        <li><a href="admin-dashboard.php"><i class="fas fa-home"></i> Главная</a></li>
        <li>Поисковые промты</li>
    </ul>
</div>

<!-- Page Header -->
<div class="page-header">
    <h1><i class="fas fa-comments me-3"></i>Поисковые промты</h1>
    <p>Управление наборами промтов для анализа компаний по ИНН или веб-сайту</p>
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
        <li><a href="#" class="admin-tab-link <?php echo !$edit_prompt ? 'active' : ''; ?>" data-tab="tab-list">
            <i class="fas fa-list me-2"></i>Все наборы промтов
        </a></li>
        <li><a href="#" class="admin-tab-link <?php echo $edit_prompt ? 'active' : ''; ?>" data-tab="tab-create">
            <i class="fas fa-plus me-2"></i><?php echo $edit_prompt ? 'Редактировать' : 'Создать набор'; ?>
        </a></li>
    </ul>
    
    <!-- Tab: List -->
    <div id="tab-list" class="admin-tab-content <?php echo !$edit_prompt ? 'active' : ''; ?>">
        <div class="data-table-wrapper">
            <div class="data-table-header">
                <h3><i class="fas fa-comments me-2"></i>Список наборов промтов (<?php echo $prompts_result->num_rows; ?>)</h3>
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
                        <th>Название</th>
                        <th>Количество промтов</th>
                        <th>Статус</th>
                        <th>Дата создания</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody class="table-searchable">
                    <?php while ($prompt = $prompts_result->fetch_assoc()): ?>
                    <?php
                        $prompts_count = 0;
                        for ($i = 1; $i <= 5; $i++) {
                            if (!empty($prompt["prompt_$i"])) $prompts_count++;
                        }
                    ?>
                    <tr>
                        <td><strong>#<?php echo $prompt['id']; ?></strong></td>
                        <td>
                            <strong><?php echo htmlspecialchars($prompt['name']); ?></strong>
                        </td>
                        <td>
                            <span class="badge" style="background: #007bff; color: white;">
                                <?php echo $prompts_count; ?> из 5 промтов
                            </span>
                        </td>
                        <td>
                            <?php if ($prompt['is_active']): ?>
                                <span class="badge" style="background: #28a745; color: white;">Активен</span>
                            <?php else: ?>
                                <span class="badge" style="background: #6c757d; color: white;">Неактивен</span>
                            <?php endif; ?>
                        </td>
                        <td><?php echo date('d.m.Y H:i', strtotime($prompt['created_at'])); ?></td>
                        <td>
                            <div class="action-buttons">
                                <a href="?edit=<?php echo $prompt['id']; ?>" class="btn-action btn-edit" title="Редактировать">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="?action=toggle_active&id=<?php echo $prompt['id']; ?>" class="btn-action btn-toggle" title="Изменить статус">
                                    <i class="fas fa-power-off"></i>
                                </a>
                                <a href="?action=delete&id=<?php echo $prompt['id']; ?>" class="btn-action btn-delete" title="Удалить">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
        
        <div class="alert alert-info" style="margin-top: 20px;">
            <h5><i class="fas fa-info-circle me-2"></i>Как работают промты:</h5>
            <ul style="margin: 10px 0 0 20px; line-height: 1.8;">
                <li>Каждый набор содержит до 5 промтов</li>
                <li>Промты выполняются последовательно (1 → 2 → 3 → 4 → 5)</li>
                <li>Результаты всех промтов склеиваются в единый отчет</li>
                <li>Активным может быть только один набор (используется для поиска)</li>
                <li>Неактивные наборы сохраняются для переключения</li>
            </ul>
        </div>
    </div>
    
    <!-- Tab: Create/Edit -->
    <div id="tab-create" class="admin-tab-content <?php echo $edit_prompt ? 'active' : ''; ?>">
        <form method="POST">
            <?php if ($edit_prompt): ?>
                <input type="hidden" name="prompt_id" value="<?php echo $edit_prompt['id']; ?>">
            <?php endif; ?>
            
            <div class="row">
                <div class="col-md-8">
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-tag me-2"></i>Название набора промтов *
                        </label>
                        <input type="text" name="name" class="form-control" value="<?php echo $edit_prompt ? htmlspecialchars($edit_prompt['name']) : ''; ?>" placeholder="Например: Анализ компании по ИНН" required>
                        <small class="form-text">Краткое описание назначения этого набора промтов</small>
                    </div>
                    
                    <hr style="margin: 30px 0;">
                    
                    <!-- Промт 1 -->
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-comment-dots me-2"></i>Промт 1 (обязательный) *
                        </label>
                        <textarea name="prompt_1" class="form-control prompt-textarea" rows="4" placeholder="Введите первый промт для анализа..." required><?php echo $edit_prompt ? htmlspecialchars($edit_prompt['prompt_1']) : ''; ?></textarea>
                        <small class="form-text">
                            <span class="char-count" data-for="prompt_1">0</span> символов
                        </small>
                    </div>
                    
                    <!-- Промт 2 -->
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-comment-dots me-2"></i>Промт 2
                        </label>
                        <textarea name="prompt_2" class="form-control prompt-textarea" rows="4" placeholder="Введите второй промт (необязательно)..."><?php echo $edit_prompt ? htmlspecialchars($edit_prompt['prompt_2']) : ''; ?></textarea>
                        <small class="form-text">
                            <span class="char-count" data-for="prompt_2">0</span> символов
                        </small>
                    </div>
                    
                    <!-- Промт 3 -->
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-comment-dots me-2"></i>Промт 3
                        </label>
                        <textarea name="prompt_3" class="form-control prompt-textarea" rows="4" placeholder="Введите третий промт (необязательно)..."><?php echo $edit_prompt ? htmlspecialchars($edit_prompt['prompt_3']) : ''; ?></textarea>
                        <small class="form-text">
                            <span class="char-count" data-for="prompt_3">0</span> символов
                        </small>
                    </div>
                    
                    <!-- Промт 4 -->
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-comment-dots me-2"></i>Промт 4
                        </label>
                        <textarea name="prompt_4" class="form-control prompt-textarea" rows="4" placeholder="Введите четвертый промт (необязательно)..."><?php echo $edit_prompt ? htmlspecialchars($edit_prompt['prompt_4']) : ''; ?></textarea>
                        <small class="form-text">
                            <span class="char-count" data-for="prompt_4">0</span> символов
                        </small>
                    </div>
                    
                    <!-- Промт 5 -->
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-comment-dots me-2"></i>Промт 5
                        </label>
                        <textarea name="prompt_5" class="form-control prompt-textarea" rows="4" placeholder="Введите пятый промт (необязательно)..."><?php echo $edit_prompt ? htmlspecialchars($edit_prompt['prompt_5']) : ''; ?></textarea>
                        <small class="form-text">
                            <span class="char-count" data-for="prompt_5">0</span> символов
                        </small>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="sticky-sidebar" style="position: sticky; top: 20px;">
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-power-off me-2"></i>Статус набора
                            </label>
                            <div class="form-check" style="padding-left: 2.5rem;">
                                <input type="checkbox" name="is_active" id="is_active" class="form-check-input" <?php echo ($edit_prompt && $edit_prompt['is_active']) || !$edit_prompt ? 'checked' : ''; ?>>
                                <label for="is_active" class="form-check-label">
                                    Активный набор
                                </label>
                            </div>
                            <small class="form-text">Активный набор используется для обработки поисковых запросов</small>
                        </div>
                        
                        <hr>
                        
                        <div style="padding: 15px; background: #f8f9fa; border-radius: 8px; border: 1px solid #e0e0e0;">
                            <h5><i class="fas fa-lightbulb me-2"></i>Рекомендации:</h5>
                            <ul style="margin: 10px 0 0 20px; line-height: 1.8; font-size: 0.9em;">
                                <li>Промт 1 всегда обязателен</li>
                                <li>Заполняйте по порядку (1→2→3...)</li>
                                <li>Каждый промт должен решать отдельную задачу</li>
                                <li>Используйте конкретные инструкции</li>
                                <li>Указывайте формат ответа (таблица, список и т.д.)</li>
                            </ul>
                        </div>
                        
                        <hr>
                        
                        <div style="padding: 15px; background: #fff3cd; border: 1px solid #ffc107; border-radius: 8px;">
                            <h6><i class="fas fa-exclamation-triangle me-2"></i>Важно!</h6>
                            <p style="margin: 10px 0 0 0; font-size: 0.85em;">
                                Промты выполняются последовательно. Каждый следующий может использовать результаты предыдущих.
                            </p>
                        </div>
                        
                        <hr>
                        
                        <div style="padding: 15px; background: #d1ecf1; border: 1px solid #17a2b8; border-radius: 8px;">
                            <h6><i class="fas fa-info-circle me-2"></i>Пример использования:</h6>
                            <p style="margin: 5px 0 0 0; font-size: 0.85em;">
                                <strong>Промт 1:</strong> Базовая информация<br>
                                <strong>Промт 2:</strong> Финансы<br>
                                <strong>Промт 3:</strong> Репутация<br>
                                <strong>Промт 4:</strong> Конкуренты<br>
                                <strong>Промт 5:</strong> Заключение
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="form-group" style="margin-top: 30px; padding-top: 20px; border-top: 2px solid #e0e0e0;">
                <button type="submit" name="save_prompts" class="btn btn-primary" style="font-size: 1.1em; padding: 12px 30px;">
                    <i class="fas fa-save me-2"></i><?php echo $edit_prompt ? 'Обновить набор промтов' : 'Создать набор промтов'; ?>
                </button>
                <?php if ($edit_prompt): ?>
                    <a href="admin-prompts.php" class="btn" style="background: #6c757d; color: white; margin-left: 10px; padding: 12px 30px;">
                        <i class="fas fa-times me-2"></i>Отмена
                    </a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<style>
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

.prompt-textarea {
    font-family: 'Courier New', monospace;
    font-size: 0.95em;
}

.char-count {
    font-weight: bold;
    color: #007bff;
}

.sticky-sidebar {
    max-height: calc(100vh - 100px);
    overflow-y: auto;
}
</style>

<script nonce="<?=sanitize($GLOBALS['portfolio_nonce'])?>">
// Поиск в таблице
document.querySelector('.search-input').addEventListener('keyup', function() {
    const searchText = this.value.toLowerCase();
    const rows = document.querySelectorAll('.table-searchable tr');
    
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(searchText) ? '' : 'none';
    });
});

// Подсчет символов в текстовых полях
document.querySelectorAll('.prompt-textarea').forEach(textarea => {
    const name = textarea.name;
    const counter = document.querySelector(`.char-count[data-for="${name}"]`);
    
    if (counter) {
        // Инициализация
        counter.textContent = textarea.value.length;
        
        // Обновление при вводе
        textarea.addEventListener('input', function() {
            counter.textContent = this.value.length;
            
            // Цветовая индикация
            if (this.value.length > 1000) {
                counter.style.color = '#dc3545';
            } else if (this.value.length > 500) {
                counter.style.color = '#ffc107';
            } else {
                counter.style.color = '#007bff';
            }
        });
    }
});
</script>

<?php require_once __DIR__.'/includes/admin-layout-end.php'; ?>
