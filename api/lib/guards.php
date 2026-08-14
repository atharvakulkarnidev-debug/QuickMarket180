<?php
// api/lib/guards.php
require_once __DIR__.'/auth.php';

function require_auth(): array {
  $user = auth_user();
  if (!$user) json_resp(['error'=>'Unauthorized'], 401);
  return $user;
}
function require_role(string $roleName): array {
  $user = require_auth();
  if (($user['role'] ?? '') !== $roleName) json_resp(['error'=>'Forbidden'], 403);
  return $user;
}
function require_admin(){ return require_role('admin'); }
function require_vendor(){ return require_role('vendor'); }
function require_customer(){ return require_role('customer'); }
function require_delivery(){ return require_role('delivery'); }
