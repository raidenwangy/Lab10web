# LAPORAN PRAKTIKUM 11

## AUTENTIKASI DAN MANAJEMEN SESI PHP (REGISTRASI, LOGIN, LOGOUT, SESSION, DAN HAK AKSES)

### Identitas Mahasiswa

- **Nama:** Ryan Alfiyosi
- **NIM:** 312510386
- **Program Studi:** Teknik Informatika
- **Mata Kuliah:** Pemrograman Web
- **Praktikum:** Praktikum 11 — Autentikasi dan Manajemen Sesi PHP

---

## Pengertian Autentikasi dan Manajemen Sesi

Autentikasi adalah proses memastikan identitas pengguna, misalnya dengan memeriksa
email dan password. Otorisasi adalah proses menentukan hak akses pengguna setelah
identitasnya diketahui, misalnya hanya pengguna yang sudah login yang boleh membuka
dashboard, dan hanya pengguna ber-*role* `admin` yang boleh membuka halaman
pengelolaan pengguna.

Setelah pengguna berhasil login, server menyimpan data identitasnya di dalam
*session* (`$_SESSION`). Browser hanya menyimpan *cookie* berisi *session ID* yang
dipakai server untuk mengenali pengguna pada request berikutnya. Password tidak
pernah disimpan sebagai teks biasa, melainkan sebagai hasil `password_hash()` dan
diperiksa dengan `password_verify()`.

Pada praktikum ini, fitur autentikasi ditambahkan ke project Praktikum 10 (PHP OOP dan
Framework Modular) tanpa membuat aplikasi baru. Bagian yang ditambahkan meliputi class
`Auth`, modul `auth` (registrasi, login, logout), modul `dashboard`, halaman `profil`,
halaman `admin/kelola`, perluasan class `Database`, serta penyesuaian *front controller*
`index.php` dan template navigasi.

## Tujuan Praktikum

1. Memahami konsep autentikasi, otorisasi, session, dan cookie.
2. Mengembangkan registrasi pengguna dengan password hash (`password_hash()`).
3. Mengimplementasikan login, logout, dan verifikasi password (`password_verify()`).
4. Mengelola session PHP dan membatasi akses route berdasarkan status login dan role.
5. Mengintegrasikan fitur autentikasi dengan class `Database`, router, module, dan
   template dari Praktikum 10.
6. Menerapkan prinsip keamanan dasar: *prepared statement*, `session_regenerate_id(true)`,
   `htmlspecialchars()`, dan pengecekan akses di sisi server.

## Struktur File

Struktur folder project yang digunakan adalah sebagai berikut.

```text
lab10_php/
│
├── .htaccess
├── config.php
├── helpers.php
├── index.php
├── database.sql
├── README.md
│
├── images/
│
├── assets/
│   └── css/
│       └── style.css
│
├── class/
│   ├── Database.php      [DIPERLUAS]
│   ├── Form.php
│   └── Auth.php          [BARU]
│
├── module/
│   ├── artikel/
│   │   ├── _form.php
│   │   ├── index.php
│   │   ├── tambah.php
│   │   ├── ubah.php
│   │   └── hapus.php
│   ├── kategori/
│   │   ├── _form.php
│   │   ├── index.php
│   │   ├── tambah.php
│   │   ├── ubah.php
│   │   └── hapus.php
│   ├── auth/             [BARU]
│   │   ├── register.php
│   │   ├── login.php
│   │   └── logout.php
│   ├── dashboard/        [BARU]
│   │   └── index.php
│   ├── profil/           [BARU]
│   │   └── index.php
│   └── admin/            [BARU]
│       └── kelola.php
│
└── template/
    ├── header.php
    ├── sidebar.php       [DISESUAIKAN]
    └── footer.php
```

Keterangan:

- Folder `images/` digunakan untuk menyimpan screenshot hasil praktikum sebagai
  dokumentasi laporan pada `README.md`.
- File `index.php` berperan sebagai *front controller* dan router utama. File ini
  memulai session, memuat class, mendaftarkan *whitelist* route, serta memeriksa
  route yang wajib login (`$protectedRoutes`).
- File `config.php` berisi konfigurasi koneksi database (`latihan_oop`) dan
  `helpers.php` berisi fungsi bantu `e()`, `url()`, `redirect()`, `set_flash()`, dan
  `get_flash()`.
- Folder `class/` berisi class `Database` (CRUD Praktikum 10 ditambah method
  `findUserByEmail()` dan `registerUser()`), class `Form` (pembuat form), dan class
  `Auth` yang memusatkan pemeriksaan login dan role.
- Folder `module/auth/` berisi registrasi, login, dan logout. Folder
  `module/dashboard/` berisi halaman dashboard terproteksi. Folder `module/profil/`
  menampilkan data pengguna dari session, dan `module/admin/` berisi halaman yang
  hanya boleh diakses role `admin`.
- Folder `template/` berisi `header.php`, `sidebar.php` (menu berubah sesuai status
  login), dan `footer.php`.

![struktur](<screenshot/Struktur file.png>)

## Persiapan Praktikum

### 1. Menyiapkan Folder Project

**Pembahasan:**

Project Praktikum 10 digunakan kembali sebagai dasar, kemudian disusun ulang dalam
folder `lab10_php` di dalam direktori `htdocs` XAMPP
(`C:\xampp\htdocs\lab10_php`). Seluruh bagian Praktikum 10 (class `Form` dan
`Database`, `config.php`, front controller, routing whitelist, direktori `module`, serta
template header/sidebar/footer) dipertahankan. Praktikum ini hanya menambahkan class
`Auth`, modul `auth` dan `dashboard`, serta memperluas class `Database`.


### 2. Menjalankan Server Lokal (Apache & MySQL)

**Pembahasan:**

XAMPP Control Panel dibuka, lalu modul **Apache** dan **MySQL** dijalankan dengan
menekan tombol **Start**. Apache memproses skrip PHP dan aturan `.htaccess`
(*mod_rewrite*), sedangkan MySQL melayani query ke database `latihan_oop`.

Setelah kedua layanan aktif, aplikasi diakses melalui browser pada alamat:

```text
http://localhost/lab10_php/
```


### 3. Persiapan Database (Tabel `users`)

**Pembahasan:**

Pada Praktikum 10, tabel `users` hanya memiliki kolom `id`, `nama`, dan `email`. Untuk
autentikasi ditambahkan kolom `password_hash` (menyimpan hasil hash, bukan password
asli) dan `role` (default `user`). Karena tabel belum berisi data, perubahan dilakukan
dengan perintah berikut:

```sql
ALTER TABLE users
  ADD COLUMN password_hash VARCHAR(255) NOT NULL,
  ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'user';
```

Kolom `email` sudah memiliki indeks `UNIQUE` sehingga satu email tidak dapat didaftarkan
dua kali. Pada project ini, file `database.sql` sudah memuat struktur akhir tabel
`users` sehingga cukup di-*import* melalui phpMyAdmin.

Struktur akhir tabel `users`:

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | INT, AUTO_INCREMENT | Primary key |
| nama | VARCHAR(100) | Nama pengguna |
| email | VARCHAR(120) | UNIQUE |
| password_hash | VARCHAR(255) | Hasil `password_hash()` |
| role | VARCHAR(20) | Default `user` |



# LANGKAH-LANGKAH PRAKTIKUM

## 1. Memperluas Class Database (`class/Database.php`)

**Pembahasan:**

Constructor, properti koneksi, `config.php`, dan seluruh method CRUD dari Praktikum 10
dipertahankan. Ditambahkan dua method baru di bagian akhir class:

- `findUserByEmail($email)` mengambil satu pengguna berdasarkan email menggunakan
  *prepared statement* (`id`, `nama`, `email`, `password_hash`, `role`) dan
  mengembalikan `null` jika tidak ditemukan.
- `registerUser($nama, $email, $passwordHash)` menyimpan pengguna baru dengan role
  tetap `user` menggunakan *prepared statement*, sehingga role admin tidak bisa
  dipilih dari form registrasi publik.

### Screenshot Codingan

![alt text](screenshot/database.png)
![alt text](<screenshot/database 2.png>)
![alt text](<screenshot/database 3.png>)
![alt text](<screenshot/database 4.png>)


**Keterangan:**

Kedua method menggunakan `bind_param()` sehingga input pengguna tidak digabung
langsung ke dalam query (aman dari SQL injection).

## 2. Membuat Class Auth (`class/Auth.php`)

**Pembahasan:**

Class `Auth` memusatkan pemeriksaan status login dan role. Class ini mengasumsikan
session sudah dimulai oleh `index.php`. Method yang dibuat:

- `check()` memeriksa apakah `$_SESSION["user"]` ada.
- `user()` mengambil data pengguna yang sedang login.
- `requireLogin()` mengalihkan pengguna yang belum login ke halaman login.
- `requireRole($role)` memanggil `requireLogin()`, lalu menolak dengan status
  `403` jika role pengguna tidak sesuai.

Pengalihan menggunakan fungsi `redirect()` dari `helpers.php` sehingga mengikuti
`BASE_URL` dan tidak perlu menulis nama folder secara manual.

### Screenshot Codingan

![auth](screenshot/Auth.png)

**Keterangan:**

Pemeriksaan akses terpusat di satu class dan dapat dipanggil dari router maupun modul.

## 3. Memperbarui Front Controller dan Routing (`index.php`)

**Pembahasan:**

`session_start()` diletakkan paling awal sebelum ada output, lalu `Auth.php` dimuat
bersama class lainnya. Route autentikasi (`auth/register`, `auth/login`,
`auth/logout`), `dashboard/index`, `profil/index`, dan `admin/kelola` didaftarkan ke
*whitelist* `$routes` dengan tetap mempertahankan route CRUD artikel dan kategori.

Daftar `$protectedRoutes` berisi route yang wajib login. Jika route yang diminta
termasuk di dalamnya, `Auth::requireLogin()` dijalankan sebelum template dimuat. Route
`admin/kelola` ditambah pemeriksaan `Auth::requireRole("admin")`. Router tetap
menggunakan *whitelist*; path file tidak dibentuk langsung dari input URL.

Selain itu ditambahkan `ob_start()` agar `header("Location: ...")` pada modul (login,
logout, simpan data) tetap dapat berjalan walaupun template sudah menghasilkan output.

### Screenshot Codingan

![index](<screenshot/screenshot  index.png>)

![index](<screenshot/screenshot index 2.png>)


**Keterangan:**

Akses ke route yang tidak terdaftar menghasilkan halaman 404, sedangkan akses ke route
terproteksi tanpa login dialihkan ke halaman login.

## 4. Modul Registrasi (`module/auth/register.php`)

**Pembahasan:**

Form registrasi menerima nama, email, password, dan konfirmasi password (dibuat dengan
class `Form`). Validasi dilakukan di sisi server:

1. Nama wajib diisi.
2. Email harus valid (`filter_var` dengan `FILTER_VALIDATE_EMAIL`).
3. Password minimal 8 karakter.
4. Konfirmasi password harus sama dengan password.
5. Email tidak boleh sudah terdaftar (dicek dengan `findUserByEmail()`).

Jika semua valid, password di-*hash* dengan `password_hash($password,
PASSWORD_DEFAULT)` lalu disimpan melalui `registerUser()`. Setelah berhasil, pengguna
diarahkan ke halaman login dengan pesan sukses. Seluruh proses dibungkus `try/catch`
dan galat dicatat dengan `error_log()` agar detail galat tidak tampil ke pengguna.


### Hasil Browser

![registrasi](<screenshot/Registrasi halaman.png>)
![registrasi](<screenshot/Registrasi halaman 2.png>)
![gagal login](<screenshot/gagal login.png>)
![hash](<screenshot/Password hash.png>)

**Keterangan:**

Data registrasi yang valid tersimpan ke tabel `users`, dan kolom `password_hash`
berisi hash (diawali `$2y$`), bukan password asli.

## 5. Modul Login (`module/auth/login.php`)

**Pembahasan:**

Login mengambil pengguna berdasarkan email dengan `findUserByEmail()`, lalu memeriksa
password dengan `password_verify()`. Jika cocok, `session_regenerate_id(true)` dipanggil
untuk mencegah *session fixation*, kemudian `$_SESSION["user"]` diisi dengan `id`,
`nama`, `email`, dan `role`. Password maupun `password_hash` tidak disimpan ke session.
Pengguna lalu diarahkan ke `dashboard/index`.

Jika email atau password salah, ditampilkan pesan umum *"Email atau password tidak
sesuai."* agar aplikasi tidak membocorkan apakah suatu email terdaftar.



### Hasil Browser

![alt text](screenshot/Login.png)

![alt text](<screenshot/gagal login.png>)
**Keterangan:**

Halaman login dan registrasi ditampilkan di tengah layar tanpa sidebar. Login yang
benar membuat session dan membuka dashboard.

## 6. Dashboard dan Logout (`module/dashboard/index.php` & `module/auth/logout.php`)

**Pembahasan:**

Dashboard adalah route terproteksi yang menampilkan nama, email, dan role pengguna dari
`Auth::user()`. Seluruh data ditampilkan dengan `e()` (pembungkus `htmlspecialchars`)
agar aman dari XSS.

`logout.php` mengosongkan `$_SESSION`, menghapus cookie session (`setcookie` dengan waktu
kedaluwarsa di masa lalu), lalu memanggil `session_destroy()`. Session baru dimulai
kembali hanya untuk menampilkan pesan *"Anda telah logout."* di halaman login.


### Hasil Browser

![dashboard](<screenshot/Halaman dashboard.png>)


**Keterangan:**

Setelah logout, mengakses `dashboard/index` mengalihkan pengguna kembali ke halaman
login karena session sudah berakhir.

## 7. Menyesuaikan Navigasi Template (`template/sidebar.php`)

**Pembahasan:**

Sidebar menampilkan menu sesuai status login menggunakan `Auth::check()`.

- Belum login: menu **Login** dan **Registrasi**.
- Sudah login: menu **Dashboard**, **Profil**, **Daftar/Tambah Artikel**,
  **Daftar/Tambah Kategori**, dan **Logout**. Menu **Kelola Pengguna** hanya muncul
  untuk role `admin`.

Menyembunyikan menu bukan pengganti pemeriksaan akses; pembatasan sebenarnya tetap
dilakukan di router (`$protectedRoutes` dan `Auth::requireRole()`).



**Keterangan:**

Menu navigasi berubah otomatis mengikuti status login pengguna.

## 8. Pembatasan Akses CRUD (Artikel dan Kategori)

**Pembahasan:**

Seluruh halaman artikel dan kategori (`index`, `tambah`, `ubah`, `hapus`) dimasukkan ke
`$protectedRoutes` sehingga hanya dapat diakses setelah login. Pengguna yang belum
login dialihkan ke halaman login dengan pesan *"Silakan login terlebih dahulu."*
Penghapusan data tetap hanya diterima melalui metode `POST`.


### Hasil Browser

![alt text](<screenshot/Screenshot 2026-12-07 154637.png>)

**Keterangan:**

Fitur CRUD dari Praktikum 10 tetap berjalan dan kini hanya dapat dipakai oleh pengguna
yang sudah login.

## 9. Halaman Profil (`module/profil/index.php`)

**Pembahasan:**

Halaman profil menampilkan ID, nama, email, dan role pengguna yang diambil dari
session melalui `Auth::user()`. Halaman ini termasuk route terproteksi.

### Screenshot Codingan

![Codingan profil](images/codingan-profil.png)


**Keterangan:**

