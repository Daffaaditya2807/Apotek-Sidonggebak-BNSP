@extends('admin.layouts.app')
@section('title', 'Edit Supplier')
@section('content')
<div class="card-header mb-3">
        <h5>Edit Data Supplier</h5>
        </div>
        <div class="card tbl-card p-3">
            <form action="{{ route('admin.supplier.update', $supplier->id_supplier) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row">
                    <!-- Nama Supplier -->
                    <div class="col-md-6 mb-3">
                        <label for="nama_supplier" class="form-label">Nama Supplier <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('nama_supplier') is-invalid @enderror" 
                               id="nama_supplier" name="nama_supplier" value="{{ old('nama_supplier', $supplier->nama_supplier) }}" required>
                        @error('nama_supplier')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Kota -->
                    <div class="col-md-6 mb-3">
                        <label for="kota" class="form-label">Kota <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('kota') is-invalid @enderror" 
                               id="kota" name="kota" value="{{ old('kota', $supplier->kota) }}" required>
                        @error('kota')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Telepon -->
                    <div class="col-md-6 mb-3">
                        <label for="telepon" class="form-label">Nomor Telepon <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('telepon') is-invalid @enderror" 
                               id="telepon" name="telepon" value="{{ old('telepon', $supplier->telepon) }}" 
                               placeholder="Contoh: 081234567890" required>
                        @error('telepon')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Alamat -->
                    <div class="col-12 mb-3">
                        <label for="alamat" class="form-label">Alamat Lengkap <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('alamat') is-invalid @enderror" 
                                  id="alamat" name="alamat" rows="4" 
                                  placeholder="Masukkan alamat lengkap supplier" required>{{ old('alamat', $supplier->alamat) }}</textarea>
                        @error('alamat')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('admin.supplier') }}" class="btn btn-secondary">
                        <i class="feather icon-arrow-left"></i> Kembali
                    </a>
                    <div>
                        <a href="{{ route('admin.supplier.show', $supplier->id_supplier) }}" class="btn btn-outline-info me-2">
                            <i class="feather icon-eye"></i> Lihat Detail
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="feather icon-save"></i> Update Data Supplier
                        </button>
                    </div>
                </div>
            </form>
        </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Format phone number
    const phoneInput = document.getElementById('telepon');
    phoneInput.addEventListener('input', function() {
        // Remove non-numeric characters
        let value = this.value.replace(/\D/g, '');
        
        // Limit to 20 digits (as per validation rule)
        if (value.length > 20) {
            value = value.slice(0, 20);
        }
        
        this.value = value;
    });

    // Auto-capitalize supplier name and city
    const namaSupplierInput = document.getElementById('nama_supplier');
    const kotaInput = document.getElementById('kota');
    
    [namaSupplierInput, kotaInput].forEach(input => {
        input.addEventListener('input', function() {
            // Capitalize first letter of each word
            this.value = this.value.replace(/\b\w/g, l => l.toUpperCase());
        });
    });
});
</script>
@endpush