<?php
require_once __DIR__.'/../../../lib/guards.php';
require_once __DIR__.'/../../../lib/response.php';
$auth = require_customer();
$pdo = pdo();
$orderId = (int)($_GET['order_id'] ?? 0);
$ord = $pdo->prepare("SELECT * FROM orders WHERE id=? AND user_id=?");
$ord->execute([$orderId,$auth['id']]);
if (!$ord->fetch()) json_resp(['error'=>'Not found'],404);
$te = $pdo->prepare("SELECT label,details,lat,lng,created_at FROM tracking_events WHERE order_id=? ORDER BY id DESC");
$te->execute([$orderId]);
json_resp($te->fetchAll());
