@extends('layouts.admin')

@section('title', 'Dashboard Operasional Meja Kerja Teknisi - SerComp')
@section('page-title', 'Dashboard Teknisi Workshop')
@section('page-subtitle', 'Monitoring Pengerjaan Hardware, Diagnosa Fisik & Bukti Purnajual.')

@section('content')
<!-- 4 TailAdmin Metric Cards -->
<div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
  <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-gray-950">
    <div class="flex items-center justify-between">
      <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300">
        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
      </div>
      <a href="{{ route('admin.workbench') }}" class="text-xs font-semibold text-brand-500 hover:underline">Perlu Dicek &rarr;</a>
    </div>
    <div class="mt-4">
      <p class="text-xs font-medium text-gray-500 dark:text-gray-400">1. Tugas Baru Di-Assign</p>
      <h3 class="mt-1 font-mono text-2xl font-bold text-gray-900 dark:text-white">{{ $queueCheck ?? 0 }} <span class="text-xs font-normal text-gray-400">Unit</span></h3>
    </div>
  </div>

  <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-gray-950">
    <div class="flex items-center justify-between">
      <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300">
        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 4a2 2 0 114 0v1a1 1 0 001 1h3a1 1 0 011 1v3a1 1 0 01-1 1h-1a2 2 0 100 4h1a1 1 0 011 1v3a1 1 0 01-1 1h-3a1 1 0 01-1-1v-1a2 2 0 10-4 0v1a1 1 0 01-1 1H7a1 1 0 01-1-1v-3a1 1 0 00-1-1H4a2 2 0 110-4h1a1 1 0 001-1V7a1 1 0 011-1h3a1 1 0 001-1V4z"/></svg>
      </div>
      <a href="{{ route('admin.workbench') }}" class="text-xs font-semibold text-brand-500 hover:underline">SOP Aman &rarr;</a>
    </div>
    <div class="mt-4">
      <p class="text-xs font-medium text-gray-500 dark:text-gray-400">2. Siap Dikerjakan (Paid)</p>
      <h3 class="mt-1 font-mono text-2xl font-bold text-gray-900 dark:text-white">{{ $queueRepair ?? 0 }} <span class="text-xs font-normal text-gray-400">Unit</span></h3>
    </div>
  </div>

  <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-gray-950">
    <div class="flex items-center justify-between">
      <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300">
        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
      </div>
      <a href="{{ route('admin.workbench') }}" class="text-xs font-semibold text-brand-500 hover:underline">Dual Evidence &rarr;</a>
    </div>
    <div class="mt-4">
      <p class="text-xs font-medium text-gray-500 dark:text-gray-400">3. Butuh Upload Foto</p>
      <h3 class="mt-1 font-mono text-2xl font-bold text-gray-900 dark:text-white">{{ $queueDualEvidence ?? 0 }} <span class="text-xs font-normal text-gray-400">Unit</span></h3>
    </div>
  </div>

  <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-gray-950">
    <div class="flex items-center justify-between">
      <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300">
        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
      </div>
      <a href="{{ route('admin.servis') }}" class="text-xs font-semibold text-brand-500 hover:underline">Lihat &rarr;</a>
    </div>
    <div class="mt-4">
      <p class="text-xs font-medium text-gray-500 dark:text-gray-400">4. Servis Selesai</p>
      <h3 class="mt-1 font-mono text-2xl font-bold text-gray-900 dark:text-white">{{ $myCompletedCount ?? 0 }} <span class="text-xs font-normal text-gray-400">Unit</span></h3>
    </div>
  </div>
</div>

