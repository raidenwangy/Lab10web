<h2>Tambah Kategori</h2>
<?php
$errors = [];
$pesan = "";
$form = new Form("", "Simpan");
$form->addField("nama", "Nama Kategori", "text", [], ["required" => true]);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST["nama"] ?? "");
    if ($nama === "") $errors["nama"] = "Nama kategori wajib diisi.";
    elseif (mb_strlen($nama) > 100) $errors["nama"] = "Maksimal 100 karakter.";

    if (!$errors) {
        try {
            $db = new Database();
            if ($db->insertKategori($nama)) {
                $_SESSION["flash"] = "Kategori berhasil ditambahkan.";
                header("Location: /lab10_php_oop/kategori/index");
                exit;
            }
            $pesan = "Kategori gagal disimpan (nama mungkin sudah ada).";
        } catch (Throwable $ex) {
            error_log($ex->getMessage());
            $pesan = "Terjadi kesalahan saat menyimpan data.";
        }
    }
    $form->setValues(["nama" => $nama]);
    $form->setErrors($errors);
}
?>
<?php if ($pesan): ?><p class="err"><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p><?php endif; ?>
<?php $form->displayForm(); ?>
