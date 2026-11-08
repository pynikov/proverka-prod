<?php
require_once __DIR__.'/includes/config.php';
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__.'/includes/config.php';
require_once __DIR__.'/includes/functions.php';
require_once __DIR__.'/includes/request-logger.php';

// Проверка авторизации администратора
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    redirect('admin-login.php');
}

$conn = connectDB();

// Обработка очистки истории
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['clear_history'])) {
    $clear_period = $_POST['clear_period'] ?? '';
    
    if ($clear_period === 'all') {
        $conn->query("DELETE FROM request_logs");
        $_SESSION['admin_success'] = 'Вся история запросов очищена';
    } elseif ($clear_period === 'older_than') {
        $days = intval($_POST['days'] ?? 30);
        $stmt = $conn->prepare("DELETE FROM request_logs WHERE created_at < DATE_SUB(NOW(), INTERVAL ? DAY)");
        $stmt->bind_param("i", $days);
        $stmt->execute();
        $affected = $stmt->affected_rows;
        $_SESSION['admin_success'] = "Удалено записей: $affected (старше $days дней)";
    } elseif ($clear_period === 'date_range') {
        $date_from = $_POST['clear_date_from'] ?? '';
        $date_to = $_POST['clear_date_to'] ?? '';
        
        if ($date_from && $date_to) {
            $stmt = $conn->prepare("DELETE FROM request_logs WHERE DATE(created_at) BETWEEN ? AND ?");
            $stmt->bind_param("ss", $date_from, $date_to);
            $stmt->execute();
            $affected = $stmt->affected_rows;
            $_SESSION['admin_success'] = "Удалено записей: $affected (с $date_from по $date_to)";
        }
    }
    
    redirect('admin-security.php');
}

// Фильтры
$filter_date_from = $_GET['date_from'] ?? '';
$filter_date_to = $_GET['date_to'] ?? '';
$filter_ip = $_GET['ip'] ?? '';
$filter_user = $_GET['user'] ?? '';
$filter_type = $_GET['type'] ?? '';

// Пагинация
$per_page = 25;
$current_page = isset($_GET['page']) && (int)$_GET['page'] > 0 ? (int)$_GET['page'] : 1;
$offset = ($current_page - 1) * $per_page;

// Формируем SQL запрос с фильтрами
$where_conditions = [];
$params = [];
$param_types = '';

if ($filter_date_from) {
    $where_conditions[] = "DATE(rl.created_at) >= ?";
    $params[] = $filter_date_from;
    $param_types .= 's';
}

if ($filter_date_to) {
    $where_conditions[] = "DATE(rl.created_at) <= ?";
    $params[] = $filter_date_to;
    $param_types .= 's';
}

if ($filter_ip) {
    $where_conditions[] = "rl.ip_address LIKE ?";
    $params[] = "%$filter_ip%";
    $param_types .= 's';
}

if ($filter_user) {
    $where_conditions[] = "(rl.user_email LIKE ? OR rl.user_id = ?)";
    $params[] = "%$filter_user%";
    $params[] = intval($filter_user);
    $param_types .= 'si';
}

if ($filter_type) {
    $where_conditions[] = "rl.request_type = ?";
    $params[] = $filter_type;
    $param_types .= 's';
}

$where_sql = !empty($where_conditions) ? 'WHERE ' . implode(' AND ', $where_conditions) : '';

// Получаем статистику
$stats_query = "SELECT 
    COUNT(*) as total_requests,
    COUNT(DISTINCT rl.ip_address) as unique_ips,
    COUNT(DISTINCT rl.user_id) as unique_users,
    SUM(CASE WHEN rl.user_id IS NOT NULL THEN 1 ELSE 0 END) as authorized_requests,
    SUM(CASE WHEN rl.user_id IS NULL THEN 1 ELSE 0 END) as guest_requests
FROM request_logs rl";
$stats_result = $conn->query($stats_query);
$stats = $stats_result->fetch_assoc();

// Подсчет общего количества записей с учетом фильтров
$count_query = "SELECT COUNT(*) as total FROM request_logs rl $where_sql";
if (!empty($params)) {
    $count_stmt = $conn->prepare($count_query);
    $count_stmt->bind_param($param_types, ...$params);
    $count_stmt->execute();
    $count_result = $count_stmt->get_result();
    $total_logs = $count_result->fetch_assoc()['total'];
} else {
    $count_result = $conn->query($count_query);
    $total_logs = $count_result->fetch_assoc()['total'];
}

