<!doctype html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <title>SerComp - Portal Pelacakan Pengguna &amp; Lembar Persetujuan</title>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col justify-between bg-slate-50 text-slate-900 antialiased">

  <!-- NAVBAR -->
  <header class="sticky top-0 z-40 border-b border-slate-200 bg-white/95 shadow-xs backdrop-blur-xs">
    <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3 sm:px-6">
      <a href="{{ url('/') }}" class="flex items-center gap-2.5">
        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-brand-500 font-mono text-sm font-extrabold text-white shadow-sm">SC</div>
        <div>
          <span class="block text-lg font-extrabold tracking-tight text-slate-900">Ser<span class="text-brand-500">Comp</span></span>
          <span class="block text-[9px] font-bold tracking-wider text-slate-400 uppercase">Portal Pelacakan Pelanggan</span>
        </div>
      </a>

      <div class="flex items-center gap-2">
        <form action="{{ url('/user-panel') }}" method="GET" class="hidden items-center gap-1.5 sm:flex">
          <input
            type="text"
            name="ticket"
            value="{{ request('ticket', $ticket?->ticket_no) }}"
            placeholder="Cari resi tiket..."
            required
            class="h-9 w-44 rounded-xl border border-slate-200 bg-slate-50 px-3 font-mono text-xs text-slate-800 focus:border-brand-500 focus:bg-white focus:outline-hidden"
          />
          <button type="submit" class="h-9 rounded-xl border border-brand-500 px-3 text-xs font-semibold text-brand-600 transition hover:bg-brand-50">
            Lacak
          </button>
        </form>
        <a href="{{ url('/') }}" class="rounded-xl border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-50">Beranda</a>
        <a href="{{ url('/demo') }}" class="hidden rounded-xl border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-50 sm:inline-flex">Demo Alur</a>
        <a href="{{ url('/booking') }}" class="rounded-xl bg-brand-500 px-3.5 py-2 text-xs font-semibold text-white shadow-xs hover:bg-brand-600">+ Reservasi</a>
      </div>
    </div>
  </header>

  <!-- MAIN -->
  <main class="mx-auto w-full max-w-7xl flex-1 px-4 py-6 sm:px-6">
    <!-- Mobile Search & Quick Jump Pills -->
    <div class="mb-4 space-y-3">
      <form action="{{ url('/user-panel') }}" method="GET" class="flex items-center gap-2 sm:hidden">
        <label for="mobileTicketSearch" class="sr-only">Cari nomor resi tiket</label>
        <input
          id="mobileTicketSearch"
          type="text"
          name="ticket"
          value="{{ request('ticket', $ticket?->ticket_no) }}"
          placeholder="Cari nomor resi tiket (cth: SC-2026-9042)"
          required
          class="h-10 w-full rounded-xl border border-slate-200 bg-white px-3.5 font-mono text-xs text-slate-800 shadow-theme-xs focus:border-brand-500 focus:outline-hidden"
        />
        <button type="submit" class="h-10 shrink-0 rounded-xl bg-brand-500 px-4 text-xs font-semibold text-white shadow-xs transition hover:bg-brand-600">
          Lacak
        </button>
      </form>

      <div class="no-scrollbar flex items-center gap-2 overflow-x-auto pb-1 text-xs">
        <a href="#tahapanSection" class="shrink-0 rounded-lg border border-slate-200 bg-white px-3 py-1.5 font-semibold text-slate-600 transition hover:border-brand-200 hover:bg-brand-50 hover:text-brand-600">Tahapan Servis</a>
        <a href="#approvalSection" class="shrink-0 rounded-lg border border-slate-200 bg-white px-3 py-1.5 font-semibold text-slate-600 transition hover:border-brand-200 hover:bg-brand-50 hover:text-brand-600">Diagnosa &amp; Biaya</a>
        <a href="#paymentHistoryCard" class="shrink-0 rounded-lg border border-slate-200 bg-white px-3 py-1.5 font-semibold text-slate-600 transition hover:border-brand-200 hover:bg-brand-50 hover:text-brand-600">Riwayat Pembayaran</a>
        <a href="#warrantyCard" class="shrink-0 rounded-lg border border-slate-200 bg-white px-3 py-1.5 font-semibold text-slate-600 transition hover:border-brand-200 hover:bg-brand-50 hover:text-brand-600">e-Warranty 90 Hari</a>
      </div>
    </div>

    @if(session('success'))
      <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs font-medium text-emerald-800">{{ session('success') }}</div>
    @endif
    @if(session('info'))
      <div class="mb-4 rounded-xl border border-cyan-200 bg-cyan-50 px-4 py-3 text-xs font-medium text-cyan-800">{{ session('info') }}</div>
    @endif
    @if(isset($errors) && $errors->any())
      <div class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-xs font-medium text-red-700">{{ $errors->first() }}</div>
    @endif

    <!-- 1. HEADER STATUS TIKET -->
    <div class="mb-5 rounded-2xl border border-slate-200 bg-white p-5 shadow-theme-xs">
      <div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-center">
        <div>
          <div class="mb-1.5 flex flex-wrap items-center gap-2">
            <span class="text-[11px] font-bold tracking-wider text-slate-400 uppercase">Nomor Tiket:</span>
            <span id="displayTicketNo" class="font-mono text-2xl font-extrabold text-brand-600">-</span>
            <button type="button" onclick="copyCurrentTicket()" class="rounded-lg border border-slate-200 px-2.5 py-1 text-[11px] font-semibold text-slate-600 hover:bg-slate-50">
              <span id="textCopyUserPanel">Salin</span>
            </button>
            <span id="badgeStatus" class="rounded-full bg-amber-100 px-3 py-1 text-xs font-bold text-amber-800">
              -
            </span>
          </div>
          <div class="flex flex-wrap items-center gap-2 text-xs text-slate-500">
            <span>Perangkat: <strong id="displayDevice" class="text-slate-900">-</strong></span>
            <span>&bull;</span>
            <span>Pelanggan: <strong id="displayCustomer" class="text-slate-900">-</strong></span>
          </div>
        </div>

        <div id="slaAlertBox" class="flex items-center gap-3 rounded-xl border border-slate-200 bg-slate-50 p-3.5 lg:min-w-[330px]">
          <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-amber-100 text-amber-600">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
          </div>
          <div>
            <span class="block text-xs font-bold text-slate-800" id="slaTitle">SLA Auto-Close (Pasca-Terima Unit)</span>
            <div id="slaCountdown" class="font-mono text-sm font-bold text-slate-600">Menunggu Unit Diserahkan</div>
            <span class="block text-[11px] text-slate-400">Masa toleransi uji 24 jam sebelum tiket resmi diselesaikan</span>
          </div>
        </div>
      </div>
    </div>

    <!-- 2. STEPPER PROGRESS 7 TAHAP -->
    <div id="tahapanSection" class="scroll-mt-20 mb-5 overflow-x-auto rounded-2xl border border-slate-200 bg-white p-5 shadow-theme-xs">
      <div class="mb-4 flex items-center justify-between">
        <h6 class="text-[11px] font-bold tracking-wider text-slate-500 uppercase">Pelacakan Tahapan Servis Real-Time</h6>
        <span class="rounded-full border border-slate-200 bg-slate-50 px-2.5 py-0.5 font-mono text-[10px] font-bold text-slate-500">7 SIKLUS WORKSHOP</span>
      </div>
      <div class="flex min-w-[740px] items-start justify-between text-center">
        @php
          $steps = [
            1 => ['1. Booking', 'Kronologi & Foto'],
            2 => ['2. Workshop', 'Cek Fisik'],
            3 => ['3. Approval', 'Biaya Terkunci'],
            4 => ['4. Bayar QRIS', 'Lunas / DP'],
            5 => ['5. Reparasi', 'Troubleshoot'],
            6 => ['6. Selesai', 'Running Test'],
            7 => ['7. Garansi', 'SLA 24h & Warranty'],
          ];
        @endphp
        @foreach($steps as $num => $meta)
          <div class="w-24 shrink-0">
            <div id="step{{ $num }}Node" class="mx-auto flex h-9 w-9 items-center justify-center rounded-full bg-slate-200 text-xs font-bold text-slate-500 transition">{{ $num }}</div>
            <div class="mt-2 text-xs font-bold text-slate-700">{{ $meta[0] }}</div>
            <span class="text-[10px] text-slate-400">{{ $meta[1] }}</span>
          </div>
          @if($num < 7)
            <div id="line{{ $num }}" class="mt-4 h-0.5 flex-1 bg-slate-200"></div>
          @endif
        @endforeach
      </div>
    </div>

    <!-- BANNER SERAH TERIMA -->
    <div id="handoverNotice" class="mb-5 hidden rounded-2xl border border-emerald-300 bg-emerald-50 p-5">
      <div class="flex flex-col justify-between gap-4 md:flex-row md:items-center">
        <div>
          <h6 class="text-sm font-bold text-emerald-900">Unit Telah Diserahkan Oleh Kurir &amp; Diterima!</h6>
          <p class="mt-1 text-xs text-emerald-800">
            Kurir: <strong id="handoverCourierText">Kurir SerComp</strong> &bull;
            Penerima: <strong id="handoverReceiverText">Pelanggan</strong> &bull;
            Sisa waktu uji SLA: <strong id="handoverTimerText" class="font-mono">23:59:59</strong>
          </p>
        </div>
        <button type="button" onclick="confirmCloseTicket()" class="shrink-0 rounded-xl bg-emerald-600 px-4 py-2.5 text-xs font-bold text-white shadow-xs hover:bg-emerald-700">
          Konfirmasi Terima &amp; Aktifkan e-Warranty
        </button>
      </div>
      <div id="handoverSignatureCard" class="mt-3 hidden items-center justify-between rounded-xl border border-emerald-200 bg-white p-3">
        <span class="text-[11px] font-bold text-slate-500 uppercase">Tanda Tangan Digital Penerima:</span>
        <img id="handoverSignatureImg" src="" alt="Tanda Tangan" class="max-h-16 rounded border border-slate-200 p-1" />
      </div>
    </div>

    <!-- 3. LEMBAR PERSETUJUAN -->
    <div id="approvalSection" class="mb-5 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-theme-xs">
      <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-6 py-4">
        <div>
          <h5 class="text-base font-bold text-slate-900">Lembar Persetujuan Kerusakan &amp; Estimasi Biaya</h5>
          <p class="text-xs text-slate-500">Biaya wajib disetujui di muka sebelum unit dibongkar teknisi</p>
        </div>
        <span class="rounded-full bg-brand-50 px-3 py-1 font-mono text-[11px] font-bold text-brand-600">ZERO HIDDEN COST</span>
      </div>

      <div class="p-6">
        <div class="mb-4 grid grid-cols-1 gap-4 md:grid-cols-2">
          <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
            <span class="mb-2 block text-[11px] font-bold tracking-wider text-slate-500 uppercase">Kronologi Keluhan Konsumen</span>
            <p id="displayChronology" class="rounded-lg border border-slate-200 bg-white p-3 text-xs text-slate-700">-</p>
            <div class="mt-2 flex justify-between text-xs text-slate-500">
              <span>Metode Penyerahan:</span>
              <strong id="displayDelivery" class="text-slate-900">-</strong>
            </div>
          </div>

          <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
            <span class="mb-2 block text-[11px] font-bold tracking-wider text-brand-600 uppercase">Hasil Diagnosa Meja Kerja</span>
            <p id="displayDiagnosis" class="rounded-lg border border-slate-200 bg-white p-3 text-xs font-medium text-slate-800">-</p>
            <div class="mt-2 flex justify-between text-xs text-slate-500">
              <span>Teknisi Pemeriksa:</span>
              <strong id="displayTechnician" class="text-slate-900">-</strong>
            </div>
          </div>
        </div>

        <div class="mb-5 rounded-xl border border-slate-200 bg-slate-50 p-4">
          <span class="mb-2 block text-[11px] font-bold tracking-wider text-emerald-700 uppercase">Rencana Tindakan Perbaikan</span>
          <p id="displayActionPlan" class="rounded-lg border border-slate-200 bg-white p-3 text-xs font-semibold text-slate-800">-</p>
        </div>

        <!-- Cost Breakdown -->
        <h6 class="mb-2 text-[11px] font-bold tracking-wider text-slate-500 uppercase">Rincian Estimasi Biaya Terkunci</h6>
        <div class="mb-5 overflow-x-auto rounded-xl border border-slate-200">
          <table class="w-full text-left text-xs">
            <thead class="bg-slate-50 text-[11px] font-bold text-slate-500 uppercase">
              <tr>
                <th class="px-4 py-3">Komponen Layanan / Pekerjaan</th>
                <th class="px-4 py-3">Kategori</th>
                <th class="px-4 py-3 text-right">Biaya (Rp)</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
              <tr>
                <td class="px-4 py-3 font-semibold text-slate-800">Jasa Profesional Teknisi &amp; Uji Performa</td>
                <td class="px-4 py-3 text-slate-500">Jasa Perbaikan</td>
                <td id="costLabor" class="px-4 py-3 text-right font-mono">Rp 0</td>
              </tr>
              <tr>
                <td class="px-4 py-3 font-semibold text-slate-800">Suku Cadang / Modul Komponen Baru (Garansi 90 Hari)</td>
                <td class="px-4 py-3 text-slate-500">Hardware Replacement</td>
                <td id="costParts" class="px-4 py-3 text-right font-mono">Rp 0</td>
              </tr>
              <tr id="rowCleaning">
                <td class="px-4 py-3 font-semibold text-slate-800">Add-on: Deep Cleaning &amp; Dust Removal</td>
                <td class="px-4 py-3 text-slate-500">Perawatan Tambahan</td>
                <td id="costCleaning" class="px-4 py-3 text-right font-mono">Rp 0</td>
              </tr>
              <tr id="rowRepasta">
                <td class="px-4 py-3 font-semibold text-slate-800">Add-on: Repasta Thermal Arctic MX-4</td>
                <td class="px-4 py-3 text-slate-500">Perawatan Tambahan</td>
                <td id="costRepasta" class="px-4 py-3 text-right font-mono">Rp 0</td>
              </tr>
            </tbody>
            <tfoot class="border-t-2 border-slate-200 bg-slate-50">
              <tr>
                <th colspan="2" class="px-4 py-3 text-right text-sm font-bold text-slate-800">Total Biaya Terkunci:</th>
                <th id="costTotal" class="px-4 py-3 text-right font-mono text-base font-extrabold text-brand-600">Rp 0</th>
              </tr>
            </tfoot>
          </table>
        </div>

        <!-- Spareparts Table -->
        <h6 class="mb-2 text-[11px] font-bold tracking-wider text-slate-500 uppercase">Rincian Suku Cadang yang Dipakai</h6>
        <div class="mb-5 overflow-x-auto rounded-xl border border-slate-200">
          <table class="w-full text-left text-xs">
            <thead class="bg-slate-50 text-[11px] font-bold text-slate-500 uppercase">
              <tr>
                <th class="px-4 py-3">No</th>
                <th class="px-4 py-3">Nama Suku Cadang</th>
                <th class="px-4 py-3">SKU</th>
                <th class="px-4 py-3 text-center">Qty</th>
                <th class="px-4 py-3">Garansi</th>
                <th class="px-4 py-3 text-right">Harga</th>
                <th class="px-4 py-3 text-right">Subtotal</th>
              </tr>
            </thead>
            <tbody id="sparepartsTableBody" class="divide-y divide-slate-100"></tbody>
          </table>
        </div>

        <div class="mb-4 rounded-xl border border-slate-200 bg-slate-50 p-3.5 text-xs text-slate-600">
          <strong class="block text-slate-800">Catatan Khusus Teknisi:</strong>
          <span id="displayNote">-</span>
        </div>

        <div id="negoStatusNotice" class="mb-4"></div>
        <div id="approvalActionBtns"></div>
      </div>
    </div>

    <!-- 3B. RIWAYAT PEMBAYARAN -->
    <div id="paymentHistoryCard" class="mb-5 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-theme-xs">
      <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-6 py-4">
        <div>
          <h5 class="text-base font-bold text-slate-900">Riwayat Transaksi &amp; Pembayaran</h5>
          <p class="text-xs text-slate-500">Catatan mutasi transaksi keuangan digital terverifikasi</p>
        </div>
        <span id="paymentStatusBadgeTop" class="rounded-full bg-slate-100 px-3 py-1 font-mono text-[11px] font-bold text-slate-600">BELUM DIBAYAR</span>
      </div>
      <div class="p-6">
        <div class="mb-4 overflow-x-auto rounded-xl border border-slate-200">
          <table class="w-full text-left text-xs">
            <thead class="bg-slate-50 text-[11px] font-bold text-slate-500 uppercase">
              <tr>
                <th class="px-4 py-3">No</th>
                <th class="px-4 py-3">Tanggal</th>
                <th class="px-4 py-3">Referensi</th>
                <th class="px-4 py-3">Skema</th>
                <th class="px-4 py-3">Metode</th>
                <th class="px-4 py-3 text-right">Jumlah</th>
                <th class="px-4 py-3 text-center">Status</th>
              </tr>
            </thead>
            <tbody id="paymentHistoryTableBody" class="divide-y divide-slate-100"></tbody>
          </table>
        </div>
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
          <div class="rounded-xl border border-slate-200 bg-slate-50 p-3.5">
            <span class="block text-[10px] font-bold text-slate-400 uppercase">Total Tagihan</span>
            <span id="summaryTotalCost" class="mt-1 block font-mono text-base font-bold text-slate-900">Rp 0</span>
          </div>
          <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-3.5">
            <span class="block text-[10px] font-bold text-emerald-700 uppercase">Total Dibayar</span>
            <span id="summaryTotalPaid" class="mt-1 block font-mono text-base font-bold text-emerald-700">Rp 0</span>
          </div>
          <div class="rounded-xl border border-slate-200 bg-slate-50 p-3.5">
            <span class="block text-[10px] font-bold text-slate-400 uppercase">Sisa Tagihan</span>
            <span id="summaryOutstanding" class="mt-1 block font-mono text-base font-bold text-slate-900">Rp 0</span>
            <span id="summaryOutstandingNote" class="text-[10px] text-slate-500">-</span>
          </div>
        </div>
      </div>
    </div>

    <!-- 3C. e-WARRANTY -->
    <div id="warrantyCard" class="mb-5 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-theme-xs">
      <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-6 py-4">
        <div>
          <h5 class="text-base font-bold text-slate-900">Sertifikat Perlindungan Garansi Digital (e-Warranty)</h5>
          <p class="text-xs text-slate-500">Proteksi perbaikan terenkripsi 90 hari tanpa perlu kuitansi fisik</p>
        </div>
        <span id="warrantyStatusBadge" class="rounded-full bg-brand-50 px-3 py-1 font-mono text-[11px] font-bold text-brand-600">TERJAMIN</span>
      </div>
      <div class="p-6">
        <div class="mb-4 grid grid-cols-2 gap-3 lg:grid-cols-4">
          <div class="rounded-xl border border-slate-200 bg-slate-50 p-3">
            <span class="block text-[10px] font-bold text-slate-400 uppercase">Durasi Garansi</span>
            <strong class="mt-1 block font-mono text-base text-slate-900">90 Hari</strong>
          </div>
          <div class="rounded-xl border border-slate-200 bg-slate-50 p-3">
            <span class="block text-[10px] font-bold text-slate-400 uppercase">Kode e-Warranty</span>
            <strong id="displayWarrantyCode" class="mt-1 block font-mono text-base text-brand-600">-</strong>
          </div>
          <div class="rounded-xl border border-slate-200 bg-slate-50 p-3">
            <span class="block text-[10px] font-bold text-slate-400 uppercase">Masa Berlaku</span>
            <strong id="displayWarrantyPeriod" class="mt-1 block text-xs text-slate-900">90 Hari pasca serah terima</strong>
          </div>
          <div class="rounded-xl border border-slate-200 bg-slate-50 p-3">
            <span class="block text-[10px] font-bold text-slate-400 uppercase">Masa Uji SLA</span>
            <strong class="mt-1 block text-xs text-emerald-600">24 Jam Bebas Evaluasi</strong>
          </div>
        </div>
        <div class="flex flex-col justify-between gap-3 rounded-xl border border-slate-200 bg-slate-50 p-4 md:flex-row md:items-center">
          <p class="text-xs text-slate-600">
            Klaim garansi 100% <strong>Paperless</strong>. Tunjukkan nomor resi tiket atau kode e-Warranty ini untuk penggantian part 1-to-1 dan bebas biaya jasa jika kendala yang sama berulang.
          </p>
          <a id="btnWarrantyInvoice" href="{{ url('/invoice') }}" target="_blank" class="shrink-0 rounded-xl border border-brand-500 px-3.5 py-2 text-xs font-semibold text-brand-600 hover:bg-brand-50">
            Cetak Invoice &amp; Garansi A4
          </a>
        </div>
      </div>
    </div>

    <!-- 4. DUAL EVIDENCE -->
    <div id="evidenceSection" class="mb-5 hidden overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-theme-xs">
      <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 px-6 py-4">
        <div>
          <h5 class="text-base font-bold text-slate-900">Bukti Foto Dokumentasi Purnajual</h5>
          <p class="text-xs text-slate-500">Klik foto untuk memperbesar detail pemeriksaan unit</p>
        </div>
        <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-[11px] font-bold text-emerald-700">Dual Evidence</span>
      </div>
      <div class="grid grid-cols-1 gap-4 p-6 md:grid-cols-2">
        <button type="button" onclick="openEvidenceLightbox('imgLaptopFixed', '1. Running Test Unit Menyala Normal')" class="group rounded-xl border border-slate-200 bg-slate-50 p-4 text-center transition hover:border-brand-300 hover:bg-white focus-visible:outline-2 focus-visible:outline-brand-500">
          <span class="mb-2 block text-[11px] font-bold text-slate-500 uppercase group-hover:text-brand-600">1. Running Test Unit Menyala Normal</span>
          <img id="imgLaptopFixed" src="" class="mx-auto hidden max-h-52 rounded-lg border border-slate-200 object-cover" alt="Running Test">
          <p id="emptyLaptopFixed" class="py-8 text-xs text-slate-400">Belum ada foto running test dari teknisi.</p>
          <span id="zoomLaptopFixed" class="mt-2 hidden text-[11px] font-semibold text-brand-600">Perbesar foto</span>
        </button>
        <button type="button" onclick="openEvidenceLightbox('imgPartOld', '2. Suku Cadang Lama Yang Diganti')" class="group rounded-xl border border-slate-200 bg-slate-50 p-4 text-center transition hover:border-brand-300 hover:bg-white focus-visible:outline-2 focus-visible:outline-brand-500">
          <span class="mb-2 block text-[11px] font-bold text-slate-500 uppercase group-hover:text-brand-600">2. Suku Cadang Lama Yang Diganti</span>
          <img id="imgPartOld" src="" class="mx-auto hidden max-h-52 rounded-lg border border-slate-200 object-cover" alt="Part Lama">
          <p id="emptyPartOld" class="py-8 text-xs text-slate-400">Belum ada foto suku cadang lama dari teknisi.</p>
          <span id="zoomPartOld" class="mt-2 hidden text-[11px] font-semibold text-brand-600">Perbesar foto</span>
        </button>
      </div>
    </div>

    <!-- 5. INVOICE ACCESS -->
    <div id="invoiceAccessCard" class="hidden flex-col justify-between gap-4 rounded-2xl border border-slate-200 bg-white p-6 shadow-theme-xs md:flex-row md:items-center">
      <div>
        <h5 class="text-base font-bold text-slate-900">Faktur Invoice Resmi Telah Diterbitkan</h5>
        <p class="text-xs text-slate-500">Nomor Invoice: <strong id="invAccessNo" class="font-mono text-brand-600">-</strong></p>
      </div>
      <div class="flex flex-wrap gap-2">
        <a id="btnOpenInvoice" href="{{ url('/invoice') }}" target="_blank" class="rounded-xl bg-brand-500 px-4 py-2 text-xs font-semibold text-white hover:bg-brand-600">Buka &amp; Cetak Invoice A4</a>
        <a id="btnOpenTransactionHistory" href="{{ url('/riwayat-transaksi') }}" target="_blank" class="rounded-xl border border-slate-200 px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">Riwayat Transaksi</a>
      </div>
    </div>
  </main>

  <!-- MODAL QRIS -->
  <div id="qrisModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 p-4 backdrop-blur-xs">
    <div class="w-full max-w-sm rounded-2xl bg-white p-6 text-center shadow-theme-lg">
      <div class="mb-2 flex justify-end">
        <button type="button" onclick="closeModal('qrisModal')" class="text-slate-400 hover:text-slate-600">&times;</button>
      </div>
      <span class="inline-block rounded-full bg-red-50 px-2.5 py-0.5 text-[11px] font-bold text-red-600">QRIS Dinamis Otomatis</span>
      <h5 class="mt-2 text-lg font-bold text-slate-900">Pilih Skema Bayar</h5>
      <p class="mb-4 text-xs text-slate-500">BCA, Mandiri, GoPay, OVO, Dana, ShopeePay</p>

      <div class="mb-4 grid grid-cols-2 gap-2 text-xs">
        <button type="button" id="btnModeDp" onclick="togglePaymentMode('dp')" class="rounded-xl border border-slate-200 py-2 font-semibold text-slate-700 hover:bg-slate-50">DP (50%)</button>
        <button type="button" id="btnModeFull" onclick="togglePaymentMode('full')" class="rounded-xl bg-brand-500 py-2 font-semibold text-white">Lunas (100%)</button>
      </div>

      <div class="mx-auto mb-4 inline-block rounded-xl border border-slate-200 bg-slate-50 p-3">
        <svg class="h-36 w-36 text-slate-900" viewBox="0 0 100 100" fill="currentColor">
          <path d="M0,0 h30 v30 h-30 z M5,5 v20 h20 v-20 z M10,10 h10 v10 h-10 z" />
          <path d="M70,0 h30 v30 h-30 z M75,5 v20 h20 v-20 z M80,10 h10 v10 h-10 z" />
          <path d="M0,70 h30 v30 h-30 z M5,75 v20 h20 v-20 z M10,80 h10 v10 h-10 z" />
          <rect x="35" y="5" width="8" height="8" /><rect x="50" y="10" width="12" height="6" />
          <rect x="38" y="22" width="20" height="8" /><rect x="10" y="38" width="15" height="15" />
          <rect x="35" y="38" width="8" height="24" /><rect x="52" y="38" width="16" height="8" />
          <rect x="75" y="38" width="20" height="12" /><rect x="52" y="52" width="22" height="12" />
          <rect x="78" y="55" width="15" height="15" /><rect x="38" y="70" width="12" height="20" />
          <rect x="56" y="70" width="18" height="8" /><rect x="56" y="82" width="35" height="10" />
        </svg>
      </div>

      <div class="mb-4 rounded-xl border border-brand-200 bg-brand-50 p-3 text-left text-xs">
        <div class="flex justify-between">
          <span id="labelQrisType" class="text-slate-600">Nominal Ditagihkan:</span>
          <strong id="modalQrisAmount" class="font-mono text-sm text-brand-600">Rp 0</strong>
        </div>
        <div class="mt-1 flex justify-between text-slate-500">
          <span>Sisa Tagihan Nanti:</span>
          <span id="modalQrisOutstanding" class="font-mono">Rp 0</span>
        </div>
      </div>

      <button type="button" onclick="simulatePaymentSuccess()" class="w-full rounded-xl bg-emerald-600 py-2.5 text-xs font-bold text-white hover:bg-emerald-700">
        <span id="btnPayQrisText">Simulasikan Bayar via QRIS</span>
      </button>
    </div>
  </div>

  <!-- MODAL VERIFY PIN -->
  <div id="modalVerifyOwner" class="fixed inset-0 z-[60] hidden items-center justify-center bg-slate-900/60 p-4 backdrop-blur-xs">
    <div class="w-full max-w-sm rounded-2xl bg-white p-6 text-center shadow-theme-lg">
      <div class="mb-2 flex justify-end">
        <button type="button" onclick="closeModal('modalVerifyOwner')" class="text-slate-400 hover:text-slate-600">&times;</button>
      </div>
      <h5 class="text-lg font-bold text-slate-900">Verifikasi Kode PIN</h5>
      <p class="mt-1 mb-4 text-xs text-slate-500">Masukkan <strong>4 Karakter PIN Keamanan</strong> tiket Anda:</p>
      <div id="verifyAlertError" class="mb-3 hidden rounded-lg bg-red-50 p-2 text-xs text-red-700"></div>
      <input type="text" id="inputVerifyPin" maxlength="8" placeholder="K#7X" onkeydown="if(event.key==='Enter') submitVerificationPin()" class="mb-2 h-12 w-full rounded-xl border-2 border-slate-300 text-center font-mono text-2xl font-bold tracking-widest uppercase focus:border-brand-500 focus:outline-hidden" />
      <span class="mb-4 block text-[11px] text-slate-400">*Atau 4 digit akhir WhatsApp: <strong id="verifyPhoneHint" class="font-mono text-brand-600">08**-****-****</strong></span>
      <button type="button" onclick="submitVerificationPin()" class="w-full rounded-xl bg-brand-500 py-2.5 text-xs font-bold text-white hover:bg-brand-600">
        Verifikasi &amp; Lanjutkan
      </button>
    </div>
  </div>

  <!-- MODAL NEGO -->
  <div id="modalNego" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 p-4 backdrop-blur-xs">
    <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-theme-lg">
      <div class="mb-3 flex items-center justify-between border-b border-slate-100 pb-3">
        <h5 class="text-base font-bold text-slate-900">Ajukan Negosiasi Biaya Servis</h5>
        <button type="button" onclick="closeModal('modalNego')" class="text-slate-400 hover:text-slate-600">&times;</button>
      </div>
      <div class="space-y-4 text-xs">
        <div class="flex items-center justify-between rounded-xl border border-slate-200 bg-slate-50 p-3">
          <span class="text-slate-600">Total Estimasi Saat Ini:</span>
          <strong id="modalNegoCurrentTotal" class="font-mono text-sm text-brand-600">Rp 0</strong>
        </div>
        <div>
          <label class="mb-1 block font-semibold text-slate-600 uppercase">Budget / Penawaran Anda (Rp)</label>
          <input type="number" id="inputNegoBudget" placeholder="Cth: 350000" class="h-10 w-full rounded-xl border border-slate-300 px-3" />
        </div>
        <div>
          <label class="mb-1 block font-semibold text-slate-600 uppercase">Alasan / Catatan Negosiasi</label>
          <textarea id="inputNegoNotes" rows="3" placeholder="Cth: Bisakah diskon jasa atau opsi part lain?" class="w-full rounded-xl border border-slate-300 p-3"></textarea>
        </div>
        <div class="space-y-2">
          <button type="button" onclick="submitNegotiation()" class="w-full rounded-xl bg-brand-500 py-2.5 font-bold text-white hover:bg-brand-600">Kirim Permintaan Nego ke Admin</button>
          <a id="btnNegoWaChat" href="#" target="_blank" class="block w-full rounded-xl border border-emerald-300 py-2.5 text-center font-bold text-emerald-700 hover:bg-emerald-50">Diskusi Nego via WhatsApp CS</a>
        </div>
      </div>
    </div>
  </div>

  <footer class="border-t border-slate-200 bg-white py-4 text-center text-xs text-slate-500">
    SerComp Service Computer &bull; Portal Pelacakan Pengguna Terbuka
  </footer>

  <script>
    let currentOrder = null;
    let isOwnerVerified = @json($isVerified ?? false);
    let pendingActionCallback = null;

    function openModal(id) {
      const el = document.getElementById(id);
      if (el) { el.classList.remove('hidden'); el.classList.add('flex'); }
    }
    function closeModal(id) {
      const el = document.getElementById(id);
      if (el) { el.classList.add('hidden'); el.classList.remove('flex'); }
    }

    function executeWithSecurityCheck(callback) {
      if (isOwnerVerified) { callback(''); return; }
      pendingActionCallback = callback;
      document.getElementById('verifyPhoneHint').innerText = currentOrder.customerPhoneMasked || '08**-****-****';
      document.getElementById('verifyAlertError').classList.add('hidden');
      document.getElementById('inputVerifyPin').value = '';
      openModal('modalVerifyOwner');
    }

    function submitVerificationPin() {
      const pin = document.getElementById('inputVerifyPin').value.trim();
      if (!pin || pin.length < 4) {
        const err = document.getElementById('verifyAlertError');
        err.innerText = "Masukkan 4 kode PIN keamanan tiket.";
        err.classList.remove('hidden');
        return;
      }
      if (pendingActionCallback) pendingActionCallback(pin);
    }

    function loadOrder() {
      const serverTicket = @json($ticket ?? null);
      if (!serverTicket) {
        document.getElementById('displayTicketNo').innerText = "Belum Ada Tiket";
        document.getElementById('badgeStatus').innerText = "Menunggu Input Nomor Tiket";
        ['tahapanSection', 'paymentHistoryCard', 'warrantyCard', 'evidenceSection', 'invoiceAccessCard'].forEach((id) => {
          document.getElementById(id)?.classList.add('hidden');
        });
        document.getElementById('approvalSection').innerHTML = `
          <div class="p-10 text-center">
            <h5 class="text-base font-bold text-slate-900">Belum Ada Tiket yang Dilacak</h5>
            <p class="mt-1 mb-4 text-xs text-slate-500">Masukkan nomor resi tiket servis Anda atau buat reservasi baru.</p>
            <form action="{{ url('/user-panel') }}" method="GET" class="mx-auto mb-3 flex max-w-md gap-2">
              <input type="text" name="ticket" placeholder="Masukkan nomor resi tiket" required class="h-10 flex-1 rounded-xl border border-slate-300 px-3 font-mono text-xs" />
              <button type="submit" class="rounded-xl bg-brand-500 px-4 text-xs font-bold text-white">Lacak Tiket</button>
            </form>
            <div class="flex items-center justify-center gap-4 text-xs">
              <a href="{{ url('/booking') }}" class="font-semibold text-brand-600 hover:underline">+ Buat Reservasi Servis Baru</a>
              <a href="{{ url('/demo') }}" class="font-semibold text-slate-600 hover:underline">Buka Halaman Demo Alur</a>
            </div>
          </div>`;
        return;
      }

      currentOrder = {
        ticketNo: serverTicket.ticket_no,
        customerName: serverTicket.customer_name,
        customerPhoneMasked: serverTicket.customer_phone_masked || '08**-****-****',
        deviceType: serverTicket.device_type,
        deviceBrand: serverTicket.device_brand,
        deviceModel: serverTicket.device_model || '',
        issueChronology: serverTicket.issue_chronology,
        addonCleaning: serverTicket.cost_cleaning > 0,
        addonRepasta: serverTicket.cost_repasta > 0,
        deliveryMethod: serverTicket.delivery_method,
        step: serverTicket.status_step || serverTicket.step,
        status: serverTicket.status,
        technician: serverTicket.technician ? serverTicket.technician.name : 'Menunggu Penugasan',
        diagnosis: serverTicket.diagnosis || "Menunggu pemeriksaan fisik teknisi di meja workshop.",
        actionPlan: serverTicket.action_plan || "Akan ditentukan setelah teknisi memeriksa komponen.",
        technicianNote: serverTicket.technician_notes || "Seluruh data storage aman dan tidak disentuh sesuai SOP.",
        costLabor: serverTicket.cost_labor || 0,
        costParts: serverTicket.cost_parts || 0,
        costCleaning: serverTicket.cost_cleaning || 0,
        costRepasta: serverTicket.cost_repasta || 0,
        totalPaid: serverTicket.total_paid || 0,
        outstanding: (serverTicket.outstanding !== undefined) ? serverTicket.outstanding : null,
        paymentStatus: serverTicket.derived_payment_status || serverTicket.payment_status,
        unitHandedOver: serverTicket.unit_handed_over,
        unitHandedOverTime: serverTicket.unit_handed_over_at,
        isClosed: serverTicket.is_closed,
        invoiceNo: serverTicket.invoice_no,
        items: serverTicket.items || [],
        payments: (serverTicket.invoice && serverTicket.invoice.payments) ? serverTicket.invoice.payments : [],
        warrantyCode: (serverTicket.invoice && serverTicket.invoice.warranty) ? serverTicket.invoice.warranty.warranty_code : ('WAR-' + serverTicket.ticket_no),
        warrantyValidUntil: (serverTicket.invoice && serverTicket.invoice.warranty) ? serverTicket.invoice.warranty.expires_at : null,
        evidenceRunningPhoto: (serverTicket.diagnostic && serverTicket.diagnostic.evidence_running_test_photo) ? ('/storage/' + serverTicket.diagnostic.evidence_running_test_photo) : null,
        evidenceReplacedPhoto: (serverTicket.diagnostic && serverTicket.diagnostic.evidence_replaced_part_photo) ? ('/storage/' + serverTicket.diagnostic.evidence_replaced_part_photo) : null,
        negotiationStatus: serverTicket.negotiation_status || 'None',
        negotiationNotes: serverTicket.negotiation_notes || '',
        negotiationBudget: serverTicket.negotiation_budget || 0,
        courierName: serverTicket.courier_name || 'Kurir Workshop SerComp',
        receiverName: serverTicket.receiver_name || serverTicket.customer_name || 'Pelanggan',
        signatureData: serverTicket.signature_data || '',
        adminNotes: (serverTicket.diagnostic && serverTicket.diagnostic.admin_notes) ? serverTicket.diagnostic.admin_notes : ''
      };
      renderUI();
    }

    function renderUI() {
      document.getElementById('displayTicketNo').innerText = currentOrder.ticketNo;
      document.getElementById('displayDevice').innerText = `${currentOrder.deviceType} ${currentOrder.deviceBrand} ${currentOrder.deviceModel}`;
      document.getElementById('displayCustomer').innerText = currentOrder.customerName;
      document.getElementById('displayChronology').innerText = currentOrder.issueChronology;
      document.getElementById('displayDelivery').innerText = currentOrder.deliveryMethod;
      document.getElementById('displayTechnician').innerText = currentOrder.technician;
      document.getElementById('displayDiagnosis').innerText = currentOrder.diagnosis;
      document.getElementById('displayActionPlan').innerText = currentOrder.actionPlan;
      document.getElementById('displayNote').innerText = currentOrder.technicianNote;

      document.getElementById('costLabor').innerText = currentOrder.costLabor > 0 ? ("Rp " + Number(currentOrder.costLabor).toLocaleString('id-ID')) : "Menunggu Cek Fisik";
      document.getElementById('costParts').innerText = currentOrder.costParts > 0 ? ("Rp " + Number(currentOrder.costParts).toLocaleString('id-ID')) : "Menunggu Cek Fisik";
      document.getElementById('rowCleaning').style.display = currentOrder.addonCleaning ? '' : 'none';
      document.getElementById('rowRepasta').style.display = currentOrder.addonRepasta ? '' : 'none';
      document.getElementById('costCleaning').innerText = "Rp " + Number(currentOrder.costCleaning || 0).toLocaleString('id-ID');
      document.getElementById('costRepasta').innerText = "Rp " + Number(currentOrder.costRepasta || 0).toLocaleString('id-ID');

      const total = Number(currentOrder.costLabor || 0) + Number(currentOrder.costParts || 0) +
                    (currentOrder.addonCleaning ? Number(currentOrder.costCleaning || 0) : 0) +
                    (currentOrder.addonRepasta ? Number(currentOrder.costRepasta || 0) : 0);
      const totalStr = "Rp " + total.toLocaleString('id-ID');
      document.getElementById('costTotal').innerText = totalStr;

      // Spareparts
      const spBody = document.getElementById('sparepartsTableBody');
      if (currentOrder.items && currentOrder.items.length > 0) {
        spBody.innerHTML = currentOrder.items.map((item, idx) => `
          <tr>
            <td class="px-4 py-3 text-slate-500">${idx + 1}</td>
            <td class="px-4 py-3 font-bold text-slate-800">${item.item_name}</td>
            <td class="px-4 py-3 font-mono text-slate-500">${item.sparepart ? item.sparepart.part_code : 'ADDON'}</td>
            <td class="px-4 py-3 text-center font-semibold">${item.quantity || 1} pcs</td>
            <td class="px-4 py-3"><span class="rounded-full bg-emerald-50 px-2 py-0.5 text-[10px] font-bold text-emerald-700">90 Hari</span></td>
            <td class="px-4 py-3 text-right font-mono">Rp ${Number(item.unit_price || 0).toLocaleString('id-ID')}</td>
            <td class="px-4 py-3 text-right font-mono font-bold">Rp ${Number(item.subtotal || item.unit_price || 0).toLocaleString('id-ID')}</td>
          </tr>`).join('');
      } else {
        spBody.innerHTML = `<tr><td colspan="7" class="px-4 py-4 text-center text-slate-400">Tidak ada penggantian suku cadang.</td></tr>`;
      }

      // Payments
      const payBody = document.getElementById('paymentHistoryTableBody');
      if (currentOrder.payments && currentOrder.payments.length > 0) {
        payBody.innerHTML = currentOrder.payments.map((p, idx) => `
          <tr>
            <td class="px-4 py-3 text-slate-500">${idx + 1}</td>
            <td class="px-4 py-3">${p.paid_at ? new Date(p.paid_at).toLocaleDateString('id-ID') : '-'}</td>
            <td class="px-4 py-3 font-mono font-semibold">${p.payment_reference}</td>
            <td class="px-4 py-3">${p.payment_type}</td>
            <td class="px-4 py-3">${p.payment_method}</td>
            <td class="px-4 py-3 text-right font-mono font-bold text-emerald-600">Rp ${Number(p.amount || 0).toLocaleString('id-ID')}</td>
            <td class="px-4 py-3 text-center"><span class="rounded-full bg-emerald-100 px-2 py-0.5 text-[10px] font-bold text-emerald-700">Settled</span></td>
          </tr>`).join('');
      } else {
        payBody.innerHTML = `<tr><td colspan="7" class="px-4 py-4 text-center text-slate-400">Belum ada riwayat transaksi pembayaran.</td></tr>`;
      }

      const totalPaid = currentOrder.totalPaid || 0;
      const outstanding = (currentOrder.outstanding !== undefined && currentOrder.outstanding !== null) ? currentOrder.outstanding : Math.max(0, total - totalPaid);
      const isPartialPaid = totalPaid > 0 && outstanding > 0;
      document.getElementById('summaryTotalCost').innerText = totalStr;
      document.getElementById('summaryTotalPaid').innerText = "Rp " + totalPaid.toLocaleString('id-ID');
      document.getElementById('summaryOutstanding').innerText = "Rp " + outstanding.toLocaleString('id-ID');
      document.getElementById('summaryOutstandingNote').innerText = outstanding === 0 ? 'Lunas tanpa sisa tagihan' : 'Sisa tagihan dilunasi saat serah terima';

      const topBadge = document.getElementById('paymentStatusBadgeTop');
      if (totalPaid > 0 && outstanding === 0) { topBadge.innerText = "SETTLED / LUNAS"; topBadge.className = "rounded-full bg-emerald-100 px-3 py-1 font-mono text-[11px] font-bold text-emerald-700"; }
      else if (totalPaid > 0) { topBadge.innerText = "DP 50% TERBAYAR"; topBadge.className = "rounded-full bg-amber-100 px-3 py-1 font-mono text-[11px] font-bold text-amber-800"; }

      document.getElementById('displayWarrantyCode').innerText = currentOrder.warrantyCode;
      document.getElementById('btnWarrantyInvoice').href = "{{ url('/invoice') }}?ticket=" + encodeURIComponent(currentOrder.ticketNo);

      // Stepper
      const step = currentOrder.step || 1;
      document.getElementById('badgeStatus').innerText = currentOrder.status;
      for (let i = 1; i <= 7; i++) {
        const node = document.getElementById(`step${i}Node`);
        if (i < step) {
          node.className = "mx-auto flex h-9 w-9 items-center justify-center rounded-full bg-emerald-500 text-xs font-bold text-white";
          node.innerHTML = "✓";
        } else if (i === step) {
          node.className = "mx-auto flex h-9 w-9 items-center justify-center rounded-full bg-brand-500 text-xs font-bold text-white ring-4 ring-brand-100";
          node.innerHTML = i;
        } else {
          node.className = "mx-auto flex h-9 w-9 items-center justify-center rounded-full bg-slate-200 text-xs font-bold text-slate-500";
          node.innerHTML = i;
        }
        const line = document.getElementById(`line${i}`);
        if (line) line.className = i < step ? "mt-4 h-0.5 flex-1 bg-emerald-500" : "mt-4 h-0.5 flex-1 bg-slate-200";
      }

      window.currentPaymentMode = 'full';
      updateQrisModalValues(total, totalPaid, outstanding);

      // Action Area
      const actionContainer = document.getElementById('approvalActionBtns');
      if (currentOrder.status === 'Dibatalkan' || step === 0) {
        actionContainer.innerHTML = `<div class="rounded-xl border border-red-200 bg-red-50 p-4 text-xs text-red-800"><strong>Servis Resmi Dibatalkan:</strong> Unit dirakit kembali tanpa biaya reparasi (Rp 0).</div>`;
      } else if (step <= 2) {
        actionContainer.innerHTML = `<div class="rounded-xl border border-cyan-200 bg-cyan-50 p-4 text-xs text-cyan-800"><strong>Tahap 1-2: Menunggu Pemeriksaan Fisik.</strong> Teknisi sedang memeriksa unit dan akan menerbitkan estimasi biaya resmi.</div>`;
      } else if (step === 3) {
        actionContainer.innerHTML = `
          <div class="flex flex-col justify-between gap-3 rounded-xl border border-slate-200 bg-slate-50 p-4 sm:flex-row sm:items-center">
            <span class="text-xs text-slate-600">Estimasi biaya resmi telah dirilis. Setujui, ajukan nego, atau batalkan.</span>
            <div class="flex flex-wrap gap-2">
              <button onclick="handleReject()" class="rounded-xl border border-red-300 px-3 py-2 text-xs font-semibold text-red-600 hover:bg-red-50">Tolak / Batalkan</button>
              <button onclick="openNegoModal()" class="rounded-xl bg-amber-500 px-3 py-2 text-xs font-bold text-white hover:bg-amber-600">Ajukan Nego</button>
              <button onclick="handleApprove()" class="rounded-xl bg-brand-500 px-4 py-2 text-xs font-bold text-white hover:bg-brand-600">Setujui &amp; Bayar</button>
            </div>
          </div>`;
      } else if (step === 4) {
        actionContainer.innerHTML = `
          <div class="flex flex-col justify-between gap-3 rounded-xl border border-slate-200 bg-slate-50 p-4 sm:flex-row sm:items-center">
            <div class="text-xs"><strong class="text-brand-600">Pembayaran DP 50% / Full:</strong> Total ${totalStr}</div>
            <button onclick="openModal('qrisModal')" class="rounded-xl bg-emerald-600 px-4 py-2.5 text-xs font-bold text-white hover:bg-emerald-700">Bayar via QRIS (DP / Full)</button>
          </div>`;
      } else if (step === 5) {
        actionContainer.innerHTML = `
          <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-xs text-emerald-800">
            <span><strong>Pembayaran Terverifikasi:</strong> Teknisi sedang melakukan reparasi hardware.</span>
            ${isPartialPaid ? `<button onclick="openModal('qrisModal')" class="rounded-lg bg-emerald-600 px-3 py-1.5 font-bold text-white">Lunasi Sisa (Rp ${outstanding.toLocaleString('id-ID')})</button>` : ''}
          </div>`;
      } else if (step >= 6) {
        actionContainer.innerHTML = `<div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-xs text-emerald-800"><strong>Unit Selesai Diperbaiki &amp; Lolos Running Test!</strong></div>`;
        document.getElementById('evidenceSection').classList.remove('hidden');
        document.getElementById('invoiceAccessCard').classList.remove('hidden');
        document.getElementById('invoiceAccessCard').classList.add('flex');
        document.getElementById('invAccessNo').innerText = currentOrder.invoiceNo || ('INV-' + currentOrder.ticketNo);
        document.getElementById('btnOpenInvoice').href = "{{ url('/invoice') }}?ticket=" + encodeURIComponent(currentOrder.ticketNo);
        document.getElementById('btnOpenTransactionHistory').href = "{{ url('/riwayat-transaksi') }}?ticket=" + encodeURIComponent(currentOrder.ticketNo);
        if (currentOrder.evidenceRunningPhoto) {
          const img = document.getElementById('imgLaptopFixed');
          img.src = currentOrder.evidenceRunningPhoto;
          img.classList.remove('hidden');
          document.getElementById('emptyLaptopFixed')?.classList.add('hidden');
          document.getElementById('zoomLaptopFixed')?.classList.remove('hidden');
        }
        if (currentOrder.evidenceReplacedPhoto) {
          const img = document.getElementById('imgPartOld');
          img.src = currentOrder.evidenceReplacedPhoto;
          img.classList.remove('hidden');
          document.getElementById('emptyPartOld')?.classList.add('hidden');
          document.getElementById('zoomPartOld')?.classList.remove('hidden');
        }
      }

      // Nego Notice
      const negoBox = document.getElementById('negoStatusNotice');
      if (currentOrder.negotiationStatus === 'Requested') {
        negoBox.innerHTML = `<div class="rounded-xl border border-amber-200 bg-amber-50 p-3 text-xs text-amber-800"><strong>Negosiasi Sedang Ditinjau Admin:</strong> Budget Rp ${(parseInt(currentOrder.negotiationBudget)||0).toLocaleString('id-ID')}</div>`;
      } else if (currentOrder.negotiationStatus === 'Approved') {
        negoBox.innerHTML = `<div class="rounded-xl border border-emerald-200 bg-emerald-50 p-3 text-xs text-emerald-800"><strong>Negosiasi Disetujui!</strong> Harga disesuaikan menjadi ${totalStr}.</div>`;
      } else if (currentOrder.negotiationStatus === 'Rejected') {
        negoBox.innerHTML = `<div class="rounded-xl border border-slate-200 bg-slate-100 p-3 text-xs text-slate-700"><strong>Negosiasi Ditolak:</strong> ${currentOrder.adminNotes}</div>`;
      }

      if (currentOrder.unitHandedOver && !currentOrder.isClosed) {
        document.getElementById('handoverNotice').classList.remove('hidden');
        document.getElementById('handoverCourierText').innerText = currentOrder.courierName;
        document.getElementById('handoverReceiverText').innerText = currentOrder.receiverName;
        if (currentOrder.signatureData) {
          document.getElementById('handoverSignatureCard').classList.remove('hidden');
          document.getElementById('handoverSignatureCard').classList.add('flex');
          document.getElementById('handoverSignatureImg').src = currentOrder.signatureData;
        }
      }
      if (currentOrder.isClosed) {
        document.getElementById('handoverNotice').classList.add('hidden');
        document.getElementById('slaCountdown').innerText = "Tiket Selesai Permanen";
      }
    }

    function handleApprove() {
      executeWithSecurityCheck(function(pin) {
        fetch('/user-panel/' + encodeURIComponent(currentOrder.ticketNo) + '/approve', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
          body: JSON.stringify({ security_pin: pin, phone_verification: pin })
        })
        .then(res => { if (res.status === 403) throw new Error("Kode PIN 4 digit tidak cocok."); return res.json(); })
        .then(() => { isOwnerVerified = true; closeModal('modalVerifyOwner'); currentOrder.step = 4; renderUI(); openModal('qrisModal'); })
        .catch(err => {
          const el = document.getElementById('verifyAlertError');
          el.innerText = err.message; el.classList.remove('hidden');
        });
      });
    }

    function togglePaymentMode(mode) {
      window.currentPaymentMode = mode;
      document.getElementById('btnModeDp').className = mode === 'dp' ? "rounded-xl bg-brand-500 py-2 font-semibold text-white" : "rounded-xl border border-slate-200 py-2 font-semibold text-slate-700";
      document.getElementById('btnModeFull').className = mode === 'full' ? "rounded-xl bg-brand-500 py-2 font-semibold text-white" : "rounded-xl border border-slate-200 py-2 font-semibold text-slate-700";
      const total = (currentOrder.costLabor||0) + (currentOrder.costParts||0) + (currentOrder.addonCleaning?(currentOrder.costCleaning||50000):0) + (currentOrder.addonRepasta?(currentOrder.costRepasta||75000):0);
      const totalPaid = currentOrder.totalPaid || 0;
      const outstanding = (currentOrder.outstanding !== undefined && currentOrder.outstanding !== null) ? currentOrder.outstanding : Math.max(0, total - totalPaid);
      updateQrisModalValues(total, totalPaid, outstanding);
    }

    function updateQrisModalValues(total, totalPaid, outstanding) {
      const mode = window.currentPaymentMode || 'full';
      let charge = mode === 'dp' ? Math.min(Math.round(total * 0.5), outstanding) : (outstanding > 0 ? outstanding : total);
      let remain = mode === 'dp' ? Math.max(0, total - charge) : 0;
      document.getElementById('labelQrisType').innerText = mode === 'dp' ? "Nominal DP (50%):" : "Nominal Lunas:";
      document.getElementById('modalQrisAmount').innerText = "Rp " + charge.toLocaleString('id-ID');
      document.getElementById('modalQrisOutstanding').innerText = "Rp " + remain.toLocaleString('id-ID');
      document.getElementById('btnPayQrisText').innerText = `Bayar (Rp ${charge.toLocaleString('id-ID')})`;
    }

    function simulatePaymentSuccess() {
      const mode = window.currentPaymentMode || 'full';
      fetch('/user-panel/' + encodeURIComponent(currentOrder.ticketNo) + '/pay-qris', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
        body: JSON.stringify({ payment_mode: mode })
      })
      .then(res => res.json())
      .then(data => {
        closeModal('qrisModal');
        scAlert(data.message || "Pembayaran QRIS Berhasil!", { type: 'success', title: 'Pembayaran Terkonfirmasi' }).then(() => location.reload());
      })
      .catch(() => location.reload());
    }

    function handleReject() {
      scConfirm("Yakin batalkan servis? Unit dirakit kembali tanpa biaya.", {
        type: 'warning',
        title: 'Batalkan Servis?',
        confirmText: 'Ya, Batalkan'
      }).then((ok) => {
        if (!ok) return;
        executeWithSecurityCheck(function(pin) {
          fetch('/user-panel/' + encodeURIComponent(currentOrder.ticketNo) + '/reject', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
            body: JSON.stringify({ security_pin: pin, phone_verification: pin })
          })
          .then(res => { if (res.status === 403) throw new Error("Kode PIN tidak cocok."); return res.json(); })
          .then(() => location.reload())
          .catch(err => { const el = document.getElementById('verifyAlertError'); el.innerText = err.message; el.classList.remove('hidden'); });
        });
      });
    }

    function confirmCloseTicket() {
      executeWithSecurityCheck(function(pin) {
        fetch('/user-panel/' + encodeURIComponent(currentOrder.ticketNo) + '/close', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
          body: JSON.stringify({ security_pin: pin, phone_verification: pin })
        })
        .then(res => { if (res.status === 403) throw new Error("Kode PIN tidak cocok."); return res.json(); })
        .then(() => location.reload())
        .catch(err => { const el = document.getElementById('verifyAlertError'); el.innerText = err.message; el.classList.remove('hidden'); });
      });
    }

    function openNegoModal() {
      const totalText = document.getElementById('costTotal').innerText;
      document.getElementById('modalNegoCurrentTotal').innerText = totalText;
      document.getElementById('btnNegoWaChat').href = `https://wa.me/6281122334455?text=${encodeURIComponent('Halo Admin SerComp, tiket ' + currentOrder.ticketNo)}`;
      openModal('modalNego');
    }

    function submitNegotiation() {
      const notes = document.getElementById('inputNegoNotes').value.trim();
      const budget = document.getElementById('inputNegoBudget').value.trim();
      if (!notes) {
        scAlert("Harap masukkan catatan negosiasi.", { type: 'warning', title: 'Catatan Kosong' });
        return;
      }
      executeWithSecurityCheck(function(pin) {
        fetch('/user-panel/' + encodeURIComponent(currentOrder.ticketNo) + '/negotiate', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
          body: JSON.stringify({ security_pin: pin, phone_verification: pin, negotiation_notes: notes, negotiation_budget: budget || null })
        })
        .then(async res => {
          const data = await res.json().catch(() => ({}));
          if (res.status === 403) throw new Error(data.message || "Kode PIN tidak cocok.");
          if (!res.ok) throw new Error(data.message || "Gagal mengirim permintaan negosiasi.");
          return data;
        })
        .then(() => {
          closeModal('modalVerifyOwner');
          closeModal('modalNego');
          scAlert("Negosiasi dikirim ke Admin!", { type: 'success', title: 'Penawaran Terkirim' }).then(() => location.reload());
        })
        .catch(err => {
          const verifyModal = document.getElementById('modalVerifyOwner');
          if (verifyModal && !verifyModal.classList.contains('hidden')) {
            const el = document.getElementById('verifyAlertError');
            el.innerText = err.message;
            el.classList.remove('hidden');
          } else {
            scAlert(err.message, { type: 'error', title: 'Gagal Mengirim' });
          }
        });
      });
    }

    function copyCurrentTicket() {
      const text = document.getElementById('displayTicketNo')?.innerText.trim() || '';
      if (!text) return;
      const label = document.getElementById('textCopyUserPanel');
      const btn = label?.closest('button');

      const markCopied = () => {
        if (label) label.innerText = "Tersalin!";
        if (btn) btn.classList.add('border-emerald-500', 'bg-emerald-50', 'text-emerald-700');
        clearTimeout(window._copyTicketTimer);
        window._copyTicketTimer = setTimeout(() => {
          if (label) label.innerText = "Salin";
          if (btn) btn.classList.remove('border-emerald-500', 'bg-emerald-50', 'text-emerald-700');
        }, 2000);
      };

      if (navigator.clipboard && window.isSecureContext) {
        navigator.clipboard.writeText(text).then(markCopied).catch(() => fallbackCopyTicket(text, markCopied));
      } else {
        fallbackCopyTicket(text, markCopied);
      }
    }

    function fallbackCopyTicket(text, onSuccess) {
      const ta = document.createElement('textarea');
      ta.value = text;
      ta.setAttribute('readonly', '');
      ta.style.position = 'fixed';
      ta.style.left = '-9999px';
      document.body.appendChild(ta);
      ta.select();
      try {
        if (document.execCommand('copy')) onSuccess();
      } finally {
        document.body.removeChild(ta);
      }
    }

    function openEvidenceLightbox(imgId, caption) {
      const img = document.getElementById(imgId);
      const src = img?.getAttribute('src');
      if (!src || img.classList.contains('hidden')) return;
      document.getElementById('evidenceLightboxImg').src = src;
      document.getElementById('evidenceLightboxCaption').innerText = caption;
      const lb = document.getElementById('evidenceLightbox');
      lb.classList.remove('hidden');
      lb.classList.add('flex');
    }

    document.addEventListener('keydown', (e) => {
      if (e.key !== 'Escape') return;
      ['evidenceLightbox', 'qrisModal', 'modalVerifyOwner', 'modalNego'].forEach((id) => {
        const el = document.getElementById(id);
        if (el && !el.classList.contains('hidden')) {
          el.classList.add('hidden');
          el.classList.remove('flex');
        }
      });
    });

    window.onload = loadOrder;
  </script>

  <!-- EVIDENCE LIGHTBOX MODAL -->
  <div id="evidenceLightbox" onclick="if(event.target===this){this.classList.add('hidden');this.classList.remove('flex');}" class="fixed inset-0 z-[70] hidden items-center justify-center bg-slate-900/80 p-4 backdrop-blur-xs" role="dialog" aria-modal="true" aria-labelledby="evidenceLightboxCaption">
    <div class="w-full max-w-2xl overflow-hidden rounded-2xl bg-white shadow-theme-lg">
      <div class="flex items-center justify-between border-b border-slate-100 px-5 py-3.5">
        <strong id="evidenceLightboxCaption" class="text-xs font-bold text-slate-800 uppercase">Bukti Foto</strong>
        <button type="button" onclick="document.getElementById('evidenceLightbox').classList.add('hidden');document.getElementById('evidenceLightbox').classList.remove('flex');" class="rounded-lg px-2 py-1 text-lg leading-none text-slate-400 hover:bg-slate-100 hover:text-slate-700" aria-label="Tutup">&times;</button>
      </div>
      <div class="bg-slate-950 p-4 text-center">
        <img id="evidenceLightboxImg" src="" alt="Preview Bukti Foto" class="mx-auto max-h-[75vh] rounded-lg object-contain" />
      </div>
    </div>
  </div>
  @include('partials.ui-alerts')
</body>
</html>
