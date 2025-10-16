<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Paris Hub</title>
  <!-- Bootstrap CSS -->

    <?php include 'topscript.php'; ?>

</head>
<body>

  <!-- Navbar -->
  <?php include 'nav.php'; ?>

  <!-- Hero Section -->
  <section class="hero">
    <h1>Welcome To Paris Hub</h1>
    <p>Your one-stop destination for the latest collections & services</p>
  </section>

  <!-- Trending Collection -->
  <div class="container my-5">
    <h2 class="text-center mb-4 text-theme">Trending Collection</h2>
    <div class="row g-4">
      <div class="col-md-4">
        <div class="card shadow-sm">
          <img src="https://picsum.photos/400/300?random=1" class="card-img-top" alt="">
          <div class="card-body">
            <h5 class="card-title">Product One</h5>
            <p class="card-text">A short description of the item goes here.</p>
            <a href="cviewproduct.php" class="btn btn-outline-dark btn-sm">View More</a>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card shadow-sm">
          <img src="https://picsum.photos/400/300?random=2" class="card-img-top" alt="">
          <div class="card-body">
            <h5 class="card-title">Product Two</h5>
            <p class="card-text">Perfect choice for your daily needs.</p>
            <a href="cviewproduct.php" class="btn btn-outline-dark btn-sm">View More</a>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card shadow-sm">
          <img src="https://picsum.photos/400/300?random=3" class="card-img-top" alt="">
          <div class="card-body">
            <h5 class="card-title">Product Three</h5>
            <p class="card-text">Stylish, reliable and affordable collection.</p>
            <a href="cviewproduct.php" class="btn btn-outline-dark btn-sm">View More</a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- About Section -->
  <div class="container my-5">
    <div class="row align-items-center">
      <div class="col-md-6">
        <img src="https://picsum.photos/600/400?random=4" class="img-fluid rounded shadow" alt="">
      </div>
      <div class="col-md-6">
        <h2 class="text-theme">About Us</h2>
        <p>
          We are dedicated to delivering high-quality products and services to our customers. 
          Our mission is to provide the best shopping experience with an emphasis on trust and innovation.
        </p>
        <a href="#" class="btn btn-theme">Learn More</a>
      </div>
    </div>
  </div>

  <!-- Footer -->
<?php  include "footer.php" ?>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
