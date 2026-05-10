<?php // includes/footer-admin.php — Admin footer + scripts ?>
    </div><!-- /.adm-content -->
  </main>
</div><!-- /.adm-layout -->

<div id="adm-toast-container"></div>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script src="/assets/js/admin/main.js"></script>
<?php foreach ($extraJs ?? [] as $js): ?>
<script src="<?= $js ?>"></script>
<?php endforeach; ?>
</body>
</html>
