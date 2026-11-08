<?php
require_once __DIR__.'/includes/config.php';
require_once __DIR__.'/includes/config.php';
require_once __DIR__.'/includes/functions.php';
$conn = connectDB();

$report_id = $_GET['id'] ?? '';

if (empty($report_id)) {
    header('Location: ' . BASE_URL . 'admin-reports.php');
    exit();
}

// Сохранение изменений
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_report'])) {
    $input_value = $_POST['input_value'] ?? '';
    $result_1 = $_POST['result_1'] ?? '';
    $result_2 = $_POST['result_2'] ?? '';
    $result_3 = $_POST['result_3'] ?? '';
    $result_4 = $_POST['result_4'] ?? '';
    $result_5 = $_POST['result_5'] ?? '';
    
    // Обновляем результаты
    $stmt = $conn->prepare("UPDATE reports SET input_value = ?, result_1 = ?, result_2 = ?, result_3 = ?, result_4 = ?, result_5 = ? WHERE report_id = ?");
    $stmt->bind_param("sssssss", $input_value, $result_1, $result_2, $result_3, $result_4, $result_5, $report_id);
    $stmt->execute();
    $stmt->close();
    
    // Перегенерируем финальный отчет
    $results = [$result_1, $result_2, $result_3, $result_4, $result_5];
    $final_report = '';
    foreach ($results as $num => $content) {
        if (!empty($content)) {
            $section_num = $num + 1;
            $final_report .= "<div class='report-section' id='section-$section_num'>\n";
            $final_report .= "<h3>Раздел $section_num</h3>\n";
            $final_report .= "<div class='report-content'>\n";
            $final_report .= nl2br(htmlspecialchars($content));
            $final_report .= "\n</div>\n";
            $final_report .= "</div>\n\n";
        }
    }
    
    $stmt = $conn->prepare("UPDATE reports SET final_report = ? WHERE report_id = ?");
    $stmt->bind_param("ss", $final_report, $report_id);
    $stmt->execute();
    $stmt->close();
    
    $_SESSION['success_message'] = 'Отчет успешно обновлен';
    header('Location: ' . BASE_URL . 'admin-report-view.php?id=' . $report_id);
    exit();
}

// Получаем отчет
$stmt = $conn->prepare("SELECT * FROM reports WHERE report_id = ?");
$stmt->bind_param("s", $report_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    $stmt->close();
    $conn->close();
    header('Location: ' . BASE_URL . 'admin-reports.php');
    exit();
}

$report = $result->fetch_assoc();
$stmt->close();

$pageTitle = 'Просмотр демонстрационного отчёта';
$pageDescription = 'Просмотр демонстрационного отчёта ' . substr($report_id, 0, 8) . '...';
require_once __DIR__.'/includes/admin-layout-start.php';
?>

<h1 class="pf-page-title">Просмотр демонстрационного отчёта</h1>
<!-- Навигация -->
<div class="d-flex gap-2 mb-4">
    <a href="<?php echo BASE_URL; ?>admin-reports.php" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-2"></i>Назад к списку
    </a>
    <?php if ($report['status'] === 'completed'): ?>
        <a href="<?php echo BASE_URL; ?>report.php?id=<?php echo $report_id; ?>" target="_blank" class="btn btn-primary">
            <i class="fas fa-external-link-alt me-2"></i>Открыть отчет
        </a>
    <?php endif; ?>
</div>

