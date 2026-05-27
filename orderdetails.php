<?php
if (session_status() === PHP_SESSION_NONE) session_start();

/* Login guard (adjust login page name if needed) */
if (!isset($_SESSION['user_id'])) {
  header("Location: userlogin.php");
  exit;
}

$userId = (int)($_SESSION['user_id'] ?? 0);
$orderId = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;

if ($orderId <= 0) {
  die("Invalid order id.");
}

/* -------- Try DB first (if available) -------- */
$order = null;
$orderItems = [];
$dbAvailable = false;

require_once __DIR__ . '/db.php';
if (isset($conn) && !$conn->connect_error) {
  $dbAvailable = true;

  // Load order (must belong to current user)
  $stmt = $conn->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ? LIMIT 1");
  $stmt->bind_param("ii", $orderId, $userId);
  $stmt->execute();
  $res = $stmt->get_result();
  $order = $res->fetch_assoc();
  $stmt->close();

  if ($order) {
    // Load items
    $stmt2 = $conn->prepare("SELECT * FROM order_items WHERE order_id = ? ORDER BY id ASC");
    $stmt2->bind_param("i", $orderId);
    $stmt2->execute();
    $res2 = $stmt2->get_result();
    while ($row = $res2->fetch_assoc()) $orderItems[] = $row;
    $stmt2->close();
  }
}

/* -------- Fallback: Session last_order -------- */
if (!$order) {
  $last = $_SESSION['last_order'] ?? null;

  if (!$last || (int)($last['user_id'] ?? 0) !== $userId || (int)($last['order_id'] ?? 0) !== $orderId) {
    die("Order not found (DB not ready, and session order does not match).");
  }

  $order = [
    'id' => $last['order_id'],
    'created_at' => $last['placed_at'],
    'payment_method' => $last['payment_method'],
    'total_amount' => $last['total'],
    'shipping_fee' => 10.00,
    'subtotal' => (float)$last['total'] - 10.00,
    // Optional shipping fields if you stored them:
    'full_name' => $_SESSION['checkout']['full_name'] ?? '',
    'phone' => $_SESSION['checkout']['phone'] ?? '',
    'address' => $_SESSION['checkout']['address'] ?? '',
    'city' => $_SESSION['checkout']['city'] ?? '',
    'postcode' => $_SESSION['checkout']['postcode'] ?? '',
    'state' => $_SESSION['checkout']['state'] ?? '',
  ];

  $orderItems = $last['items'] ?? [];
}

/* Friendly labels */
$pm = strtoupper((string)($order['payment_method'] ?? 'COD'));
$pmLabel = ($pm === 'QR') ? 'QR Payment' : 'Cash on Delivery';
?>
<?php require_once __DIR__ . '/header.php'; ?>

<div class="container my-5">
  <div class="text-center mb-4">
    <h2 class="text-pink display-6" style="font-family:'Pacifico', cursive;">Order Details 🌸</h2>
    <p class="text-muted mb-0">Order #<?= htmlspecialchars((string)($order['id'] ?? $orderId)) ?></p>
  </div>

  <div class="row g-4">
    <!-- LEFT: order info -->
    <div class="col-lg-6">
      <div class="glass-card p-4">
        <div class="d-flex justify-content-between align-items-start">
          <h5 class="fw-bold text-pink mb-3">Summary</h5>
          <span class="badge-soft">Details</span>
        </div>

        <div class="mb-2"><span class="text-muted small">Date:</span> <span class="fw-bold"><?= htmlspecialchars((string)($order['created_at'] ?? '')) ?></span></div>
        <div class="mb-2"><span class="text-muted small">Payment:</span> <span class="fw-bold"><?= $pmLabel ?></span></div>

        <hr>

        <div class="d-flex justify-content-between">
          <span class="text-muted">Subtotal</span>
          <span class="fw-bold">RM <?= number_format((float)($order['subtotal'] ?? 0), 2) ?></span>
        </div>
        <div class="d-flex justify-content-between mt-2">
          <span class="text-muted">Shipping</span>
          <span class="fw-bold">RM <?= number_format((float)($order['shipping_fee'] ?? 0), 2) ?></span>
        </div>
        <div class="d-flex justify-content-between mt-3 fs-5">
          <span class="fw-bold">Total</span>
          <span class="fw-bold text-pink">RM <?= number_format((float)($order['total_amount'] ?? $order['total'] ?? 0), 2) ?></span>
        </div>
      </div>
    </div>

    <!-- RIGHT: items -->
    <div class="col-lg-6">
      <div class="glass-card p-4">
        <div class="d-flex justify-content-between align-items-start mb-2">
          <h5 class="fw-bold text-pink mb-3">Items</h5>
          <span class="badge-soft"><?= count($orderItems) ?> item(s)</span>
        </div>

        <div class="table-responsive">
          <table class="table table-borderless align-middle mb-0">
            <thead>
              <tr>
                <th>Product</th>
                <th>Qty</th>
                <th class="text-end">Total</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($orderItems)): ?>
                <tr><td colspan="3" class="text-center text-muted">No items found.</td></tr>
              <?php else: ?>
                <?php foreach ($orderItems as $it): ?>
                  <?php
                    // Works for both DB rows and session fallback rows
                    $pname = $it['product_name'] ?? $it['name'] ?? '';
                    $qty = (int)($it['quantity'] ?? $it['qty'] ?? 0);
                    $line = (float)($it['line_total'] ?? $it['lineTotal'] ?? $it['line_total'] ?? 0);
                    if ($line == 0 && isset($it['unit_price'])) $line = (float)$it['unit_price'] * $qty;
                  ?>
                  <tr>
                    <td class="fw-bold"><?= htmlspecialchars((string)$pname) ?></td>
                    <td><?= $qty ?></td>
                    <td class="text-end fw-bold">RM <?= number_format($line, 2) ?></td>
                  </tr>
                <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>
        </div>

        <div class="mt-3 text-end">
          <a class="btn btn-plate px-4" href="index.php">Order Again</a>
        </div>
      </div>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>
