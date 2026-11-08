<?php
require_once __DIR__.'/includes/config.php';
require_once __DIR__.'/includes/config.php';
require_once __DIR__.'/includes/functions.php';

$pageTitle = 'Управление пользователями';

$success = '';
$error = '';

$conn = connectDB();

// Обработка действий
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action'])) {
        $action = $_POST['action'];
        $user_id = (int)$_POST['user_id'];
        
        // Проверка - нельзя удалять/блокировать себя
        if ($user_id == $_SESSION['user_id'] && in_array($action, ['delete', 'block'])) {
            $error = 'Вы не можете удалить или заблокировать свой аккаунт!';
        } else {
            switch ($action) {
                case 'delete':
                    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
                    $stmt->bind_param("i", $user_id);
                    if ($stmt->execute()) {
                        $success = 'Пользователь успешно удален!';
                    }
                    break;
                    
                case 'block':
                    $stmt = $conn->prepare("UPDATE users SET status = 'blocked' WHERE id = ?");
                    $stmt->bind_param("i", $user_id);
                    if ($stmt->execute()) {
                        $success = 'Пользователь заблокирован!';
                    }
                    break;
                    
                case 'unblock':
                    $stmt = $conn->prepare("UPDATE users SET status = 'active' WHERE id = ?");
                    $stmt->bind_param("i", $user_id);
                    if ($stmt->execute()) {
                        $success = 'Пользователь разблокирован!';
                    }
                    break;
                    
                case 'edit':
                    $email = $_POST['email'];
                    $role = $_POST['role'];
                    $status = $_POST['status'];
                    $password = $_POST['password'];
                    
                    if (!empty($password)) {
                        $password_hash = password_hash($password, PASSWORD_DEFAULT);
                        $stmt = $conn->prepare("UPDATE users SET email = ?, role = ?, status = ?, password = ? WHERE id = ?");
                        $stmt->bind_param("ssssi", $email, $role, $status, $password_hash, $user_id);
                    } else {
                        $stmt = $conn->prepare("UPDATE users SET email = ?, role = ?, status = ? WHERE id = ?");
                        $stmt->bind_param("sssi", $email, $role, $status, $user_id);
                    }
                    
                    if ($stmt->execute()) {
                        $success = 'Пользователь успешно обновлен!';
                    }
                    break;
            }
        }
    }
}

// Получение всех пользователей с дополнительной информацией
$users_query = "
    SELECT 
        u.*,
        COUNT(r.id) as reports_count,
        (SELECT COUNT(*) FROM auth_logs WHERE user_id = u.id) as auth_count
    FROM users u
    LEFT JOIN reports r ON u.id = r.user_id
    GROUP BY u.id
    ORDER BY u.created_at DESC
";
$users_result = $conn->query($users_query);

// Статистика
$total = $conn->query("SELECT COUNT(*) as count FROM users")->fetch_assoc()['count'];
$active = $conn->query("SELECT COUNT(*) as count FROM users WHERE status = 'active'")->fetch_assoc()['count'];
$blocked = $conn->query("SELECT COUNT(*) as count FROM users WHERE status = 'blocked'")->fetch_assoc()['count'];


// НЕ закрываем $conn здесь - он нужен для admin-layout-start.php
require_once __DIR__.'/includes/admin-layout-start.php';

?>

<!-- Breadcrumb -->
<div class="admin-breadcrumb">
    <ul>
        <li><a href="admin-dashboard.php"><i class="fas fa-home"></i> Главная</a></li>
        <li>Управление пользователями</li>
    </ul>
</div>

<!-- Page Header -->
<div class="page-header">
    <h1><i class="fas fa-users-cog me-3"></i>Управление пользователями</h1>
    <p>Просмотр, редактирование и управление учетными записями пользователей</p>
</div>

<?php if ($success): ?>
    <div class="alert alert-success">
        <i class="fas fa-check-circle me-2"></i><?php echo htmlspecialchars($success); ?>
    </div>
<?php endif; ?>

<?php if ($error): ?>
    <div class="alert alert-danger">
        <i class="fas fa-exclamation-circle me-2"></i><?php echo htmlspecialchars($error); ?>
    </div>
<?php endif; ?>

<!-- Stats Mini -->
<div class="stats-grid">
    <div class="stat-box">
        <div class="stat-icon">
            <i class="fas fa-users"></i>
        </div>
        <div class="stat-content">
            <div class="stat-label">Всего</div>
            <div class="stat-value"><?php echo $total; ?></div>
        </div>
    </div>
    
    <div class="stat-box">
        <div class="stat-icon" style="background: #28a745;">
            <i class="fas fa-check-circle"></i>
        </div>
        <div class="stat-content">
            <div class="stat-label">Активных</div>
            <div class="stat-value"><?php echo $active; ?></div>
        </div>
    </div>
    
    <div class="stat-box">
        <div class="stat-icon" style="background: #dc3545;">
            <i class="fas fa-ban"></i>
        </div>
        <div class="stat-content">
            <div class="stat-label">Заблокированных</div>
            <div class="stat-value"><?php echo $blocked; ?></div>
        </div>
    </div>
</div>

<!-- Users Table -->
<div class="data-table-wrapper">
    <div class="data-table-header">
        <h3><i class="fas fa-list me-2"></i>Список пользователей</h3>
        <div class="data-table-tools">
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" placeholder="Поиск по клиентам" class="search-input">
            </div>
        </div>
    </div>
    
    <table class="data-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Email</th>
                <th>Роль</th>
                <th>Статус</th>
                <th>Отчетов</th>
                <th>Входов</th>
                <th>Последний вход</th>
                <th>Регистрация</th>
                <th style="text-align: center;">Действия</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($user = $users_result->fetch_assoc()): ?>
            <tr <?php echo $user['id'] == $_SESSION['user_id'] ? 'style="background: #e8f5e9;"' : ''; ?>>
                <td><strong>#<?php echo $user['id']; ?></strong></td>
                <td>
                    <?php echo htmlspecialchars($user['email']); ?>
                    <?php if ($user['id'] == $_SESSION['user_id']): ?>
                        <span class="badge" style="background: #187242; color: white; font-size: 0.7rem; margin-left: 5px;">ВЫ</span>
                    <?php endif; ?>
                </td>
                <td>
                    <span class="badge <?php echo $user['role'] == 'admin' ? 'badge-admin' : 'badge-user'; ?>">
                        <?php echo $user['role'] == 'admin' ? 'Администратор' : 'Пользователь'; ?>
                    </span>
                </td>
                <td>
                    <?php if ($user['status'] == 'active'): ?>
                        <span class="badge" style="background: #187242; color: white;">Активен</span>
                    <?php else: ?>
                        <span class="badge" style="background: #dc3545; color: white;">Заблокирован</span>
                    <?php endif; ?>
                </td>
                <td>
                    <span class="badge" style="background: #1d5ed9; color: white;">
                        <i class="fas fa-file-alt me-1"></i><?php echo $user['reports_count']; ?>
                    </span>
                </td>
                <td>
                    <span class="badge" style="background: #7045c2; color: white;">
                        <i class="fas fa-sign-in-alt me-1"></i><?php echo $user['auth_count']; ?>
                    </span>
                </td>
                <td>
                    <?php if ($user['last_login']): ?>
                        <small><?php echo date('d.m.Y H:i', strtotime($user['last_login'])); ?></small>
                    <?php else: ?>
                        <small class="text-muted">Никогда</small>
                    <?php endif; ?>
                </td>
                <td><small><?php echo date('d.m.Y H:i', strtotime($user['created_at'])); ?></small></td>
                <td>
                    <div class="action-buttons" style="justify-content: center;">
                        <button type="button" class="btn-icon btn-icon-edit" title="Карточка клиента" aria-label="Открыть карточку клиента" data-pf-user="<?=sanitize(json_encode(['id'=>$user['id'],'email'=>$user['email'],'role'=>$user['role'],'status'=>$user['status']],JSON_UNESCAPED_UNICODE|JSON_HEX_TAG))?>">
                            <i class="fas fa-edit"></i>
                        </button>
                        
                        <?php if ($user['status'] == 'active'): ?>
                            <form method="POST" style="display: inline;">
                                <input type="hidden" name="action" value="block">
                                <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                <button type="submit" class="btn-icon btn-icon-block" title="Заблокировать" <?php echo $user['id'] == $_SESSION['user_id'] ? 'disabled' : ''; ?>>
                                    <i class="fas fa-ban"></i>
                                </button>
                            </form>
                        <?php else: ?>
                            <form method="POST" style="display: inline;">
                                <input type="hidden" name="action" value="unblock">
                                <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                <button type="submit" class="btn-icon btn-icon-unblock" title="Разблокировать">
                                    <i class="fas fa-check"></i>
                                </button>
                            </form>
                        <?php endif; ?>
                        
                        <form method="POST" style="display: inline;">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                            <button type="submit" class="btn-icon btn-icon-delete" title="Удалить" <?php echo $user['id'] == $_SESSION['user_id'] ? 'disabled' : ''; ?>>
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<!-- Edit User Modal -->
<div id="editModal" class="modal pf-user-modal" role="dialog" aria-modal="true" aria-labelledby="pf-user-modal-title" tabindex="-1">
    <div class="modal-content">
        <div class="modal-header">
            <h3 id="pf-user-modal-title"><i class="fas fa-user-edit me-2"></i>Карточка клиента</h3>
            <button type="button" class="close" data-pf-close-user aria-label="Закрыть">&times;</button>
        </div>
        <form method="POST">
            <div class="modal-body">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="user_id" id="edit_user_id">
                
                <div class="form-group">
                    <label class="form-label">Электронная почта</label>
                    <input type="email" name="email" id="edit_email" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Пароль</label>
                    <input type="password" name="password" id="edit_password" class="form-control" placeholder="Оставьте пустым, чтобы не менять">
                    <small class="form-text">Введите новый пароль только если хотите его изменить</small>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Роль</label>
                    <select name="role" id="edit_role" class="form-select">
                        <option value="user">Пользователь</option>
                        <option value="admin">Администратор</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Статус</label>
                    <select name="status" id="edit_status" class="form-select">
                        <option value="active">Активен</option>
                        <option value="blocked">Заблокирован</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-pf-close-user>Закрыть</button>
                <button type="submit" class="btn btn-primary">Сохранить изменения</button>
            </div>
        </form>
    </div>
</div>



<?php require_once __DIR__.'/includes/admin-layout-end.php'; ?>
