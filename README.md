# SIMASERVIS - Sistem Informasi Manajemen Servis Perangkat Komputer

\

## 1. Fitur (F01-F12) dan lokasinya

| Kode | Fitur                                       |
| ---- | ------------------------------------------- | -------------------------------------------------- |\
| F01  | Login/logout session, `password_hash()`     | `AuthController`, `core/auth.php`                  |
| F02  | Manajemen pengguna & peran                  | `UserController`, `/users`                         |
| F03  | CRUD pelanggan                              | `PelangganController`, `/pelanggan`                |
| F04  | Penerimaan unit + foto                      | `TiketController@baru/simpan`, `simpan_foto()`     |
| F05  | Nomor tiket otomatis `TFX-YYYYMMDD-NNN`     | `TiketService::buat`, `NomorTiket`                 |
| F06  | Penugasan teknisi, status + catatan + waktu | `TiketService::ubahStatus`, tabel `riwayat_status` |
| F07  | CRUD suku cadang, stok berkurang otomatis   | `PartController`, `TiketService::tambahPart`       |
| F08  | Peringatan stok minimum                     | dashboard + `/parts?menipis=1`                     |
| F09  | Biaya jasa + part, nota cetak               | `TiketService::biaya`, `/tiket/{id}/nota`          |
| F10  | Cek status publik                           | `/cek`, `/cek/{no_tiket}` (memanggil REST API)     |
| F11  | Dashboard                                   | `DashboardController`                              |
| F12  | Laporan periode + ekspor Excel / cetak PDF  | `LaporanController`, `core/xlsx.php`               |
| P2   | QR code di nota (membuka `/cek/{no}`)       | `views/tiket/nota.php`                             |
| P5   | Unit test, 18 kasus                         | `tests/`                                           |

Alur status wajib berurutan: Diterima, Diagnosa, Menunggu persetujuan biaya, Dalam perbaikan, Selesai - siap diambil, Diambil. `Dibatalkan` boleh sebelum status final.
Status **Diambil** hanya bisa lewat form "Catat bayar dan serahkan unit" (admin), jadi tiket yang diambil pasti punya pembayaran.

## 2. Akun uji

| Username | Password   | Peran   |
| -------- | ---------- | ------- |
| admin    | admin123   | Admin   |
| teknisi1 | teknisi123 | Teknisi |
| teknisi2 | teknisi123 | Teknisi |
| pemilik  | pemilik123 | Pemilik |

**Ganti semua password setelah deploy** (menu Profil, atau Pengguna untuk akun lain).

## 3. Instalasi lokal (XAMPP / Laragon)

1. Salin folder ini ke `htdocs/simaservis` (atau `www/simaservis`).
2. Buat database `simaservis` (collation `utf8mb4_unicode_ci`) di phpMyAdmin.
3. Impor `database/simaservis.sql` (struktur + 30 tiket, 20 suku cadang, 14 pelanggan).
4. Sesuaikan `app/config.php` (host, nama db, user, password).
5. Pastikan Apache `mod_rewrite` aktif dan `AllowOverride All` untuk folder tersebut.
6. Buka `http://localhost/simaservis/`.

## 4. Deploy ke InfinityFree

1. Buat akun hosting, lalu di panel buat database MySQL (catat host `sqlXXX.infinityfree.com`, nama db, user, password).
2. Unggah **isi** folder ke `htdocs/` lewat File Manager atau FTP (termasuk file `.htaccess` yang tersembunyi).
3. Impor `database/simaservis.sql` lewat phpMyAdmin ke database tersebut.
4. Edit `app/config.php` dengan kredensial hosting.
5. Pastikan folder `uploads/` bisa ditulis (izin 755; naikkan ke 775/777 hanya bila unggah foto gagal).
6. Aktifkan SSL gratis dari panel, lalu buka domain Anda.

Catatan InfinityFree (berdasarkan pengalaman umum, cek dokumentasi terbaru):

