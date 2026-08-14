<?php
// api/lib/jwt.php - Minimal HS256 JWT
const JWT_SECRET = 'CHANGE_THIS_SECRET';

function base64url_encode($data){ return rtrim(strtr(base64_encode($data), '+/', '-_'), '='); }
function base64url_decode($data){ return base64_decode(strtr($data, '-_', '+/')); }

function jwt_encode(array $payload, int $expSeconds = 86400): string {
  $header = ['typ'=>'JWT','alg'=>'HS256'];
  $payload['exp'] = time() + $expSeconds;
  $segments = [ base64url_encode(json_encode($header)), base64url_encode(json_encode($payload)) ];
  $signing_input = implode('.', $segments);
  $signature = hash_hmac('sha256', $signing_input, JWT_SECRET, true);
  $segments[] = base64url_encode($signature);
  return implode('.', $segments);
}

function jwt_decode(string $jwt): ?array {
  $parts = explode('.', $jwt);
  if (count($parts) !== 3) return null;
  [$h64, $p64, $s64] = $parts;
  $sig = base64url_decode($s64);
  $valid = hash_hmac('sha256', "$h64.$p64", JWT_SECRET, true);
  if (!hash_equals($valid, $sig)) return null;
  $payload = json_decode(base64url_decode($p64), true);
  if (!$payload || ($payload['exp'] ?? 0) < time()) return null;
  return $payload;
}
