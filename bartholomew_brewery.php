<?php include 'includes/header.php'; ?>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Bartholomew Brewery | Artisan Alley</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .navbar { background-color: #ddca7d; }
    .navbar-brand { font-weight: bold; }
    .stall-hero { background-color: #ffffff; border-bottom: 6px solid #c9a227; }
    .stall-logo { max-width: 280px; width: 100%; }
    .stall-heading { color: #3a3a3a; font-weight: bold; }
    .btn-stall { background-color: #c9a227; color: #2b2b2b; border: 0; }
    .btn-stall:hover { background-color: #3a3a3a; color: #fff; }
    .product-card { border-top: 5px solid #c9a227; }
  </style>
</head>
<body>

<!-- Stall hero -->
<header class="stall-hero py-5">
  <div class="container">
    <div class="row align-items-center g-4">
      <div class="col-md-4 text-center">
        <img src="images/bartholomew_brew_logo.png" class="stall-logo" alt="Bartholomew Brewery logo">
      </div>
      <div class="col-md-8">
        <h1 class="stall-heading">Bartholomew Brewery</h1>
        <p class="lead">Small-batch beer, brewed locally since 2024.</p>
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
      <p>Bartholomew Brewery makes small-batch beers from our own recipes. Come to our stall to taste what is on tap, ask the brewer how it is made, and take a bottle home.</p>
    </div>
    <div class="col-lg-4">
      <div class="card shadow-sm">
        <div class="card-body">
          <h3 class="stall-heading h5">Next market</h3>
          <p class="mb-1"><strong>Saturday 6th March</strong></p>
          <p class="text-muted mb-0">Brewery Market</p>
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
          <h3 class="h5">Golden Ale</h3>
          <p class="card-text">A light, easy-drinking ale. Add your own tasting notes here.</p>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card product-card shadow-sm h-100">
        <div class="card-body">
          <h3 class="h5">Dark Stout</h3>
          <p class="card-text">A rich, roasted stout. Add your own tasting notes here.</p>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card product-card shadow-sm h-100">
        <div class="card-body">
          <h3 class="h5">Seasonal Special</h3>
          <p class="card-text">Our rotating brew. Add the current beer and ABV here.</p>
        </div>
      </div>
    </div>
  </div>
  <a href="index.html" class="btn btn-outline-secondary mt-4">Back to Artisan Alley</a>
</section>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>