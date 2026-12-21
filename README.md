# Laporan Praktikum 13: Testing, Debugging, Evaluasi Performa dan Usability

| | |
|---|---|
| Nama | Ananda Safitri |
| NIM | 312510257 |
| Kelas | I251C |
| Mata Kuliah | Pemrograman Web |
| Program Studi | S1 Teknik Informatika, Universitas Pelita Bangsa |
| Project | `lab10_php_oop` |

Laporan Praktikum 10–12 ada di [README_P10-P12.md](README_P10-P12.md).

## Daftar Isi

1. [Deskripsi Aplikasi](#1-deskripsi-aplikasi-dan-fitur-yang-diuji)
2. [Lingkungan Pengujian](#2-lingkungan-pengujian)
3. [Test Case dan Hasil](#3-test-case-hasil-aktual-dan-bukti)
4. [Temuan Debugging](#4-temuan-debugging)
5. [Audit Performa](#5-audit-performa)
6. [Evaluasi Usability](#6-evaluasi-usability)
7. [Pagination dan Pencarian AJAX](#7-pagination-dan-pencarian-ajax)
8. [Analisis Prioritas](#8-analisis-prioritas-dan-rekomendasi)
9. [Jawaban Refleksi](#9-jawaban-pertanyaan-refleksi)
10. [Kesimpulan](#10-kesimpulan-dan-lampiran)

## 1. Deskripsi Aplikasi dan Fitur yang Diuji

Aplikasi modular PHP OOP untuk mengelola artikel, kategori, dan user. Fitur yang diuji: login, logout, proteksi halaman, CRUD artikel, REST API artikel, serta pagination dan pencarian AJAX (baru pada praktikum ini).

## 2. Lingkungan Pengujian

| Komponen | Keterangan |
|---|---|
| Sistem operasi | Ubuntu 24.04 (localhost) |
| Web server | Apache 2.4.58, `mod_rewrite` dan `mod_deflate` aktif |
| PHP | 8.3.6 |
| Database | MariaDB 10.11.14 |
| Browser uji fungsional | Firefox 153.7 ESR + Developer Tools |
| Audit performa | Lighthouse 12.2.1 (Chromium headless, pengaturan bawaan mobile) |
| Cara eksekusi | Skrip otomatis (Selenium), screenshot diambil saat aplikasi berjalan |
| Tanggal | 21 Desember 2026 |
| Data uji | 152 artikel dan 1 akun uji khusus |

## 3. Test Case, Hasil Aktual, dan Bukti

| ID | Fitur | Langkah / data uji | Hasil yang diharapkan | Hasil aktual | Status |
|---|---|---|---|---|---|
| TC-01 | Login valid | Login dengan akun uji | Masuk ke dashboard | Masuk ke dashboard, pesan "Login berhasil" | PASS |
| TC-02 | Login tidak valid | Password salah | Ditolak, pesan umum | "Email atau password tidak sesuai." | PASS |
| TC-03 | Akses tanpa sesi | Buka `dashboard/index` | Dialihkan ke login | Dialihkan, "Silakan login terlebih dahulu." | PASS |
| TC-04 | Logout | Logout lalu tombol Back | Halaman terlindungi tidak terbuka | Tetap di halaman login | PASS |
| TC-05 | Validasi form | Simpan form artikel kosong | Data tidak disimpan | Pesan validasi tampil, jumlah tetap 152 | PASS |
| TC-06 | Create | Tambah "Uji Coba Praktikum 13" | Data tersimpan | Tampil di urutan pertama, total 153 | PASS |
| TC-07 | Update | Ubah judul | Perubahan tersimpan | Judul baru tampil | PASS |
| TC-08 | Delete | Hapus data uji TC-06 | Ada konfirmasi, data hilang | Konfirmasi muncul, total kembali 152 | PASS |
| TC-09 | API berhasil | `GET api/artikel.php?id=1` | 200 dan JSON | 200, `application/json` | PASS |
| TC-10 | API gagal | `GET api/artikel.php?id=999999` | Error aman | 404, "Artikel tidak ditemukan" | PASS |

### Bukti

**TC-01 Login valid**
![TC-01](screenshots/p13/tc01-login-berhasil.png)

**TC-02 Login tidak valid**
![TC-02](screenshots/p13/tc02-login-gagal.png)

**TC-03 Akses tanpa sesi**
![TC-03](screenshots/p13/tc03-akses-tanpa-login.png)

**TC-04 Logout, lalu Back**
![Logout](screenshots/p13/tc04a-logout.png)
![Back](screenshots/p13/tc04b-back-setelah-logout.png)

**TC-05 Validasi form**
![TC-05](screenshots/p13/tc05-validasi-kosong.png)

**TC-06 Create**
![TC-06](screenshots/p13/tc06-create.png)

**TC-07 Update**
![TC-07](screenshots/p13/tc07-update.png)

**TC-08 Delete**
![TC-08](screenshots/p13/tc08-delete.png)

**TC-09 API berhasil**
![TC-09](screenshots/p13/tc09-api-berhasil.png)

**TC-10 API gagal**
![TC-10](screenshots/p13/tc10-api-gagal.png)

## 4. Temuan Debugging

### Temuan 1: `%` dan `_` dianggap wildcard

- **Gejala:** mencari `%` menampilkan seluruh 152 data.
- **Penyebab:** prepared statement mencegah SQL injection, tetapi `%` dan `_` tetap bermakna khusus di dalam `LIKE`.
- **Perbaikan:** method `polaLike()` di `class/Database.php` memakai `addcslashes($keyword, "%_\\")`.
- **Uji ulang:** `%` dan `_` menghasilkan 0 data (PASS).

Sebelum:
![Sebelum](screenshots/p13/x1-wildcard-sebelum.png)

Sesudah:
![Persen](screenshots/p13/x1-wildcard-perbaikan.png)
![Garis bawah](screenshots/p13/x1b-underscore-perbaikan.png)

### Temuan 2: halaman di luar rentang

- **Gejala:** `?page=999` mengembalikan data kosong dengan `current_page: 999`.
- **Penyebab:** nomor halaman tidak dibandingkan dengan `total_pages`.
- **Perbaikan:** `$page = min($page, max(1, $totalPages));`
- **Uji ulang:** `page=999` menjadi halaman 16; `page=-5` dan `page=abc` menjadi halaman 1 (PASS).

| Sebelum | Sesudah |
|---|---|
| ![Sebelum](screenshots/p13/x3-page-999-sebelum.png) | ![Sesudah](screenshots/p13/x3-page-999-perbaikan.png) |

### Temuan 3: tombol Ubah/Hapus terlihat oleh tamu

- **Gejala:** pengunjung yang belum login melihat tombol Tambah, Ubah, dan Hapus.
- **Penyebab:** view tidak memeriksa status login (route tetap terproteksi).
- **Perbaikan:** tombol hanya dibuat jika `Auth::check()` bernilai benar.

| Sebelum | Sesudah |
|---|---|
| ![Sebelum](screenshots/p13/t1-daftar-lama-sebagai-tamu.png) | ![Sesudah](screenshots/p13/t1-daftar-baru-sebagai-tamu.png) |

### Temuan 4: `favicon.ico` 404

Tab Network menunjukkan request `favicon.ico` berstatus 404. Diperbaiki dengan `<link rel="icon" href="data:,">` di `template/header.php`.

### Regression testing

Setelah perbaikan wildcard, halaman di luar rentang, dan favicon, TC-01 sampai TC-08 serta AJ-01 sampai AJ-08 dijalankan ulang dan hasilnya tetap PASS.

## 5. Audit Performa

Lighthouse dijalankan 3 kali per halaman pada kondisi yang sama; angka di bawah adalah nilai yang mewakili. "Sebelum" berarti daftar artikel dirender seluruhnya oleh server.

### 5.1 Dua halaman (152 artikel)

| Indikator | Login | Daftar Artikel (sesudah) | Catatan |
|---|---|---|---|
| Jumlah request | 2 | 4 | Tambahan JS dan JSON |
| Transferred size | 2,5 kB | 7,0 kB | |
| Resource terbesar | `style.css` 1,4 kB | `artikel-list.php` 2,4 kB | |
| Request paling lambat | ±12–16 ms | ±7–14 ms | localhost |
| Skor Performance | 100 | 100 | |
| Temuan utama | Sudah ringan | Hanya 10 baris di DOM | |

![Lighthouse login](screenshots/p13/p3-lighthouse-login.png)
![Network login](screenshots/p13/p6-network-login.png)

### 5.2 Sebelum dan sesudah pagination

| Indikator | 152 data, sebelum | 152 data, sesudah | 4.864 data, sebelum | 4.864 data, sesudah |
|---|---|---|---|---|
| Skor | 100 | 100 | **71** | **100** |
| Request | 2 | 4 | 2 | 4 |
| Transfer | 5,0 kB | 7,0 kB | 74,6 kB | 7,0 kB |
| Elemen DOM | 1.851 | 94 | 58.395 | 94 |
| LCP | 0,8 s | 1,0 s | 1,1 s | 1,2 s |
| Total Blocking Time | 0–10 ms | 0 ms | ±2.600–3.000 ms | 0 ms |

Pada data sedikit, pagination tidak mempercepat halaman: transfer dan LCP sedikit naik karena ada request tambahan. Manfaatnya terlihat saat data besar. Data 4.864 baris hanya dipakai untuk pengukuran, lalu dikembalikan ke 152.

Saat pengukuran awal setelah perubahan, skor sempat 99 karena layout bergeser (CLS ±0,06). Setelah ditambah `min-height` pada `#article-list`, CLS menjadi 0.

**152 data: sebelum dan sesudah**
![Sebelum](screenshots/p13/p1-lighthouse-artikel-sebelum.png)
![Sesudah](screenshots/p13/p2-lighthouse-artikel-sesudah.png)

**4.864 data: sebelum dan sesudah**
![Sebelum](screenshots/p13/p7-lighthouse-4864-data-sebelum.png)
![Sesudah](screenshots/p13/p8-lighthouse-4864-data-sesudah.png)

**Tab Network: sebelum dan sesudah**
![Sebelum](screenshots/p13/p4-network-artikel-sebelum.png)
![Sesudah](screenshots/p13/p5-network-artikel-sesudah.png)

### Rekomendasi

1. Pagination di sisi server (**sudah diterapkan**).
2. Atur cache untuk CSS dan JavaScript (belum diterapkan).
3. Jika data sangat besar, pertimbangkan FULLTEXT index, karena `LIKE '%kata%'` tidak memanfaatkan index biasa.

## 6. Evaluasi Usability

> **Belum dilaksanakan.** Bagian ini harus diisi dari pengamatan terhadap minimal tiga responden sungguhan.

| Kode | Skenario | Kriteria berhasil |
|---|---|---|
| U-01 | Masuk dengan akun yang diberikan | Login tanpa bantuan |
| U-02 | Temukan menu daftar data | Halaman daftar ditemukan |
| U-03 | Tambahkan satu data contoh | Data tersimpan |
| U-04 | Ubah data yang baru dibuat | Perubahan tersimpan |
| U-05 | Keluar dari aplikasi | Berhasil logout |

| Responden | Tugas | Berhasil? | Waktu (detik) | Kesalahan / komentar |
|---|---|---|---|---|
| R1 | U-01 | | | |
| R1 | U-02 | | | |
| R1 | U-03 | | | |
| R1 | U-04 | | | |
| R1 | U-05 | | | |
| R2 | U-01 | | | |
| R2 | U-02 | | | |
| R2 | U-03 | | | |
| R2 | U-04 | | | |
| R2 | U-05 | | | |
| R3 | U-01 | | | |
| R3 | U-02 | | | |
| R3 | U-03 | | | |
| R3 | U-04 | | | |
| R3 | U-05 | | | |

Kuesioner (1 = sangat tidak setuju, 5 = sangat setuju):

| Pernyataan | R1 | R2 | R3 | Rata-rata |
|---|---|---|---|---|
| 1. Saya memahami struktur navigasi | | | | |
| 2. Label menu dan tombol mudah dipahami | | | | |
| 3. Formulir mudah diisi dan umpan baliknya jelas | | | | |
| 4. Saya menyelesaikan tugas tanpa banyak bantuan | | | | |
| 5. Tampilan konsisten | | | | |
| 6. Saya nyaman menggunakan aplikasi | | | | |

**Ringkasan hasil:** _(diisi setelah pengamatan)_

## 7. Pagination dan Pencarian AJAX

### 7.1 File

| File | Fungsi |
|---|---|
| `api/artikel-list.php` | Endpoint JSON (parameter `q` dan `page`) |
| `assets/js/artikel-list.js` | Fetch, debounce, tabel, tombol halaman |
| `module/artikel/index.php` | Input pencarian, status, daftar, navigasi |
| `class/Database.php` | `hitungArtikel()` dan `cariArtikel()` |

Penyesuaian dari contoh modul: query diletakkan di class `Database` karena `$conn` bersifat `protected`; daftar ditampilkan sebagai tabel agar konsisten dengan tampilan lama; `AbortController` mencegah respons lama menimpa hasil terbaru.

### 7.2 Cara kerja

- **LIMIT/OFFSET:** `offset = (page - 1) * 10`. Halaman 2 memakai `LIMIT 10 OFFSET 10`.
- **Fetch API:** JavaScript meminta JSON dan hanya memperbarui daftar, tanpa reload halaman.
- **Debounce:** request dikirim 350 ms setelah pengguna berhenti mengetik.

### 7.3 Hasil uji

| ID | Skenario | Hasil aktual | Status |
|---|---|---|---|
| AJ-01 | Halaman pertama | 10 data, halaman 1 dari 16 | PASS |
| AJ-02 | Berikutnya | Data 11–20, tanpa reload | PASS |
| AJ-03 | Sebelumnya | Kembali ke halaman 1 | PASS |
| AJ-04 | Cari "subnet" | 17 data cocok | PASS |
| AJ-05 | Cari "zzzqqq" | "Data tidak ditemukan." | PASS |
| AJ-06 | Cari "mysql" dari halaman 16 | Mulai dari halaman 1 | PASS |
| AJ-07 | Kata kunci dihapus | 152 data kembali | PASS |
| AJ-08 | Apache dihentikan | Pesan gagal tampil, halaman tidak rusak | PASS |

![AJ-01](screenshots/p13/aj01-halaman-1.png)
![AJ-02](screenshots/p13/aj02-halaman-2.png)
![AJ-03](screenshots/p13/aj03-sebelumnya.png)
![AJ-04](screenshots/p13/aj04-cari-cocok.png)
![AJ-05](screenshots/p13/aj05-tidak-ditemukan.png)
![AJ-06 halaman akhir](screenshots/p13/aj06a-halaman-akhir.png)
![AJ-06 hasil cari](screenshots/p13/aj06b-cari-dari-halaman-akhir.png)
![AJ-07](screenshots/p13/aj07-input-kosong.png)
![AJ-08](screenshots/p13/aj08-request-gagal.png)

### 7.4 Request Fetch dan respons JSON

![Request](screenshots/p13/n1-network-request-fetch.png)
![Response](screenshots/p13/n2-network-response-json.png)

### 7.5 Keamanan input dan tampilan

| Uji | Hasil | Status |
|---|---|---|
| `' OR 1=1 --` | 0 data, query tidak berubah | PASS |
| Judul berisi tag `<img onerror>` | Tampil sebagai teks | PASS |

![SQL injection](screenshots/p13/x2-sql-injection.png)
![XSS](screenshots/p13/x4-xss-tampil-sebagai-teks.png)

## 8. Analisis Prioritas dan Rekomendasi

| No | Temuan | Dampak | Prioritas | Rekomendasi | Status |
|---|---|---|---|---|---|
| 1 | Seluruh data dimuat sekaligus | Halaman lambat saat data besar | Tinggi | Pagination | Selesai |
| 2 | Artikel draft tampil untuk tamu (daftar dan API) | Isi yang belum terbit dapat terbaca | Tinggi | Filter status untuk tamu | Belum |
| 3 | Login belum membatasi percobaan | Risiko tebak password | Sedang | Jeda atau batas percobaan | Belum |
| 4 | Tombol aksi terlihat oleh tamu | Membingungkan | Sedang | Periksa login di view | Selesai |
| 5 | Wildcard pencarian | Hasil tidak sesuai | Sedang | Escape `LIKE` | Selesai |
| 6 | Halaman di luar rentang | Daftar kosong | Rendah | Batasi nomor halaman | Selesai |
| 7 | `favicon.ico` 404 | Request sia-sia | Rendah | Ikon kosong | Selesai |

## 9. Jawaban Pertanyaan Refleksi

1. **Fungsional dan nonfungsional:** fungsional memeriksa hasil fitur (login, CRUD); nonfungsional memeriksa karakteristiknya (skor Lighthouse, kemudahan dipakai).
2. **Hasil diharapkan dan aktual:** keduanya dibandingkan agar status PASS/FAIL objektif.
3. **Membedakan sumber masalah:** frontend lewat Console; API lewat status dan respons di Network; backend lewat log PHP; database lewat menjalankan query langsung.
4. **Error detail di produksi:** dapat membocorkan struktur folder, query, atau konfigurasi. Cukup dicatat di log.
5. **Indikator paling relevan:** Total Blocking Time dan jumlah elemen DOM, karena pada 4.864 data keduanya yang paling memburuk.
6. **Temuan usability paling menghambat:** _(diisi setelah evaluasi responden)_
7. **Pengujian ulang:** memastikan masalah benar-benar selesai dan perbaikan tidak merusak fitur lain.

## 10. Kesimpulan dan Lampiran

Alur utama aplikasi lulus pada TC-01 sampai TC-10 dan AJ-01 sampai AJ-08. Pagination sangat membantu pada data besar (skor 71 menjadi 100 pada 4.864 artikel). Masalah yang masih perlu ditangani adalah artikel draft yang tampil untuk tamu dan belum adanya batas percobaan login. Kesimpulan mengenai usability menunggu evaluasi responden.

Seluruh screenshot ada di folder [`screenshots/p13`](screenshots/p13).

### Menjalankan ulang

1. Salin folder ke `htdocs`, jalankan Apache dan MySQL.
2. Impor `database.sql`.
3. Buat akun lewat menu **Registrasi**.
4. Buka `http://localhost/lab10_php_oop/artikel/index`. Pagination muncul jika artikel lebih dari 10.