- Hosting gratis memasang tantangan anti-bot JavaScript. Browser biasa lolos, tetapi **Postman/curl bisa terblokir** dan menerima halaman HTML. Uji API Postman di XAMPP lokal, dan untuk demo online tunjukkan lewat browser (halaman `/cek` dan tombol ubah status memanggil API yang sama). Bila perlu tampilkan hasil Postman lokal di laporan.
- Ada batas hit harian; dashboard tidak melakukan polling sehingga hemat.
- Pengiriman e-mail/WhatsApp keluar biasanya dibatasi, sehingga fitur P1 sengaja tidak disertakan.

## 5. REST API (JSON)

Koleksi Postman: `docs/SIMASERVIS.postman_collection.json` (atur variabel `baseUrl`).

| Method | Endpoint                 | Autentikasi                  | Fungsi                                                              |
| ------ | ------------------------ | ---------------------------- | ------------------------------------------------------------------- |
| POST   | `/api/login`             | -                            | body `{"username","password"}`, mengembalikan token Bearer (24 jam) |
| POST   | `/api/logout`            | Bearer                       | mencabut token                                                      |
| GET    | `/api/tiket/{no_tiket}`  | publik                       | status + riwayat (nama disamarkan, tanpa HP/biaya/catatan internal) |
| GET    | `/api/suku-cadang?q=`    | publik                       | daftar part + stok + penanda `menipis`                              |
| POST   | `/api/tiket/{id}/status` | Bearer **atau** session+CSRF | body `{"status","catatan"}`                                         |

**Token hibrida.** Postman/klien lain memakai `Authorization: Bearer <token>`. Halaman web memanggil endpoint yang sama dengan session login + header `X-CSRF-Token`. Jika ada header Bearer tetapi tidak valid, hasilnya 401 (tidak jatuh ke session). Di database hanya hash SHA-256 token yang disimpan (`api_tokens`).
Aturan server: hanya Admin/Teknisi; teknisi hanya tiket miliknya; urutan status wajib; `Diambil` butuh pembayaran. Status boleh ditulis dengan label ("Dalam perbaikan") atau slug (`dalam_perbaikan`, `menunggu_persetujuan`, `selesai`, `diambil`, `dibatalkan`).

```bash
curl -s -X POST $BASE/api/login -H "Content-Type: application/json" -d '{"username":"teknisi1","password":"teknisi123"}'
curl -s -X POST $BASE/api/tiket/20/status -H "Authorization: Bearer $TOKEN" -H "Content-Type: application/json" -d '{"status":"selesai","catatan":"Sudah diuji"}'
curl -s $BASE/api/tiket/TFX-20261201-001
```

Kode HTTP: 200 sukses, 400 format salah, 401 belum/invalid token, 403 tidak berhak, 404 tidak ada, 419 CSRF salah, 422 aturan bisnis dilanggar, 429 terlalu banyak percobaan login.

## 6. Keamanan yang diterapkan

- **SQL injection:** seluruh query memakai prepared statement native (`PDO::ATTR_EMULATE_PREPARES = false`); nilai LIMIT/OFFSET di-cast ke int.
- **XSS:** semua keluaran di-escape dengan `e()`; data ke JavaScript lewat `json_encode` dengan flag `HEX_TAG`; halaman publik membangun DOM dengan escape.
- **CSRF:** token per session pada semua form POST (dicek di router) dan pada API berbasis session.
- **Autentikasi/otorisasi:** `password_hash`/`password_verify`, `session_regenerate_id` saat login, cookie HttpOnly + SameSite, peran dicek per route dan per tiket, batas 5 login gagal / 15 menit / IP, akun nonaktif langsung tidak bisa masuk.
- **Upload foto:** divalidasi dengan `getimagesize` (bukan ekstensi), nama acak, batas 2 MB, folder `uploads/` melarang eksekusi skrip.
- **Integritas data:** transaksi + `SELECT ... FOR UPDATE` pada perubahan status/stok, pengurangan stok atomik (`stok >= jumlah`), foreign key, unique `no_tiket`.
- Folder `app/`, `database/`, `tests/`, `docs/` diblokir lewat `.htaccess`.

