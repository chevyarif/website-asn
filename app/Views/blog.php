<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'Blog') ?> | Nama Perusahaan</title>
    <link rel="stylesheet" href="<?= base_url('assets/style.css') ?>">
</head>

<body>
    <?php include __DIR__ . '/layout/header.php'; ?>
    <main>
        <section class="page-banner">
            <div class="container">
                <span class="eyebrow light">INFORMASI &amp; ARTIKEL</span>
                <h1>Blog</h1>
                <p>Informasi terbaru, tips, dan panduan seputar produk dan layanan kami.</p>
            </div>
        </section>

        <section class="container section">
            <div class="blog-layout">
                <div class="blog-main">
                    <?php if ($q !== '' || $kategoriAktif !== null): ?>
                        <div class="blog-filter-note">
                            Menampilkan artikel
                            <?php if ($kategoriAktif !== null): ?>
                                pada kategori <b><?= esc($kategoriAktif['nama']) ?></b>
                            <?php endif; ?>
                            <?php if ($q !== ''): ?>
                                dengan kata kunci <b>&ldquo;<?= esc($q) ?>&rdquo;</b>
                            <?php endif; ?>.
                            <a class="link" href="<?= base_url('blog') ?>">Reset filter</a>
                        </div>
                    <?php endif; ?>

                    <?php if ($featured !== null): ?>
                        <?php $featuredUrl = base_url('blog/' . $featured['slug']); ?>
                        <article class="featured-post">
                            <a class="featured-image" href="<?= $featuredUrl ?>">
                                <img src="<?= artikel_gambar_url($featured['gambar'] ?? null) ?>" alt="<?= esc($featured['judul']) ?>">
                            </a>
                            <div class="featured-content">
                                <span class="blog-category"><?= esc($kategoriNama[(int) $featured['kategori_id']] ?? 'Umum') ?></span>
                                <h2><a href="<?= $featuredUrl ?>"><?= esc($featured['judul']) ?></a></h2>
                                <div class="post-meta">
                                    <span><?= artikel_tanggal(!empty($featured['published_at']) ? $featured['published_at'] : ($featured['created_at'] ?? null)) ?></span>
                                    <span><?= esc($featured['penulis'] ?? 'Admin') ?></span>
                                </div>
                                <p><?= esc(artikel_ringkasan($featured, 220)) ?></p>
                                <a class="btn" href="<?= $featuredUrl ?>">Baca Selengkapnya</a>
                            </div>
                        </article>
                    <?php endif; ?>

                    <?php if (!empty($artikel)): ?>
                        <div class="blog-grid">
                            <?php foreach ($artikel as $item): ?>
                                <?php $itemUrl = base_url('blog/' . $item['slug']); ?>
                                <article class="post-card">
                                    <a class="post-image" href="<?= $itemUrl ?>">
                                        <img src="<?= artikel_gambar_url($item['gambar'] ?? null) ?>" alt="<?= esc($item['judul']) ?>">
                                    </a>
                                    <div class="post-content">
                                        <span class="blog-category"><?= esc($kategoriNama[(int) $item['kategori_id']] ?? 'Umum') ?></span>
                                        <h3><a href="<?= $itemUrl ?>"><?= esc($item['judul']) ?></a></h3>
                                        <div class="post-meta">
                                            <span><?= artikel_tanggal(!empty($item['published_at']) ? $item['published_at'] : ($item['created_at'] ?? null)) ?></span>
                                            <span><?= esc($item['penulis'] ?? 'Admin') ?></span>
                                        </div>
                                        <p><?= esc(artikel_ringkasan($item)) ?></p>
                                        <a class="link" href="<?= $itemUrl ?>">Baca artikel &rarr;</a>
                                    </div>
                                </article>
                            <?php endforeach; ?>
                        </div>
                    <?php elseif ($featured === null): ?>
                        <div class="blog-empty">
                            <h2>Belum ada artikel</h2>
                            <p>Artikel yang Anda cari belum tersedia. Silakan coba kata kunci atau kategori lain.</p>
                            <a class="btn" href="<?= base_url('blog') ?>">Lihat Semua Artikel</a>
                        </div>
                    <?php endif; ?>

                    <?php if ($pager !== null && $pager->getPageCount() > 1): ?>
                        <?php
                        $pageUrl = static function (int $page) use ($queryParams): string {
                            return base_url('blog') . '?' . http_build_query(array_merge($queryParams, ['page' => $page]));
                        };
                        $currentPage = $pager->getCurrentPage();
                        ?>
                        <nav class="blog-pagination" aria-label="Navigasi halaman blog">
                            <?php if ($currentPage > 1): ?>
                                <a href="<?= $pageUrl($currentPage - 1) ?>">&larr; Sebelumnya</a>
                            <?php endif; ?>

                            <?php for ($i = 1; $i <= $pager->getPageCount(); $i++): ?>
                                <a class="<?= $i === $currentPage ? 'active' : '' ?>" href="<?= $pageUrl($i) ?>"><?= $i ?></a>
                            <?php endfor; ?>

                            <?php if ($currentPage < $pager->getPageCount()): ?>
                                <a href="<?= $pageUrl($currentPage + 1) ?>">Selanjutnya &rarr;</a>
                            <?php endif; ?>
                        </nav>
                    <?php endif; ?>
                </div>

                <aside class="blog-sidebar">
                    <div class="widget">
                        <h3>Cari Artikel</h3>
                        <form class="search-form" action="<?= base_url('blog') ?>" method="get">
                            <?php if ($kategoriAktif !== null): ?>
                                <input type="hidden" name="kategori" value="<?= esc($kategoriAktif['slug']) ?>">
                            <?php endif; ?>
                            <input type="search" name="q" value="<?= esc($q) ?>" placeholder="Ketik kata kunci...">
                            <button type="submit">Cari</button>
                        </form>
                    </div>

                    <div class="widget">
                        <h3>Kategori</h3>
                        <ul class="blog-categories">
                            <li>
                                <a class="<?= $kategoriAktif === null ? 'active' : '' ?>" href="<?= base_url('blog') ?>">
                                    Semua Artikel <span><?= array_sum($kategoriCounts) ?></span>
                                </a>
                            </li>
                            <?php foreach ($kategoriList as $kategori): ?>
                                <li>
                                    <a class="<?= $kategoriAktif !== null && (int) $kategoriAktif['id'] === (int) $kategori['id'] ? 'active' : '' ?>" href="<?= base_url('blog?kategori=' . urlencode($kategori['slug'])) ?>">
                                        <?= esc($kategori['nama']) ?> <span><?= (int) ($kategoriCounts[(int) $kategori['id']] ?? 0) ?></span>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>

                    <div class="widget">
                        <h3>Artikel Terbaru</h3>
                        <?php if (!empty($recent)): ?>
                            <?php foreach ($recent as $recentItem): ?>
                                <a class="recent-post" href="<?= base_url('blog/' . $recentItem['slug']) ?>">
                                    <img src="<?= artikel_gambar_url($recentItem['gambar'] ?? null) ?>" alt="<?= esc($recentItem['judul']) ?>">
                                    <span>
                                        <b><?= esc($recentItem['judul']) ?></b>
                                        <small><?= artikel_tanggal(!empty($recentItem['published_at']) ? $recentItem['published_at'] : ($recentItem['created_at'] ?? null)) ?></small>
                                    </span>
                                </a>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p>Belum ada artikel.</p>
                        <?php endif; ?>
                    </div>
                </aside>
            </div>
        </section>
    </main>
    <?php include __DIR__ . '/layout/footer.php'; ?>
</body>

</html>


