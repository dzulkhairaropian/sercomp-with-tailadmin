@php
  $pickup = $ticket->pickup;
  $status = $ticket->pickupStatus();
  $stages = \App\Enums\PickupStatus::cases();
  $current = array_search($status, $stages, true);
  $technician = $pickup?->technician ?? $ticket->technician;
@endphp

<section class="portal-card mb-6 overflow-hidden" aria-labelledby="pickup-title">
  <div class="flex flex-wrap items-center justify-between gap-4 border-b border-gray-100 px-5 py-4 sm:px-6">
    <div class="flex items-center gap-3">
      <div class="grid size-11 shrink-0 place-items-center rounded-xl bg-brand-50 text-brand-500"><x-portal-icon name="truck" class="size-6"/></div>
      <div>
        <h2 class="portal-title" id="pickup-title">Penjemputan perangkat</h2>
        @if($ticket->awaitingPickup())
          <div class="mt-1 flex flex-wrap items-center gap-2 text-sm">
            <span id="displayTicketNo" class="font-medium text-brand-600">{{ $ticket->ticket_no }}</span>
            <button type="button" onclick="copyCurrentTicket()" class="rounded-md border border-gray-200 px-2 py-1 text-xs font-medium hover:bg-gray-50">
              <span id="textCopyUserPanel">Salin</span>
            </button>
            <span class="text-gray-500">Reservasi · Tahap servis 1 dari 7</span>
          </div>
        @else
          <p class="text-sm text-gray-500">{{ $ticket->ticket_no }}</p>
        @endif
      </div>
    </div>
    <a class="portal-link" href="{{ portal_route('user.panel', ['ticket' => $ticket->ticket_no]) }}">Perbarui status</a>
  </div>
  <div class="grid gap-6 p-5 sm:p-6 lg:grid-cols-[1fr_22rem]">
    <div class="min-w-0">
      <h3 class="text-xl font-semibold tracking-tight">{{ $status->value }}</h3>
      <p class="mt-1 text-sm text-gray-600">{{ $status->description() }}</p>
      <ol class="mt-6 flex flex-col gap-4 md:flex-row md:gap-0">
        @foreach($stages as $index => $stage)
          <li class="relative flex flex-1 items-center gap-3 md:flex-col md:text-center" @if($index === $current) aria-current="step" @endif>
            @unless($loop->last)
              <span aria-hidden="true" @class(['absolute top-8 left-4 h-4 w-px md:top-4 md:left-1/2 md:h-0.5 md:w-full',
                $index < $current ? 'bg-success-500' : 'bg-gray-200'])></span>
            @endunless
            <span @class(['relative z-10 grid size-8 shrink-0 place-items-center rounded-full text-sm font-medium',
              'bg-success-500 text-white' => $index < $current,
              'bg-brand-500 text-white ring-4 ring-brand-50' => $index === $current,
              'bg-gray-100 text-gray-500' => $index > $current])>
              @if($index < $current) &check; @else {{ $loop->iteration }} @endif
            </span>
            <span @class(['text-sm md:max-w-28', $index === $current ? 'font-medium text-brand-600' : 'text-gray-600'])>{{ $stage->value }}</span>
          </li>
        @endforeach
      </ol>
    </div>
    <div class="min-w-0 rounded-xl bg-gray-50 p-5 text-sm break-words">
      <p class="text-gray-500">Perangkat</p>
      <p class="mt-1 font-medium">{{ $ticket->device_type }} · {{ $ticket->device_brand }} {{ $ticket->device_model }}</p>
      <p class="mt-4 text-gray-500">Teknisi penjemput</p>
      <p class="mt-1 font-medium">{{ $technician?->name ?? 'Belum ditugaskan' }}</p>
      @if($isVerified)
        <p class="mt-4 text-gray-500">Alamat penjemputan</p>
        <p class="mt-1 whitespace-pre-line">{{ $ticket->pickup_address }}</p>
      @endif
      @if($pickup)
        <dl class="mt-4 space-y-2 border-t border-gray-200 pt-3">
          @foreach(['Berangkat' => $pickup->departed_at, 'Dijemput' => $pickup->collected_at, 'Tiba di workshop' => $pickup->received_at] as $label => $time)
            @if($time)
              <div class="flex flex-wrap justify-between gap-x-2"><dt class="text-gray-500">{{ $label }}</dt><dd>{{ $time->format('d M Y, H:i') }}</dd></div>
            @endif
          @endforeach
        </dl>
      @endif
    </div>
  </div>
  @if($pickup?->customer_confirmed_at)
    <p class="border-t border-gray-100 px-5 py-4 text-sm font-medium text-success-700 sm:px-6">
      Penyerahan ke teknisi dikonfirmasi pada {{ $pickup->customer_confirmed_at->format('d M Y, H:i') }}.
    </p>
  @elseif($pickup?->collected_at)
    <form method="post" action="{{ portal_route('user.pickup.confirm', ['ticket' => $ticket->ticket_no]) }}" class="flex flex-wrap items-end gap-4 border-t border-gray-100 p-5 sm:px-6">
      @csrf
      <div class="w-full">
        <h3 class="font-medium">Apakah perangkat sudah Anda serahkan ke teknisi?</h3>
        <p class="mt-1 text-sm text-gray-500">Konfirmasi ini hanya mencatat penyerahan perangkat. Persetujuan biaya dilakukan setelah pemeriksaan.</p>
      </div>
      @unless($isVerified)
        <div class="w-full sm:w-60">
          <label for="pickup-pin" class="portal-label">PIN tiket</label>
          <input class="portal-input" id="pickup-pin" type="password" name="security_pin" autocomplete="off" maxlength="4" minlength="4" required>
        </div>
      @endunless
      <button class="portal-primary" type="submit">Ya, perangkat sudah diserahkan</button>
    </form>
  @endif
</section>
