<?php
require_once __DIR__ . '/admin_guard.php';
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/admin_header.php';

$errors = [];
$success = '';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$product = null;
if ($id) {
  $stmt = $conn->prepare('SELECT * FROM products WHERE id = ? LIMIT 1');
  $stmt->bind_param('i', $id);
  $stmt->execute();
  $product = $stmt->get_result()->fetch_assoc();
  $stmt->close();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim($_POST['name'] ?? '');
  $category = trim($_POST['category'] ?? 'other');
  $price = (float)($_POST['price'] ?? 0);
  $unit = trim($_POST['unit'] ?? '');
  $image_url = trim($_POST['image_url'] ?? '');
  $description = trim($_POST['description'] ?? '');
  $is_preorder = isset($_POST['is_preorder']) ? 1 : 0;
  $has_temp_opt = isset($_POST['has_temp_opt']) ? 1 : 0;

  if ($name === '') $errors[] = 'Name is required.';
  if ($price <= 0) $errors[] = 'Price must be greater than 0.';

  // Handle file upload if provided
  if (!empty($_FILES['image_file']['tmp_name'])) {
    $uploadDir = __DIR__ . '/uploads';
    if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
    $ext = pathinfo($_FILES['image_file']['name'], PATHINFO_EXTENSION);
    $filename = time() . '_' . bin2hex(random_bytes(6)) . '.' . $ext;
    $dest = $uploadDir . '/' . $filename;
    if (move_uploaded_file($_FILES['image_file']['tmp_name'], $dest)) {
      // stored relative path
      $image_url = 'uploads/' . $filename;
    } else {
      $errors[] = 'Failed to move uploaded file.';
    }
  }

  if (empty($errors)) {
    if (!empty($_POST['id'])) {
      // Update
      $id = intval($_POST['id']);
      $stmt = $conn->prepare('UPDATE products SET name=?, category=?, price=?, unit=?, image_url=?, description=?, is_preorder=?, has_temp_opt=? WHERE id=?');
      $stmt->bind_param('ssdsssiii', $name, $category, $price, $unit, $image_url, $description, $is_preorder, $has_temp_opt, $id);
      if ($stmt->execute()) {
        $success = 'Product updated.';
      } else {
        $errors[] = 'Failed to update product: ' . $stmt->error;
      }
      $stmt->close();
    } else {
      // Insert
      $stmt = $conn->prepare('INSERT INTO products (name, category, price, unit, image_url, description, is_preorder, has_temp_opt) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
      $stmt->bind_param('ssdsssii', $name, $category, $price, $unit, $image_url, $description, $is_preorder, $has_temp_opt);
      if ($stmt->execute()) {
        $success = 'Product added.';
        // Reset values for new form
        $name = $category = $unit = $image_url = $description = '';
        $price = 0;
        $is_preorder = $has_temp_opt = 0;
      } else {
        $errors[] = 'Failed to insert product: ' . $stmt->error;
      }
      $stmt->close();
    }
  }
}
?>

<div class="row">
  <div class="col-md-8">
    <h3><?php echo $id ? 'Edit Product' : 'Add Product'; ?></h3>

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

    <form method="POST" enctype="multipart/form-data">
      <?php if ($id): ?><input type="hidden" name="id" value="<?php echo (int)$id; ?>"><?php endif; ?>

      <div class="mb-3">
        <label class="form-label">Name</label>
        <input type="text" name="name" class="form-control" required value="<?php echo htmlspecialchars($product['name'] ?? ($name ?? '')); ?>">
      </div>

      <div class="mb-3">
        <label class="form-label">Category</label>
        <select name="category" class="form-control">
          <?php $cats = ['cake' => 'Cake', 'pastry' => 'Pastry', 'drink' => 'Drink', 'other' => 'Other']; ?>
          <?php foreach ($cats as $k => $v): ?>
            <option value="<?php echo $k; ?>" <?php if (($product['category'] ?? ($category ?? '')) === $k) echo 'selected'; ?>><?php echo $v; ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="mb-3 row">
        <div class="col-md-6">
          <label class="form-label">Price</label>
          <input type="number" step="0.01" name="price" class="form-control" required value="<?php echo htmlspecialchars($product['price'] ?? ($price ?? '')); ?>">
        </div>
        <div class="col-md-6">
          <label class="form-label">Unit</label>
          <input type="text" name="unit" class="form-control" value="<?php echo htmlspecialchars($product['unit'] ?? ($unit ?? '')); ?>">
        </div>
      </div>

      <div class="mb-3">
        <label class="form-label">Image URL (or upload below)</label>
        <input type="text" name="image_url" class="form-control" value="<?php echo htmlspecialchars($product['image_url'] ?? ($image_url ?? '')); ?>">
      </div>

      <div class="mb-3">
        <label class="form-label">Upload Image</label>
        <input type="file" name="image_file" class="form-control">
        <?php if (!empty($product['image_url'])): ?>
          <div class="mt-2"><img src="<?php echo htmlspecialchars($product['image_url']); ?>" style="height:80px;object-fit:cover;border-radius:6px;"></div>
        <?php endif; ?>
      </div>

      <div class="mb-3">
        <label class="form-label">Description</label>
        <textarea name="description" class="form-control"><?php echo htmlspecialchars($product['description'] ?? ($description ?? '')); ?></textarea>
      </div>

      <div class="form-check mb-2">
        <input class="form-check-input" type="checkbox" name="is_preorder" id="is_preorder" <?php if (($product['is_preorder'] ?? ($is_preorder ?? 0))): ?>checked<?php endif; ?>>
        <label class="form-check-label" for="is_preorder">Pre-order</label>
      </div>

      <div class="form-check mb-3">
        <input class="form-check-input" type="checkbox" name="has_temp_opt" id="has_temp_opt" <?php if (($product['has_temp_opt'] ?? ($has_temp_opt ?? 0))): ?>checked<?php endif; ?>>
        <label class="form-check-label" for="has_temp_opt">Has temperature options</label>
      </div>

      <button class="btn btn-primary" type="submit"><?php echo $id ? 'Update' : 'Add'; ?></button>
      <a href="products.php" class="btn btn-secondary ms-2">Back</a>
    </form>
  </div>
</div>

<?php require_once __DIR__ . '/admin_footer.php'; ?>