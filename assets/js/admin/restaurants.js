// ============================================================
// admin/restaurants.js — CRUD restaurants
// ============================================================
let restPage = 1, editingId = null;

async function loadRestaurants() {
  const tbody = document.getElementById('rest-tbody');
  tbody.innerHTML = '<tr><td colspan="7" style="text-align:center;padding:32px"><div class="adm-spinner" style="margin:0 auto"></div></td></tr>';
  const search = document.getElementById('rest-search')?.value.trim() || '';
  try {
    const data = await admFetch(`/api/restaurants/index.php?page=${restPage}&search=${encodeURIComponent(search)}&all=1`);
    renderRestTable(data.data);
    document.getElementById('rest-pagination').innerHTML = buildPagination(data.pagination, 'loadRestPage');
  } catch(e) {
    admToast(e.message, 'error');
  }
}

function loadRestPage(p) { restPage = p; loadRestaurants(); }

function renderRestTable(list) {
  const tbody = document.getElementById('rest-tbody');
  if (!list.length) { tbody.innerHTML = '<tr><td colspan="7" style="text-align:center;padding:32px;color:#8892A0">Aucun restaurant</td></tr>'; return; }
  tbody.innerHTML = list.map(r => `
    <tr>
      <td><strong>${r.nom}</strong></td>
      <td><span style="font-size:.82rem;color:#8892A0">${r.type_cuisine}</span></td>
      <td>${r.adresse.split(',')[0]}</td>
      <td>${r.horaires||'—'}</td>
      <td>★ ${parseFloat(r.note_moyenne).toFixed(1)}</td>
      <td>${r.is_active ? '<span class="adm-badge adm-badge-success">Actif</span>' : '<span class="adm-badge adm-badge-danger">Inactif</span>'}</td>
      <td>
        <div style="display:flex;gap:6px">
          <button class="adm-btn adm-btn-ghost adm-btn-sm adm-btn-icon" onclick="openEditRest(${JSON.stringify(r).replace(/"/g,'&quot;')})" title="Modifier">✏️</button>
          <button class="adm-btn adm-btn-danger adm-btn-sm adm-btn-icon" onclick="deleteRest(${r.id},'${r.nom.replace(/'/g,"\\'")}')" title="Supprimer">🗑</button>
        </div>
      </td>
    </tr>
  `).join('');
}

function openCreateRest() {
  editingId = null;
  document.getElementById('rest-modal-title').textContent = 'Nouveau restaurant';
  document.getElementById('rest-form').reset();
  document.getElementById('rest-id').value = '';
  admOpenModal('rest-modal');
}

function openEditRest(r) {
  editingId = r.id;
  document.getElementById('rest-modal-title').textContent = 'Modifier le restaurant';
  document.getElementById('rest-id').value          = r.id;
  document.getElementById('rest-nom').value         = r.nom;
  document.getElementById('rest-desc').value        = r.description || '';
  document.getElementById('rest-adresse').value     = r.adresse;
  document.getElementById('rest-horaires').value    = r.horaires || '';
  document.getElementById('rest-cuisine').value     = r.type_cuisine;
  document.getElementById('rest-livraison').value   = r.temps_livraison_estime;
  document.getElementById('rest-active').value      = r.is_active ? '1' : '0';
  admOpenModal('rest-modal');
}

async function saveRest() {
  const form = document.getElementById('rest-form');
  const fd   = new FormData(form);
  const url  = editingId ? '/api/restaurants/update.php' : '/api/restaurants/store.php';
  try {
    const res = await admFetch(url, { method:'POST', body:fd });
    admToast(res.message, 'success');
    admCloseModal('rest-modal');
    loadRestaurants();
  } catch(e) { admToast(e.message, 'error'); }
}

async function deleteRest(id, nom) {
  confirmDelete(`Supprimer le restaurant "${nom}" ?`, async () => {
    try {
      await admFetch('/api/restaurants/destroy.php', { method:'POST', body:{ id } });
      admToast('Restaurant supprimé', 'success');
      loadRestaurants();
    } catch(e) { admToast(e.message, 'error'); }
  });
}

document.getElementById('rest-search')?.addEventListener('keydown', e => { if(e.key==='Enter') { restPage=1; loadRestaurants(); } });
loadRestaurants();
