<?php
declare(strict_types=1);

function portfolio_error(int $status, string $message): never {
    http_response_code($status);
    if(str_starts_with((string)($_SERVER['SCRIPT_NAME']??''),'/api/')){
        header('Content-Type: application/json; charset=utf-8');header('X-Robots-Tag: noindex, nofollow');
        echo json_encode(['error'=>$message,'read_only'=>true],JSON_UNESCAPED_UNICODE|JSON_HEX_TAG);exit;
    }
    header('Content-Type: text/html; charset=utf-8');
    header('X-Robots-Tag: noindex, nofollow');
    while(ob_get_level()>0)ob_end_clean();
    if(session_status()!==PHP_SESSION_ACTIVE)session_start();
    $GLOBALS['portfolio_nonce']??=base64_encode(random_bytes(18));
    $titles=[400=>'Проверьте параметры',401=>'Требуется вход',403=>'Действие недоступно',404=>'Страница не найдена',405=>'Действие недоступно',413=>'Запрос слишком большой',503=>'Сервис временно недоступен'];
    $pageTitle=$titles[$status]??'Не удалось открыть страницу';
    require __DIR__.'/header.php';
    echo '<section class="pf-state-card"><span class="pf-badge">'.(int)$status.'</span><h1>'.sanitize($pageTitle).'</h1><p>'.sanitize($message).'</p><div class="pf-state-actions"><a class="pf-btn pf-btn-primary" href="/">На главную</a><a class="pf-btn" href="/login.php">Выбрать кабинет</a></div></section>';
    require __DIR__.'/footer.php';
    exit;
}
function portfolio_csrf(): string {
    return $_SESSION['portfolio_csrf'] ??= bin2hex(random_bytes(32));
}
function portfolio_safe_html(string $value): string {
    if ($value === '') return '';
    $doc = new DOMDocument();
    $previous = libxml_use_internal_errors(true);
    $doc->loadHTML('<?xml encoding="utf-8"?><!doctype html><html><body><div id="portfolio-html">' . $value . '</div></body></html>', LIBXML_NONET);
    libxml_clear_errors();libxml_use_internal_errors($previous);
    $root = $doc->getElementById('portfolio-html');
    if (!$root) return sanitize(strip_tags($value));
    $render = function(DOMNode $node) use (&$render): string {
        if ($node instanceof DOMText) return sanitize($node->nodeValue);
        if (!($node instanceof DOMElement)) return '';
        $tag = strtolower($node->tagName);
        if (in_array($tag, ['script','style','iframe','object','embed','form','input','svg','math','template'],true)) return '';
        $children = '';foreach ($node->childNodes as $child) $children .= $render($child);
        if (!in_array($tag,['p','br','h2','h3','h4','ul','ol','li','strong','b','em','i','blockquote','a','table','thead','tbody','tr','th','td','code','pre','div','span'],true)) return $children;
        if ($tag === 'br') return '<br>';
        $attrs = '';
        if ($tag === 'a') {
            $href = trim($node->getAttribute('href'));
            $parts = parse_url($href);
            if ($parts && in_array(strtolower($parts['scheme'] ?? ''),['https','http'],true) && !isset($parts['user']) && !isset($parts['pass']) && !preg_match('/[\x00-\x20]/',$href)) {
                $attrs = ' href="' . sanitize($href) . '" rel="nofollow noopener noreferrer"';
            }
        }
        return '<'.$tag.$attrs.'>'.$children.'</'.$tag.'>';
    };
    $output='';foreach($root->childNodes as $node)$output.=$render($node);
    return $output;
}
function portfolio_public_report_ids():array{return [md5('showcase-company-1'),md5('showcase-company-2')];}
function portfolio_report_access(string $id): void {
    if (!preg_match('/^[a-f0-9]{32}$/D',$id)) portfolio_error(404,'Демонстрационный отчёт не найден.');
    $db=connectDB();$stmt=$db->prepare('SELECT user_id FROM reports WHERE report_id=?');$stmt->bind_param('s',$id);$stmt->execute();$row=$stmt->get_result()->fetch_assoc();$stmt->close();$db->close();
    if (!$row) portfolio_error(404,'Демонстрационный отчёт не найден.');
    if (!in_array($id,portfolio_public_report_ids(),true) && !isAdmin() && (int)$row['user_id']!==(int)($_SESSION['portfolio_user_id']??0)) portfolio_error(403,'Этот отчёт относится к другому демонстрационному клиенту.');
}
function portfolio_bootstrap(array $config): void {
    if (PHP_SAPI==='cli') return;
    ini_set('display_errors','0');ini_set('log_errors','1');
    set_exception_handler(function(Throwable $error): never {
        while(ob_get_level()>0)ob_end_clean();error_log('Proverka portfolio error: '.get_class($error).'; code='.(int)$error->getCode());
        portfolio_error(503,'Не удалось открыть демонстрационную страницу.');
    });
    date_default_timezone_set('Europe/Moscow');
    $nonce=base64_encode(random_bytes(18));$GLOBALS['portfolio_nonce']=$nonce;
    header('X-Content-Type-Options: nosniff');header('X-Frame-Options: DENY');header('Referrer-Policy: strict-origin-when-cross-origin');
    header("Content-Security-Policy: default-src 'self'; script-src 'self' 'nonce-$nonce'; style-src 'self' 'unsafe-inline'; font-src 'self'; img-src 'self' data:; connect-src 'self'; frame-src 'none'; frame-ancestors 'none'; base-uri 'self'; form-action 'self'; object-src 'none'");
    header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
    $file = realpath($_SERVER['SCRIPT_FILENAME'] ?? '') ?: '';
    $root = realpath(dirname(__DIR__)) . DIRECTORY_SEPARATOR;
    if (!str_starts_with($file,$root)) portfolio_error(404,'Страница не найдена.');
    $route=str_replace(DIRECTORY_SEPARATOR,'/',substr($file,strlen($root)));
    $public=in_array($route,['index.php','page.php','services.php','how-it-works.php','faq.php'],true);
    if (session_status()===PHP_SESSION_NONE) {
        ini_set('session.use_strict_mode','1');ini_set('session.use_only_cookies','1');ini_set('session.use_trans_sid','0');
        if (!empty($config['session_path'])) session_save_path($config['session_path']);
        session_name('PROVERKA_PORTFOLIO');
        session_set_cookie_params(['lifetime'=>0,'path'=>'/','secure'=>str_starts_with(BASE_URL,'https://'),'httponly'=>true,'samesite'=>'Lax']);
        if(!$public||isset($_COOKIE['PROVERKA_PORTFOLIO']))session_start();
    }
    if(session_status()===PHP_SESSION_ACTIVE){if(isset($_SESSION['portfolio_last_activity'])&&time()-(int)$_SESSION['portfolio_last_activity']>1800){$_SESSION=[];session_regenerate_id(true);}$_SESSION['portfolio_last_activity']=time();}
    $GLOBALS['portfolio_route']=$route;
    if (str_contains($route,'/') && !in_array($route,['admin/index.php','api/check-progress.php','api/process-prompts.php'],true)) portfolio_error(404,'Страница не найдена.');
    header('X-Robots-Tag: '.($public?'index, follow':'noindex, nofollow, noarchive'));
    header('Cache-Control: private, no-store, max-age=0');
    header('Vary: Cookie');
    // Buffer for clean error pages only; never authorise scripts in rendered data.
    ob_start();
    $method=strtoupper($_SERVER['REQUEST_METHOD']??'GET');
    if ((int)($_SERVER['CONTENT_LENGTH']??0)>16384) portfolio_error(413,'Запрос слишком большой.');
    if (!in_array($method,['GET','HEAD'],true) && !(in_array($route,['login.php','logout.php'],true)&&$method==='POST')) portfolio_error(403,'Демо работает только на чтение. Изменения и внешние запросы отключены.');
    if (count($_GET)>20) portfolio_error(400,'Уточните параметры страницы.');
    foreach($_GET as $key=>$value){
        if (!is_string($value)||strlen($value)>512||preg_match('/[\x00-\x1f<>"\x27]/u',$value)) portfolio_error(400,'Уточните параметры страницы.');
        if (in_array(strtolower((string)$key),['action','delete','del','remove','toggle','create','save','send','process','reset','clear','freeze','unfreeze','upload'],true)) portfolio_error(403,'Изменение данных отключено в демонстрации.');
    }
    foreach(['page','per_page','view','edit','days'] as $numeric)if(isset($_GET[$numeric])&&(!preg_match('/^[0-9]{1,6}$/D',$_GET[$numeric])||(int)$_GET[$numeric]<1))portfolio_error(400,'Проверьте номер страницы или записи.');
    if(isset($_GET['tab'])&&!in_array($_GET['tab'],['reports','logs','profile','payments'],true))portfolio_error(400,'Такого раздела кабинета нет.');
    if(isset($_GET['period'])&&!in_array($_GET['period'],['day','week','month','quarter','year'],true))portfolio_error(400,'Выберите допустимый период.');
    if(in_array($route,['user-dashboard-logs.php','user-dashboard-profile.php','user-dashboard-reports.php','user-dashboard-payments.php'],true))portfolio_error(404,'Раздел открывается из личного кабинета.');
    if (in_array($route,['process.php','process-payment.php','payment-process.php','payment-result.php','api/process-prompts.php','search-init.php','register.php','maintenance-preview.php','payment-choice.php','payment-guest.php','payment-success.php','payment-fail.php'],true)) portfolio_error(403,'Операция отключена: используется демонстрация без оплат, отправок и внешних API.');
    if (str_starts_with($route,'admin-')||$route==='admin/index.php') {
        if (!isLoggedIn()) {if(str_starts_with($route,'api/'))portfolio_error(401,'Сначала выберите демонстрационную роль.');redirect('/login.php');}
        if (!isAdmin()) portfolio_error(403,'Этот раздел доступен в демонстрации администратора.');
    }
    if($route==='report.php'&&!preg_match('/^[a-f0-9]{32}$/D',(string)($_GET['id']??'')))portfolio_error(404,'Отчёт не найден. Проверьте ссылку или выберите доступный пример.');
    if (str_starts_with($route,'user-dashboard')||in_array($route,['support.php','report.php','api/check-progress.php','payment-choice.php','payment-guest.php','payment-success.php','payment-fail.php'],true)) {
        if (!isLoggedIn() && !($route==='report.php'&&in_array((string)($_GET['id']??''),portfolio_public_report_ids(),true))) {if(str_starts_with($route,'api/'))portfolio_error(401,'Сначала выберите демонстрационную роль.');redirect('/login.php');}
    }
    if (in_array($route,['report.php','admin-report-view.php','api/check-progress.php'],true)) portfolio_report_access((string)($_GET['id']??''));
    if ($route==='admin/index.php') redirect('/admin-dashboard.php');
}
