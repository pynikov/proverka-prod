<?php
require_once __DIR__.'/includes/config.php';
if(in_array($_SERVER['REQUEST_METHOD']??'GET',['GET','HEAD'],true)){
    if(!isLoggedIn())redirect('/login.php');
    $pageTitle='Выход из кабинета';require __DIR__.'/includes/header.php';
    ?><section class="pf-state-card"><span class="pf-badge">Личный кабинет</span><h1>Выйти из кабинета?</h1><p>После выхода можно выбрать другую роль и продолжить знакомство с проектом.</p><div class="pf-state-actions"><form method="post" action="/logout.php" data-demo-session><input type="hidden" name="csrf" value="<?=sanitize(portfolio_csrf())?>"><button class="pf-btn pf-btn-primary" type="submit">Выйти</button></form><a class="pf-btn" href="<?=isLoggedIn()?(isAdmin()?'/admin-dashboard.php':'/user-dashboard.php'):'/'?>">Остаться</a></div></section><?php
    require __DIR__.'/includes/footer.php';exit;
}
if(($_SERVER['REQUEST_METHOD']??'GET')!=='POST'){header('Allow: GET, HEAD, POST');portfolio_error(405,'Выберите действие на странице выхода.');}
$origin=$_SERVER['HTTP_ORIGIN']??'';if($origin!==''&&rtrim($origin,'/')!==rtrim(BASE_URL,'/'))portfolio_error(403,'Источник запроса не прошёл проверку.');
$token=$_POST['csrf']??'';if(!is_string($token)||!hash_equals(portfolio_csrf(),$token))portfolio_error(403,'Обновите страницу перед выходом.');
$_SESSION=[];setcookie(session_name(),'', ['expires'=>time()-3600,'path'=>'/','secure'=>str_starts_with(BASE_URL,'https://'),'httponly'=>true,'samesite'=>'Lax']);session_destroy();redirect('/');
