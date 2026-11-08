<?php
require_once __DIR__.'/includes/config.php';
require_once __DIR__.'/includes/config.php';
require_once __DIR__.'/includes/functions.php';

$pageTitle = 'SMTP Настройки';

$conn = connectDB();

// Demo settings are displayed only; no mail transport is called.
// Получение текущих настроек
$settings = $conn->query("SELECT * FROM smtp_settings WHERE id = 1")->fetch_assoc();

// НЕ закрываем $conn здесь - он нужен для admin-layout-start.php
require_once __DIR__.'/includes/admin-layout-start.php';

?>

<!-- Breadcrumb -->
<nav aria-label="breadcrumb" class="mb-4">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="admin-dashboard.php"><i class="fas fa-home"></i> Главная</a></li>
        <li class="breadcrumb-item active" aria-current="page">SMTP Настройки</li>
    </ol>
</nav>

<!-- Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h2 mb-2"><i class="fas fa-envelope"></i> SMTP Настройки</h1>
        <p class="text-muted mb-0">Просмотр примера настроек. Почтовый сервер не подключён, отправка отключена.</p>
    </div>
</div>

<?php if (isset($success_message)): ?>
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <i class="fas fa-check-circle"></i> <?= $success_message ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<?php if (isset($error_message)): ?>
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <i class="fas fa-exclamation-circle"></i> <?= $error_message ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<div class="row">
    <div class="col-lg-8">
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-cog"></i> Параметры SMTP сервера</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="">
                    <div class="mb-3">
                        <label for="smtp_host" class="form-label">SMTP Сервер</label>
                        <input type="text" class="form-control" id="smtp_host" name="smtp_host" 
                               value="<?= htmlspecialchars($settings['smtp_host']) ?>" required>
                        <div class="form-text">Например: smtp.gmail.com, smtp.mail.ru, smtp.yandex.ru</div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="smtp_port" class="form-label">SMTP Порт</label>
                            <input type="number" class="form-control" id="smtp_port" name="smtp_port" 
                                   value="<?= htmlspecialchars($settings['smtp_port']) ?>" required>
                            <div class="form-text">Обычно: 587 (TLS) или 465 (SSL)</div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="smtp_secure" class="form-label">Тип шифрования</label>
                            <select class="form-select" id="smtp_secure" name="smtp_secure" required>
                                <option value="tls" <?= $settings['smtp_secure'] == 'tls' ? 'selected' : '' ?>>TLS</option>
                                <option value="ssl" <?= $settings['smtp_secure'] == 'ssl' ? 'selected' : '' ?>>SSL</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="smtp_username" class="form-label">SMTP Логин (Email)</label>
                        <input type="email" class="form-control" id="smtp_username" name="smtp_username" 
                               value="<?= htmlspecialchars($settings['smtp_username']) ?>" required>
                        <div class="form-text">Ваш email адрес для авторизации</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="smtp_password" class="form-label">SMTP Пароль</label>
                        <input type="password" class="form-control" id="smtp_password" name="smtp_password" 
                               value="<?= htmlspecialchars($settings['smtp_password']) ?>" required>
                        <div class="form-text">Пароль от email или App Password (для Gmail)</div>
                    </div>
                    
                    <hr class="my-4">
                    
                    <h5 class="mb-3"><i class="fas fa-user"></i> Настройки отправителя</h5>
                    
                    <div class="mb-3">
                        <label for="admin_email" class="form-label">Email администратора</label>
                        <input type="email" class="form-control" id="admin_email" name="admin_email" 
                               value="<?= htmlspecialchars($settings['admin_email']) ?>" required>
                        <div class="form-text">Email, который будет указан как отправитель</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="from_name" class="form-label">Имя отправителя</label>
                        <input type="text" class="form-control" id="from_name" name="from_name" 
                               value="<?= htmlspecialchars($settings['from_name']) ?>" required>
                        <div class="form-text">Имя, которое будет отображаться в письмах</div>
                    </div>
                    
                    <div class="d-grid">
                        <button type="submit" name="save_smtp" class="btn btn-primary btn-lg">
                            <i class="fas fa-save"></i> Сохранить настройки
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <!-- Тестовая отправка -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0"><i class="fas fa-paper-plane"></i> Тестовая отправка</h5>
            </div>
            <div class="card-body">
                <p class="text-muted small">Отправьте тестовое письмо для проверки настроек SMTP</p>
                <form method="POST" action="">
                    <div class="mb-3">
                        <label for="test_email" class="form-label">Email получателя</label>
                        <input type="email" class="form-control" id="test_email" name="test_email" 
                               placeholder="test@example.com" required>
                    </div>
                    <div class="d-grid">
                        <button type="submit" name="test_smtp" class="btn btn-success">
                            <i class="fas fa-paper-plane"></i> Отправить тест
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Инструкция -->
        <div class="card shadow-sm">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0"><i class="fas fa-info-circle"></i> Инструкция</h5>
            </div>
            <div class="card-body">
                <h6>Настройка Gmail:</h6>
                <ol class="small">
                    <li>Включите 2FA в Google аккаунте</li>
                    <li>Создайте App Password:
                        <a href="https://myaccount.google.com/apppasswords" target="_blank">
                            myaccount.google.com/apppasswords
                        </a>
                    </li>
                    <li>Используйте этот пароль в поле "SMTP Пароль"</li>
                </ol>
                
                <hr>
                
                <h6>Настройка Mail.ru:</h6>
                <ul class="small">
                    <li><strong>Сервер:</strong> smtp.mail.ru</li>
                    <li><strong>Порт:</strong> 465</li>
                    <li><strong>Шифрование:</strong> SSL</li>
                </ul>
                
                <hr>
                
                <h6>Настройка Yandex:</h6>
                <ul class="small">
                    <li><strong>Сервер:</strong> smtp.yandex.ru</li>
                    <li><strong>Порт:</strong> 465</li>
                    <li><strong>Шифрование:</strong> SSL</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__.'/includes/admin-layout-end.php'; ?>
