<?php
require_once __DIR__ . '/header.php';
require_once __DIR__ . '/db.php';

$search = isset($_GET['search']) ? $_GET['search'] : '';
$stmt = $conn->prepare("SELECT id, name, price, unit, image_url, description, category, is_preorder FROM products WHERE name LIKE CONCAT('%', ?, '%')");
$stmt->bind_param('s', $search);
$stmt->execute();
$result = $stmt->get_result();
?>

<?php
// Plate count from session
$plate_count = 0;
foreach ($_SESSION['cart'] ?? [] as $it) $plate_count += (int)($it['qty'] ?? 0);
?>

<style>
  .glass-card { background: white; border-radius: 25px; border: none; box-shadow: 0 10px 20px rgba(255, 183, 178, 0.2); transition: transform 0.2s ease; overflow: hidden; }
  .glass-card:hover { transform: translateY(-5px); }
  .text-pink { color: #FF99AC; }
  .price-tag { background-color: #FFF0F5; color: #d63384; font-weight: bold; padding: 5px 12px; border-radius: 15px; font-size: 0.9rem; white-space: nowrap; }
  .btn-pink { background-color: #FFB7B2; color: white; border: none; font-weight: bold; border-radius: 15px; padding: 10px; }
  .btn-pink:hover { background-color: #ff9e99; }
  .btn-filter { border-radius: 50px; padding: 8px 18px; font-weight: bold; border: none; background: white; color: #555; box-shadow: 0 2px 5px rgba(0,0,0,0.05); }
  .btn-filter.active { background-color: #FFB7B2; color: white; }
  .badge-preorder { background-color: #FFF9C4; color: #FBC02D; font-size: 0.75rem; font-weight: bold; padding: 5px 10px; border-radius: 8px; display: inline-block; }
  .btn-plate { background-color: white; color: #FF99AC; border: 2px solid #FFB7B2; border-radius: 50px; font-weight: bold; }
  .btn-plate:hover { background-color: #FFB7B2; color: white; }
</style>

<!-- Top controls: search + filters + plate -->
<div class="container my-5">
  <div class="text-center mb-4">
    <h2 class="text-pink mb-3 display-5" style="font-family: 'Pacifico', cursive;">Our Sweet Collection 🌸</h2>
    <div class="d-flex justify-content-center gap-3 align-items-center flex-wrap" style="width:100%">
      <form class="d-flex" method="GET" style="width:50%; min-width:300px;">
        <input type="search" name="search" class="form-control rounded-pill px-4" placeholder="Search sweets..." value="<?php echo htmlspecialchars($search); ?>">
      </form>

      <div class="ms-3 d-flex gap-2">
        <button class="btn btn-filter active" onclick="filterSelection('all', this); return false;">All ✨</button>
        <button class="btn btn-filter" onclick="filterSelection('cake', this); return false;">Cakes 🍰</button>
        <button class="btn btn-filter" onclick="filterSelection('pastry', this); return false;">Pastries 🥐</button>
        <button class="btn btn-filter" onclick="filterSelection('drink', this); return false;">Drinks ☕</button>
      </div>

      <div class="ms-auto">
        <button class="btn btn-plate px-4" data-bs-toggle="modal" data-bs-target="#plateModal" onclick="refreshCartModal()">
          🍽 Plate <span class="badge bg-danger rounded-circle ms-1" id="plate-count"><?php echo $plate_count; ?></span>
        </button>
      </div>
    </div>
  </div>

  <div class="row g-4" id="product-grid">
    <?php if ($result && $result->num_rows > 0): while($row = $result->fetch_assoc()): ?>
      <?php $catClass = htmlspecialchars(strtolower(preg_replace('/[^a-z0-9]+/','', $row['category'] ?? ''))); ?>
      <div class="col-md-6 col-lg-4 filter-item <?php echo $catClass; ?>">
        <div class="glass-card h-100 p-3 pb-4 d-flex flex-column">
          <img src="<?php echo htmlspecialchars($row['image_url']); ?>" class="card-img-top rounded-4 mb-3" style="height: 220px; object-fit: cover;">
          <div class="px-2 mt-auto">
            <div class="d-flex justify-content-between align-items-start mb-2">
              <h5 class="fw-bold mb-0 me-2"><?php echo htmlspecialchars($row['name']); ?></h5>
              <span class="price-tag">RM <?php echo number_format($row['price'],2); ?> <small class="fw-normal text-muted" style="font-size:0.7em;"><?php echo htmlspecialchars($row['unit']); ?></small></span>
            </div>
            <div class="mb-2" style="min-height: 25px;">
              <?php if ($row['is_preorder']): ?>
                <span class="badge-preorder">Pre-order 1 hr</span>
              <?php endif; ?>
            </div>

            <div class="text-center mb-3">
              <a class="text-decoration-underline text-secondary small fw-bold" data-bs-toggle="collapse" href="#details_<?php echo (int)$row['id']; ?>" role="button" style="cursor: pointer;">View Details</a>
              <div class="collapse mt-2 text-start text-muted small" id="details_<?php echo (int)$row['id']; ?>"><?php echo htmlspecialchars($row['description']); ?></div>
            </div>

            <div class="d-grid">
              <button class="btn btn-pink w-100" onclick="addToPlate(<?php echo (int)$row['id']; ?>); return false;">Add to Plate</button>
            </div>
          </div>
        </div>
      </div>
    <?php endwhile; else: ?>
      <p class="text-center text-muted">No items found.</p>
    <?php endif; ?>
  </div>
</div>

<!-- Plate Modal -->
<div class="modal fade" id="plateModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content" style="border-radius: 20px; border: none;">
      <div class="modal-header bg-light">
        <h5 class="modal-title fw-bold text-pink">🍽 Your Plate</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <ul id="cart-list" class="list-group list-group-flush">
          <?php // initial server-rendered content (get_cart.php used to refresh) ?>
          <?php if (empty($_SESSION['cart'])): ?>
            <li class="list-group-item text-center text-muted">Your plate is empty!</li>
          <?php else: ?>
            <?php foreach ($_SESSION['cart'] as $it): ?>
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
              <div class="fw-bold">RM <?php $t=0; foreach($_SESSION['cart'] as $it) $t += ((float)$it['price'] * (int)$it['qty']); echo number_format($t,2); ?></div>
            </li>
          <?php endif; ?>
        </ul>
        <hr>
        <div class="d-flex justify-content-between fw-bold fs-5">
          <span>Total:</span>
          <span id="cart-total">RM <?php $t=0; foreach($_SESSION['cart'] as $it) $t += ((float)$it['price'] * (int)$it['qty']); echo number_format($t,2); ?></span>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">Close</button>
        <a href="cart.php" class="btn btn-pink rounded-pill px-4">View Cart / Checkout</a>
      </div>
    </div>
  </div>
</div>

<script>
function filterSelection(c, btn) {
  document.querySelectorAll('.btn-filter').forEach(b => b.classList.remove('active'));
  if (btn) btn.classList.add('active');
  document.querySelectorAll('.filter-item').forEach(item => {
    item.style.display = (c == 'all' || item.classList.contains(c)) ? 'block' : 'none';
  });
}

async function addToPlate(id) {
  try {
    const form = new FormData();
    form.append('product_id', id);
    form.append('quantity', 1);
    form.append('ajax', 1);

    const res = await fetch('add_to_cart.php', { method: 'POST', body: form });
    const data = await res.json();
    if (data && data.success) {
      document.getElementById('plate-count').innerText = data.count;
      refreshCartModal();
    } else {
      alert('Could not add item to cart.');
    }
  } catch (e) {
    console.error(e);
    alert('Error adding to cart');
  }
}

async function refreshCartModal(){
  try {
    const res = await fetch('get_cart.php');
    const html = await res.text();
    document.getElementById('cart-list').innerHTML = html;
    // update total
    const totalNode = document.getElementById('cart-total');
    // extract last li total if exists
    const tmp = document.createElement('div'); tmp.innerHTML = html;
    const lis = tmp.querySelectorAll('li');
    if (lis.length) {
      const last = lis[lis.length - 1];
      if (last) {
        totalNode.innerText = last.querySelector('.fw-bold:last-child') ? last.querySelector('.fw-bold:last-child').innerText : totalNode.innerText;
      }
    }
  } catch (e) {
    console.error('Failed to refresh cart modal', e);
  }
}
</script>

<?php require_once __DIR__ . '/footer.php'; ?>