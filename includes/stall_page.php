<?php
/*
 * Shared layout for every artisan page.
 * Each stall page sets a $stall array, then includes this file.
 */
require_once __DIR__ . '/../db.php';

$stmt = $pdo->prepare("SELECT * FROM products WHERE supplier_id = ? ORDER BY product_name");
$stmt->execute([$stall['supplier_id']]);
$products = $stmt->fetchAll();

$pageTitle = $stall['name'] . ' | Artisan Alley';
include __DIR__ . '/header.php';
?>

<div style="--accent: <?php echo e($stall['accent']); ?>;
            --heading: <?php echo e($stall['heading']); ?>;
            --hero-bg: <?php echo e($stall['hero_bg']); ?>;
            --btn-text: <?php echo e($stall['btn_text']); ?>;">

  <!-- Stall hero -->
  <div class="stall-hero rounded shadow-sm p-4 mb-5">
    <div class="row align-items-center g-4">
      <div class="col-md-4 text-center">
        <img src="<?php echo e($stall['logo']); ?>" class="stall-logo"
             alt="<?php echo e($stall['name']); ?> logo">
      </div>
      <div class="col-md-8">
        <h1 class="stall-heading"><?php echo e($stall['name']); ?></h1>
        <p class="lead"><?php echo e($stall['tagline']); ?></p>
        <a href="#products" class="btn btn-stall">See what we make</a>
      </div>
    </div>
  </div>

  <!-- About -->
  <div class="row mb-5">
    <div class="col-lg-8">
      <h2 class="stall-heading h3">About us</h2>
      <p><?php echo e($stall['about']); ?></p>
    </div>
    <div class="col-lg-4">
      <div class="card shadow-sm">
        <div class="card-body">
          <h3 class="stall-heading h5">Next market</h3>
          <p class="mb-1"><strong><?php echo e($stall['market_date']); ?></strong></p>
          <p class="text-muted mb-0"><?php echo e($stall['market_name']); ?></p>
        </div>
      </div>
    </div>
  </div>

  <!-- Products -->
  <h2 class="stall-heading h3" id="products">What we make</h2>

  <div class="row g-4 mt-1">
    <?php if (empty($products)): ?>
      <p class="text-muted">No products have been added yet. Check back soon.</p>
    <?php endif; ?>

    <?php foreach ($products as $product): ?>
      <div class="col-md-4">
        <div class="card shadow-sm product-card h-100">

          <?php if (!empty($product['image'])): ?>
            <img src="uploads/<?php echo e($product['image']); ?>"
                 class="card-img-top product-image"
                 alt="<?php echo e($product['product_name']); ?>">
          <?php else: ?>
            <div class="product-image-empty">No image</div>
          <?php endif; ?>

          <div class="card-body">
            <h3 class="h5 card-title"><?php echo e($product['product_name']); ?></h3>
            <p class="card-text"><?php echo e($product['description']); ?></p>
            <p class="text-muted small mb-2">
              Product Code: <?php echo e($product['product_code']); ?>
            </p>
            <p class="h5 stall-heading mb-2">
              &pound;<?php echo number_format((float) $product['price'], 2); ?>
            </p>
            <?php if ((int) $product['stock'] > 0): ?>
              <span class="badge bg-secondary">Stock: <?php echo (int) $product['stock']; ?></span>
            <?php else: ?>
              <span class="badge bg-danger">Out of stock</span>
            <?php endif; ?>
          </div>

        </div>
      </div>
    <?php endforeach; ?>
  </div>

  <a href="index.php" class="btn btn-outline-secondary mt-4">Back to Artisan Alley</a>
</div>

<?php include __DIR__ . '/footer.php'; ?>
