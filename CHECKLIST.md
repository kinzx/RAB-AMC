# Checklist Progres & Akun Proyek RAB-AMC

Dokumen acuan: [RAB-AMC.md](RAB-AMC.md)

---

## 1. Akun Uji Tersedia (`UserSeeder`)

Password default seluruh akun: `Password123!`

| Username | Email | Role / Group | Keterangan |
|---|---|---|---|
| `admin` | `admin@rab-amc.local` | `admin` | Kelola user, role, master data, proyek, RAB, audit log |
| `estimator` | `estimator@rab-amc.local` | `estimator` | Kelola master data, proyek, susun RAB, ajukan approval |
| `manajer` | `manajer@rab-amc.local` | `manajer` | Review & approval level 1 |
| `keuangan` | `keuangan@rab-amc.local` | `keuangan` | Review & approval level 2 |
| `direktur` | `direktur@rab-amc.local` | `direktur` | Approval final level 3 |
| `auditor` | `auditor@rab-amc.local` | `auditor` | Read-only master/proyek/RAB/report & audit log |

*(Catatan: ubah password dan nonaktifkan seeder ini sebelum masuk ke environment produksi.)*

---

## 2. Checklist Pekerjaan

### Sudah Dikerjakan
- [x] **Setup CI4 & Environment**: `composer install`, `.env` (`CI_ENVIRONMENT = development`), `encryption.key`, database MySQL `rab_amc`.
- [x] **Integrasi Template Sneat Bootstrap 5**: aset statis di `public/assets/`, pemecahan layout di `app/Views/layout/` (`main.php`, `headbar.php`, `sidebar.php`, `navbar.php`, `footer.php`, `alerts.php`), dan dashboard ringkasan `app/Views/dashboard/index.php`.
- [x] **CodeIgniter Shield Auth & Custom Login**: instalasi `codeigniter4/shield` v1.5.0, migrasi tabel Shield & Settings, route `/register` dinonaktifkan (`$allowRegistration = false`), login mendukung username atau email (`App\Controllers\Auth\LoginController`), tampilan login kustom `app/Views/Shield/login.php`, dropdown navbar dibersihkan ke Logout.
- [x] **Sprint 1 (User, Role & Filter)**: konfigurasi `app/Config/AuthGroups.php`, `app/Filters/RoleFilter.php`, `UserSeeder`, serta halaman Admin `/admin/users` (tambah user & ubah role).
- [x] **Migrasi Database Lengkap (ERD)**:
  - Master: `hospitals`, `units`, `categories`, `vendors`, `price_items`, `price_item_histories`, `ahsp_templates`, `ahsp_components`.
  - Proyek & RAB: `projects`, `rab_headers`, `rab_items`, `rab_item_details`.
  - Workflow & Audit: `approvals`, `attachments`, `realizations`, `change_orders`, `activity_logs`.
- [x] **Sprint 2 (Master Data CRUD)**: `UnitController`, `CategoryController`, `VendorController`, view Sneat, dan `MasterSeeder`.
- [x] **Sprint 3 (Price Items, AHSP & Import Excel)**: `PriceItemController` (CRUD, histori harga `price_item_histories`, import `.xlsx/.xls/.csv`) dan `AhspController` (`/master/ahsp` CRUD template & komponen AHSP).
- [x] **Sprint 4–5 (Proyek, RAB Items, Lampiran & RabCalculator)**: `ProjectController`, `RabController` (snapshot `unit_price`, lookup master harga & AHSP, overhead/contingency/PPN), `AttachmentController` (upload/download/hapus lampiran proyek & RAB), `RabCalculator` service, dan unit test `tests/unit/RabCalculatorTest.php`.
- [x] **Sprint 6 (Submit & Approval)**: `ApprovalService` + `ApprovalController` (`/approvals`, inbox per level, approve/reject dengan catatan).
- [x] **Sprint 7 (Export Excel & PDF)**: `/rab/{id}/export/excel` (`PhpSpreadsheet`) dan `/rab/{id}/export/pdf` (`Dompdf` + `app/Views/rab/pdf.php`).
- [x] **Sprint 8 (Dashboard & Report)**: ringkasan angka di `Home::index` dan modul `/reports` (`ReportController`).
- [x] **Sprint 9 (Audit Log, Revisi & Realisasi/Change Order)**: `AuditService` + `ActivityLogModel`, halaman `/admin/audit`, clone revisi versi RAB (`/rab/{id}/revise`), serta `RealizationController` (`/projects/{id}/realizations` & Change Orders).

---

### Belum Dikerjakan / Opsional Fase Lanjut
- [ ] **Konfigurasi Email & Notifikasi**: set `Config\Email::$fromEmail` & SMTP di `.env`, lalu aktifkan pengiriman email di `ApprovalService`.
- [ ] **Salin Aset Logo Login**: taruh `public/header.png` dan `public/AMC-tanpa-nama-pad.png` ke folder `public/`.
- [ ] **Penyesuaian Alur Approval Spesifik RS**: konfirmasi jika perlu mengubah 3 level (`manajer` / `keuangan` / `direktur`) menjadi alur spesifik (`acc mbak ain` / `kepala instalasi` / `acc non medis` / `direktur utama`).
- [ ] **UAT & Hardening**: pengujian end-to-end dengan data riil, nonaktifkan `UserSeeder`, dan ubah `CI_ENVIRONMENT = production`.
