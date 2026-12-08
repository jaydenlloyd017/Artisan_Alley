<?php include 'includes/header.php'; ?>

<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Artisan Alley</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    .navbar {
      background-color: #ddca7d;
    }

    .navbar-brand {
      font-weight: bold;
    }

    .market-image {
      width: 100%;
      height: 250px;
      object-fit: cover;
    }

    .gold-heading {
      color: #8a6d00;
    }

    body {
      background-color:#f5ecd3; 
}

@import url('https://fonts.googleapis.com/css2?family=Fraunces:wght@600;700&family=Inter:wght@400;500&display=swap');



body {

  font-family: 'Inter', sans-serif;
  font-size: 1.05rem;
  line-height: 1.7;
}

h1, h2, h3 {
  font-family: 'Fraunces', serif;

}

.navbar-brand { font-family: 'Fraunces', serif; font-size: 1.4rem; }

.list-group-item {
  border: none;
  border-radius: 12px !important;
  margin-bottom: .75rem;
  padding: 1rem 1.25rem;
  box-shadow: 0 2px 10px rgba(43,33,24,.06);
}

img { 
  border-radius: 14px; object-fit: cover; 
}
  </style>
</head>
<body>



<!-- Three images at the top -->
<div class="container mt-4">
  <div class="row g-3">
    <div class="col-md-4">
      <img src="images/market.png"
           class="img-fluid rounded shadow market-image"
           alt="Stalls at Artisan Alley displaying handmade pottery and ceramics">
    </div>

    <div class="col-md-4">
      <img src="images/market_closeup.jpg"
           class="img-fluid rounded shadow market-image"
           alt="A local craftsperson showing handmade jewellery to a customer">
    </div>

    <div class="col-md-4">
      <img src="images/cheese_stall.jpg"
           class="img-fluid rounded shadow market-image"
           alt="Fresh produce and baked goods on a market stall">
    </div>
  </div>
</div>

<!-- Intro Section -->
<div class="container mt-4">
  <div class="row">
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
              width="100%"
              height="450"
              style="border:0;"
              allowfullscreen
              loading="lazy"
              referrerpolicy="no-referrer-when-downgrade"></iframe>
    </div>
  </div>
</div>

<!-- Bootstrap JS (needed for the dropdown and mobile menu) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<?php include 'includes/footer.php'; ?>