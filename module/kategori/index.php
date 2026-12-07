<h2>Daftar Kategori</h2>
<?php
$e = fn($v) => htmlspecialchars((string)$v, ENT_QUOTES, "UTF-8");

if (!empty($_SESSION["flash"])) {
    echo '<p class="ok">' . $e($_SESSION["flash"]) . '</p>';
    unset($_SESSION["flash"]);
}

$rows = [];
try {
    $db = new Database();
    $rows = $db->getKategori();
} catch (Throwable $ex) {
    error_log($ex->getMessage());
    echo '<p class="err">Gagal membaca data kategori.</p>';
}
?>
<a href="/lab10_php_oop/kategori/tambah">Tambah Kategori</a>
<br><br>
<table class="data">
    <tr><th>No</th><th>Nama</th><th>Aksi</th></tr>
    <?php if (!$rows): ?>
        <tr><td colspan="3">Belum ada data.</td></tr>
    <?php endif; ?>
    <?php foreach ($rows as $i => $r): ?>
    <tr>
        <td><?= $i + 1 ?></td>
        <td><?= $e($r["nama"]) ?></td>
        <td>
            <a href="/lab10_php_oop/kategori/ubah?id=<?= (int)$r["id"] ?>">Ubah</a>
            <form method="post" action="/lab10_php_oop/kategori/hapus" style="display:inline"
                  onsubmit="return confirm('Hapus kategori ini?')">
                <input type="hidden" name="id" value="<?= (int)$r["id"] ?>">
                <button type="submit">Hapus</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
