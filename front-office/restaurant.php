<?php
$pageTitle = 'Restaurant — FoodMarket';
$extraCss  = ['/assets/css/front/restaurant.css', '/assets/css/front/cart.css'];
$extraJs   = ['/assets/js/front/restaurant.js'];
require_once __DIR__ . '/../includes/header-front.php';
?>
<div id="page-content">
  <div class="restaurant-hero">
    <div class="restaurant-hero-inner">
      <div class="restaurant-hero-img" id="rest-img">🏪</div>
      <div class="restaurant-hero-info">
        <h1 id="rest-name">Chargement…</h1>
        <div class="meta">
          <span>📍 <span id="rest-address">—</span></span>
          <span>⏰ <span id="rest-hours">—</span></span>
          <span style="color:#FFB347">★ <span id="rest-rating">—</span></span>
          <span>🚴 <span id="rest-time">—</span></span>
        </div>
      </div>
    </div>
  </div>
  <div class="menu-tabs"><div class="menu-tabs-inner" id="menu-tabs"></div></div>
  <div class="menu-layout">
    <div id="menu-sections"><div class="loader"><div class="spinner"></div></div></div>
    <div>
      <div class="card" style="position:sticky;top:130px">
        <div class="card-header">🛒 Votre commande</div>
        <div id="cart-items" style="padding:16px;display:flex;flex-direction:column;gap:12px;min-height:100px"></div>
        <div class="card-footer">
          <div style="display:flex;justify-content:space-between;font-size:.875rem;margin-bottom:8px"><span>Sous-total</span><span id="cart-subtotal">0.000 TND</span></div>
          <div style="display:flex;justify-content:space-between;font-size:.875rem;margin-bottom:16px"><span>Livraison</span><span>2.500 TND</span></div>
          <div style="display:flex;justify-content:space-between;font-weight:800;margin-bottom:20px"><span>Total</span><span id="cart-total" style="color:#E8531A">0.000 TND</span></div>
          <a href="/front-office/checkout.php" id="cart-checkout-btn" class="btn btn-primary btn-block" style="display:flex;justify-content:center">Passer la commande →</a>
        </div>
      </div>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/../includes/footer-front.php'; ?>
