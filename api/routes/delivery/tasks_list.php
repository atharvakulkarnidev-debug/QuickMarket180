<?php
require_once __DIR__.'/../../../lib/guards.php';
require_once __DIR__.'/../../../lib/response.php';
$auth = require_delivery();
$pdo = pdo();
$sql = "SELECT o.id order_id, o.order_code, o.status, o.address_id, da.status as dstatus
        FROM delivery_assignments da JOIN orders o ON o.id=da.order_id
        WHERE da.partner_id=? OR da.partner_id IS NULL
        ORDER BY o.id DESC LIMIT 50";
$rows = $pdo->prepare($sql); $rows->execute([$auth['id']]);
json_resp($rows->fetchAll());
