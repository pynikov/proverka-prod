<?php
require_once __DIR__.'/includes/config.php';
require_once __DIR__.'/includes/config.php';
require_once __DIR__.'/includes/functions.php';

// Получаем соединение с БД
$conn = connectDB();

// Проверяем авторизацию
if (!isLoggedIn()) {
    redirect('login.php');
}

// Проверяем права администратора
if (!isAdmin()) {
    redirect('login.php');
}

$page_title = 'Технические работы';

// Сохранение настроек
if (isset($_POST['save_settings'])) {
    $isEnabled = isset($_POST['is_enabled']) ? 1 : 0;
    $title = $_POST['title'];
    $message = $_POST['message'];
    $estimatedTime = !empty($_POST['estimated_time']) ? $_POST['estimated_time'] : null;
    $allowAdmin = isset($_POST['allow_admin']) ? 1 : 0;
    $metaDescription = $_POST['meta_description'];
    
    $stmt = $conn->prepare("UPDATE maintenance_settings SET is_enabled = ?, title = ?, message = ?, estimated_time = ?, allow_admin = ?, meta_description = ? WHERE id = 1");
    $stmt->bind_param("isssss", $isEnabled, $title, $message, $estimatedTime, $allowAdmin, $metaDescription);
    
    if ($stmt->execute()) {
        $success = "Настройки сохранены успешно";
    } else {
        $error = "Ошибка при сохранении настроек";
    }
}

// Получаем текущие настройки
$settings = $conn->query("SELECT * FROM maintenance_settings WHERE id = 1")->fetch_assoc();
if (!$settings) {
    $settings=['is_enabled'=>0,'title'=>'Демонстрационный проект','message'=>'<p>Демонстрация доступна для просмотра.</p>','allow_admin'=>1,'estimated_time'=>null,'meta_description'=>'Демонстрационный проект проверки контрагентов.'];
}

require_once __DIR__.'/includes/admin-layout-start.php';
?>

<div class="page-header">
    <h1><i class="fas fa-tools me-2"></i><?php echo $page_title; ?></h1>
    <p>Управление режимом обслуживания сайта</p>
</div>

<?php if (isset($success)): ?>
    <div class="alert alert-success">
        <i class="fas fa-check-circle me-2"></i><?php echo $success; ?>
    </div>
<?php endif; ?>

<?php if (isset($error)): ?>
    <div class="alert alert-danger">
        <i class="fas fa-exclamation-circle me-2"></i><?php echo $error; ?>
    </div>
<?php endif; ?>

<!-- Status -->
<div class="card" style="margin-bottom: 30px;">
    <div class="card-body" style="padding: 30px; text-align: center;">
        <?php if ($settings['is_enabled']): ?>
            <div style="font-size: 3em; color: #dc3545; margin-bottom: 15px;">
                <i class="fas fa-exclamation-circle"></i>
            </div>
            <h2 style="color: #dc3545; margin-bottom: 10px;">Режим обслуживания АКТИВЕН</h2>
            <p style="font-size: 1.1em; color: #6c757d;">
                Сайт недоступен для посетителей
                <?php if (!$settings['allow_admin']): ?>
                    (включая администраторов)
                <?php endif; ?>
            </p>
            <?php if ($settings['estimated_time']): ?>
                <p style="font-size: 1em; color: #6c757d;">
                    <i class="fas fa-clock me-2"></i>Планируемое время открытия: 
                    <strong><?php echo date('d.m.Y H:i', strtotime($settings['estimated_time'])); ?></strong>
                </p>
            <?php endif; ?>
        <?php else: ?>
            <div style="font-size: 3em; color: #28a745; margin-bottom: 15px;">
                <i class="fas fa-check-circle"></i>
            </div>
            <h2 style="color: #28a745; margin-bottom: 10px;">Сайт работает нормально</h2>
            <p style="font-size: 1.1em; color: #6c757d;">Режим обслуживания отключен</p>
        <?php endif; ?>
    </div>
</div>

