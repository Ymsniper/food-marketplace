// ============================================================
// main.js — Shared utilities
// ============================================================

/** Toast notification */
function toast(msg, type = 'info') {
  const container = document.getElementById('toast-container') || (() => {
    const el = document.createElement('div');
    el.id = 'toast-container';
    document.body.appendChild(el);
    return el;
  })();
  const el = document.createElement('div');
  el.className = `toast toast-${type}`;
  el.textContent = msg;
  container.appendChild(el);
  setTimeout(() => el.remove(), 4000);
}

/** Fetch wrapper with JSON */
async function apiFetch(url, options = {}) {
  const defaults = { headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' } };
  if (options.body && typeof options.body === 'object' && !(options.body instanceof FormData)) {
    options.body = JSON.stringify(options.body);
  } else if (options.body instanceof FormData) {
    delete defaults.headers['Content-Type'];
  }
  const res = await fetch(url, { ...defaults, ...options, headers: { ...defaults.headers, ...(options.headers || {}) } });
  const data = await res.json().catch(() => ({}));
  if (!res.ok) throw new Error(data.error || `Erreur ${res.status}`);
  return data;
}

/** Format price in TND */
function formatPrice(val) {
  return parseFloat(val).toFixed(3) + ' TND';
}

/** Format date */
function formatDate(str) {
  return new Date(str).toLocaleDateString('fr-TN', { year:'numeric', month:'short', day:'numeric', hour:'2-digit', minute:'2-digit' });
}

/** Stars from average rating */
function starsHtml(note) {
  const full  = Math.floor(note);
  const half  = note - full >= 0.5;
  let s = '';
  for (let i = 0; i < full; i++) s += '★';
  if (half) s += '½';
  return s;
}

/** Modal helpers */
function openModal(id) { document.getElementById(id)?.classList.add('open'); }
function closeModal(id) { document.getElementById(id)?.classList.remove('open'); }

// Close modals on overlay click
document.addEventListener('click', e => {
  if (e.target.classList.contains('modal-overlay')) closeModal(e.target.id);
  if (e.target.classList.contains('adm-modal-overlay')) closeModal(e.target.id);
});
