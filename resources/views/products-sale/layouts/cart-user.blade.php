@extends('landing.layouts.app')

@section('content')
<style>
    .cart-header {
        background: white;
        color: #333;
        padding: 30px 0;
        margin-bottom: 30px;
        border-bottom: 1px solid #e9ecef;
    }
    
    .cart-container {
        display: flex;
        gap: 30px;
        align-items: flex-start;
    }
    
    .cart-items {
        flex: 2;
    }
    
    .cart-item {
        background: white;
        border: 1px solid #e9ecef;
        border-radius: 8px;
        padding: 20px;
        margin-bottom: 20px;
        display: flex;
        gap: 20px;
        align-items: center;
        position: relative;
    }
    
    .cart-item-image {
        width: 100px;
        height: 100px;
        background: #f8f9fa;
        border-radius: 8px;
        overflow: hidden;
        flex-shrink: 0;
    }
    
    .cart-item-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    
    .cart-item-details {
        flex: 1;
        min-width: 0;
    }
    
    .cart-item-name {
        font-size: 18px;
        font-weight: 600;
        color: #333;
        margin-bottom: 5px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .cart-item-brand {
        font-size: 14px;
        color: #6c757d;
        margin-bottom: 10px;
    }
    
    .cart-item-price {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 15px;
    }
    
    .current-price {
        font-size: 16px;
        font-weight: 600;
        color: #333;
    }
    
    .old-price {
        font-size: 14px;
        color: #999;
        text-decoration: line-through;
    }
    
    .cart-item-controls {
        display: flex;
        gap: 15px;
        align-items: center;
    }
    
    .color-size-selector {
        display: flex;
        gap: 15px;
        align-items: center;
    }
    
    .color-selector {
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .color-circle {
        width: 20px;
        height: 20px;
        border-radius: 50%;
        border: 2px solid #333;
        cursor: pointer;
    }
    
    .color-circle.active {
        border-width: 3px;
    }
    
    .size-selector select {
        border: 1px solid #333;
        background: white;
        padding: 5px 10px;
        border-radius: 4px;
        font-size: 14px;
        font-weight: 500;
        min-width: 60px;
    }
    
    .quantity-controls {
        display: flex;
        align-items: center;
        gap: 0;
        border: 1px solid #333;
        border-radius: 4px;
        overflow: hidden;
    }
    
    .quantity-btn {
        background: white;
        border: none;
        padding: 8px 12px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        border-right: 1px solid #333;
    }
    
    .quantity-btn:last-child {
        border-right: none;
        border-left: 1px solid #333;
    }
    
    .quantity-btn:hover {
        background: #f8f9fa;
    }
    
    .quantity-input {
        border: none;
        text-align: center;
        width: 50px;
        padding: 8px 0;
        font-size: 16px;
        font-weight: 600;
        background: white;
    }
    
    .quantity-input:focus {
        outline: none;
    }
    
    .remove-btn {
        position: absolute;
        top: 10px;
        right: 10px;
        background: #dc3545;
        border: none;
        border-radius: 50%;
        width: 30px;
        height: 30px;
        font-size: 18px;
        color: white;
        cursor: pointer;
        padding: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 10;
        transition: all 0.2s ease;
        font-weight: bold;
        line-height: 1;
        box-shadow: 0 2px 4px rgba(0,0,0,0.2);
    }
    
    .remove-btn:hover {
        background: #c82333;
        transform: scale(1.1);
        box-shadow: 0 4px 8px rgba(0,0,0,0.3);
    }
    
    .remove-btn:active {
        transform: scale(0.95);
    }
    
    .cart-summary {
        flex: 1;
        background: #f8f9fa;
        border-radius: 8px;
        padding: 25px;
        height: fit-content;
        position: sticky;
        top: 20px;
    }
    
    .summary-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px 0;
        font-size: 16px;
    }
    
    .summary-item:not(:last-child) {
        border-bottom: 1px solid #e9ecef;
    }
    
    .summary-item.total {
        font-weight: 700;
        font-size: 18px;
        padding-top: 20px;
        margin-top: 10px;
        border-top: 2px solid #333;
    }
    
    .summary-label {
        color: #333;
        font-weight: 500;
    }
    
    .summary-value {
        color: #333;
        font-weight: 600;
    }
    
    .checkout-btn {
        background: #333;
        color: white;
        border: none;
        padding: 15px 0;
        width: 100%;
        font-size: 16px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
        border-radius: 4px;
        cursor: pointer;
        margin-top: 20px;
        transition: background 0.3s ease;
    }
    
    .checkout-btn:hover {
        background: #000;
    }
    
    .empty-cart {
        text-align: center;
        padding: 60px 20px;
        color: #6c757d;
    }
    
    .empty-cart i {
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
    
    @media (max-width: 768px) {
        .cart-container {
            flex-direction: column;
        }
        
        .cart-item {
            flex-direction: column;
            text-align: center;
            gap: 15px;
        }
        
        .cart-item-controls {
            flex-direction: column;
            gap: 10px;
            width: 100%;
        }
        
        .color-size-selector {
            justify-content: center;
        }
        
       .cart-summary {
    width: 100%;
    max-width: 350px;
    padding: 20px;
    border: 1px solid #ddd;
    background: #fff;
}

@media (max-width: 768px) {
    .cart-container {
        flex-direction: column;
    }

    .cart-summary {
        margin-top: 20px;
        width: 100%;
        max-width: 100%;
    }
}

    }
</style>

<!-- Header Section -->
<section class="cart-header">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h1 class="h2 font-weight-bold mb-2">Keranjang Belanja</h1>
                <p class="text-muted mb-0">Review produk yang akan Anda beli</p>
            </div>
        </div>
    </div>
</section>

<div class="container">
    @if(count($cartItems) > 0)
        <div class="cart-container">
            <!-- Cart Items -->
            <div class="cart-items">
                @foreach($cartItems as $item)
           <div class="cart-item" data-item-id="{{ $item['id'] }}">
    <!-- Tombol Hapus -->
    <button class="remove-btn" onclick="removeItem({{ $item['id'] }})" title="Hapus item dari keranjang">
        ×
    </button>

    <div class="cart-item-image">
        <img src="{{ asset('assets/landing/images/' . ($item['image_url']?? 'default.png')) }}" 
                                            alt="{{ $item['name'] }}"
                                            loading="lazy">
    </div>

    <div class="cart-item-details">
        <h3 class="cart-item-name">{{ $item['name'] }}</h3>
        <div class="cart-item-brand">{{ $item['brand'] }}</div>

        <div class="cart-item-price">
            <span class="current-price">Rp {{ number_format($item['price'], 0, ',', '.') }}</span>
        </div>

        <div class="cart-item-stock text-muted mb-2" style="font-size: 13px;">
            <strong>Stok tersedia:</strong> {{ $item['stock'] }}
        </div>

        <div class="cart-item-controls">
            <div style="display: flex; align-items: center; gap: 15px;">
                <div style="font-size: 14px; font-weight: 600; color: #333;">Jumlah</div>
                <div class="quantity-controls">
                    <button class="quantity-btn" onclick="decreaseQuantity({{ $item['id'] }})">-</button>
                    <input type="number" 
                           class="quantity-input" 
                           value="{{ $item['quantity'] }}" 
                           min="1" 
                           max="{{ $item['stock'] }}"
                           id="qty-{{ $item['id'] }}"
                           onchange="updateQuantity({{ $item['id'] }}, this.value)">
                    <button class="quantity-btn" onclick="increaseQuantity({{ $item['id'] }})">+</button>
                </div>
            </div>
        </div>
    </div>
</div>

                @endforeach
            </div>
            
            <!-- Cart Summary -->
            <div class="cart-summary">
                   @foreach($cartItems as $item)
        <div class="summary-item" id="summary-{{ $item['id'] }}">
            <span class="summary-label">{{ strtoupper($item['name']) }}</span>
            <span class="summary-value" id="summary-value-{{ $item['id'] }}">
                Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}
            </span>
        </div>
    @endforeach
                
                {{-- <div class="summary-item">
                    <span class="summary-label">SALES TAX</span>
                    <span class="summary-value">
                        @if($salesTax > 0)
                            ${{ number_format($salesTax, 2) }}
                        @else
                            included
                        @endif
                    </span>
                </div> --}}
                
                @if($shipping > 0)
                    <div class="summary-item">
                        <span class="summary-label">SHIPPING</span>
                        <span class="summary-value">${{ number_format($shipping, 2) }}</span>
                    </div>
                @endif
                
                <div class="summary-item total">
                    <span class="summary-label">TOTAL</span>
                    <span class="summary-value " id="summary-total">Rp {{ number_format($total, 0, ',', '.') }}</span>
                </div>
                
                <button class="checkout-btn" onclick="proceedToCheckout()">
                    Pesan Obat
                </button>
            </div>
        </div>
    @else
        <!-- Empty Cart -->
        <div class="empty-cart">
            <i class="fas fa-shopping-cart"></i>
            <h3>Keranjang Belanja Kosong</h3>
            <p>Anda belum menambahkan produk apapun ke keranjang</p>
            <a href="{{ route('products.all') }}" class="continue-shopping">
                <i class="fas fa-arrow-left me-2"></i>Lanjutkan Belanja
            </a>
        </div>
    @endif
</div>

<script>

function removeItem(itemId) {
    if (confirm('Apakah Anda yakin ingin menghapus produk ini dari keranjang?')) {
        fetch(`/cart/remove/${itemId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            }
        })
        .then(response => {
            if (!response.ok) throw new Error('Gagal menghapus item');
            return response.json();
        })
        .then(data => {
            const itemElement = document.querySelector(`[data-item-id="${itemId}"]`);
            if (itemElement) itemElement.remove();

            // 🔧 Hapus elemen summary item
            const summaryElement = document.getElementById(`summary-${itemId}`);
            if (summaryElement) summaryElement.remove();

            updateCartSummary();

            const remainingItems = document.querySelectorAll('.cart-item');
            if (remainingItems.length === 0) {
                location.reload();
            }
        })
        .catch(error => alert(error.message));
    }
}


function increaseQuantity(itemId) {
    const qtyInput = document.getElementById(`qty-${itemId}`);
    const currentQty = parseInt(qtyInput.value);
    const maxQty = parseInt(qtyInput.max);
    
    if (currentQty < maxQty) {
        qtyInput.value = currentQty + 1;
        updateQuantity(itemId, qtyInput.value);
    } else {
        alert("jumlah melebihi stok yang tersedia!");
    }
}

document.addEventListener('DOMContentLoaded', function () {
    // Batasan input manual (user ketik)
    document.querySelectorAll('input[type="number"]').forEach(input => {
        input.addEventListener('input', function () {
            const max = parseInt(this.max);
            const min = parseInt(this.min || 1);
            let val = parseInt(this.value);

            if (isNaN(val)) {
                this.value = min;
                return;
            }

            if (val > max) this.value = max;
            if (val < min) this.value = min;
        });
    });
 

    // ... (kode color-circle yang sebelumnya juga boleh ditaruh di sini)
});


function decreaseQuantity(itemId) {
    const qtyInput = document.getElementById(`qty-${itemId}`);
    const currentQty = parseInt(qtyInput.value);
    
    if (currentQty > 1) {
        qtyInput.value = currentQty - 1;
        updateQuantity(itemId, qtyInput.value);
    }
}



function updateQuantity(itemId, newQuantity) {
    fetch(`/cart/update/${itemId}`, {
        method: 'PATCH',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        },
        body: JSON.stringify({ jumlah: newQuantity })
    })
    .then(response => {
        if (!response.ok) throw new Error('Gagal mengubah jumlah');
        return response.json();
    })
    .then(data => {
        console.log('Update sukses:', data.message);
        updateCartSummary();
    })
    .catch(error => alert(error.message));
}

function updateCartSummary() {
    let total = 0;

    document.querySelectorAll('.cart-item').forEach(item => {
        const itemId = item.getAttribute('data-item-id');
        const qtyInput = document.getElementById(`qty-${itemId}`);
        const quantity = parseInt(qtyInput.value);

        // Ambil harga dalam string Rp 5.000,00 → jadi 5000.00
        const rawPrice = item.querySelector('.current-price').innerText;
        const numericPrice = parseRupiahToNumber(rawPrice);

        const subtotal = quantity * numericPrice;
        total += subtotal;

        // Update summary per item
        const summaryValueEl = document.getElementById(`summary-value-${itemId}`);
        if (summaryValueEl) {
            summaryValueEl.innerText = formatRupiah(subtotal);
        }
    });

    // Update total
    const totalEl = document.getElementById('summary-total');
    if (totalEl) {
        totalEl.innerText = formatRupiah(total);
    }
}
function parseRupiahToNumber(rupiahString) {
    // Hapus "Rp", spasi, dan pemisah ribuan (titik)
    const cleaned = rupiahString
        .replace(/[Rp\s]/g, '')       // Hilangkan Rp dan spasi
        .replace(/\./g, '');          // Hilangkan pemisah ribuan (titik)

    return parseInt(cleaned) || 0;
}

// Format angka ke Rupiah
function formatRupiah(number) {
    return 'Rp ' + number.toLocaleString('id-ID', {
        minimumFractionDigits: 0,
        maximumFractionDigits: 0
    });
}


function proceedToCheckout() {
    if (confirm('Apakah Anda yakin ingin memesan obat ini? Pesanan akan diproses dan harus diambil dalam 1x24 jam.')) {
        // Create form and submit to cart store endpoint
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '{{ route("cart.store") }}';
        
        // Add CSRF token
        const csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = '{{ csrf_token() }}';
        form.appendChild(csrfToken);
        
        document.body.appendChild(form);
        form.submit();
    }
}

// Color selector functionality
document.addEventListener('DOMContentLoaded', function() {
    const colorCircles = document.querySelectorAll('.color-circle');
    colorCircles.forEach(circle => {
        circle.addEventListener('click', function() {
            // Remove active class from siblings
            const siblings = this.parentNode.querySelectorAll('.color-circle');
            siblings.forEach(sibling => sibling.classList.remove('active'));
            
            // Add active class to clicked circle
            this.classList.add('active');
        });
    });
    
    // Set first color as active by default
    colorCircles.forEach((circle, index) => {
        if (index === 0) circle.classList.add('active');
    });
});
</script>
@endsection