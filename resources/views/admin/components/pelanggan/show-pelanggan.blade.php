@extends('admin.layouts.app')

@section('title', 'Detail Pelanggan')

@section('content')
    <!-- Page Header -->
    <div class="page-header">
        <div class="page-header-title">
            <h2 class="mb-0 px-3">Detail Pelanggan</h2>
        </div>
    </div>

    <!-- Main Content -->
    <div class="row">
        <!-- Pelanggan Info -->
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="mb-0">Informasi Pelanggan</h5>
                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.pelanggan.edit', $pelanggan->id_pelanggan) }}" class="btn btn-outline-warning btn-sm">
                            <i class="ti ti-edit"></i> Edit
                        </a>
                        <a href="{{ route('admin.pelanggan') }}" class="btn btn-outline-secondary btn-sm">
                            <i class="ti ti-arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label text-muted">ID Pelanggan</label>
                                <p class="mb-0 fw-semibold">{{ $pelanggan->id_pelanggan }}</p>
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-muted">Nama Lengkap</label>
                                <p class="mb-0 fw-semibold">{{ $pelanggan->nama }}</p>
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-muted">Username</label>
                                <p class="mb-0 fw-semibold">{{ $pelanggan->username }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label text-muted">Nomor Telepon</label>
                                <p class="mb-0 fw-semibold">
                                    <a href="tel:{{ $pelanggan->telepon }}" class="text-decoration-none">
                                        {{ $pelanggan->telepon }}
                                    </a>
                                </p>
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-muted">Tanggal Bergabung</label>
                                <p class="mb-0 fw-semibold">{{ $pelanggan->created_at ? $pelanggan->created_at->format('d F Y, H:i') : '-' }}</p>
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-muted">Terakhir Diupdate</label>
                                <p class="mb-0 fw-semibold">{{ $pelanggan->updated_at ? $pelanggan->updated_at->format('d F Y, H:i') : '-' }}</p>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="mb-3">
                                <label class="form-label text-muted">Alamat Lengkap</label>
                                <p class="mb-0 fw-semibold">{{ $pelanggan->alamat }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Stats -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Statistik Pelanggan</h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-12 mb-3">
                            <div class="bg-light rounded p-3">
                                <i class="ti ti-shopping-cart text-primary fs-1 d-block mb-2"></i>
                                <h4 class="mb-1">{{ $penjualanCount }}</h4>
                                <p class="text-muted mb-0 small">Total Transaksi</p>
                            </div>
                        </div>
                        <div class="col-12 mb-3">
                            <div class="bg-light rounded p-3">
                                <i class="ti ti-currency-dollar text-success fs-1 d-block mb-2"></i>
                                <h4 class="mb-1">Rp {{ number_format($totalBelanja, 0, ',', '.') }}</h4>
                                <p class="text-muted mb-0 small">Total Belanja</p>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="bg-light rounded p-3">
                                <i class="ti ti-calendar text-info fs-1 d-block mb-2"></i>
                                <h4 class="mb-1">{{ $pelanggan->created_at ? $pelanggan->created_at->diffInDays(now()) : 0 }}</h4>
                                <p class="text-muted mb-0 small">Hari Bergabung</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Customer Status -->
            <div class="card mt-3">
                <div class="card-header">
                    <h5 class="mb-0">Status Pelanggan</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <div class="flex-shrink-0">
                            @if($penjualanCount > 0)
                                <span class="badge bg-success">Aktif</span>
                            @else
                                <span class="badge bg-secondary">Belum Transaksi</span>
                            @endif
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <p class="mb-0 small text-muted">
                                @if($penjualanCount > 0)
                                    Pelanggan telah melakukan transaksi
                                @else
                                    Pelanggan belum pernah melakukan transaksi
                                @endif
                            </p>
                        </div>
                    </div>
                    
                    @if($penjualanCount > 0)
                    <div class="d-flex align-items-center mb-3">
                        <div class="flex-shrink-0">
                            @if($totalBelanja > 1000000)
                                <span class="badge bg-warning">VIP</span>
                            @elseif($totalBelanja > 500000)
                                <span class="badge bg-info">Premium</span>
                            @else
                                <span class="badge bg-primary">Regular</span>
                            @endif
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <p class="mb-0 small text-muted">
                                @if($totalBelanja > 1000000)
                                    Pelanggan VIP (>1 Juta)
                                @elseif($totalBelanja > 500000)
                                    Pelanggan Premium (>500rb)
                                @else
                                    Pelanggan Regular
                                @endif
                            </p>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Related Data -->
    @if($penjualanCount > 0)
    <div class="row mt-3">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Riwayat Transaksi Terbaru</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover table-sm">
                            <thead>
                                <tr>
                                    <th>ID Penjualan</th>
                                    <th>Tanggal</th>
                                    <th>Total Item</th>
                                    <th>Total Harga</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($pelanggan->penjualan->take(10) as $penjualan)
                                <tr>
                                    <td>
                                        <a href="{{ route('penjualan.show', $penjualan->id_penjualan) }}" class="text-decoration-none">
                                            #{{ $penjualan->id_penjualan }}
                                        </a>
                                    </td>
                                    <td>{{ $penjualan->tanggal_penjualan ? $penjualan->tanggal_penjualan->format('d/m/Y H:i') : '-' }}</td>
                                    <td>{{ $penjualan->penjualanDetail->count() }} item</td>
                                    <td>Rp {{ number_format($penjualan->total_harga, 0, ',', '.') }}</td>
                                    <td>
                                        <span class="badge bg-success">Selesai</span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @if($penjualanCount > 10)
                    <div class="text-center mt-3">
                        <p class="text-muted mb-0">Dan {{ $penjualanCount - 10 }} transaksi lainnya...</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @endif
@endsection

@push('styles')
<style>
.bg-light {
    background-color: #f8f9fa !important;
}

.card {
    box-shadow: 0 2px 6px 0 rgba(67, 89, 113, 0.12);
}

.table-hover tbody tr:hover {
    background-color: rgba(0, 123, 255, 0.04);
}

.bg-success {
    background-color: #28a745 !important;
}

.bg-warning {
    background-color: #ffc107 !important;
}

.bg-info {
    background-color: #17a2b8 !important;
}

.bg-primary {
    background-color: #007bff !important;
}

.bg-secondary {
    background-color: #6c757d !important;
}
</style>
@endpush