<?php 
if (session_status() === PHP_SESSION_NONE) session_start(); 
// --- CONNECT TO DATABASE ---
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "dessertbloom_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

// --- HANDLE SEARCH ---
$search = isset($_GET['search']) ? $_GET['search'] : '';
if ($search !== '') {
    $stmt = $conn->prepare("SELECT * FROM products WHERE name LIKE ? OR category LIKE ? ORDER BY id ASC");
    $like = "%$search%";
    $stmt->bind_param('ss', $like, $like);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $stmt = $conn->prepare("SELECT * FROM products ORDER BY id ASC");
    $stmt->execute();
    $result = $stmt->get_result();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bloom Café - Menu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Pacifico&family=Quicksand:wght@500;700&display=swap" rel="stylesheet">
    
    <style>
        /* --- VISUAL STYLE --- */
        body { 
            background-color: #FFF0F5; /* Lavender Blush */
            font-family: 'Quicksand', sans-serif; 
        }
        
        .glass-card { 
            background: white; 
            border-radius: 25px; 
            border: none;
            box-shadow: 0 10px 20px rgba(255, 183, 178, 0.2);
            transition: transform 0.2s ease;
            overflow: hidden;
        }
        .glass-card:hover { transform: translateY(-5px); }

        .text-pink { color: #FF99AC; }
        
        /* PRICE TAG STYLE */
        .price-tag { 
            background-color: #FFF0F5; 
            color: #d63384; 
            font-weight: bold; 
            padding: 5px 12px; 
            border-radius: 15px;
            font-size: 0.9rem;
            white-space: nowrap; /* Prevents price breaking into 2 lines */
        }

        /* Buttons */
        .btn-pink { 
            background-color: #FFB7B2; 
            color: white; 
            border: none; 
            font-weight: bold; 
            border-radius: 15px;
            padding: 10px;
        }
        .btn-pink:hover { background-color: #ff9e99; }
        
        .btn-filter {
            border-radius: 50px;
            padding: 8px 25px;
            font-weight: bold;
            border: none;
            background: white;
            color: #555;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }
        .btn-filter.active { background-color: #FFB7B2; color: white; }

        /* Pre-order Badge */
        .badge-preorder { 
            background-color: #FFF9C4; 
            color: #FBC02D; 
            font-size: 0.75rem; 
            font-weight: bold;
            padding: 5px 10px; 
            border-radius: 8px; 
            display: inline-block;
        }

        /* Navbar Plate Button */
        .btn-plate {
            background-color: white;
            color: #FF99AC;
            border: 2px solid #FFB7B2;
            border-radius: 50px;
            font-weight: bold;
        }
        .btn-plate:hover { background-color: #FFB7B2; color: white; }
    </style>
</head>
<body>

    <nav class="navbar navbar-light bg-white shadow-sm py-3 mb-4 sticky-top">
        <div class="container">
            <a class="navbar-brand text-pink fw-bold" style="font-family: 'Pacifico', cursive; font-size: 1.8rem;">🌸 Bloom Café</a>
            
            <form class="d-flex mx-auto" style="width: 40%;" action="indexsyaf.php" method="GET">
                <input class="form-control me-2 rounded-pill px-4" type="search" name="search" placeholder="Search sweets..." value="<?= htmlspecialchars($search) ?>" style="border-color: #FFB7B2;">
            </form>
            
            <button class="btn btn-plate px-4" data-bs-toggle="modal" data-bs-target="#plateModal">
                🍽 Plate <span class="badge bg-danger rounded-circle ms-1" id="plate-count">0</span>
            </button>
        </div>
    </nav>

    <div class="container my-5">
        
        <div class="text-center mb-5">
            <h2 class="text-pink mb-3 display-5" style="font-family: 'Pacifico', cursive;">Our Sweet Collection 🌸</h2>
            <div class="d-flex justify-content-center gap-2">
                <button class="btn btn-filter active" onclick="filterSelection('all', this)">All ✨</button>
                <button class="btn btn-filter" onclick="filterSelection('cake', this)">Cakes 🍰</button>
                <button class="btn btn-filter" onclick="filterSelection('pastry', this)">Pastries 🥐</button>
                <button class="btn btn-filter" onclick="filterSelection('drink', this)">Drinks ☕</button>
            </div>
        </div>

        <div class="row g-4"> 
            <?php
            if ($result && $result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    $uniqueID = "details_" . $row['id'];
                    $nameJs = htmlspecialchars($row['name'], ENT_QUOTES);
                    $priceJs = $row['price'];
            ?>
                <div class="col-md-6 col-lg-4 filter-item <?= $row['category'] ?>">
                    <div class="glass-card h-100 p-3 pb-4 d-flex flex-column">
                        <img src="<?= $row['image_url'] ?>" class="card-img-top rounded-4 mb-3" style="height: 220px; object-fit: cover;">
                        
                        <div class="px-2">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h5 class="fw-bold mb-0 me-2"><?= htmlspecialchars($row['name']) ?></h5>
                                <span class="price-tag">
                                    RM <?= number_format($row['price'], 2) ?> 
                                    <small class="fw-normal text-muted" style="font-size: 0.7em;"><?= $row['unit'] ?></small>
                                </span>
                            </div>

                            <div class="mb-2" style="min-height: 25px;">
                                <?php if ($row['is_preorder']): ?>
                                    <span class="badge-preorder">Pre-order 1 hr</span>
                                <?php endif; ?>
                            </div>

                            <div class="text-center mb-3">
                                <a class="text-decoration-underline text-secondary small fw-bold" 
                                   data-bs-toggle="collapse" 
                                   href="#<?= $uniqueID ?>" 
                                   role="button"
                                   style="cursor: pointer;">
                                   View Details
                                </a>
                                <div class="collapse mt-2 text-start text-muted small" id="<?= $uniqueID ?>">
                                    <?= htmlspecialchars($row['description']) ?>
                                </div>
                            </div>

                            <button class="btn btn-pink w-100 shadow-sm" onclick="addToPlate('<?= $nameJs ?>', <?= $priceJs ?>)">
                                Add to Plate
                            </button>
                        </div>
                    </div>
                </div>
            <?php 
                } 
            } else {
                if (isset($_SESSION['admin_id'])) {
                    echo "<div class='text-center text-muted'>No products found. <a href='products.php'>Import sample products</a> or <a href='product_form.php'>add one</a>.</div>";
                } else {
                    echo "<p class='text-center text-muted'>No yummy sweets found.</p>";
                }
            }
            ?>
        </div>
    </div>

    <div class="modal fade" id="plateModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content" style="border-radius: 20px; border: none;">
                <div class="modal-header bg-light">
                    <h5 class="modal-title fw-bold text-pink">🍽 Your Plate</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <ul id="cart-list" class="list-group list-group-flush">
                        <li class="list-group-item text-center text-muted">Your plate is empty!</li>
                    </ul>
                    <hr>
                    <div class="d-flex justify-content-between fw-bold fs-5">
                        <span>Total:</span>
                        <span id="cart-total">RM 0.00</span>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-pink rounded-pill px-4" onclick="alert('Order Sent to Kitchen!')">Checkout</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function filterSelection(c, btn) {
            document.querySelectorAll('.btn-filter').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            document.querySelectorAll('.filter-item').forEach(item => {
                item.style.display = (c == 'all' || item.classList.contains(c)) ? 'block' : 'none';
            });
        }

        let cart = [];
        function addToPlate(name, price) {
            cart.push({ name: name, price: price });
            updateCartDisplay();
        }

        function updateCartDisplay() {
            document.getElementById("plate-count").innerText = cart.length;
            let listHtml = "";
            let total = 0;
            if (cart.length === 0) {
                listHtml = '<li class="list-group-item text-center text-muted">Your plate is empty!</li>';
            } else {
                cart.forEach((item, index) => {
                    listHtml += `<li class="list-group-item d-flex justify-content-between align-items-center">${index + 1}. ${item.name} <span class="fw-bold">RM ${item.price.toFixed(2)}</span></li>`;
                    total += item.price;
                });
            }
            document.getElementById("cart-list").innerHTML = listHtml;
            document.getElementById("cart-total").innerText = "RM " + total.toFixed(2);
        }
    </script>
</body>
</html>