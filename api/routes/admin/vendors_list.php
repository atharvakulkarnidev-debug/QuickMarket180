<?php
require_once __DIR__.'/../../../lib/guards.php';
require_once __DIR__.'/../../../lib/response.php';
$auth = require_admin();
$pdo = pdo();
$rows = $pdo->query("SELECT id,name,category_id,is_open,commission_pct FROM vendors ORDER BY id DESC")->fetchAll();
json_resp($rows);