Data profil berasal dari session, sehingga perubahan role di database baru terbaca
setelah pengguna logout lalu login kembali.

## 10. Hak Akses Role Admin (`module/admin/kelola.php`)

**Pembahasan:**

Route `admin/kelola` menampilkan daftar seluruh pengguna (`id`, `nama`, `email`,
`role`) dan hanya dapat diakses role `admin`. Pemeriksaan dilakukan di router dengan
`Auth::requireRole("admin")`. Pengguna ber-role `user` mendapat respons
**403 - Anda tidak memiliki hak akses.**

Role admin tidak tersedia pada form registrasi publik. Akun admin dibuat dengan
mendaftar seperti biasa, lalu mengubah role melalui phpMyAdmin:

```sql
UPDATE users SET role = 'admin' WHERE email = 'admin@example.com';
```

Karena role disimpan di session saat login, pengguna harus logout lalu login kembali
agar role `admin` terbaca.


**Keterangan:**

Pembatasan role dilakukan di sisi server sehingga tidak dapat dilewati hanya dengan
mengetik URL.

## 11. Styling Halaman Login dan Registrasi (`assets/css/style.css`)

**Pembahasan:**

Halaman login dan registrasi ditampilkan di tengah layar tanpa sidebar. Pada
`template/header.php`, sidebar tidak dimuat dan elemen `.layout` diberi class
`layout-auth` ketika route yang dibuka adalah `auth/login` atau `auth/register`. Class
tersebut didefinisikan di `style.css` dengan lebar maksimal 440px dan posisi di tengah.

**Keterangan:**

Perubahan hanya memengaruhi tampilan halaman autentikasi; halaman lainnya tidak
berubah.

---

# KONFIGURASI DAN CARA MENJALANKAN APLIKASI

1. Salin folder `lab10_php` ke `C:\xampp\htdocs\`.
2. Jalankan **Apache** dan **MySQL** pada XAMPP Control Panel (pastikan `mod_rewrite`
   aktif).
3. Buka `http://localhost/phpmyadmin`, lalu *import* file `database.sql`. Database
   `latihan_oop` beserta tabel `users`, `kategori`, dan `artikel` akan terbentuk.
4. Sesuaikan `config.php` jika kredensial MySQL berbeda (default XAMPP: user `root`,
   password kosong).
5. Jika nama folder berbeda, ubah konstanta `BASE_URL` pada `index.php` dan
   `RewriteBase` pada `.htaccess`.
6. Buka `http://localhost/lab10_php/`.

Jika database lama sudah ada dan tabel `users` belum memiliki kolom autentikasi,
jalankan perintah `ALTER TABLE` pada bagian Persiapan Database.

## Daftar Route

| Route | Keterangan | Akses |
|---|---|---|
| `auth/register` | Form registrasi | Publik |
| `auth/login` | Form login | Publik |
| `auth/logout` | Menghapus session | Pengguna login |
| `dashboard/index` | Dashboard | Wajib login |
| `profil/index` | Profil dari session | Wajib login |
| `artikel/index`, `tambah`, `ubah`, `hapus` | CRUD artikel | Wajib login |
| `kategori/index`, `tambah`, `ubah`, `hapus` | CRUD kategori | Wajib login |
| `admin/kelola` | Daftar pengguna | Role `admin` |
| Route lain | Halaman 404 | - |

## Akun Uji

| Email | Role | Password |
|---|---|---|
| `admin@example.com` | admin | Dibuat saat registrasi (tidak dicantumkan) |
| akun lain hasil registrasi | user | Dibuat saat registrasi (tidak dicantumkan) |

Password asli tidak dicantumkan pada laporan. Akun admin dibuat dengan registrasi biasa
lalu role diubah lewat phpMyAdmin.

---

# PENGUJIAN SKENARIO

