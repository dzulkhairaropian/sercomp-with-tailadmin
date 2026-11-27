@extends('layouts.admin')

@section('title', 'Dashboard KPI Workshop - SerComp')
@section('page-title', 'Dashboard KPI & Ringkasan Workshop')
@section('page-subtitle', 'Monitoring indikator performa perbaikan, kepatuhan SLA 1x24 jam, dan omzet bengkel.')

@section('page-actions')
  <a href="{{ route('admin.export.bi') }}" class="inline-flex items-center gap-1.5 rounded-xl border border-gray-200 bg-white px-3.5 py-2 text-xs font-semibold text-gray-700 shadow-theme-xs transition hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 dark:hover:bg-gray-800">
    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
    Ekspor CSV (BI)
  </a>
  <a href="{{ route('admin.servis.list') }}" class="inline-flex items-center gap-1.5 rounded-xl bg-brand-500 px-4 py-2 text-xs font-semibold text-white shadow-theme-xs transition hover:bg-brand-600">
    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
    Kelola Antrean Servis
  </a>
@endsection

@section('content')

@if(!empty($waitingNego) && $waitingNego > 0)
  <div class="mb-6 flex flex-col justify-between gap-4 rounded-2xl border border-amber-200 bg-amber-50 p-4 shadow-theme-xs sm:flex-row sm:items-center dark:border-amber-800/40 dark:bg-amber-950/30">
    <div class="flex items-center gap-3">
      <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-amber-500 text-white">
        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
      </div>
      <div>
        <h4 class="text-sm font-bold text-amber-900 dark:text-amber-200">
          Perhatian Admin: {{ $waitingNego }} Pelanggan Mengajukan Negosiasi Biaya!
        </h4>
        <p class="text-xs text-amber-700 dark:text-amber-300/80">
          Pelanggan meminta penyesuaian biaya jasa &amp; suku cadang. Tinjau lembar estimasi untuk memberikan respon.
        </p>
      </div>
    </div>
    <a href="{{ route('admin.meja-kerja') }}" class="inline-flex shrink-0 items-center gap-1.5 rounded-xl bg-amber-500 px-4 py-2 text-xs font-bold text-white transition hover:bg-amber-600">
      Tinjau Permintaan Nego &rarr;
    </a>
  </div>
@endif

<!-- CRM & BI Summary Card -->
<div class="mb-6 flex flex-col justify-between gap-4 rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs md:flex-row md:items-center dark:border-gray-800 dark:bg-gray-950">
  <div class="flex items-center gap-3.5">
    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300">
      <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"/><path stroke-linecap="round" stroke-linejoin="round" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"/></svg>
    </div>
    <div>
      <h3 class="text-sm font-bold text-gray-900 dark:text-white">Database &amp; Analisis Pelanggan CRM</h3>
      <p class="text-xs text-gray-500 dark:text-gray-400">Segmentasi loyalitas pelanggan: pelanggan setia, aktif, dan prospek baru</p>
    </div>
  </div>
  <div class="flex flex-wrap items-center gap-2">
    <span class="rounded-full bg-gray-100 px-3 py-1.5 font-mono text-xs font-semibold text-gray-700 dark:bg-gray-800 dark:text-gray-300">
      Setia: {{ $countSetia ?? 0 }}
    </span>
    <span class="rounded-full bg-gray-100 px-3 py-1.5 font-mono text-xs font-semibold text-gray-700 dark:bg-gray-800 dark:text-gray-300">
      Aktif: {{ $countAktif ?? 0 }}
    </span>
    <span class="rounded-full bg-gray-100 px-3 py-1.5 font-mono text-xs font-semibold text-gray-700 dark:bg-gray-800 dark:text-gray-300">
      Prospek: {{ $countTanyaTanya ?? 0 }}
    </span>
    <a href="{{ route('admin.crm') }}" class="rounded-xl border border-gray-200 px-3 py-1.5 text-xs font-semibold text-gray-700 transition hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-gray-800">
      Buka CRM &rarr;
    </a>
  </div>
</div>

