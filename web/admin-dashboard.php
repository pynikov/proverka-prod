<?php
require_once __DIR__.'/includes/config.php';
require_once __DIR__.'/includes/config.php';
require_once __DIR__.'/includes/functions.php';

if (session_status() === PHP_SESSION_NONE) {
    if (session_status() === PHP_SESSION_NONE) session_start();
}

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    redirect('admin-login.php');
}

$admin_id = $_SESSION['admin_id'] ?? 1;
$pageTitle = 'Главная';
$conn = connectDB();

// Обработка заметок
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_note']) && !empty($_POST['note_text'])) {
        $note_text = $conn->real_escape_string($_POST['note_text']);
        $conn->query("INSERT INTO admin_notes (admin_id, note_text) VALUES ($admin_id, '$note_text')");
        $_SESSION['admin_success'] = "Заметка добавлена";
        redirect('admin-dashboard.php');
    }
    
    if (isset($_POST['toggle_note'])) {
        $note_id = intval($_POST['note_id']);
        $conn->query("UPDATE admin_notes SET is_completed = NOT is_completed WHERE id = $note_id AND admin_id = $admin_id");
        redirect('admin-dashboard.php');
    }
    
    if (isset($_POST['delete_note'])) {
        $note_id = intval($_POST['note_id']);
        $conn->query("DELETE FROM admin_notes WHERE id = $note_id AND admin_id = $admin_id");
        $_SESSION['admin_success'] = "Заметка удалена";
        redirect('admin-dashboard.php');
    }
}

// Период для графиков
$chart_period = $_GET['period'] ?? 'week';
$periods = [
    'day' => ['days' => 1, 'label' => 'День'],
    'week' => ['days' => 7, 'label' => 'Неделя'],
    'month' => ['days' => 30, 'label' => 'Месяц'],
    'quarter' => ['days' => 90, 'label' => 'Квартал'],
    'year' => ['days' => 365, 'label' => 'Год']
];

$current_period = $periods[$chart_period] ?? $periods['week'];

