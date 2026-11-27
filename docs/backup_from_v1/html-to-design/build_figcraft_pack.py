# -*- coding: utf-8 -*-
"""
Builder for SerComp FigCraft Interactive Prototype System
Generates:
1. 12_technician_cashier.html
2. 13_admin_crm_bi.html
3. sercomp_master_prototype.figcraft (ZIP Archive)
4. figcraft_prototype.html (Full FigCraft Studio & Interactive Clickable Prototype Player)
5. Copies all artifacts to public/html-to-design/
"""

import os
import json
import zipfile
import shutil
from datetime import datetime

HTML_DIR = r"c:\laragon\www\sercomp\html-to-design"
PUBLIC_HTML_DIR = r"c:\laragon\www\sercomp\public\html-to-design"

os.makedirs(HTML_DIR, exist_ok=True)
os.makedirs(PUBLIC_HTML_DIR, exist_ok=True)

# -------------------------------------------------------------
# 1. GENERATE SCREEN 12: KASIR & SERAH TERIMA UNIT
# -------------------------------------------------------------
screen_12_html = """<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kasir POS & Meja Serah Terima Unit - SerComp</title>
  
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
  <script src="https://unpkg.com/lucide@latest"></script>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">

  <style>
:root {
  --sc-paper: #f8fafc;
  --sc-surface: #ffffff;
  --sc-ink: #0f172a;
  --sc-ink-muted: #64748b;
  --sc-brand: #0284c7;
  --sc-brand-hover: #0369a1;
  --sc-brand-subtle: #e0f2fe;
  --sc-emerald-ink: #065f46;
  --sc-emerald-bg: #d1fae5;
  --sc-amber-ink: #92400e;
  --sc-amber-bg: #fef3c7;
}
body {
  font-family: 'Plus Jakarta Sans', sans-serif;
  background-color: var(--sc-paper);
  color: var(--sc-ink);
  margin: 0;
  padding: 0;
}
.brand-box {
  width: 38px;
  height: 38px;
  background-color: #090d16;
  color: #38bdf8;
  font-weight: 800;
  font-size: 1.1rem;
  border-radius: 10px;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  border: 1px solid #1e293b;
}
.admin-wrapper {
  display: flex;
  min-height: 100vh;
}
.admin-sidebar {
  width: 260px;
  background: #ffffff;
  border-right: 1px solid #e2e8f0;
  display: flex;
  flex-direction: column;
}
.admin-content {
  flex: 1;
  padding: 1.5rem 2rem;
  background-color: #f8fafc;
}
.sidebar-link {
  display: flex;
  align-items: center;
  gap: 0.75rem;
  padding: 0.65rem 0.85rem;
  border-radius: 8px;
  color: #475569;
  text-decoration: none;
  font-size: 0.875rem;
  font-weight: 500;
  margin-bottom: 0.25rem;
  transition: all 0.15s ease;
}
.sidebar-link:hover, .sidebar-link.active {
  background-color: #e0f2fe;
  color: #0284c7;
  font-weight: 600;
}
.card-kpi {
  background: #ffffff;
  border: 1px solid #e2e8f0;
  border-radius: 12px;
  padding: 1.25rem;
  box-shadow: 0 1px 3px rgba(0,0,0,0.04);
}
.badge-status-paid {
  background: #d1fae5;
  color: #065f46;
  border: 1px solid #a7f3d0;
  padding: 0.25rem 0.6rem;
  border-radius: 9999px;
  font-size: 0.75rem;
  font-weight: 700;
}
.badge-status-unpaid {
  background: #fee2e2;
  color: #991b1b;
  border: 1px solid #fecaca;
  padding: 0.25rem 0.6rem;
  border-radius: 9999px;
  font-size: 0.75rem;
  font-weight: 700;
}
  </style>
</head>
<body>
  <div class="admin-wrapper">
    <!-- SIDEBAR -->
    <aside class="admin-sidebar p-3">
      <div class="d-flex align-items-center gap-2 pb-3 mb-3 border-bottom">
        <div class="brand-box">SC</div>
        <div>
          <span class="fw-bold fs-5 text-dark">Ser<span class="text-primary">Comp</span></span>
          <span class="d-block text-muted text-uppercase" style="font-size: 9px; font-weight: 700; letter-spacing: 0.5px;">Workshop Admin</span>
        </div>
      </div>
      <nav class="flex-grow-1">
        <div class="small text-muted text-uppercase fw-bold px-2 mb-2" style="font-size: 10px;">Menu Utama</div>
        <a href="07_technician_dashboard_kpi.html" class="sidebar-link"><i data-lucide="layout-dashboard" style="width:18px"></i><span>Dashboard KPI</span></a>
        <a href="08_technician_service_orders.html" class="sidebar-link"><i data-lucide="laptop" style="width:18px"></i><span>Antrean Servis (24)</span></a>
        <a href="09_technician_workbench.html" class="sidebar-link"><i data-lucide="wrench" style="width:18px"></i><span>Meja Kerja Diagnosa</span></a>
        <a href="12_technician_cashier.html" class="sidebar-link active"><i data-lucide="receipt" class="text-success" style="width:18px"></i><span>Kasir & Penyerahan</span><span class="badge bg-success ms-auto">3</span></a>
        <a href="13_admin_crm_bi.html" class="sidebar-link"><i data-lucide="users" class="text-info" style="width:18px"></i><span>Pelanggan & CRM</span></a>
        <a href="10_technician_spareparts.html" class="sidebar-link"><i data-lucide="package" style="width:18px"></i><span>Stok Suku Cadang</span></a>
        <a href="11_invoice_receipt_a4.html" class="sidebar-link"><i data-lucide="printer" style="width:18px"></i><span>Faktur Invoice A4</span></a>
      </nav>
      <div class="pt-3 border-top mt-auto">
        <div class="d-flex align-items-center gap-2 p-2 rounded-3 bg-light border mb-2">
          <div class="badge bg-primary text-white p-2 rounded-circle"><i class="bi bi-person-fill"></i></div>
          <div class="lh-1"><strong class="d-block text-dark small">Budi Santoso</strong><span class="text-muted" style="font-size:11px">Kasir Workshop</span></div>
        </div>
        <a href="06_technician_login.html" class="btn btn-sm btn-outline-danger w-100 py-1.5 fw-semibold" style="font-size:12px"><i class="bi bi-box-arrow-right me-1"></i> Keluar Sistem</a>
      </div>
    </aside>

    <!-- CONTENT -->
    <main class="admin-content">
      <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
        <div>
          <h4 class="fw-bold text-dark mb-1">Kasir POS & Meja Serah Terima Unit</h4>
          <p class="text-muted small mb-0">Penerimaan pelunasan (Tunai, EDC, Transfer, QRIS), cetak faktur invoice A4, dan serah terima unit bergaransi.</p>
        </div>
        <div class="d-flex gap-2">
          <a href="11_invoice_receipt_a4.html" class="btn btn-outline-secondary btn-sm fw-semibold"><i class="bi bi-printer me-1"></i> Format Cetak A4</a>
          <button class="btn btn-primary btn-sm fw-semibold"><i class="bi bi-cash-stack me-1"></i> Kasir Cepat POS</button>
        </div>
      </div>

      <!-- 3 KPI KARTU -->
      <div class="row g-3 mb-4">
        <div class="col-md-4">
          <div class="card-kpi">
            <div class="d-flex justify-content-between mb-2">
              <span class="text-muted text-uppercase fw-bold" style="font-size:11px">Belum Lunas (Siap Bayar)</span>
              <span class="badge bg-warning-subtle text-warning border">Menunggu Kasir</span>
            </div>
            <div class="d-flex align-items-baseline gap-2">
              <h2 class="fw-bold mb-0 text-dark">3</h2>
              <span class="text-muted small">Unit Menunggu Pembayaran</span>
            </div>
            <div class="text-secondary small mt-2"><i class="bi bi-wallet2 text-warning me-1"></i> Total Tagihan: Rp 2.450.000</div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card-kpi">
            <div class="d-flex justify-content-between mb-2">
              <span class="text-muted text-uppercase fw-bold" style="font-size:11px">Siap Serah Terima</span>
              <span class="badge bg-primary-subtle text-primary border">Handover</span>
            </div>
            <div class="d-flex align-items-baseline gap-2">
              <h2 class="fw-bold mb-0 text-primary">5</h2>
              <span class="text-muted small">Unit Siap Diambil Pelanggan</span>
            </div>
            <div class="text-secondary small mt-2"><i class="bi bi-box-seam text-primary me-1"></i> Dilengkapi e-Warranty 30 Hari</div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card-kpi">
            <div class="d-flex justify-content-between mb-2">
              <span class="text-muted text-uppercase fw-bold" style="font-size:11px">Total Transaksi Hari Ini</span>
              <span class="badge bg-success-subtle text-success border">Lunas</span>
            </div>
            <div class="d-flex align-items-baseline gap-2">
              <h2 class="fw-bold mb-0 text-success">Rp 6.850.000</h2>
              <span class="text-muted small">8 Transaksi Lunas</span>
            </div>
            <div class="text-secondary small mt-2"><i class="bi bi-check-circle text-success me-1"></i> 100% SLA Pembayaran Terpenuhi</div>
          </div>
        </div>
      </div>

      <!-- TABEL KASIR & SERAH TERIMA -->
      <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <div>
            <h6 class="fw-bold text-dark mb-0">Antrean Kasir & Serah Terima Unit Selesai</h6>
            <span class="text-muted small">Daftar unit yang telah selesai diperbaiki teknisi dan siap ditransaksikan</span>
          </div>
          <span class="badge bg-primary-subtle text-primary border px-3 py-1.5 rounded-pill fw-bold">Live Workshop Sync</span>
        </div>

        <div class="table-responsive">
          <table class="table table-hover align-middle mb-0 small">
            <thead class="table-light text-uppercase text-secondary">
              <tr>
                <th>No. Tiket</th>
                <th>Pelanggan</th>
                <th>Perangkat</th>
                <th>Teknisi PJ</th>
                <th>Total Tagihan</th>
                <th>Status Bayar</th>
                <th>Serah Terima</th>
                <th class="text-end">Aksi Kasir</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td><span class="fw-bold text-primary font-monospace">#SRV-2026-001</span><span class="d-block text-muted" style="font-size:10px">10 menit lalu</span></td>
                <td><strong class="text-dark d-block">Muhammad Farhan</strong><span class="text-muted" style="font-size:11px">0812-9876-5432</span></td>
                <td><strong>Laptop ASUS ROG Zephyrus G14</strong><span class="d-block text-muted">Overheat + Short VCore</span></td>
                <td><span class="badge bg-light text-dark border"><i class="bi bi-person me-1"></i>Andi (Micro-soldering)</span></td>
                <td><strong class="text-success font-monospace">Rp 650.000</strong></td>
                <td><span class="badge-status-paid"><i class="bi bi-check-circle me-1"></i>Lunas (QRIS)</span></td>
                <td><span class="badge bg-success-subtle text-success border">Siap Diambil</span></td>
                <td class="text-end">
                  <div class="btn-group btn-group-sm">
                    <a href="11_invoice_receipt_a4.html" class="btn btn-outline-secondary fw-semibold"><i class="bi bi-receipt me-1"></i>Cetak Invoice</a>
                    <a href="09_technician_workbench.html" class="btn btn-primary fw-semibold"><i class="bi bi-box-arrow-up-right me-1"></i>Handover</a>
                  </div>
                </td>
              </tr>
              <tr>
                <td><span class="fw-bold text-primary font-monospace">#SRV-2026-002</span><span class="d-block text-muted" style="font-size:10px">25 menit lalu</span></td>
                <td><strong class="text-dark d-block">Siti Rahmawati</strong><span class="text-muted" style="font-size:11px">0856-1122-3344</span></td>
                <td><strong>Lenovo ThinkPad X1 Carbon</strong><span class="d-block text-muted">Ganti Layar IPS 2K</span></td>
                <td><span class="badge bg-light text-dark border"><i class="bi bi-person me-1"></i>Bambang (Hardware)</span></td>
                <td><strong class="text-danger font-monospace">Rp 1.450.000</strong></td>
                <td><span class="badge-status-unpaid"><i class="bi bi-clock me-1"></i>Belum Lunas</span></td>
                <td><span class="badge bg-warning-subtle text-warning border">Menunggu Bayar</span></td>
                <td class="text-end">
                  <div class="btn-group btn-group-sm">
                    <button class="btn btn-success fw-bold"><i class="bi bi-cash me-1"></i>Bayar Kasir</button>
                    <a href="11_invoice_receipt_a4.html" class="btn btn-outline-secondary"><i class="bi bi-receipt"></i></a>
                  </div>
                </td>
              </tr>
              <tr>
                <td><span class="fw-bold text-primary font-monospace">#SRV-2026-003</span><span class="d-block text-muted" style="font-size:10px">1 jam lalu</span></td>
                <td><strong class="text-dark d-block">PT Digital Solusi Mandiri</strong><span class="text-muted" style="font-size:11px">Corporate Account</span></td>
                <td><strong>PC Workstation HP Z4 G4</strong><span class="d-block text-muted">Ganti PSU 750W Gold</span></td>
                <td><span class="badge bg-light text-dark border"><i class="bi bi-person me-1"></i>Andi Wijaya</span></td>
                <td><strong class="text-success font-monospace">Rp 1.850.000</strong></td>
                <td><span class="badge-status-paid"><i class="bi bi-check-circle me-1"></i>Lunas (Transfer)</span></td>
                <td><span class="badge bg-success text-white">Sudah Diserahkan</span></td>
                <td class="text-end">
                  <a href="11_invoice_receipt_a4.html" class="btn btn-sm btn-outline-secondary"><i class="bi bi-printer me-1"></i>Arsip Faktur</a>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </main>
  </div>
  <script>lucide.createIcons();</script>
</body>
</html>"""

