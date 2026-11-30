<?php
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
if (!$id) {
    echo '<section class="panel"><h2>ID artikel tidak valid.</h2><a href="/Lab10Web/artikel/index">Kembali</a></section>';
    return;
}

$db = new Database();
$artikel = $db->getArticle($id);
if (!$artikel) {
    echo '<section class="panel"><h2>Artikel tidak ditemukan.</h2><a href="/Lab10Web/artikel/index">Kembali</a></section>';
    return;
}

$pesan = "";
$judul = trim($_POST["judul"] ?? $artikel["judul"]);
$kategori = $_POST["kategori"] ?? $artikel["kategori"];
$isi = trim($_POST["isi"] ?? $artikel["isi"]);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if ($judul === "" || $isi === "") {
        $pesan = "Judul dan isi artikel wajib diisi.";
    } else {
        try {
            $db->updateArticle($id, $judul, $kategori, $isi);
            $_SESSION["flash"] = "Artikel berhasil diperbarui.";
            header("Location: /Lab10Web/artikel/index");
            exit;
        } catch (Throwable $e) {
            $pesan = $e->getMessage();
        }
    }
}

$form = new Form("", "Simpan Perubahan");
$form->addField("judul", "Judul Artikel", "text", [], $judul, true);
$form->addField("kategori", "Kategori", "select", [
    "Teknologi" => "Teknologi",
    "Pendidikan" => "Pendidikan",
    "Hiburan" => "Hiburan",
    "Lainnya" => "Lainnya"
], $kategori, true);
$form->addField("isi", "Isi Artikel", "textarea", [], $isi, true);
?>
<section class="page-heading"><div><p class="eyebrow">PERBARUI KONTEN</p><h1>Ubah Artikel</h1><p>Edit artikel yang sudah tersimpan.</p></div></section>
<section class="panel form-panel">
    <?php if ($pesan): ?><div class="notice error"><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></div><?php endif; ?>
    <?php $form->displayForm(); ?>
    <a class="back-link" href="/Lab10Web/artikel/index">← Kembali ke daftar artikel</a>
</section>
