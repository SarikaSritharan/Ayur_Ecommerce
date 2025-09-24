<?php
session_start();
$base_path = '../';
include '../config/db.php';
include '../includes/header.php';

// Restrict access: Only admin@gmail.com can access
if (empty($_SESSION['user_id']) || ($_SESSION['role'] ?? null) !== 'admin' || ($_SESSION['name'] ?? '') !== 'Admin') {
    header("Location: ../login.php");
    exit;
}

// Fetch dashboard stats
$stats = [
    'products'  => $conn->query("SELECT COUNT(*) c FROM products")->fetch_assoc()['c'] ?? 0,
    'orders'    => $conn->query("SELECT COUNT(*) c FROM orders")->fetch_assoc()['c'] ?? 0,
    'customers' => $conn->query("SELECT COUNT(*) c FROM users WHERE role='customer'")->fetch_assoc()['c'] ?? 0,
    'sales'     => $conn->query("SELECT COALESCE(SUM(total_price),0) s FROM orders")->fetch_assoc()['s'] ?? 0,
];
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3>Admin Dashboard</h3>
    
</div>

<div class="row g-3">
  <div class="col-sm-6 col-lg-3">
    <div class="card shadow-sm"><div class="card-body">
      <div class="text-muted small">Products</div>
      <div class="fs-3 fw-bold"><?= (int)$stats['products'] ?></div>
    </div></div>
  </div>
  <div class="col-sm-6 col-lg-3">
    <div class="card shadow-sm"><div class="card-body">
      <div class="text-muted small">Orders</div>
      <div class="fs-3 fw-bold"><?= (int)$stats['orders'] ?></div>
    </div></div>
  </div>
  <div class="col-sm-6 col-lg-3">
    <div class="card shadow-sm"><div class="card-body">
      <div class="text-muted small">Customers</div>
      <div class="fs-3 fw-bold"><?= (int)$stats['customers'] ?></div>
    </div></div>
  </div>
  <div class="col-sm-6 col-lg-3">
    <div class="card shadow-sm"><div class="card-body">
      <div class="text-muted small">Total Sales</div>
      <div class="fs-3 fw-bold">$<?= number_format($stats['sales'],2) ?></div>
    </div></div>
  </div>
</div>

<div class="mt-4 d-flex gap-2">
  <a class="btn btn-outline-primary" href="manage-products.php">Manage Products</a>
  <a class="btn btn-outline-primary" href="manage-orders.php">Manage Orders</a>
  <a class="btn btn-outline-primary" href="manage-customers.php">Manage Customers</a>
</div>

<?php include '../includes/footer.php'; ?>
