@extends('landing.layouts.app')

@section('title', 'Home - Apotek Sidonggeblak')

@section('content')
    {{-- Hero Section --}}
    @include('landing.components.hero-section')

    {{-- Banner Section --}}
    @include('landing.components.banner-section')

    {{-- Popular Products Section --}}
    <div class="site-section">
        <div class="container">
            <div class="row">
                <div class="title-section text-center col-12">
                    <h2 class="text-uppercase">Popular Products</h2>
                </div>
            </div>

            <div class="row">
                @foreach($popularProducts as $product)
                    @include('landing.components.product-item', [
                        'product' => $product,
                        'tag' => $product->is_sale ? 'Sale' : null
                    ])
                @endforeach
            </div>
            
            <div class="row mt-5">
                <div class="col-12 text-center">
                    <a href="{{ route('products.all') }}" class="btn btn-primary px-4 py-3">Lihat Semua Produk</a>
                </div>
            </div>
        </div>
    </div>

    {{-- Testimonials Section --}}
    <div class="site-section">
        <div class="container">
            <div class="row">
                <div class="title-section text-center col-12">
                    <h2 class="text-uppercase">Testimonials</h2>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12 block-3 products-wrap">
                    <div class="nonloop-block-3 no-direction owl-carousel">
                        @foreach($testimonials as $testimonial)
                            @include('landing.components.testimonial-item', ['testimonial' => $testimonial])
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Banner Images Section --}}
    <div class="site-section bg-secondary bg-image" style="background-image: url('{{ asset('assets/landing/images/bg_2.jpg') }}');">
        <div class="container">
            <div class="row align-items-stretch">
                <div class="col-lg-6 mb-5 mb-lg-0">
                    <a href="#" class="banner-1 h-100 d-flex" style="background-image: url('{{ asset('assets/landing/images/bg_1.jpg') }}');">
                        <div class="banner-1-inner align-self-center">
                            <h2>Pharma Products</h2>
                            <p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Molestiae ex ad minus rem odio voluptatem.</p>
                        </div>
                    </a>
                </div>
                <div class="col-lg-6 mb-5 mb-lg-0">
                    <a href="#" class="banner-1 h-100 d-flex" style="background-image: url('{{ asset('assets/landing/images/bg_2.jpg') }}');">
                        <div class="banner-1-inner ml-auto align-self-center">
                            <h2>Rated by Experts</h2>
                            <p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Molestiae ex ad minus rem odio voluptatem.</p>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection