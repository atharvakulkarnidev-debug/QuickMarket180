<?php
require_once __DIR__.'/../../../lib/guards.php';
require_once __DIR__.'/../../../lib/response.php';
$auth = require_admin();
$pdo = pdo();
$id = (int)($_GET['id'] ?? 0);
$req = json_decode(file_get_contents('php://input'), true);
$action = $req['action'] ?? '';
if (!in_array($action, ['APPROVED','REJECTED','UNDER_REVIEW'])) json_resp(['error'=>'Invalid action'],422);
$pdo->prepare("UPDATE delivery_applications SET status=?, reviewed_by=?, reviewed_at=NOW() WHERE id=?")->execute([$action,$auth['id'],$id]);
json_resp(['message'=>'Updated']);
