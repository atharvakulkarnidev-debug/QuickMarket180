<?php
require_once __DIR__.'/../../../lib/guards.php';
require_once __DIR__.'/../../../lib/response.php';
$auth = require_admin();
$pdo = pdo();
$sql = "SELECT v.id vendor_id, v.name vendor_name,
        COUNT(o.id) orders_count,
        SUM(o.subtotal_paise) gross_paise,
        SUM(ROUND(o.subtotal_paise * v.commission_pct/100)) commission_paise,
        SUM(o.subtotal_paise) - SUM(ROUND(o.subtotal_paise * v.commission_pct/100)) payout_paise
        FROM orders o JOIN vendors v ON v.id=o.vendor_id
        GROUP BY v.id, v.name ORDER BY payout_paise DESC";
$rows = $pdo->query($sql)->fetchAll();
json_resp($rows);
