<?php
$pageTitle = 'Utilisateurs';
$activeNav = 'utilisateurs';
$extraJs   = ['/assets/js/admin/utilisateurs.js'];
require_once __DIR__ . '/../includes/header-admin.php';
?>

<div class="adm-card">
  <div class="adm-card-header">
    <h2>👥 Gestion des utilisateurs</h2>
    <div class="adm-search">
      <span>🔍</span>
      <input type="text" id="users-search" placeholder="Nom ou email…">
    </div>
  </div>
  <div class="adm-table-wrapper">
    <table class="adm-table">
      <thead>
        <tr><th>Utilisateur</th><th>Email</th><th>Téléphone</th><th>Adresse</th><th>Commandes</th><th>Total dépensé</th><th>Actions</th></tr>
      </thead>
      <tbody id="users-tbody">
        <tr><td colspan="7" style="text-align:center;padding:32px"><div class="adm-spinner" style="margin:0 auto"></div></td></tr>
      </tbody>
    </table>
  </div>
  <div style="padding:16px 24px" id="users-pagination"></div>
</div>

<!-- User detail modal -->
<div class="adm-modal-overlay" id="user-detail-modal">
  <div class="adm-modal" style="max-width:700px">
    <div class="adm-modal-header">
      <h3>Fiche client — <span id="user-nom"></span></h3>
      <button class="adm-modal-close" onclick="admCloseModal('user-detail-modal')">✕</button>
    </div>
    <div class="adm-modal-body">
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:24px">
        <div style="background:rgba(255,255,255,.04);border-radius:12px;padding:16px">
          <div style="color:#8892A0;font-size:.78rem;margin-bottom:6px;text-transform:uppercase;letter-spacing:.4px">Email</div>
          <div style="font-weight:600" id="user-email"></div>
        </div>
        <div style="background:rgba(255,255,255,.04);border-radius:12px;padding:16px">
          <div style="color:#8892A0;font-size:.78rem;margin-bottom:6px;text-transform:uppercase;letter-spacing:.4px">Téléphone</div>
          <div style="font-weight:600" id="user-tel"></div>
        </div>
        <div style="background:rgba(255,255,255,.04);border-radius:12px;padding:16px">
          <div style="color:#8892A0;font-size:.78rem;margin-bottom:6px;text-transform:uppercase;letter-spacing:.4px">Adresse</div>
          <div style="font-weight:600" id="user-adresse"></div>
        </div>
        <div style="background:rgba(255,255,255,.04);border-radius:12px;padding:16px">
          <div style="color:#8892A0;font-size:.78rem;margin-bottom:6px;text-transform:uppercase;letter-spacing:.4px">Inscrit depuis</div>
          <div style="font-weight:600" id="user-since"></div>
        </div>
        <div style="background:rgba(232,83,26,.1);border-radius:12px;padding:16px;border:1px solid rgba(232,83,26,.25)">
          <div style="color:#E8531A;font-size:.78rem;margin-bottom:6px;text-transform:uppercase;letter-spacing:.4px">Nb. commandes</div>
          <div style="font-weight:800;font-size:1.4rem;color:#fff" id="user-orders-count"></div>
        </div>
        <div style="background:rgba(232,83,26,.1);border-radius:12px;padding:16px;border:1px solid rgba(232,83,26,.25)">
          <div style="color:#E8531A;font-size:.78rem;margin-bottom:6px;text-transform:uppercase;letter-spacing:.4px">Total dépensé</div>
          <div style="font-weight:800;font-size:1.4rem;color:#E8531A" id="user-orders-total"></div>
        </div>
      </div>
      <div style="font-weight:700;margin-bottom:12px;color:#fff">Historique des commandes</div>
      <div style="overflow-x:auto">
        <table style="width:100%;border-collapse:collapse;font-size:.85rem">
          <thead>
            <tr>
              <?php foreach(['#','Restaurant','Date','Total','Statut'] as $h): ?>
              <th style="padding:8px 12px;text-align:left;color:#8892A0;font-size:.7rem;text-transform:uppercase;border-bottom:1px solid rgba(255,255,255,.07)"><?= $h ?></th>
              <?php endforeach; ?>
            </tr>
          </thead>
          <tbody id="user-orders-list"></tbody>
        </table>
      </div>
    </div>
    <div class="adm-modal-footer">
      <button class="adm-btn adm-btn-ghost" onclick="admCloseModal('user-detail-modal')">Fermer</button>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer-admin.php'; ?>
