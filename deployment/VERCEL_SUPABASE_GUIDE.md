# Panduan Deploy SIM-MBG ke Vercel & Supabase (PostgreSQL)

Dokumen ini berisi langkah-langkah lengkap untuk men-deploy aplikasi Laravel **SIM-MBG SPPG Sungai Selayur 1** ke **Vercel** dengan database **Supabase (PostgreSQL)**.

---

## Langkah 1: Siapkan Database di Supabase

1. Login ke [supabase.com](https://supabase.com) dan klik **New Project**.
2. Isi nama proyek (misal: `sim-mbg-selayur1`), buat **Database Password** yang kuat (catat password ini), dan pilih region terdekat (**Southeast Asia / Singapore**).
3. Setelah proyek aktif, klik tombol **Connect** di bagian atas dashboard Supabase:
   - Pilih tab **Connection String** $\rightarrow$ **Transaction pooler** (Port `6543`, IPv4 compatible — **wajib untuk Vercel serverless**).
   - Catat nilai berikut:
     - `DB_HOST`: `aws-0-ap-southeast-1.pooler.supabase.com` *(sesuai yang tampil di Supabase Anda)*
     - `DB_PORT`: `6543`
     - `DB_DATABASE`: `postgres`
     - `DB_USERNAME`: `postgres.<project-ref>`
     - `DB_PASSWORD`: `<password-database-anda>`

---

## Langkah 2: Migrasi & Seeding Database ke Supabase (Dari Lokal)

Sebelum aplikasi dibuka di Vercel, buat seluruh tabel dan data awal di Supabase langsung dari terminal komputer Anda:

1. Buka file `.env` lokal Anda sementara (atau gunakan koneksi sementara), pastikan ekstensi `pdo_pgsql` aktif di PHP lokal Anda.
2. Jalankan migrasi & seeder langsung mengarah ke Supabase (**Session Pooler / Port 5432** disarankan saat `migrate`):
   ```powershell
   $env:DB_CONNECTION="pgsql"
   $env:DB_HOST="aws-0-ap-southeast-1.pooler.supabase.com"
   $env:DB_PORT="5432"
   $env:DB_DATABASE="postgres"
   $env:DB_USERNAME="postgres.<project-ref>"
   $env:DB_PASSWORD="PASSWORD_SUPABASE_ANDA"
   $env:DB_SSLMODE="require"

   php artisan migrate --seed --force
   ```
3. Pastikan di **Table Editor** Supabase tabel-tabel (`users`, `daily_menus`, `ingredients`, dll.) sudah terisi data seeder.

---

## Langkah 3: Push Pembaruan Konfigurasi Vercel ke GitHub

Pastikan file konfigurasi Vercel (`api/index.php`, `vercel.json`, `.vercelignore`, serta penyesuaian PostgreSQL) sudah di-push ke branch `main` GitHub Anda:

```powershell
git add .
git commit -m "chore: konfigurasi deployment Vercel dan Supabase PostgreSQL"
git push origin main
```

---

## Langkah 4: Deploy ke Vercel

1. Buka [vercel.com](https://vercel.com), login dengan akun GitHub Anda, lalu klik **Add New... $\rightarrow$ Project**.
2. Import repositori **`Makan-Bergizi-Gratis`**.
3. Pada bagian **Framework Preset**, biarkan **Other** *(sudah diatur otomatis oleh `vercel.json`)*.
4. Buka bagian **Environment Variables** dan masukkan variabel berikut:

| Key | Value |
|---|---|
| `APP_NAME` | `SIM-MBG SPPG Sungai Selayur 1` |
| `APP_ENV` | `production` |
| `APP_DEBUG` | `false` |
| `APP_KEY` | *(salin dari `APP_KEY` di `.env` lokal atau generate baru dengan `php artisan key:generate --show`)* |
| `APP_URL` | `https://<nama-project-anda>.vercel.app` |
| `APP_LOCALE` | `id` |
| `DB_CONNECTION` | `pgsql` |
| `DB_HOST` | `aws-0-ap-southeast-1.pooler.supabase.com` *(sesuai Supabase Anda)* |
| `DB_PORT` | `6543` |
| `DB_DATABASE` | `postgres` |
| `DB_USERNAME` | `postgres.<project-ref>` |
| `DB_PASSWORD` | `<password-database-supabase>` |
| `DB_SSLMODE` | `require` |
| `DB_EMULATE_PREPARES` | `true` |
| `SESSION_DRIVER` | `database` |
| `CACHE_STORE` | `database` |
| `SESSION_SECURE_COOKIE` | `true` |
| `LOG_CHANNEL` | `stderr` |

5. Klik **Deploy** dan tunggu hingga proses build selesai.

---

## Catatan Penting Serverless (Vercel)
- **Penyimpanan File Upload:** Karena sistem file Vercel bersifat *read-only* dan sementara (`/tmp`), unggahan foto bukti/logo pada disk lokal tidak bertahan permanen antar-request. Untuk penyimpanan foto permanen di produksi Vercel, disarankan menyambungkan **Supabase Storage (S3-compatible)** pada `FILESYSTEM_DISK=s3` di tahap berikutnya.
- **Session & Cache:** Sudah diarahkan ke database Supabase (`SESSION_DRIVER=database`, `CACHE_STORE=database`) dan kompilasi Blade diarahkan ke `/tmp/views` agar tidak error *read-only filesystem*.
