@extends('layouts.admin')

@section('title', 'Kasir & Serah Terima Unit - SerComp')
@section('page-title', 'Kasir & Meja Penyerahan Unit')
@section('page-subtitle', 'Penerimaan pelunasan (Tunai, EDC, Transfer, QRIS), pencetakan faktur invoice A4, dan serah terima unit ber-tandatangan.')

@section('content')
<div
  x-data="{
    payModal: false,
    payAction: '',
    payTicket: '',
    payCustomer: '',
    payAmount: '',
    openPayModal(action, ticket, customer, amount) {
      this.payAction = action;
      this.payTicket = ticket;
      this.payCustomer = customer;
      this.payAmount = amount;
      this.payModal = true;
    }
  }"
>
  <!-- 3 KPI Cards -->
  <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-3">
    <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-gray-950">
      <p class="text-xs font-medium text-gray-500 dark:text-gray-400">Belum Lunas (Bayar di Kasir)</p>
      <h3 class="mt-1.5 font-mono text-2xl font-bold text-gray-900 dark:text-white">{{ $countUnpaidReady ?? 0 }} <span class="text-xs font-normal text-gray-400">Unit</span></h3>
      <p class="mt-1 text-[11px] text-gray-400">Tagihan yang belum lunas</p>
    </div>

    <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-gray-950">
      <p class="text-xs font-medium text-gray-500 dark:text-gray-400">Siap Diserahkan ke Konsumen</p>
      <h3 class="mt-1.5 font-mono text-2xl font-bold text-gray-900 dark:text-white">{{ $countReadyHandover ?? 0 }} <span class="text-xs font-normal text-gray-400">Unit</span></h3>
      <p class="mt-1 text-[11px] text-gray-400">Membutuhkan tanda tangan digital</p>
    </div>

    <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-gray-950">
      <p class="text-xs font-medium text-gray-500 dark:text-gray-400">Total tiket kasir</p>
      <h3 class="mt-1.5 font-mono text-2xl font-bold text-gray-900 dark:text-white">{{ count($orders ?? []) }} <span class="text-xs font-normal text-gray-400">Transaksi</span></h3>
      <p class="mt-1 text-[11px] text-gray-400">Bergaransi e-Warranty</p>
    </div>
  </div>

  <!-- Table -->
  <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-theme-xs dark:border-gray-800 dark:bg-gray-950">
    <div class="border-b border-gray-100 px-6 py-4 dark:border-gray-800">
      <h3 class="text-base font-bold text-gray-900 dark:text-white">Antrean Kasir &amp; Serah Terima Unit</h3>
      <p class="text-xs text-gray-500 dark:text-gray-400">Catat pembayaran setelah pelanggan menyetujui estimasi atau saat pengambilan perangkat.</p>
    </div>

    <div class="overflow-x-auto">
      <table class="w-full text-left text-xs">
        <thead class="border-b border-gray-100 bg-gray-50 text-[11px] font-bold tracking-wider text-gray-500 uppercase dark:border-gray-800 dark:bg-gray-900 dark:text-gray-400">
          <tr>
            <th class="px-5 py-3.5">No. Tiket</th>
            <th class="px-5 py-3.5">Pelanggan</th>
            <th class="px-5 py-3.5">Perangkat</th>
            <th class="px-5 py-3.5">Teknisi PJ</th>
            <th class="px-5 py-3.5">Total Tagihan</th>
            <th class="px-5 py-3.5">Status Bayar</th>
            <th class="px-5 py-3.5">Serah Terima</th>
            <th class="px-5 py-3.5 text-right">Aksi Kasir</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
          @forelse($orders as $o)
            <tr class="hover:bg-gray-50/70 dark:hover:bg-white/2">
              <td class="px-5 py-4">
                <span class="font-mono font-bold text-brand-600 dark:text-brand-400">{{ $o->ticket_no }}</span>
                <span class="mt-0.5 block text-[10px] text-gray-400">{{ $o->updated_at?->diffForHumans() }}</span>
              </td>
              <td class="px-5 py-4">
                <strong class="block text-gray-900 dark:text-white">{{ $o->customer?->name ?? 'Guest' }}</strong>
                <span class="font-mono text-[11px] text-gray-500 dark:text-gray-400">{{ $o->customer?->phone ?? '-' }}</span>
              </td>
              <td class="px-5 py-4">
                <strong class="block text-gray-900 dark:text-white">{{ $o->device_type }}</strong>
                <span class="text-gray-500 dark:text-gray-400">{{ $o->device_brand }} {{ $o->device_model }}</span>
              </td>
              <td class="px-5 py-4">
                <span class="inline-flex rounded-md border border-gray-200 bg-gray-50 px-2 py-0.5 text-[11px] font-medium text-gray-700 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300">
                  {{ $o->technician?->name ?? 'Staf Workshop' }}
                </span>
              </td>
              <td class="px-5 py-4 font-mono font-bold text-gray-900 dark:text-white">
                Rp {{ number_format($o->invoice?->amount_total ?? 0, 0, ',', '.') }}
              </td>
              <td class="px-5 py-4">
                @if($o->invoice?->payment_status === 'Paid')
                  <span class="inline-flex rounded-full bg-emerald-100 px-2.5 py-0.5 text-[11px] font-bold text-emerald-800 dark:bg-emerald-500/20 dark:text-emerald-300">
                    LUNAS ({{ $o->invoice->payment_method }})
                  </span>
                @else
                  <span class="inline-flex rounded-full bg-amber-100 px-2.5 py-0.5 text-[11px] font-bold text-amber-800 dark:bg-amber-500/20 dark:text-amber-300">
                    BELUM LUNAS
                  </span>
                @endif
              </td>
              <td class="px-5 py-4">
                @if($o->order_status === 'Approval Biaya')
                  <span class="text-brand-500">Estimasi disetujui</span>
                @elseif($o->unit_handed_over)
                  <span class="inline-flex rounded-full bg-emerald-100 px-2.5 py-0.5 text-[11px] font-bold text-emerald-800 dark:bg-emerald-500/20 dark:text-emerald-300">Diserahkan</span>
                  <span class="mt-0.5 block text-[10px] text-gray-400">Penerima: {{ $o->receiver_name }}</span>
                @else
                  <span class="inline-flex rounded-full bg-amber-100 px-2.5 py-0.5 text-[11px] font-bold text-amber-800 dark:bg-amber-500/20 dark:text-amber-300">Belum Diserahkan</span>
                @endif
              </td>
              <td class="px-5 py-4 text-right">
                <div class="inline-flex items-center gap-1.5">
                  @if($o->invoice && $o->outstanding > 0)
                    <button
                      type="button"
                      @click="openPayModal('{{ portal_route('admin.kasir.pay', ['ticket' => $o->ticket_no]) }}', '{{ $o->ticket_no }}', '{{ addslashes($o->customer?->name ?? 'Guest') }}', '{{ number_format($o->outstanding, 0, ',', '.') }}')"
                      class="rounded-lg bg-emerald-600 px-3 py-1.5 text-[11px] font-semibold text-white transition hover:bg-emerald-700"
                    >
                      Bayar
                    </button>
                  @endif
                  <a href="{{ portal_route('invoice', ['ticket' => $o->ticket_no]) }}" target="_blank" rel="noopener noreferrer" class="rounded-lg border border-gray-200 px-2.5 py-1.5 text-[11px] font-semibold text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-gray-800">
                    Cetak
                  </a>
                  <a href="{{ portal_route('admin.meja-kerja', ['ticket' => $o->ticket_no]) }}" class="rounded-lg border border-brand-200 px-2.5 py-1.5 text-[11px] font-semibold text-brand-600 hover:bg-brand-50 dark:border-brand-800 dark:text-brand-400">
                    Detail
                  </a>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="8" class="px-6 py-8 text-center text-gray-500 dark:text-gray-400">Belum ada tiket untuk kasir.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  <!-- Pay Modal -->
  <div x-show="payModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900/60 p-4 backdrop-blur-xs">
    <div @click.outside="payModal = false" class="w-full max-w-md rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-lg dark:border-gray-800 dark:bg-gray-900">
      <h3 class="text-base font-bold text-gray-900 dark:text-white">Penerimaan Pembayaran Kasir</h3>
      <form :action="payAction" method="POST" class="mt-4 space-y-4 text-xs">
        @csrf
        <div class="space-y-1.5 rounded-xl border border-gray-100 bg-gray-50 p-3.5 dark:border-gray-800 dark:bg-gray-950">
          <div class="flex justify-between">
            <span class="text-gray-500">Nomor Tiket:</span>
            <strong class="font-mono text-brand-600 dark:text-brand-400" x-text="'#' + payTicket"></strong>
          </div>
          <div class="flex justify-between">
            <span class="text-gray-500">Pelanggan:</span>
            <strong class="text-gray-900 dark:text-white" x-text="payCustomer"></strong>
          </div>
          <div class="flex justify-between">
            <span class="text-gray-500">Sisa tagihan</span>
            <strong class="font-mono text-sm text-emerald-600 dark:text-emerald-400" x-text="'Rp ' + payAmount"></strong>
          </div>
        </div>
        <div>
          <label class="mb-1 block font-semibold text-gray-600 uppercase dark:text-gray-300">Metode Pembayaran</label>
          <select name="payment_method" required class="h-10 w-full rounded-xl border border-gray-300 bg-white px-3 dark:border-gray-700 dark:bg-gray-950 dark:text-white">
            @forelse($paymentMethods ?? [] as $pm)
              <option value="{{ $pm->name }}">{{ $pm->name }}</option>
            @empty
              <option value="Tunai / Kasir">Uang Tunai / Cash (Kasir)</option>
              <option value="Transfer Bank / EDC">Debit / Kartu Kredit EDC / Transfer Bank</option>
              <option value="QRIS Dinamis">QRIS Statis / Dinamis</option>
            @endforelse
          </select>
        </div>
        <div class="flex justify-end gap-2 pt-2">
          <button type="button" @click="payModal = false" class="rounded-xl border border-gray-200 px-4 py-2 font-semibold text-gray-600 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300">Batal</button>
          <button type="submit" class="rounded-xl bg-emerald-600 px-4 py-2 font-semibold text-white hover:bg-emerald-700">Konfirmasi Pembayaran</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection
