@extends('layouts.admin')

@section('title', 'Dashboard KPI Workshop - SerComp')
@section('page-title', 'Dashboard KPI & Ringkasan Workshop')
@section('page-subtitle', 'Monitoring indikator performa perbaikan, kepatuhan SLA 1x24 jam, dan omzet bengkel.')

@section('page-actions')
<a href="{{ route('admin.export.bi') }}" class="btn btn-outline-success btn-sm fw-semibold shadow-sm d-flex align-items-center gap-1">
  <i class="bi bi-file-earmark-spreadsheet" aria-hidden="true"></i> Ekspor CSV (BI)
</a>
<a href="{{ route('admin.servis.list') }}" class="btn btn-primary btn-sm fw-semibold shadow-sm d-flex align-items-center gap-1">
  <i class="bi bi-list-check" aria-hidden="true"></i> Kelola Antrean Servis
</a>
@endsection

@section('content')
@if(!empty($waitingNego) && $waitingNego > 0)
<div class="callout callout-warning bg-white shadow-sm mb-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
  <div class="d-flex align-items-center gap-3">
    <span class="badge text-bg-warning p-2 rounded-circle fs-5"><i class="bi bi-chat-quote-fill"></i></span>
    <div>
      <strong class="d-block text-dark">Perhatian Admin: {{ $waitingNego }} Pelanggan Mengajukan Negosiasi Biaya!</strong>
      <span class="small text-secondary">Pelanggan meminta penyesuaian biaya jasa &amp; suku cadang. Tinjau lembar estimasi untuk memberikan respon/diskon.</span>
    </div>
  </div>
  <a href="{{ route('admin.meja-kerja') }}" class="btn btn-warning btn-sm fw-bold px-3 py-2 text-nowrap">
    <i class="bi bi-arrow-right-circle me-1"></i> Tinjau Permintaan Nego
  </a>
</div>
@endif

<!-- CRM & BI METRICS SUMMARY INFO-BOX -->
<div class="card card-outline card-info shadow-sm mb-4">
  <div class="card-body d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
    <div class="d-flex align-items-center gap-3">
      <div class="info-box-icon text-bg-info rounded-3 p-3 d-flex align-items-center justify-content-center">
        <i class="bi bi-pie-chart-fill fs-4"></i>
      </div>
      <div>
        <h6 class="fw-bold text-dark mb-0">Database &amp; Analisis Pelanggan CRM</h6>
        <span class="text-muted small">Segmentasi loyalitas pelanggan: pelanggan setia, aktif, dan prospek baru</span>
      </div>
    </div>
    <div class="d-flex flex-wrap align-items-center gap-2">
      <span class="badge text-bg-success px-3 py-2 rounded-pill font-monospace fw-bold">
        <i class="bi bi-star-fill me-1"></i> Setia: {{ $countSetia ?? 0 }}
      </span>
      <span class="badge text-bg-primary px-3 py-2 rounded-pill font-monospace fw-bold">
        <i class="bi bi-lightning-fill me-1"></i> Aktif: {{ $countAktif ?? 0 }}
      </span>
      <span class="badge text-bg-warning px-3 py-2 rounded-pill font-monospace fw-bold">
        <i class="bi bi-chat-dots-fill me-1"></i> Prospek: {{ $countTanyaTanya ?? 0 }}
      </span>
      <a href="{{ route('admin.crm') }}" class="btn btn-outline-primary btn-sm fw-bold px-3">
        Buka CRM <i class="bi bi-arrow-right ms-1"></i>
      </a>
    </div>
  </div>
</div>

