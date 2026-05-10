// ============================================================
// admin/utilisateurs.js — User management
// ============================================================
let usersPage = 1;

async function loadUsers() {
  const tbody = document.getElementById('users-tbody');
  tbody.innerHTML = '<tr><td colspan="6" style="text-align:center;padding:32px"><div class="adm-spinner" style="margin:0 auto"></div></td></tr>';
  const search = document.getElementById('users-search')?.value.trim() || '';
  try {
    const data = await admFetch(`/api/users/index.php?page=${usersPage}&search=${encodeURIComponent(search)}`);
    renderUsersTable(data.data);
    document.getElementById('users-pagination').innerHTML = buildPagination(data.pagination, 'loadUsersPage');
  } catch(e) { admToast(e.message, 'error'); }
}

function loadUsersPage(p) { usersPage = p; loadUsers(); }

function renderUsersTable(list) {
  const tbody = document.getElementById('users-tbody');
  if (!list.length) { tbody.innerHTML = '<tr><td colspan="6" style="text-align:center;padding:32px;color:#8892A0">Aucun utilisateur</td></tr>'; return; }
  tbody.innerHTML = list.map(u => `
    <tr>
      <td>
        <div style="display:flex;align-items:center;gap:10px">
          <div style="width:36px;height:36px;border-radius:50%;background:#E8531A;display:flex;align-items:center;justify-content:center;font-weight:700;color:#fff;font-size:.85rem;flex-shrink:0">
            ${u.nom.charAt(0).toUpperCase()}
          </div>
          <div>
            <div style="font-weight:600">${u.nom}</div>
            <div style="font-size:.78rem;color:#8892A0">${fmtDateShort(u.created_at)}</div>
          </div>
        </div>
      </td>
      <td style="font-size:.875rem">${u.email}</td>
      <td style="font-size:.875rem;color:#8892A0">${u.telephone}</td>
      <td style="font-size:.875rem;color:#8892A0">${u.adresse||'—'}</td>
      <td style="font-weight:700">${u.nb_commandes}</td>
      <td style="font-weight:700;color:#E8531A">${fmtPrice(u.total_depense)}</td>
      <td>
        <button class="adm-btn adm-btn-ghost adm-btn-sm" onclick="viewUser(${u.id})">Voir fiche</button>
      </td>
    </tr>
  `).join('');
}

async function viewUser(id) {
  try {
    const u = await admFetch(`/api/users/show.php?id=${id}`);
    document.getElementById('user-nom').textContent     = u.nom;
    document.getElementById('user-email').textContent   = u.email;
    document.getElementById('user-tel').textContent     = u.telephone;
    document.getElementById('user-adresse').textContent = u.adresse||'—';
    document.getElementById('user-since').textContent   = fmtDateShort(u.created_at);
    document.getElementById('user-orders-count').textContent = u.stats.nb;
    document.getElementById('user-orders-total').textContent = fmtPrice(u.stats.total);
    document.getElementById('user-orders-list').innerHTML = u.commandes.map(c =>
      `<tr>
        <td style="color:#E2E8F0;padding:10px 12px"><strong>#${String(c.id).padStart(4,'0')}</strong></td>
        <td style="color:#E2E8F0;padding:10px 12px;font-size:.82rem">${c.restaurant}</td>
        <td style="color:#E2E8F0;padding:10px 12px;font-size:.82rem">${fmtDateShort(c.date)}</td>
        <td style="color:#E8531A;padding:10px 12px;font-weight:700">${fmtPrice(c.total)}</td>
        <td style="padding:10px 12px">${statutBadge(c.statut_livraison)}</td>
      </tr>`
    ).join('') || '<tr><td colspan="5" style="text-align:center;color:#8892A0;padding:20px">Aucune commande</td></tr>';
    admOpenModal('user-detail-modal');
  } catch(e) { admToast(e.message, 'error'); }
}

document.getElementById('users-search')?.addEventListener('keydown', e => { if(e.key==='Enter') { usersPage=1; loadUsers(); } });
loadUsers();
