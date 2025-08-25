@extends('admin.layouts.app')

@section('title', 'Daftar Obat Kadaluarsa')

@section('content')
   <!-- Page Header -->
        <div class="page-header">
             <div class="page-header-title">
                <h2 class="mb-0 px-3">Daftar Obat Kadaluarsa</h2>
            </div>
        </div>

        <!-- Alert Messages -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>Berhasil!</strong> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Error!</strong> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- Main Content -->
        <div class="row">
            <div class="col-md-12">
                <div class="card tbl-card">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        <h5 class="mb-0">Data Obat Kadaluarsa</h5>
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-outline-secondary" onclick="window.location.reload()">
                                <i class="ti ti-refresh"></i> Refresh
                            </button>
                            <a href="{{ route('obat.index') }}" class="btn btn-outline-primary">
                                <i class="ti ti-arrow-left"></i> Kembali ke Daftar Obat
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        @if($expiredObats->count() > 0)
                            <div class="alert alert-warning" role="alert">
                                <i class="ti ti-alert-triangle me-2"></i>
                                <strong>Peringatan!</strong> Ditemukan {{ $expiredObats->count() }} obat yang telah kadaluarsa. 
                                Segera lakukan tindakan untuk menghapus obat yang sudah tidak layak konsumsi.
                            </div>
                        @endif

                        <div class="table-responsive">
                            <table class="table table-hover table-borderless mb-0 custom-table" id="expiredObatTable">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>NAMA OBAT</th>
                                        <th>KATEGORI</th>
                                        <th>BRAND</th>
                                        <th>STOK</th>
                                        <th>SUPPLIER</th>
                                        <th>TANGGAL KADALUARSA</th>
                                        <th>LAMA KADALUARSA</th>
                                        <th>STATUS</th>
                                        <th class="text-center">AKSI</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($expiredObats as $obat)
                                        <tr>
                                            <td>
                                                <a href="{{ route('admin.obat.show', $obat->id_obat) }}" class="text-muted">
                                                    {{ $obat->id_obat }}
                                                </a>
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    @if($obat->image_url)
                                                        <img src="{{ $obat->image_url }}" alt="{{ $obat->nama_obat }}" 
                                                             class="rounded me-2" style="width: 32px; height: 32px; object-fit: cover;">
                                                    @else
                                                        <div class="bg-light rounded me-2 d-flex align-items-center justify-content-center" 
                                                             style="width: 32px; height: 32px;">
                                                            <i class="ti ti-pill text-muted"></i>
                                                        </div>
                                                    @endif
                                                    <div>
                                                        <h6 class="mb-0">{{ $obat->nama_obat }}</h6>
                                                        <small class="text-muted">{{ $obat->satuan }}</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="badge bg-light-primary">{{ $obat->kategori }}</span>
                                            </td>
                                            <td>{{ $obat->brand }}</td>
                                            <td>
                                                <span class="d-flex align-items-center gap-2">
                                                    <i class="fas fa-circle text-danger f-10"></i>
                                                    <span class="text-danger fw-bold">{{ $obat->stok }}</span>
                                                </span>
                                                @if($obat->stok > 0)
                                                    <small class="text-danger d-block">{{ $obat->stok }} unit tersisa</small>
                                                @else
                                                    <small class="text-muted d-block">Stok habis</small>
                                                @endif
                                            </td>
                                            <td>
                                                @if($obat->supplier)
                                                    <span class="text-muted">{{ $obat->supplier->nama_supplier ?? 'N/A' }}</span>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="text-danger fw-bold">
                                                    {{ $obat->tanggal_kadaluarsa->format('d/m/Y') }}
                                                </div>
                                          
                                            </td>
                                            <td>
                                                <span class="badge bg-danger">
                                                    <i class="ti ti-alert-circle me-1"></i>
                                                    {{ $obat->tanggal_kadaluarsa->diffForHumans() }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge bg-danger">
                                                    <i class="ti ti-alert-triangle me-1"></i>
                                                    KADALUARSA
                                                </span>
                                            </td>
                                            <td class="text-center">
                                                @if(auth()->user()->role === 'superadmin')
                                                    <div class="btn-group" role="group">
                                                        <button type="button" 
                                                                class="btn btn-warning btn-sm" 
                                                                data-bs-toggle="tooltip" 
                                                                title="Hapus Obat (Soft Delete)"
                                                                onclick="confirmDeleteExpired({{ $obat->id_obat }}, '{{ $obat->nama_obat }}', '{{ $obat->tanggal_kadaluarsa->format('d/m/Y') }}', false)">
                                                            <i class="ti ti-archive"></i>
                                                        </button>
                                                        <button type="button" 
                                                                class="btn btn-danger btn-sm" 
                                                                data-bs-toggle="tooltip" 
                                                                title="Hapus Paksa (Meski Ada Transaksi)"
                                                                onclick="confirmDeleteExpired({{ $obat->id_obat }}, '{{ $obat->nama_obat }}', '{{ $obat->tanggal_kadaluarsa->format('d/m/Y') }}', true)">
                                                            <i class="ti ti-trash"></i>
                                                        </button>
                                                    </div>
                                                @else
                                                    <span class="text-muted small">Akses Terbatas</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="10" class="text-center py-4">
                                                <div class="text-muted">
                                                    <i class="ti ti-check-circle fs-1 d-block mb-2 text-success opacity-50"></i>
                                                    <h6 class="text-success">Tidak Ada Obat Kadaluarsa</h6>
                                                    <p class="mb-0">Semua obat dalam kondisi baik dan belum kadaluarsa</p>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                    @if($expiredObats->count() > 0)
                    <div class="card-footer">
                        <div class="row align-items-center">
                            <div class="col-sm-6">
                                <p class="mb-0 text-muted">Menampilkan {{ $expiredObats->count() }} obat kadaluarsa</p>
                            </div>
                            <div class="col-sm-6 text-end">
                                <small class="text-danger">
                                    <i class="ti ti-alert-triangle me-1"></i>
                                    Total Stok Kadaluarsa: {{ $expiredObats->sum('stok') }} unit
                                </small>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Quick Stats for Expired Medicines -->
        {{-- @if($expiredObats->count() > 0)
        <div class="row mt-3">
            <div class="col-sm-6 col-lg-3">
                <div class="card border-danger">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-8">
                                <h4 class="mb-1 text-danger">{{ $expiredObats->count() }}</h4>
                                <p class="text-muted mb-0">Total Obat Kadaluarsa</p>
                            </div>
                            <div class="col-4 text-end">
                                <i class="ti ti-alert-circle text-danger fs-1"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card border-warning">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-8">
                                <h4 class="mb-1 text-warning">{{ $expiredObats->sum('stok') }}</h4>
                                <p class="text-muted mb-0">Total Unit Kadaluarsa</p>
                            </div>
                            <div class="col-4 text-end">
                                <i class="ti ti-package text-warning fs-1"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card border-info">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-8">
                                <h4 class="mb-1 text-info">{{ $expiredObats->unique('kategori')->count() }}</h4>
                                <p class="text-muted mb-0">Kategori Terdampak</p>
                            </div>
                            <div class="col-4 text-end">
                                <i class="ti ti-category text-info fs-1"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card border-secondary">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-8">
                                <h4 class="mb-1 text-secondary">{{ $expiredObats->unique('id_supplier')->count() }}</h4>
                                <p class="text-muted mb-0">Supplier Terdampak</p>
                            </div>
                            <div class="col-4 text-end">
                                <i class="ti ti-truck text-secondary fs-1"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif --}}
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteExpiredModal" tabindex="-1" aria-labelledby="deleteExpiredModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header border-danger">
                <h5 class="modal-title text-danger" id="deleteExpiredModalLabel">
                    <i class="ti ti-alert-triangle me-2"></i>Konfirmasi Hapus Obat Kadaluarsa
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-danger" role="alert">
                    <i class="ti ti-alert-circle me-2"></i>
                    <strong>Peringatan!</strong> Obat ini telah kadaluarsa dan tidak layak untuk dikonsumsi.
                </div>
                <div id="deleteTypeInfo">
                    <!-- Will be populated by JavaScript -->
                </div>
                <p>Apakah Anda yakin ingin menghapus obat kadaluarsa berikut?</p>
                <div class="bg-light p-3 rounded">
                    <p class="mb-1"><strong>Nama Obat:</strong> <span id="expiredObatName"></span></p>
                    <p class="mb-0"><strong>Tanggal Kadaluarsa:</strong> <span id="expiredObatDate" class="text-danger"></span></p>
                </div>
                <div id="deleteWarning" class="mt-2">
                    <!-- Will be populated by JavaScript -->
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <form id="deleteExpiredForm" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="ti ti-trash me-1"></i>Hapus Obat Kadaluarsa
                    </button>
                </form>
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
    background-color: rgba(220, 53, 69, 0.04);
}

