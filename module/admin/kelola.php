<?php
// Hak akses admin sudah dipastikan oleh router (Auth::requireRole('admin')).
// Pemeriksaan ulang di sini sebagai lapisan tambahan.
Auth::requireRole("admin");

$e = fn($v) => htmlspecialchars((string)$v, ENT_QUOTES, "UTF-8");
$rows = [];
try {
    $db = new Database();
    $rows = $db->getAllUsers();
} catch (Throwable $ex) {
    error_log($ex->getMessage());
    echo '<p class="err">Gagal membaca data pengguna.</p>';
}
?>
<h2>Kelola Pengguna (Admin)</h2>
<table class="data">
    <tr><th>No</th><th>Nama</th><th>Email</th><th>Role</th></tr>
    <?php foreach ($rows as $i => $r): ?>
    <tr>
        <td><?= $i + 1 ?></td>
        <td><?= $e($r["nama"]) ?></td>
        <td><?= $e($r["email"]) ?></td>
        <td><?= $e($r["role"]) ?></td>
    </tr>
    <?php endforeach; ?>
</table>
