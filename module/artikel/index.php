<h2>Daftar Artikel</h2>
<?php
$e = fn($v) => htmlspecialchars((string)$v, ENT_QUOTES, "UTF-8");

if (!empty($_SESSION["flash"])) {
    echo '<p class="ok">' . $e($_SESSION["flash"]) . '</p>';
    unset($_SESSION["flash"]);
}

$rows = [];
try {
    $db = new Database();
    $rows = $db->getArtikel();
} catch (Throwable $ex) {
    error_log($ex->getMessage());
    echo '<p class="err">Gagal membaca data artikel.</p>';
}
?>
<?php $login = Auth::check(); ?>
<?php if ($login): ?>
<a href="/lab10_php_oop/artikel/tambah">Tambah Artikel</a>
<br><br>
<?php endif; ?>
<table class="data">
    <tr><th>No</th><th>Judul</th><th>Kategori</th><th>Status</th><th>Tag</th><?php if ($login): ?><th>Aksi</th><?php endif; ?></tr>
    <?php if (!$rows): ?>
        <tr><td colspan="<?= $login ? 6 : 5 ?>">Belum ada data.</td></tr>
    <?php endif; ?>
    <?php foreach ($rows as $i => $r): ?>
    <tr>
        <td><?= $i + 1 ?></td>
        <td><?= $e($r["judul"]) ?></td>
        <td><?= $e($r["kategori"] ?? "-") ?></td>
        <td><?= $e($r["status"]) ?></td>
        <td><?= $e($r["tag"]) ?></td>
        <?php if ($login): ?><td>
            <a href="/lab10_php_oop/artikel/ubah?id=<?= (int)$r["id"] ?>">Ubah</a>
            <form method="post" action="/lab10_php_oop/artikel/hapus" style="display:inline"
                  onsubmit="return confirm('Hapus artikel ini?')">
                <input type="hidden" name="id" value="<?= (int)$r["id"] ?>">
                <button type="submit">Hapus</button>
            </form>
        </td><?php endif; ?>
    </tr>
    <?php endforeach; ?>
</table>
