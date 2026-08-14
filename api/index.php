<?php
// api/index.php
require_once __DIR__.'/../config/db.php';
require_once __DIR__.'/lib/response.php';
require_once __DIR__.'/lib/auth.php';
require_once __DIR__.'/lib/guards.php';

$method = $_SERVER['REQUEST_METHOD'];
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

function route($m, $p){ global $method, $path; return $method===$m && $path===$p; }
function match($m, $pattern){
  global $method, $path;
  if ($method !== $m) return false;
  $re = '@^' . $pattern . '$@';
  return preg_match($re, $path, $GLOBALS['ROUTE_MATCH']) === 1;
}

if (route('POST','/api/auth/register')) { require __DIR__.'/routes/auth_register.php'; exit; }
if (route('POST','/api/auth/login'))    { require __DIR__.'/routes/auth_login.php'; exit; }
if (route('GET','/api/public/categories')) { require __DIR__.'/routes/public/categories.php'; exit; }
if (route('GET','/api/public/vendors')) { require __DIR__.'/routes/public/vendors.php'; exit; }
if (match('GET','/api/public/vendor/(\d+)/items')) { $_GET['vendor_id'] = $GLOBALS['ROUTE_MATCH'][1]; require __DIR__.'/routes/public/vendor_items.php'; exit; }
if (route('POST','/api/public/delivery-apply')) { require __DIR__.'/routes/public/delivery_apply.php'; exit; }

if (route('GET','/api/customer/cart')) { require __DIR__.'/routes/customer/cart_get.php'; exit; }
if (route('POST','/api/customer/cart')) { require __DIR__.'/routes/customer/cart_add.php'; exit; }
if (match('DELETE','/api/customer/cart/(\d+)')) { $_GET['item_id']=$GLOBALS['ROUTE_MATCH'][1]; require __DIR__.'/routes/customer/cart_delete.php'; exit; }
if (route('POST','/api/orders')) { require __DIR__.'/routes/customer/order_create.php'; exit; }
if (match('GET','/api/orders/(\d+)')) { $_GET['order_id']=$GLOBALS['ROUTE_MATCH'][1]; require __DIR__.'/routes/customer/order_get.php'; exit; }
if (match('GET','/api/orders/(\d+)/tracking')) { $_GET['order_id']=$GLOBALS['ROUTE_MATCH'][1]; require __DIR__.'/routes/customer/order_tracking.php'; exit; }

if (route('GET','/api/vendor/items')) { require __DIR__.'/routes/vendor/items_list.php'; exit; }
if (route('POST','/api/vendor/items')) { require __DIR__.'/routes/vendor/items_create.php'; exit; }
if (match('PATCH','/api/vendor/items/(\d+)')) { $_GET['id']=$GLOBALS['ROUTE_MATCH'][1]; require __DIR__.'/routes/vendor/items_update.php'; exit; }
if (route('GET','/api/vendor/orders')) { require __DIR__.'/routes/vendor/orders_list.php'; exit; }
if (match('PATCH','/api/vendor/orders/(\d+)/status')) { $_GET['order_id']=$GLOBALS['ROUTE_MATCH'][1]; require __DIR__.'/routes/vendor/order_status.php'; exit; }

if (route('GET','/api/admin/vendors')) { require __DIR__.'/routes/admin/vendors_list.php'; exit; }
if (match('PATCH','/api/admin/vendors/(\d+)')) { $_GET['vendor_id']=$GLOBALS['ROUTE_MATCH'][1]; require __DIR__.'/routes/admin/vendors_patch.php'; exit; }
if (route('GET','/api/admin/delivery-applications')) { require __DIR__.'/routes/admin/deliveryapps_list.php'; exit; }
if (match('PATCH','/api/admin/delivery-applications/(\d+)')) { $_GET['id']=$GLOBALS['ROUTE_MATCH'][1]; require __DIR__.'/routes/admin/deliveryapps_patch.php'; exit; }
if (route('GET','/api/admin/reports/payments')) { require __DIR__.'/routes/admin/reports_payments.php'; exit; }

if (route('GET','/api/delivery/tasks')) { require __DIR__.'/routes/delivery/tasks_list.php'; exit; }
if (match('PATCH','/api/delivery/tasks/(\d+)')) { $_GET['order_id']=$GLOBALS['ROUTE_MATCH'][1]; require __DIR__.'/routes/delivery/tasks_patch.php'; exit; }

json_resp(['error'=>'Not Found','path'=>$path], 404);
