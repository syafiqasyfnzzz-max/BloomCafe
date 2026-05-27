<?php
require_once __DIR__ . "/auth_guard.php";
require_once __DIR__ . "/db.php";
require_once __DIR__ . "/header.php";

$user_id = $_SESSION["user_id"];
$errors = [];
$success = "";

// Fetch user data
$stmt = $conn->prepare("SELECT full_name, email, phone FROM users WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$user) {
  session_unset();
  session_destroy();
  header("Location: userlogin.php");
  exit;
}

// Update profile
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $full_name = trim($_POST["full_name"] ?? "");
  $phone = trim($_POST["phone"] ?? "");

  if ($full_name === "") {
    $errors[] = "Full name is required.";
  }

  if (empty($errors)) {
    $stmt = $conn->prepare("UPDATE users SET full_name = ?, phone = ? WHERE user_id = ?");
    $stmt->bind_param("ssi", $full_name, $phone, $user_id);

    if ($stmt->execute()) {
      $success = "Profile updated successfully.";
      $_SESSION["user_name"] = $full_name;
      $user["full_name"] = $full_name;
      $user["phone"] = $phone;
    } else {
      $errors[] = "Update failed. Please try again.";
    }
    $stmt->close();
  }
}
?>

<div class="row justify-content-center">
  <div class="col-md-8 col-lg-6">
    <div class="card shadow-sm">
      <div class="card-body p-4">
        <h3 class="mb-1">My Profile</h3>
        <p class="text-muted mb-4">View and update your personal information.</p>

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
            <label class="form-label">Full Name</label>
            <input type="text" name="full_name" class="form-control"
                   value="<?php echo htmlspecialchars($user["full_name"]); ?>" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Email (read-only)</label>
            <input type="text" class="form-control"
                   value="<?php echo htmlspecialchars($user["email"]); ?>" disabled>
          </div>

          <div class="mb-3">
            <label class="form-label">Phone</label>
            <input type="text" name="phone" class="form-control"
                   value="<?php echo htmlspecialchars($user["phone"] ?? ""); ?>">
          </div>

          <button type="submit" class="btn btn-primary w-100">Save changes</button>
        </form>
      </div>
    </div>
  </div>
</div>

<?php require_once __DIR__ . "/footer.php"; ?>