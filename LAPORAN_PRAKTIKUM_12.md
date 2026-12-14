# Laporan Praktikum 12: Integrasi API dan Web Dinamis (REST API, JSON, Fetch/AJAX)

| | |
|---|---|
| Nama | _Ananda Safitri_ |
| NIM | _312510257_ |
| Kelas | _I251C_ |
| Mata Kuliah | Pemrograman Web |
| Project | `lab10_php_oop` (lanjutan Praktikum 10 dan 11) |

## 1. Tujuan

Menambahkan REST API sederhana untuk artikel pada project modular yang sudah ada, lalu memanggilnya dari browser dengan Fetch sehingga data dapat dibaca dan dikirim tanpa memuat ulang halaman.

## 2. Ringkasan Implementasi

| File | Perubahan | Fungsi |
|---|---|---|
| `api/artikel.php` | Baru | Endpoint JSON: GET, POST, PUT, PATCH, DELETE |
| `assets/js/artikel-api.js` | Baru | Fetch untuk menampilkan daftar, mengirim form, dan menghapus |
| `module/artikel/api-demo.php` | Baru | Halaman yang memanggil API |
| `class/Database.php` | + `getArtikelApi()`, `getArtikelApiById()`, `createArtikel()` | Query prepared statement untuk API; `$conn` tetap `protected` |
| `index.php` | + route `artikel/api-demo` | Masuk whitelist routing |
| `template/sidebar.php` | + menu "Demo API (Fetch)" | Navigasi |
| `assets/style.css` | + gaya `.kartu-artikel` | Tampilan daftar |
| `.htaccess` | Laporan P12 ikut diblokir | Sama seperti laporan P11 |

### Keputusan yang berbeda dari contoh modul

| Keputusan | Alasan |
|---|---|
| POST menerima `kategori_id` dan `status` selain `judul` dan `isi` | Tabel `artikel` punya `kategori_id NOT NULL`; contoh modul yang hanya mengisi judul dan isi akan gagal |
| Endpoint memakai method `Database` (`createArtikel`, `getArtikel`, `updateArtikel`, `deleteArtikel`), bukan `$db->conn` | `$conn` bersifat `protected`; enkapsulasi dipertahankan |
| URL API dan token CSRF dibaca dari atribut `data-*` | Nama folder project `lab10_php_oop`, bukan `/Lab10Web`; URL dibuat dengan `url()` sehingga tidak ditulis keras di JavaScript |
| Endpoint berdiri sendiri di `api/`, tidak lewat router `index.php` | Respons harus JSON murni, tanpa template dan tanpa redirect login |
| Operasi tulis memeriksa login lalu header `X-CSRF-Token` | API memakai cookie session, jadi rentan CSRF |
| PATCH: field yang tidak dikirim memakai nilai lama; PUT: data harus lengkap | Sesuai arti PATCH (sebagian) dan PUT (mengganti seluruhnya) |
| Teks ditampilkan dengan `textContent`, bukan `innerHTML` | Karakter HTML pada data tidak dieksekusi |

## 3. Endpoint

Lihat `README.md` bagian 14.2 (daftar endpoint), 14.3 (format request dan response), dan 14.4 (autentikasi dan CSRF).

## 4. Pengujian

Hasil ada pada `README.md` bagian 14.6. Ringkasan hasil pengujian (nilai status dari percobaan):

| No | Skenario | Status | Hasil |
|---|---|---|---|
| 1 | GET endpoint artikel | 200 | JSON daftar artikel |
| 2 | GET saat tabel kosong | 200 | `"data":[]`, halaman menampilkan "Belum ada artikel." |
| 3 | POST judul dan isi kosong | 400 | "Judul dan isi wajib diisi" |
| 4 | POST tanpa login | 401 | "Silakan login terlebih dahulu" (JSON) |
| 5 | POST valid setelah login | 201 | Data muncul di daftar dan di tabel `artikel` |
| 6 | Method OPTIONS | 405 | Header `Allow: GET, POST, PUT, PATCH, DELETE` |
| 7 | Database dimatikan | 500 | "Terjadi kesalahan pada server" |
| 8 | Request Fetch diblokir | — | "Gagal memuat data: Failed to fetch" |
| 9 | Judul berisi `<script>` | 201 | Tampil sebagai teks, tidak ada alert |
| 10 | PATCH, PUT, DELETE, CSRF salah | 200, 200, 200, 403 | Sesuai |

