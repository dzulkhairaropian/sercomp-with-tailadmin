@extends('layouts.main')

@section('title', 'Demo Alur Lengkap (End-to-End) - SerComp')

@section('content')
@php
  $latestTicket = $orders->first()?->ticket_no;
@endphp

<section class="border-b border-slate-200 bg-white py-10">
  <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    <div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-end">
      <div>
        <span class="inline-flex rounded-full bg-brand-50 px-3 py-1 text-xs font-bold text-brand-600">Simulasi dengan data terpisah</span>
        <h1 class="mt-2.5 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">
          Demo Alur Lengkap SerComp
        </h1>
        <p class="mt-1.5 max-w-2xl text-sm text-slate-600">
          Coba alur servis dari reservasi sampai serah terima. Gunakan data fiktif karena tiket demo dapat dilihat pengunjung lain.
        </p>
      </div>

      <div class="flex flex-wrap gap-2">
        <a href="{{ portal_route('booking') }}" class="inline-flex items-center gap-1.5 rounded-xl bg-brand-500 px-4 py-2.5 text-xs font-bold text-white shadow-xs transition hover:bg-brand-600">
          + Mulai Reservasi Baru
        </a>
        <a href="{{ portal_route('admin.login') }}" class="inline-flex items-center gap-1.5 rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-xs font-bold text-slate-700 transition hover:bg-slate-50">
          Login Admin
        </a>
        <a href="{{ portal_route('teknisi.login') }}" class="inline-flex items-center gap-1.5 rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-xs font-bold text-slate-700 transition hover:bg-slate-50">
          Login Teknisi
        </a>
      </div>
    </div>

    <!-- Live DB Summary -->
    <div class="mt-6 grid grid-cols-2 gap-3 sm:grid-cols-4">
      <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
        <span class="block text-[11px] font-bold text-slate-500 uppercase">Tiket di Database</span>
        <strong class="mt-1 block font-mono text-2xl font-extrabold text-slate-900">{{ $stats['orders'] }}</strong>
      </div>
      <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
        <span class="block text-[11px] font-bold text-slate-500 uppercase">Cabang Workshop</span>
        <strong class="mt-1 block font-mono text-2xl font-extrabold text-slate-900">{{ $stats['branches'] }}</strong>
      </div>
      <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
        <span class="block text-[11px] font-bold text-slate-500 uppercase">Layanan Add-on</span>
        <strong class="mt-1 block font-mono text-2xl font-extrabold text-slate-900">{{ $stats['addons'] }}</strong>
      </div>
      <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
        <span class="block text-[11px] font-bold text-slate-500 uppercase">Master Sparepart</span>
        <strong class="mt-1 block font-mono text-2xl font-extrabold text-slate-900">{{ $stats['spareparts'] }}</strong>
      </div>
    </div>
  </div>
</section>

