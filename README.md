Praktikum 10: PHP OOP & Framework Modular (Lab10Web)

Proyek ini adalah aplikasi web manajemen artikel sederhana yang dibangun menggunakan PHP Native berbasis Object-Oriented Programming (OOP) dan arsitektur Modular Routing. Aplikasi ini mencakup fitur CRUD (Create, Read, Update, Delete) untuk mengelola data artikel serta latihan dasar konsep OOP pada PHP.

 Struktur Direktori Proyek

Berdasarkan struktur folder pada proyek Lab10Web, berikut adalah susunan file beserta fungsinya:

Lab10Web/
├── assets/
│   └── style.css          # Styling antarmuka aplikasi
├── class/
│   ├── Database.php       # Class koneksi & operasi CRUD database (MySQLi Prepared Statements)
│   └── Form.php           # Class generator elemen form HTML dinamis
├── module/
│   └── artikel/
│       ├── index.php      # Halaman utama menampilkan daftar artikel
│       ├── tambah.php     # Halaman & proses tambah artikel baru
│       ├── ubah.php       # Halaman & proses edit artikel
│       └── hapus.php      # Proses hapus artikel berdasarkan ID
├── template/
│   ├── header.php         # Bagian atas layout HTML (Navbar & CSS)
│   └── footer.php         # Bagian bawah layout HTML
├── .htaccess              # Konfigurasi URL Rewriting (Pretty URLs)
├── config.php             # Konfigurasi kredensial database
├── database.sql           # Skrip SQL untuk membuat database & tabel
├── index.php              # Entry point utama & sistem routing modular
├── latihan_oop.php        # File latihan mandiri konsep Class & Object (Studi kasus: Mahasiswa)
└── README.md              # Dokumentasi proyek


 Penjelasan Komponen & Kode Utama

1. Konfigurasi & Routing Utama

config.php: Menyimpan array konfigurasi koneksi database (host, username, password, dan db_name yaitu lab10web).

.htaccess: Mengaktifkan mod_rewrite pada Apache sehingga URL dapat diakses dengan rapi (contoh: /Lab10Web/artikel/index tanpa ekstensi .php) dengan mengarahkan semua request ke index.php.

index.php (Root): Bertindak sebagai Front Controller. File ini memulai session_start(), memuat class Database dan Form, membaca PATH_INFO dari URL, dan mencocokkannya dengan daftar $routes yang tersedia untuk memuat modul yang sesuai di dalam kerangka header.php dan footer.php.

2. Class Library (class/)

Database.php:

Menggunakan mysqli dengan mode pelaporan error ketat (MYSQLI_REPORT_STRICT) dan charset utf8mb4.

Menerapkan Prepared Statements (prepare, bind_param, execute) untuk mencegah serangan SQL Injection.

Menyediakan method: getAllArticles(), getArticle($id), insertArticle(), updateArticle(), deleteArticle(), dan close().

Form.php:

Library OOP untuk membuat form HTML secara dinamis tanpa menulis tag HTML berulang kali.

Mendukung berbagai tipe input (text, email, date, textarea, select, radio, checkbox, password).

Dilengkapi sanitasi output otomatis menggunakan htmlspecialchars() melalui method private e() untuk mencegah celah keamanan XSS.

3. Modul Artikel (module/artikel/)

index.php: Mengambil seluruh data artikel melalui $db->getAllArticles(), menampilkan pesan notifikasi (flash message) dari $_SESSION['flash'], serta merender daftar artikel dalam tampilan kartu (article-grid) lengkap dengan tombol Ubah dan Hapus.

tambah.php: Menggunakan new Form() untuk membangun formulir input judul, kategori (Teknologi, Pendidikan, Hiburan, Lainnya), dan isi artikel. Memvalidasi input kosong sebelum menyimpannya ke database.

ubah.php: Mengambil data artikel lama berdasarkan parameter $_GET['id'] menggunakan FILTER_VALIDATE_INT, mengisi nilai default ke dalam form, lalu memperbarui data ke database saat form disubmit.

hapus.php: Memvalidasi ID artikel, mengeksekusi penghapusan data melalui $db->deleteArticle($id), menyimpan status ke session flash, dan melakukan redirect kembali ke halaman daftar artikel.

4. Latihan OOP Mandiri (latihan_oop.php)

Berisi implementasi dasar OOP sesuai modul praktikum menggunakan class Mahasiswa.

Menerapkan Encapsulation (properti private untuk $nim, $nama, $programStudi), Constructor (__construct), serta method manipulasi dan penampilan data (ubahProgramStudi() dan tampilkanData()).

 Cara Menjalankan Proyek

Persiapan Server Lokal:

Pastikan XAMPP / Laragon sudah terinstal dan modul Apache serta MySQL dalam keadaan aktif.

Letakkan folder proyek Lab10Web di dalam direktori htdocs (jika menggunakan XAMPP) atau www (jika menggunakan Laragon).

Setup Database:

Buka phpMyAdmin melalui browser (http://localhost/phpmyadmin).

Buat database baru bernama lab10web atau langsung impor file database.sql yang sudah tersedia di dalam proyek.

Sesuaikan username/password di file config.php jika konfigurasi MySQL lokal Anda berbeda.

Akses Aplikasi di Browser:

Aplikasi Manajemen Artikel: http://localhost/Lab10Web/artikel/index

Latihan Dasar OOP: http://localhost/Lab10Web/latihan_oop.php

 Preview Tampilan Aplikasi 

Silakan ganti link gambar di bawah ini dengan screenshot tampilan browser Anda dan simpan gambarnya di folder assets/img/ agar tampil di GitHub.

1. ![Halaman beranda](<Screenshoot/Halaman Beranda.png>), ![Halaman beranda isi artikel](<Screenshoot/Halaman beranda ada isinya.png>)

2. ![Tambah artikel](<Screenshoot/Tambah Artikel.png>)

3. ![Ubah artikel](<Screenshoot/ubah artikel.png>)
