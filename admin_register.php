<?php
require_once __DIR__ . '/admin_guard.php';
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/header.php';

// Only logged-in admins may access this page (admin_guard redirects otherwise)
$errors = [];
$success = ''; 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = trim($_POST['username'] ?? '');
  $password = $_POST['password'] ?? '';
  $confirm = $_POST['confirm'] ?? '';
  $confirm_checkbox = isset($_POST['confirm_checkbox']);

  if ($username === '') $errors[] = 'Username is required.';
  if (strlen($password) < 6) $errors[] = 'Password must be at least 6 characters.';
  if ($password !== $confirm) $errors[] = 'Passwords do not match.';
  if (!$confirm_checkbox) $errors[] = 'You must confirm creating an admin account.';

  if (empty($errors)) {
    $stmt = $conn->prepare("SELECT id FROM admin WHERE username = ? LIMIT 1");
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $exists = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if ($exists) {
      $errors[] = 'Username already exists.';
    } else {
      $hash = password_hash($password, PASSWORD_DEFAULT);
      $stmt2 = $conn->prepare("INSERT INTO admin (username, password) VALUES (?, ?)");
      $stmt2->bind_param('ss', $username, $hash);
      if ($stmt2->execute()) {
        $success = 'Admin account created successfully. You can now login.';
      } else {
        $errors[] = 'Failed to create admin. Check DB setup.';
      }
      $stmt2->close();
    }
  }
}
?>

<div class="row justify-content-center">
  <div class="col-md-6 col-lg-5">
    <div class="card shadow-sm">
      <div class="card-body p-4">
        <h3 class="mb-3 text-center">Register as Admin</h3>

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

        <form method="POST">
          <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" name="username" class="form-control" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Confirm Password</label>
            <input type="password" name="confirm" class="form-control" required>
          </div>

          <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" value="1" id="confirm_checkbox" name="confirm_checkbox">
            <label class="form-check-label" for="confirm_checkbox">
              I understand this will create an **admin** account with full privileges.
            </label>
          </div>

          <button type="submit" class="btn btn-primary w-100">Register as Admin</button>
        </form>

        <div class="text-center mt-3">
          <a href="adminlogin.php">Already an admin? Login</a>
        </div>

      </div>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>