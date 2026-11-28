# Bank Sampah Digital

Aplikasi web berbasis Laravel untuk mengelola **bank sampah digital** — warga menyetor
sampah anorganik terpilah untuk dikonversi menjadi saldo poin, yang dapat ditukar
dengan sembako/kebutuhan pokok.

## 🎯 Keselarasan SDGs

Proyek ini mendukung **SDG 12: Responsible Consumption and Production**,
khususnya target **12.5** — mengurangi produksi limbah secara signifikan
melalui pencegahan, pengurangan, daur ulang, dan penggunaan kembali.

## 💰 Business Value

| Aspek | Nilai Bisnis |
|---|---|
| Efisiensi rantai distribusi | Memangkas peran pengepul konvensional — warga mendapat harga poin lebih adil |
| Ekonomi mikro | Warga memperoleh "dompet digital" dari sampah → daya beli rumah tangga naik |
| Operasional bank sampah | Rekap stok & transaksi otomatis, menggantikan pencatatan manual |
| Lingkungan | Volume sampah ke TPA turun; sampah terpilah bernilai jual lebih tinggi |

## 🛠️ Tech Stack

- **PHP** 8.2+
- **Laravel** (versi stabil terbaru)
- **MySQL**
- **Blade** (dengan sedikit Livewire untuk interaksi transaksi)
- **Vite + Tailwind CSS**

## 👥 Tim & Pembagian Tabel

| Anggota | Peran | Tabel yang Dipegang | Branch |
|---|---|---|---|
| [Nama Ketua] | Ketua / Integrasi | `waste_categories`, `reward_items` | `feature/waste-categories`, `feature/reward-items` |
| [Nama Anggota 2] | Anggota | `deposits` | `feature/deposits` |
| [Nama Anggota 3] | Anggota | `redemptions` | `feature/redemptions` |

> Catatan: tabel `users`, `password_reset_tokens`, `sessions`, dan `jobs`
> **tidak dihitung** sebagai kuota tabel anggota sesuai ketentuan dokumen.

## 🗺️ Entity Relationship Diagram (ERD)

![ERD Bank Sampah Digital](docs/erd.png)

> File ERD disimpan di `docs/erd.png` (menyusul setelah rancangan final).

## 🚀 Alur Transaksi MVP

1. **Warga setor sampah** → pilih `waste_category` + input berat (kg)
   → sistem hitung `berat × harga_poin_per_kg = poin`
   → tersimpan di `deposits`, saldo poin warga bertambah
2. **Warga tukar poin** → pilih `reward_item`
   → validasi saldo cukup & stok tersedia
   → tersimpan di `redemptions`, saldo berkurang & stok reward berkurang
3. **Admin lihat laporan** → total sampah per kategori & total poin tersalurkan

## 📦 Panduan Instalasi Lokal

```bash
git clone https://github.com/[username-github]/bank-sampah-digital.git
cd bank-sampah-digital
git checkout develop

composer install
cp .env.example .env
php artisan key:generate

# Sesuaikan kredensial database di file .env, lalu:
php artisan migrate --seed
php artisan storage:link
npm install && npm run dev

php artisan serve
```

Buka `http://127.0.0.1:8000`.

## 🌿 Git Workflow Tim

- Branch utama: `main` (rilis stabil) dan `develop` (integrasi)
- Setiap anggota bekerja di `feature/<nama-tabel>`-nya
- Semua merge ke `develop` lewat **Pull Request** dengan **minimal 1 approval**
- Konvensi commit: `feat:`, `fix:`, `docs:`, `refactor:`

## 📄 Lisensi

Dikembangkan untuk Proyek Akhir Semester — Pemrograman Web Full Stack.