<?php if (isset($_SESSION['success_message'])): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle me-2"></i><?php echo $_SESSION['success_message']; unset($_SESSION['success_message']); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<!-- Информация об отчете -->
<div class="card mb-4">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Информация об отчете</h5>
    </div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-6">
                <div class="p-3 bg-light rounded">
                    <div class="small text-muted mb-1">ID ОТЧЕТА</div>
                    <div class="fw-bold"><code><?php echo htmlspecialchars($report_id); ?></code></div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="p-3 bg-light rounded">
                    <div class="small text-muted mb-1">ДАТА СОЗДАНИЯ</div>
                    <div class="fw-bold"><?php echo date('d.m.Y H:i', strtotime($report['created_at'])); ?></div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="p-3 bg-light rounded">
                    <div class="small text-muted mb-1">ВРЕМЯ ОБРАБОТКИ</div>
                    <div class="fw-bold"><?php echo $report['processing_time']; ?> сек</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="p-3 bg-light rounded">
                    <div class="small text-muted mb-1">СТАТУС</div>
                    <div class="fw-bold">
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
                        <?php if ($report['is_frozen']): ?>
                            <span class="badge bg-info ms-1"><i class="fas fa-snowflake"></i> Заморожен</span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="p-3 bg-light rounded">
                    <div class="small text-muted mb-1">ВХОДНЫЕ ДАННЫЕ</div>
                    <div class="fw-bold"><?php echo htmlspecialchars($report['input_value']); ?></div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="p-3 bg-light rounded">
                    <div class="small text-muted mb-1">ТИП ЗАПРОСА</div>
                    <div class="fw-bold">
                        <?php echo $report['input_type'] === 'inn' ? '<i class="fas fa-id-card text-primary"></i> ИНН' : '<i class="fas fa-globe text-success"></i> Сайт'; ?>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="p-3 bg-light rounded">
                    <div class="small text-muted mb-1">ID НАБОРА ПРОМТОВ</div>
                    <div class="fw-bold"><?php echo $report['prompt_set_id']; ?></div>
                </div>
            </div>
        </div>
        
        <?php if ($report['status'] === 'completed'): ?>
        <div class="mt-3">
            <label class="form-label">Постоянная ссылка на отчет</label>
            <div class="input-group">
                <input type="text" id="report-link" value="<?php echo BASE_URL; ?>report.php?id=<?php echo $report_id; ?>" 
                       readonly class="form-control font-monospace">
                <button data-portfolio-copy class="btn btn-primary">
                    <i class="fas fa-copy me-1"></i>Копировать
                </button>
            </div>
        </div>
        <?php endif; ?>
        
        <?php if (!empty($report['error_message'])): ?>
        <div class="alert alert-danger mt-3" role="alert">
            <strong><i class="fas fa-exclamation-triangle me-2"></i>Ошибка:</strong> <?php echo htmlspecialchars($report['error_message']); ?>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Форма редактирования -->
<form method="POST">
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0"><i class="fas fa-edit me-2"></i>Редактирование отчета</h5>
        </div>
        <div class="card-body">
            <div class="mb-4">
                <label class="form-label">Входные данные (ИНН/Сайт)</label>
                <input type="text" name="input_value" value="<?php echo htmlspecialchars($report['input_value']); ?>" required class="form-control">
            </div>
            
            <ul class="nav nav-tabs mb-3" role="tablist">
                <?php for ($i = 1; $i <= 5; $i++): ?>
                <li class="nav-item" role="presentation">
                    <button class="nav-link <?php echo $i === 1 ? 'active' : ''; ?>" id="tab<?php echo $i; ?>-tab" 
                            data-bs-toggle="tab" data-bs-target="#tab<?php echo $i; ?>" type="button" role="tab">
                        Раздел <?php echo $i; ?>
                    </button>
                </li>
                <?php endfor; ?>
            </ul>
            
            <div class="tab-content">
                <?php for ($i = 1; $i <= 5; $i++): ?>
                <div class="tab-pane fade <?php echo $i === 1 ? 'show active' : ''; ?>" id="tab<?php echo $i; ?>" role="tabpanel">
                    <div class="mb-3">
                        <label class="form-label">Результат промта <?php echo $i; ?></label>
                        <textarea name="result_<?php echo $i; ?>" rows="15" class="form-control font-monospace" style="font-size: 0.9em;"><?php echo htmlspecialchars($report["result_$i"]); ?></textarea>
                    </div>
                </div>
                <?php endfor; ?>
            </div>
            
            <div class="d-flex gap-2 justify-content-end mt-4">
                <a href="<?php echo BASE_URL; ?>admin-reports.php" class="btn btn-secondary">
                    <i class="fas fa-times me-2"></i>Отмена
                </a>
                <button type="submit" name="save_report" class="btn btn-primary">
                    <i class="fas fa-save me-2"></i>Сохранить изменения
                </button>
            </div>
        </div>
    </div>
</form>

<script nonce="<?=sanitize($GLOBALS['portfolio_nonce'])?>">
function copyLink() {
    const linkInput = document.getElementById('report-link');
    linkInput.select();
    document.execCommand('copy');
    
    const btn = event.target.closest('button');
    const originalHtml = btn.innerHTML;
    btn.innerHTML = '<i class="fas fa-check"></i> Скопировано!';
    btn.classList.add('btn-success');
    btn.classList.remove('btn-primary');
    
    setTimeout(() => {
        btn.innerHTML = originalHtml;
        btn.classList.remove('btn-success');
        btn.classList.add('btn-primary');
    }, 2000);
}
</script>

<?php
$conn->close();
require_once __DIR__.'/includes/admin-layout-end.php';
?>
