<?php
require_once __DIR__.'/includes/config.php';
require_once __DIR__.'/includes/config.php';
if (session_status() === PHP_SESSION_NONE) {
    if (session_status() === PHP_SESSION_NONE) session_start();
}

/**
 * Преобразует ссылки в тексте в кликабельные с отображением только домена
 * Поддерживает форматы:
 * - (https://example.com/path)
 * - ([example.com](https://example.com/path))
 * - https://example.com/path
 * Все ссылки оборачиваются в noindex/nofollow
 */
function makeLinksClickable($text) {
    // 1. Markdown формат: ([domain](url))
    $text = preg_replace_callback(
        '/\(\[([^\]]+)\]\((https?:\/\/[^\)]+)\)\)/i',
        function($matches) {
            $url = $matches[2];
            $domain = parse_url($url, PHP_URL_HOST);
            return '<!--noindex--><a href="' . htmlspecialchars($url) . '" target="_blank" rel="nofollow noopener">' . htmlspecialchars($domain) . '</a><!--/noindex-->';
        },
        $text
    );
    
    // 2. Ссылки в круглых скобках: (https://...)
    $text = preg_replace_callback(
        '/\((https?:\/\/[^\)]+)\)/i',
        function($matches) {
            $url = $matches[1];
            $domain = parse_url($url, PHP_URL_HOST);
            return '<!--noindex--><a href="' . htmlspecialchars($url) . '" target="_blank" rel="nofollow noopener">' . htmlspecialchars($domain) . '</a><!--/noindex-->';
        },
        $text
    );
    
    // 3. Обычные ссылки без скобок: https://...
    $text = preg_replace_callback(
        '/(?<!\(|href=")(https?:\/\/[^\s<)\]]+)/i',
        function($matches) {
            $url = $matches[1];
            $domain = parse_url($url, PHP_URL_HOST);
            return '<!--noindex--><a href="' . htmlspecialchars($url) . '" target="_blank" rel="nofollow noopener">' . htmlspecialchars($domain) . '</a><!--/noindex-->';
        },
        $text
    );
    
    return $text;
}

$report_id = $_GET['id'] ?? '';

if (empty($report_id)) {
    header('Location: ' . BASE_URL);
    exit();
}

$conn = connectDB();

// Получаем данные отчета
$stmt = $conn->prepare("SELECT * FROM reports WHERE report_id = ?");
$stmt->bind_param("s", $report_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    $stmt->close();
    $conn->close();
    header('Location: ' . BASE_URL . '?error=report_not_found');
    exit();
}

$report = $result->fetch_assoc();
$stmt->close();

// Получаем активные рекламные блоки
$ad_blocks = [];
$ad_result = $conn->query("SELECT * FROM ad_blocks WHERE is_active = 1 ORDER BY block_number ASC");
while ($ad_row = $ad_result->fetch_assoc()) {
    $ad_blocks[$ad_row['block_number']] = $ad_row['ad_code'];
}

$conn->close();

// Frozen and incomplete fixture reports are intentional immutable states.
if ((int)$report['is_frozen'] === 1 || $report['status'] !== 'completed') {
    $states=['pending'=>'Ожидание','processing'=>'В обработке','failed'=>'Ошибка обработки'];
    $state=(int)$report['is_frozen']===1?'Заморожен':($states[$report['status']]??'Состояние примера');
    $stateMessages=['pending'=>'Заявка ожидает обработки.','processing'=>'Проверка ещё не завершена. Готовые отчёты доступны в кабинете.','failed'=>'Результат не сформирован. Выберите другой готовый отчёт в кабинете.'];
    $stateMessage=(int)$report['is_frozen']===1?'Просмотр отчёта ограничен. Остальные отчёты доступны в кабинете.':($stateMessages[$report['status']]??'Информация по отчёту недоступна.');
    $pageTitle='Отчёт: '.$state;
    require __DIR__.'/includes/report-header.php';
    echo '<section class="pf-card"><span class="pf-badge">Отчёт</span><h1 class="pf-page-title">'.sanitize($state).'</h1><p>'.sanitize($report['company_name']).'</p><p>'.sanitize($stateMessage).'</p><a class="pf-btn pf-btn-primary" href="/user-dashboard.php">К моим отчётам</a></section>';
    require __DIR__.'/includes/report-footer.php';exit;
}

$pageTitle = 'Отчет о проверке';
include_once __DIR__.'/includes/report-header.php';
?>

<link rel="stylesheet" href="<?php echo BASE_URL; ?>css/report.css">

<style>
.ad-block-container {
    margin: 40px 0;
    padding: 0;
    max-width: 1270px;
    margin-left: auto;
    margin-right: auto;
    overflow: hidden;
}

.ad-block-wrapper {
    position: relative;
    background: #f8f9fa;
    border-radius: 12px;
    padding: 20px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
}

.ad-block-label {
    position: absolute;
    top: 8px;
    right: 8px;
    background: rgba(108, 117, 125, 0.8);
    color: white;
    font-size: 10px;
    padding: 3px 8px;
    border-radius: 4px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    font-weight: 600;
}

.ad-block-content {
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 90px;
}

.ad-block-content img {
    max-width: 100%;
    height: auto;
    display: block;
}

@media print {
    .ad-block-container {
        display: none !important;
    }
}
</style>

