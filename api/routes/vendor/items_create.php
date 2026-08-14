<?php
require_once __DIR__.'/../../../lib/guards.php';
require_once __DIR__.'/../../../lib/response.php';
$auth = require_vendor();
$pdo = pdo();
$req = json_decode(file_get_contents('php://input'), true);
foreach (['name','price_paise'] as $k) if (empty($req[$k])) json_resp(['error'=>"$k required"],422);
$ven = $pdo->prepare("SELECT id FROM vendors WHERE owner_id=? LIMIT 1");
$ven->execute([$auth['id']]);
$v = $ven->fetch();
if (!$v) json_resp(['error'=>'No vendor store linked to this account'],422);
$stmt = $pdo->prepare("INSERT INTO items(vendor_id,name,description,price_paise,stock,veg,image) VALUES (?,?,?,?,?,?,?)");
$stmt->execute([$v['id'], $req['name'], $req['description'] ?? null, (int)$req['price_paise'], (int)($req['stock'] ?? 0), $req['veg'] ?? 'na', $req['image'] ?? null]);
json_resp(['message'=>'Item created']);
