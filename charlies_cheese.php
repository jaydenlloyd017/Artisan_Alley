
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Charlies Cheese | Artisan Alley</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .navbar { background-color: #ddca7d; }
    .navbar-brand { font-weight: bold; }
    .stall-hero { background-color: #ffffff; border-bottom: 6px solid #f5c542; }
    .stall-logo { max-width: 280px; width: 100%; }
    .stall-heading { color: #d93a1f; font-weight: bold; }
    .btn-stall { background-color: #f5c542; color: #2b2b2b; border: 0; }
    .btn-stall:hover { background-color: #d93a1f; color: #fff; }
    .product-card { border-top: 5px solid #f5c542; }
  </style>
</head>
<body>
  <?php include 'includes/header.php'; ?>



<!-- Stall hero -->
<header class="stall-hero py-5">
  <div class="container">
    <div class="row align-items-center g-4">
      <div class="col-md-4 text-center">
        <img src="images/charlies_cheese_logo.png" class="stall-logo" alt="Charlies Cheese logo">
      </div>
      <div class="col-md-8">
        <h1 class="stall-heading">Charlies Cheese</h1>
        <p class="lead">Handmade cheeses, made to be tasted.</p>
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
      <p>Charlies Cheese makes cheese by hand and sells it straight from the stall. Try a sample before you buy and ask us which cheese goes best with your favourite bread or chutney.</p>
    </div>
    <div class="col-lg-4">
      <div class="card shadow-sm">
        <div class="card-body">
          <h3 class="stall-heading h5">Next market</h3>
          <p class="mb-1"><strong>Sunday 19th September</strong></p>
          <p class="text-muted mb-0">Autumn Charlies Cheeses</p>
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
          <h3 class="h5">Mature Cheddar</h3>
          <p class="card-text">A firm, sharp cheddar. Add your own description here.</p>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card product-card shadow-sm h-100">
        <div class="card-body">
          <h3 class="h5">Soft Cheese</h3>
          <p class="card-text">A creamy spreadable cheese. Add your own description here.</p>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card product-card shadow-sm h-100">
        <div class="card-body">
          <h3 class="h5">Cheese Gift Box</h3>
          <p class="card-text">A selection to share. Add what is inside and the price here.</p>
        </div>
      </div>
    </div>
  </div>
  <a href="index.html" class="btn btn-outline-secondary mt-4">Back to Artisan Alley</a>
</section>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>