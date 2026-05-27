<?php
if (session_status() === PHP_SESSION_NONE) session_start();
$cart = $_SESSION['cart'] ?? []; 
$total = 0.0;
foreach ($cart as $it) $total += ((float)$it['price'] * (int)$it['qty']);
?>
<?php if (empty($cart)): ?>
  <li class="list-group-item text-center text-muted">Your plate is empty!</li>
<?php else: ?>
  <?php foreach ($cart as $id => $it): ?>
    <li class="list-group-item d-flex justify-content-between align-items-center">
      <div>
        <div class="fw-bold"><?php echo htmlspecialchars($it['name']); ?></div>
        <div class="text-muted small">Qty: <?php echo (int)$it['qty']; ?></div>
      </div>
      <div class="fw-bold">RM <?php echo number_format((float)$it['price'] * (int)$it['qty'], 2); ?></div>
    </li>
  <?php endforeach; ?>
  <li class="list-group-item d-flex justify-content-between align-items-center">
    <div class="fw-bold">Total</div>
    <div class="fw-bold">RM <?php echo number_format($total, 2); ?></div>
  </li>
<?php endif; ?>