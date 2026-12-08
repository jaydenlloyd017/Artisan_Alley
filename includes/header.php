<!doctype html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>Artisan Alley</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
   

    <style>

        body{
            background-color:#f8f9fa;
        }

        .navbar{
            background-color:#117a65;
        }

        .navbar-brand{
            font-weight:bold;
        }

    </style>

</head>

<body>

<!-- Navigation Bar -->
<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container">

    <a class="navbar-brand" href="index.php">Artisan Alley</a>

    <button class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarNav"
            aria-controls="navbarNav"
            aria-expanded="false"
            aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">

      <!-- Left Menu -->
      <ul class="navbar-nav me-auto">

        <li class="nav-item">
          <a class="nav-link" href="index.php">Home</a>
        </li>

        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle"
             href="#"
             role="button"
             data-bs-toggle="dropdown"
             aria-expanded="false">
            Artisans
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="charlies_cheese.php">Charlies Cheese</a></li>
            <li><a class="dropdown-item" href="bartholomew_brewery.php">Bartholomew Brewery</a></li>
            <li><a class="dropdown-item" href="walter_wood.php">Spin &amp; Walter Wood</a></li>
          </ul>
        </li>

      </ul>

      <!-- Right Menu -->
      <ul class="navbar-nav ms-auto">

        <!-- Supplier -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle"
             href="#"
             role="button"
             data-bs-toggle="dropdown"
             aria-expanded="false">
            Supplier
          </a>
          <ul class="dropdown-menu dropdown-menu-end">
            <li><a class="dropdown-item" href="registerSupplier.php">Register</a></li>
            <li><a class="dropdown-item" href="loginSupplier.php">Login</a></li>
          </ul>
        </li>

        <!-- Customer -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle"
             href="#"
             role="button"
             data-bs-toggle="dropdown"
             aria-expanded="false">
            Customer
          </a>
          <ul class="dropdown-menu dropdown-menu-end">
            <li><a class="dropdown-item" href="registerCustomer.php">Register</a></li>
            <li><a class="dropdown-item" href="loginCustomer.php">Login</a></li>
          </ul>
        </li>

        <!-- Organiser -->
        <li class="nav-item">
          <a class="nav-link" href="loginOrganiser.php">Organiser Login</a>
        </li>

      </ul>

    </div>
  </div>
</nav>

<div class="container mt-4">
    <h1>Welcome to Artisan Alley</h1>
    <p>Page content goes here.</p>
</div>
