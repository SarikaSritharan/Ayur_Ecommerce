<?php
$base_path = '../';
include '../config/db.php';
include '../includes/header.php';
if (empty($_SESSION['user_id']) || ($_SESSION['role'] ?? null) !== 'admin') {
  header("Location: ../login.php"); exit;
}

$users = $conn->query("SELECT id, name, email, role, created_at FROM users ORDER BY created_at DESC");
?>
<h3>Manage Customers</h3>
<div class="table-responsive card shadow-sm">
  <table class="table mb-0">
    <thead class="table-light">
      <tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Joined</th></tr>
    </thead>
    <tbody>
      <?php while($u = $users->fetch_assoc()): ?>
        <tr>
          <td>#<?= (int)$u['id'] ?></td>
          <td><?= htmlspecialchars($u['name']) ?></td>
          <td><?= htmlspecialchars($u['email']) ?></td>
          <td><span class="badge bg-<?= $u['role']==='admin'?'danger':'success' ?>"><?= htmlspecialchars($u['role']) ?></span></td>
          <td><?= htmlspecialchars($u['created_at']) ?></td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>

<div class="mt-4 d-flex gap-2">
<a class="btn btn-primary" href="dashboard.php">Dashboard</a>
  <a class="btn btn-outline-primary" href="manage-products.php">Manage Products</a>
  <a class="btn btn-outline-primary" href="manage-orders.php">Manage Orders</a>
  <a class="btn btn-outline-primary" href="manage-customers.php">Manage Customers</a>
</div>
<?php include '../includes/footer.php'; ?>
