<?php
require_once __DIR__.'/../../lib/response.php';
require_once __DIR__.'/../../lib/auth.php';
$pdo = pdo();
$req = json_decode(file_get_contents('php://input'), true);
$role = $req['role'] ?? 'customer';
if (!in_array($role, ['customer','vendor','delivery','admin'])) json_resp(['error'=>'Invalid role'],422);
$name = trim($req['name'] ?? '');
$email = trim($req['email'] ?? '');
$pass = $req['password'] ?? '';
if (!$name || !$email || !$pass) json_resp(['error'=>'name, email, password required'],422);
$roleId = ['admin'=>1,'vendor'=>2,'customer'=>3,'delivery'=>4][$role];
$stmt = $pdo->prepare("INSERT INTO users(name,email,password_hash,role_id) VALUES (?,?,?,?)");
try{
  $stmt->execute([$name,$email,password_hash_str($pass),$roleId]);
}catch(Exception $e){
  json_resp(['error'=>'Email exists? '.$e->getMessage()],422);
}
json_resp(['message'=>'Registered']);
