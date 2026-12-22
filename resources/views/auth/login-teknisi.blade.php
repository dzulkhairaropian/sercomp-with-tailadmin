@php
  $admin = staff_portal() === 'admin';
  $role = $admin ? 'Admin' : 'Teknisi';
@endphp
<!doctype html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Masuk {{ $role }} · SerComp</title>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="portal min-h-screen bg-white text-gray-800 antialiased dark:bg-gray-900 dark:text-white"
      x-data="{ visible: false }" :class="{ dark: localStorage.getItem('darkMode') === 'true' }">
  <main class="flex min-h-screen">
    <div class="mx-auto flex w-full max-w-lg flex-col px-6 py-8 lg:w-1/2">
      <a class="inline-flex items-center gap-2 text-sm text-gray-500 hover:text-brand-500 dark:text-gray-400"
         href="{{ portal_route(is_demo() ? 'demo.index' : 'landing') }}">
        <span aria-hidden="true">&larr;</span> Kembali ke {{ is_demo() ? 'demo' : 'beranda' }}
      </a>
      <div class="my-auto py-10">
        <h1 class="text-3xl font-semibold tracking-tight sm:text-4xl">Masuk sebagai {{ $role }}</h1>
        <p class="mt-2 mb-7 text-sm text-gray-500 dark:text-gray-400">
          {{ $admin ? 'Kelola tiket servis, pelanggan, dan transaksi workshop.' : 'Lihat penugasan dan perbarui progres servis perangkat.' }}
        </p>
        @if(is_demo())
          <div class="mb-5 rounded-xl border border-brand-100 bg-brand-50 p-4 text-sm text-brand-800">
            <strong>Simulasi {{ $role }}</strong>
            <p>Akun contoh sudah diisi. Gunakan data fiktif selama mencoba.</p>
          </div>
        @endif
        @if($errors->any())
          <p role="alert" class="mb-5 rounded-lg bg-error-50 p-3 text-sm text-error-600">{{ $errors->first() }}</p>
        @elseif(session('info'))
          <p role="status" class="mb-5 text-sm text-success-600">{{ session('info') }}</p>
        @endif
        <form action="{{ portal_route(staff_portal().'.login.post') }}" method="POST" class="space-y-5">
          @csrf
          <div>
            <label class="portal-label" for="techId">ID karyawan atau email</label>
            <input class="portal-input" name="tech_id" id="techId" autocomplete="username" required
                   value="{{ old('tech_id', is_demo() ? ($admin ? 'admin@sercomp.id' : 'TEK-2026-01') : '') }}"
                   placeholder="Masukkan ID atau email">
          </div>
          <div>
            <label class="portal-label" for="techPass">Kata sandi</label>
            <div class="relative">
              <input class="portal-input pr-24" type="password" :type="visible ? 'text' : 'password'" name="password" id="techPass"
                     @if(is_demo()) value="{{ $admin ? 'admin123' : 'teknisi123' }}" @endif
                     autocomplete="current-password" required placeholder="Masukkan kata sandi">
              <button type="button" class="absolute inset-y-0 right-4 text-sm font-medium text-brand-500"
                      @click="visible = !visible" :aria-pressed="visible" x-text="visible ? 'Sembunyikan' : 'Tampilkan'"></button>
            </div>
          </div>
          <button type="submit" class="portal-primary w-full">Masuk</button>
        </form>
        <p class="mt-6 text-sm text-gray-500 dark:text-gray-400">
          <a href="{{ portal_route($admin ? 'teknisi.login' : 'admin.login') }}" class="font-medium text-brand-500 hover:underline">
            Masuk sebagai {{ $admin ? 'teknisi' : 'admin' }}
          </a>
          <span class="mx-2 text-gray-300">/</span>
          <a href="{{ portal_route('user.panel') }}" class="hover:underline">Portal pelanggan</a>
        </p>
      </div>
    </div>
    <aside class="relative hidden w-1/2 items-center justify-center overflow-hidden bg-brand-950 lg:flex">
      <img src="{{ asset('images/grid-01.svg') }}" class="absolute top-0 right-0 w-2/3" alt="">
      <img src="{{ asset('images/grid-01.svg') }}" class="absolute bottom-0 left-0 w-2/3 rotate-180" alt="">
      <div class="relative text-center">
        <div class="text-5xl font-semibold tracking-tight text-white">Ser<span class="text-brand-300">Comp</span></div>
        <p class="mt-4 text-lg text-brand-200">Portal {{ $role }} Workshop</p>
      </div>
    </aside>
  </main>
</body>
</html>