### Screenshot baru Praktikum 12 (lanjutan nomor 60)

| File | Bukti | Diambil dari |
|---|---|---|
| `61-p12-struktur-direktori.png` | Folder `api/`, `assets/js/`, `api-demo.php` | VS Code |
| `62` dan `63` | Kode `api/artikel.php` | VS Code |
| `64-p12-kode-database.png` | Method baru di `Database.php` | VS Code |
| `65-p12-kode-fetch-js.png` | Isi `artikel-api.js` | VS Code |
| `66-p12-kode-demo-route.png` | `api-demo.php`, route di `index.php`, menu sidebar | VS Code |
| `67-p12-json-get-daftar.png` | JSON endpoint GET | Browser |
| `68-p12-json-404.png` | `?id=999` menghasilkan 404 JSON | Browser |
| `69-p12-json-tabel-kosong.png` | `"data":[]` | Browser |
| `70-p12-demo-memuat-daftar.png` | Daftar artikel dari API | Browser |
| `71-p12-demo-empty-state.png` | Tampilan data kosong | Browser |
| `72-p12-demo-error-state.png` | Tampilan error jaringan | Browser |
| `73-p12-post-tanpa-login.png` | Form dikirim tanpa login (401) | Browser |
| `74-p12-post-validasi-gagal.png` | Input kosong ditolak server (400) | Browser |
| `75-p12-post-berhasil.png` | POST berhasil tanpa reload | Browser |
| `76-p12-db-bukti-tersimpan.png` | Data tersimpan di tabel `artikel` | phpMyAdmin |
| `77-p12-xss-sebagai-teks.png` | Karakter HTML tampil sebagai teks | Browser |
| `78-p12-hapus-via-fetch.png` | Hapus artikel lewat DELETE | Browser |
| `79-p12-network-tab.png` | Request, status, payload, response | DevTools > Network |
| `80-p12-tabel-hasil-uji.png` | Rekap seluruh skenario | Rekap pengujian |
| `81-p12-db-down-500.png` | 500 saat database mati | Browser |
| `82-p12-crud-p10-p11-utuh.png` | Tambah artikel lewat form lama berhasil | Browser |
| `83-p12-route-lama-tetap-diproteksi.png` | `artikel/tambah` tanpa login dialihkan ke login | Browser |

### Screenshot yang sebaiknya diambil ulang di komputer sendiri

Gambar berikut dibuat dari hasil pengujian di lingkungan uji (PHP 8.3 dengan MariaDB), bukan dari tampilan XAMPP, sehingga tampilannya berbeda dari aslinya. Sebaiknya ambil ulang dengan nama file yang sama sebelum dikumpulkan.

| File | Cara mengambil di XAMPP |
|---|---|
| `76-p12-db-bukti-tersimpan.png` | phpMyAdmin > `latihan_oop` > `artikel` > Browse |
| `79-p12-network-tab.png` | F12 > Network > Fetch/XHR di halaman `artikel/api-demo`, klik request, tab Payload dan Response |
| `61`, `62` sampai `66` | Buka file di VS Code lalu screenshot |
| `81-p12-db-down-500.png` | Stop MySQL di XAMPP Control Panel, buka `api/artikel.php` |

## 5. Kendala dan Solusi

| Kendala | Penyebab | Solusi |
|---|---|---|
| `$db->conn` tidak bisa dipakai dari endpoint | Properti `$conn` pada `Database` bersifat `protected` | Menambah method publik di `Database.php` |
| POST dari contoh modul gagal menyimpan | Tabel `artikel` mewajibkan `kategori_id` | API menerima `kategori_id` dan `status`; form demo memuat pilihan kategori dari database |
| Fetch ke `/Lab10Web/api/artikel.php` menghasilkan 404 | Folder project bernama `lab10_php_oop` | URL dibuat dengan `url("api/artikel.php")` dan dilewatkan lewat `data-api` |
| POST tanpa login mengembalikan halaman login, bukan JSON | Router `index.php` mengalihkan route terproteksi | Endpoint berdiri sendiri dan memeriksa `$_SESSION["user"]` sendiri, menjawab 401 JSON |
| Request tulis ditolak 403 setelah login | Header `X-CSRF-Token` belum dikirim | Token dari session disisipkan ke halaman demo dan dikirim JavaScript pada setiap request tulis |
| Form dengan judul berisi spasi lolos atribut `required` | `required` hanya memeriksa string tidak kosong | JavaScript memakai `trim()` dan server tetap memvalidasi (400) |

Langkah debugging: buka URL endpoint langsung di browser untuk memastikan JSON valid, lihat tab Network (status, payload, response), lihat Console untuk error JavaScript, dan cek log PHP serta phpMyAdmin untuk memastikan data tersimpan.

## 6. Jawaban Pertanyaan Pemahaman

**1. Apa perbedaan API dan REST API?**
API adalah antarmuka agar satu perangkat lunak bisa meminta layanan atau data dari perangkat lunak lain. REST API adalah salah satu gaya perancangan API: data dipandang sebagai resource dengan alamat sendiri (misalnya `/api/artikel`) dan dioperasikan dengan method HTTP standar seperti GET, POST, PUT, dan DELETE.

**2. Apa fungsi endpoint?**
Endpoint adalah alamat tempat resource menerima request. Dengan alamat dan method yang jelas, client tahu ke mana harus meminta data dan server tahu proses apa yang harus dijalankan (misalnya `GET api/artikel.php` untuk membaca daftar artikel).

**3. Jelaskan perbedaan GET, POST, PUT/PATCH, dan DELETE.**
GET membaca data dan tidak mengubah apa pun. POST membuat data baru. PUT mengganti seluruh resource sehingga datanya harus lengkap, sedangkan PATCH hanya mengubah sebagian field. DELETE menghapus resource.

**4. Mengapa API sering menggunakan JSON?**
JSON berupa teks yang ringan dan mudah dibaca manusia, dipahami hampir semua bahasa pemrograman, dan langsung dapat diubah menjadi objek di JavaScript lewat `response.json()`. Di PHP cukup memakai `json_encode()` dan `json_decode()`.

**5. Apa perbedaan request body JSON dengan form-urlencoded?**
Form-urlencoded berbentuk pasangan `kunci=nilai` yang digabung dengan `&` dan PHP langsung mengisinya ke `$_POST`. JSON dapat menyimpan struktur bersarang (objek dan array) dengan tipe data, tetapi PHP tidak mengisi `$_POST`; body harus dibaca dari `php://input` lalu di-`json_decode()`, dan header `Content-Type: application/json` perlu dikirim.

**6. Mengapa `response.ok` perlu diperiksa sebelum memproses Fetch?**
`fetch()` hanya gagal (reject) bila jaringan bermasalah. Respons 400, 401, atau 500 tetap dianggap berhasil diterima, sehingga tanpa memeriksa `response.ok` kode akan memperlakukan pesan error sebagai data normal.

**7. Apa fungsi `JSON.stringify()` dan `response.json()`?**
`JSON.stringify()` mengubah objek JavaScript menjadi teks JSON untuk dikirim sebagai body request. `response.json()` membaca body respons lalu mengubah teks JSON menjadi objek JavaScript yang bisa dipakai.

**8. Mengapa POST harus divalidasi di server?**
Validasi di JavaScript hanya membantu pengguna dan bisa dilewati, misalnya dengan Postman atau curl, atau dengan mengubah kode di browser. Server adalah satu-satunya tempat yang dapat dipercaya untuk memastikan data lengkap, bertipe benar, dan aman disimpan.

**9. Mengapa API berbasis session cookie perlu mempertimbangkan CSRF?**
Browser mengirim cookie secara otomatis ke situs asalnya, termasuk dari request yang dipicu halaman milik orang lain. Tanpa pengaman, situs lain bisa membuat browser korban yang sedang login mengirim POST atau DELETE ke API. Token CSRF yang harus dikirim lewat header membuktikan request berasal dari halaman aplikasi sendiri.

**10. Apa perbedaan status 401, 403, 404, dan 500?**
401 berarti pengguna belum login atau belum terautentikasi. 403 berarti pengguna dikenali tetapi tidak berhak (atau token CSRF salah). 404 berarti resource tidak ditemukan. 500 berarti terjadi kesalahan di sisi server.
