<?php
require_once __DIR__.'/../../../lib/guards.php';
require_once __DIR__.'/../../../lib/response.php';
$auth = require_vendor();
$pdo = pdo();
$rows = $pdo->prepare("SELECT o.* FROM orders o JOIN vendors v ON v.id=o.vendor_id WHERE v.owner_id=? ORDER BY o.id DESC");
$rows->execute([$auth['id']]);
json_resp($rows->fetchAll());