<!-- 4 TailAdmin Metric Cards -->
<div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
  <!-- KPI 1 -->
  <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-gray-950">
    <div class="flex items-center justify-between">
      <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300">
        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/></svg>
      </div>
      <a href="{{ route('admin.servis.list') }}" class="text-xs font-semibold text-brand-500 hover:underline">Lihat &rarr;</a>
    </div>
    <div class="mt-4">
      <p class="text-xs font-medium text-gray-500 dark:text-gray-400">Total Antrean Unit</p>
      <h3 class="mt-1 font-mono text-2xl font-bold text-gray-900 dark:text-white">{{ $totalOrders ?? 0 }} <span class="text-xs font-normal text-gray-400">Unit</span></h3>
    </div>
  </div>

  <!-- KPI 2 -->
  <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-gray-950">
    <div class="flex items-center justify-between">
      <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300">
        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
      </div>
      <a href="{{ route('admin.meja-kerja') }}" class="text-xs font-semibold text-brand-500 hover:underline">Meja Kerja &rarr;</a>
    </div>
    <div class="mt-4">
      <p class="text-xs font-medium text-gray-500 dark:text-gray-400">Sedang Dikerjakan</p>
      <h3 class="mt-1 font-mono text-2xl font-bold text-gray-900 dark:text-white">{{ $inProgress ?? 0 }} <span class="text-xs font-normal text-gray-400">Unit</span></h3>
    </div>
  </div>

  <!-- KPI 3 -->
  <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-gray-950">
    <div class="flex items-center justify-between">
      <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300">
        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
      </div>
      <a href="{{ route('admin.meja-kerja') }}" class="text-xs font-semibold text-brand-500 hover:underline">Tinjau &rarr;</a>
    </div>
    <div class="mt-4">
      <p class="text-xs font-medium text-gray-500 dark:text-gray-400">Menunggu Approval / Bayar</p>
      <h3 class="mt-1 font-mono text-2xl font-bold text-gray-900 dark:text-white">{{ $waitingApproval ?? 0 }} <span class="text-xs font-normal text-gray-400">Unit</span></h3>
    </div>
  </div>

  <!-- KPI 4 -->
  <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-gray-950">
    <div class="flex items-center justify-between">
      <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300">
        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
      </div>
      <a href="{{ route('admin.kasir') }}" class="text-xs font-semibold text-brand-500 hover:underline">Kasir &rarr;</a>
    </div>
    <div class="mt-4">
      <p class="text-xs font-medium text-gray-500 dark:text-gray-400">Total Omzet Servis Lunas</p>
      <h3 class="mt-1 font-mono text-xl font-bold text-gray-900 dark:text-white">Rp {{ number_format(($totalRevenue ?? 0), 0, ',', '.') }}</h3>
    </div>
  </div>
</div>

