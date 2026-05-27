<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/db.php';

$product_id = intval($_POST['product_id'] ?? 0);
$quantity = max(1, intval($_POST['quantity'] ?? 1));
$isAjax = isset($_POST['ajax']) || (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest');

$response = ['success' => false];

if ($product_id > 0) {
  $stmt = $conn->prepare("SELECT id, name, price FROM products WHERE id = ? LIMIT 1");
  $stmt->bind_param('i', $product_id);
  $stmt->execute();
  $product = $stmt->get_result()->fetch_assoc();
  $stmt->close();

  if ($product) {
    if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

    if (isset($_SESSION['cart'][$product_id])) {
      $_SESSION['cart'][$product_id]['qty'] += $quantity;
    } else {
      $_SESSION['cart'][$product_id] = [
        'name' => $product['name'],
        'price' => (float)$product['price'],
        'qty' => $quantity
      ];
    }

    $response['success'] = true;
    $response['count'] = array_sum(array_map(function($it){ return (int)$it['qty']; }, $_SESSION['cart']));
  }
}

if ($isAjax) {
  header('Content-Type: application/json');
  echo json_encode($response);
  exit;
}

// Non-AJAX: redirect back to referrer or cart
$ref = $_SERVER['HTTP_REFERER'] ?? 'cart.php';
header('Location: ' . $ref);
exit;
?>