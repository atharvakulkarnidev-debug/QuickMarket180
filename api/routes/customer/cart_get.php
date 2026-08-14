<?php
require_once __DIR__.'/../../../lib/guards.php';
require_once __DIR__.'/../../../lib/response.php';
$auth = require_customer();
$pdo = pdo();

$cart = $pdo->prepare("SELECT * FROM carts WHERE user_id=?");
$cart->execute([$auth['id']]);
$c = $cart->fetch();
if (!$c) {
  json_resp(['items'=>[], 'vendor_id'=>null, 'subtotal_paise'=>0]);
}
$items = $pdo->prepare("SELECT ci.id, ci.qty, i.id item_id, i.name, i.price_paise FROM cart_items ci JOIN items i ON i.id=ci.item_id WHERE ci.cart_id=?");
$items->execute([$c['id']]);
$rows = $items->fetchAll();
$subtotal = 0; foreach ($rows as $r) { $subtotal += $r['price_paise'] * $r['qty']; }
json_resp(['items'=>$rows, 'vendor_id'=>$c['vendor_id'], 'subtotal_paise'=>$subtotal]);
