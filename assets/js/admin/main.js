// ============================================================
// admin/main.js — Shared admin utilities
// ============================================================

/** Admin toast */
function admToast(msg, type = 'info') {
  let container = document.getElementById('adm-toast-container');
  if (!container) {
    container = document.createElement('div');
    container.id = 'adm-toast-container';
    document.body.appendChild(container);
  }
  const el = document.createElement('div');
  el.className = `adm-toast adm-toast-${type}`;
  el.textContent = msg;
  container.appendChild(el);
  setTimeout(() => el.remove(), 4200);
}

/** Generic fetch */
async function admFetch(url, options = {}) {
  const isFormData = options.body instanceof FormData;
  const headers = isFormData ? {} : { 'Content-Type': 'application/json', 'Accept': 'application/json' };
  if (!isFormData && options.body && typeof options.body === 'object') {
    options.body = JSON.stringify(options.body);
  }
  const res  = await fetch(url, { ...options, headers: { ...headers, ...(options.headers || {}) } });
  const data = await res.json().catch(() => ({}));
  if (!res.ok) throw new Error(data.error || `Erreur ${res.status}`);
  return data;
}

/** Formatters */
function fmtPrice(v)  { return parseFloat(v).toFixed(3) + ' TND'; }
function fmtDate(str) { return new Date(str).toLocaleDateString('fr-TN', { year:'numeric', month:'short', day:'numeric', hour:'2-digit', minute:'2-digit' }); }
function fmtDateShort(str) { return new Date(str).toLocaleDateString('fr-TN', { year:'numeric', month:'short', day:'numeric' }); }

/** Modal helpers */
function admOpenModal(id)  { document.getElementById(id)?.classList.add('open'); }
function admCloseModal(id) { document.getElementById(id)?.classList.remove('open'); }

document.addEventListener('click', e => {
  if (e.target.classList.contains('adm-modal-overlay')) admCloseModal(e.target.id);
});

/** Confirm delete helper */
function confirmDelete(msg, cb) {
  if (confirm(msg || 'Confirmer la suppression ?')) cb();
}

/** Status label & badge */
const STATUTS = {
  en_attente:     { label:'En attente',     cls:'adm-badge-warning' },
  confirmee:      { label:'Confirmée',      cls:'adm-badge-info' },
  en_preparation: { label:'En préparation', cls:'adm-badge-primary' },
  en_livraison:   { label:'En livraison',   cls:'adm-badge-muted' },
  livree:         { label:'Livrée',         cls:'adm-badge-success' },
  annulee:        { label:'Annulée',        cls:'adm-badge-danger' },
};
function statutBadge(s) {
  const st = STATUTS[s] || { label:s, cls:'adm-badge-muted' };
  return `<span class="adm-badge ${st.cls}">${st.label}</span>`;
}

/** Build pagination */
function buildPagination(pg, onPage) {
  if (pg.total_pages <= 1) return '';
  let html = '<div class="pagination">';
  for (let i = 1; i <= pg.total_pages; i++) {
    html += `<button class="page-btn ${i===pg.current_page?'active':''}" onclick="(${onPage})(${i})">${i}</button>`;
  }
  return html + '</div>';
}
