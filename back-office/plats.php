<?php
$pageTitle = 'Plats';
$activeNav = 'plats';
$extraJs   = ['/assets/js/admin/plats.js'];
require_once __DIR__ . '/../includes/header-admin.php';
?>

<div class="adm-card">
  <div class="adm-card-header">
    <h2>🍽 Gestion des plats</h2>
    <div style="display:flex;gap:10px;align-items:center;flex-wrap:wrap">
      <select class="adm-input" id="filter-restaurant" onchange="loadPlats()" style="padding:8px 12px;min-width:180px">
        <option value="">Tous les restaurants</option>
      </select>
      <select class="adm-input" id="filter-categorie" onchange="loadPlats()" style="padding:8px 12px">
        <option value="">Toutes catégories</option>
        <?php foreach (['Entrées','Plats','Desserts','Boissons'] as $c): ?>
        <option><?= $c ?></option>
        <?php endforeach; ?>
      </select>
      <button class="adm-btn adm-btn-primary" onclick="openCreatePlat()">+ Nouveau plat</button>
    </div>
  </div>
  <div class="adm-table-wrapper">
    <table class="adm-table">
      <thead>
        <tr><th>Nom</th><th>Restaurant</th><th>Catégorie</th><th>Prix</th><th>Disponibilité</th><th>Actions</th></tr>
      </thead>
      <tbody id="plats-tbody">
        <tr><td colspan="6" style="text-align:center;padding:32px"><div class="adm-spinner" style="margin:0 auto"></div></td></tr>
      </tbody>
    </table>
  </div>
</div>

<!-- Plat modal -->
<div class="adm-modal-overlay" id="plat-modal">
  <div class="adm-modal">
    <div class="adm-modal-header">
      <h3 id="plat-modal-title">Nouveau plat</h3>
      <button class="adm-modal-close" onclick="admCloseModal('plat-modal')">✕</button>
    </div>
    <div class="adm-modal-body">
      <form id="plat-form" enctype="multipart/form-data">
        <input type="hidden" name="id" id="plat-id">
        <div class="adm-form-group">
          <label class="adm-label">Restaurant *</label>
          <select name="restaurant_id" id="plat-restaurant" class="adm-input" required><option value="">— Sélectionner —</option></select>
        </div>
        <div class="adm-form-group"><label class="adm-label">Nom du plat *</label><input type="text" name="nom" id="plat-nom" class="adm-input" required></div>
        <div class="adm-form-group"><label class="adm-label">Description</label><textarea name="description" id="plat-desc" class="adm-input"></textarea></div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
          <div class="adm-form-group">
            <label class="adm-label">Prix (TND) *</label>
            <input type="number" name="prix" id="plat-prix" class="adm-input" step="0.001" min="0" required>
          </div>
          <div class="adm-form-group">
            <label class="adm-label">Catégorie *</label>
            <select name="categorie" id="plat-categorie" class="adm-input" required>
              <?php foreach (['Entrées','Plats','Desserts','Boissons'] as $c): ?>
              <option><?= $c ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>
        <div class="adm-form-group">
          <label class="adm-label">Disponibilité</label>
          <select name="is_available" id="plat-available" class="adm-input">
            <option value="1">Disponible</option>
            <option value="0">Indisponible</option>
          </select>
        </div>
        <div class="adm-form-group"><label class="adm-label">Photo</label><input type="file" name="image" class="adm-input" accept="image/*"></div>
      </form>
    </div>
    <div class="adm-modal-footer">
      <button class="adm-btn adm-btn-ghost" onclick="admCloseModal('plat-modal')">Annuler</button>
      <button class="adm-btn adm-btn-primary" onclick="savePlat()">💾 Enregistrer</button>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer-admin.php'; ?>
