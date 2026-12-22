@extends('layouts.admin')

@section('title', 'Master Data Modular - SerComp')
@section('page-title', 'Master Data Modular')
@section('page-subtitle', 'Kelola referensi kategori, layanan add-on, cabang workshop, serta akun teknisi & staf secara terpusat.')

@section('page-actions')
  <a href="{{ portal_route('admin.sparepart.index') }}" class="inline-flex items-center gap-1.5 rounded-xl border border-gray-200 bg-white px-3.5 py-2 text-xs font-semibold text-gray-700 shadow-theme-xs hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300">
    Master Suku Cadang ({{ $sparepartsCount ?? 0 }}) &rarr;
  </a>
@endsection

@section('content')
<div
  x-data="{
    activeTab: '{{ $tab ?? 'categories' }}',
    catModal: false, catEdit: false, catAction: '', catName: '', catType: 'sparepart', catDesc: '',
    addonModal: false, addonEdit: false, addonAction: '', addonCode: '', addonName: '', addonPrice: 50000, addonDesc: '', addonActive: true,
    branchModal: false, branchEdit: false, branchAction: '', branchCode: '', branchName: '', branchAddr: '', branchPhone: '', branchActive: true,
    staffModal: false, staffEdit: false, staffAction: '', staffName: '', staffEmail: '', staffCode: '', staffRole: 'technician', staffPhone: '', staffSpec: '', staffActive: true,
    statusModal: false, statusAction: '', statusName: '', statusStep: 1, statusBadge: 'gray', statusDesc: '', statusOrder: 1, statusActive: true,
    stockStatusModal: false, stockStatusAction: '', stockStatusName: '', stockStatusMin: 0, stockStatusMax: '', stockStatusBadge: 'gray', stockStatusOrder: 1, stockStatusActive: true,
    pmModal: false, pmEdit: false, pmAction: '', pmCode: '', pmName: '', pmChannel: 'cashier', pmActive: true,
    lookupModal: false, lookupGroup: 'lead_source', lookupCode: '', lookupName: '',

    openCatAdd() {
      this.catEdit = false; this.catAction = '{{ portal_route('admin.master.categories.store') }}';
      this.catName = ''; this.catType = 'sparepart'; this.catDesc = ''; this.catModal = true;
    },
    openCatEdit(id, name, type, desc) {
      this.catEdit = true; this.catAction = '{{ portal_route('admin.master.categories.update', ['id' => '__id__']) }}'.replace('__id__', id);
      this.catName = name; this.catType = type; this.catDesc = desc || ''; this.catModal = true;
    },
    openAddonAdd() {
      this.addonEdit = false; this.addonAction = '{{ portal_route('admin.master.addons.store') }}';
      this.addonCode = ''; this.addonName = ''; this.addonPrice = 50000; this.addonDesc = ''; this.addonActive = true; this.addonModal = true;
    },
    openAddonEdit(id, code, name, price, desc, active) {
      this.addonEdit = true; this.addonAction = '{{ portal_route('admin.master.addons.update', ['id' => '__id__']) }}'.replace('__id__', id);
      this.addonCode = code; this.addonName = name; this.addonPrice = price; this.addonDesc = desc || ''; this.addonActive = active; this.addonModal = true;
    },
    openBranchAdd() {
      this.branchEdit = false; this.branchAction = '{{ portal_route('admin.master.branches.store') }}';
      this.branchCode = ''; this.branchName = ''; this.branchAddr = ''; this.branchPhone = ''; this.branchActive = true; this.branchModal = true;
    },
    openBranchEdit(id, code, name, addr, phone, active) {
      this.branchEdit = true; this.branchAction = '{{ portal_route('admin.master.branches.update', ['id' => '__id__']) }}'.replace('__id__', id);
      this.branchCode = code; this.branchName = name; this.branchAddr = addr || ''; this.branchPhone = phone || ''; this.branchActive = active; this.branchModal = true;
    },
    openStaffAdd() {
      this.staffEdit = false; this.staffAction = '{{ portal_route('admin.master.staff.store') }}';
      this.staffName = ''; this.staffEmail = ''; this.staffCode = ''; this.staffRole = 'technician'; this.staffPhone = ''; this.staffSpec = ''; this.staffActive = true; this.staffModal = true;
    },
    openStaffEdit(id, name, email, code, role, phone, spec, active) {
      this.staffEdit = true; this.staffAction = '{{ portal_route('admin.master.staff.update', ['id' => '__id__']) }}'.replace('__id__', id);
      this.staffName = name; this.staffEmail = email; this.staffCode = code; this.staffRole = role; this.staffPhone = phone || ''; this.staffSpec = spec || ''; this.staffActive = active; this.staffModal = true;
    },
    openStatusEdit(id, name, step, badge, desc, order, active) {
      this.statusAction = '{{ portal_route('admin.master.statuses.update', ['id' => '__id__']) }}'.replace('__id__', id);
      this.statusName = name; this.statusStep = step; this.statusBadge = badge; this.statusDesc = desc || ''; this.statusOrder = order; this.statusActive = active; this.statusModal = true;
    },
    openStockStatusEdit(id, name, minQty, maxQty, badge, order, active) {
      this.stockStatusAction = '{{ portal_route('admin.master.stock-statuses.update', ['id' => '__id__']) }}'.replace('__id__', id);
      this.stockStatusName = name; this.stockStatusMin = minQty; this.stockStatusMax = maxQty === null ? '' : maxQty; this.stockStatusBadge = badge; this.stockStatusOrder = order; this.stockStatusActive = active; this.stockStatusModal = true;
    },
    openPmAdd() {
      this.pmEdit = false; this.pmAction = '{{ portal_route('admin.master.payment-methods.store') }}';
      this.pmCode = ''; this.pmName = ''; this.pmChannel = 'cashier'; this.pmActive = true; this.pmModal = true;
    },
    openPmEdit(id, code, name, channel, active) {
      this.pmEdit = true; this.pmAction = '{{ portal_route('admin.master.payment-methods.update', ['id' => '__id__']) }}'.replace('__id__', id);
      this.pmCode = code; this.pmName = name; this.pmChannel = channel; this.pmActive = active; this.pmModal = true;
    }
  }"
