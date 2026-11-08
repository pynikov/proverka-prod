<?php
require_once __DIR__.'/includes/config.php';
/**
 * Админская панель управления тикетами
 */

require_once __DIR__.'/includes/config.php';
require_once __DIR__.'/includes/functions.php';

if (session_status() === PHP_SESSION_NONE) {
    if (session_status() === PHP_SESSION_NONE) session_start();
}

// Проверяем права администратора
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    redirect('admin-login.php');
}

$conn = connectDB();

// Обработка ответа на тикет
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reply_ticket'])) {
    $ticket_id = intval($_POST['ticket_id'] ?? 0);
    $reply_message = trim($_POST['reply_message'] ?? '');
    
    if ($ticket_id > 0 && !empty($reply_message)) {
        // Добавляем ответ от админа
        $reply_stmt = $conn->prepare("INSERT INTO ticket_replies (ticket_id, message, is_admin) VALUES (?, ?, 1)");
        $reply_stmt->bind_param("is", $ticket_id, $reply_message);
        $reply_stmt->execute();
        
        // Обновляем тикет
        $update_stmt = $conn->prepare("UPDATE tickets SET last_reply_at = NOW(), status = 'answered', admin_read = 1, user_read = 0 WHERE id = ?");
        $update_stmt->bind_param("i", $ticket_id);
        $update_stmt->execute();
        
        $_SESSION['admin_success'] = 'Ответ отправлен';
        redirect('admin-tickets.php?view=' . $ticket_id);
    }
}

// Обработка закрытия тикета
if (isset($_GET['action']) && $_GET['action'] === 'close' && isset($_GET['id'])) {
    $ticket_id = intval($_GET['id']);
    $close_stmt = $conn->prepare("UPDATE tickets SET status = 'closed', admin_read = 1 WHERE id = ?");
    $close_stmt->bind_param("i", $ticket_id);
    $close_stmt->execute();
    $_SESSION['admin_success'] = 'Тикет закрыт';
    redirect('admin-tickets.php');
}

// Обработка открытия тикета
if (isset($_GET['action']) && $_GET['action'] === 'reopen' && isset($_GET['id'])) {
    $ticket_id = intval($_GET['id']);
    $reopen_stmt = $conn->prepare("UPDATE tickets SET status = 'open', admin_read = 1 WHERE id = ?");
    $reopen_stmt->bind_param("i", $ticket_id);
    $reopen_stmt->execute();
    $_SESSION['admin_success'] = 'Тикет открыт';
    redirect('admin-tickets.php');
}

// Обработка удаления тикета
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $ticket_id = intval($_GET['id']);
    
    // Удаляем сначала все ответы на тикет
    $delete_replies_stmt = $conn->prepare("DELETE FROM ticket_replies WHERE ticket_id = ?");
    $delete_replies_stmt->bind_param("i", $ticket_id);
    $delete_replies_stmt->execute();
    
    // Затем удаляем сам тикет
    $delete_ticket_stmt = $conn->prepare("DELETE FROM tickets WHERE id = ?");
    $delete_ticket_stmt->bind_param("i", $ticket_id);
    $delete_ticket_stmt->execute();
    
    $_SESSION['admin_success'] = 'Тикет удалён';
    redirect('admin-tickets.php');
}