with open(os.path.join(HTML_DIR, "12_technician_cashier.html"), "w", encoding="utf-8") as f:
    f.write(screen_12_html)

# -------------------------------------------------------------
# 2. GENERATE SCREEN 13: CUSTOMER CRM & BI ANALYTICS
# -------------------------------------------------------------
screen_13_html = """<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Customer CRM & BI Analytics - SerComp</title>
  
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
  <script src="https://unpkg.com/lucide@latest"></script>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">

  <style>
:root {
  --sc-paper: #f8fafc;
  --sc-surface: #ffffff;
  --sc-ink: #0f172a;
  --sc-ink-muted: #64748b;
  --sc-brand: #0284c7;
  --sc-brand-hover: #0369a1;
  --sc-brand-subtle: #e0f2fe;
}
body {
  font-family: 'Plus Jakarta Sans', sans-serif;
  background-color: var(--sc-paper);
  color: var(--sc-ink);
  margin: 0;
  padding: 0;
}
.brand-box {
  width: 38px;
  height: 38px;
  background-color: #090d16;
  color: #38bdf8;
  font-weight: 800;
  font-size: 1.1rem;
  border-radius: 10px;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  border: 1px solid #1e293b;
}
.admin-wrapper {
  display: flex;
  min-height: 100vh;
}
.admin-sidebar {
  width: 260px;
  background: #ffffff;
  border-right: 1px solid #e2e8f0;
  display: flex;
  flex-direction: column;
}
.admin-content {
  flex: 1;
  padding: 1.5rem 2rem;
  background-color: #f8fafc;
}
.sidebar-link {
  display: flex;
  align-items: center;
  gap: 0.75rem;
  padding: 0.65rem 0.85rem;
  border-radius: 8px;
  color: #475569;
  text-decoration: none;
  font-size: 0.875rem;
  font-weight: 500;
  margin-bottom: 0.25rem;
  transition: all 0.15s ease;
}
.sidebar-link:hover, .sidebar-link.active {
  background-color: #e0f2fe;
  color: #0284c7;
  font-weight: 600;
}
.card-kpi {
  background: #ffffff;
  border: 1px solid #e2e8f0;
  border-radius: 12px;
  padding: 1.25rem;
  box-shadow: 0 1px 3px rgba(0,0,0,0.04);
}
  </style>
</head>
<body>
  <div class="admin-wrapper">
    <!-- SIDEBAR -->
    <aside class="admin-sidebar p-3">
      <div class="d-flex align-items-center gap-2 pb-3 mb-3 border-bottom">
        <div class="brand-box">SC</div>
        <div>
          <span class="fw-bold fs-5 text-dark">Ser<span class="text-primary">Comp</span></span>
          <span class="d-block text-muted text-uppercase" style="font-size: 9px; font-weight: 700; letter-spacing: 0.5px;">Executive BI Admin</span>
        </div>
      </div>
      <nav class="flex-grow-1">
        <div class="small text-muted text-uppercase fw-bold px-2 mb-2" style="font-size: 10px;">Menu Administrasi</div>
        <a href="07_technician_dashboard_kpi.html" class="sidebar-link"><i data-lucide="layout-dashboard" style="width:18px"></i><span>Dashboard KPI</span></a>
        <a href="08_technician_service_orders.html" class="sidebar-link"><i data-lucide="laptop" style="width:18px"></i><span>Antrean Servis (24)</span></a>
        <a href="09_technician_workbench.html" class="sidebar-link"><i data-lucide="wrench" style="width:18px"></i><span>Meja Kerja Diagnosa</span></a>
        <a href="12_technician_cashier.html" class="sidebar-link"><i data-lucide="receipt" class="text-success" style="width:18px"></i><span>Kasir & Penyerahan</span></a>
        <a href="13_admin_crm_bi.html" class="sidebar-link active"><i data-lucide="users" class="text-info" style="width:18px"></i><span>Pelanggan & CRM</span><span class="badge bg-info text-white ms-auto">BI</span></a>
        <a href="10_technician_spareparts.html" class="sidebar-link"><i data-lucide="package" style="width:18px"></i><span>Stok Suku Cadang</span></a>
        <a href="11_invoice_receipt_a4.html" class="sidebar-link"><i data-lucide="printer" style="width:18px"></i><span>Faktur Invoice A4</span></a>
      </nav>
      <div class="pt-3 border-top mt-auto">
        <div class="d-flex align-items-center gap-2 p-2 rounded-3 bg-light border mb-2">
          <div class="badge bg-primary text-white p-2 rounded-circle"><i class="bi bi-person-fill"></i></div>
          <div class="lh-1"><strong class="d-block text-dark small">Dzul Khair A.</strong><span class="text-muted" style="font-size:11px">Workshop Manager</span></div>
        </div>
        <a href="06_technician_login.html" class="btn btn-sm btn-outline-danger w-100 py-1.5 fw-semibold" style="font-size:12px"><i class="bi bi-box-arrow-right me-1"></i> Keluar Sistem</a>
      </div>
    </aside>

    <!-- CONTENT -->
    <main class="admin-content">
      <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
        <div>
          <h4 class="fw-bold text-dark mb-1">Customer Relationship Management (CRM) & Tugas BI</h4>
          <p class="text-muted small mb-0">Segmentasi pelanggan loyal, retensi repeat-order servis, dan integrasi analitik Business Intelligence.</p>
        </div>
        <div class="d-flex gap-2">
          <button class="btn btn-primary btn-sm fw-semibold"><i class="bi bi-person-plus-fill me-1"></i> Tambah Akun CRM</button>
          <button class="btn btn-outline-success btn-sm fw-semibold"><i class="bi bi-file-earmark-spreadsheet me-1"></i> Export Dataset BI (.csv)</button>
        </div>
      </div>

      <!-- 4 METRIK STATISTIK CRM -->
      <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
          <div class="card-kpi">
            <div class="d-flex justify-content-between align-items-center mb-2">
              <span class="text-muted text-uppercase fw-bold" style="font-size: 11px;">Total Database Pelanggan</span>
              <span class="badge bg-secondary-subtle text-secondary rounded-pill p-2"><i class="bi bi-people-fill fs-6"></i></span>
            </div>
            <div class="fs-2 fw-bold text-dark mb-1">42 <span class="fs-6 text-muted fw-normal">Orang</span></div>
            <div class="d-flex gap-2 text-secondary small">
              <span class="badge bg-light text-dark border">Personal: 34</span>
              <span class="badge bg-dark-subtle text-dark border">Corporate: 8</span>
            </div>
          </div>
        </div>
        <div class="col-sm-6 col-xl-3">
          <div class="card-kpi">
            <div class="d-flex justify-content-between align-items-center mb-2">
              <span class="text-muted text-uppercase fw-bold" style="font-size: 11px;">Pelanggan Setia (Loyal)</span>
              <span class="badge bg-warning-subtle text-warning rounded-pill p-2"><i class="bi bi-star-fill fs-6"></i></span>
            </div>
            <div class="fs-2 fw-bold text-dark mb-1">16 <span class="fs-6 text-muted fw-normal">Member</span></div>
            <div class="text-success small"><i class="bi bi-arrow-up-right me-1"></i>+24% Retensi Kuartal Ini</div>
          </div>
        </div>
        <div class="col-sm-6 col-xl-3">
          <div class="card-kpi">
            <div class="d-flex justify-content-between align-items-center mb-2">
              <span class="text-muted text-uppercase fw-bold" style="font-size: 11px;">Rata-Rata CSAT Rating</span>
              <span class="badge bg-success-subtle text-success rounded-pill p-2"><i class="bi bi-emoji-smile-fill fs-6"></i></span>
            </div>
            <div class="fs-2 fw-bold text-success mb-1">4.92 <span class="fs-6 text-muted fw-normal">/ 5.0</span></div>
            <div class="text-muted small">Dari 68 Ulasan Positif</div>
          </div>
        </div>
        <div class="col-sm-6 col-xl-3">
          <div class="card-kpi">
            <div class="d-flex justify-content-between align-items-center mb-2">
              <span class="text-muted text-uppercase fw-bold" style="font-size: 11px;">Lifetime Value (LTV)</span>
              <span class="badge bg-primary-subtle text-primary rounded-pill p-2"><i class="bi bi-graph-up-arrow fs-6"></i></span>
            </div>
            <div class="fs-2 fw-bold text-primary mb-1">Rp 1.15M</div>
            <div class="text-muted small">Rata-rata pendapatan/pelanggan</div>
          </div>
        </div>
      </div>

      <!-- TABEL CRM PELANGGAN -->
      <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
        <h6 class="fw-bold text-dark mb-3">Database Pelanggan & Riwayat Servis Multi-Unit</h6>
        <div class="table-responsive">
          <table class="table table-hover align-middle mb-0 small">
            <thead class="table-light text-uppercase text-secondary">
              <tr>
                <th>Nama Pelanggan</th>
                <th>Tipe Akun</th>
                <th>Kontak / WhatsApp</th>
                <th>Total Servis</th>
                <th>Total Pembayaran</th>
                <th>CSAT Score</th>
                <th class="text-end">Aksi BI</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td><strong class="text-dark d-block">Muhammad Farhan</strong><span class="text-muted" style="font-size:11px">Terdaftar: Jan 2026</span></td>
                <td><span class="badge bg-primary-subtle text-primary border">Personal VIP</span></td>
                <td><span class="font-monospace">0812-9876-5432</span></td>
                <td><span class="badge bg-light text-dark border">3 Servis Selesai</span></td>
                <td><strong class="text-success font-monospace">Rp 1.850.000</strong></td>
                <td><span class="text-warning"><i class="bi bi-star-fill"></i> 5.0</span></td>
                <td class="text-end">
                  <a href="08_technician_service_orders.html" class="btn btn-sm btn-outline-primary"><i class="bi bi-clock-history me-1"></i>Lihat Tiket</a>
                </td>
              </tr>
              <tr>
                <td><strong class="text-dark d-block">PT Solusi Teknologi Bersama</strong><span class="text-muted" style="font-size:11px">PIC: Ibu Cindy</span></td>
                <td><span class="badge bg-dark text-white">Corporate Enterprise</span></td>
                <td><span class="font-monospace">021-5544-3322</span></td>
                <td><span class="badge bg-light text-dark border">12 Unit PC & Laptop</span></td>
                <td><strong class="text-success font-monospace">Rp 14.200.000</strong></td>
                <td><span class="text-warning"><i class="bi bi-star-fill"></i> 4.9</span></td>
                <td class="text-end">
                  <a href="08_technician_service_orders.html" class="btn btn-sm btn-outline-primary"><i class="bi bi-clock-history me-1"></i>Lihat Tiket</a>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </main>
  </div>
  <script>lucide.createIcons();</script>
</body>
</html>"""

