@extends('layouts.main')

@section('title', 'SerComp - Servis Laptop & PC Desktop Transparan & Bergaransi')

@section('content')

<!-- 1. HERO SECTION (CENTERED HEADING, CTAS & LARGE PRODUCT PREVIEW BELOW) -->
<section class="relative overflow-hidden border-b border-slate-200 bg-gradient-to-b from-brand-50/40 via-white to-white pt-12 pb-0 lg:pt-16">
  <div class="mx-auto max-w-7xl px-4 text-center sm:px-6 lg:px-8">

    <!-- Top Trust Pill Badge -->
    <div class="mb-5 inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-4 py-1.5 text-xs font-semibold text-slate-600 shadow-theme-xs">
      <svg class="h-4 w-4 text-brand-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
      </svg>
      <span>Standar Servis Teruji &bull; Estimasi di Muka &bull; Garansi 90 Hari</span>
    </div>

    <!-- Centered Main Heading -->
    <h1 class="mx-auto max-w-4xl text-3xl leading-tight font-extrabold tracking-tight text-slate-900 sm:text-5xl">
      Servis Laptop &amp; PC Desktop Transparan.<br class="hidden sm:inline">
      <span class="text-brand-500">Estimasi Terkunci Sebelum Dibongkar.</span>
    </h1>

    <!-- Subheading -->
    <p class="mx-auto mt-4 max-w-2xl text-sm leading-relaxed text-slate-600 sm:text-base">
      Pemeriksaan fisik langsung di meja kerja workshop. Konsumen menyetujui rincian biaya di muka sebelum suku cadang diganti, lengkap dengan dokumentasi foto purnajual dan masa uji kepuasan 24 jam.
    </p>

    <!-- Centered CTAs -->
    <div class="mt-7 flex flex-wrap items-center justify-center gap-3">
      <a href="{{ portal_route('booking') }}" class="inline-flex items-center gap-2 rounded-xl bg-brand-500 px-6 py-3.5 text-sm font-bold text-white shadow-theme-sm transition hover:bg-brand-600">
        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
        </svg>
        <span>Reservasi Servis Baru</span>
      </a>
      <a href="#lacak" class="inline-flex items-center gap-2 rounded-xl border border-slate-300 bg-white px-6 py-3.5 text-sm font-bold text-slate-700 shadow-theme-xs transition hover:bg-slate-50">
        <svg class="h-4 w-4 text-slate-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 103.5 10.5a7.5 7.5 0 0013.15 6.15z"/>
        </svg>
        <span>Lacak Status Tiket</span>
      </a>
    </div>

    <!-- 3 Core Guarantees Row -->
    <div class="mt-7 mb-10 flex flex-wrap items-center justify-center gap-5 text-xs font-semibold text-slate-700 sm:gap-8">
      <div class="inline-flex items-center gap-2">
        <svg class="h-4 w-4 text-brand-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
        </svg>
        <span>Biaya Terkunci di Muka</span>
      </div>
      <div class="inline-flex items-center gap-2">
        <svg class="h-4 w-4 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
        </svg>
        <span>Garansi 90 Hari Penuh</span>
      </div>
      <div class="inline-flex items-center gap-2">
        <svg class="h-4 w-4 text-brand-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M12 11c0 3.517-1.009 6.799-2.753 9.571m-3.44-2.04l.054-.09A13.916 13.916 0 008 11a4 4 0 118 0c0 1.017-.07 2.019-.203 3m-2.118 6.844A21.88 21.88 0 0015.171 17m3.839 1.132c.645-2.266.99-4.659.99-7.132A8 8 0 008 4.07M3 15.364c.64-1.319 1-2.8 1-4.364 0-1.457.39-2.823 1.07-4"/>
        </svg>
        <span>Privasi Storage 100% Aman</span>
      </div>
    </div>

    <!-- LARGE PRODUCT SCREENSHOT / INTERACTIVE PREVIEW DIRECTLY BELOW -->
    <div class="mx-auto max-w-5xl text-left">
      <div class="overflow-hidden rounded-t-2xl border border-b-0 border-slate-200 bg-white shadow-theme-lg">

        <!-- Browser / Window Header Toolbar -->
        <div class="flex items-center justify-between border-b border-slate-800 bg-slate-900 px-4 py-3 text-white sm:px-6">
          <div class="flex items-center gap-2">
            <span class="h-2.5 w-2.5 rounded-full bg-rose-500/80"></span>
            <span class="h-2.5 w-2.5 rounded-full bg-amber-400/80"></span>
            <span class="h-2.5 w-2.5 rounded-full bg-emerald-500/80"></span>
            <span class="ml-2 hidden font-mono text-[11px] text-slate-400 sm:inline">
              sercomp.id/portal/ticket/SC-2026-9042
            </span>
          </div>
          <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-500/30 bg-emerald-500/15 px-2.5 py-0.5 font-mono text-[10px] font-bold text-emerald-300">
            <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
            LIVE TRACKING WORKSHOP
          </span>
        </div>

        <!-- Inside Application Mockup View -->
        <div x-data="{ previewTab: 'diagnosa' }" class="bg-slate-50 p-4 sm:p-6">

          <!-- App Bar Inside -->
          <div class="mb-4 flex flex-col justify-between gap-3 rounded-xl border border-slate-200 bg-white p-4 shadow-theme-xs md:flex-row md:items-center">
            <div class="flex items-center gap-3">
              <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand-500 font-mono text-sm font-extrabold text-white">
                SC
              </div>
              <div>
                <div class="flex flex-wrap items-center gap-2">
                  <span class="text-sm font-bold text-slate-900 sm:text-base">Asus ROG Strix G15</span>
                  <span class="rounded-md border border-brand-200 bg-brand-50 px-2 py-0.5 font-mono text-[11px] font-bold text-brand-600">#SC-2026-9042</span>
                </div>
                <p class="mt-0.5 text-xs text-slate-500">
                  Pemilik: <strong class="text-slate-700">Dzul Khair Aropian</strong> &bull; Masuk: 27 Okt 2026
                </p>
              </div>
            </div>
            <div class="flex flex-wrap items-center gap-2">
              <div class="inline-flex rounded-lg border border-slate-200 bg-slate-50 p-0.5 text-[11px] font-semibold">
                <button
                  type="button"
                  @click="previewTab = 'diagnosa'"
                  :class="previewTab === 'diagnosa' ? 'bg-white text-brand-600 shadow-xs' : 'text-slate-600 hover:text-slate-900'"
                  class="rounded-md px-2.5 py-1 transition"
                >Diagnosa &amp; Biaya</button>
                <button
                  type="button"
                  @click="previewTab = 'timeline'"
                  :class="previewTab === 'timeline' ? 'bg-white text-brand-600 shadow-xs' : 'text-slate-600 hover:text-slate-900'"
                  class="rounded-md px-2.5 py-1 transition"
                >Timeline Progres</button>
              </div>
              <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1 text-xs font-bold text-emerald-700">
                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                </svg>
                Unit Siap Diserahkan
              </span>
              <a href="{{ portal_route('user.panel') }}" class="hidden items-center gap-1 rounded-lg border border-brand-500 px-3 py-1.5 text-xs font-semibold text-brand-600 transition hover:bg-brand-50 sm:inline-flex">
                <span>Buka Portal</span>
                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                </svg>
              </a>
            </div>
          </div>

          <!-- Bento Content Breakdown Inside Product Frame -->
          <div x-show="previewTab === 'diagnosa'" class="grid grid-cols-1 gap-4 lg:grid-cols-12">

            <!-- Left: Diagnosa & Tindakan -->
            <div class="lg:col-span-7">
              <div class="flex h-full flex-col rounded-xl border border-slate-200 bg-white p-4 shadow-theme-xs">
                <div class="mb-3 flex items-center justify-between border-b border-slate-100 pb-2.5">
                  <div class="inline-flex items-center gap-2">
                    <svg class="h-4 w-4 text-brand-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"/>
                    </svg>
                    <strong class="text-[11px] font-bold tracking-wider text-slate-800 uppercase">Hasil Pemeriksaan Meja Kerja</strong>
                  </div>
                  <span class="rounded-md border border-slate-200 bg-slate-50 px-2 py-0.5 text-[10px] font-semibold text-slate-600">
                    Teknisi: Budi Santoso
                  </span>
                </div>

                <div class="mb-3">
                  <span class="block text-[10px] font-bold tracking-wider text-slate-400 uppercase">Temuan Fisik Hardware:</span>
                  <p class="mt-1 text-xs leading-relaxed text-slate-700">
                    Bearing kipas pendingin GPU macet total berkerak debu tebal, thermal paste mengeras menjadi bubuk. Suhu idle mencapai 85&deg;C.
                  </p>
                </div>

                <div class="mb-3 rounded-lg border border-slate-200 bg-slate-50 p-3">
                  <span class="block text-[10px] font-bold tracking-wider text-slate-400 uppercase">Rencana Tindakan SOP:</span>
                  <p class="mt-0.5 text-xs font-semibold text-slate-800">
                    Penggantian modul dual fan cooler baru OEM + deep cleaning kisi-kisi heatsink + thermal paste Arctic MX-4.
                  </p>
                </div>

                <!-- Dual Evidence Badges -->
                <div class="mt-auto grid grid-cols-1 gap-2 border-t border-slate-100 pt-3 sm:grid-cols-2">
                  <div class="flex items-center gap-2.5 rounded-lg border border-slate-200 bg-slate-50 p-2.5">
                    <svg class="h-4 w-4 shrink-0 text-brand-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                      <path stroke-linecap="round" stroke-linejoin="round" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <div class="min-w-0">
                      <strong class="block truncate text-[11px] text-slate-800">1. Running Test</strong>
                      <span class="block truncate text-[10px] font-semibold text-emerald-600">68&deg;C Full Load Stabil</span>
                    </div>
                  </div>
                  <div class="flex items-center gap-2.5 rounded-lg border border-slate-200 bg-slate-50 p-2.5">
                    <svg class="h-4 w-4 shrink-0 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                    <div class="min-w-0">
                      <strong class="block truncate text-[11px] text-slate-800">2. Suku Cadang Lama</strong>
                      <span class="block truncate text-[10px] text-slate-500">Dikembalikan ke Dus</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Right: Rincian Biaya & QRIS -->
            <div class="lg:col-span-5">
              <div class="flex h-full flex-col justify-between rounded-xl border border-slate-200 bg-white p-4 shadow-theme-xs">
                <div>
                  <div class="mb-2.5 flex items-center justify-between border-b border-slate-100 pb-2.5">
                    <strong class="text-[11px] font-bold tracking-wider text-slate-800 uppercase">Rincian Biaya Terkunci</strong>
                    <span class="rounded bg-brand-500 px-2 py-0.5 font-mono text-[9px] font-bold text-white uppercase">Zero Hidden Cost</span>
                  </div>

                  <div class="divide-y divide-slate-100 text-xs">
                    <div class="flex items-center justify-between py-2">
                      <span class="text-slate-600">Modul Fan Cooler Asus</span>
                      <span class="font-mono font-semibold text-slate-900">Rp 220.000</span>
                    </div>
                    <div class="flex items-center justify-between py-2">
                      <span class="text-slate-600">Jasa Teknisi &amp; Stresstest</span>
                      <span class="font-mono font-semibold text-slate-900">Rp 150.000</span>
                    </div>
                    <div class="flex items-center justify-between py-2">
                      <span class="text-slate-600">Deep Cleaning &amp; Repasta</span>
                      <span class="font-mono font-semibold text-slate-900">Rp 125.000</span>
                    </div>
                  </div>

                  <div class="mt-3 flex items-center justify-between rounded-lg border border-slate-200 bg-slate-50 p-3">
                    <span class="text-xs font-bold text-slate-800">Total Biaya:</span>
                    <span class="font-mono text-lg font-extrabold text-brand-600">Rp 495.000</span>
                  </div>
                </div>

                <div class="mt-4 space-y-1.5 border-t border-slate-100 pt-3 text-xs">
                  <div class="flex items-center justify-between">
                    <span class="text-slate-500">Metode Bayar:</span>
                    <span class="inline-flex items-center gap-1 rounded-full border border-emerald-200 bg-emerald-50 px-2.5 py-0.5 text-[11px] font-bold text-emerald-700">
                      <svg class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                      </svg>
                      QRIS DINAMIS LUNAS
                    </span>
                  </div>
                  <div class="flex items-center justify-between">
                    <span class="text-slate-500">Proteksi:</span>
                    <span class="font-semibold text-slate-800">E-Warranty 90 Hari</span>
                  </div>
                </div>
              </div>
            </div>

          </div>

          <!-- Tab 2: Timeline Progres Workshop -->
          <div x-show="previewTab === 'timeline'" x-cloak class="rounded-xl border border-slate-200 bg-white p-4 shadow-theme-xs sm:p-5">
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
              <div class="rounded-lg border border-slate-200 bg-slate-50 p-3">
                <span class="font-mono text-[10px] font-bold text-slate-400">27 OKT 09:40</span>
                <strong class="mt-1 block text-xs font-bold text-slate-900">1. Unit Diterima</strong>
                <p class="mt-1 text-[11px] text-slate-600">Check-in fisik &amp; segel partisi SSD terverifikasi.</p>
              </div>
              <div class="rounded-lg border border-slate-200 bg-slate-50 p-3">
                <span class="font-mono text-[10px] font-bold text-slate-400">27 OKT 11:15</span>
                <strong class="mt-1 block text-xs font-bold text-slate-900">2. Diagnosa Meja Kerja</strong>
                <p class="mt-1 text-[11px] text-slate-600">Estimasi Rp 495.000 dikirim ke portal pelanggan.</p>
              </div>
              <div class="rounded-lg border border-brand-200 bg-brand-50/50 p-3">
                <span class="font-mono text-[10px] font-bold text-brand-600">27 OKT 11:32</span>
                <strong class="mt-1 block text-xs font-bold text-slate-900">3. Disetujui &amp; Lunas QRIS</strong>
                <p class="mt-1 text-[11px] text-slate-600">Pelanggan menyetujui estimasi; pengerjaan dimulai.</p>
              </div>
              <div class="rounded-lg border border-emerald-200 bg-emerald-50/60 p-3">
                <span class="font-mono text-[10px] font-bold text-emerald-700">27 OKT 16:05</span>
                <strong class="mt-1 block text-xs font-bold text-slate-900">4. Running Test Lulus</strong>
                <p class="mt-1 text-[11px] text-slate-600">Suhu stabil 68&deg;C, foto purnajual &amp; part lama siap.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

  </div>
