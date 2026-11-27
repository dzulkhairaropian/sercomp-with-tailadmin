@extends('layouts.admin')

@section('title', 'Stok Suku Cadang - SerComp')
@section('page-title', auth()->user()?->role === 'admin' ? 'Katalog & Inventori Suku Cadang' : 'Katalog Suku Cadang Workshop')
@section('page-subtitle', auth()->user()?->role === 'admin' 
  ? 'Monitoring stok suku cadang, penentuan harga jual konsumen, dan valuasi aset workshop.' 
  : 'Informasi ketersediaan stok fisik suku cadang original dan pasta pendingin untuk meja kerja perbaikan.')

@section('page-actions')
@if(auth()->user()?->role === 'admin')
<button type="button" class="btn btn-primary btn-sm fw-semibold shadow-sm d-inline-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#modalAddPart">
  <i class="bi bi-plus-circle"></i>
  <span>Tambah Item Part</span>
</button>
@endif
@endsection

@section('content')

<!-- STATS INVENTORI (AdminLTE Info-Boxes) -->
<div class="row g-3 mb-4">
  <div class="col-sm-6 col-md-3">
    <div class="info-box shadow-sm">
      <span class="info-box-icon text-bg-primary"><i class="bi bi-upc-scan"></i></span>
      <div class="info-box-content">
        <span class="info-box-text">Total SKU Item</span>
        <span class="info-box-number">{{ $totalSku ?? 0 }} Jenis</span>
      </div>
    </div>
  </div>
  <div class="col-sm-6 col-md-3">
    <div class="info-box shadow-sm">
      <span class="info-box-icon text-bg-success"><i class="bi bi-box-seam"></i></span>
      <div class="info-box-content">
        <span class="info-box-text">Total Unit Fisik</span>
        <span class="info-box-number">{{ $totalPcs ?? 0 }} Pcs</span>
      </div>
    </div>
  </div>
  <div class="col-sm-6 {{ auth()->user()?->role === 'admin' ? 'col-md-3' : 'col-md-6' }}">
    <div class="info-box shadow-sm">
      <span class="info-box-icon text-bg-warning"><i class="bi bi-exclamation-triangle"></i></span>
      <div class="info-box-content">
        <span class="info-box-text">Stok Menipis</span>
        <span class="info-box-number">{{ $lowStockCount ?? 0 }} Item</span>
      </div>
    </div>
  </div>
  @if(auth()->user()?->role === 'admin')
  <div class="col-sm-6 col-md-3">
    <div class="info-box shadow-sm">
      <span class="info-box-icon text-bg-info"><i class="bi bi-currency-dollar"></i></span>
      <div class="info-box-content">
        <span class="info-box-text">Estimasi Valuasi Stok</span>
        <span class="info-box-number">Rp {{ number_format(($totalValuation ?? 0), 0, ',', '.') }}</span>
      </div>
    </div>
  </div>
  @endif
</div>

<!-- TABEL DAFTAR SUKU CADANG -->
<div class="card card-outline card-primary shadow-sm mb-4">
  <div class="card-header d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
    <div>
      <h3 class="card-title fw-bold mb-0"><i class="bi bi-cpu me-1 text-primary"></i> Daftar Komponen &amp; Add-on Workshop</h3>
      <small class="text-muted d-block">Suku cadang bergaransi distributor resmi Indonesia.</small>
    </div>
    <div class="card-tools ms-md-auto">
      <input type="text" id="sparepartSearch" class="form-control form-control-sm" placeholder="Cari nama part / kode..." style="width: 240px;" oninput="filterParts()">
    </div>
  </div>

  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover table-striped align-middle mb-0 small" id="sparepartTable">
        <thead class="table-light text-uppercase text-secondary">
          <tr>
            <th>Kode Part</th>
            <th>Nama Komponen</th>
            <th>Kategori</th>
            <th>Stok Tersedia</th>
            @if(auth()->user()?->role === 'admin')
              <th>Harga Jual Konsumen</th>
            @endif
            <th>Status</th>
            @if(auth()->user()?->role === 'admin')
              <th class="text-end">Aksi</th>
            @endif
          </tr>
        </thead>
        <tbody id="sparepartBody">
          @forelse($spareparts ?? [] as $part)
            <tr>
              <td><code class="text-primary fw-bold">{{ $part->part_code }}</code></td>
              <td><strong>{{ $part->part_name }}</strong></td>
              <td><span class="badge bg-light text-dark border">{{ ucfirst($part->category) }}</span></td>
              <td><strong class="fs-6 {{ $part->stock_qty <= 3 ? 'text-warning' : 'text-dark' }}">{{ $part->stock_qty }}</strong> Pcs</td>
              @if(auth()->user()?->role === 'admin')
                <td class="text-primary fw-bold">Rp {{ number_format($part->unit_price, 0, ',', '.') }}</td>
              @endif
              <td>
                @if($part->stock_qty <= 3)
                  <span class="badge badge-warning-accessible">Menipis</span>
                @else
                  <span class="badge badge-success-accessible">Tersedia</span>
                @endif
              </td>
              @if(auth()->user()?->role === 'admin')
              <td class="text-end">
                <button type="button" 
                        class="btn btn-sm btn-outline-secondary py-1 px-2" 
                        onclick="openEditModal({{ $part->id }}, '{{ addslashes($part->part_code) }}', '{{ addslashes($part->part_name) }}', '{{ $part->category }}', {{ $part->stock_qty }}, {{ $part->unit_price }})">
                  <i class="bi bi-pencil-square me-1"></i> Edit
                </button>
              </td>
              @endif
            </tr>
          @empty
            <tr>
              <td colspan="{{ auth()->user()?->role === 'admin' ? 7 : 5 }}" class="text-center text-muted py-4">Belum ada suku cadang terdaftar di database.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- MODAL TAMBAH SUKU CADANG BARU -->
