@extends('landing.layouts.app')

@section('content')
<style>
    .orders-header {
        background: white;
        color: #333;
        padding: 30px 0;
        margin-bottom: 30px;
        border-bottom: 1px solid #e9ecef;
    }
    
    .order-card {
        background: white;
        border: 1px solid #e9ecef;
        border-radius: 8px;
        margin-bottom: 20px;
        overflow: hidden;
        transition: all 0.3s ease;
    }
    
    .order-card:hover {
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        transform: translateY(-2px);
    }
    
    .order-header {
        background: #f8f9fa;
        padding: 20px;
        border-bottom: 1px solid #e9ecef;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
    }
    
    .order-info h5 {
        margin: 0;
        color: #333;
        font-weight: 600;
    }
    
    .order-info p {
        margin: 5px 0 0 0;
        color: #6c757d;
        font-size: 14px;
    }
    
    .order-status {
        display: flex;
        align-items: center;
        gap: 15px;
    }
    
    .status-badge {
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .status-pending { background: #fff3cd; color: #856404; }
    .status-diproses { background: #d1ecf1; color: #0c5460; }
    .status-selesai { background: #d4edda; color: #155724; }
    .status-dibatalkan { background: #f8d7da; color: #721c24; }
    
    .order-total {
        font-size: 18px;
        font-weight: 700;
        color: #333;
    }
    
    .order-body {
        padding: 20px;
    }
    
    .order-item {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 15px 0;
        border-bottom: 1px solid #f0f0f0;
    }
    
    .order-item:last-child {
        border-bottom: none;
        margin-bottom: 0;
    }
    
    .item-image {
        width: 60px;
        height: 60px;
        background: #f8f9fa;
        border-radius: 6px;
        overflow: hidden;
        flex-shrink: 0;
    }
    
    .item-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    
    .item-details {
        flex: 1;
        min-width: 0;
    }
    
    .item-name {
        font-weight: 600;
        color: #333;
        margin: 0 0 5px 0;
        text-transform: uppercase;
        font-size: 14px;
    }
    
    .item-brand {
        color: #6c757d;
        font-size: 13px;
        margin: 0;
    }
    
    .item-price-qty {
        text-align: right;
        flex-shrink: 0;
    }
    
    .item-qty {
        color: #6c757d;
        font-size: 13px;
        margin: 0;
    }
    
    .item-price {
        font-weight: 600;
        color: #333;
        margin: 5px 0 0 0;
    }
    
    .no-orders {
        text-align: center;
        padding: 60px 20px;
        color: #6c757d;
    }
    
    .no-orders i {
        font-size: 48px;
        margin-bottom: 20px;
        color: #ddd;
    }
    
    .continue-shopping {
        background: #007bff;
        color: white;
        border: none;
        padding: 12px 30px;
        border-radius: 6px;
        text-decoration: none;
        display: inline-block;
        margin-top: 20px;
        font-weight: 500;
    }
    
    .continue-shopping:hover {
        background: #0056b3;
        color: white;
        text-decoration: none;
    }
    
    .order-actions {
        padding: 15px 20px;
        background: #f8f9fa;
        border-top: 1px solid #e9ecef;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .pickup-info {
        color: #856404;
        font-size: 13px;
        font-weight: 500;
        background: #fff3cd;
        padding: 8px 12px;
        border-radius: 4px;
        border: 1px solid #ffeaa7;
    }
    
    .pickup-info i {
        margin-right: 5px;
    }
    
    @media (max-width: 768px) {
        .order-header {
            flex-direction: column;
            align-items: flex-start;
        }
        
        .order-status {
            width: 100%;
            justify-content: space-between;
        }
        
        .order-item {
            flex-direction: column;
            text-align: center;
            gap: 10px;
        }
        
        .item-price-qty {
            text-align: center;
        }
        
        .order-actions {
            flex-direction: column;
            gap: 10px;
            align-items: stretch;
        }
    }
</style>

<!-- Header Section -->
<section class="orders-header">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h1 class="h2 font-weight-bold mb-2">Pesanan Saya</h1>
                <p class="text-muted mb-0">Riwayat pesanan dan status pengambilan obat</p>
            </div>
        </div>
    </div>
</section>

<div class="container">
    @if($orders->count() > 0)
        @foreach($orders as $order)
            <div class="order-card">
                <!-- Order Header -->
                <div class="order-header">
                    <div class="order-info">
                        <h5>Pesanan #{{ $order->id_penjualan }}</h5>
                        <p>{{ $order->tanggal->format('d M Y, H:i') }} WIB</p>
                    </div>
                    <div class="order-status">
                        <span class="status-badge status-{{ $order->status }}">
                            {{ $order->getStatusLabel() }}
                        </span>
                        <div class="order-total">
                            Rp {{ number_format($order->total_harga - $order->diskon, 0, ',', '.') }}
                        </div>
                    </div>
                </div>

                <!-- Order Items -->
                <div class="order-body">
                    @foreach($order->penjualanDetail as $detail)
                        <div class="order-item">
                            <div class="item-image">
                                <img src="{{ asset('assets/landing/images/' . ($detail->obat->image_url ?? 'default.png')) }}" 
                                     alt="{{ $detail->obat->nama_obat ?? 'Produk' }}"
                                     loading="lazy">
                            </div>
                            <div class="item-details">
                                <h6 class="item-name">{{ $detail->obat->nama_obat ?? 'Produk tidak tersedia' }}</h6>
                                <p class="item-brand">{{ $detail->obat->brand ?? '-' }}</p>
                            </div>
                            <div class="item-price-qty">
                                <p class="item-qty">{{ $detail->jumlah }}x</p>
                                <p class="item-price">
                                    Rp {{ number_format(($detail->obat->harga_jual ?? 0) * $detail->jumlah, 0, ',', '.') }}
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Order Actions/Info -->
                @if($order->status === 'diproses')
                    <div class="order-actions">
                        <div class="pickup-info">
                            <i class="fas fa-clock"></i>
                            Silakan ambil pesanan di apotek dalam 24 jam
                        </div>
                        <small class="text-muted">
                            Pesanan dipesan: {{ $order->created_at->diffForHumans() }}
                        </small>
                    </div>
                @elseif($order->status === 'selesai')
                    <div class="order-actions">
                        <div style="color: #155724; font-size: 13px; font-weight: 500;">
                            <i class="fas fa-check-circle"></i>
                            Pesanan telah selesai
                        </div>
                        <small class="text-muted">
                            Selesai: {{ $order->updated_at->diffForHumans() }}
                        </small>
                    </div>
                @elseif($order->status === 'dibatalkan')
                    <div class="order-actions">
                        <div style="color: #721c24; font-size: 13px; font-weight: 500;">
                            <i class="fas fa-times-circle"></i>
                            Pesanan dibatalkan
                        </div>
                        <small class="text-muted">
                            Dibatalkan: {{ $order->updated_at->diffForHumans() }}
                        </small>
                    </div>
                @endif
            </div>
        @endforeach
    @else
        <!-- No Orders -->
        <div class="no-orders">
            <i class="fas fa-receipt"></i>
            <h3>Belum Ada Pesanan</h3>
            <p>Anda belum memiliki riwayat pesanan apapun</p>
            <a href="{{ route('products.all') }}" class="continue-shopping">
                <i class="fas fa-shopping-bag me-2"></i>Mulai Belanja
            </a>
        </div>
    @endif
</div>
@endsection