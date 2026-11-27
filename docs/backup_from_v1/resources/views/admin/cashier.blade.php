@extends('layouts.admin')

@section('title', 'Kasir & Serah Terima Unit - SerComp')
@section('page-title', 'Kasir & Meja Penyerahan Unit')
@section('page-subtitle', 'Penerimaan pelunasan (Tunai, EDC, Transfer, QRIS), pencetakan faktur invoice A4, dan serah terima unit ber-tandatangan.')

@section('content')

<!-- KPI KASIR & PENYERAHAN (AdminLTE Small Boxes) -->
<div class="row g-3 mb-4">
  <div class="col-sm-6 col-md-4">
    <div class="small-box text-bg-warning shadow-sm">
      <div class="inner">
        <h3>{{ $countUnpaidReady ?? 0 }} <small class="fs-6 fw-normal">Unit Siap Bayar</small></h3>
        <p>Belum Lunas (Bayar di Kasir)</p>
      </div>
      <i class="small-box-icon bi bi-wallet2"></i>
      <span class="small-box-footer text-dark">Selesai diservis, menunggu pembayaran</span>
    </div>
  </div>

  <div class="col-sm-6 col-md-4">
    <div class="small-box text-bg-primary shadow-sm">
      <div class="inner">
        <h3>{{ $countReadyHandover ?? 0 }} <small class="fs-6 fw-normal">Unit di Etalase</small></h3>
        <p>Siap Diserahkan ke Konsumen</p>
      </div>
      <i class="small-box-icon bi bi-box-seam"></i>
      <span class="small-box-footer">Membutuhkan tanda tangan digital</span>
    </div>
  </div>

  <div class="col-sm-12 col-md-4">
    <div class="small-box text-bg-success shadow-sm">
      <div class="inner">
        <h3>{{ count($orders ?? []) }} <small class="fs-6 fw-normal">Transaksi</small></h3>
        <p>Total Riwayat Selesai</p>
      </div>
      <i class="small-box-icon bi bi-shield-check"></i>
      <span class="small-box-footer">Bergaransi e-Warranty</span>
    </div>
  </div>
</div>

