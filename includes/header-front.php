<?php
// includes/header-front.php — Front-office HTML head + navbar
require_once __DIR__ . '/auth.php';
$user = isLoggedIn() ? currentUser() : null;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1.0">
  <title><?= $pageTitle ?? 'Food Marketplace' ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800&family=DM+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/assets/css/main.css">
  <?php foreach ($extraCss ?? [] as $css): ?>
  <link rel="stylesheet" href="<?= $css ?>">
  <?php endforeach; ?>
</head>
<body>

<!-- Cart overlay + drawer (included on every front page) -->
<div id="cart-overlay" class="cart-overlay"></div>
<div id="cart-drawer" class="cart-drawer">
  <div class="cart-header">
    <h2>🛒 Mon panier</h2>
    <button class="cart-close" onclick="closeCart()">✕</button>
  </div>
  <div class="cart-items" id="cart-items"></div>
  <div class="cart-footer">
    <div class="cart-subtotal">
      <span>Sous-total</span><span id="cart-subtotal">0.000 TND</span>
    </div>
    <div class="cart-subtotal">
      <span>Frais de livraison</span><span>2.500 TND</span>
    </div>
    <div class="cart-total">
      <span>Total</span><span id="cart-total">0.000 TND</span>
    </div>
    <a href="/front-office/checkout.php" id="cart-checkout-btn"
       class="btn btn-primary btn-block" style="display:flex;justify-content:center;padding:13px">
      Valider la commande →
    </a>
  </div>
</div>

<!-- Navbar -->
<nav class="navbar">
  <div class="navbar-inner">
    <a href="/front-office/index.php" class="navbar-brand">Food<span>Market</span></a>
    <div class="navbar-search">
      <input type="text" id="search-input" placeholder="Rechercher un restaurant…">
      <button id="search-btn">🔍</button>
    </div>
    <div class="navbar-actions">
      <?php if ($user): ?>
        <span style="font-weight:600;font-size:.875rem">👋 <?= htmlspecialchars($user['nom']) ?></span>
        <?php if ($user['role']==='admin'): ?>
          <a href="/back-office/index.php" class="btn btn-dark btn-sm">Admin</a>
        <?php endif; ?>
        <a href="/front-office/orders.php" class="btn btn-outline btn-sm">Mes commandes</a>
        <a href="/api/auth/logout.php" class="btn btn-sm" style="background:#fde8e8;color:#c0392b">Déconnexion</a>
      <?php else: ?>
        <a href="/front-office/login.php" class="btn btn-outline btn-sm">Connexion</a>
        <a href="/front-office/register.php" class="btn btn-primary btn-sm">S'inscrire</a>
      <?php endif; ?>
      <button class="cart-btn" onclick="openCart()">
        🛒 <span id="cart-count" class="cart-count">0</span>
      </button>
    </div>
  </div>
</nav>
