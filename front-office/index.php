<?php
$pageTitle = 'FoodMarket — Commandez vos repas préférés';
$extraCss  = ['/assets/css/front/home.css', '/assets/css/front/cart.css'];
$extraJs   = ['/assets/js/front/home.js'];
require_once __DIR__ . '/../includes/header-front.php';
?>
<section class="hero">
  <div class="hero-inner">
    <h1>Vos plats préférés,<br><em>livrés chez vous</em> 🚀</h1>
    <p>Explorez des centaines de restaurants et commandez en quelques clics.</p>
    <a href="#restaurants" class="btn btn-primary btn-lg">Explorer les restaurants</a>
  </div>
</section>
<div class="filters-bar">
  <div class="filters-inner" id="cuisine-filters"></div>
</div>
<section class="section" id="restaurants">
  <div class="container">
    <div class="section-header">
      <h2 class="section-title">Restaurants <span>disponibles</span></h2>
    </div>
    <div class="restaurants-grid" id="restaurants-grid">
      <div class="loader"><div class="spinner"></div></div>
    </div>
    <div id="pagination"></div>
  </div>
</section>
<?php require_once __DIR__ . '/../includes/footer-front.php'; ?>