| No | Skenario | Hasil yang Diharapkan | Hasil |
|---|---|---|---|
| 1 | Akses `/auth/register` | Form registrasi tampil | Sesuai |
| 2 | Registrasi data kosong / email tidak valid | Validasi server menolak data | Sesuai |
| 3 | Password kurang dari 8 karakter | Registrasi ditolak | Sesuai |
| 4 | Email sudah digunakan | Pesan email sudah terdaftar | Sesuai |
| 5 | Registrasi valid | Data tersimpan, password berupa hash | Sesuai |
| 6 | Login dengan password salah | Ditolak dengan pesan umum | Sesuai |
| 7 | Login benar | Session dibuat, dashboard terbuka | Sesuai |
| 8 | Akses dashboard tanpa login | Dialihkan ke halaman login | Sesuai |
| 9 | Refresh dashboard | Status login tetap aktif | Sesuai |
| 10 | Logout lalu akses dashboard | Session berakhir, akses ditolak | Sesuai |
| 11 | Akses route tidak terdaftar | Router menampilkan 404 | Sesuai |
| 12 | Role `user` membuka `admin/kelola` | Server menolak dengan 403 | Sesuai |



# KENDALA DAN SOLUSI

**1. Fatal error saat membuka aplikasi (halaman kosong).**
Nama file hasil unduhan belum diganti (misalnya `config_1.php`, `header_1.php`) dan
`index.php` tidak memuat `helpers.php` sehingga fungsi `e()`, `url()`, dan
`get_flash()` tidak ditemukan. Solusinya, seluruh file diberi nama dan lokasi yang benar,
`helpers.php` dimuat dengan `require_once` di `index.php`, dan konstanta `BASE_URL`
didefinisikan. Penyebab pasti dicari dengan membuka *View page source* dan
`xampp/apache/logs/error.log`.

**2. Redirect gagal dengan pesan "headers already sent".**
Template `header.php` sudah menghasilkan output sebelum modul login, logout, atau simpan
data memanggil `header("Location: ...")`. Solusinya, `ob_start()` ditambahkan di awal
`index.php` sehingga output ditahan sampai akhir proses, dan `session_start()` tetap
berada paling awal.

**3. Role tetap `user` setelah diubah menjadi `admin` di database.**
Role dibaca dari session yang dibuat saat login sebelumnya, sehingga perubahan di
database belum terbaca. Solusinya, pengguna logout lalu login kembali agar session baru
dibuat dengan role terbaru.

**4. Login gagal setelah role diubah lewat SQL.**
Mengubah role tidak mengubah password, sehingga login tetap memakai password saat
registrasi. Solusinya, email akun dicek melalui `SELECT id, nama, email, role FROM
users;`, lalu kolom `password_hash` diisi ulang dengan hash baru atau akun didaftarkan
ulang dengan password yang diingat.

---

# PERTANYAAN PEMAHAMAN

## 1. Perbedaan Autentikasi dan Otorisasi
Autentikasi adalah proses memastikan identitas pengguna, misalnya memeriksa email dan
password saat login. Otorisasi adalah proses menentukan apa saja yang boleh dilakukan
pengguna yang identitasnya sudah terverifikasi, misalnya hanya role `admin` yang boleh
membuka `admin/kelola`.

## 2. Mengapa Password Tidak Boleh Disimpan sebagai Teks Biasa?
Jika database bocor atau dibaca pihak yang tidak berwenang, semua password langsung
terbaca dan dapat dipakai untuk masuk ke akun, termasuk di layanan lain karena banyak
orang memakai password yang sama. Dengan menyimpan hash satu arah, password asli tidak
dapat dibaca kembali dari database.

## 3. Perbedaan `password_hash()` dan `password_verify()`
`password_hash()` mengubah password menjadi hash (lengkap dengan salt dan algoritma)
yang disimpan di database saat registrasi. `password_verify()` membandingkan password
yang diketik pengguna dengan hash tersimpan dan mengembalikan `true` atau `false` saat
login. Hash tidak dapat dikembalikan ke password asli, sehingga pemeriksaan selalu
lewat `password_verify()`.