// Обработка удаления всех тикетов
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_all_tickets'])) {
    $delete_type = $_POST['delete_type'] ?? '';
    
    if ($delete_type === 'all') {
        // Удаляем все ответы
        $conn->query("DELETE FROM ticket_replies");
        // Удаляем все тикеты
        $result = $conn->query("DELETE FROM tickets");
        $affected = $conn->affected_rows;
        $_SESSION['admin_success'] = "Все обращения удалены ($affected шт.)";
    } elseif ($delete_type === 'closed') {
        // Получаем ID закрытых тикетов
        $closed_tickets = $conn->query("SELECT id FROM tickets WHERE status = 'closed'");
        $ticket_ids = [];
        while ($row = $closed_tickets->fetch_assoc()) {
            $ticket_ids[] = $row['id'];
        }
        
        if (!empty($ticket_ids)) {
            $ids_string = implode(',', $ticket_ids);
            // Удаляем ответы на закрытые тикеты
            $conn->query("DELETE FROM ticket_replies WHERE ticket_id IN ($ids_string)");
            // Удаляем закрытые тикеты
            $result = $conn->query("DELETE FROM tickets WHERE status = 'closed'");
            $affected = $conn->affected_rows;
            $_SESSION['admin_success'] = "Закрытые тикеты удалены ($affected шт.)";
        } else {
            $_SESSION['admin_success'] = "Нет закрытых тикетов для удаления";
        }
    } elseif ($delete_type === 'older_than') {
        $days = intval($_POST['days'] ?? 30);
        
        // Получаем ID старых тикетов
        $old_tickets = $conn->query("SELECT id FROM tickets WHERE created_at < DATE_SUB(NOW(), INTERVAL $days DAY)");
        $ticket_ids = [];
        while ($row = $old_tickets->fetch_assoc()) {
            $ticket_ids[] = $row['id'];
        }
        
        if (!empty($ticket_ids)) {
            $ids_string = implode(',', $ticket_ids);
            // Удаляем ответы на старые тикеты
            $conn->query("DELETE FROM ticket_replies WHERE ticket_id IN ($ids_string)");
            // Удаляем старые тикеты
            $result = $conn->query("DELETE FROM tickets WHERE created_at < DATE_SUB(NOW(), INTERVAL $days DAY)");
            $affected = $conn->affected_rows;
            $_SESSION['admin_success'] = "Тикеты старше $days дней удалены ($affected шт.)";
        } else {
            $_SESSION['admin_success'] = "Нет обращений старше $days дней";
        }
    }
    
    redirect('admin-tickets.php');
}

// Обработка изменения приоритета
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_priority'])) {
    $ticket_id = intval($_POST['ticket_id'] ?? 0);
    $priority = $_POST['priority'] ?? 'normal';
    
    if ($ticket_id > 0) {
        $priority_stmt = $conn->prepare("UPDATE tickets SET priority = ? WHERE id = ?");
        $priority_stmt->bind_param("si", $priority, $ticket_id);
        $priority_stmt->execute();
        $_SESSION['admin_success'] = 'Приоритет изменен';
        redirect('admin-tickets.php?view=' . $ticket_id);
    }
}

