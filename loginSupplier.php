<?php
session_start();

if (isset($_SESSION['supplier_id'])) {
    header('Location: supplierDashboard.php');
    exit;
}

$pageTitle = 'Supplier Login | Artisan Alley';
include __DIR__ . '/includes/header.php';
?>

<div class="row justify-content-center">
  <div class="col-md-8 col-lg-5">

    <?php if (isset($_GET['registered'])): ?>
      <div class="alert alert-success">Registration complete. You can log in now.</div>
    <?php endif; ?>

    <?php if (isset($_GET['error'])): ?>
      <div class="alert alert-danger">Incorrect username or password.</div>
    <?php endif; ?>

    <div class="card shadow-sm">
      <div class="card-body p-4">

        <h1 class="h3 mb-4">Supplier Login</h1>

        <form method="post" action="supplierLoginProcess.php">

          <div class="mb-3">
            <label class="form-label" for="username">Username</label>
            <input type="text" id="username" name="username" class="form-control" required>
          </div>

          <div class="mb-3">
            <label class="form-label" for="password">Password</label>
            <input type="password" id="password" name="password" class="form-control" required>
          </div>

          <button type="submit" class="btn btn-success">Login</button>
          <a href="registerSupplier.php" class="btn btn-link">Need an account? Register</a>

        </form>

      </div>
    </div>
  </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
