<?php
require_once __DIR__.'/../../../lib/guards.php';
require_once __DIR__.'/../../../lib/response.php';
$auth = require_customer();
$pdo = pdo();
$itemId = (int)($_GET['item_id'] ?? 0);
$cart = $pdo->prepare("SELECT * FROM carts WHERE user_id=?");
$cart->execute([$auth['id']]);
$c = $cart->fetch();
if (!$c) json_resp(['message'=>'No cart']);
$pdo->prepare("DELETE FROM cart_items WHERE cart_id=? AND item_id=?")->execute([$c['id'],$itemId]);
json_resp(['message'=>'Removed']);
