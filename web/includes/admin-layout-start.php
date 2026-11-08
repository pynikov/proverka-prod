<?php
require_once __DIR__.'/config.php';
if(!isAdmin())portfolio_error(403,'Выберите демонстрацию администратора.');
require __DIR__.'/header.php';
$portfolioAdminLinks=[
 'Обзор'=>['admin-dashboard.php'=>'Сводная панель','admin-reports.php'=>'Отчёты','admin-users.php'=>'Клиенты','admin-tickets.php'=>'Обращения'],
 'Содержание'=>['admin-pages.php'=>'Страницы','admin-prompts.php'=>'Шаблоны отчётов','admin-ads.php'=>'Информационные блоки'],
 'Настройки'=>['admin-seo-settings.php'=>'Метаданные','admin-sitemap.php'=>'Карта сайта','admin-payment.php'=>'Демо расчётов','admin-smtp-settings.php'=>'Демо почты','admin-maintenance.php'=>'Состояние проекта'],
 'Журналы'=>['admin-logs.php'=>'Регистрации','admin-security.php'=>'Примеры запросов','admin-antivirus.php'=>'Контроль целостности']
];
?>
<div class="pf-side-layout"><aside class="pf-sidebar" aria-label="Разделы администратора"><?php foreach($portfolioAdminLinks as $group=>$links):?><div class="pf-group"><?=sanitize($group)?></div><?php foreach($links as $url=>$label):?><a class="<?=($GLOBALS['portfolio_route']??'')===$url?'active':''?>" href="/<?=sanitize($url)?>"><?=sanitize($label)?></a><?php endforeach;endforeach;?></aside><div class="pf-content">
