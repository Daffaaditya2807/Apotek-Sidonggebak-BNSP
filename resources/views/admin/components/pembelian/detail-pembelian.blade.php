@extends('admin.layouts.app')

@section('content')
<div class="col-sm-12">
    <div class="card">
        <div class="card-header">
            <h5>Detail Pembelian #{{ $pembelian->id_pembelian }}</h5>
            <div class="d-flex gap-2">
                <a href="{{ route('pembelian.index') }}" class="btn btn-secondary btn-sm">
                    <i class="feather icon-arrow-left"></i> Kembali
                </a>
                <button type="button" class="btn btn-primary btn-sm" onclick="window.print()">
                    <i class="feather icon-printer"></i> Print
                </button>
            </div>
        </div>
        <div class="card-body">
            <!-- Header Info -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <h6 class="text-muted">Informasi Pembelian</h6>
                    <table class="table table-borderless table-sm">
                        <tr>
                            <td style="width: 40%;" class="fw-bold">ID Pembelian:</td>
                            <td>#{{ $pembelian->id_pembelian }}</td>
                        </tr>
                        <tr>
                            <td class="fw-bold">Tanggal:</td>
                            <td>{{ $pembelian->tanggal->format('d F Y, H:i') }}</td>
                        </tr>
                        <tr>
                            <td class="fw-bold">Admin:</td>
                            <td>{{ auth()->user()->name ?? 'System' }}</td>
                        </tr>
                    </table>
                </div>
                <div class="col-md-6">
                    <h6 class="text-muted">Informasi Supplier</h6>
                    <table class="table table-borderless table-sm">
                        @if($pembelian->supplier)
                        <tr>
                            <td style="width: 40%;" class="fw-bold">Nama:</td>
                            <td>{{ $pembelian->supplier->nama_supplier }}</td>
                        </tr>
                        <tr>
                            <td class="fw-bold">Telepon:</td>
                            <td>{{ $pembelian->supplier->telepon ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="fw-bold">Alamat:</td>
                            <td>{{ $pembelian->supplier->alamat ?? '-' }}</td>
                        </tr>
                        @else
                        <tr>
                            <td colspan="2" class="text-muted">Supplier tidak ditemukan</td>
                        </tr>
                        @endif
                    </table>
                </div>
            </div>

            <!-- Detail Items -->
            <div class="row">
                <div class="col-12">
                    <h6 class="text-muted mb-3">Detail Item Pembelian</h6>
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 5%;">No</th>
                                    <th style="width: 35%;">Nama Obat</th>
                                    <th style="width: 15%;">Brand</th>
                                    <th style="width: 10%;">Satuan</th>
                                    <th style="width: 10%;" class="text-center">Qty</th>
                                    <th style="width: 15%;" class="text-end">Harga Beli</th>
                                    <th style="width: 15%;" class="text-end">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($pembelian->pembelianDetail as $index => $detail)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            @if($detail->obat && $detail->obat->image_url)
                                                <img src="{{ asset($detail->obat->image_url) }}" 
                                                     alt="{{ $detail->obat->nama_obat }}" 
                                                     class="rounded me-2" 
                                                     style="width: 32px; height: 32px; object-fit: cover;">
                                            @else
                                                <div class="bg-light rounded me-2 d-flex align-items-center justify-content-center" 
                                                     style="width: 32px; height: 32px;">
                                                    <i class="ti ti-pill text-muted"></i>
                                                </div>
                                            @endif
                                            <div>
                                                <h6 class="mb-0">{{ $detail->obat->nama_obat ?? 'Obat tidak ditemukan' }}</h6>
                                                @if($detail->obat)
                                                    <small class="text-muted">{{ $detail->obat->kategori }}</small>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $detail->obat->brand ?? '-' }}</td>
                                    <td>{{ $detail->obat->satuan ?? '-' }}</td>
                                    <td class="text-center">
                                        <span class="badge bg-light-info">{{ $detail->jumlah }}</span>
                                    </td>
                                    <td class="text-end">
                                        @if($detail->obat)
                                            Rp {{ number_format($detail->obat->harga_beli, 0, ',', '.') }}
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td class="text-end fw-bold">
                                        @if($detail->obat)
                                            Rp {{ number_format($detail->obat->harga_beli * $detail->jumlah, 0, ',', '.') }}
                                        @else
                                            -
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Summary -->
            <div class="row mt-4">
                <div class="col-md-8"></div>
                <div class="col-md-4">
                    <div class="card bg-light">
                        <div class="card-body">
                            <h6 class="card-title">Ringkasan Pembayaran</h6>
                            <table class="table table-borderless table-sm mb-0">
                                <tr>
                                    <td>Subtotal:</td>
                                    <td class="text-end">Rp {{ number_format($subtotal, 0, ',', '.') }}</td>
                                </tr>
                                @if($pembelian->diskon > 0)
                                <tr>
                                    <td>
                                        Diskon 
                                        <small class="text-muted">
                                            ({{ number_format(($pembelian->diskon / $subtotal) * 100, 1) }}%)
                                        </small>:
                                    </td>
                                    <td class="text-end text-success">-Rp {{ number_format($pembelian->diskon, 0, ',', '.') }}</td>
                                </tr>
                                @endif
                                <tr class="border-top">
                                    <td class="fw-bold">Total Bayar:</td>
                                    <td class="text-end fw-bold text-primary h5">Rp {{ number_format($finalTotal, 0, ',', '.') }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Additional Info -->
            <div class="row mt-4">
                <div class="col-md-6">
                    <div class="card border-0 bg-light">
                        <div class="card-body">
                            <h6 class="card-title">Statistik Pembelian</h6>
                            <div class="row text-center">
                                <div class="col-6">
                                    <div class="border-end">
                                        <h4 class="mb-0 text-primary">{{ $pembelian->pembelianDetail->count() }}</h4>
                                        <small class="text-muted">Jenis Obat</small>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="border-end">
                                        <h4 class="mb-0 text-success">{{ $pembelian->pembelianDetail->sum('jumlah') }}</h4>
                                        <small class="text-muted">Total Item</small>
                                    </div>
                                </div>
                                {{-- <div class="col-4">
                                    <h4 class="mb-0 text-info">{{ $pembelian->tanggal->diffForHumans() }}</h4>
                                    <small class="text-muted">Waktu Transaksi</small>
                                </div> --}}
                            </div>
                        </div>
                    </div>
                </div>
                
                @if($pembelian->supplier)
                <div class="col-md-6">
                    <div class="card border-0 bg-light">
                        <div class="card-body">
                            <h6 class="card-title">Riwayat Supplier</h6>
                            @php
                                $supplierStats = $pembelian->supplier->pembelian()
                                    ->selectRaw('COUNT(*) as total_transactions, SUM(total_harga - diskon) as total_spent')
                                    ->first();
                            @endphp
                            <div class="row text-center">
                                <div class="col-6">
                                    <div class="border-end">
                                        <h4 class="mb-0 text-warning">{{ $supplierStats->total_transactions ?? 0 }}</h4>
                                        <small class="text-muted">Total Transaksi</small>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <h4 class="mb-0 text-danger">Rp {{ number_format(($supplierStats->total_spent ?? 0) / 1000, 0) }}K</h4>
                                    <small class="text-muted">Total Pembelian</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.badge.bg-light-info {
    background-color: rgba(23, 162, 184, 0.1) !important;
    color: #17a2b8;
}

@media print {
    .btn, .page-header, .breadcrumb {
        display: none !important;
    }
    
    .card {
        border: none !important;
        box-shadow: none !important;
    }
    
    .card-header {
        background: none !important;
        border: none !important;
    }
}
</style>
@endpush

@push('scripts')
<script>
// Print functionality
function printInvoice() {
    window.print();
}
</script>
@endpush