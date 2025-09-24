<?php   
$base_path = '../';
include '../config/db.php';
include '../includes/header.php';

if (empty($_SESSION['user_id']) || ($_SESSION['role'] ?? null) !== 'admin') {
    header("Location: ../login.php"); 
    exit;
}

// Initialize variables
$error = '';
$successMsg = '';

// Handle Add / Update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = (float)($_POST['price'] ?? 0);
    $stock = (int)($_POST['stock'] ?? 0);
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

    $imgName = null;
    if (!empty($_FILES['image']['name'])) {
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, ['jpg','jpeg','png','webp'])) {
            $error = "Invalid image type.";
        } else {
            $imgName = time()."_".bin2hex(random_bytes(3)).".$ext";
            $uploadDir = __DIR__ . "/../uploads/products/";
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
            if (!move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $imgName)) {
                $error = "Image upload failed.";
            }
        }
    }

    if (!$error) {
        if ($id > 0) {
            // UPDATE product
            if ($imgName) {
                $stmt = $conn->prepare("UPDATE products SET name=?, category=?, description=?, price=?, stock=?, image=? WHERE id=?");
                $stmt->bind_param("sssdisi", $name, $category, $description, $price, $stock, $imgName, $id);
            } else {
                $stmt = $conn->prepare("UPDATE products SET name=?, category=?, description=?, price=?, stock=? WHERE id=?");
                $stmt->bind_param("sssdii", $name, $category, $description, $price, $stock, $id);
            }
            $successMsg = $stmt->execute() ? "Product updated successfully." : "Update failed.";
            
        } else {
            // INSERT new product
            $stmt = $conn->prepare("INSERT INTO products (name, category, description, price, stock, image, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW())");
            $img = $imgName ?? 'placeholder.png';
            $stmt->bind_param("sssdis", $name, $category, $description, $price, $stock, $img);
            $successMsg = $stmt->execute() ? "Product added successfully." : "Insert failed.";
            
        }

        // Reset form fields after successful operation
        if ($successMsg && strpos($successMsg, 'successfully') !== false) {
            $name = $category = $description = '';
            $price = $stock = 0;
            $id = 0;
        }
    }
     
}

// Handle Delete
if (isset($_GET['delete'])) {
    $did = (int)$_GET['delete'];
    $res = $conn->query("SELECT image FROM products WHERE id=$did");
    if ($res && $row = $res->fetch_assoc()) {
        $imgPath = __DIR__ . "/../uploads/products/" . $row['image'];
        if (file_exists($imgPath) && $row['image'] !== 'placeholder.png') unlink($imgPath);
    }
    $conn->query("DELETE FROM products WHERE id=$did");
    $successMsg = "Product deleted successfully.";
}

// Load edit
$edit = null;
if (isset($_GET['edit'])) {
    $eid = (int)$_GET['edit'];
    $res = $conn->query("SELECT * FROM products WHERE id=$eid");
    $edit = $res->fetch_assoc();

    // Pre-fill form values for edit
    if ($edit) {
        $name = $edit['name'];
        $category = $edit['category'];
        $description = $edit['description'];
        $price = $edit['price'];
        $stock = $edit['stock'];
        $id = $edit['id'];
    }
}

// List all products
$list = $conn->query("SELECT * FROM products ORDER BY created_at DESC");
?>

<h3>Manage Products</h3>

<!-- Success / Error Messages -->
<?php if($successMsg): ?>
    <div class="alert alert-success"><?= htmlspecialchars($successMsg) ?></div>
<?php endif; ?>

<?php if($error): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div class="row g-4">
  <div class="col-lg-5">
    <div class="card shadow-sm">
      <div class="card-body">
        <h5 class="card-title"><?= $edit ? 'Edit Product' : 'Add Product' ?></h5>
        <form method="post" enctype="multipart/form-data">
          <?php if ($edit): ?><input type="hidden" name="id" value="<?= (int)$id ?>"><?php endif; ?>
          <div class="mb-3">
            <label class="form-label">Name</label>
            <input class="form-control" name="name" required value="<?= htmlspecialchars($name ?? '') ?>">
          </div>
          <div class="mb-3">
            <label class="form-label">Category</label>
            <input class="form-control" name="category" required value="<?= htmlspecialchars($category ?? '') ?>">
          </div>
          <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea class="form-control" name="description" rows="3"><?= htmlspecialchars($description ?? '') ?></textarea>
          </div>
          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">Price</label>
              <input class="form-control" type="number" step="0.01" name="price" required value="<?= htmlspecialchars($price ?? '') ?>">
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Stock</label>
              <input class="form-control" type="number" name="stock" required value="<?= htmlspecialchars($stock ?? '') ?>">
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label">Image <?= $edit ? '(leave empty to keep current)' : '' ?></label>
            <input class="form-control" type="file" name="image" accept=".jpg,.jpeg,.png,.webp">
          </div>
          <button class="btn btn-primary"><?= $edit ? 'Update' : 'Add' ?></button>
          <?php if ($edit): ?>
            <a class="btn btn-outline-secondary" href="manage-products.php">Cancel</a>
          <?php endif; ?>
        </form>
      </div>
    </div>
  </div>

  <div class="col-lg-7">
    <div class="table-responsive card shadow-sm">
      <table class="table table-hover mb-0">
        <thead class="table-light">
          <tr><th>Image</th><th>Name</th><th>Category</th><th>Price</th><th>Stock</th><th></th></tr>
        </thead>
        <tbody>
          <?php while($p = $list->fetch_assoc()): ?>
          <tr>
            <td><img src="../uploads/products/<?= htmlspecialchars($p['image']) ?>" style="width:48px;height:48px;object-fit:cover" class="rounded border"></td>
            <td><?= htmlspecialchars($p['name']) ?></td>
            <td><?= htmlspecialchars($p['category']) ?></td>
            <td>$<?= number_format($p['price'],2) ?></td>
            <td><?= (int)$p['stock'] ?></td>
            <td class="text-end">
              <a class="btn btn-sm btn-outline-primary" href="?edit=<?= (int)$p['id'] ?>">Edit</a>
              <a class="btn btn-sm btn-outline-danger" href="?delete=<?= (int)$p['id'] ?>" onclick="return confirm('Delete this product?')">Delete</a>
            </td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<div class="mt-4 d-flex gap-2">
<a class="btn btn-primary" href="dashboard.php">Dashboard</a>
  <a class="btn btn-outline-primary" href="manage-products.php">Manage Products</a>
  <a class="btn btn-outline-primary" href="manage-orders.php">Manage Orders</a>
  <a class="btn btn-outline-primary" href="manage-customers.php">Manage Customers</a>
</div>

<?php include '../includes/footer.php'; ?>