</section>

<!-- 2. STATS BAR (HORIZONTAL ROW OF FOUR LARGE NUMBERS) -->
<section class="border-b border-slate-200 bg-white py-10 lg:py-12">
  <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    <div class="grid grid-cols-2 gap-6 text-center lg:grid-cols-4">
      <div class="p-2">
        <div class="font-mono text-3xl font-extrabold tracking-tight text-brand-500 sm:text-4xl">4.250+</div>
        <span class="mt-1 block text-xs font-medium text-slate-500 sm:text-sm">Unit Laptop &amp; PC Ditangani</span>
      </div>
      <div class="p-2">
        <div class="font-mono text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">90 Hari</div>
        <span class="mt-1 block text-xs font-medium text-slate-500 sm:text-sm">Jaminan Garansi Part &amp; Jasa</span>
      </div>
      <div class="p-2">
        <div class="font-mono text-3xl font-extrabold tracking-tight text-emerald-600 sm:text-4xl">98,4%</div>
        <span class="mt-1 block text-xs font-medium text-slate-500 sm:text-sm">Tingkat Keberhasilan Servis</span>
      </div>
      <div class="p-2">
        <div class="font-mono text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">0 Biaya</div>
        <span class="mt-1 block text-xs font-medium text-slate-500 sm:text-sm">Biaya Tersembunyi (Zero Hidden Cost)</span>
      </div>
    </div>
  </div>
