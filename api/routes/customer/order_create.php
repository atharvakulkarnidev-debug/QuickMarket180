<?php
require_once __DIR__.'/../../../lib/guards.php';
require_once __DIR__.'/../../../lib/response.php';
$auth = require_customer();
$pdo = pdo();
$req = json_decode(file_get_contents('php://input'), true);
$addressId = (int)($req['address_id'] ?? 0);
$addr = $pdo->prepare("SELECT * FROM addresses WHERE id=? AND user_id=?");
$addr->execute([$addressId,$auth['id']]);
if (!$addr->fetch()) json_resp(['error'=>'Invalid address'],422);

$cart = $pdo->prepare("SELECT * FROM carts WHERE user_id=?");
$cart->execute([$auth['id']]);
$c = $cart->fetch();
if (!$c) json_resp(['error'=>'Cart empty'],422);

$its = $pdo->prepare("SELECT ci.qty, i.* FROM cart_items ci JOIN items i ON i.id=ci.item_id WHERE ci.cart_id=?");
$its->execute([$c['id']]);
$rows = $its->fetchAll();
if (!$rows) json_resp(['error'=>'Cart empty'],422);

$subtotal = 0; foreach($rows as $r){ $subtotal += $r['price_paise']*$r['qty']; }
$deliveryFee = 3000; $discount=0; $tax=0; $grand = $subtotal + $deliveryFee + $tax - $discount;

$orderCode = 'QM' . date('ymd') . '-' . strtoupper(bin2hex(random_bytes(2)));
$pdo->beginTransaction();
$pdo->prepare("INSERT INTO orders(order_code,user_id,vendor_id,address_id,subtotal_paise,delivery_fee_paise,discount_paise,tax_paise,grand_total_paise,payment_mode,payment_status) VALUES (?,?,?,?,?,?,?,?,?, 'COD','PENDING')")
  ->execute([$orderCode,$auth['id'],$c['vendor_id'],$addressId,$subtotal,$deliveryFee,$discount,$tax,$grand]);
$orderId = (int)$pdo->lastInsertId();
$oi = $pdo->prepare("INSERT INTO order_items(order_id,item_id,name_snapshot,price_paise,qty) VALUES (?,?,?,?,?)");
foreach($rows as $r){
  $oi->execute([$orderId,$r['id'],$r['name'],$r['price_paise'],$r['qty']]);
}
$pdo->prepare("DELETE FROM cart_items WHERE cart_id=?")->execute([$c['id']]);
$pdo->prepare("INSERT INTO delivery_assignments(order_id,status) VALUES (?, 'UNASSIGNED')")->execute([$orderId]);
$pdo->prepare("INSERT INTO tracking_events(order_id,label,details) VALUES (?,?,?)")->execute([$orderId,'PLACED','Order placed']);
$pdo->commit();

json_resp(['message'=>'Order placed','order_id'=>$orderId,'order_code'=>$orderCode,'grand_total_paise'=>$grand],201);
