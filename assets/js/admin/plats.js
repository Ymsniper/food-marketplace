// ============================================================
// admin/plats.js — CRUD plats
// ============================================================
let platsPage = 1, editingPlatId = null;

async function loadRestaurantOptions() {
  const data = await admFetch('/api/restaurants/index.php?page=1&all=1&limit=100');
  const sel  = document.getElementById('plat-restaurant');
  const fsel = document.getElementById('filter-restaurant');
  if (!sel || !fsel) return;
  const opts = data.data.map(r => `<option value="${r.id}">${r.nom}</option>`).join('');
  sel.innerHTML  = '<option value="">— Sélectionner —</option>' + opts;
  fsel.innerHTML = '<option value="">Tous les restaurants</option>' + opts;
}

async function loadPlats() {
  const tbody = document.getElementById('plats-tbody');
  tbody.innerHTML = '<tr><td colspan="7" style="text-align:center;padding:32px"><div class="adm-spinner" style="margin:0 auto"></div></td></tr>';
  const rid = document.getElementById('filter-restaurant')?.value || '';
  const cat = document.getElementById('filter-categorie')?.value || '';
  try {
    const data = await admFetch(`/api/plats/index.php?restaurant_id=${rid}&categorie=${encodeURIComponent(cat)}`);
    renderPlatsTable(data.data);
  } catch(e) { admToast(e.message, 'error'); }
}

function renderPlatsTable(list) {
  const tbody = document.getElementById('plats-tbody');
  if (!list.length) { tbody.innerHTML = '<tr><td colspan="7" style="text-align:center;padding:32px;color:#8892A0">Aucun plat</td></tr>'; return; }
  tbody.innerHTML = list.map(p => `
    <tr>
      <td><strong>${p.nom}</strong></td>
      <td style="font-size:.82rem;color:#8892A0">${p.restaurant_nom}</td>
      <td><span class="adm-badge adm-badge-muted">${p.categorie}</span></td>
      <td style="font-weight:700;color:#E8531A">${fmtPrice(p.prix)}</td>
      <td>${p.is_available ? '<span class="adm-badge adm-badge-success">Disponible</span>' : '<span class="adm-badge adm-badge-danger">Indisponible</span>'}</td>
      <td>
        <div style="display:flex;gap:6px">
          <button class="adm-btn adm-btn-ghost adm-btn-sm adm-btn-icon" onclick="openEditPlat(${JSON.stringify(p).replace(/"/g,'&quot;')})" title="Modifier">✏️</button>
          <button class="adm-btn adm-btn-danger adm-btn-sm adm-btn-icon" onclick="deletePlat(${p.id},'${p.nom.replace(/'/g,"\\'")}')" title="Supprimer">🗑</button>
        </div>
      </td>
    </tr>
  `).join('');
}

function openCreatePlat() {
  editingPlatId = null;
  document.getElementById('plat-modal-title').textContent = 'Nouveau plat';
  document.getElementById('plat-form').reset();
  document.getElementById('plat-id').value = '';
  admOpenModal('plat-modal');
}

function openEditPlat(p) {
  editingPlatId = p.id;
  document.getElementById('plat-modal-title').textContent = 'Modifier le plat';
  document.getElementById('plat-id').value             = p.id;
  document.getElementById('plat-restaurant').value     = p.restaurant_id;
  document.getElementById('plat-nom').value            = p.nom;
  document.getElementById('plat-desc').value           = p.description || '';
  document.getElementById('plat-prix').value           = p.prix;
  document.getElementById('plat-categorie').value      = p.categorie;
  document.getElementById('plat-available').value      = p.is_available ? '1' : '0';
  admOpenModal('plat-modal');
}

async function savePlat() {
  const form = document.getElementById('plat-form');
  const fd   = new FormData(form);
  const url  = editingPlatId ? '/api/plats/update.php' : '/api/plats/store.php';
  try {
    const res = await admFetch(url, { method:'POST', body:fd });
    admToast(res.message, 'success');
    admCloseModal('plat-modal');
    loadPlats();
  } catch(e) { admToast(e.message, 'error'); }
}

async function deletePlat(id, nom) {
  confirmDelete(`Supprimer le plat "${nom}" ?`, async () => {
    try {
      await admFetch('/api/plats/destroy.php', { method:'POST', body:{ id } });
      admToast('Plat supprimé', 'success');
      loadPlats();
    } catch(e) { admToast(e.message, 'error'); }
  });
}

loadRestaurantOptions().then(loadPlats);
