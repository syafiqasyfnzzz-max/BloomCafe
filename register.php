<?php
require_once __DIR__ . "/db.php";
require_once __DIR__ . "/header.php";

$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {

  $full_name = trim($_POST["full_name"] ?? "");
  $email = trim($_POST["email"] ?? "");
  $password = $_POST["password"] ?? "";
  $confirm_password = $_POST["confirm_password"] ?? "";

  // Validation
  if ($full_name === "") {
    $errors[] = "Full name is required.";
  }

  if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Valid email is required.";
  }

  if (strlen($password) < 6) {
    $errors[] = "Password must be at least 6 characters.";
  }

  if ($password !== $confirm_password) {
    $errors[] = "Passwords do not match.";
  }

  // Check duplicate email
  if (empty($errors)) {
    $stmt = $conn->prepare("SELECT user_id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
      $errors[] = "Email already registered.";
    }
    $stmt->close();
  }

  // Insert user
  if (empty($errors)) {
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $conn->prepare(
      "INSERT INTO users (full_name, email, password_hash) VALUES (?, ?, ?)"
    );
    $stmt->bind_param("sss", $full_name, $email, $password_hash);

    if ($stmt->execute()) {
      header("Location: userlogin.php?registered=1");
      exit;
    } else {
      $errors[] = "Registration failed. Please try again.";
    }
    $stmt->close();
  }
}
?>

<div class="row justify-content-center">
  <div class="col-md-6 col-lg-5">
    <div class="card shadow-sm">
      <div class="card-body p-4">
        <h3 class="mb-3 text-center">Create Account</h3>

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
            <label class="form-label">Full Name</label>
            <input type="text" name="full_name" class="form-control" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Confirm Password</label>
            <input type="password" name="confirm_password" class="form-control" required>
          </div>

          <button type="submit" class="btn btn-primary w-100">
            Register
          </button>
        </form>

        <div class="text-center mt-3">
          <a href="userlogin.php">Already have an account? Login</a>
          <br>
          <small class="text-muted">Want to sell? Seller accounts are created by site admins only.</small>
        </div>
      </div>
    </div>
  </div>
</div>

<?php require_once __DIR__ . "/footer.php"; ?>