.badge.bg-light-primary {
    background-color: rgba(0, 123, 255, 0.1) !important;
    color: #007bff;
}

.f-10 {
    font-size: 10px;
}

.border-danger {
    border-color: #dc3545 !important;
}

.border-warning {
    border-color: #ffc107 !important;
}

.border-info {
    border-color: #17a2b8 !important;
}

.border-secondary {
    border-color: #6c757d !important;
}

.card.border-danger,
.card.border-warning,
.card.border-info,
.card.border-secondary {
    border-width: 2px;
}
</style>
@endpush

@push('page-scripts')
<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<script>
function confirmDeleteExpired(id, name, expiryDate, isForceDelete = false) {
    document.getElementById('expiredObatName').textContent = name;
    document.getElementById('expiredObatDate').textContent = expiryDate;
    
    const deleteTypeInfo = document.getElementById('deleteTypeInfo');
    const deleteWarning = document.getElementById('deleteWarning');
    const deleteForm = document.getElementById('deleteExpiredForm');
    const submitButton = deleteForm.querySelector('button[type="submit"]');
    
    if (isForceDelete) {
        // Force delete setup
        deleteForm.action = "{{ route('obat.forceDeleteExpired', ':id') }}".replace(':id', id);
        deleteForm.innerHTML = `
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">
                <i class="ti ti-trash me-1"></i>Hapus Paksa
            </button>
        `;
        
        deleteTypeInfo.innerHTML = `
            <div class="alert alert-warning" role="alert">
                <i class="ti ti-alert-triangle me-2"></i>
                <strong>Mode: HAPUS PAKSA</strong><br>
                Obat akan dihentikan meski memiliki riwayat transaksi.
            </div>
        `;
        
        deleteWarning.innerHTML = `
            <p class="text-warning small">
                <strong>Catatan:</strong> Jika obat memiliki riwayat transaksi, obat akan ditandai sebagai "DIHENTIKAN" 
                dengan stok direset ke 0. Data transaksi historis tetap terjaga untuk audit.
            </p>
        `;
    } else {
        // Regular delete setup
        deleteForm.action = "{{ route('admin.obat.destroy', ':id') }}".replace(':id', id);
        deleteForm.innerHTML = `
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-warning">
                <i class="ti ti-archive me-1"></i>Hapus Obat
            </button>
        `;
        
        deleteTypeInfo.innerHTML = `
            <div class="alert alert-info" role="alert">
                <i class="ti ti-info-circle me-2"></i>
                <strong>Mode: HAPUS AMAN</strong><br>
                Sistem akan mengecek riwayat transaksi terlebih dahulu.
            </div>
        `;
        
        deleteWarning.innerHTML = `
            <p class="text-muted small">
                Jika obat memiliki riwayat transaksi, stok akan direset ke 0 dan obat ditandai sebagai tidak aktif. 
                Jika tidak ada transaksi, obat akan dihapus permanen.
            </p>
        `;
    }
    
    new bootstrap.Modal(document.getElementById('deleteExpiredModal')).show();
}

