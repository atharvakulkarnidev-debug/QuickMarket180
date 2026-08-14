<?php
require_once __DIR__.'/../../../lib/response.php';
$pdo = pdo();
$rows = $pdo->query("SELECT id,name,slug FROM categories ORDER BY id")->fetchAll();
json_resp($rows);