// Просмотр конкретного тикета
$viewing_ticket = null;
if (isset($_GET['view'])) {
    $ticket_id = intval($_GET['view']);
    $stmt = $conn->prepare("SELECT t.*, u.email as user_email FROM tickets t LEFT JOIN users u ON t.user_id = u.id WHERE t.id = ?");
    $stmt->bind_param("i", $ticket_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $viewing_ticket = $result->fetch_assoc();
    
    if ($viewing_ticket) {
        // Отмечаем как прочитанное админом
        // Viewing demo tickets does not change persistent flags.
        
        // Получаем все ответы
        $replies_stmt = $conn->prepare("SELECT tr.*, u.email as user_email FROM ticket_replies tr LEFT JOIN users u ON tr.user_id = u.id WHERE tr.ticket_id = ? ORDER BY tr.created_at ASC");
        $replies_stmt->bind_param("i", $ticket_id);
        $replies_stmt->execute();
        $replies_result = $replies_stmt->get_result();
        $replies = [];
        while ($row = $replies_result->fetch_assoc()) {
            $replies[] = $row;
        }
    }
}

// Фильтры
$filter_status = $_GET['status'] ?? 'all';
$filter_priority = $_GET['priority'] ?? 'all';
$filter_category = $_GET['category'] ?? 'all';

// Пагинация
$per_page_options = [25, 50, 100, 200];
$per_page = isset($_GET['per_page']) && in_array((int)$_GET['per_page'], $per_page_options) ? (int)$_GET['per_page'] : 25;
$tickets_page = isset($_GET['page']) && (int)$_GET['page'] > 0 ? (int)$_GET['page'] : 1;
$offset = ($tickets_page - 1) * $per_page;

// Формируем SQL запрос с фильтрами
$where_conditions = [];
$params = [];
$param_types = '';

if ($filter_status !== 'all') {
    $where_conditions[] = "t.status = ?";
    $params[] = $filter_status;
    $param_types .= 's';
}

if ($filter_priority !== 'all') {
    $where_conditions[] = "t.priority = ?";
    $params[] = $filter_priority;
    $param_types .= 's';
}

if ($filter_category !== 'all') {
    $where_conditions[] = "t.category = ?";
    $params[] = $filter_category;
    $param_types .= 's';
}

$where_sql = !empty($where_conditions) ? 'WHERE ' . implode(' AND ', $where_conditions) : '';

// Получаем статистику
$stats_query = "SELECT 
    COUNT(*) as total,
    SUM(CASE WHEN status = 'open' THEN 1 ELSE 0 END) as open_count,
    SUM(CASE WHEN status = 'answered' THEN 1 ELSE 0 END) as answered_count,
    SUM(CASE WHEN status = 'closed' THEN 1 ELSE 0 END) as closed_count,
    SUM(CASE WHEN admin_read = 0 THEN 1 ELSE 0 END) as unread_count
FROM tickets";
$stats_result = $conn->query($stats_query);
$stats = $stats_result->fetch_assoc();

// Подсчет общего количества тикетов с учетом фильтров
$count_query = "SELECT COUNT(*) as total FROM tickets t $where_sql";
if (!empty($params)) {
    $count_stmt = $conn->prepare($count_query);
    $count_stmt->bind_param($param_types, ...$params);
    $count_stmt->execute();
    $count_result = $count_stmt->get_result();
    $total_tickets = $count_result->fetch_assoc()['total'];
} else {
    $count_result = $conn->query($count_query);
    $total_tickets = $count_result->fetch_assoc()['total'];
}

$total_pages = ceil($total_tickets / $per_page);

// Получаем список тикетов с пагинацией
$tickets_query = "SELECT t.*, u.email as user_email FROM tickets t 
                  LEFT JOIN users u ON t.user_id = u.id 
                  $where_sql 
                  ORDER BY 
                    CASE WHEN t.admin_read = 0 THEN 0 ELSE 1 END,
                    FIELD(t.priority, 'urgent', 'high', 'normal', 'low'),
                    t.created_at DESC
                  LIMIT ? OFFSET ?";

if (!empty($params)) {
    $tickets_stmt = $conn->prepare($tickets_query);
    $all_params = array_merge($params, [$per_page, $offset]);
    $all_types = $param_types . 'ii';
    $tickets_stmt->bind_param($all_types, ...$all_params);
    $tickets_stmt->execute();
    $tickets_result = $tickets_stmt->get_result();
} else {
    $tickets_stmt = $conn->prepare($tickets_query);
    $tickets_stmt->bind_param('ii', $per_page, $offset);
    $tickets_stmt->execute();
    $tickets_result = $tickets_stmt->get_result();
}

$tickets = [];
while ($row = $tickets_result->fetch_assoc()) {
    $tickets[] = $row;
}

$pageTitle = 'Обращения в поддержку';
include_once __DIR__.'/includes/admin-layout-start.php';
?>

<style>
.ticket-card {
    transition: all 0.3s ease;
    border-left: 4px solid #dee2e6;
}
.ticket-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}
.ticket-card.unread {
    background: #fff8e1;
    border-left-color: #ffc107;
}
.ticket-card.priority-urgent {
    border-left-color: #dc3545;
}
.ticket-card.priority-high {
    border-left-color: #fd7e14;
}
.ticket-card.priority-normal {
    border-left-color: #007bff;
}
.ticket-card.priority-low {
    border-left-color: #6c757d;
}
.reply-box {
    background: #f8f9fa;
    border-left: 3px solid #007bff;
}
.reply-box.admin {
    background: #e7f3ff;
    border-left-color: #28a745;
}
.stat-card {
    border-left: 4px solid;
    transition: transform 0.3s ease;
}
.stat-card:hover {
    transform: translateY(-5px);
}
</style>