## 4. Fungsi `session_start()` dan Mengapa Dipanggil sebelum Output
`session_start()` memulai atau melanjutkan session sehingga `$_SESSION` dapat dipakai
dan cookie session ID dikirim ke browser. Fungsi ini harus dipanggil sebelum ada output
HTML karena cookie dikirim melalui header HTTP; jika output sudah terkirim, akan muncul
galat *headers already sent*.

## 5. Mengapa `session_regenerate_id(true)` Dipanggil Setelah Login?
Untuk mengganti session ID lama dengan yang baru sehingga mencegah serangan *session
fixation*, yaitu penyerang yang sudah mengetahui session ID sebelum login lalu
memanfaatkannya setelah korban login. Parameter `true` menghapus session lama.

## 6. Data apa yang Layak Disimpan ke Session?
Data identitas yang diperlukan untuk menjalankan aplikasi dan tidak sensitif, yaitu `id`,
`nama`, `email`, dan `role`. Password dan `password_hash` tidak boleh disimpan ke session.

## 7. Mengapa Route Dashboard Harus Diperiksa di Sisi Server?
Karena pemeriksaan di sisi klien (menyembunyikan menu atau JavaScript) mudah dilewati
dengan mengetik URL langsung. Pemeriksaan di server (`Auth::requireLogin()` pada router)
memastikan setiap request ke halaman terlindungi tetap divalidasi.

## 8. Perbedaan Menyembunyikan Menu dan Membatasi Akses Route
Menyembunyikan menu hanya mengubah tampilan sehingga pengguna tidak melihat tautan,
tetapi halaman tetap dapat dibuka jika URL-nya diketahui. Membatasi akses route berarti
server menolak atau mengalihkan request ke halaman tersebut jika pengguna tidak berhak.
Keamanan sebenarnya ada pada pembatasan route.

## 9. Mengapa Role Tidak Boleh Dipilih Bebas saat Registrasi Publik?
Jika role dapat dipilih, siapa pun dapat mendaftar sebagai `admin` dan memperoleh hak
akses penuh. Karena itu `registerUser()` menetapkan role `user` secara tetap di sisi
server, dan role `admin` hanya diberikan oleh pengelola melalui database.

## 10. Alur Login hingga Dashboard Ditampilkan
1. Pengguna membuka `auth/login` dan mengirim email serta password lewat form `POST`.
2. `login.php` memanggil `findUserByEmail()` untuk mencari akun berdasarkan email.
3. `password_verify()` membandingkan password dengan `password_hash` di database.
4. Jika cocok, `session_regenerate_id(true)` dipanggil dan `$_SESSION["user"]` diisi
   (`id`, `nama`, `email`, `role`).
5. Pengguna dialihkan ke `dashboard/index`.
6. Router memeriksa route terproteksi dengan `Auth::requireLogin()`; karena session
   ada, dashboard dimuat dan menampilkan data pengguna.

---

# KESIMPULAN

Berdasarkan Praktikum 11, fitur autentikasi dan manajemen sesi berhasil diintegrasikan
ke project Praktikum 10 tanpa membuat aplikasi baru. Registrasi menyimpan password dalam
bentuk hash, login memverifikasi password dengan `password_verify()` dan membuat session
yang aman melalui `session_regenerate_id(true)`, sedangkan logout menghapus session
beserta cookie-nya.

Pembatasan akses dilakukan di sisi server melalui whitelist route, `$protectedRoutes`,
dan class `Auth`, sehingga halaman dashboard, profil, serta CRUD artikel dan kategori
hanya dapat dibuka setelah login, dan halaman `admin/kelola` hanya untuk role `admin`.
Seluruh skenario pengujian berjalan sesuai hasil yang diharapkan.

---

# DOKUMENTASI

Seluruh screenshot codingan dan hasil tampilan browser disimpan di dalam folder
`images/` pada direktori `lab10_php`. Pastikan nama file gambar pada folder `images/`
sesuai dengan tautan gambar yang tercantum di dalam `README.md` sebelum diunggah ke
repository GitHub.