<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'Detail Blog') ?> | Nama Perusahaan</title>
    <link rel="stylesheet" href="<?= base_url('assets/style.css') ?>">
</head>

<body>
    <?php include __DIR__ . '/layout/header.php'; ?>
    <main>
        <section class="page-banner">
            <div class="container">
                <span class="eyebrow light"><?= esc(strtoupper($kategori['nama'] ?? 'ARTIKEL')) ?></span>
                <h1><?= esc($artikel['judul']) ?></h1>
                <p>
                    Ditulis oleh <?= esc($artikel['penulis'] ?? 'Admin') ?> &bull;
                    <?= artikel_tanggal(!empty($artikel['published_at']) ? $artikel['published_at'] : ($artikel['created_at'] ?? null)) ?>
                </p>
            </div>
        </section>

        <section class="container section">
            <div class="blog-detail-layout">
                <article class="blog-detail">
                    <img class="blog-detail-image" src="<?= artikel_gambar_url($artikel['gambar'] ?? null) ?>" alt="<?= esc($artikel['judul']) ?>">

                    <div class="blog-detail-meta post-meta">
                        <span class="blog-category"><?= esc($kategori['nama'] ?? 'Umum') ?></span>
                        <span><?= artikel_tanggal(!empty($artikel['published_at']) ? $artikel['published_at'] : ($artikel['created_at'] ?? null)) ?></span>
                        <span><?= esc($artikel['penulis'] ?? 'Admin') ?></span>
                    </div>

                    <div class="blog-detail-body">
                        <?php if (!empty($artikel['isi'])): ?>
                            <?= $artikel['isi'] ?>
                        <?php else: ?>
                            <p><?= esc($artikel['ringkasan'] ?? 'Artikel ini belum memiliki isi.') ?></p>
                        <?php endif; ?>
                    </div>

                    <a class="btn" href="<?= base_url('blog') ?>">&larr; Kembali ke Blog</a>
                </article>

                <aside class="blog-sidebar">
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
                            <p>Belum ada artikel lain.</p>
                        <?php endif; ?>
                    </div>

                    <div class="widget">
                        <h3>Kategori</h3>
                        <ul class="blog-categories">
                            <li><a href="<?= base_url('blog') ?>">Semua Artikel</a></li>
                            <?php foreach ($kategoriList as $kategoriItem): ?>
                                <li>
                                    <a class="<?= $kategori !== null && (int) $kategori['id'] === (int) $kategoriItem['id'] ? 'active' : '' ?>" href="<?= base_url('blog?kategori=' . urlencode($kategoriItem['slug'])) ?>"><?= esc($kategoriItem['nama']) ?></a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </aside>
            </div>
        </section>
    </main>
    <?php include __DIR__ . '/layout/footer.php'; ?>
</body>

</html>
