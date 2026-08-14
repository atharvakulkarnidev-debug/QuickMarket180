<?php
require_once __DIR__.'/../../../lib/response.php';
$pdo = pdo();
$req = json_decode(file_get_contents('php://input'), true);
foreach (['name','phone'] as $k) if (empty($req[$k])) json_resp(['error'=>"$k required"], 422);
$stmt = $pdo->prepare("INSERT INTO delivery_applications(name,phone,email,city,vehicle_type,aadhar,dl_number) VALUES (?,?,?,?,?,?,?)");
$stmt->execute([
  $req['name'], $req['phone'], $req['email'] ?? null, $req['city'] ?? null,
  $req['vehicle_type'] ?? 'bike', $req['aadhar'] ?? null, $req['dl_number'] ?? null
]);
json_resp(['message'=>'Application submitted','id'=>$pdo->lastInsertId()], 201);
