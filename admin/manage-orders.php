<?php
$base_path = '../';
include '../config/db.php';
include '../includes/header.php';
if (empty($_SESSION['user_id']) || ($_SESSION['role'] ?? null) !== 'admin') {
  header("Location: ../login.php"); exit;
}

$note = '';
if (isset($_POST['update_status'])) {
  $oid = (int)$_POST['order_id'];
  $status = $_POST['status'];
  $stmt = $conn->prepare("UPDATE orders SET status=? WHERE id=?");
  $stmt->bind_param("si", $status, $oid);
  $stmt->execute();
  $note = "Order #$oid status updated.";
}

$orders = $conn->query("SELECT o.*, u.name, u.email FROM orders o JOIN users u ON u.id=o.user_id ORDER BY o.created_at DESC");
?>
<h3>Manage Orders</h3>
<?php if($note): ?><div class="alert alert-success"><?= htmlspecialchars($note) ?></div><?php endif; ?>

<div class="table-responsive card shadow-sm">
  <table class="table mb-0 align-middle">
    <thead class="table-light">
      <tr>
        <th>ID</th><th>Customer</th><th>Total</th><th>Status</th><th>Created</th><th>Items</th><th></th>
      </tr>
    </thead>
    <tbody>
      <?php while($o = $orders->fetch_assoc()): ?>
      <?php
        $items = $conn->query("SELECT oi.*, p.name FROM order_items oi JOIN products p ON p.id=oi.product_id WHERE order_id=".(int)$o['id']);
      ?>
      <tr>
        <td>#<?= (int)$o['id'] ?></td>
        <td>
          <div class="fw-semibold"><?= htmlspecialchars($o['name']) ?></div>
          <div class="small text-muted"><?= htmlspecialchars($o['email']) ?></div>
        </td>
        <td>$<?= number_format($o['total_price'],2) ?></td>
        <td><span class="badge bg-secondary text-uppercase"><?= htmlspecialchars($o['status']) ?></span></td>
        <td><?= htmlspecialchars($o['created_at']) ?></td>
        <td>
          <ul class="small ps-3 mb-0">
            <?php while($it = $items->fetch_assoc()): ?>
              <li><?= htmlspecialchars($it['name']) ?> × <?= (int)$it['quantity'] ?> ($<?= number_format($it['price'],2) ?>)</li>
            <?php endwhile; ?>
          </ul>
        </td>
        <td class="text-end">
          <form method="post" class="d-flex gap-2">
            <input type="hidden" name="order_id" value="<?= (int)$o['id'] ?>">
            <select name="status" class="form-select form-select-sm w-auto">
              <?php foreach(['pending','processing','delivered'] as $s): ?>
                <option value="<?= $s ?>" <?= $o['status']===$s?'selected':'' ?>><?= ucfirst($s) ?></option>
              <?php endforeach; ?>
            </select>
            <button class="btn btn-sm btn-primary" name="update_status">Save</button>
          </form>
        </td>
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
