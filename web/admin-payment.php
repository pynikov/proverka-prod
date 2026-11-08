<?php
require_once __DIR__.'/includes/config.php';
require_once __DIR__.'/includes/config.php';
require_once __DIR__.'/includes/functions.php';

$conn = connectDB();

if (!isLoggedIn()) {
    redirect('login.php');
}

if (!isAdmin()) {
    redirect('login.php');
}

$page_title = 'Онлайн оплата';

// Обработка сохранения настроек
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_settings'])) {
    $merchant_login = trim($_POST['merchant_login']);
    $password1 = trim($_POST['password1']);
    $password2 = trim($_POST['password2']);
    $test_mode = isset($_POST['test_mode']) ? 1 : 0;
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    $report_price = floatval($_POST['report_price']);
    $result_url = trim($_POST['result_url']);
    $success_url = trim($_POST['success_url']);
    $fail_url = trim($_POST['fail_url']);
    
    $stmt = $conn->prepare("UPDATE payment_settings SET merchant_login = ?, password1 = ?, password2 = ?, test_mode = ?, is_active = ?, report_price = ?, result_url = ?, success_url = ?, fail_url = ? WHERE id = 1");
    $stmt->bind_param("sssiddsss", $merchant_login, $password1, $password2, $test_mode, $is_active, $report_price, $result_url, $success_url, $fail_url);
    
    if ($stmt->execute()) {
        $success_message = "Настройки успешно сохранены!";
    } else {
        $error_message = "Ошибка при сохранении настроек.";
    }
}

// Получаем текущие настройки
$result = $conn->query("SELECT * FROM payment_settings WHERE id = 1");
$settings = $result->fetch_assoc();

if (!$settings) {
    // Создаем запись по умолчанию
    $settings = [
        'merchant_login' => '',
        'password1' => '',
        'password2' => '',
        'test_mode' => 1,
        'is_active' => 0,
        'report_price' => 0.00,
        'result_url' => '',
        'success_url' => '',
        'fail_url' => ''
    ];
}

