<?php
if (session_status() === PHP_SESSION_NONE) session_start();

// Allow $base_path for subfolders
if (!isset($base_path)) $base_path = '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>AyurLeaf Cart</title>

  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="<?= $base_path ?>assets/css/bootstrap.min.css">
  <link rel="stylesheet" href="<?= $base_path ?>assets/css/style.css">
  <link rel="icon" type="image/png" href="<?= $base_path ?>images/logo.png" />
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-light border-bottom sticky-top">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="<?= $base_path ?>index.php">
      <img src="<?= $base_path ?>images/logo.png" alt="logo" height="36" class="me-2">
      <span>AyurLeaf Cart</span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navMain">
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0">

        <!-- Always visible -->
        <li class="nav-item"><a class="nav-link" href="<?= $base_path ?>index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= $base_path ?>product.php">Our Products</a></li>

        <?php if (!empty($_SESSION['user_id'])): ?>
          
          <?php if ($_SESSION['role'] === 'admin'): ?>
            <!-- Admin view -->
            <li class="nav-item"><a class="nav-link" href="<?= $base_path ?>admin/dashboard.php">Admin</a></li>
            <li class="nav-item"><a class="btn btn-outline-danger ms-lg-2" href="<?= $base_path ?>logout.php">Logout</a></li>

          <?php else: ?>
            <!-- Registered customer view -->
            <li class="nav-item"><a class="nav-link" href="<?= $base_path ?>cart.php">Cart</a></li>
            <li class="nav-item"><a class="nav-link" href="<?= $base_path ?>customer/orders.php">My Orders</a></li>
            <li class="nav-item"><a class="nav-link" href="<?= $base_path ?>customer/profile.php">Profile</a></li>
            <li class="nav-item"><a class="btn btn-outline-danger ms-lg-2" href="<?= $base_path ?>logout.php">Logout</a></li>
          <?php endif; ?>

        <?php else: ?>
          <!-- Visitor view -->
          <li class="nav-item"><a class="btn btn-primary ms-lg-2" href="<?= $base_path ?>login.php">Login</a></li>
          <li class="nav-item"><a class="btn btn-outline-primary ms-lg-2" href="<?= $base_path ?>register.php">Register</a></li>
        <?php endif; ?>

      </ul>
    </div>
  </div>
</nav>

<main class="container py-4">