<!-- 6-Stage End-to-End Walkthrough -->
<section class="border-b border-slate-200 bg-slate-50 py-10">
  <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    <div class="mb-6">
      <h2 class="text-lg font-extrabold text-slate-900">Urutan Demo Penuh (6 Tahap)</h2>
      <p class="text-xs text-slate-500">Klik tombol pada setiap tahap untuk langsung membuka halaman terkait.</p>
    </div>

    <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
      <!-- Tahap 1 -->
      <div class="flex flex-col justify-between rounded-2xl border border-slate-200 bg-white p-5 shadow-theme-xs">
        <div>
          <span class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-brand-500 font-mono text-xs font-extrabold text-white">1</span>
          <h3 class="mt-3 text-sm font-bold text-slate-900">Landing Page &amp; Katalog</h3>
          <p class="mt-1.5 text-xs leading-relaxed text-slate-600">
            Pelanggan melihat 5 pilar transparansi, filter katalog tarif layanan, dan form pelacakan cepat.
          </p>
        </div>
        <div class="mt-4 pt-3 border-t border-slate-100">
          <a href="{{ portal_route('landing') }}" class="inline-flex items-center gap-1 text-xs font-bold text-brand-600 hover:underline">Buka Landing Page &rarr;</a>
        </div>
      </div>

      <!-- Tahap 2 -->
      <div class="flex flex-col justify-between rounded-2xl border border-slate-200 bg-white p-5 shadow-theme-xs">
        <div>
          <span class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-brand-500 font-mono text-xs font-extrabold text-white">2</span>
          <h3 class="mt-3 text-sm font-bold text-slate-900">Reservasi / Booking Unit</h3>
          <p class="mt-1.5 text-xs leading-relaxed text-slate-600">
            Isi jenis perangkat, kronologi, add-on, dan profil. Sistem menerbitkan <strong>Nomor Tiket</strong> dan <strong>4 karakter PIN Keamanan</strong>.
          </p>
        </div>
        <div class="mt-4 pt-3 border-t border-slate-100">
          <a href="{{ portal_route('booking') }}" class="inline-flex items-center gap-1 text-xs font-bold text-brand-600 hover:underline">Buka Formulir Reservasi &rarr;</a>
        </div>
      </div>

      <!-- Tahap 3 -->
      <div class="flex flex-col justify-between rounded-2xl border border-slate-200 bg-white p-5 shadow-theme-xs">
        <div>
          <span class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-slate-900 font-mono text-xs font-extrabold text-white">3</span>
          <h3 class="mt-3 text-sm font-bold text-slate-900">Admin &amp; Meja Kerja Teknisi</h3>
          <p class="mt-1.5 text-xs leading-relaxed text-slate-600">
            Admin menugaskan teknisi, lalu mengisi diagnosa meja kerja, jasa, &amp; suku cadang agar estimasi biaya terkunci dirilis ke pelanggan.
          </p>
        </div>
        <div class="mt-4 flex flex-wrap gap-3 pt-3 border-t border-slate-100">
          <a href="{{ portal_route('admin.login') }}" class="inline-flex items-center gap-1 text-xs font-bold text-slate-800 hover:underline">Login Admin &rarr;</a>
          @if($latestTicket)
            <a href="{{ portal_route('admin.meja-kerja', ['ticket' => $latestTicket]) }}" class="inline-flex items-center gap-1 text-xs font-bold text-brand-600 hover:underline">Meja Kerja ({{ $latestTicket }}) &rarr;</a>
          @endif
        </div>
      </div>

      <!-- Tahap 4 -->
      <div class="flex flex-col justify-between rounded-2xl border border-slate-200 bg-white p-5 shadow-theme-xs">
        <div>
          <span class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-brand-500 font-mono text-xs font-extrabold text-white">4</span>
          <h3 class="mt-3 text-sm font-bold text-slate-900">Persetujuan &amp; Bayar QRIS</h3>
          <p class="mt-1.5 text-xs leading-relaxed text-slate-600">
            Pelanggan membuka Portal Pelanggan, verifikasi PIN tiket, menyetujui estimasi (atau ajukan nego), lalu simulasi bayar QRIS (DP 50% / Lunas).
          </p>
        </div>
        <div class="mt-4 pt-3 border-t border-slate-100">
          <a href="{{ $latestTicket ? portal_route('user.panel', ['ticket' => $latestTicket]) : portal_route('user.panel') }}" class="inline-flex items-center gap-1 text-xs font-bold text-brand-600 hover:underline">
            Buka Portal Pelanggan {{ $latestTicket ? '(' . $latestTicket . ')' : '' }} &rarr;
          </a>
        </div>
      </div>

      <!-- Tahap 5 -->
      <div class="flex flex-col justify-between rounded-2xl border border-slate-200 bg-white p-5 shadow-theme-xs">
        <div>
          <span class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-slate-900 font-mono text-xs font-extrabold text-white">5</span>
          <h3 class="mt-3 text-sm font-bold text-slate-900">Pengerjaan, Dual Evidence &amp; Kasir</h3>
          <p class="mt-1.5 text-xs leading-relaxed text-slate-600">
            Teknisi menyelesaikan perbaikan, mengunggah 2 foto bukti purnajual, dan melakukan serah terima unit atau pelunasan di kasir.
          </p>
        </div>
        <div class="mt-4 flex flex-wrap gap-3 pt-3 border-t border-slate-100">
          <a href="{{ portal_route('admin.servis.list') }}" class="inline-flex items-center gap-1 text-xs font-bold text-slate-800 hover:underline">Daftar Servis &rarr;</a>
          <a href="{{ portal_route('admin.kasir') }}" class="inline-flex items-center gap-1 text-xs font-bold text-brand-600 hover:underline">Panel Kasir &rarr;</a>
        </div>
      </div>

      <!-- Tahap 6 -->
      <div class="flex flex-col justify-between rounded-2xl border border-slate-200 bg-white p-5 shadow-theme-xs">
        <div>
          <span class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-emerald-600 font-mono text-xs font-extrabold text-white">6</span>
          <h3 class="mt-3 text-sm font-bold text-slate-900">SLA 24 Jam, e-Warranty &amp; Invoice A4</h3>
          <p class="mt-1.5 text-xs leading-relaxed text-slate-600">
            Pelanggan mengonfirmasi unit diterima untuk mengaktifkan sertifikat garansi digital 90 hari dan mencetak Invoice A4 serta Riwayat Transaksi.
          </p>
        </div>
        <div class="mt-4 flex flex-wrap gap-3 pt-3 border-t border-slate-100">
          <a href="{{ $latestTicket ? portal_route('invoice', ['ticket' => $latestTicket]) : portal_route('invoice') }}" target="_blank" class="inline-flex items-center gap-1 text-xs font-bold text-emerald-700 hover:underline">Invoice A4 &rarr;</a>
          <a href="{{ $latestTicket ? portal_route('transaction.history', ['ticket' => $latestTicket]) : portal_route('transaction.history') }}" target="_blank" class="inline-flex items-center gap-1 text-xs font-bold text-slate-700 hover:underline">Riwayat Transaksi &rarr;</a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Live Tickets Table from DB -->