</section>

<!-- 3. QUICK TRACK SEARCH BAR (INTEGRATED & CLEAN) -->
<section id="lacak" class="scroll-mt-20 border-b border-slate-200 bg-white py-8">
  <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5 shadow-theme-xs sm:p-6">
      <div class="grid grid-cols-1 items-center gap-5 lg:grid-cols-12">
        <div class="flex items-center gap-3.5 lg:col-span-5">
          <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-brand-500 text-white shadow-theme-xs">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 103.5 10.5a7.5 7.5 0 0013.15 6.15z"/>
            </svg>
          </div>
          <div>
            <h2 class="text-base font-bold text-slate-900">Lacak Status Tiket Servis</h2>
            <p class="text-xs text-slate-500">Ketik nomor resi tiket untuk memeriksa lembar diagnosa dan progres unit Anda.</p>
          </div>
        </div>
        <div class="lg:col-span-7">
          <form action="{{ portal_route('user.panel') }}" method="GET" class="flex flex-col gap-2.5 sm:flex-row">
            <label for="ticketInput" class="sr-only">Nomor Tiket Servis</label>
            <input
              type="text"
              name="ticket"
              id="ticketInput"
              required
              placeholder="Masukkan nomor resi, cth: SC-2026-9042"
              class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 font-mono text-sm text-slate-900 placeholder:text-slate-400 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 focus:outline-none"
            >
            <button type="submit" class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-brand-500 px-6 py-3 text-sm font-bold text-white shadow-theme-xs transition hover:bg-brand-600">
              <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13 9l3 3m0 0l-3 3m3-3H8m13 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
              </svg>
              <span>Lacak Unit</span>
            </button>
          </form>
          <div class="mt-2 flex flex-wrap items-center gap-2 text-xs text-slate-500">
            <span>Contoh tiket demo:</span>
            <button
              type="button"
              onclick="const el = document.getElementById('ticketInput'); el.value = 'SC-2026-9042'; el.focus();"
              class="rounded-md border border-slate-200 bg-white px-2 py-0.5 font-mono text-[11px] font-semibold text-brand-600 transition hover:border-brand-300 hover:bg-brand-50"
            >SC-2026-9042</button>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- 4. 3-COLUMN FEATURE GRID (STANDAR KUALITAS) -->
<section class="border-b border-slate-200 bg-slate-50 py-14 lg:py-16">
  <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    <div class="mx-auto mb-10 max-w-2xl text-center">
      <span class="inline-flex rounded-full bg-brand-50 px-3 py-1 text-xs font-bold text-brand-600">Standar Kualitas</span>
      <h2 class="mt-2.5 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">Keunggulan Standar Workshop SerComp</h2>
      <p class="mt-2 text-sm text-slate-500">
        Tiga prinsip fundamental yang melindungi kepuasan, privasi data, dan anggaran biaya reparasi Anda.
      </p>
    </div>

    <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
      <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-theme-xs">
        <div class="mb-4 flex h-11 w-11 items-center justify-center rounded-xl bg-brand-50 text-brand-500">
          <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
          </svg>
        </div>
        <h3 class="text-base font-bold text-slate-900">Keamanan Storage Terjamin</h3>
        <p class="mt-2 text-xs leading-relaxed text-slate-600">
          Data pribadi pada SSD/HDD tidak diakses atau dibuka oleh teknisi. Integritas sistem file dan privasi dokumen Anda terlindungi protokol workshop ketat.
        </p>
      </div>

      <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-theme-xs">
        <div class="mb-4 flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
          <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
          </svg>
        </div>
        <h3 class="text-base font-bold text-slate-900">Dual-Evidence Purnajual</h3>
        <p class="mt-2 text-xs leading-relaxed text-slate-600">
          Dokumentasi lengkap foto running-test suhu stabil serta foto fisik modul lama yang diganti untuk diserahkan kembali secara utuh ke tangan Anda.
        </p>
      </div>

      <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-theme-xs">
        <div class="mb-4 flex h-11 w-11 items-center justify-center rounded-xl bg-brand-50 text-brand-500">
          <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
          </svg>
        </div>
        <h3 class="text-base font-bold text-slate-900">e-Warranty 90 Hari &amp; Uji 24h</h3>
        <p class="mt-2 text-xs leading-relaxed text-slate-600">
          Masa uji kepuasan 24 jam pasca-penyerahan unit sebelum tiket ditutup otomatis, diikuti jaminan digital 90 hari tanpa repot nota fisik.
        </p>
      </div>
    </div>
  </div>
</section>

