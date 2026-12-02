# Sistem Kedai Kopi Senja

UKK RPL 2026/2027, Soal 3 Varian C (Kafe). Proyek ini dikerjakan perorangan.

> Baris yang ditandai **[ISI]** harus diperiksa atau dilengkapi sebelum dikumpulkan. Hapus penanda ini setelah selesai.

## 1. Ringkasan

Sistem untuk Kedai Kopi Senja, kafe satu outlet milik Kak Rani. Penggunanya tiga peran: **Kasir** (membuat pesanan, mengubah status, membatalkan, mereset password pelanggan) dan **Manajer** (mengelola bahan, menu, resep, stok masuk, harga, dan laporan) memakai web desktop. Peran **Pelanggan** (APK Android) tidak dikerjakan pada versi ini.

Masalah utama klien adalah stok bahan yang baru diketahui setelah kedai tutup, sehingga pesanan kadang diterima padahal bahannya habis. Alur kerja yang dibangun:

- Pesanan memotong stok otomatis sesuai resep (takaran x jumlah porsi) dalam satu transaksi database.
- Pesanan ditolak bila bahan tidak cukup, dan bahan yang kurang ditampilkan. Kebutuhan dihitung gabungan dari seluruh item pesanan.
- Menu tanpa resep, nonaktif, atau bahannya tidak cukup untuk 1 porsi tidak bisa dipesan.
- Struk memuat subtotal, service 5%, pajak 10%, dan total. Angka struk dikunci saat pesanan dibuat.
- HPP dan margin menu dihitung dari resep dan harga bahan. Harga bahan diambil dari layanan Supplier, dengan fallback ke harga terakhir bila layanan tidak bisa dihubungi.
- Data awal bahan, menu, dan resep diimpor dari CSV klien yang belum rapi.

## 2. Teknologi

| Bagian | Teknologi | Alasan |
|---|---|---|
| Server dan web | PHP 8.3, Laravel 13, Blade | Satu proyek (monolith) untuk logika bisnis dan tampilan desktop; migrasi, validasi, dan autentikasi sudah tersedia |
| Database | MySQL (nama database `cafe_ukk`) | Database relasional dengan transaksi dan foreign key |
| Tampilan web | Blade dengan CSS sendiri | Sederhana dan tidak butuh proses build |
| APK | Tidak dikerjakan | |

## 3. Cara menjalankan server

Langkah ini dibuat untuk **Windows** (XAMPP atau Laragon).

Prasyarat: PHP 8.3 atau lebih baru, Composer, dan MySQL yang sedang berjalan.

1. Ambil kode dan masuk ke foldernya:
   ```powershell
   git clone https://github.com/xxrizxki/cafe-ukk.git
   cd cafe-ukk
   composer install
   ```
2. Siapkan konfigurasi:
   ```powershell
   copy .env.example .env
   php artisan key:generate
   ```
3. Buka `.env`, ubah pengaturan database menjadi MySQL:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=cafe_ukk
   DB_USERNAME=root
   DB_PASSWORD=
   ```
4. Isi alamat layanan Supplier dan API key di `.env` (jangan ditulis di kode):
   ```env
   LAYANAN_URL=
   LAYANAN_API_KEY=
   ```
5. Buat database `cafe_ukk` (lewat phpMyAdmin atau `mysql -u root -e "CREATE DATABASE cafe_ukk CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"`), lalu jalankan migrasi:
   ```powershell
   php artisan migrate
   ```
6. Buat akun staf, lalu impor data awal CSV:
   ```powershell
   php artisan db:seed --class=StaffSeeder
   php artisan app:import-kafe-csv
   ```
7. Seeder data demo (dijalankan **setelah** impor CSV dan **sebelum** demo):
   ```powershell
   php artisan db:seed --class=DemoSeeder
   ```
   Seeder ini hanya mengubah stok **Susu UHT** menjadi 0,3 liter (300 ml); data hasil impor lainnya tidak dihapus dan tidak ada pesanan yang dibuat. Bila dijalankan ulang, stok yang sudah berubah dilewati, sehingga hasilnya tetap sama dan data tidak tergandakan.
8. Jalankan server:
   ```powershell
   php artisan serve
   ```
   Buka `http://127.0.0.1:8000`.

## 4. Cara memasang APK

APK tidak dikerjakan pada versi ini, sehingga folder `apk/` hanya berisi `.gitkeep`.

## 5. Akun uji

