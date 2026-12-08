<?php
$pageTitle = 'Artisan Alley';
include __DIR__ . '/includes/header.php';
?>

<!-- Three images at the top -->
<div class="row g-3">
  <div class="col-md-4">
    <img src="images/market.png" class="img-fluid shadow market-image"
         alt="Stalls at Artisan Alley displaying handmade goods">
  </div>
  <div class="col-md-4">
    <img src="images/market_closeup.jpg" class="img-fluid shadow market-image"
         alt="A local craftsperson showing handmade goods to a customer">
  </div>
  <div class="col-md-4">
    <img src="images/cheese_stall.jpg" class="img-fluid shadow market-image"
         alt="Fresh produce on a market stall">
  </div>
</div>

<!-- Intro Section -->
<div class="row mt-4">
  <div class="col-md-8">
    <h1 class="fw-bold gold-heading">Welcome to Artisan Alley</h1>
    <p class="lead">Browse products from our local crafts people that make handmade produce, from pottery and jewellery to baked goods and woodwork. Every stall is run by the person who made what's on it.</p>

    <h4 class="mt-4 gold-heading">Important Dates</h4>
    <ul class="list-group">
      <li class="list-group-item">Saturday 6th March: Brewery Market</li>
      <li class="list-group-item">Sunday 19th September: Autumn Charlies Cheeses</li>
      <li class="list-group-item">Sunday 12th December: Christmas Walter Wood Crafts</li>
    </ul>
  </div>

  <div class="col-md-4">
    <h4 class="mt-3 mt-md-0 gold-heading">Location</h4>
    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2371.1213577798558!2d-2.1629186438882924!3d53.53774731166438!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x487bb753a1d64b45%3A0xd1dde9da6203c3ef!2sFoxdenton%20Ln!5e0!3m2!1sen!2suk!4v1794308356910!5m2!1sen!2suk"
            title="Map showing Foxdenton Lane"
            width="100%" height="450" style="border:0;"
            allowfullscreen loading="lazy"
            referrerpolicy="no-referrer-when-downgrade"></iframe>
  </div>
</div>

<!-- Meet the artisans -->
<h2 class="mt-5 gold-heading">Meet our artisans</h2>
<div class="row g-4 mt-1">
  <div class="col-md-4">
    <a href="charlies_cheese2.php" class="text-decoration-none text-dark">
      <div class="card shadow-sm h-100 text-center p-3">
        <img src="images/charlies_cheese_logo.png" class="img-fluid mx-auto"
             style="max-height:140px;" alt="Charlies Cheese logo">
        <h3 class="h5 mt-3 mb-0">Charlies Cheese</h3>
      </div>
    </a>
  </div>
  <div class="col-md-4">
    <a href="bartholomew_brewery.php" class="text-decoration-none text-dark">
      <div class="card shadow-sm h-100 text-center p-3">
        <img src="images/bartholomew_brew_logo.png" class="img-fluid mx-auto"
             style="max-height:140px;" alt="Bartholomew Brewery logo">
        <h3 class="h5 mt-3 mb-0">Bartholomew Brewery</h3>
      </div>
    </a>
  </div>
  <div class="col-md-4">
    <a href="walter_wood.php" class="text-decoration-none text-dark">
      <div class="card shadow-sm h-100 text-center p-3">
        <img src="images/walter_wood_logo.png" class="img-fluid mx-auto"
             style="max-height:140px;" alt="Walter Wood logo">
        <h3 class="h5 mt-3 mb-0">Walter Wood</h3>
      </div>
    </a>
  </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
