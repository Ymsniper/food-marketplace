// ============================================================
// admin/commandes.js — Orders management
// ============================================================
let cmdPage = 1;

async function loadCommandes() {
  const tbody = document.getElementById('cmd-tbody');
  tbody.innerHTML = '<tr><td colspan="7" style="text-align:center;padding:32px"><div class="adm-spinner" style="margin:0 auto"></div></td></tr>';
  const statut = document.getElementById('filter-statut')?.value || '';
  const rid    = document.getElementById('filter-rest')?.value || '';
  try {
    const data = await admFetch(`/api/commandes/index.php?page=${cmdPage}&statut=${statut}&restaurant_id=${rid}`);
    renderCmdTable(data.data);
    document.getElementById('cmd-pagination').innerHTML = buildPagination(data.pagination, 'loadCmdPage');
  } catch(e) { admToast(e.message, 'error'); }
}

function loadCmdPage(p) { cmdPage = p; loadCommandes(); }

function renderCmdTable(list) {
  const tbody = document.getElementById('cmd-tbody');
  if (!list.length) { tbody.innerHTML = '<tr><td colspan="7" style="text-align:center;padding:32px;color:#8892A0">Aucune commande</td></tr>'; return; }
  tbody.innerHTML = list.map(c => `
    <tr>
      <td><strong>#${String(c.id).padStart(4,'0')}</strong></td>
      <td>
        <div style="font-weight:600">${c.client_nom}</div>
        <div style="font-size:.78rem;color:#8892A0">${c.client_email}</div>
      </td>
      <td style="font-size:.875rem">${c.restaurant_nom}</td>
      <td style="font-size:.82rem;color:#8892A0">${fmtDateShort(c.date)}</td>
      <td style="font-weight:700;color:#E8531A">${fmtPrice(c.total)}</td>
      <td>${statutBadge(c.statut_livraison)}</td>
      <td>
        <div style="display:flex;gap:6px;align-items:center">
          <button class="adm-btn adm-btn-ghost adm-btn-sm" onclick="openCmdDetail(${c.id})">Détail</button>
          <select class="adm-input" style="padding:5px 8px;font-size:.78rem;min-width:150px" onchange="updateStatut(${c.id},this.value)">
            ${Object.entries({en_attente:'En attente',confirmee:'Confirmée',en_preparation:'En préparation',en_livraison:'En livraison',livree:'Livrée',annulee:'Annulée'})
              .map(([v,l]) => `<option value="${v}" ${v===c.statut_livraison?'selected':''}>${l}</option>`).join('')}
          </select>
        </div>
      </td>
    </tr>
  `).join('');
}

async function updateStatut(id, statut) {
  try {
    await admFetch('/api/commandes/update-status.php', { method:'POST', body:{ id, statut } });
    admToast('Statut mis à jour', 'success');
  } catch(e) { admToast(e.message, 'error'); loadCommandes(); }
}

async function openCmdDetail(id) {
  try {
    const c = await admFetch(`/api/commandes/show.php?id=${id}`);
    document.getElementById('detail-num').textContent      = '#' + String(c.id).padStart(4,'0');
    document.getElementById('detail-client').textContent   = c.client_nom + ' — ' + c.client_email;
    document.getElementById('detail-phone').textContent    = c.client_telephone;
    document.getElementById('detail-rest').textContent     = c.restaurant_nom;
    document.getElementById('detail-date').textContent     = fmtDate(c.date);
    document.getElementById('detail-adresse').textContent  = c.adresse_livraison;
    document.getElementById('detail-paiement').textContent = c.mode_paiement;
    document.getElementById('detail-statut').innerHTML     = statutBadge(c.statut_livraison);
    document.getElementById('detail-items').innerHTML      = c.items.map(i =>
      `<div class="summary-item" style="color:#E2E8F0;border-color:rgba(255,255,255,.07)">
        <span>${i.plat_nom} × ${i.quantite}</span>
        <span>${fmtPrice(i.sous_total)}</span>
      </div>`
    ).join('');
    document.getElementById('detail-total').textContent = fmtPrice(c.total);
    admOpenModal('cmd-detail-modal');
  } catch(e) { admToast(e.message, 'error'); }
}

async function loadRestFilterOptions() {
  const data = await admFetch('/api/restaurants/index.php?page=1&all=1&limit=100');
  const sel  = document.getElementById('filter-rest');
  if (!sel) return;
  sel.innerHTML = '<option value="">Tous les restaurants</option>' +
    data.data.map(r => `<option value="${r.id}">${r.nom}</option>`).join('');
}

loadRestFilterOptions().then(loadCommandes);
