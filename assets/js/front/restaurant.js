// ============================================================
// front/restaurant.js — Restaurant detail + menu
// ============================================================
const restaurantId = new URLSearchParams(location.search).get('id');
let restaurantData = null;

async function loadRestaurant() {
  try {
    restaurantData = await apiFetch(`/api/restaurants/show.php?id=${restaurantId}`);
    renderHero();
    renderMenu();
  } catch(e) {
    document.getElementById('page-content').innerHTML = '<div class="empty-state"><div class="icon">⚠️</div><h3>Restaurant introuvable</h3></div>';
  }
}

function renderHero() {
  const r = restaurantData;
  document.title = r.nom + ' — Food Marketplace';
  document.getElementById('rest-name').textContent = r.nom;
  document.getElementById('rest-address').textContent = r.adresse;
  document.getElementById('rest-hours').textContent = r.horaires;
  document.getElementById('rest-rating').textContent = '★ ' + parseFloat(r.note_moyenne).toFixed(1);
  document.getElementById('rest-time').textContent = r.temps_livraison_estime + ' min';
  if (r.image) {
    document.getElementById('rest-img').innerHTML = `<img src="/${r.image}" alt="${r.nom}">`;
  }
}

function renderMenu() {
  const plats = restaurantData.plats;
  const categories = ['Entrées','Plats','Desserts','Boissons'];
  const tabsEl   = document.getElementById('menu-tabs');
  const menuEl   = document.getElementById('menu-sections');
  tabsEl.innerHTML = '';
  menuEl.innerHTML = '';

  categories.forEach((cat, idx) => {
    const catPlats = plats.filter(p => p.categorie === cat);
    if (!catPlats.length) return;

    const icons = { 'Entrées':'🥗', 'Plats':'🍽', 'Desserts':'🍰', 'Boissons':'🥤' };
    tabsEl.innerHTML += `<button class="menu-tab ${idx===0?'active':''}" onclick="scrollToCategory('cat-${cat}')">${icons[cat]||''} ${cat}</button>`;

    menuEl.innerHTML += `
      <div class="menu-category" id="cat-${cat}">
        <h2>${icons[cat]||''} ${cat}</h2>
        <div class="plats-grid">
          ${catPlats.map(p => `
            <div class="plat-card">
              <div class="plat-card-img">
                ${p.image ? `<img src="/${p.image}" alt="${p.nom}" loading="lazy">` : `<span>🍽</span>`}
              </div>
              <div class="plat-card-body">
                <h4>${p.nom}</h4>
                <p>${p.description||''}</p>
                <div class="plat-card-footer">
                  <span class="plat-price">${formatPrice(p.prix)}</span>
                  <button class="btn-add" onclick="addToCart(${JSON.stringify(p).replace(/"/g,'&quot;')})">+ Ajouter</button>
                </div>
              </div>
            </div>
          `).join('')}
        </div>
      </div>`;
  });
}

function scrollToCategory(id) {
  document.getElementById(id)?.scrollIntoView({ behavior:'smooth', block:'start' });
}

loadRestaurant();
