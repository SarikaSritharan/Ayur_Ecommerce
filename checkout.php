<?php
include 'config/db.php';
$base_path = '';
include 'includes/header.php';

if (empty($_SESSION['user_id'])) {
  header("Location: login.php");
  exit;
}
if (empty($_SESSION['cart'])) {
  echo '<div class="alert alert-warning">Your cart is empty.</div>';
  include 'includes/footer.php'; exit;
}

$user_id = (int)$_SESSION['user_id'];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  // Calculate total & create order
  $conn->begin_transaction();
  try {
    $total = 0.0;
    $order_items = [];

    // Lock selected products for update
    $ids = array_map('intval', array_keys($_SESSION['cart']));
    $in = implode(',', array_fill(0, count($ids), '?'));
    $types = str_repeat('i', count($ids));
    $stmt = $conn->prepare("SELECT id, price, stock FROM products WHERE id IN ($in) FOR UPDATE");
    $stmt->bind_param($types, ...$ids);
    $stmt->execute();
    $res = $stmt->get_result();
    $products = [];
    while ($r = $res->fetch_assoc()) $products[$r['id']] = $r;

    foreach ($_SESSION['cart'] as $pid => $qty) {
      $pid = (int)$pid; $qty = (int)$qty;
      if (!isset($products[$pid]) || $qty < 1) continue;
      if ($products[$pid]['stock'] < $qty) throw new Exception("Insufficient stock for product #$pid");
      $price = (float)$products[$pid]['price'];
      $total += $price * $qty;
      $order_items[] = [$pid, $qty, $price];
    }

    $stmt = $conn->prepare("INSERT INTO orders (user_id, total_price, status, created_at) VALUES (?, ?, 'pending', NOW())");
    $stmt->bind_param("id", $user_id, $total);
    $stmt->execute();
    $order_id = $stmt->insert_id;

    $oi = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
    foreach ($order_items as [$pid, $qty, $price]) {
      $oi->bind_param("iiid", $order_id, $pid, $qty, $price);
      $oi->execute();

      $upd = $conn->prepare("UPDATE products SET stock = stock - ? WHERE id=?");
      $upd->bind_param("ii", $qty, $pid);
      $upd->execute();
    }

    $conn->commit();
    unset($_SESSION['cart']);
    echo '<div class="alert alert-success">Order placed successfully! <a href="customer/orders.php">View orders</a>.</div>';
  } catch (Exception $e) {
    $conn->rollback();
    $errors[] = $e->getMessage();
  }
}
?>
<h2>Checkout</h2>
<?php foreach($errors as $err): ?>
  <div class="alert alert-danger"><?= htmlspecialchars($err) ?></div>
<?php endforeach; ?>
<form method="post" class="card p-3 shadow-sm">
  <!-- You can expand this with shipping fields in DB later -->
  <p class="mb-3">Confirm your order. Payment is Cash on Delivery in this demo.</p>
  <button class="btn btn-primary">Place Order</button>
</form>
<?php include 'includes/footer.php'; ?>
