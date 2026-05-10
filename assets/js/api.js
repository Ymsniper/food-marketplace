// assets/js/api.js — Centralized API fetch wrapper

const BASE = window.location.origin + '/food-marketplace/api';

const api = {
  async request(method, path, body = null, isForm = false) {
    const opts = {
      method,
      credentials: 'include',
      headers: isForm ? {} : { 'Content-Type': 'application/json' },
    };
    if (body) opts.body = isForm ? body : JSON.stringify(body);

    try {
      const res = await fetch(BASE + path, opts);
      const json = await res.json();
      if (!res.ok) throw new Error(json.message || `Erreur ${res.status}`);
      return json;
    } catch (err) {
      // Rethrow so callers can handle
      throw err;
    }
  },

  get(path)         { return this.request('GET',    path); },
  post(path, body)  { return this.request('POST',   path, body); },
  put(path, body)   { return this.request('PUT',    path, body); },
  del(path, body)   { return this.request('DELETE', path, body); },
  postForm(path, fd){ return this.request('POST',   path, fd, true); },
  putForm(path, fd) { return this.request('PUT',    path, fd, true); },

  // ── Auth ──────────────────────────────────────────────────────────────
  login(email, password)                { return this.post('/auth/login.php', { email, password }); },
  register(data)                        { return this.post('/auth/register.php', data); },
  logout()                              { return this.post('/auth/logout.php'); },
  me()                                  { return this.get('/auth/me.php'); },

  // ── Restaurants ───────────────────────────────────────────────────────
  getRestaurants(params = {}) {
    const qs = new URLSearchParams(params).toString();
    return this.get(`/restaurants/index.php${qs ? '?' + qs : ''}`);
  },
  getRestaurant(id)                     { return this.get(`/restaurants/show.php?id=${id}`); },
  createRestaurant(fd)                  { return this.postForm('/restaurants/index.php', fd); },
  updateRestaurant(id, data)            { return this.put(`/restaurants/index.php?id=${id}`, data); },
  deleteRestaurant(id)                  { return this.del('/restaurants/index.php', { id }); },

  // ── Plats ─────────────────────────────────────────────────────────────
  getPlats(params = {}) {
    const qs = new URLSearchParams(params).toString();
    return this.get(`/plats/index.php${qs ? '?' + qs : ''}`);
  },
  createPlat(fd)                        { return this.postForm('/plats/index.php', fd); },
  updatePlat(id, data)                  { return this.put(`/plats/index.php?id=${id}`, data); },
  deletePlat(id)                        { return this.del('/plats/index.php', { id }); },

  // ── Commandes ─────────────────────────────────────────────────────────
  getCommandes(params = {}) {
    const qs = new URLSearchParams(params).toString();
    return this.get(`/commandes/index.php${qs ? '?' + qs : ''}`);
  },
  getCommande(id)                       { return this.get(`/commandes/show.php?id=${id}`); },
  createCommande(data)                  { return this.post('/commandes/index.php', data); },
  updateCommandeStatut(id, statut)      { return this.put(`/commandes/show.php?id=${id}`, { statut_livraison: statut }); },

  // ── Users ─────────────────────────────────────────────────────────────
  getUsers(params = {}) {
    const qs = new URLSearchParams(params).toString();
    return this.get(`/users/index.php${qs ? '?' + qs : ''}`);
  },
  getUser(id)                           { return this.get(`/users/show.php?id=${id}`); },
  deleteUser(id)                        { return this.del('/users/index.php', { id }); },

  // ── Stats ─────────────────────────────────────────────────────────────
  getStats()                            { return this.get('/stats/index.php'); },
};

// ── Toast helper ──────────────────────────────────────────────────────────
function showToast(msg, type = 'success', duration = 3000) {
  let container = document.querySelector('.toast-container');
  if (!container) {
    container = document.createElement('div');
    container.className = 'toast-container';
    document.body.appendChild(container);
  }
  const icons = { success: '✅', error: '❌', info: 'ℹ️' };
  const toast = document.createElement('div');
  toast.className = `toast ${type}`;
  toast.innerHTML = `<span>${icons[type] || ''}</span> ${msg}`;
  container.appendChild(toast);
  setTimeout(() => toast.remove(), duration);
}

// ── Format helpers ─────────────────────────────────────────────────────────
function formatPrice(n) {
  return Number(n).toFixed(3).replace(/\B(?=(\d{3})+(?!\d))/g, ' ') + ' TND';
}

function formatDate(dateStr) {
  if (!dateStr) return '—';
  return new Date(dateStr).toLocaleDateString('fr-TN', {
    day: '2-digit', month: 'short', year: 'numeric',
    hour: '2-digit', minute: '2-digit',
  });
}

const STATUS_LABELS = {
  en_attente:     { label: 'En attente',     cls: 'status-pending'    },
  confirmee:      { label: 'Confirmée',       cls: 'status-confirmed'  },
  en_preparation: { label: 'En préparation', cls: 'status-preparing'  },
  en_livraison:   { label: 'En livraison',   cls: 'status-delivering' },
  livree:         { label: 'Livrée',          cls: 'status-delivered'  },
  annulee:        { label: 'Annulée',         cls: 'status-cancelled'  },
};

function statusBadge(status) {
  const info = STATUS_LABELS[status] || { label: status, cls: '' };
  return `<span class="badge ${info.cls}">${info.label}</span>`;
}

function imgOrPlaceholder(img, type = 'restaurant') {
  const placeholders = {
    restaurant: 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?w=600&q=80',
    food:       'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=400&q=80',
  };
  return img ? `/food-marketplace/uploads/${img}` : (placeholders[type] || placeholders.food);
}
