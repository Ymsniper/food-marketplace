<?php
$pageTitle = 'Connexion — FoodMarket';
require_once __DIR__ . '/../includes/header-front.php';
if (isLoggedIn()) { header('Location: /front-office/index.php'); exit; }
?>
<div style="max-width:460px;margin:80px auto;padding:0 24px">
  <div class="card">
    <div class="card-body">
      <h1 style="font-family:'Playfair Display',serif;font-size:1.8rem;margin-bottom:8px">Connexion</h1>
      <p style="color:#888;margin-bottom:28px;font-size:.9rem">Accédez à votre compte FoodMarket</p>
      <div class="form-group"><label class="form-label">Email</label><input type="email" id="email" class="form-control" placeholder="votre@email.tn"></div>
      <div class="form-group"><label class="form-label">Mot de passe</label><input type="password" id="password" class="form-control" placeholder="••••••••"></div>
      <button class="btn btn-primary btn-block btn-lg" style="margin-top:8px" onclick="doLogin()">Se connecter</button>
      <p style="text-align:center;margin-top:20px;font-size:.875rem;color:#888">Pas encore de compte ? <a href="/front-office/register.php">S'inscrire</a></p>
    </div>
  </div>
</div>
<script>
async function doLogin() {
  try {
    const data = await apiFetch('/api/auth/login.php', { method:'POST', body:{ email:document.getElementById('email').value, password:document.getElementById('password').value } });
    toast('Bienvenue ' + data.user.nom + ' !', 'success');
    setTimeout(() => window.location = data.user.role==='admin' ? '/back-office/index.php' : '/front-office/index.php', 800);
  } catch(e) { toast(e.message,'error'); }
}
document.addEventListener('keydown', e => { if(e.key==='Enter') doLogin(); });
</script>
<?php require_once __DIR__ . '/../includes/footer-front.php'; ?>
