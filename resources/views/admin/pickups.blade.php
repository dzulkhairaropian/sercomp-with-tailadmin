@extends('layouts.admin')

@section('title', 'Penjemputan · SerComp')
@section('page-title', 'Penjemputan')
@section('page-subtitle', staff_portal() === 'admin' ? 'Tugaskan teknisi dan pantau perjalanan perangkat ke workshop.' : 'Periksa alamat dan perbarui status setiap kali perangkat berpindah tangan.')

@section('content')
@php
  $admin = staff_portal() === 'admin';
  $routeName = staff_portal().'.pickups';
@endphp
<div class="mb-5 flex flex-wrap items-center justify-between gap-4">
  <nav class="flex gap-1 rounded-xl bg-gray-100 p-1 dark:bg-gray-800" aria-label="Filter penjemputan">
    @foreach(['active' => 'Dalam proses', 'received' => 'Sudah tiba'] as $key => $label)
      <a href="{{ portal_route($routeName, $key === 'received' ? ['filter' => $key] : []) }}"
         @class(['rounded-lg px-4 py-2 text-sm font-medium',
            ($history === ($key === 'received')) ? 'bg-white text-brand-600 shadow-theme-xs dark:bg-gray-900 dark:text-brand-300' : 'text-gray-500 hover:text-gray-800 dark:text-gray-400'])>{{ $label }}</a>
    @endforeach
  </nav>
  <form class="flex w-full gap-2 sm:w-auto" method="get" action="{{ portal_route($routeName) }}">
    @if($history)<input type="hidden" name="filter" value="received">@endif
    <input type="search" class="portal-input bg-white" name="ticket" maxlength="64" value="{{ request('ticket') }}" aria-label="Nomor tiket" placeholder="Nomor tiket">
    <button class="portal-secondary" aria-label="Cari tiket"><x-portal-icon name="search" class="size-5"/></button>
  </form>
</div>
@if(request()->filled('ticket'))
  <a class="portal-link mb-4" href="{{ portal_route($routeName, $history ? ['filter' => 'received'] : []) }}">&larr; Lihat semua penjemputan</a>