<!-- 5. 4 PILAR UTAMA TRANSPARANSI (BENTO GRID) -->
<section class="border-b border-slate-200 bg-white py-14 lg:py-16">
  <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    <div class="mx-auto mb-10 max-w-2xl text-center">
      <span class="inline-flex rounded-full bg-brand-50 px-3 py-1 text-xs font-bold text-brand-600">5 Pilar Bisnis SerComp</span>
      <h2 class="mt-2.5 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">Mengapa Memilih SerComp?</h2>
      <p class="mt-2 text-sm text-slate-500">
        Solusi perbaikan komputer yang meniadakan ketidakpastian biaya dan menjamin keamanan perangkat Anda.
      </p>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">

      <!-- Bento 1 -->
      <div class="flex flex-col justify-between rounded-2xl border border-slate-200 bg-white p-6 shadow-theme-xs sm:p-8">
        <div>
          <div class="mb-5 flex h-12 w-12 items-center justify-center rounded-xl bg-brand-50 text-brand-500">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
            </svg>
          </div>
          <h3 class="text-lg font-bold text-slate-900">Estimasi Terkunci Pasca-Bongkar Meja Kerja</h3>
          <p class="mt-2 mb-6 text-sm leading-relaxed text-slate-600">
            Biaya servis tidak ditebak di awal. Teknisi memeriksa tegangan &amp; kerusakan fisik di meja kerja workshop, menerbitkan lembar persetujuan resmi. Tidak ada biaya silumanâ€”unit hanya dikerjakan setelah Anda menyetujui rinciannya.
          </p>
        </div>
        <div class="flex items-center justify-between rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-xs">
          <span class="inline-flex items-center gap-1.5 text-slate-500">
            <svg class="h-4 w-4 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
            Hak Konsumen:
          </span>
          <strong class="text-slate-900">Bisa batal tanpa paksaan bila tidak cocok</strong>
        </div>
      </div>

      <!-- Bento 2 -->
      <div class="flex flex-col justify-between rounded-2xl border border-slate-200 bg-white p-6 shadow-theme-xs sm:p-8">
        <div>
          <div class="mb-5 flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
              <path stroke-linecap="round" stroke-linejoin="round" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
          </div>
          <h3 class="text-lg font-bold text-slate-900">Bukti Foto Purnajual Ganda (Dual Evidence)</h3>
          <p class="mt-2 mb-6 text-sm leading-relaxed text-slate-600">
            Sebelum tiket diselesaikan, sistem mewajibkan teknisi mengunggah dua foto autentik: foto unit hidup normal lolos uji ketahanan suhu stabil, serta foto suku cadang lama yang diganti untuk diserahkan kembali kepada Anda.
          </p>
        </div>
        <div class="flex items-center justify-between rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-xs">
          <span class="inline-flex items-center gap-1.5 text-slate-500">
            <svg class="h-4 w-4 text-brand-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            Standar Purnajual:
          </span>
          <strong class="text-slate-900">Sparepart bekas diserahkan utuh</strong>
        </div>
      </div>

      <!-- Bento 3 -->
      <div class="flex flex-col justify-between rounded-2xl border border-slate-200 bg-white p-6 shadow-theme-xs sm:p-8">
        <div>
          <div class="mb-5 flex h-12 w-12 items-center justify-center rounded-xl bg-brand-50 text-brand-500">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
            </svg>
          </div>
          <h3 class="text-lg font-bold text-slate-900">Masa Uji 24 Jam &amp; e-Warranty 90 Hari</h3>
          <p class="mt-2 mb-6 text-sm leading-relaxed text-slate-600">
            Setelah unit diserahkan, timer evaluasi 24 jam berjalan. Jika pelanggan tidak mengajukan keluhan, sistem menutup tiket otomatis dan menerbitkan sertifikat garansi digital 90 hari tanpa perlu menyimpan kartu kertas.
          </p>
        </div>
        <div class="flex items-center justify-between rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-xs">
          <span class="inline-flex items-center gap-1.5 text-slate-500">
            <svg class="h-4 w-4 text-brand-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/></svg>
            Klaim Mudah:
          </span>
          <strong class="text-slate-900">Cukup sebutkan nomor resi tiket servis</strong>
        </div>
      </div>

      <!-- Bento 4 -->
      <div class="flex flex-col justify-between rounded-2xl border border-slate-200 bg-white p-6 shadow-theme-xs sm:p-8">
        <div>
          <div class="mb-5 flex h-12 w-12 items-center justify-center rounded-xl bg-slate-900 text-white">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
            </svg>
          </div>
          <h3 class="text-lg font-bold text-slate-900">Privasi Data &amp; Sistem Boot Mandiri</h3>
          <p class="mt-2 mb-6 text-sm leading-relaxed text-slate-600">
            Uji tegangan komponen dan kestabilan perangkat dijalankan menggunakan media live-boot diagnostik khusus. Teknisi tidak membuka berkas personal, foto, maupun data dokumen kerja di storage Anda.
          </p>
        </div>
        <div class="flex items-center justify-between rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-xs">
          <span class="inline-flex items-center gap-1.5 text-slate-500">
            <svg class="h-4 w-4 text-brand-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            Kebijakan Privasi:
          </span>
          <strong class="text-slate-900">Storage terkunci &amp; bebas dari akses</strong>
        </div>
      </div>

      <!-- Bento 5 (Full-Width Anchor) -->
      <div class="flex flex-col justify-between gap-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-theme-xs sm:p-8 lg:col-span-2 lg:flex-row lg:items-center">
        <div class="flex items-start gap-5">
          <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-500">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
            </svg>
          </div>
          <div>
            <h3 class="text-lg font-bold text-slate-900">Pelacakan Real-Time &amp; Pembayaran QRIS Fleksibel</h3>
            <p class="mt-2 max-w-2xl text-sm leading-relaxed text-slate-600">
              Pantau seluruh 7 siklus pengerjaan secara langsung lewat nomor tiket digital, ajukan negosiasi estimasi jika perlu penyesuaian, dan selesaikan pembayaran via QRIS dinamis (DP 50% atau lunas) tanpa antre di kasir.
            </p>
          </div>
        </div>
        <div class="flex shrink-0 items-center justify-between gap-4 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-xs lg:min-w-[320px]">
          <span class="inline-flex items-center gap-1.5 text-slate-500">
            <svg class="h-4 w-4 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            Transparansi Penuh:
          </span>
          <strong class="text-slate-900">Faktur A4 &amp; mutasi tercatat otomatis</strong>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- 6. KATALOG TARIF LAYANAN -->
