<?php
require_once __DIR__.'/../../../lib/guards.php';
require_once __DIR__.'/../../../lib/response.php';
$auth = require_customer();
$pdo = pdo();
$req = json_decode(file_get_contents('php://input'), true);
$itemId = (int)($req['item_id'] ?? 0);
$qty = max(1, (int)($req['qty'] ?? 1));

$it = $pdo->prepare("SELECT id,vendor_id,price_paise,max_qty_per_order FROM items WHERE id=? AND is_active=1");
$it->execute([$itemId]);
$item = $it->fetch();
if (!$item) json_resp(['error'=>'Item not found'],404);

$pdo->beginTransaction();
$cart = $pdo->prepare("SELECT * FROM carts WHERE user_id=? FOR UPDATE");
$cart->execute([$auth['id']]);
$c = $cart->fetch();
if (!$c) {
  $pdo->prepare("INSERT INTO carts(user_id,vendor_id) VALUES(?,?)")->execute([$auth['id'],$item['vendor_id']]);
  $cart->execute([$auth['id']]); $c = $cart->fetch();
}
if ($c['vendor_id'] && $c['vendor_id'] != $item['vendor_id']) {
  // one-vendor-per-cart: reset
  $pdo->prepare("DELETE FROM cart_items WHERE cart_id=?")->execute([$c['id']]);
  $pdo->prepare("UPDATE carts SET vendor_id=? WHERE id=?")->execute([$item['vendor_id'],$c['id']]);
}
$qty = min($qty, (int)$item['max_qty_per_order']);
$up = $pdo->prepare("INSERT INTO cart_items(cart_id,item_id,qty) VALUES (?,?,?)
  ON DUPLICATE KEY UPDATE qty=VALUES(qty)");
$up->execute([$c['id'],$itemId,$qty]);
$pdo->commit();
json_resp(['message'=>'Added','item_id'=>$itemId,'qty'=>$qty]);
