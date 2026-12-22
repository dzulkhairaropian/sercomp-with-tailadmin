<!doctype html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <title>@yield('title', 'Admin Workshop & Teknisi - SerComp')</title>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
  @yield('styles')
</head>
<body
  x-data="{
    darkMode: false,
    sidebarToggle: false,
    mobileSidebar: false,
    userDropdown: false
  }"
  x-init="
    darkMode = JSON.parse(localStorage.getItem('darkMode')) ?? false;
    $watch('darkMode', val => localStorage.setItem('darkMode', JSON.stringify(val)));
  "
  :class="{ 'dark bg-gray-900': darkMode === true }"
  @keydown.escape.window="mobileSidebar = false; userDropdown = false"
  class="portal bg-gray-50 text-gray-800 antialiased dark:bg-gray-900 dark:text-gray-100"
>
  <div class="flex h-screen overflow-hidden">
    <!-- Mobile Backdrop -->
    <div
      x-show="mobileSidebar"
      x-cloak
      @click="mobileSidebar = false"
      class="fixed inset-0 z-40 bg-gray-900/50 backdrop-blur-xs xl:hidden"
    ></div>

    <!-- ===== TailAdmin Sidebar Start ===== -->
    <aside
      :class="[
        mobileSidebar ? 'translate-x-0' : '-translate-x-full xl:translate-x-0',
        sidebarToggle ? 'xl:w-[90px]' : 'xl:w-[290px]'
      ]"
      x-cloak class="fixed top-0 left-0 z-50 flex h-screen w-72 shrink-0 flex-col border-r border-gray-200 bg-white px-4 transition-all duration-300 xl:static dark:border-gray-800 dark:bg-gray-950"
    >
      <!-- Sidebar Brand -->
      <div
        :class="sidebarToggle ? 'justify-center' : 'justify-between'"
        class="flex items-center gap-3 border-b border-gray-100 py-5 dark:border-gray-800"
      >
        <a
          href="{{ auth()->user()?->role === 'admin' ? portal_route('admin.dashboard') : portal_route('teknisi.dashboard') }}"
          class="flex items-center gap-3"
        >
          <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand-500 font-mono text-sm font-extrabold text-white shadow-sm">
            SC
          </div>
          <div :class="sidebarToggle ? 'xl:hidden' : ''">
            <span class="block text-lg font-extrabold tracking-tight text-gray-900 dark:text-white">
              Ser<span class="text-brand-500">Comp</span>
            </span>
            <span class="block text-[10px] font-bold tracking-wider text-gray-400 uppercase">
              {{ auth()->user()?->role === 'admin' ? 'Panel Admin' : 'Panel Teknisi' }}
            </span>
          </div>
        </a>
        <button
          type="button"
          @click="mobileSidebar = false"
          class="rounded-lg p-1.5 text-gray-500 hover:bg-gray-100 xl:hidden dark:text-gray-400 dark:hover:bg-gray-800"
          aria-label="Tutup Menu"
        >
          <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
      </div>

      <!-- Sidebar Navigation -->
      <div class="no-scrollbar flex flex-1 flex-col overflow-y-auto py-5">
        <nav class="space-y-6">
          <div>
            <h3 class="mb-3 px-3 text-xs font-medium tracking-wide text-gray-400 uppercase" :class="sidebarToggle ? 'xl:hidden' : ''">
              {{ auth()->user()?->role === 'admin' ? 'Administrasi & Bisnis' : 'Operasional Teknisi' }}
            </h3>
            <ul class="space-y-1">
              @if(auth()->user()?->role === 'admin')
                <li>
                  <a title="Dashboard" href="{{ portal_route('admin.dashboard') }}" class="menu-item {{ request()->routeIs('admin.dashboard', 'demo.admin.dashboard') ? 'menu-item-active' : 'menu-item-inactive' }}">
                    <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    <span :class="sidebarToggle ? 'xl:hidden' : ''">Dashboard</span>
                  </a>
                </li>
                <li>
                  <a title="Meja kerja" href="{{ portal_route('admin.meja-kerja') }}" class="menu-item {{ request()->routeIs('admin.meja-kerja', 'demo.admin.meja-kerja') ? 'menu-item-active' : 'menu-item-inactive' }}">
                    <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                    <span :class="sidebarToggle ? 'xl:hidden' : ''">Meja kerja</span>
                  </a>
                </li>
                <li>
                  <a title="Daftar servis" href="{{ portal_route('admin.servis.list') }}" class="menu-item {{ request()->routeIs('admin.servis.list', 'demo.admin.servis.list') ? 'menu-item-active' : 'menu-item-inactive' }}">
                    <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    <span class="flex-1" :class="sidebarToggle ? 'xl:hidden' : ''">Daftar servis</span>
                    <span :class="sidebarToggle ? 'xl:hidden' : ''" class="rounded-full bg-brand-500 px-2 py-0.5 font-mono text-[11px] font-bold text-white">
                      {{ \App\Models\ServiceOrder::count() }}
                    </span>
                  </a>
                </li>
                <li>
                  <a title="Kasir dan serah terima" href="{{ portal_route('admin.kasir') }}" class="menu-item {{ request()->routeIs('admin.kasir', 'demo.admin.kasir') ? 'menu-item-active' : 'menu-item-inactive' }}">
                    <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z"/></svg>
                    <span class="flex-1" :class="sidebarToggle ? 'xl:hidden' : ''">Kasir dan serah terima</span>
                    @php $readyCount = \App\Models\ServiceOrder::whereIn('order_status', ['Selesai', 'Diserahkan'])->count(); @endphp
                    @if($readyCount > 0)
                      <span :class="sidebarToggle ? 'xl:hidden' : ''" class="rounded-full bg-gray-200 px-2 py-0.5 font-mono text-[11px] font-bold text-gray-800 dark:bg-gray-800 dark:text-gray-200">{{ $readyCount }}</span>
                    @endif
                  </a>
                </li>
                <li>
                  <a title="Pelanggan" href="{{ portal_route('admin.crm') }}" class="menu-item {{ request()->routeIs('admin.crm', 'demo.admin.crm') ? 'menu-item-active' : 'menu-item-inactive' }}">
                    <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    <span class="flex-1" :class="sidebarToggle ? 'xl:hidden' : ''">Pelanggan</span>
                    <span :class="sidebarToggle ? 'xl:hidden' : ''" class="rounded-full bg-gray-100 px-2 py-0.5 text-[10px] font-bold text-gray-600 dark:bg-gray-800 dark:text-gray-400">BI</span>
                  </a>
                </li>
              @else
                <li>
                  <a title="Dashboard" href="{{ portal_route('teknisi.dashboard') }}" class="menu-item {{ request()->routeIs('teknisi.dashboard', 'admin.teknisi', 'demo.teknisi.dashboard', 'demo.admin.teknisi') ? 'menu-item-active' : 'menu-item-inactive' }}">
                    <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    <span :class="sidebarToggle ? 'xl:hidden' : ''">Dashboard</span>
                  </a>
                </li>
                <li>
                  <a title="Meja kerja" href="{{ portal_route('admin.workbench') }}" class="menu-item {{ request()->routeIs('admin.workbench', 'demo.admin.workbench') ? 'menu-item-active' : 'menu-item-inactive' }}">
                    <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 4a2 2 0 114 0v1a1 1 0 001 1h3a1 1 0 011 1v3a1 1 0 01-1 1h-1a2 2 0 100 4h1a1 1 0 011 1v3a1 1 0 01-1 1h-3a1 1 0 01-1-1v-1a2 2 0 10-4 0v1a1 1 0 01-1 1H7a1 1 0 01-1-1v-3a1 1 0 00-1-1H4a2 2 0 110-4h1a1 1 0 001-1V7a1 1 0 011-1h3a1 1 0 001-1V4z"/></svg>
                    <span :class="sidebarToggle ? 'xl:hidden' : ''">Meja kerja</span>
                  </a>
                </li>
                <li>
                  <a title="Antrean servis" href="{{ portal_route('admin.servis') }}" class="menu-item {{ request()->routeIs('admin.servis', 'demo.admin.servis') ? 'menu-item-active' : 'menu-item-inactive' }}">
                    <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    <span class="flex-1" :class="sidebarToggle ? 'xl:hidden' : ''">Antrean servis</span>
                    <span :class="sidebarToggle ? 'xl:hidden' : ''" class="rounded-full bg-brand-500 px-2 py-0.5 font-mono text-[11px] font-bold text-white">
                      {{ \App\Models\ServiceOrder::where('technician_id', auth()->id())->count() }}
                    </span>
                  </a>
                </li>
              @endif
              <li>
                <a title="Penjemputan" href="{{ portal_route(staff_portal().'.pickups') }}"
                   class="menu-item {{ request()->routeIs('*.pickups') ? 'menu-item-active' : 'menu-item-inactive' }}">
                  <x-portal-icon name="truck" class="size-5"/>
                  <span class="flex-1" :class="sidebarToggle ? 'xl:hidden' : ''">Penjemputan</span>
                  @php
                    $pickupCount = \App\Models\ServiceOrder::where('delivery_method', \App\Models\ServiceOrder::PICKUP)
                      ->where('order_status', 'Booking')
                      ->when(staff_portal() === 'teknisi', fn ($query) => $query->where('technician_id', auth()->id()))
                      ->count();
                  @endphp
                  @if($pickupCount)
                    <span :class="sidebarToggle ? 'xl:hidden' : ''" class="rounded-full bg-brand-50 px-2 py-0.5 text-xs font-semibold text-brand-600">{{ $pickupCount }}</span>
                  @endif
                </a>
              </li>
            </ul>
          </div>

          <div>
            <h3 class="mb-3 px-3 text-xs font-medium tracking-wide text-gray-400 uppercase" :class="sidebarToggle ? 'xl:hidden' : ''">
              {{ auth()->user()?->role === 'admin' ? 'Master Data & Analitik' : 'Operasional Workshop' }}
            </h3>
            <ul class="space-y-1">
              @if(auth()->user()?->role === 'admin')
                <li>
                  <a title="Data master" href="{{ portal_route('admin.master.index') }}" class="menu-item {{ request()->routeIs('admin.master.*', 'demo.admin.master.*') ? 'menu-item-active' : 'menu-item-inactive' }}">
                    <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4"/></svg>
                    <span :class="sidebarToggle ? 'xl:hidden' : ''">Data master</span>
                  </a>
                </li>
                <li>
                  <a title="Stok suku cadang" href="{{ portal_route('admin.sparepart.index') }}" class="menu-item {{ request()->routeIs('admin.sparepart.index', 'demo.admin.sparepart.index') ? 'menu-item-active' : 'menu-item-inactive' }}">
                    <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                    <span :class="sidebarToggle ? 'xl:hidden' : ''">Stok suku cadang</span>
                  </a>
                </li>
                <li>
                  <a title="Ekspor CSV" href="{{ portal_route('admin.bi.export') }}" class="menu-item menu-item-inactive">
                    <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    <span :class="sidebarToggle ? 'xl:hidden' : ''">Ekspor CSV</span>
                  </a>
                </li>
              @else
                <li>
                  <a title="Cek Stok suku cadang" href="{{ portal_route('admin.sparepart') }}" class="menu-item {{ request()->routeIs('admin.sparepart', 'demo.admin.sparepart') ? 'menu-item-active' : 'menu-item-inactive' }}">
                    <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                    <span :class="sidebarToggle ? 'xl:hidden' : ''">Cek Stok suku cadang</span>
                  </a>
                </li>
              @endif
            </ul>
          </div>

          <div>
            <h3 class="mb-3 px-3 text-xs font-medium tracking-wide text-gray-400 uppercase" :class="sidebarToggle ? 'xl:hidden' : ''">
              Tautan Eksternal
            </h3>
            <ul class="space-y-1">
              <li>
                <a title="Mode Pelanggan" href="{{ portal_route('user.panel') }}" target="_blank" rel="noopener noreferrer" class="menu-item menu-item-inactive">
                  <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                  <span :class="sidebarToggle ? 'xl:hidden' : ''">Mode Pelanggan</span>
                </a>
              </li>
              <li>
                <a title="Website Utama" href="{{ portal_route('landing') }}" target="_blank" rel="noopener noreferrer" class="menu-item menu-item-inactive">
                  <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/></svg>
                  <span :class="sidebarToggle ? 'xl:hidden' : ''">Website Utama</span>
                </a>
              </li>
            </ul>
          </div>
        </nav>

        <div class="mt-auto pt-6">
          <form action="{{ portal_route(staff_portal().'.logout') }}" method="POST">
            @csrf
            <button type="submit" class="flex w-full items-center justify-center gap-2 rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-xs font-semibold text-red-600 transition hover:bg-red-100 dark:border-red-900/40 dark:bg-red-950/40 dark:text-red-400 dark:hover:bg-red-900/40">
              <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
              <span :class="sidebarToggle ? 'xl:hidden' : ''">Keluar Sistem</span>
            </button>
          </form>
        </div>
      </div>
    </aside>
    <!-- ===== TailAdmin Sidebar End ===== -->

    <!-- ===== Content Area Start ===== -->
    <div class="relative flex flex-1 flex-col overflow-x-hidden overflow-y-auto">
      <!-- TailAdmin Sticky Header -->
      <header class="sticky top-0 z-30 flex w-full border-b border-gray-200 bg-white/95 backdrop-blur-xs dark:border-gray-800 dark:bg-gray-950/95">
        <div class="flex flex-grow items-center justify-between px-4 py-3 md:px-6">
          <div class="flex items-center gap-3">
            <!-- Mobile Sidebar Toggle -->
            <button
              type="button"
              @click="mobileSidebar = !mobileSidebar"
              class="flex h-10 w-10 items-center justify-center rounded-lg border border-gray-200 text-gray-500 hover:bg-gray-100 xl:hidden dark:border-gray-800 dark:text-gray-400 dark:hover:bg-gray-800"
              aria-label="Toggle Sidebar"
            >
              <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
            <!-- Desktop Collapse Toggle -->
            <button
              type="button"
              @click="sidebarToggle = !sidebarToggle"
              class="hidden h-10 w-10 items-center justify-center rounded-lg border border-gray-200 text-gray-500 hover:bg-gray-100 xl:flex dark:border-gray-800 dark:text-gray-400 dark:hover:bg-gray-800"
              aria-label="Collapse Sidebar"
            >
              <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h10M4 18h16"/></svg>
            </button>

            <form action="{{ portal_route(staff_portal() === 'admin' ? 'admin.servis.list' : 'admin.servis') }}"
                  method="get" role="search" class="relative hidden md:block"
                  @keydown.window.ctrl.k.prevent="$refs.query.focus()" @keydown.window.meta.k.prevent="$refs.query.focus()">
              <button type="submit" aria-label="Cari servis" class="absolute inset-y-0 left-4 text-gray-400">
                <x-portal-icon name="search" class="size-5"/>
              </button>
              <input type="search" name="search" x-ref="query" aria-label="Cari tiket, perangkat, atau pelanggan"
                     value="{{ request('search') }}" placeholder="Cari tiket, perangkat, atau pelanggan"
                     class="portal-input border-gray-200 pl-12 lg:w-[405px] lg:pr-20">
              <kbd class="pointer-events-none absolute top-2 right-2 hidden rounded-md border border-gray-200 px-2 py-1 font-sans text-xs text-gray-500 lg:block dark:border-gray-700 dark:text-gray-400">Ctrl K</kbd>
            </form>
            <span class="text-lg font-semibold md:hidden">Ser<span class="text-brand-500">Comp</span></span>
          </div>

          <!-- Header Right -->
          <div class="flex items-center gap-3">
            @if(is_demo())
              <a class="rounded-full bg-warning-50 px-3 py-1 text-xs font-medium text-amber-800" href="{{ portal_route('demo.index') }}">Demo</a>
            @endif
            <!-- Dark Mode Toggle -->
            <button
              type="button"
              @click="darkMode = !darkMode"
              class="flex h-10 w-10 items-center justify-center rounded-full border border-gray-200 bg-white text-gray-500 hover:bg-gray-100 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-400 dark:hover:bg-gray-800"
              aria-label="Ubah tema"
            >
              <svg x-show="!darkMode" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
              <svg x-show="darkMode" x-cloak class="h-5 w-5 text-amber-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
            </button>

            <!-- User Dropdown -->
            <div class="relative" @click.outside="userDropdown = false">
              <button
                type="button"
                @click="userDropdown = !userDropdown" aria-label="Menu akun" :aria-expanded="userDropdown"
                class="flex items-center gap-2.5 text-left"
              >
                <div class="flex size-10 items-center justify-center rounded-full bg-brand-50 text-sm font-semibold text-brand-600">
                  {{ strtoupper(substr(auth()->user()?->name ?? 'ST', 0, 2)) }}
                </div>
                <div class="hidden max-w-36 truncate text-left lg:block">
                  <span class="block truncate text-sm font-medium text-gray-800 dark:text-white">{{ auth()->user()?->name ?? 'Staf Teknisi' }}</span>
                  <span class="block text-[10px] text-gray-500 uppercase dark:text-gray-400">{{ auth()->user()?->role ?? 'staff' }}</span>
                </div>
                <svg class="h-4 w-4 text-gray-400 transition-transform" :class="userDropdown ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
              </button>

              <div
                x-show="userDropdown"
                x-cloak
                x-transition
                class="shadow-theme-lg absolute right-0 mt-2 w-60 rounded-2xl border border-gray-200 bg-white p-3 dark:border-gray-800 dark:bg-gray-900"
              >
                <div class="border-b border-gray-100 pb-2.5 dark:border-gray-800">
                  <p class="text-sm font-semibold text-gray-800 dark:text-white">{{ auth()->user()?->name ?? 'Staf Teknisi' }}</p>
                  <p class="text-xs text-gray-500 dark:text-gray-400">{{ auth()->user()?->specialization ?? (auth()->user()?->role === 'admin' ? 'Workshop Manager' : 'Teknisi Workshop') }}</p>
                </div>
                <div class="mt-2 space-y-1">
                  <a href="{{ portal_route('user.panel') }}" class="flex items-center gap-2 rounded-lg px-2.5 py-2 text-xs font-medium text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-800">
                    Mode Pelanggan
                  </a>
                  <form action="{{ portal_route(staff_portal().'.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="flex w-full items-center gap-2 rounded-lg px-2.5 py-2 text-xs font-semibold text-red-600 hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-950/40">
                      Keluar Sistem
                    </button>
                  </form>
                </div>
              </div>
            </div>
          </div>
        </div>
      </header>

      <!-- Main Content -->
      <main class="flex-1 p-4 md:p-6">
        <div class="mx-auto max-w-(--breakpoint-2xl)">
          <!-- Page Header -->
          <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
              <h1 class="text-2xl font-semibold tracking-tight text-gray-800 dark:text-white">
                @yield('page-title', 'Dashboard')
              </h1>
              <p class="mt-0.5 text-sm text-gray-500 dark:text-gray-400">
                @yield('page-subtitle', 'Sistem Manajemen Operasional Servis Laptop & PC Desktop.')
              </p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
              @yield('page-actions')
            </div>
          </div>

          <!-- Flash Messages -->
          @if(session('success'))
            <div class="mb-4 flex items-center justify-between rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800 dark:border-emerald-800/40 dark:bg-emerald-950/40 dark:text-emerald-300">
              <span>{{ session('success') }}</span>
            </div>
          @endif

          @if(session('info'))
            <div class="mb-4 flex items-center justify-between rounded-xl border border-cyan-200 bg-cyan-50 px-4 py-3 text-sm font-medium text-cyan-800 dark:border-cyan-800/40 dark:bg-cyan-950/40 dark:text-cyan-300">
              <span>{{ session('info') }}</span>
            </div>
          @endif

          @if(session('error') || (isset($errors) && $errors->any()))
            <div class="mb-4 flex items-center justify-between rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-800 dark:border-red-800/40 dark:bg-red-950/40 dark:text-red-300">
              <span>{{ session('error') ?? $errors->first() }}</span>
            </div>
          @endif

          @yield('content')
        </div>
      </main>

      <!-- Footer -->
      <footer class="border-t border-gray-200 bg-white px-6 py-3.5 text-xs text-gray-500 dark:border-gray-800 dark:bg-gray-950 dark:text-gray-400">
        <div class="mx-auto flex max-w-(--breakpoint-2xl) flex-col items-center justify-between gap-2 sm:flex-row">
          <span><strong>&copy; {{ date('Y') }} SerComp Digital Business.</strong> All rights reserved.</span>
          <span>SerComp Workshop</span>
        </div>
      </footer>
    </div>
    <!-- ===== Content Area End ===== -->
  </div>

  @include('partials.ui-alerts')
  @yield('scripts')
  @stack('scripts')
</body>
</html>
