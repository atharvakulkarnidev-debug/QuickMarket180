<?php
require_once __DIR__.'/../../../lib/guards.php';
require_once __DIR__.'/../../../lib/response.php';
$auth = require_admin();
$pdo = pdo();
$vendorId = (int)($_GET['vendor_id'] ?? 0);
$req = json_decode(file_get_contents('php://input'), true);
$fields=[]; $vals=[];
foreach(['is_open','commission_pct'] as $k){
  if (isset($req[$k])) { $fields[]="$k=?"; $vals[]=$req[$k]; }
}
if (!$fields) json_resp(['message'=>'Nothing to update']);
$vals[]=$vendorId;
$pdo->prepare("UPDATE vendors SET ".implode(',', $fields)." WHERE id=?")->execute($vals);
json_resp(['message'=>'Vendor updated']);
