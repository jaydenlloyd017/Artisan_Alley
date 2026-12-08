<?php
session_start();
require __DIR__ . '/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: loginSupplier.php');
    exit;
}

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

$stmt = $pdo->prepare("SELECT * FROM suppliers WHERE username = ?");
$stmt->execute([$username]);
$supplier = $stmt->fetch();

if ($supplier && password_verify($password, $supplier['password_hash'])) {
    session_regenerate_id(true);
    $_SESSION['supplier_id']   = $supplier['supplier_id'];
    $_SESSION['business_name'] = $supplier['business_name'];

    header('Location: supplierDashboard.php');
    exit;
}

header('Location: loginSupplier.php?error=1');
exit;
