// ============================================================
// front/home.js — Home page: restaurant listing, search, filters
// ============================================================
const CUISINES = ['Tunisienne','Italienne','Américaine','Japonaise','Française','Orientale','Asiatique','Mexicaine'];
let currentFilter = '', currentSearch = '', currentPage = 1;

async function loadRestaurants() {
  const grid = document.getElementById('restaurants-grid');
  grid.innerHTML = '<div class="loader"><div class="spinner"></div></div>';
  const params = new URLSearchParams({ page: currentPage });
  if (currentSearch) params.set('search', currentSearch);
  if (currentFilter) params.set('type', currentFilter);
  try {
    const data = await apiFetch(`/api/restaurants/index.php?${params}`);
    renderRestaurants(data.data, data.pagination);
  } catch (e) {
    grid.innerHTML = `<div class="empty-state"><div class="icon">⚠️</div><h3>Erreur de chargement</h3><p>${e.message}</p></div>`;
  }
}

function renderRestaurants(list, pg) {
  const grid = document.getElementById('restaurants-grid');
  if (!list.length) {
    grid.innerHTML = '<div class="empty-state" style="grid-column:1/-1"><div class="icon">🍽</div><h3>Aucun restaurant trouvé</h3><p>Essayez avec d\'autres filtres</p></div>';
    return;
  }
  grid.innerHTML = list.map(r => `
    <div class="restaurant-card" onclick="window.location='/front-office/restaurant.php?id=${r.id}'">
      <div class="restaurant-card-img">
        ${r.image ? `<img src="/${r.image}" alt="${r.nom}" loading="lazy">` : `<span class="placeholder-icon">🍽</span>`}
        ${r.is_active ? '<span class="badge-active">Ouvert</span>' : ''}
      </div>
      <div class="restaurant-card-body">
        <span class="cuisine-tag">${r.type_cuisine}</span>
        <h3>${r.nom}</h3>
        <div class="restaurant-meta">
          <span class="star-rating">★ ${parseFloat(r.note_moyenne).toFixed(1)}</span>
          <span>🕐 ${r.temps_livraison_estime} min</span>
          <span>📍 ${r.adresse.split(',')[0]}</span>
        </div>
      </div>
    </div>
  `).join('');

  // Pagination
  const pgEl = document.getElementById('pagination');
  if (pg.total_pages <= 1) { pgEl.innerHTML = ''; return; }
  let html = '';
  for (let i = 1; i <= pg.total_pages; i++) {
    html += `<button class="page-btn ${i===pg.current_page?'active':''}" onclick="changePage(${i})">${i}</button>`;
  }
  pgEl.innerHTML = html;
}

function changePage(p) { currentPage = p; loadRestaurants(); window.scrollTo({top:0,behavior:'smooth'}); }

function buildFilters() {
  const wrap = document.getElementById('cuisine-filters');
  wrap.innerHTML = `<button class="filter-chip active" data-cuisine="" onclick="filterCuisine(this,'')">Tous</button>` +
    CUISINES.map(c => `<button class="filter-chip" data-cuisine="${c}" onclick="filterCuisine(this,'${c}')">${c}</button>`).join('');
}

function filterCuisine(el, cuisine) {
  document.querySelectorAll('.filter-chip').forEach(c => c.classList.remove('active'));
  el.classList.add('active');
  currentFilter = cuisine; currentPage = 1; loadRestaurants();
}

document.getElementById('search-btn')?.addEventListener('click', () => {
  currentSearch = document.getElementById('search-input').value.trim();
  currentPage = 1; loadRestaurants();
});
document.getElementById('search-input')?.addEventListener('keydown', e => {
  if (e.key === 'Enter') document.getElementById('search-btn').click();
});

buildFilters();
loadRestaurants();
