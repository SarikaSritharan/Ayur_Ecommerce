<link rel="stylesheet" href="assets/css/style.css">

<?php
include 'config/db.php';
$base_path = '';
include 'includes/header.php';

// Start session if not started
if (session_status() === PHP_SESSION_NONE) session_start();

// Handle Add to Cart
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    $id = (int)$_POST['id'];
    $qty = (int)($_POST['qty'] ?? 1);

    if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

    // Add or update quantity
    if (isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id] += $qty;
    } else {
        $_SESSION['cart'][$id] = $qty;
    }
    $_SESSION['success'] = "Product added to cart.";
    header("Location: product.php");
    exit;
}

// Filters
$search = $_GET['q'] ?? '';
$category = $_GET['category'] ?? '';

$sql = "SELECT * FROM products WHERE 1";
$params = [];
$types = '';

if ($search !== '') {
  $sql .= " AND (name LIKE CONCAT('%', ?, '%') OR description LIKE CONCAT('%', ?, '%'))";
  $params[] = $search; 
  $params[] = $search; 
  $types .= 'ss';
}
if ($category !== '') {
  $sql .= " AND category = ?";
  $params[] = $category; 
  $types .= 's';
}
$sql .= " ORDER BY created_at DESC";

$stmt = $conn->prepare($sql);
if (!empty($params)) $stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();

// fetch categories
$catRes = $conn->query("SELECT DISTINCT category FROM products ORDER BY category ASC");
?>

<h2 class="mb-3">Our Products</h2>

<?php if(isset($_SESSION['success'])): ?>
    <div class="alert alert-success"><?= htmlspecialchars($_SESSION['success']) ?></div>
    <?php unset($_SESSION['success']); ?>
<?php endif; ?>

<form class="row g-2 mb-4" method="get">
  <div class="col-md-4">
  <input type="text" id="search" class="form-control" placeholder="Search products...">
<div id="search-results" class="list-group" style="position:absolute; z-index:1000;"></div>

  </div>
  <div class="col-md-3">
    <select class="form-select" name="category">
      <option value="">All Categories</option>
      <?php while($c = $catRes->fetch_assoc()): ?>
        <option value="<?= htmlspecialchars($c['category']) ?>" <?= $category===$c['category']?'selected':'' ?>>
          <?= htmlspecialchars($c['category']) ?>
        </option>
      <?php endwhile; ?>
    </select>
  </div>
  <div class="col-md-2">
    <button class="btn btn-primary w-100">Filter</button>
  </div>
</form>

<div class="row">
<?php if($result->num_rows > 0): ?>
  <?php while($row = $result->fetch_assoc()): ?>
    <div class="col-sm-6 col-md-4 col-lg-3">
      <div class="card mb-4 shadow-sm">
        <img src="uploads/products/<?= htmlspecialchars($row['image']) ?>" class="card-img-top" alt="">
        <div class="card-body">
          <h6 class="card-title mb-1"><?= htmlspecialchars($row['name']) ?></h6>
          <div class="text-muted small mb-2"><?= htmlspecialchars($row['category']) ?></div>
          <div class="fw-bold mb-2">$<?= number_format($row['price'], 2) ?></div>

          <form method="post">
              <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
              <input type="hidden" name="qty" value="1">
              <button type="submit" name="add_to_cart" class="btn btn-sm btn-success w-100">Add to Cart</button>
          </form>

          <a href="product.php?id=<?= (int)$row['id'] ?>" class="btn btn-sm btn-outline-secondary mt-1 w-100">View</a>
        </div>
      </div>
    </div>
  <?php endwhile; ?>
<?php else: ?>
  <div class="col-12">
    <div class="alert alert-info">No products found.</div>
  </div>
<?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function(){
    $("#search").keyup(function(){
        var query = $(this).val();
        if(query.length > 0){
            $.ajax({
                url: "search.php",
                method: "POST",
                data: {query: query},
                success: function(data){
                    $("#search-results").html(data).show();
                }
            });
        } else {
            $("#search-results").hide();
        }
    });

    // When user clicks on suggestion
    $(document).on("click", ".search-item", function(){
        $("#search").val($(this).text());
        $("#search-results").hide();
    });
});
</script>