<div class="modal fade" id="modalAddPart" tabindex="-1" aria-labelledby="modalAddPartLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form action="{{ route('admin.sparepart.store') }}" method="POST">
        @csrf
        <div class="modal-header">
          <h6 class="modal-title fw-bold text-dark" id="modalAddPartLabel">
            <i class="bi bi-plus-circle-fill text-primary me-2"></i> Tambah Item Suku Cadang Baru
          </h6>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body row g-3 small">
          <div class="col-12">
            <label class="form-label text-muted fw-bold text-uppercase" style="font-size: 10px;">Kode Part (Unique SKU):</label>
            <input type="text" name="part_code" class="form-control font-monospace" placeholder="Contoh: FAN-ASUS-G15" required>
          </div>
          <div class="col-12">
            <label class="form-label text-muted fw-bold text-uppercase" style="font-size: 10px;">Nama Komponen Part:</label>
            <input type="text" name="part_name" class="form-control" placeholder="Contoh: Modul Dual Fan Cooler Lenovo Legion 5" required>
          </div>
          <div class="col-md-6">
            <label class="form-label text-muted fw-bold text-uppercase" style="font-size: 10px;">Kategori Sesuai Spec 3NF:</label>
            <select name="category" class="form-select" required>
              <option value="Fan">Fan</option>
              <option value="RAM">RAM</option>
              <option value="SSD">SSD</option>
              <option value="Screen">Screen</option>
              <option value="PSU">PSU</option>
              <option value="Cable">Cable</option>
            </select>
          </div>
          <div class="col-md-6">
            <label class="form-label text-muted fw-bold text-uppercase" style="font-size: 10px;">Stok Awal (Pcs):</label>
            <input type="number" name="stock_qty" class="form-control" min="0" value="5" required>
          </div>
          <div class="col-12">
            <label class="form-label text-muted fw-bold text-uppercase" style="font-size: 10px;">Harga Jual Konsumen (Rp):</label>
            <input type="number" name="unit_price" class="form-control" min="0" step="1000" placeholder="220000" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-light btn-sm fw-semibold" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary btn-sm fw-bold px-3 d-inline-flex align-items-center gap-2">
            <i class="bi bi-save"></i>
            <span>Simpan Suku Cadang</span>
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

@if(auth()->user()?->role === 'admin')
<!-- MODAL EDIT / UPDATE STOK PART -->
<div class="modal fade" id="modalEditPart" tabindex="-1" aria-labelledby="modalEditPartLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="formEditPart" method="POST">
        @csrf
        @method('PUT')
        <div class="modal-header">
          <h6 class="modal-title fw-bold text-dark d-inline-flex align-items-center gap-2" id="modalEditPartLabel">
            <i class="bi bi-pencil-square text-primary"></i>
            <span>Update Stok Suku Cadang</span>
          </h6>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body row g-3 small">
          <div class="col-12">
            <label class="form-label text-muted fw-bold text-uppercase" style="font-size: 10px;">Kode Part (SKU):</label>
            <input type="text" id="editPartCode" class="form-control font-monospace bg-light" readonly>
          </div>
          <div class="col-12">
            <label class="form-label text-muted fw-bold text-uppercase" style="font-size: 10px;">Nama Komponen:</label>
            <input type="text" name="part_name" id="editPartName" class="form-control" required>
          </div>
          <div class="col-md-6">
            <label class="form-label text-muted fw-bold text-uppercase" style="font-size: 10px;">Kategori:</label>
            <select name="category" id="editCategory" class="form-select" required>
              <option value="Fan">Fan</option>
              <option value="RAM">RAM</option>
              <option value="SSD">SSD</option>
              <option value="Screen">Screen</option>
              <option value="PSU">PSU</option>
              <option value="Cable">Cable</option>
            </select>
          </div>
          <div class="col-md-6">
            <label class="form-label text-muted fw-bold text-uppercase" style="font-size: 10px;">Stok Fisik Tersedia (Pcs):</label>
            <input type="number" name="stock_qty" id="editStockQty" class="form-control" min="0" required>
          </div>
          <div class="col-12">
            <label class="form-label text-muted fw-bold text-uppercase" style="font-size: 10px;">Harga Satuan (Rp):</label>
            <input type="number" name="unit_price" id="editUnitPrice" class="form-control" min="0" step="1000" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-light btn-sm fw-semibold" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary btn-sm fw-bold px-3 d-inline-flex align-items-center gap-2">
            <i class="bi bi-check2-circle"></i>
            <span>Perbarui Stok Part</span>
          </button>
        </div>
      </form>
    </div>
  </div>
</div>
@endif

@endsection

@section('scripts')
<script>
  function filterParts() {
    const q = document.getElementById('sparepartSearch').value.toLowerCase();
    const rows = document.querySelectorAll('#sparepartBody tr');
    rows.forEach(r => {
      r.style.display = r.innerText.toLowerCase().includes(q) ? '' : 'none';
    });
  }

  function openEditModal(id, code, name, category, stock, price) {
    document.getElementById('formEditPart').action = "{{ url('/admin/sparepart') }}/" + id;
    document.getElementById('editPartCode').value = code;
    document.getElementById('editPartName').value = name;
    document.getElementById('editCategory').value = category;
    document.getElementById('editStockQty').value = stock;
    document.getElementById('editUnitPrice').value = price;

    const modal = new bootstrap.Modal(document.getElementById('modalEditPart'));
    modal.show();
  }
</script>
@endsection
