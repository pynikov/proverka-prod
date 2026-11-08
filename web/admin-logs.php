<?php
require_once __DIR__.'/includes/config.php';
require_once __DIR__.'/includes/config.php';
require_once __DIR__.'/includes/functions.php';

$pageTitle = 'Журнал регистраций';

$conn = connectDB();

// Статистика
$today = $conn->query("SELECT COUNT(*) as count FROM users WHERE DATE(created_at) = CURDATE()")->fetch_assoc()['count'];
$week = $conn->query("SELECT COUNT(*) as count FROM users WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)")->fetch_assoc()['count'];
$month = $conn->query("SELECT COUNT(*) as count FROM users WHERE created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)")->fetch_assoc()['count'];
$total = $conn->query("SELECT COUNT(*) as count FROM users")->fetch_assoc()['count'];

// Получение всех пользователей
$logs_query = "SELECT id, email, role, status, created_at FROM users ORDER BY created_at DESC";
$logs_result = $conn->query($logs_query);

// НЕ закрываем $conn здесь - он нужен для admin-layout-start.php
require_once __DIR__.'/includes/admin-layout-start.php';

?>

<!-- Breadcrumb -->
<div class="admin-breadcrumb">
    <ul>
        <li><a href="admin-dashboard.php"><i class="fas fa-home"></i> Главная</a></li>
        <li>Журнал регистраций</li>
    </ul>
</div>

<!-- Page Header -->
<div class="page-header">
    <h1><i class="fas fa-history me-3"></i>Журнал регистраций</h1>
    <p>История регистрации пользователей в системе с детальной статистикой</p>
</div>

<!-- Stats Grid -->
<div class="stats-grid">
    <div class="stat-box">
        <div class="stat-icon" style="background: #28a745;">
            <i class="fas fa-calendar-day"></i>
        </div>
        <div class="stat-content">
            <div class="stat-label">Сегодня</div>
            <div class="stat-value"><?php echo $today; ?></div>
            <div class="stat-change">регистраций</div>
        </div>
    </div>
    
    <div class="stat-box">
        <div class="stat-icon" style="background: #17a2b8;">
            <i class="fas fa-calendar-week"></i>
        </div>
        <div class="stat-content">
            <div class="stat-label">За неделю</div>
            <div class="stat-value"><?php echo $week; ?></div>
            <div class="stat-change">регистраций</div>
        </div>
    </div>
    
    <div class="stat-box">
        <div class="stat-icon" style="background: #ffc107; color: #1a1a1a;">
            <i class="fas fa-calendar-alt"></i>
        </div>
        <div class="stat-content">
            <div class="stat-label">За месяц</div>
            <div class="stat-value"><?php echo $month; ?></div>
            <div class="stat-change">регистраций</div>
        </div>
    </div>
    
    <div class="stat-box">
        <div class="stat-icon">
            <i class="fas fa-infinity"></i>
        </div>
        <div class="stat-content">
            <div class="stat-label">Всего</div>
            <div class="stat-value"><?php echo $total; ?></div>
            <div class="stat-change">за все время</div>
        </div>
    </div>
</div>

