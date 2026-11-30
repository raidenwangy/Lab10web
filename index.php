<?php
try {
    $db = new Database();
    $artikels = $db->getAllArticles();
} catch (Throwable $e) {
    $artikels = [];
    $error = $e->getMessage();
}
?>
<section class="page-heading">
    <div><p class="eyebrow">MODUL ARTIKEL</p><h1>Daftar Artikel</h1><p>Kelola artikel melalui aplikasi modular PHP OOP.</p></div>
    <a class="button" href="/Lab10Web/artikel/tambah">+ Tambah Artikel</a>
</section>

<?php if (!empty($_SESSION["flash"])): ?>
    <div class="notice"><?= htmlspecialchars($_SESSION["flash"], ENT_QUOTES, "UTF-8") ?></div>
    <?php unset($_SESSION["flash"]); ?>
<?php endif; ?>

<?php if (isset($error)): ?>
    <div class="notice error"><?= htmlspecialchars($error, ENT_QUOTES, "UTF-8") ?></div>
<?php elseif (!$artikels): ?>
    <section class="panel empty"><h2>Belum ada artikel</h2><p>Tambahkan artikel pertama untuk mulai mencoba CRUD.</p></section>
<?php else: ?>
    <section class="article-grid">
    <?php foreach ($artikels as $artikel): ?>
        <article class="panel article-card">
            <span class="tag"><?= htmlspecialchars($artikel["kategori"], ENT_QUOTES, "UTF-8") ?></span>
            <h2><?= htmlspecialchars($artikel["judul"], ENT_QUOTES, "UTF-8") ?></h2>
            <p><?= nl2br(htmlspecialchars($artikel["isi"], ENT_QUOTES, "UTF-8")) ?></p>
            <div class="actions">
                <a href="/Lab10Web/artikel/ubah?id=<?= (int)$artikel["id"] ?>">Ubah</a>
                <a class="danger" href="/Lab10Web/artikel/hapus?id=<?= (int)$artikel["id"] ?>" onclick="return confirm('Yakin ingin menghapus artikel ini?')">Hapus</a>
            </div>
        </article>
    <?php endforeach; ?>
    </section>
<?php endif; ?>