<?php if (isset($_SESSION['admin_success'])): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <i class="fas fa-check-circle me-2"></i>
        <?php echo htmlspecialchars($_SESSION['admin_success']); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php unset($_SESSION['admin_success']); ?>
<?php endif; ?>

<?php if ($viewing_ticket): ?>
    <!-- Просмотр и ответ на тикет -->
    <div class="row">
        <div class="col-12 mb-3">
            <a href="admin-tickets.php" class="btn btn-outline-primary">
                <i class="fas fa-arrow-left me-2"></i>Вернуться к списку
            </a>
        </div>
        
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h1 class="h4 mb-1">
                                <i class="fas fa-ticket-alt me-2"></i>
                                <?php echo htmlspecialchars($viewing_ticket['subject']); ?>
                            </h1>
                            <small>Тикет #<?php echo htmlspecialchars($viewing_ticket['ticket_number']); ?></small>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Исходное сообщение -->
                    <div class="reply-box p-3 rounded mb-3">
                        <div class="d-flex justify-content-between mb-2">
                            <strong>
                                <i class="fas fa-user me-2"></i>
                                <?php echo htmlspecialchars($viewing_ticket['user_email']); ?>
                            </strong>
                            <small class="text-muted">
                                <i class="far fa-clock me-1"></i>
                                <?php echo date('d.m.Y H:i', strtotime($viewing_ticket['created_at'])); ?>
                            </small>
                        </div>
                        <div><?php echo nl2br(htmlspecialchars($viewing_ticket['message'])); ?></div>
                    </div>
                    
                    <!-- Ответы -->
                    <?php if (!empty($replies)): ?>
                        <h6 class="mb-3"><i class="fas fa-comments me-2"></i>Переписка:</h6>
                        <?php foreach ($replies as $reply): ?>
                            <div class="reply-box <?php echo $reply['is_admin'] ? 'admin' : ''; ?> p-3 rounded mb-3">
                                <div class="d-flex justify-content-between mb-2">
                                    <strong>
                                        <?php if ($reply['is_admin']): ?>
                                            <i class="fas fa-user-shield me-2 text-success"></i>Администратор
                                        <?php else: ?>
                                            <i class="fas fa-user me-2"></i><?php echo htmlspecialchars($reply['user_email'] ?? 'Пользователь'); ?>
                                        <?php endif; ?>
                                    </strong>
                                    <small class="text-muted">
                                        <i class="far fa-clock me-1"></i>
                                        <?php echo date('d.m.Y H:i', strtotime($reply['created_at'])); ?>
                                    </small>
                                </div>
                                <div><?php echo nl2br(htmlspecialchars($reply['message'])); ?></div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    
                    <!-- Форма ответа -->
                    <?php if ($viewing_ticket['status'] !== 'closed'): ?>
                        <div class="mt-4">
                            <h6><i class="fas fa-reply me-2"></i>Ваш ответ:</h6>
                            <form method="post">
                                <input type="hidden" name="ticket_id" value="<?php echo $viewing_ticket['id']; ?>">
                                <div class="mb-3">
                                    <textarea name="reply_message" class="form-control" rows="5" required placeholder="Напишите ответ пользователю..."></textarea>
                                </div>
                                <button type="submit" name="reply_ticket" class="btn btn-success">
                                    <i class="fas fa-paper-plane me-2"></i>Отправить ответ
                                </button>
                            </form>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <!-- Информация о тикете -->
            <div class="card shadow-sm mb-3">
                <div class="card-header bg-info text-white">
                    <h6 class="mb-0"><i class="fas fa-info-circle me-2"></i>Информация</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <strong>Пользователь:</strong><br>
                        <?php echo htmlspecialchars($viewing_ticket['user_email']); ?>
                    </div>
                    
                    <div class="mb-3">
                        <strong>Категория:</strong><br>
                        <?php
                        $category_labels = [
                            'general' => 'Общие вопросы',
                            'technical' => 'Техническая проблема',
                            'payment' => 'Вопрос по оплате',
                            'bug' => 'Ошибка на сайте'
                        ];
                        echo $category_labels[$viewing_ticket['category']] ?? $viewing_ticket['category'];
                        ?>
                    </div>
                    
                    <div class="mb-3">
                        <strong>Статус:</strong><br>
                        <?php
                        $status_labels = [
                            'open' => '<span class="badge bg-success">Открыт</span>',
                            'answered' => '<span class="badge bg-info">Отвечен</span>',
                            'closed' => '<span class="badge bg-secondary">Закрыт</span>'
                        ];
                        echo $status_labels[$viewing_ticket['status']] ?? '';
                        ?>
                    </div>
                    
                    <div class="mb-3">
                        <strong>Приоритет:</strong>
                        <form method="post" class="mt-2">
                            <input type="hidden" name="ticket_id" value="<?php echo $viewing_ticket['id']; ?>">
                            <select name="priority" class="form-select form-select-sm" data-portfolio-submit>
                                <option value="low" <?php echo $viewing_ticket['priority'] === 'low' ? 'selected' : ''; ?>>Низкий</option>
                                <option value="normal" <?php echo $viewing_ticket['priority'] === 'normal' ? 'selected' : ''; ?>>Обычный</option>
                                <option value="high" <?php echo $viewing_ticket['priority'] === 'high' ? 'selected' : ''; ?>>Высокий</option>
                                <option value="urgent" <?php echo $viewing_ticket['priority'] === 'urgent' ? 'selected' : ''; ?>>Срочный</option>
                            </select>
                            <input type="hidden" name="change_priority" value="1">
                        </form>
                    </div>
                    
                    <div class="mb-3">
                        <strong>Создан:</strong><br>
                        <?php echo date('d.m.Y H:i', strtotime($viewing_ticket['created_at'])); ?>
                    </div>
                    
                    <?php if ($viewing_ticket['last_reply_at']): ?>
                        <div class="mb-3">
                            <strong>Последний ответ:</strong><br>
                            <?php echo date('d.m.Y H:i', strtotime($viewing_ticket['last_reply_at'])); ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Действия -->
            <div class="card shadow-sm">
                <div class="card-header bg-warning text-dark">
                    <h6 class="mb-0"><i class="fas fa-cog me-2"></i>Действия</h6>
                </div>
                <div class="card-body">
                    <?php if ($viewing_ticket['status'] !== 'closed'): ?>
                        <a href="admin-tickets.php?action=close&id=<?php echo $viewing_ticket['id']; ?>" 
                           class="btn btn-secondary w-100 mb-2">
                            <i class="fas fa-times-circle me-2"></i>Закрыть тикет
                        </a>
                    <?php else: ?>
                        <a href="admin-tickets.php?action=reopen&id=<?php echo $viewing_ticket['id']; ?>" 
                           class="btn btn-success w-100 mb-2">
                            <i class="fas fa-redo me-2"></i>Открыть тикет
                        </a>
                    <?php endif; ?>
                    
                    <a href="admin-tickets.php?action=delete&id=<?php echo $viewing_ticket['id']; ?>" 
                       class="btn btn-danger w-100">
                        <i class="fas fa-trash-alt me-2"></i>Удалить тикет
                    </a>
                </div>
            </div>
        </div>
    </div>
