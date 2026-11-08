<?php
require_once __DIR__.'/includes/config.php';
/**
 * Система тикетов поддержки
 * Пользователи могут создавать тикеты и просматривать историю обращений
 */

require_once __DIR__.'/includes/config.php';
require_once __DIR__.'/includes/functions.php';

if (session_status() === PHP_SESSION_NONE) {
    if (session_status() === PHP_SESSION_NONE) session_start();
}

// Проверяем авторизацию
if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
    redirect('login.php?redirect=support.php');
}

$user_id = $_SESSION['user_id'];
$conn = connectDB();

// Обработка создания нового тикета
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_ticket'])) {
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');
    $category = $_POST['category'] ?? 'general';
    
    $errors = [];
    
    if (empty($subject)) {
        $errors[] = 'Укажите тему обращения';
    }
    if (empty($message)) {
        $errors[] = 'Напишите сообщение';
    }
    
    if (empty($errors)) {
        // Генерируем номер тикета
        $ticket_number = 'TKT' . date('Ymd') . rand(1000, 9999);
        
        $stmt = $conn->prepare("INSERT INTO tickets (ticket_number, user_id, subject, message, category, status, priority) VALUES (?, ?, ?, ?, ?, 'open', 'normal')");
        $stmt->bind_param("sisss", $ticket_number, $user_id, $subject, $message, $category);
        
        if ($stmt->execute()) {
            $_SESSION['success_message'] = 'Ваше обращение отправлено! Номер тикета: ' . $ticket_number;
            redirect('support.php');
        } else {
            $errors[] = 'Ошибка при создании тикета. Попробуйте позже.';
        }
    }
}

// Обработка добавления ответа
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_reply'])) {
    $ticket_id = intval($_POST['ticket_id'] ?? 0);
    $reply_message = trim($_POST['reply_message'] ?? '');
    
    if ($ticket_id > 0 && !empty($reply_message)) {
        // Проверяем, что тикет принадлежит пользователю
        $check_stmt = $conn->prepare("SELECT id FROM tickets WHERE id = ? AND user_id = ?");
        $check_stmt->bind_param("ii", $ticket_id, $user_id);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();
        
        if ($check_result->num_rows > 0) {
            // Добавляем ответ
            $reply_stmt = $conn->prepare("INSERT INTO ticket_replies (ticket_id, user_id, message, is_admin) VALUES (?, ?, ?, 0)");
            $reply_stmt->bind_param("iis", $ticket_id, $user_id, $reply_message);
            $reply_stmt->execute();
            
            // Обновляем тикет
            $update_stmt = $conn->prepare("UPDATE tickets SET last_reply_at = NOW(), admin_read = 0, user_read = 1, status = 'open' WHERE id = ?");
            $update_stmt->bind_param("i", $ticket_id);
            $update_stmt->execute();
            
            $_SESSION['success_message'] = 'Ответ добавлен';
            redirect('support.php?view=' . $ticket_id);
        }
    }
}

// Просмотр конкретного тикета
$viewing_ticket = null;
if (isset($_GET['view'])) {
    $ticket_id = intval($_GET['view']);
    $stmt = $conn->prepare("SELECT * FROM tickets WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $ticket_id, $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $viewing_ticket = $result->fetch_assoc();
    if(!$viewing_ticket) portfolio_error(404,'Демонстрационное обращение не найдено.');
    
    if ($viewing_ticket) {
        // Отмечаем как прочитанное пользователем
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

// Получаем список тикетов пользователя
$tickets_stmt = $conn->prepare("SELECT * FROM tickets WHERE user_id = ? ORDER BY created_at DESC");
$tickets_stmt->bind_param("i", $user_id);
$tickets_stmt->execute();
$tickets_result = $tickets_stmt->get_result();
$tickets = [];
while ($row = $tickets_result->fetch_assoc()) {
    $tickets[] = $row;
}

$pageTitle = 'Обратная связь';
include_once __DIR__.'/includes/header.php';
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
.ticket-card.status-open {
    border-left-color: #28a745;
}
.ticket-card.status-answered {
    border-left-color: #007bff;
}
.ticket-card.status-closed {
    border-left-color: #6c757d;
}
.ticket-badge-new {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    animation: pulse 2s infinite;
}
@keyframes pulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.7; }
}
.reply-box {
    background: #f8f9fa;
    border-left: 3px solid #007bff;
}
.reply-box.admin {
    background: #e7f3ff;
    border-left-color: #28a745;
}
.category-badge {
    font-size: 0.75rem;
    padding: 0.25rem 0.5rem;
}
</style>

<?php if (isset($_SESSION['success_message'])): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <i class="fas fa-check-circle me-2"></i>
        <?php echo htmlspecialchars($_SESSION['success_message']); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php unset($_SESSION['success_message']); ?>
<?php endif; ?>

<?php if (isset($errors) && !empty($errors)): ?>
    <div class="alert alert-danger alert-dismissible fade show">
        <i class="fas fa-exclamation-triangle me-2"></i>
        <ul class="mb-0">
            <?php foreach ($errors as $error): ?>
                <li><?php echo htmlspecialchars($error); ?></li>
            <?php endforeach; ?>
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if ($viewing_ticket): ?>
    <!-- Просмотр тикета -->
    <div class="row">
        <div class="col-12 mb-3">
            <a href="support.php" class="btn btn-outline-primary">
                <i class="fas fa-arrow-left me-2"></i>Вернуться к списку
            </a>
        </div>
        
        <div class="col-12">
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
                        <div class="text-end">
                            <?php
                            $status_labels = [
                                'open' => '<span class="badge bg-success">Открыт</span>',
                                'answered' => '<span class="badge bg-info">Отвечен</span>',
                                'closed' => '<span class="badge bg-secondary">Закрыт</span>'
                            ];
                            echo $status_labels[$viewing_ticket['status']] ?? '';
                            ?>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Исходное сообщение -->
                    <div class="reply-box p-3 rounded mb-3">
                        <div class="d-flex justify-content-between mb-2">
                            <strong><i class="fas fa-user me-2"></i>Вы</strong>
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
                                            <i class="fas fa-user me-2"></i>Вы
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
                            <h6><i class="fas fa-reply me-2"></i>Добавить ответ:</h6>
                            <form method="post">
                                <input type="hidden" name="ticket_id" value="<?php echo $viewing_ticket['id']; ?>">
                                <div class="mb-3">
                                    <textarea name="reply_message" class="form-control" rows="4" required placeholder="Напишите ваш ответ..."></textarea>
                                </div>
                                <button type="submit" name="add_reply" class="btn btn-primary">
                                    <i class="fas fa-paper-plane me-2"></i>Отправить ответ
                                </button>
                            </form>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            Этот тикет закрыт. Если у вас есть дополнительные вопросы, создайте новый тикет.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
<?php else: ?>
    <!-- Список тикетов и форма создания -->
    <div class="row">
        <div class="col-lg-8">
            <h1 class="mb-4">
                <i class="fas fa-headset me-2"></i>
                Мои обращения
            </h1>
            
            <?php if (empty($tickets)): ?>
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>
                    У вас пока нет обращений. Создайте новый тикет, если у вас есть вопросы или проблемы.
                </div>
            <?php else: ?>
                <?php foreach ($tickets as $ticket): ?>
                    <div class="card ticket-card status-<?php echo $ticket['status']; ?> mb-3">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start">
                                <div class="flex-grow-1">
                                    <h5 class="mb-2">
                                        <a href="support.php?view=<?php echo $ticket['id']; ?>" class="text-decoration-none">
                                            <?php echo htmlspecialchars($ticket['subject']); ?>
                                        </a>
                                        <?php if ($ticket['user_read'] == 0): ?>
                                            <span class="badge ticket-badge-new ms-2">
                                                <i class="fas fa-star me-1"></i>Новый ответ
                                            </span>
                                        <?php endif; ?>
                                    </h5>
                                    <p class="text-muted mb-2">
                                        <?php echo mb_substr(htmlspecialchars($ticket['message']), 0, 100) . '...'; ?>
                                    </p>
                                    <div class="d-flex gap-2 flex-wrap">
                                        <span class="badge bg-secondary">
                                            #<?php echo htmlspecialchars($ticket['ticket_number']); ?>
                                        </span>
                                        <?php
                                        $category_labels = [
                                            'general' => 'Общие вопросы',
                                            'technical' => 'Техническая проблема',
                                            'payment' => 'Вопрос по оплате',
                                            'bug' => 'Ошибка на сайте'
                                        ];
                                        ?>
                                        <span class="badge category-badge bg-info">
                                            <?php echo $category_labels[$ticket['category']] ?? $ticket['category']; ?>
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
                                <div>
                                    <a href="support.php?view=<?php echo $ticket['id']; ?>" class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye me-1"></i>Открыть
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        
        <div class="col-lg-4">
            <div class="card shadow-sm sticky-top" style="top: 20px;">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-plus-circle me-2"></i>
                        Новое обращение
                    </h5>
                </div>
                <div class="card-body">
                    <form method="post">
                        <div class="mb-3">
                            <label class="form-label">Категория обращения</label>
                            <select name="category" class="form-select" required>
                                <option value="general">Общие вопросы</option>
                                <option value="technical">Техническая проблема</option>
                                <option value="payment">Вопрос по оплате</option>
                                <option value="bug">Ошибка на сайте</option>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Тема обращения</label>
                            <input type="text" name="subject" class="form-control" required maxlength="255" placeholder="Кратко опишите проблему">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Подробное описание</label>
                            <textarea name="message" class="form-control" rows="6" required placeholder="Опишите вашу проблему или вопрос подробно..."></textarea>
                            <small class="text-muted">Чем подробнее вы опишете проблему, тем быстрее мы сможем помочь.</small>
                        </div>
                        
                        <button type="submit" name="create_ticket" class="btn btn-primary w-100">
                            <i class="fas fa-paper-plane me-2"></i>
                            Отправить обращение
                        </button>
                    </form>
                </div>
                <div class="card-footer bg-light">
                    <small class="text-muted">
                        <i class="fas fa-info-circle me-1"></i>
                        Обычно мы отвечаем в течение 24 часов
                    </small>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<?php
$conn->close();
include_once __DIR__.'/includes/footer.php';
?>


