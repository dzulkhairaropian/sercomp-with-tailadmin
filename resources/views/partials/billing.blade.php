@php
  $invoice = $ticket->invoice;
  $warranty = $invoice?->warranty;
  $payments = $invoice?->payments->sortByDesc('paid_at') ?? collect();
  $rp = fn ($amount) => 'Rp '.number_format($amount, 0, ',', '.');
  $lines = [];
  foreach (['Jasa servis' => $ticket->cost_labor, 'Pembersihan' => $ticket->cost_cleaning, 'Penggantian pasta termal' => $ticket->cost_repasta] as $label => $value) {
      if ($value > 0) {
          $lines[] = [$label, null, 1, $value, $value];
      }
  }
  foreach ($ticket->items as $item) {
      $lines[] = [$item->item_name, $item->sparepart?->part_code, $item->quantity, $item->unit_price, $item->subtotal];
  }
  if ($ticket->items->isEmpty() && $ticket->cost_parts > 0) {
      $lines[] = ['Suku cadang', null, 1, $ticket->cost_parts, $ticket->cost_parts];
  }
  $difference = $ticket->total_cost - array_sum(array_column($lines, 4));
  $status = match ($ticket->derived_payment_status) {
      'Paid' => 'Lunas',
      'Partial' => 'Dibayar sebagian',
      'Overpaid' => 'Kelebihan bayar',
      default => $invoice ? 'Belum dibayar' : 'Faktur belum terbit',
  };
