<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/db.php';

$product_id = intval($_POST['product_id'] ?? 0);
$quantity = max(1, intval($_POST['quantity'] ?? 1));

if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

if (isset($_SESSION['cart'][$product_id])) {
  // Set exact quantity (from cart page)
  $_SESSION['cart'][$product_id]['qty'] = $quantity;
} else {
  // Add item with quantity
  $stmt = $conn->prepare("SELECT id, name, price FROM products WHERE id = ? LIMIT 1");
  $stmt->bind_param("i", $product_id);
  $stmt->execute();
  $p = $stmt->get_result()->fetch_assoc();
  $stmt->close();
  if ($p) {
    $_SESSION['cart'][$product_id] = ['name' => $p['name'], 'price' => (float)$p['price'], 'qty' => $quantity];
  }
}

header("Location: cart.php");
exit;
?>