<!-- SOP & Queue Grid -->
<div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
  <!-- Left: SOP -->
  <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-xs lg:col-span-4 dark:border-gray-800 dark:bg-gray-950">
    <h3 class="mb-4 border-b border-gray-100 pb-3 text-base font-bold text-gray-900 dark:border-gray-800 dark:text-white">
      SOP Standar Teknisi
    </h3>
    <ol class="space-y-4 text-xs">
      <li class="flex gap-3">
        <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-brand-50 font-bold text-brand-600 dark:bg-brand-500/15 dark:text-brand-400">1</span>
        <div>
          <strong class="block text-gray-900 dark:text-white">Pengerjaan Berdasarkan Penugasan Admin</strong>
          <span class="text-gray-500 dark:text-gray-400">Teknisi hanya menangani tiket yang telah di-assign oleh Admin Workshop sesuai spesialisasi.</span>
        </div>
      </li>
      <li class="flex gap-3">
        <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-brand-50 font-bold text-brand-600 dark:bg-brand-500/15 dark:text-brand-400">2</span>
        <div>
          <strong class="block text-gray-900 dark:text-white">Fokus Diagnosa Teknis Tanpa Beban Harga</strong>
          <span class="text-gray-500 dark:text-gray-400">Input kerusakan fisik &amp; part rekomendasi. Kalkulasi harga ditangani Admin.</span>
        </div>
      </li>
      <li class="flex gap-3">
        <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-brand-50 font-bold text-brand-600 dark:bg-brand-500/15 dark:text-brand-400">3</span>
        <div>
          <strong class="block text-gray-900 dark:text-white">Dilarang Bongkar Sebelum QRIS Paid</strong>
          <span class="text-gray-500 dark:text-gray-400">Pastikan status unit minimal "Reparasi" (konsumen telah menyetujui estimasi &amp; bayar).</span>
        </div>
      </li>
      <li class="flex gap-3">
        <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-brand-50 font-bold text-brand-600 dark:bg-brand-500/15 dark:text-brand-400">4</span>
        <div>
          <strong class="block text-gray-900 dark:text-white">Wajib 2 Bukti Foto (Dual Evidence)</strong>
          <span class="text-gray-500 dark:text-gray-400">Upload foto running test suhu normal dan foto fisik part lama sebelum menyelesaikan unit.</span>
        </div>
      </li>
    </ol>
    <div class="mt-6 border-t border-gray-100 pt-4 dark:border-gray-800">
      <a href="{{ route('admin.workbench') }}" class="flex w-full items-center justify-center gap-2 rounded-xl bg-brand-500 px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-brand-600">
        Buka Meja Kerja Diagnosa
      </a>
    </div>
  </div>

  <!-- Right: Queue Table -->
  <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-theme-xs lg:col-span-8 dark:border-gray-800 dark:bg-gray-950">
    <div class="flex items-center justify-between border-b border-gray-100 px-6 py-4 dark:border-gray-800">
      <div>
        <h3 class="text-base font-bold text-gray-900 dark:text-white">Antrean Perbaikan Unit Teknisi</h3>
        <p class="text-xs text-gray-500 dark:text-gray-400">Daftar perangkat laptop &amp; PC yang perlu diagnosa fisik dan pengerjaan</p>
      </div>
      <a href="{{ route('admin.servis') }}" class="rounded-xl border border-gray-200 px-3 py-1.5 text-xs font-semibold text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-gray-800">
        Lihat Semua ({{ count($recentQueue ?? []) }})
      </a>
    </div>

    <div class="overflow-x-auto">
      <table class="w-full text-left text-xs">
        <thead class="border-b border-gray-100 bg-gray-50 text-[11px] font-bold tracking-wider text-gray-500 uppercase dark:border-gray-800 dark:bg-gray-900 dark:text-gray-400">
          <tr>
            <th class="px-5 py-3">No. Tiket</th>
            <th class="px-5 py-3">Perangkat</th>
            <th class="px-5 py-3">Keluhan</th>
            <th class="px-5 py-3">Status</th>
            <th class="px-5 py-3 text-right">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
          @forelse($recentQueue ?? [] as $t)
            <tr class="{{ $t->order_status === 'Di Workshop' ? 'bg-amber-50/40 dark:bg-amber-950/15' : '' }} hover:bg-gray-50/70 dark:hover:bg-white/2">
              <td class="px-5 py-3.5">
                <span class="font-mono font-bold text-brand-600 dark:text-brand-400">{{ $t->ticket_no }}</span>
                @if($t->order_status === 'Di Workshop')
                  <span class="ml-1 rounded bg-red-500 px-1.5 py-0.5 text-[9px] font-bold text-white">BARU</span>
                @endif
                <span class="mt-0.5 block text-[10px] text-gray-400">{{ $t->created_at?->diffForHumans() }}</span>
              </td>
              <td class="px-5 py-3.5">
                <strong class="block text-gray-900 dark:text-white">{{ $t->device_type }}</strong>
                <span class="text-gray-500 dark:text-gray-400">{{ $t->device_brand }} {{ $t->device_model }}</span>
              </td>
              <td class="max-w-[200px] truncate px-5 py-3.5 text-gray-600 dark:text-gray-300">{{ $t->issue_chronology }}</td>
              <td class="px-5 py-3.5">
                @if($t->order_status === 'Reparasi')
                  <span class="inline-flex rounded-full bg-brand-100 px-2.5 py-0.5 text-[11px] font-bold text-brand-800 dark:bg-brand-500/20 dark:text-brand-300">Siap Servis</span>
                @elseif($t->order_status === 'Selesai')
                  <span class="inline-flex rounded-full bg-emerald-100 px-2.5 py-0.5 text-[11px] font-bold text-emerald-800 dark:bg-emerald-500/20 dark:text-emerald-300">Selesai</span>
                @elseif($t->order_status === 'Approval Biaya')
                  <span class="inline-flex rounded-full bg-amber-100 px-2.5 py-0.5 text-[11px] font-bold text-amber-800 dark:bg-amber-500/20 dark:text-amber-300">Tunggu Approval</span>
                @else
                  <span class="inline-flex rounded-full bg-gray-100 px-2.5 py-0.5 text-[11px] font-bold text-gray-700 dark:bg-gray-800 dark:text-gray-300">{{ $t->order_status }}</span>
                @endif
              </td>
              <td class="px-5 py-3.5 text-right">
                <a href="{{ route('admin.workbench', ['ticket' => $t->ticket_no]) }}" class="inline-flex rounded-lg bg-brand-500 px-3 py-1.5 text-[11px] font-semibold text-white transition hover:bg-brand-600">
                  Tangani
                </a>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="5" class="px-5 py-8 text-center text-gray-500 dark:text-gray-400">Belum ada antrean unit untuk saat ini.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
