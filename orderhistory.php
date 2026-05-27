<?php
require_once __DIR__ . '/header.php';

$orders = [];
if (!empty($_SESSION['last_order'])) {
  $orders[] = $_SESSION['last_order'];
}
?>
<style>
  body { background-color: #FFF0F5; font-family: 'Quicksand', sans-serif; }
  .glass-card { background: white; border-radius: 25px; border: none; box-shadow: 0 10px 20px rgba(255, 183, 178, 0.2); overflow: hidden; }
  .text-pink { color: #FF99AC; }
  .btn-plate { background-color: white; color: #FF99AC; border: 2px solid #FFB7B2; border-radius: 50px; font-weight: bold; }
  .btn-plate:hover { background-color: #FFB7B2; color: white; }
  .badge-soft { background-color: #FFF0F5; color: #d63384; font-weight: bold; padding: 6px 12px; border-radius: 999px; font-size: 0.85rem; display: inline-block; }
  .table thead th { background-color: rgb(255, 192, 203); color: #6a1b4d; border: none; }
  .table td, .table th { vertical-align: middle; }
</style>



<div class="container my-5">
  <div class="text-center mb-4">
    <h2 class="text-pink display-6" style="font-family:'Pacifico', cursive;">Order History 🧾</h2>
    <p class="text-muted mb-0">Here are your recent orders.</p>
  </div>

  <div class="glass-card p-4">
    <?php if (empty($orders)): ?>
      <div class="text-center text-muted py-5">
        <div class="badge-soft mb-3">No orders yet</div>
        <div>Place your first order from the menu 😊</div>
      </div>
    <?php else: ?>
      <div class="table-responsive">
        <table class="table table-borderless align-middle mb-0">
          <thead>
            <tr>
              <th>Order ID</th>
              <th>Date</th>
              <th>Total (RM)</th>
              <th>Payment</th>
              <th>Status</th>
              <th class="text-end">Action</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($orders as $o): ?>
              <?php
                $orderId = $o['order_id'] ?? '—';
                $date = $o['placed_at'] ?? '';
                $total = $o['total'] ?? 0;
                $pm = strtoupper($o['payment_method'] ?? 'COD');
                $pmLabel = ($pm === 'QR') ? 'QR Payment' : 'Cash';
                $status = strtoupper($o['payment_status'] ?? 'PENDING');
              ?>
              <tr>
                <td class="fw-bold">#<?= htmlspecialchars((string)$orderId) ?></td>
                <td><?= htmlspecialchars((string)$date) ?></td>
                <td class="fw-bold">RM <?= number_format((float)$total, 2) ?></td>
                <td><?= $pmLabel ?></td>
                <td>
                  <?php if ($status === 'PAID'): ?>
                    <span class="badge bg-success">PAID</span>
                  <?php else: ?>
                    <span class="badge bg-warning text-dark">PENDING</span>
                  <?php endif; ?>
                </td>
                <!-- <td class="text-end">
                  For now, view goes back to confirmation page (optional) -->
                  <!-- <a class="btn btn-sm btn-plate" href="checkout.php">Order Again</a>
                </td> -->
                <td class="text-end">
  <a class="btn btn-sm btn-plate me-2"
     href="orderdetails.php?order_id=<?= urlencode((string)$orderId) ?>">
     View Details
  </a>

  <a class="btn btn-sm btn-plate" href="index.php">Order Again</a>
</td>

              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>

  <div class="text-center mt-4">
    <a href="index.php" class="text-muted small">← Back to Menu</a>
  </div>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>
