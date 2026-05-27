<?php
require_once __DIR__ . '/header.php';
if (session_status() === PHP_SESSION_NONE) session_start();
$cart = $_SESSION['cart'] ?? []; 
$subtotal = 0.0;
foreach ($cart as $id => $item) {
  $subtotal += ((float)($item['price'] ?? 0) * (int)($item['qty'] ?? 1));
}
$shipping_fee = 10.00;
$total = $subtotal + $shipping_fee;
?>

<div class="row justify-content-center">
  <div class="col-lg-8">
    <div class="card shadow-sm">
      <div class="card-body p-4">
        <h3 class="mb-3">Your Cart</h3>

        <?php if (empty($cart)): ?>
          <div class="text-center text-muted">Your cart is empty. <a href="index.php">Continue shopping</a></div>
        <?php else: ?>
          <div class="list-group mb-3">
            <?php foreach ($cart as $id => $item): ?>
              <div class="list-group-item d-flex justify-content-between align-items-center">
                <div>
                  <div class="fw-bold"><?php echo htmlspecialchars($item['name']); ?></div>
                  <div class="text-muted small">RM <?php echo number_format($item['price'],2); ?></div>
                </div>
                <div class="d-flex gap-2 align-items-center">
                  <form method="POST" action="update_cart.php" class="d-flex gap-2 align-items-center">
                    <input type="hidden" name="product_id" value="<?php echo (int)$id; ?>">
                    <input type="number" name="quantity" min="1" value="<?php echo (int)($item['qty'] ?? 1); ?>" class="form-control" style="width:90px">
                    <button class="btn btn-sm btn-primary" type="submit">Update</button>
                  </form>

                  <a class="btn btn-sm btn-danger" href="remove_cart.php?id=<?php echo (int)$id; ?>">Remove</a>
                </div>
              </div>
            <?php endforeach; ?>
          </div>

          <div class="d-flex justify-content-between mb-3">
            <div>Subtotal</div>
            <div class="fw-bold">RM <?php echo number_format($subtotal,2);?></div>
          </div>
          <div class="d-flex justify-content-between mb-3">
            <div>Shipping</div>
            <div class="fw-bold">RM <?php echo number_format($shipping_fee,2);?></div>
          </div>
          <div class="d-flex justify-content-between mb-3 fs-5">
            <div class="fw-bold">Total</div>
            <div class="fw-bold text-pink">RM <?php echo number_format($total,2);?></div>
          </div>

          <div class="d-flex gap-2">
            <a href="checkout.php" class="btn btn-pink">Proceed to Checkout</a>
            <a href="index.php" class="btn btn-secondary">Continue Shopping</a>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>