$total_pages = ceil($total_logs / $per_page);

// Получаем список логов с пагинацией
$logs_query = "SELECT rl.* FROM request_logs rl
               $where_sql 
               ORDER BY rl.created_at DESC
               LIMIT ? OFFSET ?";

if (!empty($params)) {
    $logs_stmt = $conn->prepare($logs_query);
    $all_params = array_merge($params, [$per_page, $offset]);
    $all_types = $param_types . 'ii';
    $logs_stmt->bind_param($all_types, ...$all_params);
    $logs_stmt->execute();
    $logs_result = $logs_stmt->get_result();
} else {
    $logs_stmt = $conn->prepare($logs_query);
    $logs_stmt->bind_param('ii', $per_page, $offset);
    $logs_stmt->execute();
    $logs_result = $logs_stmt->get_result();
}

$logs = [];
while ($row = $logs_result->fetch_assoc()) {
    $logs[] = $row;
}

$pageTitle = 'Безопасность и журнал запросов';
include_once __DIR__.'/includes/admin-layout-start.php';
?>

<style>
.log-card {
    transition: all 0.2s;
    border-left: 4px solid #dee2e6;
}
.log-card:hover {
    box-shadow: 0 0.5rem 1rem rgba(0,0,0,.15);
    transform: translateY(-2px);
}
.log-card.authorized {
    border-left-color: #28a745;
}
.log-card.guest {
    border-left-color: #6c757d;
}
.stat-card {
    border-left: 4px solid;
    transition: all 0.2s;
}
.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 0.5rem 1rem rgba(0,0,0,.15);
}
.filter-section {
    background: #f8f9fa;
    border-radius: 0.5rem;
    padding: 1.5rem;
    margin-bottom: 1.5rem;
}
</style>

