@extends('layouts.admin')

@section('title', 'Manajemen Pelanggan CRM & Tugas BI - SerComp')
@section('page-title', 'Customer Relationship Management (CRM)')
@section('page-subtitle', 'Segmentasi pelanggan setia, prospek tanya-tanya, dan pelacakan detail riwayat servis untuk Business Intelligence.')

@section('page-actions')
  <button type="button" @click="$dispatch('open-add-customer')" class="inline-flex items-center gap-1.5 rounded-xl bg-brand-500 px-4 py-2 text-xs font-semibold text-white shadow-theme-xs transition hover:bg-brand-600">
    + Tambah Akun Pelanggan
  </button>
  <a href="{{ portal_route('admin.bi.export') }}" class="inline-flex items-center gap-1.5 rounded-xl border border-gray-200 bg-white px-3.5 py-2 text-xs font-semibold text-gray-700 shadow-theme-xs transition hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300">
    Export Dataset BI (.csv)
  </a>
@endsection

@section('content')
<div x-data="{ addCustomerModal: false, custType: 'Personal' }" @open-add-customer.window="addCustomerModal = true">
  <!-- 4 KPI Cards -->
  <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
    <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-gray-950">
      <p class="text-xs font-medium text-gray-500 dark:text-gray-400">Total Database Pelanggan</p>
      <h3 class="mt-1.5 font-mono text-2xl font-bold text-gray-900 dark:text-white">{{ $countTotal ?? 0 }} <span class="text-xs font-normal text-gray-400">Orang</span></h3>
      <div class="mt-2 flex gap-2 text-[11px]">
        <span class="rounded bg-gray-100 px-2 py-0.5 font-medium text-gray-700 dark:bg-gray-800 dark:text-gray-300">Personal: {{ $countPersonal ?? 0 }}</span>
        <span class="rounded bg-gray-100 px-2 py-0.5 font-medium text-gray-700 dark:bg-gray-800 dark:text-gray-300">Company: {{ $countCompany ?? 0 }}</span>
      </div>
    </div>

    <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-gray-950">
      <p class="text-xs font-medium text-gray-500 dark:text-gray-400">Customer Setia (Loyal)</p>
      <h3 class="mt-1.5 font-mono text-2xl font-bold text-gray-900 dark:text-white">{{ $countSetia ?? 0 }} <span class="text-xs font-normal text-gray-400">Orang</span></h3>
      <p class="mt-2 text-[11px] text-gray-400">Repeat order &ge; 2x / omzet &ge; Rp 750rb</p>
    </div>

    <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-gray-950">
      <p class="text-xs font-medium text-gray-500 dark:text-gray-400">Customer Aktif (Reguler)</p>
      <h3 class="mt-1.5 font-mono text-2xl font-bold text-gray-900 dark:text-white">{{ $countAktif ?? 0 }} <span class="text-xs font-normal text-gray-400">Orang</span></h3>
      <p class="mt-2 text-[11px] text-gray-400">1 order sedang/telah selesai</p>
    </div>

    <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-gray-950">
      <p class="text-xs font-medium text-gray-500 dark:text-gray-400">Tanya-tanya Aja (Leads)</p>
      <h3 class="mt-1.5 font-mono text-2xl font-bold text-gray-900 dark:text-white">{{ $countTanya ?? 0 }} <span class="text-xs font-normal text-gray-400">Orang</span></h3>
      <p class="mt-2 text-[11px] text-gray-400">Booking awal / batal tanpa bayar</p>
    </div>
  </div>

  <!-- Filter & Search -->
  <div class="mb-6 rounded-2xl border border-gray-200 bg-white p-4 shadow-theme-xs dark:border-gray-800 dark:bg-gray-950">
    <form action="{{ portal_route('admin.crm') }}" method="GET" class="grid grid-cols-1 gap-3 md:grid-cols-12">
      <div class="md:col-span-5">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama pelanggan, perusahaan, telepon..." class="h-10 w-full rounded-xl border border-gray-200 bg-gray-50 px-3.5 text-xs text-gray-800 focus:border-brand-500 focus:bg-white focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white" />
      </div>
      <div class="md:col-span-3">
        <select name="type" onchange="this.form.submit()" class="h-10 w-full rounded-xl border border-gray-200 bg-gray-50 px-3 text-xs text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
          <option value="">-- Semua Tipe Pelanggan --</option>
          <option value="Personal" {{ request('type') === 'Personal' ? 'selected' : '' }}>Personal / Perorangan</option>
          <option value="Company" {{ request('type') === 'Company' ? 'selected' : '' }}>Company / Perusahaan</option>
        </select>
      </div>
      <div class="md:col-span-3">
        <select name="segment" onchange="this.form.submit()" class="h-10 w-full rounded-xl border border-gray-200 bg-gray-50 px-3 text-xs text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
          <option value="">-- Semua Segmentasi CRM --</option>
          <option value="Customer Setia" {{ request('segment') === 'Customer Setia' ? 'selected' : '' }}>Customer Setia (Loyal)</option>
          <option value="Customer Aktif" {{ request('segment') === 'Customer Aktif' ? 'selected' : '' }}>Customer Aktif (Reguler)</option>
          <option value="Tanya-tanya Aja (Leads)" {{ request('segment') === 'Tanya-tanya Aja (Leads)' ? 'selected' : '' }}>Tanya-tanya Aja (Leads)</option>
        </select>
      </div>
      <div class="flex items-center md:col-span-1 md:justify-end">
        <a href="{{ portal_route('admin.crm') }}" class="rounded-xl border border-gray-200 px-3.5 py-2 text-xs font-semibold text-gray-600 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300">Reset</a>
      </div>
    </form>
  </div>

  <!-- Table -->
  <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-theme-xs dark:border-gray-800 dark:bg-gray-950">
    <div class="border-b border-gray-100 px-6 py-4 dark:border-gray-800">
      <h3 class="text-base font-bold text-gray-900 dark:text-white">Daftar Pelanggan &amp; Analisis LTV</h3>
      <p class="text-xs text-gray-500 dark:text-gray-400">Klasifikasi perilaku pelanggan untuk kampanye promosi dan pelaporan BI</p>
    </div>

    <div class="overflow-x-auto">
      <table class="w-full text-left text-xs">
        <thead class="border-b border-gray-100 bg-gray-50 text-[11px] font-bold tracking-wider text-gray-500 uppercase dark:border-gray-800 dark:bg-gray-900 dark:text-gray-400">
          <tr>
            <th class="px-5 py-3.5">Nama Pelanggan</th>
            <th class="px-5 py-3.5">Tipe</th>
            <th class="px-5 py-3.5">Kontak</th>
            <th class="px-5 py-3.5">Segmentasi</th>
            <th class="px-5 py-3.5">Frekuensi</th>
            <th class="px-5 py-3.5">Total Transaksi</th>
            <th class="px-5 py-3.5">Perangkat</th>
            <th class="px-5 py-3.5 text-right">Aksi CS</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
          @forelse($customers as $c)
            <tr class="hover:bg-gray-50/70 dark:hover:bg-white/2">
              <td class="px-5 py-4">
                <strong class="block text-gray-900 dark:text-white">{{ $c->name }}</strong>
                @if($c->customer_type === 'Company' && !empty($c->company_name))
                  <span class="block text-[11px] font-semibold text-brand-600 dark:text-brand-400">{{ $c->company_name }}</span>
                @endif
                <span class="text-[11px] text-gray-400">Member sejak {{ $c->created_at?->format('d M Y') }}</span>
              </td>
              <td class="px-5 py-4">
                @if($c->customer_type === 'Company')
                  <span class="inline-flex rounded-md bg-gray-800 px-2 py-0.5 text-[11px] font-semibold text-white dark:bg-gray-700">Company</span>
                @else
                  <span class="inline-flex rounded-md border border-gray-200 bg-gray-50 px-2 py-0.5 text-[11px] font-semibold text-gray-600 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300">Personal</span>
                @endif
              </td>
              <td class="px-5 py-4">
                <span class="block font-mono text-gray-800 dark:text-gray-200">{{ $c->phone }}</span>
                <span class="block text-[11px] text-gray-400">{{ $c->email }}</span>
              </td>
              <td class="px-5 py-4">
                @php
                  $segClass = match($c->segment) {
                    'Customer Setia' => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-500/20 dark:text-emerald-300',
                    'Customer Aktif' => 'bg-brand-100 text-brand-800 dark:bg-brand-500/20 dark:text-brand-300',
                    default => 'bg-amber-100 text-amber-800 dark:bg-amber-500/20 dark:text-amber-300',
                  };
                @endphp
                <span class="inline-flex rounded-full px-2.5 py-0.5 text-[11px] font-bold {{ $segClass }}">{{ $c->segment }}</span>
              </td>
              <td class="px-5 py-4">
                <strong class="block text-gray-900 dark:text-white">{{ $c->total_orders }} Order</strong>
                <span class="text-[10px] text-gray-400">{{ $c->paid_orders }} Lunas &bull; {{ $c->cancelled_orders }} Batal</span>
              </td>
              <td class="px-5 py-4 font-mono font-bold text-brand-600 dark:text-brand-400">
                Rp {{ number_format($c->total_spent, 0, ',', '.') }}
              </td>
              <td class="px-5 py-4">
                @forelse($c->devices ?? [] as $d)
                  <span class="mb-1 inline-block rounded border border-gray-200 bg-gray-50 px-1.5 py-0.5 text-[10px] text-gray-700 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300">{{ $d }}</span>
                @empty
                  <span class="text-gray-400">Belum ada servis</span>
                @endforelse
              </td>
              <td class="px-5 py-4 text-right">
                @php
                  $cleanPhone = preg_replace('/[^0-9]/', '', $c->phone);
                  if (str_starts_with($cleanPhone, '0')) $cleanPhone = '62' . substr($cleanPhone, 1);
                  $waText = rawurlencode("Halo Kak {$c->name}, terima kasih telah menjadi bagian dari keluarga SerComp. Ada kendala pada laptop/PC yang bisa kami bantu?");
                @endphp
                <a href="https://wa.me/{{ $cleanPhone }}?text={{ $waText }}" target="_blank" rel="noopener noreferrer" class="inline-flex rounded-lg border border-emerald-300 px-3 py-1.5 text-[11px] font-semibold text-emerald-700 transition hover:bg-emerald-50 dark:border-emerald-800 dark:text-emerald-400">
                  WA CS
                </a>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="8" class="px-6 py-8 text-center text-gray-500 dark:text-gray-400">Tidak ada data pelanggan yang sesuai dengan filter pencarian.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  <!-- Add Customer Modal -->
  <div x-show="addCustomerModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900/60 p-4 backdrop-blur-xs">
    <div @click.outside="addCustomerModal = false" class="w-full max-w-lg rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-lg dark:border-gray-800 dark:bg-gray-900">
      <h3 class="text-base font-bold text-gray-900 dark:text-white">Tambah Akun Pelanggan Khusus</h3>
      <form action="{{ portal_route('admin.crm.store') }}" method="POST" class="mt-4 space-y-4 text-xs">
        @csrf
        <div>
          <label class="mb-1.5 block font-semibold text-gray-600 uppercase dark:text-gray-300">Tipe Pelanggan</label>
          <div class="flex gap-4">
            <label class="flex items-center gap-2"><input type="radio" name="customer_type" value="Personal" x-model="custType" /> Personal</label>
            <label class="flex items-center gap-2"><input type="radio" name="customer_type" value="Company" x-model="custType" /> Company / Korporasi</label>
          </div>
        </div>
        <div x-show="custType === 'Company'" x-cloak>
          <label class="mb-1 block font-semibold text-gray-600 uppercase dark:text-gray-300">Nama Perusahaan / Instansi</label>
          <input type="text" name="company_name" placeholder="PT Solusi Digital Nusantara" class="h-10 w-full rounded-xl border border-gray-300 bg-white px-3 dark:border-gray-700 dark:bg-gray-950 dark:text-white" />
        </div>
        <div>
          <label class="mb-1 block font-semibold text-gray-600 uppercase dark:text-gray-300">Nama Kontak / PIC</label>
          <input type="text" name="name" required class="h-10 w-full rounded-xl border border-gray-300 bg-white px-3 dark:border-gray-700 dark:bg-gray-950 dark:text-white" />
        </div>
        <div>
          <label class="mb-1 block font-semibold text-gray-600 uppercase dark:text-gray-300">Nomor WhatsApp / HP Aktif</label>
          <input type="tel" name="phone" placeholder="081234567890" required class="h-10 w-full rounded-xl border border-gray-300 bg-white px-3 font-mono dark:border-gray-700 dark:bg-gray-950 dark:text-white" />
        </div>
        <div>
          <label class="mb-1 block font-semibold text-gray-600 uppercase dark:text-gray-300">Email (Opsional)</label>
          <input type="email" name="email" class="h-10 w-full rounded-xl border border-gray-300 bg-white px-3 dark:border-gray-700 dark:bg-gray-950 dark:text-white" />
        </div>
        <div>
          <label class="mb-1 block font-semibold text-gray-600 uppercase dark:text-gray-300">Catatan CRM</label>
          <textarea name="notes" rows="2" class="w-full rounded-xl border border-gray-300 bg-white p-3 dark:border-gray-700 dark:bg-gray-950 dark:text-white"></textarea>
        </div>
        <div class="flex justify-end gap-2 pt-2">
          <button type="button" @click="addCustomerModal = false" class="rounded-xl border border-gray-200 px-4 py-2 font-semibold text-gray-600 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300">Batal</button>
          <button type="submit" class="rounded-xl bg-brand-500 px-4 py-2 font-semibold text-white hover:bg-brand-600">Simpan ke CRM</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection
