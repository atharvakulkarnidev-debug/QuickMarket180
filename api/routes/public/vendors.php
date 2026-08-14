<?php
require_once __DIR__.'/../../../lib/response.php';
$pdo = pdo();
$cid = isset($_GET['category_id']) ? (int)$_GET['category_id'] : 0;
if ($cid>0) {
  $stmt = $pdo->prepare("SELECT id,name,category_id,is_open FROM vendors WHERE category_id=? ORDER BY id DESC");
  $stmt->execute([$cid]);
  $rows = $stmt->fetchAll();
} else {
  $rows = $pdo->query("SELECT id,name,category_id,is_open FROM vendors ORDER BY id DESC")->fetchAll();
}
json_resp($rows);
