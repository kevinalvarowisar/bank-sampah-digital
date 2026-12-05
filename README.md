# SampahKu

SampahKu adalah aplikasi Laravel untuk operasional bank sampah. Petugas membuat akun nasabah, mencatat sampah anorganik terpilah, dan melayani penukaran poin menjadi sembako. Nasabah masuk dengan nomor telepon atau kode untuk melihat saldo dan riwayat transaksi sendiri.

Proyek ini menggunakan konsep rancangan EcoPoin dengan nama akhir **SampahKu**.

## Masalah, SDG, dan manfaat

Pencatatan manual menyulitkan petugas untuk mencocokkan timbangan, saldo, dan stok. SampahKu mendukung **SDG 12, target 12.5** dengan mencatat sampah yang dikumpulkan untuk daur ulang dan memberi insentif bagi nasabah yang memilah sampah.

| Manfaat | Indikator yang dapat diukur |
|---|---|
| Mengetahui jumlah sampah yang terkumpul | Total kg atau pcs per jenis sampah. Satuan dihitung terpisah. |
| Memantau manfaat untuk nasabah | Jumlah nasabah, poin dari setoran, dan poin yang ditukar. |
| Mempermudah rekap operasional | Bandingkan waktu rekap manual dengan rekap SampahKu untuk jumlah transaksi yang sama. |

Angka pengurangan sampah ke TPA dan penghematan waktu memerlukan pengukuran lapangan. Dashboard menggunakan data transaksi yang tercatat.

## Alur MVP

1. Petugas mencari nasabah atau membuat akun baru. Sistem membuat kode nasabah.
2. Petugas memilih jenis sampah dan memasukkan jumlah hasil timbang atau jumlah pcs. Server menghitung **jumlah × poin per satuan**, dengan pembulatan ke poin bulat terdekat.
3. Petugas memilih sembako dan jumlah unit. Server memeriksa saldo dan stok, lalu menyimpan penukaran serta mengurangi keduanya dalam satu transaksi database.
4. Nasabah melihat saldo dan transaksi terbarunya. Petugas melihat ringkasan sampah dan poin.
5. Petugas bisa mengarsipkan item katalog dan membatalkan transaksi yang salah. Pembatalan mengembalikan saldo atau stok sesuai jenis transaksi. Setoran hanya bisa dibatalkan jika saldo cukup untuk menarik kembali poinnya.

Versi ini mencatat satu jenis sampah atau satu produk per transaksi. Untuk mengikuti contoh rancangan dengan tiga jenis sampah, masukkan tiga setoran berturut-turut.

## Teknologi

- Laravel 13, PHP 8.3–8.5, dan Composer 2.
- MySQL dengan ekstensi PHP `pdo_mysql`.
- Blade dan CSS lokal. Aplikasi bisa dijalankan tanpa Node.js.

## ERD

![ERD SampahKu](docs/erd.png)

`users` menyimpan akun dan saldo. `waste_categories` dan `reward_items` menyimpan katalog. `deposits` dan `redemptions` menyimpan relasi ke nasabah dan item, serta salinan nama dan tarif saat transaksi. Salinan ini menjaga riwayat jika katalog diperbarui. Arsip dan pembatalan menjaga catatan transaksi untuk penelusuran.

## Pembagian tugas

Nama mengikuti README awal. Lengkapi nama dan NIM di dokumen tim sebelum pengumpulan.

| Anggota | Tabel utama | Tanggung jawab | Branch |
|---|---|---|---|
| Kevin | `waste_categories`, `reward_items` | Katalog, validasi tarif dan stok, arsip, integrasi | `feature/waste-categories`, `feature/reward-items` |
| Nindy | `deposits` | Form setoran, perhitungan poin, riwayat, pembatalan | `feature/deposits` |
| Dinda | `redemptions` | Form penukaran, validasi saldo dan stok, pembatalan | `feature/redemptions` |

Untuk setiap tabel, anggota menguasai migration, relasi Eloquent, data contoh, controller, validasi, dan tampilan. Tabel akun `users` di luar kuota anggota.

## Instalasi lokal

1. Ekstrak proyek dan buka folder `sampahku` di terminal. Jalankan `php -v` dan `composer --version` untuk memastikan keduanya terpasang.
2. Aktifkan MySQL. Buat database bernama `sampahku`, misalnya melalui phpMyAdmin atau dengan SQL berikut.

   ```sql
   CREATE DATABASE sampahku CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

3. Salin konfigurasi. Di Windows PowerShell, jalankan `Copy-Item .env.example .env`. Di macOS/Linux, jalankan `cp .env.example .env`. Isi `DB_USERNAME` dan `DB_PASSWORD` sesuai akun MySQL lokal.
4. Jalankan perintah ini satu per satu.

   ```sh
   composer install
   php artisan key:generate
   php artisan migrate --seed
   php artisan serve
   ```

5. Buka [SampahKu lokal](http://127.0.0.1:8000).

| Akun demo | Nomor atau kode | Kata sandi lokal |
|---|---|---|
| Admin | `081200000001` | `AdminDemo123!` |
| Bu Sari | `SK-DEMO` atau `081200000002` | `SariDemo123!` |

Seeder akun contoh hanya berjalan di lingkungan lokal atau pengujian. Untuk pengumpulan, sertakan `composer.lock` yang dihasilkan Composer dan simpan kredensial lokal di `.env`.

## Demo singkat

Gunakan database awal dengan saldo Sari 0. Masuk sebagai admin dan catat PET 2 kg (60 poin), kardus 4 kg (60 poin), serta botol kaca 10 pcs (30 poin). Saldo menjadi 150. Tukar satu Beras 1 kg dengan biaya 140 poin. Saldo menjadi **10** dan stok beras berubah dari **20 ke 19**. Keluar, lalu masuk sebagai Sari dan periksa riwayatnya. Angka 50 poin pada rancangan awal mencakup tambahan saldo awal 40 poin.


## Alur kerja GitHub

1. Gunakan satu repositori tim dan undang dosen `@rudyekoprasetya` sebagai kolaborator.
2. Branch `develop` adalah branch default dan tempat menggabungkan pekerjaan tim. Branch `main` digunakan untuk versi stabil yang siap didemonstrasikan.
3. Kerjakan dan push perubahan ke branch `feature/*`, lalu buka Pull Request ke `develop`. Minimal satu anggota tim lain harus memberi **Approve** sebelum PR di-merge.
4. Setelah fitur inti digabung dan lolos pengujian, buka Pull Request dari `develop` ke `main` untuk merilis versi demo. Push langsung ke `develop` dan `main` dilarang.
5. Gunakan awalan `feat:` untuk fitur baru, `fix:` untuk perbaikan, `docs:` untuk dokumentasi, dan `refactor:` untuk perapian kode tanpa mengubah fungsinya.