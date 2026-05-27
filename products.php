<?php
require_once __DIR__ . '/admin_guard.php';
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/admin_header.php';

$errors = [];
$success = '';

// Handle import sample products
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['import_sample'])) {
  $force = isset($_POST['force']);
  $countRow = $conn->query("SELECT COUNT(*) AS c FROM products")->fetch_assoc();
  $count = $countRow['c'] ?? 0;

  if ($count > 0 && !$force) {
    $errors[] = 'Products table is not empty. Check "Force import" to replace existing products.';
  } else {
    if ($force) {
      $conn->query('DELETE FROM products');
    }

    $sqlFile = __DIR__ . '/seed_indexsyaf_products.sql';
    if (!file_exists($sqlFile)) {
      $errors[] = 'Seed file not found: ' . htmlspecialchars($sqlFile);
    } else {
      $sql = file_get_contents($sqlFile);
      // Extract INSERT INTO `products` ... ;
      if (preg_match('/INSERT INTO `products`(.+?);/is', $sql, $m)) {
        $insertStmt = 'INSERT INTO `products`' . $m[1] . ';';
        if ($conn->multi_query($insertStmt)) {
          // consume results
          do { $conn->store_result(); } while ($conn->more_results() && $conn->next_result());
          $success = 'Sample products imported successfully.';
        } else {
          $errors[] = 'Failed to run import SQL: ' . $conn->error;
        }
      } else {
        $errors[] = 'No INSERT statement found in seed file.';
      }
    }
  }
}

// Handle delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
  $id = intval($_POST['delete_id']);
  $stmt = $conn->prepare('DELETE FROM products WHERE id = ?');
  $stmt->bind_param('i', $id);
  if ($stmt->execute()) {
    $success = 'Product deleted.';
  } else {
    $errors[] = 'Failed to delete product.';
  }
  $stmt->close();
}

$products = [];
$res = $conn->query('SELECT * FROM products ORDER BY id DESC');
if ($res) {
  while ($r = $res->fetch_assoc()) $products[] = $r;
}
?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h3>Products</h3>
  <div>
    <a href="product_form.php" class="btn btn-primary">Add Product</a>
  </div>
</div>

<?php if ($success): ?>
  <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
<?php endif; ?>

<?php if (!empty($errors)): ?>
  <div class="alert alert-danger">
    <ul class="mb-0">
      <?php foreach ($errors as $e): ?>
        <li><?php echo htmlspecialchars($e); ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>

<div class="card mb-4">
  <div class="card-body">
    <h5 class="card-title">Import Sample Products</h5>
    <p class="card-text small text-muted">Import the sample set used by the menu page. This will insert rows into <code>products</code>.</p>
    <form method="POST">
      <div class="form-check mb-2">
        <input class="form-check-input" type="checkbox" name="force" id="force">
        <label class="form-check-label" for="force">Force import (delete existing products first)</label>
      </div>
      <button class="btn btn-outline-secondary" name="import_sample" type="submit">Import Sample Products</button>
    </form>
  </div>
</div>

<div class="table-responsive">
  <table class="table table-striped">
    <thead>
      <tr>
        <th>ID</th>
        <th>Image</th>
        <th>Name</th>
        <th>Category</th>
        <th>Price</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php if (empty($products)): ?>
        <tr><td colspan="6" class="text-center text-muted">No products found. You can import sample products above or <a href="product_form.php">add one</a>.</td></tr>
      <?php else: ?>
        <?php foreach ($products as $p): ?>
          <tr>
            <td><?php echo (int)$p['id']; ?></td>
            <td style="width:110px;"><img src="<?php echo htmlspecialchars($p['image_url']); ?>" style="height:60px;object-fit:cover;border-radius:6px;" alt=""></td>
            <td><?php echo htmlspecialchars($p['name']); ?></td>
            <td><?php echo htmlspecialchars($p['category']); ?></td>
            <td>RM <?php echo number_format($p['price'],2); ?> <small class="text-muted"><?php echo htmlspecialchars($p['unit']); ?></small></td>
            <td>
              <a href="product_form.php?id=<?php echo (int)$p['id']; ?>" class="btn btn-sm btn-outline-primary">Edit</a>
              <form method="POST" style="display:inline-block;" onsubmit="return confirm('Delete this product?');">
                <input type="hidden" name="delete_id" value="<?php echo (int)$p['id']; ?>">
                <button class="btn btn-sm btn-outline-danger">Delete</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<?php require_once __DIR__ . '/admin_footer.php'; ?>