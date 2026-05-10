<?php
$pageTitle = 'Mes commandes — FoodMarket';
require_once __DIR__ . '/../includes/header-front.php';
requireLogin();
?>
<div class="container" style="padding-top:40px;padding-bottom:80px">
  <h1 style="font-family:'Playfair Display',serif;font-size:2rem;font-weight:800;margin-bottom:32px">📦 Mes commandes</h1>
  <div id="orders-list"><div class="loader"><div class="spinner"></div></div></div>
  <div id="orders-pagination"></div>
</div>
<script>
let ordPage = 1;
const STATUTS = { en_attente:'⏳ En attente', confirmee:'✅ Confirmée', en_preparation:'🍳 En préparation', en_livraison:'🚴 En livraison', livree:'✅ Livrée', annulee:'❌ Annulée' };
async function loadOrders() {
  try {
    const data = await apiFetch('/api/commandes/index.php?page=' + ordPage);
    const wrap = document.getElementById('orders-list');
    if (!data.data.length) {
      wrap.innerHTML = '<div class="empty-state"><div class="icon">📭</div><h3>Aucune commande</h3><p>Vous n\'avez pas encore passé de commande.</p><a href="/front-office/index.php" class="btn btn-primary" style="margin-top:16px">Explorer les restaurants</a></div>';
      return;
    }
    wrap.innerHTML = data.data.map(c => `
      <div class="card" style="margin-bottom:16px">
        <div class="card-body" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:16px">
          <div>
            <div style="font-weight:700;font-size:1rem;margin-bottom:4px">Commande #${String(c.id).padStart(4,'0')} — ${c.restaurant_nom}</div>
            <div style="font-size:.82rem;color:#888">${new Date(c.date).toLocaleDateString('fr-TN',{year:'numeric',month:'long',day:'numeric'})}</div>
            <div style="font-size:.875rem;color:#888;margin-top:6px">Paiement : ${c.mode_paiement}</div>
          </div>
          <div style="text-align:right">
            <div style="font-size:1.2rem;font-weight:800;color:#E8531A">${parseFloat(c.total).toFixed(3)} TND</div>
            <div style="margin-top:6px;font-size:.875rem">${STATUTS[c.statut_livraison]||c.statut_livraison}</div>
          </div>
        </div>
      </div>
    `).join('');
    const pgEl = document.getElementById('orders-pagination');
    if (data.pagination.total_pages > 1) {
      let html = '<div class="pagination">';
      for (let i=1;i<=data.pagination.total_pages;i++) html += `<button class="page-btn ${i===ordPage?'active':''}" onclick="ordPage=${i};loadOrders()">${i}</button>`;
      pgEl.innerHTML = html + '</div>';
    }
  } catch(e) { toast(e.message,'error'); }
}
loadOrders();
</script>
<?php require_once __DIR__ . '/../includes/footer-front.php'; ?>
