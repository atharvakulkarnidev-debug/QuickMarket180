<?php
require_once __DIR__.'/../../../lib/guards.php';
require_once __DIR__.'/../../../lib/response.php';
$auth = require_customer();
$pdo = pdo();
$orderId = (int)($_GET['order_id'] ?? 0);
$ord = $pdo->prepare("SELECT * FROM orders WHERE id=? AND user_id=?");
$ord->execute([$orderId,$auth['id']]);
$o = $ord->fetch();
if (!$o) json_resp(['error'=>'Not found'],404);
$items = $pdo->prepare("SELECT name_snapshot,price_paise,qty FROM order_items WHERE order_id=?");
$items->execute([$orderId]);
$o['items'] = $items->fetchAll();
json_resp($o);
