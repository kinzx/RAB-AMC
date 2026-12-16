# Alur Sebenarnya


koordinator tidak semua instalasi -> acc mbak ain -> acc non medis -> derktur utama

Non-medis :
acc mbak ain -> kepala instalasi -> acc non medis -> derktur utama


# Dokumentasi Sistem RAB Rumah Sakit (CodeIgniter 4)

Berikut paket dokumentasi awal: **use case, user flow, state diagram, ERD, sequence diagram, route, dan permission matrix**. Semua diagram pakai Mermaid — kalau viewer kamu tidak render Mermaid, saya sertakan penjelasan teks di tiap bagian.

---

## 1. Aktor & Modul

| Aktor | Peran utama |
|---|---|
| **Admin** | Kelola user, role, master data, konfigurasi |
| **Estimator / Perencana** | Buat & susun RAB, ajukan approval |
| **Approver (Manajer Unit)** | Review tahap 1 |
| **Approver (Keuangan)** | Review tahap 2 |
| **Direktur** | Approval final |
| **Vendor** (opsional fase 2) | Lihat RAB yang di-assign, submit harga |
| **Auditor** | Read-only + audit log |

Modul: `Auth`, `Master`, `Project`, `Rab`, `Approval`, `Report`, `Dashboard`, `Audit`.

---

## 2. Use Case Diagram

```mermaid
flowchart LR
    A((Admin))
    E((Estimator))
    M((Manajer Unit))
    K((Keuangan))
    D((Direktur))
    AU((Auditor))

    UC1[Kelola User & Role]
    UC2[Kelola Master Data<br/>unit, vendor, kategori, harga]
    UC3[Buat Proyek RAB]
    UC4[Susun Item RAB]
    UC5[Import / Export Excel]
    UC6[Ajukan Approval]
    UC7[Review Level 1]
    UC8[Review Level 2]
    UC9[Approval Final]
    UC10[Lihat Dashboard & Laporan]
    UC11[Lihat Audit Log]

    A --> UC1
    A --> UC2
    A --> UC10
    E --> UC3
    E --> UC4
    E --> UC5
    E --> UC6
    E --> UC10
    M --> UC7
    K --> UC8
    D --> UC9
    AU --> UC10
    AU --> UC11
```

**Alur approval:** Estimator → Manajer Unit → Keuangan → Direktur → **LOCKED**.

---

## 3. User Flow Utama

### 3.1 Flow Login & Redirect per Role
```
[Login] → Shield Auth
   ├─ gagal → pesan error → [Login]
   └─ sukses → cek role
        ├─ Admin     → /admin/dashboard
        ├─ Estimator → /projects
        ├─ Approver  → /approvals (inbox)
        └─ Auditor   → /reports
```

### 3.2 Flow Master Data (Admin)
```
[Master] → pilih entitas
   ├─ Units (gedung/lantai/ruang) → CRUD → tree view
   ├─ Categories (sipil/MEP/gas medis/...)
   ├─ Vendors → CRUD
   ├─ Price Items → CRUD → [Import Excel] → validasi → commit
   └─ AHSP Templates (opsional)
```

### 3.3 Flow Buat Proyek RAB (Estimator)
```
[Proyek] → [+ Proyek Baru]
   → isi: nama, unit RS, tahun, jenis (konstruksi/alkes/operasional), estimasi
   → simpan draft proyek
   → [Buat RAB versi 1]
       → pilih template (opsional) atau kosong
       → tambah kategori pekerjaan
       → tambah item: (kategori, deskripsi, volume, satuan, harga)
             ├─ ambil dari library price_items (autocomplete)
             └─ atau input manual (harga disimpan snapshot!)
       → sistem hitung: subtotal per kategori → overhead → contingency → PPN → grand total
       → [Simpan Draft] / [Preview] / [Export draft]
   → [Ajukan Approval] → status: SUBMITTED
```