// ================== СТАТИСТИКА ПОЛЬЗОВАТЕЛЕЙ ОНЛАЙН ==================
$online_day = $conn->query("SELECT COUNT(DISTINCT session_id) as count FROM user_activity 
    WHERE last_activity >= DATE_SUB(NOW(), INTERVAL 1 DAY)")->fetch_assoc()['count'];
$online_week = $conn->query("SELECT COUNT(DISTINCT session_id) as count FROM user_activity 
    WHERE last_activity >= DATE_SUB(NOW(), INTERVAL 7 DAY)")->fetch_assoc()['count'];
$online_month = $conn->query("SELECT COUNT(DISTINCT session_id) as count FROM user_activity 
    WHERE last_activity >= DATE_SUB(NOW(), INTERVAL 30 DAY)")->fetch_assoc()['count'];
$online_quarter = $conn->query("SELECT COUNT(DISTINCT session_id) as count FROM user_activity 
    WHERE last_activity >= DATE_SUB(NOW(), INTERVAL 90 DAY)")->fetch_assoc()['count'];
$online_year = $conn->query("SELECT COUNT(DISTINCT session_id) as count FROM user_activity 
    WHERE last_activity >= DATE_SUB(NOW(), INTERVAL 365 DAY)")->fetch_assoc()['count'];

// ================== СТАТИСТИКА ПОЛЬЗОВАТЕЛЕЙ ==================
$total_users = $conn->query("SELECT COUNT(*) as count FROM users WHERE deleted_at IS NULL")->fetch_assoc()['count'];
$active_users = $conn->query("SELECT COUNT(*) as count FROM users WHERE status = 'active' AND deleted_at IS NULL")->fetch_assoc()['count'];
$self_deleted_users = $conn->query("SELECT COUNT(*) as count FROM users WHERE deleted_at IS NOT NULL")->fetch_assoc()['count'];
$admins = $conn->query("SELECT COUNT(*) as count FROM users WHERE role = 'admin' AND deleted_at IS NULL")->fetch_assoc()['count'];

// Регистрации
$reg_today = $conn->query("SELECT COUNT(*) as count FROM users WHERE DATE(created_at) = CURDATE() AND deleted_at IS NULL")->fetch_assoc()['count'];
$reg_week = $conn->query("SELECT COUNT(*) as count FROM users WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY) AND deleted_at IS NULL")->fetch_assoc()['count'];
$reg_month = $conn->query("SELECT COUNT(*) as count FROM users WHERE created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY) AND deleted_at IS NULL")->fetch_assoc()['count'];

// ================== СТАТИСТИКА ОТЧЕТОВ ==================
$total_reports = $conn->query("SELECT COUNT(*) as count FROM reports")->fetch_assoc()['count'];
$completed_reports = $conn->query("SELECT COUNT(*) as count FROM reports WHERE status = 'completed'")->fetch_assoc()['count'];
$processing_reports = $conn->query("SELECT COUNT(*) as count FROM reports WHERE status = 'processing'")->fetch_assoc()['count'];

// ================== СТАТИСТИКА ПЛАТЕЖЕЙ ==================
$total_payments = $conn->query("SELECT COUNT(*) as count FROM payment_transactions")->fetch_assoc()['count'];
$success_payments = $conn->query("SELECT COUNT(*) as count FROM payment_transactions WHERE status = 'success'")->fetch_assoc()['count'];
$total_revenue = $conn->query("SELECT COALESCE(SUM(amount), 0) as sum FROM payment_transactions WHERE status = 'success'")->fetch_assoc()['sum'];

// ================== СТАТИСТИКА ТИКЕТОВ ==================
$total_tickets = $conn->query("SELECT COUNT(*) as count FROM tickets")->fetch_assoc()['count'];
$open_tickets = $conn->query("SELECT COUNT(*) as count FROM tickets WHERE status = 'open'")->fetch_assoc()['count'];
$closed_tickets = $conn->query("SELECT COUNT(*) as count FROM tickets WHERE status = 'closed'")->fetch_assoc()['count'];
$unread_tickets = $conn->query("SELECT COUNT(*) as count FROM tickets WHERE admin_read = 0")->fetch_assoc()['count'];

// ================== СТАТИСТИКА БЕЗОПАСНОСТИ ==================
$total_logs = $conn->query("SELECT COUNT(*) as count FROM request_logs")->fetch_assoc()['count'];
$logs_today = $conn->query("SELECT COUNT(*) as count FROM request_logs WHERE DATE(created_at) = CURDATE()")->fetch_assoc()['count'];

// ================== ЗАМЕТКИ АДМИНА ==================
$notes_query = "SELECT * FROM admin_notes WHERE admin_id = $admin_id ORDER BY is_completed ASC, created_at DESC";
$notes_result = $conn->query($notes_query);

// ================== ДАННЫЕ ДЛЯ ГРАФИКОВ ==================
$days = $current_period['days'];
$step = max(1, floor($days / 15));

$registration_chart_data = [];
$activity_chart_data = [];

for ($i = $days - 1; $i >= 0; $i -= $step) {
    $date = date('Y-m-d', strtotime("-$i days"));
    
    $reg_count = $conn->query("SELECT COUNT(*) as count FROM users 
        WHERE DATE(created_at) = '$date' AND deleted_at IS NULL")->fetch_assoc()['count'];
    $registration_chart_data[] = [
        'date' => date($days > 31 ? 'M Y' : 'd.m', strtotime($date)),
        'count' => $reg_count
    ];
    
    $act_count = $conn->query("SELECT COUNT(DISTINCT session_id) as count FROM user_activity 
        WHERE DATE(last_activity) = '$date'")->fetch_assoc()['count'];
    $activity_chart_data[] = [
        'date' => date($days > 31 ? 'M Y' : 'd.m', strtotime($date)),
        'count' => $act_count
    ];
}

require_once __DIR__.'/includes/admin-layout-start.php';
?>

<style>
/* Дополнительные стили для dashboard */
.dashboard-online-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.dashboard-online-box {
    background: var(--primary-dark);
    color: white;
    padding: 25px;
    border-radius: 8px;
    text-align: center;
    border: 1px solid var(--border-gray);
}

.dashboard-online-box .value {
    font-size: 2rem;
    font-weight: 700;
    margin-bottom: 8px;
}

.dashboard-online-box .label {
    font-size: 0.85rem;
    opacity: 0.9;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.chart-wrapper {
    background: var(--white);
    padding: 25px;
    border-radius: 8px;
    border: 1px solid var(--border-gray);
    margin-bottom: 20px;
}

.chart-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
    padding-bottom: 15px;
    border-bottom: 1px solid var(--border-gray);
}

.chart-title {
    font-size: 1.1rem;
    font-weight: 600;
    color: var(--primary-dark);
}

.period-toggle .btn {
    padding: 6px 12px;
    font-size: 0.75rem;
    margin-left: 5px;
}

.notes-widget {
    background: var(--white);
    padding: 25px;
    border-radius: 8px;
    border: 1px solid var(--border-gray);
    height: 100%;
    max-height: 600px;
    display: flex;
    flex-direction: column;
}

.notes-header {
    font-size: 1.1rem;
    font-weight: 600;
    color: var(--primary-dark);
    margin-bottom: 20px;
    padding-bottom: 15px;
    border-bottom: 1px solid var(--border-gray);
}

.notes-list {
    flex: 1;
    overflow-y: auto;
    margin-bottom: 15px;
}

.note-item {
    background: var(--light-gray);
    border-left: 3px solid var(--primary-dark);
    padding: 12px;
    margin-bottom: 12px;
    border-radius: 4px;
}

.note-item.completed {
    opacity: 0.6;
    border-left-color: var(--success);
}

.note-item.completed .note-text {
    text-decoration: line-through;
    color: var(--text-light);
}

.note-text {
    margin-bottom: 8px;
    font-size: 0.9rem;
    color: var(--text-dark);
}

.note-meta {
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 0.75rem;
    color: var(--text-light);
}

.note-actions {
    display: flex;
    gap: 5px;
}

.note-actions button {
    padding: 4px 8px;
    font-size: 0.75rem;
}

.system-stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    gap: 20px;
}

.system-stat-box {
    background: var(--white);
    padding: 20px;
    border-radius: 8px;
    border: 1px solid var(--border-gray);
}

.system-stat-header {
    font-size: 1rem;
    font-weight: 600;
    color: var(--primary-dark);
    margin-bottom: 15px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.system-stat-item {
    padding: 10px 0;
    border-bottom: 1px solid var(--light-gray);
}

.system-stat-item:last-child {
    border-bottom: none;
}

.system-stat-item .label {
    font-size: 0.8rem;
    color: var(--text-light);
    margin-bottom: 5px;
}

.system-stat-item .value {
    font-size: 1.3rem;
    font-weight: 600;
    color: var(--primary-dark);
}

.progress {
    height: 6px;
    margin-top: 8px;
    border-radius: 10px;
}
</style>

<!-- Breadcrumb -->
<div class="admin-breadcrumb">
    <ul>
        <li><i class="fas fa-home"></i> Главная</li>
    </ul>
</div>

<!-- Page Header -->
<div class="page-header">
    <h1><i class="fas fa-tachometer-alt me-3"></i>Панель управления</h1>
    <p>Статистика и аналитика системы • Обновлено: <?php echo date('d.m.Y H:i'); ?></p>
</div>

<!-- ОНЛАЙН ПОЛЬЗОВАТЕЛИ -->
<h3 class="mb-3" style="color: var(--text-dark); font-weight: 600;">
    <i class="fas fa-wifi me-2"></i>Активность пользователей онлайн
</h3>
<div class="dashboard-online-grid">
    <div class="dashboard-online-box">
        <div class="value"><?php echo $online_day; ?></div>
        <div class="label">За день</div>
    </div>
    <div class="dashboard-online-box" style="background: #28a745;">
        <div class="value"><?php echo $online_week; ?></div>
        <div class="label">За неделю</div>
    </div>
    <div class="dashboard-online-box" style="background: #17a2b8;">
        <div class="value"><?php echo $online_month; ?></div>
        <div class="label">За месяц</div>
    </div>
    <div class="dashboard-online-box" style="background: #6610f2;">
        <div class="value"><?php echo $online_quarter; ?></div>
        <div class="label">За квартал</div>
    </div>
    <div class="dashboard-online-box" style="background: #dc3545;">
        <div class="value"><?php echo $online_year; ?></div>
        <div class="label">За год</div>
    </div>
</div>

<!-- ПОЛЬЗОВАТЕЛИ -->
<h3 class="mb-3 mt-4" style="color: var(--text-dark); font-weight: 600;">
    <i class="fas fa-users me-2"></i>Статистика пользователей
</h3>
<div class="stats-grid">
    <div class="stat-box">
        <div class="stat-icon">
            <i class="fas fa-users"></i>
        </div>
        <div class="stat-content">
            <div class="stat-label">Всего пользователей</div>
            <div class="stat-value"><?php echo number_format($total_users, 0, ',', ' '); ?></div>
            <div class="stat-change positive">
                <i class="fas fa-arrow-up"></i> +<?php echo $reg_month; ?> за месяц
            </div>
        </div>
    </div>
    
    <div class="stat-box">
        <div class="stat-icon" style="background: #28a745;">
            <i class="fas fa-user-check"></i>
        </div>
        <div class="stat-content">
            <div class="stat-label">Активные</div>
            <div class="stat-value"><?php echo number_format($active_users, 0, ',', ' '); ?></div>
            <div class="stat-change">С подтвержденным статусом</div>
        </div>
    </div>
    
    <div class="stat-box">
        <div class="stat-icon" style="background: #dc3545;">
            <i class="fas fa-user-times"></i>
        </div>
        <div class="stat-content">
            <div class="stat-label">Удалили профиль</div>
            <div class="stat-value"><?php echo number_format($self_deleted_users, 0, ',', ' '); ?></div>
            <div class="stat-change">Пользователи удалили сами</div>
        </div>
    </div>
    
    <div class="stat-box">
        <div class="stat-icon" style="background: #6610f2;">
            <i class="fas fa-user-shield"></i>
        </div>
        <div class="stat-content">
            <div class="stat-label">Администраторы</div>
            <div class="stat-value"><?php echo number_format($admins, 0, ',', ' '); ?></div>
            <div class="stat-change">С полными правами</div>
        </div>
    </div>
</div>

<!-- ГРАФИКИ И БЛОКНОТ -->
<div class="row mt-4">
    <div class="col-lg-8">
        <h3 class="mb-3" style="color: var(--text-dark); font-weight: 600;">
            <i class="fas fa-chart-line me-2"></i>Динамика активности
        </h3>
        
        <div class="mb-3">
            <div class="period-toggle">
                <a href="?period=day" class="btn btn-sm <?php echo $chart_period === 'day' ? 'btn-dark' : 'btn-outline-secondary'; ?>">День</a>
                <a href="?period=week" class="btn btn-sm <?php echo $chart_period === 'week' ? 'btn-dark' : 'btn-outline-secondary'; ?>">Неделя</a>
                <a href="?period=month" class="btn btn-sm <?php echo $chart_period === 'month' ? 'btn-dark' : 'btn-outline-secondary'; ?>">Месяц</a>
                <a href="?period=quarter" class="btn btn-sm <?php echo $chart_period === 'quarter' ? 'btn-dark' : 'btn-outline-secondary'; ?>">Квартал</a>
                <a href="?period=year" class="btn btn-sm <?php echo $chart_period === 'year' ? 'btn-dark' : 'btn-outline-secondary'; ?>">Год</a>
            </div>
        </div>
        
        <div class="chart-wrapper">
            <div class="chart-header">
                <div class="chart-title">
                    <i class="fas fa-user-plus me-2 text-success"></i>Регистрации пользователей
                </div>
                <small class="text-muted">За <?php echo mb_strtolower($current_period['label']); ?>: <strong><?php echo $reg_week; ?></strong></small>
            </div>
            <canvas id="registrationChart" height="80"></canvas>
        </div>

        <div class="chart-wrapper">
            <div class="chart-header">
                <div class="chart-title">
                    <i class="fas fa-signal me-2 text-primary"></i>Активность пользователей
                </div>
                <small class="text-muted">Уникальные сессии</small>
            </div>
            <canvas id="activityChart" height="80"></canvas>
        </div>
    </div>

    <div class="col-lg-4">
        <h3 class="mb-3" style="color: var(--text-dark); font-weight: 600;">
            <i class="fas fa-sticky-note me-2"></i>Мои заметки
        </h3>
        
        <div class="notes-widget">
            <div class="notes-list">
                <?php if ($notes_result->num_rows > 0): ?>
                    <?php while ($note = $notes_result->fetch_assoc()): ?>
                        <div class="note-item <?php echo $note['is_completed'] ? 'completed' : ''; ?>">
                            <div class="note-text"><?php echo htmlspecialchars($note['note_text']); ?></div>
                            <div class="note-meta">
                                <small><?php echo date('d.m.Y H:i', strtotime($note['created_at'])); ?></small>
                                <div class="note-actions">
                                    <form method="post" class="d-inline">
                                        <input type="hidden" name="note_id" value="<?php echo $note['id']; ?>">
                                        <button type="submit" name="toggle_note" aria-label="Изменить статус заметки" class="btn btn-sm <?php echo $note['is_completed'] ? 'btn-success' : 'btn-outline-success'; ?>">
                                            <i class="fas fa-check"></i>
                                        </button>
                                    </form>
                                    <form method="post" class="d-inline">
                                        <input type="hidden" name="note_id" value="<?php echo $note['id']; ?>">
                                        <button type="submit" name="delete_note" aria-label="Удалить заметку" class="btn btn-sm btn-outline-danger">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="text-center text-muted py-4">
                        <i class="fas fa-inbox fa-2x mb-2"></i>
                        <p class="mb-0">Заметок пока нет</p>
                    </div>
                <?php endif; ?>
            </div>

            <form method="post" class="mt-auto">
                <div class="input-group">
                    <input type="text" name="note_text" class="form-control" placeholder="Новая заметка..." required>
                    <button type="submit" name="add_note" class="btn btn-dark">
                        <i class="fas fa-plus"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- СИСТЕМНАЯ СТАТИСТИКА -->
<h3 class="mb-3 mt-4" style="color: var(--text-dark); font-weight: 600;">
    <i class="fas fa-chart-pie me-2"></i>Системная статистика
</h3>
<div class="system-stats-grid">
    <div class="system-stat-box">
        <div class="system-stat-header">
            <i class="fas fa-file-alt text-primary"></i>
            <span>Отчеты</span>
        </div>
        <div class="system-stat-item">
            <div class="label">Всего отчётов</div>
            <div class="value"><?php echo $total_reports; ?></div>
        </div>
        <div class="system-stat-item">
            <div class="label">Завершено</div>
            <div class="value text-success"><?php echo $completed_reports; ?></div>
            <div class="progress">
                <div class="progress-bar bg-success" style="width: <?php echo $total_reports > 0 ? ($completed_reports / $total_reports * 100) : 0; ?>%"></div>
            </div>
        </div>
        <div class="system-stat-item">
            <div class="label">В обработке</div>
            <div class="value text-warning"><?php echo $processing_reports; ?></div>
            <div class="progress">
                <div class="progress-bar bg-warning" style="width: <?php echo $total_reports > 0 ? ($processing_reports / $total_reports * 100) : 0; ?>%"></div>
            </div>
        </div>
    </div>

    <div class="system-stat-box">
        <div class="system-stat-header">
            <i class="fas fa-credit-card text-success"></i>
            <span>Платежи</span>
        </div>
        <div class="system-stat-item">
            <div class="label">Всего транзакций</div>
            <div class="value"><?php echo $total_payments; ?></div>
        </div>
        <div class="system-stat-item">
            <div class="label">Успешных</div>
            <div class="value text-success"><?php echo $success_payments; ?></div>
            <div class="progress">
                <div class="progress-bar bg-success" style="width: <?php echo $total_payments > 0 ? ($success_payments / $total_payments * 100) : 0; ?>%"></div>
            </div>
        </div>
        <div class="system-stat-item">
            <div class="label">Общая выручка</div>
            <div class="value text-success"><?php echo number_format($total_revenue, 0, ',', ' '); ?> ₽</div>
        </div>
    </div>

    <div class="system-stat-box">
        <div class="system-stat-header">
            <i class="fas fa-ticket-alt text-info"></i>
            <span>Тикеты</span>
        </div>
        <div class="system-stat-item">
            <div class="label">Всего тикетов</div>
            <div class="value"><?php echo $total_tickets; ?></div>
        </div>
        <div class="system-stat-item">
            <div class="label">Открытых</div>
            <div class="value text-warning"><?php echo $open_tickets; ?></div>
            <?php if ($unread_tickets > 0): ?>
                <span class="badge bg-danger mt-1"><?php echo $unread_tickets; ?> новых</span>
            <?php endif; ?>
        </div>
        <div class="system-stat-item">
            <div class="label">Закрытых</div>
            <div class="value text-success"><?php echo $closed_tickets; ?></div>
        </div>
    </div>

    <div class="system-stat-box">
        <div class="system-stat-header">
            <i class="fas fa-shield-alt text-danger"></i>
            <span>Безопасность</span>
        </div>
        <div class="system-stat-item">
            <div class="label">Всего логов</div>
            <div class="value"><?php echo number_format($total_logs, 0, ',', ' '); ?></div>
        </div>
        <div class="system-stat-item">
            <div class="label">Сегодня записей</div>
            <div class="value text-primary"><?php echo $logs_today; ?></div>
        </div>
        <div class="system-stat-item">
            <div class="label">Доступ к журналу</div>
            <div class="value text-success">
                <i class="fas fa-check-circle"></i> Доступен
            </div>
        </div>
    </div>
</div>

<!-- Chart.js -->
<script nonce="<?=sanitize($GLOBALS['portfolio_nonce'])?>" src="/assets/vendor/chart.umd.min.js"></script>
<script nonce="<?=sanitize($GLOBALS['portfolio_nonce'])?>">
const chartOptions = {
    responsive: true,
    maintainAspectRatio: true,
    plugins: {
        legend: { display: false }
    },
    scales: {
        y: {
            beginAtZero: true,
            ticks: { precision: 0 }
        }
    }
};

const registrationData = <?php echo json_encode($registration_chart_data,JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT); ?>;
new Chart(document.getElementById('registrationChart'), {
    type: 'line',
    data: {
        labels: registrationData.map(d => d.date),
        datasets: [{
            data: registrationData.map(d => d.count),
            borderColor: '#28a745',
            backgroundColor: 'rgba(40, 167, 69, 0.1)',
            borderWidth: 2,
            fill: true,
            tension: 0.4
        }]
    },
    options: chartOptions
});

const activityData = <?php echo json_encode($activity_chart_data,JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT); ?>;
new Chart(document.getElementById('activityChart'), {
    type: 'bar',
    data: {
        labels: activityData.map(d => d.date),
        datasets: [{
            data: activityData.map(d => d.count),
            backgroundColor: 'rgba(26, 26, 26, 0.8)',
            borderColor: '#1a1a1a',
            borderWidth: 1
        }]
    },
    options: chartOptions
});
</script>

<?php
$conn->close();
include_once __DIR__.'/includes/admin-layout-end.php';
?>
