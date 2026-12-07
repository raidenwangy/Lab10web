<h2>Ubah Artikel</h2>
<?php
require_once __DIR__ . "/_form.php";

$id = (int)($_GET["id"] ?? 0);
$errors = [];
$pesan = "";
$artikel = null;
$kategori = [];

try {
    $db = new Database();
    $kategori = $db->getKategori();
    $artikel = $db->getArtikelById($id);
} catch (Throwable $ex) {
    error_log($ex->getMessage());
    $pesan = "Gagal terhubung ke database.";
}

if (!$artikel) {
    echo '<p class="err">' . ($pesan ?: "Artikel tidak ditemukan.") . '</p>';
    echo '<a href="/lab10_php_oop/artikel/index">Kembali</a>';
    return;
}

$form = buatFormArtikel($kategori, "Simpan Perubahan");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    [$data, $errors] = validasiArtikel($_POST, $kategori);
    if (!$errors) {
        $ok = $db->updateArtikel(
            $id, $data["judul"], (int)$data["kategori_id"], $data["status"],
            implode(",", $data["tag"]), $data["isi"]
        );
        if ($ok) {
            $_SESSION["flash"] = "Artikel berhasil diubah.";
            header("Location: /lab10_php_oop/artikel/index");
            exit;
        }
        $pesan = "Artikel gagal diubah.";
    }
    $form->setValues($data);
    $form->setErrors($errors);
} else {
    $form->setValues([
        "judul"       => $artikel["judul"],
        "kategori_id" => (string)$artikel["kategori_id"],
        "status"      => $artikel["status"],
        "tag"         => $artikel["tag"] === "" ? [] : explode(",", $artikel["tag"]),
        "isi"         => $artikel["isi"]
    ]);
}
?>
<?php if ($pesan): ?><p class="err"><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p><?php endif; ?>
<?php $form->displayForm(); ?>
<p><a href="/lab10_php_oop/artikel/index">Kembali</a></p>
