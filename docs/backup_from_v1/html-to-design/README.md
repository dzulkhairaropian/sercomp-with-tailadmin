# SerComp - HTML to Design (Figma & Artboard Asset Pack)

Paket ini berisi **12 berkas HTML mandiri (self-contained)** yang telah dikompilasi secara utuh dan terstandarisasi untuk diimpor ke **Figma** menggunakan plugin **html.to.design** atau dibuka sebagai kanvas artboard interaktif.

---

## 🌟 Berkas Utama (Master Artboard Canvas)

| Berkas | Deskripsi | Ukuran Kanvas |
|---|---|---|
| **`00_master_figma_artboards.html`** | **Master Canvas Terpadu** yang memuat seluruh **15 Artboard** (Design System Tokens, 5 Layar Konsumen, 6 Layar Workshop, & 4 Layar Mobile iPhone) dalam satu kanvas raksasa berlatar Figma Dark Grid `#18181b` dengan kontrol Zoom (30% - 150%) dan Filter Alur. | 1440px / Responsive Canvas |
| **`index.html`** | **Hub & Galeri Interaktif** untuk membuka layar secara cepat, melihat metadata, dan menyalin link berkas. | Responsive Hub |

---

## 📁 Daftar 11 Berkas Antarmuka Mandiri (Screens)

Setiap file di bawah ini adalah file HTML mandiri yang dapat langsung diseret (*drag & drop*) ke plugin **html.to.design** di Figma:

| No | Nama Berkas | Deskripsi Layar | Resolusi Target | Peran Pengguna |
|---|---|---|---|---|
| **01** | `01_landing_page.html` | Beranda Publik, Hero Banner, Katalog Biaya, & Widget Lacak Tiket | Desktop 1440 × 960 | Publik / Konsumen |
| **02** | `02_booking_form.html` | Wizard Reservasi Servis 4 Langkah & Live Summary Estimasi Biaya | Desktop 1440 × 960 | Konsumen (Guest) |
| **03** | `03_tracking_portal_step1_waiting.html` | Portal Pelanggan - Tahap 1: Unit di Workshop & Triage Cek Fisik | Desktop 1440 × 960 | Konsumen |
| **04** | `04_tracking_portal_step3_approval.html` | Portal Pelanggan - Tahap 3: Lembar Persetujuan Biaya Terkunci & QRIS | Desktop 1440 × 960 | Konsumen & Kasir |
| **05** | `05_tracking_portal_step6_handover_sla.html` | Portal Pelanggan - Tahap 6: Unit Diserahkan, SLA 24h & e-Warranty | Desktop 1440 × 960 | Konsumen |
| **06** | `06_technician_login.html` | Halaman Login Internal Khusus Teknisi & Admin (RBAC Protected) | Desktop 1440 × 960 | Teknisi / Admin |
| **07** | `07_technician_dashboard_kpi.html` | Dasbor KPI Workshop, Omzet Rp 48.7M, Kepatuhan SLA 98.2%, CSAT 4.9 | Desktop 1440 × 960 | Admin / Kasir |
| **08** | `08_technician_service_orders.html` | Daftar 24 Antrean Servis Terfilter Kategori Laptop & PC Desktop | Desktop 1440 × 960 | Admin & Teknisi |
| **09** | `09_technician_workbench.html` | Meja Kerja Diagnosa Multimeter, Potong Stok Part & Dual-Evidence | Desktop 1440 × 960 | Khusus Teknisi |
| **10** | `10_technician_spareparts.html` | Manajemen Stok Suku Cadang (16 SKU) & Valuasi Aset Rp 34.2M | Desktop 1440 × 960 | Admin Workshop |
| **11** | `11_invoice_receipt_a4.html` | Faktur Invoice Resmi Format Cetak Standar A4 Berstempel Lunas Digital | Standar A4 (794 × 1123) | Konsumen / Admin |

---

## 🚀 Panduan Impor ke Figma Menggunakan Plugin "html.to.design"

### Metode 1: Impor Langsung Berkas HTML (Paling Cepat & Presisi)
1. Buka aplikasi **Figma** (Desktop App atau browser [figma.com](https://figma.com)).
2. Buat file baru atau buka kanvas yang sudah ada.
3. Buka menu **Plugins** &rarr; cari plugin **`html.to.design`** &rarr; klik **Run**.
4. Di dalam jendela plugin, klik tab **Import from file** (ikon folder).
5. Seret (*drag-and-drop*) berkas HTML (misalnya `00_master_figma_artboards.html` atau salah satu berkas dari `01` sampai `11`) ke area upload plugin.
6. Pilih viewport:
   - **Desktop:** `1440px` (Direkomendasikan untuk seluruh berkas desktop)
   - **Mobile:** `390px` (Untuk frame mobile)
7. Klik tombol **Import**. Plugin akan otomatis mengonversi seluruh elemen DOM menjadi:
   - Frame Figma dengan **Auto Layout** aktif.
   - Text layer dengan jenis font **Plus Jakarta Sans** yang dapat diedit langsung.
   - Warna CSS terkonversi menjadi Color Palette.
   - Ikon Bootstrap Icons menjadi shape vektor SVG.

---

### Metode 2: Menggunakan Ekstensi Browser "html.to.design" (Chrome / Edge)
Jika Anda membuka file di browser atau menjalankan server lokal Laravel:
1. Pasang ekstensi **html.to.design** dari Chrome Web Store.
2. Buka file `00_master_figma_artboards.html` atau `index.html` di browser Anda (atau via `http://127.0.0.1:8000/figma-canvas`).
3. Klik ikon ekstensi di toolbar browser.
4. Pilih **Capture full page**.
5. Klik **Send to Figma** atau unduh berkas `.h2d`, lalu tempelkan (*paste*) langsung ke kanvas Figma Anda.

---

## 🎨 Token Desain & Spesifikasi Sistem

- **Primary Color:** Tech Sapphire Blue (`#0284c7`)
- **Brand Navy:** Deep Navy (`#0d233a`) & Midnight Navy (`#071524`)
- **Aksen Fungsional:**
  - Emerald Success (`#059669`) &bull; Garansi & QRIS Lunas (WCAG 4.8:1)
  - Amber Warning (`#d97706`) &bull; Triage & Peringatan Batas SLA (WCAG 5.2:1)
  - Rose Danger (`#dc2626`) &bull; Kerusakan Kritis & Pembatalan
- **Tipografi:** Plus Jakarta Sans (Variable 300 - 800)
- **Aksesibilitas:** Standar WCAG 2.2 Level AA Terpenuhi
- **Ikon:** Bootstrap Icons v1.11.3 Vektor SVG

---

## 🎓 Informasi Akademik
- **Mata Kuliah:** Rintisan Bisnis Digital (RBD-2026)
- **Institusi:** Universitas Nusa Mandiri
- **Dosen Pengampu:** Ibu Ani Oktarini Sari, S.Kom, MMSI
- **Kelompok 9:**
  1. Dzul Khair Aropian (NIM: 11260329)
  2. Septian Syah
  3. Adi Suryana
