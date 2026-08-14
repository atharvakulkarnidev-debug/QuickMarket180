<?php
require_once __DIR__.'/../../lib/response.php';
require_once __DIR__.'/../../lib/auth.php';
$pdo = pdo();
$req = json_decode(file_get_contents('php://input'), true);
$email = trim($req['email'] ?? '');
$pass = $req['password'] ?? '';
if (!$email || !$pass) json_resp(['error'=>'email, password required'],422);
$stmt = $pdo->prepare("SELECT u.id,u.name,u.email,u.password_hash,r.name role FROM users u JOIN roles r ON u.role_id=r.id WHERE email=? AND is_active=1");
$stmt->execute([$email]);
$user = $stmt->fetch();
if (!$user || !password_verify($pass, $user['password_hash'])) json_resp(['error'=>'Invalid credentials'],401);
$token = jwt_encode(['id'=>$user['id'],'name'=>$user['name'],'email'=>$user['email'],'role'=>$user['role']]);
json_resp(['token'=>$token,'user'=>['id'=>$user['id'],'name'=>$user['name'],'email'=>$user['email'],'role'=>$user['role']]]);
