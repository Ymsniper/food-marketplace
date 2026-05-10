<?php
$pageTitle = 'Finaliser la commande — FoodMarket';
$extraCss  = ['/assets/css/front/checkout.css'];
$extraJs   = ['/assets/js/front/checkout.js'];
require_once __DIR__ . '/../includes/header-front.php';
$user = isLoggedIn() ? currentUser() : null;
?>
<div class="checkout-header">
  <h1 class="checkout-title">Finaliser la commande</h1>
</div>
<div class="checkout-page">
  <div>
    <?php if (!$user): ?>
    <div class="checkout-section">
      <h2>1. Identification</h2>
      <div class="auth-tabs">
        <button class="auth-tab active" data-tab="login" onclick="switchTab('login')">Se connecter</button>
        <button class="auth-tab" data-tab="register" onclick="switchTab('register')">Créer un compte</button>
      </div>
      <div id="login-form" class="auth-form">
        <div class="form-group"><label class="form-label">Email</label><input type="email" id="login-email" class="form-control"></div>
        <div class="form-group"><label class="form-label">Mot de passe</label><input type="password" id="login-password" class="form-control"></div>
        <button class="btn btn-primary btn-block" onclick="submitLogin()">Se connecter</button>
      </div>
      <div id="register-form" class="auth-form" style="display:none">
        <div class="grid-2" style="gap:16px">
          <div class="form-group"><label class="form-label">Nom complet</label><input type="text" id="reg-nom" class="form-control"></div>
          <div class="form-group"><label class="form-label">Téléphone</label><input type="tel" id="reg-tel" class="form-control"></div>
        </div>
        <div class="form-group"><label class="form-label">Email</label><input type="email" id="reg-email" class="form-control"></div>
        <div class="form-group"><label class="form-label">Mot de passe</label><input type="password" id="reg-password" class="form-control"></div>
        <div class="form-group"><label class="form-label">Adresse</label><input type="text" id="reg-adresse" class="form-control"></div>
        <button class="btn btn-primary btn-block" onclick="submitRegister()">Créer mon compte</button>
      </div>
    </div>
    <?php endif; ?>

    <div class="checkout-section">
      <h2><?= $user ? '1' : '2' ?>. Informations de livraison</h2>
      <div class="form-group">
        <label class="form-label">Adresse de livraison</label>
        <input type="text" id="delivery-address" class="form-control" value="<?= htmlspecialchars($user['adresse'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label class="form-label">Commentaire (facultatif)</label>
        <textarea class="form-control" id="delivery-comment" placeholder="Instructions spéciales…"></textarea>
      </div>
    </div>

    <div class="checkout-section">
      <h2><?= $user ? '2' : '3' ?>. Mode de paiement</h2>
      <div class="payment-methods">
        <div class="payment-method" data-method="carte" onclick="selectPayment('carte')">
          <div class="pm-icon">💳</div><div class="pm-label">Carte bancaire</div>
        </div>
        <div class="payment-method active" data-method="livraison" onclick="selectPayment('livraison')">
          <div class="pm-icon">💵</div><div class="pm-label">À la livraison</div>
        </div>
        <div class="payment-method" data-method="mobile_money" onclick="selectPayment('mobile_money')">
          <div class="pm-icon">📱</div><div class="pm-label">Mobile Money</div>
        </div>
      </div>
    </div>
  </div>

  <div class="order-summary">
    <h3>Récapitulatif</h3>
    <div id="summary-items"></div>
    <div class="summary-total"><span>Total final</span><span id="summary-total">—</span></div>
    <button id="confirm-btn" class="btn btn-primary btn-block btn-lg" onclick="submitOrder()">✅ Confirmer la commande</button>
    <a href="/front-office/index.php" style="display:block;text-align:center;margin-top:14px;font-size:.875rem;color:#888">← Continuer mes achats</a>
  </div>
</div>
<script>
async function submitLogin() {
  try {
    const data = await apiFetch('/api/auth/login.php', { method:'POST', body:{ email:document.getElementById('login-email').value, password:document.getElementById('login-password').value } });
    toast('Connexion réussie !','success'); setTimeout(()=>location.reload(),800);
  } catch(e) { toast(e.message,'error'); }
}
async function submitRegister() {
  try {
    await apiFetch('/api/auth/register.php', { method:'POST', body:{ nom:document.getElementById('reg-nom').value, email:document.getElementById('reg-email').value, telephone:document.getElementById('reg-tel').value, password:document.getElementById('reg-password').value, adresse:document.getElementById('reg-adresse').value } });
    toast('Compte créé !','success'); setTimeout(()=>location.reload(),800);
  } catch(e) { toast(e.message,'error'); }
}
</script>
<?php require_once __DIR__ . '/../includes/footer-front.php'; ?>
