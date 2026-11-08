<?php
require __DIR__ . (in_array((string)($_GET['id']??''),portfolio_public_report_ids(),true)?'/public-footer.php':'/footer.php');
