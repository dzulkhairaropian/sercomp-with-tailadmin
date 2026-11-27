# Product Requirements Document (PRD) — SerComp v2

> **Platform Manajemen Workshop Servis Laptop & PC Desktop**
> Versi: **3.0 (Final)** · Tanggal: **26 November 2026**
> Stack: **Laravel 12 (PHP 8.4) + TailAdmin (Tailwind CSS 4 + Alpine.js) + Vite**

---

## 1. Ringkasan Eksekutif

**SerComp** adalah sistem informasi manajemen bengkel servis komputer (Laptop & PC Desktop) berbasis web yang menghubungkan **Customer Self-Service Portal** (tanpa login wajib), **Panel Operasional Teknisi**, **Panel Kontrol & Kasir Admin**, serta **CRM & Business Intelligence (BI)** dalam satu alur kerja **7 tahap** yang transparan (*Zero Hidden Cost*).

Versi ini merupakan **rewrite** dari SerComp v1 (AdminLTE 4 / Bootstrap 5) ke **TailAdmin** (Tailwind CSS 4 + Alpine.js), dengan penyempurnaan arsitektur namun tetap mempertahankan **skema database dan business logic** yang sudah terbukti dari v1.

### 1.1 Tujuan Utama

| # | Tujuan | Indikator Keberhasilan |
|---|--------|----------------------|
| 1 | Menghilangkan friksi reservasi pelanggan | Tiket unik `SC-YYYY-XXXX` + PIN keamanan 4 karakter alfanumerik+simbol, tanpa registrasi akun |
| 2 | Memisahkan otoritas diagnosa teknis (Teknisi) dan otoritas komersial/harga (Admin) | Teknisi tidak bisa mengubah `labor_cost`, `parts_cost`, atau `is_price_locked` di backend |
| 3 | Menjamin kepatuhan SOP perbaikan via **State Machine Guard** | Reparasi dilarang sebelum pembayaran terkonfirmasi; transisi ilegal ditolak di backend |
| 4 | Menjamin kualitas via **Dual-Evidence QC** | Foto running test + foto part lama wajib sebelum status `Selesai` |
| 5 | Mengotomatiskan penutupan tiket pasca masa uji **SLA 1×24 jam** | Scheduler `sercomp:sla-close` auto-close + penerbitan e-Warranty 90 hari |
| 6 | Menyediakan dataset CRM & BI sinkron real-time | Segmentasi pelanggan otomatis + ekspor CSV lengkap dengan margin/TAT |

### 1.2 Cakupan Rilis

Rilis ini mencakup seluruh modul dari Booking hingga e-Warranty termasuk CRM dan BI. Integrasi payment gateway pihak ketiga (Midtrans, Xendit) berada **di luar cakupan** rilis awal — pembayaran QRIS dicatat secara manual oleh Admin/Kasir. Notifikasi WhatsApp dikirim melalui `wa.me` link (click-to-chat) dan notifikasi email via Laravel Mail (`ServiceOrderMail`).

### 1.3 Perubahan dari v1 → v2

| Aspek | v1 (AdminLTE 4) | v2 (TailAdmin) |
|-------|-----------------|----------------|
| **UI Template Panel Internal** | AdminLTE 4.0.0-beta3 (Bootstrap 5.3) | TailAdmin Free (Tailwind CSS 4 + Alpine.js) |
| **CSS Framework** | Bootstrap 5.3 + Custom CSS | Tailwind CSS 4 (utility-first) via `@tailwindcss/vite` |
| **JS Interactivity** | jQuery + AdminLTE JS | Alpine.js (declarative, reactive) |
| **Icons** | Bootstrap Icons | Heroicons / Boxicons SVG |
| **Build** | Vite + Bootstrap | Vite + Tailwind CSS 4 plugin |
| **Charts** | Chart.js (via AdminLTE) | ApexCharts |
| **Dark Mode** | AdminLTE dark mode class | Tailwind `dark:` utilities (class-based toggle) |
| **Database Schema** | ✅ Dipertahankan identik | ✅ Sama persis dengan v1 |
| **Business Logic** | ✅ Proven | ✅ Dipertahankan |
| **Artisan Commands** | `sercomp:sla-close` | ✅ Sama |

---

## 2. Persona & Hak Akses (RBAC)

### 2.1 Matriks Role

Semua user (customer, teknisi, admin) disimpan dalam **satu tabel `users`** dengan kolom `role` sebagai discriminator.

| Role | Akses Panel | Tanggung Jawab Utama | Batasan Sistem |
|------|-------------|---------------------|----------------|
| **Customer (`customer`)** | Portal Publik: `/`, `/booking`, `/user-panel`, `/invoice`, `/riwayat-transaksi` | Membuat reservasi, melacak progres 7 tahap, menyetujui / menegosiasi / membatalkan estimasi biaya, membayar via QRIS (DP 50% / Full), mengunduh invoice & e-Warranty. | Otorisasi aksi sensitif (`approve`, `reject`, `negotiate`, `close`) dilindungi **PIN Keamanan** 4 karakter (huruf+angka+simbol). Fallback: 4 digit akhir nomor telepon. Akun customer dibuat otomatis saat booking (tanpa registrasi manual). **Tidak bisa login ke panel staf.** |
| **Teknisi (`technician`)** | Panel Internal: `/teknisi/*` (TailAdmin) | Melihat antrean unit yang ditugaskan, input diagnosa fisik & rekomendasi part, mengerjakan reparasi unit berstatus `Paid`/`Reparasi`, upload bukti Dual-Evidence QC, cek stok part (read-only). | Hanya melihat tiket yang ditugaskan padanya. **Dilarang** mengubah `labor_cost`, `parts_cost`, `is_price_locked`, mengakses Kasir, CRM, Export BI, maupun manajemen user. |
| **Admin (`admin`)** | Panel Internal: `/admin/*` (TailAdmin) | Menugaskan teknisi, menetapkan & mengunci estimasi biaya, menyelesaikan negosiasi harga, mengelola Kasir & serah terima unit, mengelola stok & harga sparepart, mengelola CRM, ekspor CSV BI, manajemen user (CRUD teknisi). | Akses penuh seluruh modul workshop. Admin juga bisa mengakses panel teknisi. |

### 2.2 Mekanisme Autentikasi

| Aktor | Metode | Detail |
|-------|--------|--------|
| **Customer** | Ticket Number + PIN | Tidak ada login tradisional. Akses panel pelanggan via URL `/user-panel?ticket=SC-YYYY-XXXX`. PIN 4 karakter divalidasi per aksi sensitif. Setelah verifikasi berhasil, session key `verified_ticket_{ticket_no}` di-set untuk menghindari re-entry PIN berulang di sesi yang sama. |
| **Teknisi & Admin** | `tech_code` (ID Karyawan) atau Email + Password | Login melalui `/teknisi/login`. Jika input berformat email → autentikasi via `email`; jika bukan → autentikasi via `tech_code`. Dilindungi rate limiter `throttle:6,1`. Setelah login: admin diarahkan ke `/admin/`, teknisi ke `/teknisi/dashboard`. |

### 2.3 Middleware Stack

```php
// bootstrap/app.php atau routes/web.php

// Portal Publik — tanpa middleware auth
Route::prefix('/')->group(...)

// Panel Admin — hanya admin
Route::prefix('admin')->middleware(['auth', 'role:admin'])->group(...)

// Panel Teknisi — teknisi & admin
Route::prefix('teknisi')->middleware(['auth', 'role:technician,admin'])->group(...)
```

| Middleware | Class | Fungsi |
|-----------|-------|--------|
| `auth` | Laravel built-in | Session guard untuk staf (teknisi & admin) |
| `role:{roles}` | `App\Http\Middleware\EnsureRole` | Custom middleware; memeriksa `$request->user()->role` dan `is_active`. Jika role tidak cocok: teknisi → redirect ke `teknisi.dashboard`; admin → redirect ke `admin.dashboard`; lainnya → logout + redirect login. |
| `throttle:6,1` | Laravel built-in | Rate limiter pada rute POST login staf (6 attempt per menit) |

---

## 3. Alur Bisnis & State Machine (7 Tahap Siklus Servis)

### 3.1 Diagram Alur

```mermaid
flowchart LR
    S1["1 · Booking"]
    S2["2 · Di Workshop"]
    S3["3 · Approval Biaya"]
    SX["0 · Dibatalkan"]
    S4["4 · Paid"]
    S5["5 · Reparasi"]
    S6["6 · Selesai"]
    S7["7 · Diserahkan"]
    S8["✓ Closed"]

    S1 -->|"Admin assign teknisi /<br>Teknisi simpan diagnosa"| S2
    S1 -->|"Shortcut: Admin set harga"| S3
    S1 -->|"Customer cancel"| SX
    S2 -->|"Admin lock harga"| S3
    S2 -->|"Shortcut: Payment"| S5
    S2 -->|"Customer cancel"| SX
    S3 -->|"Customer reject"| SX
    S3 -->|"Payment (DP/Full)"| S5
    S4 -->|"Auto / Manual"| S5
    S5 -->|"Dual-Evidence QC"| S6
    S6 -->|"Serah terima + TTD"| S7
    S6 -->|"Direct close"| S8
    S7 -->|"SLA 24h auto / manual"| S8

    style SX fill:#FEE2E2,stroke:#EF4444,color:#991B1B
    style S8 fill:#D1FAE5,stroke:#10B981,color:#065F46
```