<section id="layanan" x-data="{ filter: 'all' }" class="scroll-mt-20 border-b border-slate-200 bg-slate-50 py-14 lg:py-16">
  <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    <div class="mx-auto mb-8 max-w-2xl text-center">
      <span class="inline-flex rounded-full bg-brand-50 px-3 py-1 text-xs font-bold text-brand-600">Katalog Tarif Servis</span>
      <h2 class="mt-2.5 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">Standar Biaya Jasa Perbaikan</h2>
      <p class="mt-2 text-sm text-slate-500">
        Biaya jasa transparan dengan garansi 90 hari untuk laptop dan PC desktop arsitektur Windows &amp; Linux.
      </p>

      <!-- Filter Kategori Layanan -->
      <div class="mt-6 inline-flex flex-wrap items-center justify-center gap-1.5 rounded-xl border border-slate-200 bg-white p-1.5 shadow-theme-xs">
        <button
          type="button"
          @click="filter = 'all'"
          :class="filter === 'all' ? 'bg-brand-500 text-white shadow-xs' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900'"
          class="rounded-lg px-3.5 py-1.5 text-xs font-semibold transition"
        >Semua Layanan (6)</button>
        <button
          type="button"
          @click="filter = 'laptop'"
          :class="filter === 'laptop' ? 'bg-brand-500 text-white shadow-xs' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900'"
          class="rounded-lg px-3.5 py-1.5 text-xs font-semibold transition"
        >Perbaikan Laptop</button>
        <button
          type="button"
          @click="filter = 'pc'"
          :class="filter === 'pc' ? 'bg-brand-500 text-white shadow-xs' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900'"
          class="rounded-lg px-3.5 py-1.5 text-xs font-semibold transition"
        >PC Desktop &amp; OS</button>
      </div>
    </div>

    <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
      <!-- Layanan 1 -->
      <div x-show="filter === 'all' || filter === 'laptop'" class="group flex flex-col justify-between rounded-2xl border border-slate-200 bg-white p-6 shadow-theme-xs transition duration-200 hover:-translate-y-0.5 hover:border-brand-200 hover:shadow-theme-md">
        <div>
          <div class="mb-4 flex items-start justify-between">
            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-brand-50 text-brand-500">
              <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v18m9-9H3m15.364-6.364l-12.728 12.728m0-12.728l12.728 12.728"/>
              </svg>
            </div>
            <span class="rounded-full bg-slate-100 px-2.5 py-1 text-[11px] font-semibold text-slate-600">Perawatan Suhu</span>
          </div>
          <h3 class="text-base font-bold text-slate-900">Deep Cleaning &amp; Repasta</h3>
          <p class="mt-1.5 mb-5 text-xs leading-relaxed text-slate-600">
            Pembersihan debu pada kipas exhaust heatsink dan penggantian pasta termal CPU/GPU menggunakan Arctic MX-4 kualitas industri.
          </p>
        </div>
        <div class="flex items-center justify-between border-t border-slate-100 pt-3.5">
          <div>
            <span class="block text-[11px] text-slate-500">Tarif Jasa</span>
            <strong class="font-mono text-base font-extrabold text-brand-600">Rp 125.000</strong>
          </div>
          <a href="{{ portal_route('booking') }}" class="inline-flex items-center gap-1 rounded-lg border border-slate-200 bg-slate-50 px-3 py-1.5 text-xs font-semibold text-slate-700 transition group-hover:border-brand-200 group-hover:bg-brand-50 group-hover:text-brand-600">
            <span>Pilih</span>
            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
          </a>
        </div>
      </div>

      <!-- Layanan 2 -->
      <div x-show="filter === 'all' || filter === 'laptop'" class="group flex flex-col justify-between rounded-2xl border border-slate-200 bg-white p-6 shadow-theme-xs transition duration-200 hover:-translate-y-0.5 hover:border-brand-200 hover:shadow-theme-md">
        <div>
          <div class="mb-4 flex items-start justify-between">
            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-brand-50 text-brand-500">
              <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"/>
              </svg>
            </div>
            <span class="rounded-full bg-slate-100 px-2.5 py-1 text-[11px] font-semibold text-slate-600">Penggantian Komponen</span>
          </div>
          <h3 class="text-base font-bold text-slate-900">Ganti Suku Cadang Laptop</h3>
          <p class="mt-1.5 mb-5 text-xs leading-relaxed text-slate-600">
            Penggantian baterai drop, keyboard macet, layar LCD bergaris, dan kipas pendingin original dengan jaminan garansi distributor resmi.
          </p>
        </div>
        <div class="flex items-center justify-between border-t border-slate-100 pt-3.5">
          <div>
            <span class="block text-[11px] text-slate-500">Jasa Pasang</span>
            <strong class="font-mono text-base font-extrabold text-brand-600">Rp 100.000 <span class="text-xs font-normal text-slate-400">+ Part</span></strong>
          </div>
          <a href="{{ portal_route('booking') }}" class="inline-flex items-center gap-1 rounded-lg border border-slate-200 bg-slate-50 px-3 py-1.5 text-xs font-semibold text-slate-700 transition group-hover:border-brand-200 group-hover:bg-brand-50 group-hover:text-brand-600">
            <span>Pilih</span>
            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
          </a>
        </div>
      </div>

      <!-- Layanan 3 -->
      <div x-show="filter === 'all' || filter === 'pc' || filter === 'laptop'" class="group flex flex-col justify-between rounded-2xl border border-slate-200 bg-white p-6 shadow-theme-xs transition duration-200 hover:-translate-y-0.5 hover:border-brand-200 hover:shadow-theme-md">
        <div>
          <div class="mb-4 flex items-start justify-between">
            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
              <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12a2 2 0 00-2 2v4a2 2 0 002 2h14a2 2 0 002-2v-4a2 2 0 00-2-2m-2-4h.01M17 16h.01"/>
              </svg>
            </div>
            <span class="rounded-full bg-slate-100 px-2.5 py-1 text-[11px] font-semibold text-slate-600">Upgrade Hardware</span>
          </div>
          <h3 class="text-base font-bold text-slate-900">Upgrade SSD NVMe &amp; RAM</h3>
          <p class="mt-1.5 mb-5 text-xs leading-relaxed text-slate-600">
            Kloning sistem operasi tanpa hilang data, penambahan RAM DDR4/DDR5 dual-channel, dan konfigurasi SSD Gen 3 / Gen 4 berkecepatan tinggi.
          </p>
        </div>
        <div class="flex items-center justify-between border-t border-slate-100 pt-3.5">
          <div>
            <span class="block text-[11px] text-slate-500">Jasa Kloning</span>
            <strong class="font-mono text-base font-extrabold text-brand-600">Rp 75.000 <span class="text-xs font-normal text-slate-400">+ Part</span></strong>
          </div>
          <a href="{{ portal_route('booking') }}" class="inline-flex items-center gap-1 rounded-lg border border-slate-200 bg-slate-50 px-3 py-1.5 text-xs font-semibold text-slate-700 transition group-hover:border-brand-200 group-hover:bg-brand-50 group-hover:text-brand-600">
            <span>Pilih</span>
            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
          </a>
        </div>
      </div>

      <!-- Layanan 4 -->
      <div x-show="filter === 'all' || filter === 'laptop'" class="group flex flex-col justify-between rounded-2xl border border-slate-200 bg-white p-6 shadow-theme-xs transition duration-200 hover:-translate-y-0.5 hover:border-brand-200 hover:shadow-theme-md">
        <div>
          <div class="mb-4 flex items-start justify-between">
            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-brand-50 text-brand-500">
              <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/>
              </svg>
            </div>
            <span class="rounded-full bg-amber-50 px-2.5 py-1 text-[11px] font-semibold text-amber-700">Micro-Soldering</span>
          </div>
          <h3 class="text-base font-bold text-slate-900">Perbaikan Motherboard &amp; IC</h3>
          <p class="mt-1.5 mb-5 text-xs leading-relaxed text-slate-600">
            Penanganan laptop mati total, korsleting jalur power 19V, penggantian kapasitor bocor, IC regulator pengisian daya, dan flash corrupt BIOS.
          </p>
        </div>
        <div class="flex items-center justify-between border-t border-slate-100 pt-3.5">
          <div>
            <span class="block text-[11px] text-slate-500">Mulai dari</span>
            <strong class="font-mono text-base font-extrabold text-brand-600">Rp 250.000</strong>
          </div>
          <a href="{{ portal_route('booking') }}" class="inline-flex items-center gap-1 rounded-lg border border-slate-200 bg-slate-50 px-3 py-1.5 text-xs font-semibold text-slate-700 transition group-hover:border-brand-200 group-hover:bg-brand-50 group-hover:text-brand-600">
            <span>Pilih</span>
            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
          </a>
        </div>
      </div>

      <!-- Layanan 5 -->
      <div x-show="filter === 'all' || filter === 'pc'" class="group flex flex-col justify-between rounded-2xl border border-slate-200 bg-white p-6 shadow-theme-xs transition duration-200 hover:-translate-y-0.5 hover:border-brand-200 hover:shadow-theme-md">
        <div>
          <div class="mb-4 flex items-start justify-between">
            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-brand-50 text-brand-500">
              <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
              </svg>
            </div>
            <span class="rounded-full bg-slate-100 px-2.5 py-1 text-[11px] font-semibold text-slate-600">PC Desktop</span>
          </div>
          <h3 class="text-base font-bold text-slate-900">Perakitan PC &amp; Manajemen Kabel</h3>
          <p class="mt-1.5 mb-5 text-xs leading-relaxed text-slate-600">
            Perakitan PC baru, perapihan kabel PSU (cable routing), pengaturan kurva kipas BIOS agar hening, dan stress test kestabilan 100% beban kerja.
          </p>
        </div>
        <div class="flex items-center justify-between border-t border-slate-100 pt-3.5">
          <div>
            <span class="block text-[11px] text-slate-500">Tarif Rakit</span>
            <strong class="font-mono text-base font-extrabold text-brand-600">Rp 150.000</strong>
          </div>
          <a href="{{ portal_route('booking') }}" class="inline-flex items-center gap-1 rounded-lg border border-slate-200 bg-slate-50 px-3 py-1.5 text-xs font-semibold text-slate-700 transition group-hover:border-brand-200 group-hover:bg-brand-50 group-hover:text-brand-600">
            <span>Pilih</span>
            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
          </a>
        </div>
      </div>

      <!-- Layanan 6 -->
      <div x-show="filter === 'all' || filter === 'pc'" class="group flex flex-col justify-between rounded-2xl border border-slate-200 bg-white p-6 shadow-theme-xs transition duration-200 hover:-translate-y-0.5 hover:border-brand-200 hover:shadow-theme-md">
        <div>
          <div class="mb-4 flex items-start justify-between">
            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-brand-50 text-brand-500">
              <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
              </svg>
            </div>
            <span class="rounded-full bg-slate-100 px-2.5 py-1 text-[11px] font-semibold text-slate-600">Windows &amp; Linux</span>
          </div>
          <h3 class="text-base font-bold text-slate-900">Instal Ulang &amp; Optimalisasi OS</h3>
          <p class="mt-1.5 mb-5 text-xs leading-relaxed text-slate-600">
            Pemasangan driver resmi perangkat keras tanpa bloatware, aktivasi lisensi original, konfigurasi antivirus, dan pembersihan malware.
          </p>
        </div>
        <div class="flex items-center justify-between border-t border-slate-100 pt-3.5">
          <div>
            <span class="block text-[11px] text-slate-500">Tarif Layanan</span>
            <strong class="font-mono text-base font-extrabold text-brand-600">Rp 75.000</strong>
          </div>
          <a href="{{ portal_route('booking') }}" class="inline-flex items-center gap-1 rounded-lg border border-slate-200 bg-slate-50 px-3 py-1.5 text-xs font-semibold text-slate-700 transition group-hover:border-brand-200 group-hover:bg-brand-50 group-hover:text-brand-600">
            <span>Pilih</span>
            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
          </a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- 7. 4 ALUR KERJA SERVIS TRANSPARAN -->