### 3.4 Flow Approval
```
[Approver inbox] → buka RAB
   → lihat detail + diff versi sebelumnya (jika revisi)
   → [Approve] → status lanjut ke level berikutnya
   → [Reject]  → wajib isi catatan → status: REJECTED → kembali ke estimator (DRAFT)
   → [Request Revision] → catatan → estimator revisi → versi baru dibuat

Direktur approve → status: APPROVED → LOCKED (read-only, tidak boleh edit)
```

### 3.5 Flow Revisi
```
RAB LOCKED → estimator klik [Buat Revisi]
   → sistem clone RAB → versi+1, status DRAFT
   → edit → ajukan approval ulang
   → versi lama tetap tersimpan (immutable)
```

### 3.6 Flow Export & Report
```
[Report] → pilih proyek + versi
   → pilih format: Excel (PhpSpreadsheet) / PDF (Dompdf/mPDF)
   → template: RAB Resmi / Rekap per Kategori / Perbandingan Versi
   → [Export] → file terunduh + dicatat di activity_log
```

---

## 4. State Diagram — Siklus Hidup RAB

```mermaid
stateDiagram-v2
    [*] --> DRAFT : Estimator buat RAB
    DRAFT --> SUBMITTED : Ajukan approval
    SUBMITTED --> REVIEW_L1 : Manajer Unit buka
    REVIEW_L1 --> REVIEW_L2 : Approve
    REVIEW_L1 --> DRAFT : Reject / minta revisi
    REVIEW_L2 --> REVIEW_L3 : Keuangan approve
    REVIEW_L2 --> DRAFT : Reject / minta revisi
    REVIEW_L3 --> APPROVED : Direktur approve
    REVIEW_L3 --> DRAFT : Reject / minta revisi
    APPROVED --> LOCKED : Sistem lock (immutable)
    LOCKED --> DRAFT : Buat revisi (clone versi baru)
    LOCKED --> [*]
```

Teks: **DRAFT → SUBMITTED → REVIEW_L1 → REVIEW_L2 → REVIEW_L3 → APPROVED → LOCKED**. Setiap penolakan kembali ke **DRAFT** dengan catatan.

---

## 5. ERD (Mermaid)

