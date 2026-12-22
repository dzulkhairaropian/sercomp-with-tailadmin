@props(['tickets', 'technician' => false])
<section class="portal-card overflow-hidden">
  <div class="flex flex-wrap items-center justify-between gap-3 px-5 py-5 sm:px-6">
    <h2 class="portal-title">{{ $technician ? 'Antrean saya' : 'Tiket terbaru' }}</h2>
    <a class="portal-link" href="{{ portal_route($technician ? 'admin.servis' : 'admin.servis.list') }}">
      Lihat semua <x-portal-icon name="arrow" class="size-4"/>
    </a>
  </div>
  @if($tickets->isEmpty())
    <p class="border-t border-gray-100 p-8 text-center text-sm text-gray-500 dark:border-gray-800 dark:text-gray-400">
      {{ $technician ? 'Belum ada perangkat yang perlu Anda tangani.' : 'Belum ada tiket masuk.' }}
    </p>
  @else
    <div class="hidden grid-cols-[1.15fr_1.6fr_1.5fr_1fr_2rem] gap-4 border-y border-gray-100 bg-gray-50 px-6 py-3 text-sm font-medium text-gray-500 md:grid dark:border-gray-800 dark:bg-white/3 dark:text-gray-400">
      <span>Tiket</span><span>Perangkat</span><span>{{ $technician ? 'Keluhan' : 'Pelanggan' }}</span><span>Status</span><span class="sr-only">Buka</span>
    </div>
    @foreach($tickets as $order)
      <a href="{{ portal_route($technician ? 'admin.workbench' : 'admin.meja-kerja', ['ticket' => $order->ticket_no]) }}"
         class="group grid grid-cols-[1fr_auto] items-center gap-x-4 gap-y-2 border-t border-gray-100 px-5 py-4 text-sm hover:bg-gray-50 md:grid-cols-[1.15fr_1.6fr_1.5fr_1fr_2rem] md:px-6 md:first-of-type:border-0 dark:border-gray-800 dark:hover:bg-white/5">
        <div class="min-w-0">
          <span class="block truncate font-medium text-brand-500 dark:text-brand-400">{{ $order->ticket_no }}</span>
          <span class="text-xs text-gray-500 dark:text-gray-400">{{ $order->created_at?->format('d M Y, H:i') }}</span>
        </div>
        <div class="col-span-2 row-start-2 min-w-0 md:col-span-1 md:row-auto">
          <p class="truncate font-medium dark:text-white/90">{{ $order->device_brand }} {{ $order->device_model }}</p>
          <p class="hidden text-xs text-gray-500 md:block dark:text-gray-400">{{ $order->device_type }}</p>
        </div>
        <p class="col-span-2 truncate text-gray-600 md:col-span-1 dark:text-gray-400">{{ $technician ? $order->issue_chronology : $order->customer?->name }}</p>
        <span @class(['col-start-2 row-start-1 w-fit max-w-36 text-center rounded-full px-2.5 py-1 text-xs font-medium md:col-auto md:row-auto',
          match($order->order_status) {
            'Selesai', 'Diserahkan', 'Closed' => 'bg-success-50 text-success-700 dark:bg-success-500/15 dark:text-emerald-400',
            'Dibatalkan' => 'bg-error-50 text-error-600 dark:bg-error-500/15 dark:text-red-400',
            'Reparasi' => 'bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-300',
            default => 'bg-warning-50 text-amber-700 dark:bg-warning-500/15 dark:text-amber-400',
          }])>{{ $order->awaitingPickup() ? $order->pickupStatus()->value : $order->order_status }}</span>
        <x-portal-icon name="arrow" class="hidden size-5 text-gray-400 group-hover:text-brand-500 md:block"/>
      </a>
    @endforeach
  @endif
</section>