<!-- 4 TOP KPI SMALL-BOXES (AdminLTE Classic) -->
<div class="row g-3 mb-4">
  <div class="col-lg-3 col-6">
    <div class="small-box text-bg-primary shadow-sm">
      <div class="inner">
        <h3>{{ $totalOrders ?? 0 }} <small class="fs-6 fw-normal">Unit</small></h3>
        <p>Total Antrean Unit</p>
      </div>
      <i class="small-box-icon bi bi-inbox-fill"></i>
      <a href="{{ route('admin.servis.list') }}" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
        Lihat Antrean <i class="bi bi-arrow-right-circle ms-1"></i>
      </a>
    </div>
  </div>

  <div class="col-lg-3 col-6">
    <div class="small-box text-bg-success shadow-sm">
      <div class="inner">
        <h3>{{ $inProgress ?? 0 }} <small class="fs-6 fw-normal">Unit</small></h3>
        <p>Sedang Dikerjakan</p>
      </div>
      <i class="small-box-icon bi bi-tools"></i>
      <a href="{{ route('admin.meja-kerja') }}" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
        Meja Kerja <i class="bi bi-arrow-right-circle ms-1"></i>
      </a>
    </div>
  </div>

  <div class="col-lg-3 col-6">
    <div class="small-box text-bg-warning shadow-sm">
      <div class="inner">
        <h3>{{ $waitingApproval ?? 0 }} <small class="fs-6 fw-normal">Unit</small></h3>
        <p>Menunggu Approval / Bayar</p>
      </div>
      <i class="small-box-icon bi bi-hourglass-split"></i>
      <a href="{{ route('admin.meja-kerja') }}" class="small-box-footer link-dark link-underline-opacity-0 link-underline-opacity-50-hover">
        Tinjau Estimasi <i class="bi bi-arrow-right-circle ms-1"></i>
      </a>
    </div>
  </div>

  <div class="col-lg-3 col-6">
    <div class="small-box text-bg-info shadow-sm">
      <div class="inner">
        <h3 class="fs-4">Rp {{ number_format(($totalRevenue ?? 0), 0, ',', '.') }}</h3>
        <p>Total Omzet Servis Lunas</p>
      </div>
      <i class="small-box-icon bi bi-cash-stack"></i>
      <a href="{{ route('admin.kasir') }}" class="small-box-footer link-dark link-underline-opacity-0 link-underline-opacity-50-hover">
        Buka Kasir <i class="bi bi-arrow-right-circle ms-1"></i>
      </a>
    </div>
  </div>
</div>

<!-- BARIS 2: METRIK SLA & UNIT PRIORITAS MEJA KERJA -->
<div class="row g-4 mb-4">
  <!-- LEFT: UNIT PRIORITAS DI MEJA KERJA -->
  <div class="col-lg-7">
    <div class="card card-outline card-primary shadow-sm h-100">
      <div class="card-header d-flex justify-content-between align-items-center">
        <div>
          <h3 class="card-title fw-bold mb-0">Unit Prioritas di Meja Kerja</h3>
          <small class="text-muted d-block">Tiket terkini yang siap ditindaklanjuti teknisi.</small>
        </div>
        <span class="badge text-bg-primary px-3 py-2 fw-bold font-monospace ms-auto" id="kpiActiveTicket">
          {{ $activeTicket ? $activeTicket->ticket_no : 'Belum Ada Unit' }}
        </span>
      </div>
      <div class="card-body d-flex flex-column">
        <div class="p-3 bg-light rounded-3 border mb-3">
          <div class="row g-2 align-items-center">
            <div class="col-sm-6">
              <span class="text-muted text-uppercase fw-bold d-block" style="font-size: 10px;">Perangkat Konsumen:</span>
              <strong class="text-dark fs-6" id="kpiActiveDevice">
                {{ $activeTicket ? ($activeTicket->device_brand . ' ' . $activeTicket->device_model) : 'Belum Ada Unit di Meja Kerja' }}
              </strong>
              <span class="d-block text-muted small" id="kpiActiveCustomer">
                {{ $activeTicket ? ($activeTicket->customer_name . ' (' . $activeTicket->customer_phone . ')') : 'Menunggu reservasi dari pelanggan.' }}
              </span>
            </div>
            <div class="col-sm-6 text-sm-end">
              <span class="badge badge-warning-accessible px-3 py-1 fw-bold" id="kpiActiveStatus">
                {{ $activeTicket ? $activeTicket->status : 'Siap Menerima Unit' }}
              </span>
              <span class="d-block text-muted mt-1 small">Metode: {{ $activeTicket ? $activeTicket->delivery_method : '-' }}</span>
            </div>
          </div>
        </div>

        <div class="small mb-3">
          <span class="text-muted fw-bold d-block mb-1">Keluhan Konsumen / Diagnosa Fisik:</span>
          <p class="text-secondary bg-white p-2 rounded-3 border mb-0" id="kpiActiveDiagnosis">
            {{ $activeTicket && $activeTicket->diagnosis ? $activeTicket->diagnosis : ($activeTicket ? $activeTicket->issue_chronology : 'Belum ada unit yang diproses. Silakan input reservasi baru atau tunggu pelanggan submit form.') }}
          </p>
        </div>

        <div class="d-flex flex-wrap gap-2 mt-auto pt-2 border-top">
          @if($activeTicket)
            <a href="{{ route('admin.meja-kerja', ['ticket' => $activeTicket->ticket_no]) }}" class="btn btn-primary btn-sm fw-bold">
              <i class="bi bi-pencil-square me-1" aria-hidden="true"></i> Buka Lembar Diagnosa di Meja Kerja
            </a>
            <a href="{{ url('/invoice?ticket=' . urlencode($activeTicket->ticket_no)) }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline-secondary btn-sm fw-semibold">
              <i class="bi bi-receipt me-1" aria-hidden="true"></i> Pratinjau Invoice
            </a>
          @else
            <a href="{{ url('/booking') }}" target="_blank" rel="noopener noreferrer" class="btn btn-primary btn-sm fw-bold">
              <i class="bi bi-plus-circle me-1" aria-hidden="true"></i> Input Tiket Reservasi Pertama
            </a>
          @endif
        </div>
      </div>
    </div>
  </div>

  <!-- RIGHT: SLA METRICS & KEPATUHAN 1X24 JAM -->
  <div class="col-lg-5">
    <div class="card card-outline card-success shadow-sm h-100">
      <div class="card-header">
        <h3 class="card-title fw-bold mb-0">Kepatuhan SLA &amp; Kualitas Layanan</h3>
        <small class="text-muted d-block">Standarisasi mutu Proyek Sistem Informasi 2.</small>
      </div>
      <div class="card-body">
        <div class="progress-group mb-3">
          Respon Cek Fisik Awal (&lt; 15 Menit)
          <span class="float-end fw-bold text-success">98.5% Tepat Waktu</span>
          <div class="progress progress-sm mt-1">
            <div class="progress-bar text-bg-success" style="width: 98.5%"></div>
          </div>
        </div>

        <div class="progress-group mb-3">
          Toleransi Uji 1x24 Jam Auto-Close
          <span class="float-end fw-bold text-primary">100% Terlaksana</span>
          <div class="progress progress-sm mt-1">
            <div class="progress-bar text-bg-primary" style="width: 100%"></div>
          </div>
        </div>

        <div class="progress-group mb-4">
          Akurasi Estimasi Biaya di Muka
          <span class="float-end fw-bold text-info">96.0% Sesuai</span>
          <div class="progress progress-sm mt-1">
            <div class="progress-bar text-bg-info" style="width: 96%"></div>
          </div>
        </div>

        <div class="info-box bg-light border mb-0">
          <span class="info-box-icon text-bg-warning"><i class="bi bi-star-fill"></i></span>
          <div class="info-box-content">
            <span class="info-box-text fw-bold">4.92 / 5.0 <span class="badge text-bg-success ms-1">Top Rating</span></span>
            <span class="info-box-number fw-normal small text-muted">Berdasarkan ulasan kepuasan pelanggan purnajual</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- BARIS 3: AKTIVITAS OPERASIONAL & PERANGKAT SERVIS TERBARU -->
