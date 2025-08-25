@extends('admin.layouts.app')

@section('title', 'Daftar Penjualan')

@section('content')
    <!-- Page Header -->
    <div class="page-header">
        <div class="page-header-title">
            <h2 class="mb-0 px-3">Daftar Penjualan</h2>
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
                    <h5 class="mb-0">Data Penjualan</h5>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-outline-secondary" onclick="window.location.reload()">
                            <i class="ti ti-refresh"></i> Refresh
                        </button>
                             <a href="{{route('penjualan.create')}}" class="btn btn-primary">
                                <i class="ti ti-plus"></i> Tambah Transaksi
                            </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover table-borderless mb-0 custom-table" id="penjualanTable">
                            <thead>
                                <tr>
                                    <th>ID PENJUALAN</th>
                                    <th>TANGGAL</th>
                                    <th>PELANGGAN</th>
                                    <th>JUMLAH ITEM</th>
                                    <th>TOTAL HARGA</th>
                                    <th>DISKON</th>
                                    <th>TOTAL BAYAR</th>
                                    <th>STATUS</th>
                                    <th class="text-center">AKSI</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($penjualans as $penjualan)
                                    @php
                                        $totalBayar = $penjualan->total_harga - $penjualan->diskon;
                                        $totalItem = $penjualan->penjualanDetail->sum('jumlah');
                                    @endphp
                                    <tr>
                                        <td>
                                            <a href="{{ route('penjualan.show', $penjualan->id_penjualan) }}" class="text-primary fw-bold">
                                                #{{ $penjualan->id_penjualan }}
                                            </a>
                                        </td>
                                        <td>
                                            <div>
                                                <strong>{{ $penjualan->tanggal->format('d/m/Y') }}</strong>
                                                <br>
                                                <small class="text-muted">{{ $penjualan->created_at ? $penjualan->created_at->format('H:i') : '-' }}</small>
                                            </div>
                                        </td>
                                        <td>
                                            @if($penjualan->pelanggan)
                                                <div>
                                                    <h6 class="mb-0">{{ $penjualan->pelanggan->nama }}</h6>
                                                    <small class="text-muted">{{ $penjualan->pelanggan->telepon ?? '-' }}</small>
                                                </div>
                                            @else
                                                <span class="text-muted">Pelanggan Umum</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge bg-light-info">
                                                {{ $totalItem }} item
                                            </span>
                                            <br>
                                            <small class="text-muted">{{ $penjualan->penjualanDetail->count() }} jenis obat</small>
                                        </td>
                                        <td class="text-end">
                                            <strong>Rp {{ number_format($penjualan->total_harga, 0, ',', '.') }}</strong>
                                        </td>
                                        <td class="text-end">
                                            @if($penjualan->diskon > 0)
                                                <span class="text-success">
                                                    -Rp {{ number_format($penjualan->diskon, 0, ',', '.') }}
                                                </span>
                                                <br>
                                                <small class="text-muted">
                                                    {{ number_format(($penjualan->diskon / $penjualan->total_harga) * 100, 1) }}%
                                                </small>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td class="text-end">
                                            <strong class="text-primary">Rp {{ number_format($totalBayar, 0, ',', '.') }}</strong>
                                        </td>
                                        <td>
                                            <select class="form-select form-select-sm status-select" 
                                                    data-id="{{ $penjualan->id_penjualan }}"
                                                    data-current-status="{{ $penjualan->status }}">
                                                @foreach(\App\Models\Penjualan::getStatusOptions() as $key => $label)
                                                    <option value="{{ $key }}" 
                                                            {{ $penjualan->status === $key ? 'selected' : '' }}>
                                                        {{ $label }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <div class="mt-1">
                                                <span class="badge {{ $penjualan->getStatusBadgeClass() }}" id="status-badge-{{ $penjualan->id_penjualan }}">
                                                    {{ $penjualan->getStatusLabel() }}
                                                </span>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('penjualan.show', $penjualan->id_penjualan) }}" 
                                                   class="btn btn-outline-info btn-sm" 
                                                   data-bs-toggle="tooltip" 
                                                   title="Lihat Detail">
                                                    <i class="ti ti-eye"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="text-center py-4">
                                            <div class="text-muted">
                                                <i class="ti ti-shopping-cart fs-1 d-block mb-2 opacity-50"></i>
                                                <h6>Belum ada data penjualan</h6>
                                                <p class="mb-0">Data penjualan akan muncul setelah ada transaksi</p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                
                {{-- @if($penjualans->count() > 0)
                <div class="card-footer">
                    <div class="row align-items-center">
                        <div class="col-sm-6">
                            <p class="mb-0 text-muted">Menampilkan {{ $penjualans->count() }} data penjualan</p>
                        </div>
                        <div class="col-sm-6 text-end">
                            <small class="text-muted">
                                Total Omzet: Rp {{ number_format($totalOmzet, 0, ',', '.') }}
                            </small>
                        </div>
                    </div>
                </div>
                @endif --}}
            </div>
        </div>
    </div>

    <!-- Quick Stats -->
    @if($penjualans->count() > 0)
    <div class="row mt-3">
        <div class="col-sm-6 col-lg-3">
            <div class="card">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-8">
                            <h4 class="mb-1">{{ $penjualans->count() }}</h4>
                            <p class="text-muted mb-0">Total Transaksi</p>
                        </div>
                        <div class="col-4 text-end">
                            <i class="ti ti-shopping-cart text-primary fs-1"></i>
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
                            <h4 class="mb-1">{{ $todayCount }}</h4>
                            <p class="text-muted mb-0">Hari Ini</p>
                        </div>
                        <div class="col-4 text-end">
                            <i class="ti ti-calendar text-success fs-1"></i>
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
                            <h4 class="mb-1">{{ $totalItems }}</h4>
                            <p class="text-muted mb-0">Total Item Terjual</p>
                        </div>
                        <div class="col-4 text-end">
                            <i class="ti ti-package text-warning fs-1"></i>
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
                            <h4 class="mb-1">Rp {{ number_format($totalOmzet / 1000, 0) }}K</h4>
                            <p class="text-muted mb-0">Total Omzet</p>
                        </div>
                        <div class="col-4 text-end">
                            <i class="ti ti-currency-dollar text-info fs-1"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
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

