# Thriftly — Curated Preloved & Thrift Marketplace

Aplikasi web marketplace barang *preloved* dan *thrift* terkurasi berbasis **Laravel 12, MySQL, dan Bootstrap 5** (tanpa Livewire & Filament). Dirancang dengan model **perantara P2P (dual-role ala Carousell)**, transparansi **Grade Kondisi (A/B/C)**, fitur **Ajukan Nego (anti-lowball 50%)**, **In-App Chat**, **Proposal Pemesanan (COD / Transfer Langsung)**, serta lokalisasi **2 bahasa (Indonesia & Inggris)**.

## Fitur Utama
- **Dual-Role Member & Role Middleware (`admin` vs `member`):** Satu akun `member` bisa menjual sekaligus membeli (dilengkapi proteksi anti beli/nego barang sendiri); `admin` khusus kurasi, kategori, pantau transaksi, dan moderasi ulasan.
- **5 Modul CRUD Utama:** Kategori (bilingual), Produk Preloved (+ kurasi Admin & wajib minus untuk Grade C), Alamat, Penawaran Nego, dan Ulasan Penjual.
- **Fitur Transaksi (`orders`):** Pengajuan Proposal Pemesanan tanpa pembayaran di aplikasi (*COD / Transfer Langsung*), penguncian stok atomik (`DB::transaction` + `lockForUpdate`), konfirmasi penjual, hingga penyelesaian & ulasan.
- **In-App Chat (`chat_messages`):** Fitur *Chat Penjual* per produk dan *Inbox Pesan* dengan badge belum dibaca.
- **Lokalisasi 2 Bahasa (`ID` / `EN`):** Middleware `SetLocale` + terjemahan UI, nama kategori, dan pesan validasi.

## Instalasi Singkat
```bash
composer install
copy .env.example .env
php artisan key:generate
php artisan storage:link
```
1. Buat database MySQL bernama `thriftly_db` (atau impor file `database/thriftly_db.sql`).
2. Jalankan migrasi & seeder (jika belum impor `.sql`):
   ```bash
   php artisan migrate --seed
   ```
3. Jalankan server:
   ```bash
   php artisan serve
   ```
4. Buka `http://127.0.0.1:8000`.

## Akun Demo (Password: `password`)
| Role | Username | Email |
| :--- | :--- | :--- |
| Admin / Kurator | `@admin_thriftly` | `admin@thriftly.test` |
| Member (Jual & Beli) | `@nadia_thrift` | `nadia@thriftly.test` |
| Member (Jual & Beli) | `@budi_s` | `budi@thriftly.test` |

## Dokumentasi & Database
- User Manual (PDF): `docs/User-Manual-Thriftly.pdf`
- Ekspor Database MySQL: `database/thriftly_db.sql`
- Pengujian Otomatis: `vendor/bin/phpunit --testdox` (`9 tests, 88 assertions`)
