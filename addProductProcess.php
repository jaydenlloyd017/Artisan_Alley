<?php
session_start();
require __DIR__ . '/db.php';
require __DIR__ . '/includes/helpers.php';

if (!isset($_SESSION['supplier_id'])) {
    header('Location: loginSupplier.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: addProduct.php');
    exit;
}

$product_code = trim($_POST['product_code'] ?? '');
$product_name = trim($_POST['product_name'] ?? '');
$description  = trim($_POST['description'] ?? '');
$price        = $_POST['price'] ?? '';
$stock        = $_POST['stock'] ?? '0';

if ($product_code === '' || $product_name === '' || $description === '') {
    fail_page('Please fill in the product code, name and description.', 'addProduct.php');
}

if (!is_numeric($price) || (float) $price < 0) {
    fail_page('Please enter a valid price.', 'addProduct.php');
}

if ($stock === '') {
    $stock = '0';
}
if (filter_var($stock, FILTER_VALIDATE_INT) === false || (int) $stock < 0) {
    fail_page('Stock must be a whole number, 0 or more.', 'addProduct.php');
}

[$image, $uploadError] = save_image($_FILES['image'] ?? []);
if ($uploadError !== null) {
    fail_page($uploadError, 'addProduct.php');
}

$stmt = $pdo->prepare(
    "INSERT INTO products (supplier_id, product_code, product_name, description, price, stock, image)
     VALUES (?, ?, ?, ?, ?, ?, ?)"
);
$stmt->execute([
    $_SESSION['supplier_id'],
    $product_code,
    $product_name,
    $description,
    $price,
    (int) $stock,
    $image,
]);

header('Location: supplierDashboard.php?added=1');
exit;
