<?php
require_once __DIR__.'/includes/config.php';
$conn = connectDB();

// Получаем настройки
$settings = $conn->query("SELECT * FROM maintenance_settings WHERE id = 1")->fetch_assoc();
$conn->close();

if (!$settings) {
    $settings = [
        'title' => 'Технические работы',
        'message' => '<h2>Сайт временно недоступен</h2><p>Мы проводим плановые технические работы.</p>',
        'estimated_time' => '',
        'meta_description' => ''
    ];
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($settings['title']); ?></title>
    <?php if (!empty($settings['meta_description'])): ?>
    <meta name="description" content="<?php echo htmlspecialchars($settings['meta_description']); ?>">
    <?php endif; ?>
    <meta name="robots" content="noindex, nofollow">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        :root {
            --primary-color: #3b82f6;
            --secondary-color: #60a5fa;
            --accent-color: #f59e0b;
            --light-color: #f8fafc;
            --dark-color: #334155;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Roboto', 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #3b82f6 0%, #60a5fa 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
            overflow: hidden;
        }
        
        /* Анимированный фон как на сайте */
        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: 
                radial-gradient(circle at 20% 50%, rgba(255, 255, 255, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(255, 255, 255, 0.1) 0%, transparent 50%);
            animation: pulse 4s ease-in-out infinite;
            z-index: 0;
        }
        
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }
        
        .maintenance-container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2);
            max-width: 700px;
            width: 100%;
            overflow: hidden;
            animation: fadeInUp 0.6s ease;
            position: relative;
            z-index: 1;
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .maintenance-header {
            background: linear-gradient(135deg, #3b82f6 0%, #60a5fa 100%);
            color: white;
            padding: 50px 40px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .maintenance-header::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 10%, transparent 10%);
            background-size: 30px 30px;
            animation: moveBackground 20s linear infinite;
        }
        
        @keyframes moveBackground {
            0% { transform: translate(0, 0); }
            100% { transform: translate(30px, 30px); }
        }
        
        .maintenance-icon {
            font-size: 72px;
            margin-bottom: 20px;
            animation: rotate 3s linear infinite;
            position: relative;
            z-index: 1;
        }
        
        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        
        .maintenance-header h1 {
            font-size: 36px;
            margin-bottom: 10px;
            font-weight: 700;
            position: relative;
            z-index: 1;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        
        .maintenance-body {
            padding: 50px 40px;
        }
        
        .maintenance-content {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .maintenance-content h2 {
            color: var(--dark-color);
            font-size: 28px;
            margin-bottom: 20px;
            font-weight: 600;
        }
        
        .maintenance-content p {
            color: #64748b;
            font-size: 18px;
            line-height: 1.8;
            margin-bottom: 15px;
        }
        
        .loading-animation {
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 40px 0;
        }
        
        .loading-dot {
            width: 14px;
            height: 14px;
            background: var(--primary-color);
            border-radius: 50%;
            margin: 0 6px;
            animation: bounce 1.4s infinite ease-in-out both;
        }
        
        .loading-dot:nth-child(1) { animation-delay: -0.32s; }
        .loading-dot:nth-child(2) { animation-delay: -0.16s; background: var(--secondary-color); }
        .loading-dot:nth-child(3) { background: var(--accent-color); }
        
        @keyframes bounce {
            0%, 80%, 100% {
                transform: scale(0);
                opacity: 0.5;
            }
            40% {
                transform: scale(1);
                opacity: 1;
            }
        }
        
        .estimated-time {
            background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
            border-left: 4px solid var(--primary-color);
            padding: 20px 25px;
            margin: 30px 0;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(59, 130, 246, 0.1);
        }
        
        .estimated-time i {
            color: var(--primary-color);
            margin-right: 10px;
            font-size: 20px;
        }
        
        .estimated-time strong {
            color: var(--primary-color);
            font-size: 18px;
        }
        
        .estimated-time span {
            color: var(--dark-color);
            font-size: 18px;
        }
        
        .maintenance-footer {
            text-align: center;
            padding: 40px;
            background: linear-gradient(to bottom, #f8fafc 0%, #f1f5f9 100%);
            border-top: 1px solid #e2e8f0;
        }
        
        .maintenance-footer p {
            color: #64748b;
            font-size: 16px;
            margin-bottom: 15px;
            line-height: 1.6;
        }
        
        .maintenance-footer strong {
            color: var(--dark-color);
            font-size: 18px;
        }
        
        .maintenance-footer .icon-shield {
            color: var(--primary-color);
            font-size: 24px;
            margin-right: 10px;
        }
        
        /* Декоративные элементы */
        .decoration-circle {
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            animation: float 6s ease-in-out infinite;
        }
        
        .circle-1 {
            width: 100px;
            height: 100px;
            top: 10%;
            left: 10%;
            animation-delay: 0s;
        }
        
        .circle-2 {
            width: 150px;
            height: 150px;
            top: 60%;
            right: 10%;
            animation-delay: 2s;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
    </style>
</head>
<body>
    <!-- Декоративные элементы -->
    <div class="decoration-circle circle-1"></div>
    <div class="decoration-circle circle-2"></div>
    
    <div class="maintenance-container">
        <div class="maintenance-header">
            <div class="maintenance-icon">
                <i class="fas fa-tools"></i>
            </div>
            <h1><?php echo htmlspecialchars($settings['title']); ?></h1>
        </div>
        
        <div class="maintenance-body">
            <div class="loading-animation">
                <div class="loading-dot"></div>
                <div class="loading-dot"></div>
                <div class="loading-dot"></div>
            </div>
            
            <div class="maintenance-content">
                <?php echo $settings['message']; ?>
            </div>
            
            <?php if (!empty($settings['estimated_time'])): ?>
            <div class="estimated-time">
                <i class="fas fa-clock"></i>
                <strong>Ориентировочное время:</strong> 
                <span><?php echo htmlspecialchars($settings['estimated_time']); ?></span>
            </div>
            <?php endif; ?>
        </div>
        
        <div class="maintenance-footer">
            <p>
                <i class="fas fa-shield-alt icon-shield"></i>
                <strong>Спасибо за ваше терпение!</strong>
            </p>
            <p>Мы работаем над улучшением качества нашего сервиса проверки контрагентов.</p>
        </div>
    </div>
<?php require_once __DIR__.'/includes/wdsr-attribution.php'; echo wdsr_attribution_html(); ?>
</body>
</html>
