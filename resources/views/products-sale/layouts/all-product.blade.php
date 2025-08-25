@extends('landing.layouts.app')

@section('content')
<style>
    .products-header {
        background: white;
        color: #333;
        padding: 40px 0;
        margin-bottom: 30px;
        border-bottom: 1px solid #e9ecef;
    }
    
    .filter-sidebar {
        background: white;
        border: 1px solid #e9ecef;
        border-radius: 8px;
        padding: 20px;
        margin-bottom: 30px;
    }
    
    .filter-group {
        margin-bottom: 20px;
    }
    
    .filter-group h6 {
        color: #333;
        font-weight: 600;
        margin-bottom: 10px;
        font-size: 14px;
    }
    
    .form-control, .form-select {
        border: 1px solid #ddd;
        border-radius: 6px;
        padding: 8px 12px;
        font-size: 14px;
        width: 100%;
        height: 38px;
    }
    
    .form-control:focus, .form-select:focus {
        border-color: #007bff;
        box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
    }
    
    .filter-buttons {
        display: flex;
        gap: 8px;
        margin-top: 20px;
    }
    
    .btn-filter {
        background: #007bff;
        border: 1px solid #007bff;
        color: white;
        padding: 8px 16px;
        border-radius: 6px;
        font-size: 14px;
        font-weight: 500;
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
    }
    
    .btn-filter:hover {
        background: #0056b3;
        border-color: #0056b3;
        color: white;
    }
    
    .btn-clear {
        background: white;
        border: 1px solid #6c757d;
        color: #6c757d;
        padding: 8px 16px;
        border-radius: 6px;
        font-size: 14px;
        font-weight: 500;
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
    }
    
    .btn-clear:hover {
        background: #6c757d;
        border-color: #6c757d;
        color: white;
    }
    
    .products-toolbar {
        background: white;
        border: 1px solid #e9ecef;
        border-radius: 6px;
        padding: 15px 20px;
        margin-bottom: 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
    }
    
    .results-count {
        color: #666;
        font-size: 14px;
    }
    
    .sort-control {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .sort-control label {
        margin: 0;
        font-weight: 500;
        color: #333;
    }
    
    .product-card {
        background: white;
        border: 1px solid #e9ecef;
        border-radius: 8px;
        overflow: hidden;
        transition: all 0.3s ease;
        height: 100%;
        display: flex;
        flex-direction: column;
    }
    
    .product-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        border-color: #007bff;
    }
    
    .product-image {
        position: relative;
        overflow: hidden;
        height: 200px;
    }
    
    .product-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: all 0.3s ease;
    }
    
    .product-card:hover .product-image img {
        transform: scale(1.05);
    }
    
    .sale-badge {
        position: absolute;
        top: 8px;
        left: 8px;
        background: #007bff;
        color: white;
        padding: 4px 8px;
        border-radius: 4px;
        font-size: 11px;
        font-weight: 600;
        z-index: 2;
    }
    
    .product-info {
        padding: 20px;
        flex: 1;
        display: flex;
        flex-direction: column;
    }
    
    .product-brand {
        color: #007bff;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        margin-bottom: 8px;
    }
    
    .product-title {
        font-size: 16px;
        font-weight: 600;
        margin-bottom: 10px;
        line-height: 1.4;
        flex: 1;
    }
    
    .product-title a {
        color: #333;
        text-decoration: none;
        transition: color 0.3s ease;
    }
    
    .product-title a:hover {
        color: #007bff;
    }
    
    .product-pricing {
        margin-bottom: 10px;
    }
    
    .current-price {
        font-size: 18px;
        font-weight: 700;
        color: #007bff;
    }
    
    .old-price {
        font-size: 14px;
        color: #999;
        text-decoration: line-through;
        margin-left: 8px;
    }
    
    .product-stock {
        font-size: 12px;
        color: #6c757d;
        font-weight: 500;
    }
    
    .no-products {
        text-align: center;
        padding: 60px 20px;
        color: #666;
    }
    
    .no-products i {
        font-size: 48px;
        margin-bottom: 20px;
        color: #ddd;
    }
    
    @media (max-width: 768px) {
        .products-toolbar {
            flex-direction: column;
            align-items: stretch;
        }
        
        .sort-control {
            justify-content: center;
        }
        
        .filter-sidebar {
            margin-bottom: 20px;
        }
    }
</style>

<!-- Header Section -->
<section class="products-header">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h1 class="h2 font-weight-bold mb-2">Semua Produk</h1>
                <p class="text-muted mb-0">Temukan produk kesehatan dan obat-obatan terlengkap</p>
            </div>
        </div>
    </div>
</section>

