# SampahKu

SampahKu adalah aplikasi Laravel untuk operasional bank sampah. Petugas membuat akun nasabah, mencatat sampah anorganik terpilah, dan melayani penukaran poin menjadi sembako. Nasabah masuk dengan nomor telepon atau kode nasabah untuk melihat saldo poinnya.

Proyek ini menggunakan konsep rancangan EcoPoin dengan nama akhir **SampahKu**.

## Masalah, SDG, dan manfaat

Pencatatan manual menyulitkan petugas untuk mencocokkan timbangan, saldo, dan stok. SampahKu mendukung **SDG 12, target 12.5** dengan mencatat sampah yang dikumpulkan untuk daur ulang dan memberi insentif bagi nasabah yang memilah sampah.

| Manfaat | Indikator yang dapat diukur |
|---|---|
| Mengetahui jumlah sampah yang terkumpul | Total kg atau pcs per jenis sampah. Satuan dihitung terpisah. |
| Memantau manfaat untuk nasabah | Jumlah nasabah, poin dari setoran, dan poin yang ditukar. |
| Mempermudah rekap operasional | Bandingkan waktu rekap manual dengan rekap SampahKu untuk jumlah transaksi yang sama. |

Angka pengurangan sampah ke TPA dan penghematan waktu memerlukan pengukuran lapangan. Laporan petugas menggunakan data transaksi yang tercatat dan hanya menghitung transaksi yang belum dibatalkan.

## Alur MVP

1. Petugas mencari nasabah atau membuat akun baru. Sistem membuat kode nasabah.
2. Petugas memilih jenis sampah dan memasukkan hasil timbang atau jumlah pcs. Server menghitung **jumlah × poin per satuan**, lalu membulatkannya ke poin bulat terdekat.
3. Petugas memilih sembako dan jumlah unit. Server memeriksa saldo dan stok, lalu menyimpan penukaran serta mengurangi keduanya dalam satu transaksi database.
4. Nasabah melihat saldo di dashboard. Petugas melihat riwayat setoran, riwayat penukaran, serta ringkasan sampah dan poin.
5. Petugas bisa mengarsipkan item katalog dan membatalkan transaksi yang salah. Pembatalan penukaran mengembalikan poin dan stok. Pembatalan setoran mengurangi poin yang sebelumnya ditambahkan jika saldo nasabah masih mencukupi.

Versi ini mencatat satu jenis sampah atau satu produk per transaksi. Untuk mengikuti contoh rancangan dengan tiga jenis sampah, masukkan tiga setoran berturut-turut.

## Teknologi

- Laravel 13, PHP 8.5 untuk setup yang telah diuji, dan Composer 2.
- MySQL dengan ekstensi PHP `pdo_mysql`.
- Blade dan CSS lokal. Aplikasi bisa dijalankan tanpa Node.js.

## ERD

![ERD SampahKu](docs/erd.png)

Diagram menampilkan lima tabel inti. `users` menyimpan akun dan saldo poin. `waste_categories` dan `reward_items` menyimpan katalog. Setiap `deposits` terkait dengan satu nasabah dan satu kategori sampah. Setiap `redemptions` terkait dengan satu nasabah dan satu produk sembako.

Nama dan tarif disalin saat transaksi agar riwayat tetap akurat ketika katalog diperbarui. Pengarsipan katalog dan pembatalan transaksi membantu menjaga catatan untuk penelusuran.

## Pembagian tugas

Nama mengikuti README awal. Lengkapi nama dan NIM di dokumen tim sebelum pengumpulan.

| Anggota | Tabel utama | Tanggung jawab | Branch |
|---|---|---|---|
| Kevin | `waste_categories`, `reward_items` | Katalog, validasi tarif dan stok, arsip, integrasi | `feature/waste-categories`, `feature/reward-items` |
| Nindy | `deposits` | Form setoran, perhitungan poin, riwayat, pembatalan | `feature/deposits` |
| Dinda | `redemptions` | Form penukaran, validasi saldo dan stok, pembatalan | `feature/redemptions` |