<div class="container mt-4 mb-5">
    <!-- Заголовок отчета -->
    <div class="report-header">
        <div class="report-header-content">
            <div class="report-badge">
                <i class="fas fa-shield-check"></i>
            </div>
            <div class="report-header-text">
                <h1>Отчёт по открытым сведениям</h1>
                <?php if(!empty($report['scenario_title'])): ?><p class="mb-2"><?=sanitize($report['scenario_title'])?></p><?php endif; ?>
                <div class="report-meta">
                    <span class="report-meta-item">
                        <i class="fas fa-calendar"></i>
                        <?php echo date('d.m.Y H:i', strtotime($report['created_at'])); ?>
                    </span>
                    <span class="report-meta-item">
                        <i class="fas fa-clock"></i>
                        Время обработки: <?php echo (float)$report['processing_time']; ?> сек.
                    </span>
                    <span class="report-meta-item">
                        <i class="fas fa-hashtag"></i>
                        ID: <?php echo htmlspecialchars($report_id); ?>
                    </span>
                </div>
            </div>
        </div>
        <div class="report-header-actions">
            <button data-portfolio-print class="btn btn-secondary">
                <i class="fas fa-print me-2"></i>Печать
            </button>
            <button data-portfolio-copy class="btn btn-primary">
                <i class="fas fa-link me-2"></i>Копировать ссылку
            </button>
        </div>
    </div>
    
    <!-- Информация о запросе -->
    <div class="report-query-info">
        <div class="report-query-label">Объект проверки:</div>
        <div class="report-query-value">
            <?php 
            $icon = $report['input_type'] === 'website' ? 'fa-globe' : 'fa-id-card';
            echo "<i class='fas $icon me-2'></i>";
            echo htmlspecialchars($report['input_value']); 
            ?>
        </div>
    </div>
    
    <!-- Навигация по разделам -->
    <div class="report-nav">
        <div class="report-nav-title">Разделы отчета:</div>
        <div class="report-nav-items">
            <?php
            $section_names = [
                1 => 'Публичные реквизиты',
                2 => 'Задача и контекст',
                3 => 'Что сверить в документах',
                4 => 'Источники и состав сведений',
                5 => 'Итог и следующий шаг'
            ];
            
            for ($i = 1; $i <= 5; $i++) {
                if (!empty($report["result_$i"])) {
                    echo "<a href='#section-$i' class='report-nav-item'>";
                    echo "<span class='report-nav-number'>$i</span>";
                    echo "<span class='report-nav-text'>" . $section_names[$i] . "</span>";
                    echo "</a>";
                }
            }
            ?>
        </div>
    </div>
    
    <!-- Контент отчета -->
    <div class="report-body">
        <?php
        // Отображаем результаты каждого промта с рекламными блоками между ними
        for ($i = 1; $i <= 5; $i++) {
            $result_field = "result_$i";
            $content = $report[$result_field];
            
            if (!empty($content)) {
                echo "<div class='report-section' id='section-$i'>\n";
                echo "<div class='report-section-header'>\n";
                echo "<h2><span class='section-number'>$i</span>" . $section_names[$i] . "</h2>\n";
                echo "</div>\n";
                echo "<div class='report-section-content'>\n";
                // Сначала экранируем HTML, потом делаем ссылки кликабельными, потом переводы строк
                $processed = htmlspecialchars($content);
                $processed = makeLinksClickable($processed);
                $processed = nl2br($processed);
                echo $processed;
                echo "</div>\n";
                echo "</div>\n\n";
                
                // Вставляем рекламный блок после каждой секции (кроме последней)
                if ($i < 5 && !empty($ad_blocks[$i])) {
                    echo "<div class='ad-block-container'>\n";
                    echo "<div class='ad-block-wrapper'>\n";
                    echo "<span class='ad-block-label'>Информационный блок</span>\n";
                    echo "<div class='ad-block-content'>\n";
                    echo portfolio_safe_html($ad_blocks[$i]);
                    echo "</div>\n";
                    echo "</div>\n";
                    echo "</div>\n\n";
                }
            }
        }
        ?>
    </div>
    
    <!-- Нижний блок с действиями -->
    <div class="report-footer">
        <div class="report-footer-info">
            <i class="fas fa-info-circle me-2"></i>
            Учебный сценарий на открытых реквизитах компании. Состав сведений и первоисточники приведены в разделе 4.
        </div>
        <div class="report-footer-actions">
            <a href="<?php echo BASE_URL; ?>" class="btn btn-outline-primary">
                <i class="fas fa-home me-2"></i>На главную
            </a>
            <button data-portfolio-print class="btn btn-primary">
                <i class="fas fa-download me-2"></i>Сохранить отчет
            </button>
        </div>
    </div>
</div>

<script nonce="<?=sanitize($GLOBALS['portfolio_nonce'])?>">
function copyLink() {
    const link = window.location.href;
    navigator.clipboard.writeText(link).then(() => {
        const btn = event.target.closest('button');
        const originalHtml = btn.innerHTML;
        btn.innerHTML = '<i class="fas fa-check me-2"></i>Скопировано!';
        btn.classList.add('btn-success');
        btn.classList.remove('btn-primary');
        
        setTimeout(() => {
            btn.innerHTML = originalHtml;
            btn.classList.remove('btn-success');
            btn.classList.add('btn-primary');
        }, 2000);
    });
}

// Smooth scroll для навигации
document.querySelectorAll('.report-nav-item').forEach(item => {
    item.addEventListener('click', function(e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    });
});
</script>

<?php include_once __DIR__.'/includes/report-footer.php'; ?>