```mermaid
erDiagram
    USERS ||--o{ PROJECTS : creates
    USERS ||--o{ ACTIVITY_LOGS : generates
    ROLES ||--o{ USERS : has
    HOSPITALS ||--o{ UNITS : owns
    UNITS ||--o{ PROJECTS : targets
    UNITS ||--o{ UNITS : parent_of

    CATEGORIES ||--o{ CATEGORIES : parent_of
    CATEGORIES ||--o{ PRICE_ITEMS : groups
    CATEGORIES ||--o{ RAB_ITEMS : classifies

    VENDORS ||--o{ PRICE_ITEMS : quotes
    VENDORS ||--o{ RAB_ITEMS : optional_ref

    PRICE_ITEMS ||--o{ PRICE_ITEM_HISTORIES : has

    PROJECTS ||--o{ RAB_HEADERS : has_versions
    RAB_HEADERS ||--o{ RAB_ITEMS : contains
    RAB_HEADERS ||--o{ APPROVALS : routed_to
    RAB_HEADERS ||--o{ ATTACHMENTS : has
    RAB_ITEMS ||--o{ RAB_ITEM_DETAILS : details

    AHSP_TEMPLATES ||--o{ AHSP_COMPONENTS : contains
    RAB_ITEMS }o--o| AHSP_TEMPLATES : derived_from

    PROJECTS ||--o{ REALIZATIONS : tracks
    REALIZATIONS ||--o{ CHANGE_ORDERS : may_trigger

    USERS {
        bigint id PK
        string username UK
        string email UK
        string password_hash
        boolean is_active
        timestamp created_at
    }
    ROLES {
        int id PK
        string name UK
    }
    HOSPITALS {
        bigint id PK
        string name
        string address
    }
    UNITS {
        bigint id PK
        bigint hospital_id FK
        bigint parent_id FK
        string code
        string name
        enum type "gedung|lantai|ruang"
    }
    CATEGORIES {
        bigint id PK
        bigint parent_id FK
        string code UK
        string name
        enum group "sipil|arsitektur|mep|gas_medis|alkes|it|lain"
    }
    VENDORS {
        bigint id PK
        string name
        string type "kontraktor|supplier|konsultan"
        string contact
    }
    PRICE_ITEMS {
        bigint id PK
        bigint category_id FK
        bigint vendor_id FK
        string code UK
        string name
        string unit
        decimal base_price "18,2"
        date valid_from
        date valid_to
        enum source "internal|vendor|ahsp"
    }
    PRICE_ITEM_HISTORIES {
        bigint id PK
        bigint price_item_id FK
        decimal old_price
        decimal new_price
        timestamp changed_at
        bigint changed_by FK
    }
    AHSP_TEMPLATES {
        bigint id PK
        bigint category_id FK
        string code UK
        string name
        string unit
        decimal total_unit_cost
    }
    AHSP_COMPONENTS {
        bigint id PK
        bigint ahsp_template_id FK
        string description
        decimal coefficient
        decimal unit_price
    }
    PROJECTS {
        bigint id PK
        string code UK
        string name
        bigint unit_id FK
        int fiscal_year
        enum type "konstruksi|alkes|operasional|mix"
        enum status "draft|active|closed"
        bigint created_by FK
        timestamp created_at
    }
    RAB_HEADERS {
        bigint id PK
        bigint project_id FK
        int version
        enum status "DRAFT|SUBMITTED|REVIEW_L1|REVIEW_L2|REVIEW_L3|APPROVED|REJECTED|LOCKED"
        decimal subtotal
        decimal overhead_pct
        decimal overhead_amt
        decimal contingency_pct
        decimal contingency_amt
        decimal tax_pct
        decimal tax_amt
        decimal grand_total
        text notes
        bigint created_by FK
        timestamp submitted_at
        timestamp approved_at
    }
    RAB_ITEMS {
        bigint id PK
        bigint rab_header_id FK
        bigint category_id FK
        bigint price_item_id FK "nullable"
        bigint ahsp_template_id FK "nullable"
        string description
        decimal volume
        string unit
        decimal unit_price "snapshot"
        decimal subtotal
        int sort_order
    }
    RAB_ITEM_DETAILS {
        bigint id PK
        bigint rab_item_id FK
        string component_name
        decimal coefficient
        decimal unit_price
        decimal amount
    }
    APPROVALS {
        bigint id PK
        bigint rab_header_id FK
        int level
        bigint approver_id FK
        enum status "PENDING|APPROVED|REJECTED"
        text note
        timestamp acted_at
    }
    ATTACHMENTS {
        bigint id PK
        string owner_type "rab_header|project"
        bigint owner_id
        string path
        string mime
        bigint uploaded_by FK
        timestamp created_at
    }
    REALIZATIONS {
        bigint id PK
        bigint project_id FK
        date period
        decimal amount_spent
        decimal physical_progress_pct
        text notes
    }
    CHANGE_ORDERS {
        bigint id PK
        bigint realization_id FK
        string code
        decimal delta_amount
        text reason
        enum status "draft|approved|rejected"
    }
    ACTIVITY_LOGS {
        bigint id PK
        bigint user_id FK
        string action
        string entity
        bigint entity_id
        json old_value
        json new_value
        string ip
        timestamp created_at
    }
```

### 5.1 Catatan kritis ERD
- **`unit_price` di `rab_items` adalah snapshot.** Tidak boleh lookup ke `price_items` saat render — harga di master bisa berubah.
- **`price_item_histories`** wajib agar audit harga bisa dipertanggungjawabkan.
- **`rab_headers.version`** dimulai dari 1, naik saat revisi. Kombinasi `(project_id, version)` unik.
- **`approvals`** bisa multi-row per `rab_header_id` (satu per level).
- **`attachments`** polimorfik — dipakai untuk lampiran gambar kerja, BOQ, spesifikasi teknis.
- **`activity_logs`** pakai `json` (MySQL 8 / Postgres) untuk `old_value`/`new_value`.

---

## 6. Sequence Diagram

### 6.1 Buat Item RAB + Kalkulasi