// Получаем статистику транзакций
$stats = $conn->query("SELECT 
    COUNT(*) as total,
    SUM(CASE WHEN status = 'success' THEN 1 ELSE 0 END) as success_count,
    SUM(CASE WHEN status = 'success' THEN amount ELSE 0 END) as total_amount,
    SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending_count
    FROM payment_transactions")->fetch_assoc();

// Получаем последние транзакции
$transactions = [];
$trans_result = $conn->query("SELECT * FROM payment_transactions ORDER BY created_at DESC LIMIT 20");
while ($row = $trans_result->fetch_assoc()) {
    $transactions[] = $row;
}

require_once __DIR__.'/includes/admin-layout-start.php';
?>


<!-- Breadcrumb -->
<div class="admin-breadcrumb">
    <ul>
        <li><a href="admin-dashboard.php"><i class="fas fa-home"></i> Главная</a></li>
        <li><?php echo $page_title; ?></li>
    </ul>
</div>

<!-- Page Header -->
<div class="page-header">
    <h1><i class="fas fa-credit-card me-3"></i><?php echo $page_title; ?></h1>
    <p>Интеграция с Robokassa для приема платежей</p>
</div>

<?php if (isset($success_message)): ?>
    <div class="alert alert-success">
        <i class="fas fa-check-circle me-2"></i><?php echo $success_message; ?>
    </div>
<?php endif; ?>

<?php if (isset($error_message)): ?>
    <div class="alert alert-danger">
        <i class="fas fa-exclamation-circle me-2"></i><?php echo $error_message; ?>
    </div>
<?php endif; ?>

<!-- Статистика -->
<div class="stats-grid">
    <div class="stat-box">
        <div class="stat-icon">
            <i class="fas fa-shopping-cart"></i>
        </div>
        <div class="stat-content">
            <div class="stat-label">Всего транзакций</div>
            <div class="stat-value"><?php echo number_format($stats['total'], 0, '', ' '); ?></div>
        </div>
    </div>

    <div class="stat-box">
        <div class="stat-icon" style="background: #28a745;">
            <i class="fas fa-check-circle"></i>
        </div>
        <div class="stat-content">
            <div class="stat-label">Успешных платежей</div>
            <div class="stat-value"><?php echo number_format($stats['success_count'], 0, '', ' '); ?></div>
        </div>
    </div>

    <div class="stat-box">
        <div class="stat-icon" style="background: #17a2b8;">
            <i class="fas fa-ruble-sign"></i>
        </div>
        <div class="stat-content">
            <div class="stat-label">Сумма платежей</div>
            <div class="stat-value"><?php echo number_format($stats['total_amount'], 0, '', ' '); ?> ₽</div>
        </div>
    </div>

    <div class="stat-box">
        <div class="stat-icon" style="background: #ffc107;">
            <i class="fas fa-clock"></i>
        </div>
        <div class="stat-content">
            <div class="stat-label">Ожидают оплаты</div>
            <div class="stat-value"><?php echo number_format($stats['pending_count'], 0, '', ' '); ?></div>
        </div>
    </div>
</div>

<!-- Настройки -->
<div class="data-table-wrapper">
    <div class="data-table-header">
        <h3><i class="fas fa-cog me-2"></i>Настройки Robokassa</h3>
    </div>
    <div class="p-4">
        <form method="POST" action="">
            <h5 class="mb-3 text-dark"><i class="fas fa-sliders-h me-2"></i>Основные параметры</h5>
            
            <div class="mb-4">
                <label class="form-label fw-bold"><i class="fas fa-user me-2"></i>Merchant Login (Идентификатор магазина)</label>
                <input type="text" name="merchant_login" class="form-control" value="<?php echo htmlspecialchars($settings['merchant_login']); ?>" required>
                <div class="form-text">
                    <i class="fas fa-info-circle me-1"></i>
                    Найдите в личном кабинете Robokassa в разделе "Технические настройки"
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label fw-bold"><i class="fas fa-key me-2"></i>Пароль #1 (для формирования подписи)</label>
                <input type="text" name="password1" class="form-control" value="<?php echo htmlspecialchars($settings['password1']); ?>" required>
                <div class="form-text">
                    <i class="fas fa-info-circle me-1"></i>Используется для генерации подписи при отправке платежа
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label fw-bold"><i class="fas fa-key me-2"></i>Пароль #2 (для проверки результата)</label>
                <input type="text" name="password2" class="form-control" value="<?php echo htmlspecialchars($settings['password2']); ?>" required>
                <div class="form-text">
                    <i class="fas fa-info-circle me-1"></i>Используется для проверки подлинности уведомления от Robokassa
                </div>
            </div>

            <h5 class="mb-3 mt-4 text-dark"><i class="fas fa-link me-2"></i>URL для callback-уведомлений</h5>

            <div class="mb-4">
                <label class="form-label fw-bold"><i class="fas fa-check-double me-2"></i>Result URL (уведомление об оплате)</label>
                <input type="text" name="result_url" class="form-control" value="<?php echo htmlspecialchars($settings['result_url'] ?: BASE_URL . 'payment-result.php'); ?>" placeholder="<?php echo BASE_URL; ?>payment-result.php">
                <div class="form-text">
                    <i class="fas fa-info-circle me-1"></i>Укажите этот URL в настройках магазина Robokassa: <code><?php echo BASE_URL; ?>payment-result.php</code>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label fw-bold"><i class="fas fa-smile me-2"></i>Success URL (успешная оплата)</label>
                <input type="text" name="success_url" class="form-control" value="<?php echo htmlspecialchars($settings['success_url'] ?: BASE_URL . 'payment-success.php'); ?>" placeholder="<?php echo BASE_URL; ?>payment-success.php">
                <div class="form-text">
                    <i class="fas fa-info-circle me-1"></i>Страница, на которую перенаправляется пользователь после успешной оплаты
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label fw-bold"><i class="fas fa-times-circle me-2"></i>Fail URL (неудачная оплата)</label>
                <input type="text" name="fail_url" class="form-control" value="<?php echo htmlspecialchars($settings['fail_url'] ?: BASE_URL . 'payment-fail.php'); ?>" placeholder="<?php echo BASE_URL; ?>payment-fail.php">
                <div class="form-text">
                    <i class="fas fa-info-circle me-1"></i>Страница, на которую перенаправляется пользователь при неудачной оплате
                </div>
            </div>

            <h5 class="mb-3 mt-4 text-dark"><i class="fas fa-ruble-sign me-2"></i>Стоимость отчета</h5>

            <div class="mb-4">
                <label class="form-label fw-bold"><i class="fas fa-tag me-2"></i>Цена одного отчета (₽)</label>
                <input type="number" name="report_price" class="form-control" min="1" step="0.01" value="<?php echo htmlspecialchars($settings['report_price']); ?>" required>
                <div class="form-text">
                    <i class="fas fa-info-circle me-1"></i>Единая цена за формирование отчета о контрагенте
                </div>
            </div>

            <h5 class="mb-3 mt-4 text-dark"><i class="fas fa-toggle-on me-2"></i>Режим работы</h5>

            <div class="mb-3 d-flex align-items-center justify-content-between p-3 border rounded">
                <div>
                    <div class="fw-bold">Тестовый режим</div>
                    <small class="text-muted">Используйте тестовый режим для проверки интеграции без реальных платежей</small>
                </div>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="test_mode" id="test_mode" <?php echo $settings['test_mode'] ? 'checked' : ''; ?>>
                </div>
            </div>

            <div class="mb-4 d-flex align-items-center justify-content-between p-3 border rounded">
                <div>
                    <div class="fw-bold">Включить прием платежей</div>
                    <small class="text-muted">Активируйте после полной настройки и тестирования</small>
                </div>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="is_active" id="is_active" <?php echo $settings['is_active'] ? 'checked' : ''; ?>>
                </div>
            </div>

            <button type="submit" name="save_settings" class="btn btn-dark btn-lg">
                <i class="fas fa-save me-2"></i>Сохранить настройки
            </button>
        </form>
    </div>
</div>

<!-- Последние транзакции -->
<div class="data-table-wrapper mt-4">
    <div class="data-table-header">
        <h3><i class="fas fa-list me-2"></i>Последние транзакции</h3>
    </div>

    <?php if (count($transactions) > 0): ?>
    <table class="data-table">
        <thead>
            <tr>
                <th>ID заказа</th>
                <th>Сумма</th>
                <th>Email</th>
                <th>Статус</th>
                <th>Дата создания</th>
                <th>Дата оплаты</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($transactions as $trans): ?>
            <tr>
                <td><strong>#<?php echo htmlspecialchars($trans['invoice_id']); ?></strong></td>
                <td><strong><?php echo number_format($trans['amount'], 2, '.', ' '); ?> ₽</strong></td>
                <td><?php echo htmlspecialchars($trans['email'] ?: '-'); ?></td>
                <td>
                    <span class="badge bg-<?php echo $trans['status'] == 'success' ? 'success' : ($trans['status'] == 'pending' ? 'warning' : 'danger'); ?>">
                        <?php 
                        $statuses = [
                            'pending' => 'Ожидание',
                            'success' => 'Оплачено',
                            'failed' => 'Ошибка',
                            'cancelled' => 'Отменено'
                        ];
                        echo $statuses[$trans['status']] ?? $trans['status'];
                        ?>
                    </span>
                </td>
                <td><?php echo date('d.m.Y H:i', strtotime($trans['created_at'])); ?></td>
                <td><?php echo $trans['paid_at'] ? date('d.m.Y H:i', strtotime($trans['paid_at'])) : '-'; ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php else: ?>
    <div class="p-5 text-center text-muted">
        <i class="fas fa-inbox" style="font-size: 3em; opacity: 0.3;"></i>
        <p class="mt-3">Транзакций пока нет</p>
    </div>
    <?php endif; ?>
</div>

<!-- Инструкция -->
<div class="data-table-wrapper mt-4">
    <div class="data-table-header">
        <h3><i class="fas fa-book me-2"></i>Инструкция по настройке</h3>
    </div>
    <div class="p-4">
        <ul class="list-unstyled">
            <li class="mb-2"><i class="fas fa-check text-success me-2"></i><strong>Шаг 1:</strong> Зарегистрируйтесь на <a href="https://robokassa.com" target="_blank">robokassa.com</a></li>
            <li class="mb-2"><i class="fas fa-check text-success me-2"></i><strong>Шаг 2:</strong> В личном кабинете создайте магазин и получите Merchant Login</li>
            <li class="mb-2"><i class="fas fa-check text-success me-2"></i><strong>Шаг 3:</strong> В разделе "Технические настройки" создайте Пароль #1 и Пароль #2</li>
            <li class="mb-2"><i class="fas fa-check text-success me-2"></i><strong>Шаг 4:</strong> Укажите в настройках магазина Result URL: <code><?php echo BASE_URL; ?>payment-result.php</code></li>
            <li class="mb-2"><i class="fas fa-check text-success me-2"></i><strong>Шаг 5:</strong> Укажите Success URL: <code><?php echo BASE_URL; ?>payment-success.php</code></li>
            <li class="mb-2"><i class="fas fa-check text-success me-2"></i><strong>Шаг 6:</strong> Укажите Fail URL: <code><?php echo BASE_URL; ?>payment-fail.php</code></li>
            <li class="mb-2"><i class="fas fa-check text-success me-2"></i><strong>Шаг 7:</strong> Сначала протестируйте в тестовом режиме, затем активируйте боевой режим</li>
            <li class="mb-2"><i class="fas fa-check text-success me-2"></i><strong>Важно:</strong> Файлы payment-result.php, payment-success.php и payment-fail.php будут созданы автоматически</li>
        </ul>
    </div>
</div>

<?php require_once __DIR__.'/includes/admin-layout-end.php'; ?>
