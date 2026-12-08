<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
<?php
include 'includes/header.php';
require 'db.php';
$stmt = $pdo->prepare(
"
SELECT *
FROM products
WHERE supplier_id = ?
"
);
$stmt->execute([1]);
$products = $stmt->fetchAll();
?>
<div class="text-center">
    <img src="images/charlies_cheese.png"
         alt="Charlies Cheese Logo"
         class="img-fluid"
         style="max-height:200px;">
    <h1 class="display-4 fw-bold text-success mt-3">
        Charlies Cheese
    </h1>
    <p class="lead">
        Homemade bakes, sweet treats and delicious desserts.
    </p>
</div>
<div class="row mt-5 g-4">
<?php foreach($products as $product): ?>
    <div class="col-md-4">
        <div class="card shadow product-card">
            <img src="uploads/<?php echo $product['image']; ?>"
                 class="card-img-top product-image"
                 alt="<?php echo $product['product_name']; ?>">
            <div class="card-body">
                <h4 class="card-title">
                    <?php
                    echo htmlspecialchars(
                        $product['product_name']
                    );
                    ?>
                </h4>
                <p class="card-text">
                    <?php
                    echo htmlspecialchars(
                        $product['description']
                    );
                    ?>
                </p>
                <p class="text-muted">
                    Product Code:
                    <?php
                    echo htmlspecialchars(
                        $product['product_code']
                    );
                    ?>
                </p>
                <h5 class="text-success">
                    £<?php
                    echo number_format(
                        $product['price'],
                        2
                    );
                    ?>
                </h5>
                <span class="badge bg-success">
                    Stock:
                    <?php
                    echo $product['stock'];
                    ?>
                </span>
            </div>
        </div>
    </div>
<?php endforeach; ?>
</div>
<?php include 'includes/footer.php'; ?>

</body>
</html>