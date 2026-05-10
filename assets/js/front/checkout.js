// ============================================================
// front/checkout.js — Checkout page logic
// ============================================================
let selectedPayment = 'livraison';

function initCheckout() {
  const cart = getCart();
  if (!cart.items.length) { window.location='/front-office/index.php'; return; }
  renderSummary(cart);
}

function renderSummary(cart) {
  const wrap = document.getElementById('summary-items');
  const frais = 2.500;
  const sub   = cart.items.reduce((s,i) => s + i.prix * i.quantite, 0);
  wrap.innerHTML = cart.items.map(i =>
    `<div class="summary-item">
      <span class="item-name">${i.nom} × ${i.quantite}</span>
      <span class="item-price">${formatPrice(i.prix * i.quantite)}</span>
    </div>`
  ).join('') +
  `<div class="summary-divider"></div>
   <div class="summary-item"><span>Sous-total</span><span>${formatPrice(sub)}</span></div>
   <div class="summary-item"><span>Frais de livraison</span><span>${formatPrice(frais)}</span></div>`;
  document.getElementById('summary-total').textContent = formatPrice(sub + frais);
}

function selectPayment(method) {
  selectedPayment = method;
  document.querySelectorAll('.payment-method').forEach(el => {
    el.classList.toggle('active', el.dataset.method === method);
  });
}

function switchTab(tab) {
  document.querySelectorAll('.auth-tab').forEach(t => t.classList.toggle('active', t.dataset.tab === tab));
  document.querySelectorAll('.auth-form').forEach(f => f.style.display = f.id === tab+'-form' ? 'block' : 'none');
}

async function submitOrder() {
  const cart    = getCart();
  const adresse = document.getElementById('delivery-address')?.value.trim();
  if (!adresse) { toast('Veuillez saisir une adresse de livraison', 'error'); return; }

  const btn = document.getElementById('confirm-btn');
  btn.disabled = true; btn.textContent = 'Traitement…';

  try {
    const res = await apiFetch('/api/commandes/store.php', {
      method: 'POST',
      body: {
        restaurant_id:     cart.restaurant_id,
        adresse_livraison: adresse,
        mode_paiement:     selectedPayment,
        items:             cart.items.map(i => ({ plat_id:i.id, quantite:i.quantite }))
      }
    });
    localStorage.removeItem('fm_cart');
    toast('Commande confirmée ! 🎉', 'success');
    setTimeout(() => window.location = '/front-office/orders.php', 1500);
  } catch(e) {
    toast(e.message, 'error');
    btn.disabled = false; btn.textContent = 'Confirmer la commande';
  }
}

initCheckout();
