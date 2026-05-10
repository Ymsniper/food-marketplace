<?php
// includes/header-admin.php — Back-office layout shell
require_once __DIR__ . '/auth.php';
requireAdmin();
$user   = currentUser();
$active = $activeNav ?? '';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1.0">
  <title><?= $pageTitle ?? 'Admin' ?> — FoodMarket Admin</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/assets/css/admin/admin.css">
  <?php foreach ($extraCss ?? [] as $css): ?>
  <link rel="stylesheet" href="<?= $css ?>">
  <?php endforeach; ?>
</head>
<body>
<div class="adm-layout">

  <!-- Sidebar -->
  <aside class="adm-sidebar">
    <div class="adm-logo">
      <div class="adm-logo-icon">🍽</div>
      <div class="adm-logo-text">FoodMarket<small>Administration</small></div>
    </div>
    <nav class="adm-nav">
      <div class="adm-nav-section">Principal</div>
      <a href="/back-office/index.php"        class="adm-nav-item <?= $active==='dashboard'   ?'active':'' ?>"><span class="nav-icon">📊</span> Dashboard</a>
      <a href="/back-office/restaurants.php"  class="adm-nav-item <?= $active==='restaurants' ?'active':'' ?>"><span class="nav-icon">🏪</span> Restaurants</a>
      <a href="/back-office/plats.php"        class="adm-nav-item <?= $active==='plats'       ?'active':'' ?>"><span class="nav-icon">🍽</span> Plats</a>
      <div class="adm-nav-section" style="margin-top:8px">Gestion</div>
      <a href="/back-office/commandes.php"    class="adm-nav-item <?= $active==='commandes'   ?'active':'' ?>"><span class="nav-icon">📦</span> Commandes</a>
      <a href="/back-office/utilisateurs.php" class="adm-nav-item <?= $active==='utilisateurs'?'active':'' ?>"><span class="nav-icon">👥</span> Utilisateurs</a>
      <div class="adm-nav-section" style="margin-top:8px">Accès</div>
      <a href="/front-office/index.php"       class="adm-nav-item"><span class="nav-icon">🌐</span> Voir le site</a>
      <a href="/api/auth/logout.php"          class="adm-nav-item" style="color:#E74C3C"><span class="nav-icon">🚪</span> Déconnexion</a>
    </nav>
    <div class="adm-sidebar-footer">
      <div class="adm-user-info">
        <div class="adm-user-avatar"><?= strtoupper(mb_substr($user['nom'],0,1)) ?></div>
        <div>
          <div class="adm-user-name"><?= htmlspecialchars($user['nom']) ?></div>
          <div class="adm-user-role">Administrateur</div>
        </div>
      </div>
    </div>
  </aside>

  <!-- Main -->
  <main class="adm-main">
    <div class="adm-topbar">
      <h1><?= $pageTitle ?? 'Dashboard' ?></h1>
      <div class="adm-topbar-actions">
        <span style="font-size:.82rem;color:#8892A0"><?= date('d/m/Y H:i') ?></span>
      </div>
    </div>
    <div class="adm-content">
