<?php
require_once __DIR__.'/config.php';
$portfolioIsLanding=($GLOBALS['portfolio_route']??'')==='index.php';
$portfolioBrand='Проверка контрагентов';
$portfolioBaseTitle=trim((string)($pageTitle??'Демонстрация'));
if($portfolioBaseTitle==='')$portfolioBaseTitle='Демонстрация';
$portfolioTitle=$portfolioIsLanding?'Проверка контрагентов — демонстрационный веб-проект':(str_ends_with($portfolioBaseTitle,$portfolioBrand)?$portfolioBaseTitle:$portfolioBaseTitle.' · '.$portfolioBrand);
$portfolioDescription=$portfolioIsLanding?'Демонстрационный прототип сервиса проверки контрагентов: кабинет клиента, примеры отчётов, обращения и панель администратора. Вымышленные данные, доступ только на чтение.':($metaDescription??'Демонстрационные экраны сервиса проверки контрагентов.');
$portfolioCanonical=rtrim(BASE_URL,'/').($portfolioIsLanding?'/':('/'.($GLOBALS['portfolio_route']??'')));
if(($GLOBALS['portfolio_route']??'')==='page.php'&&isset($_GET['slug']))$portfolioCanonical.='?slug='.rawurlencode($_GET['slug']);
?>
<!doctype html><html lang="ru"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?=sanitize($portfolioTitle)?></title><meta name="description" content="<?=sanitize($portfolioDescription)?>"><link rel="icon" type="image/svg+xml" href="/assets/favicon.svg"><link rel="canonical" href="<?=sanitize($portfolioCanonical)?>"><link rel="stylesheet" href="/assets/vendor/bootstrap.min.css"><link rel="stylesheet" href="/assets/vendor/fontawesome/css/all.min.css"><link rel="stylesheet" href="/css/admin-style.css"><link rel="stylesheet" href="/css/portfolio.css"><link rel="stylesheet" href="/css/ui-audit.css?v=20261108-1"><script src="/js/ui-audit.js?v=20261108-1" defer></script><script nonce="<?=sanitize($GLOBALS['portfolio_nonce'])?>" src="/assets/vendor/bootstrap.bundle.min.js" defer></script><script nonce="<?=sanitize($GLOBALS['portfolio_nonce'])?>" src="/js/portfolio.js" defer></script><link rel="stylesheet" href="/css/demo-rail.css"><script src="/js/demo-rail.js" defer></script></head><body><?php require __DIR__.'/demo-access.php'; ?>
<header class="pf-head"><div class="pf-wrap pf-nav"><a class="pf-brand" href="/"><svg viewBox="0 0 64 64" aria-hidden="true"><path d="M32 5 56 15v19c0 13-11 21-24 27C19 55 8 47 8 34V15Z" fill="#1d5ed9"/><path d="m20 32 8 8 17-19" fill="none" stroke="white" stroke-width="6" stroke-linecap="round"/></svg><span>Проверка контрагентов</span></a><nav class="pf-links" aria-label="Основная навигация"><a href="/">О проекте</a><?php if(isLoggedIn()):?><a href="<?=isAdmin()?'/admin-dashboard.php':'/user-dashboard.php'?>">Кабинет</a><a href="/login.php?switch=1">Сменить роль</a><form method="post" action="/logout.php" data-demo-session><input type="hidden" name="csrf" value="<?=sanitize(portfolio_csrf())?>"><button class="btn btn-outline-secondary btn-sm" type="submit">Выйти</button></form><?php else:?><a class="pf-btn pf-btn-primary" href="/login.php">Открыть демо</a><?php endif;?></nav></div></header>

<main class="pf-main"><div class="pf-wrap">

