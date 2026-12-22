@extends('layouts.admin')

@section('title', 'Dashboard Admin · SerComp')
@section('page-title', 'Ringkasan workshop')
@section('page-subtitle', 'Pantau antrean, transaksi, dan pelanggan.')

@section('page-actions')
  <a href="{{ portal_route('admin.export.bi') }}" class="portal-secondary"><x-portal-icon name="download" class="size-4"/> Ekspor CSV</a>
  <a href="{{ portal_route('booking') }}" class="portal-primary"><x-portal-icon name="add" class="size-5"/> Tiket baru</a>
@endsection

@section('content')
@php
  $metrics = [
    ['ticket', 'Total tiket', $totalOrders, 'blue'],
    ['clock', 'Menunggu persetujuan', $waitingApproval, 'amber'],
    ['tool', 'Dalam perbaikan', $inProgress, 'violet'],
    ['check', 'Servis selesai', $completed, 'green'],
  ];
  $segments = [
    ['Setia', $countSetia, 'bg-brand-500'],
    ['Aktif', $countAktif, 'bg-sky-400'],
    ['Prospek', $countTanyaTanya, 'bg-amber-400'],
  ];
@endphp
<div class="space-y-5 sm:space-y-6">
  <x-portal-metrics :metrics="$metrics"/>
  <div class="grid gap-5 lg:grid-cols-2 sm:gap-6">
    <section class="portal-card p-5 sm:p-6">
      <div class="flex items-center justify-between gap-2">
        <h2 class="portal-title">Pendapatan servis</h2>
        <a href="{{ portal_route('admin.kasir') }}" class="portal-link">Kasir <x-portal-icon name="arrow" class="size-4"/></a>
      </div>
      <p class="mt-4 text-3xl font-semibold tracking-tight tabular-nums dark:text-white">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
      <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Total faktur yang sudah lunas</p>
      <div class="mt-5 flex flex-wrap gap-x-6 gap-y-2 border-t border-gray-100 pt-4 text-sm text-gray-500 dark:border-gray-800 dark:text-gray-400">
        <a class="hover:text-brand-500" href="{{ portal_route('admin.servis.list') }}"><strong class="text-gray-800 dark:text-white">{{ $inAnalysis }}</strong> tiket masuk dan pemeriksaan</a>
        <a class="hover:text-brand-500" href="{{ portal_route('admin.servis.list', ['negotiation' => 'Requested']) }}"><strong class="text-gray-800 dark:text-white">{{ $waitingNego }}</strong> permintaan negosiasi</a>
      </div>
    </section>
    <section class="portal-card p-5 sm:p-6">
      <div class="flex items-center justify-between gap-2">
        <h2 class="portal-title">Segmen pelanggan</h2>
        <a href="{{ portal_route('admin.crm') }}" class="portal-link">Buka CRM <x-portal-icon name="arrow" class="size-4"/></a>
      </div>
      <p class="mt-4 text-3xl font-semibold tabular-nums dark:text-white">{{ $totalCustomers }} <span class="text-sm font-normal text-gray-500 dark:text-gray-400">pelanggan</span></p>
      <div class="mt-4 flex h-3 overflow-hidden rounded-full bg-gray-100 dark:bg-gray-800" aria-hidden="true">
        @foreach($segments as [$label, $count, $color])
          <div class="{{ $color }}" style="width: {{ $count * 100 / max(1, $totalCustomers) }}%"></div>
        @endforeach
      </div>
      <div class="mt-5 flex flex-wrap gap-x-6 gap-y-2 text-sm text-gray-500 dark:text-gray-400">
        @foreach($segments as [$label, $count, $color])
          <span class="flex items-center gap-2"><i class="size-2.5 rounded-full {{ $color }}"></i>{{ $label }} <strong class="text-gray-800 dark:text-white">{{ $count }}</strong></span>
        @endforeach
      </div>
    </section>
  </div>
  <x-ticket-list :tickets="$recentTickets"/>
</div>
@endsection
