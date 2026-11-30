<?php
$pesan = "";
$judul = trim($_POST["judul"] ?? "");
$kategori = $_POST["kategori"] ?? "Teknologi";
$isi = trim($_POST["isi"] ?? "");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if ($judul === "" || $isi === "") {
        $pesan = "Judul dan isi artikel wajib diisi.";
    } else {
        try {
            $db = new Database();
            $db->insertArticle($judul, $kategori, $isi);
            $_SESSION["flash"] = "Artikel berhasil ditambahkan.";
            header("Location: /Lab10Web/artikel/index");
            exit;
        } catch (Throwable $e) {
            $pesan = $e->getMessage();
        }
    }
}

$form = new Form("", "Simpan Artikel");
$form->addField("judul", "Judul Artikel", "text", [], $judul, true);
$form->addField("kategori", "Kategori", "select", [
    "Teknologi" => "Teknologi",
    "Pendidikan" => "Pendidikan",
    "Hiburan" => "Hiburan",
    "Lainnya" => "Lainnya"
], $kategori, true);
$form->addField("isi", "Isi Artikel", "textarea", [], $isi, true);
?>
<section class="page-heading"><div><p class="eyebrow">BUAT KONTEN</p><h1>Tambah Artikel</h1><p>Isi informasi artikel di bawah ini.</p></div></section>
<section class="panel form-panel">
    <?php if ($pesan): ?><div class="notice error"><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></div><?php endif; ?>
    <?php $form->displayForm(); ?>
    <a class="back-link" href="/Lab10Web/artikel/index">← Kembali ke daftar artikel</a>
</section>