<!-- Row 2: Priority Ticket & SLA Metrics -->
<div class="mb-6 grid grid-cols-1 gap-6 lg:grid-cols-12">
  <!-- Priority Unit -->
  <div class="flex flex-col rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-xs lg:col-span-7 dark:border-gray-800 dark:bg-gray-950">
    <div class="mb-4 flex items-center justify-between border-b border-gray-100 pb-4 dark:border-gray-800">
      <div>
        <h3 class="text-base font-bold text-gray-900 dark:text-white">Unit Prioritas di Meja Kerja</h3>
        <p class="text-xs text-gray-500 dark:text-gray-400">Tiket terkini yang siap ditindaklanjuti teknisi.</p>
      </div>
      <span class="rounded-lg bg-brand-50 px-3 py-1.5 font-mono text-xs font-bold text-brand-600 dark:bg-brand-500/15 dark:text-brand-400" id="kpiActiveTicket">
        {{ $activeTicket ? $activeTicket->ticket_no : 'Belum Ada Unit' }}
      </span>
    </div>

    <div class="mb-4 grid grid-cols-1 gap-3 rounded-xl border border-gray-100 bg-gray-50 p-4 sm:grid-cols-2 dark:border-gray-800 dark:bg-gray-900">
      <div>
        <span class="block text-[10px] font-bold tracking-wider text-gray-400 uppercase">Perangkat Konsumen</span>
        <strong class="text-sm text-gray-900 dark:text-white" id="kpiActiveDevice">
          {{ $activeTicket ? ($activeTicket->device_brand . ' ' . $activeTicket->device_model) : 'Belum Ada Unit di Meja Kerja' }}
        </strong>
        <span class="mt-0.5 block text-xs text-gray-500 dark:text-gray-400" id="kpiActiveCustomer">
          {{ $activeTicket ? ($activeTicket->customer_name . ' (' . $activeTicket->customer_phone . ')') : 'Menunggu reservasi dari pelanggan.' }}
        </span>
      </div>
      <div class="sm:text-right">
        <span class="inline-flex rounded-full bg-amber-100 px-3 py-1 text-xs font-bold text-amber-800 dark:bg-amber-500/20 dark:text-amber-300" id="kpiActiveStatus">
          {{ $activeTicket ? $activeTicket->status : 'Siap Menerima Unit' }}
        </span>
        <span class="mt-1 block text-xs text-gray-500 dark:text-gray-400">Metode: {{ $activeTicket ? $activeTicket->delivery_method : '-' }}</span>
      </div>
    </div>

    <div class="mb-5">
      <span class="mb-1.5 block text-xs font-bold text-gray-600 dark:text-gray-300">Keluhan Konsumen / Diagnosa Fisik:</span>
      <p class="rounded-xl border border-gray-100 bg-gray-50/70 p-3 text-xs leading-relaxed text-gray-600 dark:border-gray-800 dark:bg-gray-900/50 dark:text-gray-300" id="kpiActiveDiagnosis">
        {{ $activeTicket && $activeTicket->diagnosis ? $activeTicket->diagnosis : ($activeTicket ? $activeTicket->issue_chronology : 'Belum ada unit yang diproses.') }}
      </p>
    </div>

    <div class="mt-auto flex flex-wrap gap-2 border-t border-gray-100 pt-4 dark:border-gray-800">
      @if($activeTicket)
        <a href="{{ route('admin.meja-kerja', ['ticket' => $activeTicket->ticket_no]) }}" class="inline-flex items-center gap-1.5 rounded-xl bg-brand-500 px-4 py-2 text-xs font-semibold text-white transition hover:bg-brand-600">
          Buka Lembar Diagnosa di Meja Kerja
        </a>
        <a href="{{ url('/invoice?ticket=' . urlencode($activeTicket->ticket_no)) }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 rounded-xl border border-gray-200 px-3.5 py-2 text-xs font-semibold text-gray-700 transition hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-gray-800">
          Pratinjau Invoice
        </a>
      @else
        <a href="{{ url('/booking') }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 rounded-xl bg-brand-500 px-4 py-2 text-xs font-semibold text-white transition hover:bg-brand-600">
          Input Tiket Reservasi Pertama
        </a>
      @endif
    </div>
  </div>

  <!-- SLA Compliance -->
  <div class="flex flex-col rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-xs lg:col-span-5 dark:border-gray-800 dark:bg-gray-950">
    <div class="mb-4 border-b border-gray-100 pb-4 dark:border-gray-800">
      <h3 class="text-base font-bold text-gray-900 dark:text-white">Kepatuhan SLA &amp; Kualitas Layanan</h3>
      <p class="text-xs text-gray-500 dark:text-gray-400">Standarisasi mutu workshop SerComp.</p>
    </div>

    <div class="space-y-4">
      <div>
        <div class="mb-1.5 flex justify-between text-xs">
          <span class="font-medium text-gray-600 dark:text-gray-300">Respon Cek Fisik Awal (&lt; 15 Menit)</span>
          <span class="font-bold text-emerald-600 dark:text-emerald-400">98.5% Tepat Waktu</span>
        </div>
        <div class="h-2 w-full overflow-hidden rounded-full bg-gray-100 dark:bg-gray-800">
          <div class="h-full rounded-full bg-emerald-500" style="width: 98.5%"></div>
        </div>
      </div>

      <div>
        <div class="mb-1.5 flex justify-between text-xs">
          <span class="font-medium text-gray-600 dark:text-gray-300">Toleransi Uji 1x24 Jam Auto-Close</span>
          <span class="font-bold text-brand-600 dark:text-brand-400">100% Terlaksana</span>
        </div>
        <div class="h-2 w-full overflow-hidden rounded-full bg-gray-100 dark:bg-gray-800">
          <div class="h-full rounded-full bg-brand-500" style="width: 100%"></div>
        </div>
      </div>

      <div>
        <div class="mb-1.5 flex justify-between text-xs">
          <span class="font-medium text-gray-600 dark:text-gray-300">Akurasi Estimasi Biaya di Muka</span>
          <span class="font-bold text-cyan-600 dark:text-cyan-400">96.0% Sesuai</span>
        </div>
        <div class="h-2 w-full overflow-hidden rounded-full bg-gray-100 dark:bg-gray-800">
          <div class="h-full rounded-full bg-cyan-500" style="width: 96%"></div>
        </div>
      </div>
    </div>

    <div class="mt-auto pt-5">
      <div class="flex items-center gap-3 rounded-xl border border-amber-200 bg-amber-50/70 p-3.5 dark:border-amber-800/40 dark:bg-amber-950/20">
        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-amber-500 text-white">
          <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
        </div>
        <div>
          <div class="flex items-center gap-2 text-sm font-bold text-gray-900 dark:text-white">
            4.92 / 5.0
            <span class="rounded-full bg-emerald-100 px-2 py-0.5 text-[10px] font-bold text-emerald-700 dark:bg-emerald-500/20 dark:text-emerald-300">Top Rating</span>
          </div>
          <p class="text-[11px] text-gray-500 dark:text-gray-400">Berdasarkan ulasan kepuasan pelanggan purnajual</p>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Row 3: Recent Tickets Table -->