```mermaid
sequenceDiagram
    actor E as Estimator
    participant UI as View (Form)
    participant C as RabController
    participant S as RabCalculator
    participant M as RabItemModel
    participant DB as Database

    E->>UI: input item (kategori, volume, satuan, harga)
    UI->>C: POST /rab/{id}/items
    C->>C: validate input (Validator CI4)
    C->>S: recalculate(rabHeader)
    S->>M: insert rab_item (snapshot harga)
    S->>S: hitung subtotal per kategori
    S->>S: hitung overhead + contingency + PPN
    S->>DB: BEGIN TRANSACTION
    S->>DB: update rab_headers totals
    S->>DB: COMMIT
    S-->>C: return updated totals
    C-->>UI: redirect + flash success
```

### 6.2 Approval 3 Level

```mermaid
sequenceDiagram
    actor E as Estimator
    actor A1 as Manajer Unit
    actor A2 as Keuangan
    actor A3 as Direktur
    participant Sys as ApprovalService
    participant DB as Database
    participant Mail as Notifier

    E->>Sys: submit RAB (v1)
    Sys->>DB: status=SUBMITTED, create approval L1 PENDING
    Sys->>Mail: notify A1
    A1->>Sys: approve
    Sys->>DB: approval L1=APPROVED, create L2 PENDING
    Sys->>Mail: notify A2
    A2->>Sys: approve
    Sys->>DB: approval L2=APPROVED, create L3 PENDING
    Sys->>Mail: notify A3
    A3->>Sys: approve
    Sys->>DB: approval L3=APPROVED, rab.status=APPROVED→LOCKED
    Sys->>Mail: notify E (selesai)
```

### 6.3 Import Excel Harga

```mermaid
sequenceDiagram
    actor Ad as Admin
    participant UI as Form
    participant C as PriceItemController
    participant Imp as ExcelImporter
    participant DB as Database

    Ad->>UI: upload file .xlsx
    UI->>C: POST /price-items/import
    C->>C: validate mime + size
    C->>Imp: parse(file)
    Imp-->>C: rows + errors
    alt ada error
        C-->>UI: tampilkan error per baris
    else valid
        C->>DB: BEGIN
        C->>DB: upsert price_items + insert histories
        C->>DB: COMMIT
        C-->>UI: ringkasan sukses
    end
```

---

## 7. Route & Filter (CI4)

```php
// app/Config/Routes.php
$routes->group('', ['filter' => 'auth'], static function ($routes) {

    $routes->get('/', 'Dashboard::index');

    // Admin only
    $routes->group('admin', ['filter' => 'role:admin'], static function ($routes) {
        $routes->resource('users');
        $routes->resource('roles');
        $routes->get('audit', 'Audit::index');
    });

    // Master data — admin & estimator
    $routes->group('master', ['filter' => 'role:admin,estimator'], static function ($routes) {
        $routes->resource('units');
        $routes->resource('categories');
        $routes->resource('vendors');
        $routes->resource('price-items');
        $routes->post('price-items/import', 'PriceItem::import');
    });

    // Proyek & RAB
    $routes->group('projects', ['filter' => 'role:admin,estimator'], static function ($routes) {
        $routes->get('/', 'Project::index');
        $routes->get('new', 'Project::new');
        $routes->post('/', 'Project::create');
        $routes->get('(:num)', 'Project::show/$1');
        $routes->post('(:num)/rab', 'Rab::create/$1');
    });

    $routes->group('rab', ['filter' => 'role:admin,estimator'], static function ($routes) {
        $routes->get('(:num)', 'Rab::show/$1');
        $routes->post('(:num)/items', 'Rab::addItem/$1');
        $routes->delete('items/(:num)', 'Rab::deleteItem/$1');
        $routes->post('(:num)/submit', 'Rab::submit/$1');
        $routes->post('(:num)/revise', 'Rab::revise/$1');
        $routes->get('(:num)/export/(:segment)', 'Rab::export/$1/$2');
    });

    // Approval — approver roles
    $routes->group('approvals', ['filter' => 'role:manajer,keuangan,direktur'], static function ($routes) {
        $routes->get('/', 'Approval::inbox');
        $routes->get('(:num)', 'Approval::show/$1');
        $routes->post('(:num)/approve', 'Approval::approve/$1');
        $routes->post('(:num)/reject', 'Approval::reject/$1');
    });

    // Report — semua role boleh baca
    $routes->group('reports', ['filter' => 'role:admin,estimator,manajer,keuangan,direktur,auditor'], static function ($routes) {
        $routes->get('/', 'Report::index');
        $routes->get('rab/(:num)', 'Report::rab/$1');
    });
});
```

