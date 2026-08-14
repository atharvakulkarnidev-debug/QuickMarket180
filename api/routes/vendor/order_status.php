<?php
require_once __DIR__.'/../../../lib/guards.php';
require_once __DIR__.'/../../../lib/response.php';
$auth = require_vendor();
$pdo = pdo();
$orderId = (int)($_GET['order_id'] ?? 0);
$req = json_decode(file_get_contents('php://input'), true);
$new = $req['status'] ?? '';

$ord = $pdo->prepare("SELECT o.* FROM orders o JOIN vendors v ON v.id=o.vendor_id WHERE o.id=? AND v.owner_id=?");
$ord->execute([$orderId,$auth['id']]);
$o = $ord->fetch();
if (!$o) json_resp(['error'=>'Not found'],404);

$allowed = ['ACCEPTED','PREPARING','DISPATCHED','CANCELLED'];
if (!in_array($new,$allowed)) json_resp(['error'=>'Invalid status'],422);
$pdo->beginTransaction();
$pdo->prepare("UPDATE orders SET status=? WHERE id=?")->execute([$new,$orderId]);
$pdo->prepare("INSERT INTO tracking_events(order_id,label,details) VALUES (?,?,?)")->execute([$orderId,$new,'Vendor updated']);
$pdo->commit();
json_resp(['message'=>'Status updated']);
