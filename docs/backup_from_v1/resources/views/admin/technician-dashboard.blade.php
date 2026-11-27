@extends('layouts.admin')

@section('title', 'Dashboard Operasional Meja Kerja Teknisi - SerComp')
@section('page-title', 'Dashboard Teknisi Workshop')
@section('page-subtitle', 'Monitoring Pengerjaan Hardware, Diagnosa Fisik & Bukti Purnajual.')

@section('content')
<!-- 4 SMALL-BOXES TEKNISI -->
<div class="row g-3 mb-4">
  <div class="col-lg-3 col-6">
    <div class="small-box text-bg-danger shadow-sm">
      <div class="inner">
        <h3>{{ $queueCheck ?? 0 }} <small class="fs-6 fw-normal">Unit</small></h3>
        <p>1. Tugas Baru Di-Assign</p>
      </div>
      <i class="small-box-icon bi bi-person-check-fill"></i>
      <a href="{{ route('admin.workbench') }}" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
        Perlu Dicek <i class="bi bi-arrow-right-circle ms-1"></i>
      </a>
    </div>
  </div>

  <div class="col-lg-3 col-6">
    <div class="small-box text-bg-primary shadow-sm">
      <div class="inner">
        <h3>{{ $queueRepair ?? 0 }} <small class="fs-6 fw-normal">Unit</small></h3>
        <p>2. Siap Dikerjakan (Paid)</p>
      </div>
      <i class="small-box-icon bi bi-wrench-adjustable"></i>
      <a href="{{ route('admin.workbench') }}" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
        SOP Aman (QRIS Lunas) <i class="bi bi-arrow-right-circle ms-1"></i>
      </a>
    </div>
  </div>

  <div class="col-lg-3 col-6">
    <div class="small-box text-bg-info shadow-sm">
      <div class="inner">
        <h3>{{ $queueDualEvidence ?? 0 }} <small class="fs-6 fw-normal">Unit</small></h3>
        <p>3. Butuh Upload Foto</p>
      </div>
      <i class="small-box-icon bi bi-camera-fill"></i>
      <a href="{{ route('admin.workbench') }}" class="small-box-footer link-dark link-underline-opacity-0 link-underline-opacity-50-hover">
        Dual Evidence <i class="bi bi-arrow-right-circle ms-1"></i>
      </a>
    </div>
  </div>

  <div class="col-lg-3 col-6">
    <div class="small-box text-bg-success shadow-sm">
      <div class="inner">
        <h3>{{ $myCompletedCount ?? 0 }} <small class="fs-6 fw-normal">Unit</small></h3>
        <p>4. Servis Selesai</p>
      </div>
      <i class="small-box-icon bi bi-check2-circle"></i>
      <a href="{{ route('admin.servis') }}" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
        Kualitas Teruji Normal <i class="bi bi-arrow-right-circle ms-1"></i>
      </a>
    </div>
  </div>
</div>

