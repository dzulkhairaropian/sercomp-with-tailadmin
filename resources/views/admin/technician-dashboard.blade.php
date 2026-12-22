@extends('layouts.admin')

@section('title', 'Dashboard Teknisi · SerComp')
@section('page-title', 'Pekerjaan saya')
@section('page-subtitle', 'Perangkat yang ditugaskan kepada Anda.')

@section('page-actions')
  <a class="portal-secondary" href="{{ portal_route('admin.sparepart') }}">Cek stok</a>
  <a class="portal-primary" href="{{ portal_route('admin.workbench') }}"><x-portal-icon name="tool" class="size-5"/> Meja kerja</a>
@endsection

@section('content')
@php
  $metrics = [
    ['device', 'Perlu diperiksa', $queueCheck, 'blue'],
    ['tool', 'Dalam perbaikan', $queueRepair, 'violet'],
    ['photo', 'Bukti belum lengkap', $queueDualEvidence, 'amber'],
    ['check', 'Servis selesai', $myCompletedCount, 'green'],
  ];
@endphp
<div class="space-y-5 sm:space-y-6">
  <x-portal-metrics :metrics="$metrics"/>
  <x-ticket-list :tickets="$recentQueue" :technician="true"/>
  <section class="portal-card p-5 sm:p-6">
    <h2 class="portal-title">Panduan pengerjaan</h2>
    <div class="mt-4 grid gap-5 md:grid-cols-3">
      @foreach([
        ['Pemeriksaan', 'Catat kerusakan dan rekomendasi suku cadang. Admin akan menentukan biaya.'],
        ['Perbaikan', 'Mulai setelah pelanggan menyetujui biaya dan status tiket berubah menjadi Reparasi.'],
        ['Kontrol kualitas', 'Unggah foto hasil pengujian dan komponen lama sebelum menyelesaikan servis.'],
      ] as [$step, $detail])
        <div class="flex gap-3">
          <span class="grid size-8 shrink-0 place-items-center rounded-full bg-brand-50 text-sm font-medium text-brand-600 dark:bg-brand-500/15 dark:text-brand-300">{{ $loop->iteration }}</span>
          <div>
            <h3 class="font-medium dark:text-white">{{ $step }}</h3>
            <p class="mt-1 text-sm leading-5 text-gray-500 dark:text-gray-400">{{ $detail }}</p>
          </div>
        </div>
      @endforeach
    </div>
  </section>
</div>
@endsection
