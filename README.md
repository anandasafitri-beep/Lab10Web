# Lab10Web — Praktikum 10: PHP OOP dan Framework Modular

| | |
|---|---|
| Nama | _Ananda Safitri_ |
| NIM | _312510257_ |
| Kelas | _I251C_ |
| Mata Kuliah | Pemrograman Web |

## Daftar Isi

1. [Deskripsi Project](#1-deskripsi-project)
2. [Kebutuhan Perangkat](#2-kebutuhan-perangkat)
3. [Instalasi](#3-instalasi)
4. [Konfigurasi Database](#4-konfigurasi-database)
5. [Struktur Folder](#5-struktur-folder)
6. [Praktik dan Latihan](#6-praktik-dan-latihan)
7. [Aplikasi Modular](#7-aplikasi-modular-tugas-integrasi-utama)
8. [Daftar Route](#8-daftar-route)
9. [Pengujian CRUD](#9-pengujian-crud)
10. [Langkah dan Hasil Pengujian](#10-langkah-dan-hasil-pengujian)
11. [Kendala dan Solusi](#11-kendala-dan-solusi)
12. [Jawaban Pertanyaan Pemahaman](#12-jawaban-pertanyaan-pemahaman)
13. [Praktikum 11: Autentikasi dan Manajemen Sesi](#13-praktikum-11-autentikasi-dan-manajemen-sesi)
14. [Praktikum 12: Integrasi API, REST, JSON, dan Fetch](#14-praktikum-12-integrasi-api-rest-json-dan-fetch)

## 1. Deskripsi Project

Project ini menerapkan Object-Oriented Programming (OOP) pada PHP: class, object, property, method, constructor, dan visibility. Class `Form` dan `Database` dipakai sebagai class library pada aplikasi CRUD modular (artikel, kategori, dan user) yang memiliki front controller, routing whitelist, template bersama, halaman 404, dan URL rewrite melalui `.htaccess`.

Aplikasi CRUD pada project ini dibuat langsung di dalam struktur modular.

### Pengembangan dari contoh di modul

| Perubahan | Alasan |
|---|---|
| `Form` mendukung `date`, `email`, `required`, nilai default, hidden field, pesan error, dan isi ulang input | Latihan 2 dan Pengayaan B |
| `Database` memiliki method prepared statement untuk user, kategori, dan artikel | Tugas integrasi dan Pengayaan C |
| `Database` menangkap `mysqli_sql_exception` | PHP 8.1+ melempar exception saat koneksi gagal |
| Router menampung output modul dengan `ob_start()` | Redirect dan status 404 tetap bisa dikirim sebelum template tampil |
| Route `hapus` hanya menerima POST dengan token CSRF | Mencegah data terhapus lewat tautan |
| Akses langsung ke `class/`, `module/`, `template/`, `config.php`, dan file internal ditolak (403) | Keamanan |
| File bantu `functions.php` | Fungsi yang dipakai berulang oleh modul |

## 2. Kebutuhan Perangkat

- PHP 8.0 atau lebih baru dengan ekstensi `mysqli` dan `mbstring`
- Apache dengan `mod_rewrite` (XAMPP atau Laragon)
- MySQL atau MariaDB
- Browser dan Visual Studio Code

Pengujian pada laporan ini dijalankan di Ubuntu 24.04 dengan Apache 2.4, PHP 8.3, dan MariaDB.

## 3. Instalasi

1. Salin folder `lab10_php_oop` ke docroot: `C:\xampp\htdocs\` (XAMPP) 
2. Jalankan Apache dan MySQL.
3. Impor `database.sql` (lihat bagian 4).
4. Pastikan `mod_rewrite` aktif dan `AllowOverride All` berlaku untuk docroot.
5. Buka `http://localhost/lab10_php_oop/`.

Jika nama folder berbeda, ubah `RewriteBase` pada `.htaccess`.

## 4. Konfigurasi Database

Impor lewat phpMyAdmin (menu **Import**, pilih `database.sql`) atau terminal:

```bash
mysql -u root < database.sql
```

Script membuat database `latihan_oop`, tabel `users`, `kategori`, `artikel`, serta data contoh. Sesuaikan `config.php`:

```php
$config = [
    "host" => "localhost",
    "username" => "root",
    "password" => "",
    "db_name" => "latihan_oop"
];
```

> Akun `root` tanpa password hanya untuk komputer lokal. Jangan mengunggah kredensial produksi ke repository publik.

## 5. Struktur Folder

![Struktur direktori](screenshots/31-struktur-direktori.png)

| Bagian | Tanggung jawab |
|---|---|
| `index.php` | Front controller dan router |
| `config.php` | Konfigurasi koneksi database |
| `class/` | Class library (`Form`, `Database`, `Mahasiswa`, `Produk`) |
| `module/` | Halaman fitur per modul |
| `template/` | Header, sidebar, dan footer |
| `assets/` | CSS |
| `.htaccess` | URL rewrite dan pembatasan akses |
| `screenshots/` | Bukti hasil praktikum |

## 6. Praktik dan Latihan

Semua alamat diawali `http://localhost/lab10_php_oop/`.

### 6.1 Class Mobil — `mobil.php`

Dua object dibuat dari satu class. Mengubah warna `$mobilA` tidak mengubah `$mobilB`.

![Kode class Mobil](screenshots/32-kode-class-mobil.png)
![Hasil class Mobil](screenshots/01-class-mobil.png)

### 6.2 Latihan 1: Class dan Object — `mahasiswa.php`

Class `Mahasiswa` memiliki property `nim`, `nama`, `programStudi`, constructor, `tampilkanData()`, dan `ubahProgramStudi()`. Hanya object kedua yang diubah, sehingga terbukti setiap object independen.

![Latihan 1](screenshots/02-latihan1-mahasiswa.png)

### 6.3 Class Form

![Kode class Form](screenshots/33-kode-class-form.png)

Penggunaan class Form:

![Kode penggunaan Form](screenshots/34-kode-penggunaan-form.png)

### 6.4 Latihan 2: Pengembangan Form — `form_input.php`

Form memiliki field tanggal lahir, atribut `required`, dan nilai default pada select serta textarea. Data diterima `proses_form.php`, divalidasi di server, lalu ditampilkan dengan escaping HTML. Password disamarkan.

| Form awal | Form terisi |
|---|---|
| ![Form](screenshots/03-latihan2-form.png) | ![Form terisi](screenshots/04-latihan2-form-terisi.png) |

Hasil POST (tag `<b>` tampil sebagai teks, checkbox mengirim dua nilai):

![Hasil POST](screenshots/05-latihan2-hasil-post.png)

### 6.5 Class Database dan Koneksi — `test_koneksi.php`

![Kode class Database](screenshots/35-kode-class-database.png)

Koneksi berhasil:

![Koneksi berhasil](screenshots/06-koneksi-database.png)

Koneksi gagal (MariaDB sengaja dimatikan):

![Koneksi gagal](screenshots/38-koneksi-gagal.png)

### 6.6 Latihan 3: Operasi Database — `latihan_database.php`

Insert berhasil:

![Insert](screenshots/07-latihan3-insert.png)

Insert gagal karena email duplikat:

![Gagal](screenshots/08-latihan3-gagal.png)

Delete berhasil:

![Delete](screenshots/09-latihan3-delete.png)

**Mengapa input tidak boleh digabungkan langsung ke string SQL?** Input dapat berisi potongan perintah SQL yang mengubah arti query (SQL injection), misalnya membaca atau menghapus data. Prepared statement mengirim struktur query dan nilai secara terpisah, sehingga input diperlakukan sebagai data.

### 6.7 Integrasi Form dan Database — `tambah_user.php`

![Integrasi Form dan Database](screenshots/10-integrasi-form-database.png)

### 6.8 Pengayaan A: Class Produk — `produk.php`

Property bersifat `private`. Perubahan hanya lewat `ubahHarga()` dan `tambahStok()`, yang menolak nilai negatif.

![Class Produk](screenshots/11-pengayaan-produk.png)

## 7. Aplikasi Modular (Tugas Integrasi Utama)

### Alur kerja

```text
Browser -> Apache + .htaccess -> index.php (router)
        -> class library -> whitelist route -> module/<modul>/<halaman>.php
        -> template header + konten + footer -> Response HTML
```

### Template

![Kode template](screenshots/36-kode-template.png)

### Routing

![Kode router dan htaccess](screenshots/37-kode-routing.png)

Halaman tidak ditemukan (`/admin/rahasia`):

![404](screenshots/29-routing-404.png)

## 8. Daftar Route

| URL (setelah `/lab10_php_oop/`) | Metode | Akses | Fungsi |
|---|---|---|---|
| _(kosong)_ atau `artikel/index` | GET | Publik | Daftar artikel |
| `artikel/tambah` | GET, POST | Login | Tambah artikel |
| `artikel/ubah?id=1` | GET, POST | Login | Ubah artikel |
| `artikel/hapus` | POST | Login | Hapus artikel |
| `kategori/index` | GET | Publik | Daftar kategori |
| `kategori/tambah` | GET, POST | Login | Tambah kategori |
| `kategori/ubah?id=1` | GET, POST | Login | Ubah kategori |
| `kategori/hapus` | POST | Login | Hapus kategori |
| `user/index` | GET | Login | Daftar user |
| `user/tambah` | GET, POST | Login | Tambah user |
| `user/ubah?id=1` | GET, POST | Login | Ubah user |
| `user/hapus` | POST | Login | Hapus user |
| `auth/register` | GET, POST | Publik | Registrasi (role selalu `user`) |
| `auth/login` | GET, POST | Publik | Login |
| `auth/logout` | POST | Login | Logout (GET hanya dialihkan) |
| `dashboard/index` | GET | Login | Dashboard |
| `profil/index` | GET | Login | Profil dari session |
| `admin/kelola` | GET | Role `admin` | Daftar pengguna beserta role |
| `artikel/api-demo` | GET | Publik | Halaman demo Fetch ke API (Praktikum 12) |
| Route lain atau ID tidak ada | — | — | 404 |

## 9. Pengujian CRUD

### Artikel

**Read**
![Daftar artikel](screenshots/12-artikel-index.png)

**Form tambah**
![Tambah artikel](screenshots/13-artikel-tambah-form.png)

**Validasi server (input tidak hilang)**
![Validasi](screenshots/14-artikel-validasi.png)

**Create, dengan tanda kutip dan karakter khusus**
![Create](screenshots/15-artikel-create-sukses.png)

**Form ubah terisi data lama**
![Form ubah](screenshots/16-artikel-ubah-form.png)

**Update**
![Update](screenshots/17-artikel-update-sukses.png)

**Delete**
![Delete](screenshots/18-artikel-delete-sukses.png)

### Kategori (Pengayaan D)

**Read**
![Daftar kategori](screenshots/19-kategori-index.png)

**Create**
![Create kategori](screenshots/20-kategori-create.png)

**Form ubah**
![Ubah kategori](screenshots/21-kategori-ubah-form.png)

**Update**
![Update kategori](screenshots/22-kategori-update.png)

**Delete ditolak karena kategori masih dipakai artikel**
![Hapus ditolak](screenshots/23-kategori-hapus-ditolak.png)

### User

**Read**
![Daftar user](screenshots/24-user-index.png)

**Validasi email**
![Validasi user](screenshots/25-user-validasi.png)

**Create**
![Create user](screenshots/26-user-create.png)

**Update**
![Update user](screenshots/27-user-update.png)

**Delete**
![Delete user](screenshots/28-user-delete.png)

### Tampilan layar kecil

<img src="screenshots/30-tampilan-mobile.png" alt="Tampilan mobile" width="320">

## 10. Langkah dan Hasil Pengujian

| No | Langkah | Hasil yang diharapkan | Status |
|---|---|---|---|
| 1 | Buka `mobil.php`, `mahasiswa.php`, `produk.php` | Object tampil dan independen; harga negatif ditolak | Berhasil |
| 2 | Kirim `form_input.php` | Semua jenis input diterima dan di-escape | Berhasil |
| 3 | Buka `test_koneksi.php` saat database hidup dan mati | Pesan berhasil / gagal | Berhasil |
| 4 | Insert, email duplikat, delete pada `latihan_database.php` | Pesan sesuai hasil | Berhasil |
| 5 | CRUD artikel, kategori, user | Data di database berubah sesuai aksi | Berhasil |
| 6 | Input kutip, `<script>`, teks mirip SQL, emoji | Tersimpan utuh dan tampil sebagai teks | Berhasil |
| 7 | Kirim form tidak lengkap / email salah | Pesan error, input tetap ada | Berhasil |
| 8 | Hapus kategori yang dipakai | Ditolak dengan pesan | Berhasil |
| 9 | Hapus via GET atau token CSRF palsu | Data tidak terhapus | Berhasil |
| 10 | Buka `admin/rahasia` dan `artikel/ubah?id=999` | HTTP 404 | Berhasil |
| 11 | Buka `config.php`, `class/Database.php`, file modul | HTTP 403 | Berhasil |

## 11. Kendala dan Solusi

| Kendala | Solusi |
|---|---|
| Contoh router memuat header sebelum modul, sehingga redirect setelah simpan berisiko gagal (`headers already sent`) | Output modul ditampung dengan `ob_start()`, template dikirim belakangan |
| PHP 8.1+ melempar `mysqli_sql_exception`, sehingga pengecekan `connect_error` saja tidak cukup | Koneksi dibungkus `try/catch` dan diubah menjadi `RuntimeException` |
| Email atau nama kategori duplikat menimbulkan exception | Kode error 1062 ditangkap dan ditampilkan sebagai pesan |
| Kategori yang dipakai artikel tidak bisa dihapus (foreign key) | Kode error 1451 ditangkap dan diberi pesan penjelasan |
| `required` pada setiap checkbox akan mewajibkan semua kotak dicentang | `required` tidak dipasang pada checkbox; validasi dilakukan di server bila wajib |
| Saat diuji, `functions.php` masih bisa dibuka langsung | Ditambahkan ke aturan penolakan di `.htaccess` |
| Pada MariaDB Linux, akun `root` memakai autentikasi socket sehingga PHP di Apache tidak bisa login tanpa password | Metode autentikasi `root` lokal disesuaikan agar sama seperti bawaan XAMPP |

## 12. Jawaban Pertanyaan Pemahaman

**1. Perbedaan class dan object.**
Class adalah cetak biru yang mendefinisikan property dan method. Object adalah instance nyata dari class. Contoh: `Mobil` adalah class, sedangkan `$mobilA = new Mobil()` dan `$mobilB = new Mobil("Hijau", "Toyota", 250000000)` adalah dua object dengan data berbeda.

**2. Fungsi constructor dan kapan `__construct()` dijalankan.**
Constructor menyiapkan keadaan awal object, misalnya mengisi property. `__construct()` dijalankan otomatis saat object dibuat dengan `new`.

**3. Perbedaan public, private, dan protected.**
`public` dapat diakses dari dalam dan luar class. `private` hanya dari class yang mendeklarasikannya. `protected` dari class itu sendiri dan class turunannya.

**4. Fungsi `$this`.**
`$this` merujuk pada object yang sedang menjalankan method, sehingga property dan method miliknya dapat diakses, misalnya `$this->warna`.

**5. Mengapa class library tidak menghasilkan halaman saat dibuka?**
File class hanya berisi deklarasi. Tidak ada object yang dibuat atau method yang dipanggil untuk mencetak output.

**6. Alur penggunaan class Form.**
Muat file dengan `require_once`, buat object `new Form(action, teksTombol)`, daftarkan field dengan `addField()`, lalu panggil `displayForm()` di bagian HTML.

**7. Tanggung jawab class Database.**
Membuat koneksi, mengatur charset, menjalankan operasi baca, tambah, ubah, hapus, dan menutup koneksi.

**8. Mengapa konfigurasi dipisahkan?**
Pengaturan dapat diganti tanpa mengubah kode class, tiap lingkungan dapat memiliki konfigurasi sendiri, dan kredensial lebih mudah dijaga agar tidak ikut dipublikasikan.

**9. Perbedaan module dan template.**
Module berisi fitur atau konten suatu halaman. Template berisi komponen layout bersama (header, sidebar, footer) yang membungkus konten module.

**10. Fungsi `index.php` sebagai front controller.**
Menjadi satu gerbang masuk request: memuat class, memulai session, membaca URL, memilih route, dan menyusun respons.

**11. Bagaimana `.htaccess` meneruskan URL ke `index.php`?**
Jika URL bukan file (`!-f`) dan bukan folder (`!-d`) yang ada, `RewriteRule ^(.*)$ index.php/$1 [QSA,L]` meneruskannya ke `index.php`. Path tersedia di `PATH_INFO`, query string dipertahankan oleh `QSA`.

**12. Mengapa router perlu whitelist?**
Agar hanya file yang direncanakan yang dapat dijalankan. Membentuk path file langsung dari URL membuka peluang pemanggilan file lain.

**13. Risiko SQL injection dan peran prepared statement.**
Penyerang dapat menyisipkan perintah SQL untuk membaca, mengubah, atau menghapus data, atau melewati autentikasi. Prepared statement memisahkan query dari nilai (`?` dan `bind_param`), sehingga nilai tidak dieksekusi sebagai SQL. Nama tabel dan kolom tidak bisa menjadi parameter, jadi harus dibatasi dengan whitelist.

**14. Alur request hingga konten tampil.**
Browser meminta `/lab10_php_oop/artikel/tambah` → Apache menerapkan rewrite → `index.php` memuat class dan membaca `PATH_INFO` → route `artikel/tambah` dicocokkan dengan whitelist → module dijalankan memakai `Form` dan `Database` → konten dibungkus header dan footer → HTML dikirim ke browser.

## 13. Praktikum 11: Autentikasi dan Manajemen Sesi

Praktikum 11 menambahkan registrasi, login, logout, session, dan pembatasan akses ke project di atas tanpa mengubah CRUD, class `Form`, class `Database`, template, maupun routing whitelist.

### 13.1 Perubahan struktur

```text
lab10_php_oop/
├── index.php                  [DIUBAH] muat Auth, route baru, protectedRoutes, roleRoutes
├── database.sql               [DIUBAH] tabel users + password_hash, role
├── database_praktikum11.sql   [BARU]   migrasi untuk database yang sudah ada
├── class/
│   ├── Database.php           [DIUBAH] + findUserByEmail, registerUser, getAllUsersWithRole
│   └── Auth.php               [BARU]
├── module/
│   ├── auth/                  [BARU]   register.php, login.php, logout.php
│   ├── dashboard/index.php    [BARU]
│   ├── profil/index.php       [BARU]
│   ├── admin/kelola.php       [BARU]   khusus role admin
│   └── user/hapus.php         [DIUBAH] tidak boleh menghapus akun yang sedang login
├── template/sidebar.php       [DIUBAH] menu sesuai status login dan role
└── assets/style.css           [DIUBAH] gaya tombol logout di sidebar
```

### 13.2 Skema tabel `users`

| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | INT, AUTO_INCREMENT, PRIMARY KEY | |
| `nama` | VARCHAR(100), NOT NULL | |
| `email` | VARCHAR(120), NOT NULL, UNIQUE | |
| `password_hash` | VARCHAR(255), **NULL** | Hasil `password_hash()`. Boleh NULL agar CRUD user lama (tanpa password) tetap jalan; akun tanpa hash tidak bisa login |
| `role` | VARCHAR(20), NOT NULL, DEFAULT `'user'` | `user` atau `admin` |

Database baru: impor `database.sql`. Database lama: jalankan `database_praktikum11.sql` satu kali di phpMyAdmin.

### 13.3 Akun uji

Tidak ada password asli yang disimpan di repository. Buat akun lewat `auth/register`, lalu jadikan admin lewat phpMyAdmin (form registrasi publik tidak menyediakan pilihan role):

```sql
UPDATE users SET role = 'admin' WHERE email = 'admin@example.com';
```

| Email | Password | Role |
|---|---|---|
| `admin@example.com` | _dibuat sendiri saat registrasi_ | admin (diubah lewat SQL) |
| `user@example.com` | _dibuat sendiri saat registrasi_ | user |

### 13.4 Langkah menjalankan

1. Salin folder ke `htdocs` (XAMPP) atau `www` (Laragon), jalankan Apache dan MySQL.
2. Impor `database.sql` (database baru) atau jalankan `database_praktikum11.sql` (database lama).
3. Sesuaikan `config.php` dan `RewriteBase` pada `.htaccess` bila nama folder berbeda.
4. Buka `http://localhost/lab10_php_oop/auth/register`, daftar, lalu login.

### 13.5 Ringkasan keamanan

| Aspek | Penerapan |
|---|---|
| Password | `password_hash(PASSWORD_DEFAULT)` dan `password_verify()`; hash tidak disimpan ke session |
| Query | Prepared statement untuk semua input |
| Session | `session_start()` di `index.php` sebelum output; `session_regenerate_id(true)` setelah login; cookie `HttpOnly` dan `SameSite=Lax`; `use_strict_mode` aktif |
| Logout | POST + token CSRF; session, cookie, dan data dihapus |
| Role | `role` tidak pernah dibaca dari input; `registerUser()` selalu menyimpan `user`; route admin dijaga `Auth::requireRole('admin')` di router |
| Pesan login | Umum ("Email atau password tidak sesuai") agar tidak membocorkan email terdaftar |
| Output | Seluruh data pengguna dilewatkan `e()` (`htmlspecialchars`) |

### 13.6 Pengujian

Bukti pengujian ada di `screenshots/` (nomor 39 sampai 60, lihat bagian 13.7). Daftar URL akses ada pada dokumen terpisah `AKSES_URL.md`.

| No | Skenario | Hasil yang diharapkan | Status |
|---|---|---|---|
| 1 | Buka `auth/register` | Form registrasi tampil | ☐ |
| 2 | Registrasi data kosong / email tidak valid | Ditolak server | ☐ |
| 3 | Password kurang dari 8 karakter | Ditolak | ☐ |
| 4 | Email sudah dipakai | Pesan "Email sudah terdaftar" | ☐ |
| 5 | Registrasi valid | Tersimpan, `password_hash` berawalan `$2y$`, role `user` | ☐ |
| 6 | Login password salah | Ditolak dengan pesan umum | ☐ |
| 7 | Login benar | Session dibuat, dashboard tampil | ☐ |
| 8 | Dashboard / tambah artikel tanpa login | Dialihkan ke login | ☐ |
| 9 | Refresh dashboard | Tetap login | ☐ |
| 10 | Logout lalu buka dashboard | Dialihkan ke login | ☐ |
| 11 | Route tak terdaftar (`admin/rahasia`) | 404 | ☐ |
| 12 | User biasa membuka `admin/kelola` | 403 | ☐ |
| 13 | Admin membuka `admin/kelola` | Daftar pengguna tampil | ☐ |
| 14 | Kirim `role=admin` pada form registrasi | Diabaikan, role tetap `user` | ☐ |

### 13.7 Bukti pengujian Praktikum 11

![Struktur direktori](screenshots/39-p11-struktur-direktori.png)
![Struktur tabel users](screenshots/40-p11-tabel-users.png)
![Kode Database](screenshots/41-p11-kode-database.png)
![Kode Auth](screenshots/42-p11-kode-auth.png)
![Kode index](screenshots/43-p11-kode-index.png)
![Kode login dan register](screenshots/44-p11-kode-login-register.png)
![Form registrasi](screenshots/45-p11-registrasi-form.png)
![Validasi registrasi](screenshots/46-p11-registrasi-validasi.png)
![Email ganda](screenshots/46b-p11-registrasi-email-ganda.png)
![Registrasi berhasil](screenshots/47-p11-registrasi-berhasil.png)
![Hash password di database](screenshots/48-p11-hash-password.png)
![Login gagal](screenshots/49-p11-login-gagal.png)
![Login dan dashboard](screenshots/50-p11-login-dashboard.png)
![Cookie session](screenshots/51-p11-cookie-session.png)
![Akses tanpa login](screenshots/52-p11-akses-tanpa-login.png)
![Sidebar](screenshots/53-p11-sidebar-login-logout.png)
![Logout](screenshots/54-p11-logout.png)
![Profil](screenshots/55-p11-profil.png)
![Role user ditolak (403)](screenshots/56-p11-role-403.png)
![Set role admin](screenshots/57-p11-set-admin-sql.png)
![Halaman admin](screenshots/58-p11-admin-kelola.png)
![Route 404](screenshots/59-p11-route-404.png)
![CRUD setelah login](screenshots/60-p11-crud-setelah-login.png)

## 14. Praktikum 12: Integrasi API, REST, JSON, dan Fetch

Praktikum 12 menambahkan endpoint REST API untuk artikel dan halaman yang memanggilnya dengan Fetch, di project yang sama. CRUD, login, template, dan routing dari Praktikum 10 dan 11 tidak diubah (hanya ditambah satu route dan satu menu).

### 14.1 Perubahan struktur

```text
lab10_php_oop/
├── api/
│   └── artikel.php            [BARU]   endpoint JSON (GET, POST, PUT, PATCH, DELETE)
├── assets/
│   ├── js/artikel-api.js      [BARU]   Fetch: ambil, kirim, dan hapus data
│   └── style.css              [DIUBAH] gaya daftar artikel dari API
├── class/Database.php         [DIUBAH] + getArtikelApi, getArtikelApiById, createArtikel
├── module/artikel/api-demo.php [BARU]  halaman pemanggil API
├── index.php                  [DIUBAH] + route artikel/api-demo
├── template/sidebar.php       [DIUBAH] + menu "Demo API (Fetch)"
├── .htaccess                  [DIUBAH] laporan P12 ikut diblokir dari akses langsung
├── LAPORAN_PRAKTIKUM_12.md    [BARU]
└── screenshots/               [BARU]   nomor 61 sampai 83
```

Tidak ada perubahan tabel, jadi `database.sql` tetap dipakai apa adanya.

### 14.2 Endpoint

Base URL: `http://localhost/lab10_php_oop/api/artikel.php`

| Method | URL | Akses | Fungsi | Status sukses |
|---|---|---|---|---|
| GET | `api/artikel.php` | Publik | Daftar artikel (terbaru dulu) | 200 |
| GET | `api/artikel.php?id=5` | Publik | Satu artikel | 200 |
| POST | `api/artikel.php` | Login + CSRF | Tambah artikel | 201 |
| PUT | `api/artikel.php?id=5` | Login + CSRF | Ganti seluruh data artikel | 200 |
| PATCH | `api/artikel.php?id=5` | Login + CSRF | Ubah sebagian data | 200 |
| DELETE | `api/artikel.php?id=5` | Login + CSRF | Hapus artikel | 200 |

Method lain dijawab 405 beserta header `Allow`.

### 14.3 Format request dan response

Body POST dan PUT (JSON). PATCH cukup mengirim field yang diubah.

```json
{
  "judul": "Belajar REST API dengan Fetch",
  "isi": "Artikel ini dikirim sebagai JSON.",
  "kategori_id": 1,
  "status": "terbit",
  "tag": "PHP,Keamanan"
}
```

`judul`, `isi`, dan `kategori_id` wajib. `status` boleh `draft` (bawaan) atau `terbit`. `tag` boleh kosong.

Response sukses (GET):

```json
{
  "success": true,
  "data": [
    {"id": 3, "judul": "Belajar REST API dengan Fetch", "isi": "...", "kategori_id": 1,
     "kategori": "Pemrograman", "status": "terbit", "tag": "PHP,Keamanan",
     "dibuat_pada": "2026-12-14 11:20:31"}
  ]
}
```

Response sukses (POST, status 201): `{"success":true,"message":"Artikel berhasil ditambahkan","id":3}`

Response gagal selalu berbentuk `{"success":false,"message":"..."}`:

| Status | Kapan |
|---|---|
| 400 | Judul/isi kosong, kategori atau status tidak valid, ID tidak valid, body bukan JSON |
| 401 | Belum login (tulis data) |
| 403 | Token CSRF tidak ada atau salah |
| 404 | Artikel dengan ID itu tidak ada |
| 405 | Method tidak didukung |
| 500 | Kesalahan server atau database (pesan umum, detail hanya di log) |

### 14.4 Autentikasi dan CSRF

- Endpoint tulis memakai session yang sama dengan aplikasi (cookie `PHPSESSID`), jadi harus login lewat `auth/login` dulu. Tanpa login, jawabannya 401 JSON, bukan redirect ke halaman login.
- Karena memakai cookie, request tulis juga wajib membawa header `X-CSRF-Token`. Nilainya diambil dari `$_SESSION["csrf"]` dan diberikan ke JavaScript lewat atribut `data-csrf` pada halaman demo.
- Pengguna yang sudah login boleh menulis artikel, sama seperti CRUD web pada Praktikum 11 (belum ada pembatasan per pemilik atau role).

### 14.5 Cara menjalankan

1. Pastikan Praktikum 10 dan 11 sudah berjalan (database `latihan_oop`, `config.php`, `RewriteBase` di `.htaccess`).
2. Buka `http://localhost/lab10_php_oop/api/artikel.php` dan pastikan keluar JSON.
3. Daftar dan login lewat `auth/register` dan `auth/login`.
4. Buka `http://localhost/lab10_php_oop/artikel/api-demo` (atau menu **Demo API (Fetch)**), isi form, lalu klik Simpan Artikel.
5. Untuk menguji PUT, PATCH, dan DELETE gunakan Postman/Thunder Client dengan cookie sesi dan header `X-CSRF-Token`, atau tombol Hapus pada halaman demo.

### 14.6 Pengujian

| No | Skenario | Hasil yang diharapkan | Status |
|---|---|---|---|
| 1 | GET endpoint artikel | 200 dan JSON daftar artikel | ✔ |
| 2 | GET saat tabel kosong | `data` berupa array kosong | ✔ |
| 3 | POST tanpa judul/isi | 400 dan pesan validasi | ✔ |
| 4 | POST tanpa login | 401 dan JSON, bukan redirect | ✔ |
| 5 | POST valid setelah login | 201 dan data tersimpan | ✔ |
| 6 | Method tidak didukung | 405 | ✔ |
| 7 | Database tidak tersedia | 500 dengan pesan umum | ✔ |
| 8 | Fetch gagal jaringan | Pesan error terlihat di halaman | ✔ |
| 9 | Data berisi karakter HTML | Tampil sebagai teks | ✔ |
| 10 | PUT, PATCH, DELETE, CSRF salah | 200 / 200 / 200 / 403 | ✔ |
| 11 | CRUD dan login Praktikum 10–11 | Tetap berjalan | ✔ |

### 14.7 Bukti pengujian Praktikum 12

![Struktur direktori](screenshots/61-p12-struktur-direktori.png)
![Kode api/artikel.php bagian 1](screenshots/62-p12-kode-api-artikel-bagian1.png)
![Kode api/artikel.php bagian 2](screenshots/63-p12-kode-api-artikel-bagian2.png)
![Kode Database](screenshots/64-p12-kode-database.png)
![Kode Fetch](screenshots/65-p12-kode-fetch-js.png)
![Kode halaman demo dan route](screenshots/66-p12-kode-demo-route.png)
![JSON daftar artikel](screenshots/67-p12-json-get-daftar.png)
![JSON 404](screenshots/68-p12-json-404.png)
![JSON tabel kosong](screenshots/69-p12-json-tabel-kosong.png)
![Halaman demo memuat daftar](screenshots/70-p12-demo-memuat-daftar.png)
![Empty state](screenshots/71-p12-demo-empty-state.png)
![Error state](screenshots/72-p12-demo-error-state.png)
![POST tanpa login](screenshots/73-p12-post-tanpa-login.png)
![POST validasi gagal](screenshots/74-p12-post-validasi-gagal.png)
![POST berhasil](screenshots/75-p12-post-berhasil.png)
![Data tersimpan di database](screenshots/76-p12-db-bukti-tersimpan.png)
![Karakter HTML tampil sebagai teks](screenshots/77-p12-xss-sebagai-teks.png)
![Hapus lewat Fetch](screenshots/78-p12-hapus-via-fetch.png)
![Network](screenshots/79-p12-network-tab.png)
![Tabel hasil uji](screenshots/80-p12-tabel-hasil-uji.png)
![Database tidak tersedia](screenshots/81-p12-db-down-500.png)
![CRUD Praktikum 10-11 tetap jalan](screenshots/82-p12-crud-p10-p11-utuh.png)
![Route lama tetap diproteksi](screenshots/83-p12-route-lama-tetap-diproteksi.png)
