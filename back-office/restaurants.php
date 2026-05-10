<?php
$pageTitle = 'Restaurants';
$activeNav = 'restaurants';
$extraJs   = ['/assets/js/admin/restaurants.js'];
require_once __DIR__ . '/../includes/header-admin.php';
?>

<div class="adm-card">
  <div class="adm-card-header">
    <h2>🏪 Gestion des restaurants</h2>
    <div style="display:flex;gap:10px;align-items:center">
      <div class="adm-search">
        <span>🔍</span>
        <input type="text" id="rest-search" placeholder="Rechercher…">
      </div>
      <button class="adm-btn adm-btn-primary" onclick="openCreateRest()">+ Nouveau restaurant</button>
    </div>
  </div>
  <div class="adm-table-wrapper">
    <table class="adm-table">
      <thead>
        <tr><th>Nom</th><th>Cuisine</th><th>Adresse</th><th>Horaires</th><th>Note</th><th>Statut</th><th>Actions</th></tr>
      </thead>
      <tbody id="rest-tbody">
        <tr><td colspan="7" style="text-align:center;padding:32px"><div class="adm-spinner" style="margin:0 auto"></div></td></tr>
      </tbody>
    </table>
  </div>
  <div style="padding:16px 24px" id="rest-pagination"></div>
</div>

<!-- Create / Edit modal -->
<div class="adm-modal-overlay" id="rest-modal">
  <div class="adm-modal">
    <div class="adm-modal-header">
      <h3 id="rest-modal-title">Nouveau restaurant</h3>
      <button class="adm-modal-close" onclick="admCloseModal('rest-modal')">✕</button>
    </div>
    <div class="adm-modal-body">
      <form id="rest-form" enctype="multipart/form-data">
        <input type="hidden" name="id" id="rest-id">
        <div class="adm-form-group"><label class="adm-label">Nom *</label><input type="text" name="nom" id="rest-nom" class="adm-input" required></div>
        <div class="adm-form-group"><label class="adm-label">Description</label><textarea name="description" id="rest-desc" class="adm-input"></textarea></div>
        <div class="adm-form-group"><label class="adm-label">Adresse *</label><input type="text" name="adresse" id="rest-adresse" class="adm-input" required></div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
          <div class="adm-form-group"><label class="adm-label">Horaires</label><input type="text" name="horaires" id="rest-horaires" class="adm-input" placeholder="09:00 - 23:00"></div>
          <div class="adm-form-group"><label class="adm-label">Livraison (min)</label><input type="number" name="temps_livraison_estime" id="rest-livraison" class="adm-input" value="30" min="5"></div>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
          <div class="adm-form-group">
            <label class="adm-label">Type de cuisine *</label>
            <select name="type_cuisine" id="rest-cuisine" class="adm-input" required>
              <?php foreach (['Tunisienne','Italienne','Américaine','Japonaise','Française','Orientale','Asiatique','Mexicaine','Indienne','Autre'] as $c): ?>
              <option value="<?= $c ?>"><?= $c ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="adm-form-group">
            <label class="adm-label">Statut</label>
            <select name="is_active" id="rest-active" class="adm-input">
              <option value="1">Actif</option>
              <option value="0">Inactif</option>
            </select>
          </div>
        </div>
        <div class="adm-form-group"><label class="adm-label">Image (JPEG/PNG/WEBP, max 5 Mo)</label><input type="file" name="image" class="adm-input" accept="image/*"></div>
      </form>
    </div>
    <div class="adm-modal-footer">
      <button class="adm-btn adm-btn-ghost" onclick="admCloseModal('rest-modal')">Annuler</button>
      <button class="adm-btn adm-btn-primary" onclick="saveRest()">💾 Enregistrer</button>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer-admin.php'; ?>
