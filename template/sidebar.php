<nav>
<?php if (Auth::check()): ?>
    <a href="/lab10_php_oop/dashboard/index">Dashboard</a>
    <a href="/lab10_php_oop/profil/index">Profil</a>
    <hr>
    <a href="/lab10_php_oop/artikel/index">Daftar Artikel</a>
    <a href="/lab10_php_oop/artikel/tambah">Tambah Artikel</a>
    <hr>
    <a href="/lab10_php_oop/kategori/index">Daftar Kategori</a>
    <a href="/lab10_php_oop/kategori/tambah">Tambah Kategori</a>
    <?php if ((Auth::user()["role"] ?? "") === "admin"): ?>
        <hr>
        <a href="/lab10_php_oop/admin/kelola">Kelola Pengguna</a>
    <?php endif; ?>
    <hr>
    <a href="/lab10_php_oop/auth/logout">Logout</a>
<?php else: ?>
    <a href="/lab10_php_oop/artikel/index">Daftar Artikel</a>
    <a href="/lab10_php_oop/auth/login">Login</a>
    <a href="/lab10_php_oop/auth/register">Registrasi</a>
<?php endif; ?>
</nav>
