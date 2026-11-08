<?php
declare(strict_types=1);
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
$failures = [];
if (PHP_VERSION_ID < 80300) $failures[] = 'Требуется PHP 8.3 или новее.';
foreach (['mysqli', 'dom', 'mbstring', 'json', 'session', 'filter', 'hash'] as $extension) {
    if (!extension_loaded($extension)) $failures[] = 'Не установлено расширение: ' . $extension;
}
$config = getenv('PROVERKA_DEMO_CONFIG');
if (!$config || !is_file($config) || !is_readable($config)) $failures[] = 'Укажите читаемый внешний PROVERKA_DEMO_CONFIG.';
if ($failures) {
    fwrite(STDERR, implode(PHP_EOL, $failures) . PHP_EOL);
    exit(1);
}
require dirname(__DIR__) . '/web/includes/config.php';
try {
    $db = connectDB();
    $expected = ['ad_blocks', 'admin_notes', 'auth_logs', 'file_snapshots', 'maintenance_settings', 'meta_settings', 'pages', 'payment_settings', 'payment_transactions', 'prompts', 'reports', 'request_logs', 'smtp_settings', 'ticket_replies', 'tickets', 'user_activity', 'users'];
    $actual = array_column($db->query('SHOW TABLES')->fetch_all(MYSQLI_NUM), 0);
    sort($actual);
    if ($actual !== $expected) throw new RuntimeException('Структура базы не совпадает с поставкой.');
    $counts = [];
    foreach ($expected as $table) $counts[$table] = (int)$db->query('SELECT COUNT(*) FROM `' . $table . '`')->fetch_row()[0];
    echo json_encode(['status' => 'ok', 'php' => PHP_VERSION, 'read_only' => PORTFOLIO_READ_ONLY, 'tables' => count($expected), 'rows' => array_sum($counts), 'counts' => $counts], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) . PHP_EOL;
    $db->close();
} catch (Throwable $error) {
    fwrite(STDERR, "Не удалось проверить структуру и чтение базы. Проверьте внешний конфиг и импорт.\n");
    exit(1);
}