| Peran | Login | Password |
|---|---|---|
| Kasir | `kasir@cafe-ukk.test` | `KafeKasir#2026` |
| Manajer | `manajer@cafe-ukk.test` | `KafeManajer#2026` |
| Pelanggan (APK) | Tidak ada (APK tidak dikerjakan) | |

Password di atas hanya untuk pengujian. Kasir dan Manajer dapat mengganti password sendiri lewat menu **Akun, Ganti Password** (password baru minimal 8 karakter).

## 6. Letak berkas

| Isi | Lokasi |
|---|---|
| Migrasi | `database/migrations/` |
| Impor data awal CSV | `app/Console/Commands/ImportKafeCsv.php` |
| File CSV data awal | `database/data/kafe/Data_awal/` |
| Seeder akun staf | `database/seeders/StaffSeeder.php` |
| Seeder data demo | `database/seeders/DemoSeeder.php` (data: `database/data/kafe/Data_Seeder_CSV/seed_stok_demo.csv`) |
| Logika pesanan, status, dan pembatalan | `app/Http/Controllers/PesananController.php` |
| Ganti password Kasir dan Manajer | `app/Http/Controllers/AkunController.php` (menu **Akun** di sidebar) |
| Layanan Supplier | `app/Services/SupplierService.php` |
| Hak akses peran | `app/Http/Middleware/RoleMiddleware.php` dan `routes/web.php` |
| ERD | `docs/erd/` |
| UML | `docs/uml/` |
| APK | `apk/` (kosong, APK tidak dikerjakan) |

## 7. Keputusan saya

Hal yang diserahkan soal kepada saya ("Anda tentukan sendiri") dan keputusan tambahan:

**Penanganan data awal CSV**
- **Satuan:** kg dikonversi ke g (x1000) dan liter ke ml (x1000). Stok dikalikan faktor, harga per satuan dibagi faktor, sehingga semuanya per satuan dasar (g, ml, pcs).
- **Nama bahan:** dirapikan (trim); nama yang hanya beda huruf besar/kecil atau spasi di tepi dianggap sama.
- **Batas minimum awal:** 0 untuk setiap bahan.
- **Nama bahan salah ketik di resep:** dicocokkan lewat pencocokan mirip. Nama dinormalkan (huruf kecil, hanya huruf dan angka), lalu dicari yang persis; bila tidak ada, dipakai jarak Levenshtein. Bahan dipilih hanya bila skor kemiripan minimal 88%, unggul minimal 5 poin dari kandidat kedua (agar tidak ambigu), dan angka pada namanya sama (agar `Gelas 12 oz` tidak tertukar dengan `Gelas 16 oz`). Contoh: `Biji kopi arabica` cocok ke `Biji kopi arabika`. Pencocokan mirip hanya dipakai untuk nama bahan di resep; impor `bahan.csv` memakai kode atau nama yang persis.
- **Bahan tidak terdaftar di `bahan.csv`** (`Susu oat`, `Sirup vanila`) tidak diimpor; barisnya dilewati dan ditampilkan sebagai peringatan di konsol.
- **Menu:** impor menu membawa kategori (Minuman, Makanan) dan kode.

**Aturan dan perhitungan**
- **Urutan biaya:** service 5% dari subtotal, lalu pajak 10% dari (subtotal + service). Pembulatan 2 desimal.
- **Snapshot harga:** `harga_satuan` dan `subtotal` per item disimpan di `pesanan_item`, ditambah total di `pesanan`. Struk dan laporan memakai angka ini, bukan harga menu saat ini. HPP dan harga bahan tidak termasuk aturan ini.
- **Status Habis menu:** tidak disimpan, dihitung saat halaman dibuka (ada bahan dengan stok kurang dari takaran 1 porsi).
- **Status pesanan:** server hanya memajukan satu langkah (Baru, Diproses, Selesai), sehingga tidak bisa loncat.
- **Pembatalan:** hanya status Baru dan hanya Kasir. Stok dikembalikan dari `rincian_bahan` (takaran saat pesanan dibuat), jadi benar meski resep berubah sesudahnya.
- **Laporan penjualan:** menghitung semua pesanan selain Dibatalkan, per rentang tanggal.
- **Bahan menipis:** stok sama dengan atau kurang dari batas minimum.
- **Nomor meja:** opsional untuk pesanan Kasir (boleh kosong untuk pembeli yang tidak duduk di meja); bila diisi harus 1 sampai 10.
- **Fallback Supplier:** bila layanan tidak bisa dihubungi atau API key ditolak, harga di database tidak diubah dan harga terakhir tetap dipakai.

**Akun pelanggan:** tidak berlaku, karena alur pelanggan dan APK tidak dikerjakan.