@endif
<div class="space-y-5">
  @forelse($orders as $order)
    @php
      $pickup = $order->pickup;
      $params = ['ticket' => $order->ticket_no];
      $waPhone = \App\Services\NotificationService::formatWaPhone($order->customer_phone);
      $hasAddress = $order->pickup_address && !str_starts_with($order->pickup_address, 'Alamat penjemputan akan dikonfirmasi');
    @endphp
    <article class="portal-card" id="pickup-{{ $order->id }}">
      <header class="flex flex-wrap items-center justify-between gap-3 border-b border-gray-100 px-5 py-4 sm:px-6 dark:border-gray-800">
        <div class="flex min-w-0 items-center gap-3">
          <div class="grid size-11 shrink-0 place-items-center rounded-xl bg-brand-50 text-brand-500 dark:bg-brand-500/15">
            <x-portal-icon name="truck" class="size-6"/>
          </div>
          <div class="min-w-0">
            <h2 class="font-semibold dark:text-white">{{ $order->ticket_no }}</h2>
            <p class="text-sm text-gray-500 dark:text-gray-400">{{ $order->created_at?->format('d M Y, H:i') }}</p>
          </div>
        </div>
        <span @class(['rounded-full px-3 py-1 text-sm font-medium', $history ? 'bg-success-50 text-success-700' : 'bg-brand-50 text-brand-700'])>{{ $order->pickupStatus()->value }}</span>
      </header>
      <div class="grid gap-5 p-5 text-sm sm:px-6 lg:grid-cols-2">
        <div class="min-w-0 space-y-4 break-words">
          <div>
            <p class="mb-1 text-gray-500 dark:text-gray-400">Pelanggan dan perangkat</p>
            <p class="font-semibold dark:text-white">{{ $order->customer_name }}</p>
            <p>{{ $order->device_type }} · {{ $order->device_brand }} {{ $order->device_model }}</p>
          </div>
          <div>
            <p class="mb-1 text-gray-500 dark:text-gray-400">Alamat penjemputan</p>
            <p class="whitespace-pre-line">{{ $order->pickup_address ?: 'Hubungi pelanggan untuk memastikan alamat.' }}</p>
            @unless($history)
              <div class="mt-3 flex flex-wrap gap-x-5 gap-y-2">
                @if($hasAddress)
                  <a class="portal-link" target="_blank" rel="noopener noreferrer" href="https://www.google.com/maps/search/?api=1&amp;query={{ rawurlencode($order->pickup_address) }}">
                    <x-portal-icon name="pin" class="size-4"/> Google Maps
                  </a>
                @endif
                @if($waPhone)
                  <a class="portal-link" target="_blank" rel="noopener noreferrer" href="https://wa.me/{{ $waPhone }}">WhatsApp · {{ $order->customer_phone }}</a>
                @endif
              </div>
            @endunless
          </div>
        </div>
        <div class="min-w-0 space-y-3 rounded-xl bg-gray-50 p-4 dark:bg-gray-800">
          <p class="font-medium">Teknisi penjemput</p>
          @if($admin && ! $pickup)
            <form action="{{ portal_route('admin.assign.technician', $params) }}" method="post" class="flex flex-wrap gap-2">
              @csrf
              <select aria-label="Teknisi untuk {{ $order->ticket_no }}" name="technician_id" class="portal-input flex-1 bg-white dark:bg-gray-900" required>
                <option value="">Pilih teknisi</option>
                @foreach($technicians as $tech)
                  <option value="{{ $tech->id }}" @selected($tech->id === $order->technician_id)>{{ $tech->name }}</option>
                @endforeach
              </select>
              <button class="portal-primary" @disabled($technicians->isEmpty())>{{ $order->technician_id ? 'Ubah teknisi' : 'Tugaskan' }}</button>
            </form>
            <p class="text-gray-500 dark:text-gray-400">{{ $technicians->isEmpty() ? 'Aktifkan teknisi di Data master terlebih dahulu.' : 'Teknisi memulai perjalanan dari menu Penjemputan.' }}</p>
          @else
            <p>{{ $pickup?->technician?->name ?? $order->technician?->name }}</p>
          @endif
          @if($pickup)
            <dl class="space-y-1.5 text-gray-600 dark:text-gray-300">
              @foreach(['Berangkat' => $pickup->departed_at, 'Dijemput' => $pickup->collected_at, 'Dikonfirmasi pelanggan' => $pickup->customer_confirmed_at, 'Tiba di workshop' => $pickup->received_at] as $label => $time)
                @if($time)
                  <div class="flex flex-wrap justify-between gap-x-3"><dt>{{ $label }}</dt><dd>{{ $time->format('d M Y, H:i') }}</dd></div>
                @endif
              @endforeach
            </dl>
            @if($pickup->photo_path)
              <a class="portal-link" target="_blank" rel="noopener" href="{{ portal_route($routeName.'.photo', $params) }}"><x-portal-icon name="photo" class="size-4"/> Lihat foto penjemputan</a>
            @endif
          @endif
          @if($history)
            <a class="portal-link block" href="{{ portal_route($admin ? 'admin.meja-kerja' : 'admin.workbench', $params) }}">Buka meja kerja &rarr;</a>
          @elseif(! $admin || $pickup?->collected_at)
            @php($action = ! $pickup ? 'depart' : ($pickup->collected_at ? 'receive' : 'collect'))
            <form method="post" enctype="multipart/form-data" class="space-y-3"
                  action="{{ portal_route($routeName.'.update', $params + ['action' => $action]) }}">
              @csrf
              @if($action === 'collect')
                <label class="block">
                  <span class="portal-label">Foto perangkat saat dijemput</span>
                  <input type="file" name="photo" required accept="image/jpeg,image/png,image/webp" class="block w-full text-sm file:mr-3 file:rounded-lg file:border file:border-gray-300 file:bg-white file:px-3 file:py-2 file:text-gray-800">
                  <span class="mt-1 block text-xs text-gray-500 dark:text-gray-400">JPG, PNG, atau WebP, maksimal 5 MB. Hindari wajah dan dokumen pribadi.</span>
                </label>
              @elseif($action === 'receive')
                <p>Konfirmasi hanya jika perangkat sudah diterima secara fisik di workshop.</p>
              @endif
              <button type="submit" class="portal-primary w-full">{{ match ($action) {
                'depart' => 'Mulai penjemputan', 'collect' => 'Konfirmasi perangkat dijemput', 'receive' => 'Terima di workshop'
              } }}</button>
            </form>
          @endif
        </div>
      </div>
    </article>
  @empty
    <div class="portal-card px-6 py-12 text-center">
      <x-portal-icon name="truck" class="mx-auto mb-4 size-9 text-gray-400"/>
      <h2 class="portal-title">{{ request()->filled('ticket') ? 'Tiket tidak ditemukan dalam daftar ini' : ($history ? 'Belum ada perangkat yang tiba' : 'Tidak ada penjemputan aktif') }}</h2>
    </div>
  @endforelse
  {{ $orders->links() }}
</div>
@endsection