## 7. Menjalankan unit test (P5)

```bash
php tests/run.php            # tanpa Composer (pakai shim ringan)
vendor/bin/phpunit           # bila PHPUnit terpasang
```

18 kasus: alur status, hak peran, hitung biaya, nomor tiket, validasi HP/username/tanggal, penyamaran nama.

## 8. Daftar uji black-box (isi kolom Hasil saat menguji)

| No  | Skenario                                          | Hasil diharapkan                             | Hasil |
| --- | ------------------------------------------------- | -------------------------------------------- | ----- |
| 1   | Login admin/admin123                              | Masuk dashboard                              |       |
| 2   | Login password salah 5 kali                       | Diblokir 15 menit                            |       |
| 3   | Terima unit dengan pelanggan baru + foto          | Tiket `TFX-hari ini-001`, riwayat "Diterima" |       |
| 4   | Terima unit kedua di hari yang sama               | Nomor `-002`                                 |       |
| 5   | Teknisi buka tiket milik teknisi lain             | 403                                          |       |
| 6   | Ubah status loncat (Diterima ke Dalam perbaikan)  | Ditolak                                      |       |
| 7   | Tambah part melebihi stok                         | Ditolak, stok tetap                          |       |
| 8   | Tambah part valid                                 | Stok berkurang, biaya naik                   |       |
| 9   | Batalkan pemakaian part                           | Stok kembali                                 |       |
| 10  | Status Selesai lalu admin catat bayar             | Status Diambil, tercatat di laporan          |       |
| 11  | Pemilik membuka `/tiket` atau `/users`            | 403                                          |       |
| 12  | `/cek/TFX-...` tanpa login                        | Linimasa tampil, nama disamarkan             |       |
| 13  | Cek nomor tiket ngawur                            | Pesan 400/404                                |       |
| 14  | Laporan periode + ekspor Excel                    | File .xlsx 3 sheet terbuka di Excel          |       |
| 15  | Nota: cetak dan pindai QR                         | Membuka halaman cek status                   |       |
| 16  | Postman: login, ubah status, tanpa token          | 200, 200, 401                                |       |
| 17  | Tampilan di ponsel                                | Responsif, menu collapse                     |       |
| 18  | Kirim form tanpa token CSRF (hapus input `_csrf`) | 419                                          |       |

## 9. Struktur folder

```
index.php            front controller
.htaccess            rewrite + teruskan header Authorization
app/config.php       konfigurasi (DB, usaha, batas upload)
app/routes.php       tabel route + peran
app/core/            helpers, db, logic (murni, diuji), auth, router, xlsx
app/controllers/     Auth, Dashboard, User, Pelanggan, Part, Tiket, Laporan, Public, Api
app/services/        TiketService (aturan bisnis, dipakai web & API)
app/views/           tampilan PHP
assets/              app.css, app.js
database/            simaservis.sql
uploads/             foto unit
tests/ docs/         unit test, ERD, koleksi Postman
```

## 10. Batasan yang diketahui

- Ekspor PDF memakai cetak browser ("Simpan sebagai PDF"), dan Excel memakai penulis .xlsx internal; keduanya tanpa Dompdf/PhpSpreadsheet agar bisa diunggah tanpa Composer.
- Bootstrap, Chart.js, dan QR memuat dari CDN sehingga perlu internet saat dibuka.
- Pembatalan tiket tidak mengembalikan stok part yang sudah tercatat.
- Fitur P1 (WhatsApp/e-mail), P3, P4 tidak disertakan (maksimal 2 fitur pengembangan dihitung; P2 + P5 sudah ada).

## 11. Pembagian tugas (isi sesuai kelompok)

| Anggota  | Bagian | Minimal 15 commit |
| -------- | ------ | ----------------- |
| (nama 1) |        |                   |
| (nama 2) |        |                   |
| (nama 3) |        |                   |

