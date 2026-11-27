<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Staf & Teknisi Workshop - SerComp</title>
  <!-- Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <!-- AdminLTE 4 CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@4.0.0-beta3/dist/css/adminlte.min.css">
  <!-- Lucide Icons -->
  <script src="https://unpkg.com/lucide@latest"></script>
  <!-- SerComp Theme -->
  <link rel="stylesheet" href="{{ asset('css/sercomp-theme.css') }}">
  <style>
    body {
      font-family: 'Plus Jakarta Sans', sans-serif;
    }
    .login-box {
      width: 440px;
      max-width: 94%;
    }
  </style>
</head>
<body class="login-page bg-body-secondary">

  <!-- TOP PROTOTYPE DEMO BAR -->
  <div class="sc-demo-bar w-100 position-fixed top-0 start-0" style="z-index: 1030;">
    <div class="container-fluid d-flex flex-wrap align-items-center justify-content-between gap-2">
      <div class="d-flex align-items-center gap-2">
        <span class="badge bg-warning text-dark fw-bold" style="font-size: 10px;">PROTOTIPE AKADEMIK</span>
        <span class="text-white-50 small d-none d-md-inline">Rintisan Bisnis Digital & Proyek SI 2</span>
      </div>
      <div class="d-flex align-items-center gap-1">
        <a href="{{ url('/') }}" class="btn-demo">1. Beranda Publik</a>
        <a href="{{ url('/booking') }}" class="btn-demo">2. Form Reservasi</a>
        <a href="{{ url('/user-panel') }}" class="btn-demo">3. Portal Pelanggan</a>
      </div>
    </div>
  </div>

  <div class="login-box mt-5 pt-3">
    <div class="login-logo mb-3">
      <a href="{{ url('/') }}" class="d-inline-flex align-items-center gap-2 text-decoration-none">
        <div class="brand-box">SC</div>
        <span class="fw-bold text-dark">Ser<span class="text-primary">Comp</span> <small class="text-muted fw-normal fs-6">AdminLTE</small></span>
      </a>
    </div>

    <div class="card card-outline card-primary shadow-sm">
      <div class="card-body login-card-body p-4">
        <div class="text-center mb-3">
          <span class="badge text-bg-primary mb-2">
            <i class="bi bi-shield-check me-1"></i> Internal Workshop Staf
          </span>
          <h5 class="fw-bold text-dark mb-1">Login Teknisi & Admin</h5>
          <p class="login-box-msg text-secondary small mb-0 pb-0">
            Autentikasi staf untuk input diagnosa, estimasi biaya, & approval pengerjaan.
          </p>
        </div>

        @if(session('info'))
        <div class="alert alert-info alert-dismissible fade show small mb-3" role="alert">
          <i class="bi bi-info-circle-fill me-2"></i> {{ session('info') }}
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif

        <!-- Quick Demo Credentials Box -->
        <div class="p-3 bg-light rounded-3 border mb-3 small">
          <div class="d-flex justify-content-between align-items-center mb-1">
            <span class="text-muted fw-bold">Pilih Akun Demo Cepat:</span>
            <div class="btn-group btn-group-sm">
              <button type="button" onclick="fillDemoAdmin()" class="btn btn-xs py-0 px-2 btn-primary d-inline-flex align-items-center gap-1" style="font-size: 11px;">
                <i class="bi bi-shield"></i> Admin
              </button>
              <button type="button" onclick="fillDemoTech()" class="btn btn-xs py-0 px-2 btn-outline-primary d-inline-flex align-items-center gap-1" style="font-size: 11px;">
                <i class="bi bi-wrench"></i> Teknisi
              </button>
            </div>
          </div>
          <div class="text-secondary" style="font-size: 11px;">
            <div><strong class="text-dark">Admin:</strong> <code>admin@sercomp.id</code> / <code>admin123</code> (Manajemen & Harga)</div>
            <div><strong class="text-dark">Teknisi:</strong> <code>TEK-2026-01</code> / <code>teknisi123</code> (Budi - Pengerjaan Unit)</div>
          </div>
        </div>

        <form action="{{ route('teknisi.login.post') }}" method="POST">
          @csrf

          @if(isset($errors) && $errors->any())
            <div class="alert alert-danger py-2 px-3 small mb-3">
              {{ $errors->first() }}
            </div>
          @endif

          <label for="techId" class="form-label small fw-bold text-secondary">ID Karyawan / Email Staf</label>
          <div class="input-group mb-3">
            <input type="text" name="tech_id" id="techId" class="form-control" placeholder="TEK-2026-XX" value="{{ old('tech_id', 'TEK-2026-01') }}" required>
            <div class="input-group-text"><span class="bi bi-person-check"></span></div>
          </div>

          <label for="techPass" class="form-label small fw-bold text-secondary">Kata Sandi Staf</label>
          <div class="input-group mb-3">
            <input type="password" name="password" id="techPass" class="form-control" placeholder="••••••••" value="teknisi123" required>
            <div class="input-group-text"><span class="bi bi-lock-fill"></span></div>
          </div>

          <div class="d-grid mb-3">
            <button type="submit" class="btn btn-primary fw-bold">
              <i class="bi bi-box-arrow-in-right me-1"></i> Masuk ke Panel Workshop
            </button>
          </div>
        </form>

        <p class="mb-0 text-center small text-muted border-top pt-3">
          Pelanggan ingin lacak unit servis? <a href="{{ url('/user-panel') }}" class="fw-bold text-primary text-decoration-none">Lacak Nomor Tiket</a>
        </p>
      </div>
    </div>
  </div>

  <!-- Bootstrap 5.3 JS Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <!-- AdminLTE 4 JS -->
  <script src="https://cdn.jsdelivr.net/npm/admin-lte@4.0.0-beta3/dist/js/adminlte.min.js"></script>

  <script>
    document.addEventListener("DOMContentLoaded", function() {
      if (window.lucide) {
        lucide.createIcons();
      }
    });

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
