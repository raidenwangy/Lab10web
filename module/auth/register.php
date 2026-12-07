<?php
$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST["nama"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $konfirmasi = $_POST["konfirmasi"] ?? "";

    if ($nama === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $pesan = "Nama dan email yang valid wajib diisi.";
    } elseif (strlen($password) < 8) {
        $pesan = "Password minimal 8 karakter.";
    } elseif ($password !== $konfirmasi) {
        $pesan = "Konfirmasi password tidak sama.";
    } else {
        try {
            $db = new Database();
            if ($db->findUserByEmail($email)) {
                $pesan = "Email sudah terdaftar.";
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $pesan = $db->registerUser($nama, $email, $hash)
                    ? "Registrasi berhasil. Silakan login."
                    : "Registrasi gagal.";
            }
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $pesan = "Terjadi kesalahan pada proses registrasi.";
        }
    }
}
?>
<h2>Registrasi Pengguna</h2>
<p><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p>
<form method="post">
    <table>
        <tr><td><label>Nama</label></td><td><input type="text" name="nama" required></td></tr>
        <tr><td><label>Email</label></td><td><input type="email" name="email" required></td></tr>
        <tr><td><label>Password</label></td><td><input type="password" name="password" minlength="8" required></td></tr>
        <tr><td><label>Konfirmasi Password</label></td><td><input type="password" name="konfirmasi" minlength="8" required></td></tr>
        <tr><td colspan="2"><button type="submit">Daftar</button></td></tr>
    </table>
</form>
<p><a href="/lab10_php_oop/auth/login">Sudah punya akun? Login</a></p>
