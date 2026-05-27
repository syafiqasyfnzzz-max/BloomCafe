<?php
require_once __DIR__ . '/header.php';
if (session_status() === PHP_SESSION_NONE) session_start();

/* 1) Must come from checkout */
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header("Location: checkout.php");
  exit;
}

/* 2) Store checkout details in session for placeorder.php */
$_SESSION['checkout'] = [
  'full_name' => trim($_POST['full_name'] ?? ''),
  'phone' => trim($_POST['phone'] ?? ''),
  'address' => trim($_POST['address'] ?? ''),
  'city' => trim($_POST['city'] ?? ''),
  'postcode' => trim($_POST['postcode'] ?? ''),
  'state' => trim($_POST['state'] ?? ''),
  'payment_method' => trim($_POST['payment_method'] ?? 'COD'), // expects COD or QR
];

/* 3) Basic server-side validation */
foreach (['full_name','phone','address','city','postcode','state'] as $k) {
  if ($_SESSION['checkout'][$k] === '') {
    die("Missing required field: $k. Please go back to checkout.");
  }
}

/* 4) Cart and totals */
$cart = $_SESSION['cart'] ?? [];
if (empty($cart)) {
  // TEMP cart (remove later)
  $cart = [
    ['name' => 'Strawberry Shortcake', 'price' => 20.00, 'qty' => 2],
  ];
  $_SESSION['cart'] = $cart;
}

$subtotal = 0.0;
foreach ($cart as $item) {
  $subtotal += ((float)$item['price'] * (int)$item['qty']);
}
$shipping_fee = 10.00;
$total = $subtotal + $shipping_fee;

$info = $_SESSION['checkout'];

/* ✅ FIX: define payment method AFTER $info exists */
$paymentMethod = strtoupper(trim($info['payment_method'] ?? 'COD'));

/* Friendly label for display */
$paymentLabel = ($paymentMethod === 'QR') ? 'QR Payment' : 'Cash on Delivery';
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
</style>



<div class="container my-5">
  <div class="text-center mb-4">
    <h2 class="text-pink display-6" style="font-family:'Pacifico', cursive;">Confirm Your Order 🌸</h2>
    <p class="text-muted mb-0">Please review your details before placing the order.</p>
  </div>

  <div class="row g-4">
    <!-- LEFT: shipping + payment -->
    <div class="col-lg-7">
      <div class="glass-card p-4 mb-4">
        <div class="d-flex justify-content-between align-items-start">
          <h5 class="fw-bold text-pink mb-3">Shipping Details</h5>
          <span class="price-tag">Review</span>
        </div>

        <div class="row g-3">
          <div class="col-md-6">
            <div class="text-muted small">Full Name</div>
            <div class="fw-bold"><?= htmlspecialchars($info['full_name']) ?></div>
          </div>
          <div class="col-md-6">
            <div class="text-muted small">Phone</div>
            <div class="fw-bold"><?= htmlspecialchars($info['phone']) ?></div>
          </div>
          <div class="col-12">
            <div class="text-muted small">Address</div>
            <div class="fw-bold"><?= htmlspecialchars($info['address']) ?></div>
          </div>
          <div class="col-md-4">
            <div class="text-muted small">City</div>
            <div class="fw-bold"><?= htmlspecialchars($info['city']) ?></div>
          </div>
          <div class="col-md-4">
            <div class="text-muted small">Postcode</div>
            <div class="fw-bold"><?= htmlspecialchars($info['postcode']) ?></div>
          </div>
          <div class="col-md-4">
            <div class="text-muted small">State</div>
            <div class="fw-bold"><?= htmlspecialchars($info['state']) ?></div>
          </div>
        </div>

        <hr>

        <div class="d-flex justify-content-between align-items-center">
          <div>
            <div class="text-muted small">Payment Method</div>
            <div class="fw-bold"><?= $paymentLabel ?></div>
          </div>
          <a href="checkout.php" class="text-muted small">Edit details</a>
        </div>
      </div>
    </div>

    <!-- RIGHT: summary + payment area + confirm button -->
    <div class="col-lg-5">
      <div class="glass-card p-4">
        <div class="d-flex justify-content-between align-items-start mb-3">
          <h5 class="fw-bold text-pink mb-0">Order Summary</h5>
          <span class="price-tag">RM</span>
        </div>

        <div class="list-group list-group-flush">
          <?php foreach ($cart as $item): ?>
            <?php
              $name = (string)$item['name'];
              $qty = (int)$item['qty'];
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

        <!-- ✅ PAYMENT BLOCK -->
        <div class="mt-4">
          <?php if ($paymentMethod === 'QR'): ?>
            <div class="alert alert-light border mb-3" style="border-radius: 15px;">
              <div class="fw-bold">QR Payment</div>
              <div class="text-muted small">
                Scan the QR code below to pay, then tick “I have paid successfully”.
              </div>
            </div>

            <!-- ✅ Same folder as orderconfirmation.php -->
            <div class="text-center mb-3">
              <img src="qr_bloom.png" alt="QR Payment"
                   style="max-width:260px; width:100%; border-radius:16px; border: 2px solid #FFB7B2;">
              <div class="text-muted small mt-2">Scan using your banking app / e-wallet</div>
            </div>

            <form method="POST" action="placeorder.php">
              <input type="hidden" name="payment_method" value="QR">
              <input type="hidden" name="payment_status" value="PAID">

              <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" id="paidCheck" name="paid_check" required>
                <label class="form-check-label" for="paidCheck">
                  I have paid successfully
                </label>
              </div>

              <button type="submit" class="btn btn-pink w-100 shadow-sm">
                Payment Successful & Place Order ✅
              </button>
            </form>

          <?php else: ?>
            <div class="alert alert-light border mb-3" style="border-radius: 15px;">
              <div class="fw-bold">Cash on Delivery</div>
              <div class="text-muted small">
                You will pay by cash when the order arrives.
              </div>
            </div>

            <form method="POST" action="placeorder.php">
              <input type="hidden" name="payment_method" value="COD">
              <input type="hidden" name="payment_status" value="PENDING">

              <button type="submit" class="btn btn-pink w-100 shadow-sm">
                Confirm & Place Order ✅
              </button>
            </form>
          <?php endif; ?>
        </div>

        <a href="checkout.php" class="d-block text-center text-muted small mt-3">
          ← Back to Checkout
        </a>
      </div>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>
