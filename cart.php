<?php
include 'config/db.php';
$base_path = '';
include 'includes/header.php';

if (session_status() === PHP_SESSION_NONE) session_start();

// Remove item
if (isset($_GET['remove'])) {
    $rid = (int)$_GET['remove'];
    if (isset($_SESSION['cart'][$rid])) unset($_SESSION['cart'][$rid]);
    $_SESSION['success'] = "Product removed from cart.";
    header("Location: cart.php");
    exit;
}

$cartItems = [];
$total = 0;
if (!empty($_SESSION['cart'])) {
    $ids = implode(',', array_keys($_SESSION['cart']));
    $res = $conn->query("SELECT * FROM products WHERE id IN ($ids)");
    while($p = $res->fetch_assoc()) {
        $p['qty'] = $_SESSION['cart'][$p['id']];
        $p['subtotal'] = $p['qty'] * $p['price'];
        $total += $p['subtotal'];
        $cartItems[] = $p;
    }
}
?>

<h2>My Cart</h2>

<?php if(isset($_SESSION['success'])): ?>
    <div class="alert alert-success"><?= htmlspecialchars($_SESSION['success']) ?></div>
    <?php unset($_SESSION['success']); ?>
<?php endif; ?>

<?php if(empty($cartItems)): ?>
    <div class="alert alert-info">Your cart is empty.</div>
<?php else: ?>
<table class="table table-bordered">
    <thead>
        <tr>
            <th>Image</th><th>Name</th><th>Price</th><th>Quantity</th><th>Subtotal</th><th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($cartItems as $item): ?>
        <tr>
            <td><img src="uploads/products/<?= htmlspecialchars($item['image']) ?>" style="width:48px;height:48px;object-fit:cover"></td>
            <td><?= htmlspecialchars($item['name']) ?></td>
            <td>$<?= number_format($item['price'],2) ?></td>
            <td><?= (int)$item['qty'] ?></td>
            <td>$<?= number_format($item['subtotal'],2) ?></td>
            <td>
                <a href="cart.php?remove=<?= (int)$item['id'] ?>" class="btn btn-sm btn-danger">Remove</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<h4>Total: $<?= number_format($total,2) ?></h4>
<a href="checkout.php" class="btn btn-primary">Checkout</a>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