## 8. Lembar self-check

Klaim hanya butir yang sudah saya uji langsung. **[ISI: sesuaikan kolom Klaim setelah menguji tiap butir.]**

| No | Butir penerimaan | Klaim | Langkah uji singkat |
|---|---|---|---|
| 1 | Kelola bahan, menu (bisa dinonaktifkan), dan resep (multi bahan) | Ya | Login Manajer, tambah bahan (nama ganda ditolak), tambah menu, nonaktifkan menu, isi resep dengan 2 bahan atau lebih |
| 2 | Stok masuk, batas minimum, bahan menipis | Ya | Catat stok masuk, ubah batas minimum bahan, buka laporan bahan menipis |
| 3 | Pesanan multi item, stok berkurang, menu tanpa resep atau nonaktif ditolak | Ya | Login Kasir, pesan 2 menu, cek stok berkurang; menu nonaktif atau tanpa resep tidak bisa dipilih |
| 4 | Pesanan ditolak bila bahan kurang, kebutuhan gabungan (butir inti) | Ya | Setelah seeder demo (Susu UHT 300 ml): pesan 2 Latte (300 ml) lolos, tetapi 2 Latte + 1 Cappuccino (420 ml) ditolak dengan bahan yang kurang |
| 5 | Menu otomatis Habis | Ya | Kosongkan stok satu bahan resep; menu itu tampil Habis dan tidak bisa dipesan |
| 6 | Status berjenjang, batal hanya saat Baru dan oleh Kasir, stok kembali | Ya | Ubah Baru ke Diproses ke Selesai; batalkan pesanan Baru dan cek stok kembali; pesanan Diproses tidak bisa dibatalkan |
| 7 | Struk: subtotal, service 5%, pajak 10%, total; struk lama tetap (butir inti) | Ya | Pesan 2 Latte + 2 Americano (subtotal Rp100.000, service Rp5.000, pajak Rp10.500, total Rp115.500); ubah harga menu lalu buka struk lama |
| 8 | HPP dan margin per menu | Ya | Buka laporan margin menu sebagai Manajer |
| 9 | Laporan dan hak akses | Ya | Kasir membuka alamat `/bahan` atau `/laporan/margin-menu` langsung (403); Manajer tidak bisa membuat pesanan |
| 10 | Data awal CSV | Ya | Jalankan impor; cek satuan g/ml, batas minimum 0, `Susu oat` dan `Sirup vanila` tidak diimpor |
| 11 | Integrasi Supplier dan fallback | Ya **[ISI: pastikan sudah diuji]** | Isi alamat dan API key benar, klik Perbarui Harga di halaman HPP (tanggal harga berubah); ubah alamat atau API key menjadi salah, lalu klik lagi: muncul pesan gagal, HPP tetap tampil dari harga terakhir beserta tanggalnya |
| 12 | Akun pelanggan lengkap (APK) | Tidak | Belum dikerjakan |
| 13 | Pelanggan memesan lewat APK | Tidak | Belum dikerjakan |
| 14 | Pelanggan memantau pesanan sendiri (APK) | Tidak | Belum dikerjakan |

**Fitur opsional (O1 sampai O5):** tidak dikerjakan.

## 9. Belum selesai / keterbatasan

- APK, REST API, dan alur akun pelanggan (butir 12 sampai 14) belum dikerjakan.
- Login web saat ini memakai email, bukan nomor HP.
- Reset password pelanggan oleh Kasir tidak ada, karena alur pelanggan tidak dikerjakan.
- Belum ada pengujian otomatis; pengujian dilakukan manual.

## 10. Referensi dan Bantuan

- **Dokumentasi resmi Laravel** (migrasi, validasi, Eloquent, autentikasi, pesan validasi) untuk menyusun struktur proyek.
- **Claude (Anthropic)** dipakai untuk: merancang dokumen perancangan (use case, class diagram, activity diagram, ERD, skenario, UI/UX), membantu menulis kode dan migrasi, dan menjelaskan logika kode agar saya bisa mempertanggungjawabkannya. **[ISI: tuliskan dengan jujur bagian kode yang saya ubah atau tulis sendiri dari hasil AI.]**
- **Asisten AI lain di editor** (file konteks `AGENTS.md` dan `CLAUDE.md` di repositori adalah file panduan untuk alat AI, bukan bagian aplikasi). **[ISI: sebutkan alat yang benar-benar dipakai.]**
- **Data awal** disediakan oleh klien (panitia) dalam bentuk CSV.