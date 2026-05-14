        </main><!-- end .page-content -->
    </div><!-- end .main-content -->
</div><!-- end .app-layout -->

<!-- Toast Container -->
<div id="toast-container"></div>

<!-- Main JS -->
<script src="<?= getAssetUrl('js/app.js') ?>"></script>
<?php if (!empty($extraJs)): ?>
<script><?= $extraJs ?></script>
<?php endif; ?>
</body>
</html>
