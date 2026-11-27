<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Admin Workshop & Teknisi - SerComp')</title>

  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  <!-- OverlayScrollbars -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.10.1/styles/overlayscrollbars.min.css">

  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

  <!-- AdminLTE 4 CSS (Bootstrap 5.3 Native) -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@4.0.0-beta3/dist/css/adminlte.min.css">

  <!-- Lucide Icons -->
  <script src="https://unpkg.com/lucide@latest"></script>

  <!-- SerComp Theme Utilities -->
  <link rel="stylesheet" href="{{ asset('css/sercomp-theme.css') }}">

  <style>
    body {
      font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    }
    .app-sidebar {
      --lte-sidebar-width: 260px;
    }
    .sidebar-brand .brand-link {
      display: flex;
      align-items: center;
      gap: 0.65rem;
      padding: 0.85rem 1rem;
    }
    .nav-sidebar .nav-link {
      display: flex;
      align-items: center;
      gap: 0.65rem;
      border-radius: 0.5rem;
      margin-bottom: 0.15rem;
    }
    .nav-sidebar .nav-link .nav-icon {
      flex-shrink: 0;
      width: 1.25rem;
      text-align: center;
    }
    .card-kpi {
      background: #ffffff;
      border: 1px solid rgba(15, 23, 42, 0.08);
      border-radius: 0.75rem;
      padding: 1.25rem;
      box-shadow: 0 0 1px rgba(0, 0, 0, 0.125), 0 1px 3px rgba(0, 0, 0, 0.08);
      transition: transform 0.15s ease;
    }
    .card-kpi:hover {
      transform: translateY(-2px);
    }
  </style>
  @yield('styles')