<section id="alur-kerja" class="scroll-mt-20 border-b border-slate-200 bg-white py-14 lg:py-16">
  <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    <div class="mx-auto mb-10 max-w-2xl text-center">
      <span class="inline-flex rounded-full bg-brand-50 px-3 py-1 text-xs font-bold text-brand-600">Alur Servis</span>
      <h2 class="mt-2.5 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">4 Langkah Servis Transparan</h2>
      <p class="mt-2 text-sm text-slate-500">
        Setiap tahap terdokumentasi dan dapat dipantau langsung lewat portal digital SerComp.
      </p>
    </div>

    <div class="relative grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
      <div class="pointer-events-none absolute top-11 right-16 left-16 hidden h-px bg-slate-200 lg:block" aria-hidden="true"></div>
      <div class="relative rounded-2xl border border-slate-200 bg-white p-6 text-center shadow-theme-xs transition duration-200 hover:-translate-y-0.5 hover:border-brand-200 hover:shadow-theme-md">
        <div class="relative z-10 mx-auto mb-4 flex h-10 w-10 items-center justify-center rounded-full bg-brand-500 font-mono text-sm font-extrabold text-white ring-4 ring-white shadow-theme-xs">1</div>
        <h3 class="text-sm font-bold text-slate-900">Reservasi Tiket</h3>
        <p class="mt-2 text-xs leading-relaxed text-slate-600">
          Isi formulir kerusakan perangkat, unggah foto fisik, dan dapatkan nomor resi unik seperti <span class="font-mono font-semibold text-brand-600">SC-2026-XXXX</span>.
        </p>
      </div>

      <div class="relative rounded-2xl border border-slate-200 bg-white p-6 text-center shadow-theme-xs transition duration-200 hover:-translate-y-0.5 hover:border-brand-200 hover:shadow-theme-md">
        <div class="relative z-10 mx-auto mb-4 flex h-10 w-10 items-center justify-center rounded-full border border-slate-200 bg-slate-100 font-mono text-sm font-extrabold text-slate-700 ring-4 ring-white">2</div>
        <h3 class="text-sm font-bold text-slate-900">Diagnosa &amp; Persetujuan</h3>
        <p class="mt-2 text-xs leading-relaxed text-slate-600">
          Teknisi memeriksa unit di workshop dan menerbitkan estimasi biaya. Unit baru dibongkar setelah Anda memberikan persetujuan resmi.
        </p>
      </div>

      <div class="relative rounded-2xl border border-slate-200 bg-white p-6 text-center shadow-theme-xs transition duration-200 hover:-translate-y-0.5 hover:border-brand-200 hover:shadow-theme-md">
        <div class="relative z-10 mx-auto mb-4 flex h-10 w-10 items-center justify-center rounded-full border border-slate-200 bg-slate-100 font-mono text-sm font-extrabold text-slate-700 ring-4 ring-white">3</div>
        <h3 class="text-sm font-bold text-slate-900">Bayar QRIS Dinamis</h3>
        <p class="mt-2 text-xs leading-relaxed text-slate-600">
          Pembayaran biaya reparasi via scan QRIS otomatis. Pengerjaan teknisi langsung berjalan seketika pembayaran terkonfirmasi.
        </p>
      </div>

      <div class="relative rounded-2xl border border-slate-200 bg-white p-6 text-center shadow-theme-xs transition duration-200 hover:-translate-y-0.5 hover:border-brand-200 hover:shadow-theme-md">
        <div class="relative z-10 mx-auto mb-4 flex h-10 w-10 items-center justify-center rounded-full border border-slate-200 bg-slate-100 font-mono text-sm font-extrabold text-slate-700 ring-4 ring-white">4</div>
        <h3 class="text-sm font-bold text-slate-900">Serah Terima &amp; Garansi</h3>
        <p class="mt-2 text-xs leading-relaxed text-slate-600">
          Unit diserahkan dengan bukti foto purnajual ganda. Masa uji 24 jam berjalan untuk mengaktifkan sertifikat digital garansi 90 hari.
        </p>
      </div>
    </div>
  </div>
</section>

<!-- 8. SECTION JAMINAN GARANSI 90 HARI & INTEGRITAS SERVIS -->
<section id="garansi" class="scroll-mt-20 border-b border-slate-200 bg-slate-50 py-14 lg:py-16">
  <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    <div class="grid grid-cols-1 items-center gap-10 lg:grid-cols-12">

      <div class="lg:col-span-5">
        <div class="relative overflow-hidden rounded-2xl border border-slate-200 bg-white p-6 shadow-theme-sm sm:p-8">
          <div class="absolute top-0 right-0 rounded-bl-xl bg-brand-500 px-3 py-1.5 font-mono text-[11px] font-bold text-white">
            E-WARRANTY 90D
          </div>
          <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-xl bg-brand-50 text-brand-500">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
            </svg>
          </div>
          <h3 class="text-lg font-bold text-slate-900">Jaminan Garansi 90 Hari Penuh</h3>
          <p class="mt-2 mb-5 text-xs leading-relaxed text-slate-600">
            Perlindungan purnajual menyeluruh mencakup suku cadang yang diganti serta jasa teknisi profesional SerComp.
          </p>
          <ul class="space-y-3 text-xs text-slate-700">
            <li class="flex items-start gap-2.5">
              <svg class="mt-0.5 h-4 w-4 shrink-0 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
              <span><strong>Masa Uji Kepuasan 24 Jam:</strong> Pembatalan atau klaim tanpa biaya jika unit belum optimal.</span>
            </li>
            <li class="flex items-start gap-2.5">
              <svg class="mt-0.5 h-4 w-4 shrink-0 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
              <span><strong>Klaim Bebas Ribet:</strong> Cukup tunjukkan nomor tiket digital tanpa kartu fisik.</span>
            </li>
            <li class="flex items-start gap-2.5">
              <svg class="mt-0.5 h-4 w-4 shrink-0 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
              <span><strong>Part Original Berkualitas:</strong> Garansi langsung tukar baru bila sparepart bermasalah.</span>
            </li>
          </ul>
        </div>
      </div>

      <div class="lg:col-span-7">
        <span class="inline-flex rounded-full bg-emerald-50 px-3 py-1 text-xs font-bold text-emerald-700">Perlindungan Pelanggan</span>
        <h2 class="mt-2.5 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">Standar Garansi Tanpa Kompromi</h2>
        <p class="mt-3 mb-6 text-sm leading-relaxed text-slate-600">
          Kami memastikan setiap unit yang keluar dari meja kerja telah melalui uji beban (stress-test) dan pemeriksaan fisik berlapis. Garansi aktif otomatis secara digital begitu unit Anda terima.
        </p>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
          <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-theme-xs">
            <div class="mb-2 flex items-center gap-2">
              <svg class="h-4 w-4 text-brand-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"/>
              </svg>
              <strong class="text-xs font-bold text-slate-900">Garansi Suku Cadang</strong>
            </div>
            <p class="text-xs leading-relaxed text-slate-600">
              Motherboard IC, keyboard, LCD, kipas pendingin, RAM, dan SSD bergaransi tukar baru selama 90 hari.
            </p>
          </div>

          <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-theme-xs">
            <div class="mb-2 flex items-center gap-2">
              <svg class="h-4 w-4 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
              </svg>
              <strong class="text-xs font-bold text-slate-900">Garansi Jasa Pengerjaan</strong>
            </div>
            <p class="text-xs leading-relaxed text-slate-600">
              Bebas biaya servis ulang untuk kerusakan berulang pada komponen perbaikan yang sama.
            </p>
          </div>

          <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-theme-xs">
            <div class="mb-2 flex items-center gap-2">
              <svg class="h-4 w-4 text-brand-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
              </svg>
              <strong class="text-xs font-bold text-slate-900">Jaminan Privasi Data</strong>
            </div>
            <p class="text-xs leading-relaxed text-slate-600">
              Integritas storage Anda terjamin aman tanpa pembongkaran partisi sistem pribadi.
            </p>
          </div>

          <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-theme-xs">
            <div class="mb-2 flex items-center gap-2">
              <svg class="h-4 w-4 text-brand-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/>
              </svg>
              <strong class="text-xs font-bold text-slate-900">e-Warranty Otomatis</strong>
            </div>
            <p class="text-xs leading-relaxed text-slate-600">
              Sertifikat digital terbit otomatis pada portal pelacakan setelah 24 jam penerimaan unit.
            </p>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- 9. TESTIMONIALS SECTION (THREE SIDE-BY-SIDE QUOTE CARDS) -->
<section class="border-b border-slate-200 bg-white py-14 lg:py-16">
  <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    <div class="mx-auto mb-10 max-w-2xl text-center">
      <span class="inline-flex rounded-full bg-emerald-50 px-3 py-1 text-xs font-bold text-emerald-700">Ulasan Nyata Pelanggan</span>
      <h2 class="mt-2.5 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">Dipercaya Ribuan Pemilik Perangkat</h2>
      <p class="mt-2 text-sm text-slate-500">
        Pengalaman nyata konsumen profesional, kreator konten, dan gamer yang unitnya ditangani di SerComp.
      </p>
    </div>

    <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
      <!-- Testimonial 1 -->
      <div class="flex flex-col justify-between rounded-2xl border border-slate-200 bg-white p-6 shadow-theme-xs">
        <div>
          <div class="mb-3 flex gap-1 text-amber-400">
            @for ($i = 0; $i < 5; $i++)
              <svg class="h-4 w-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
            @endfor
          </div>
          <p class="mb-6 text-xs leading-relaxed text-slate-600 italic">
            "Laptop Asus ROG saya mati saat render 3D. Di tempat lain selalu ditebak biaya tinggi di muka, tapi di SerComp diperiksa dulu di meja kerja dan biayanya terkunci sebelum dibongkar. Hasilnya adem kembali!"
          </p>
        </div>
        <div class="flex items-center gap-3 border-t border-slate-100 pt-4">
          <div class="flex h-10 w-10 items-center justify-center rounded-full bg-brand-50 text-xs font-bold text-brand-600">DA</div>
          <div>
            <strong class="block text-xs font-bold text-slate-900">Dimas Anggoro</strong>
            <span class="text-[11px] text-slate-500">3D Motion Designer &bull; Asus ROG G15</span>
          </div>
        </div>
      </div>

      <!-- Testimonial 2 -->
      <div class="flex flex-col justify-between rounded-2xl border border-slate-200 bg-white p-6 shadow-theme-xs">
        <div>
          <div class="mb-3 flex gap-1 text-amber-400">
            @for ($i = 0; $i < 5; $i++)
              <svg class="h-4 w-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
            @endfor
          </div>
          <p class="mb-6 text-xs leading-relaxed text-slate-600 italic">
            "Paling suka dengan sistem Dual Evidence-nya. Ada bukti foto running test suhu stabil dan modul kipas rusak yang diganti dikembalikan dalam dus. Sangat transparan dan profesional."
          </p>
        </div>
        <div class="flex items-center gap-3 border-t border-slate-100 pt-4">
          <div class="flex h-10 w-10 items-center justify-center rounded-full bg-emerald-50 text-xs font-bold text-emerald-700">RN</div>
          <div>
            <strong class="block text-xs font-bold text-slate-900">Rania Novita</strong>
            <span class="text-[11px] text-slate-500">Lead Engineer PT Digital &bull; ThinkPad X1</span>
          </div>
        </div>
      </div>

      <!-- Testimonial 3 -->
      <div class="flex flex-col justify-between rounded-2xl border border-slate-200 bg-white p-6 shadow-theme-xs">
        <div>
          <div class="mb-3 flex gap-1 text-amber-400">
            @for ($i = 0; $i < 5; $i++)
              <svg class="h-4 w-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
            @endfor
          </div>
          <p class="mb-6 text-xs leading-relaxed text-slate-600 italic">
            "Klaim garansi benar-benar paperless tanpa nota kertas, cukup sebutkan nomor tiket digital. Garansi 90 hari membuat tenang untuk pemakaian harian kantor."
          </p>
        </div>
        <div class="flex items-center gap-3 border-t border-slate-100 pt-4">
          <div class="flex h-10 w-10 items-center justify-center rounded-full bg-slate-100 text-xs font-bold text-slate-700">BP</div>
          <div>
            <strong class="block text-xs font-bold text-slate-900">Bambang Pratama</strong>
            <span class="text-[11px] text-slate-500">Operations Head &bull; PC Desktop Rig</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- 10. FAQ SECTION STYLED AS CHAT CONVERSATION -->
<section class="border-b border-slate-200 bg-slate-50 py-14 lg:py-16">
  <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
    <div class="mb-10 text-center">
      <span class="inline-flex rounded-full bg-brand-50 px-3 py-1 text-xs font-bold text-brand-600">Tanya Jawab Populer</span>
      <h2 class="mt-2.5 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">Pertanyaan yang Sering Diajukan</h2>
      <p class="mt-2 text-sm text-slate-500">
        Pahami alur kerja, perlindungan data, dan garansi lewat interaksi langsung berikut.
      </p>
    </div>

    <div class="space-y-6">
      <!-- Chat Item 1 -->
      <div class="space-y-2.5">
        <div class="flex items-start justify-end gap-2.5">
          <div class="max-w-lg rounded-2xl rounded-br-sm bg-brand-500 px-4 py-3 text-xs leading-relaxed text-white shadow-theme-xs">
            Bagaimana jika setelah diperiksa teknisi saya merasa biayanya tidak cocok?
          </div>
          <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg border border-slate-200 bg-white text-[10px] font-bold text-brand-600">Anda</div>
        </div>
        <div class="flex items-start justify-start gap-2.5">
          <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-brand-500 font-mono text-[10px] font-extrabold text-white">SC</div>
          <div class="max-w-lg rounded-2xl rounded-bl-sm border border-slate-200 bg-white px-4 py-3 text-xs leading-relaxed text-slate-700 shadow-theme-xs">
            Unit tidak akan dibongkar sebelum persetujuan resmi Anda. Anda bebas membatalkan perbaikan dan mengambil unit kembali tanpa biaya tersembunyi (<em>Zero Hidden Cost</em>).
          </div>
        </div>
      </div>

      <!-- Chat Item 2 -->
      <div class="space-y-2.5">
        <div class="flex items-start justify-end gap-2.5">
          <div class="max-w-lg rounded-2xl rounded-br-sm bg-brand-500 px-4 py-3 text-xs leading-relaxed text-white shadow-theme-xs">
            Apakah file dan data di dalam SSD/harddisk saya aman?
          </div>
          <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg border border-slate-200 bg-white text-[10px] font-bold text-brand-600">Anda</div>
        </div>
        <div class="flex items-start justify-start gap-2.5">
          <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-brand-500 font-mono text-[10px] font-extrabold text-white">SC</div>
          <div class="max-w-lg rounded-2xl rounded-bl-sm border border-slate-200 bg-white px-4 py-3 text-xs leading-relaxed text-slate-700 shadow-theme-xs">
            Tentu aman. SOP teknisi kami hanya berfokus pada diagnosa jalur kelistrikan hardware. Partisi sistem file penyimpanan Anda tidak akan pernah dibuka atau diakses.
          </div>
        </div>
      </div>

      <!-- Chat Item 3 -->
      <div class="space-y-2.5">
        <div class="flex items-start justify-end gap-2.5">
          <div class="max-w-lg rounded-2xl rounded-br-sm bg-brand-500 px-4 py-3 text-xs leading-relaxed text-white shadow-theme-xs">
            Bagaimana cara mengklaim garansi 90 hari jika unit kendala kembali?
          </div>
          <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg border border-slate-200 bg-white text-[10px] font-bold text-brand-600">Anda</div>
        </div>
        <div class="flex items-start justify-start gap-2.5">
          <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-brand-500 font-mono text-[10px] font-extrabold text-white">SC</div>
          <div class="max-w-lg rounded-2xl rounded-bl-sm border border-slate-200 bg-white px-4 py-3 text-xs leading-relaxed text-slate-700 shadow-theme-xs">
            Klaim bersifat 100% <em>paperless</em>. Cukup buka halaman pelacakan SerComp dan sebutkan nomor tiket digital Anda saat datang ke workshop. Suku cadang akan langsung diganti baru.
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- 11. CALL TO ACTION BANNER -->
<section class="border-b border-slate-200 bg-white py-14 lg:py-16">
  <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    <div class="relative overflow-hidden rounded-2xl bg-slate-900 p-8 text-white shadow-theme-lg sm:p-12">
      <div class="pointer-events-none absolute top-1/2 right-8 hidden -translate-y-1/2 opacity-10 lg:block">
        <svg class="h-56 w-56" fill="none" stroke="currentColor" stroke-width="1" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"/>
        </svg>
      </div>

      <div class="relative z-10 max-w-2xl">
        <span class="inline-block rounded-md bg-brand-500 px-3 py-1 font-mono text-[10px] font-bold tracking-wider text-white uppercase">
          GARANSI RESMI &amp; BIAYA TERKUNCI
        </span>
        <h2 class="mt-4 text-2xl font-extrabold tracking-tight text-white sm:text-4xl">
          Siap Memperbaiki Perangkat Anda dengan Transparansi Penuh?
        </h2>
        <p class="mt-3 mb-7 text-sm leading-relaxed text-slate-300 sm:text-base">
          Buat reservasi mandiri dalam 2 menit. Dapatkan nomor tiket digital, persetujuan estimasi di muka, dan pantau proses reparasi dari mana saja secara real-time.
        </p>

        <div class="flex flex-wrap items-center gap-3">
          <a href="{{ portal_route('booking') }}" class="inline-flex items-center gap-2 rounded-xl bg-brand-500 px-6 py-3.5 text-sm font-bold text-white shadow-theme-sm transition hover:bg-brand-600">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            <span>Buka Formulir Reservasi</span>
          </a>
          <a href="#lacak" class="inline-flex items-center gap-2 rounded-xl border border-slate-600 px-6 py-3.5 text-sm font-bold text-white transition hover:bg-white/10">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 103.5 10.5a7.5 7.5 0 0013.15 6.15z"/>
            </svg>
            <span>Lacak Status Tiket</span>
          </a>
        </div>
      </div>
    </div>
  </div>
</section>

@endsection
