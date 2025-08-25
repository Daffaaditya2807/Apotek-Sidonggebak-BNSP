@extends('admin.layouts.app')

@section('title', 'Daftar Apoteker')

@section('content')
   <!-- Page Header -->
        <div class="page-header">
             <div class="page-header-title">
                <h2 class="mb-0 px-3">Daftar Apoteker</h2>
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
                        <h5 class="mb-0">Data Apoteker</h5>
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-outline-secondary" onclick="window.location.reload()">
                                <i class="ti ti-refresh"></i> Refresh
                            </button>
                            <a href="{{ route('admin.apoteker.create') }}" class="btn btn-primary">
                                <i class="ti ti-plus"></i> Tambah Apoteker
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover table-borderless mb-0 custom-table" id="apotekerTable">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>NAMA APOTEKER</th>
                                        <th>EMAIL</th>
                                        <th>TELEPON</th>
                                        <th>ALAMAT</th>
                                        <th>TANGGAL BERGABUNG</th>
                                        {{-- <th>STATUS</th> --}}
                                        <th class="text-center">AKSI</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($apotekers as $apoteker)
                                        <tr>
                                            <td>
                                                <a href="{{ route('admin.apoteker.show', $apoteker->id) }}" class="text-muted">
                                                    {{ $apoteker->id }}
                                                </a>
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="bg-light rounded me-2 d-flex align-items-center justify-content-center" 
                                                         style="width: 32px; height: 32px;">
                                                        <i class="ti ti-user-md text-primary"></i>
                                                    </div>
                                                    <div>
                                                        <h6 class="mb-0">{{ $apoteker->name }}</h6>
                                                        <small class="text-muted">{{ $apoteker->username ?? 'No username' }}</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="text-muted">{{ $apoteker->email }}</span>
                                            </td>
                                            <td>
                                                <span class="text-muted">{{ $apoteker->phone ?? '-' }}</span>
                                            </td>
                                            <td>
                                                <span class="text-muted">{{ Str::limit($apoteker->address ?? '-', 30) }}</span>
                                            </td>
                                            <td>
                                                {{ $apoteker->created_at ? $apoteker->created_at->format('d/m/Y') : '-' }}
                                                <br>
                                                <small class="text-muted">{{ $apoteker->created_at ? $apoteker->created_at->format('H:i') : '-' }}</small>
                                            </td>
                                            {{-- <td>
                                                <span class="badge bg-success">Aktif</span>
                                            </td> --}}
                                            <td class="text-center">
                                                <div class="btn-group" role="group">
                                                    <a href="{{ route('admin.apoteker.show', $apoteker->id) }}" 
                                                       class="btn btn-outline-info btn-sm" 
                                                       data-bs-toggle="tooltip" 
                                                       title="Lihat Detail">
                                                        <i class="ti ti-eye"></i>
                                                    </a>
                                                    <div class="px-1"></div>
                                                    <a href="{{ route('admin.apoteker.edit', $apoteker->id) }}" 
                                                       class="btn btn-outline-warning btn-sm" 
                                                       data-bs-toggle="tooltip" 
                                                       title="Edit Apoteker">
                                                        <i class="ti ti-edit"></i>
                                                    </a>
                                                    <div class="px-1"></div>
                                                    <button type="button" 
                                                            class="btn btn-outline-danger btn-sm" 
                                                            data-bs-toggle="tooltip" 
                                                            title="Hapus Apoteker"
                                                            onclick="confirmDelete({{ $apoteker->id }}, '{{ $apoteker->name }}')">
                                                        <i class="ti ti-trash"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="8" class="text-center py-4">
                                                <div class="text-muted">
                                                    <i class="ti ti-user-md fs-1 d-block mb-2 opacity-50"></i>
                                                    <h6>Belum ada data apoteker</h6>
                                                    <p class="mb-0">Klik tombol "Tambah Apoteker" untuk menambahkan apoteker baru</p>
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
        @if($apotekers->count() > 0)
        <div class="row mt-3">
            <div class="col-sm-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-8">
                                <h4 class="mb-1">{{ $apotekers->count() }}</h4>
                                <p class="text-muted mb-0">Total Apoteker</p>
                            </div>
                            <div class="col-4 text-end">
                                <i class="ti ti-user-md text-primary fs-1"></i>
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
                                <h4 class="mb-1">{{ $apotekers->whereNotNull('address')->count() }}</h4>
                                <p class="text-muted mb-0">Ada Alamat</p>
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
                                <h4 class="mb-1">{{ $apotekers->whereNotNull('phone')->count() }}</h4>
                                <p class="text-muted mb-0">Ada Kontak</p>
                            </div>
                            <div class="col-4 text-end">
                                <i class="ti ti-phone text-info fs-1"></i>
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
                                <h4 class="mb-1">{{ $apotekers->count() }}</h4>
                                <p class="text-muted mb-0">Aktif</p>
                            </div>
                            <div class="col-4 text-end">
                                <i class="ti ti-check text-success fs-1"></i>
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
                <p>Apakah Anda yakin ingin menghapus data apoteker <strong id="apotekerName"></strong>?</p>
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
    document.getElementById('apotekerName').textContent = name;
    document.getElementById('deleteForm').action = "{{ route('admin.apoteker.destroy', ':id') }}".replace(':id', id);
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
    var hasData = $('#apotekerTable tbody tr').length > 0 && !$('#apotekerTable tbody tr td[colspan]').length;
    
    if (typeof $.fn.DataTable !== 'undefined' && hasData) {
        $('#apotekerTable').DataTable({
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