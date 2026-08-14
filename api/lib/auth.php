<?php
// api/lib/auth.php
require_once __DIR__.'/../../config/db.php';
require_once __DIR__.'/response.php';
require_once __DIR__.'/jwt.php';

function password_hash_str(string $plain): string {
  return password_hash($plain, PASSWORD_BCRYPT);
}

function auth_user(): ?array {
  $hdr = $_SERVER['HTTP_AUTHORIZATION'] ?? '';
  if (stripos($hdr, 'Bearer ') !== 0) return null;
  $token = trim(substr($hdr, 7));
  $payload = jwt_decode($token);
  return $payload ?: null;
}
