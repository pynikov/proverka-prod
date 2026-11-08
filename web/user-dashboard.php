<?php
require_once __DIR__.'/includes/config.php';
$pageTitle = 'Личный кабинет';
require_once __DIR__.'/includes/config.php';
require_once __DIR__.'/includes/functions.php';

// Проверяем авторизацию
if (!isLoggedIn()) {
    header("Location: " . BASE_URL . "login.php");
    exit();
}

// Проверяем, что это обычный пользователь
if (isAdmin()) {
    header("Location: " . BASE_URL . "admin-dashboard.php");
    exit();
}

$conn = connectDB();
$user_id = $_SESSION['user_id'];

// Определяем активную вкладку
$tab = $_GET['tab'] ?? 'reports';

// Обработка действий
$success = '';
$errors = [];

// Обработка обновления профиля
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'update_profile') {
        $email = trim($_POST['email'] ?? '');
        
        if (empty($email)) {
            $errors[] = 'Email не может быть пустым';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Некорректный формат email';
        }
        
        if (empty($errors)) {
            // Проверяем, не занят ли email другим пользователем
            $stmt = $conn->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
            $stmt->bind_param("si", $email, $user_id);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows > 0) {
                $errors[] = 'Этот email уже используется другим пользователем';
            } else {
                // Обновляем email
                $stmt = $conn->prepare("UPDATE users SET email = ? WHERE id = ?");
                $stmt->bind_param("si", $email, $user_id);
                
                if ($stmt->execute()) {
                    $_SESSION['user_email'] = $email;
                    $success = 'Профиль успешно обновлен';
                } else {
                    $errors[] = 'Ошибка при обновлении профиля';
                }
            }
            $stmt->close();
        }
    }
    
    // Обработка смены пароля
    elseif ($_POST['action'] === 'change_password') {
        $current_password = $_POST['current_password'] ?? '';
        $new_password = $_POST['new_password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';
        
        if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
            $errors[] = 'Заполните все поля';
        } elseif ($new_password !== $confirm_password) {
            $errors[] = 'Новые пароли не совпадают';
        } elseif (strlen($new_password) < 6) {
            $errors[] = 'Пароль должен содержать минимум 6 символов';
        } else {
            // Проверяем текущий пароль
            $stmt = $conn->prepare("SELECT password FROM users WHERE id = ?");
            $stmt->bind_param("i", $user_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $user_data = $result->fetch_assoc();
            
            if (!password_verify($current_password, $user_data['password'])) {
                $errors[] = 'Неверный текущий пароль';
            } else {
                // Обновляем пароль
                $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                $stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
                $stmt->bind_param("si", $hashed_password, $user_id);
                
                if ($stmt->execute()) {
                    $success = 'Пароль успешно изменен';
                } else {
                    $errors[] = 'Ошибка при изменении пароля';
                }
            }
            $stmt->close();
        }
    }
    
    // Обработка удаления профиля
    elseif ($_POST['action'] === 'delete_account' && isset($_POST['confirm_delete'])) {
        $password = $_POST['delete_password'] ?? '';
        
        if (empty($password)) {
            $errors[] = 'Введите пароль для подтверждения';
        } else {
            // Проверяем пароль
            $stmt = $conn->prepare("SELECT password FROM users WHERE id = ?");
            $stmt->bind_param("i", $user_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $user_data = $result->fetch_assoc();
            
            if (!password_verify($password, $user_data['password'])) {
                $errors[] = 'Неверный пароль';
            } else {
                // Удаляем пользователя (отчеты остаются благодаря ON DELETE SET NULL в reports)
                $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
                $stmt->bind_param("i", $user_id);
                
                if ($stmt->execute()) {
                    session_destroy();
                    header("Location: " . BASE_URL . "index.php?account_deleted=1");
                    exit();
                } else {
                    $errors[] = 'Ошибка при удалении профиля';
                }
            }
            $stmt->close();
        }
    }
}

// Получаем данные пользователя
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

// Получаем статистику отчетов
$stmt = $conn->prepare("SELECT COUNT(*) as total FROM reports WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$reports_count = $stmt->get_result()->fetch_assoc()['total'];
$stmt->close();

// Получаем количество авторизаций
$stmt = $conn->prepare("SELECT COUNT(*) as total FROM auth_logs WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$auth_count = $stmt->get_result()->fetch_assoc()['total'];
$stmt->close();
include_once __DIR__.'/includes/header.php';
?>

<link rel="stylesheet" href="<?php echo rtrim(BASE_URL,'/'); ?>/css/auth.css">
<style>
body {
    background: #f8fafc;
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
}

.user-dashboard-container {
    max-width: 1400px;
    margin: 0 auto;
    padding: 0;
}

/* Красивая шапка */
.dashboard-header {
    background: linear-gradient(135deg, #0ea5e9 0%, #06b6d4 100%);
    padding: 0;
    color: white;
    margin-bottom: 30px;
    box-shadow: 0 20px 60px rgba(14, 165, 233, 0.3);
    position: relative;
    overflow: hidden;
}

.dashboard-header::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: radial-gradient(circle at 20% 50%, rgba(255, 255, 255, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(255, 255, 255, 0.1) 0%, transparent 50%);
    opacity: 0.5;
}

.header-content {
    position: relative;
    padding: 40px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.user-info-section {
    display: flex;
    align-items: center;
    gap: 25px;
}

.user-avatar {
    width: 90px;
    height: 90px;
    background: linear-gradient(135deg, rgba(255,255,255,0.3) 0%, rgba(255,255,255,0.1) 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2.5rem;
    border: 4px solid rgba(255,255,255,0.3);
    backdrop-filter: blur(10px);
}

.user-details h2 {
    font-size: 2rem;
    font-weight: 700;
    margin-bottom: 5px;
    text-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.user-email {
    font-size: 1rem;
    opacity: 0.9;
    display: flex;
    align-items: center;
    gap: 8px;
}

.header-actions {
    display: flex;
    gap: 15px;
}

.header-actions .btn {
    padding: 12px 24px;
    font-weight: 500;
    border-radius: 10px;
    transition: all 0.3s;
    border: none;
}

.btn-light-custom {
    background: rgba(255,255,255,0.2);
    color: white;
    backdrop-filter: blur(10px);
    border: 2px solid rgba(255,255,255,0.3);
}

.btn-light-custom:hover {
    background: rgba(255,255,255,0.3);
    transform: translateY(-2px);
}

/* Статистика */
.stats-card {
    background: white;
    border-radius: 15px;
    padding: 25px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
    text-align: center;
    transition: all 0.3s;
    border: 1px solid #e2e8f0;
}

.stats-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 12px 30px rgba(102, 126, 234, 0.2);
}

.stats-icon {
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, #0ea5e9 0%, #06b6d4 100%);
    border-radius: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.8rem;
    margin: 0 auto 15px;
    box-shadow: 0 8px 16px rgba(14, 165, 233, 0.3);
}

.stats-value {
    font-size: 2.5rem;
    font-weight: 700;
    background: linear-gradient(135deg, #0ea5e9 0%, #06b6d4 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    margin-bottom: 5px;
}

.stats-label {
    color: #64748b;
    font-size: 0.95rem;
    font-weight: 500;
}

/* Вкладки */
.tabs-container {
    background: white;
    border-radius: 20px;
    padding: 0;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    margin-bottom: 30px;
    overflow: hidden;
}

.nav-tabs {
    border-bottom: none;
    background: linear-gradient(to bottom, #f8fafc 0%, #ffffff 100%);
    padding: 20px 20px 0 20px;
    display: flex;
    gap: 10px;
}

.nav-tabs .nav-link {
    border: none;
    color: #64748b;
    font-weight: 600;
    padding: 15px 30px;
    transition: all 0.3s;
    border-radius: 12px 12px 0 0;
    position: relative;
    background: transparent;
}

.nav-tabs .nav-link:hover {
    color: #0ea5e9;
    background: rgba(14, 165, 233, 0.05);
}

.nav-tabs .nav-link.active {
    color: #0ea5e9;
    background: white;
    box-shadow: 0 -4px 10px rgba(0,0,0,0.05);
}

.nav-tabs .nav-link.active::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 50%;
    transform: translateX(-50%);
    width: 40px;
    height: 3px;
    background: linear-gradient(90deg, #0ea5e9 0%, #06b6d4 100%);
    border-radius: 3px 3px 0 0;
}

.nav-tabs .nav-link i {
    margin-right: 8px;
}

.content-card {
    background: white;
    border-radius: 15px;
    padding: 30px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    margin-bottom: 30px;
}

.btn-danger-outline {
    border: 2px solid #ef4444;
    color: #ef4444;
    background: white;
    transition: all 0.3s;
}

.btn-danger-outline:hover {
    background: #ef4444;
    color: white;
}

/* Стили для карточек отчетов */
.reports-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
    gap: 20px;
    margin-top: 20px;
}

.report-card {
    background: white;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    overflow: hidden;
    transition: all 0.3s ease;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
}

.report-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 20px rgba(59, 130, 246, 0.15);
    border-color: #3b82f6;
}

.report-card-header {
    background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
    padding: 15px 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 1px solid #e2e8f0;
}

.report-id {
    font-weight: 600;
    color: #64748b;
    font-size: 0.9rem;
}

.report-card-body {
    padding: 25px;
    display: flex;
    gap: 20px;
}

.report-icon {
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, #0ea5e9 0%, #06b6d4 100%);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.8rem;
    flex-shrink: 0;
    box-shadow: 0 4px 12px rgba(14, 165, 233, 0.3);
}

.report-info {
    flex: 1;
    min-width: 0;
}

.report-title {
    font-size: 1.1rem;
    font-weight: 600;
    color: #1e293b;
    margin-bottom: 12px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.report-meta {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.meta-item {
    display: flex;
    align-items: center;
    font-size: 0.85rem;
    color: #64748b;
}

.meta-item i {
    width: 16px;
}

.meta-item strong {
    color: #1e293b;
}

.report-card-footer {
    padding: 15px 20px;
    background: #f8fafc;
    border-top: 1px solid #e2e8f0;
}

.report-card-footer .btn {
    font-weight: 500;
    transition: all 0.3s;
}

.report-card-footer .btn:hover {
    transform: scale(1.02);
}

/* Кнопки */
.btn-primary {
    background: linear-gradient(135deg, #0ea5e9 0%, #06b6d4 100%);
    border: none;
    box-shadow: 0 4px 15px rgba(14, 165, 233, 0.3);
    transition: all 0.3s;
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(14, 165, 233, 0.4);
}

.btn-outline-primary {
    border: 2px solid #0ea5e9;
    color: #0ea5e9;
    background: transparent;
    transition: all 0.3s;
}

.btn-outline-primary:hover {
    background: #0ea5e9;
    color: white;
}

/* Анимации */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.dashboard-header {
    animation: fadeInUp 0.6s ease-out;
}

.stats-card {
    animation: fadeInUp 0.6s ease-out 0.2s both;
}

.tabs-container {
    animation: fadeInUp 0.6s ease-out 0.4s both;
}

/* Адаптивность */
@media (max-width: 992px) {
    .header-content {
        flex-direction: column;
        gap: 20px;
        text-align: center;
    }
    
    .user-info-section {
        flex-direction: column;
        gap: 15px;
    }
    
    .header-actions {
        width: 100%;
        justify-content: center;
    }
    
    .header-actions {
        flex-wrap: wrap;
    }
}

@media (max-width: 768px) {
    .reports-grid {
        grid-template-columns: 1fr;
    }
    
    .report-card-body {
        flex-direction: column;
        align-items: center;
        text-align: center;
    }
    
    .report-title {
        white-space: normal;
    }
    
    .nav-tabs {
        flex-wrap: wrap;
    }
    
    .nav-tabs .nav-link {
        padding: 12px 20px;
        font-size: 0.9rem;
    }
}
</style>

<div class="user-dashboard-container">
    <!-- Красивая шапка -->
    <div class="dashboard-header">
        <div class="header-content">
            <div class="user-info-section">
                <div class="user-avatar">
                    <i class="fas fa-user"></i>
                </div>
                <div class="user-details">
                    <h1>Личный кабинет</h1>
                    <div class="user-email">
                        <i class="fas fa-envelope"></i>
                        <?php echo htmlspecialchars($user['email']); ?>
                    </div>
                </div>
            </div>
            <div class="header-actions">
                <a href="<?php echo BASE_URL; ?>index.php" class="btn btn-light-custom">
                    <i class="fas fa-home me-2"></i>На главную
                </a>
                <a href="<?php echo BASE_URL; ?>login.php?switch=1" class="btn btn-light-custom">
                    <i class="fas fa-exchange-alt me-2"></i>Сменить роль
                </a>
            </div>
        </div>
    </div>

    <div class="container">
        <!-- Статистика -->
        <div class="row g-4 my-4">
            <div class="col-md-4">
                <div class="stats-card">
                    <div class="stats-icon">
                        <i class="fas fa-file-alt"></i>
                    </div>
                    <div class="stats-value"><?php echo $reports_count; ?></div>
                    <div class="stats-label">Отчетов создано</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stats-card">
                    <div class="stats-icon">
                        <i class="fas fa-sign-in-alt"></i>
                    </div>
                    <div class="stats-value"><?php echo $auth_count; ?></div>
                    <div class="stats-label">Авторизаций</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stats-card">
                    <div class="stats-icon">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                    <div class="stats-value"><?php echo date('d.m.Y', strtotime($user['created_at'])); ?></div>
                    <div class="stats-label">Дата регистрации</div>
                </div>
            </div>
        </div>

        <!-- Уведомления -->
        <?php if ($success): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i><?php echo htmlspecialchars($success); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>

        <?php if (!empty($errors)): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>
            <?php foreach ($errors as $error): ?>
                <div><?php echo htmlspecialchars($error); ?></div>
            <?php endforeach; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>

        <!-- Вкладки -->
        <div class="tabs-container">
            <ul class="nav nav-tabs" role="tablist">
                <li class="nav-item">
                    <a class="nav-link <?php echo $tab === 'reports' ? 'active' : ''; ?>" 
                       href="?tab=reports">
                        <i class="fas fa-file-alt"></i>Мои отчеты
                    </a>
                </li>
                <li class="nav-item"><a class="nav-link <?php echo $tab === 'payments' ? 'active' : ''; ?>" href="?tab=payments"><i class="fas fa-credit-card"></i>История оплат</a></li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $tab === 'profile' ? 'active' : ''; ?>" 
                       href="?tab=profile">
                        <i class="fas fa-user-edit"></i>Профиль
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $tab === 'logs' ? 'active' : ''; ?>" 
                       href="?tab=logs">
                        <i class="fas fa-history"></i>Журнал входов
                    </a>
                </li>
            </ul>

            <!-- Контент вкладок -->
            <div class="tab-content p-4">
                <?php if ($tab === 'reports'): ?>
                    <?php include __DIR__.'/user-dashboard-reports.php'; ?>
                <?php elseif ($tab === 'payments'): ?><?php include __DIR__.'/user-dashboard-payments.php'; ?>
                <?php elseif ($tab === 'profile'): ?>
                    <?php include __DIR__.'/user-dashboard-profile.php'; ?>
                <?php elseif ($tab === 'logs'): ?>
                    <?php include __DIR__.'/user-dashboard-logs.php'; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php
$conn->close();
include_once __DIR__.'/includes/footer.php';
?>