### 3.2 Definisi Status (`App\Enums\OrderStatus`)

> **Penting**: Enum values menggunakan **string dengan spasi** yang sesuai v1 (`'Booking'`, `'Di Workshop'`, dst.) untuk kompatibilitas database dan UI.

| Enum Case | String Value | Step | Allowed Transitions | Trigger |
|-----------|-------------|------|---------------------|---------|
| `Booking` | `'Booking'` | 1 | → `Di Workshop`, `Approval Biaya`, `Reparasi`, `Dibatalkan` | Customer submit form `/booking` |
| `DiWorkshop` | `'Di Workshop'` | 2 | → `Approval Biaya`, `Reparasi`, `Dibatalkan` | Admin assign teknisi ATAU teknisi simpan diagnosa awal |
| `ApprovalBiaya` | `'Approval Biaya'` | 3 | → `Paid`, `Reparasi`, `Dibatalkan` | Admin lock estimasi (`is_price_locked = true`), kirim notifikasi ke customer |
| `Dibatalkan` | `'Dibatalkan'` | 0 | _(terminal)_ | Customer reject estimasi (via PIN). Invoice di-cancel, `amount_total` = 0 |
| `Paid` | `'Paid'` | 4 | → `Reparasi`, `Selesai` | Pembayaran DP 50% atau Full 100% terkonfirmasi via `RecordPaymentAction` |
| `Reparasi` | `'Reparasi'` | 5 | → `Selesai` | Teknisi mulai pengerjaan — `RecordPaymentAction` langsung transisi ke sini (skip `Paid`) |
| `Selesai` | `'Selesai'` | 6 | → `Diserahkan`, `Closed` | Teknisi/Admin upload Dual-Evidence QC |
| `Diserahkan` | `'Diserahkan'` | 7 | → `Closed` | Admin catat serah terima + TTD digital. Set `sla_auto_close_at = now() + 24h` |
| `Closed` | `'Closed'` | 7 | _(terminal)_ | Scheduler auto-close setelah SLA 24h, ATAU konfirmasi manual customer, ATAU simulasi admin. Terbitkan e-Warranty 90 hari |

### 3.3 State Machine Implementation

```php
// App\Enums\OrderStatus — Backed Enum (string)
enum OrderStatus: string
{
    case Booking = 'Booking';
    case DiWorkshop = 'Di Workshop';
    case ApprovalBiaya = 'Approval Biaya';
    case Paid = 'Paid';
    case Reparasi = 'Reparasi';
    case Selesai = 'Selesai';
    case Diserahkan = 'Diserahkan';
    case Closed = 'Closed';
    case Dibatalkan = 'Dibatalkan';

    public function step(): int { /* 1-7, 0 for cancelled */ }
    public function canTransitionTo(self $target): bool { /* transition matrix */ }
}

// ServiceOrder::transitionTo() — validasi + catat history
public function transitionTo(OrderStatus $target, ?int $userId, ?string $notes, bool $force = false): TicketStatusHistory
{
    if (!$force && !$this->statusEnum()->canTransitionTo($target)) {
        throw new InvalidArgumentException("Transisi status tidak valid dari {$current} ke {$target}.");
    }
    return $this->recordStatusChange($target->value, $userId, $notes);
}
```

### 3.4 Catatan Transisi Khusus

| Perilaku | Penjelasan |
|----------|------------|
| **Payment → Reparasi (skip Paid)** | `RecordPaymentAction` langsung transisi ke `Reparasi` (bukan `Paid`) setelah pembayaran berhasil. Status `Paid` jarang digunakan sebagai stopping point di v1. |
| **Force Transition** | Beberapa transisi menggunakan `$force = true` (bypass `canTransitionTo`): SLA simulasi admin, manual close customer, Admin set harga dari Booking langsung ke Approval Biaya. |
| **Self-Transition** | `canTransitionTo()` mengizinkan transisi ke status yang sama (`$this === $target → true`). |

### 3.5 Side Effects per Transisi

| Transisi | Side Effect |
|----------|-------------|
| → `Booking` | Buat akun customer (atau update existing by phone/email), buat `ServiceOrder`, `Diagnostic` (kosong), `OrderItem` (per add-on), `Invoice` (status `Unpaid`), log `TicketStatusHistory`, kirim notifikasi booking (Email + WA link) |
| → `Di Workshop` | Log history. Trigger: assign teknisi atau save diagnosa awal oleh teknisi |
| → `Approval Biaya` | Update diagnostic costs, update `Invoice.amount_total`, log history, kirim notifikasi estimasi (Email + WA link) |
| → `Dibatalkan` | Set `Invoice.payment_status = Cancelled`, `Invoice.amount_total = 0`, log history |
| → `Reparasi` | Buat `Payment` record, update `Invoice.payment_status` (derived), log history. Payment auto-approve diagnostic jika belum approved |
| → `Selesai` | Simpan foto evidence di `Diagnostic`, kirim notifikasi selesai, log history |
| → `Diserahkan` | Set `unit_handed_over = true`, `handed_over_at`, `sla_auto_close_at = now() + 24h`, simpan `courier_name`, `receiver_name`, `signature_data`, kirim notifikasi handover, log history |
| → `Closed` | Terbitkan e-Warranty via `WarrantyService::issueForInvoice()` (idempoten), log history |

---

## 4. Functional Requirements (FR)

### FR-01 · Reservasi Publik (`/booking`)

**Deskripsi**: Form booking publik tanpa login. Sistem otomatis membuat/menemukan akun customer di tabel `users`.

**Input Form**:

| Field | DB Column | Tipe | Validasi | Keterangan |
|-------|-----------|------|----------|------------|
| Tipe Pelanggan | `users.customer_type` + `service_orders.customer_type` | Radio | `in:Personal,Company` | Default: Personal |
| Nama Perusahaan | `users.company_name` + `service_orders.company_name` | Text | Required if Company, max:150 | |
| Nama Lengkap | `users.name` | Text | Required, max:100 | |
| No. Telepon | `users.phone` | Text | Required, max:30 | Digunakan sebagai identifier utama customer |
| Email | `users.email` | Email | Nullable, max:100 | Jika kosong → auto-generate `{phone}@guest.sercomp.id` |
| Tipe Perangkat | `service_orders.device_type` | Radio | `in:Laptop,PC Desktop` | |
| Merek | `service_orders.device_brand` | Text | Required, max:80 | |
| Model | `service_orders.device_model` | Text | Required, max:120 | |
| Kronologi Keluhan | `service_orders.issue_chronology` | Textarea | Required | |
| Foto Keluhan | `service_orders.issue_photo_url` | File | Nullable, image, max:5MB | Simpan di `storage/app/public/issues/` |
| Metode Pengantaran | `service_orders.delivery_method` | Radio | `in:Diantar Sendiri,Ambil oleh Teknisi` | |
| Alamat Jemput | `service_orders.pickup_address` | Textarea | Nullable | Auto-fill jika pickup tanpa alamat |
| Add-on: Deep Cleaning | `service_orders.addon_cleaning` | Checkbox | boolean | Rp 50.000 |
| Add-on: Thermal Repasta | `service_orders.addon_repasta` | Checkbox | boolean | Rp 75.000 |

**Proses Backend** (`BookingController@store` dalam `DB::transaction`):

1. **Cari/Buat Customer**:
   - Cari `User` by `phone` → by `email` (jika ada) → jika tidak ditemukan, buat `User` baru dengan `role = 'customer'`
   - Jika email kosong → generate `{cleanPhone}@guest.sercomp.id` (cek duplikasi, tambah timestamp jika perlu)
   
