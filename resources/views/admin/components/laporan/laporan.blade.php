@extends('admin.layouts.app')

@section('title', 'Laporan Transaksi')

@section('content')
    <!-- Page Header -->
    <div class="page-header">
        <div class="page-header-title">
            <h2 class="mb-0 px-3">Laporan Transaksi</h2>
        </div>
    </div>

    <!-- Alert Messages -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <strong>Berhasil!</strong> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Filter Controls -->
    <div class="row mb-3">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <form id="filterForm" method="GET" action="{{ route('admin.laporan.show') }}">
                        <div class="row align-items-end">
                            <!-- Type Selection -->
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Jenis Laporan</label>
                                <div class="btn-group w-100" role="group">
                                    <input type="radio" class="btn-check" name="type" id="type_penjualan" value="penjualan" 
                                           {{ ($type ?? 'penjualan') === 'penjualan' ? 'checked' : '' }}>
                                    <label class="btn btn-outline-primary" for="type_penjualan">
                                        <i class="ti ti-shopping-cart me-1"></i>Penjualan
                                    </label>
                                    
                                    <input type="radio" class="btn-check" name="type" id="type_pembelian" value="pembelian"
                                           {{ ($type ?? 'penjualan') === 'pembelian' ? 'checked' : '' }}>
                                    <label class="btn btn-outline-info" for="type_pembelian">
                                        <i class="ti ti-shopping-bag me-1"></i>Pembelian
                                    </label>
                                </div>
                            </div>

                            <!-- Period Selection -->
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Periode</label>
                                <select class="form-select" name="period" id="period">
                                    <option value="today" {{ ($period ?? 'month') === 'today' ? 'selected' : '' }}>Hari Ini</option>
                                    <option value="week" {{ ($period ?? 'month') === 'week' ? 'selected' : '' }}>Minggu Ini</option>
                                    <option value="month" {{ ($period ?? 'month') === 'month' ? 'selected' : '' }}>Bulan Ini</option>
                                    <option value="year" {{ ($period ?? 'month') === 'year' ? 'selected' : '' }}>Tahun Ini</option>
                                    <option value="custom" {{ ($period ?? 'month') === 'custom' ? 'selected' : '' }}>Kustom</option>
                                </select>
                            </div>

                            <!-- Custom Date Range -->
                            <div class="col-md-4 mb-3" id="customDateRange" style="{{ ($period ?? 'month') === 'custom' ? '' : 'display: none;' }}">
                                <div class="row">
                                    <div class="col-6">
                                        <label class="form-label">Dari Tanggal</label>
                                        <input type="date" class="form-control" name="start_date" 
                                               value="{{ request('start_date') ?? ($startDate ? $startDate->format('Y-m-d') : '') }}">
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label">Sampai Tanggal</label>
                                        <input type="date" class="form-control" name="end_date" 
                                               value="{{ request('end_date') ?? ($endDate ? $endDate->format('Y-m-d') : '') }}">
                                    </div>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="col-md-2 mb-3">
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="ti ti-filter me-1"></i>Filter
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Summary Cards -->
    @if(isset($totalTransaksi))
    <div class="row mb-3">
        <div class="col-sm-6 col-lg-3">
            <div class="card">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-8">
                            <h4 class="mb-1">{{ number_format($totalTransaksi) }}</h4>
                            <p class="text-muted mb-0">Total Transaksi</p>
                        </div>
                        <div class="col-4 text-end">
                            <i class="ti ti-file-text text-primary fs-1"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-8">
                            <h4 class="mb-1">Rp {{ number_format($totalNilai ?? 0, 0, ',', '.') }}</h4>
                            <p class="text-muted mb-0">Total Nilai</p>
                        </div>
                        <div class="col-4 text-end">
                            <i class="ti ti-currency-dollar text-success fs-1"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-8">
                            <h4 class="mb-1">{{ number_format($totalItem ?? 0) }}</h4>
                            <p class="text-muted mb-0">Total Item</p>
                        </div>
                        <div class="col-4 text-end">
                            <i class="ti ti-package text-info fs-1"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-8">
                            <h4 class="mb-1">Rp {{ $totalTransaksi > 0 ? number_format(($totalNilai ?? 0) / $totalTransaksi, 0, ',', '.') : '0' }}</h4>
                            <p class="text-muted mb-0">Rata-rata</p>
                        </div>
                        <div class="col-4 text-end">
                            <i class="ti ti-chart-line text-warning fs-1"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Data Table -->
    <div class="row">
        <div class="col-12">
            <div class="card tbl-card">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="mb-0">
                        Data {{ ($type ?? 'penjualan') === 'penjualan' ? 'Penjualan' : 'Pembelian' }}
                        @if(isset($startDate) && isset($endDate))
                            <small class="text-muted">
                                ({{ $startDate->format('d/m/Y') }} - {{ $endDate->format('d/m/Y') }})
                            </small>
                        @endif
                    </h5>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-outline-secondary" onclick="window.location.reload()">
                            <i class="ti ti-refresh"></i> Refresh
                        </button>
                        <button type="button" class="btn btn-outline-success" onclick="exportData()">
                            <i class="ti ti-download"></i> Export
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        @if(($type ?? 'penjualan') === 'penjualan')
                            <!-- Penjualan Table -->
                            <table class="table table-hover table-borderless mb-0 custom-table" id="laporanTable">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>TANGGAL</th>
                                        <th>PELANGGAN</th>
                                        <th>ITEM</th>
                                        <th>TOTAL HARGA</th>
                                        <th>STATUS</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($penjualans ?? [] as $penjualan)
                                        <tr>
                                            <td>
                                                <span class="text-muted">#{{ $penjualan->id_penjualan }}</span>
                                            </td>
                                            <td>
                                                <div>
                                                    <strong>{{ $penjualan->created_at ? $penjualan->created_at->format('d/m/Y') : '-' }}</strong>
                                                    <br>
                                                    <small class="text-muted">{{ $penjualan->created_at ? $penjualan->created_at->format('H:i') : '-' }}</small>
                                                </div>
                                            </td>
                                            <td>
                                                @if($penjualan->pelanggan)
                                                    <div>
                                                        <h6 class="mb-0">{{ $penjualan->pelanggan->nama }}</h6>
                                                        <small class="text-muted">{{ $penjualan->pelanggan->telepon }}</small>
                                                    </div>
                                                @else
                                                    <span class="text-muted">Guest</span>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="badge bg-info">{{ $penjualan->penjualanDetail->count() }} item</span>
                                                <br>
                                                <small class="text-muted">{{ $penjualan->penjualanDetail->sum('jumlah') }} qty</small>
                                            </td>
                                            <td>
                                                <strong>Rp {{ number_format($penjualan->total_harga, 0, ',', '.') }}</strong>
                                            </td>
                                            <td>
                                                <span class="badge bg-success">Selesai</span>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center py-4">
                                                <div class="text-muted">
                                                    <i class="ti ti-file-text fs-1 d-block mb-2 opacity-50"></i>
                                                    <h6>Belum ada data penjualan</h6>
                                                    <p class="mb-0">Tidak ada transaksi penjualan pada periode yang dipilih</p>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        @else
                            <!-- Pembelian Table -->
                            <table class="table table-hover table-borderless mb-0 custom-table" id="laporanTable">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>TANGGAL</th>
                                        <th>SUPPLIER</th>
                                        <th>ITEM</th>
                                        <th>TOTAL HARGA</th>
                                        <th>STATUS</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($pembelians ?? [] as $pembelian)
                                        <tr>
                                            <td>
                                                <span class="text-muted">#{{ $pembelian->id_pembelian }}</span>
                                            </td>
                                            <td>
                                                <div>
                                                    <strong>{{ $pembelian->created_at ? $pembelian->created_at->format('d/m/Y') : '-' }}</strong>
                                                    <br>
                                                    <small class="text-muted">{{ $pembelian->created_at ? $pembelian->created_at->format('H:i') : '-' }}</small>
                                                </div>
                                            </td>
                                            <td>
                                                @if($pembelian->supplier)
                                                    <div>
                                                        <h6 class="mb-0">{{ $pembelian->supplier->nama_supplier }}</h6>
                                                        <small class="text-muted">{{ $pembelian->supplier->kota }}</small>
                                                    </div>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="badge bg-info">{{ $pembelian->pembelianDetail->count() }} item</span>
                                                <br>
                                                <small class="text-muted">{{ $pembelian->pembelianDetail->sum('jumlah') }} qty</small>
                                            </td>
                                            <td>
                                                <strong>Rp {{ number_format($pembelian->total_harga, 0, ',', '.') }}</strong>
                                            </td>
                                            <td>
                                                <span class="badge bg-success">Selesai</span>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center py-4">
                                                <div class="text-muted">
                                                    <i class="ti ti-file-text fs-1 d-block mb-2 opacity-50"></i>
                                                    <h6>Belum ada data pembelian</h6>
                                                    <p class="mb-0">Tidak ada transaksi pembelian pada periode yang dipilih</p>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