<!-- Tabs -->
<div class="admin-tabs">
    <ul class="admin-tabs-nav">
        <li><a href="#" class="admin-tab-link active" data-tab="tab-all">
            <i class="fas fa-list me-2"></i>Все регистрации
        </a></li>
        <li><a href="#" class="admin-tab-link" data-tab="tab-today">
            <i class="fas fa-calendar-day me-2"></i>Сегодня
        </a></li>
        <li><a href="#" class="admin-tab-link" data-tab="tab-week">
            <i class="fas fa-calendar-week me-2"></i>Неделя
        </a></li>
        <li><a href="#" class="admin-tab-link" data-tab="tab-month">
            <i class="fas fa-calendar-alt me-2"></i>Месяц
        </a></li>
    </ul>
    
    <!-- Tab: All -->
    <div id="tab-all" class="admin-tab-content active">
        <div class="data-table-wrapper">
            <div class="data-table-header">
                <h3><i class="fas fa-list me-2"></i>Все регистрации (<?php echo $total; ?>)</h3>
                <div class="data-table-tools">
                    <div class="search-box">
                        <i class="fas fa-search"></i>
                        <input type="text" placeholder="Поиск..." class="search-input-all">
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
                        <th>Дата регистрации</th>
                    </tr>
                </thead>
                <tbody class="table-all">
                    <?php 
                    $logs_result->data_seek(0);
                    while ($log = $logs_result->fetch_assoc()): 
                    ?>
                    <tr>
                        <td><strong>#<?php echo $log['id']; ?></strong></td>
                        <td><?php echo htmlspecialchars($log['email']); ?></td>
                        <td>
                            <span class="badge <?php echo $log['role'] == 'admin' ? 'badge-admin' : 'badge-user'; ?>">
                                <?php echo $log['role'] == 'admin' ? 'Администратор' : 'Пользователь'; ?>
                            </span>
                        </td>
                        <td>
                            <?php if ($log['status'] == 'active'): ?>
                                <span class="badge" style="background: #28a745; color: white;">Активен</span>
                            <?php else: ?>
                                <span class="badge" style="background: #dc3545; color: white;">Заблокирован</span>
                            <?php endif; ?>
                        </td>
                        <td><?php echo date('d.m.Y H:i', strtotime($log['created_at'])); ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- Tab: Today -->
    <div id="tab-today" class="admin-tab-content">
        <div class="data-table-wrapper">
            <div class="data-table-header">
                <h3><i class="fas fa-calendar-day me-2"></i>Сегодняшние регистрации (<?php echo $today; ?>)</h3>
            </div>
            
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Email</th>
                        <th>Роль</th>
                        <th>Статус</th>
                        <th>Время</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $logs_result->data_seek(0);
                    while ($log = $logs_result->fetch_assoc()): 
                        if (date('Y-m-d', strtotime($log['created_at'])) == date('Y-m-d')):
                    ?>
                    <tr>
                        <td><strong>#<?php echo $log['id']; ?></strong></td>
                        <td>
                            <?php echo htmlspecialchars($log['email']); ?>
                            <span class="badge" style="background: #28a745; color: white; font-size: 0.7rem; margin-left: 5px;">НОВЫЙ</span>
                        </td>
                        <td>
                            <span class="badge <?php echo $log['role'] == 'admin' ? 'badge-admin' : 'badge-user'; ?>">
                                <?php echo $log['role'] == 'admin' ? 'Администратор' : 'Пользователь'; ?>
                            </span>
                        </td>
                        <td>
                            <?php if ($log['status'] == 'active'): ?>
                                <span class="badge" style="background: #28a745; color: white;">Активен</span>
                            <?php else: ?>
                                <span class="badge" style="background: #dc3545; color: white;">Заблокирован</span>
                            <?php endif; ?>
                        </td>
                        <td><?php echo date('H:i', strtotime($log['created_at'])); ?></td>
                    </tr>
                    <?php 
                        endif;
                    endwhile; 
                    ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- Tab: Week -->
    <div id="tab-week" class="admin-tab-content">
        <div class="data-table-wrapper">
            <div class="data-table-header">
                <h3><i class="fas fa-calendar-week me-2"></i>Регистрации за неделю (<?php echo $week; ?>)</h3>
            </div>
            
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Email</th>
                        <th>Роль</th>
                        <th>Статус</th>
                        <th>Дата регистрации</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $logs_result->data_seek(0);
                    $week_ago = date('Y-m-d H:i:s', strtotime('-7 days'));
                    while ($log = $logs_result->fetch_assoc()): 
                        if ($log['created_at'] >= $week_ago):
                    ?>
                    <tr>
                        <td><strong>#<?php echo $log['id']; ?></strong></td>
                        <td><?php echo htmlspecialchars($log['email']); ?></td>
                        <td>
                            <span class="badge <?php echo $log['role'] == 'admin' ? 'badge-admin' : 'badge-user'; ?>">
                                <?php echo $log['role'] == 'admin' ? 'Администратор' : 'Пользователь'; ?>
                            </span>
                        </td>
                        <td>
                            <?php if ($log['status'] == 'active'): ?>
                                <span class="badge" style="background: #28a745; color: white;">Активен</span>
                            <?php else: ?>
                                <span class="badge" style="background: #dc3545; color: white;">Заблокирован</span>
                            <?php endif; ?>
                        </td>
                        <td><?php echo date('d.m.Y H:i', strtotime($log['created_at'])); ?></td>
                    </tr>
                    <?php 
                        endif;
                    endwhile; 
                    ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- Tab: Month -->
    <div id="tab-month" class="admin-tab-content">
        <div class="data-table-wrapper">
            <div class="data-table-header">
                <h3><i class="fas fa-calendar-alt me-2"></i>Регистрации за месяц (<?php echo $month; ?>)</h3>
            </div>
            
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Email</th>
                        <th>Роль</th>
                        <th>Статус</th>
                        <th>Дата регистрации</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $logs_result->data_seek(0);
                    $month_ago = date('Y-m-d H:i:s', strtotime('-30 days'));
                    while ($log = $logs_result->fetch_assoc()): 
                        if ($log['created_at'] >= $month_ago):
                    ?>
                    <tr>
                        <td><strong>#<?php echo $log['id']; ?></strong></td>
                        <td><?php echo htmlspecialchars($log['email']); ?></td>
                        <td>
                            <span class="badge <?php echo $log['role'] == 'admin' ? 'badge-admin' : 'badge-user'; ?>">
                                <?php echo $log['role'] == 'admin' ? 'Администратор' : 'Пользователь'; ?>
                            </span>
                        </td>
                        <td>
                            <?php if ($log['status'] == 'active'): ?>
                                <span class="badge" style="background: #28a745; color: white;">Активен</span>
                            <?php else: ?>
                                <span class="badge" style="background: #dc3545; color: white;">Заблокирован</span>
                            <?php endif; ?>
                        </td>
                        <td><?php echo date('d.m.Y H:i', strtotime($log['created_at'])); ?></td>
                    </tr>
                    <?php 
                        endif;
                    endwhile; 
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script nonce="<?=sanitize($GLOBALS['portfolio_nonce'])?>">
// Поиск в таблице "Все"
document.querySelector('.search-input-all').addEventListener('keyup', function() {
    const searchText = this.value.toLowerCase();
    const rows = document.querySelectorAll('.table-all tr');
    
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(searchText) ? '' : 'none';
    });
});
</script>

<?php require_once __DIR__.'/includes/admin-layout-end.php'; ?>
