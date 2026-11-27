<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Riwayat Transaksi #{{ $ticket?->ticket_no ?? '—' }} - SerComp</title>

  <!-- Bootstrap 5.3 CSS & Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

  <!-- Font Plus Jakarta Sans -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600;700&display=swap" rel="stylesheet">

  <!-- SerComp Theme -->
  <link rel="stylesheet" href="{{ asset('css/sercomp-theme.css') }}">

  <style>
    :root {
      --trx-border: #e2e8f0;
      --trx-bg-subtle: #f8fafc;
      --trx-text-main: #0f172a;
      --trx-text-muted: #64748b;
    }

    body {
      background-color: #f1f5f9;
      font-family: 'Plus Jakarta Sans', sans-serif;
      color: var(--trx-text-main);
      -webkit-font-smoothing: antialiased;
    }

    .font-mono {
      font-family: 'JetBrains Mono', SFMono-Regular, Menlo, Monaco, Consolas, monospace !important;
    }

    /* Main document sheet */
    .trx-sheet {
      max-width: 900px;
      margin: 32px auto 60px auto;
      background: #ffffff;
      border: 1px solid var(--trx-border);
      border-radius: 16px;
      box-shadow: 0 10px 30px -5px rgba(15, 23, 42, 0.08), 0 0 1px rgba(15, 23, 42, 0.1);
      padding: 48px;
      position: relative;
      overflow: hidden;
    }

    /* Brand accent bar */
    .trx-sheet::before {
      content: "";
      position: absolute;
      top: 0; left: 0; right: 0;
      height: 4px;
      background: linear-gradient(90deg, var(--sc-brand) 0%, #38bdf8 100%);
    }

    /* Section cards */
    .trx-section {
      border: 1px solid var(--trx-border);
      border-radius: 12px;
      overflow: hidden;
      margin-bottom: 24px;
    }

    .trx-section-header {
      background: var(--trx-bg-subtle);
      border-bottom: 1px solid var(--trx-border);
      padding: 14px 20px;
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .trx-section-header h6 {
      margin: 0;
      font-weight: 700;
      font-size: 13px;
      text-transform: uppercase;
      letter-spacing: 0.05em;
      color: #475569;
    }

    /* Tables */
    .trx-table {
      width: 100%;
      border-collapse: collapse;
      margin: 0;
    }

    .trx-table thead th {
      background: var(--trx-bg-subtle);
      color: #475569;
      font-weight: 700;
      font-size: 11px;
      text-transform: uppercase;
      letter-spacing: 0.05em;
      border-bottom: 2px solid var(--trx-border);
      padding: 12px 16px;
    }

    .trx-table tbody td {
      padding: 15px 16px;
      border-bottom: 1px solid var(--trx-border);
      vertical-align: middle;
      font-size: 14px;
    }

    .trx-table tbody tr:last-child td {
      border-bottom: none;
    }

    .trx-table tfoot td {
      padding: 13px 16px;
      font-weight: 700;
      font-size: 14px;
      border-top: 2px solid var(--trx-border);
      background: var(--trx-bg-subtle);
    }

    /* Bento summary cards */
    .bento-summary {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
      gap: 16px;
      margin-bottom: 24px;
    }

    .bento-card {
      background: var(--trx-bg-subtle);
      border: 1px solid var(--trx-border);
      border-radius: 12px;
      padding: 18px 20px;
    }

    .bento-card .bento-label {
      font-size: 11px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.06em;
      color: var(--trx-text-muted);
      margin-bottom: 6px;
    }

    .bento-card .bento-value {
      font-size: 18px;
      font-weight: 800;
      letter-spacing: -0.02em;
      color: var(--trx-text-main);
      line-height: 1.1;
    }

    .bento-card.bento-primary {
      background: #eff6ff;
      border-color: #bfdbfe;
    }

    .bento-card.bento-primary .bento-value {
      color: #1d4ed8;
    }

    .bento-card.bento-success {
      background: #f0fdf4;
      border-color: #bbf7d0;
    }

    .bento-card.bento-success .bento-value {
      color: #15803d;
    }

    .bento-card.bento-warning {
      background: #fffbeb;
      border-color: #fde68a;
    }

    .bento-card.bento-warning .bento-value {
      color: #b45309;
    }

    /* Status badges */
    .badge-settled {
      display: inline-flex; align-items: center; gap: 5px;
      background: #ecfdf5; color: #065f46;
      border: 1.5px solid #a7f3d0;
      padding: 4px 12px; border-radius: 9999px;
      font-weight: 700; font-size: 11px;
      text-transform: uppercase; letter-spacing: 0.04em;
    }

    .badge-pending {
      display: inline-flex; align-items: center; gap: 5px;
      background: #fffbeb; color: #92400e;
      border: 1.5px solid #fde68a;
      padding: 4px 12px; border-radius: 9999px;
      font-weight: 700; font-size: 11px;
      text-transform: uppercase; letter-spacing: 0.04em;
    }

    .badge-dp {
      display: inline-flex; align-items: center; gap: 5px;
      background: #eff6ff; color: #1e40af;
      border: 1.5px solid #bfdbfe;
      padding: 4px 12px; border-radius: 9999px;
      font-weight: 700; font-size: 11px;
      text-transform: uppercase; letter-spacing: 0.04em;
    }

    /* Sparepart warranty chip */
    .warranty-chip {
      display: inline-flex; align-items: center; gap: 4px;
      background: #eff6ff; color: #1d4ed8;
      border: 1px solid #bfdbfe;
      border-radius: 9999px;
      padding: 2px 10px;
      font-size: 11px; font-weight: 700;
    }

    /* e-Warranty card */
    .warranty-card {
      background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 50%, #0f172a 100%);
      border-radius: 16px;
      padding: 32px;
      color: #fff;
      position: relative;
      overflow: hidden;
    }

    .warranty-card::before {
      content: "";
      position: absolute;
      inset: 0;
      background-image: radial-gradient(circle at 20% 50%, rgba(56, 189, 248, 0.08) 0%, transparent 60%),
                        radial-gradient(circle at 80% 20%, rgba(99, 102, 241, 0.08) 0%, transparent 50%);
    }

    .warranty-code-display {
      font-family: 'JetBrains Mono', monospace;
      font-size: 22px;
      font-weight: 700;
      letter-spacing: 0.08em;
      color: #38bdf8;
    }

    /* Print */
    @media print {
      body { background: #fff !important; }
      .no-print { display: none !important; }
      .trx-sheet {
        margin: 0 !important;
        padding: 24px 30px !important;
        border: none !important;
        box-shadow: none !important;
        border-radius: 0 !important;
        max-width: 100% !important;
      }
      .trx-sheet::before { display: none; }
      .warranty-card { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
    }
  </style>
</head>
<body>

  <!-- Top Action Bar -->
  <div class="container no-print mt-4 mb-2" style="max-width: 900px;">
    <div class="d-flex flex-wrap justify-content-between align-items-center bg-white px-4 py-3 rounded-4 border shadow-sm gap-3">
      <div class="d-flex align-items-center gap-2">
        @if($ticket)
          <a href="{{ url('/user-panel?ticket='.$ticket->ticket_no) }}"
             class="btn btn-outline-secondary btn-sm fw-semibold d-inline-flex align-items-center gap-1 px-3">
            <i class="bi bi-arrow-left"></i>
            <span>Kembali ke Tracking</span>
          </a>
        @else
          <a href="{{ url('/user-panel') }}"
             class="btn btn-outline-secondary btn-sm fw-semibold d-inline-flex align-items-center gap-1 px-3">
            <i class="bi bi-arrow-left"></i>
            <span>Kembali ke Portal</span>
          </a>
        @endif
        <a href="{{ $ticket ? url('/invoice?ticket='.$ticket->ticket_no) : '#' }}"
           class="btn btn-outline-primary btn-sm fw-semibold d-inline-flex align-items-center gap-1 px-3">
          <i class="bi bi-receipt"></i>
          <span>Lihat Invoice Resmi</span>
        </a>
      </div>
      <div class="d-flex align-items-center gap-2">
        <button onclick="window.print()"
                class="btn btn-primary btn-sm fw-semibold d-inline-flex align-items-center gap-2 px-3 shadow-sm">
          <i class="bi bi-printer-fill"></i>
          <span>Cetak / Unduh PDF</span>
        </button>
      </div>
    </div>
  </div>

  <!-- TRANSACTION SHEET -->
  <main class="trx-sheet">

    <!-- Header: Brand & Document Meta -->
    <div class="row align-items-start justify-content-between g-4 pb-4 mb-4 border-bottom">
      <div class="col-sm-7">
        <div class="d-flex align-items-center gap-3 mb-2">
          <div class="brand-box" style="width: 44px; height: 44px; font-size: 1.25rem;">SC</div>
          <div>
            <h3 class="fw-bold mb-0 text-dark" style="letter-spacing: -0.03em;">
              Ser<span class="text-primary">Comp</span>
            </h3>
            <span class="text-secondary small fw-bold text-uppercase" style="font-size: 10px; letter-spacing: 0.05em;">
              PT SerComp Digital Solusindo
            </span>
          </div>
        </div>
        <p class="text-secondary small mb-0 lh-base" style="max-width: 420px; font-size: 12px;">
          Sentra Hardware &amp; Workshop Reparasi Laptop &bull; Jakarta Barat<br>
          WhatsApp: <span class="fw-semibold text-dark">0812-9876-5432</span> &bull; Surel: <span class="fw-semibold text-dark">billing@sercomp.id</span>
        </p>
      </div>

      <div class="col-sm-5 text-sm-end">
        <div class="d-inline-block text-start text-sm-end">
          <div class="mb-1" style="font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.08em; color: #64748b;">
            Riwayat Transaksi &amp; Pembayaran
          </div>
          <h4 class="fw-bold text-primary font-mono mb-1" style="letter-spacing: -0.02em;">
            {{ $ticket?->ticket_no ?? '—' }}
          </h4>
          <div class="text-secondary small" style="font-size: 12px;">
            Invoice:
            <strong class="text-dark font-mono">
              {{ $ticket?->invoice?->invoice_no ?? '—' }}
            </strong>
          </div>
          <div class="text-secondary small mt-1" style="font-size: 12px;">
            Pelanggan: <strong class="text-dark">{{ $ticket?->customer?->name ?? '—' }}</strong>
          </div>
        </div>
      </div>
    </div>

    @if(! $ticket)
      <!-- No ticket found state -->
      <div class="text-center py-5">
        <div style="font-size: 3rem; margin-bottom: 16px;">🔍</div>
        <h5 class="fw-bold text-dark mb-2">Tiket Tidak Ditemukan</h5>
        <p class="text-secondary small">Gunakan parameter <code>?ticket=SC-XXXX-XXXX</code> pada URL untuk melihat riwayat transaksi.</p>
        <a href="{{ url('/user-panel') }}" class="btn btn-primary btn-sm mt-2">Cek Status Tiket</a>
      </div>
    @else

      {{-- ── 1. BENTO SUMMARY ── --}}
      @php
        $invoice   = $ticket->invoice;
        $payments  = $invoice?->payments ?? collect();
        $warranty  = $invoice?->warranty;
        $totalBill = (float) ($invoice?->amount_total ?? 0);
        $totalPaid = (float) ($invoice?->total_paid ?? $payments->sum('amount'));
        $outstanding = max(0, $totalBill - $totalPaid);
        $payStatus = $invoice?->payment_status ?? 'Unpaid';
      @endphp

      <div class="bento-summary">
        <div class="bento-card">
          <div class="bento-label"><i class="bi bi-receipt me-1"></i>Total Tagihan</div>
          <div class="bento-value">Rp {{ number_format($totalBill, 0, ',', '.') }}</div>
        </div>
        <div class="bento-card bento-success">
          <div class="bento-label"><i class="bi bi-check-circle me-1"></i>Sudah Dibayar</div>
          <div class="bento-value">Rp {{ number_format($totalPaid, 0, ',', '.') }}</div>
        </div>
        @if($outstanding > 0)
          <div class="bento-card bento-warning">
            <div class="bento-label"><i class="bi bi-clock me-1"></i>Sisa Tagihan</div>
            <div class="bento-value">Rp {{ number_format($outstanding, 0, ',', '.') }}</div>
          </div>
        @endif
        <div class="bento-card bento-primary">
          <div class="bento-label"><i class="bi bi-layers me-1"></i>Jumlah Transaksi</div>
          <div class="bento-value">{{ $payments->count() }}x</div>
        </div>
        <div class="bento-card">
          <div class="bento-label"><i class="bi bi-shield-check me-1"></i>Status Pembayaran</div>
          <div class="bento-value" style="font-size: 15px;">
            @if($payStatus === 'Paid')
              <span class="badge-settled"><i class="bi bi-check-circle-fill"></i> LUNAS</span>
            @elseif($payStatus === 'Partial')
              <span class="badge-dp"><i class="bi bi-hourglass-split"></i> SEBAGIAN</span>
            @else
              <span class="badge-pending"><i class="bi bi-clock"></i> BELUM BAYAR</span>
            @endif
          </div>
        </div>
      </div>

      {{-- ── 2. RIWAYAT PEMBAYARAN ── --}}
      <div class="trx-section">
        <div class="trx-section-header">
          <i class="bi bi-clock-history text-primary"></i>
          <h6>Riwayat Pembayaran</h6>
          <span class="ms-auto badge bg-primary-subtle text-primary fw-bold" style="font-size: 11px;">
            {{ $payments->count() }} Transaksi
          </span>
        </div>
        @if($payments->isEmpty())
          <div class="p-4 text-center text-secondary">
            <i class="bi bi-inbox fs-4 d-block mb-2"></i>
            Belum ada riwayat pembayaran untuk tiket ini.
          </div>
        @else
          <div class="table-responsive">
            <table class="trx-table">
              <thead>
                <tr>
                  <th>No</th>
                  <th>Tanggal &amp; Jam</th>
                  <th>No. Referensi / RRN</th>
                  <th>Skema Bayar</th>
                  <th>Metode Pembayaran</th>
                  <th class="text-end">Jumlah Bayar</th>
                  <th class="text-center">Status</th>
                </tr>
              </thead>
              <tbody>
                @foreach($payments as $i => $pay)
                  <tr>
                    <td class="text-secondary" style="font-size: 13px;">{{ $i + 1 }}</td>
                    <td>
                      <div class="fw-semibold" style="font-size: 13px;">
                        {{ \Carbon\Carbon::parse($pay->paid_at)->locale('id')->isoFormat('D MMM YYYY') }}
                      </div>
                      <div class="text-secondary" style="font-size: 11px;">
                        {{ \Carbon\Carbon::parse($pay->paid_at)->format('H:i') }} WIB
                      </div>
                    </td>
                    <td>
                      <span class="font-mono fw-bold" style="font-size: 13px; color: #0f172a;">
                        {{ $pay->payment_reference }}
                      </span>
                    </td>
                    <td>
                      @php
                        $skema = match(strtoupper($pay->payment_type ?? '')) {
                          'DP'         => ['label' => 'DP (50%)',    'cls' => 'badge-dp'],
                          'PELUNASAN'  => ['label' => 'Pelunasan',   'cls' => 'badge-settled'],
                          default      => ['label' => 'Lunas Penuh', 'cls' => 'badge-settled'],
                        };
                      @endphp
                      <span class="{{ $skema['cls'] }}">{{ $skema['label'] }}</span>
                    </td>
                    <td>
                      <div class="fw-semibold" style="font-size: 13px;">{{ $pay->payment_method ?? '—' }}</div>
                    </td>
                    <td class="text-end">
                      <span class="fw-bold font-mono" style="font-size: 14px;">
                        Rp {{ number_format((float)$pay->amount, 0, ',', '.') }}
                      </span>
                    </td>
                    <td class="text-center">
                      @if(strtolower($pay->status ?? '') === 'success')
                        <span class="badge-settled"><i class="bi bi-patch-check-fill"></i> SETTLED</span>
                      @else
                        <span class="badge-pending"><i class="bi bi-clock"></i> {{ strtoupper($pay->status ?? 'PENDING') }}</span>
                      @endif
                    </td>
                  </tr>
                @endforeach
              </tbody>
              <tfoot>
                <tr>
                  <td colspan="5" class="text-end text-secondary" style="font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.04em;">
                    Total Pembayaran Diterima
                  </td>
                  <td class="text-end font-mono" style="color: #15803d;">
                    Rp {{ number_format($totalPaid, 0, ',', '.') }}
                  </td>
                  <td></td>
                </tr>
                @if($outstanding > 0)
                  <tr>
                    <td colspan="5" class="text-end text-secondary" style="font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.04em;">
                      Sisa Tagihan (Outstanding)
                    </td>
                    <td class="text-end font-mono" style="color: #b45309;">
                      Rp {{ number_format($outstanding, 0, ',', '.') }}
                    </td>
                    <td></td>
                  </tr>
                @endif
              </tfoot>
            </table>
          </div>
        @endif
      </div>

      {{-- ── 3. RINCIAN SUKU CADANG ── --}}
      @if($ticket->items->isNotEmpty())
        <div class="trx-section">
          <div class="trx-section-header">
            <i class="bi bi-cpu text-primary"></i>
            <h6>Rincian Suku Cadang yang Digunakan</h6>
          </div>
          <div class="table-responsive">
            <table class="trx-table">
              <thead>
                <tr>
                  <th>No</th>
                  <th>Nama Suku Cadang</th>
                  <th>Kode SKU</th>
                  <th class="text-center">Qty</th>
                  <th>Garansi</th>
                  <th class="text-end">Harga Satuan</th>
                  <th class="text-end">Subtotal</th>
                </tr>
              </thead>
              <tbody>
                @foreach($ticket->items as $idx => $item)
                  <tr>
                    <td class="text-secondary" style="font-size: 13px;">{{ $idx + 1 }}</td>
                    <td>
                      <div class="fw-semibold" style="font-size: 14px;">{{ $item->item_name }}</div>
                      @if($item->sparepart?->brand)
                        <div class="text-secondary" style="font-size: 11px;">{{ $item->sparepart->brand }}</div>
                      @endif
                    </td>
                    <td>
                      <span class="font-mono text-primary fw-bold" style="font-size: 12px;">
                        {{ $item->sparepart?->part_code ?? $item->sparepart?->sku_code ?? '—' }}
                      </span>
                    </td>
                    <td class="text-center fw-bold">{{ $item->quantity }}</td>
                    <td>
                      <span class="warranty-chip">
                        <i class="bi bi-shield-fill-check"></i> 90 Hari
                      </span>
                    </td>
                    <td class="text-end font-mono" style="font-size: 13px;">
                      Rp {{ number_format((float)$item->unit_price, 0, ',', '.') }}
                    </td>
                    <td class="text-end font-mono fw-bold" style="font-size: 14px;">
                      Rp {{ number_format((float)$item->subtotal, 0, ',', '.') }}
                    </td>
                  </tr>
                @endforeach
              </tbody>
              <tfoot>
                <tr>
                  <td colspan="6" class="text-end text-secondary" style="font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.04em;">
                    Total Komponen
                  </td>
                  <td class="text-end font-mono" style="color: #0f172a;">
                    Rp {{ number_format($ticket->items->sum('subtotal'), 0, ',', '.') }}
                  </td>
                </tr>
              </tfoot>
            </table>
          </div>
        </div>
      @endif

      {{-- ── 4. SERTIFIKAT e-WARRANTY ── --}}
      @if($warranty)
        <div class="warranty-card mt-2 no-print">
          <div style="position: relative; z-index: 1;">
            <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
              <div>
                <div class="mb-1" style="font-size: 10px; font-weight: 800; letter-spacing: 0.15em; text-transform: uppercase; color: #94a3b8;">
                  SerComp &bull; Sertifikat Digital Garansi
                </div>
                <h5 class="fw-bold mb-0" style="font-size: 20px; letter-spacing: -0.02em; color: #fff;">
                  e-Warranty <span style="color: #38bdf8;">90 Hari Kalender</span>
                </h5>
              </div>
              <div class="text-end">
                <div style="font-size: 10px; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase; color: #94a3b8; margin-bottom: 4px;">
                  Status Garansi
                </div>
                @if(strtolower($warranty->warranty_status ?? '') === 'active')
                  <span style="display: inline-flex; align-items: center; gap: 6px; background: #064e3b; color: #6ee7b7; border: 1.5px solid #065f46; padding: 5px 14px; border-radius: 9999px; font-weight: 800; font-size: 12px; letter-spacing: 0.06em; text-transform: uppercase;">
                    <i class="bi bi-shield-fill-check"></i> AKTIF
                  </span>
                @else
                  <span style="display: inline-flex; align-items: center; gap: 6px; background: #450a0a; color: #fca5a5; border: 1.5px solid #7f1d1d; padding: 5px 14px; border-radius: 9999px; font-weight: 800; font-size: 12px; letter-spacing: 0.06em; text-transform: uppercase;">
                    <i class="bi bi-shield-x"></i> KADALUARSA
                  </span>
                @endif
              </div>
            </div>

            <div class="row g-3 mb-4">
              <div class="col-sm-6 col-lg-3">
                <div style="font-size: 10px; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase; color: #64748b; margin-bottom: 4px;">Kode Garansi Digital</div>
                <div class="warranty-code-display">{{ $warranty->warranty_code }}</div>
              </div>
              <div class="col-sm-6 col-lg-3">
                <div style="font-size: 10px; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase; color: #64748b; margin-bottom: 4px;">Tanggal Mulai</div>
                <div style="font-size: 15px; font-weight: 700; color: #e2e8f0;">
                  {{ \Carbon\Carbon::parse($warranty->starts_at)->locale('id')->isoFormat('D MMM YYYY') }}
                </div>
              </div>
              <div class="col-sm-6 col-lg-3">
                <div style="font-size: 10px; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase; color: #64748b; margin-bottom: 4px;">Berlaku Hingga</div>
                <div style="font-size: 15px; font-weight: 700; color: #38bdf8;">
                  {{ \Carbon\Carbon::parse($warranty->expires_at)->locale('id')->isoFormat('D MMM YYYY') }}
                </div>
              </div>
              <div class="col-sm-6 col-lg-3">
                <div style="font-size: 10px; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase; color: #64748b; margin-bottom: 4px;">Durasi</div>
                <div style="font-size: 15px; font-weight: 700; color: #e2e8f0;">
                  {{ $warranty->warranty_duration_days ?? 90 }} Hari Kalender
                </div>
              </div>
            </div>

            <div class="row g-2" style="font-size: 11px; color: #94a3b8; border-top: 1px solid rgba(255,255,255,0.08); padding-top: 16px;">
              <div class="col-sm-6">
                <i class="bi bi-clock-history me-1" style="color: #38bdf8;"></i>
                SLA Respon: <strong style="color: #cbd5e1;">Maks. 24 Jam Kerja</strong>
              </div>
              <div class="col-sm-6">
                <i class="bi bi-shield-shaded me-1" style="color: #38bdf8;"></i>
                Klaim via WhatsApp &bull; Tanpa kertas, 100% digital
              </div>
              <div class="col-sm-6 mt-1">
                <i class="bi bi-tools me-1" style="color: #38bdf8;"></i>
                Mencakup: Komponen &amp; Jasa yang tertera di invoice
              </div>
              <div class="col-sm-6 mt-1">
                <i class="bi bi-x-circle me-1" style="color: #64748b;"></i>
                Tidak berlaku untuk: Kerusakan fisik, cairan, atau kelalaian
              </div>
            </div>
          </div>
        </div>

        {{-- Print-friendly warranty block --}}
        <div class="d-none d-print-block mt-3 p-3 border rounded" style="border-color: #e2e8f0 !important;">
          <div class="d-flex justify-content-between align-items-start">
            <div>
              <div style="font-size: 10px; font-weight: 800; letter-spacing: 0.1em; text-transform: uppercase; color: #64748b;">Sertifikat e-Warranty 90 Hari</div>
              <div class="font-mono fw-bold" style="font-size: 18px; color: #0f172a;">{{ $warranty->warranty_code }}</div>
              <div style="font-size: 12px; color: #475569;">
                {{ \Carbon\Carbon::parse($warranty->starts_at)->format('d/m/Y') }} —
                {{ \Carbon\Carbon::parse($warranty->expires_at)->format('d/m/Y') }}
              </div>
            </div>
            <div class="text-end">
              <div style="font-size: 10px; font-weight: 700; text-transform: uppercase; color: #64748b;">Status</div>
              <div class="fw-bold" style="font-size: 13px; color: #15803d;">
                {{ strtoupper($warranty->warranty_status ?? 'ACTIVE') }}
              </div>
            </div>
          </div>
        </div>
      @endif

      {{-- ── 5. CATATAN / NOTES ── --}}
      @if($payments->isNotEmpty() && $payments->last()->notes)
        <div class="mt-3 p-3 rounded-3" style="background: #f8fafc; border: 1px solid #e2e8f0;">
          <div class="text-secondary" style="font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.06em; margin-bottom: 4px;">
            <i class="bi bi-info-circle me-1"></i>Catatan Pembayaran Terakhir
          </div>
          <div style="font-size: 13px; color: #334155;">{{ $payments->last()->notes }}</div>
        </div>
      @endif

    @endif

    <!-- Footer -->
    <div class="mt-5 pt-4 border-top d-flex flex-wrap justify-content-between align-items-center gap-3">
      <div style="font-size: 11px; color: #94a3b8;">
        Dicetak oleh sistem <strong style="color: #64748b;">SerComp Digital Solusindo</strong>
        &bull; {{ now()->locale('id')->isoFormat('D MMMM YYYY, HH:mm') }} WIB
      </div>
      <div style="font-size: 11px; color: #94a3b8;">
        Dokumen ini sah tanpa tanda tangan &bull; sercomp.id
      </div>
    </div>

  </main>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
