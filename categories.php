<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/admin_guard.php';

$errors = [];
$success = '';

// Allow creating the categories table from the admin UI (admin must confirm)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_categories_table'])) {
  $createSQL = "CREATE TABLE IF NOT EXISTS `categories` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `name` varchar(100) NOT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `name` (`name`)
  ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
  try {
    $conn->query($createSQL);
    // Seed a few default categories
    $conn->query("INSERT IGNORE INTO categories (name) VALUES ('cake'), ('pastry'), ('drink')");
    $success = 'Categories table created and seeded.';
  } catch (mysqli_sql_exception $e) {
    $errors[] = 'Failed to create categories table: ' . $e->getMessage();
  }
}

// Normal add/delete handlers (only if table exists)
if (isset($_POST['add'])) {
  $name = trim($_POST['name'] ?? '');
  if ($name !== '') {
    $stmt = $conn->prepare("INSERT INTO categories(name) VALUES(?)");
    $stmt->bind_param("s", $name);
    $stmt->execute();
    $stmt->close();
  }
}
if (isset($_GET['del'])) {
  $id = (int)($_GET['del'] ?? 0);
  if ($id > 0) {
    $stmt2 = $conn->prepare("DELETE FROM categories WHERE id = ?");
    $stmt2->bind_param("i", $id);
    $stmt2->execute();
    $stmt2->close();
  }
}

// Attempt to load categories; if table is missing, $cats will be false
try {
  $cats = $conn->query("SELECT * FROM categories");
} catch (mysqli_sql_exception $e) {
  $cats = false;
}

require_once __DIR__ . '/admin_header.php';
?>

<div class="row">
  <div class="col-md-10">
    <div class="card shadow-sm mb-3">
      <div class="card-body">
        <h3 class="mb-3">Categories</h3>

        <form method="post" class="mb-3 d-flex gap-2">
          <input name="name" class="form-control" placeholder="Category Name" required>
          <button name="add" class="btn btn-success">Add</button>
        </form>

        <?php if ($cats === false): ?>
          <div class="alert alert-warning">
            <p class="mb-2">The <code>categories</code> table does not exist in your database.</p>
            <form method="POST" onsubmit="return confirm('Create categories table?');">
              <button name="create_categories_table" class="btn btn-outline-primary">Create categories table (adds default: cake, pastry, drink)</button>
            </form>
          </div>
        <?php else: ?>
          <table class="table">
            <thead>
              <tr><th>Name</th><th></th></tr>
            </thead>
            <tbody>
              <?php while($c=$cats->fetch_assoc()): ?>
                <tr>
                  <td><?= htmlspecialchars($c['name']) ?></td>
                  <td><a href="?del=<?= (int)$c['id'] ?>" class="btn btn-sm btn-danger">Delete</a></td>
                </tr>
              <?php endwhile; ?>
            </tbody>
          </table>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/admin_footer.php'; ?>