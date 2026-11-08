<?php
require_once __DIR__.'/includes/config.php';
$errors=[];
if(($_SERVER['REQUEST_METHOD']??'GET')==='POST'){
    $token=$_POST['csrf']??'';$role=$_POST['demo_role']??'';
    if(!is_string($token)||!hash_equals(portfolio_csrf(),$token))portfolio_error(403,'Обновите страницу выбора роли и повторите вход.');
    $origin=$_SERVER['HTTP_ORIGIN']??'';
    if($origin!==''&&rtrim($origin,'/')!==rtrim(BASE_URL,'/'))portfolio_error(403,'Источник запроса не прошёл проверку.');
    $accounts=['client'=>2,'client-other'=>3,'admin'=>1];
    if(!is_string($role)||!isset($accounts[$role]))portfolio_error(400,'Выберите одну из демонстрационных ролей.');
    $id=$accounts[$role];$db=connectDB();$stmt=$db->prepare('SELECT id,email,role,status FROM users WHERE id=?');$stmt->bind_param('i',$id);$stmt->execute();$user=$stmt->get_result()->fetch_assoc();$db->close();
    if(!$user||$user['status']!=='active')portfolio_error(503,'Демонстрационная учётная запись временно недоступна.');
    $_SESSION=[];session_regenerate_id(true);
    $_SESSION=['portfolio_user_id'=>(int)$user['id'],'portfolio_role'=>$user['role'],'user_id'=>(int)$user['id'],'user_email'=>$user['email'],'user_role'=>$user['role'],'admin_logged_in'=>true,'user_logged_in'=>true,'admin_id'=>(int)$user['id'],'admin_role'=>$user['role']];
    portfolio_csrf();redirect($user['role']==='admin'?'/admin-dashboard.php':'/user-dashboard.php');
}
$pageTitle='Выбор демонстрации';require __DIR__.'/includes/header.php';
$roles=[['client','Кабинет клиента','Подборка отчётов, история оплат и обращения в поддержку.'],['client-other','Другой клиент','Отдельная история запросов и собственные обращения.'],['admin','Администратор','Сводная панель, реестры, содержание и настройки.']];
?>
<div class="text-center"><div class="pf-badge">Демонстрационный доступ</div><h1 class="pf-page-title mt-2">Посмотрите проект с разных сторон</h1><p>Пароль и регистрация не нужны. Учебные кабинеты содержат демонстрационную историю; в отчётах использованы открытые реквизиты компаний.</p></div>
<div class="pf-demo-role"><?php foreach($roles as [$key,$title,$description]):?><form class="pf-card" method="post" action="/login.php" data-demo-session><input type="hidden" name="csrf" value="<?=sanitize(portfolio_csrf())?>"><input type="hidden" name="demo_role" value="<?=sanitize($key)?>"><h2 class="h4"><?=sanitize($title)?></h2><p><?=sanitize($description)?></p><button class="pf-btn pf-btn-primary" type="submit">Открыть демо</button></form><?php endforeach;?></div><p class="text-center text-muted">Демонстрационные кабинеты доступны для просмотра.</p>
<?php require __DIR__.'/includes/footer.php'; ?>
