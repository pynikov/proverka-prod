<?php
require_once __DIR__.'/includes/config.php';
// Этот файл подключается из user-dashboard.php
if (!isset($user_id)) {
    die('Access denied');
}

// Pagination is an explicit validated view parameter, never an untrusted cookie.
$per_page = (int)($_GET['per_page'] ?? 25);
if (!in_array($per_page, [25,50,100], true)) portfolio_error(400,'Выберите допустимый размер страницы.');

// Текущая страница
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$offset = ($page - 1) * $per_page;

// Получаем общее количество отчетов
$stmt = $conn->prepare("SELECT COUNT(*) as total FROM reports WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$total_reports = (int)$stmt->get_result()->fetch_assoc()['total'];
$stmt->close();

$total_pages = ceil($total_reports / $per_page);

// Получаем отчеты для текущей страницы
$stmt = $conn->prepare("
    SELECT id, report_id, input_type, input_value, company_name, inn, query_type, status, created_at, scenario_title 
    FROM reports 
    WHERE user_id = ? 
    ORDER BY created_at DESC 
    LIMIT ? OFFSET ?
");
$stmt->bind_param("iii", $user_id, $per_page, $offset);
$stmt->execute();
$reports = $stmt->get_result();
$stmt->close();
?>

<div>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="mb-0" style="background: linear-gradient(135deg, #0ea5e9 0%, #06b6d4 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; font-weight: 700;">
            <i class="fas fa-file-alt me-2"></i>Мои отчеты
        </h3>
        <div class="d-flex align-items-center gap-2">
            <span class="text-muted">Показывать:</span>
            <div class="btn-group" role="group">
                <a href="?tab=reports&per_page=25" class="btn btn-sm <?php echo $per_page === 25 ? 'btn-primary' : 'btn-outline-primary'; ?>">25</a>
                <a href="?tab=reports&per_page=50" class="btn btn-sm <?php echo $per_page === 50 ? 'btn-primary' : 'btn-outline-primary'; ?>">50</a>
                <a href="?tab=reports&per_page=100" class="btn btn-sm <?php echo $per_page === 100 ? 'btn-primary' : 'btn-outline-primary'; ?>">100</a>
            </div>
        </div>
    </div>

    <?php if ($total_reports === 0): ?>
        <div class="text-center py-5">
            <i class="fas fa-inbox fa-4x text-muted mb-3"></i>
            <h5 class="text-muted">У вас пока нет отчетов</h5>
            <p class="text-muted mb-4">Начните проверку контрагентов прямо сейчас</p>
            <a href="<?php echo BASE_URL; ?>index.php#search-form" class="btn btn-primary">
                <i class="fas fa-search me-2"></i>Проверить контрагента
            </a>
        </div>
    <?php else: ?>
        <div class="reports-grid">
            <?php while ($report = $reports->fetch_assoc()): ?>
            <div class="report-card">
                <div class="report-card-header">
                    <div class="report-id">#<?php echo $report['id']; ?></div>
                    <div class="report-status">
                        <?php
                        $status_badges = [
                            'completed' => '<span class="badge bg-success"><i class="fas fa-check me-1"></i>Завершен</span>',
                            'processing' => '<span class="badge bg-warning text-dark"><i class="fas fa-spinner me-1"></i>В обработке</span>',
                            'pending' => '<span class="badge bg-info text-dark"><i class="fas fa-clock me-1"></i>Ожидает</span>',
                            'failed' => '<span class="badge bg-danger"><i class="fas fa-times me-1"></i>Ошибка</span>',
                        ];
                        echo $status_badges[$report['status']] ?? '<span class="badge bg-secondary">' . htmlspecialchars($report['status']) . '</span>';
                        ?>
                    </div>
                </div>
                
                <div class="report-card-body">
                    <div class="report-icon">
                        <?php
                        $input_display = $report['input_type'] === 'inn' 
                            ? '<i class="fas fa-id-card"></i>' 
                            : '<i class="fas fa-globe"></i>';
                        echo $input_display;
                        ?>
                    </div>
                    
                    <div class="report-info">
                        <h5 class="report-title">
                            <?php 
                            if (!empty($report['company_name'])) {
                                echo htmlspecialchars($report['company_name']);
                            } else {
                                echo htmlspecialchars($report['input_value']);
                            }
                            ?>
                        </h5>
                        
                        <?php if(!empty($report['scenario_title'])): ?><p class="text-muted small mb-2"><?=sanitize($report['scenario_title'])?></p><?php endif; ?>
                        <div class="report-meta">
                            <div class="meta-item">
                                <i class="fas fa-search me-1" style="color: #0ea5e9;"></i>
                                <span>Запрос: <strong><?php echo htmlspecialchars($report['input_value']); ?></strong></span>
                            </div>
                            
                            <div class="meta-item">
                                <i class="fas fa-calendar me-1" style="color: #0ea5e9;"></i>
                                <span><?php echo date('d.m.Y в H:i', strtotime($report['created_at'])); ?></span>
                            </div>
                            
                            <?php if ($report['input_type'] === 'inn'): ?>
                            <div class="meta-item">
                                <i class="fas fa-id-card me-1" style="color: #0ea5e9;"></i>
                                <span>Поиск по ИНН</span>
                            </div>
                            <?php else: ?>
                            <div class="meta-item">
                                <i class="fas fa-globe me-1" style="color: #0ea5e9;"></i>
                                <span>Поиск по сайту</span>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <div class="report-card-footer">
                    <a href="<?php echo BASE_URL; ?>report.php?id=<?php echo $report['report_id']; ?>" 
                       class="btn btn-primary btn-sm w-100">
                        <i class="fas fa-eye me-2"></i>Просмотреть отчет
                    </a>
                </div>
            </div>
            <?php endwhile; ?>
        </div>

        <!-- Пагинация -->
        <?php if ($total_pages > 1): ?>
        <nav aria-label="Навигация по страницам" class="mt-4">
            <ul class="pagination justify-content-center">
                <?php if ($page > 1): ?>
                <li class="page-item">
                    <a class="page-link" href="?tab=reports&page=<?php echo $page - 1; ?>&per_page=<?php echo $per_page; ?>">
                        <i class="fas fa-chevron-left"></i>
                    </a>
                </li>
                <?php endif; ?>

                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                    <?php if ($i === 1 || $i === $total_pages || ($i >= $page - 2 && $i <= $page + 2)): ?>
                    <li class="page-item <?php echo $i === $page ? 'active' : ''; ?>">
                        <a class="page-link" href="?tab=reports&page=<?php echo $i; ?>&per_page=<?php echo $per_page; ?>">
                            <?php echo $i; ?>
                        </a>
                    </li>
                    <?php elseif ($i === $page - 3 || $i === $page + 3): ?>
                    <li class="page-item disabled">
                        <span class="page-link">...</span>
                    </li>
                    <?php endif; ?>
                <?php endfor; ?>

                <?php if ($page < $total_pages): ?>
                <li class="page-item">
                    <a class="page-link" href="?tab=reports&page=<?php echo $page + 1; ?>&per_page=<?php echo $per_page; ?>">
                        <i class="fas fa-chevron-right"></i>
                    </a>
                </li>
                <?php endif; ?>
            </ul>
        </nav>

        <div class="text-center text-muted mt-3">
            <small>Показаны отчеты <?php echo $offset + 1; ?>-<?php echo min($offset + $per_page, $total_reports); ?> из <?php echo $total_reports; ?></small>
        </div>
        <?php endif; ?>
    <?php endif; ?>
</div>
