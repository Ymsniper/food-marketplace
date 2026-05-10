<?php
$pageTitle = 'Inscription — FoodMarket';
require_once __DIR__ . '/../includes/header-front.php';
if (isLoggedIn()) { header('Location: /front-office/index.php'); exit; }
?>
<div style="max-width:520px;margin:60px auto;padding:0 24px">
  <div class="card">
    <div class="card-body">
      <h1 style="font-family:'Playfair Display',serif;font-size:1.8rem;margin-bottom:8px">Créer un compte</h1>
      <p style="color:#888;margin-bottom:28px;font-size:.9rem">Rejoignez FoodMarket en quelques secondes</p>
      <div class="grid-2" style="gap:16px">
        <div class="form-group"><label class="form-label">Nom complet</label><input type="text" id="nom" class="form-control"></div>
        <div class="form-group"><label class="form-label">Téléphone</label><input type="tel" id="telephone" class="form-control"></div>
      </div>
      <div class="form-group"><label class="form-label">Email</label><input type="email" id="email" class="form-control"></div>
      <div class="form-group"><label class="form-label">Mot de passe</label><input type="password" id="password" class="form-control" placeholder="6 caractères minimum"></div>
      <div class="form-group"><label class="form-label">Adresse</label><input type="text" id="adresse" class="form-control"></div>
      <button class="btn btn-primary btn-block btn-lg" style="margin-top:8px" onclick="doRegister()">Créer mon compte</button>
      <p style="text-align:center;margin-top:20px;font-size:.875rem;color:#888">Déjà un compte ? <a href="/front-office/login.php">Se connecter</a></p>
    </div>
  </div>
</div>
<script>
async function doRegister() {
  try {
    await apiFetch('/api/auth/register.php', { method:'POST', body:{ nom:document.getElementById('nom').value, email:document.getElementById('email').value, telephone:document.getElementById('telephone').value, password:document.getElementById('password').value, adresse:document.getElementById('adresse').value } });
    toast('Compte créé avec succès !','success'); setTimeout(()=>window.location='/front-office/index.php',900);
  } catch(e) { toast(e.message,'error'); }
}
</script>
<?php require_once __DIR__ . '/../includes/footer-front.php'; ?>
