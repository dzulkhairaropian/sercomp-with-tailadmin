@props(['name'])
@php
  $path = match($name) {
    'truck' => 'M2 17V5h12v12H8m6-9h4l4 5v4h-2m-6 0h2M2 17h2m4 0a2 2 0 1 1-4 0 2 2 0 0 1 4 0Zm12 0a2 2 0 1 1-4 0 2 2 0 0 1 4 0Z',
    'pin' => 'M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 1 1 16 0Zm-5 0a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z',
    'ticket' => 'M3 5h18v4a3 3 0 0 0 0 6v4H3v-4a3 3 0 0 0 0-6V5ZM15 8v1m0 3v1m0 3v1',
    'clock' => 'M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0ZM12 7v5l3 2',
    'tool' => 'M14 3a6 6 0 0 0-5 8l-6 6a2.8 2.8 0 0 0 4 4l6-6a6 6 0 0 0 8-7l-4 4-4-1-1-4 4-4Z',
    'check' => 'M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0ZM8 12l3 3 5-6',
    'photo' => 'M3 6h4l2-3h6l2 3h4v14H3ZM16 13a4 4 0 1 1-8 0 4 4 0 0 1 8 0Z',
    'search' => 'M17 10a7 7 0 1 1-14 0 7 7 0 0 1 14 0Zm-2 5 6 6',
    'arrow' => 'M4 12h16m-7-7 7 7-7 7',
    'add' => 'M5 12h14M12 5v14',
    'download' => 'M12 3v12m-5-5 5 5 5-5M4 15v5h16v-5',
    'device' => 'M4 4h16v12H4zM2 20h20',
    'wallet' => 'M4 6h16v14H4a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2l13-2v4m3 4h-6v6h6',
  };
@endphp
<svg {{ $attributes->merge(['class' => 'shrink-0']) }} aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $path }}"/></svg>