Filter `role` cukup implementasi di `app/Filters/RoleFilter.php`:
```php
public function before(RequestInterface $request, $arguments = null)
{
    $user = auth()->user();
    if (!$user) return redirect()->to('/login');
    $userRoles = $user->getRoleNames(); // dari Shield
    foreach ($userRoles as $r) {
        if (in_array($r, $arguments, true)) return;
    }
    return redirect()->to('/')->with('error', 'Akses ditolak');
}
```

---

## 8. Permission Matrix

| Fitur | Admin | Estimator | Manajer | Keuangan | Direktur | Auditor |
|---|:---:|:---:|:---:|:---:|:---:|:---:|
| Kelola user/role | ✅ | ❌ | ❌ | ❌ | ❌ | ❌ |
| Master data | ✅ | ✅ | ❌ | ❌ | ❌ | 👁 |
| Buat proyek | ✅ | ✅ | ❌ | ❌ | ❌ | 👁 |
| Edit RAB (DRAFT) | ✅ | ✅ | ❌ | ❌ | ❌ | ❌ |
| Submit RAB | ✅ | ✅ | ❌ | ❌ | ❌ | ❌ |
| Approve L1 | ❌ | ❌ | ✅ | ❌ | ❌ | ❌ |
| Approve L2 | ❌ | ❌ | ❌ | ✅ | ❌ | ❌ |
| Approve L3 | ❌ | ❌ | ❌ | ❌ | ✅ | ❌ |
| Lihat RAB locked | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ |
| Export report | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ |
| Lihat audit log | ✅ | ❌ | ❌ | ❌ | ❌ | ✅ |

`👁` = read-only.

---

## 9. Sitemap (Ringkas)

```
/
├── /login
├── /dashboard
├── /admin
│   ├── /users  /roles  /audit
├── /master
│   ├── /units  /categories  /vendors  /price-items
├── /projects
│   ├── /new
│   └── /{id}
│       └── /rab/{rabId}
│           ├── /items
│           ├── /submit
│           ├── /revise
│           └── /export/{excel|pdf}
├── /approvals
│   └── /{rabId}  → approve / reject
└── /reports
    └── /rab/{id}
```

---

## 10. Rekomendasi Urutan Implementasi (Sprint Plan)

| Sprint | Deliverable |
|---|---|
| **S1** | Setup CI4 + Shield, layout, user & role, filter `auth` + `role` |
| **S2** | Master data: units, categories, vendors |
| **S3** | Price items + import Excel + history |
| **S4** | Project CRUD + RAB header |
| **S5** | RAB items CRUD + **RabCalculator** (overhead, contingency, PPN) |
| **S6** | Submit + approval 3 level + notifikasi email |
| **S7** | Export Excel & PDF |
| **S8** | Dashboard & report |
| **S9** | Audit log + revisi versi |
| **S10** | UAT + hardening |

---

## 11. Asumsi yang Perlu Dikonfirmasi
1. **Multi-RS** atau single RS? (erd saya sudah siap multi)
2. Format Excel RAB ada template resmi? Kalau ya, contoh kolomnya tolong dikirim.
3. Approval benar 3 level, atau 2 saja?
4. Vendor dikasih akses login atau cukup data master?
5. PPN selalu 11%, atau bisa variabel per proyek?
6. Butuh import RAB dari Excel lama (migrasi)?

---

Mau saya lanjutkan dengan salah satu ini?
- **Migration CI4 lengkap** (semua tabel di atas siap `php spark migrate`)
- **`RabCalculator` service** + unit test
- **`ApprovalService`** dengan logic state transition
- **Contoh view + controller** modul RAB pertama (CRUD item + kalkulasi live)