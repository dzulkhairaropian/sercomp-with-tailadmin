@extends('layouts.admin')

@section('title', 'Daftar Servis Unit Laptop & PC - SerComp')
@section('page-title', 'Daftar servis')
@section('page-subtitle', 'Cari perangkat atau saring tiket berdasarkan tahap servis.')

@section('page-actions')
  <a href="{{ portal_route('booking') }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 rounded-xl bg-brand-500 px-4 py-2 text-xs font-semibold text-white shadow-theme-xs transition hover:bg-brand-600">
    + Input Tiket Baru
  </a>
@endsection

@section('content')
<div x-data="{ assignModal: false, assignTicket: '', assignDevice: '', assignAction: '' }">
  @if(request()->filled('search') || request()->filled('negotiation'))
    <div class="mb-4 flex flex-wrap items-center gap-3 text-sm">
      <span>{{ $tickets->count() }} hasil untuk “{{ request('search', 'Permintaan negosiasi') }}”</span>
      <a href="{{ url()->current() }}" class="portal-link">Hapus filter</a>
    </div>
  @endif
  <!-- Filter & Search Bar -->
  <div class="mb-6 rounded-2xl border border-gray-200 bg-white p-4 shadow-theme-xs dark:border-gray-800 dark:bg-gray-950">
    <div class="flex flex-col justify-between gap-3 lg:flex-row lg:items-center">
      <div class="flex flex-wrap gap-1.5" id="filterButtonGroup">
        <button onclick="applyFilter('all', this)" class="filter-btn rounded-lg bg-brand-500 px-3 py-1.5 text-xs font-semibold text-white">
          Semua ({{ $countAll ?? count($tickets) }})
        </button>
        <button onclick="applyFilter('Laptop', this)" class="filter-btn rounded-lg border border-gray-200 px-3 py-1.5 text-xs font-semibold text-gray-600 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-gray-800">
          Laptop ({{ $countLaptop ?? 0 }})
        </button>
        <button onclick="applyFilter('PC Desktop', this)" class="filter-btn rounded-lg border border-gray-200 px-3 py-1.5 text-xs font-semibold text-gray-600 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-gray-800">
          PC Desktop ({{ $countPc ?? 0 }})
        </button>
        <button onclick="applyFilter('Menunggu', this)" class="filter-btn rounded-lg border border-gray-200 px-3 py-1.5 text-xs font-semibold text-gray-600 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-gray-800">
          Butuh Tindakan ({{ $countApproval ?? 0 }})
        </button>
        <button onclick="applyFilter('Dikerjakan', this)" class="filter-btn rounded-lg border border-gray-200 px-3 py-1.5 text-xs font-semibold text-gray-600 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-gray-800">
          Dikerjakan ({{ $countProgress ?? 0 }})
        </button>
        <button onclick="applyFilter('Selesai', this)" class="filter-btn rounded-lg border border-gray-200 px-3 py-1.5 text-xs font-semibold text-gray-600 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-gray-800">
          Selesai &amp; Closed ({{ $countCompleted ?? 0 }})
        </button>
        <button onclick="applyFilter('Dibatalkan', this)" class="filter-btn rounded-lg border border-gray-200 px-3 py-1.5 text-xs font-semibold text-gray-600 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-gray-800">
          Dibatalkan ({{ $countCancelled ?? 0 }})
        </button>
      </div>

      <div class="w-full lg:w-72">
        <input
          type="text"
          id="serviceSearchInput"
          oninput="filterServiceTable()"
          placeholder="Cari nomor tiket, nama, perangkat..."
          class="h-9 w-full rounded-xl border border-gray-200 bg-gray-50 px-3.5 text-xs text-gray-800 focus:border-brand-500 focus:bg-white focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white"
        />
      </div>
    </div>
  </div>

  <!-- Table -->
  <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-theme-xs dark:border-gray-800 dark:bg-gray-950">
    <div class="border-b border-gray-100 px-6 py-4 dark:border-gray-800">
      <h3 class="text-base font-bold text-gray-900 dark:text-white">Antrean Servis Unit</h3>
    </div>
    <div class="overflow-x-auto">
      <table class="w-full text-left text-xs" id="serviceTable">
        <thead class="border-b border-gray-100 bg-gray-50 text-[11px] font-bold tracking-wider text-gray-500 uppercase dark:border-gray-800 dark:bg-gray-900 dark:text-gray-400">
          <tr>
            <th class="px-5 py-3.5">No. Tiket</th>
            <th class="px-5 py-3.5">Tgl Masuk</th>
            <th class="px-5 py-3.5">Pelanggan</th>
            <th class="px-5 py-3.5">Perangkat</th>
            <th class="px-5 py-3.5">Kendala / Diagnosa</th>
            <th class="px-5 py-3.5">Teknisi PJ</th>
            @if(auth()->user()?->role === 'admin')
              <th class="px-5 py-3.5">Estimasi Biaya</th>
            @endif
            <th class="px-5 py-3.5">Status</th>
            <th class="px-5 py-3.5 text-right">Aksi</th>
          </tr>
        </thead>
        <tbody id="serviceTableBody" class="divide-y divide-gray-100 dark:divide-gray-800">
          @forelse($tickets as $t)
            <tr data-device="{{ $t->device_type }}" data-status="{{ $t->status }}" class="hover:bg-gray-50/70 dark:hover:bg-white/2">
              <td class="px-5 py-4">
                <span class="font-mono font-bold text-brand-600 dark:text-brand-400">{{ $t->ticket_no }}</span>
                @if($t->step === 3 || $t->step === 5)
                  <span class="ml-1 rounded bg-brand-500 px-1.5 py-0.5 text-[9px] font-bold text-white">AKTIF</span>
                @endif
              </td>
              <td class="px-5 py-4 text-gray-500 dark:text-gray-400">{{ $t->created_at ? $t->created_at->format('d M Y') : date('d M Y') }}</td>
              <td class="px-5 py-4">
                <strong class="block text-gray-900 dark:text-white">{{ $t->customer_name }}</strong>
                <span class="font-mono text-[11px] text-gray-500 dark:text-gray-400">{{ $t->customer_phone }}</span>
              </td>
              <td class="px-5 py-4">
                <span class="mb-1 inline-flex rounded border border-gray-200 bg-gray-50 px-2 py-0.5 text-[10px] font-semibold text-gray-700 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300">{{ $t->device_type }}</span>
                <strong class="block text-gray-900 dark:text-white">{{ $t->device_brand }} {{ $t->device_model }}</strong>
              </td>
              <td class="max-w-[240px] px-5 py-4">
                <span class="block truncate text-gray-600 dark:text-gray-300">{{ $t->issue_chronology }}</span>
                @if($t->diagnosis)
                  <span class="mt-0.5 block font-semibold text-gray-800 dark:text-gray-200">{{ Str::limit($t->diagnosis, 55) }}</span>
                @else
                  <span class="mt-0.5 block italic text-gray-400">Belum diperiksa fisik</span>
                @endif
              </td>
              <td class="px-5 py-4">
                @if($t->technician)
                  <span class="inline-flex rounded-full bg-brand-50 px-2.5 py-1 text-[11px] font-bold text-brand-700 dark:bg-brand-500/15 dark:text-brand-400">{{ $t->technician->name }}</span>
                @elseif(auth()->user()?->role === 'admin')
                  <button
                    type="button"
                    @click="assignModal = true; assignTicket = '{{ $t->ticket_no }}'; assignDevice = '{{ addslashes($t->device_brand . ' ' . $t->device_model) }}'; assignAction = '{{ portal_route('admin.assign.technician', ['ticket' => $t->ticket_no]) }}'"
                    class="rounded-lg border border-amber-300 bg-amber-50 px-2.5 py-1 text-[11px] font-bold text-amber-700 transition hover:bg-amber-100 dark:border-amber-800 dark:bg-amber-950/30 dark:text-amber-300"
                  >
                    + Tugaskan teknisi
                  </button>
                @else
                  <span class="text-gray-400">Belum Di-assign</span>
                @endif
              </td>
              @if(auth()->user()?->role === 'admin')
                <td class="px-5 py-4">
                  <strong class="font-mono text-gray-900 dark:text-white">Rp {{ number_format($t->total_cost, 0, ',', '.') }}</strong>
                  <span class="block text-[10px] font-bold {{ $t->payment_status === 'Paid' ? 'text-emerald-600' : 'text-amber-600' }}">
                    {{ strtoupper($t->payment_status) }}
                  </span>
                </td>
              @endif
              <td class="px-5 py-4">
                @php
                  $badgeStyle = match($t->status) {
                    'Dibatalkan' => 'bg-red-100 text-red-800 dark:bg-red-500/20 dark:text-red-300',
                    default => match($t->step) {
                      1, 2 => 'bg-cyan-100 text-cyan-800 dark:bg-cyan-500/20 dark:text-cyan-300',
                      3, 4 => 'bg-amber-100 text-amber-800 dark:bg-amber-500/20 dark:text-amber-300',
                      5 => 'bg-indigo-100 text-indigo-800 dark:bg-indigo-500/20 dark:text-indigo-300',
                      6 => 'bg-brand-100 text-brand-800 dark:bg-brand-500/20 dark:text-brand-300',
                      7 => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-500/20 dark:text-emerald-300',
                      default => 'bg-gray-100 text-gray-800 dark:bg-gray-800 dark:text-gray-300',
                    }
                  };
                @endphp
                <span class="inline-flex rounded-full px-2.5 py-1 text-[11px] font-bold {{ $badgeStyle }}">{{ $t->awaitingPickup() ? $t->pickupStatus()->value : $t->status }}</span>
              </td>
              <td class="px-5 py-4 text-right">
                <div class="inline-flex items-center gap-1.5">
                  <a href="{{ auth()->user()?->role === 'admin' ? portal_route('admin.meja-kerja', ['ticket' => $t->ticket_no]) : portal_route('admin.workbench', ['ticket' => $t->ticket_no]) }}" class="rounded-lg bg-brand-500 px-3 py-1.5 text-[11px] font-semibold text-white transition hover:bg-brand-600">
                    {{ $t->awaitingPickup() ? 'Penjemputan' : 'Meja Kerja' }}
                  </a>
                  @if(auth()->user()?->role === 'admin')
                    <a href="{{ portal_route('invoice', ['ticket' => $t->ticket_no]) }}" target="_blank" rel="noopener noreferrer" class="rounded-lg border border-gray-200 px-2.5 py-1.5 text-[11px] font-semibold text-gray-600 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-gray-800">
                      Invoice
                    </a>
                  @endif
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="{{ auth()->user()?->role === 'admin' ? 9 : 8 }}" class="px-6 py-8 text-center text-gray-500 dark:text-gray-400">Belum ada antrean servis unit di database.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  <!-- Assign Technician Modal -->
  @if(auth()->user()?->role === 'admin')
    <div x-show="assignModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900/60 p-4 backdrop-blur-xs">
      <div @click.outside="assignModal = false" class="w-full max-w-md rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-lg dark:border-gray-800 dark:bg-gray-900">
        <h3 class="text-base font-bold text-gray-900 dark:text-white">Tugaskan Teknisi</h3>
        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
          Pilih staf teknisi untuk tiket <strong class="font-mono text-brand-500" x-text="'#' + assignTicket"></strong> (<span x-text="assignDevice"></span>).
        </p>
        <form :action="assignAction" method="POST" class="mt-4 space-y-4">
          @csrf
          <div>
            <label class="mb-1.5 block text-xs font-semibold text-gray-700 dark:text-gray-300">Pilih Teknisi</label>
            <select name="technician_id" required class="h-10 w-full rounded-xl border border-gray-300 bg-white px-3 text-xs text-gray-800 dark:border-gray-700 dark:bg-gray-950 dark:text-white">
              <option value="">-- Pilih Staf Teknisi --</option>
              @foreach($technicians ?? [] as $tech)
                <option value="{{ $tech->id }}">{{ $tech->name }} ({{ $tech->tech_code ?? 'TEK' }}) - {{ $tech->specialization ?? 'Hardware' }}</option>
              @endforeach
            </select>
          </div>
          <div class="flex justify-end gap-2 pt-2">
            <button type="button" @click="assignModal = false" class="rounded-xl border border-gray-200 px-4 py-2 text-xs font-semibold text-gray-600 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-gray-800">Batal</button>
            <button type="submit" class="rounded-xl bg-brand-500 px-4 py-2 text-xs font-semibold text-white hover:bg-brand-600">Tugaskan</button>
          </div>
        </form>
      </div>
    </div>
  @endif
