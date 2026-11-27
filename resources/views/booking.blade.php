@extends('layouts.main')

@section('title', 'Formulir Reservasi Servis - SerComp')

@section('content')
<div class="py-10">
  <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    <!-- Header -->
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
      <div>
        <nav class="mb-1 text-xs text-slate-500">
          <a href="{{ url('/') }}" class="hover:text-brand-600">Beranda</a> / <span class="font-semibold text-brand-600">Reservasi Servis</span>
        </nav>
        <h1 class="text-2xl font-extrabold tracking-tight text-slate-900">Formulir Reservasi Servis</h1>
        <p class="text-xs text-slate-500">Daftarkan kendala unit Anda untuk mendapatkan nomor resi pelacakan dan estimasi di meja kerja workshop.</p>
      </div>
      <span class="rounded-full bg-cyan-50 px-3 py-1 text-xs font-bold text-cyan-700">Respon Awal &lt; 15 Menit</span>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
      <!-- Form -->
      <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-theme-xs sm:p-8 lg:col-span-8">
        <form id="bookingForm" onsubmit="handleFormSubmit(event)" action="{{ route('booking.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
          @csrf

          <!-- 1. Jenis Perangkat -->
          <div>
            <label class="mb-2 block text-xs font-bold tracking-wider text-slate-500 uppercase">1. Jenis Perangkat</label>
            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
              <label class="cursor-pointer rounded-xl border border-slate-200 p-4 transition hover:border-brand-500 has-checked:border-brand-500 has-checked:bg-brand-50/50">
                <input type="radio" name="device_type" value="Laptop" checked onchange="updateSummary()" class="mr-2 accent-brand-500" />
                <strong class="text-sm text-slate-900">Laptop / Notebook</strong>
                <span class="mt-1 block text-[11px] text-slate-500">Asus, Lenovo, Acer, HP, Dell, MSI, ThinkPad</span>
              </label>
              <label class="cursor-pointer rounded-xl border border-slate-200 p-4 transition hover:border-brand-500 has-checked:border-brand-500 has-checked:bg-brand-50/50">
                <input type="radio" name="device_type" value="PC Desktop" onchange="updateSummary()" class="mr-2 accent-brand-500" />
                <strong class="text-sm text-slate-900">PC Desktop / AIO / Tower</strong>
                <span class="mt-1 block text-[11px] text-slate-500">Custom Gaming/Editing, All-In-One, Mini PC</span>
              </label>
            </div>
          </div>

          <!-- Brand & Model -->
          <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
              <label class="mb-1 block text-xs font-semibold text-slate-700">Merek / Brand <span class="text-red-500">*</span></label>
              <input type="text" name="device_brand" id="device_brand" required oninput="updateSummary()" placeholder="Contoh: Asus / Lenovo" class="h-10 w-full rounded-xl border border-slate-300 px-3 text-sm focus:border-brand-500 focus:outline-hidden" />
            </div>
            <div>
              <label class="mb-1 block text-xs font-semibold text-slate-700">Model / Seri Perangkat <span class="text-red-500">*</span></label>
              <input type="text" name="device_model" id="device_model" required oninput="updateSummary()" placeholder="Contoh: ROG Strix G15" class="h-10 w-full rounded-xl border border-slate-300 px-3 text-sm focus:border-brand-500 focus:outline-hidden" />
            </div>
          </div>

          <!-- 2. Kronologi -->
          <div>
            <label class="mb-1 block text-xs font-bold tracking-wider text-slate-500 uppercase">2. Uraian Gejala Kerusakan <span class="text-red-500">*</span></label>
            <textarea name="issue_chronology" id="issue_chronology" rows="3" required placeholder="Ceritakan kronologi kendala unit..." class="w-full rounded-xl border border-slate-300 p-3 text-sm focus:border-brand-500 focus:outline-hidden"></textarea>
          </div>

          <!-- Photo -->
          <div>
            <label class="mb-1 block text-xs font-semibold text-slate-700">Foto Fisik / Layar Error (Opsional)</label>
            <input type="file" name="photo" id="photoInput" accept="image/*" class="w-full rounded-xl border border-dashed border-slate-300 bg-slate-50 p-3 text-xs text-slate-600" />
          </div>

          <!-- 3. Add-ons (Modular dari Master Data) -->
          <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
            <label class="mb-2 block text-xs font-bold tracking-wider text-slate-500 uppercase">3. Layanan Perawatan Tambahan (Opsional)</label>
            <div class="space-y-2 text-xs">
              @forelse($addons ?? [] as $addon)
                <label class="flex items-start gap-2.5">
                  <input type="checkbox" name="addons[]" value="{{ $addon->id }}" data-price="{{ (int) $addon->price }}" onchange="updateSummary()" class="addon-checkbox mt-0.5 accent-brand-500" />
                  <span>
                    <strong class="text-slate-900">{{ $addon->name }} (+Rp {{ number_format($addon->price, 0, ',', '.') }})</strong>
                    @if($addon->description)
                      <br><span class="text-slate-500">{{ $addon->description }}</span>
                    @endif
                  </span>
                </label>
              @empty
                <label class="flex items-start gap-2.5">
                  <input type="checkbox" name="addon_cleaning" id="addon_cleaning" value="1" data-price="50000" onchange="updateSummary()" class="addon-checkbox mt-0.5 accent-brand-500" />
                  <span><strong class="text-slate-900">Deep Cleaning &amp; Dust Removal (+Rp 50.000)</strong></span>
                </label>
              @endforelse
            </div>
          </div>

          <!-- 4. Metode Penyerahan & Cabang Workshop -->
          <div>
            <label class="mb-2 block text-xs font-bold tracking-wider text-slate-500 uppercase">4. Metode Serah-Terima &amp; Cabang Workshop</label>
            @if(isset($branches) && $branches->isNotEmpty())
              <div class="mb-3">
                <label class="mb-1 block text-xs font-semibold text-slate-700">Pilih Cabang Workshop</label>
                <select name="branch_code" class="h-10 w-full rounded-xl border border-slate-300 bg-white px-3 text-xs">
                  @foreach($branches as $br)
                    <option value="{{ $br->code }}">{{ $br->name }} ({{ $br->code }})</option>
                  @endforeach
                </select>
              </div>
            @endif
            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
              <label class="cursor-pointer rounded-xl border border-slate-200 p-4 has-checked:border-brand-500 has-checked:bg-brand-50/50">
                <input type="radio" name="delivery_method" value="Diantar Sendiri" checked onchange="toggleAddressField(false)" class="mr-2 accent-brand-500" />
                <strong class="text-xs text-slate-900">Diantar Sendiri ke Workshop</strong>
              </label>
              <label class="cursor-pointer rounded-xl border border-slate-200 p-4 has-checked:border-brand-500 has-checked:bg-brand-50/50">
                <input type="radio" name="delivery_method" value="Ambil oleh Teknisi" onchange="toggleAddressField(true)" class="mr-2 accent-brand-500" />
                <strong class="text-xs text-slate-900">Jemput oleh Mitra (Pick-up)</strong>
              </label>
            </div>
            <div id="addressContainer" class="mt-3 hidden">
              <label class="mb-1 block text-xs font-semibold text-slate-700">Alamat Lengkap Penjemputan <span class="text-red-500">*</span></label>
              <textarea name="pickup_address" id="pickup_address" rows="2" placeholder="Tuliskan alamat penjemputan..." class="w-full rounded-xl border border-slate-300 p-3 text-sm"></textarea>
            </div>
          </div>

          <!-- 5. Profil Pelanggan -->
          <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
            <label class="mb-2 block text-xs font-bold tracking-wider text-slate-500 uppercase">5. Profil Pelanggan</label>
            <div class="mb-3 flex gap-4 text-xs">
              <label class="flex items-center gap-1.5 font-semibold"><input type="radio" name="customer_type" value="Personal" checked onchange="toggleCompanyInput(this)" /> Personal</label>
              <label class="flex items-center gap-1.5 font-semibold"><input type="radio" name="customer_type" value="Company" onchange="toggleCompanyInput(this)" /> Perusahaan / Kantor</label>
            </div>
            <div id="companyNameWrapper" class="mb-3 hidden">
              <input type="text" name="company_name" id="company_name" placeholder="Nama Perusahaan / PT / Instansi" class="h-9 w-full rounded-xl border border-slate-300 bg-white px-3 text-xs" />
            </div>
            <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
              <div>
                <label class="mb-1 block text-xs font-semibold text-slate-700">Nama Lengkap <span class="text-red-500">*</span></label>
                <input type="text" name="customer_name" id="customer_name" required oninput="updateSummary()" class="h-10 w-full rounded-xl border border-slate-300 bg-white px-3 text-xs" />
              </div>
              <div>
                <label class="mb-1 block text-xs font-semibold text-slate-700">Nomor WhatsApp <span class="text-red-500">*</span></label>
                <input type="tel" name="customer_phone" id="customer_phone" required placeholder="08xxxxxxxxxx" class="h-10 w-full rounded-xl border border-slate-300 bg-white px-3 font-mono text-xs" />
              </div>
              <div>
                <label class="mb-1 block text-xs font-semibold text-slate-700">Email (Opsional)</label>
                <input type="email" name="customer_email" id="customer_email" placeholder="nama@email.com" class="h-10 w-full rounded-xl border border-slate-300 bg-white px-3 text-xs" />
              </div>
            </div>
          </div>

          <button type="submit" class="w-full rounded-xl bg-brand-500 py-3.5 text-sm font-bold text-white shadow-sm transition hover:bg-brand-600">
            Terbitkan Tiket &amp; Dapatkan Nomor Resi
          </button>
        </form>
      </div>

      <!-- Summary -->
      <div class="lg:col-span-4">
        <div class="sticky top-24 rounded-2xl border border-slate-200 bg-white p-6 shadow-theme-xs">
          <div class="mb-4 flex items-center justify-between border-b border-slate-100 pb-3">
            <h6 class="text-sm font-bold text-slate-900">Ringkasan Estimasi</h6>
            <span class="rounded-full bg-cyan-50 px-2.5 py-0.5 text-[11px] font-bold text-cyan-700">Pra-Diagnosa</span>
          </div>
          <div class="mb-4 space-y-1.5 text-xs text-slate-600">
            <div class="flex justify-between"><span>Perangkat:</span><strong id="sumDevice" class="text-slate-900">Laptop</strong></div>
            <div class="flex justify-between"><span>Merek / Seri:</span><strong id="sumBrand" class="text-slate-900">-</strong></div>
            <div class="flex justify-between"><span>Pelanggan:</span><strong id="sumCustomer" class="text-slate-900">-</strong></div>
            <div class="flex justify-between"><span>Metode:</span><strong id="sumDelivery" class="text-slate-900">Diantar Sendiri</strong></div>
          </div>
          <div class="rounded-xl bg-slate-50 p-4 text-xs">
            <div class="flex justify-between"><span>Pemeriksaan Awal:</span><strong class="text-emerald-600">GRATIS</strong></div>
            <div id="rowAddonCleaning" class="mt-1 hidden justify-between"><span>Deep Cleaning:</span><strong>Rp 50.000</strong></div>
            <div id="rowAddonRepasta" class="mt-1 hidden justify-between"><span>Repasta MX-4:</span><strong>Rp 75.000</strong></div>
            <div class="mt-3 flex items-center justify-between border-t border-slate-200 pt-2">
              <strong class="text-slate-900">Estimasi Awal:</strong>
              <span id="sumTotal" class="font-mono text-lg font-extrabold text-brand-600">Rp 0</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Success Modal -->