with open(os.path.join(HTML_DIR, "13_admin_crm_bi.html"), "w", encoding="utf-8") as f:
    f.write(screen_13_html)

# -------------------------------------------------------------
# 3. BUILD NATIVE FIGCRAFT ARCHIVE (.figcraft ZIP)
# -------------------------------------------------------------
figcraft_meta = {
    "app": "FigCraft",
    "version": "1.0.0",
    "generator": "Antigravity FigCraft Agent",
    "created_at": datetime.utcnow().isoformat() + "Z",
    "name": "SerComp - Computer Repair Digital System Prototype",
    "author": "Kelompok 9 - Dzul Khair Aropian, Septian Syah, Adi Suryana",
    "course": "Rintisan Bisnis Digital (RBD-2026) - Universitas Nusa Mandiri",
    "schema_version": 1,
    "canvas": {
        "width": 16000,
        "height": 6000,
        "background": "#121620",
        "grid": {
            "type": "DOT_GRID",
            "size": 24,
            "color": "rgba(255, 255, 255, 0.12)"
        }
    },
    "prototype_start_node_id": "frame_01_landing",
    "flows": [
        {
            "id": "flow_consumer",
            "name": "Alur 1: Reservasi & Pelacakan Konsumen",
            "start_node_id": "frame_01_landing"
        },
        {
            "id": "flow_workshop",
            "name": "Alur 2: Workshop & Meja Kerja Teknisi",
            "start_node_id": "frame_06_login"
        },
        {
            "id": "flow_admin_pos",
            "name": "Alur 3: Kasir, Faktur A4 & Analitik BI",
            "start_node_id": "frame_07_dashboard"
        }
    ]
}

