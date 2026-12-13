<footer class="site-footer">
    <div class="container footer-grid">
        <div><b class="footer-brand">NAMA PERUSAHAAN</b>
            <p>Mitra terpercaya untuk menghadirkan produk dan layanan berkualitas dengan profesionalisme dan inovasi.</p>
        </div>
        <div>
            <h3>Navigasi</h3>
            <div class="footer-links"><a href="<?= base_url('') ?>">Home</a><a href="<?= base_url('tentang-kami') ?>">Tentang Kami</a><a href="<?= base_url('produk-layanan') ?>">Produk &amp; Layanan</a><a href="<?= base_url('blog') ?>">Blog</a><a href="<?= base_url('gallery') ?>">Gallery</a><a href="<?= base_url('kontak') ?>">Kontak</a></div>
        </div>
        <div>
            <h3>Hubungi Kami</h3>
            <p><?= setting('email') ?><br><?= setting('telepon') ?><br><?= setting('alamat') ?></p>
        </div>
    </div>
    <div class="footer-bottom">© <?= date('Y') ?> <?= setting('nama_organisasi') ?>. Hak Cipta Dilindungi.</div>
</footer>