<?php
require_once __DIR__.'/../../../lib/guards.php';
require_once __DIR__.'/../../../lib/response.php';
$auth = require_delivery();
$pdo = pdo();
$orderId = (int)($_GET['order_id'] ?? 0);
$req = json_decode(file_get_contents('php://input'), true);
$lat = $req['lat'] ?? null; $lng = $req['lng'] ?? null;
$action = $req['status'] ?? '';

$allowed = ['ASSIGNED','PICKED','EN_ROUTE','NEARBY','DELIVERED','FAILED'];
if (!in_array($action,$allowed)) json_resp(['error'=>'Invalid status'],422);

$pdo->beginTransaction();
$da = $pdo->prepare("SELECT * FROM delivery_assignments WHERE order_id=? FOR UPDATE");
$da->execute([$orderId]);
$assign = $da->fetch();
if (!$assign) json_resp(['error'=>'Order not assignable'],404);

if ($assign['partner_id'] && $assign['partner_id'] != $auth['id']) json_resp(['error'=>'Already assigned'],409);
if (!$assign['partner_id']) {
  $pdo->prepare("UPDATE delivery_assignments SET partner_id=?, assigned_at=NOW() WHERE order_id=?")->execute([$auth['id'],$orderId]);
}
$pdo->prepare("UPDATE delivery_assignments SET status=? WHERE order_id=?")->execute([$action,$orderId]);
if ($action==='DELIVERED'){
  $pdo->prepare("UPDATE orders SET status='DELIVERED' WHERE id=?")->execute([$orderId]);
}
$pdo->prepare("INSERT INTO tracking_events(order_id,label,lat,lng) VALUES (?,?,?,?)")->execute([$orderId,$action,$lat,$lng]);
$pdo->commit();
json_resp(['message'=>'Updated']);
