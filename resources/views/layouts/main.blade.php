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
  <header
    x-data="{
      mobileNav: false,
      isLanding: {{ request()->routeIs('landing', 'demo.landing') ? 'true' : 'false' }},
      activeSection: '{{ request()->routeIs('landing', 'demo.landing') ? 'top' : '' }}',
      indicatorLeft: 0,
      indicatorWidth: 0,
      indicatorVisible: false,
      scrollLockUntil: 0,
      init() {
        if (!this.isLanding) return;
        const hash = window.location.hash.replace('#', '');
        if (['layanan', 'alur-kerja', 'garansi'].includes(hash)) {
          this.activeSection = hash;
        }
        this.$nextTick(() => this.updateIndicator());
        window.addEventListener('scroll', () => this.onScroll(), { passive: true });
        window.addEventListener('resize', () => this.updateIndicator(), { passive: true });
        if (document.fonts && document.fonts.ready) {
          document.fonts.ready.then(() => this.updateIndicator());
        }
      },
      updateIndicator() {
        const nav = this.$refs.desktopNav;
        if (!nav || !this.activeSection) {
          this.indicatorVisible = false;
          return;
        }
        const activeEl = nav.querySelector(`[data-nav-key='${this.activeSection}']`);
        if (!activeEl) {
          this.indicatorVisible = false;
          return;
        }
        this.indicatorLeft = activeEl.offsetLeft;
        this.indicatorWidth = activeEl.offsetWidth;
        this.indicatorVisible = true;
      },
      setSection(key) {
        if (this.activeSection === key) return;
        this.activeSection = key;
        this.updateIndicator();
      },
      onScroll() {
        if (!this.isLanding || Date.now() < this.scrollLockUntil) return;
        const ids = ['garansi', 'alur-kerja', 'layanan'];
        const offset = 140;
        let current = 'top';
        for (const id of ids) {
          const el = document.getElementById(id);
          if (el && el.getBoundingClientRect().top <= offset) {
            current = id;
            break;
          }
        }
        if ((window.innerHeight + window.scrollY) >= (document.documentElement.scrollHeight - 40)) {
          current = 'garansi';
        }
        this.setSection(current);
      },
      navigate(event, key) {
        if (!this.isLanding) return;
        event.preventDefault();
        this.scrollLockUntil = Date.now() + 750;
        this.setSection(key);
        this.mobileNav = false;
        if (key === 'top') {
          window.scrollTo({ top: 0, behavior: 'smooth' });
          history.replaceState(null, '', window.location.pathname);
          return;
        }
        const target = document.getElementById(key);
        if (target) {
          target.scrollIntoView({ behavior: 'smooth', block: 'start' });
          history.replaceState(null, '', '#' + key);
        }
      }
    }"
    class="sticky top-0 z-40 border-b border-slate-200 bg-white/95 shadow-xs backdrop-blur-xs"
  >
    <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3 sm:px-6 lg:px-8">
      <a href="{{ portal_route('landing') }}" @click="navigate($event, 'top')" class="flex items-center gap-2.5">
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
        class="rounded-lg border border-slate-200 p-2 text-slate-600 transition-colors duration-200 hover:bg-slate-100 lg:hidden"
        aria-label="Toggle Menu"
        :aria-expanded="mobileNav.toString()"
      >
        <svg class="h-5 w-5 transition-transform duration-200" :class="mobileNav ? 'rotate-90' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
      </button>

      <nav class="hidden items-center gap-4 text-sm lg:flex">
        <div x-ref="desktopNav" class="relative flex items-center gap-1">
          <!-- Sliding Active Pill Indicator -->
          <span
            aria-hidden="true"
            x-show="indicatorVisible"
            x-cloak
            class="pointer-events-none absolute inset-y-0 left-0 rounded-lg bg-brand-50 transition-[transform,width,opacity] duration-300 ease-[cubic-bezier(0.22,1,0.36,1)]"
            :style="`width: ${indicatorWidth}px; transform: translateX(${indicatorLeft}px);`"
          ></span>

          <a
            href="{{ portal_route('landing') }}"
            data-nav-key="top"
            @click="navigate($event, 'top')"
            class="relative z-10 rounded-lg px-3 py-1.5 font-semibold transition-colors duration-200"
            :class="activeSection === 'top' ? 'text-brand-600' : 'text-slate-600 hover:text-brand-600'"
          >Beranda</a>
          <a
            href="{{ portal_route('landing').'#layanan' }}"
            data-nav-key="layanan"
            @click="navigate($event, 'layanan')"
            class="relative z-10 rounded-lg px-3 py-1.5 font-semibold transition-colors duration-200"
            :class="activeSection === 'layanan' ? 'text-brand-600' : 'text-slate-600 hover:text-brand-600'"
          >Layanan &amp; Estimasi</a>
          <a
            href="{{ portal_route('landing').'#alur-kerja' }}"
            data-nav-key="alur-kerja"
            @click="navigate($event, 'alur-kerja')"
            class="relative z-10 rounded-lg px-3 py-1.5 font-semibold transition-colors duration-200"
            :class="activeSection === 'alur-kerja' ? 'text-brand-600' : 'text-slate-600 hover:text-brand-600'"
          >Alur Transparan</a>
          <a
            href="{{ portal_route('landing').'#garansi' }}"
            data-nav-key="garansi"
            @click="navigate($event, 'garansi')"
            class="relative z-10 rounded-lg px-3 py-1.5 font-semibold transition-colors duration-200"
            :class="activeSection === 'garansi' ? 'text-brand-600' : 'text-slate-600 hover:text-brand-600'"
          >Garansi 90 Hari</a>
        </div>

        <div class="flex items-center gap-2 pl-2">
          <a href="{{ portal_route('user.panel') }}" class="inline-flex items-center gap-1.5 rounded-lg border border-brand-500 px-3.5 py-2 text-xs font-semibold text-brand-600 transition duration-200 hover:bg-brand-50">
            Lacak Tiket
          </a>
          <a href="{{ portal_route('booking') }}" class="inline-flex items-center gap-1.5 rounded-lg bg-brand-500 px-4 py-2 text-xs font-semibold text-white shadow-xs transition duration-200 hover:bg-brand-600">
            Reservasi Servis
          </a>
        </div>
      </nav>
    </div>

    <!-- Mobile Nav -->
    <div
      x-show="mobileNav"
      x-cloak
      x-transition:enter="transition ease-out duration-200"
      x-transition:enter-start="opacity-0 -translate-y-2"
      x-transition:enter-end="opacity-100 translate-y-0"
      x-transition:leave="transition ease-in duration-150"
      x-transition:leave-start="opacity-100 translate-y-0"
      x-transition:leave-end="opacity-0 -translate-y-2"
      class="border-t border-slate-100 bg-white px-4 py-3 lg:hidden"
    >
      <div class="flex flex-col gap-1.5 text-sm">
        <a
          href="{{ portal_route('landing') }}"
          @click="navigate($event, 'top')"
          class="rounded-lg px-3 py-2 font-semibold transition-colors duration-200"
          :class="activeSection === 'top' ? 'bg-brand-50 text-brand-600' : 'text-slate-700 hover:bg-slate-50'"
        >Beranda</a>
        <a
          href="{{ portal_route('landing').'#layanan' }}"
          @click="navigate($event, 'layanan')"
          class="rounded-lg px-3 py-2 font-semibold transition-colors duration-200"
          :class="activeSection === 'layanan' ? 'bg-brand-50 text-brand-600' : 'text-slate-700 hover:bg-slate-50'"
        >Layanan &amp; Estimasi</a>
        <a
          href="{{ portal_route('landing').'#alur-kerja' }}"
          @click="navigate($event, 'alur-kerja')"
          class="rounded-lg px-3 py-2 font-semibold transition-colors duration-200"
          :class="activeSection === 'alur-kerja' ? 'bg-brand-50 text-brand-600' : 'text-slate-700 hover:bg-slate-50'"
        >Alur Transparan</a>
        <a
          href="{{ portal_route('landing').'#garansi' }}"
          @click="navigate($event, 'garansi')"
          class="rounded-lg px-3 py-2 font-semibold transition-colors duration-200"
          :class="activeSection === 'garansi' ? 'bg-brand-50 text-brand-600' : 'text-slate-700 hover:bg-slate-50'"
        >Garansi 90 Hari</a>
        <div class="mt-2 flex gap-2">
          <a href="{{ portal_route('user.panel') }}" class="flex-1 rounded-lg border border-brand-500 py-2 text-center text-xs font-semibold text-brand-600 transition-colors duration-200 hover:bg-brand-50">Lacak Tiket</a>
          <a href="{{ portal_route('booking') }}" class="flex-1 rounded-lg bg-brand-500 py-2 text-center text-xs font-semibold text-white transition-colors duration-200 hover:bg-brand-600">Reservasi Servis</a>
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
            <li><a href="{{ portal_route('landing') }}" class="hover:text-white">Beranda</a></li>
            <li><a href="{{ portal_route('booking') }}" class="hover:text-white">Formulir Reservasi</a></li>
            <li><a href="{{ portal_route('user.panel') }}" class="hover:text-white">Portal Pelanggan</a></li>
            <li><a href="{{ portal_route('demo.index') }}" class="hover:text-white">Demo Alur Lengkap</a></li>
            <li><a href="{{ portal_route('teknisi.login') }}" class="hover:text-white">Portal Teknisi</a></li>
            <li><a href="{{ portal_route('admin.login') }}" class="hover:text-white">Portal Admin</a></li>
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
