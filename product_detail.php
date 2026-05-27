<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/header.php';

// Get the ID from the URL (e.g., product_detail.php?id=5)
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id > 0) {
    $stmt = $conn->prepare("SELECT * FROM products WHERE id = ? LIMIT 1");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $product = $result->fetch_assoc();
}

// If no product found, stop here
if (empty($product)) {
    die("Product not found!"); 
}
?>

<style>
  body { background-color: #FFF0F5; font-family: 'Segoe UI', sans-serif; }
  .glass-card { background: white; border-radius: 20px; border: none; box-shadow: 0 4px 15px rgba(214, 51, 132, 0.15); }
  .text-pink { color: #d63384; }
  .btn-pink { background-color: #ffafcc; color: white; border: none; font-weight: bold; }
  .btn-pink:hover { background-color: #ff8fab; }
</style>



    <div class="container">
        <div class="glass-card p-5">
            <div class="row align-items-center">
                <div class="col-md-6 mb-4 mb-md-0">
                    <img src="<?= $product['image_url'] ?>" class="img-fluid rounded shadow-sm w-100" style="object-fit: cover; max-height: 400px;">
                </div>

                <div class="col-md-6">
                    <h5 class="text-muted text-uppercase small ls-1"><?= $product['category'] ?></h5>
                    <h1 class="fw-bold mb-3"><?= htmlspecialchars($product['name']) ?></h1>
                    
                    <h2 class="text-pink mb-4">
                        RM <?= number_format($product['price'], 2) ?> 
                        <span class="fs-6 text-muted"><?= $product['unit'] ?></span>
                    </h2>

                    <p class="lead text-secondary mb-4"><?= htmlspecialchars($product['description']) ?></p>

                    <?php if ($product['is_preorder']): ?>
                        <div class="alert alert-warning d-inline-block py-2 px-3 rounded-pill mb-4">
                            ⚠️ This item requires 1 hour pre-order time.
                        </div>
                    <?php endif; ?>

                    <hr class="my-4 text-muted opacity-25">

                    <div class="d-grid gap-2">
                        <?php if ($product['has_temp_opt']): ?>
                            <label class="fw-bold">Preference:</label>
                            <select class="form-select mb-2">
                                <option>Ice Cold ❄️</option>
                                <option>Hot 🔥</option>
                            </select>
                        <?php endif; ?>
                        
                        <form method="POST" action="add_to_cart.php">
                          <input type="hidden" name="product_id" value="<?php echo (int)($product['id'] ?? 0); ?>">
                          <input type="hidden" name="quantity" value="1">
                          <button class="btn btn-pink btn-lg rounded-pill" type="submit">Add to Cart</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

<?php require_once __DIR__ . '/footer.php'; ?>