<section class="border-b border-slate-200 bg-white py-10">
  <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
      <div>
        <h2 class="text-lg font-extrabold text-slate-900">Tiket Aktif di Database</h2>
        <p class="text-xs text-slate-500">Data langsung dari tabel <code>service_orders</code>. Pilih tiket mana saja untuk menguji panel pelanggan atau meja kerja.</p>
      </div>
      <a href="{{ portal_route('booking') }}" class="rounded-xl bg-brand-500 px-3.5 py-2 text-xs font-bold text-white hover:bg-brand-600">+ Buat Tiket Baru</a>
    </div>

    <div class="overflow-x-auto rounded-2xl border border-slate-200">
      <table class="w-full text-left text-xs">
        <thead class="bg-slate-50 text-[11px] font-bold text-slate-500 uppercase">
          <tr>
            <th class="px-4 py-3">Nomor Tiket</th>
            <th class="px-4 py-3">Pelanggan</th>
            <th class="px-4 py-3">Perangkat</th>
            <th class="px-4 py-3">Status</th>
            <th class="px-4 py-3">Teknisi</th>
            <th class="px-4 py-3 text-right">Aksi Cepat</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
          @forelse($orders as $order)
            <tr class="hover:bg-slate-50/70">
              <td class="px-4 py-3 font-mono font-bold text-brand-600">{{ $order->ticket_no }}</td>
              <td class="px-4 py-3 font-semibold text-slate-800">{{ $order->customer?->name ?? '-' }}</td>
              <td class="px-4 py-3 text-slate-600">{{ $order->device_type }} {{ $order->device_brand }} {{ $order->device_model }}</td>
              <td class="px-4 py-3">
                <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-[11px] font-semibold text-slate-700">
                  {{ $order->awaitingPickup() ? $order->pickupStatus()->value : $order->order_status }}
                </span>
              </td>
              <td class="px-4 py-3 text-slate-600">{{ $order->technician?->name ?? 'Belum ditugaskan' }}</td>
              <td class="px-4 py-3 text-right">
                <div class="inline-flex flex-wrap justify-end gap-1.5">
                  <a href="{{ portal_route('user.panel', ['ticket' => $order->ticket_no]) }}" class="rounded-lg border border-brand-500 px-2.5 py-1 text-[11px] font-semibold text-brand-600 hover:bg-brand-50">Portal User</a>
                  <a href="{{ portal_route('admin.meja-kerja', ['ticket' => $order->ticket_no]) }}" class="rounded-lg border border-slate-300 px-2.5 py-1 text-[11px] font-semibold text-slate-700 hover:bg-slate-100">Meja Kerja</a>
                  <a href="{{ portal_route('invoice', ['ticket' => $order->ticket_no]) }}" target="_blank" class="rounded-lg border border-slate-200 px-2.5 py-1 text-[11px] font-semibold text-slate-600 hover:bg-slate-100">Invoice</a>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="px-4 py-8 text-center text-slate-500">
                Belum ada tiket di database. <a href="{{ portal_route('booking') }}" class="font-bold text-brand-600 hover:underline">Buat reservasi pertama di sini</a>.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    @if($staff->isNotEmpty())
      <div class="mt-8 rounded-2xl border border-slate-200 bg-slate-50 p-5">
        <h3 class="text-sm font-bold text-slate-900">Akun Staf Workshop Terdaftar</h3>
        <p class="mt-0.5 mb-3 text-xs text-slate-500">Gunakan akun berikut saat masuk melalui <a href="{{ portal_route('admin.login') }}" class="font-semibold text-brand-600 hover:underline">login admin</a> atau <a href="{{ portal_route('teknisi.login') }}" class="font-semibold text-brand-600 hover:underline">login teknisi</a>.</p>
        <div class="grid grid-cols-1 gap-2.5 sm:grid-cols-2 lg:grid-cols-3">
          @foreach($staff as $member)
            <div class="flex items-center justify-between rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-xs">
              <div>
                <strong class="block text-slate-900">{{ $member->name }}</strong>
                <span class="font-mono text-[11px] text-slate-500">{{ $member->email }}</span>
              </div>
              <span class="rounded-full bg-brand-50 px-2.5 py-0.5 text-[10px] font-bold text-brand-600 uppercase">{{ $member->role }}</span>
            </div>
          @endforeach
        </div>
      </div>
    @endif
  </div>
</section>
@endsection
