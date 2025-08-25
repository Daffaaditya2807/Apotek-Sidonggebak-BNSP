@extends('landing.layouts.app')

@section('title', '{{ $product["name"] }} - Detail Produk - Apotik Sidonggeblak')

@section('content')
<div class="site-section bg-light">
    <div class="container">
        <!-- Breadcrumb -->
        <div class="row mb-4">
            <div class="col-12">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb bg-transparent p-0">
                        <li class="breadcrumb-item">
                            <a href="{{ route('home') }}" class="text-decoration-none">
                                <i class="icon-arrow-left me-2 px-3"></i>
                                  Kembali ke Beranda
                            </a>
                        </li>
                    </ol>
                </nav>
            </div>
        </div>

        <!-- Product Detail -->
        <div class="row">
            <!-- Product Image -->
            <div class="col-lg-6 mb-5">
                <div class="product-detail-image">
                 
                    <img src="{{ asset($product['image'] ?? 'storage/obat/default.png') }}" 
                         alt="{{ $product['name'] }}" 
                         class="img-fluid">
                </div>
            </div>

            <!-- Product Info -->
            <div class="col-lg-6">
                <div class="product-detail-info">
                    <!-- Product Category -->
                <div class="product-category mb-2">
    <span class="badge bg-primary text-white">+ {{ $product['category'] }}</span>
</div>


                    <!-- Brand -->
                    <div class="product-brand mb-2">
                        <h4 class="brand-name">{{ $product['brand'] }}</h4>
                    </div>

                    <!-- Product Title -->
                    <h1 class="product-title mb-4">{{ $product['name'] }}</h1>

                    <!-- Product Description -->
                    <div class="product-description mb-5">
                        <p class="text-muted">
                            {{ $product['description'] }}
                        </p>
                    </div>

                    <!-- Product Specifications -->
                    <div class="product-specifications mb-5">
                        @foreach($product['specifications'] as $key => $value)
                        <div class="spec-item">
                            <div class="row align-items-center py-3 border-bottom">
                                <div class="col-5">
                                    <span class="spec-label">{{ $key }}</span>
                                </div>
                                <div class="col-7">
                                    <span class="spec-value">{{ $value }}</span>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>

             <!-- Action Buttons -->
<div class="product-actions">
    @if(session('customer_logged_in'))
        <form action="{{ route('cart.add') }}" method="POST">
            @csrf
            <input type="hidden" name="id_obat" value="{{ $product['id'] }}">
            <button type="submit" class="btn btn-outline-primary btn-lg w-100 add-to-cart-btn">
                <i class="icon-shopping-cart me-2"></i>
                Tambahkan Keranjang
            </button>
        </form>
    @else
        <button
            type="button"
            class="btn btn-outline-danger btn-lg w-100"
            onclick="alert('Silakan login terlebih dahulu untuk menambahkan ke keranjang.')"
        >
            <i class="icon-log-in me-2"></i>
            Login untuk Tambah Keranjang
        </button>
        <!-- Atau redirect langsung ke halaman login -->
        <!--
 
        -->
    @endif
</div>

                </div>
            </div>
        </div>

        </div>
    </div>
</div>
@endsection