# Laporan Praktikum 11: Autentikasi dan Manajemen Sesi PHP

| | |
|---|---|
| Nama | _Ananda Safitri_ |
| NIM | _312510257_ |
| Kelas | _I251C_ |
| Mata Kuliah | Pemrograman Web |
| Project | `lab10_php_oop` (lanjutan Praktikum 10) |

## 1. Tujuan

Menambahkan registrasi, login, logout, session, dan pembatasan akses (login dan role) ke aplikasi modular Praktikum 10 tanpa merusak CRUD artikel, kategori, dan user.

## 2. Ringkasan Implementasi

| File | Perubahan | Fungsi |
|---|---|---|
| `database.sql`, `database_praktikum11.sql` | Kolom `password_hash` (NULL) dan `role` (default `user`) | Menyimpan hash dan hak akses |
| `class/Database.php` | `findUserByEmail()`, `registerUser()`, `getAllUsersWithRole()` | Query prepared statement untuk autentikasi |
| `class/Auth.php` | `check()`, `user()`, `hasRole()`, `requireLogin()`, `requireRole()` | Pemeriksaan login dan role terpusat |
| `index.php` | Memuat `Auth`, mendaftarkan route baru, `$protectedRoutes`, `$roleRoutes`, pengaturan cookie session | Gerbang akses di sisi server |
| `module/auth/*` | `register.php`, `login.php`, `logout.php` | Alur akun |
| `module/dashboard`, `module/profil` | Halaman terproteksi | Menampilkan data dari session |
| `module/admin/kelola.php` | Route khusus admin | Latihan hak akses |
| `template/sidebar.php` | Menu menyesuaikan status login dan role | Navigasi |
| `module/user/hapus.php` | Menolak penghapusan akun sendiri | Mencegah pengguna menghapus akun yang sedang dipakai |

### Keputusan desain yang menyimpang dari contoh modul

| Keputusan | Alasan |
|---|---|
| `password_hash` dibuat `NULL`, bukan `NOT NULL` | Tabel sudah berisi data dan CRUD user lama hanya mengisi nama dan email; `NOT NULL` membuat "Tambah User" gagal. Akun tanpa hash ditolak saat login |
| Redirect memakai `BASE_URL`, bukan `/Lab10Web/` | Folder project bernama `lab10_php_oop`; `BASE_URL` dihitung otomatis |
| Logout memakai POST + token CSRF | Logout mengubah state; konsisten dengan route `hapus` di project ini |
| Modul memakai `$db` dari `index.php` | `index.php` sudah membuat objek `Database` untuk setiap route |
| Pemeriksaan akses dilakukan di router sebelum modul dijalankan | Satu tempat untuk seluruh aturan akses, dan redirect berjalan sebelum ada output |
| Memakai class `Form` untuk form registrasi dan login | Mempertahankan class library Praktikum 10 |
| `user/index` ikut diproteksi | Daftar user menampilkan email seluruh pengguna |

## 3. Skema dan Route

Lihat `README.md` bagian 13.2 (skema `users`) dan bagian 8 (daftar route).

## 4. Pengujian

Gunakan tabel skenario pada `README.md` bagian 13.6. Isi kolom status setelah Anda mencoba sendiri.

### Screenshot baru Praktikum 11 (lanjutan nomor 38)

Simpan di `screenshots/` dengan nama berikut, lalu sisipkan ke laporan sesuai urutan.

| File | Bukti | Diambil dari |
|---|---|---|
| `39-p11-struktur-direktori.png` | Explorer: `class/Auth.php`, `module/auth/`, `module/dashboard/`, `module/profil/`, `module/admin/` | VS Code |
| `40-p11-tabel-users.png` | Tab Structure tabel `users`: kolom `password_hash` dan `role` | phpMyAdmin |
| `41-p11-kode-database.png` | Method `findUserByEmail()` dan `registerUser()` | VS Code |
| `42-p11-kode-auth.png` | Isi `class/Auth.php` | VS Code |
| `43-p11-kode-index.png` | `index.php`: `$routes`, `$protectedRoutes`, `$roleRoutes`, pemeriksaan akses | VS Code |
| `44-p11-kode-login-register.png` | `password_hash()`, `password_verify()`, `session_regenerate_id(true)` | VS Code |
| `45-p11-registrasi-form.png` | Form registrasi (`auth/register`) | Browser |
| `46-p11-registrasi-validasi.png` | Validasi gagal: kosong, password pendek, email ganda | Browser |
| `47-p11-registrasi-berhasil.png` | Registrasi valid, diarahkan ke login dengan pesan sukses | Browser |
| `48-p11-hash-password.png` | Tab Browse `users`: `password_hash` berawalan `$2y$`, role `user` | phpMyAdmin |
| `49-p11-login-gagal.png` | Login password salah, pesan umum | Browser |
| `50-p11-login-dashboard.png` | Login berhasil, dashboard menampilkan nama, email, role | Browser |
| `51-p11-cookie-session.png` | Cookie `PHPSESSID` sebelum dan sesudah login (nilai berganti) | DevTools > Application > Cookies |
| `52-p11-akses-tanpa-login.png` | `dashboard/index` dan `artikel/tambah` tanpa login, dialihkan ke login | Browser |
| `53-p11-sidebar-login-logout.png` | Sidebar sebelum login (Login, Registrasi) dan sesudah login (Dashboard, Profil, Logout) | Browser |
| `54-p11-logout.png` | Setelah logout, dashboard kembali dialihkan ke login | Browser |
| `55-p11-profil.png` | Halaman profil dari session | Browser |
| `56-p11-role-403.png` | User biasa membuka `admin/kelola`, muncul 403 | Browser |
| `57-p11-set-admin-sql.png` | Perintah `UPDATE users SET role='admin' ...` dan hasilnya | phpMyAdmin, tab SQL |
| `58-p11-admin-kelola.png` | Admin membuka `admin/kelola` | Browser |
| `59-p11-route-404.png` | Route tak terdaftar, mis. `admin/rahasia` | Browser |
| `60-p11-crud-setelah-login.png` | Tambah artikel berhasil setelah login (CRUD lama utuh) | Browser |

### Screenshot lama yang sebaiknya diambil ulang

Isinya berubah karena Praktikum 11, jadi gambar lama tidak lagi cocok dengan kode.

| File lama | Alasan |
|---|---|
| `31-struktur-direktori.png` | Ada folder dan file baru |
| `35-kode-class-database.png` | Ada method autentikasi |
| `36-kode-template.png` | `sidebar.php` berubah |
| `37-kode-routing.png` | `index.php` berubah |
| `24` sampai `28` (CRUD user) | Sekarang butuh login; tampilan sidebar juga berubah (opsional) |

Screenshot `01` sampai `23`, `29`, `30`, `32`, `33`, `34`, dan `38` tetap berlaku.

## 5. Kendala dan Solusi

Berikut kendala yang muncul saat mengintegrasikan fitur ini. Ganti atau tambahkan dengan kendala yang Anda alami sendiri.

| Kendala | Penyebab | Solusi |
|---|---|---|
| "Tambah User" lama gagal setelah kolom `password_hash` ditambahkan `NOT NULL` | `insertUser()` hanya mengisi `nama` dan `email` | `password_hash` dibuat `NULL`; login menolak akun tanpa hash |
| `Headers already sent` saat redirect setelah login/logout | Redirect dikirim setelah template menghasilkan output | Output modul ditampung `ob_start()` dan pemeriksaan akses dijalankan sebelum template; `session_start()` ada di awal `index.php` |
| Redirect ke `/Lab10Web/...` menghasilkan 404 | Contoh modul memakai nama folder lain | Redirect memakai `BASE_URL` yang dihitung dari `SCRIPT_NAME` |
| Role admin bisa dipalsukan lewat form | Jika `role` dibaca dari `$_POST` | `registerUser()` mengisi `'user'` secara tetap dan `$_POST["role"]` tidak pernah dibaca |

## 6. Jawaban Pertanyaan Pemahaman

**1. Apa perbedaan autentikasi dan otorisasi?**
Autentikasi memastikan siapa pengguna itu (misalnya memeriksa email dan password). Otorisasi menentukan apa yang boleh dilakukan pengguna yang sudah dikenali (misalnya hanya admin yang boleh membuka `admin/kelola`). Autentikasi terjadi lebih dulu, otorisasi sesudahnya.

**2. Mengapa password tidak boleh disimpan sebagai teks biasa?**
Jika database bocor, semua password langsung terbaca dan bisa dipakai untuk masuk, termasuk ke layanan lain karena banyak orang memakai password yang sama. Hash adalah representasi satu arah yang tidak bisa dibalikkan menjadi password asli.

**3. Apa perbedaan `password_hash()` dan `password_verify()`?**
`password_hash()` mengubah password menjadi hash beserta salt acak dan pengaturan biaya, dipakai saat registrasi. `password_verify()` membandingkan password yang diketik dengan hash tersimpan, dipakai saat login. Hash yang sama password-nya bisa berbeda tiap kali dibuat karena salt, sehingga hash tidak boleh dibandingkan dengan `==`.

**4. Apa fungsi `session_start()` dan mengapa dipanggil sebelum output?**
Fungsi ini memulai atau melanjutkan session, yaitu membaca cookie session ID dan memuat `$_SESSION` dari server. Session mengirim header (cookie), sedangkan header hanya bisa dikirim sebelum ada output HTML atau spasi; jika terlambat muncul `Headers already sent`. Karena itu ia dipanggil di awal `index.php`.

**5. Mengapa `session_regenerate_id(true)` dipanggil setelah login?**
Untuk mencegah session fixation, yaitu penyerang yang menanam session ID yang sudah ia ketahui lalu menunggu korban login. Dengan ID baru setelah login, ID lama tidak lagi berlaku (parameter `true` menghapus session lama).

**6. Data apa yang layak disimpan ke session?**
Data minimal untuk identitas dan otorisasi: `id`, `nama`, `email`, dan `role`. Password dan `password_hash` tidak boleh disimpan di session.

**7. Mengapa route dashboard harus diperiksa di sisi server?**
Semua yang ada di browser bisa dimanipulasi: pengguna bisa mengetik URL langsung atau mengirim request sendiri. Hanya pemeriksaan di server (`Auth::requireLogin()` di router) yang tidak bisa dilewati.

**8. Apa perbedaan menyembunyikan menu dan membatasi akses route?**
Menyembunyikan menu hanya mengatur tampilan; halaman tetap bisa dibuka bila URL diketik langsung. Membatasi akses route membuat server menolak request (alihkan ke login atau 403) walaupun URL diketahui. Keduanya dipakai bersama, tetapi hanya yang kedua yang menjadi pengaman.

**9. Mengapa role tidak boleh dipilih bebas saat registrasi publik?**
Siapa pun bisa mendaftar dan mengubah isian form atau mengirim request sendiri, sehingga bisa menjadikan dirinya admin (eskalasi hak akses). Karena itu `registerUser()` selalu menyimpan `user`, dan role admin hanya diubah oleh pengelola lewat phpMyAdmin/SQL.

**10. Jelaskan alur login hingga dashboard ditampilkan.**
1) Browser membuka `auth/login`, form tampil dengan token CSRF. 2) Pengguna mengirim email dan password (POST). 3) `index.php` memulai session dan menjalankan modul login. 4) Token CSRF diperiksa, lalu `findUserByEmail()` mengambil akun dengan prepared statement. 5) `password_verify()` membandingkan password dengan `password_hash`. 6) Jika cocok: `session_regenerate_id(true)`, lalu `$_SESSION["user"]` diisi id, nama, email, dan role. 7) Server mengalihkan ke `dashboard/index`. 8) Router melihat route itu ada di `$protectedRoutes`, `Auth::requireLogin()` lolos karena session ada, dan dashboard menampilkan data dari session. Jika gagal di langkah 4 atau 5, muncul pesan umum dan tidak ada session yang dibuat.
