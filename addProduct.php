<?php
session_start();

if (!isset($_SESSION['supplier_id'])) {
    header('Location: loginSupplier.php');
    exit;
}

$pageTitle = 'Add Product | Artisan Alley';
include __DIR__ . '/includes/header.php';
?>

<div class="row justify-content-center">
  <div class="col-md-8 col-lg-6">
    <div class="card shadow-sm">
      <div class="card-body p-4">

        <h1 class="h3 mb-4">Add Product</h1>

        <form method="post" action="addProductProcess.php" enctype="multipart/form-data">

          <div class="mb-3">
            <label class="form-label" for="product_code">Product Code</label>
            <input type="text" id="product_code" name="product_code" class="form-control" required>
          </div>

          <div class="mb-3">
            <label class="form-label" for="product_name">Product Name</label>
            <input type="text" id="product_name" name="product_name" class="form-control" required>
          </div>

          <div class="mb-3">
            <label class="form-label" for="description">Description</label>
            <textarea id="description" name="description" class="form-control" rows="3" required></textarea>
          </div>

          <div class="mb-3">
            <label class="form-label" for="price">Price (&pound;)</label>
            <input type="number" id="price" name="price" step="0.01" min="0" class="form-control" required>
          </div>

          <div class="mb-3">
            <label class="form-label" for="stock">Stock</label>
            <input type="number" id="stock" name="stock" min="0" value="0" class="form-control">
          </div>

          <div class="mb-3">
            <label class="form-label" for="image">Product Image</label>
            <input type="file" id="image" name="image" class="form-control" accept="image/*">
          </div>

          <button type="submit" class="btn btn-success">Save Product</button>
          <a href="supplierDashboard.php" class="btn btn-link">Cancel</a>

        </form>

      </div>
    </div>
  </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
