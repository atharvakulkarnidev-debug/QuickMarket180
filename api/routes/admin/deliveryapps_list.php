<?php
require_once __DIR__.'/../../../lib/guards.php';
require_once __DIR__.'/../../../lib/response.php';
$auth = require_admin();
$pdo = pdo();
$rows = $pdo->query("SELECT * FROM delivery_applications ORDER BY id DESC")->fetchAll();
json_resp($rows);
