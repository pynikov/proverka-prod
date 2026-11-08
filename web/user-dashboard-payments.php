<?php
require_once __DIR__.'/includes/config.php';
if(!isset($user_id,$conn))exit;
$stmt=$conn->prepare('SELECT p.invoice_id,p.amount,p.description,p.status,p.paid_at,p.created_at,p.report_id,r.scenario_title FROM payment_transactions p LEFT JOIN reports r ON r.report_id=p.report_id AND r.user_id=p.user_id WHERE p.user_id=? ORDER BY p.created_at DESC,p.id DESC');
$stmt->bind_param('i',$user_id);$stmt->execute();$operations=$stmt->get_result()->fetch_all(MYSQLI_ASSOC);$stmt->close();
$labels=['success'=>['Оплачено','success'],'pending'=>['Ожидает оплаты','warning'],'failed'=>['Не завершено','secondary'],'cancelled'=>['Отменено','secondary']];
?>
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4"><h3 class="mb-0">История оплат</h3><span class="badge bg-light text-secondary">Демонстрационные операции</span></div>
<p class="text-muted">Отчёты, суммы и состояние операций собраны в одном месте. Откройте документ, чтобы вернуться к задаче.</p>
<div class="row g-3">
<?php foreach($operations as $operation):[$label,$color]=$labels[$operation['status']]??['Состояние уточняется','secondary']; ?>
<div class="col-12 col-lg-6"><article class="card h-100 border-0 shadow-sm"><div class="card-body p-4">
<div class="d-flex justify-content-between align-items-start gap-3 mb-3"><span class="text-muted small"><?=sanitize($operation['invoice_id'])?></span><span class="badge bg-<?=$color?>"><?=$label?></span></div>
<h4 class="h6 mb-3"><?=sanitize($operation['scenario_title']?:$operation['description'])?></h4>
<div class="d-flex justify-content-between align-items-end gap-3"><div><strong class="fs-4"><?=number_format((float)$operation['amount'],0,',',' ')?> ₽</strong><div class="small text-muted mt-1"><?=date('d.m.Y H:i',strtotime($operation['created_at']))?></div></div><?php if($operation['report_id']): ?><a class="btn btn-sm btn-outline-primary" href="/report.php?id=<?=sanitize($operation['report_id'])?>">К отчёту</a><?php endif; ?></div>
<?php if($operation['paid_at']): ?><p class="small text-muted mt-3 mb-0">Оплата: <?=date('d.m.Y H:i',strtotime($operation['paid_at']))?></p><?php endif; ?>
</div></article></div>
<?php endforeach; ?>
<?php if(!$operations): ?><p class="text-muted">Здесь появятся операции по вашим отчётам.</p><?php endif; ?>
</div>
