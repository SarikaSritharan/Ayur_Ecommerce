<?php

include 'includes/header.php';
?>
<style>
.hero {
  background: url('images/bg.jpeg') no-repeat center center/cover;
  height: 80vh;
  display: flex;
  align-items: center;
  justify-content: center;
  text-align: center;
  color: white;
}
.hero-overlay {
  background-color: rgba(0, 0, 0, 0.6);
  padding: 2rem;
  border-radius: 10px;
}
.feature-icon {
  font-size: 3rem;
  color: #0d6efd;
}
</style>

<!-- Hero Section -->
<div class="hero">
  <div class="hero-overlay">
    <h1 class="display-4 fw-bold">Welcome to Ayur Connect</h1>
    <p class="lead mb-4">Your trusted source for authentic Ayurvedic products</p>
    <a href="product.php" class="btn btn-lg btn-primary">Explore Our Products</a>
  </div>
</div>

<!-- Features Section -->
<section class="py-5 text-center">
  <div class="container">
    <h2 class="mb-5">Why Choose Us?</h2>
    <div class="row g-4">
      <div class="col-md-4">
        <div class="card h-100 border-0 shadow-sm p-3">
          <div class="card-body">
            <div class="mb-3 feature-icon">
              <i class="bi bi-leaf"></i>
            </div>
            <h5 class="card-title">100% Natural</h5>
            <p class="card-text">We provide authentic Ayurvedic products made from natural ingredients.</p>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card h-100 border-0 shadow-sm p-3">
          <div class="card-body">
            <div class="mb-3 feature-icon">
              <i class="bi bi-truck"></i>
            </div>
            <h5 class="card-title">Fast Delivery</h5>
            <p class="card-text">Quick and reliable delivery service to your doorstep.</p>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card h-100 border-0 shadow-sm p-3">
          <div class="card-body">
            <div class="mb-3 feature-icon">
              <i class="bi bi-hand-thumbs-up"></i>
            </div>
            <h5 class="card-title">Trusted Quality</h5>
            <p class="card-text">Products tested and approved for quality and effectiveness.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Product Highlights Section -->
<section class="py-5 bg-light">
  <div class="container">
    <h2 class="text-center mb-5">Our Top Products</h2>
    <div class="row g-4">
      <?php
      // Example dynamic products loop
      $products = [
          ['name'=>'Herbal Oil', 'price'=>'$15', 'img'=>'images/product1.jpg'],
          ['name'=>'Ayurvedic Tea', 'price'=>'$10', 'img'=>'images/product2.jpg'],
          ['name'=>'Natural Soap', 'price'=>'$8', 'img'=>'images/product3.jpg'],
      ];
      foreach($products as $product){
      ?>
      <div class="col-md-4">
        <div class="card h-100 shadow-sm">
          <img src="<?= $product['img'] ?>" class="card-img-top" alt="<?= $product['name'] ?>">
          <div class="card-body text-center">
            <h5 class="card-title"><?= $product['name'] ?></h5>
            <p class="card-text"><?= $product['price'] ?></p>
            <a href="product.php" class="btn btn-primary">View Product</a>
          </div>
        </div>
      </div>
      <?php } ?>
    </div>
  </div>
</section>

<!-- Call to Action -->
<section class="py-5 text-center text-white" style="background-color: #0d6efd;">
  <div class="container">
    <h3 class="mb-4">Ready to start your Ayurvedic journey?</h3>
    <a href="product.php" class="btn btn-lg btn-light">Shop Now</a>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
