<?php
require_once __DIR__.'/includes/config.php';
require_once __DIR__.'/includes/config.php';
require_once __DIR__.'/includes/functions.php';

$conn = connectDB();

// Обработка действий
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $report_id = $_POST['report_id'] ?? '';
    
    if (!empty($report_id)) {
        if ($action === 'delete') {
            $stmt = $conn->prepare("DELETE FROM reports WHERE report_id = ?");
            $stmt->bind_param("s", $report_id);
            $stmt->execute();
            $stmt->close();
            $_SESSION['success_message'] = 'Отчет успешно удален';
        } elseif ($action === 'freeze') {
            $stmt = $conn->prepare("UPDATE reports SET is_frozen = 1 WHERE report_id = ?");
            $stmt->bind_param("s", $report_id);
            $stmt->execute();
            $stmt->close();
            $_SESSION['success_message'] = 'Отчет заморожен';
        } elseif ($action === 'unfreeze') {
            $stmt = $conn->prepare("UPDATE reports SET is_frozen = 0 WHERE report_id = ?");
            $stmt->bind_param("s", $report_id);
            $stmt->execute();
            $stmt->close();
            $_SESSION['success_message'] = 'Отчет разморожен';
        }
    }
    
    header('Location: ' . BASE_URL . 'admin-reports.php');
    exit();
}

// Пагинация
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$per_page = isset($_GET['per_page']) ? (int)$_GET['per_page'] : 25;
// Ограничение допустимых значений
if (!in_array($per_page, [25, 50, 100, 250])) {
    $per_page = 25;
}
$offset = ($page - 1) * $per_page;

// Фильтры
$status_filter = $_GET['status'] ?? '';
$frozen_filter = $_GET['frozen'] ?? '';
$search = $_GET['search'] ?? '';

$where_conditions = [];
$params = [];
$types = '';

if (!empty($status_filter)) {
    $where_conditions[] = "status = ?";
    $params[] = $status_filter;
    $types .= 's';
}

if ($frozen_filter !== '') {
    $where_conditions[] = "is_frozen = ?";
    $params[] = (int)$frozen_filter;
    $types .= 'i';
}

if (!empty($search)) {
    $where_conditions[] = "(input_value LIKE ? OR report_id LIKE ?)";
    $search_param = "%$search%";
    $params[] = $search_param;
    $params[] = $search_param;
    $types .= 'ss';
}

$where_sql = !empty($where_conditions) ? 'WHERE ' . implode(' AND ', $where_conditions) : '';

// Подсчет общего количества
$count_query = "SELECT COUNT(*) as total FROM reports $where_sql";
$stmt = $conn->prepare($count_query);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$total_result = $stmt->get_result();
$total_reports = $total_result->fetch_assoc()['total'];
$stmt->close();

$total_pages = ceil($total_reports / $per_page);

// Получение отчетов
$query = "SELECT * FROM reports $where_sql ORDER BY created_at DESC LIMIT ? OFFSET ?";
$params[] = $per_page;
$params[] = $offset;
$types .= 'ii';

$stmt = $conn->prepare($query);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$reports_result = $stmt->get_result();
$stmt->close();


$pageTitle = 'Управление отчетами';
require_once __DIR__.'/includes/admin-layout-start.php';
?>

<!-- Breadcrumb -->
<div class="admin-breadcrumb">
    <ul>
        <li><a href="admin-dashboard.php"><i class="fas fa-home"></i> Главная</a></li>
        <li>Управление отчетами</li>
    </ul>
</div>

<!-- Page Header -->
<div class="page-header">
    <h1><i class="fas fa-file-alt me-3"></i>Управление отчетами</h1>
    <p>Просмотр готовых демонстрационных отчётов в системе</p>
</div>

<?php if (isset($_SESSION['success_message'])): ?>
    <div class="alert alert-success">
        <i class="fas fa-check-circle me-2"></i><?php echo $_SESSION['success_message']; unset($_SESSION['success_message']); ?>
    </div>
<?php endif; ?>

