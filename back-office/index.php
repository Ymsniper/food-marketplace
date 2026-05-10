<?php
$pageTitle = 'Dashboard';
$activeNav = 'dashboard';
$extraJs   = ['/assets/js/admin/dashboard.js'];
require_once __DIR__ . '/../includes/header-admin.php';
?>

<!-- KPI Grid -->
<div class="kpi-grid">
  <div class="kpi-card orange"><div class="kpi-icon">💰</div><div class="kpi-value" id="kpi-jour">—</div><div class="kpi-label">Ventes du jour</div></div>
  <div class="kpi-card green"> <div class="kpi-icon">📅</div><div class="kpi-value" id="kpi-mois">—</div><div class="kpi-label">Ventes du mois</div></div>
  <div class="kpi-card blue">  <div class="kpi-icon">📈</div><div class="kpi-value" id="kpi-annee">—</div><div class="kpi-label">Ventes de l'année</div></div>
  <div class="kpi-card yellow"><div class="kpi-icon">📦</div><div class="kpi-value" id="kpi-orders">—</div><div class="kpi-label">Commandes totales</div></div>
  <div class="kpi-card orange"><div class="kpi-icon">👥</div><div class="kpi-value" id="kpi-clients">—</div><div class="kpi-label">Clients inscrits</div></div>
  <div class="kpi-card green"> <div class="kpi-icon">🏪</div><div class="kpi-value" id="kpi-restaurants">—</div><div class="kpi-label">Restaurants actifs</div></div>
</div>

<!-- Revenue chart + Restaurant doughnut -->
<div class="charts-grid">
  <div class="adm-card">
    <div class="adm-card-header"><h2>📈 Évolution du chiffre d'affaires</h2></div>
    <div class="adm-card-body"><div class="chart-container"><canvas id="chart-revenue"></canvas></div></div>
  </div>
  <div class="adm-card">
    <div class="adm-card-header"><h2>🏪 Ventes par restaurant</h2></div>
    <div class="adm-card-body"><div class="chart-container"><canvas id="chart-restaurants"></canvas></div></div>
  </div>
</div>

<!-- Orders bar chart -->
<div class="adm-card" style="margin-bottom:24px">
  <div class="adm-card-header"><h2>📦 Commandes par mois</h2></div>
  <div class="adm-card-body"><div class="chart-container"><canvas id="chart-orders"></canvas></div></div>
</div>

<!-- Top / Flop plats -->
<div class="charts-grid">
  <div class="adm-card">
    <div class="adm-card-header"><h2>🏆 Top 5 des plats</h2></div>
    <div class="adm-card-body"><div class="rank-list" id="top-list"><div class="adm-loader"><div class="adm-spinner"></div></div></div></div>
  </div>
  <div class="adm-card">
    <div class="adm-card-header"><h2>📉 Flop 5 des plats</h2></div>
    <div class="adm-card-body"><div class="rank-list" id="flop-list"><div class="adm-loader"><div class="adm-spinner"></div></div></div></div>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer-admin.php'; ?>
