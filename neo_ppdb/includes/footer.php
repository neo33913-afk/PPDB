    </main>

<footer class="site-footer">
    <div class="container footer-inner">
        <div>
            <strong><?= e(NAMA_SEKOLAH) ?></strong>
            <p>Penerimaan Peserta Didik Baru Tahun Ajaran <?= e(TAHUN_AJARAN) ?></p>
        </div>
        <p class="footer-hak">&copy; <?= e(date('Y')) ?> <?= e(NAMA_SEKOLAH) ?>. Seluruh hak dilindungi.</p>
    </div>
</footer>

<script src="<?= e(BASE_URL) ?>/assets/js/main.js" defer></script>
<?php foreach (($js_tambahan ?? []) as $berkas_js): ?>
<script src="<?= e(BASE_URL) ?>/assets/js/<?= e($berkas_js) ?>" defer></script>
<?php endforeach; ?>
</body>
</html>
