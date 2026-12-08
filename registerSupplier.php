<?php
$pageTitle = 'Register Your Business | Artisan Alley';
include __DIR__ . '/includes/header.php';
?>

<div class="row justify-content-center">
  <div class="col-md-8 col-lg-6">
    <div class="card shadow-sm">
      <div class="card-body p-4">

        <h1 class="h3 mb-4">Register Your Business</h1>

        <form method="post" action="registerSupplierProcess.php" enctype="multipart/form-data">

          <div class="mb-3">
            <label class="form-label" for="business_name">Business Name</label>
            <input type="text" id="business_name" name="business_name" class="form-control" required>
          </div>

          <div class="mb-3">
            <label class="form-label" for="description">Description</label>
            <input type="text" id="description" name="description" class="form-control">
          </div>

          <div class="mb-3">
            <label class="form-label" for="username">Username</label>
            <input type="text" id="username" name="username" class="form-control" required>
          </div>

          <div class="mb-3">
            <label class="form-label" for="password">Password</label>
            <input type="password" id="password" name="password" class="form-control"
                   minlength="8" required>
            <div class="form-text">At least 8 characters.</div>
          </div>

          <div class="mb-3">
            <label class="form-label" for="logo">Logo</label>
            <input type="file" id="logo" name="logo" class="form-control" accept="image/*">
          </div>

          <button type="submit" class="btn btn-success">Register</button>
          <a href="loginSupplier.php" class="btn btn-link">Already registered? Log in</a>

        </form>

      </div>
    </div>
  </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