@endphp
<div class="mx-auto max-w-5xl space-y-5 print:space-y-2">
  <nav class="no-print flex flex-wrap items-center justify-between gap-3">
    <a class="portal-link" href="{{ portal_route('user.panel', ['ticket' => $ticket->ticket_no]) }}">&larr; Kembali ke tiket</a>
    <div class="flex flex-wrap gap-2">
      <a class="portal-secondary" href="{{ portal_route($history ? 'invoice' : 'transaction.history', ['ticket' => $ticket->ticket_no]) }}">
        {{ $history ? 'Lihat faktur' : 'Riwayat transaksi' }}
      </a>
      <button class="portal-primary" type="button" onclick="window.print()"><x-portal-icon name="download" class="size-4"/> Cetak / PDF</button>
    </div>
  </nav>
  <article class="portal-card overflow-hidden print:border-none">
    <div class="flex flex-wrap justify-between gap-5 border-b border-gray-100 p-5 sm:p-7 print:p-2">
      <div>
        <p class="mb-3 text-sm font-medium text-brand-600">SerComp Workshop</p>
        <h1 class="text-2xl font-semibold tracking-tight">{{ $history ? 'Riwayat transaksi' : 'Faktur servis' }}</h1>
        <p class="mt-1 text-sm text-gray-500">{{ $invoice?->invoice_no ?? '—' }} &middot; {{ $ticket->ticket_no }}</p>
      </div>
      <div class="sm:text-right">
        <span @class(['inline-block rounded-full px-3 py-1 text-sm font-medium',
          $status === 'Lunas' ? 'bg-success-50 text-success-700' : 'bg-warning-50 text-amber-700'])>{{ $status }}</span>
        <p class="mt-2 text-sm text-gray-500">{{ $invoice?->created_at?->format('d M Y') }}</p>
      </div>
    </div>
    <dl class="grid gap-5 p-5 text-sm sm:grid-cols-3 sm:p-7 print:grid-cols-3 print:p-2">
      <div><dt class="text-gray-500">Pelanggan</dt><dd class="mt-1 font-medium">{{ $ticket->customer_name }}<br>{{ $ticket->company_name ?? $ticket->customer?->company_name }}</dd></div>
      <div><dt class="text-gray-500">Perangkat</dt><dd class="mt-1 font-medium">{{ $ticket->device_type }} {{ $ticket->device_brand }} {{ $ticket->device_model }}</dd></div>
      <div><dt class="text-gray-500">Penyerahan</dt><dd class="mt-1 font-medium">{{ $ticket->delivery_method }}</dd></div>
    </dl>
    <div class="flex flex-col">
      <section @class(['border-t border-gray-100 p-5 sm:p-7 print:p-2', 'order-last' => $history])>
        <h2 class="portal-title mb-4">Rincian biaya</h2>
        <table class="w-full text-left text-sm tabular-nums">
          <thead class="text-gray-500">
            <tr>
              <th class="py-2 font-medium">Layanan atau komponen</th>
              <th class="text-center font-medium">Jml.</th>
              <th class="hidden text-right font-medium sm:table-cell print:table-cell">Harga satuan</th>
              <th class="text-right font-medium">Subtotal</th>
            </tr>
          </thead>
          <tbody>
            @forelse($lines as [$name, $sku, $qty, $price, $subtotal])
              <tr class="border-t border-gray-100">
                <td class="py-3 pr-2">{{ $name }}<span class="block text-xs text-gray-500">{{ $sku }}</span></td>
                <td class="text-center">{{ $qty }}</td>
                <td class="hidden text-right sm:table-cell print:table-cell">{{ $rp($price) }}</td>
                <td class="text-right whitespace-nowrap">{{ $rp($subtotal) }}</td>
              </tr>
            @empty
              <tr><td colspan="4" class="py-3 text-gray-500">Belum ada rincian biaya.</td></tr>
            @endforelse
          </tbody>
        </table>
        <dl class="ml-auto mt-3 max-w-sm space-y-2 border-t border-gray-200 pt-4 text-sm tabular-nums">
          @if($lines && abs($difference) >= 1)
            <div class="flex justify-between"><dt>Penyesuaian</dt><dd>{{ $rp($difference) }}</dd></div>
          @endif
          <div class="flex justify-between"><dt>Total tagihan</dt><dd>{{ $rp($ticket->total_cost) }}</dd></div>
          <div class="flex justify-between"><dt>Sudah dibayar</dt><dd>{{ $rp($ticket->total_paid) }}</dd></div>
          <div class="flex justify-between text-base font-semibold"><dt>{{ $ticket->outstanding < 0 ? 'Kelebihan bayar' : 'Sisa tagihan' }}</dt><dd>{{ $rp(abs($ticket->outstanding)) }}</dd></div>
        </dl>
      </section>
      <section class="border-t border-gray-100 p-5 sm:p-7 print:p-2">
        <h2 class="portal-title mb-3">Pembayaran</h2>
        @forelse($payments as $payment)
          <div class="flex flex-wrap justify-between gap-2 border-b border-gray-100 py-3 text-sm last:border-0">
            <div>
              <p class="font-medium">{{ $payment->payment_method }} &middot; {{ $payment->payment_type }}</p>
              <p class="break-all text-gray-500">{{ $payment->paid_at?->format('d M Y, H:i') }} &middot; {{ $payment->payment_reference }}</p>
              @if($history && $payment->notes)<p class="mt-1 text-gray-600">{{ $payment->notes }}</p>@endif
            </div>
            <div class="sm:text-right">
              <p class="font-semibold">{{ $rp($payment->amount) }}</p>
              <p class="text-gray-500">{{ $payment->status }}</p>
            </div>
          </div>
        @empty
          <p class="text-sm text-gray-500">Belum ada pembayaran untuk tiket ini.</p>
        @endforelse
      </section>
    </div>
    @if($warranty)
      <section class="break-inside-avoid border-t border-gray-100 bg-brand-50 p-5 text-sm sm:p-7 print:p-2">
        <h2 class="portal-title mb-1">Garansi digital &middot; {{ $warranty->warranty_code }}</h2>
        <p>{{ $warranty->starts_at?->format('d M Y') }} – {{ $warranty->expires_at?->format('d M Y') }} &middot; {{ $warranty->warranty_status }}</p>
      </section>
    @endif
  </article>
</div>
