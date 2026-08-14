<?php
require_once __DIR__.'/../../../lib/guards.php';
require_once __DIR__.'/../../../lib/response.php';
$auth = require_vendor();
$pdo = pdo();
$rows = $pdo->prepare("SELECT i.* FROM items i JOIN vendors v ON v.id=i.vendor_id WHERE v.owner_id=? ORDER BY i.id DESC");
$rows->execute([$auth['id']]);
json_resp($rows->fetchAll());
