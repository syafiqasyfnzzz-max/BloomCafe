<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Bloom Cafe</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- Bootstrap CSS -->
  <link 
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" 
    rel="stylesheet"
  >

  <!-- Google Fonts (match groupmate) -->
  <link href="https://fonts.googleapis.com/css2?family=Pacifico&family=Quicksand:wght@500;700&display=swap" rel="stylesheet">

  <!-- Custom CSS -->
  <link 
    href="style.css" 
    rel="stylesheet"
  >

  <!-- Fallback font apply -->
  <style>
    body { font-family: 'Quicksand', sans-serif; }
  </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg bg-white shadow-sm sticky-top">
  <div class="container">
<a class="navbar-brand fw-bold"
   href="index.php"
   style="font-family: 'Pacifico', cursive; font-size: 1.8rem; color:#FF99AC;">
      🌸 Bloom Cafe
    </a>

    <div class="ms-auto d-flex gap-2">
      <?php if (isset($_SESSION['user_id'])): ?>
        <a href="profile.php" class="btn btn-outline-secondary btn-sm">
          Profile
        </a>
        <a href="logout.php" class="btn btn-outline-danger btn-sm">
          Logout
        </a>
      <?php else: ?>
        <a href="userlogin.php" class="btn btn-outline-secondary btn-sm">
          Login
        </a>
        <a href="register.php" class="btn btn-primary btn-sm">
          Register
        </a>
      <?php endif; ?>
    </div>
  </div>
</nav>

<!-- PAGE CONTENT START -->
<main class="container py-4">
