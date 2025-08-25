@extends('admin.layouts.app')

@section('title', 'Daftar Obat')

@section('content')
   <!-- Page Header -->
        <div class="page-header">
             <div class="page-header-title">
                <h2 class="mb-0 px-3">Daftar Obat</h2>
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
                        <h5 class="mb-0">Data Obat</h5>
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-outline-secondary" onclick="window.location.reload()">
                                <i class="ti ti-refresh"></i> Refresh
                            </button>
                             {{-- @if(auth()->user()->role === 'superadmin') --}}
                            <a href="{{ route('admin.obat.create') }}" class="btn btn-primary">
                                <i class="ti ti-plus"></i> Tambah Obat
                            </a>
                            {{-- @endif --}}
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover table-borderless mb-0 custom-table" id="obatTable">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>NAMA OBAT</th>
                                        <th>KATEGORI</th>
                                        <th>BRAND</th>
                                        <th>STOK</th>
                                        <th>HARGA JUAL</th>
                                        <th>SUPPLIER</th>
                                        <th>TANGGAL KADALUARSA</th>
                                        <th>STATUS KADALUARSA</th>
                                        <th class="text-center">AKSI</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($obats as $obat)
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
                                                    @if($obat->stok <= 10)
                                                        <i class="fas fa-circle text-danger f-10"></i>
                                                        <span class="text-danger fw-bold">{{ $obat->stok }}</span>
                                                    @elseif($obat->stok <= 50)
                                                        <i class="fas fa-circle text-warning f-10"></i>
                                                        <span class="text-warning fw-bold">{{ $obat->stok }}</span>
                                                    @else
                                                        <i class="fas fa-circle text-success f-10"></i>
                                                        <span class="text-success fw-bold">{{ $obat->stok }}</span>
                                                    @endif
                                                </span>
                                            </td>
                                            <td class="text-end">
                                                <strong>Rp {{ number_format($obat->harga_jual, 0, ',', '.') }}</strong>
                                                <br>
                                                <small class="text-muted">Beli: Rp {{ number_format($obat->harga_beli, 0, ',', '.') }}</small>
                                            </td>
                                            <td>
                                                @if($obat->supplier)
                                                    <span class="text-muted">{{ $obat->supplier->nama_supplier ?? 'N/A' }}</span>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($obat->tanggal_kadaluarsa)
                                                    {{ $obat->tanggal_kadaluarsa->format('d/m/Y') }}
                                                    <br>
                                                    <small class="text-muted">
                                                        @if($obat->isExpired())
                                                            <i class="ti ti-alert-circle text-danger"></i>
                                                            {{ $obat->tanggal_kadaluarsa->diffForHumans() }}
                                                        @elseif($obat->isAboutToExpire())
                                                            <i class="ti ti-clock text-warning"></i>
                                                            {{ $obat->tanggal_kadaluarsa->diffForHumans() }}
                                                        @else
                                                            <i class="ti ti-check text-success"></i>
                                                            {{ $obat->tanggal_kadaluarsa->diffForHumans() }}
                                                        @endif
                                                    </small>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="badge {{ $obat->getExpiryStatusClass() }}">
                                                    {{ $obat->getExpiryStatus() }}
                                                </span>
                                                @if($obat->stok <= 0)
                                                    <br><span class="badge bg-danger mt-1">Stok Habis</span>
                                                @elseif($obat->stok <= 10)
                                                    <br><span class="badge bg-warning mt-1">Stok Rendah</span>
                                                @endif
                                            </td>
                                            <td class="text-center px">
                                                <div class="btn-group" role="group">
                                                    <a href="{{ route('admin.obat.show', $obat->id_obat) }}" 
                                                       class="btn btn-outline-info btn-sm" 
                                                       data-bs-toggle="tooltip" 
                                                       title="Lihat Detail">
                                                        <i class="ti ti-eye"></i>
                                                    </a>
                                                    <div class="px-1"></div>
                                                    {{-- <a href="{{ route('admin.obat.edit', $obat->id_obat) }}" 
                                                       class="btn btn-outline-warning btn-sm" 
                                                       data-bs-toggle="tooltip" 
                                                       title="Edit Obat">
                                                        <i class="ti ti-edit"></i>
                                                    </a> --}}
                                                    @if(auth()->user()->role === 'superadmin')
                                                    <button type="button" 
                                                            class="btn btn-outline-danger btn-sm" 
                                                            data-bs-toggle="tooltip" 
                                                            title="Hapus Obat"
                                                            onclick="confirmDelete({{ $obat->id_obat }}, '{{ $obat->nama_obat }}')">
                                                        <i class="ti ti-trash"></i>
                                                    </button>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="10" class="text-center py-4">
                                                <div class="text-muted">
                                                    <i class="ti ti-pill fs-1 d-block mb-2 opacity-50"></i>
                                                    <h6>Belum ada data obat</h6>
                                                    <p class="mb-0">Klik tombol "Tambah Obat" untuk menambahkan obat baru</p>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                    {{-- @if($obats->count() > 0)
                    <div class="card-footer">
                        <div class="row align-items-center">
                            <div class="col-sm-6">
                                <p class="mb-0 text-muted">Menampilkan {{ $obats->count() }} data obat</p>
                            </div>
                            <div class="col-sm-6 text-end">
                                <small class="text-muted">Total: {{ $obats->count() }} obat</small>
                            </div>
                        </div>
                    </div>
                    @endif --}}
                </div>
            </div>
        </div>

        <!-- Quick Stats -->
        <div class="row mt-3">
            <div class="col-sm-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-8">
                                <h4 class="mb-1">{{ $obats->count() }}</h4>
                                <p class="text-muted mb-0">Total Obat</p>
                            </div>
                            <div class="col-4 text-end">
                                <i class="ti ti-pill text-primary fs-1"></i>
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
                                <h4 class="mb-1">{{ $obats->filter(fn($obat) => $obat->isExpired())->count() }}</h4>
                                <p class="text-muted mb-0">Kadaluarsa</p>
                            </div>
                            <div class="col-4 text-end">
                                <i class="ti ti-alert-circle text-danger fs-1"></i>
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
                                <h4 class="mb-1">{{ $obats->filter(fn($obat) => $obat->isAboutToExpire())->count() }}</h4>
                                <p class="text-muted mb-0">Akan Kadaluarsa</p>
                            </div>
                            <div class="col-4 text-end">
                                <i class="ti ti-clock text-warning fs-1"></i>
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
                                <h4 class="mb-1">{{ $obats->filter(fn($obat) => !$obat->isExpired() && !$obat->isAboutToExpire())->count() }}</h4>
                                <p class="text-muted mb-0">Aman</p>
                            </div>
                            <div class="col-4 text-end">
                                <i class="ti ti-check text-success fs-1"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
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
                <p>Apakah Anda yakin ingin menghapus obat <strong id="obatName"></strong>?</p>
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
    document.getElementById('obatName').textContent = name;
    document.getElementById('deleteForm').action = "{{ route('admin.obat.destroy', ':id') }}".replace(':id', id);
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
    var hasData = $('#obatTable tbody tr').length > 0 && !$('#obatTable tbody tr td[colspan]').length;
    
    if (typeof $.fn.DataTable !== 'undefined' && hasData) {
        $('#obatTable').DataTable({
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