<?php else: ?>
    <!-- Список тикетов -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="mb-0">
                    <i class="fas fa-ticket-alt me-2"></i>
                    Обращения в поддержку
                </h1>
                <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#deleteAllTicketsModal">
                    <i class="fas fa-trash-alt me-2"></i>Удалить все обращения
                </button>
            </div>
        </div>
        
        <!-- Статистика -->
        <div class="col-md-3 mb-3">
            <div class="card stat-card h-100" style="border-left-color: #007bff;">
                <div class="card-body">
                    <h3 class="mb-0"><?php echo $stats['total']; ?></h3>
                    <small class="text-muted">Всего обращений</small>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card stat-card h-100" style="border-left-color: #28a745;">
                <div class="card-body">
                    <h3 class="mb-0"><?php echo $stats['open_count']; ?></h3>
                    <small class="text-muted">Открытых</small>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card stat-card h-100" style="border-left-color: #17a2b8;">
                <div class="card-body">
                    <h3 class="mb-0"><?php echo $stats['answered_count']; ?></h3>
                    <small class="text-muted">Отвеченных</small>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card stat-card h-100" style="border-left-color: #ffc107;">
                <div class="card-body">
                    <h3 class="mb-0"><?php echo $stats['unread_count']; ?></h3>
                    <small class="text-muted">Непрочитанных</small>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Фильтры и управление -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="get" class="row g-3" id="filterForm">
                <div class="col-md-3">
                    <label class="form-label">Статус</label>
                    <select name="status" class="form-select" data-portfolio-submit>
                        <option value="all" <?php echo $filter_status === 'all' ? 'selected' : ''; ?>>Все</option>
                        <option value="open" <?php echo $filter_status === 'open' ? 'selected' : ''; ?>>Открытые</option>
                        <option value="answered" <?php echo $filter_status === 'answered' ? 'selected' : ''; ?>>Отвеченные</option>
                        <option value="closed" <?php echo $filter_status === 'closed' ? 'selected' : ''; ?>>Закрытые</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Приоритет</label>
                    <select name="priority" class="form-select" data-portfolio-submit>
                        <option value="all" <?php echo $filter_priority === 'all' ? 'selected' : ''; ?>>Все</option>
                        <option value="urgent" <?php echo $filter_priority === 'urgent' ? 'selected' : ''; ?>>Срочные</option>
                        <option value="high" <?php echo $filter_priority === 'high' ? 'selected' : ''; ?>>Высокие</option>
                        <option value="normal" <?php echo $filter_priority === 'normal' ? 'selected' : ''; ?>>Обычные</option>
                        <option value="low" <?php echo $filter_priority === 'low' ? 'selected' : ''; ?>>Низкие</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Категория</label>
                    <select name="category" class="form-select" data-portfolio-submit>
                        <option value="all" <?php echo $filter_category === 'all' ? 'selected' : ''; ?>>Все</option>
                        <option value="general" <?php echo $filter_category === 'general' ? 'selected' : ''; ?>>Общие вопросы</option>
                        <option value="technical" <?php echo $filter_category === 'technical' ? 'selected' : ''; ?>>Технические</option>
                        <option value="payment" <?php echo $filter_category === 'payment' ? 'selected' : ''; ?>>Оплата</option>
                        <option value="bug" <?php echo $filter_category === 'bug' ? 'selected' : ''; ?>>Ошибки</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Обращений на странице</label>
                    <select name="per_page" class="form-select" data-portfolio-submit>
                        <option value="25" <?php echo $per_page === 25 ? 'selected' : ''; ?>>25</option>
                        <option value="50" <?php echo $per_page === 50 ? 'selected' : ''; ?>>50</option>
                        <option value="100" <?php echo $per_page === 100 ? 'selected' : ''; ?>>100</option>
                        <option value="200" <?php echo $per_page === 200 ? 'selected' : ''; ?>>200</option>
                    </select>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Информация о пагинации -->
    <?php if ($total_tickets > 0): ?>
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <small class="text-muted">
                    Показаны обращения <?php echo $offset + 1; ?>-<?php echo min($offset + $per_page, $total_tickets); ?> из <?php echo $total_tickets; ?>
                </small>
            </div>
        </div>
    <?php endif; ?>
    
    <!-- Список тикетов -->
    <?php if (empty($tickets)): ?>
        <div class="alert alert-info">
            <i class="fas fa-info-circle me-2"></i>
            Нет обращений, соответствующих выбранным фильтрам.
        </div>
    <?php else: ?>
        <?php foreach ($tickets as $ticket): ?>
            <div class="card ticket-card priority-<?php echo $ticket['priority']; ?> <?php echo $ticket['admin_read'] == 0 ? 'unread' : ''; ?> mb-3">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div class="flex-grow-1">
                            <?php if ($ticket['admin_read'] == 0): ?>
                                <span class="badge bg-warning text-dark mb-2">
                                    <i class="fas fa-star me-1"></i>НОВЫЙ
                                </span>
                            <?php endif; ?>
                            
                            <h5 class="mb-2">
                                <a href="admin-tickets.php?view=<?php echo $ticket['id']; ?>" class="text-decoration-none">
                                    <?php echo htmlspecialchars($ticket['subject']); ?>
                                </a>
                            </h5>
                            
                            <p class="text-muted mb-2">
                                <?php echo mb_substr(htmlspecialchars($ticket['message']), 0, 150) . '...'; ?>
                            </p>
                            
                            <div class="d-flex gap-2 flex-wrap align-items-center">
                                <span class="badge bg-secondary">
                                    #<?php echo htmlspecialchars($ticket['ticket_number']); ?>
                                </span>
                                
                                <span class="badge bg-dark">
                                    <i class="fas fa-user me-1"></i><?php echo htmlspecialchars($ticket['user_email']); ?>
                                </span>
                                
                                <?php
                                $category_labels = [
                                    'general' => 'Общие',
                                    'technical' => 'Технические',
                                    'payment' => 'Оплата',
                                    'bug' => 'Ошибка'
                                ];
                                ?>
                                <span class="badge bg-info">
                                    <?php echo $category_labels[$ticket['category']] ?? $ticket['category']; ?>
                                </span>
                                
                                <?php
                                $priority_colors = [
                                    'low' => 'secondary',
                                    'normal' => 'primary',
                                    'high' => 'warning',
                                    'urgent' => 'danger'
                                ];
                                $priority_labels = [
                                    'low' => 'Низкий',
                                    'normal' => 'Обычный',
                                    'high' => 'Высокий',
                                    'urgent' => 'СРОЧНЫЙ'
                                ];
                                ?>
                                <span class="badge bg-<?php echo $priority_colors[$ticket['priority']] ?? 'secondary'; ?>">
                                    <?php echo $priority_labels[$ticket['priority']] ?? $ticket['priority']; ?>
                                </span>
                                
                                <?php
                                $status_labels = [
                                    'open' => '<span class="badge bg-success">Открыт</span>',
                                    'answered' => '<span class="badge bg-primary">Отвечен</span>',
                                    'closed' => '<span class="badge bg-secondary">Закрыт</span>'
                                ];
                                echo $status_labels[$ticket['status']] ?? '';
                                ?>
                                
                                <small class="text-muted">
                                    <i class="far fa-clock me-1"></i>
                                    <?php echo date('d.m.Y H:i', strtotime($ticket['created_at'])); ?>
                                </small>
                            </div>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="admin-tickets.php?view=<?php echo $ticket['id']; ?>" class="btn btn-sm btn-primary">
                                <i class="fas fa-eye me-1"></i>Открыть
                            </a>
                            <a href="admin-tickets.php?action=delete&id=<?php echo $ticket['id']; ?>" 
                               class="btn btn-sm btn-danger">
                                <i class="fas fa-trash-alt"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
        
        <!-- Пагинация -->
        <?php if ($total_pages > 1): ?>
            <nav aria-label="Навигация по страницам" class="mt-4">
                <ul class="pagination justify-content-center">
                    <!-- Первая страница -->
                    <?php if ($tickets_page > 1): ?>
                        <li class="page-item">
                            <a class="page-link" href="?page=1&per_page=<?php echo $per_page; ?>&status=<?php echo $filter_status; ?>&priority=<?php echo $filter_priority; ?>&category=<?php echo $filter_category; ?>" aria-label="Первая">
                                <span aria-hidden="true">&laquo;&laquo;</span>
                            </a>
                        </li>
                        <li class="page-item">
                            <a class="page-link" href="?page=<?php echo $tickets_page - 1; ?>&per_page=<?php echo $per_page; ?>&status=<?php echo $filter_status; ?>&priority=<?php echo $filter_priority; ?>&category=<?php echo $filter_category; ?>" aria-label="Предыдущая">
                                <span aria-hidden="true">&laquo;</span>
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
                    $start_page = max(1, $tickets_page - 2);
                    $end_page = min($total_pages, $tickets_page + 2);
                    
                    if ($start_page > 1): ?>
                        <li class="page-item disabled"><span class="page-link">...</span></li>
                    <?php endif;
                    
                    for ($i = $start_page; $i <= $end_page; $i++): ?>
                        <li class="page-item <?php echo $i === $tickets_page ? 'active' : ''; ?>">
                            <a class="page-link" href="?page=<?php echo $i; ?>&per_page=<?php echo $per_page; ?>&status=<?php echo $filter_status; ?>&priority=<?php echo $filter_priority; ?>&category=<?php echo $filter_category; ?>">
                                <?php echo $i; ?>
                            </a>
                        </li>
                    <?php endfor;
                    
                    if ($end_page < $total_pages): ?>
                        <li class="page-item disabled"><span class="page-link">...</span></li>
                    <?php endif; ?>
                    
                    <!-- Последняя страница -->
                    <?php if ($tickets_page < $total_pages): ?>
                        <li class="page-item">
                            <a class="page-link" href="?page=<?php echo $tickets_page + 1; ?>&per_page=<?php echo $per_page; ?>&status=<?php echo $filter_status; ?>&priority=<?php echo $filter_priority; ?>&category=<?php echo $filter_category; ?>" aria-label="Следующая">
                                <span aria-hidden="true">&raquo;</span>
                            </a>
                        </li>
                        <li class="page-item">
                            <a class="page-link" href="?page=<?php echo $total_pages; ?>&per_page=<?php echo $per_page; ?>&status=<?php echo $filter_status; ?>&priority=<?php echo $filter_priority; ?>&category=<?php echo $filter_category; ?>" aria-label="Последняя">
                                <span aria-hidden="true">&raquo;&raquo;</span>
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
<?php endif; ?>

