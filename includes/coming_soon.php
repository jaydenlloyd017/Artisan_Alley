<?php
/* Simple "coming soon" page. Set $pageTitle and $heading first. */
include __DIR__ . '/header.php';
?>
<div class="card shadow-sm">
  <div class="card-body p-4">
    <h1 class="h3"><?php echo e($heading); ?></h1>
    <p class="mb-3">This part of Artisan Alley is coming soon.</p>
    <a href="index.php" class="btn btn-outline-secondary">Back to Artisan Alley</a>
  </div>
</div>
<?php include __DIR__ . '/footer.php'; ?>