</head>
<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">

  <div class="app-wrapper">

    <!-- TOP NAVBAR (AdminLTE Header) -->
    <nav class="app-header navbar navbar-expand bg-body border-bottom">
      <div class="container-fluid">
        <!-- Start Navbar Links -->
        <ul class="navbar-nav">
          <li class="nav-item">
            <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button" aria-label="Toggle Sidebar">
              <i class="bi bi-list fs-5"></i>
            </a>
          </li>
          <li class="nav-item d-none d-md-block">
            <a href="{{ url('/') }}" target="_blank" rel="noopener noreferrer" class="nav-link">
              <i class="bi bi-globe me-1"></i> Website Utama
            </a>
          </li>
          <li class="nav-item d-none d-md-block">
            <a href="{{ url('/user-panel') }}" class="nav-link">
              <i class="bi bi-person-circle me-1"></i> Mode Pelanggan
            </a>
          </li>
          @if(auth()->user()?->role === 'admin')
          <li class="nav-item d-none d-lg-block">
            <a href="{{ url('/invoice') }}" target="_blank" rel="noopener noreferrer" class="nav-link">
              <i class="bi bi-receipt me-1"></i> Faktur Invoice A4
            </a>
          </li>
          @endif
        </ul>

        <!-- End Navbar Links -->
        <ul class="navbar-nav ms-auto align-items-center">
          <li class="nav-item d-none d-sm-inline-block me-2">
            <span class="badge text-bg-light border px-2 py-1 fw-normal">
              <i class="bi bi-calendar3 me-1 text-primary"></i> {{ date('d M Y') }}
            </span>
          </li>

          <!-- Fullscreen Toggle -->
          <li class="nav-item">
            <a class="nav-link" href="#" data-lte-toggle="fullscreen" title="Layar Penuh">
              <i data-lte-icon="maximize" class="bi bi-arrows-fullscreen"></i>
              <i data-lte-icon="minimize" class="bi bi-fullscreen-exit" style="display: none;"></i>
            </a>
          </li>

          <!-- User Menu Dropdown -->
          <li class="nav-item dropdown user-menu">
            <a href="#" class="nav-link dropdown-toggle d-flex align-items-center gap-2" data-bs-toggle="dropdown">
              <span class="badge text-bg-primary rounded-circle p-2">
                <i class="bi bi-person-fill"></i>
              </span>
              <span class="d-none d-md-inline fw-semibold">{{ auth()->user()?->name ?? 'Staf Teknisi' }}</span>
            </a>
            <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end shadow">
              <li class="user-header text-bg-primary">
                <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-white text-primary fw-bold mb-2" style="width: 56px; height: 56px; font-size: 1.35rem;">
                  <i class="bi bi-person-badge-fill"></i>
                </div>
                <p>
                  {{ auth()->user()?->name ?? 'Staf Teknisi' }}
                  <small>{{ auth()->user()?->specialization ?? (auth()->user()?->role === 'admin' ? 'Workshop Admin & Manager' : 'Teknisi Workshop') }}</small>
                </p>
              </li>
              <li class="user-footer d-flex justify-content-between align-items-center">
                <a href="{{ url('/user-panel') }}" class="btn btn-default btn-flat border">
                  <i class="bi bi-person-circle me-1"></i> Pelanggan
                </a>
                <form action="{{ route('teknisi.logout') }}" method="POST" class="d-inline">
                  @csrf
                  <button type="submit" class="btn btn-outline-danger btn-flat">
                    <i class="bi bi-box-arrow-right me-1"></i> Keluar
                  </button>
                </form>
              </li>
            </ul>
          </li>
        </ul>
      </div>
    </nav>

    <!-- SIDEBAR (AdminLTE Dark Sidebar) -->
    <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
      <!-- Sidebar Brand -->
      <div class="sidebar-brand">
        <a href="{{ auth()->user()?->role === 'admin' ? route('admin.dashboard') : route('teknisi.dashboard') }}" class="brand-link text-decoration-none">
          <div class="brand-box flex-shrink-0">SC</div>
          <div class="brand-text lh-1">
            <span class="fw-bold text-white d-block">Ser<span class="text-info">Comp</span></span>
            <small class="text-secondary text-uppercase" style="font-size: 9px; letter-spacing: 0.6px;">
              {{ auth()->user()?->role === 'admin' ? 'AdminLTE Workshop' : 'Panel Teknisi' }}
            </small>
          </div>
        </a>
      </div>

      <!-- Sidebar Menu -->
      <div class="sidebar-wrapper">
        <nav class="mt-2">
          <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="menu" data-accordion="false">
            <li class="nav-header text-uppercase" style="font-size: 10px; letter-spacing: 0.6px;">
              {{ auth()->user()?->role === 'admin' ? 'Administrasi & Bisnis' : 'Operasional Teknisi' }}
            </li>

            @if(auth()->user()?->role === 'admin')
              <li class="nav-item">
                <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->is('admin') ? 'active' : '' }}">
                  <i class="nav-icon bi bi-speedometer2"></i>
                  <p>Dashboard Eksekutif</p>
                </a>
              </li>

              <li class="nav-item">
                <a href="{{ route('admin.meja-kerja') }}" class="nav-link {{ request()->is('admin/meja-kerja*') || request()->is('teknisi/meja-kerja*') ? 'active' : '' }}">
                  <i class="nav-icon bi bi-calculator"></i>
                  <p>Estimasi & Persetujuan</p>
                </a>
              </li>

              <li class="nav-item">
                <a href="{{ route('admin.servis.list') }}" class="nav-link {{ request()->is('admin/servis*') || request()->is('teknisi/servis*') ? 'active' : '' }}">
                  <i class="nav-icon bi bi-laptop"></i>
                  <p>
                    Daftar Servis Unit
                    <span class="nav-badge badge text-bg-primary">{{ \App\Models\ServiceOrder::count() }}</span>
                  </p>
                </a>
              </li>

              <li class="nav-item">
                <a href="{{ route('admin.kasir') }}" class="nav-link {{ request()->is('admin/kasir*') ? 'active' : '' }}">
                  <i class="nav-icon bi bi-receipt text-success"></i>
                  <p>
                    Kasir & Serah Terima
                    @php
                      $readyCount = \App\Models\ServiceOrder::whereIn('order_status', ['Selesai', 'Diserahkan'])->count();
                    @endphp
                    @if($readyCount > 0)
                      <span class="nav-badge badge text-bg-success">{{ $readyCount }}</span>
                    @endif
                  </p>
                </a>
              </li>

              <li class="nav-item">
                <a href="{{ route('admin.crm') }}" class="nav-link {{ request()->is('admin/crm*') ? 'active' : '' }}">
                  <i class="nav-icon bi bi-people text-info"></i>
                  <p>
                    Pelanggan & CRM
                    <span class="nav-badge badge text-bg-info">BI</span>
                  </p>
                </a>
              </li>

              <li class="nav-header text-uppercase mt-2" style="font-size: 10px; letter-spacing: 0.6px;">
                Inventori & Analitik
              </li>

              <li class="nav-item">
                <a href="{{ route('admin.sparepart.index') }}" class="nav-link {{ request()->is('admin/sparepart*') ? 'active' : '' }}">
                  <i class="nav-icon bi bi-box-seam"></i>
                  <p>Stok Suku Cadang</p>
                </a>
              </li>

              <li class="nav-item">
                <a href="{{ route('admin.bi.export') }}" class="nav-link">
                  <i class="nav-icon bi bi-file-earmark-spreadsheet text-success"></i>
                  <p>Export Dataset BI (.csv)</p>
                </a>
              </li>
            @else
              <li class="nav-item">
                <a href="{{ route('teknisi.dashboard') }}" class="nav-link {{ request()->is('teknisi') || request()->is('teknisi/dashboard') ? 'active' : '' }}">
                  <i class="nav-icon bi bi-speedometer2"></i>
                  <p>Dashboard Teknisi</p>
                </a>
              </li>

              <li class="nav-item">
                <a href="{{ route('admin.workbench') }}" class="nav-link {{ request()->is('teknisi/meja-kerja*') ? 'active' : '' }}">
                  <i class="nav-icon bi bi-wrench-adjustable"></i>
                  <p>Meja Kerja Diagnosa</p>
                </a>
              </li>

              <li class="nav-item">
                <a href="{{ route('admin.servis') }}" class="nav-link {{ request()->is('teknisi/servis*') ? 'active' : '' }}">
                  <i class="nav-icon bi bi-laptop"></i>
                  <p>
                    Antrean Servis Unit
                    <span class="nav-badge badge text-bg-primary">{{ \App\Models\ServiceOrder::count() }}</span>
                  </p>
                </a>
              </li>

              <li class="nav-header text-uppercase mt-2" style="font-size: 10px; letter-spacing: 0.6px;">
                Operasional Workshop
              </li>

              <li class="nav-item">
                <a href="{{ route('admin.sparepart') }}" class="nav-link {{ request()->is('teknisi/sparepart*') ? 'active' : '' }}">
                  <i class="nav-icon bi bi-box-seam"></i>
                  <p>Cek Stok Suku Cadang</p>
                </a>
              </li>
            @endif

            <li class="nav-header text-uppercase mt-2" style="font-size: 10px; letter-spacing: 0.6px;">
              Tautan Eksternal
            </li>

            @if(auth()->user()?->role === 'admin')
            <li class="nav-item">
              <a href="{{ url('/invoice') }}" target="_blank" rel="noopener noreferrer" class="nav-link">
                <i class="nav-icon bi bi-printer"></i>
                <p>Faktur Invoice A4</p>
              </a>
            </li>
            @endif

            <li class="nav-item">
              <a href="{{ url('/') }}" target="_blank" rel="noopener noreferrer" class="nav-link">
                <i class="nav-icon bi bi-globe"></i>
                <p>Lihat Website Utama</p>
              </a>
            </li>

            <li class="nav-item mt-3 px-2">
              <form action="{{ route('teknisi.logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-outline-danger btn-sm w-100 fw-semibold">
                  <i class="bi bi-box-arrow-right me-1"></i> Keluar Sistem
                </button>
              </form>
            </li>
          </ul>
        </nav>
      </div>
    </aside>

    <!-- MAIN CONTENT WRAPPER -->
    <main class="app-main">
      <!-- Content Header (Page Header) -->
      <div class="app-content-header">
        <div class="container-fluid">
          <div class="row align-items-center gy-2">
            <div class="col-md-7">
              <h3 class="mb-0 fw-bold">@yield('page-title', 'Dashboard')</h3>
              <p class="text-muted small mb-0">@yield('page-subtitle', 'Sistem Manajemen Operasional Servis Laptop & PC Desktop.')</p>
            </div>
            <div class="col-md-5 d-flex flex-wrap justify-content-md-end align-items-center gap-2">
              @yield('page-actions')
            </div>
          </div>
        </div>
      </div>

      <!-- Main Content -->
      <div class="app-content">
        <div class="container-fluid">
          <!-- Flash Messages -->
          @if(session('success'))
          <div class="alert alert-success alert-dismissible fade show shadow-sm mb-3" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>
          @endif

          @if(session('info'))
          <div class="alert alert-info alert-dismissible fade show shadow-sm mb-3" role="alert">
            <i class="bi bi-info-circle-fill me-2"></i> {{ session('info') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>
          @endif

          @if(session('error'))
          <div class="alert alert-danger alert-dismissible fade show shadow-sm mb-3" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>
          @endif

          @yield('content')
        </div>
      </div>
    </main>

    <!-- FOOTER -->
    <footer class="app-footer small text-muted">
      <div class="float-end d-none d-sm-inline">SerComp Workshop v2.0 &middot; AdminLTE 4</div>
      <strong>Copyright &copy; {{ date('Y') }} SerComp Digital Business.</strong> All rights reserved.
    </footer>

  </div>

  <!-- OverlayScrollbars -->
  <script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.10.1/browser/overlayscrollbars.browser.es6.min.js"></script>
  <!-- Bootstrap 5.3 JS Bundle (includes Popper) -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <!-- AdminLTE 4 JS -->
  <script src="https://cdn.jsdelivr.net/npm/admin-lte@4.0.0-beta3/dist/js/adminlte.min.js"></script>

  <script>
    document.addEventListener("DOMContentLoaded", function() {
      if (window.lucide) {
        lucide.createIcons();
      }
      const sidebarWrapper = document.querySelector('.sidebar-wrapper');
      if (sidebarWrapper && typeof OverlayScrollbarsGlobal?.OverlayScrollbars !== 'undefined') {
        OverlayScrollbarsGlobal.OverlayScrollbars(sidebarWrapper, {
          scrollbars: {
            theme: 'os-theme-light',
            autoHide: 'leave',
            clickScroll: true,
          },
        });
      }
    });
  </script>

  @yield('scripts')
  @stack('scripts')
</body>
</html>
