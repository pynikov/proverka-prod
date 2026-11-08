<?php
declare(strict_types=1);

// Local preview only: php -S 127.0.0.1:8080 -t web deploy/router.php
return (static function (): bool {
$web = realpath(dirname(__DIR__) . '/web');
$path = rawurldecode((string)(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/'));
$error = static function (int $status): never {
    http_response_code($status);
    header('Content-Type: text/html; charset=utf-8');
    header('Cache-Control: no-store');
    header('X-Content-Type-Options: nosniff');
    $folder = getenv('PROVERKA_ERROR_PAGES') ?: __DIR__ . '/error-pages';
    $page = $folder . '/' . $status . '.html';
    if (is_file($page)) {
        readfile($page);
    } else {
        echo '<!doctype html><html lang="ru"><meta charset="utf-8"><title>Страница недоступна</title><h1>Страница недоступна</h1><a href="/">На главную</a></html>';
    }
    exit;
};
if ($web === false || str_contains($path, "\0") || str_contains($path, '\\')
    || preg_match('#(?:^|/)\.#', $path)) {
    $error(404);
}
if (preg_match('#^/(?:vendor|config|core|includes|templates|logs|backups|uploads|blog_uploads|private|tests|tools)(?:/|$)#', $path)
    || preg_match('#\.(?:sql|log|bak|ini|old|orig|md|sh|py|tar|gz|zip|7z|sqlite|db|env|json|ya?ml)$#i', $path)
    || preg_match('#^/(?:router|config|db|auth|functions|helpers|header|footer|install|compare_environments|fix_hosting_config|fix_permissions|db_test|info|test|import_questions|update_admin_password)\.php$#', $path)) {
    $error(404);
}
if ($path === '/logout') {
    $_SERVER['SCRIPT_FILENAME'] = $web . '/logout.php';
    $_SERVER['SCRIPT_NAME'] = $_SERVER['PHP_SELF'] = '/logout.php';
    require $web . '/logout.php';
    return true;
}
$file = realpath($web . $path);
if ($file === false || !str_starts_with($file . DIRECTORY_SEPARATOR, $web . DIRECTORY_SEPARATOR)) {
    $error(404);
}
return false;
})();
