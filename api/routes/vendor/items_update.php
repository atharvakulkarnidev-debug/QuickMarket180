<?php
require_once __DIR__.'/../../../lib/guards.php';
require_once __DIR__.'/../../../lib/response.php';
$auth = require_vendor();
$pdo = pdo();
$id = (int)($_GET['id'] ?? 0);
$req = json_decode(file_get_contents('php://input'), true);
$ven = $pdo->prepare("SELECT v.id FROM vendors v JOIN items i ON i.vendor_id=v.id WHERE i.id=? AND v.owner_id=?");
$ven->execute([$id,$auth['id']]);
if (!$ven->fetch()) json_resp(['error'=>'Not found'],404);
$fields = []; $vals=[];
foreach(['name','description','price_paise','stock','veg','is_active'] as $k){
  if (isset($req[$k])) { $fields[]="$k=?"; $vals[]=$req[$k]; }
}
if (!$fields) json_resp(['message'=>'Nothing to update']);
$vals[]=$id;
$pdo->prepare("UPDATE items SET ".implode(',', $fields)." WHERE id=?")->execute($vals);
json_resp(['message'=>'Updated']);
