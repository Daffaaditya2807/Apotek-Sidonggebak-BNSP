<div class="col-sm-6 col-lg-4 mb-4">
    <div class="product-card">
        <!-- Product Image -->
        <div class="product-image">
            <a href="{{ route('product.show', ['id' => $product->id_obat]) }}">
               <img src="{{ asset($product->image_url ?? 'storage/obat/default.png') }}" alt="{{ $product->nama_obat }}">

            </a>
        </div>
        
        <!-- Product Info -->
        <div class="product-info">
            <div class="product-brand">{{ $product->brand ?? 'Apotek' }}</div>
            <h3 class="product-title">
                <a href="{{ route('product.show', ['id' => $product->id_obat]) }}">{{ $product->nama_obat }}</a>
            </h3>
            <div class="product-pricing">
                <span class="current-price">Rp {{ number_format($product->harga_jual, 2) }}</span>
                @if($product->harga_jual < $product->harga_beli)
                    <span class="old-price">Rp {{ number_format($product->harga_beli, 2) }}</span>
                @endif
            </div>
            <div class="product-stock">{{ $product->stok }} barang tersedia!</div>
        </div>
    </div>
</div>