>
  <!-- Summary Pills (7 Master Modules) -->
  <div class="mb-6 grid grid-cols-2 gap-3 sm:grid-cols-4 xl:grid-cols-7">
    <button type="button" @click="activeTab = 'categories'" :class="activeTab === 'categories' ? 'border-brand-500 ring-2 ring-brand-500/20' : 'border-gray-200 dark:border-gray-800'" class="rounded-2xl border bg-white p-3.5 text-left shadow-theme-xs transition dark:bg-gray-950">
      <div class="flex items-center justify-between">
        <span class="text-[11px] font-medium text-gray-500 dark:text-gray-400">Kategori</span>
        <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
      </div>
      <h3 class="mt-1 font-mono text-xl font-bold text-gray-900 dark:text-white">{{ $categories->count() }}</h3>
    </button>
    <button type="button" @click="activeTab = 'addons'" :class="activeTab === 'addons' ? 'border-brand-500 ring-2 ring-brand-500/20' : 'border-gray-200 dark:border-gray-800'" class="rounded-2xl border bg-white p-3.5 text-left shadow-theme-xs transition dark:bg-gray-950">
      <div class="flex items-center justify-between">
        <span class="text-[11px] font-medium text-gray-500 dark:text-gray-400">Add-on</span>
        <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
      </div>
      <h3 class="mt-1 font-mono text-xl font-bold text-gray-900 dark:text-white">{{ $addons->count() }}</h3>
    </button>
    <button type="button" @click="activeTab = 'branches'" :class="activeTab === 'branches' ? 'border-brand-500 ring-2 ring-brand-500/20' : 'border-gray-200 dark:border-gray-800'" class="rounded-2xl border bg-white p-3.5 text-left shadow-theme-xs transition dark:bg-gray-950">
      <div class="flex items-center justify-between">
        <span class="text-[11px] font-medium text-gray-500 dark:text-gray-400">Cabang</span>
        <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
      </div>
      <h3 class="mt-1 font-mono text-xl font-bold text-gray-900 dark:text-white">{{ $branches->count() }}</h3>
    </button>
    <button type="button" @click="activeTab = 'staff'" :class="activeTab === 'staff' ? 'border-brand-500 ring-2 ring-brand-500/20' : 'border-gray-200 dark:border-gray-800'" class="rounded-2xl border bg-white p-3.5 text-left shadow-theme-xs transition dark:bg-gray-950">
      <div class="flex items-center justify-between">
        <span class="text-[11px] font-medium text-gray-500 dark:text-gray-400">Teknisi &amp; Staf</span>
        <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
      </div>
      <h3 class="mt-1 font-mono text-xl font-bold text-gray-900 dark:text-white">{{ $staff->count() }}</h3>
    </button>
    <button type="button" @click="activeTab = 'statuses'" :class="activeTab === 'statuses' ? 'border-brand-500 ring-2 ring-brand-500/20' : 'border-gray-200 dark:border-gray-800'" class="rounded-2xl border bg-white p-3.5 text-left shadow-theme-xs transition dark:bg-gray-950">
      <div class="flex items-center justify-between">
        <span class="text-[11px] font-medium text-gray-500 dark:text-gray-400">Status Servis</span>
        <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
      </div>
      <h3 class="mt-1 font-mono text-xl font-bold text-gray-900 dark:text-white">{{ $statuses->count() }}</h3>
    </button>
    <button type="button" @click="activeTab = 'payment-methods'" :class="activeTab === 'payment-methods' ? 'border-brand-500 ring-2 ring-brand-500/20' : 'border-gray-200 dark:border-gray-800'" class="rounded-2xl border bg-white p-3.5 text-left shadow-theme-xs transition dark:bg-gray-950">
      <div class="flex items-center justify-between">
        <span class="text-[11px] font-medium text-gray-500 dark:text-gray-400">Pembayaran</span>
        <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
      </div>
      <h3 class="mt-1 font-mono text-xl font-bold text-gray-900 dark:text-white">{{ $paymentMethods->count() }}</h3>
    </button>
    <button type="button" @click="activeTab = 'lookups'" :class="activeTab === 'lookups' ? 'border-brand-500 ring-2 ring-brand-500/20' : 'border-gray-200 dark:border-gray-800'" class="rounded-2xl border bg-white p-3.5 text-left shadow-theme-xs transition dark:bg-gray-950">
      <div class="flex items-center justify-between">
        <span class="text-[11px] font-medium text-gray-500 dark:text-gray-400">Referensi BI</span>
        <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
      </div>
      <h3 class="mt-1 font-mono text-xl font-bold text-gray-900 dark:text-white">{{ $leadSources->count() + $symptomCategories->count() + $faultCategories->count() }}</h3>
    </button>
  </div>

  <!-- TAB 1: CATEGORIES -->
  <div x-show="activeTab === 'categories'" x-cloak class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-theme-xs dark:border-gray-800 dark:bg-gray-950">
    <div class="flex items-center justify-between border-b border-gray-100 px-6 py-4 dark:border-gray-800">
      <div>
        <h3 class="text-base font-bold text-gray-900 dark:text-white">Master Kategori</h3>
        <p class="text-xs text-gray-500 dark:text-gray-400">Kategori untuk sparepart, segmen perangkat, dan jalur layanan.</p>
      </div>
      <button type="button" @click="openCatAdd()" class="rounded-xl bg-brand-500 px-3.5 py-2 text-xs font-semibold text-white hover:bg-brand-600">+ Tambah Kategori</button>
    </div>
    <div class="overflow-x-auto">
      <table class="w-full text-left text-xs">
        <thead class="border-b border-gray-100 bg-gray-50 text-[11px] font-bold text-gray-500 uppercase dark:border-gray-800 dark:bg-gray-900 dark:text-gray-400">
          <tr>
            <th class="px-6 py-3">Nama Kategori</th>
            <th class="px-6 py-3">Slug</th>
            <th class="px-6 py-3">Tipe</th>
            <th class="px-6 py-3">Deskripsi</th>
            <th class="px-6 py-3 text-right">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
          @foreach($categories as $c)
            <tr class="hover:bg-gray-50/70 dark:hover:bg-white/2">
              <td class="px-6 py-3.5 font-semibold text-gray-900 dark:text-white">
                <span class="inline-flex items-center gap-2">
                  @if($c->type === 'sparepart')
                    <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                  @elseif($c->type === 'device')
                    <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                  @else
                    <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 4a2 2 0 114 0v1a1 1 0 001 1h3a1 1 0 011 1v3a1 1 0 01-1 1h-1a2 2 0 100 4h1a1 1 0 011 1v3a1 1 0 01-1 1h-3a1 1 0 01-1-1v-1a2 2 0 10-4 0v1a1 1 0 01-1 1H7a1 1 0 01-1-1v-3a1 1 0 00-1-1H4a2 2 0 110-4h1a1 1 0 001-1V7a1 1 0 011-1h3a1 1 0 001-1V4z"/></svg>
                  @endif
                  {{ $c->name }}
                </span>
              </td>
              <td class="px-6 py-3.5 font-mono text-gray-500">{{ $c->slug }}</td>
              <td class="px-6 py-3.5"><span class="rounded-full bg-brand-50 px-2.5 py-0.5 text-[11px] font-bold text-brand-700 dark:bg-brand-500/15 dark:text-brand-400">{{ ucfirst($c->type) }}</span></td>
              <td class="max-w-xs truncate px-6 py-3.5 text-gray-500 dark:text-gray-400">{{ $c->description ?? '-' }}</td>
              <td class="px-6 py-3.5 text-right">
                <div class="inline-flex gap-1.5">
                  <button type="button" @click="openCatEdit({{ $c->id }}, '{{ addslashes($c->name) }}', '{{ $c->type }}', '{{ addslashes($c->description ?? '') }}')" class="rounded-lg border border-gray-200 px-2.5 py-1 text-[11px] font-semibold text-gray-700 dark:border-gray-700 dark:text-gray-300">Edit</button>
                  <form action="{{ portal_route('admin.master.categories.destroy', $c->id) }}" method="POST" onsubmit="return scConfirmSubmit(event, 'Hapus kategori ini?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="rounded-lg border border-red-200 px-2.5 py-1 text-[11px] font-semibold text-red-600 hover:bg-red-50 dark:border-red-900/40 dark:text-red-400">Hapus</button>
                  </form>
                </div>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>

  <!-- TAB 2: ADD-ONS -->
  <div x-show="activeTab === 'addons'" x-cloak class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-theme-xs dark:border-gray-800 dark:bg-gray-950">
    <div class="flex items-center justify-between border-b border-gray-100 px-6 py-4 dark:border-gray-800">
      <div>
        <h3 class="text-base font-bold text-gray-900 dark:text-white">Master Layanan Tambahan (Add-on)</h3>
        <p class="text-xs text-gray-500 dark:text-gray-400">Layanan perawatan tambahan yang tampil otomatis di form reservasi.</p>
      </div>
      <button type="button" @click="openAddonAdd()" class="rounded-xl bg-brand-500 px-3.5 py-2 text-xs font-semibold text-white hover:bg-brand-600">+ Tambah Add-on</button>
    </div>
    <div class="overflow-x-auto">
      <table class="w-full text-left text-xs">
        <thead class="border-b border-gray-100 bg-gray-50 text-[11px] font-bold text-gray-500 uppercase dark:border-gray-800 dark:bg-gray-900 dark:text-gray-400">
          <tr>
            <th class="px-6 py-3">Kode</th>
            <th class="px-6 py-3">Nama Layanan</th>
            <th class="px-6 py-3">Tarif</th>
            <th class="px-6 py-3">Status</th>
            <th class="px-6 py-3 text-right">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
          @foreach($addons as $a)
            <tr class="hover:bg-gray-50/70 dark:hover:bg-white/2">
              <td class="px-6 py-3.5 font-mono font-bold text-brand-600 dark:text-brand-400">{{ $a->code }}</td>
              <td class="px-6 py-3.5">
                <strong class="block text-gray-900 dark:text-white">{{ $a->name }}</strong>
                <span class="text-[11px] text-gray-400">{{ $a->description }}</span>
              </td>
              <td class="px-6 py-3.5 font-mono font-bold text-gray-900 dark:text-white">Rp {{ number_format($a->price, 0, ',', '.') }}</td>
              <td class="px-6 py-3.5">
                <span class="inline-flex rounded-full px-2.5 py-0.5 text-[11px] font-bold {{ $a->is_active ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-500/20 dark:text-emerald-300' : 'bg-gray-100 text-gray-600' }}">
                  {{ $a->is_active ? 'Aktif' : 'Nonaktif' }}
                </span>
              </td>
              <td class="px-6 py-3.5 text-right">
                <div class="inline-flex gap-1.5">
                  <button type="button" @click="openAddonEdit({{ $a->id }}, '{{ addslashes($a->code) }}', '{{ addslashes($a->name) }}', {{ (int)$a->price }}, '{{ addslashes($a->description ?? '') }}', {{ $a->is_active ? 'true' : 'false' }})" class="rounded-lg border border-gray-200 px-2.5 py-1 text-[11px] font-semibold text-gray-700 dark:border-gray-700 dark:text-gray-300">Edit</button>
                  <form action="{{ portal_route('admin.master.addons.destroy', $a->id) }}" method="POST" onsubmit="return scConfirmSubmit(event, 'Hapus add-on ini?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="rounded-lg border border-red-200 px-2.5 py-1 text-[11px] font-semibold text-red-600 dark:border-red-900/40 dark:text-red-400">Hapus</button>
                  </form>
                </div>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>

  <!-- TAB 3: BRANCHES -->
  <div x-show="activeTab === 'branches'" x-cloak class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-theme-xs dark:border-gray-800 dark:bg-gray-950">
    <div class="flex items-center justify-between border-b border-gray-100 px-6 py-4 dark:border-gray-800">
      <div>
        <h3 class="text-base font-bold text-gray-900 dark:text-white">Master Cabang Workshop</h3>
        <p class="text-xs text-gray-500 dark:text-gray-400">Daftar lokasi workshop SerComp untuk pemilihan cabang di booking.</p>
      </div>
      <button type="button" @click="openBranchAdd()" class="rounded-xl bg-brand-500 px-3.5 py-2 text-xs font-semibold text-white hover:bg-brand-600">+ Tambah Cabang</button>
    </div>
    <div class="overflow-x-auto">
      <table class="w-full text-left text-xs">
        <thead class="border-b border-gray-100 bg-gray-50 text-[11px] font-bold text-gray-500 uppercase dark:border-gray-800 dark:bg-gray-900 dark:text-gray-400">
          <tr>
            <th class="px-6 py-3">Kode Cabang</th>
            <th class="px-6 py-3">Nama Cabang</th>
            <th class="px-6 py-3">Telepon</th>
            <th class="px-6 py-3">Status</th>
            <th class="px-6 py-3 text-right">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
          @foreach($branches as $b)
            <tr class="hover:bg-gray-50/70 dark:hover:bg-white/2">
              <td class="px-6 py-3.5 font-mono font-bold text-brand-600 dark:text-brand-400">{{ $b->code }}</td>
              <td class="px-6 py-3.5">
                <strong class="block text-gray-900 dark:text-white">{{ $b->name }}</strong>
                <span class="text-[11px] text-gray-400">{{ $b->address }}</span>
              </td>
              <td class="px-6 py-3.5 font-mono text-gray-600 dark:text-gray-300">{{ $b->phone ?? '-' }}</td>
              <td class="px-6 py-3.5">
                <span class="inline-flex rounded-full px-2.5 py-0.5 text-[11px] font-bold {{ $b->is_active ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-500/20 dark:text-emerald-300' : 'bg-gray-100 text-gray-600' }}">
                  {{ $b->is_active ? 'Aktif' : 'Nonaktif' }}
                </span>
              </td>
              <td class="px-6 py-3.5 text-right">
                <div class="inline-flex gap-1.5">
                  <button type="button" @click="openBranchEdit({{ $b->id }}, '{{ addslashes($b->code) }}', '{{ addslashes($b->name) }}', '{{ addslashes($b->address ?? '') }}', '{{ addslashes($b->phone ?? '') }}', {{ $b->is_active ? 'true' : 'false' }})" class="rounded-lg border border-gray-200 px-2.5 py-1 text-[11px] font-semibold text-gray-700 dark:border-gray-700 dark:text-gray-300">Edit</button>
                  <form action="{{ portal_route('admin.master.branches.destroy', $b->id) }}" method="POST" onsubmit="return scConfirmSubmit(event, 'Hapus cabang ini?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="rounded-lg border border-red-200 px-2.5 py-1 text-[11px] font-semibold text-red-600 dark:border-red-900/40 dark:text-red-400">Hapus</button>
                  </form>
                </div>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>

  <!-- TAB 4: STAFF & TECHNICIANS -->
  <div x-show="activeTab === 'staff'" x-cloak class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-theme-xs dark:border-gray-800 dark:bg-gray-950">
    <div class="flex items-center justify-between border-b border-gray-100 px-6 py-4 dark:border-gray-800">
      <div>
        <h3 class="text-base font-bold text-gray-900 dark:text-white">Master Teknisi &amp; Staf Workshop</h3>
        <p class="text-xs text-gray-500 dark:text-gray-400">Kelola akun teknisi, kode karyawan, spesialisasi, dan status aktif.</p>
      </div>
      <button type="button" @click="openStaffAdd()" class="rounded-xl bg-brand-500 px-3.5 py-2 text-xs font-semibold text-white hover:bg-brand-600">+ Tambah Staf</button>
    </div>
    <div class="overflow-x-auto">
      <table class="w-full text-left text-xs">
        <thead class="border-b border-gray-100 bg-gray-50 text-[11px] font-bold text-gray-500 uppercase dark:border-gray-800 dark:bg-gray-900 dark:text-gray-400">
          <tr>
            <th class="px-6 py-3">Kode</th>
            <th class="px-6 py-3">Nama &amp; Email</th>
            <th class="px-6 py-3">Role</th>
            <th class="px-6 py-3">Spesialisasi</th>
            <th class="px-6 py-3">Status</th>
            <th class="px-6 py-3 text-right">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
          @foreach($staff as $s)
            <tr class="hover:bg-gray-50/70 dark:hover:bg-white/2">
              <td class="px-6 py-3.5 font-mono font-bold text-brand-600 dark:text-brand-400">{{ $s->tech_code ?? '-' }}</td>
              <td class="px-6 py-3.5">
                <strong class="block text-gray-900 dark:text-white">{{ $s->name }}</strong>
                <span class="text-[11px] text-gray-400">{{ $s->email }}</span>
              </td>
              <td class="px-6 py-3.5"><span class="rounded-full bg-gray-100 px-2.5 py-0.5 text-[11px] font-bold uppercase text-gray-700 dark:bg-gray-800 dark:text-gray-300">{{ $s->role }}</span></td>
              <td class="px-6 py-3.5 text-gray-600 dark:text-gray-300">{{ $s->specialization ?? '-' }}</td>
              <td class="px-6 py-3.5">
                <span class="inline-flex rounded-full px-2.5 py-0.5 text-[11px] font-bold {{ $s->is_active ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-500/20 dark:text-emerald-300' : 'bg-red-100 text-red-700' }}">
                  {{ $s->is_active ? 'Aktif' : 'Nonaktif' }}
                </span>
              </td>
              <td class="px-6 py-3.5 text-right">
                <button type="button" @click="openStaffEdit({{ $s->id }}, '{{ addslashes($s->name) }}', '{{ addslashes($s->email) }}', '{{ addslashes($s->tech_code ?? '') }}', '{{ $s->role }}', '{{ addslashes($s->phone ?? '') }}', '{{ addslashes($s->specialization ?? '') }}', {{ $s->is_active ? 'true' : 'false' }})" class="rounded-lg border border-gray-200 px-2.5 py-1 text-[11px] font-semibold text-gray-700 dark:border-gray-700 dark:text-gray-300">Edit</button>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>

  <!-- TAB 5: STATUSES (ORDER STATUSES + STOCK STATUSES) -->
  <div x-show="activeTab === 'statuses'" x-cloak class="space-y-6">
    <!-- 5A. Master Status Servis -->
    <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-theme-xs dark:border-gray-800 dark:bg-gray-950">
      <div class="border-b border-gray-100 px-6 py-4 dark:border-gray-800">
        <h3 class="text-base font-bold text-gray-900 dark:text-white">Master Status Servis (order_statuses)</h3>
        <p class="text-xs text-gray-500 dark:text-gray-400">Label, urutan tahap (1-7), dan warna badge status siklus servis.</p>
      </div>
      <div class="overflow-x-auto">
        <table class="w-full text-left text-xs">
          <thead class="border-b border-gray-100 bg-gray-50 text-[11px] font-bold text-gray-500 uppercase dark:border-gray-800 dark:bg-gray-900 dark:text-gray-400">
            <tr>
              <th class="px-6 py-3">Urutan</th>
              <th class="px-6 py-3">Kode Sistem</th>
              <th class="px-6 py-3">Label Tampil</th>
              <th class="px-6 py-3">Tahap</th>
              <th class="px-6 py-3">Deskripsi</th>
              <th class="px-6 py-3 text-right">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
            @foreach($statuses as $st)
              <tr class="hover:bg-gray-50/70 dark:hover:bg-white/2">
                <td class="px-6 py-3.5 font-mono text-gray-500">{{ $st->sort_order }}</td>
                <td class="px-6 py-3.5 font-mono font-bold text-gray-900 dark:text-white">{{ $st->code }}</td>
                <td class="px-6 py-3.5">
                  @php
                    $bClass = match($st->badge_color) {
                      'brand' => 'bg-brand-50 text-brand-700',
                      'amber' => 'bg-amber-50 text-amber-700',
                      'emerald' => 'bg-emerald-50 text-emerald-700',
                      'red' => 'bg-red-50 text-red-700',
                      default => 'bg-gray-100 text-gray-700',
                    };
                  @endphp
                  <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-[11px] font-bold {{ $bClass }}">
                    @if($st->code === 'Booking')
                      <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    @elseif($st->code === 'Di Workshop')
                      <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16"/></svg>
                    @elseif($st->code === 'Approval Biaya')
                      <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    @elseif($st->code === 'Paid')
                      <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2z"/></svg>
                    @elseif($st->code === 'Reparasi')
                      <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 4a2 2 0 114 0v1a1 1 0 001 1h3a1 1 0 011 1v3a1 1 0 01-1 1h-1a2 2 0 100 4h1a1 1 0 011 1v3a1 1 0 01-1 1h-3a1 1 0 01-1-1v-1a2 2 0 10-4 0v1a1 1 0 01-1 1H7a1 1 0 01-1-1v-3a1 1 0 00-1-1H4a2 2 0 110-4h1a1 1 0 001-1V7a1 1 0 011-1h3a1 1 0 001-1V4z"/></svg>
                    @elseif($st->code === 'Selesai')
                      <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    @elseif($st->code === 'Diserahkan')
                      <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/></svg>
                    @elseif($st->code === 'Closed')
                      <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    @else
                      <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    @endif
                    {{ $st->name }}
                  </span>
                </td>
                <td class="px-6 py-3.5 font-mono text-gray-600 dark:text-gray-300">Step {{ $st->step }}</td>
                <td class="max-w-xs truncate px-6 py-3.5 text-gray-500 dark:text-gray-400">{{ $st->description }}</td>
                <td class="px-6 py-3.5 text-right">
                  <button type="button" @click="openStatusEdit({{ $st->id }}, '{{ addslashes($st->name) }}', {{ $st->step }}, '{{ $st->badge_color }}', '{{ addslashes($st->description ?? '') }}', {{ $st->sort_order }}, {{ $st->is_active ? 'true' : 'false' }})" class="rounded-lg border border-gray-200 px-2.5 py-1 text-[11px] font-semibold text-gray-700 dark:border-gray-700 dark:text-gray-300">Edit</button>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>

    <!-- 5B. Master Status Stok Suku Cadang (stock_statuses) -->
    <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-theme-xs dark:border-gray-800 dark:bg-gray-950">
      <div class="border-b border-gray-100 px-6 py-4 dark:border-gray-800">
        <h3 class="text-base font-bold text-gray-900 dark:text-white">Master Status Stok Suku Cadang (stock_statuses)</h3>
        <p class="text-xs text-gray-500 dark:text-gray-400">Aturan rentang stok (Habis, Menipis, Tersedia) yang otomatis dipakai di Katalog Suku Cadang.</p>
      </div>
      <div class="overflow-x-auto">
        <table class="w-full text-left text-xs">
          <thead class="border-b border-gray-100 bg-gray-50 text-[11px] font-bold text-gray-500 uppercase dark:border-gray-800 dark:bg-gray-900 dark:text-gray-400">
            <tr>
              <th class="px-6 py-3">Urutan</th>
              <th class="px-6 py-3">Kode</th>
              <th class="px-6 py-3">Status Stok</th>
              <th class="px-6 py-3">Rentang Qty</th>
              <th class="px-6 py-3">Status</th>
              <th class="px-6 py-3 text-right">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
            @foreach($stockStatuses as $ss)
              <tr class="hover:bg-gray-50/70 dark:hover:bg-white/2">
                <td class="px-6 py-3.5 font-mono text-gray-500">{{ $ss->sort_order }}</td>
                <td class="px-6 py-3.5 font-mono font-bold text-gray-900 dark:text-white">{{ $ss->code }}</td>
                <td class="px-6 py-3.5">
                  @php
                    $ssClass = match($ss->badge_color) {
                      'red' => 'bg-red-50 text-red-700',
                      'amber' => 'bg-amber-50 text-amber-700',
                      'emerald' => 'bg-emerald-50 text-emerald-700',
                      'brand' => 'bg-brand-50 text-brand-700',
                      default => 'bg-gray-100 text-gray-700',
                    };
                  @endphp
                  <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-[11px] font-bold {{ $ssClass }}">
                    @if($ss->code === 'OUT_OF_STOCK')
                      <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
                    @elseif($ss->code === 'LOW_STOCK')
                      <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    @else
                      <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    @endif
                    {{ $ss->name }}
                  </span>
                </td>
                <td class="px-6 py-3.5 font-mono text-gray-700 dark:text-gray-300">
                  {{ $ss->min_qty }} &ndash; {{ is_null($ss->max_qty) ? '∞' : $ss->max_qty }} Pcs
                </td>
                <td class="px-6 py-3.5">
                  <span class="rounded-full px-2.5 py-0.5 text-[11px] font-bold {{ $ss->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-gray-100 text-gray-600' }}">{{ $ss->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                </td>
                <td class="px-6 py-3.5 text-right">
                  <button type="button" @click="openStockStatusEdit({{ $ss->id }}, '{{ addslashes($ss->name) }}', {{ $ss->min_qty }}, {{ is_null($ss->max_qty) ? 'null' : $ss->max_qty }}, '{{ $ss->badge_color }}', {{ $ss->sort_order }}, {{ $ss->is_active ? 'true' : 'false' }})" class="rounded-lg border border-gray-200 px-2.5 py-1 text-[11px] font-semibold text-gray-700 dark:border-gray-700 dark:text-gray-300">Edit</button>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- TAB 6: PAYMENT METHODS -->
  <div x-show="activeTab === 'payment-methods'" x-cloak class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-theme-xs dark:border-gray-800 dark:bg-gray-950">
    <div class="flex items-center justify-between border-b border-gray-100 px-6 py-4 dark:border-gray-800">
      <div>
        <h3 class="text-base font-bold text-gray-900 dark:text-white">Master Metode Pembayaran</h3>
        <p class="text-xs text-gray-500 dark:text-gray-400">Daftar metode pembayaran yang tersedia di Kasir Workshop &amp; Portal.</p>
      </div>
      <button type="button" @click="openPmAdd()" class="rounded-xl bg-brand-500 px-3.5 py-2 text-xs font-semibold text-white hover:bg-brand-600">+ Tambah Metode</button>
    </div>
    <div class="overflow-x-auto">
      <table class="w-full text-left text-xs">
        <thead class="border-b border-gray-100 bg-gray-50 text-[11px] font-bold text-gray-500 uppercase dark:border-gray-800 dark:bg-gray-900 dark:text-gray-400">
          <tr>
            <th class="px-6 py-3">Kode</th>
            <th class="px-6 py-3">Nama Metode</th>
            <th class="px-6 py-3">Kanal</th>
            <th class="px-6 py-3">Status</th>
            <th class="px-6 py-3 text-right">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
          @foreach($paymentMethods as $pm)
            <tr class="hover:bg-gray-50/70 dark:hover:bg-white/2">
              <td class="px-6 py-3.5 font-mono font-bold text-gray-900 dark:text-white">{{ $pm->code }}</td>
              <td class="px-6 py-3.5 font-semibold text-gray-900 dark:text-white">
                <span class="inline-flex items-center gap-2">
                  @if($pm->code === 'CASH')
                    <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2z"/></svg>
                  @elseif($pm->code === 'QRIS')
                    <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/></svg>
                  @else
                    <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                  @endif
                  {{ $pm->name }}
                </span>
              </td>
              <td class="px-6 py-3.5 uppercase text-gray-500">{{ $pm->channel }}</td>
              <td class="px-6 py-3.5">
                <span class="inline-flex rounded-full px-2.5 py-0.5 text-[11px] font-bold {{ $pm->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-gray-100 text-gray-600' }}">{{ $pm->is_active ? 'Aktif' : 'Nonaktif' }}</span>
              </td>
              <td class="px-6 py-3.5 text-right">
                <div class="inline-flex gap-1.5">
                  <button type="button" @click="openPmEdit({{ $pm->id }}, '{{ addslashes($pm->code) }}', '{{ addslashes($pm->name) }}', '{{ $pm->channel }}', {{ $pm->is_active ? 'true' : 'false' }})" class="rounded-lg border border-gray-200 px-2.5 py-1 text-[11px] font-semibold text-gray-700 dark:border-gray-700 dark:text-gray-300">Edit</button>
                  <form action="{{ portal_route('admin.master.payment-methods.destroy', $pm->id) }}" method="POST" onsubmit="return scConfirmSubmit(event, 'Hapus metode pembayaran ini?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="rounded-lg border border-red-200 px-2.5 py-1 text-[11px] font-semibold text-red-600 dark:border-red-900/40 dark:text-red-400">Hapus</button>
                  </form>
                </div>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>

  <!-- TAB 7: DEDICATED BI TABLES (lead_sources, symptom_categories, fault_categories) -->
  <div x-show="activeTab === 'lookups'" x-cloak class="space-y-6">
    <!-- 7A. Lead Sources -->
    <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-theme-xs dark:border-gray-800 dark:bg-gray-950">
      <div class="flex items-center justify-between border-b border-gray-100 px-6 py-4 dark:border-gray-800">
        <div>
          <h3 class="text-base font-bold text-gray-900 dark:text-white">Master Sumber Pelanggan (lead_sources)</h3>
          <p class="text-xs text-gray-500 dark:text-gray-400">Sumber akuisisi pelanggan untuk pelaporan BI.</p>
        </div>
        <button type="button" @click="lookupGroup = 'lead_source'; lookupModal = true" class="rounded-xl bg-brand-500 px-3.5 py-2 text-xs font-semibold text-white hover:bg-brand-600">+ Tambah Lead Source</button>
      </div>
      <div class="overflow-x-auto">
        <table class="w-full text-left text-xs">
          <thead class="border-b border-gray-100 bg-gray-50 text-[11px] font-bold text-gray-500 uppercase dark:border-gray-800 dark:bg-gray-900 dark:text-gray-400">
            <tr><th class="px-6 py-3">Kode</th><th class="px-6 py-3">Nama</th><th class="px-6 py-3">Deskripsi</th><th class="px-6 py-3 text-right">Aksi</th></tr>
          </thead>
          <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
            @foreach($leadSources as $ls)
              <tr class="hover:bg-gray-50/70 dark:hover:bg-white/2">
                <td class="px-6 py-3 font-mono font-semibold text-gray-900 dark:text-white">{{ $ls->code }}</td>
                <td class="px-6 py-3 font-medium text-gray-800 dark:text-gray-200">{{ $ls->name }}</td>
                <td class="px-6 py-3 text-gray-500 dark:text-gray-400">{{ $ls->description ?? '-' }}</td>
                <td class="px-6 py-3 text-right">
                  <form action="{{ portal_route('admin.master.lead-sources.destroy', $ls->id) }}" method="POST" onsubmit="return scConfirmSubmit(event, 'Hapus lead source ini?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="rounded-lg border border-red-200 px-2.5 py-1 text-[11px] font-semibold text-red-600 dark:border-red-900/40 dark:text-red-400">Hapus</button>
                  </form>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>

    <!-- 7B. Symptom Categories -->
    <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-theme-xs dark:border-gray-800 dark:bg-gray-950">
      <div class="flex items-center justify-between border-b border-gray-100 px-6 py-4 dark:border-gray-800">
        <div>
          <h3 class="text-base font-bold text-gray-900 dark:text-white">Master Gejala Kerusakan (symptom_categories)</h3>
          <p class="text-xs text-gray-500 dark:text-gray-400">Klasifikasi keluhan awal perangkat pelanggan.</p>
        </div>
        <button type="button" @click="lookupGroup = 'symptom_category'; lookupModal = true" class="rounded-xl bg-brand-500 px-3.5 py-2 text-xs font-semibold text-white hover:bg-brand-600">+ Tambah Gejala</button>
      </div>
      <div class="overflow-x-auto">
        <table class="w-full text-left text-xs">
          <thead class="border-b border-gray-100 bg-gray-50 text-[11px] font-bold text-gray-500 uppercase dark:border-gray-800 dark:bg-gray-900 dark:text-gray-400">
            <tr><th class="px-6 py-3">Kode</th><th class="px-6 py-3">Nama Gejala</th><th class="px-6 py-3">Deskripsi</th><th class="px-6 py-3 text-right">Aksi</th></tr>
          </thead>
          <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
            @foreach($symptomCategories as $sym)
              <tr class="hover:bg-gray-50/70 dark:hover:bg-white/2">
                <td class="px-6 py-3 font-mono font-semibold text-gray-900 dark:text-white">{{ $sym->code }}</td>
                <td class="px-6 py-3 font-medium text-gray-800 dark:text-gray-200">{{ $sym->name }}</td>
                <td class="px-6 py-3 text-gray-500 dark:text-gray-400">{{ $sym->description ?? '-' }}</td>
                <td class="px-6 py-3 text-right">
                  <form action="{{ portal_route('admin.master.symptoms.destroy', $sym->id) }}" method="POST" onsubmit="return scConfirmSubmit(event, 'Hapus gejala ini?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="rounded-lg border border-red-200 px-2.5 py-1 text-[11px] font-semibold text-red-600 dark:border-red-900/40 dark:text-red-400">Hapus</button>
                  </form>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>

    <!-- 7C. Fault Categories -->
    <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-theme-xs dark:border-gray-800 dark:bg-gray-950">
      <div class="flex items-center justify-between border-b border-gray-100 px-6 py-4 dark:border-gray-800">
        <div>
          <h3 class="text-base font-bold text-gray-900 dark:text-white">Master Kerusakan Teknis (fault_categories)</h3>
          <p class="text-xs text-gray-500 dark:text-gray-400">Klasifikasi akar kerusakan hardware hasil diagnosa teknisi.</p>
        </div>
        <button type="button" @click="lookupGroup = 'fault_category'; lookupModal = true" class="rounded-xl bg-brand-500 px-3.5 py-2 text-xs font-semibold text-white hover:bg-brand-600">+ Tambah Kerusakan</button>
      </div>
      <div class="overflow-x-auto">
        <table class="w-full text-left text-xs">
          <thead class="border-b border-gray-100 bg-gray-50 text-[11px] font-bold text-gray-500 uppercase dark:border-gray-800 dark:bg-gray-900 dark:text-gray-400">
            <tr><th class="px-6 py-3">Kode</th><th class="px-6 py-3">Nama Kerusakan</th><th class="px-6 py-3">Deskripsi</th><th class="px-6 py-3 text-right">Aksi</th></tr>
          </thead>
          <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
            @foreach($faultCategories as $flt)
              <tr class="hover:bg-gray-50/70 dark:hover:bg-white/2">
                <td class="px-6 py-3 font-mono font-semibold text-gray-900 dark:text-white">{{ $flt->code }}</td>
                <td class="px-6 py-3 font-medium text-gray-800 dark:text-gray-200">{{ $flt->name }}</td>
                <td class="px-6 py-3 text-gray-500 dark:text-gray-400">{{ $flt->description ?? '-' }}</td>
                <td class="px-6 py-3 text-right">
                  <form action="{{ portal_route('admin.master.faults.destroy', $flt->id) }}" method="POST" onsubmit="return scConfirmSubmit(event, 'Hapus kategori kerusakan ini?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="rounded-lg border border-red-200 px-2.5 py-1 text-[11px] font-semibold text-red-600 dark:border-red-900/40 dark:text-red-400">Hapus</button>
                  </form>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- MODAL CATEGORY -->
  <div x-show="catModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900/60 p-4 backdrop-blur-xs">
    <div @click.outside="catModal = false" class="w-full max-w-md rounded-2xl bg-white p-6 shadow-theme-lg dark:bg-gray-900">
      <h3 class="text-base font-bold text-gray-900 dark:text-white" x-text="catEdit ? 'Edit Kategori' : 'Tambah Kategori'"></h3>
      <form :action="catAction" method="POST" class="mt-4 space-y-3 text-xs">
        @csrf
        <template x-if="catEdit"><input type="hidden" name="_method" value="PUT"></template>
        <div>
          <label class="mb-1 block font-semibold text-gray-600 dark:text-gray-300">Nama Kategori</label>
          <input type="text" name="name" x-model="catName" required class="h-10 w-full rounded-xl border border-gray-300 px-3 dark:border-gray-700 dark:bg-gray-950 dark:text-white" />
        </div>
        <div>
          <label class="mb-1 block font-semibold text-gray-600 dark:text-gray-300">Tipe</label>
          <select name="type" x-model="catType" class="h-10 w-full rounded-xl border border-gray-300 px-3 dark:border-gray-700 dark:bg-gray-950 dark:text-white">
            <option value="sparepart">Sparepart</option>
            <option value="device">Device</option>
            <option value="service">Service</option>
          </select>
        </div>
        <div>
          <label class="mb-1 block font-semibold text-gray-600 dark:text-gray-300">Deskripsi</label>
          <textarea name="description" x-model="catDesc" rows="2" class="w-full rounded-xl border border-gray-300 p-3 dark:border-gray-700 dark:bg-gray-950 dark:text-white"></textarea>
        </div>
        <div class="flex justify-end gap-2 pt-2">
          <button type="button" @click="catModal = false" class="rounded-xl border border-gray-200 px-4 py-2 font-semibold text-gray-600 dark:border-gray-700 dark:text-gray-300">Batal</button>
          <button type="submit" class="rounded-xl bg-brand-500 px-4 py-2 font-semibold text-white">Simpan</button>
        </div>
      </form>
    </div>
  </div>

  <!-- MODAL ADDON -->
  <div x-show="addonModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900/60 p-4 backdrop-blur-xs">
    <div @click.outside="addonModal = false" class="w-full max-w-md rounded-2xl bg-white p-6 shadow-theme-lg dark:bg-gray-900">
      <h3 class="text-base font-bold text-gray-900 dark:text-white" x-text="addonEdit ? 'Edit Add-on' : 'Tambah Layanan Add-on'"></h3>
      <form :action="addonAction" method="POST" class="mt-4 space-y-3 text-xs">
        @csrf
        <template x-if="addonEdit"><input type="hidden" name="_method" value="PUT"></template>
        <div x-show="!addonEdit">
          <label class="mb-1 block font-semibold text-gray-600 dark:text-gray-300">Kode Add-on</label>
          <input type="text" name="code" x-model="addonCode" :required="!addonEdit" placeholder="ADDON-CLEANING" class="h-10 w-full rounded-xl border border-gray-300 px-3 font-mono dark:border-gray-700 dark:bg-gray-950 dark:text-white" />
        </div>
        <div>
          <label class="mb-1 block font-semibold text-gray-600 dark:text-gray-300">Nama Layanan</label>
          <input type="text" name="name" x-model="addonName" required class="h-10 w-full rounded-xl border border-gray-300 px-3 dark:border-gray-700 dark:bg-gray-950 dark:text-white" />
        </div>
        <div>
          <label class="mb-1 block font-semibold text-gray-600 dark:text-gray-300">Tarif (Rp)</label>
          <input type="number" name="price" x-model="addonPrice" min="0" step="1000" required class="h-10 w-full rounded-xl border border-gray-300 px-3 font-mono dark:border-gray-700 dark:bg-gray-950 dark:text-white" />
        </div>
        <div>
          <label class="mb-1 block font-semibold text-gray-600 dark:text-gray-300">Deskripsi</label>
          <textarea name="description" x-model="addonDesc" rows="2" class="w-full rounded-xl border border-gray-300 p-3 dark:border-gray-700 dark:bg-gray-950 dark:text-white"></textarea>
        </div>
        <label class="flex items-center gap-2"><input type="checkbox" name="is_active" value="1" x-model="addonActive" /> Aktif di form reservasi</label>
        <div class="flex justify-end gap-2 pt-2">
          <button type="button" @click="addonModal = false" class="rounded-xl border border-gray-200 px-4 py-2 font-semibold text-gray-600 dark:border-gray-700 dark:text-gray-300">Batal</button>
          <button type="submit" class="rounded-xl bg-brand-500 px-4 py-2 font-semibold text-white">Simpan</button>
        </div>
      </form>
    </div>
  </div>

  <!-- MODAL BRANCH -->
  <div x-show="branchModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900/60 p-4 backdrop-blur-xs">
    <div @click.outside="branchModal = false" class="w-full max-w-md rounded-2xl bg-white p-6 shadow-theme-lg dark:bg-gray-900">
      <h3 class="text-base font-bold text-gray-900 dark:text-white" x-text="branchEdit ? 'Edit Cabang' : 'Tambah Cabang Workshop'"></h3>
      <form :action="branchAction" method="POST" class="mt-4 space-y-3 text-xs">
        @csrf
        <template x-if="branchEdit"><input type="hidden" name="_method" value="PUT"></template>
        <div x-show="!branchEdit">
          <label class="mb-1 block font-semibold text-gray-600 dark:text-gray-300">Kode Cabang</label>
          <input type="text" name="code" x-model="branchCode" :required="!branchEdit" placeholder="JKT-PST-01" class="h-10 w-full rounded-xl border border-gray-300 px-3 font-mono dark:border-gray-700 dark:bg-gray-950 dark:text-white" />
        </div>
        <div>
          <label class="mb-1 block font-semibold text-gray-600 dark:text-gray-300">Nama Cabang</label>
          <input type="text" name="name" x-model="branchName" required class="h-10 w-full rounded-xl border border-gray-300 px-3 dark:border-gray-700 dark:bg-gray-950 dark:text-white" />
        </div>
        <div>
          <label class="mb-1 block font-semibold text-gray-600 dark:text-gray-300">Alamat</label>
          <textarea name="address" x-model="branchAddr" rows="2" class="w-full rounded-xl border border-gray-300 p-3 dark:border-gray-700 dark:bg-gray-950 dark:text-white"></textarea>
        </div>
        <div>
          <label class="mb-1 block font-semibold text-gray-600 dark:text-gray-300">Telepon</label>
          <input type="text" name="phone" x-model="branchPhone" class="h-10 w-full rounded-xl border border-gray-300 px-3 font-mono dark:border-gray-700 dark:bg-gray-950 dark:text-white" />
        </div>
        <label class="flex items-center gap-2"><input type="checkbox" name="is_active" value="1" x-model="branchActive" /> Cabang Aktif</label>
        <div class="flex justify-end gap-2 pt-2">
          <button type="button" @click="branchModal = false" class="rounded-xl border border-gray-200 px-4 py-2 font-semibold text-gray-600 dark:border-gray-700 dark:text-gray-300">Batal</button>
          <button type="submit" class="rounded-xl bg-brand-500 px-4 py-2 font-semibold text-white">Simpan</button>
        </div>
      </form>
    </div>
  </div>

  <!-- MODAL STAFF -->
  <div x-show="staffModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900/60 p-4 backdrop-blur-xs">
    <div @click.outside="staffModal = false" class="w-full max-w-md rounded-2xl bg-white p-6 shadow-theme-lg dark:bg-gray-900">
      <h3 class="text-base font-bold text-gray-900 dark:text-white" x-text="staffEdit ? 'Edit Staf / Teknisi' : 'Tambah Staf / Teknisi'"></h3>
      <form :action="staffAction" method="POST" class="mt-4 space-y-3 text-xs">
        @csrf
        <template x-if="staffEdit"><input type="hidden" name="_method" value="PUT"></template>
        <div class="grid grid-cols-2 gap-3">
          <div x-show="!staffEdit">
            <label class="mb-1 block font-semibold text-gray-600 dark:text-gray-300">Kode Karyawan</label>
            <input type="text" name="tech_code" x-model="staffCode" :required="!staffEdit" placeholder="TEK-2026-04" class="h-10 w-full rounded-xl border border-gray-300 px-3 font-mono dark:border-gray-700 dark:bg-gray-950 dark:text-white" />
          </div>
          <div :class="staffEdit ? 'col-span-2' : ''">
            <label class="mb-1 block font-semibold text-gray-600 dark:text-gray-300">Role</label>
            <select name="role" x-model="staffRole" class="h-10 w-full rounded-xl border border-gray-300 px-3 dark:border-gray-700 dark:bg-gray-950 dark:text-white">
              <option value="technician">Teknisi</option>
              <option value="admin">Admin</option>
            </select>
          </div>
        </div>
        <div>
          <label class="mb-1 block font-semibold text-gray-600 dark:text-gray-300">Nama Lengkap</label>
          <input type="text" name="name" x-model="staffName" required class="h-10 w-full rounded-xl border border-gray-300 px-3 dark:border-gray-700 dark:bg-gray-950 dark:text-white" />
        </div>
        <div>
          <label class="mb-1 block font-semibold text-gray-600 dark:text-gray-300">Email</label>
          <input type="email" name="email" x-model="staffEmail" required class="h-10 w-full rounded-xl border border-gray-300 px-3 dark:border-gray-700 dark:bg-gray-950 dark:text-white" />
        </div>
        <div class="grid grid-cols-2 gap-3">
          <div>
            <label class="mb-1 block font-semibold text-gray-600 dark:text-gray-300">Telepon</label>
            <input type="text" name="phone" x-model="staffPhone" class="h-10 w-full rounded-xl border border-gray-300 px-3 font-mono dark:border-gray-700 dark:bg-gray-950 dark:text-white" />
          </div>
          <div>
            <label class="mb-1 block font-semibold text-gray-600 dark:text-gray-300">Spesialisasi</label>
            <input type="text" name="specialization" x-model="staffSpec" class="h-10 w-full rounded-xl border border-gray-300 px-3 dark:border-gray-700 dark:bg-gray-950 dark:text-white" />
          </div>
        </div>
        <div>
          <label class="mb-1 block font-semibold text-gray-600 dark:text-gray-300" x-text="staffEdit ? 'Password Baru (opsional)' : 'Password'"></label>
          <input type="password" name="password" :required="!staffEdit" class="h-10 w-full rounded-xl border border-gray-300 px-3 dark:border-gray-700 dark:bg-gray-950 dark:text-white" />
        </div>
        <template x-if="staffEdit">
          <label class="flex items-center gap-2"><input type="checkbox" name="is_active" value="1" x-model="staffActive" /> Akun Aktif</label>
        </template>
        <div class="flex justify-end gap-2 pt-2">
          <button type="button" @click="staffModal = false" class="rounded-xl border border-gray-200 px-4 py-2 font-semibold text-gray-600 dark:border-gray-700 dark:text-gray-300">Batal</button>
          <button type="submit" class="rounded-xl bg-brand-500 px-4 py-2 font-semibold text-white">Simpan</button>
        </div>
      </form>
    </div>
  </div>

  <!-- MODAL STATUS -->
  <div x-show="statusModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900/60 p-4 backdrop-blur-xs">
    <div @click.outside="statusModal = false" class="w-full max-w-md rounded-2xl bg-white p-6 shadow-theme-lg dark:bg-gray-900">
      <h3 class="text-base font-bold text-gray-900 dark:text-white">Edit Status Servis</h3>
      <form :action="statusAction" method="POST" class="mt-4 space-y-3 text-xs">
        @csrf @method('PUT')
        <div>
          <label class="mb-1 block font-semibold text-gray-600 dark:text-gray-300">Label Tampil</label>
          <input type="text" name="name" x-model="statusName" required class="h-10 w-full rounded-xl border border-gray-300 px-3 dark:border-gray-700 dark:bg-gray-950 dark:text-white" />
        </div>
        <div class="grid grid-cols-3 gap-3">
          <div>
            <label class="mb-1 block font-semibold text-gray-600 dark:text-gray-300">Step (0-7)</label>
            <input type="number" name="step" x-model="statusStep" min="0" max="7" required class="h-10 w-full rounded-xl border border-gray-300 px-3 dark:border-gray-700 dark:bg-gray-950 dark:text-white" />
          </div>
          <div>
            <label class="mb-1 block font-semibold text-gray-600 dark:text-gray-300">Urutan</label>
            <input type="number" name="sort_order" x-model="statusOrder" min="1" required class="h-10 w-full rounded-xl border border-gray-300 px-3 dark:border-gray-700 dark:bg-gray-950 dark:text-white" />
          </div>
          <div>
            <label class="mb-1 block font-semibold text-gray-600 dark:text-gray-300">Badge</label>
            <select name="badge_color" x-model="statusBadge" class="h-10 w-full rounded-xl border border-gray-300 px-2 dark:border-gray-700 dark:bg-gray-950 dark:text-white">
              <option value="gray">Gray</option>
              <option value="brand">Brand</option>
              <option value="amber">Amber</option>
              <option value="emerald">Emerald</option>
              <option value="red">Red</option>
            </select>
          </div>
        </div>
        <div>
          <label class="mb-1 block font-semibold text-gray-600 dark:text-gray-300">Deskripsi</label>
          <textarea name="description" x-model="statusDesc" rows="2" class="w-full rounded-xl border border-gray-300 p-3 dark:border-gray-700 dark:bg-gray-950 dark:text-white"></textarea>
        </div>
        <label class="flex items-center gap-2"><input type="checkbox" name="is_active" value="1" x-model="statusActive" /> Aktif</label>
        <div class="flex justify-end gap-2 pt-2">
          <button type="button" @click="statusModal = false" class="rounded-xl border border-gray-200 px-4 py-2 font-semibold text-gray-600 dark:border-gray-700 dark:text-gray-300">Batal</button>
          <button type="submit" class="rounded-xl bg-brand-500 px-4 py-2 font-semibold text-white">Simpan</button>
        </div>
      </form>
    </div>
  </div>

  <!-- MODAL STOCK STATUS -->
  <div x-show="stockStatusModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900/60 p-4 backdrop-blur-xs">
    <div @click.outside="stockStatusModal = false" class="w-full max-w-md rounded-2xl bg-white p-6 shadow-theme-lg dark:bg-gray-900">
      <h3 class="text-base font-bold text-gray-900 dark:text-white">Edit Status Stok Suku Cadang</h3>
      <form :action="stockStatusAction" method="POST" class="mt-4 space-y-3 text-xs">
        @csrf @method('PUT')
        <div>
          <label class="mb-1 block font-semibold text-gray-600 dark:text-gray-300">Nama Status</label>
          <input type="text" name="name" x-model="stockStatusName" required class="h-10 w-full rounded-xl border border-gray-300 px-3 dark:border-gray-700 dark:bg-gray-950 dark:text-white" />
        </div>
        <div class="grid grid-cols-2 gap-3">
          <div>
            <label class="mb-1 block font-semibold text-gray-600 dark:text-gray-300">Min Qty</label>
            <input type="number" name="min_qty" x-model="stockStatusMin" min="0" required class="h-10 w-full rounded-xl border border-gray-300 px-3 dark:border-gray-700 dark:bg-gray-950 dark:text-white" />
          </div>
          <div>
            <label class="mb-1 block font-semibold text-gray-600 dark:text-gray-300">Max Qty (kosong = &infin;)</label>
            <input type="number" name="max_qty" x-model="stockStatusMax" min="0" class="h-10 w-full rounded-xl border border-gray-300 px-3 dark:border-gray-700 dark:bg-gray-950 dark:text-white" />
          </div>
        </div>
        <div class="grid grid-cols-2 gap-3">
          <div>
            <label class="mb-1 block font-semibold text-gray-600 dark:text-gray-300">Urutan</label>
            <input type="number" name="sort_order" x-model="stockStatusOrder" min="1" required class="h-10 w-full rounded-xl border border-gray-300 px-3 dark:border-gray-700 dark:bg-gray-950 dark:text-white" />
          </div>
          <div>
            <label class="mb-1 block font-semibold text-gray-600 dark:text-gray-300">Badge</label>
            <select name="badge_color" x-model="stockStatusBadge" class="h-10 w-full rounded-xl border border-gray-300 px-2 dark:border-gray-700 dark:bg-gray-950 dark:text-white">
              <option value="gray">Gray</option>
              <option value="brand">Brand</option>
              <option value="amber">Amber</option>
              <option value="emerald">Emerald</option>
              <option value="red">Red</option>
            </select>
          </div>
        </div>
        <label class="flex items-center gap-2"><input type="checkbox" name="is_active" value="1" x-model="stockStatusActive" /> Aktif</label>
        <div class="flex justify-end gap-2 pt-2">
          <button type="button" @click="stockStatusModal = false" class="rounded-xl border border-gray-200 px-4 py-2 font-semibold text-gray-600 dark:border-gray-700 dark:text-gray-300">Batal</button>
          <button type="submit" class="rounded-xl bg-brand-500 px-4 py-2 font-semibold text-white">Simpan</button>
        </div>
      </form>
    </div>
  </div>

  <!-- MODAL PAYMENT METHOD -->
  <div x-show="pmModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900/60 p-4 backdrop-blur-xs">
    <div @click.outside="pmModal = false" class="w-full max-w-md rounded-2xl bg-white p-6 shadow-theme-lg dark:bg-gray-900">
      <h3 class="text-base font-bold text-gray-900 dark:text-white" x-text="pmEdit ? 'Edit Metode Pembayaran' : 'Tambah Metode Pembayaran'"></h3>
      <form :action="pmAction" method="POST" class="mt-4 space-y-3 text-xs">
        @csrf
        <template x-if="pmEdit"><input type="hidden" name="_method" value="PUT"></template>
        <div x-show="!pmEdit">
          <label class="mb-1 block font-semibold text-gray-600 dark:text-gray-300">Kode</label>
          <input type="text" name="code" x-model="pmCode" :required="!pmEdit" placeholder="EWALLET_OVO" class="h-10 w-full rounded-xl border border-gray-300 px-3 font-mono dark:border-gray-700 dark:bg-gray-950 dark:text-white" />
        </div>
        <div>
          <label class="mb-1 block font-semibold text-gray-600 dark:text-gray-300">Nama Metode</label>
          <input type="text" name="name" x-model="pmName" required class="h-10 w-full rounded-xl border border-gray-300 px-3 dark:border-gray-700 dark:bg-gray-950 dark:text-white" />
        </div>
        <div>
          <label class="mb-1 block font-semibold text-gray-600 dark:text-gray-300">Kanal</label>
          <select name="channel" x-model="pmChannel" class="h-10 w-full rounded-xl border border-gray-300 px-3 dark:border-gray-700 dark:bg-gray-950 dark:text-white">
            <option value="cashier">Kasir Workshop</option>
            <option value="online">Portal Online</option>
            <option value="both">Keduanya</option>
          </select>
        </div>
        <label class="flex items-center gap-2"><input type="checkbox" name="is_active" value="1" x-model="pmActive" /> Aktif</label>
        <div class="flex justify-end gap-2 pt-2">
          <button type="button" @click="pmModal = false" class="rounded-xl border border-gray-200 px-4 py-2 font-semibold text-gray-600 dark:border-gray-700 dark:text-gray-300">Batal</button>
          <button type="submit" class="rounded-xl bg-brand-500 px-4 py-2 font-semibold text-white">Simpan</button>
        </div>
      </form>
    </div>
  </div>

  <!-- MODAL LOOKUP (DYNAMIC ACTION PER TABLE) -->
  <div x-show="lookupModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900/60 p-4 backdrop-blur-xs">
    <div @click.outside="lookupModal = false" class="w-full max-w-md rounded-2xl bg-white p-6 shadow-theme-lg dark:bg-gray-900">
      <h3 class="text-base font-bold text-gray-900 dark:text-white">Tambah Referensi Master Data</h3>
      <form
        :action="lookupGroup === 'lead_source' ? '{{ portal_route('admin.master.lead-sources.store') }}' : (lookupGroup === 'symptom_category' ? '{{ portal_route('admin.master.symptoms.store') }}' : '{{ portal_route('admin.master.faults.store') }}')"
        method="POST"
        class="mt-4 space-y-3 text-xs"
      >
        @csrf
        <div>
          <label class="mb-1 block font-semibold text-gray-600 dark:text-gray-300">Tabel Tujuan</label>
          <select x-model="lookupGroup" class="h-10 w-full rounded-xl border border-gray-300 px-3 dark:border-gray-700 dark:bg-gray-950 dark:text-white">
            <option value="lead_source">lead_sources (Sumber Pelanggan)</option>
            <option value="symptom_category">symptom_categories (Gejala Kerusakan)</option>
            <option value="fault_category">fault_categories (Kerusakan Teknis)</option>
          </select>
        </div>
        <div>
          <label class="mb-1 block font-semibold text-gray-600 dark:text-gray-300">Kode</label>
          <input type="text" name="code" x-model="lookupCode" required placeholder="TikTok Ads" class="h-10 w-full rounded-xl border border-gray-300 px-3 font-mono dark:border-gray-700 dark:bg-gray-950 dark:text-white" />
        </div>
        <div>
          <label class="mb-1 block font-semibold text-gray-600 dark:text-gray-300">Label Tampil</label>
          <input type="text" name="name" x-model="lookupName" required placeholder="TikTok Ads Campaign" class="h-10 w-full rounded-xl border border-gray-300 px-3 dark:border-gray-700 dark:bg-gray-950 dark:text-white" />
        </div>
        <div>
          <label class="mb-1 block font-semibold text-gray-600 dark:text-gray-300">Deskripsi (Opsional)</label>
          <input type="text" name="description" class="h-10 w-full rounded-xl border border-gray-300 px-3 dark:border-gray-700 dark:bg-gray-950 dark:text-white" />
        </div>
        <div class="flex justify-end gap-2 pt-2">
          <button type="button" @click="lookupModal = false" class="rounded-xl border border-gray-200 px-4 py-2 font-semibold text-gray-600 dark:border-gray-700 dark:text-gray-300">Batal</button>
          <button type="submit" class="rounded-xl bg-brand-500 px-4 py-2 font-semibold text-white">Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection
