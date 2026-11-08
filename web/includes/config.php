<?php
declare(strict_types=1);

// Installation settings are supplied outside the public web directory.
$portfolioConfigPath = getenv('PROVERKA_DEMO_CONFIG') ?: '/etc/proverka/portfolio-demo.php';
$portfolioWebRoot = realpath(dirname(__DIR__));
$portfolioResolvedConfig = realpath($portfolioConfigPath);
if ($portfolioResolvedConfig === false || !is_file($portfolioResolvedConfig) || !is_readable($portfolioResolvedConfig)
    || str_starts_with($portfolioResolvedConfig . DIRECTORY_SEPARATOR, $portfolioWebRoot . DIRECTORY_SEPARATOR)) {
    http_response_code(503);
    exit('Демонстрационная версия временно недоступна.');
}
$portfolioConfig = require $portfolioResolvedConfig;
$portfolioConfigValid = is_array($portfolioConfig);
foreach (['host', 'database', 'username', 'password', 'base_url', 'session_path'] as $portfolioRequiredKey) {
    $portfolioValue = $portfolioConfigValid ? ($portfolioConfig[$portfolioRequiredKey] ?? null) : null;
    if (!is_string($portfolioValue) || $portfolioValue === '' || str_contains($portfolioValue, "\0")) {
        $portfolioConfigValid = false;
        break;
    }
}
$portfolioUrl = $portfolioConfigValid ? parse_url($portfolioConfig['base_url']) : false;
$portfolioSessions = $portfolioConfigValid ? realpath($portfolioConfig['session_path']) : false;
if (!$portfolioConfigValid
    || !preg_match('/^[A-Za-z0-9_]{1,64}$/D', $portfolioConfig['database'])
    || !$portfolioUrl || !in_array($portfolioUrl['scheme'] ?? '', ['http', 'https'], true)
    || empty($portfolioUrl['host']) || isset($portfolioUrl['user']) || isset($portfolioUrl['pass'])
    || isset($portfolioUrl['query']) || isset($portfolioUrl['fragment'])
    || !in_array($portfolioUrl['path'] ?? '', ['', '/'], true)
    || preg_match('/[\r\n]/', $portfolioConfig['base_url'])
    || $portfolioSessions === false || !is_dir($portfolioSessions) || !is_writable($portfolioSessions)
    || str_starts_with($portfolioSessions . DIRECTORY_SEPARATOR, $portfolioWebRoot . DIRECTORY_SEPARATOR)) {
    http_response_code(503);
    exit('Демонстрационная версия временно недоступна.');
}
define('DB_HOST', $portfolioConfig['host'] ?? 'localhost');
define('DB_NAME', $portfolioConfig['database']);
define('DB_USER', $portfolioConfig['username']);
define('DB_PASS', $portfolioConfig['password']);
define('BASE_URL', rtrim($portfolioConfig['base_url'], '/') . '/');
define('PORTFOLIO_READ_ONLY', true);
define('OPENAI_API_KEY', '');
define('OPENROUTER_API_KEY', '');
define('PERPLEXITY_API_KEY', '');
define('SERPER_API_KEY', '');

function connectDB(): mysqli {
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $db = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    $db->set_charset('utf8mb4');
    return $db;
}
function sanitize($value): string { return htmlspecialchars(trim((string)$value), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function isLoggedIn(): bool { return isset($_SESSION['portfolio_user_id'], $_SESSION['portfolio_role']); }
function isAdmin(): bool { return isLoggedIn() && $_SESSION['portfolio_role'] === 'admin'; }
function redirect($url): never {
    $url = (string)$url;
    if (preg_match('/[\r\n]/', $url) || str_contains($url,'\\')) $url = '/';
    if (preg_match('#^https?://#i', $url)) {
        if (!str_starts_with($url,BASE_URL)) $url = '/';
    } else { $url = '/' . ltrim($url, '/'); }
    if (str_starts_with($url, '//')) $url = '/';
    header('Location: ' . $url, true, 303);
    exit;
}
function checkMaintenanceMode(): void { /* The public portfolio has no writable maintenance mode. */ }
require_once __DIR__ . '/portfolio.php';
portfolio_bootstrap($portfolioConfig);