<style>
.tbl-card {
    box-shadow: 0 2px 6px 0 rgba(67, 89, 113, 0.12);
}

.table-hover tbody tr:hover {
    background-color: rgba(0, 123, 255, 0.04);
}

.btn-check:checked + .btn {
    background-color: var(--bs-primary);
    border-color: var(--bs-primary);
    color: white;
}

.card {
    box-shadow: 0 2px 6px 0 rgba(67, 89, 113, 0.12);
}

.bg-success {
    background-color: #28a745 !important;
}

.bg-info {
    background-color: #17a2b8 !important;
}
</style>
@endpush

@push('page-scripts')
<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<script>
// Show/hide custom date range
document.getElementById('period').addEventListener('change', function() {
    const customDateRange = document.getElementById('customDateRange');
    if (this.value === 'custom') {
        customDateRange.style.display = '';
    } else {
        customDateRange.style.display = 'none';
    }
});

// Auto submit form when type changes
document.querySelectorAll('input[name="type"]').forEach(function(radio) {
    radio.addEventListener('change', function() {
        document.getElementById('filterForm').submit();
    });
});

// Auto submit form when period changes (except custom)
document.getElementById('period').addEventListener('change', function() {
    if (this.value !== 'custom') {
        document.getElementById('filterForm').submit();
    }
});

