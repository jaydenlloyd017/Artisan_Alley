<?php
require __DIR__ . '/db.php';
require __DIR__ . '/includes/helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: registerSupplier.php');
    exit;
}

$business_name = trim($_POST['business_name'] ?? '');
$description   = trim($_POST['description'] ?? '');
$username      = trim($_POST['username'] ?? '');
$password      = $_POST['password'] ?? '';

if ($business_name === '' || $username === '' || $password === '') {
    fail_page('Please fill in your business name, username and password.', 'registerSupplier.php');
}

if (strlen($password) < 8) {
    fail_page('Your password must be at least 8 characters.', 'registerSupplier.php');
}

$check = $pdo->prepare("SELECT 1 FROM suppliers WHERE username = ?");
$check->execute([$username]);
if ($check->fetch()) {
    fail_page('That username is already taken. Please choose another.', 'registerSupplier.php');
}

[$logo, $uploadError] = save_image($_FILES['logo'] ?? []);
if ($uploadError !== null) {
    fail_page($uploadError, 'registerSupplier.php');
}

$stmt = $pdo->prepare(
    "INSERT INTO suppliers (business_name, description, logo, username, password_hash)
     VALUES (?, ?, ?, ?, ?)"
);
$stmt->execute([
    $business_name,
    $description,
    $logo,
    $username,
    password_hash($password, PASSWORD_DEFAULT),
]);

header('Location: loginSupplier.php?registered=1');
exit;