<div id="successModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 p-4 backdrop-blur-xs">
  <div class="w-full max-w-md rounded-2xl bg-white p-6 text-center shadow-theme-lg">
    <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-full bg-emerald-100 text-xl font-bold text-emerald-600">✓</div>
    <h4 class="text-lg font-bold text-slate-900">Tiket Reservasi Terbit</h4>
    <p class="mt-1 mb-4 text-xs text-slate-500">Simpan nomor resi dan PIN keamanan berikut:</p>

    <div class="mb-2 flex items-center justify-between rounded-xl border border-slate-200 bg-slate-50 p-3 text-left">
      <div>
        <span class="block text-[10px] font-bold text-slate-400 uppercase">Nomor Resi Tiket</span>
        <span id="createdTicketNo" class="font-mono text-lg font-extrabold text-brand-600">#SC-2026-9042</span>
      </div>
      <button type="button" onclick="copyText('createdTicketNo', this)" class="rounded-lg border border-brand-500 px-3 py-1 text-xs font-semibold text-brand-600">Salin</button>
    </div>

    <div class="mb-4 flex items-center justify-between rounded-xl border border-amber-200 bg-amber-50 p-3 text-left">
      <div>
        <span class="block text-[10px] font-bold text-amber-800 uppercase">PIN Keamanan</span>
        <span id="createdSecurityPin" class="font-mono text-lg font-extrabold text-slate-900">K#7X</span>
      </div>
      <button type="button" onclick="copyText('createdSecurityPin', this)" class="rounded-lg border border-slate-400 px-3 py-1 text-xs font-semibold text-slate-800">Salin PIN</button>
    </div>

    <div class="space-y-2">
      <a id="btnOpenUserPanel" href="{{ url('/user-panel') }}" class="block w-full rounded-xl bg-brand-500 py-2.5 text-xs font-bold text-white hover:bg-brand-600">Buka Portal Pelanggan Sekarang</a>
      <a href="{{ url('/') }}" class="block w-full rounded-xl border border-slate-200 py-2.5 text-xs font-semibold text-slate-700">Kembali ke Beranda</a>
    </div>
  </div>
