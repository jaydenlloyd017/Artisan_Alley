<?php
session_start();
require __DIR__ . '/db.php';

if (!isset($_SESSION['supplier_id'])) {
    header('Location: loginSupplier.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM products WHERE supplier_id = ? ORDER BY product_name");
$stmt->execute([$_SESSION['supplier_id']]);
$products = $stmt->fetchAll();

$pageTitle = 'Supplier Dashboard | Artisan Alley';
include __DIR__ . '/includes/header.php';
?>

<?php if (isset($_GET['added'])): ?>
  <div class="alert alert-success">Product added successfully.</div>
<?php endif; ?>

<div class="card shadow-sm mb-4">
  <div class="card-body">
    <h1 class="h3">Welcome, <?php echo e($_SESSION['business_name']); ?></h1>
    <p class="lead">Manage your products below.</p>
    <a href="addProduct.php" class="btn btn-success">Add product</a>
    <a href="logout.php" class="btn btn-outline-secondary">Log out</a>
  </div>
</div>

<h2 class="h4">Your products</h2>

<?php if (empty($products)): ?>
  <p class="text-muted">You haven't added any products yet.</p>
<?php else: ?>
  <div class="table-responsive">
    <table class="table table-striped align-middle bg-white shadow-sm">
      <thead>
        <tr>
          <th>Image</th>
          <th>Name</th>
          <th>Code</th>
          <th>Price</th>
          <th>Stock</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($products as $product): ?>
          <tr>
            <td>
              <?php if (!empty($product['image'])): ?>
                <img src="uploads/<?php echo e($product['image']); ?>"
                     alt="<?php echo e($product['product_name']); ?>"
                     style="height:48px;width:48px;object-fit:cover;border-radius:6px;">
              <?php endif; ?>
            </td>
            <td><?php echo e($product['product_name']); ?></td>
            <td><?php echo e($product['product_code']); ?></td>
            <td>&pound;<?php echo number_format((float) $product['price'], 2); ?></td>
            <td><?php echo (int) $product['stock']; ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
<?php endif; ?>

<?php include __DIR__ . '/includes/footer.php'; ?>