<div class="container">
    <div class="row">
        <!-- Filter Sidebar -->
        <div class="col-lg-3">
            <div class="filter-sidebar">
                <h5 class="mb-3 font-weight-bold">Filter Produk</h5>
                
                <form method="GET" action="{{ route('products.all') }}" id="filterForm">
                    <!-- Search -->
                    <div class="filter-group">
                        <h6>Pencarian</h6>
                        <input type="text" 
                               class="form-control" 
                               name="search" 
                               placeholder="Cari produk, brand, atau kategori..." 
                               value="{{ $search }}">
                    </div>
                    
                    <!-- Category Filter -->
                    <div class="filter-group">
                        <h6>Kategori</h6>
                        <select class="form-select" name="category">
                            <option value="">Semua Kategori</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat }}" {{ $category == $cat ? 'selected' : '' }}>
                                    {{ $cat }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <!-- Brand Filter -->
                    <div class="filter-group">
                        <h6>Brand</h6>
                        <select class="form-select" name="brand">
                            <option value="">Semua Brand</option>
                            @foreach($brands as $brandItem)
                                <option value="{{ $brandItem }}" {{ $brand == $brandItem ? 'selected' : '' }}>
                                    {{ $brandItem }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <!-- Price Range Filter -->
                    <div class="filter-group">
                        <h6>Rentang Harga</h6>
                        <select class="form-select" name="price_range">
                            <option value="">Semua Harga</option>
                            <option value="0-2000" {{ $priceRange == '0-2000' ? 'selected' : '' }}>Rp 0 - Rp 2.000</option>
                            <option value="2100-10000" {{ $priceRange == '2100-10000' ? 'selected' : '' }}>Rp 2.100 - Rp 10.000</option>
                            <option value="11000-50000" {{ $priceRange == '11000-50000' ? 'selected' : '' }}>Rp 11.000 - Rp 50.000</option>
                            <option value="51000+" {{ $priceRange == '51000+' ? 'selected' : '' }}>Rp 50.000+</option>
                        </select>
                    </div>
                    
                    <!-- Filter Buttons -->
                    <div class="filter-buttons">
                        <button type="submit" class="btn btn-filter">
                            <i class="fas fa-check"></i>
                            Terapkan
                        </button>
                        
                        <a href="{{ route('products.all') }}" class="btn btn-clear">
                            <i class="fas fa-times"></i>
                            Hapus
                        </a>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Products Section -->
        <div class="col-lg-9">
            <!-- Products Toolbar -->
            <div class="products-toolbar">
                <div class="results-count">
                    <strong>{{ $filteredProducts->count() }}</strong> produk ditemukan
                    @if($search)
                        untuk "<strong>{{ $search }}</strong>"
                    @endif
                </div>
                
                <div class="sort-control">
                    <label for="sortBy">Urutkan:</label>
                    <select class="form-select" name="sort_by" id="sortBy" style="width: auto;" onchange="document.getElementById('filterForm').submit();">
                        <option value="name" {{ $sortBy == 'name' ? 'selected' : '' }}>Nama A-Z</option>
                        <option value="price_low" {{ $sortBy == 'price_low' ? 'selected' : '' }}>Harga Terendah</option>
                        <option value="price_high" {{ $sortBy == 'price_high' ? 'selected' : '' }}>Harga Tertinggi</option>
                    </select>
                </div>
            </div>
            
            <!-- Products Grid -->
            @if($filteredProducts->count() > 0)
                <div class="row">
                    @foreach($filteredProducts as $product)
                        @php
                            $isSale = $product->harga_jual < $product->harga_beli;
                        @endphp
                        <div class="col-sm-6 col-lg-4 mb-4">
                            <div class="product-card">
                                <!-- Product Image -->
                                <div class="product-image">
                                    @if($isSale)
                                        <span class="sale-badge">Sale</span>
                                    @endif
                                    <a href="{{ route('product.show', ['id' => $product->id_obat]) }}">
                                        <img src="{{ asset(($product->image_url ?? 'default.png')) }}" 
                                            alt="{{ $product->nama_obat }}"
                                            loading="lazy">
                                    </a>
                                </div>
                                
                                <!-- Product Info -->
                                <div class="product-info">
                                    <div class="product-brand">{{ $product->brand ?? 'Apotek' }}</div>
                                    <h3 class="product-title">
                                        <a href="{{ route('product.show', ['id' => $product->id_obat]) }}">
                                            {{ $product->nama_obat }}
                                        </a>
                                    </h3>
                                    <div class="product-pricing">
                                        <span class="current-price">Rp {{ number_format($product->harga_jual, 2) }}</span>
                                        @if($isSale)
                                            <span class="old-price">Rp {{ number_format($product->harga_beli, 2) }}</span>
                                        @endif
                                    </div>
                                    <div class="product-stock">{{ $product->stok }} barang tersedia!</div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <!-- No Products Found -->
                <div class="no-products">
                    <i class="fas fa-search"></i>
                    <h3>Tidak ada produk ditemukan</h3>
                    <p>Coba ubah filter pencarian atau kata kunci Anda</p>
                    <a href="{{ route('products.all') }}" class="btn btn-filter mt-3">
                        <i class="fas fa-refresh me-2"></i>Lihat Semua Produk
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>


<script>
function applySorting() {
    const form = document.getElementById('filterForm');
    const sortBy = document.getElementById('sortBy').value;
    
    // Add sort_by to form
    let sortInput = form.querySelector('input[name="sort_by"]');
    if (!sortInput) {
        sortInput = document.createElement('input');
        sortInput.type = 'hidden';
        sortInput.name = 'sort_by';
        form.appendChild(sortInput);
    }
    sortInput.value = sortBy;
    
    // Submit form
    form.submit();
}

// Auto-submit form when filters change (optional)
document.addEventListener('DOMContentLoaded', function() {
    const filterForm = document.getElementById('filterForm');
    const autoSubmitElements = filterForm.querySelectorAll('select');
    
    autoSubmitElements.forEach(element => {
        element.addEventListener('change', function() {
            // Add a small delay to prevent rapid submissions
            setTimeout(() => {
                filterForm.submit();
            }, 300);
        });
    });
    
    // Handle search input with debounce
    const searchInput = filterForm.querySelector('input[name="search"]');
    let searchTimeout;
    
    searchInput.addEventListener('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            filterForm.submit();
        }, 1000); // Submit after 1 second of no typing
    });
});
</script>
@endsection