2. **Generate Tiket & PIN**:
   - `ticket_no`: `SC-{YYYY}-{random 4 digit 1000-9999}` — cek unik via loop
   - `security_pin`: 4 karakter acak dari pool huruf (tanpa O,I,0,1) + angka (2-9) + simbol (#,*,@,!) → shuffle → join. Contoh: `K#7X`
   - PIN disimpan **plain text** di database (bukan hashed)

3. **Buat Record**:
   - `ServiceOrder` (status: `'Booking'`, `unit_handed_over: false`)
   - `TicketStatusHistory` (from: null, to: `'Booking'`)
   - `Diagnostic` (kosong, `labor_cost: 0`, `parts_cost: 0`, addon costs sesuai pilihan, `is_approved_by_user: false`)
   - `OrderItem` per add-on yang dipilih (nama, qty: 1, harga)
   - `Invoice` (`invoice_no: 'INV-{ticket_no}'`, `amount_total: addon total`, `payment_status: 'Unpaid'`)

4. **Post-Transaction**:
   - Set session `verified_ticket_{ticket_no} = true`
   - Kirim notifikasi via `NotificationService::notifyBookingCreated()` (Email + WA link)
   - Redirect ke `/user-panel?ticket={ticket_no}` dengan flash message

---

### FR-02 · User Panel & Tracking Pelanggan (`/user-panel`)

**Deskripsi**: Halaman self-service pelanggan. Menerima parameter `?ticket=SC-YYYY-XXXX`.

**Tampilan Utama**:
- **7-Step Progress Tracker** visual (step aktif ter-highlight berdasarkan `statusEnum()->step()`)
- Detail unit: tipe, brand, model, kronologi keluhan
- Detail diagnosa (jika sudah diisi): analisis fisik, rencana aksi, estimasi biaya
- Riwayat pembayaran (jika ada)
- Status garansi (jika closed)

**Verifikasi Kepemilikan** (`TrackingController::verifyCustomerOwnership`):
1. Cek session key `verified_ticket_{ticket_no}` → jika sudah ter-set, skip PIN
2. Ambil input PIN dari `security_pin` atau `phone_verification`
3. **Verifikasi utama**: Cocokkan plain text PIN dari database
4. **Fallback darurat**: Cocokkan 4 digit akhir nomor telepon customer
5. Jika cocok → set session key → return true

**Aksi Pelanggan (semua memerlukan verifikasi PIN)**:

| Aksi | Route | Status Required | Efek |
|------|-------|----------------|------|
| **Approve Estimasi** | `POST /user-panel/{ticket}/approve` | Approval Biaya | Set `diagnostic.is_approved_by_user = true`, `approved_at = now()` |
| **Reject / Batalkan** | `POST /user-panel/{ticket}/reject` | Approval Biaya | Transisi → `Dibatalkan`, cancel invoice |
| **Ajukan Negosiasi** | `POST /user-panel/{ticket}/negotiate` | Approval Biaya | Set `negotiation_status = 'Requested'`, `negotiation_notes`, `negotiation_budget`. Notif ke admin WA |
| **Bayar QRIS (DP/Full)** | `POST /user-panel/{ticket}/pay-qris` | Approval Biaya | `RecordPaymentAction` (mode: `dp` 50% atau `full`). Transisi → `Reparasi` |
| **Tutup Tiket Manual** | `POST /user-panel/{ticket}/close` | Diserahkan | Force transisi → `Closed`, terbitkan e-Warranty |

---

### FR-03 · Penugasan & Diagnosa (Admin + Teknisi)

**Meja Kerja / Workbench** (`/admin/meja-kerja/{ticket}` atau `/teknisi/meja-kerja/{ticket}`):

Halaman detail lengkap satu tiket dengan semua tab:
- Info Unit & Pelanggan
- Tab Diagnosa & Estimasi (input/edit)
- Tab Sparepart (pilih dari katalog)
- Tab Pembayaran & Invoice
- Tab Riwayat Status
- Tab Negosiasi (jika ada)
- Tab Serah Terima & Warranty

**Alur Assign Teknisi** (Admin only):
1. `POST /admin/meja-kerja/{ticket}/assign` dengan `technician_id`
2. Update `service_orders.technician_id`
3. Jika status masih `Booking` → transisi ke `Di Workshop`

**Alur Input Diagnosa** (`POST .../diagnosis`):

Validasi berbeda berdasarkan role:

| Field | Teknisi | Admin |
|-------|---------|-------|
| `diagnosis` (physical_damage_analysis) | Required | Required |
| `action_plan` | Required | Required |
| `cost_labor` | ❌ Tidak boleh | Required, numeric, min:0 |
| `cost_parts` | ❌ Tidak boleh | Required, numeric, min:0 |
| `sparepart_id` | Nullable | Nullable |
| `admin_notes` | ❌ Tidak boleh | Nullable |

**Backend Logic** (`DB::transaction`):
1. Update/create `Diagnostic` record
2. Hitung `net_total_cost = labor + parts + addon_cleaning + addon_repasta`
3. Jika sparepart dipilih & belum ada → buat `OrderItem`, decrement `Sparepart.stock_qty` (atomic `lockForUpdate`)
4. Update `Invoice.amount_total` jika ada perubahan
5. **Jika admin set harga** → `is_price_locked = true`, transisi ke `Approval Biaya` (force), kirim notifikasi estimasi
6. **Jika teknisi save diagnosa** dan status `Booking` → transisi ke `Di Workshop`

---

### FR-04 · Negosiasi Biaya

**Alur Pelanggan**:
1. Customer mengajukan nego via User Panel (FR-02)
2. `service_orders.negotiation_status = 'Requested'`
3. Notifikasi WA dikirim ke admin phone (`config('services.sercomp.admin_wa')`)

**Alur Admin** (`POST /admin/meja-kerja/{ticket}/nego`):

| Field | Validasi |
|-------|----------|
| `decision` | Required, `in:approve,reject` |
| `admin_notes` | Required, string |
| `adjusted_labor` | Nullable, numeric, min:0 |
| `adjusted_parts` | Nullable, numeric, min:0 |

- **Approve**: Update `labor_cost` & `parts_cost` di diagnostic, recalculate total, update invoice, set `negotiation_status = 'Approved'`, transisi ke `Approval Biaya` (force)
- **Reject**: Simpan `admin_notes` di diagnostic, set `negotiation_status = 'Rejected'`
- Kirim notifikasi hasil negosiasi ke customer (Email + WA)

**Negotiation Status Values**: `null` (belum ada), `'Requested'`, `'Approved'`, `'Rejected'`

---

### FR-05 · Pembayaran Multi-Kanal

**Skema Pembayaran**:

| Kanal | Route | Metode Pembayaran | Dicatat Oleh |
|-------|-------|-------------------|-------------|
| Online (Portal Customer) | `POST /user-panel/{ticket}/pay-qris` | `'QRIS Dinamis'` | Otomatis (mode: `dp` atau `full`) |
| Kasir Workshop | `POST /admin/kasir/{ticket}/pay-cash` | `'Tunai / Kasir'`, `'Transfer Bank / EDC'`, `'QRIS Dinamis'` | Admin (always `full` mode) |

**Payment Types** (`Payment` model constants):

| Constant | Value | Kapan |
|----------|-------|-------|
| `TYPE_DP` | `'DP'` | Pembayaran pertama mode `dp` (50%) |
| `TYPE_PELUNASAN` | `'PELUNASAN'` | Pembayaran ke-2+ (sisa setelah DP) |
| `TYPE_FULL` | `'FULL'` | Pembayaran pertama mode `full` (100%) |
| `TYPE_REFUND` | `'REFUND'` | Pengembalian dana |
| `TYPE_DIAGNOSA_FEE` | `'DIAGNOSA_FEE'` | Biaya diagnosa (future) |

**Payment Statuses**: `'Pending'`, `'Success'`, `'Failed'`, `'Refunded'`

**Invoice Derived Payment Status** (computed accessor pada `Invoice`):

| Status | Kondisi |
|--------|---------|
| `'Unpaid'` | `total_paid <= 0` |
| `'Partial'` | `0 < total_paid < amount_total` |
| `'Paid'` | `total_paid == amount_total` |
| `'Overpaid'` | `total_paid > amount_total` |

**`RecordPaymentAction::execute()`** — dalam `DB::transaction()`:
1. Auto-approve diagnostic jika belum approved
2. Hitung `payAmount`: mode `dp` → 50% dari total (capped di outstanding); mode `full` → outstanding
3. Generate `payment_reference`: `'QRIS-{random10}'` atau `'KASIR-{random10}'`
4. Buat `Payment` record (status: `'Success'`)
5. Update `Invoice`: `payment_status` (derived), `payment_method`, `qris_transaction_id` (jika QRIS), `paid_at` (jika lunas)
6. Jika order masih di `Booking`/`Di Workshop`/`Approval Biaya` → transisi ke **`Reparasi`** (langsung, skip `Paid`)

---

### FR-06 · Reparasi & Dual-Evidence QC

**Proses Penandaan Selesai** (`POST .../complete`):

1. Validasi: `statusEnum()->canTransitionTo(OrderStatus::Selesai)` — hanya dari `Reparasi` atau `Paid`
2. Upload evidence (opsional, tapi direkomendasikan):

| Field | DB Column | Validasi |
|-------|-----------|----------|
| `evidence_running_test` | `diagnostics.evidence_running_test_photo` | Nullable, image, max:5MB |
| `evidence_replaced_part` | `diagnostics.evidence_replaced_part_photo` | Nullable, image, max:5MB |

3. Simpan foto di `storage/app/public/evidence/`
4. Transisi → `Selesai`
5. Kirim notifikasi selesai ke customer

---

### FR-07 · Inventori Suku Cadang (`/admin/sparepart` & `/teknisi/sparepart`)

**Model `Sparepart`** — kolom:

| Kolom | Tipe | Keterangan |
|-------|------|------------|
| `part_code` | String, unique | SKU kode part (e.g., `FAN-ASUS-G15`) |
| `part_name` | String | Nama lengkap part |
| `category` | String | Kategori: `Fan`, `RAM`, `SSD`, `Screen`, `PSU`, `Cable` |
| `category_id` | FK nullable | Relasi ke tabel `categories` (opsional) |
| `stock_qty` | Integer | Jumlah stok saat ini |
| `cost_price` | Decimal | Harga modal (beli) |
| `unit_price` | Decimal | Harga jual ke customer |

**Fitur Admin** (`SparepartController`):
- **List**: Tampilkan semua part + metrik: total SKU, total pcs, low stock count (≤ 3), total valuasi stok
- **Create**: `POST /admin/sparepart` — validasi `part_code` unique, category `in:Fan,RAM,SSD,Screen,PSU,Cable`
- **Update**: `PUT /admin/sparepart/{id}` — edit nama, kategori, stok, harga

**Fitur Teknisi**: View-only (read-only access ke halaman sparepart)

**Computed Attributes**:
- `name` → alias `part_name`
- `stock` → alias `stock_qty`
- `selling_price` → alias `unit_price`
- `cost_price` accessor → `unit_price * 0.75` (fallback jika cost_price null)
- `min_stock_alert` → hardcoded `3`

**Model `Category`** (opsional):

| Kolom | Tipe |
|-------|------|
| `name` | String |
| `slug` | String, auto-generated |
| `type` | String |
| `description` | Nullable string |

---

### FR-08 · Kasir Workshop (`/admin/kasir`)

**Halaman Kasir** (`ServiceOrderController@cashierIndex`):
- Menampilkan orders dengan status `Selesai`, `Diserahkan`, `Closed`
- Counter: `countUnpaidReady` (Selesai + belum Paid), `countReadyHandover` (Selesai + belum diserahkan)

**Proses Pembayaran Kasir** (`POST /admin/kasir/{ticket}/pay-cash`):
- Validasi `payment_method` → `in:Tunai / Kasir,Transfer Bank / EDC,QRIS Dinamis`
- Jalankan `RecordPaymentAction` dengan mode `full` dan `actorUserId = auth()->id()`
- Kirim notifikasi pembayaran ke customer

---

### FR-09 · Serah Terima Unit & e-Warranty

**Serah Terima** (`POST /admin/meja-kerja/{ticket}/handover`):
1. Validasi: `canTransitionTo(OrderStatus::Diserahkan)` — hanya dari `Selesai`
2. Data serah terima disimpan **langsung di `service_orders`**:

| Field | DB Column | Default |
|-------|-----------|---------|
| `courier_name` | `service_orders.courier_name` | `'Kurir Workshop SerComp'` |
| `receiver_name` | `service_orders.receiver_name` | `customer.name` |
| `signature_data` | `service_orders.signature_data` | Base64 canvas data |

3. Set `unit_handed_over = true`, `handed_over_at = now()`, `sla_auto_close_at = now() + 24h`
4. Transisi → `Diserahkan`
5. Kirim notifikasi serah terima ke customer

**Invoice Handover Gate** (`Invoice::getCanHandoverAttribute()`):
- Personal: `outstanding <= 0` (harus lunas)
- Company (B2B): diizinkan handover meskipun belum lunas jika `due_date` aktif (NET 30)

**e-Warranty** (`WarrantyService::issueForInvoice()`):
- Diterbitkan saat tiket di-close (auto SLA atau manual)
- Nomor garansi: `WAR-{YYYY}-{6 char uppercase dari uniqid()}`
- Durasi: **90 hari** dari tanggal penerbitan
- **Idempoten**: jika warranty sudah ada untuk invoice tersebut, return existing
- Relasi: `Warranty` belongs to `Invoice`

**Warranty Fields**:

| Kolom | Tipe | Keterangan |
|-------|------|------------|
| `invoice_id` | FK | Relasi ke `invoices` |
| `warranty_code` | String, unique | `WAR-YYYY-XXXXXX` |
| `warranty_duration_days` | Integer | Default: 90 |
| `starts_at` | Date | Tanggal mulai |
| `expires_at` | Date | `starts_at + 90 hari` |
| `warranty_status` | String | `'Active'` |

**SLA Auto-Close** (`triggerSla` / scheduler):
- Admin dapat mensimulasikan SLA: set `handed_over_at` ke 25 jam lalu, `sla_auto_close_at` = 24h setelahnya
- Force transition → `Closed`, terbitkan warranty

---

### FR-10 · Invoice & Riwayat Transaksi

**Invoice** (`/invoice/{ticket}` atau `/invoice?inv=INV-SC-YYYY-XXXX`):
- `InvoiceController@show` mendukung lookup by `ticket_no` ATAU `invoice_no`
- Layout cetak A4 (`@media print` optimized)
- Data: header workshop, pelanggan, perangkat, rincian biaya (jasa, part, add-on), pembayaran, status warranty

**Riwayat Transaksi** (`/riwayat-transaksi?ticket=SC-YYYY-XXXX`):
- `TransactionController@show`
- Timeline perubahan status, detail pembayaran, status garansi

---

### FR-11 · CRM & Ekspor BI

**Segmentasi Otomatis** (`CrmSegmentationService::classifyCustomer()`):

| Segmen | Kriteria | Badge |
|--------|----------|-------|
| **Customer Setia** | ≥ 2 order dengan status `Paid`/`Reparasi`/`Selesai`/`Diserahkan`/`Closed` ATAU total belanja ≥ Rp 750.000 | `bg-success text-white` |
| **Customer Aktif** | 1 paid order ATAU ada booking/workshop aktif belum bayar | `bg-primary text-white` |
| **Tanya-tanya Aja (Leads)** | Semua order cancelled atau tidak ada yang sampai Paid | `bg-warning text-dark` |

**Halaman CRM** (`/admin/crm`):
- Tabel pelanggan: nama, phone, email, tipe (Personal/Company), segmen, total orders, paid orders, cancelled, total spent, devices
- Filter by customer_type, segment
- Search by nama/phone/email
- **Tambah Pelanggan Manual** (`POST /admin/crm`): nama, tipe, company, phone, email, notes

**Ekspor BI CSV** (`/admin/export-bi`):
- Format CSV dengan UTF-8 BOM (Excel / Power BI compatible)
- **40 kolom** per row termasuk:
  - Ticket, timestamp, branch, lead_source
  - Customer: id, type, company, name, CRM segment snapshot
  - Device: type, brand, model, serial, symptom/fault category
  - Delivery, status, negotiation
  - Technician: name, specialization
  - Parts: items detail, qty, cost_price total, selling_price total, margin
  - Costs: labor, addon cleaning, addon repasta, net total
  - Payment: status, method, count, total paid, first paid_at
  - Handover: flag, method, courier, receiver, signature flag, timestamps
  - Rating, warranty code/days/status
  - TAT: booking→workshop hours, total turnaround hours

---

### FR-12 · Dashboard Admin (`/admin/`)

**Metrik Utama**:

| Metrik | Query |
|--------|-------|
| Total Orders | `ServiceOrder::count()` |
| Dalam Analisis | Status: `Booking`, `Di Workshop` |
| Menunggu Approval | Status: `Approval Biaya` |
| Menunggu Negosiasi | `negotiation_status = 'Requested'` |
| Dalam Reparasi | Status: `Reparasi` |
| Selesai | Status: `Selesai`, `Diserahkan`, `Closed` |
| Total Revenue | `Invoice::where('payment_status', 'Paid')->sum('amount_total')` |

**CRM Overview**: Total customers, count per segmen (Setia, Aktif, Leads)

**Active Ticket Widget**: Detail tiket aktif terbaru
**Recent Tickets Table**: 6 tiket terbaru

---

### FR-13 · Dashboard Teknisi (`/teknisi/dashboard`)

**Metrik Teknisi** (hanya tiket yang di-assign ke `auth()->id()`):

| Metrik | Query |
|--------|-------|
| Antrean Cek | Status: `Booking`, `Di Workshop` |
| Sedang Dikerjakan | Status: `Reparasi` |
| Butuh Dual-Evidence | Status: `Selesai` + evidence photo null |
| Selesai | Status: `Selesai`, `Diserahkan`, `Closed` |

**Active Orders**: Tiket status `Di Workshop`, `Reparasi`, `Selesai` yang di-assign ke teknisi
**Recent Queue**: 6 tiket terbaru milik teknisi

---

### FR-14 · Notifikasi (`NotificationService`)

Semua notifikasi dikirim sebagai **static methods** pada class `NotificationService`:

| Event | Method | Channel | Penerima |
|-------|--------|---------|----------|
| Booking dibuat | `notifyBookingCreated()` | Email + WA link | Customer |
| Estimasi siap | `notifyEstimateReady()` | Email + WA link | Customer |
| Nego diajukan | `notifyNegotiationRequested()` | WA link | Admin |
| Nego direspon | `notifyNegotiationResolved()` | Email + WA link | Customer |
| Reparasi selesai | `notifyOrderCompleted()` | Email + WA link | Customer |
| Unit diserahkan | `notifyOrderHandedOver()` | Email + WA link | Customer |
| Pembayaran diterima | `notifyPaymentReceived()` | Email + WA link | Customer |

**Email**: Dikirim via `ServiceOrderMail` Mailable — hanya jika email bukan `@guest.sercomp.id`
**WA**: Generate `wa.me/{phone}?text={encoded_message}` link — phone auto-format ke `628xxx`

---

## 5. Non-Functional Requirements (NFR)

### NFR-01 · Keamanan & Otorisasi

| Aspek | Implementasi |
|-------|-------------|
| **RBAC** | Middleware `EnsureRole` pada grup rute; pengecekan role di controller (`abort_if(auth()->user()->role !== 'admin', 403)`) untuk operasi harga |
| **Rate Limiting** | `throttle:6,1` pada rute POST login staf |
| **CSRF** | Laravel CSRF token pada semua form POST/PUT/DELETE |
| **PIN Storage** | `security_pin` disimpan **plain text** (bukan hashed) di database — divalidasi via exact string match |
| **Customer Auth** | Session-based (`verified_ticket_{ticket_no}`) setelah PIN verification pertama |
| **Login Guard** | AuthController memvalidasi `is_active = true` dan `role IN (technician, admin)` setelah credential check |
| **File Upload** | Validasi `image|max:5120`; simpan di `storage/app/public/{dir}/` via `store()` |
| **Separation of Concerns** | Pemisahan otoritas harga di level backend controller, bukan hanya UI hiding |

### NFR-02 · Integritas Transaksi

| Aspek | Implementasi |
|-------|-------------|
| **Database Transaction** | `DB::transaction()` pada: booking creation, diagnosis update + stok + invoice, payment recording |
| **State Machine** | Semua transisi status WAJIB melalui `ServiceOrder::transitionTo()` yang memvalidasi `canTransitionTo()` dan mencatat `TicketStatusHistory` |
| **Atomic Stock** | Sparepart stock decrement menggunakan `Sparepart::lockForUpdate()` + `decrement()` dalam transaction |
| **Idempotent Warranty** | `WarrantyService::issueForInvoice()` cek existing warranty sebelum create |
| **Invoice Consistency** | `Invoice.amount_total` selalu diupdate setiap kali diagnostic costs berubah |

### NFR-03 · Performa

| Aspek | Implementasi |
|-------|-------------|
| **Eager Loading** | Semua relasi yang ditampilkan menggunakan `with()`: `customer`, `technician`, `diagnostic`, `items.sparepart`, `invoice.warranty`, `invoice.payments`, `statusHistories.user` |
| **Query Scope** | `ServiceOrder::scopeByTicketNumber()` mendukung pencarian dengan/tanpa prefix `#` |
| **Computed Attributes** | `$appends` pada ServiceOrder untuk data yang sering diakses: `status_step`, `customer_name`, `total_cost`, `payment_status`, dll |

### NFR-04 · Standar Kualitas Kode

| Aspek | Implementasi |
|-------|-------------|
| **Coding Standard** | Laravel Pint (`vendor/bin/pint`) |
| **Type Safety** | PHP 8.4 explicit type hints dan return types |
| **Enum** | PHP 8.4 backed `enum` untuk `OrderStatus` |
| **Constants** | Payment types dan statuses sebagai class constants pada `Payment` model |
| **JSON Support** | Semua controller mendukung dual response: JSON (`wantsJson() || ajax()`) dan Blade redirect |

---

## 6. Design System

### 6.1 Token Brand & Tipografi

**Font**:

| Penggunaan | Font Family | Fallback |
|-----------|-------------|----------|
| UI & Heading | `Plus Jakarta Sans` (Google Fonts) | `system-ui, sans-serif` |
| Teknis (tiket, PIN, SKU, nominal) | `font-mono` (Tailwind) | `ui-monospace, monospace` |

**Palet Warna (CSS Custom Properties)**:

| Token | Hex | Tailwind Class | Penggunaan |
|-------|-----|---------------|------------|
| `--sc-primary` | `#2563EB` | `blue-600` | Branding utama, CTA, link aktif |
| `--sc-primary-dark` | `#1D4ED8` | `blue-700` | Hover state primary |
| `--sc-success` | `#10B981` | `emerald-500` | Status positif: Paid, Selesai, Closed |
| `--sc-warning` | `#F59E0B` | `amber-500` | Status pending: Approval Biaya, negotiation |
| `--sc-danger` | `#EF4444` | `red-500` | Error, Dibatalkan, destructive action |
| `--sc-info` | `#06B6D4` | `cyan-500` | Informational: Di Workshop, in-progress |
| `--sc-surface` | `#F8FAFC` | `slate-50` | Background utama portal publik |
| `--sc-surface-dark` | `#1E293B` | `slate-800` | Background dark mode panel internal |

### 6.2 Dual-Surface UI Architecture

#### Panel Internal — Admin & Teknisi (`layouts/admin.blade.php`)

| Aspek | Spesifikasi |
|-------|-------------|
| **Template** | **TailAdmin** (Free, Open Source) |
| **CSS Framework** | Tailwind CSS 4 (via `@tailwindcss/vite` plugin) |
| **JS Interactivity** | Alpine.js (dropdown, modal, sidebar toggle, tabs, toast notifications) |
| **Build Tool** | Vite (Laravel Vite Plugin) |
| **Charts** | ApexCharts (dashboard metrics) |
| **Icons** | Heroicons / Boxicons (SVG inline) |
| **Layout** | Sidebar (collapsible, dark) + Header (sticky) + Main Content |
| **Dark Mode** | Supported (toggle di header, class-based `dark:` utilities) |
| **Responsive** | Mobile-first, collapsible sidebar on small screens |
| **Komponen** | Cards, Data Tables, Badges, Alerts, Modals, Dropdowns, Breadcrumb, Pagination, Tabs, Form Elements, Tooltips |
| **Login Page** | Standalone centered card layout (TailAdmin signin pattern) |

#### Portal Publik — Pelanggan (`layouts/main.blade.php`)

| Aspek | Spesifikasi |
|-------|-------------|
| **CSS Framework** | Tailwind CSS 4 (shared build, same Vite config) |
| **JS Interactivity** | Alpine.js |
| **Custom Theme** | `resources/css/sercomp-theme.css` (CSS custom properties + component classes) |
| **Layout** | Navbar (sticky) + Hero/Content + Footer |
| **Komponen Khas** | Bento Cards (homepage), 7-Step Progress Tracker (tracking), QRIS Payment Modal, Digital Signature Canvas (`<canvas>` + JS), A4 Print Layout (`@media print`) |
| **Responsive** | Mobile-first, breakpoints: `sm:640px`, `md:768px`, `lg:1024px`, `xl:1280px` |

### 6.3 Komponen UI Kustom

**7-Step Progress Tracker**:
```
[ 1 Booking ] → [ 2 Di Workshop ] → [ 3 Approval ] → [ 4 Paid ] → [ 5 Reparasi ] → [ 6 Selesai ] → [ 7 Diserahkan ]
   ●               ●                   ●               ○              ○               ○               ○
   done            done               active          pending        pending         pending         pending
```
- Step `done`: Background `emerald-500`, checkmark icon
- Step `active`: Background `blue-600`, pulse animation
- Step `pending`: Background `gray-200`, number only
- Step `cancelled`: Background `red-500` pada step saat dibatalkan

**Status Badge Colors** (Tailwind classes):

| Status | Light Mode | Dark Mode |
|--------|-----------|-----------|
| `Booking` | `bg-blue-100 text-blue-800` | `dark:bg-blue-900 dark:text-blue-300` |
| `Di Workshop` | `bg-cyan-100 text-cyan-800` | `dark:bg-cyan-900 dark:text-cyan-300` |
| `Approval Biaya` | `bg-amber-100 text-amber-800` | `dark:bg-amber-900 dark:text-amber-300` |
| `Paid` | `bg-emerald-100 text-emerald-800` | `dark:bg-emerald-900 dark:text-emerald-300` |
| `Reparasi` | `bg-indigo-100 text-indigo-800` | `dark:bg-indigo-900 dark:text-indigo-300` |
| `Selesai` | `bg-green-100 text-green-800` | `dark:bg-green-900 dark:text-green-300` |
| `Diserahkan` | `bg-teal-100 text-teal-800` | `dark:bg-teal-900 dark:text-teal-300` |
| `Closed` | `bg-gray-100 text-gray-800` | `dark:bg-gray-700 dark:text-gray-300` |
| `Dibatalkan` | `bg-red-100 text-red-800` | `dark:bg-red-900 dark:text-red-300` |

---

## 7. Arsitektur Aplikasi & Design Patterns

### 7.1 Struktur Direktori

```
app/
├── Actions/
│   └── Payments/
│       └── RecordPaymentAction.php        # Orkestrasi transaksi pembayaran QRIS & Kasir
├── Console/
│   └── Commands/
│       └── SlaCloseCommand.php            # php artisan sercomp:sla-close
├── Enums/
│   └── OrderStatus.php                    # State machine: status, step, canTransitionTo()
├── Http/
│   ├── Controllers/
│   │   ├── Admin/
│   │   │   ├── DashboardController.php    # Dashboard admin + teknisi + export BI CSV
│   │   │   ├── ServiceOrderController.php # CRUD + assign + diagnosa + harga + kasir + handover + SLA
│   │   │   ├── SparepartController.php    # CRUD sparepart + stok
│   │   │   └── CustomerCrmController.php  # CRM + tambah customer
│   │   ├── AuthController.php             # Login (tech_code/email) / logout staf
│   │   ├── BookingController.php          # Form booking publik + store
│   │   ├── InvoiceController.php          # Halaman invoice cetak A4
│   │   ├── TrackingController.php         # User panel + approve/reject/negotiate/pay/close
│   │   └── TransactionController.php      # Riwayat transaksi pelanggan
│   └── Middleware/
│       ├── EnsureRole.php                 # RBAC middleware: role:admin, role:technician,admin
│       └── EnsureWorkshopStaff.php        # Alias middleware: technician OR admin + is_active
├── Mail/
│   └── ServiceOrderMail.php              # Mailable template untuk notifikasi email
├── Models/
│   ├── ServiceOrder.php                   # Model utama + state machine + 15 appended attributes
│   ├── Diagnostic.php                     # Hasil diagnosa + biaya + evidence photos
│   ├── Invoice.php                        # Faktur + derived payment status + handover gate
│   ├── Payment.php                        # Record pembayaran + type constants + status constants
│   ├── OrderItem.php                      # Item order (part/addon) + margin
│   ├── Sparepart.php                      # Master suku cadang + computed accessors
│   ├── Category.php                       # Kategori sparepart (opsional, auto-slug)
│   ├── TicketStatusHistory.php            # Log perubahan status
│   ├── Warranty.php                       # Sertifikat e-Warranty 90 hari
│   └── User.php                           # Unified: admin + technician + customer
└── Services/
    ├── CrmSegmentationService.php         # Klasifikasi & ringkasan segmen CRM
    ├── NotificationService.php            # 7 event notifications (Email + WA link builder)
    └── WarrantyService.php                # Penerbitan e-Warranty 90 hari (idempoten)
```

### 7.2 Design Patterns

| Pattern | Implementasi | Tujuan |
|---------|-------------|--------|
| **State Machine** | `OrderStatus` Enum + `ServiceOrder::transitionTo()` | Mencegah transisi ilegal, menjamin pencatatan histori |
| **Action Pattern** | `RecordPaymentAction` | Menyatukan logika pembayaran bertahap/lunas dalam satu `DB::transaction()` |
| **Service Layer** | `WarrantyService`, `CrmSegmentationService`, `NotificationService` | Menghilangkan duplikasi logika antar controller/command |
| **Query Scope** | `ServiceOrder::scopeByTicketNumber()` | Standarisasi pencarian tiket (dengan/tanpa prefix `#`) |
| **Enum** | PHP 8.4 `OrderStatus` backed string enum dengan methods | Type-safe status management |
| **Computed Attributes** | `$appends` array pada ServiceOrder (15 accessor attributes) | Data convenience layer tanpa query tambahan |
| **Mailable** | `ServiceOrderMail` | Template email standar untuk semua notifikasi |
| **Constants** | `Payment::TYPE_*`, `Payment::STATUS_*` | Type-safe payment categorization |

---

## 8. Database Schema

### 8.1 Entity-Relationship Diagram

```mermaid
erDiagram
    users ||--o{ service_orders : "technician (staff)"
    users ||--o{ service_orders : "customer"
    service_orders ||--|| diagnostics : "has one"
    service_orders ||--|| invoices : "has one"
    service_orders ||--o{ order_items : "has many"
    service_orders ||--o{ ticket_status_histories : "has many"
    service_orders ||--o| service_orders : "rework (parent)"
    invoices ||--o{ payments : "has many"
    invoices ||--o| warranties : "has one"
    spareparts ||--o{ order_items : "used in"
    categories ||--o{ spareparts : "has many"

    users {
        bigint id PK
        string name
        string email UK
        string password
        string role "admin | technician | customer"
        string tech_code "nullable - ID karyawan"
        string phone "nullable"
        string specialization "nullable"
        string customer_type "nullable - Personal | Company"
        string company_name "nullable"
        boolean is_active "default true"
        timestamp email_verified_at
        rememberToken remember_token
        timestamps created_at
    }

    service_orders {
        bigint id PK
        bigint customer_id FK "users.id"
        bigint technician_id FK "users.id nullable"
        string ticket_no UK "SC-YYYY-XXXX"
        string security_pin "4 char plain text"
        string customer_type "Personal | Company"
        string company_name "nullable"
        string device_type "Laptop | PC Desktop"
        string device_brand
        string device_model
        string serial_number "nullable"
        text issue_chronology
        string issue_photo_url "nullable"
        boolean addon_cleaning "default false"
        boolean addon_repasta "default false"
        string delivery_method "Diantar Sendiri | Ambil oleh Teknisi"
        text pickup_address "nullable"
        string order_status "default Booking"
        string branch_code "nullable"
        string lead_source "nullable"
        string crm_segment_snapshot "nullable"
        string negotiation_status "nullable"
        text negotiation_notes "nullable"
        decimal negotiation_budget "nullable"
        string courier_name "nullable"
        string handover_method "nullable"
        string receiver_name "nullable"
        text signature_data "nullable - base64"
        integer rating_score "nullable - 1-5"
        text feedback_comments "nullable"
        bigint parent_service_order_id FK "nullable - rework"
        boolean unit_handed_over "default false"
        timestamp handed_over_at "nullable"
        timestamp sla_auto_close_at "nullable"
        timestamps created_at
    }

    diagnostics {
        bigint id PK
        bigint service_order_id FK UK
        text physical_damage_analysis "nullable"
        string symptom_category "nullable"
        string fault_category "nullable"
        text action_plan "nullable"
        decimal labor_cost "default 0"
        decimal parts_cost "default 0"
        decimal addon_cleaning_cost "default 0"
        decimal addon_repasta_cost "default 0"
        decimal net_total_cost "default 0"
        string evidence_running_test_photo "nullable"
        string evidence_replaced_part_photo "nullable"
        boolean is_approved_by_user "default false"
        timestamp approved_at "nullable"
        bigint estimated_by FK "nullable - users.id admin"
        text admin_notes "nullable"
        boolean is_price_locked "default false"
        timestamps created_at
    }

    invoices {
        bigint id PK
        bigint service_order_id FK UK
        string invoice_no UK "INV-SC-YYYY-XXXX"
        decimal amount_total "default 0"
        decimal initial_estimate "nullable"
        decimal revised_estimate "nullable"
        date due_date "nullable - B2B NET 30"
        string payment_method "nullable"
        string payment_status "default Unpaid"
        string qris_transaction_id "nullable"
        timestamp paid_at "nullable"
        timestamps created_at
    }

    payments {
        bigint id PK
        bigint invoice_id FK
        string payment_reference UK "QRIS-xxx / KASIR-xxx"
        string payment_type "DP | PELUNASAN | FULL | REFUND | DIAGNOSA_FEE"
        decimal amount
        string payment_method "QRIS Dinamis | Tunai | Transfer Bank / EDC"
        string status "Pending | Success | Failed | Refunded"
        timestamp paid_at "nullable"
        bigint received_by FK "nullable - users.id admin"
        text notes "nullable"
        timestamps created_at
    }

    order_items {
        bigint id PK
        bigint service_order_id FK
        bigint sparepart_id FK "nullable"
        string item_name
        integer quantity "default 1"
        decimal cost_price "nullable - harga modal"
        decimal unit_price
        decimal subtotal
        decimal margin_total "nullable"
        timestamps created_at
    }

    spareparts {
        bigint id PK
        string part_code UK
        string part_name
        string category "Fan | RAM | SSD | Screen | PSU | Cable"
        bigint category_id FK "nullable"
        integer stock_qty "default 0"
        decimal cost_price "nullable - harga modal"
        decimal unit_price "harga jual"
        timestamps created_at
    }

    categories {
        bigint id PK
        string name
        string slug UK
        string type "nullable"
        text description "nullable"
        timestamps created_at
    }

    ticket_status_histories {
        bigint id PK
        bigint service_order_id FK
        string status_from "nullable"
        string status_to
        bigint changed_by FK "nullable - users.id"
        text notes "nullable"
        timestamp changed_at
        timestamps created_at
    }

    warranties {
        bigint id PK
        bigint invoice_id FK UK
        string warranty_code UK "WAR-YYYY-XXXXXX"
        integer warranty_duration_days "default 90"
        date starts_at
        date expires_at
        string warranty_status "Active"
        timestamps created_at
    }
```

### 8.2 Migration Files

Migrasi dibuat dengan urutan dependensi yang benar (file baru untuk v2, **bukan incremental alter** seperti v1):

| Urutan | File | Tabel |
|--------|------|-------|
| 1 | `0001_01_01_000000_create_users_table.php` | Modifikasi: tambah `role`, `tech_code`, `phone`, `specialization`, `customer_type`, `company_name`, `is_active` |
| 2 | `0001_01_01_000001_create_cache_table.php` | _(bawaan Laravel, tidak diubah)_ |
| 3 | `0001_01_01_000002_create_jobs_table.php` | _(bawaan Laravel, tidak diubah)_ |
| 4 | `2026_11_26_000001_create_categories_table.php` | `categories` |
| 5 | `2026_11_26_000002_create_spareparts_table.php` | `spareparts` |
| 6 | `2026_11_26_000003_create_service_orders_table.php` | `service_orders` (dengan semua kolom termasuk nego, handover, CRM) |
| 7 | `2026_11_26_000004_create_diagnostics_table.php` | `diagnostics` |
| 8 | `2026_11_26_000005_create_invoices_table.php` | `invoices` |
| 9 | `2026_11_26_000006_create_payments_table.php` | `payments` |
| 10 | `2026_11_26_000007_create_order_items_table.php` | `order_items` |
| 11 | `2026_11_26_000008_create_ticket_status_histories_table.php` | `ticket_status_histories` |
| 12 | `2026_11_26_000009_create_warranties_table.php` | `warranties` |

---

## 9. URL Routes Map

### 9.1 Portal Publik (No Auth)

| Method | URI | Controller@Method | Route Name | Deskripsi |
|--------|-----|-------------------|------------|-----------|
| GET | `/` | (view: `landing`) | `landing` | Landing page |
| GET | `/booking` | `BookingController@create` | `booking` | Form booking |
| POST | `/booking` | `BookingController@store` | `booking.store` | Submit booking |
| GET | `/user-panel` | `TrackingController@index` | `user.panel` | Panel pelanggan (?ticket=...) |
| POST | `/user-panel/{ticket}/approve` | `TrackingController@approve` | `user.approve` | Approve estimasi |
| POST | `/user-panel/{ticket}/reject` | `TrackingController@reject` | `user.reject` | Reject / batalkan |
| POST | `/user-panel/{ticket}/negotiate` | `TrackingController@negotiate` | `user.negotiate` | Ajukan negosiasi |
| POST | `/user-panel/{ticket}/pay-qris` | `TrackingController@payQris` | `user.payQris` | Bayar QRIS (DP/Full) |
| POST | `/user-panel/{ticket}/close` | `TrackingController@closeTicket` | `user.close` | Manual close tiket |
| GET | `/invoice/{invoice?}` | `InvoiceController@show` | `invoice` | Invoice cetak A4 |
| GET | `/riwayat-transaksi` | `TransactionController@show` | `transaction.history` | Riwayat transaksi |

### 9.2 Autentikasi Staf

| Method | URI | Controller@Method | Route Name | Middleware |
|--------|-----|-------------------|------------|-----------|
| GET | `/login` | → redirect `teknisi.login` | `login` | — |
| GET | `/admin/login` | → redirect `teknisi.login` | `admin.login` | — |
| GET | `/teknisi/login` | `AuthController@showLogin` | `teknisi.login` | — |
| POST | `/teknisi/login` | `AuthController@login` | `teknisi.login.post` | `throttle:6,1` |
| POST | `/teknisi/logout` | `AuthController@logout` | `teknisi.logout` | — |

### 9.3 Panel Admin (`auth` + `role:admin`)

| Method | URI | Controller@Method | Route Name |
|--------|-----|-------------------|------------|
| GET | `/admin/` | `Admin\DashboardController@index` | `admin.dashboard` |
| GET | `/admin/servis` | `Admin\ServiceOrderController@index` | `admin.servis.list` |
| GET | `/admin/export-bi` | `Admin\DashboardController@exportBiCsv` | `admin.bi.export` |
| GET | `/admin/meja-kerja/{ticket?}` | `Admin\ServiceOrderController@showWorkbench` | `admin.meja-kerja` |
| POST | `/admin/meja-kerja/{ticket}/assign` | `...@assignTechnician` | `admin.assign.technician` |
| POST | `/admin/meja-kerja/{ticket}/diagnosis` | `...@updateDiagnosis` | `admin.diagnosis.save` |
| POST | `/admin/meja-kerja/{ticket}/nego` | `...@resolveNegotiation` | `admin.nego.resolve` |
| POST | `/admin/meja-kerja/{ticket}/handover` | `...@handover` | `admin.courier.handover` |
| POST | `/admin/meja-kerja/{ticket}/complete` | `...@complete` | `admin.order.complete` |
| GET | `/admin/crm` | `Admin\CustomerCrmController@index` | `admin.crm` |
| POST | `/admin/crm` | `Admin\CustomerCrmController@store` | `admin.crm.store` |
| GET | `/admin/kasir` | `Admin\ServiceOrderController@cashierIndex` | `admin.kasir` |
| POST | `/admin/kasir/{ticket}/pay-cash` | `...@payCashOrPos` | `admin.kasir.pay` |
| GET | `/admin/sparepart` | `Admin\SparepartController@index` | `admin.sparepart.index` |
| POST | `/admin/sparepart` | `Admin\SparepartController@store` | `admin.sparepart.store` |
| PUT | `/admin/sparepart/{id}` | `Admin\SparepartController@update` | `admin.sparepart.update` |

### 9.4 Panel Teknisi (`auth` + `role:technician,admin`)

| Method | URI | Controller@Method | Route Name |
|--------|-----|-------------------|------------|
| GET | `/teknisi/` | `Admin\DashboardController@technicianDashboard` | `admin.teknisi` |
| GET | `/teknisi/dashboard` | `Admin\DashboardController@technicianDashboard` | `teknisi.dashboard` |
| GET | `/teknisi/servis` | `Admin\ServiceOrderController@index` | `admin.servis` |
| GET | `/teknisi/meja-kerja/{ticket?}` | `...@showWorkbench` | `admin.workbench` |
| POST | `/teknisi/meja-kerja/{ticket}/diagnosis` | `...@updateDiagnosis` | `admin.workbench.diagnosis` |
| POST | `/teknisi/meja-kerja/{ticket}/complete` | `...@complete` | `admin.workbench.complete` |
| POST | `/teknisi/meja-kerja/{ticket}/handover` | `...@handover` | `admin.workbench.handover` |
| POST | `/teknisi/meja-kerja/{ticket}/trigger-sla` | `...@triggerSla` | `admin.workbench.triggerSla` |
| GET | `/teknisi/sparepart` | `Admin\SparepartController@index` | `admin.sparepart` |

---

## 10. Artisan Commands

| Command | Schedule | Deskripsi |
|---------|----------|-----------|
| `sercomp:sla-close` | Setiap jam (`0 * * * *`) | Query `service_orders` where `order_status = 'Diserahkan'` AND `sla_auto_close_at <= now()`. Untuk setiap row: force transisi → `Closed`, terbitkan e-Warranty. |

---

## 11. Seed Data

### 11.1 Staff Accounts

| Nama | Email | Password | Role | Tech Code | Spesialisasi |
|------|-------|----------|------|-----------|-------------|
| Admin SerComp | `admin@sercomp.id` | `admin123` | `admin` | `ADM-2026-01` | Workshop Manager & Pricing Approver |
| Budi Santoso | `budi@sercomp.id` | `teknisi123` | `technician` | `TEK-2026-01` | Hardware Specialist Level 3 |
| Agus Prasetyo | `agus@sercomp.id` | `teknisi123` | `technician` | `TEK-2026-02` | Micro-Soldering & Power IC |
| Dodi Firmansyah | `dodi@sercomp.id` | `teknisi123` | `technician` | `TEK-2026-03` | Desktop PC & Custom Build |

### 11.2 Customer Accounts

| Nama | Email | Phone | Tipe | Perusahaan |
|------|-------|-------|------|------------|
| Hendra Wijaya | `hendra@gmail.com` | `081234567890` | Personal | — |
| Rina Kartika | `rina.kartika@yahoo.com` | `081399881122` | Personal | — |
| Dimas Pratama | `dimas.pratama@outlook.com` | `085622334455` | Personal | — |
| Siti Nurhaliza | `siti.nur@gmail.com` | `081977665544` | Personal | — |
| Bayu Wicaksono | `bayu.wicak@perusahaan.co.id` | `081133445566` | Company | PT Surya Digital Corpora |
| Bpk. Hendra Gunawan | `it.procurement@megacorp.co.id` | `081288990011` | Company | PT Mega Solusi Nusantara |
| Clarissa Putri | `clarissa.p@gmail.com` | `081211223377` | Personal | — |
| Fajar Ramadhan | `fajar.ramadhan@techindo.com` | `087855443322` | Company | CV Techindo Creative Media |

### 11.3 Sparepart Inventory (17 SKU, 7 Kategori)

| Part Code | Nama | Kategori | Stok | Harga Modal | Harga Jual |
|-----------|------|----------|------|-------------|------------|
| `FAN-ASUS-G15` | Modul Dual Fan Cooler Original Asus ROG Strix G15 | Fan | 6 | Rp 145.000 | Rp 220.000 |
| `FAN-ACER-N5` | Kipas Pendingin CPU/GPU Acer Nitro 5 AN515 | Fan | 4 | Rp 130.000 | Rp 195.000 |
| `FAN-LEN-L5` | Cooling Fan Blower Lenovo Legion 5 15ACH6 | Fan | 5 | Rp 160.000 | Rp 240.000 |
| `RAM-DDR4-8GB` | RAM DDR4 SODIMM 8GB Kingston 3200MHz CL22 | RAM | 14 | Rp 210.000 | Rp 320.000 |
| `RAM-DDR4-16GB` | RAM DDR4 SODIMM 16GB Corsair Vengeance 3200MHz | RAM | 8 | Rp 390.000 | Rp 580.000 |
| `RAM-DDR5-16GB` | RAM DDR5 SODIMM 16GB Crucial 4800MHz 1.1V | RAM | 5 | Rp 520.000 | Rp 750.000 |
| `SSD-NVME-512` | SSD M.2 NVMe PCIe Gen 3 512GB Kingston NV1 | SSD | 10 | Rp 360.000 | Rp 520.000 |
| `SSD-NVME-1TB` | SSD M.2 NVMe PCIe Gen 4 1TB Samsung 980 Pro | SSD | 6 | Rp 980.000 | Rp 1.350.000 |
| `SSD-SATA-500` | SSD 2.5" SATA III 500GB Crucial MX500 | SSD | 7 | Rp 330.000 | Rp 475.000 |
| `LCD-156-FHD` | Panel Layar LCD 15.6" IPS FHD 144Hz Slim 40-Pin | Screen | 4 | Rp 590.000 | Rp 850.000 |
| `LCD-140-FHD` | Panel Layar LCD 14.0" IPS FHD 60Hz Slim 30-Pin | Screen | 3 | Rp 490.000 | Rp 720.000 |
| `PSU-650W-80P` | Power Supply Unit 650W 80+ Bronze Aerocool Lux | PSU | 5 | Rp 510.000 | Rp 750.000 |
| `PSU-750W-GOLD` | Power Supply Unit 750W 80+ Gold Corsair RM750e | PSU | 2 | Rp 1.100.000 | Rp 1.550.000 |
| `CAB-EDP-30PIN` | Kabel Flexible Video LVDS / eDP 30-Pin Slim | Cable | 8 | Rp 55.000 | Rp 110.000 |
| `CAB-DC-JACK` | Kabel Konektor DC Power Jack Asus TUF Gaming | Cable | 9 | Rp 40.000 | Rp 85.000 |
| `BAT-ACER-SF3` | Baterai Internal Acer Swift 3 AP18C8K 4-Cell | Cable* | 5 | Rp 310.000 | Rp 450.000 |

> *\*Battery menggunakan category_id FK ke `categories` tabel, namun category string = 'Cable' di v1 — ini perlu diperbaiki ke `Battery` di v2.*

### 11.4 Sample Transaction Dataset (7 Tiket)

| Tiket | Customer | Teknisi | Device | Status | Invoice | Warranty |
|-------|----------|---------|--------|--------|---------|----------|
| `SC-2026-9042` | Hendra Wijaya | Budi S. | Laptop Asus ROG Strix G15 | Di Workshop | Unpaid | — |
| `SC-2026-8812` | Rina Kartika | Agus P. | Laptop Lenovo IdeaPad Slim 3 | Closed | Paid | WAR-2026-8812 ✅ |
| `SC-2026-8790` | Dimas Pratama | Dodi F. | PC Desktop Custom i5/RTX3060 | Closed | Paid | WAR-2026-8790 ✅ |
| `SC-2026-9035` | Siti Nurhaliza | Agus P. | Laptop Acer Nitro 5 | Reparasi | Paid | — |
| `SC-2026-9029` | Bayu Wicaksono | Dodi F. | PC Desktop Dell OptiPlex 7080 | Selesai | Paid | — |
| `SC-2026-9051` | Hendra Wijaya | Budi S. | Laptop HP Pavilion Gaming 15 | Approval Biaya | Unpaid | — |
| `SC-2026-9060` | Rina Kartika | — | Laptop Asus Vivobook Ultra 14 | Booking | Unpaid | — |

---

## 12. Workflow Lengkap (End-to-End Scenario)

### Fase 1: Booking
1. Customer buka `/booking`, isi form: Personal, Laptop, Asus ROG Strix G15, "Laptop mati mendadak saat rendering 3D", add-on: Cleaning + Repasta
2. Sistem: cari/buat User `hendra@gmail.com` → generate `SC-2026-9042` + PIN `K#7X`
3. `DB::transaction`: ServiceOrder(Booking) + Diagnostic(labor:0, parts:0, cleaning:50K, repasta:75K) + 2 OrderItems + Invoice(Unpaid, total:125K) + StatusHistory
4. Email konfirmasi + WA link terkirim

### Fase 2: Di Workshop
5. Admin login (`admin@sercomp.id` / `admin123`) → Dashboard → lihat tiket baru
6. Admin → Meja Kerja → "Tugaskan" → pilih Budi Santoso → `technician_id = budi.id`, status → `Di Workshop`

### Fase 3: Diagnosa & Approval
7. Budi login (`TEK-2026-01` / `teknisi123`) → Antrean → buka `SC-2026-9042`
8. Budi input diagnosa: "Korsleting VCore 19V pada kapasitor SMD. Fan exhaust kiri macet." + rekomendasi part: FAN-ASUS-G15
9. Admin buka diagnosa → set `labor_cost = 250.000`, `parts_cost = 220.000` → total = 250K + 220K + 50K + 75K = **Rp 595.000**
10. Admin klik "Lock & Kirim Estimasi" → `is_price_locked = true`, status → `Approval Biaya`, notifikasi ke Hendra

### Fase 4: Customer Response
11. Hendra buka `/user-panel?ticket=SC-2026-9042`, input PIN `K#7X` → terverifikasi
12. Hendra lihat estimasi Rp 595.000
13. **Opsi A**: Approve + bayar QRIS Full → `RecordPaymentAction` → status langsung → `Reparasi`
14. **Opsi B**: Nego budget Rp 450.000 → Admin review → accept (adjust harga) / reject (dengan catatan)

### Fase 5: Reparasi
15. Stok FAN-ASUS-G15: 6 → 5 (atomic decrement via `lockForUpdate`)
16. Budi kerjakan reparasi sesuai action_plan
17. Selesai → upload foto running test (laptop nyala normal) + foto part lama (fan rusak)
18. Tandai selesai → status → `Selesai`

### Fase 6: Pelunasan & Serah Terima
19. _(Jika DP, pelunasan sisa di kasir workshop)_
20. Admin → Meja Kerja → Serah Terima: kurir "Kurir Workshop SerComp", penerima "Hendra Wijaya", TTD canvas
21. Status → `Diserahkan`, `sla_auto_close_at = now() + 24h`

### Fase 7: Close & Warranty
22. 24 jam berlalu → `sercomp:sla-close` → status → `Closed`
23. e-Warranty `WAR-2026-{6char}` diterbitkan (90 hari)
24. Hendra bisa unduh invoice & cek status garansi di `/user-panel`

---

## 13. Blade Views Map

### Portal Publik (`layouts/main.blade.php`)

| View | URL | Deskripsi |
|------|-----|-----------|
| `landing.blade.php` | `/` | Landing page + hero + fitur |
| `booking.blade.php` | `/booking` | Form booking multi-field |
| `user-panel.blade.php` | `/user-panel` | Panel tracking + aksi customer |
| `invoice.blade.php` | `/invoice` | Invoice cetak A4 |
| `riwayat-transaksi.blade.php` | `/riwayat-transaksi` | Timeline + pembayaran + garansi |
| `portal.blade.php` | `/portal` | Academic prototype showcase |

### Panel Internal (`layouts/admin.blade.php` — TailAdmin)

| View | URL | Role | Deskripsi |
|------|-----|------|-----------|
| `admin/dashboard.blade.php` | `/admin/` | Admin | Dashboard utama + metrik + CRM overview |
| `admin/technician-dashboard.blade.php` | `/teknisi/dashboard` | Teknisi | Dashboard operasional teknisi |
| `admin/service-list.blade.php` | `/admin/servis` | Admin/Teknisi | Daftar tiket + filter + counter |
| `admin/workbench.blade.php` | `/admin/meja-kerja/{ticket}` | Admin/Teknisi | Detail tiket lengkap (diagnosa, part, payment, handover) |
| `admin/cashier.blade.php` | `/admin/kasir` | Admin | Kasir pembayaran |
| `admin/crm.blade.php` | `/admin/crm` | Admin | CRM pelanggan + segmentasi |
| `admin/spareparts.blade.php` | `/admin/sparepart` | Admin/Teknisi | Inventori suku cadang |
| `auth/login-teknisi.blade.php` | `/teknisi/login` | — | Login staf (standalone) |

### Email Template

| View | Deskripsi |
|------|-----------|
| `emails/service-order.blade.php` | Template email notifikasi (via `ServiceOrderMail`) |

---

## 14. Glossary

| Istilah | Definisi |
|---------|----------|
| **State Machine Guard** | Mekanisme backend yang memvalidasi transisi status via `canTransitionTo()` |
| **Dual-Evidence QC** | 2 foto (running test + part lama) sebelum order bisa `Selesai` |
| **Zero Hidden Cost** | Semua estimasi dikirim ke customer untuk persetujuan sebelum pekerjaan dimulai |
| **SLA 1×24 jam** | 24 jam setelah serah terima untuk customer uji perangkat sebelum auto-close |
| **e-Warranty** | Sertifikat garansi digital 90 hari, diterbitkan otomatis saat `Closed` |
| **PIN Keamanan** | 4 karakter (huruf+angka+simbol) sebagai autentikasi ringan customer |
| **TailAdmin** | Template admin dashboard open-source berbasis Tailwind CSS + Alpine.js |
| **Idempoten** | Operasi menghasilkan hasil sama meskipun dipanggil berulang kali |
| **Meja Kerja / Workbench** | Halaman detail lengkap satu tiket di panel staf |
| **Force Transition** | Transisi status yang bypass `canTransitionTo()` guard (untuk kasus khusus) |
| **Derived Payment Status** | Status pembayaran yang dihitung otomatis dari total paid vs total invoice |

---

## 15. Revisi Changelog

| Versi | Tanggal | Perubahan |
|-------|---------|-----------|
| 1.0 | — | Draft awal dengan AdminLTE 4 |
| 2.0 | — | Final dengan AdminLTE 4 (Bootstrap 5.3) |
| **3.0** | **26 Nov 2026** | Rewrite PRD untuk v2 (TailAdmin). Penyesuaian seluruh spesifikasi agar **selaras 100% dengan implementasi v1 yang sudah proven**: customer sebagai `User` model, column naming (`ticket_no`, `order_status`, `issue_chronology`), payment types/statuses sebagai constants, PIN plain-text, Warranty on Invoice, handover data di ServiceOrder, negotiation status values, B2B handover gate, CRM segmentation logic, BI export 40-column CSV, login via tech_code, 7 sample tiket, 17 SKU sparepart dengan cost_price, Category model. UI stack diubah ke TailAdmin (Tailwind CSS 4 + Alpine.js). |
