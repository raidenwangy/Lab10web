<h2>Tambah Artikel</h2>
<?php
require_once __DIR__ . "/_form.php";

$errors = [];
$pesan = "";
$kategori = [];

try {
    $db = new Database();
    $kategori = $db->getKategori();
} catch (Throwable $ex) {
    error_log($ex->getMessage());
    $pesan = "Gagal terhubung ke database.";
}

$form = buatFormArtikel($kategori, "Simpan");

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($db)) {
    [$data, $errors] = validasiArtikel($_POST, $kategori);
    if (!$errors) {
        $ok = $db->insertArtikel(
            $data["judul"], (int)$data["kategori_id"], $data["status"],
            implode(",", $data["tag"]), $data["isi"]
        );
        if ($ok) {
            $_SESSION["flash"] = "Artikel berhasil ditambahkan.";
            header("Location: /lab10_php_oop/artikel/index");
            exit;
        }
        $pesan = "Artikel gagal disimpan.";
    }
    $form->setValues($data);       // data input tidak hilang
    $form->setErrors($errors);
}
?>
<?php if ($pesan): ?><p class="err"><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p><?php endif; ?>
<?php $form->displayForm(); ?>
