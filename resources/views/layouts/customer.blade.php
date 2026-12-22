<!doctype html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'Portal Pelanggan · SerComp')</title>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="portal flex min-h-screen flex-col bg-gray-50">
  <header class="no-print sticky top-0 z-40 border-b border-gray-200 bg-white">
    <div class="mx-auto flex max-w-7xl items-center justify-between gap-3 px-4 py-4 sm:px-6 lg:px-8">
      <a href="{{ portal_route('landing') }}" class="flex items-center gap-2.5">
        <span class="grid size-10 place-items-center rounded-xl bg-brand-500 text-sm font-semibold text-white">SC</span>
        <span class="hidden text-xl font-semibold tracking-tight min-[450px]:block">Ser<span class="text-brand-500">Comp</span></span>
        <span class="ml-2 hidden border-l border-gray-200 pl-4 text-sm text-gray-500 lg:block">Portal pelanggan</span>
      </a>
      <nav aria-label="Menu pelanggan" class="flex items-center gap-3 sm:gap-6">
        @if(is_demo())
          <a href="{{ portal_route('demo.index') }}" class="rounded-full bg-warning-50 px-2.5 py-1 text-xs font-medium text-amber-800">Demo</a>
        @endif
        <a href="{{ portal_route('user.panel') }}" class="inline-flex items-center gap-2 text-sm font-medium hover:text-brand-600">
          <x-portal-icon name="search" class="hidden size-5 sm:block"/> Lacak tiket
        </a>
        <a href="{{ portal_route('booking') }}" class="portal-primary px-3">
          <x-portal-icon name="add" class="hidden size-5 sm:block"/> Reservasi
        </a>
      </nav>
    </div>
  </header>
  <main class="mx-auto w-full max-w-7xl flex-1 px-4 py-6 sm:px-6 sm:py-8 lg:px-8">
    @yield('content')
  </main>
  <footer class="no-print border-t border-gray-200 bg-white py-5 text-center text-sm text-gray-500">
    &copy; {{ date('Y') }} SerComp Workshop
  </footer>
  @include('partials.ui-alerts')
  @yield('scripts')
</body>
</html>
