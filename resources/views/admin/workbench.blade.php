@extends('layouts.admin')

@section('title', 'Meja Kerja & Estimasi Biaya - SerComp')
@section('page-title', auth()->user()?->role === 'admin' ? 'Estimasi Biaya & Persetujuan Admin' : 'Meja Kerja Diagnosa Fisik Teknisi')
@section('page-subtitle', auth()->user()?->role === 'admin'
  ? 'Otoritas penetapan estimasi harga jasa & suku cadang, penugasan teknisi, resolusi tawar-menawar (nego), dan serah terima unit.'
  : 'Pemeriksaan fisik meja kerja, identifikasi kerusakan hardware, dan dokumentasi foto dual-evidence running test.')

@section('page-actions')
  <a href="{{ auth()->user()?->role === 'admin' ? portal_route('admin.servis.list') : portal_route('admin.servis') }}" class="inline-flex items-center gap-1.5 rounded-xl border border-gray-200 bg-white px-3.5 py-2 text-xs font-semibold text-gray-700 shadow-theme-xs hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300">
    &larr; Kembali ke Daftar Servis
  </a>
@endsection

@section('content')
<div x-data="{ assignModal: false, handoverModal: false }">
  @if($ticket)
    @php
      $currentStep = $ticket->step ?? 1;
      $progressPct = $currentStep === 0 ? 100 : min(100, (int) round(($currentStep / 7) * 100));
    @endphp
    <!-- 7-Step Progress Bar -->
    <div class="mb-4 rounded-2xl border border-gray-200 bg-white p-4 shadow-theme-xs dark:border-gray-800 dark:bg-gray-950">
      <div class="mb-2 flex items-center justify-between text-xs">
        <span class="font-bold text-gray-800 dark:text-white">Progres Siklus Servis (Tahap {{ $currentStep }}/7)</span>
        <span class="rounded-full px-2.5 py-0.5 text-[11px] font-bold {{ $currentStep === 0 ? 'bg-red-100 text-red-700 dark:bg-red-500/20 dark:text-red-300' : 'bg-brand-100 text-brand-700 dark:bg-brand-500/20 dark:text-brand-300' }}">
          {{ $ticket->order_status }}
        </span>
      </div>
      <div class="h-2 w-full overflow-hidden rounded-full bg-gray-100 dark:bg-gray-800">
        <div class="h-full rounded-full {{ $currentStep === 0 ? 'bg-red-500' : 'bg-brand-500' }}" style="width: {{ $progressPct }}%"></div>
      </div>
    </div>
  @endif

  @if(is_demo())
  <!-- SLA Automation Banner -->
  <div class="mb-6 flex flex-col justify-between gap-3 rounded-2xl border border-cyan-200 bg-white p-4 shadow-theme-xs sm:flex-row sm:items-center dark:border-cyan-900/40 dark:bg-gray-950">
    <div>
      <strong class="block text-xs font-bold text-gray-900 dark:text-white">Otomasi SLA 24 Jam Pasca-Penyerahan Unit</strong>
      <span class="text-xs text-gray-500 dark:text-gray-400">
        Setelah serah-terima unit ber-tandatangan kurir, masa uji 24 jam berjalan. Bila tanpa keluhan, sistem otomatis menutup tiket dan mengaktifkan e-Warranty 90 hari.
      </span>
    </div>
    <button type="button" onclick="triggerSlaTimeout()" class="shrink-0 rounded-xl border border-gray-200 bg-gray-50 px-3.5 py-2 text-xs font-semibold text-gray-700 transition hover:bg-gray-100 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300">
      Uji Timeout SLA (Auto-Close)
    </button>
  </div>

  @endif

  <!-- 2-Column Workspace -->
  <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
    <!-- Left Column (5/12) -->
    <div class="space-y-6 lg:col-span-5">
      <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-xs dark:border-gray-800 dark:bg-gray-950">
        <div class="mb-4 flex items-center justify-between border-b border-gray-100 pb-4 dark:border-gray-800">
          <div>
            <span class="block text-[10px] font-bold tracking-wider text-gray-400 uppercase">Tiket di Meja Kerja</span>
            <h2 id="tekTicketNo" class="font-mono text-xl font-extrabold text-brand-600 dark:text-brand-400">#{{ $ticket?->ticket_no ?? 'SC-2026-9042' }}</h2>
          </div>
          <span id="tekBadgeStatus" class="rounded-full bg-amber-100 px-3 py-1 text-xs font-bold text-amber-800 dark:bg-amber-500/20 dark:text-amber-300">
            {{ $ticket?->order_status ?? 'Menunggu Approval Biaya' }}
          </span>
        </div>

        <div class="mb-4 grid grid-cols-2 gap-3 text-xs">
          <div class="rounded-xl border border-gray-100 bg-gray-50 p-3 dark:border-gray-800 dark:bg-gray-900">
            <span class="block text-[10px] font-bold text-gray-400 uppercase">Perangkat</span>
            <strong id="tekDevice" class="text-gray-900 dark:text-white">{{ $ticket?->device_type }} {{ $ticket?->device_brand }} {{ $ticket?->device_model }}</strong>
          </div>
          <div class="rounded-xl border border-gray-100 bg-gray-50 p-3 dark:border-gray-800 dark:bg-gray-900">
            <span class="block text-[10px] font-bold text-gray-400 uppercase">Pemilik Unit</span>
            <strong id="tekCustomer" class="text-gray-900 dark:text-white">{{ $ticket?->customer?->name ?? 'Guest' }} ({{ $ticket?->customer?->phone ?? '-' }})</strong>
          </div>
        </div>

        <!-- Technician Assignment -->
        <div class="mb-4 rounded-xl border border-gray-100 bg-gray-50 p-3.5 text-xs dark:border-gray-800 dark:bg-gray-900">
          <div class="mb-1.5 flex items-center justify-between">
            <span class="text-[10px] font-bold text-gray-400 uppercase">Teknisi Penanggung Jawab (PJ)</span>
            @if(auth()->user()?->role === 'admin' && $ticket)
              <button type="button" @click="assignModal = true" class="rounded-md border border-brand-300 px-2 py-0.5 text-[10px] font-bold text-brand-600 hover:bg-brand-50 dark:border-brand-700 dark:text-brand-400">
                Ganti Teknisi
              </button>
            @endif
          </div>
          @if($ticket?->technician)
            <span class="inline-flex rounded-full bg-brand-100 px-2.5 py-0.5 text-[11px] font-bold text-brand-700 dark:bg-brand-500/20 dark:text-brand-300">
              {{ $ticket->technician->name }} ({{ $ticket->technician->tech_code ?? 'TEK' }})
            </span>
            <span class="ml-1 text-[11px] text-gray-500 dark:text-gray-400">{{ $ticket->technician->specialization ?? '' }}</span>
          @else
            <span class="inline-flex rounded-full bg-amber-100 px-2.5 py-0.5 text-[11px] font-bold text-amber-800 dark:bg-amber-500/20 dark:text-amber-300">Belum Di-assign Teknisi</span>
          @endif
        </div>

        <!-- Chronology -->
        <div class="mb-4 rounded-xl border border-gray-100 bg-gray-50 p-3.5 text-xs dark:border-gray-800 dark:bg-gray-900">
          <span class="mb-1 block text-[10px] font-bold text-brand-600 uppercase dark:text-brand-400">Kronologi Kerusakan Konsumen</span>
          <p id="tekChronology" class="italic text-gray-600 dark:text-gray-300">"{{ $ticket?->issue_chronology ?? 'Belum ada kronologi.' }}"</p>
        </div>

        <!-- Delivery & Add-ons -->
        <div class="mb-4 space-y-1.5 text-xs">
          <div class="flex justify-between rounded-lg border border-gray-100 bg-gray-50 px-3 py-2 dark:border-gray-800 dark:bg-gray-900">
            <span class="text-gray-500">Metode Pengantaran</span>
            <strong id="tekDelivery" class="text-gray-900 dark:text-white">{{ $ticket?->delivery_method ?? 'Diantar Sendiri' }}</strong>
          </div>
          <div class="flex justify-between rounded-lg border border-gray-100 bg-gray-50 px-3 py-2 dark:border-gray-800 dark:bg-gray-900">
            <span class="text-gray-500">Add-on Deep Cleaning</span>
            <strong id="tekAddonCleaning" class="text-brand-600 dark:text-brand-400">{{ $ticket?->addon_cleaning ? 'Ya (+Rp 50.000)' : 'Tidak' }}</strong>
          </div>
          <div class="flex justify-between rounded-lg border border-gray-100 bg-gray-50 px-3 py-2 dark:border-gray-800 dark:bg-gray-900">
            <span class="text-gray-500">Add-on Repasta Arctic</span>
            <strong id="tekAddonRepasta" class="text-brand-600 dark:text-brand-400">{{ $ticket?->addon_repasta ? 'Ya (+Rp 75.000)' : 'Tidak' }}</strong>
          </div>
        </div>

        <!-- Payment Status Box -->
        <div id="tekPaymentBox" class="mb-4 rounded-xl border border-amber-200 bg-amber-50 p-3.5 text-xs dark:border-amber-800/40 dark:bg-amber-950/30">
          <span class="mb-1 block text-[10px] font-bold text-gray-500 uppercase dark:text-gray-400">Status Pembayaran QRIS Konsumen</span>
          <div id="tekPaymentText" class="font-bold text-amber-800 dark:text-amber-300">Menunggu Pelanggan Menyetujui Biaya &amp; Bayar QRIS</div>
          <span class="mt-1 block text-[11px] text-gray-500 dark:text-gray-400">SOP Workshop: Teknisi dilarang membongkar motherboard sebelum pembayaran diverifikasi.</span>
        </div>

        <!-- WhatsApp Quick Link -->
        @php
          $custPhone = preg_replace('/[^0-9]/', '', $ticket?->customer?->phone ?? '');
          if (str_starts_with($custPhone, '0')) $custPhone = '62' . substr($custPhone, 1);
          $directWaText = rawurlencode("Halo Kak " . ($ticket?->customer?->name ?? 'Pelanggan') . ", kami dari SerComp ingin mengonfirmasi terkait servis unit " . ($ticket?->device_brand ?? '') . " (No. Tiket: " . ($ticket?->ticket_no ?? '') . ").");
        @endphp
        <a href="https://wa.me/{{ $custPhone }}?text={{ $directWaText }}" target="_blank" rel="noopener noreferrer" class="mb-4 flex w-full items-center justify-center rounded-xl border border-emerald-300 px-3 py-2 text-xs font-semibold text-emerald-700 transition hover:bg-emerald-50 dark:border-emerald-800 dark:text-emerald-400">
          Hubungi Pelanggan via WhatsApp
        </a>

        <!-- Courier Handover (Admin Only) -->
        @if(auth()->user()?->role === 'admin')
          <div class="rounded-xl border border-gray-100 bg-gray-50 p-3.5 text-xs dark:border-gray-800 dark:bg-gray-900">
            <span class="mb-2 block text-[10px] font-bold text-gray-400 uppercase">Penyerahan Unit Oleh Kurir</span>
            @if($ticket && $ticket->unit_handed_over)
              <div class="rounded-lg border border-emerald-200 bg-emerald-50 p-3 text-emerald-800 dark:border-emerald-800/40 dark:bg-emerald-950/30 dark:text-emerald-300">
                <div class="font-bold">Unit Telah Diserahkan</div>
                <div>Kurir: <strong>{{ $ticket->courier_name ?? 'Kurir Workshop' }}</strong></div>
                <div>Penerima: <strong>{{ $ticket->receiver_name ?? ($ticket->customer?->name ?? 'Pelanggan') }}</strong></div>
                <div class="text-[10px] opacity-80">Waktu: {{ $ticket->handed_over_at?->format('d M Y H:i') }}</div>
              </div>
              @if($ticket->signature_data)
                <div class="mt-2 rounded-lg border border-gray-200 bg-white p-2 text-center">
                  <span class="block text-[9px] font-bold text-gray-400 uppercase">Tanda Tangan Digital:</span>
                  <img src="{{ $ticket->signature_data }}" alt="Tanda Tangan Digital" class="mx-auto max-h-20" />
                </div>
              @endif
            @else
              <button type="button" @click="handoverModal = true" class="w-full rounded-xl border border-brand-300 bg-white px-3 py-2 font-bold text-brand-600 transition hover:bg-brand-50 dark:border-brand-700 dark:bg-gray-950 dark:text-brand-400">
                Serah Terima Kurir &amp; Tanda Tangan Konsumen
              </button>
            @endif
          </div>
        @endif
      </div>

      <!-- Audit Trail -->
      @if($ticket && $ticket->statusHistories && $ticket->statusHistories->isNotEmpty())
        <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-gray-950">
          <h3 class="mb-3 border-b border-gray-100 pb-2 text-sm font-bold text-gray-900 dark:border-gray-800 dark:text-white">Riwayat Perubahan Status</h3>
          <ul class="space-y-2.5 text-xs">
            @foreach($ticket->statusHistories->sortByDesc('changed_at') as $hist)
              <li class="border-b border-gray-100 pb-2 last:border-0 last:pb-0 dark:border-gray-800">
                <div class="flex justify-between">
                  <span class="font-bold text-gray-900 dark:text-white">{{ $hist->status_from ? "{$hist->status_from} → " : '' }}{{ $hist->status_to }}</span>
                  <span class="text-[10px] text-gray-400">{{ $hist->changed_at?->format('d M H:i') }}</span>
                </div>
                @if($hist->notes)
                  <p class="mt-0.5 text-[11px] text-gray-500 dark:text-gray-400">{{ $hist->notes }}</p>
                @endif
              </li>
            @endforeach
          </ul>
        </div>
      @endif
    </div>

    <!-- Right Column (7/12) -->
    <div class="space-y-6 lg:col-span-7">
      @if(auth()->user()?->role === 'admin')
        @if($ticket && $ticket->negotiation_status === 'Requested')
          <div class="rounded-2xl border border-amber-300 bg-amber-50 p-6 shadow-theme-xs dark:border-amber-800/50 dark:bg-amber-950/30">
            <span class="inline-flex rounded-full bg-amber-500 px-2.5 py-0.5 text-[10px] font-bold text-white">PERMINTAAN NEGO KONSUMEN</span>
            <div class="mt-3 rounded-xl border border-amber-200 bg-white p-3.5 text-xs dark:border-amber-800/40 dark:bg-gray-950">
              <div class="flex justify-between">
                <span class="text-gray-500">Tawaran Budget Pelanggan:</span>
                <strong class="font-mono text-sm text-amber-700 dark:text-amber-400">Rp {{ number_format($ticket->negotiation_budget ?? 0, 0, ',', '.') }}</strong>
              </div>
              <p class="mt-1 italic text-gray-700 dark:text-gray-300">"{{ $ticket->negotiation_notes }}"</p>
            </div>
            <form action="{{ portal_route('admin.nego.resolve', ['ticket' => $ticket->ticket_no]) }}" method="POST" class="mt-4 grid grid-cols-1 gap-3 text-xs sm:grid-cols-2">
              @csrf
              <div>
                <label class="mb-1 block font-semibold text-gray-700 dark:text-gray-300">Penyesuaian Biaya Jasa (Rp)</label>
                <input type="number" name="adjusted_labor" value="{{ $ticket->diagnostic?->labor_cost ?? 150000 }}" required class="h-9 w-full rounded-xl border border-gray-300 bg-white px-3 dark:border-gray-700 dark:bg-gray-950 dark:text-white" />
              </div>
              <div>
                <label class="mb-1 block font-semibold text-gray-700 dark:text-gray-300">Penyesuaian Suku Cadang (Rp)</label>
                <input type="number" name="adjusted_parts" value="{{ $ticket->diagnostic?->parts_cost ?? 0 }}" required class="h-9 w-full rounded-xl border border-gray-300 bg-white px-3 dark:border-gray-700 dark:bg-gray-950 dark:text-white" />
              </div>
              <div class="sm:col-span-2">
                <label class="mb-1 block font-semibold text-gray-700 dark:text-gray-300">Catatan Admin untuk Konsumen</label>
                <input type="text" name="admin_notes" placeholder="Diberikan diskon khusus..." required class="h-9 w-full rounded-xl border border-gray-300 bg-white px-3 dark:border-gray-700 dark:bg-gray-950 dark:text-white" />
              </div>
              <div class="flex flex-wrap gap-2 sm:col-span-2">
                <button type="submit" name="decision" value="approve" class="rounded-xl bg-emerald-600 px-4 py-2 font-semibold text-white hover:bg-emerald-700">Setujui Nego &amp; Update Harga</button>
                <button type="submit" name="decision" value="reject" class="rounded-xl border border-red-300 px-4 py-2 font-semibold text-red-600 hover:bg-red-50 dark:border-red-800 dark:text-red-400">Tolak Nego</button>
              </div>
            </form>
          </div>
        @elseif($ticket && $ticket->negotiation_status === 'Approved')
          <div class="rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-xs font-medium text-emerald-800 dark:border-emerald-800/40 dark:bg-emerald-950/30 dark:text-emerald-300">
            <strong>Kesepakatan Nego Disetujui:</strong> Harga telah disesuaikan dan notifikasi terkirim ke pelanggan.
          </div>
        @endif
      @endif

      <!-- Form Diagnosa & Estimasi -->
      <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-xs dark:border-gray-800 dark:bg-gray-950">
        <div class="mb-4 flex items-center justify-between border-b border-gray-100 pb-4 dark:border-gray-800">
          <div>
            <h3 class="text-base font-bold text-gray-900 dark:text-white">
              {{ auth()->user()?->role === 'admin' ? 'Estimasi Jasa & Suku Cadang (Otoritas Admin)' : 'Form Diagnosa Teknis Kerusakan' }}
            </h3>
            <p class="text-xs text-gray-500 dark:text-gray-400">
              {{ auth()->user()?->role === 'admin'
                ? 'Estimasi resmi disusun Admin pasca-cek fisik meja kerja.'
                : 'Laporkan temuan fisik dan rencana tindakan. Penentuan harga diproses Admin.' }}
            </p>
          </div>
          <span class="rounded-full bg-brand-50 px-2.5 py-1 text-[11px] font-bold text-brand-600 dark:bg-brand-500/15 dark:text-brand-400">Tahap 2 - 3</span>
        </div>

        <div class="space-y-4 text-xs">
          <div>
            <label class="mb-1 block font-semibold text-gray-600 uppercase dark:text-gray-300">Hasil Diagnosa Kerusakan Fisik</label>
            <textarea id="inputDiagnosis" rows="2" class="w-full rounded-xl border border-gray-200 bg-gray-50 p-3 text-gray-800 focus:border-brand-500 focus:bg-white focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white">{{ $ticket?->diagnostic?->physical_damage_analysis }}</textarea>
          </div>
          <div>
            <label class="mb-1 block font-semibold text-gray-600 uppercase dark:text-gray-300">Rencana Tindakan Perbaikan</label>
            <textarea id="inputActionPlan" rows="2" class="w-full rounded-xl border border-gray-200 bg-gray-50 p-3 text-gray-800 focus:border-brand-500 focus:bg-white focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white">{{ $ticket?->diagnostic?->action_plan }}</textarea>
          </div>

          @if(auth()->user()?->role === 'admin')
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
              <div>
                <label class="mb-1 block font-semibold text-gray-600 uppercase dark:text-gray-300">Estimasi Biaya Jasa (Rp)</label>
                <input type="number" id="inputLabor" value="{{ (int)($ticket?->diagnostic?->labor_cost ?? 150000) }}" class="h-10 w-full rounded-xl border border-gray-200 bg-gray-50 px-3 font-mono dark:border-gray-700 dark:bg-gray-900 dark:text-white" />
              </div>
              <div>
                <label class="mb-1 block font-semibold text-gray-600 uppercase dark:text-gray-300">Estimasi Biaya Suku Cadang (Rp)</label>
                <input type="number" id="inputParts" value="{{ (int)($ticket?->diagnostic?->parts_cost ?? 0) }}" class="h-10 w-full rounded-xl border border-gray-200 bg-gray-50 px-3 font-mono dark:border-gray-700 dark:bg-gray-900 dark:text-white" />
              </div>
            </div>
          @else
            <input type="hidden" id="inputLabor" value="{{ (int)($ticket?->diagnostic?->labor_cost ?? 0) }}">
            <input type="hidden" id="inputParts" value="{{ (int)($ticket?->diagnostic?->parts_cost ?? 0) }}">
          @endif

          <div>
            <label class="mb-1 block font-semibold text-gray-600 uppercase dark:text-gray-300">Pilih Rekomendasi Suku Cadang</label>
            <select id="selectSparepart" onchange="handleSelectPart(this)" class="h-10 w-full rounded-xl border border-gray-200 bg-gray-50 px-3 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
              <option value="">-- Tanpa Part Baru / Input Manual --</option>
              @foreach($spareparts ?? [] as $sp)
                <option value="{{ $sp->id }}" data-price="{{ $sp->unit_price }}">
                  {{ $sp->part_code }} - {{ $sp->part_name }} (Stok: {{ $sp->stock_qty }})
                  @if(auth()->user()?->role === 'admin') - Rp {{ number_format($sp->unit_price, 0, ',', '.') }} @endif
                </option>
              @endforeach
            </select>
          </div>

          @if(auth()->user()?->role === 'admin')
            <div>
              <label class="mb-1 block font-semibold text-gray-600 uppercase dark:text-gray-300">Catatan Khusus Admin</label>
              <input type="text" id="inputNote" value="{{ $ticket?->diagnostic?->admin_notes ?? 'Pemeriksaan fisik selesai. Estimasi biaya terkunci garansi 90 hari.' }}" class="h-10 w-full rounded-xl border border-gray-200 bg-gray-50 px-3 dark:border-gray-700 dark:bg-gray-900 dark:text-white" />
            </div>
          @endif

          <button type="button" onclick="saveApprovalSheet()" class="w-full rounded-xl bg-brand-500 px-4 py-3 text-xs font-bold text-white shadow-theme-xs transition hover:bg-brand-600">
            {{ auth()->user()?->role === 'admin'
              ? 'Tetapkan & Kirim Lembar Estimasi ke Pelanggan'
              : 'Simpan Hasil Pemeriksaan Fisik & Laporkan ke Admin' }}
          </button>
        </div>
      </div>

      <!-- Dual-Evidence Completion -->
      <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-xs dark:border-gray-800 dark:bg-gray-950">
        <div class="mb-4 flex items-center justify-between border-b border-gray-100 pb-4 dark:border-gray-800">
          <div>
            <h3 class="text-base font-bold text-gray-900 dark:text-white">Lampiran Bukti Selesai Servis (Dual-Evidence)</h3>
            <p class="text-xs text-gray-500 dark:text-gray-400">Wajib melampirkan foto unit menyala normal dan suku cadang lama.</p>
          </div>
          <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-[11px] font-bold text-emerald-600 dark:bg-emerald-500/15 dark:text-emerald-400">Tahap 5 - 6</span>
        </div>

        <div class="mb-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
          <div class="rounded-xl border border-gray-200 bg-gray-50 p-3 text-center dark:border-gray-800 dark:bg-gray-900">
            <span class="mb-2 block text-[10px] font-bold text-brand-600 uppercase dark:text-brand-400">Bukti 1: Unit Nyala (Running Test)</span>
            <div class="mb-2 h-32 overflow-hidden rounded-lg border border-gray-200 bg-gray-200 dark:border-gray-700">
              <img id="previewEvidenceRunning" src="https://images.unsplash.com/photo-1588872657578-7efd1f1555ed?w=600&auto=format&fit=crop&q=80" class="h-full w-full object-cover" alt="Running Test">
            </div>
            <input type="file" id="fileEvidenceRunningTest" accept="image/*" onchange="previewFile(this, 'previewEvidenceRunning')" class="w-full text-[11px] text-gray-500" />
          </div>

          <div class="rounded-xl border border-gray-200 bg-gray-50 p-3 text-center dark:border-gray-800 dark:bg-gray-900">
            <span class="mb-2 block text-[10px] font-bold text-brand-600 uppercase dark:text-brand-400">Bukti 2: Modul Suku Cadang Lama</span>
            <div class="mb-2 h-32 overflow-hidden rounded-lg border border-gray-200 bg-gray-200 dark:border-gray-700">
              <img id="previewEvidenceReplaced" src="https://images.unsplash.com/photo-1591799264318-7e6ef8ddb7ea?w=600&auto=format&fit=crop&q=80" class="h-full w-full object-cover" alt="Part Lama">
            </div>
            <input type="file" id="fileEvidenceReplacedPart" accept="image/*" onchange="previewFile(this, 'previewEvidenceReplaced')" class="w-full text-[11px] text-gray-500" />
          </div>
        </div>

        <button id="btnComplete" type="button" onclick="completeServiceOrder()" class="w-full rounded-xl bg-emerald-600 px-4 py-3 text-xs font-bold text-white shadow-theme-xs transition hover:bg-emerald-700">
          Selesaikan Servis, Lampirkan Bukti &amp; Terbitkan Invoice
        </button>
      </div>
    </div>
  </div>

  <!-- Assign Modal -->
  @if(auth()->user()?->role === 'admin' && $ticket)
    <div x-show="assignModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900/60 p-4 backdrop-blur-xs">
      <div @click.outside="assignModal = false" class="w-full max-w-md rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-lg dark:border-gray-800 dark:bg-gray-900">
        <h3 class="text-base font-bold text-gray-900 dark:text-white">Tugaskan Teknisi Penanggung Jawab</h3>
        <form action="{{ portal_route('admin.assign.technician', ['ticket' => $ticket->ticket_no]) }}" method="POST" class="mt-4 space-y-4 text-xs">
          @csrf
          <div>
            <label class="mb-1 block font-semibold text-gray-600 uppercase dark:text-gray-300">Pilih Teknisi</label>
            <select name="technician_id" required class="h-10 w-full rounded-xl border border-gray-300 bg-white px-3 dark:border-gray-700 dark:bg-gray-950 dark:text-white">
              <option value="">-- Pilih Staf Teknisi --</option>
              @foreach($technicians ?? [] as $t)
                <option value="{{ $t->id }}" {{ $ticket->technician_id === $t->id ? 'selected' : '' }}>
                  {{ $t->name }} ({{ $t->tech_code ?? 'TEK' }}) - {{ $t->specialization ?? 'Hardware' }}
                </option>
              @endforeach
            </select>
          </div>
          <div class="flex justify-end gap-2">
            <button type="button" @click="assignModal = false" class="rounded-xl border border-gray-200 px-4 py-2 font-semibold text-gray-600 dark:border-gray-700 dark:text-gray-300">Batal</button>
            <button type="submit" class="rounded-xl bg-brand-500 px-4 py-2 font-semibold text-white hover:bg-brand-600">Simpan Penugasan</button>
          </div>
        </form>
      </div>
    </div>
  @endif

  <!-- Handover Signature Modal -->
  <div x-show="handoverModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900/60 p-4 backdrop-blur-xs">
    <div @click.outside="handoverModal = false" class="w-full max-w-lg rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-lg dark:border-gray-800 dark:bg-gray-900">
      <h3 class="text-base font-bold text-gray-900 dark:text-white">Serah Terima Kurir &amp; Tanda Tangan Konsumen</h3>
      <div class="mt-4 space-y-4 text-xs">
        <div>
          <label class="mb-1 block font-semibold text-gray-600 uppercase dark:text-gray-300">Nama Kurir</label>
          <input type="text" id="inputCourierName" value="Kurir SerComp Workshop" required class="h-10 w-full rounded-xl border border-gray-300 bg-white px-3 dark:border-gray-700 dark:bg-gray-950 dark:text-white" />
        </div>
        <div>
          <label class="mb-1 block font-semibold text-gray-600 uppercase dark:text-gray-300">Nama Penerima Unit</label>
          <input type="text" id="inputReceiverName" value="{{ $ticket?->customer?->name ?? 'Pelanggan' }}" required class="h-10 w-full rounded-xl border border-gray-300 bg-white px-3 dark:border-gray-700 dark:bg-gray-950 dark:text-white" />
        </div>
        <div>
          <div class="mb-1 flex items-center justify-between">
            <label class="font-semibold text-gray-600 uppercase dark:text-gray-300">Tanda Tangan Konsumen</label>
            <button type="button" onclick="clearSignatureCanvas()" class="font-semibold text-red-600 hover:underline">Hapus / Reset</button>
          </div>
          <div class="relative rounded-xl border border-gray-300 bg-gray-50 p-1">
            <canvas id="signatureCanvas" width="450" height="150" class="w-full rounded-lg bg-white" style="touch-action: none; cursor: crosshair;"></canvas>
            <div id="sigPlaceholder" class="pointer-events-none absolute inset-0 flex items-center justify-center text-gray-400">
              Tanda tangan di sini dengan jari / mouse
            </div>
          </div>
        </div>
        <div class="flex justify-end gap-2 pt-2">
          <button type="button" @click="handoverModal = false" class="rounded-xl border border-gray-200 px-4 py-2 font-semibold text-gray-600 dark:border-gray-700 dark:text-gray-300">Batal</button>
          <button type="button" onclick="submitCourierHandover()" class="rounded-xl bg-brand-500 px-4 py-2 font-semibold text-white hover:bg-brand-600">Simpan &amp; Mulai Timer SLA 24 Jam</button>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
  let order = null;
  let serverTicketData = @json($ticket ?? null);
  let canvas, ctx, isDrawing = false, hasSigned = false;

  function initSignaturePad() {
    canvas = document.getElementById('signatureCanvas');
    if (!canvas) return;
    ctx = canvas.getContext('2d');
    ctx.strokeStyle = '#0f172a';
    ctx.lineWidth = 2.5;
    ctx.lineCap = 'round';
    ctx.lineJoin = 'round';

    function getCoords(e) {
      const rect = canvas.getBoundingClientRect();
      const clientX = e.touches ? e.touches[0].clientX : e.clientX;
      const clientY = e.touches ? e.touches[0].clientY : e.clientY;
      return {
        x: (clientX - rect.left) * (canvas.width / rect.width),
        y: (clientY - rect.top) * (canvas.height / rect.height)
      };
    }

    function startDraw(e) {
      e.preventDefault();
      isDrawing = true;
      hasSigned = true;
      document.getElementById('sigPlaceholder')?.classList.add('hidden');
      const pos = getCoords(e);
      ctx.beginPath();
      ctx.moveTo(pos.x, pos.y);
    }

    function draw(e) {
      if (!isDrawing) return;
      e.preventDefault();
      const pos = getCoords(e);
      ctx.lineTo(pos.x, pos.y);
      ctx.stroke();
    }

    function stopDraw() {
      if (isDrawing) {
        isDrawing = false;
        ctx.closePath();
      }
    }

    canvas.addEventListener('mousedown', startDraw);
    canvas.addEventListener('mousemove', draw);
    window.addEventListener('mouseup', stopDraw);
    canvas.addEventListener('touchstart', startDraw, { passive: false });
    canvas.addEventListener('touchmove', draw, { passive: false });
    window.addEventListener('touchend', stopDraw);
  }

  function clearSignatureCanvas() {
    if (!canvas || !ctx) return;
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    hasSigned = false;
    document.getElementById('sigPlaceholder')?.classList.remove('hidden');
  }

  function submitCourierHandover() {
    const courier = document.getElementById('inputCourierName').value.trim();
    const receiver = document.getElementById('inputReceiverName').value.trim();
    const sigData = hasSigned ? canvas.toDataURL('image/png') : null;
    if (!courier || !receiver) {
      scAlert("Harap lengkapi nama kurir dan nama penerima unit.", { type: 'warning', title: 'Data Belum Lengkap' });
      return;
    }

    const courierEndpoint = '{{ auth()->user()?->role === "admin" ? portal_route('admin.meja-kerja') : portal_route('admin.workbench') }}';
    fetch(courierEndpoint + '/' + encodeURIComponent(order.ticketNo) + '/handover', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
      body: JSON.stringify({ courier_name: courier, receiver_name: receiver, signature_data: sigData })
    })
    .then(res => res.json())
    .then(() => scAlert("Unit berhasil diserahterimakan!", { type: 'success', title: 'Serah Terima Selesai' }).then(() => location.reload()))
    .catch(() => scAlert("Gagal memproses serah terima unit.", { type: 'error' }));
  }

  function initTeknisi() {
    if (serverTicketData) {
      order = {
        ticketNo: serverTicketData.ticket_no,
        status: serverTicketData.order_status,
        paymentStatus: serverTicketData.invoice ? serverTicketData.invoice.payment_status : 'Unpaid'
      };
      const payBox = document.getElementById('tekPaymentBox');
      const payText = document.getElementById('tekPaymentText');
      if (order.status === 'Dibatalkan') {
        payBox.className = "mb-4 rounded-xl border border-red-200 bg-red-50 p-3.5 text-xs dark:border-red-800/40 dark:bg-red-950/30";
        payText.innerHTML = '<span class="font-bold text-red-700 dark:text-red-300">Servis Dibatalkan Konsumen</span>';
      } else if (order.paymentStatus === 'Paid') {
        payBox.className = "mb-4 rounded-xl border border-emerald-200 bg-emerald-50 p-3.5 text-xs dark:border-emerald-800/40 dark:bg-emerald-950/30";
        payText.innerHTML = '<span class="font-bold text-emerald-700 dark:text-emerald-300">Lunas QRIS - Teknisi Diizinkan Bongkar & Selesaikan Unit</span>';
      }
    }
    initSignaturePad();
  }

  function saveApprovalSheet() {
    const isAdmin = {{ auth()->user()?->role === 'admin' ? 'true' : 'false' }};
    const endpoint = isAdmin
      ? '{{ portal_route('admin.meja-kerja') }}/' + encodeURIComponent(order.ticketNo) + '/diagnosis'
      : '{{ portal_route('admin.workbench') }}/' + encodeURIComponent(order.ticketNo) + '/diagnosis';

    const payload = {
      diagnosis: document.getElementById('inputDiagnosis').value,
      action_plan: document.getElementById('inputActionPlan').value,
      sparepart_id: document.getElementById('selectSparepart')?.value || null
    };
    if (isAdmin) {
      payload.cost_labor = parseInt(document.getElementById('inputLabor')?.value) || 0;
      payload.cost_parts = parseInt(document.getElementById('inputParts')?.value) || 0;
      payload.admin_notes = document.getElementById('inputNote')?.value || '';
    }

    fetch(endpoint, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
      body: JSON.stringify(payload)
    })
    .then(async res => {
      const data = await res.json().catch(() => ({}));
      if (!res.ok) throw new Error(data.message || 'Gagal menyimpan diagnosa.');
      return data;
    })
    .then(data => scAlert(data.message || "Diagnosa berhasil disimpan!", { type: 'success', title: 'Diagnosa Tersimpan' }).then(() => location.reload()))
    .catch(err => scAlert(err.message, { type: 'error', title: 'Gagal Menyimpan' }));
  }

  function completeServiceOrder() {
    const formData = new FormData();
    const f1 = document.getElementById('fileEvidenceRunningTest');
    const f2 = document.getElementById('fileEvidenceReplacedPart');
    if (f1?.files[0]) formData.append('evidence_running_test', f1.files[0]);
    if (f2?.files[0]) formData.append('evidence_replaced_part', f2.files[0]);

    const isAdmin = {{ auth()->user()?->role === 'admin' ? 'true' : 'false' }};
    const completeUrl = isAdmin
      ? '{{ portal_route('admin.meja-kerja') }}/' + encodeURIComponent(order.ticketNo) + '/complete'
      : '{{ portal_route('admin.workbench') }}/' + encodeURIComponent(order.ticketNo) + '/complete';

    fetch(completeUrl, {
      method: 'POST',
      headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
      body: formData
    })
    .then(async res => {
      const data = await res.json().catch(() => ({}));
      if (!res.ok) throw new Error(data.message || 'Gagal menyelesaikan servis. Pastikan kedua foto bukti sudah diunggah.');
      return data;
    })
    .then(data => scAlert(data.message || "Servis selesai!", { type: 'success', title: 'Pekerjaan Selesai' }).then(() => location.reload()))
    .catch(err => scAlert(err.message, { type: 'error', title: 'Gagal Menyelesaikan' }));
  }

  function handleSelectPart(select) {
    const price = select.options[select.selectedIndex]?.getAttribute('data-price');
    if (price && document.getElementById('inputParts')) {
      document.getElementById('inputParts').value = price;
    }
  }

  function previewFile(input, targetId) {
    if (input.files && input.files[0]) {
      const reader = new FileReader();
      reader.onload = e => { document.getElementById(targetId).src = e.target.result; };
      reader.readAsDataURL(input.files[0]);
    }
  }

  @if(is_demo())
  function triggerSlaTimeout() {
    scConfirm("Simulasikan waktu pengujian 1x24 jam pasca-penyerahan telah habis?", {
      type: 'warning',
      title: 'Konfirmasi Simulasi SLA 24 Jam',
      confirmText: 'Ya, Simulasikan'
    }).then((ok) => {
      if (!ok) return;
      fetch("{{ portal_route(staff_portal() === 'admin' ? 'admin.meja-kerja' : 'admin.workbench') }}/"  + encodeURIComponent(order.ticketNo) + '/trigger-sla', {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' }
      })
      .then(res => res.json())
      .then(data => scAlert(data.message || "Tiket otomatis ditutup & e-Warranty aktif!", { type: 'success', title: 'e-Warranty Aktif' }).then(() => location.reload()))
      .catch(() => location.reload());
    });
  }
  @endif

  window.onload = initTeknisi;
</script>
@endsection