<!-- Settings Form -->
<form method="POST" action="">
    <div class="row">
        <div class="col-md-8">
            <div class="card" style="margin-bottom: 30px;">
                <div class="card-header">
                    <h3><i class="fas fa-cog me-2"></i>Настройки режима обслуживания</h3>
                </div>
                <div class="card-body">
                    <!-- Enable/Disable -->
                    <div class="form-group" style="margin-bottom: 25px;">
                        <label class="form-check" style="display: flex; align-items: center; cursor: pointer; padding: 15px; background: #f8f9fa; border-radius: 8px;">
                            <input type="checkbox" name="is_enabled" value="1" class="form-check-input" style="width: 24px; height: 24px; margin-right: 15px;" <?php echo $settings['is_enabled'] ? 'checked' : ''; ?>>
                            <div>
                                <strong style="font-size: 1.1em; display: block; margin-bottom: 5px;">Включить режим обслуживания</strong>
                                <small style="color: #6c757d;">При включении сайт будет недоступен для посетителей</small>
                            </div>
                        </label>
                    </div>
                    
                    <!-- Title -->
                    <div class="form-group" style="margin-bottom: 20px;">
                        <label class="form-label">Заголовок страницы</label>
                        <input type="text" name="title" class="form-control" value="<?php echo htmlspecialchars($settings['title']); ?>" required>
                    </div>
                    
                    <!-- Message -->
                    <div class="form-group" style="margin-bottom: 20px;">
                        <label class="form-label">Сообщение для посетителей (поддерживает HTML)</label>
                        <textarea name="message" class="form-control" rows="8" required><?php echo htmlspecialchars($settings['message']); ?></textarea>
                        <small class="form-text">Можно использовать HTML-теги для форматирования</small>
                    </div>
                    
                    <!-- Meta Description -->
                    <div class="form-group" style="margin-bottom: 20px;">
                        <label class="form-label">Meta Description</label>
                        <textarea name="meta_description" class="form-control" rows="2" maxlength="500"><?php echo htmlspecialchars($settings['meta_description']); ?></textarea>
                        <small class="form-text">Описание для поисковых систем (максимум 500 символов)</small>
                    </div>
                    
                    <!-- Estimated Time -->
                    <div class="form-group" style="margin-bottom: 20px;">
                        <label class="form-label">Планируемое время открытия (необязательно)</label>
                        <input type="datetime-local" name="estimated_time" class="form-control" value="<?php echo $settings['estimated_time'] ? date('Y-m-d\TH:i', strtotime($settings['estimated_time'])) : ''; ?>">
                        <small class="form-text">Будет отображаться на странице обслуживания</small>
                    </div>
                    
                    <!-- Allow Admin -->
                    <div class="form-group" style="margin-bottom: 25px;">
                        <label class="form-check" style="display: flex; align-items: center; cursor: pointer; padding: 15px; background: #f8f9fa; border-radius: 8px;">
                            <input type="checkbox" name="allow_admin" value="1" class="form-check-input" style="width: 24px; height: 24px; margin-right: 15px;" <?php echo $settings['allow_admin'] ? 'checked' : ''; ?>>
                            <div>
                                <strong style="font-size: 1.1em; display: block; margin-bottom: 5px;">Разрешить доступ администраторам</strong>
                                <small style="color: #6c757d;">Администраторы смогут работать с сайтом в режиме обслуживания</small>
                            </div>
                        </label>
                    </div>
                    
                    <!-- Save Button -->
                    <button type="submit" name="save_settings" class="btn btn-primary" style="font-size: 1.1em; padding: 12px 30px;">
                        <i class="fas fa-save me-2"></i>Сохранить настройки
                    </button>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <!-- Preview -->
            <div class="card" style="margin-bottom: 30px;">
                <div class="card-header">
                    <h3><i class="fas fa-eye me-2"></i>Предварительный просмотр</h3>
                </div>
                <div class="card-body">
                    <a href="maintenance-preview.php" target="_blank" class="btn btn-secondary w-100" style="margin-bottom: 15px;">
                        <i class="fas fa-external-link-alt me-2"></i>Открыть в новой вкладке
                    </a>
                    <p style="color: #6c757d; font-size: 0.9em;">
                        <i class="fas fa-info-circle me-1"></i>Просмотр страницы обслуживания без активации режима
                    </p>
                </div>
            </div>
            
            <!-- Help -->
            <div class="card">
                <div class="card-header">
                    <h3><i class="fas fa-question-circle me-2"></i>Подсказка</h3>
                </div>
                <div class="card-body">
                    <p style="margin-bottom: 15px; line-height: 1.6;">
                        <strong>HTML теги:</strong><br>
                        <code>&lt;h2&gt;</code> - Заголовок<br>
                        <code>&lt;p&gt;</code> - Параграф<br>
                        <code>&lt;strong&gt;</code> - Жирный<br>
                        <code>&lt;em&gt;</code> - Курсив<br>
                        <code>&lt;br&gt;</code> - Перенос строки
                    </p>
                </div>
            </div>
        </div>
    </div>
</form>

<div class="alert alert-warning" style="margin-top: 30px;">
    <h5><i class="fas fa-exclamation-triangle me-2"></i>Важно!</h5>
    <ul style="margin: 10px 0 0 20px; line-height: 1.8;">
        <li>При включении режима обслуживания все посетители увидят страницу с вашим сообщением</li>
        <li>Если отключить доступ администраторам, для входа нужно будет отредактировать БД напрямую</li>
        <li>Режим обслуживания не влияет на работу админ-панели</li>
    </ul>
</div>

<?php require_once __DIR__.'/includes/admin-layout-end.php'; ?>
