<?php // includes/footer-front.php — Front-office footer + scripts ?>
<footer style="background:#1A1A2E;color:rgba(255,255,255,.5);padding:40px 0;margin-top:80px">
  <div class="container" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:16px">
    <div>
      <div style="font-family:'Playfair Display',serif;font-size:1.3rem;font-weight:800;color:#fff;margin-bottom:6px">FoodMarket</div>
      <div style="font-size:.82rem">La meilleure sélection de restaurants, livrés chez vous.</div>
    </div>
    <div style="font-size:.82rem">© <?= date('Y') ?> FoodMarket. Tous droits réservés.</div>
  </div>
</footer>
<div id="toast-container"></div>
<script src="/assets/js/main.js"></script>
<script src="/assets/js/front/cart.js"></script>
<?php foreach ($extraJs ?? [] as $js): ?>
<script src="<?= $js ?>"></script>
<?php endforeach; ?>
</body>
</html>