<!-- SOP MEJA KERJA TEKNISI & ANTREAN OPERASIONAL -->
<div class="row g-4">
  <!-- Kolom Kiri: SOP Meja Kerja Standar Teknisi -->
  <div class="col-lg-4">
    <div class="card card-outline card-primary shadow-sm mb-4">
      <div class="card-header">
        <h3 class="card-title fw-bold mb-0"><i class="bi bi-shield-check text-primary me-1"></i> SOP Standar Teknisi</h3>
      </div>
      <div class="card-body">
        <div class="list-group list-group-flush small">
          <div class="list-group-item px-0 py-2 border-0 d-flex gap-2">
            <i class="bi bi-1-circle-fill text-primary mt-1"></i>
            <div>
              <strong>Pengerjaan Berdasarkan Penugasan Admin</strong>
              <p class="text-muted mb-0" style="font-size: 11px;">Teknisi hanya menangani tiket yang telah di-assign oleh Admin Workshop sesuai spesialisasi.</p>
            </div>
          </div>
          <div class="list-group-item px-0 py-2 border-0 d-flex gap-2">
            <i class="bi bi-2-circle-fill text-primary mt-1"></i>
            <div>
              <strong>Fokus Diagnosa Teknis Tanpa Beban Harga</strong>
              <p class="text-muted mb-0" style="font-size: 11px;">Input kerusakan fisik &amp; part rekomendasi. Kalkulasi harga &amp; otorisasi biaya ditangani Admin.</p>
            </div>
          </div>
          <div class="list-group-item px-0 py-2 border-0 d-flex gap-2">
            <i class="bi bi-3-circle-fill text-primary mt-1"></i>
            <div>
              <strong>Dilarang Bongkar Sebelum QRIS Paid</strong>
              <p class="text-muted mb-0" style="font-size: 11px;">Pastikan status unit minimal "Reparasi" (konsumen telah menyetujui estimasi &amp; bayar QRIS).</p>
            </div>
          </div>
          <div class="list-group-item px-0 py-2 border-0 d-flex gap-2">
            <i class="bi bi-4-circle-fill text-primary mt-1"></i>
            <div>
              <strong>Wajib 2 Bukti Foto (Dual Evidence)</strong>
              <p class="text-muted mb-0" style="font-size: 11px;">Wajib upload foto running test suhu normal dan foto fisik modul suku cadang lama sebelum menyelesaikan unit.</p>
            </div>
          </div>
        </div>
      </div>
      <div class="card-footer">
        <a href="{{ route('admin.workbench') }}" class="btn btn-primary w-100 fw-bold btn-sm">
          <i class="bi bi-tools me-1"></i> Buka Meja Kerja Diagnosa
        </a>
      </div>
    </div>
  </div>

  <!-- Kolom Kanan: Antrean Unit Perlu Penanganan Teknisi -->
  <div class="col-lg-8">
    <div class="card card-outline card-primary shadow-sm">
      <div class="card-header d-flex justify-content-between align-items-center">
        <div>
          <h3 class="card-title fw-bold mb-0">Antrean Perbaikan Unit Teknisi</h3>
          <small class="text-muted d-block">Daftar perangkat laptop &amp; PC yang perlu diagnosa fisik dan pengerjaan</small>
        </div>
        <a href="{{ route('admin.servis') }}" class="btn btn-outline-primary btn-sm fw-semibold ms-auto">
          Lihat Semua ({{ count($recentQueue ?? []) }})
        </a>
      </div>
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-hover table-striped align-middle mb-0 small">
            <thead class="table-light">
              <tr>
                <th>No. Tiket</th>
                <th>Perangkat</th>
                <th>Keluhan Pelanggan</th>
                <th>Status</th>
                <th class="text-end">Aksi</th>
              </tr>
            </thead>
            <tbody>
              @forelse($recentQueue ?? [] as $t)
              <tr class="{{ $t->order_status === 'Di Workshop' ? 'table-warning' : '' }}">
                <td>
                  <span class="fw-bold font-monospace text-primary">{{ $t->ticket_no }}</span>
                  @if($t->order_status === 'Di Workshop')
                    <span class="badge text-bg-danger ms-1" style="font-size: 9px;"><i class="bi bi-bell-fill me-1"></i>TUGAS BARU</span>
                  @endif
                  <span class="d-block text-muted" style="font-size: 10px;">{{ $t->created_at?->diffForHumans() }}</span>
                </td>
                <td>
                  <strong>{{ $t->device_type }}</strong>
                  <span class="d-block text-muted">{{ $t->device_brand }} {{ $t->device_model }}</span>
                </td>
                <td>
                  <span class="text-truncate d-inline-block text-dark" style="max-width: 200px;">{{ $t->issue_chronology }}</span>
                </td>
                <td>
                  @if($t->order_status === 'Reparasi')
                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle fw-bold">Siap Servis</span>
                  @elseif($t->order_status === 'Selesai')
                    <span class="badge badge-success-accessible">Selesai</span>
                  @elseif($t->order_status === 'Approval Biaya')
                    <span class="badge badge-warning-accessible">Tunggu Approval</span>
                  @else
                    <span class="badge badge-status-neutral">{{ $t->order_status }}</span>
                  @endif
                </td>
                <td class="text-end">
                  <a href="{{ route('admin.workbench', ['ticket' => $t->ticket_no]) }}" class="btn btn-sm btn-primary fw-semibold">
                    <i class="bi bi-tools me-1"></i> Tangani
                  </a>
                </td>
              </tr>
              @empty
              <tr>
                <td colspan="5" class="text-center py-4 text-muted">
                  Belum ada antrean unit untuk saat ini.
                </td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