Untuk setiap tabel, anggota menguasai migration, relasi Eloquent, data contoh, controller, validasi, dan tampilan. Tabel akun `users` di luar kuota anggota.

## Instalasi lokal

1. Clone atau ekstrak repositori, lalu buka folder proyek di terminal. Jalankan `php -v` dan `composer --version` untuk memastikan keduanya terpasang.
2. Aktifkan MySQL. Buat database bernama `sampahku`, misalnya melalui phpMyAdmin atau dengan SQL berikut.

   ```sql
   CREATE DATABASE sampahku CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

3. Salin `.env.example` menjadi `.env`. Di Windows PowerShell, jalankan `Copy-Item .env.example .env`. Di macOS atau Linux, jalankan `cp .env.example .env`. Atur koneksi berikut di `.env`. Sesuaikan `DB_USERNAME` dan `DB_PASSWORD` dengan akun MySQL lokal.

   ```dotenv
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=sampahku
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. Jalankan perintah berikut satu per satu untuk memasang dependensi, membuat tabel, dan menyiapkan data demo.

   ```sh
   composer install
   php artisan key:generate
   php artisan migrate
   php artisan db:seed --class=DemoUserSeeder
   php artisan db:seed --class=WasteCategorySeeder
   php artisan db:seed --class=RewardItemSeeder
   ```

5. Jika Admin Demo mendapat `403 Forbidden` saat membuka halaman petugas, atur peran akun demo di database lokal.

   ```sh
   php artisan tinker --execute="dump(\App\Models\User::where('email', 'admin.demo@sampahku.test')->update(['role' => 'petugas']));"
   ```

6. Jalankan `php artisan serve`, lalu buka [SampahKu lokal](http://127.0.0.1:8000).

| Akun demo | Nomor atau kode | Kata sandi lokal |
|---|---|---|
| Admin Demo | `081200000001` | `AdminDemo123!` |
| Bu Sari | `SK-DEMO` atau `081200000002` | `SariDemo123!` |

Seeder akun contoh hanya berjalan di lingkungan lokal atau pengujian. Sertakan `composer.lock` dalam repositori dan simpan kredensial lokal di `.env`.

## Demo singkat

1. Gunakan data demo dengan saldo Bu Sari **0 poin** dan stok **20 unit** untuk Beras 1 kg.
2. Masuk sebagai Admin Demo. Catat setoran PET 2 kg (60 poin), kardus 4 kg (60 poin), dan botol kaca 10 pcs (30 poin). Saldo Bu Sari menjadi **150 poin**.
3. Tukar satu unit Beras 1 kg dengan biaya **140 poin**. Saldo Bu Sari menjadi **10 poin** dan stok beras turun dari **20 ke 19 unit**.
4. Buka Laporan Petugas. Cek total sampah per jenis dan satuan, **150 poin dari setoran**, dan **140 poin yang ditukar** jika hanya transaksi demo ini yang aktif.
5. Keluar, lalu masuk sebagai Bu Sari dan pastikan Dashboard Nasabah menampilkan **10 poin**.

## Alur kerja GitHub

1. Gunakan satu repositori tim dan undang dosen `@rudyekoprasetya` sebagai kolaborator.
2. Branch `develop` adalah branch default dan tempat menggabungkan pekerjaan tim. Branch `main` digunakan untuk versi stabil yang siap didemonstrasikan.
3. Kerjakan perubahan di branch terpisah, misalnya `feature/*` untuk fitur atau `docs/*` untuk dokumentasi. Push branch tersebut dan buka Pull Request ke `develop`. Minimal satu anggota tim lain harus memberi **Approve** sebelum PR di-merge.
4. Setelah fitur inti digabung dan lolos pengujian, buka Pull Request dari `develop` ke `main` untuk merilis versi demo. Push langsung ke `develop` dan `main` dilarang.
5. Gunakan awalan `feat:` untuk fitur baru, `fix:` untuk perbaikan, `docs:` untuk dokumentasi, dan `refactor:` untuk perapian kode tanpa mengubah fungsinya.