.badge.bg-light-info {
    background-color: rgba(23, 162, 184, 0.1) !important;
    color: #17a2b8;
}

.badge.bg-light-primary {
    background-color: rgba(0, 123, 255, 0.1) !important;
    color: #007bff;
}

.text-primary {
    color: #007bff !important;
}

.fw-bold {
    font-weight: bold !important;
}

/* Status Badge Styles */
.badge.bg-warning {
    background-color: #ffc107 !important;
    color: #000;
}

.badge.bg-info {
    background-color: #17a2b8 !important;
    color: #fff;
}

.badge.bg-success {
    background-color: #28a745 !important;
    color: #fff;
}

.badge.bg-danger {
    background-color: #dc3545 !important;
    color: #fff;
}

.badge.bg-secondary {
    background-color: #6c757d !important;
    color: #fff;
}

/* Status Select Styling */
.status-select {
    min-width: 120px;
}

.status-select:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}
</style>
@endpush

@push('page-scripts')
<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<script>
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

// Handle status change
document.addEventListener('DOMContentLoaded', function() {
    const statusSelects = document.querySelectorAll('.status-select');
    
    statusSelects.forEach(function(select) {
        select.addEventListener('change', function() {
            const penjualanId = this.dataset.id;
            const newStatus = this.value;
            const currentStatus = this.dataset.currentStatus;
            
            // Show confirmation
            if (confirm(`Apakah Anda yakin ingin mengubah status menjadi "${this.options[this.selectedIndex].text}"?`)) {
                updatePenjualanStatus(penjualanId, newStatus, this);
            } else {
                // Reset to original value if cancelled
                this.value = currentStatus;
            }
        });
    });
});

function updatePenjualanStatus(penjualanId, newStatus, selectElement) {
    // Show loading state
    selectElement.disabled = true;
    
    fetch(`/penjualan/${penjualanId}/status`, {
        method: 'PATCH',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Accept': 'application/json'
        },
        body: JSON.stringify({
            status: newStatus
        })
    })
    .then(response => response.json())
    .then(data => {
        selectElement.disabled = false;
        
        if (data.success) {
            // Update badge
            const badge = document.getElementById(`status-badge-${penjualanId}`);
            if (badge) {
                badge.textContent = data.status;
                badge.className = `badge ${data.statusClass}`;
            }
            
            // Update current status data attribute
            selectElement.dataset.currentStatus = newStatus;
            
            // Show success message
            showAlert('success', data.message);
        } else {
            // Reset select to original value on error
            selectElement.value = selectElement.dataset.currentStatus;
            showAlert('danger', data.message);
        }
    })
    .catch(error => {
        selectElement.disabled = false;
        selectElement.value = selectElement.dataset.currentStatus;
        console.error('Error:', error);
        showAlert('danger', 'Terjadi kesalahan saat mengubah status');
    });
}

function showAlert(type, message) {
    // Create alert element
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
    alertDiv.innerHTML = `
        <strong>${type === 'success' ? 'Berhasil!' : 'Error!'}</strong> ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    `;
    
    // Insert at the top of the content
    const pageHeader = document.querySelector('.page-header');
    pageHeader.insertAdjacentElement('afterend', alertDiv);
    
    // Auto hide after 5 seconds
    setTimeout(function() {
        if (alertDiv.parentNode) {
            const bsAlert = new bootstrap.Alert(alertDiv);
            bsAlert.close();
        }
    }, 5000);
}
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
    var hasData = $('#penjualanTable tbody tr').length > 0 && !$('#penjualanTable tbody tr td[colspan]').length;
    
    if (typeof $.fn.DataTable !== 'undefined' && hasData) {
        $('#penjualanTable').DataTable({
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
            }
        });
    } else if (!hasData) {
        console.log('Table is empty, DataTables not initialized to prevent column mismatch');
    } else {
        console.error('DataTables not loaded!');
    }
});
</script>
@endpush