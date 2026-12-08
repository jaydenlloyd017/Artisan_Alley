<?php
/*
 * Site header. Opens the page: doctype, <head>, navbar and <main>.
 * Set $pageTitle before including this file.
 * footer.php closes everything this file opens.
 */
require_once __DIR__ . '/helpers.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$pageTitle  = $pageTitle ?? 'Artisan Alley';
$isSupplier = isset($_SESSION['supplier_id']);
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo e($pageTitle); ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@600;700&family=Inter:wght@400;500&display=swap" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">

<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container">

    <a class="navbar-brand" href="index.php">Artisan Alley</a>

    <button class="navbar-toggler" type="button"
            data-bs-toggle="collapse" data-bs-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false"
            aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">

      <ul class="navbar-nav me-auto">
        <li class="nav-item">
          <a class="nav-link" href="index.php">Home</a>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button"
             data-bs-toggle="dropdown" aria-expanded="false">Artisans</a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="charlies_cheese2.php">Charlies Cheese</a></li>
            <li><a class="dropdown-item" href="bartholomew_brewery.php">Bartholomew Brewery</a></li>
            <li><a class="dropdown-item" href="walter_wood.php">Spin &amp; Walter Wood</a></li>
          </ul>
        </li>
      </ul>

      <ul class="navbar-nav ms-auto">

        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button"
             data-bs-toggle="dropdown" aria-expanded="false">Supplier</a>
          <ul class="dropdown-menu dropdown-menu-end">
            <?php if ($isSupplier): ?>
              <li><a class="dropdown-item" href="supplierDashboard.php">Dashboard</a></li>
              <li><a class="dropdown-item" href="addProduct.php">Add product</a></li>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item" href="logout.php">Log out</a></li>
            <?php else: ?>
              <li><a class="dropdown-item" href="registerSupplier.php">Register</a></li>
              <li><a class="dropdown-item" href="loginSupplier.php">Login</a></li>
            <?php endif; ?>
          </ul>
        </li>

        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button"
             data-bs-toggle="dropdown" aria-expanded="false">Customer</a>
          <ul class="dropdown-menu dropdown-menu-end">
            <li><a class="dropdown-item" href="registerCustomer.php">Register</a></li>
            <li><a class="dropdown-item" href="loginCustomer.php">Login</a></li>
          </ul>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="loginOrganiser.php">Organiser Login</a>
        </li>

      </ul>
    </div>
  </div>
</nav>

<main class="container mt-4 mb-5 flex-grow-1">