<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3"><i class="fas fa-shield-alt me-2"></i>Безопасность и журнал запросов</h1>
        <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#clearHistoryModal">
            <i class="fas fa-trash-alt me-2"></i>Очистить историю
        </button>
    </div>
    
    <?php if (isset($_SESSION['admin_success'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            <?php echo $_SESSION['admin_success']; unset($_SESSION['admin_success']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    
    <!-- Статистика -->
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="card stat-card h-100" style="border-left-color: #007bff;">
                <div class="card-body">
                    <h3 class="mb-0"><?php echo number_format($stats['total_requests'], 0, ',', ' '); ?></h3>
                    <small class="text-muted">Всего запросов</small>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card stat-card h-100" style="border-left-color: #28a745;">
                <div class="card-body">
                    <h3 class="mb-0"><?php echo number_format($stats['authorized_requests'], 0, ',', ' '); ?></h3>
                    <small class="text-muted">Авторизованных</small>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card stat-card h-100" style="border-left-color: #6c757d;">
                <div class="card-body">
                    <h3 class="mb-0"><?php echo number_format($stats['guest_requests'], 0, ',', ' '); ?></h3>
                    <small class="text-muted">Гостевых</small>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card stat-card h-100" style="border-left-color: #ffc107;">
                <div class="card-body">
                    <h3 class="mb-0"><?php echo number_format($stats['unique_ips'], 0, ',', ' '); ?></h3>
                    <small class="text-muted">Уникальных IP</small>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Фильтры -->
    <div class="filter-section">
        <form method="get" class="row g-3 pf-filter-grid" id="filterForm">
            <div class="col-md-2">
                <label class="form-label">Дата с</label>
                <input type="date" name="date_from" class="form-control" value="<?php echo htmlspecialchars($filter_date_from); ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label">Дата по</label>
                <input type="date" name="date_to" class="form-control" value="<?php echo htmlspecialchars($filter_date_to); ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label">IP адрес</label>
                <input type="text" name="ip" class="form-control" placeholder="192.168.1.1" value="<?php echo htmlspecialchars($filter_ip); ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label">Пользователь</label>
                <input type="text" name="user" class="form-control" placeholder="Email или ID" value="<?php echo htmlspecialchars($filter_user); ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label">Тип запроса</label>
                <select name="type" class="form-select">
                    <option value="">Все типы</option>
                    <option value="search" <?php echo $filter_type === 'search' ? 'selected' : ''; ?>>Поиск</option>
                    <option value="report_create" <?php echo $filter_type === 'report_create' ? 'selected' : ''; ?>>Создание отчета</option>
                    <option value="report_view" <?php echo $filter_type === 'report_view' ? 'selected' : ''; ?>>Просмотр отчета</option>
                    <option value="payment_init" <?php echo $filter_type === 'payment_init' ? 'selected' : ''; ?>>Инициация оплаты</option>
                    <option value="payment_success" <?php echo $filter_type === 'payment_success' ? 'selected' : ''; ?>>Успешная оплата</option>
                    <option value="login" <?php echo $filter_type === 'login' ? 'selected' : ''; ?>>Авторизация</option>
                    <option value="register" <?php echo $filter_type === 'register' ? 'selected' : ''; ?>>Регистрация</option>
                </select>
            </div>
            <div class="col-md-2 d-flex align-items-end gap-2 pf-filter-actions">
                <button type="submit" class="btn btn-primary flex-grow-1">
                    <i class="fas fa-filter me-1"></i>Фильтр
                </button>
                <a href="admin-security.php" class="btn btn-secondary">
                    <i class="fas fa-redo"></i>
                </a>
            </div>
        </form>
    </div>
    
    <!-- Информация о пагинации -->
    <?php if ($total_logs > 0): ?>
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <small class="text-muted">
                    Показаны записи <?php echo $offset + 1; ?>-<?php echo min($offset + $per_page, $total_logs); ?> из <?php echo number_format($total_logs, 0, ',', ' '); ?>
                </small>
            </div>
        </div>
    <?php endif; ?>
    
    <!-- Список логов -->
    <?php if (empty($logs)): ?>
        <div class="alert alert-info">
            <i class="fas fa-info-circle me-2"></i>
            Нет записей, соответствующих выбранным фильтрам.
        </div>
    <?php else: ?>
        <?php foreach ($logs as $log): ?>
            <div class="card log-card <?php echo $log['user_id'] ? 'authorized' : 'guest'; ?> mb-3">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-2">
                            <strong>Дата и время:</strong><br>
                            <small><?php echo date('d.m.Y H:i:s', strtotime($log['created_at'])); ?></small>
                        </div>
                        <div class="col-md-2">
                            <strong>IP адрес:</strong><br>
                            <code><?php echo htmlspecialchars($log['ip_address']); ?></code>
                        </div>
                        <div class="col-md-2">
                            <strong>Пользователь:</strong><br>
                            <?php if ($log['user_id']): ?>
                                <span class="badge bg-success">
                                    <i class="fas fa-user me-1"></i><?php echo htmlspecialchars($log['user_email']); ?>
                                </span>
                            <?php else: ?>
                                <span class="badge bg-secondary">
                                    <i class="fas fa-user-slash me-1"></i>Гость
                                </span>
                            <?php endif; ?>
                        </div>
                        <div class="col-md-2">
                            <strong>Тип запроса:</strong><br>
                            <span class="badge bg-primary"><?php echo getRequestTypeName($log['request_type']); ?></span>
                        </div>
                        <div class="col-md-2">
                            <strong>ИНН:</strong><br>
                            <?php if ($log['requested_inn']): ?>
                                <code><?php echo htmlspecialchars($log['requested_inn']); ?></code>
                            <?php else: ?>
                                <span class="text-muted">—</span>
                            <?php endif; ?>
                        </div>
                        <div class="col-md-2">
                            <button type="button" class="btn btn-sm btn-outline-primary" 
                                    data-bs-toggle="collapse" 
                                    data-bs-target="#details-<?php echo $log['id']; ?>">
                                <i class="fas fa-info-circle"></i> Детали
                            </button>
                        </div>
                    </div>
                    
                    <div class="collapse mt-3" id="details-<?php echo $log['id']; ?>">
                        <div class="border-top pt-3">
                            <div class="row">
                                <div class="col-md-6">
                                    <strong>URL:</strong><br>
                                    <small class="text-muted"><?php echo htmlspecialchars($log['requested_url'] ?? '—'); ?></small>
                                </div>
                                <div class="col-md-6">
                                    <strong>User Agent:</strong><br>
                                    <small class="text-muted"><?php echo htmlspecialchars(substr($log['user_agent'] ?? '—', 0, 100)); ?></small>
                                </div>
                            </div>
                            <?php if ($log['request_data']): ?>
                                <div class="mt-2">
                                    <strong>Дополнительные данные:</strong><br>
                                    <pre class="bg-light p-2 rounded"><code><?php echo htmlspecialchars($log['request_data']); ?></code></pre>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
        
        <!-- Пагинация -->
        <?php if ($total_pages > 1): ?>
            <nav aria-label="Навигация по страницам" class="mt-4">
                <ul class="pagination justify-content-center">
                    <?php
                    $query_params = http_build_query([
                        'date_from' => $filter_date_from,
                        'date_to' => $filter_date_to,
                        'ip' => $filter_ip,
                        'user' => $filter_user,
                        'type' => $filter_type
                    ]);
                    ?>
                    
                    <!-- Первая страница -->
                    <?php if ($current_page > 1): ?>
                        <li class="page-item">
                            <a class="page-link" href="?page=1&<?php echo $query_params; ?>">
                                <span>&laquo;&laquo;</span>
                            </a>
                        </li>
                        <li class="page-item">
                            <a class="page-link" href="?page=<?php echo $current_page - 1; ?>&<?php echo $query_params; ?>">
                                <span>&laquo;</span>
                            </a>
                        </li>
                    <?php else: ?>
                        <li class="page-item disabled">
                            <span class="page-link">&laquo;&laquo;</span>
                        </li>
                        <li class="page-item disabled">
                            <span class="page-link">&laquo;</span>
                        </li>
                    <?php endif; ?>
                    
                    <!-- Номера страниц -->
                    <?php
                    $start_page = max(1, $current_page - 2);
                    $end_page = min($total_pages, $current_page + 2);
                    
                    if ($start_page > 1): ?>
                        <li class="page-item disabled"><span class="page-link">...</span></li>
                    <?php endif;
                    
                    for ($i = $start_page; $i <= $end_page; $i++): ?>
                        <li class="page-item <?php echo $i === $current_page ? 'active' : ''; ?>">
                            <a class="page-link" href="?page=<?php echo $i; ?>&<?php echo $query_params; ?>">
                                <?php echo $i; ?>
                            </a>
                        </li>
                    <?php endfor;
                    
                    if ($end_page < $total_pages): ?>
                        <li class="page-item disabled"><span class="page-link">...</span></li>
                    <?php endif; ?>
                    
                    <!-- Последняя страница -->
                    <?php if ($current_page < $total_pages): ?>
                        <li class="page-item">
                            <a class="page-link" href="?page=<?php echo $current_page + 1; ?>&<?php echo $query_params; ?>">
                                <span>&raquo;</span>
                            </a>
                        </li>
                        <li class="page-item">
                            <a class="page-link" href="?page=<?php echo $total_pages; ?>&<?php echo $query_params; ?>">
                                <span>&raquo;&raquo;</span>
                            </a>
                        </li>
                    <?php else: ?>
                        <li class="page-item disabled">
                            <span class="page-link">&raquo;</span>
                        </li>
                        <li class="page-item disabled">
                            <span class="page-link">&raquo;&raquo;</span>
                        </li>
                    <?php endif; ?>
                </ul>
            </nav>
        <?php endif; ?>
    <?php endif; ?>
</div>

<!-- Модальное окно очистки истории -->
<div class="modal fade" id="clearHistoryModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="post">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title">
                        <i class="fas fa-exclamation-triangle me-2"></i>Очистка истории запросов
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        <strong>Внимание!</strong> Это действие необратимо. Удаленные записи восстановить невозможно.
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label"><strong>Выберите период очистки:</strong></label>
                        
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="clear_period" id="clear_all" value="all">
                            <label class="form-check-label" for="clear_all">
                                <strong>Очистить всю историю</strong>
                            </label>
                        </div>
                        
                        <div class="form-check mt-2">
                            <input class="form-check-input" type="radio" name="clear_period" id="clear_older" value="older_than" checked>
                            <label class="form-check-label" for="clear_older">
                                Удалить записи старше
                            </label>
                        </div>
                        <div class="input-group mt-2 ms-4">
                            <input type="number" name="days" class="form-control" value="30" min="1" max="365">
                            <span class="input-group-text">дней</span>
                        </div>
                        
                        <div class="form-check mt-3">
                            <input class="form-check-input" type="radio" name="clear_period" id="clear_range" value="date_range">
                            <label class="form-check-label" for="clear_range">
                                Удалить за период
                            </label>
                        </div>
                        <div class="row mt-2 ms-4">
                            <div class="col-6">
                                <input type="date" name="clear_date_from" class="form-control" placeholder="С">
                            </div>
                            <div class="col-6">
                                <input type="date" name="clear_date_to" class="form-control" placeholder="По">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i>Отмена
                    </button>
                    <button type="submit" name="clear_history" class="btn btn-danger">
                        <i class="fas fa-trash-alt me-2"></i>Очистить историю
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php
$conn->close();
include_once __DIR__.'/includes/admin-layout-end.php';
?>


