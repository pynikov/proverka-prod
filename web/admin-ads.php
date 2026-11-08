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

$page_title = 'Рекламные блоки';

// Обработка сохранения
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_ads'])) {
    $success = true;
    for ($i = 1; $i <= 5; $i++) {
        $ad_code = isset($_POST['ad_code_' . $i]) ? trim($_POST['ad_code_' . $i]) : '';
        $is_active = isset($_POST['is_active_' . $i]) ? 1 : 0;
        
        $stmt = $conn->prepare("UPDATE ad_blocks SET ad_code = ?, is_active = ? WHERE block_number = ?");
        $stmt->bind_param("sii", $ad_code, $is_active, $i);
        
        if (!$stmt->execute()) {
            $success = false;
        }
    }
    
    if ($success) {
        $success_message = "Рекламные блоки успешно обновлены!";
    } else {
        $error_message = "Произошла ошибка при сохранении рекламных блоков.";
    }
}

// Получаем текущие рекламные блоки
$ad_blocks = [];
$result = $conn->query("SELECT * FROM ad_blocks ORDER BY block_number ASC");
while ($row = $result->fetch_assoc()) {
    $ad_blocks[$row['block_number']] = $row;
}

require_once __DIR__.'/includes/admin-layout-start.php';
?>

<style>
.ads-page {
    padding: 20px 0;
}

.page-header-ads {
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    padding: 40px;
    border-radius: 20px;
    margin-bottom: 30px;
    box-shadow: 0 10px 40px rgba(240, 147, 251, 0.3);
    position: relative;
    overflow: hidden;
}

.page-header-ads::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -10%;
    width: 300px;
    height: 300px;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 50%;
    animation: float 6s ease-in-out infinite;
}

@keyframes float {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-20px); }
}

.page-header-ads h1 {
    color: white;
    font-size: 2.5em;
    font-weight: 700;
    margin: 0 0 10px 0;
    text-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
}

.page-header-ads p {
    color: rgba(255, 255, 255, 0.9);
    font-size: 1.2em;
    margin: 0;
}

.alert-modern {
    padding: 20px 25px;
    border-radius: 15px;
    border: none;
    margin-bottom: 30px;
    display: flex;
    align-items: center;
    font-size: 1.05em;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
    animation: slideInDown 0.5s ease-out;
}

@keyframes slideInDown {
    from {
        opacity: 0;
        transform: translateY(-20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.alert-modern.success {
    background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
    color: white;
}

.alert-modern.error {
    background: linear-gradient(135deg, #eb3349 0%, #f45c43 100%);
    color: white;
}

.alert-modern i {
    font-size: 1.5em;
    margin-right: 15px;
}

.ad-block-card {
    background: white;
    border-radius: 20px;
    padding: 30px;
    margin-bottom: 25px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
    transition: all 0.3s ease;
}

.ad-block-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 40px rgba(0, 0, 0, 0.12);
}

.ad-block-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
    padding-bottom: 15px;
    border-bottom: 3px solid #f0f0f0;
}

.ad-block-title {
    font-size: 1.4em;
    font-weight: 700;
    color: #2d3748;
    display: flex;
    align-items: center;
}

.ad-block-number {
    width: 45px;
    height: 45px;
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    color: white;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.3em;
    font-weight: 700;
    margin-right: 15px;
}

.toggle-switch {
    position: relative;
    display: inline-block;
    width: 60px;
    height: 30px;
}

.toggle-switch input {
    opacity: 0;
    width: 0;
    height: 0;
}

.toggle-slider {
    position: absolute;
    cursor: pointer;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-color: #ccc;
    transition: .4s;
    border-radius: 30px;
}

.toggle-slider:before {
    position: absolute;
    content: "";
    height: 22px;
    width: 22px;
    left: 4px;
    bottom: 4px;
    background-color: white;
    transition: .4s;
    border-radius: 50%;
}

input:checked + .toggle-slider {
    background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
}

input:checked + .toggle-slider:before {
    transform: translateX(30px);
}

.ad-code-textarea {
    width: 100%;
    min-height: 150px;
    padding: 15px;
    border: 2px solid #e2e8f0;
    border-radius: 12px;
    font-family: 'Courier New', monospace;
    font-size: 0.95em;
    resize: vertical;
    transition: all 0.3s ease;
}

.ad-code-textarea:focus {
    outline: none;
    border-color: #f093fb;
    box-shadow: 0 0 0 3px rgba(240, 147, 251, 0.1);
}

.ad-preview {
    margin-top: 20px;
    padding: 20px;
    background: #f7fafc;
    border-radius: 12px;
    border: 2px dashed #cbd5e0;
}

.ad-preview-label {
    font-size: 0.85em;
    color: #718096;
    text-transform: uppercase;
    letter-spacing: 1px;
    font-weight: 600;
    margin-bottom: 15px;
}

.btn-save-modern {
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    color: white;
    border: none;
    padding: 18px 50px;
    font-size: 1.2em;
    font-weight: 700;
    border-radius: 15px;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 8px 25px rgba(240, 147, 251, 0.3);
    width: 100%;
    margin-top: 30px;
}

.btn-save-modern:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 35px rgba(240, 147, 251, 0.4);
}

.info-box-ads {
    background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
    color: white;
    padding: 30px;
    border-radius: 20px;
    margin-top: 30px;
    box-shadow: 0 10px 30px rgba(79, 172, 254, 0.3);
}

.info-box-ads h5 {
    color: white;
    font-weight: 700;
    font-size: 1.3em;
    margin-bottom: 20px;
}

.info-box-ads ul {
    list-style: none;
    padding: 0;
    margin: 0;
}

.info-box-ads ul li {
    padding: 10px 0;
    padding-left: 30px;
    position: relative;
    line-height: 1.6;
}

.info-box-ads ul li:before {
    content: '✓';
    position: absolute;
    left: 0;
    font-weight: bold;
    font-size: 1.2em;
}

.info-box-ads strong {
    color: white;
    font-weight: 600;
}

.helper-text {
    color: #718096;
    font-size: 0.9em;
    margin-top: 8px;
    display: flex;
    align-items: center;
}

.helper-text i {
    margin-right: 8px;
    color: #f093fb;
}
</style>

<!-- Breadcrumb -->
<div class="admin-breadcrumb">
    <ul>
        <li><a href="admin-dashboard.php"><i class="fas fa-home"></i> Главная</a></li>
        <li><?php echo $page_title; ?></li>
    </ul>
</div>

<!-- Page Header -->
<div class="page-header">
    <h1><i class="fas fa-ad me-3"></i><?php echo $page_title; ?></h1>
    <p>Управление рекламными блоками на странице отчетов</p>
</div>

<?php if (isset($success_message)): ?>
    <div class="alert alert-success">
        <i class="fas fa-check-circle me-2"></i><?php echo $success_message; ?>
    </div>
<?php endif; ?>

<?php if (isset($error_message)): ?>
    <div class="alert alert-danger">
        <i class="fas fa-exclamation-circle me-2"></i><?php echo $error_message; ?>
    </div>
<?php endif; ?>

<form method="POST" action="">
    <?php for ($i = 1; $i <= 5; $i++): ?>
        <?php
        $block = isset($ad_blocks[$i]) ? $ad_blocks[$i] : ['ad_code' => '', 'is_active' => 1];
        ?>
        <div class="data-table-wrapper mb-4">
            <div class="data-table-header" style="display: flex; justify-content: space-between; align-items: center;">
                <h3>
                    <span class="badge bg-dark me-2"><?php echo $i; ?></span>
                    Рекламный блок #<?php echo $i; ?>
                </h3>
                <label class="toggle-switch">
                    <input type="checkbox" name="is_active_<?php echo $i; ?>" <?php echo $block['is_active'] ? 'checked' : ''; ?>>
                    <span class="toggle-slider"></span>
                </label>
            </div>
            
            <div class="p-4">
                <label class="form-label fw-bold">
                    <i class="fas fa-code me-2"></i>HTML/JavaScript код рекламы:
                </label>
                <textarea 
                    name="ad_code_<?php echo $i; ?>" 
                    class="form-control"
                    rows="8"
                    style="font-family: monospace; font-size: 0.9rem;"
                    placeholder="Вставьте сюда код рекламного блока (HTML, JavaScript, iframe и т.д.)&#10;&#10;Например:&#10;<img src='https://gifterzz.com/wp-content/uploads/2021/01/Clothing-Woman-Cate-Banner.jpg' style='width: 100%; max-width: 1270px; height: auto;'>"
                ><?php echo htmlspecialchars($block['ad_code']); ?></textarea>
                <div class="text-muted small mt-2">
                    <i class="fas fa-info-circle me-1"></i>
                    Максимальная ширина: 1270px. Высота определяется автоматически.
                </div>

            <?php if (!empty($block['ad_code'])): ?>
            <div class="p-4 bg-light border-top">
                <div class="text-muted mb-2 small">
                    <i class="fas fa-eye me-2"></i><strong>Предварительный просмотр:</strong>
                </div>
                <div style="max-width: 1270px; margin: 0 auto; overflow: hidden;">
                    <?php echo $block['ad_code']; ?>
                </div>
            </div>
            <?php endif; ?>
        </div>
    <?php endfor; ?>

    <button type="submit" name="save_ads" class="btn btn-dark btn-lg">
        <i class="fas fa-save me-2"></i>Сохранить все изменения
    </button>
</form>

<div class="data-table-wrapper mt-4">
    <div class="data-table-header">
        <h3><i class="fas fa-lightbulb me-2"></i>Как это работает</h3>
    </div>
    <div class="p-4">
        <ul class="list-unstyled">
            <li class="mb-2"><i class="fas fa-check text-success me-2"></i><strong>5 рекламных блоков:</strong> Блоки отображаются между разделами отчета на странице report.php</li>
            <li class="mb-2"><i class="fas fa-check text-success me-2"></i><strong>Поддержка любого кода:</strong> HTML, JavaScript, iframe, AdSense, Яндекс.Директ и другие рекламные сети</li>
            <li class="mb-2"><i class="fas fa-check text-success me-2"></i><strong>Адаптивность:</strong> Максимальная ширина 1270px, высота подстраивается автоматически</li>
            <li class="mb-2"><i class="fas fa-check text-success me-2"></i><strong>Активация/деактивация:</strong> Переключатель справа от номера блока включает/выключает показ рекламы</li>
            <li class="mb-2"><i class="fas fa-check text-success me-2"></i><strong>Предпросмотр:</strong> Если код заполнен, будет показан предварительный просмотр внизу карточки</li>
        </ul>
    </div>
</div>

<?php require_once __DIR__.'/includes/admin-layout-end.php'; ?>