<div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-theme-xs dark:border-gray-800 dark:bg-gray-950">
  <div class="flex flex-wrap items-center justify-between gap-3 border-b border-gray-100 px-6 py-4 dark:border-gray-800">
    <div>
      <h3 class="text-base font-bold text-gray-900 dark:text-white">Ringkasan Unit Masuk Terbaru</h3>
      <p class="text-xs text-gray-500 dark:text-gray-400">Tiket terakhir yang terdaftar di database.</p>
    </div>
    <a href="{{ route('admin.servis.list') }}" class="rounded-xl border border-gray-200 px-3 py-1.5 text-xs font-semibold text-gray-700 transition hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-gray-800">
      Lihat Semua Unit &rarr;
    </a>
  </div>

  <div class="overflow-x-auto">
    <table class="w-full text-left text-xs">
      <thead class="border-b border-gray-100 bg-gray-50 text-[11px] font-bold tracking-wider text-gray-500 uppercase dark:border-gray-800 dark:bg-gray-900 dark:text-gray-400">
        <tr>
          <th class="px-6 py-3.5">No. Tiket</th>
          <th class="px-6 py-3.5">Perangkat</th>
          <th class="px-6 py-3.5">Pelanggan</th>
          <th class="px-6 py-3.5">Kendala</th>
          <th class="px-6 py-3.5">Status</th>
          <th class="px-6 py-3.5 text-right">Aksi</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
        @forelse($recentTickets ?? [] as $rt)
          <tr class="transition hover:bg-gray-50/70 dark:hover:bg-white/2">
            <td class="px-6 py-4 font-mono font-bold text-brand-600 dark:text-brand-400">{{ $rt->ticket_no }}</td>
            <td class="px-6 py-4 font-semibold text-gray-900 dark:text-white">{{ $rt->device_brand }} {{ $rt->device_model }}</td>
            <td class="px-6 py-4 text-gray-700 dark:text-gray-300">{{ $rt->customer_name }}</td>
            <td class="max-w-xs truncate px-6 py-4 text-gray-500 dark:text-gray-400">{{ $rt->issue_chronology }}</td>
            <td class="px-6 py-4">
              @php
                $badgeStyle = match($rt->step) {
                  1, 2 => 'bg-cyan-100 text-cyan-800 dark:bg-cyan-500/20 dark:text-cyan-300',
                  3, 4 => 'bg-amber-100 text-amber-800 dark:bg-amber-500/20 dark:text-amber-300',
                  5 => 'bg-indigo-100 text-indigo-800 dark:bg-indigo-500/20 dark:text-indigo-300',
                  6 => 'bg-brand-100 text-brand-800 dark:bg-brand-500/20 dark:text-brand-300',
                  7 => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-500/20 dark:text-emerald-300',
                  default => 'bg-red-100 text-red-800 dark:bg-red-500/20 dark:text-red-300',
                };
              @endphp
              <span class="inline-flex rounded-full px-2.5 py-1 text-[11px] font-bold {{ $badgeStyle }}">{{ $rt->status }}</span>
            </td>
            <td class="px-6 py-4 text-right">
              <a href="{{ route('admin.meja-kerja', ['ticket' => $rt->ticket_no]) }}" class="inline-flex rounded-lg bg-brand-500 px-3 py-1.5 text-[11px] font-semibold text-white transition hover:bg-brand-600">
                Meja Kerja
              </a>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="6" class="px-6 py-8 text-center text-gray-500 dark:text-gray-400">Belum ada unit servis di database.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection
