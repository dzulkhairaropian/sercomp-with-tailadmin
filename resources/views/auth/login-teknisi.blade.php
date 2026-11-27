<!doctype html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login Staf &amp; Teknisi Workshop - SerComp</title>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body
  x-data="{ darkMode: JSON.parse(localStorage.getItem('darkMode')) ?? false }"
  :class="{ 'dark bg-gray-900': darkMode }"
  class="min-h-screen bg-gray-50 text-gray-800 antialiased dark:bg-gray-900 dark:text-gray-100"
>
  <div class="relative flex min-h-screen flex-col justify-center lg:flex-row">
    <!-- Left Form Column -->
    <div class="flex flex-1 flex-col justify-center px-6 py-12 sm:px-10 lg:w-1/2">
      <div class="mx-auto w-full max-w-md">
        <div class="mb-8 flex items-center justify-between">
          <a href="{{ url('/') }}" class="inline-flex items-center gap-2 text-sm font-medium text-gray-500 transition hover:text-gray-800 dark:text-gray-400 dark:hover:text-white">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
            Kembali ke Beranda
          </a>
          <a href="{{ url('/user-panel') }}" class="text-xs font-semibold text-brand-500 hover:underline">
            Portal Pelanggan &rarr;
          </a>
        </div>

        <div class="mb-6">
          <span class="mb-3 inline-flex items-center gap-1.5 rounded-full bg-brand-50 px-3 py-1 text-xs font-semibold text-brand-600 dark:bg-brand-500/15 dark:text-brand-400">
            Internal Workshop Staf
          </span>
          <h1 class="text-2xl font-bold tracking-tight text-gray-900 sm:text-3xl dark:text-white">
            Login Teknisi &amp; Admin
          </h1>
          <p class="mt-1.5 text-sm text-gray-500 dark:text-gray-400">
            Autentikasi staf untuk input diagnosa, estimasi biaya, &amp; kontrol pengerjaan.
          </p>
        </div>

        @if(session('info'))
          <div class="mb-4 rounded-xl border border-cyan-200 bg-cyan-50 px-4 py-3 text-xs font-medium text-cyan-800 dark:border-cyan-800/40 dark:bg-cyan-950/40 dark:text-cyan-300">
            {{ session('info') }}
          </div>
        @endif

        @if(isset($errors) && $errors->any())
          <div class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-xs font-medium text-red-700 dark:border-red-800/40 dark:bg-red-950/40 dark:text-red-300">
            {{ $errors->first() }}
          </div>
        @endif

        <!-- Quick Demo Credentials Box -->
        <div class="mb-6 rounded-2xl border border-gray-200 bg-white p-4 shadow-theme-xs dark:border-gray-800 dark:bg-gray-950">
          <div class="mb-2 flex items-center justify-between">
            <span class="text-xs font-bold text-gray-600 dark:text-gray-300">Akun Demo Cepat:</span>
            <div class="flex gap-1.5">
              <button type="button" onclick="fillDemoAdmin()" class="rounded-lg bg-brand-500 px-2.5 py-1 text-[11px] font-semibold text-white transition hover:bg-brand-600">
                Admin
              </button>
              <button type="button" onclick="fillDemoTech()" class="rounded-lg border border-brand-500 px-2.5 py-1 text-[11px] font-semibold text-brand-600 transition hover:bg-brand-50 dark:text-brand-400 dark:hover:bg-brand-500/10">
                Teknisi
              </button>
            </div>
          </div>
          <div class="space-y-1 text-[11px] text-gray-500 dark:text-gray-400">
            <div><strong class="text-gray-700 dark:text-gray-200">Admin:</strong> <code class="font-mono text-brand-600 dark:text-brand-400">admin@sercomp.id</code> / <code class="font-mono">admin123</code></div>
            <div><strong class="text-gray-700 dark:text-gray-200">Teknisi:</strong> <code class="font-mono text-brand-600 dark:text-brand-400">TEK-2026-01</code> / <code class="font-mono">teknisi123</code></div>
          </div>
        </div>

        <form action="{{ route('teknisi.login.post') }}" method="POST" class="space-y-5">
          @csrf
          <div>
            <label for="techId" class="mb-1.5 block text-xs font-semibold tracking-wide text-gray-700 uppercase dark:text-gray-300">
              ID Karyawan / Email Staf <span class="text-error-500">*</span>
            </label>
            <input
              type="text"
              name="tech_id"
              id="techId"
              value="{{ old('tech_id', 'TEK-2026-01') }}"
              placeholder="TEK-2026-XX atau email"
              required
              class="h-11 w-full rounded-xl border border-gray-300 bg-white px-4 font-mono text-sm text-gray-800 shadow-theme-xs transition focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-950 dark:text-white"
            />
          </div>

          <div>
            <label for="techPass" class="mb-1.5 block text-xs font-semibold tracking-wide text-gray-700 uppercase dark:text-gray-300">
              Kata Sandi Staf <span class="text-error-500">*</span>
            </label>
            <input
              type="password"
              name="password"
              id="techPass"
              value="teknisi123"
              placeholder="••••••••"
              required
              class="h-11 w-full rounded-xl border border-gray-300 bg-white px-4 text-sm text-gray-800 shadow-theme-xs transition focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-950 dark:text-white"
            />
          </div>

          <button
            type="submit"
            class="flex h-11 w-full items-center justify-center gap-2 rounded-xl bg-brand-500 px-4 text-sm font-semibold text-white shadow-theme-xs transition hover:bg-brand-600"
          >
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
            Masuk ke Panel Workshop
          </button>
        </form>
      </div>
    </div>

    <!-- Right TailAdmin Brand Panel -->
    <div class="hidden items-center justify-center bg-brand-950 p-12 text-white lg:flex lg:w-1/2">
      <div class="max-w-md text-center">
        <div class="mx-auto mb-6 flex h-16 w-16 items-center justify-center rounded-2xl bg-brand-500 font-mono text-2xl font-extrabold text-white shadow-lg">
          SC
        </div>
        <h2 class="text-3xl font-extrabold tracking-tight">Ser<span class="text-brand-400">Comp</span> Workshop</h2>
        <p class="mt-3 text-sm leading-relaxed text-gray-300">
          Sistem Manajemen Servis Laptop &amp; PC Desktop berbasis 7 Tahap Transparan, Dual-Evidence QC, SLA 1x24 Jam, dan e-Warranty 90 Hari.
        </p>
        <div class="mt-8 grid grid-cols-3 gap-3 text-left text-xs">
          <div class="rounded-xl border border-white/10 bg-white/5 p-3">
            <div class="font-bold text-brand-300">Zero Hidden Cost</div>
            <div class="mt-1 text-gray-400">Estimasi dikunci sebelum reparasi</div>
          </div>
          <div class="rounded-xl border border-white/10 bg-white/5 p-3">
            <div class="font-bold text-emerald-300">Dual-Evidence</div>
            <div class="mt-1 text-gray-400">Foto running test &amp; part lama</div>
          </div>
          <div class="rounded-xl border border-white/10 bg-white/5 p-3">
            <div class="font-bold text-amber-300">e-Warranty</div>
            <div class="mt-1 text-gray-400">Garansi digital 90 hari</div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script>
    function fillDemoAdmin() {
      document.getElementById('techId').value = "admin@sercomp.id";
      document.getElementById('techPass').value = "admin123";
    }
    function fillDemoTech() {
      document.getElementById('techId').value = "TEK-2026-01";
      document.getElementById('techPass').value = "teknisi123";
    }
  </script>
</body>
</html>