<!-- Модальное окно удаления всех тикетов -->
<div class="modal fade" id="deleteAllTicketsModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="post">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title">
                        <i class="fas fa-exclamation-triangle me-2"></i>Удаление тикетов
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        <strong>ВНИМАНИЕ!</strong> Это действие необратимо. Удаленные тикеты и все ответы к ним восстановить невозможно!
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label"><strong>Выберите что удалить:</strong></label>
                        
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="delete_type" id="delete_all" value="all">
                            <label class="form-check-label" for="delete_all">
                                <strong class="text-danger">Удалить ВСЕ тикеты</strong>
                                <br><small class="text-muted">Будут удалены все тикеты и все ответы</small>
                            </label>
                        </div>
                        
                        <div class="form-check mt-3">
                            <input class="form-check-input" type="radio" name="delete_type" id="delete_closed" value="closed" checked>
                            <label class="form-check-label" for="delete_closed">
                                <strong>Удалить только закрытые тикеты</strong>
                                <br><small class="text-muted">Будут удалены тикеты со статусом "Закрыт"</small>
                            </label>
                        </div>
                        
                        <div class="form-check mt-3">
                            <input class="form-check-input" type="radio" name="delete_type" id="delete_old" value="older_than">
                            <label class="form-check-label" for="delete_old">
                                <strong>Удалить тикеты старше N дней</strong>
                            </label>
                        </div>
                        <div class="input-group mt-2 ms-4">
                            <input type="number" name="days" class="form-control" value="30" min="1" max="365">
                            <span class="input-group-text">дней</span>
                        </div>
                    </div>
                    
                    <div class="alert alert-info mb-0">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Текущая статистика:</strong><br>
                        Всего обращений: <strong><?php echo $stats['total']; ?></strong><br>
                        Открытых: <strong><?php echo $stats['open_count']; ?></strong><br>
                        Закрытых: <strong><?php echo $stats['closed_count']; ?></strong>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i>Отмена
                    </button>
                    <button type="submit" name="delete_all_tickets" class="btn btn-danger">
                        <i class="fas fa-trash-alt me-2"></i>Удалить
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


