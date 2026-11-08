<?php
require_once __DIR__.'/includes/config.php';
require_once __DIR__.'/includes/config.php';
require_once __DIR__.'/includes/functions.php';

// Получаем соединение с БД
$conn = connectDB();

// Проверяем авторизацию
if (!isLoggedIn()) {
    redirect('login.php');
}

// Проверяем права администратора
if (!isAdmin()) {
    redirect('login.php');
}

$page_title = 'Антивирус';

// Функция для сканирования директории
function scanDirectory($dir, $baseDir) {
    $files = [];
    $excluded = ['.git', 'vendor', 'node_modules', '.idea', '.vscode'];
    
    $items = scandir($dir);
    foreach ($items as $item) {
        if ($item === '.' || $item === '..') continue;
        
        $path = $dir . '/' . $item;
        $relativePath = str_replace($baseDir . '/', '', $path);
        
        // Проверяем исключения
        $skip = false;
        foreach ($excluded as $exc) {
            if (strpos($relativePath, $exc) === 0) {
                $skip = true;
                break;
            }
        }
        if ($skip) continue;
        
        if (is_file($path)) {
            $files[] = [
                'path' => $relativePath,
                'hash' => hash_file('sha256', $path),
                'size' => filesize($path)
            ];
        } elseif (is_dir($path)) {
            $files = array_merge($files, scanDirectory($path, $baseDir));
        }
    }
    return $files;
}

// Создание снимка
if (isset($_POST['create_snapshot'])) {
    $baseDir = __DIR__;
    $files = scanDirectory($baseDir, $baseDir);
    $snapshotDate = date('Y-m-d H:i:s');
    
    $inserted = 0;
    foreach ($files as $file) {
        $stmt = $conn->prepare("INSERT INTO file_snapshots (file_path, file_hash, file_size, snapshot_date) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssis", $file['path'], $file['hash'], $file['size'], $snapshotDate);
        if ($stmt->execute()) {
            $inserted++;
        }
    }
    
    $success = "Создан снимок файловой системы. Обработано файлов: $inserted";
}

// Проверка изменений
$changes = [];
if (isset($_POST['check_changes'])) {
    // Получаем последний снимок
    $latestSnapshot = $conn->query("SELECT snapshot_date FROM file_snapshots ORDER BY snapshot_date DESC LIMIT 1")->fetch_assoc();
    
    if ($latestSnapshot) {
        $snapshotDate = $latestSnapshot['snapshot_date'];
        
        // Получаем файлы из последнего снимка
        $result = $conn->query("SELECT file_path, file_hash, file_size FROM file_snapshots WHERE snapshot_date = '$snapshotDate' AND is_deleted = 0");
        $snapshotFiles = [];
        while ($row = $result->fetch_assoc()) {
            $snapshotFiles[$row['file_path']] = [
                'hash' => $row['file_hash'],
                'size' => $row['file_size']
            ];
        }
        
        // Сканируем текущие файлы
        $baseDir = __DIR__;
        $currentFiles = scanDirectory($baseDir, $baseDir);
        
        // Проверяем изменения
        foreach ($currentFiles as $file) {
            if (!isset($snapshotFiles[$file['path']])) {
                $changes[] = [
                    'type' => 'new',
                    'path' => $file['path'],
                    'size' => $file['size']
                ];
            } elseif ($snapshotFiles[$file['path']]['hash'] !== $file['hash']) {
                $changes[] = [
                    'type' => 'modified',
                    'path' => $file['path'],
                    'size' => $file['size'],
                    'old_size' => $snapshotFiles[$file['path']]['size']
                ];
            }
            unset($snapshotFiles[$file['path']]);
        }
        
        // Оставшиеся файлы - удаленные
        foreach ($snapshotFiles as $path => $data) {
            $changes[] = [
                'type' => 'deleted',
                'path' => $path,
                'size' => $data['size']
            ];
        }
        
        if (empty($changes)) {
            $success = "Изменений не обнаружено. Файловая система соответствует снимку.";
        }
    } else {
        $error = "Снимок не найден. Сначала создайте снимок файловой системы.";
    }
}

// Удаление всех снимков
if (isset($_POST['clear_snapshots'])) {
    $conn->query("DELETE FROM file_snapshots");
    $success = "Все снимки удалены";
}

// Получаем информацию о снимках
$snapshotInfo = $conn->query("
    SELECT 
        snapshot_date,
        COUNT(*) as files_count,
        SUM(file_size) as total_size
    FROM file_snapshots
    WHERE is_deleted = 0
    GROUP BY snapshot_date
    ORDER BY snapshot_date DESC
")->fetch_all(MYSQLI_ASSOC);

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
    <h1><i class="fas fa-shield-virus me-3"></i><?php echo $page_title; ?></h1>
    <p>Мониторинг целостности файлов проекта</p>
</div>

<?php if (isset($success)): ?>
    <div class="alert alert-success">
        <i class="fas fa-check-circle me-2"></i><?php echo $success; ?>
    </div>
<?php endif; ?>

<?php if (isset($error)): ?>
    <div class="alert alert-danger">
        <i class="fas fa-exclamation-circle me-2"></i><?php echo $error; ?>
    </div>
<?php endif; ?>

<!-- Statistics -->
<div class="stats-grid">
    <div class="stat-box">
        <div class="stat-icon">
            <i class="fas fa-camera"></i>
        </div>
        <div class="stat-content">
            <div class="stat-label">Снимков</div>
            <div class="stat-value"><?php echo count($snapshotInfo); ?></div>
            <div class="stat-change">Всего создано</div>
        </div>
    </div>
    
    <div class="stat-box">
        <div class="stat-icon" style="background: #dc3545;">
            <i class="fas fa-exclamation-triangle"></i>
        </div>
        <div class="stat-content">
            <div class="stat-label">Изменений</div>
            <div class="stat-value"><?php echo count($changes); ?></div>
            <div class="stat-change">Обнаружено</div>
        </div>
    </div>
    
    <div class="stat-box">
        <div class="stat-icon" style="background: #17a2b8;">
            <i class="fas fa-file-code"></i>
        </div>
        <div class="stat-content">
            <div class="stat-label">Файлов</div>
            <div class="stat-value">
                <?php 
                echo !empty($snapshotInfo) ? number_format($snapshotInfo[0]['files_count']) : '0';
                ?>
            </div>
            <div class="stat-change">В последнем снимке</div>
        </div>
    </div>
</div>

<!-- Actions -->
<div class="data-table-wrapper mb-4">
    <div class="data-table-header">
        <h3><i class="fas fa-play-circle me-2"></i>Управление</h3>
    </div>
    <div class="p-4">
        <div class="row">
            <div class="col-md-4 text-center mb-3">
                <form method="POST">
                    <button type="submit" name="create_snapshot" class="btn btn-dark btn-lg w-100">
                        <i class="fas fa-camera me-2"></i>Создать снимок
                    </button>
                </form>
                <p class="text-muted mt-2 small">
                    <i class="fas fa-info-circle me-1"></i>Сканирует все файлы и сохраняет их хеши
                </p>
            </div>
            <div class="col-md-4 text-center mb-3">
                <form method="POST">
                    <button type="submit" name="check_changes" class="btn btn-success btn-lg w-100" <?php echo empty($snapshotInfo) ? 'disabled' : ''; ?>>
                        <i class="fas fa-search me-2"></i>Проверить изменения
                    </button>
                </form>
                <p class="text-muted mt-2 small">
                    <i class="fas fa-info-circle me-1"></i>Сравнивает текущие файлы со снимком
                </p>
            </div>
            <div class="col-md-4 text-center mb-3">
                <form method="POST">
                    <button type="submit" name="clear_snapshots" class="btn btn-danger btn-lg w-100" <?php echo empty($snapshotInfo) ? 'disabled' : ''; ?>>
                        <i class="fas fa-trash me-2"></i>Удалить все снимки
                    </button>
                </form>
                <p class="text-muted mt-2 small">
                    <i class="fas fa-info-circle me-1"></i>Очищает все сохраненные снимки
                </p>
            </div>
        </div>
    </div>
</div>

<!-- Changes -->
<?php if (!empty($changes)): ?>
<div class="data-table-wrapper mt-4">
    <div class="data-table-header">
        <h3><i class="fas fa-exclamation-triangle me-2"></i>Обнаруженные изменения (<?php echo count($changes); ?>)</h3>
    </div>
    <table class="data-table">
        <thead>
                <tr>
                    <th>Тип</th>
                    <th>Файл</th>
                    <th>Размер</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($changes as $change): ?>
                <tr>
                    <td>
                        <?php if ($change['type'] === 'new'): ?>
                            <span class="badge bg-success">
                                <i class="fas fa-plus-circle me-1"></i>Новый
                            </span>
                        <?php elseif ($change['type'] === 'modified'): ?>
                            <span class="badge bg-warning">
                                <i class="fas fa-edit me-1"></i>Изменен
                            </span>
                        <?php else: ?>
                            <span class="badge bg-danger">
                                <i class="fas fa-trash me-1"></i>Удален
                            </span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <code style="font-size: 0.9em; word-break: break-all; background: #f7fafc; padding: 5px 10px; border-radius: 5px;">
                            <?php echo htmlspecialchars($change['path']); ?>
                        </code>
                    </td>
                    <td>
                        <?php 
                        if ($change['type'] === 'deleted') {
                            echo '<span style="color: #dc3545;">—</span>';
                        } else {
                            echo number_format($change['size'] / 1024, 2) . ' KB';
                            if ($change['type'] === 'modified' && isset($change['old_size'])) {
                                $diff = $change['size'] - $change['old_size'];
                                $color = $diff > 0 ? '#28a745' : '#dc3545';
                                echo '<br><small style="color: ' . $color . ';">(' . ($diff > 0 ? '+' : '') . number_format($diff / 1024, 2) . ' KB)</small>';
                            }
                        }
                        ?>
                    </td>
                    <td>
                        <?php if ($change['type'] !== 'deleted'): ?>
                            <a href="<?php echo BASE_URL . '/' . $change['path']; ?>" target="_blank" class="btn-view-modern" title="Открыть файл">
                                <i class="fas fa-external-link-alt me-1"></i>Открыть
                            </a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php endif; ?>

<!-- Snapshots History -->
<?php if (!empty($snapshotInfo)): ?>
<div class="data-table-wrapper mt-4">
    <div class="data-table-header">
        <h3><i class="fas fa-history me-2"></i>История снимков</h3>
    </div>
    <table class="data-table">
        <thead>
                <tr>
                    <th>Дата создания</th>
                    <th>Файлов</th>
                    <th>Общий размер</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($snapshotInfo as $snapshot): ?>
                <tr>
                    <td>
                        <i class="fas fa-calendar me-2" style="color: #667eea;"></i>
                        <?php echo date('d.m.Y H:i:s', strtotime($snapshot['snapshot_date'])); ?>
                    </td>
                    <td>
                        <strong><?php echo number_format($snapshot['files_count']); ?></strong> файлов
                    </td>
                    <td>
                        <strong><?php echo number_format($snapshot['total_size'] / (1024 * 1024), 2); ?></strong> MB
                    </td>
                </tr>
                <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php endif; ?>

<div class="data-table-wrapper mt-4">
    <div class="data-table-header">
        <h3><i class="fas fa-lightbulb me-2"></i>Как это работает</h3>
    </div>
    <div class="p-4">
        <ul class="list-unstyled">
            <li class="mb-2"><i class="fas fa-check text-success me-2"></i><strong>Создание снимка:</strong> Сканирует все файлы в проекте и сохраняет их SHA-256 хеши</li>
            <li class="mb-2"><i class="fas fa-check text-success me-2"></i><strong>Проверка изменений:</strong> Сравнивает текущие файлы с последним снимком</li>
            <li class="mb-2"><i class="fas fa-check text-success me-2"></i><strong>Исключения:</strong> Автоматически пропускает .git, vendor, node_modules</li>
            <li class="mb-2"><i class="fas fa-check text-success me-2"></i><strong>Безопасность:</strong> Помогает обнаружить несанкционированные изменения файлов</li>
        </ul>
    </div>
</div>

<?php require_once __DIR__.'/includes/admin-layout-end.php'; ?>
