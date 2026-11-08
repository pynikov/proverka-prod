<?php
require_once __DIR__.'/includes/config.php';
// Этот файл подключается из user-dashboard.php
if (!isset($user_id)) {
    die('Access denied');
}

// Получаем последние 50 записей из журнала
$stmt = $conn->prepare("
    SELECT login_time, ip_address, user_agent, action 
    FROM auth_logs 
    WHERE user_id = ? 
    ORDER BY login_time DESC 
    LIMIT 50
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$logs = $stmt->get_result();
$stmt->close();

// Функция для парсинга user agent
function parse_user_agent($ua) {
    $browser = 'Неизвестно';
    $os = 'Неизвестно';
    
    // Определяем браузер
    if (preg_match('/Firefox\/([\d.]+)/', $ua, $matches)) {
        $browser = 'Firefox ' . $matches[1];
    } elseif (preg_match('/Chrome\/([\d.]+)/', $ua, $matches)) {
        $browser = 'Chrome ' . $matches[1];
    } elseif (preg_match('/Safari\/([\d.]+)/', $ua, $matches)) {
        if (!strpos($ua, 'Chrome')) {
            $browser = 'Safari ' . $matches[1];
        }
    } elseif (preg_match('/Edge\/([\d.]+)/', $ua, $matches)) {
        $browser = 'Edge ' . $matches[1];
    } elseif (preg_match('/Opera\/([\d.]+)/', $ua, $matches)) {
        $browser = 'Opera ' . $matches[1];
    }
    
    // Определяем ОС
    if (preg_match('/Windows NT ([\d.]+)/', $ua, $matches)) {
        $os = 'Windows';
    } elseif (preg_match('/Mac OS X ([\d_]+)/', $ua, $matches)) {
        $os = 'macOS';
    } elseif (preg_match('/Linux/', $ua)) {
        $os = 'Linux';
    } elseif (preg_match('/Android/', $ua)) {
        $os = 'Android';
    } elseif (preg_match('/iPhone|iPad/', $ua)) {
        $os = 'iOS';
    }
    
    return ['browser' => $browser, 'os' => $os];
}
?>

<div class="content-card">
    <h4 class="mb-4"><i class="fas fa-history me-2 text-primary"></i>Журнал авторизаций</h4>
    
    <div class="alert alert-info">
        <i class="fas fa-info-circle me-2"></i>
        Здесь отображаются последние 50 входов и выходов из системы
    </div>
    
    <?php if ($logs->num_rows === 0): ?>
        <div class="text-center py-5">
            <i class="fas fa-clipboard-list fa-4x text-muted mb-3"></i>
            <h5 class="text-muted">Журнал пуст</h5>
            <p class="text-muted">История авторизаций будет отображаться здесь</p>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th style="width: 20%;">Дата и время</th>
                        <th style="width: 15%;">Действие</th>
                        <th style="width: 15%;">IP адрес</th>
                        <th style="width: 25%;">Браузер</th>
                        <th style="width: 15%;">ОС</th>
                        <th style="width: 10%;">Устройство</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($log = $logs->fetch_assoc()): ?>
                        <?php 
                        $ua_info = parse_user_agent($log['user_agent']);
                        $is_mobile = preg_match('/(Mobile|Android|iPhone|iPad)/', $log['user_agent']);
                        ?>
                    <tr>
                        <td>
                            <small><?php echo date('d.m.Y H:i:s', strtotime($log['login_time'])); ?></small>
                        </td>
                        <td>
                            <?php if ($log['action'] === 'login'): ?>
                                <span class="badge bg-success">
                                    <i class="fas fa-sign-in-alt me-1"></i>Вход
                                </span>
                            <?php else: ?>
                                <span class="badge bg-secondary">
                                    <i class="fas fa-sign-out-alt me-1"></i>Выход
                                </span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <code><?php echo htmlspecialchars($log['ip_address']); ?></code>
                        </td>
                        <td>
                            <small>
                                <i class="fas fa-globe me-1"></i>
                                <?php echo htmlspecialchars($ua_info['browser']); ?>
                            </small>
                        </td>
                        <td>
                            <small>
                                <i class="fas fa-desktop me-1"></i>
                                <?php echo htmlspecialchars($ua_info['os']); ?>
                            </small>
                        </td>
                        <td>
                            <?php if ($is_mobile): ?>
                                <span class="badge bg-info">
                                    <i class="fas fa-mobile-alt"></i> Мобильное
                                </span>
                            <?php else: ?>
                                <span class="badge bg-secondary">
                                    <i class="fas fa-desktop"></i> ПК
                                </span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
        
        <div class="mt-4">
            <h6 class="mb-3">Полезные советы по безопасности:</h6>
            <ul class="list-group">
                <li class="list-group-item">
                    <i class="fas fa-shield-alt text-success me-2"></i>
                    Регулярно проверяйте журнал авторизаций на предмет подозрительной активности
                </li>
                <li class="list-group-item">
                    <i class="fas fa-key text-warning me-2"></i>
                    Если вы заметили незнакомые IP-адреса или устройства, немедленно смените пароль
                </li>
                <li class="list-group-item">
                    <i class="fas fa-lock text-primary me-2"></i>
                    Используйте сложные пароли и не сообщайте их третьим лицам
                </li>
            </ul>
        </div>
    <?php endif; ?>
</div>