// Export function
function exportData() {
    const form = document.getElementById('filterForm');
    const formData = new FormData(form);
    const params = new URLSearchParams(formData);
    
    window.open(`{{ route('admin.laporan.export') }}?${params.toString()}`, '_blank');
}

// Auto hide alerts after 5 seconds
setTimeout(function() {
    var alerts = document.querySelectorAll('.alert');
    alerts.forEach(function(alert) {
        var bsAlert = new bootstrap.Alert(alert);
        bsAlert.close();
    });
}, 5000);
</script>
@endpush

@push('scripts')
<!-- DataTables Initialization -->
<script>
$(document).ready(function() {
    // Check if table has data rows (not just empty state)
    var hasData = $('#laporanTable tbody tr').length > 0 && !$('#laporanTable tbody tr td[colspan]').length;
    
    if (typeof $.fn.DataTable !== 'undefined' && hasData) {
        $('#laporanTable').DataTable({
            "paging": true,
            "pageLength": 15,
            "info": true,
            "lengthChange": true,
            "ordering": true,
            "searching": true,
            "responsive": true,
            "order": [[1, 'desc']], // Sort by date descending
            "language": {
                "search": "Cari:",
                "lengthMenu": "Tampilkan _MENU_ ",
                "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                "infoEmpty": "Menampilkan 0 sampai 0 dari 0 data",
                "infoFiltered": "(difilter dari _MAX_ total data)",
                "paginate": {
                    "first": "Pertama",
                    "last": "Terakhir",
                    "next": "Selanjutnya",
                    "previous": "Sebelumnya"
                },
                "emptyTable": "Tidak ada data yang tersedia",
                "zeroRecords": "Tidak ada data yang cocok"
            },
            "columnDefs": [
                { "orderable": false, "targets": 5 } // Status column
            ]
        });
    } else if (!hasData) {
        console.log('Table is empty, DataTables not initialized');
    }
});
</script>
@endpush