<!-- Статистика -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
            <i class="fas fa-file-alt"></i>
        </div>
        <div class="stat-details">
            <div class="stat-label">Всего отчетов</div>
            <div class="stat-value"><?php echo $total_reports; ?></div>
        </div>
    </div>
    
    <?php
    $completed_count = $conn->query("SELECT COUNT(*) as count FROM reports WHERE status = 'completed'")->fetch_assoc()['count'];
    $frozen_count = $conn->query("SELECT COUNT(*) as count FROM reports WHERE is_frozen = 1")->fetch_assoc()['count'];
    ?>
    
    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg, #38ef7d 0%, #11998e 100%);">
            <i class="fas fa-check-circle"></i>
        </div>
        <div class="stat-details">
            <div class="stat-label">Завершено</div>
            <div class="stat-value"><?php echo $completed_count; ?></div>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
            <i class="fas fa-snowflake"></i>
        </div>
        <div class="stat-details">
            <div class="stat-label">Заморожено</div>
            <div class="stat-value"><?php echo $frozen_count; ?></div>
        </div>
    </div>
</div>

<!-- Фильтры -->
<div class="card">
    <div class="card-header">
        <h5><i class="fas fa-filter me-2"></i>Фильтры</h5>
    </div>
    <div class="card-body">
        <form method="GET" action="">
            <div class="row g-3 pf-filter-grid">
                <div class="col-md-3">
                    <label class="form-label">Статус</label>
                    <select name="status" class="form-select">
                        <option value="">Все статусы</option>
                        <option value="pending" <?php echo $status_filter === 'pending' ? 'selected' : ''; ?>>Ожидание</option>
                        <option value="processing" <?php echo $status_filter === 'processing' ? 'selected' : ''; ?>>Обработка</option>
                        <option value="completed" <?php echo $status_filter === 'completed' ? 'selected' : ''; ?>>Завершено</option>
                        <option value="failed" <?php echo $status_filter === 'failed' ? 'selected' : ''; ?>>Ошибка</option>
                    </select>
                </div>
                
                <div class="col-md-3">
                    <label class="form-label">Заморожен</label>
                    <select name="frozen" class="form-select">
                        <option value="">Все</option>
                        <option value="0" <?php echo $frozen_filter === '0' ? 'selected' : ''; ?>>Активные</option>
                        <option value="1" <?php echo $frozen_filter === '1' ? 'selected' : ''; ?>>Замороженные</option>
                    </select>
                </div>
                
                <div class="col-md-4">
                    <label class="form-label">Поиск</label>
                    <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="ИНН, сайт или ID отчета" class="form-control">
                </div>
                
                <div class="col-md-2 d-flex align-items-end gap-2 pf-filter-actions">
                    <button type="submit" class="btn btn-primary flex-fill">
                        <i class="fas fa-search me-1"></i>Найти
                    </button>
                    <a href="<?php echo BASE_URL; ?>admin-reports.php" class="btn btn-secondary">
                        <i class="fas fa-times"></i>
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Таблица отчетов -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="fas fa-table me-2"></i>Список отчетов</h5>
        <div class="d-flex align-items-center gap-2">
            <label class="mb-0 text-nowrap">Показывать:</label>
            <select class="form-select form-select-sm" style="width: auto;" data-portfolio-perpage>
                <option value="25" <?php echo $per_page == 25 ? 'selected' : ''; ?>>25</option>
                <option value="50" <?php echo $per_page == 50 ? 'selected' : ''; ?>>50</option>
                <option value="100" <?php echo $per_page == 100 ? 'selected' : ''; ?>>100</option>
                <option value="250" <?php echo $per_page == 250 ? 'selected' : ''; ?>>250</option>
            </select>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Входные данные</th>
                        <th>Тип</th>
                        <th>Статус</th>
                        <th>Дата создания</th>
                        <th>Время</th>
                        <th>Ссылка</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($reports_result->num_rows > 0): ?>
                        <?php while ($report = $reports_result->fetch_assoc()): ?>
                            <tr>
                                <td><code style="font-size: 0.85em;"><?php echo $report['report_id']; ?></code></td>
                                <td>
                                    <strong><?php echo htmlspecialchars($report['input_value']); ?></strong>
                                    <?php if ($report['is_frozen']): ?>
                                        <span class="badge bg-info"><i class="fas fa-snowflake"></i> Заморожен</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($report['input_type'] === 'inn'): ?>
                                        <i class="fas fa-id-card text-primary"></i> ИНН
                                    <?php else: ?>
                                        <i class="fas fa-globe text-success"></i> Сайт
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php
                                    $status_classes = [
                                        'pending' => 'bg-warning',
                                        'processing' => 'bg-info',
                                        'completed' => 'bg-success',
                                        'failed' => 'bg-danger'
                                    ];
                                    $statuses = [
                                        'pending' => 'Ожидание',
                                        'processing' => 'Обработка',
                                        'completed' => 'Готово',
                                        'failed' => 'Ошибка'
                                    ];
                                    ?>
                                    <span class="badge <?php echo $status_classes[$report['status']]; ?>">
                                        <?php echo $statuses[$report['status']]; ?>
                                    </span>
                                </td>
                                <td><?php echo date('d.m.Y H:i', strtotime($report['created_at'])); ?></td>
                                <td><?php echo $report['processing_time'] > 0 ? $report['processing_time'] . ' сек' : '-'; ?></td>
                                <td>
                                    <?php if ($report['status'] === 'completed'): ?>
                                        <a href="<?php echo BASE_URL; ?>report.php?id=<?php echo $report['report_id']; ?>" target="_blank" class="text-decoration-none" style="font-size: 0.85em;">
                                            <i class="fas fa-external-link-alt"></i>
                                            <?php echo $report['report_id']; ?>
                                        </a>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <?php if ($report['status'] === 'completed'): ?>
                                            <a href="<?php echo BASE_URL; ?>admin-report-view.php?id=<?php echo $report['report_id']; ?>" class="btn btn-outline-primary" title="Редактировать">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        <?php endif; ?>

                                        <form method="POST" style="display: inline;">
                                            <input type="hidden" name="report_id" value="<?php echo $report['report_id']; ?>">
                                            <?php if ($report['is_frozen']): ?>
                                                <button type="submit" name="action" value="unfreeze" class="btn btn-outline-success btn-sm" title="Разморозить">
                                                    <i class="fas fa-sun"></i>
                                                </button>
                                            <?php else: ?>
                                                <button type="submit" name="action" value="freeze" class="btn btn-outline-info btn-sm" title="Заморозить">
                                                    <i class="fas fa-snowflake"></i>
                                                </button>
                                            <?php endif; ?>

                                            <button type="submit" name="action" value="delete" class="btn btn-outline-danger btn-sm" title="Удалить">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">
                                <i class="fas fa-inbox fa-3x mb-3 d-block"></i>
                                <p>Отчеты не найдены</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Пагинация -->
