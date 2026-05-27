<?php
if (session_status() === PHP_SESSION_NONE) session_start();

/* Security: must come from confirmation page */
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header("Location: checkout.php");
  exit;
}

/* Required session data */
$checkout = $_SESSION['checkout'] ?? null;
$cart = $_SESSION['cart'] ?? null;

if (empty($checkout) || empty($cart)) {
  die("Missing checkout/cart data. Please restart checkout.");
}

/* Payment info from confirmation */
$payment_method = strtoupper($_POST['payment_method'] ?? $checkout['payment_method'] ?? 'COD');
$payment_status = $_POST['payment_status'] ?? 'PENDING';

/* QR must be confirmed */
if ($payment_method === 'QR' && empty($_POST['paid_check'])) {
  die("Please confirm payment before placing order.");
}

/* Calculate total again (server-side safety) */
$subtotal = 0;
$items = []; // ✅ store item details for orderdetails.php

foreach ($cart as $item) {
  $name = (string)($item['name'] ?? 'Item');
  $qty = (int)($item['qty'] ?? 1);
  $unit_price = (float)($item['price'] ?? 0);
  $line_total = $unit_price * $qty;

  $subtotal += $line_total;

  $items[] = [
    'name' => $name,
    'qty' => $qty,
    'unit_price' => $unit_price,
    'line_total' => $line_total
  ];
}

$shipping_fee = 10.00;
$total_amount = $subtotal + $shipping_fee;

/* 🔹 PLACEHOLDER ORDER RECORD (TEMP until DB ready) */
$userId = $_SESSION['user_id'] ?? 0;

$_SESSION['last_order'] = [
  'user_id' => (int)$userId,
  'order_id' => rand(10000, 99999),
  'placed_at' => date('Y-m-d H:i:s'),
  'total' => $total_amount,
  'payment_method' => $payment_method,
  'payment_status' => ($payment_method === 'QR') ? 'PAID' : 'PENDING',
  'items' => $items // ✅ IMPORTANT for View Details
];

/* Clear cart + checkout after placing order */
unset($_SESSION['cart']);
unset($_SESSION['checkout']);

/* Redirect to order history */
header("Location: orderhistory.php");
exit;
