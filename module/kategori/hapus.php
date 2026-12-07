<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = (int)($_POST["id"] ?? 0);
    try {
        $db = new Database();
        $_SESSION["flash"] = $db->deleteKategori($id)
            ? "Kategori berhasil dihapus." : "Kategori gagal dihapus.";
    } catch (Throwable $ex) {
        error_log($ex->getMessage());
        $_SESSION["flash"] = "Terjadi kesalahan saat menghapus data.";
    }
}
header("Location: /lab10_php_oop/kategori/index");
exit;
