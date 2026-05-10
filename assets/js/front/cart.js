// ============================================================
// front/cart.js — Cart state management & drawer
// ============================================================
const CART_KEY = 'fm_cart';

function getCart() {
  try { return JSON.parse(localStorage.getItem(CART_KEY)) || { restaurant_id:null, items:[] }; }
  catch { return { restaurant_id:null, items:[] }; }
}

function saveCart(cart) { localStorage.setItem(CART_KEY, JSON.stringify(cart)); updateCartUI(); }

function addToCart(plat) {
  const cart = getCart();
  if (cart.restaurant_id && cart.restaurant_id !== plat.restaurant_id) {
    if (!confirm('Votre panier contient des articles d\'un autre restaurant. Vider le panier et continuer ?')) return;
    cart.items = []; cart.restaurant_id = null;
  }
  cart.restaurant_id = plat.restaurant_id;
  const existing = cart.items.find(i => i.id === plat.id);
  if (existing) existing.quantite++;
  else cart.items.push({ ...plat, quantite:1 });
  saveCart(cart);
  toast(`${plat.nom} ajouté au panier`, 'success');
  openCart();
}

function removeFromCart(id) {
  const cart = getCart();
  cart.items = cart.items.filter(i => i.id !== id);
  if (!cart.items.length) cart.restaurant_id = null;
  saveCart(cart);
}

function updateQty(id, delta) {
  const cart = getCart();
  const item = cart.items.find(i => i.id === id);
  if (!item) return;
  item.quantite = Math.max(0, item.quantite + delta);
  if (item.quantite === 0) cart.items = cart.items.filter(i => i.id !== id);
  if (!cart.items.length) cart.restaurant_id = null;
  saveCart(cart);
}

function cartTotal(cart) { return cart.items.reduce((s,i) => s + i.prix*i.quantite, 0); }
function cartCount(cart) { return cart.items.reduce((s,i) => s + i.quantite, 0); }

function updateCartUI() {
  const cart  = getCart();
  const count = cartCount(cart);
  const countEl = document.getElementById('cart-count');
  if (countEl) countEl.textContent = count;
  renderCartDrawer();
}

function renderCartDrawer() {
  const cart    = getCart();
  const itemsEl = document.getElementById('cart-items');
  if (!itemsEl) return;

  if (!cart.items.length) {
    itemsEl.innerHTML = '<div class="cart-empty"><div class="icon">🛒</div><p>Votre panier est vide</p></div>';
    document.getElementById('cart-subtotal').textContent = formatPrice(0);
    document.getElementById('cart-total').textContent   = formatPrice(0);
    const btn = document.getElementById('cart-checkout-btn');
    if (btn) btn.disabled = true;
    return;
  }

  itemsEl.innerHTML = cart.items.map(item => `
    <div class="cart-item">
      <div class="cart-item-img">
        ${item.image ? `<img src="/${item.image}" alt="${item.nom}">` : '🍽'}
      </div>
      <div class="cart-item-info">
        <h4>${item.nom}</h4>
        <span class="price">${formatPrice(item.prix)}</span>
        <div class="cart-item-controls">
          <button class="qty-btn" onclick="updateQty(${item.id},-1)">−</button>
          <span class="qty-num">${item.quantite}</span>
          <button class="qty-btn" onclick="updateQty(${item.id},1)">+</button>
        </div>
      </div>
      <button class="cart-item-remove" onclick="removeFromCart(${item.id})" title="Supprimer">✕</button>
    </div>
  `).join('');

  const total = cartTotal(cart);
  const frais = 2.500;
  document.getElementById('cart-subtotal').textContent = formatPrice(total);
  document.getElementById('cart-total').textContent   = formatPrice(total + frais);
  const btn = document.getElementById('cart-checkout-btn');
  if (btn) btn.disabled = false;
}

function openCart()  { document.getElementById('cart-drawer')?.classList.add('open'); document.getElementById('cart-overlay')?.classList.add('open'); }
function closeCart() { document.getElementById('cart-drawer')?.classList.remove('open'); document.getElementById('cart-overlay')?.classList.remove('open'); }

document.getElementById('cart-overlay')?.addEventListener('click', closeCart);
updateCartUI();
