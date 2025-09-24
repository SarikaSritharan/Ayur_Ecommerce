<?php
include 'config/db.php';
$base_path = '';
include 'includes/header.php';

$name = $email = '';
$msg = $err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim($_POST['name'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $pass = $_POST['password'] ?? '';
  $role = 'customer';

  if ($name === '' || $email === '' || $pass === '') {
    $err = "All fields are required.";
  } else {
    // unique email?
    $chk = $conn->prepare("SELECT id FROM users WHERE email=?");
    $chk->bind_param("s", $email);
    $chk->execute();
    $chk->store_result();
    if ($chk->num_rows > 0) {
      $err = "Email already registered.";
    } else {
      $hash = password_hash($pass, PASSWORD_DEFAULT);
      $ins = $conn->prepare("INSERT INTO users (name, email, password, role, created_at) VALUES (?, ?, ?, ?, NOW())");
      $ins->bind_param("ssss", $name, $email, $hash, $role);
      if ($ins->execute()) {
        $msg = "Registration successful. You can now login.";
      } else {
        $err = "Registration failed. Try again.";
      }
    }
  }
}
?>
<div class="row justify-content-center">
  <div class="col-md-6">
    <div class="card shadow-sm">
      <div class="card-body">
        <h3 class="mb-3">Create Account</h3>
        <?php if ($msg): ?><div class="alert alert-success"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
        <?php if ($err): ?><div class="alert alert-danger"><?= htmlspecialchars($err) ?></div><?php endif; ?>

        <form method="post">
          <div class="mb-3">
            <label class="form-label">Full Name</label>
            <input class="form-control" name="name" value="<?= htmlspecialchars($name) ?>" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Email</label>
            <input class="form-control" type="email" name="email" value="<?= htmlspecialchars($email) ?>" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Password</label>
            <input class="form-control" type="password" name="password" required>
          </div>
          <button class="btn btn-primary w-100">Register</button>
        </form>
        <div class="text-center mt-3">
          Already have an account? <a href="login.php">Login</a>
        </div>
      </div>
    </div>
  </div>
</div>
<?php include 'includes/footer.php'; ?>
