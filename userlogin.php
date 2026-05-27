<?php
require_once __DIR__ . "/db.php";
require_once __DIR__ . "/header.php";

$errors = [];
$success = "";

if (isset($_GET["registered"])) {
  $success = "Registration successful. Please login.";
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $email = trim($_POST["email"] ?? "");
  $password = $_POST["password"] ?? "";

  if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Please enter a valid email.";
  }
  if ($password === "") {
    $errors[] = "Password is required.";
  }

  if (empty($errors)) {
    $stmt = $conn->prepare("SELECT user_id, full_name, password_hash FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();

    if ($user && password_verify($password, $user["password_hash"])) {
      $_SESSION["user_id"] = $user["user_id"];
      $_SESSION["user_name"] = $user["full_name"];
      header("Location: profile.php");
      exit;
    } else {
      $errors[] = "Invalid email or password.";
    }
  }
}
?>

<div class="row justify-content-center">
  <div class="col-md-6 col-lg-5">
    <div class="card shadow-sm">
      <div class="card-body p-4">
        <h3 class="mb-3 text-center">Login</h3>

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
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required>
          </div>

          <button type="submit" class="btn btn-primary w-100">
            Login
          </button>
        </form>

        <div class="text-center mt-3">
          <a href="register.php">No account? Register as customer</a>
          <br>
          <a href="adminlogin.php">Login as admin</a>
          <br>
          <small class="text-muted">Admin accounts are created by site admins only.</small>
        </div>
      </div>
    </div>
  </div>
</div>

<?php require_once __DIR__ . "/footer.php"; ?>