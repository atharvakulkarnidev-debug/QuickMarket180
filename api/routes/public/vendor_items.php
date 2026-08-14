<?php
require_once __DIR__.'/../../../lib/response.php';
$pdo = pdo();
$vendorId = (int)($_GET['vendor_id'] ?? 0);
$stmt = $pdo->prepare("SELECT id,name,description,price_paise,veg,image,stock FROM items WHERE vendor_id=? AND is_active=1 ORDER BY id DESC");
$stmt->execute([$vendorId]);
json_resp($stmt->fetchAll());
