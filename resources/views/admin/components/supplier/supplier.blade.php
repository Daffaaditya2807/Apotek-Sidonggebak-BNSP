@extends('admin.layouts.app')

@section('title', 'Daftar Supplier')

@section('content')
   <!-- Page Header -->
        <div class="page-header">
             <div class="page-header-title">
                <h2 class="mb-0 px-3">Daftar Supplier</h2>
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
                        <h5 class="mb-0">Data Supplier</h5>
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-outline-secondary" onclick="window.location.reload()">
                                <i class="ti ti-refresh"></i> Refresh
                            </button>
                            <a href="{{ route('admin.supplier.create') }}" class="btn btn-primary">
                                <i class="ti ti-plus"></i> Tambah Supplier
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover table-borderless mb-0 custom-table" id="supplierTable">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>NAMA SUPPLIER</th>
                                        <th>KOTA</th>
                                        <th>TELEPON</th>
                                        <th>ALAMAT</th>
                                        <th>TANGGAL DAFTAR</th>
                                        <th class="text-center">AKSI</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($suppliers as $supplier)
                                        <tr>
                                            <td>
                                                <a href="{{ route('admin.supplier.show', $supplier->id_supplier) }}" class="text-muted">
                                                    {{ $supplier->id_supplier }}
                                                </a>
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="bg-light rounded me-2 d-flex align-items-center justify-content-center" 
                                                         style="width: 32px; height: 32px;">
                                                        <i class="ti ti-building-store text-primary"></i>
                                                    </div>
                                                    <div>
                                                        <h6 class="mb-0">{{ $supplier->nama_supplier }}</h6>
                                                        <small class="text-muted">{{ $supplier->obat()->count() }} obat tersedia</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="text-muted">{{ $supplier->kota }}</span>
                                            </td>
                                            <td>
                                                <span class="text-muted">{{ $supplier->telepon }}</span>
                                            </td>
                                            <td>
                                                <span class="text-muted">{{ Str::limit($supplier->alamat, 40) }}</span>
                                            </td>
                                            <td>
                                                {{ $supplier->created_at ? $supplier->created_at->format('d/m/Y') : '-' }}
                                                <br>
                                                <small class="text-muted">{{ $supplier->created_at ? $supplier->created_at->format('H:i') : '-' }}</small>
                                            </td>
                                            <td class="text-center">
                                                <div class="btn-group" role="group">
                                                    <a href="{{ route('admin.supplier.show', $supplier->id_supplier) }}" 
                                                       class="btn btn-outline-info btn-sm" 
                                                       data-bs-toggle="tooltip" 
                                                       title="Lihat Detail">
                                                        <i class="ti ti-eye"></i>
                                                    </a>
                                                    <div class="px-1"></div>
                                                    <a href="{{ route('admin.supplier.edit', $supplier->id_supplier) }}" 
                                                       class="btn btn-outline-warning btn-sm" 
                                                       data-bs-toggle="tooltip" 
                                                       title="Edit Supplier">
                                                        <i class="ti ti-edit"></i>
                                                    </a>
                                                    <div class="px-1"></div>
                                                    <button type="button" 
                                                            class="btn btn-outline-danger btn-sm" 
                                                            data-bs-toggle="tooltip" 
                                                            title="Hapus Supplier"
                                                            onclick="confirmDelete({{ $supplier->id_supplier }}, '{{ $supplier->nama_supplier }}')">
                                                        <i class="ti ti-trash"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center py-4">
                                                <div class="text-muted">
                                                    <i class="ti ti-building-store fs-1 d-block mb-2 opacity-50"></i>
                                                    <h6>Belum ada data supplier</h6>
                                                    <p class="mb-0">Klik tombol "Tambah Supplier" untuk menambahkan supplier baru</p>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Stats -->
        @if($suppliers->count() > 0)
        <div class="row mt-3">
            <div class="col-sm-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-8">
                                <h4 class="mb-1">{{ $suppliers->count() }}</h4>
                                <p class="text-muted mb-0">Total Supplier</p>
                            </div>
                            <div class="col-4 text-end">
                                <i class="ti ti-building-store text-primary fs-1"></i>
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
                                <h4 class="mb-1">{{ $suppliers->unique('kota')->count() }}</h4>
                                <p class="text-muted mb-0">Kota Berbeda</p>
                            </div>
                            <div class="col-4 text-end">
                                <i class="ti ti-map-pin text-warning fs-1"></i>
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
                                <h4 class="mb-1">{{ $suppliers->sum(function($supplier) { return $supplier->obat()->count(); }) }}</h4>
                                <p class="text-muted mb-0">Total Obat</p>
                            </div>
                            <div class="col-4 text-end">
                                <i class="ti ti-pill text-info fs-1"></i>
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
                                <h4 class="mb-1">{{ $suppliers->where('created_at', '>=', now()->subDays(30))->count() }}</h4>
                                <p class="text-muted mb-0">Baru (30 Hari)</p>
                            </div>
                            <div class="col-4 text-end">
                                <i class="ti ti-calendar-plus text-success fs-1"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteModalLabel">Konfirmasi Hapus</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin menghapus data supplier <strong id="supplierName"></strong>?</p>
                <p class="text-muted small">Tindakan ini tidak dapat dibatalkan.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <form id="deleteForm" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Hapus</button>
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
    background-color: rgba(0, 123, 255, 0.04);
}

.btn-group .btn {
    margin-right: 2px;
}

.btn-group .btn:last-child {
    margin-right: 0;
}

.badge.bg-light-primary {
    background-color: rgba(0, 123, 255, 0.1) !important;
    color: #007bff;
}

.f-10 {
    font-size: 10px;
}
</style>
@endpush

@push('page-scripts')
<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<script>
function confirmDelete(id, name) {
    document.getElementById('supplierName').textContent = name;
    document.getElementById('deleteForm').action = "{{ route('admin.supplier.destroy', ':id') }}".replace(':id', id);
    new bootstrap.Modal(document.getElementById('deleteModal')).show();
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
    var hasData = $('#supplierTable tbody tr').length > 0 && !$('#supplierTable tbody tr td[colspan]').length;
    
    if (typeof $.fn.DataTable !== 'undefined' && hasData) {
        $('#supplierTable').DataTable({
            "paging": true,
            "pageLength": 10,
            "info": true,
            "lengthChange": true,
            "ordering": true,
            "searching": true,
            "responsive": true,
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
                { "orderable": false, "targets": 6 } 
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