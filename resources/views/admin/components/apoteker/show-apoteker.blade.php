@extends('admin.layouts.app')
@section('title', 'Detail Apoteker')
@section('content')
<div class="card-header mb-3">
    <h5>Detail Data Apoteker</h5>
</div>

<div class="row">
    <!-- Profile Card -->
    <div class="col-md-8">
        <div class="card tbl-card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 text-center">
                        <div class="bg-light rounded d-flex align-items-center justify-content-center mx-auto mb-3" 
                             style="width: 120px; height: 120px;">
                            <i class="ti ti-user-md text-primary" style="font-size: 60px;"></i>
                        </div>
                        <h5 class="mb-1">{{ $apoteker->name }}</h5>
                        <p class="text-muted mb-0">{{ $apoteker->role === 'apoteker' ? 'Apoteker' : ucfirst($apoteker->role) }}</p>
                        <span class="badge bg-success mt-2">Aktif</span>
                    </div>
                    <div class="col-md-8">
                        <h6 class="mb-3">Informasi Personal</h6>
                        <table class="table table-borderless">
                            <tr>
                                <td width="40%" class="text-muted">Email:</td>
                                <td><strong>{{ $apoteker->email }}</strong></td>
                            </tr>
                            <tr>
                                <td class="text-muted">Nomor Telepon:</td>
                                <td><strong>{{ $apoteker->phone ?? '-' }}</strong></td>
                            </tr>
                            <tr>
                                <td class="text-muted">Username:</td>
                                <td><strong>{{ $apoteker->username ?? '-' }}</strong></td>
                            </tr>
                            <tr>
                                <td class="text-muted">Alamat:</td>
                                <td><strong>{{ $apoteker->address ?? '-' }}</strong></td>
                            </tr>
                            <tr>
                                <td class="text-muted">Tanggal Bergabung:</td>
                                <td><strong>{{ $apoteker->created_at ? $apoteker->created_at->format('d F Y, H:i') : '-' }}</strong></td>
                            </tr>
                            <tr>
                                <td class="text-muted">Terakhir Diubah:</td>
                                <td><strong>{{ $apoteker->updated_at ? $apoteker->updated_at->format('d F Y, H:i') : '-' }}</strong></td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Action Card -->
    <div class="col-md-4">
        <div class="card tbl-card">
            <div class="card-header">
                <h6 class="mb-0">Aksi</h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.apoteker.edit', $apoteker->id) }}" class="btn btn-warning">
                        <i class="ti ti-edit"></i> Edit Data Apoteker
                    </a>
                    <button type="button" class="btn btn-danger" onclick="confirmDelete({{ $apoteker->id }}, '{{ $apoteker->name }}')">
                        <i class="ti ti-trash"></i> Hapus Apoteker
                    </button>
                    <hr>
                    <a href="{{ route('admin.apoteker.index') }}" class="btn btn-secondary">
                        <i class="ti ti-arrow-left"></i> Kembali ke Daftar
                    </a>
                </div>
            </div>
        </div>

        <!-- Stats Card -->
        <div class="card tbl-card mt-3">
            <div class="card-header">
                <h6 class="mb-0">Statistik</h6>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-6">
                        <div class="border-end">
                            <h4 class="text-primary mb-1">{{ $apoteker->created_at->diffInDays(now()) }}</h4>
                            <p class="text-muted mb-0 small">Hari Bergabung</p>
                        </div>
                    </div>
                    <div class="col-6">
                        <h4 class="text-success mb-1">
                            @if($apoteker->phone)
                                <i class="ti ti-check"></i>
                            @else
                                <i class="ti ti-x"></i>
                            @endif
                        </h4>
                        <p class="text-muted mb-0 small">Ada Kontak</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Additional Information -->
@if($apoteker->address)
<div class="row mt-3">
    <div class="col-12">
        <div class="card tbl-card">
            <div class="card-header">
                <h6 class="mb-0">Informasi Tambahan</h6>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label text-muted">Alamat Lengkap:</label>
                    <p class="mb-0">{{ $apoteker->address }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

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
                <p class="text-muted small">Tindakan ini tidak dapat dibatalkan dan akan menghapus semua data terkait.</p>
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
<style>
.tbl-card {
    box-shadow: 0 2px 6px 0 rgba(67, 89, 113, 0.12);
}

.badge.bg-light-primary {
    background-color: rgba(0, 123, 255, 0.1) !important;
    color: #007bff;
}

.table-borderless td {
    padding: 0.5rem 0;
}
</style>
@endpush

@push('scripts')
<script>
function confirmDelete(id, name) {
    document.getElementById('apotekerName').textContent = name;
    document.getElementById('deleteForm').action = "{{ route('admin.apoteker.destroy', ':id') }}".replace(':id', id);
    new bootstrap.Modal(document.getElementById('deleteModal')).show();
}
</script>
@endpush