<?php if ($total_pages > 1): ?>
<nav aria-label="Page navigation" class="mt-4">
    <ul class="pagination justify-content-center">
        <?php if ($page > 1): ?>
            <li class="page-item">
                <a class="page-link" href="?page=<?php echo $page - 1; ?>&per_page=<?php echo $per_page; ?><?php echo !empty($status_filter) ? '&status=' . $status_filter : ''; ?><?php echo $frozen_filter !== '' ? '&frozen=' . $frozen_filter : ''; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>">
                    <i class="fas fa-chevron-left"></i> Назад
                </a>
            </li>
        <?php endif; ?>

        <?php for ($i = max(1, $page - 2); $i <= min($total_pages, $page + 2); $i++): ?>
            <li class="page-item <?php echo $i === $page ? 'active' : ''; ?>">
                <a class="page-link" href="?page=<?php echo $i; ?>&per_page=<?php echo $per_page; ?><?php echo !empty($status_filter) ? '&status=' . $status_filter : ''; ?><?php echo $frozen_filter !== '' ? '&frozen=' . $frozen_filter : ''; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>">
                    <?php echo $i; ?>
                </a>
            </li>
        <?php endfor; ?>

        <?php if ($page < $total_pages): ?>
            <li class="page-item">
                <a class="page-link" href="?page=<?php echo $page + 1; ?>&per_page=<?php echo $per_page; ?><?php echo !empty($status_filter) ? '&status=' . $status_filter : ''; ?><?php echo $frozen_filter !== '' ? '&frozen=' . $frozen_filter : ''; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>">
                    Вперед <i class="fas fa-chevron-right"></i>
                </a>
            </li>
        <?php endif; ?>
    </ul>
</nav>
<?php endif; ?>

<script nonce="<?=sanitize($GLOBALS['portfolio_nonce'])?>">
function updatePerPage(value) {
    const url = new URL(window.location);
    url.searchParams.set('per_page', value);
    url.searchParams.set('page', '1'); // Сброс на первую страницу
    window.location.href = url.toString();
}
</script>

<?php
$conn->close();
require_once __DIR__.'/includes/admin-layout-end.php';
?>
