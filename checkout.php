<?php
require_once __DIR__ . '/header.php';
if (session_status() === PHP_SESSION_NONE) session_start();

$cart = $_SESSION['cart'] ?? []; 

$subtotal = 0.0;
foreach ($cart as $item) {
  $subtotal += ((float)$item['price'] * (int)$item['qty']);
}
$shipping_fee = 10.00;
$total = $subtotal + $shipping_fee;
?>
<style>
  body { background-color: #FFF0F5; font-family: 'Quicksand', sans-serif; }
  .glass-card { background: white; border-radius: 25px; border: none; box-shadow: 0 10px 20px rgba(255, 183, 178, 0.2); overflow: hidden; }
  .text-pink { color: #FF99AC; }
  .btn-pink { background-color: #FFB7B2; color: white; border: none; font-weight: bold; border-radius: 15px; padding: 10px; }
  .btn-pink:hover { background-color: #ff9e99; }
  .btn-plate { background-color: white; color: #FF99AC; border: 2px solid #FFB7B2; border-radius: 50px; font-weight: bold; }
  .btn-plate:hover { background-color: #FFB7B2; color: white; }
  .price-tag { background-color: #FFF0F5; color: #d63384; font-weight: bold; padding: 5px 12px; border-radius: 15px; font-size: 0.9rem; white-space: nowrap; }
  .radio-line { display: flex; align-items: center; gap: 10px; padding: 10px 12px; border-radius: 15px; background: #FFF0F5; border: 1px solid rgba(255, 192, 203, 0.65); cursor: pointer; }
  .radio-line input[type="radio"] { margin: 0; }
</style>


  <div class="container my-5">
    <div class="text-center mb-4">
      <h2 class="text-pink display-6" style="font-family: 'Pacifico', cursive;">
        Checkout 🌸
      </h2>
      <p class="text-muted mb-0">Please fill in your details and review your order.</p>
    </div>

    <!-- Change action to your desired next page -->
    <form method="POST" action="orderconfirmation.php">
      <div class="row g-4">
        <!-- LEFT: Shipping + Payment -->
        <div class="col-lg-7">
          <div class="glass-card p-4 mb-4">
            <h5 class="fw-bold text-pink mb-3">Shipping Information</h5>

            <div class="row">
              <div class="col-md-6">
                <label class="form-label fw-bold">Full Name</label>
                <input type="text" class="form-control rounded-pill px-4"
                       name="full_name" placeholder="Enter full name" required>
              </div>
              <div class="col-md-6">
                <label class="form-label fw-bold">Phone Number</label>
                <input type="text" class="form-control rounded-pill px-4"
                       name="phone" placeholder="Enter phone number" required>
              </div>

              <div class="col-12 mt-3">
                <label class="form-label fw-bold">Address</label>
                <input type="text" class="form-control rounded-pill px-4"
                       name="address" placeholder="Street address" required>
              </div>

              <div class="col-md-4 mt-3">
                <label class="form-label fw-bold">City</label>
                <input type="text" class="form-control rounded-pill px-4"
                       name="city" required>
              </div>

              <div class="col-md-4 mt-3">
                <label class="form-label fw-bold">Postcode</label>
                <input type="text" class="form-control rounded-pill px-4"
                       name="postcode" required>
              </div>

              <div class="col-md-4 mt-3">
                <label class="form-label fw-bold">State</label>
                <input type="text" class="form-control rounded-pill px-4"
                       name="state" required>
              </div>
            </div>
          </div>

          <div class="glass-card p-4">
            <h5 class="fw-bold text-pink mb-3">Payment Method</h5>

            <div class="d-grid gap-2">
              <label class="radio-line">
                <input type="radio" name="payment_method" value="COD" checked>
                <span class="fw-bold">Cash on Delivery</span>
              </label>

              <label class="radio-line">
                <input type="radio" name="payment_method" value="QR">
                <span class="fw-bold">QR Payment</span>
              </label>
            </div>
          </div>
        </div>

        <!-- RIGHT: Order Summary -->
        <div class="col-lg-5">
          <div class="glass-card p-4">
            <div class="d-flex justify-content-between align-items-start mb-3">
              <h5 class="fw-bold text-pink mb-0">Order Summary</h5>
              <span class="price-tag">Review</span>
            </div>

            <div class="list-group list-group-flush">
              <?php foreach ($cart as $item): ?>
                <?php
                  $name = (string)$item['name'];
                  $qty  = (int)$item['qty'];
                  $price = (float)$item['price'];
                  $lineTotal = $price * $qty;
                ?>
                <div class="list-group-item d-flex justify-content-between align-items-center">
                  <div>
                    <div class="fw-bold"><?= htmlspecialchars($name) ?></div>
                    <div class="text-muted small">Qty: <?= $qty ?></div>
                  </div>
                  <div class="fw-bold">RM <?= number_format($lineTotal, 2) ?></div>
                </div>
              <?php endforeach; ?>
            </div>

            <hr>

            <div class="d-flex justify-content-between">
              <span class="text-muted">Subtotal</span>
              <span class="fw-bold">RM <?= number_format($subtotal, 2) ?></span>
            </div>
            <div class="d-flex justify-content-between mt-2">
              <span class="text-muted">Shipping</span>
              <span class="fw-bold">RM <?= number_format($shipping_fee, 2) ?></span>
            </div>
            <div class="d-flex justify-content-between mt-3 fs-5">
              <span class="fw-bold">Total</span>
              <span class="fw-bold text-pink">RM <?= number_format($total, 2) ?></span>
            </div>

            <button type="submit" class="btn btn-pink w-100 mt-4 shadow-sm">
              Next ➜ Confirm Order
            </button>

            <a href="index.php" class="d-block text-center text-muted small mt-3">
              Continue Shopping
            </a>
          </div>
        </div>
      </div>
    </form>
  </div>

<?php require_once __DIR__ . '/footer.php'; ?>