<div class="card card-outline card-primary shadow-sm mb-4">
  <div class="card-header d-flex justify-content-between align-items-center">
    <div>
      <h3 class="card-title fw-bold mb-0">Ringkasan Unit Masuk Terbaru</h3>
      <small class="text-muted d-block">5 tiket terakhir yang terdaftar di database.</small>
    </div>
    <a href="{{ route('admin.servis.list') }}" class="btn btn-outline-primary btn-sm fw-semibold ms-auto">
      Lihat Semua Unit &rarr;
    </a>
  </div>
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover table-striped align-middle mb-0 small">
        <thead class="table-light text-uppercase text-secondary">
          <tr>
            <th>No. Tiket</th>
            <th>Perangkat</th>
            <th>Pelanggan</th>
            <th>Kendala</th>
            <th>Status</th>
            <th class="text-end">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($recentTickets ?? [] as $rt)
            <tr>
              <td><span class="font-monospace fw-bold text-primary">{{ $rt->ticket_no }}</span></td>
              <td><strong>{{ $rt->device_brand }} {{ $rt->device_model }}</strong></td>
              <td>{{ $rt->customer_name }}</td>
              <td style="max-width: 250px;"><span class="text-truncate d-block text-secondary">{{ $rt->issue_chronology }}</span></td>
              <td>
                @php
                  $badgeClass = match($rt->step) {
                    1, 2 => 'badge-info-accessible',
                    3, 4 => 'badge-warning-accessible',
                    5 => 'badge-info-accessible',
                    6 => 'badge text-bg-primary',
                    7 => 'badge-success-accessible',
                    default => 'badge bg-light text-dark border'
                  };
                @endphp
                <span class="badge {{ $badgeClass }}">{{ $rt->status }}</span>
              </td>
              <td class="text-end">
                <a href="{{ route('admin.meja-kerja', ['ticket' => $rt->ticket_no]) }}" class="btn btn-sm btn-primary fw-semibold" style="font-size: 11px;">
                  Meja Kerja
                </a>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="text-center text-muted py-4">Belum ada unit servis di database.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
