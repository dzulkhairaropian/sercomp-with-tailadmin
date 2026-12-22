@extends('layouts.admin')

@section('title', 'Stok Suku Cadang - SerComp')
@section('page-title', auth()->user()?->role === 'admin' ? 'Katalog & Inventori Suku Cadang' : 'Katalog Suku Cadang Workshop')
@section('page-subtitle', auth()->user()?->role === 'admin'
  ? 'Monitoring stok suku cadang, penentuan harga jual konsumen, dan valuasi aset workshop.'
  : 'Informasi ketersediaan stok fisik suku cadang original dan pasta pendingin untuk meja kerja perbaikan.')

@section('page-actions')
  @if(auth()->user()?->role === 'admin')
    <button type="button" @click="$dispatch('open-add-part')" class="inline-flex items-center gap-1.5 rounded-xl bg-brand-500 px-4 py-2 text-xs font-semibold text-white shadow-theme-xs transition hover:bg-brand-600">
      + Tambah Item Part
    </button>
  @endif
@endsection

@section('content')
<div
  x-data="{
    addModal: false,
    editModal: false,
    editAction: '',
    editCode: '',
    editName: '',
    editCategory: 'Fan',
    editStock: 0,
    editPrice: 0,
    openEdit(id, code, name, cat, stock, price) {
      this.editAction = '{{ portal_route('admin.sparepart.index') }}/' + id;
      this.editCode = code;
      this.editName = name;
      this.editCategory = cat;
      this.editStock = stock;
      this.editPrice = price;
      this.editModal = true;
    }
  }"
  @open-add-part.window="addModal = true"
>
  <!-- Stats Cards -->
  <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 {{ auth()->user()?->role === 'admin' ? 'xl:grid-cols-4' : 'xl:grid-cols-3' }}">
    <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-gray-950">
      <p class="text-xs font-medium text-gray-500 dark:text-gray-400">Total SKU Item</p>
      <h3 class="mt-1.5 font-mono text-2xl font-bold text-gray-900 dark:text-white">{{ $totalSku ?? 0 }} <span class="text-xs font-normal text-gray-400">Jenis</span></h3>
    </div>
    <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-gray-950">
      <p class="text-xs font-medium text-gray-500 dark:text-gray-400">Total Unit Fisik</p>
      <h3 class="mt-1.5 font-mono text-2xl font-bold text-gray-900 dark:text-white">{{ $totalPcs ?? 0 }} <span class="text-xs font-normal text-gray-400">Pcs</span></h3>
    </div>
    <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-gray-950">
      <p class="text-xs font-medium text-gray-500 dark:text-gray-400">Stok Menipis (&le; 3)</p>
      <h3 class="mt-1.5 font-mono text-2xl font-bold text-gray-900 dark:text-white">{{ $lowStockCount ?? 0 }} <span class="text-xs font-normal text-gray-400">Item</span></h3>
    </div>
    @if(auth()->user()?->role === 'admin')
      <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-gray-950">
        <p class="text-xs font-medium text-gray-500 dark:text-gray-400">Estimasi Valuasi Stok</p>
        <h3 class="mt-1.5 font-mono text-xl font-bold text-gray-900 dark:text-white">Rp {{ number_format(($totalValuation ?? 0), 0, ',', '.') }}</h3>
      </div>
    @endif
  </div>

  <!-- Table -->
  <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-theme-xs dark:border-gray-800 dark:bg-gray-950">
    <div class="flex flex-col justify-between gap-3 border-b border-gray-100 px-6 py-4 sm:flex-row sm:items-center dark:border-gray-800">
      <div>
        <h3 class="text-base font-bold text-gray-900 dark:text-white">Daftar Komponen &amp; Add-on Workshop</h3>
        <p class="text-xs text-gray-500 dark:text-gray-400">Suku cadang bergaransi distributor resmi Indonesia.</p>
      </div>
      <input
        type="text"
        id="sparepartSearch"
        oninput="filterParts()"
        placeholder="Cari nama part / kode..."
        class="h-9 w-full rounded-xl border border-gray-200 bg-gray-50 px-3.5 text-xs text-gray-800 focus:border-brand-500 focus:bg-white focus:outline-hidden sm:w-64 dark:border-gray-700 dark:bg-gray-900 dark:text-white"
      />
    </div>

    <div class="overflow-x-auto">
      <table class="w-full text-left text-xs">
        <thead class="border-b border-gray-100 bg-gray-50 text-[11px] font-bold tracking-wider text-gray-500 uppercase dark:border-gray-800 dark:bg-gray-900 dark:text-gray-400">
          <tr>
            <th class="px-6 py-3.5">Kode Part</th>
            <th class="px-6 py-3.5">Nama Komponen</th>
            <th class="px-6 py-3.5">Kategori</th>
            <th class="px-6 py-3.5">Stok Tersedia</th>
            @if(auth()->user()?->role === 'admin')
              <th class="px-6 py-3.5">Harga Jual</th>
            @endif
            <th class="px-6 py-3.5">Status</th>
            @if(auth()->user()?->role === 'admin')
              <th class="px-6 py-3.5 text-right">Aksi</th>
            @endif
          </tr>
        </thead>
        <tbody id="sparepartBody" class="divide-y divide-gray-100 dark:divide-gray-800">
          @forelse($spareparts ?? [] as $part)
            <tr class="hover:bg-gray-50/70 dark:hover:bg-white/2">
              <td class="px-6 py-4"><code class="font-mono font-bold text-brand-600 dark:text-brand-400">{{ $part->part_code }}</code></td>
              <td class="px-6 py-4 font-semibold text-gray-900 dark:text-white">{{ $part->part_name }}</td>
              <td class="px-6 py-4"><span class="rounded-md border border-gray-200 bg-gray-50 px-2 py-0.5 text-[11px] font-medium text-gray-700 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300">{{ ucfirst($part->category) }}</span></td>
              <td class="px-6 py-4 font-mono font-bold {{ $part->stock_qty <= 3 ? 'text-amber-600 dark:text-amber-400' : 'text-gray-900 dark:text-white' }}">{{ $part->stock_qty }} Pcs</td>
              @if(auth()->user()?->role === 'admin')
                <td class="px-6 py-4 font-mono font-bold text-brand-600 dark:text-brand-400">Rp {{ number_format($part->unit_price, 0, ',', '.') }}</td>
              @endif
              <td class="px-6 py-4">
                @php
                  $resolvedStatus = $stockStatuses->first(fn ($ss) => $ss->min_qty <= $part->stock_qty && (is_null($ss->max_qty) || $ss->max_qty >= $part->stock_qty));
                  $ssName = $resolvedStatus?->name ?? ($part->stock_qty <= 3 ? 'Menipis' : 'Tersedia');
                  $ssColor = match($resolvedStatus?->badge_color ?? ($part->stock_qty <= 3 ? 'amber' : 'emerald')) {
                    'red' => 'bg-red-100 text-red-800 dark:bg-red-500/20 dark:text-red-300',
                    'amber' => 'bg-amber-100 text-amber-800 dark:bg-amber-500/20 dark:text-amber-300',
                    'brand' => 'bg-brand-100 text-brand-800 dark:bg-brand-500/20 dark:text-brand-300',
                    'emerald' => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-500/20 dark:text-emerald-300',
                    default => 'bg-gray-100 text-gray-800 dark:bg-gray-800 dark:text-gray-300',
                  };
                @endphp
                <span class="inline-flex rounded-full px-2.5 py-0.5 text-[11px] font-bold {{ $ssColor }}">{{ $ssName }}</span>
              </td>
              @if(auth()->user()?->role === 'admin')
                <td class="px-6 py-4 text-right">
                  <button
                    type="button"
                    @click="openEdit({{ $part->id }}, '{{ addslashes($part->part_code) }}', '{{ addslashes($part->part_name) }}', '{{ $part->category }}', {{ $part->stock_qty }}, {{ $part->unit_price }})"
                    class="rounded-lg border border-gray-200 px-3 py-1 text-[11px] font-semibold text-gray-700 transition hover:bg-gray-100 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-gray-800"
                  >
                    Edit
                  </button>
                </td>
              @endif
            </tr>
          @empty
            <tr>
              <td colspan="{{ auth()->user()?->role === 'admin' ? 7 : 5 }}" class="px-6 py-8 text-center text-gray-500 dark:text-gray-400">Belum ada suku cadang terdaftar di database.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  <!-- Add Modal -->
  @if(auth()->user()?->role === 'admin')
    <div x-show="addModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900/60 p-4 backdrop-blur-xs">
      <div @click.outside="addModal = false" class="w-full max-w-lg rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-lg dark:border-gray-800 dark:bg-gray-900">
        <h3 class="text-base font-bold text-gray-900 dark:text-white">Tambah Item Suku Cadang Baru</h3>
        <form action="{{ portal_route('admin.sparepart.store') }}" method="POST" class="mt-4 space-y-4 text-xs">
          @csrf
          <div>
            <label class="mb-1 block font-semibold text-gray-600 uppercase dark:text-gray-300">Kode Part (SKU)</label>
            <input type="text" name="part_code" placeholder="FAN-ASUS-G15" required class="h-10 w-full rounded-xl border border-gray-300 bg-white px-3 font-mono dark:border-gray-700 dark:bg-gray-950 dark:text-white" />
          </div>
          <div>
            <label class="mb-1 block font-semibold text-gray-600 uppercase dark:text-gray-300">Nama Komponen</label>
            <input type="text" name="part_name" placeholder="Modul Dual Fan Cooler..." required class="h-10 w-full rounded-xl border border-gray-300 bg-white px-3 dark:border-gray-700 dark:bg-gray-950 dark:text-white" />
          </div>
          <div class="grid grid-cols-2 gap-3">
            <div>
              <label class="mb-1 block font-semibold text-gray-600 uppercase dark:text-gray-300">Kategori</label>
              <select name="category" required class="h-10 w-full rounded-xl border border-gray-300 bg-white px-3 dark:border-gray-700 dark:bg-gray-950 dark:text-white">
                <option value="Fan">Fan</option>
                <option value="RAM">RAM</option>
                <option value="SSD">SSD</option>
                <option value="Screen">Screen</option>
                <option value="PSU">PSU</option>
                <option value="Cable">Cable</option>
              </select>
            </div>
            <div>
              <label class="mb-1 block font-semibold text-gray-600 uppercase dark:text-gray-300">Stok Awal (Pcs)</label>
              <input type="number" name="stock_qty" min="0" value="5" required class="h-10 w-full rounded-xl border border-gray-300 bg-white px-3 dark:border-gray-700 dark:bg-gray-950 dark:text-white" />
            </div>
          </div>
          <div>
            <label class="mb-1 block font-semibold text-gray-600 uppercase dark:text-gray-300">Harga Jual Konsumen (Rp)</label>
            <input type="number" name="unit_price" min="0" step="1000" placeholder="220000" required class="h-10 w-full rounded-xl border border-gray-300 bg-white px-3 font-mono dark:border-gray-700 dark:bg-gray-950 dark:text-white" />
          </div>
          <div class="flex justify-end gap-2 pt-2">
            <button type="button" @click="addModal = false" class="rounded-xl border border-gray-200 px-4 py-2 font-semibold text-gray-600 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300">Batal</button>
            <button type="submit" class="rounded-xl bg-brand-500 px-4 py-2 font-semibold text-white hover:bg-brand-600">Simpan Suku Cadang</button>
          </div>
        </form>
      </div>
    </div>

    <!-- Edit Modal -->
    <div x-show="editModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900/60 p-4 backdrop-blur-xs">
      <div @click.outside="editModal = false" class="w-full max-w-lg rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-lg dark:border-gray-800 dark:bg-gray-900">
        <h3 class="text-base font-bold text-gray-900 dark:text-white">Update Stok Suku Cadang</h3>
        <form :action="editAction" method="POST" class="mt-4 space-y-4 text-xs">
          @csrf
          @method('PUT')
          <div>
            <label class="mb-1 block font-semibold text-gray-600 uppercase dark:text-gray-300">Kode Part (SKU)</label>
            <input type="text" x-model="editCode" readonly class="h-10 w-full rounded-xl border border-gray-200 bg-gray-100 px-3 font-mono text-gray-500 dark:border-gray-800 dark:bg-gray-950 dark:text-gray-400" />
          </div>
          <div>
            <label class="mb-1 block font-semibold text-gray-600 uppercase dark:text-gray-300">Nama Komponen</label>
            <input type="text" name="part_name" x-model="editName" required class="h-10 w-full rounded-xl border border-gray-300 bg-white px-3 dark:border-gray-700 dark:bg-gray-950 dark:text-white" />
          </div>
          <div class="grid grid-cols-2 gap-3">
            <div>
              <label class="mb-1 block font-semibold text-gray-600 uppercase dark:text-gray-300">Kategori</label>
              <select name="category" x-model="editCategory" required class="h-10 w-full rounded-xl border border-gray-300 bg-white px-3 dark:border-gray-700 dark:bg-gray-950 dark:text-white">
                <option value="Fan">Fan</option>
                <option value="RAM">RAM</option>
                <option value="SSD">SSD</option>
                <option value="Screen">Screen</option>
                <option value="PSU">PSU</option>
                <option value="Cable">Cable</option>
              </select>
            </div>
            <div>
              <label class="mb-1 block font-semibold text-gray-600 uppercase dark:text-gray-300">Stok Fisik (Pcs)</label>
              <input type="number" name="stock_qty" x-model="editStock" min="0" required class="h-10 w-full rounded-xl border border-gray-300 bg-white px-3 dark:border-gray-700 dark:bg-gray-950 dark:text-white" />
            </div>
          </div>
          <div>
            <label class="mb-1 block font-semibold text-gray-600 uppercase dark:text-gray-300">Harga Satuan (Rp)</label>
            <input type="number" name="unit_price" x-model="editPrice" min="0" step="1000" required class="h-10 w-full rounded-xl border border-gray-300 bg-white px-3 font-mono dark:border-gray-700 dark:bg-gray-950 dark:text-white" />
          </div>
          <div class="flex justify-end gap-2 pt-2">
            <button type="button" @click="editModal = false" class="rounded-xl border border-gray-200 px-4 py-2 font-semibold text-gray-600 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300">Batal</button>
            <button type="submit" class="rounded-xl bg-brand-500 px-4 py-2 font-semibold text-white hover:bg-brand-600">Perbarui Stok</button>
          </div>
        </form>
      </div>
    </div>
  @endif
</div>
@endsection

@section('scripts')
<script>
  function filterParts() {
    const q = document.getElementById('sparepartSearch').value.toLowerCase();
    document.querySelectorAll('#sparepartBody tr').forEach(r => {
      r.style.display = r.innerText.toLowerCase().includes(q) ? '' : 'none';
    });
  }
</script>
@endsection
