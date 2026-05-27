<?php
require_once __DIR__ . '/admin_guard.php';
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/admin_header.php';

// Basic stats (best-effort queries)
$stats = [
  'users' => 0,
  'orders' => 0,
  'products' => 0,
  'categories' => 0
];

try {
  $r = $conn->query("SELECT COUNT(*) AS c FROM users");
  if ($r) $stats['users'] = (int)$r->fetch_assoc()['c'];
  $r2 = $conn->query("SELECT COUNT(*) AS c FROM orders");
  if ($r2) $stats['orders'] = (int)$r2->fetch_assoc()['c'];
  $r3 = $conn->query("SELECT COUNT(*) AS c FROM products");
  if ($r3) $stats['products'] = (int)$r3->fetch_assoc()['c'];
  $r4 = $conn->query("SELECT COUNT(*) AS c FROM categories");
  if ($r4) $stats['categories'] = (int)$r4->fetch_assoc()['c'];
} catch (Exception $e) {
  // ignore if tables do not exist yet
}
?>

<div class="row">
  <div class="col-md-12">
    <div class="card shadow-sm mb-3">
      <div class="card-body">
        <h3 class="mb-0">Admin Dashboard</h3>
        <p class="text-muted">Welcome, <?php echo htmlspecialchars($_SESSION['admin_username'] ?? 'Admin'); ?></p>
        <div class="mt-2">
          <a href="products.php" class="btn btn-sm btn-primary">Manage Products</a>
          <a href="categories.php" class="btn btn-sm btn-outline-secondary ms-2">Manage Categories</a>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="row g-3">
  <div class="col-md-3">
    <div class="card p-3 text-center">
      <h6>Users</h6>
      <h2><?php echo $stats['users']; ?></h2>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card p-3 text-center">
      <h6>Orders</h6>
      <h2><?php echo $stats['orders']; ?></h2>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card p-3 text-center">
      <h6>Products</h6>
      <h2><?php echo $stats['products']; ?></h2>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card p-3 text-center">
      <h6>Categories</h6>
      <h2><?php echo $stats['categories']; ?></h2>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/admin_footer.php'; ?>