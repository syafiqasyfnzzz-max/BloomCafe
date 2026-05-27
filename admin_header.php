<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Panel | Pastels and Bakes Café</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="style.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg" style="background:#FFE4E1;">
  <div class="container">
    <a class="navbar-brand fw-bold" href="dashboard.php">
      Admin Panel
    </a>
    <a href="adminlogout.php" class="btn btn-outline-danger btn-sm">
      Logout
    </a>
  </div>
</nav>

<main class="container py-4">
