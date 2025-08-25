@extends('admin.layouts.app')

@section('content')
<div class="col-sm-12">
    <div class="card">
        <div class="card-header">
            <h5>Detail Obat</h5>
            <div class="d-flex gap-2">
                <a href="{{ route('obat.index') }}" class="btn btn-secondary btn-sm">
                    <i class="feather icon-arrow-left"></i> Kembali
                </a>
                
                @if(auth()->user()->role === 'superadmin')
                <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#editModal">
                    <i class="feather icon-edit"></i> Edit Data Obat
                </button>
                @endif
                
                @if(auth()->user()->role === 'apoteker')
                <button type="button" class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#editModal" 
                        onclick="showSpesifikasiForm()">
                    <i class="feather icon-file-text"></i> Edit Spesifikasi
                </button>
                @endif
                
                @if(auth()->user()->role === 'superadmin')
                <form action="{{ route('obat.destroy', $obat->id_obat) }}" method="POST" class="d-inline" 
                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus obat ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">
                        <i class="feather icon-trash-2"></i> Hapus
                    </button>
                </form>
                @endif
            </div>
        </div>
        <div class="card-body">
            <div class="row">
                <!-- Product Image -->
                <div class="col-lg-4 mb-4">
                    <div class="product-detail-image text-center">
                        @if($obat->image_url)
                            <img src="{{ asset($obat->image_url) }}" 
                                 alt="{{ $obat->nama_obat }}" 
                                 class="img-fluid rounded shadow-sm"
                                 style="max-height: 300px; object-fit: cover;">
                        @else
                            <div class="bg-light rounded d-flex align-items-center justify-content-center" 
                                 style="height: 200px;">
                                <i class="feather icon-image text-muted" style="font-size: 3rem;"></i>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Product Info -->
                <div class="col-lg-8">
                    <div class="product-detail-info">
                        <!-- Product Category -->
                        <div class="mb-3">
                            <span class="badge bg-primary">{{ $obat->kategori }}</span>
                            @if($obat->brand)
                                <span class="badge bg-secondary ms-2">{{ $obat->brand }}</span>
                            @endif
                        </div>

                        <!-- Product Title -->
                        <h2 class="product-title mb-3">{{ $obat->nama_obat }}</h2>

                        <!-- Expiry Status -->
                        <div class="mb-3">
                            <span class="badge {{ $obat->getExpiryStatusClass() }}">
                                {{ $obat->getExpiryStatus() }}
                                @if($obat->tanggal_kadaluarsa)
                                    - {{ $obat->tanggal_kadaluarsa->format('d/m/Y') }}
                                @endif
                            </span>
                        </div>

                        <!-- Product Description -->
                        @if($obat->deskripsi)
                        <div class="mb-4">
                            <h5>Deskripsi</h5>
                            <p class="text-muted">{{ $obat->deskripsi }}</p>
                        </div>
                        @endif

                        <!-- Product Specifications -->
                        <div class="product-specifications">
                            <h5 class="mb-3">Informasi Obat</h5>
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <tbody>
                                        <tr>
                                            <td class="fw-bold" style="width: 30%;">Satuan</td>
                                            <td>{{ $obat->satuan }}</td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold">Stok</td>
                                            <td>
                                                <span class="badge {{ $obat->stok <= 10 ? 'bg-danger' : ($obat->stok <= 50 ? 'bg-warning' : 'bg-success') }}">
                                                    {{ $obat->stok }} {{ $obat->satuan }}
                                                </span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold">Harga Beli</td>
                                            <td>Rp {{ number_format($obat->harga_beli, 0, ',', '.') }}</td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold">Harga Jual</td>
                                            <td>Rp {{ number_format($obat->harga_jual, 0, ',', '.') }}</td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold">Supplier</td>
                                            <td>{{ $obat->supplier->nama_supplier ?? 'Tidak ada' }}</td>
                                        </tr>
                                        @if($obat->tanggal_kadaluarsa)
                                        <tr>
                                            <td class="fw-bold">Tanggal Kadaluarsa</td>
                                            <td>{{ $obat->tanggal_kadaluarsa->format('d F Y') }}</td>
                                        </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Spesifikasi Detail -->
                        @if($obat->spesifikasi)
                        <div class="mt-4">
                            <h5 class="mb-3">Spesifikasi Detail</h5>
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <tbody>
                                        {{-- Field Lama dari Database --}}
                                        @if($obat->spesifikasi->kandungan)
                                        <tr>
                                            <td class="fw-bold" style="width: 30%;">Kandungan</td>
                                            <td>{{ $obat->spesifikasi->kandungan }}</td>
                                        </tr>
                                        @endif
                                        @if($obat->spesifikasi->bentuk_sediaan)
                                        <tr>
                                            <td class="fw-bold">Bentuk Sediaan</td>
                                            <td>{{ $obat->spesifikasi->bentuk_sediaan }}</td>
                                        </tr>
                                        @endif
                                        @if($obat->spesifikasi->kemasan)
                                        <tr>
                                            <td class="fw-bold">Kemasan</td>
                                            <td>{{ $obat->spesifikasi->kemasan }}</td>
                                        </tr>
                                        @endif
                                        @if($obat->spesifikasi->cara_kerja)
                                        <tr>
                                            <td class="fw-bold">Cara Kerja</td>
                                            <td>{{ $obat->spesifikasi->cara_kerja }}</td>
                                        </tr>
                                        @endif
                                        @if($obat->spesifikasi->penyimpanan)
                                        <tr>
                                            <td class="fw-bold">Penyimpanan</td>
                                            <td>{{ $obat->spesifikasi->penyimpanan }}</td>
                                        </tr>
                                        @endif
                                        
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        @else
                        <div class="mt-4">
                            <div class="alert alert-info">
                                <i class="feather icon-info me-2"></i>
                                Spesifikasi detail belum ditambahkan.
                                <button type="button" class="btn btn-sm btn-outline-primary ms-2" 
                                        data-bs-toggle="modal" data-bs-target="#editModal" 
                                        onclick="showSpesifikasiForm()">
                                    Tambah Spesifikasi
                                </button>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editModalLabel">Edit Obat</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <!-- Tab Navigation -->
                <ul class="nav nav-tabs" id="editTab" role="tablist">
                    @if(auth()->user()->role === 'superadmin')
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="data-obat-tab" data-bs-toggle="tab" 
                                data-bs-target="#data-obat" type="button" role="tab">
                            Data Obat
                        </button>
                    </li>
                    @endif
                    <li class="nav-item" role="presentation">
                        <button class="nav-link {{ auth()->user()->role !== 'superadmin' ? 'active' : '' }}" id="spesifikasi-tab" data-bs-toggle="tab" 
                                data-bs-target="#spesifikasi" type="button" role="tab">
                            Spesifikasi
                        </button>
                    </li>
                </ul>

                <!-- Tab Content -->
                <div class="tab-content mt-3" id="editTabContent">
                    <!-- Data Obat Tab -->
                    @if(auth()->user()->role === 'superadmin')
                    <div class="tab-pane fade show active" id="data-obat" role="tabpanel">
                        <form action="{{ route('obat.update', $obat->id_obat) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="edit_nama_obat" class="form-label">Nama Obat</label>
                                    <input type="text" class="form-control" id="edit_nama_obat" 
                                           name="nama_obat" value="{{ $obat->nama_obat }}" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="edit_kategori" class="form-label">Kategori</label>
                                    <select class="form-select" id="edit_kategori" name="kategori" required>
                                        <option value="Antibiotik" {{ $obat->kategori == 'Antibiotik' ? 'selected' : '' }}>Antibiotik</option>
                                        <option value="Analgesik" {{ $obat->kategori == 'Analgesik' ? 'selected' : '' }}>Analgesik</option>
                                        <option value="Antasida" {{ $obat->kategori == 'Antasida' ? 'selected' : '' }}>Antasida</option>
                                        <option value="Vitamin" {{ $obat->kategori == 'Vitamin' ? 'selected' : '' }}>Vitamin</option>
                                        <option value="Suplemen" {{ $obat->kategori == 'Suplemen' ? 'selected' : '' }}>Suplemen</option>
                                        <option value="Antiseptik" {{ $obat->kategori == 'Antiseptik' ? 'selected' : '' }}>Antiseptik</option>
                                        <option value="Lainnya" {{ $obat->kategori == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="edit_brand" class="form-label">Brand</label>
                                    <input type="text" class="form-control" id="edit_brand" 
                                           name="brand" value="{{ $obat->brand }}">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="edit_satuan" class="form-label">Satuan</label>
                                    <select class="form-select" id="edit_satuan" name="satuan" required>
                                        <option value="Strip" {{ $obat->satuan == 'Strip' ? 'selected' : '' }}>Strip</option>
                                        <option value="Box" {{ $obat->satuan == 'Box' ? 'selected' : '' }}>Box</option>
                                        <option value="Botol" {{ $obat->satuan == 'Botol' ? 'selected' : '' }}>Botol</option>
                                        <option value="Tablet" {{ $obat->satuan == 'Tablet' ? 'selected' : '' }}>Tablet</option>
                                        <option value="Kapsul" {{ $obat->satuan == 'Kapsul' ? 'selected' : '' }}>Kapsul</option>
                                        <option value="Tube" {{ $obat->satuan == 'Tube' ? 'selected' : '' }}>Tube</option>
                                        <option value="Pcs" {{ $obat->satuan == 'Pcs' ? 'selected' : '' }}>Pcs</option>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="edit_harga_beli" class="form-label">Harga Beli</label>
                                    <input type="number" step="0.01" class="form-control" id="edit_harga_beli" 
                                           name="harga_beli" value="{{ $obat->harga_beli }}" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="edit_harga_jual" class="form-label">Harga Jual</label>
                                    <input type="number" step="0.01" class="form-control" id="edit_harga_jual" 
                                           name="harga_jual" value="{{ $obat->harga_jual }}" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="edit_stok" class="form-label">Stok</label>
                                    <input type="number" class="form-control" id="edit_stok" 
                                           name="stok" value="{{ $obat->stok }}" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="edit_tanggal_kadaluarsa" class="form-label">Tanggal Kadaluarsa</label>
                                    <input type="date" class="form-control" id="edit_tanggal_kadaluarsa" 
                                           name="tanggal_kadaluarsa" value="{{ $obat->tanggal_kadaluarsa?->format('Y-m-d') }}">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="edit_id_supplier" class="form-label">Supplier</label>
                                    <select class="form-select" id="edit_id_supplier" name="id_supplier" required>
                                        @foreach($suppliers as $supplier)
                                            <option value="{{ $supplier->id_supplier }}" 
                                                    {{ $obat->id_supplier == $supplier->id_supplier ? 'selected' : '' }}>
                                                {{ $supplier->nama_supplier }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="edit_image_url" class="form-label">Gambar Obat</label>
                                    <input type="file" class="form-control" id="edit_image_url" 
                                           name="image_url" accept="image/*">
                                    <small class="text-muted">Kosongkan jika tidak ingin mengubah gambar</small>
                                </div>
                                <div class="col-12 mb-3">
                                    <label for="edit_deskripsi" class="form-label">Deskripsi</label>
                                    <textarea class="form-control" id="edit_deskripsi" name="deskripsi" rows="3">{{ $obat->deskripsi }}</textarea>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-primary">Update Data Obat</button>
                            </div>
                        </form>
                    </div>
                    @endif

                    <!-- Spesifikasi Tab -->
                    <div class="tab-pane fade {{ auth()->user()->role !== 'superadmin' ? 'show active' : '' }}" id="spesifikasi" role="tabpanel">
                        <form action="{{ route('obat.spesifikasi.store', $obat->id_obat) }}" method="POST">
                            @csrf
                            <div class="row">
                                {{-- Field Lama --}}
                                <div class="col-12 mb-3">
                                    <label for="kandungan" class="form-label">Kandungan</label>
                                    <textarea class="form-control" id="kandungan" name="kandungan" rows="2">{{ $obat->spesifikasi->kandungan ?? '' }}</textarea>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="bentuk_sediaan" class="form-label">Bentuk Sediaan</label>
                                    <input type="text" class="form-control" id="bentuk_sediaan" name="bentuk_sediaan" value="{{ $obat->spesifikasi->bentuk_sediaan ?? '' }}">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="kemasan" class="form-label">Kemasan</label>
                                    <input type="text" class="form-control" id="kemasan" name="kemasan" value="{{ $obat->spesifikasi->kemasan ?? '' }}">
                                </div>
                                <div class="col-12 mb-3">
                                    <label for="cara_kerja" class="form-label">Cara Kerja</label>
                                    <textarea class="form-control" id="cara_kerja" name="cara_kerja" rows="2">{{ $obat->spesifikasi->cara_kerja ?? '' }}</textarea>
                                </div>
                                <div class="col-12 mb-3">
                                    <label for="penyimpanan" class="form-label">Penyimpanan</label>
                                    <textarea class="form-control" id="penyimpanan" name="penyimpanan" rows="2">{{ $obat->spesifikasi->penyimpanan ?? '' }}</textarea>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-success">Simpan Spesifikasi</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function showSpesifikasiForm() {
    setTimeout(() => {
        document.getElementById('spesifikasi-tab').click();
    }, 300);
}
</script>
@endpush