</div>
@endsection

@section('scripts')
<script>
  let activeFilterValue = 'all';

  function applyFilter(filter, btn) {
    activeFilterValue = filter;
    document.querySelectorAll('#filterButtonGroup .filter-btn').forEach(b => {
      b.className = "filter-btn rounded-lg border border-gray-200 px-3 py-1.5 text-xs font-semibold text-gray-600 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-gray-800";
    });
    btn.className = "filter-btn rounded-lg bg-brand-500 px-3 py-1.5 text-xs font-semibold text-white";
    filterServiceTable();
  }

  function filterServiceTable() {
    const search = document.getElementById('serviceSearchInput').value.toLowerCase();
    const rows = document.querySelectorAll('#serviceTableBody tr');
    rows.forEach(r => {
      const text = r.innerText.toLowerCase();
      const dev = r.getAttribute('data-device') || '';
      const st = r.getAttribute('data-status') || '';
      const matchSearch = text.includes(search);
      let matchFilter = true;

      if (activeFilterValue !== 'all') {
        if (activeFilterValue === 'Laptop') matchFilter = dev.includes('Laptop');
        else if (activeFilterValue === 'PC Desktop') matchFilter = dev.includes('PC Desktop');
        else if (activeFilterValue === 'Menunggu') matchFilter = st.toLowerCase().includes('menunggu') || st.toLowerCase().includes('approval');
        else if (activeFilterValue === 'Dikerjakan') matchFilter = st.toLowerCase().includes('reparasi');
        else if (activeFilterValue === 'Selesai') matchFilter = st.toLowerCase().includes('selesai') || st.toLowerCase().includes('closed') || st.toLowerCase().includes('diserahkan');
        else if (activeFilterValue === 'Dibatalkan') matchFilter = st.toLowerCase().includes('dibatalkan');
      }
      r.style.display = (matchSearch && matchFilter) ? '' : 'none';
    });
  }
</script>
@endsection