// Initialize tooltips
document.addEventListener('DOMContentLoaded', function() {
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});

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
// Wait for page to fully load
$(document).ready(function() {
    console.log('jQuery loaded:', typeof $ !== 'undefined');
    console.log('DataTables loaded:', typeof $.fn.DataTable !== 'undefined');
    
    // Check if table has data rows (not just empty state)
    var hasData = $('#expiredObatTable tbody tr').length > 0 && !$('#expiredObatTable tbody tr td[colspan]').length;
    
    if (typeof $.fn.DataTable !== 'undefined' && hasData) {
        $('#expiredObatTable').DataTable({
            "paging": true,
            "pageLength": 10,
            "info": true,
            "lengthChange": true,
            "ordering": true,
            "searching": true,
            "responsive": true,
            "order": [[ 6, "asc" ]], // Sort by expiry date (oldest first)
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
                "emptyTable": "Tidak ada obat kadaluarsa",
                "zeroRecords": "Tidak ada data yang cocok"
            },
            "columnDefs": [
                { "orderable": false, "targets": 9 } // Disable sorting on action column
            ]
        });
    } else if (!hasData) {
        console.log('Table is empty, DataTables not initialized to prevent column mismatch');
    } else {
        console.error('DataTables not loaded!');
    }
});
</script>
@endpush