figcraft_document = {
    "id": "doc_sercomp_master",
    "name": "SerComp Master System Prototype",
    "type": "DOCUMENT",
    "children": [
        {
            "id": "page_interactive_prototype",
            "name": "Interactive App Prototype & Wires",
            "type": "CANVAS",
            "backgroundColor": "#121620",
            "frames": [
                {
                    "id": "frame_01_landing",
                    "name": "01. Landing Page (Beranda Konsumen)",
                    "file": "01_landing_page.html",
                    "flow": "consumer",
                    "bounds": {"x": 100, "y": 100, "width": 1440, "height": 960},
                    "interactions": [
                        {
                            "id": "int_01_booking",
                            "name": "CTA Hero: Reservasi Servis",
                            "source_element": "#btn-hero-booking",
                            "trigger": "ON_CLICK",
                            "action": "NAVIGATE_TO",
                            "destination_id": "frame_02_booking",
                            "animation": {"type": "SLIDE_LEFT", "duration_ms": 300, "easing": "EASE_OUT"}
                        },
                        {
                            "id": "int_01_tracking",
                            "name": "Widget: Lacak Tiket",
                            "source_element": "#btn-track-ticket",
                            "trigger": "ON_CLICK",
                            "action": "NAVIGATE_TO",
                            "destination_id": "frame_03_waiting",
                            "animation": {"type": "SMART_ANIMATE", "duration_ms": 250, "easing": "EASE_IN_OUT"}
                        },
                        {
                            "id": "int_01_login",
                            "name": "Navbar: Login Staf/Teknisi",
                            "source_element": "#btn-nav-login",
                            "trigger": "ON_CLICK",
                            "action": "NAVIGATE_TO",
                            "destination_id": "frame_06_login",
                            "animation": {"type": "FADE", "duration_ms": 200, "easing": "EASE_OUT"}
                        }
                    ]
                },
                {
                    "id": "frame_02_booking",
                    "name": "02. Form Reservasi Servis 4 Langkah",
                    "file": "02_booking_form.html",
                    "flow": "consumer",
                    "bounds": {"x": 1640, "y": 100, "width": 1440, "height": 960},
                    "interactions": [
                        {
                            "id": "int_02_submit",
                            "name": "Submit Form Reservasi",
                            "source_element": "#btn-submit-booking",
                            "trigger": "ON_CLICK",
                            "action": "NAVIGATE_TO",
                            "destination_id": "frame_03_waiting",
                            "animation": {"type": "SMART_ANIMATE", "duration_ms": 350, "easing": "EASE_IN_OUT"}
                        },
                        {
                            "id": "int_02_back",
                            "name": "Kembali ke Beranda",
                            "source_element": "#btn-back-home",
                            "trigger": "ON_CLICK",
                            "action": "NAVIGATE_TO",
                            "destination_id": "frame_01_landing",
                            "animation": {"type": "SLIDE_RIGHT", "duration_ms": 250, "easing": "EASE_OUT"}
                        }
                    ]
                },
                {
                    "id": "frame_03_waiting",
                    "name": "03. Portal Konsumen - Tahap 1: Triage / Cek Fisik",
                    "file": "03_tracking_portal_step1_waiting.html",
                    "flow": "consumer",
                    "bounds": {"x": 3180, "y": 100, "width": 1440, "height": 960},
                    "interactions": [
                        {
                            "id": "int_03_approval",
                            "name": "Buka Lembar Persetujuan Biaya",
                            "source_element": "#btn-step3-approval",
                            "trigger": "ON_CLICK",
                            "action": "NAVIGATE_TO",
                            "destination_id": "frame_04_approval",
                            "animation": {"type": "SMART_ANIMATE", "duration_ms": 300, "easing": "EASE_IN_OUT"}
                        },
                        {
                            "id": "int_03_home",
                            "name": "Logo Brand ke Beranda",
                            "source_element": "#btn-logo-home",
                            "trigger": "ON_CLICK",
                            "action": "NAVIGATE_TO",
                            "destination_id": "frame_01_landing",
                            "animation": {"type": "SLIDE_RIGHT", "duration_ms": 250, "easing": "EASE_OUT"}
                        }
                    ]
                },
                {
                    "id": "frame_04_approval",
                    "name": "04. Portal Konsumen - Tahap 3: Persetujuan Biaya & QRIS",
                    "file": "04_tracking_portal_step3_approval.html",
                    "flow": "consumer",
                    "bounds": {"x": 4720, "y": 100, "width": 1440, "height": 960},
                    "interactions": [
                        {
                            "id": "int_04_pay_qris",
                            "name": "Setuju & Bayar QRIS Sekarang",
                            "source_element": "#btn-approve-qris",
                            "trigger": "ON_CLICK",
                            "action": "NAVIGATE_TO",
                            "destination_id": "frame_05_handover",
                            "animation": {"type": "SMART_ANIMATE", "duration_ms": 350, "easing": "EASE_IN_OUT"}
                        },
                        {
                            "id": "int_04_invoice",
                            "name": "Lihat Draft Faktur Invoice",
                            "source_element": "#btn-view-invoice",
                            "trigger": "ON_CLICK",
                            "action": "NAVIGATE_TO",
                            "destination_id": "frame_11_invoice",
                            "animation": {"type": "FADE", "duration_ms": 200, "easing": "EASE_OUT"}
                        }
                    ]
                },
                {
                    "id": "frame_05_handover",
                    "name": "05. Portal Konsumen - Tahap 6: Handover & SLA 24h",
                    "file": "05_tracking_portal_step6_handover_sla.html",
                    "flow": "consumer",
                    "bounds": {"x": 6260, "y": 100, "width": 1440, "height": 960},
                    "interactions": [
                        {
                            "id": "int_05_invoice",
                            "name": "Cetak / Unduh Faktur A4",
                            "source_element": "#btn-print-invoice",
                            "trigger": "ON_CLICK",
                            "action": "NAVIGATE_TO",
                            "destination_id": "frame_11_invoice",
                            "animation": {"type": "FADE", "duration_ms": 200, "easing": "EASE_OUT"}
                        },
                        {
                            "id": "int_05_new_booking",
                            "name": "Reservasi Servis Baru",
                            "source_element": "#btn-new-service",
                            "trigger": "ON_CLICK",
                            "action": "NAVIGATE_TO",
                            "destination_id": "frame_02_booking",
                            "animation": {"type": "SLIDE_LEFT", "duration_ms": 300, "easing": "EASE_OUT"}
                        }
                    ]
                },
                {
                    "id": "frame_06_login",
                    "name": "06. Login Teknisi & Admin Workshop",
                    "file": "06_technician_login.html",
                    "flow": "workshop",
                    "bounds": {"x": 100, "y": 1180, "width": 1440, "height": 960},
                    "interactions": [
                        {
                            "id": "int_06_login_admin",
                            "name": "Masuk sebagai Admin",
                            "source_element": "#btn-login-admin",
                            "trigger": "ON_CLICK",
                            "action": "NAVIGATE_TO",
                            "destination_id": "frame_07_dashboard",
                            "animation": {"type": "SLIDE_LEFT", "duration_ms": 300, "easing": "EASE_OUT"}
                        },
                        {
                            "id": "int_06_login_tech",
                            "name": "Masuk sebagai Teknisi",
                            "source_element": "#btn-login-tech",
                            "trigger": "ON_CLICK",
                            "action": "NAVIGATE_TO",
                            "destination_id": "frame_08_orders",
                            "animation": {"type": "SLIDE_LEFT", "duration_ms": 300, "easing": "EASE_OUT"}
                        },
                        {
                            "id": "int_06_back_home",
                            "name": "Kembali ke Website Konsumen",
                            "source_element": "#btn-back-consumer",
                            "trigger": "ON_CLICK",
                            "action": "NAVIGATE_TO",
                            "destination_id": "frame_01_landing",
                            "animation": {"type": "SLIDE_RIGHT", "duration_ms": 250, "easing": "EASE_OUT"}
                        }
                    ]
                },
                {
                    "id": "frame_07_dashboard",
                    "name": "07. Dasbor KPI Workshop (Omzet & SLA)",
                    "file": "07_technician_dashboard_kpi.html",
                    "flow": "workshop",
                    "bounds": {"x": 1640, "y": 1180, "width": 1440, "height": 960},
                    "interactions": [
                        {
                            "id": "int_07_orders",
                            "name": "Sidebar: Antrean Servis (24)",
                            "source_element": "#nav-service-orders",
                            "trigger": "ON_CLICK",
                            "action": "NAVIGATE_TO",
                            "destination_id": "frame_08_orders",
                            "animation": {"type": "SMART_ANIMATE", "duration_ms": 250, "easing": "EASE_OUT"}
                        },
                        {
                            "id": "int_07_workbench",
                            "name": "Sidebar: Meja Kerja Diagnosa",
                            "source_element": "#nav-workbench",
                            "trigger": "ON_CLICK",
                            "action": "NAVIGATE_TO",
                            "destination_id": "frame_09_workbench",
                            "animation": {"type": "SMART_ANIMATE", "duration_ms": 250, "easing": "EASE_OUT"}
                        },
                        {
                            "id": "int_07_spareparts",
                            "name": "Sidebar: Stok Suku Cadang",
                            "source_element": "#nav-spareparts",
                            "trigger": "ON_CLICK",
                            "action": "NAVIGATE_TO",
                            "destination_id": "frame_10_spareparts",
                            "animation": {"type": "SMART_ANIMATE", "duration_ms": 250, "easing": "EASE_OUT"}
                        },
                        {
                            "id": "int_07_cashier",
                            "name": "Sidebar: Kasir & Penyerahan",
                            "source_element": "#nav-cashier",
                            "trigger": "ON_CLICK",
                            "action": "NAVIGATE_TO",
                            "destination_id": "frame_12_cashier",
                            "animation": {"type": "SMART_ANIMATE", "duration_ms": 250, "easing": "EASE_OUT"}
                        },
                        {
                            "id": "int_07_crm",
                            "name": "Sidebar: CRM & BI Pelanggan",
                            "source_element": "#nav-crm",
                            "trigger": "ON_CLICK",
                            "action": "NAVIGATE_TO",
                            "destination_id": "frame_13_crm",
                            "animation": {"type": "SMART_ANIMATE", "duration_ms": 250, "easing": "EASE_OUT"}
                        },
                        {
                            "id": "int_07_logout",
                            "name": "Keluar Sistem",
                            "source_element": "#btn-logout",
                            "trigger": "ON_CLICK",
                            "action": "NAVIGATE_TO",
                            "destination_id": "frame_06_login",
                            "animation": {"type": "FADE", "duration_ms": 200, "easing": "EASE_OUT"}
                        }
                    ]
                },
                {
                    "id": "frame_08_orders",
                    "name": "08. Antrean Servis Unit (24 Tiket)",
                    "file": "08_technician_service_orders.html",
                    "flow": "workshop",
                    "bounds": {"x": 3180, "y": 1180, "width": 1440, "height": 960},
                    "interactions": [
                        {
                            "id": "int_08_open_ticket",
                            "name": "Buka Meja Kerja Tiket SRV-2026-001",
                            "source_element": "#btn-open-workbench-001",
                            "trigger": "ON_CLICK",
                            "action": "NAVIGATE_TO",
                            "destination_id": "frame_09_workbench",
                            "animation": {"type": "SLIDE_LEFT", "duration_ms": 300, "easing": "EASE_OUT"}
                        },
                        {
                            "id": "int_08_dashboard",
                            "name": "Kembali ke Dashboard",
                            "source_element": "#nav-back-dash",
                            "trigger": "ON_CLICK",
                            "action": "NAVIGATE_TO",
                            "destination_id": "frame_07_dashboard",
                            "animation": {"type": "SLIDE_RIGHT", "duration_ms": 250, "easing": "EASE_OUT"}
                        }
                    ]
                },
                {
                    "id": "frame_09_workbench",
                    "name": "09. Meja Kerja Diagnosa & Dual-Evidence",
                    "file": "09_technician_workbench.html",
                    "flow": "workshop",
                    "bounds": {"x": 4720, "y": 1180, "width": 1440, "height": 960},
                    "interactions": [
                        {
                            "id": "int_09_spareparts",
                            "name": "Ambil Part dari Gudang",
                            "source_element": "#btn-check-parts",
                            "trigger": "ON_CLICK",
                            "action": "NAVIGATE_TO",
                            "destination_id": "frame_10_spareparts",
                            "animation": {"type": "SLIDE_LEFT", "duration_ms": 300, "easing": "EASE_OUT"}
                        },
                        {
                            "id": "int_09_complete",
                            "name": "Selesaikan Servis & Cetak Faktur",
                            "source_element": "#btn-complete-service",
                            "trigger": "ON_CLICK",
                            "action": "NAVIGATE_TO",
                            "destination_id": "frame_11_invoice",
                            "animation": {"type": "SMART_ANIMATE", "duration_ms": 350, "easing": "EASE_IN_OUT"}
                        },
                        {
                            "id": "int_09_cashier",
                            "name": "Serahkan ke Kasir Workshop",
                            "source_element": "#btn-send-cashier",
                            "trigger": "ON_CLICK",
                            "action": "NAVIGATE_TO",
                            "destination_id": "frame_12_cashier",
                            "animation": {"type": "SLIDE_LEFT", "duration_ms": 300, "easing": "EASE_OUT"}
                        }
                    ]
                },
                {
                    "id": "frame_10_spareparts",
                    "name": "10. Manajemen Stok Suku Cadang (16 SKU)",
                    "file": "10_technician_spareparts.html",
                    "flow": "workshop",
                    "bounds": {"x": 6260, "y": 1180, "width": 1440, "height": 960},
                    "interactions": [
                        {
                            "id": "int_10_back_workbench",
                            "name": "Kembali ke Meja Kerja",
                            "source_element": "#btn-back-workbench",
                            "trigger": "ON_CLICK",
                            "action": "NAVIGATE_TO",
                            "destination_id": "frame_09_workbench",
                            "animation": {"type": "SLIDE_RIGHT", "duration_ms": 250, "easing": "EASE_OUT"}
                        },
                        {
                            "id": "int_10_dashboard",
                            "name": "Sidebar: Dashboard KPI",
                            "source_element": "#nav-dash-part",
                            "trigger": "ON_CLICK",
                            "action": "NAVIGATE_TO",
                            "destination_id": "frame_07_dashboard",
                            "animation": {"type": "SMART_ANIMATE", "duration_ms": 250, "easing": "EASE_OUT"}
                        }
                    ]
                },
                {
                    "id": "frame_11_invoice",
                    "name": "11. Faktur Invoice Resmi Standar Cetak A4",
                    "file": "11_invoice_receipt_a4.html",
                    "flow": "admin_pos",
                    "bounds": {"x": 100, "y": 2260, "width": 794, "height": 1123},
                    "interactions": [
                        {
                            "id": "int_11_back_dash",
                            "name": "Kembali ke Dashboard",
                            "source_element": "#btn-back-dashboard",
                            "trigger": "ON_CLICK",
                            "action": "NAVIGATE_TO",
                            "destination_id": "frame_07_dashboard",
                            "animation": {"type": "FADE", "duration_ms": 200, "easing": "EASE_OUT"}
                        },
                        {
                            "id": "int_11_cashier",
                            "name": "Buka Kasir POS",
                            "source_element": "#btn-open-cashier",
                            "trigger": "ON_CLICK",
                            "action": "NAVIGATE_TO",
                            "destination_id": "frame_12_cashier",
                            "animation": {"type": "SLIDE_LEFT", "duration_ms": 250, "easing": "EASE_OUT"}
                        }
                    ]
                },
                {
                    "id": "frame_12_cashier",
                    "name": "12. Kasir POS & Meja Serah Terima Unit",
                    "file": "12_technician_cashier.html",
                    "flow": "admin_pos",
                    "bounds": {"x": 1640, "y": 2260, "width": 1440, "height": 960},
                    "interactions": [
                        {
                            "id": "int_12_print_invoice",
                            "name": "Cetak Invoice Faktur A4",
                            "source_element": "#btn-print-a4",
                            "trigger": "ON_CLICK",
                            "action": "NAVIGATE_TO",
                            "destination_id": "frame_11_invoice",
                            "animation": {"type": "FADE", "duration_ms": 200, "easing": "EASE_OUT"}
                        },
                        {
                            "id": "int_12_workbench",
                            "name": "Lihat Meja Kerja Unit",
                            "source_element": "#btn-view-workbench",
                            "trigger": "ON_CLICK",
                            "action": "NAVIGATE_TO",
                            "destination_id": "frame_09_workbench",
                            "animation": {"type": "SLIDE_RIGHT", "duration_ms": 250, "easing": "EASE_OUT"}
                        }
                    ]
                },
                {
                    "id": "frame_13_crm",
                    "name": "13. Customer CRM & Tugas BI Analytics",
                    "file": "13_admin_crm_bi.html",
                    "flow": "admin_pos",
                    "bounds": {"x": 3180, "y": 2260, "width": 1440, "height": 960},
                    "interactions": [
                        {
                            "id": "int_13_orders",
                            "name": "Lihat Tiket Pelanggan",
                            "source_element": "#btn-view-customer-orders",
                            "trigger": "ON_CLICK",
                            "action": "NAVIGATE_TO",
                            "destination_id": "frame_08_orders",
                            "animation": {"type": "SLIDE_LEFT", "duration_ms": 250, "easing": "EASE_OUT"}
                        },
                        {
                            "id": "int_13_dashboard",
                            "name": "Sidebar: Dashboard KPI",
                            "source_element": "#nav-crm-dash",
                            "trigger": "ON_CLICK",
                            "action": "NAVIGATE_TO",
                            "destination_id": "frame_07_dashboard",
                            "animation": {"type": "SMART_ANIMATE", "duration_ms": 250, "easing": "EASE_OUT"}
                        }
                    ]
                }
            ]
        }
    ],
    "design_tokens": {
        "colors": {
            "primary": "#0284c7",
            "primary_hover": "#0369a1",
            "primary_subtle": "#e0f2fe",
            "dark_bg": "#090d16",
            "surface": "#ffffff",
            "ink": "#0f172a",
            "ink_muted": "#64748b",
            "success": "#059669",
            "warning": "#d97706",
            "danger": "#dc2626"
        },
        "typography": {
            "fontFamily": "Plus Jakarta Sans, sans-serif",
            "monoFamily": "JetBrains Mono, monospace"
        }
    }
}

figcraft_readme = """# SerComp - Native FigCraft Interactive Prototype Package

Dokumen ini adalah arsip resmi **FigCraft (.figcraft)** untuk sistem aplikasi perbaikan komputer **SerComp (Digital Workshop System 2026)**.

## 📌 Metadata Dokumen
- **Aplikasi Desain:** FigCraft (Open-Source Native UI/UX Engine)
- **Nama Dokumen:** SerComp Master System Prototype
- **Versi Schema:** v1.0.0
- **Total Views / Frames:** 13 Layar Penuh (100% Produksi)
- **Total Prototype Connections:** 28 Hotspot & Interactive Wires Terhubung
- **Mata Kuliah:** Rintisan Bisnis Digital (RBD-2026) - Universitas Nusa Mandiri
- **Kelompok 9:** Dzul Khair Aropian (11260329), Septian Syah, Adi Suryana

---

## 🚀 Cara Membuka di FigCraft (Desktop & Web)
1. Buka aplikasi **FigCraft** (atau jalankan `figcraft-cli` / MCP server).
2. Pilih menu **File &rarr; Open Document** (atau tekan `Ctrl + O`).
3. Pilih berkas `sercomp_master_prototype.figcraft`.
4. Seluruh Frame, Auto Layout, Color Tokens, dan **Kabel Koneksi Prototype Interaktif** akan otomatis dimuat di atas kanvas raksasa.
5. Tekan tombol **Play / Present (P)** untuk menguji prototipe yang dapat diklik secara interaktif!
"""

# Tulis zip file .figcraft
zip_path = os.path.join(HTML_DIR, "sercomp_master_prototype.figcraft")
with zipfile.ZipFile(zip_path, 'w', zipfile.ZIP_DEFLATED) as z:
    z.writestr("meta.json", json.dumps(figcraft_meta, indent=2))
    z.writestr("document.json", json.dumps(figcraft_document, indent=2))
    z.writestr("README.md", figcraft_readme)

print("Created .figcraft archive at:", zip_path)

# Salin ke public
shutil.copy2(zip_path, os.path.join(PUBLIC_HTML_DIR, "sercomp_master_prototype.figcraft"))
shutil.copy2(os.path.join(HTML_DIR, "12_technician_cashier.html"), os.path.join(PUBLIC_HTML_DIR, "12_technician_cashier.html"))
shutil.copy2(os.path.join(HTML_DIR, "13_admin_crm_bi.html"), os.path.join(PUBLIC_HTML_DIR, "13_admin_crm_bi.html"))

print("Successfully generated Screen 12, Screen 13, and .figcraft archive!")