<!-- DAFTAR UNIT SELESAI SIAP KASIR -->
<div class="card card-outline card-success shadow-sm mb-4">
  <div class="card-header">
    <h3 class="card-title fw-bold mb-0"><i class="bi bi-receipt me-1 text-success"></i> Antrean Kasir &amp; Serah Terima Unit</h3>
    <small class="text-muted d-block">Daftar unit yang telah selesai diperbaiki teknisi dan siap ditransaksikan</small>
  </div>
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover table-striped align-middle mb-0 small">
        <thead class="table-light text-uppercase text-secondary">
          <tr>
            <th>No. Tiket</th>
            <th>Pelanggan</th>
            <th>Perangkat</th>
            <th>Teknisi PJ</th>
            <th>Total Tagihan</th>
            <th>Status Bayar</th>
            <th>Serah Terima</th>
            <th class="text-end">Aksi Kasir</th>
          </tr>
        </thead>
        <tbody>
          @forelse($orders as $o)
          <tr>
            <td>
              <span class="fw-bold font-monospace text-primary">{{ $o->ticket_no }}</span>
              <span class="d-block text-muted" style="font-size: 10px;">{{ $o->updated_at?->diffForHumans() }}</span>
            </td>
            <td>
              <strong class="text-dark d-block">{{ $o->customer?->name ?? 'Guest' }}</strong>
              <span class="text-muted" style="font-size: 11px;"><i class="bi bi-telephone me-1"></i>{{ $o->customer?->phone ?? '-' }}</span>
            </td>
            <td>
              <strong>{{ $o->device_type }}</strong>
              <span class="d-block text-muted">{{ $o->device_brand }} {{ $o->device_model }}</span>
            </td>
            <td>
              <span class="badge bg-light text-dark border">
                <i class="bi bi-tools text-primary me-1"></i>{{ $o->technician?->name ?? 'Staf Workshop' }}
              </span>
            </td>
            <td>
              <strong class="text-dark fs-6 font-monospace">Rp {{ number_format($o->invoice?->amount_total ?? 0, 0, ',', '.') }}</strong>
            </td>
            <td>
              @if($o->invoice?->payment_status === 'Paid')
                <span class="badge bg-success-subtle text-success border border-success-subtle fw-bold">
                  <i class="bi bi-check-circle-fill me-1"></i> LUNAS ({{ $o->invoice->payment_method }})
                </span>
              @else
                <span class="badge bg-warning-subtle text-warning border border-warning-subtle fw-bold">
                  <i class="bi bi-clock-fill me-1"></i> BELUM LUNAS
                </span>
              @endif
            </td>
            <td>
              @if($o->unit_handed_over)
                <span class="badge badge-success-accessible">Diserahkan</span>
                <span class="d-block text-muted" style="font-size: 9px;">Penerima: {{ $o->receiver_name }}</span>
              @else
                <span class="badge badge-warning-accessible">Belum Diserahkan</span>
              @endif
            </td>
            <td class="text-end">
              <div class="btn-group btn-group-sm">
                @if($o->invoice?->payment_status !== 'Paid')
                  <button type="button" class="btn btn-success fw-bold d-inline-flex align-items-center gap-1" data-bs-toggle="modal" data-bs-target="#modalPay{{ $o->id }}">
                    <i class="bi bi-cash"></i>
                    <span>Bayar</span>
                  </button>
                @endif

                <a href="{{ url('/invoice?ticket=' . urlencode($o->ticket_no)) }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline-secondary d-inline-flex align-items-center gap-1" title="Cetak Invoice Faktur A4">
                  <i class="bi bi-receipt"></i>
                  <span>Cetak</span>
                </a>

                <a href="{{ route('admin.meja-kerja', ['ticket' => $o->ticket_no]) }}" class="btn btn-outline-primary" title="Buka Detail">
                  <i class="bi bi-arrow-right"></i>
                </a>
              </div>

              <!-- MODAL BAYAR KASIR -->
              @if($o->invoice?->payment_status !== 'Paid')
              <div class="modal fade" id="modalPay{{ $o->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                  <div class="modal-content text-start">
                    <form action="{{ route('admin.kasir.pay', ['ticket' => $o->ticket_no]) }}" method="POST">
                      @csrf
                      <div class="modal-header">
                        <h6 class="modal-title fw-bold text-dark d-inline-flex align-items-center gap-2">
                          <i class="bi bi-cash-stack text-success"></i>
                          <span>Penerimaan Pembayaran Kasir</span>
                        </h6>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                      </div>
                      <div class="modal-body small">
                        <div class="p-3 rounded-3 bg-light border mb-3">
                          <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted">Nomor Tiket:</span>
                            <strong class="font-monospace text-primary">#{{ $o->ticket_no }}</strong>
                          </div>
                          <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted">Pelanggan:</span>
                            <strong>{{ $o->customer?->name }}</strong>
                          </div>
                          <div class="d-flex justify-content-between">
                            <span class="text-muted">Total Tagihan:</span>
                            <strong class="text-success fs-6 font-monospace">Rp {{ number_format($o->invoice?->amount_total ?? 0, 0, ',', '.') }}</strong>
                          </div>
                        </div>

                        <div class="mb-3">
                          <label class="form-label text-muted fw-bold text-uppercase" style="font-size: 10px;">Metode Pembayaran:</label>
                          <select name="payment_method" class="form-select form-select-sm" required>
                            <option value="Tunai / Kasir">Uang Tunai / Cash (Kasir)</option>
                            <option value="Transfer Bank / EDC">Debit / Kartu Kredit EDC / Transfer Bank</option>
                            <option value="QRIS Dinamis">QRIS Statis / Dinamis</option>
                          </select>
                        </div>
                      </div>
                      <div class="modal-footer">
                        <button type="button" class="btn btn-light btn-sm fw-semibold" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-success btn-sm fw-bold px-3 d-inline-flex align-items-center gap-2">
                          <i class="bi bi-check2-circle"></i>
                          <span>Konfirmasi &amp; Cetak Kuitansi</span>
                        </button>
                      </div>
                    </form>
                  </div>
                </div>
              </div>
              @endif
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="8" class="text-center py-4 text-muted">
              Belum ada unit selesai yang siap ditransaksikan kasir.
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>

@endsection
