<!doctype html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <title>@yield('title', 'SerComp - Servis Laptop & PC Desktop Transparan & Bergaransi')</title>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
  @yield('styles')
</head>
<body class="flex min-h-screen flex-col bg-slate-50 text-slate-900 antialiased">
  <!-- Sticky Public Navbar -->
  <header x-data="{ mobileNav: false }" class="sticky top-0 z-40 border-b border-slate-200 bg-white/95 shadow-xs backdrop-blur-xs">
    <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3 sm:px-6 lg:px-8">
      <a href="{{ url('/') }}" class="flex items-center gap-2.5">
        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-brand-500 font-mono text-sm font-extrabold text-white shadow-sm">
          SC
        </div>
        <div>
          <span class="block text-lg font-extrabold tracking-tight text-slate-900">
            Ser<span class="text-brand-500">Comp</span>
          </span>
          <span class="block text-[9px] font-bold tracking-wider text-slate-400 uppercase">
            Hardware &amp; Service Hub
          </span>
        </div>
      </a>

      <button
        type="button"
        @click="mobileNav = !mobileNav"
        class="rounded-lg border border-slate-200 p-2 text-slate-600 hover:bg-slate-100 lg:hidden"
        aria-label="Toggle Menu"
      >
        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
      </button>

      <nav class="hidden items-center gap-6 text-sm lg:flex">
        <a href="{{ url('/') }}" class="font-semibold {{ request()->is('/') ? 'text-brand-600' : 'text-slate-600 hover:text-brand-600' }}">Beranda</a>
        <a href="{{ url('/#layanan') }}" class="font-semibold text-slate-600 hover:text-brand-600">Layanan &amp; Estimasi</a>
        <a href="{{ url('/#alur-kerja') }}" class="font-semibold text-slate-600 hover:text-brand-600">Alur Transparan</a>
        <a href="{{ url('/#garansi') }}" class="font-semibold text-slate-600 hover:text-brand-600">Garansi 90 Hari</a>
        <div class="flex items-center gap-2 pl-2">
          <a href="{{ url('/user-panel') }}" class="inline-flex items-center gap-1.5 rounded-lg border border-brand-500 px-3.5 py-2 text-xs font-semibold text-brand-600 transition hover:bg-brand-50">
            Lacak Tiket
          </a>
          <a href="{{ url('/booking') }}" class="inline-flex items-center gap-1.5 rounded-lg bg-brand-500 px-4 py-2 text-xs font-semibold text-white shadow-xs transition hover:bg-brand-600">
            Reservasi Servis
          </a>
        </div>
      </nav>
    </div>

    <!-- Mobile Nav -->
    <div x-show="mobileNav" x-cloak class="border-t border-slate-100 bg-white px-4 py-3 lg:hidden">
      <div class="flex flex-col gap-2 text-sm">
        <a href="{{ url('/') }}" class="rounded-lg px-3 py-2 font-semibold text-slate-700 hover:bg-slate-50">Beranda</a>
        <a href="{{ url('/#layanan') }}" class="rounded-lg px-3 py-2 font-semibold text-slate-700 hover:bg-slate-50">Layanan &amp; Estimasi</a>
        <a href="{{ url('/#alur-kerja') }}" class="rounded-lg px-3 py-2 font-semibold text-slate-700 hover:bg-slate-50">Alur Transparan</a>
        <a href="{{ url('/#garansi') }}" class="rounded-lg px-3 py-2 font-semibold text-slate-700 hover:bg-slate-50">Garansi 90 Hari</a>
        <div class="mt-2 flex gap-2">
          <a href="{{ url('/user-panel') }}" class="flex-1 rounded-lg border border-brand-500 py-2 text-center text-xs font-semibold text-brand-600">Lacak Tiket</a>
          <a href="{{ url('/booking') }}" class="flex-1 rounded-lg bg-brand-500 py-2 text-center text-xs font-semibold text-white">Reservasi Servis</a>
        </div>
      </div>
    </div>
  </header>

  <main class="flex-1">
    @yield('content')
  </main>

  <footer class="mt-auto border-t border-slate-800 bg-slate-950 py-12 text-slate-400">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
      <div class="grid gap-8 md:grid-cols-4">
        <div class="md:col-span-2">
          <div class="mb-3 flex items-center gap-2.5">
            <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-brand-500 font-mono text-xs font-extrabold text-white">SC</div>
            <span class="text-lg font-extrabold text-white">Ser<span class="text-brand-400">Comp</span></span>
          </div>
          <p class="max-w-md text-xs leading-relaxed text-slate-400">
            Pusat perbaikan laptop dan PC desktop dengan estimasi biaya di muka, persetujuan wajib pelanggan, bukti foto suku cadang, dan garansi digital 90 hari.
          </p>
        </div>
        <div>
          <h6 class="mb-3 text-xs font-bold tracking-wider text-white uppercase">Layanan</h6>
          <ul class="space-y-2 text-xs">
            <li><a href="{{ url('/') }}" class="hover:text-white">Beranda</a></li>
            <li><a href="{{ url('/booking') }}" class="hover:text-white">Formulir Reservasi</a></li>
            <li><a href="{{ url('/user-panel') }}" class="hover:text-white">Portal Pelanggan</a></li>
            <li><a href="{{ url('/teknisi/login') }}" class="hover:text-white">Portal Staf Workshop</a></li>
          </ul>
        </div>
        <div>
          <h6 class="mb-3 text-xs font-bold tracking-wider text-white uppercase">Workshop &amp; Kontak</h6>
          <ul class="space-y-2 text-xs">
            <li>Service Hub &amp; Hardware Center</li>
            <li>Senin – Sabtu: 09.00 – 20.00</li>
            <li class="font-mono text-emerald-400">Hotline: 0812-9876-5432</li>
          </ul>
        </div>
      </div>
      <div class="mt-8 flex flex-col items-center justify-between gap-2 border-t border-slate-800 pt-6 text-xs text-slate-500 sm:flex-row">
        <span>&copy; {{ date('Y') }} SerComp Indonesia. Servis Laptop &amp; PC Terstandarisasi.</span>
        <span>Teknisi Tersertifikasi &bull; Suku Cadang Original &bull; Sistem Terintegrasi</span>
      </div>
    </div>
  </footer>

  @include('partials.ui-alerts')
  @yield('scripts')
  @stack('scripts')
</body>
</html>