</div>
@endsection

@section('scripts')
<script>
  function toggleAddressField(show) {
    const c = document.getElementById('addressContainer');
    const i = document.getElementById('pickup_address');
    c.classList.toggle('hidden', !show);
    show ? i.setAttribute('required', 'required') : i.removeAttribute('required');
    document.getElementById('sumDelivery').innerText = show ? "Ambil oleh Teknisi" : "Diantar Sendiri";
  }
  function toggleCompanyInput(radio) {
    const w = document.getElementById('companyNameWrapper');
    const c = document.getElementById('company_name');
    w.classList.toggle('hidden', radio.value !== 'Company');
    c.required = radio.value === 'Company';
  }
  function updateSummary() {
    const dev = document.querySelector('input[name="device_type"]:checked')?.value || 'Laptop';
    document.getElementById('sumDevice').innerText = dev;
    document.getElementById('sumBrand').innerText = `${document.getElementById('device_brand').value} ${document.getElementById('device_model').value}`.trim() || '-';
    document.getElementById('sumCustomer').innerText = document.getElementById('customer_name').value || '-';
    let total = 0;
    document.querySelectorAll('.addon-checkbox:checked').forEach(cb => {
      total += parseInt(cb.getAttribute('data-price') || 0, 10);
    });
    document.getElementById('sumTotal').innerText = "Rp " + total.toLocaleString('id-ID');
  }
  function handleFormSubmit(e) {
    e.preventDefault();
    const form = e.target;
    const btn = form.querySelector('button[type="submit"]');
    btn.disabled = true;
    fetch("{{ route('booking.store') }}", {
      method: "POST",
      body: new FormData(form),
      headers: { "X-Requested-With": "XMLHttpRequest", "Accept": "application/json" }
    })
    .then(async res => { const d = await res.json(); if (!res.ok || !d.success) throw new Error(d.message || 'Gagal'); return d; })
    .then(data => {
      btn.disabled = false;
      const ticketNo = data.ticket_no || data.ticket?.ticket_no;
      document.getElementById('createdTicketNo').innerText = ticketNo;
      if (data.security_pin) document.getElementById('createdSecurityPin').innerText = data.security_pin;
      document.getElementById('btnOpenUserPanel').href = data.redirect_url || ("{{ url('/user-panel') }}?ticket=" + encodeURIComponent(ticketNo));
      const m = document.getElementById('successModal'); m.classList.remove('hidden'); m.classList.add('flex');
    })
    .catch(err => { btn.disabled = false; scAlert(err.message, { type: 'error', title: 'Reservasi Gagal' }); });
  }
  function copyText(id, btn) {
    navigator.clipboard?.writeText(document.getElementById(id).innerText.trim()).then(() => {
      const old = btn.innerText; btn.innerText = "Tersalin!"; setTimeout(() => btn.innerText = old, 2000);
    });
  }
</script>
@endsection
