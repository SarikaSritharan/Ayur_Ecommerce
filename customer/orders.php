<?php
$base_path = '../';
include '../config/db.php';
include '../includes/header.php';
if (empty($_SESSION['user_id'])) { header("Location: ../login.php"); exit; }

$uid = (int)$_SESSION['user_id'];
$orders = $conn->query("SELECT * FROM orders WHERE user_id=$uid ORDER BY created_at DESC");
?>
<h3>My Orders</h3>
<?php if ($orders->num_rows === 0): ?>
  <div class="alert alert-info">No orders yet.</div>
<?php else: ?>
<div class="table-responsive card shadow-sm">
  <table class="table mb-0 align-middle">
    <thead class="table-light"><tr><th>ID</th><th>Total</th><th>Status</th><th>Created</th><th>Items</th></tr></thead>
    <tbody>
    <?php while($o=$orders->fetch_assoc()): ?>
      <?php $items = $conn->query("SELECT oi.*, p.name FROM order_items oi JOIN products p ON p.id=oi.product_id WHERE order_id=".(int)$o['id']); ?>
      <tr>
        <td>#<?= (int)$o['id'] ?></td>
        <td>$<?= number_format($o['total_price'],2) ?></td>
        <td><span class="badge bg-secondary"><?= htmlspecialchars($o['status']) ?></span></td>
        <td><?= htmlspecialchars($o['created_at']) ?></td>
        <td>
          <ul class="small ps-3 mb-0">
          <?php while($it=$items->fetch_assoc()): ?>
            <li><?= htmlspecialchars($it['name']) ?> × <?= (int)$it['quantity'] ?> ($<?= number_format($it['price'],2) ?>)</li>
          <?php endwhile; ?>
          </ul>
        </td>
      </tr>
    <?php endwhile; ?>
    </tbody>
  </table>
</div>
<?php endif; ?>
<?php include '../includes/footer.php'; ?>
