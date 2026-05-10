<?php
$pageTitle = 'Commandes';
$activeNav = 'commandes';
$extraJs   = ['/assets/js/admin/commandes.js'];
require_once __DIR__ . '/../includes/header-admin.php';
?>

<div class="adm-card">
  <div class="adm-card-header">
    <h2>📦 Gestion des commandes</h2>
    <div style="display:flex;gap:10px;align-items:center;flex-wrap:wrap">
      <select class="adm-input" id="filter-statut" onchange="cmdPage=1;loadCommandes()" style="padding:8px 12px">
        <option value="">Tous les statuts</option>
        <?php foreach (['en_attente'=>'En attente','confirmee'=>'Confirmée','en_preparation'=>'En préparation','en_livraison'=>'En livraison','livree'=>'Livrée','annulee'=>'Annulée'] as $v=>$l): ?>
        <option value="<?= $v ?>"><?= $l ?></option>
        <?php endforeach; ?>
      </select>
      <select class="adm-input" id="filter-rest" onchange="cmdPage=1;loadCommandes()" style="padding:8px 12px;min-width:180px">
        <option value="">Tous les restaurants</option>
      </select>
    </div>
  </div>
  <div class="adm-table-wrapper">
    <table class="adm-table">
      <thead>
        <tr><th>#</th><th>Client</th><th>Restaurant</th><th>Date</th><th>Total</th><th>Statut</th><th>Actions</th></tr>
      </thead>
      <tbody id="cmd-tbody">
        <tr><td colspan="7" style="text-align:center;padding:32px"><div class="adm-spinner" style="margin:0 auto"></div></td></tr>
      </tbody>
    </table>
  </div>
  <div style="padding:16px 24px" id="cmd-pagination"></div>
</div>

<!-- Detail modal -->
<div class="adm-modal-overlay" id="cmd-detail-modal">
  <div class="adm-modal" style="max-width:640px">
    <div class="adm-modal-header">
      <h3>Détail commande <span id="detail-num"></span></h3>
      <button class="adm-modal-close" onclick="admCloseModal('cmd-detail-modal')">✕</button>
    </div>
    <div class="adm-modal-body">
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:20px;font-size:.875rem">
        <div><span style="color:#8892A0">Client</span><div style="font-weight:600;margin-top:4px" id="detail-client"></div></div>
        <div><span style="color:#8892A0">Téléphone</span><div style="font-weight:600;margin-top:4px" id="detail-phone"></div></div>
        <div><span style="color:#8892A0">Restaurant</span><div style="font-weight:600;margin-top:4px" id="detail-rest"></div></div>
        <div><span style="color:#8892A0">Date</span><div style="font-weight:600;margin-top:4px" id="detail-date"></div></div>
        <div><span style="color:#8892A0">Adresse</span><div style="font-weight:600;margin-top:4px" id="detail-adresse"></div></div>
        <div><span style="color:#8892A0">Paiement</span><div style="font-weight:600;margin-top:4px" id="detail-paiement"></div></div>
        <div><span style="color:#8892A0">Statut</span><div style="margin-top:4px" id="detail-statut"></div></div>
      </div>
      <div style="border-top:1px solid rgba(255,255,255,.07);padding-top:16px">
        <div style="font-weight:700;margin-bottom:12px;color:#fff">Articles</div>
        <div id="detail-items"></div>
        <div style="display:flex;justify-content:space-between;font-weight:800;font-size:1.05rem;margin-top:14px;padding-top:12px;border-top:1px solid rgba(255,255,255,.07);color:#E8531A">
          <span>Total</span><span id="detail-total"></span>
        </div>
      </div>
    </div>
    <div class="adm-modal-footer">
      <button class="adm-btn adm-btn-ghost" onclick="admCloseModal('cmd-detail-modal')">Fermer</button>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer-admin.php'; ?>
