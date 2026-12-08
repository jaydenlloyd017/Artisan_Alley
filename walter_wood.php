<?php include 'includes/header.php'; ?>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Walter Wood | Artisan Alley</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .navbar { background-color: #ddca7d; }
    .navbar-brand { font-weight: bold; }
    .stall-hero { background-color: #ebe6df; border-bottom: 6px solid #8a6a45; }
    .stall-logo { max-width: 280px; width: 100%; }
    .stall-heading { color: #3b2f25; font-weight: bold; }
    .btn-stall { background-color: #8a6a45; color: #ffffff; border: 0; }
    .btn-stall:hover { background-color: #3b2f25; color: #fff; }
    .product-card { border-top: 5px solid #8a6a45; }
    
  </style>
</head>
<body>

<!-- Stall hero -->
<header class="stall-hero py-5">
  <div class="container">
    <div class="row align-items-center g-4">
      <div class="col-md-4 text-center">
        <img src="images/walter_wood_logo.png" class="stall-logo" alt="Walter Wood logo">
      </div>
      <div class="col-md-8">
        <h1 class="stall-heading">Walter Wood</h1>
        <p class="lead">Handmade woodwork, established 1991.</p>
        <a href="#products" class="btn btn-stall">See what we make</a>
      </div>
    </div>
  </div>
</header>

<!-- About -->
<section class="container mt-5">
  <div class="row">
    <div class="col-lg-8">
      <h2 class="stall-heading h3">About us</h2>
      <p>Walter Wood makes furniture, kitchenware and gifts from solid timber. Every piece is made by hand, so come and talk to us about commissions and custom orders.</p>
    </div>
    <div class="col-lg-4">
      <div class="card shadow-sm">
        <div class="card-body">
          <h3 class="stall-heading h5">Next market</h3>
          <p class="mb-1"><strong>Sunday 12th December</strong></p>
          <p class="text-muted mb-0">Christmas Walter Wood Crafts</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Products -->
<section class="container mt-5 mb-5" id="products">
  <h2 class="stall-heading h3">What we make</h2>
  <div class="row g-3 mt-1">
    <div class="col-md-4">
      <div class="card product-card shadow-sm h-100">
        <div class="card-body">
          <h3 class="h5">Chopping Boards</h3>
          <p class="card-text">Solid wood boards. Add the wood types and sizes here.</p>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card product-card shadow-sm h-100">
        <div class="card-body">
          <h3 class="h5">Wooden Toys</h3>
          <p class="card-text">Hand-finished toys. Add the age range and finish here.</p>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card product-card shadow-sm h-100">
        <div class="card-body">
          <h3 class="h5">Custom Orders</h3>
          <p class="card-text">Made to your size. Add how to order and lead times here.</p>
        </div>
      </div>
    </div>
  </div>
  <a href="index.html" class="btn btn-outline-secondary mt-4">Back to Artisan Alley</a>
</section>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>