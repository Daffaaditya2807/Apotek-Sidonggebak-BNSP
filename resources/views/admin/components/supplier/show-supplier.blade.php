@extends('admin.layouts.app')

@section('title', 'Detail Supplier')

@section('content')
    <!-- Page Header -->
    <div class="page-header">
        <div class="page-header-title">
            <h2 class="mb-0 px-3">Detail Supplier</h2>
        </div>
    </div>

    <!-- Main Content -->
    <div class="row">
        <!-- Supplier Info -->
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="mb-0">Informasi Supplier</h5>
                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.supplier.edit', $supplier->id_supplier) }}" class="btn btn-outline-warning btn-sm">
                            <i class="ti ti-edit"></i> Edit
                        </a>
                        <a href="{{ route('admin.supplier') }}" class="btn btn-outline-secondary btn-sm">
                            <i class="ti ti-arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label text-muted">ID Supplier</label>
                                <p class="mb-0 fw-semibold">{{ $supplier->id_supplier }}</p>
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-muted">Nama Supplier</label>
                                <p class="mb-0 fw-semibold">{{ $supplier->nama_supplier }}</p>
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-muted">Kota</label>
                                <p class="mb-0 fw-semibold">{{ $supplier->kota }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label text-muted">Nomor Telepon</label>
                                <p class="mb-0 fw-semibold">
                                    <a href="tel:{{ $supplier->telepon }}" class="text-decoration-none">
                                        {{ $supplier->telepon }}
                                    </a>
                                </p>
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-muted">Tanggal Bergabung</label>
                                <p class="mb-0 fw-semibold">{{ $supplier->created_at ? $supplier->created_at->format('d F Y, H:i') : '-' }}</p>
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-muted">Terakhir Diupdate</label>
                                <p class="mb-0 fw-semibold">{{ $supplier->updated_at ? $supplier->updated_at->format('d F Y, H:i') : '-' }}</p>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="mb-3">
                                <label class="form-label text-muted">Alamat Lengkap</label>
                                <p class="mb-0 fw-semibold">{{ $supplier->alamat }}</p>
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
                    <h5 class="mb-0">Statistik</h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-12 mb-3">
                            <div class="bg-light rounded p-3">
                                <i class="ti ti-pill text-primary fs-1 d-block mb-2"></i>
                                <h4 class="mb-1">{{ $obatCount }}</h4>
                                <p class="text-muted mb-0 small">Total Obat</p>
                            </div>
                        </div>
                        <div class="col-12 mb-3">
                            <div class="bg-light rounded p-3">
                                <i class="ti ti-shopping-cart text-success fs-1 d-block mb-2"></i>
                                <h4 class="mb-1">{{ $pembelianCount }}</h4>
                                <p class="text-muted mb-0 small">Total Pembelian</p>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="bg-light rounded p-3">
                                <i class="ti ti-calendar text-info fs-1 d-block mb-2"></i>
                                <h4 class="mb-1">{{ $supplier->created_at ? $supplier->created_at->diffInDays(now()) : 0 }}</h4>
                                <p class="text-muted mb-0 small">Hari Bergabung</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Related Data -->
    @if($obatCount > 0)
    <div class="row mt-3">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Daftar Obat dari Supplier Ini</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover table-sm">
                            <thead>
                                <tr>
                                    <th>Nama Obat</th>
                                    <th>Kategori</th>
                                    <th>Brand</th>
                                    <th>Stok</th>
                                    <th>Harga Jual</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($supplier->obat->take(10) as $obat)
                                <tr>
                                    <td>
                                        <a href="{{ route('obat.show', $obat->id_obat) }}" class="text-decoration-none">
                                            {{ $obat->nama_obat }}
                                        </a>
                                    </td>
                                    <td>{{ $obat->kategori }}</td>
                                    <td>{{ $obat->brand }}</td>
                                    <td>
                                        <span class="badge {{ $obat->stok > 10 ? 'bg-success' : ($obat->stok > 0 ? 'bg-warning' : 'bg-danger') }}">
                                            {{ $obat->stok }} {{ $obat->satuan }}
                                        </span>
                                    </td>
                                    <td>Rp {{ number_format($obat->harga_jual, 0, ',', '.') }}</td>
                                    <td>
                                        <span class="badge {{ $obat->getExpiryStatusClass() }}">
                                            {{ $obat->getExpiryStatus() }}
                                        </span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @if($obatCount > 10)
                    <div class="text-center mt-3">
                        <p class="text-muted mb-0">Dan {{ $obatCount - 10 }} obat lainnya...</p>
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

.bg-danger {
    background-color: #dc3545 !important;
}

.bg-secondary {
    background-color: #6c757d !important;
}
</style>
@endpush