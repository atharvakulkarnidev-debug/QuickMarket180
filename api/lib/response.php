<?php
// api/lib/response.php
function json_resp($data, int $code=200): void {
  http_response_code($code);
  header('Content-Type: application/json');
  echo json_encode($data, JSON_UNESCAPED_UNICODE);
  exit;
}
