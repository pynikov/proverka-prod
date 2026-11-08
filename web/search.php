<?php
require_once __DIR__.'/includes/config.php';
header('X-Robots-Tag: noindex, follow');
$q=trim((string)($_GET['q']??''));
if(in_array(strtolower(rtrim($q,'/')),['sberbank.ru','https://sberbank.ru','https://www.sberbank.ru'],true))$q='7707083893';
$db=connectDB();$match='%'.strtr($q,['!'=>'!!','%'=>'!%','_'=>'!_']).'%';
$registrationMatch=preg_match('/^[0-9]{13,15}$/D',$q)?$match:null;
$predicate="(company_name LIKE ? ESCAPE '!' OR input_value LIKE ? ESCAPE '!' OR inn LIKE ? ESCAPE '!' OR result_1 LIKE ? ESCAPE '!')";
if(!isLoggedIn()){
 $ids=portfolio_public_report_ids();$stmt=$db->prepare('SELECT report_id,company_name,input_value,status,created_at FROM reports WHERE report_id IN (?,?) AND '.$predicate.' ORDER BY created_at DESC');$stmt->bind_param('ssssss',$ids[0],$ids[1],$match,$match,$match,$registrationMatch);
}elseif(isAdmin()){
 $stmt=$db->prepare('SELECT report_id,company_name,input_value,status,created_at FROM reports WHERE '.$predicate.' ORDER BY created_at DESC LIMIT 40');$stmt->bind_param('ssss',$match,$match,$match,$registrationMatch);
}else{
 $uid=(int)$_SESSION['portfolio_user_id'];$stmt=$db->prepare('SELECT report_id,company_name,input_value,status,created_at FROM reports WHERE user_id=? AND '.$predicate.' ORDER BY created_at DESC LIMIT 40');$stmt->bind_param('issss',$uid,$match,$match,$match,$registrationMatch);
}
$stmt->execute();$rows=$stmt->get_result()->fetch_all(MYSQLI_ASSOC);$db->close();
$pageTitle='Поиск по отчётам';require __DIR__.'/includes/public-header.php';
$statuses=['completed'=>'Готов','pending'=>'Ожидает обработки','processing'=>'В обработке','failed'=>'Ошибка'];
?>
<main class="container pf-search-page"><header class="pf-search-heading"><h1>Поиск по отчётам</h1><p>Найдите компанию по названию, ИНН, ОГРН или адресу сайта.</p></header>
<form class="pf-search-form" method="get"><label class="visually-hidden" for="report-search">Компания или реквизиты</label><input class="form-control" id="report-search" type="search" name="q" maxlength="100" value="<?=sanitize($q)?>" placeholder="Например: Сбербанк или 7707083893"><button class="btn btn-primary" type="submit"><i class="fas fa-search" aria-hidden="true"></i> Найти</button></form>
<div class="pf-search-grid"><?php foreach($rows as $row):?><article class="card pf-search-card"><div class="card-body"><span class="badge <?= $row['status']==='completed'?'bg-success':'bg-primary' ?>"><?=sanitize($statuses[$row['status']]??'Обновляется')?></span><h2 class="h4 mt-3"><?=sanitize($row['company_name'])?></h2><p><?=sanitize($row['input_value'])?></p><a class="btn btn-outline-primary" href="/report.php?id=<?=sanitize($row['report_id'])?>">Посмотреть отчёт <i class="fas fa-arrow-right" aria-hidden="true"></i></a></div></article><?php endforeach;?></div>
<?php if(!$rows):?><section class="pf-search-empty"><h2 class="h4">Ничего не найдено</h2><p>Попробуйте другое название или реквизиты. Публичные примеры доступны по запросам «Сбербанк» и «Яндекс».</p><a class="btn btn-outline-primary" href="/search.php">Все доступные отчёты</a></section><?php endif;?>
</main><?php require __DIR__.'/includes/public-footer.php'; ?>
