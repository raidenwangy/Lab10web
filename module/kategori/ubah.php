<h2>Ubah Kategori</h2>
<?php
$id = (int)($_GET["id"] ?? 0);
$errors = [];
$pesan = "";
$kat = null;

try {
    $db = new Database();
    $kat = $db->getKategoriById($id);
} catch (Throwable $ex) {
    error_log($ex->getMessage());
    $pesan = "Gagal terhubung ke database.";
}

if (!$kat) {
    echo '<p class="err">' . ($pesan ?: "Kategori tidak ditemukan.") . '</p>';
    echo '<a href="/lab10_php_oop/kategori/index">Kembali</a>';
    return;
}

$form = new Form("", "Simpan Perubahan");
$form->addField("nama", "Nama Kategori", "text", [], ["required" => true]);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST["nama"] ?? "");
    if ($nama === "") $errors["nama"] = "Nama kategori wajib diisi.";
    elseif (mb_strlen($nama) > 100) $errors["nama"] = "Maksimal 100 karakter.";

    if (!$errors) {
        if ($db->updateKategori($id, $nama)) {
            $_SESSION["flash"] = "Kategori berhasil diubah.";
            header("Location: /lab10_php_oop/kategori/index");
            exit;
        }
        $pesan = "Kategori gagal diubah (nama mungkin sudah ada).";
    }
    $form->setValues(["nama" => $nama]);
    $form->setErrors($errors);
} else {
    $form->setValues(["nama" => $kat["nama"]]);
}
?>
<?php if ($pesan): ?><p class="err"><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p><?php endif; ?>
<?php $form->displayForm(); ?>
<p><a href="/lab10_php_oop/kategori/index">Kembali</a></p>
