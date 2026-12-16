# RAB-AMC — Sistem Rencana Anggaran Biaya RS AMC Muhammadiyah

Aplikasi web penyusunan, persetujuan (approval berjenjang), pelaporan, dan audit **Rencana Anggaran Biaya (RAB)** Rumah Sakit berbasis **CodeIgniter 4**, **CodeIgniter Shield**, dan **Sneat Bootstrap 5**.

Dokumen arsitektur & progres:
- [RAB-AMC.md](RAB-AMC.md) — Use case, ERD, state diagram, route, dan permission matrix.
- [CHECKLIST.md](CHECKLIST.md) — Daftar akun uji dan status pengerjaan per sprint.

---

## Fitur Utama
- **Autentikasi & Otorisasi (CodeIgniter Shield)**: Login dengan username atau email (`/register` dinonaktifkan), 6 role (`admin`, `estimator`, `manajer`, `keuangan`, `direktur`, `auditor`), dan `RoleFilter`.
- **Master Data**: Unit RS (`gedung`/`lantai`/`ruang`), Kategori, Vendor, Item Harga (beserta histori perubahan harga & import Excel/CSV), serta Template AHSP & komponennya.
- **Proyek & Penyusunan RAB**: Multi-versi RAB (`DRAFT` sampai `LOCKED`), snapshot harga satuan, lookup dari Master Harga / AHSP, kalkulasi otomatis overhead, contingency, dan PPN (`RabCalculator`), serta lampiran dokumen.
- **Approval Berjenjang & Revisi**: Inbox approval 3 level (`Manajer Unit` → `Keuangan` → `Direktur`), penolakan kembali ke `DRAFT` dengan catatan, dan clone revisi versi baru dari RAB `LOCKED`.
- **Export, Laporan & Audit**: Export RAB ke **Excel** (`PhpSpreadsheet`) dan **PDF** (`Dompdf`), dashboard ringkasan, laporan RAB, realisasi & change order, manajemen user/role, dan `activity_logs`.

---

## Persyaratan Sistem
- PHP `^8.2` (ekstensi `intl`, `mbstring`, `gd`, `zip`, `xml`, `mysqli`)
- Composer
- MySQL 8 / MariaDB

---

## Instalasi & Setup Lokal

1. **Install dependensi**
   ```bash
   composer install
   ```

2. **Konfigurasi environment**
   Salin `env` menjadi `.env`, lalu sesuaikan `app.baseURL` dan koneksi database:
   ```ini
   CI_ENVIRONMENT = development
   app.baseURL = 'http://localhost:8080/'

   database.default.hostname = 127.0.0.1
   database.default.database = rab_amc
   database.default.username = root
   database.default.password =
   database.default.DBDriver = MySQLi
   database.default.port = 3306
   ```
   Generate encryption key dan buat database:
   ```bash
   php spark key:generate
   php spark db:create rab_amc
   ```

3. **Migrasi & Seeder Awal**
   ```bash
   php spark migrate --all
   php spark db:seed UserSeeder
   php spark db:seed MasterSeeder
   ```
   Akun uji hasil `UserSeeder` (password default `Password123!`) tercantum di [CHECKLIST.md](CHECKLIST.md).

4. **Jalankan server pengembangan**
   ```bash
   php spark serve
   ```
   Buka `http://localhost:8080/login`.

---

## Pengujian
```bash
vendor/bin/phpunit --no-coverage tests/unit/RabCalculatorTest.php
```
