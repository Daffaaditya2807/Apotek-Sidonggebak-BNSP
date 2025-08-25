<div class="site-navbar py-2">
    <div class="search-wrap">
        <div class="container">
            <a href="#" class="search-close js-search-close"><span class="icon-close2"></span></a>
            <form action="#" method="post">
                <input type="text" class="form-control" placeholder="Search keyword and hit enter...">
            </form>
        </div>
    </div>

    <div class="container">
        <div class="row align-items-center">
            <!-- Logo Section -->
            <div class="col-lg-3 col-md-4 col-6">
                <div class="site-logo">
                    <a href="{{ route('home') }}" class="js-logo-clone logo-text">
                        <!-- Full logo on desktop, shortened on mobile -->
                        <span class="d-none d-md-inline">SIDONGGEBLAK</span>
                        <span class="d-inline d-md-none">APOTIK</span>
                    </a>
                </div>
            </div>
            
            <!-- Navigation Menu (Desktop) -->
            <div class="col-lg-6 col-md-4 d-none d-md-block">
                <nav class="site-navigation text-center" role="navigation">
                    <ul class="site-menu d-flex justify-content-center align-items-center mb-0">
                        <li class="{{ request()->routeIs('home') ? 'active' : '' }}">
                            <a href="{{ route('home') }}" class="nav-link-custom">BERANDA</a>
                        </li>
                        <li class="{{ request()->routeIs('products.all') ? 'active' : '' }}">
                            <a href="{{ route('products.all') }}" class="nav-link-custom">BELANJA</a>
                        </li>
                        <li class="{{ request()->routeIs('about') ? 'active' : '' }}">
                            <a href="{{ route('about') }}" class="nav-link-custom">TENTANG</a>
                        </li>
                        <li class="{{ request()->routeIs('contact') ? 'active' : '' }}">
                            <a href="{{ route('contact') }}" class="nav-link-custom">KONTAK</a>
                        </li>
                    </ul>
                </nav>
            </div>
            
            <!-- Icons Section -->
            <div class="col-lg-3 col-md-4 col-6">
                <div class="header-icons d-flex align-items-center justify-content-end">
                    <!-- Search Icon -->
          
                    
                    <!-- Cart Icon with Badge -->
                     @if(session('customer_logged_in'))
                    <a href="{{ route('cart.view') }}" class="header-icon-btn cart-icon position-relative">
                        <span class="icon-shopping-bag"></span>
                        <span class="cart-badge">{{ $cartCount }}</span>
                    </a>
                    @endif
                    
                    <!-- User Authentication -->
                    @if(session('customer_logged_in'))
                        <!-- Customer is logged in - Show dropdown with name -->
                        <div class="dropdown user-dropdown">
                            <a href="#" class="header-icon-btn dropdown-toggle user-toggle" id="customerDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="icon-user"></span>
                                <span class="user-name">{{ session('customer_name') }}</span>
                            </a>
                            <div class="dropdown-menu dropdown-menu-right" aria-labelledby="customerDropdown">
                                <div class="dropdown-header">
                                    <strong>{{ session('customer_name') }}</strong>
                                    <small class="text-muted d-block">{{ session('customer_username') }}</small>
                                </div>
                                <div class="dropdown-divider"></div>
                                {{-- <a class="dropdown-item" href="#">
                                    <i class="icon-user mr-2"></i>Profil Saya
                                </a> --}}
                                <a class="dropdown-item" href="{{ route('customer.orders') }}">
                                    <i class="icon-shopping-bag mr-2"></i>Pesanan Saya
                                </a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="{{ route('customer.logout.get') }}">
                                    <i class="icon-logout mr-2"></i>Logout
                                </a>
                            </div>
                        </div>
                    @else
                        <!-- Customer is not logged in - Show Guest -->
                        <a href="#" class="header-icon-btn user-guest" data-toggle="modal" data-target="#loginUserModal">
                            <span class="icon-user"></span>
                            <span class="guest-text">Guest</span>
                        </a>
                    @endif
                    
                    <!-- Mobile menu toggle -->
                    <a href="#" class="header-icon-btn mobile-menu-toggle js-menu-toggle d-md-none">
                        <span class="icon-menu"></span>
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Mobile Navigation Menu -->
        <div class="mobile-nav d-md-none">
            <nav class="site-navigation" role="navigation">
                <ul class="site-menu-mobile list-unstyled">
                    <li class="{{ request()->routeIs('home') ? 'active' : '' }}">
                        <a href="{{ route('home') }}" class="nav-link">Beranda</a>
                    </li>
                    <li class="{{ request()->routeIs('shop') ? 'active' : '' }}">
                        <a href="{{ route('products.all') }} " class="nav-link">Belanja</a>
                    </li>
                    <li class="{{ request()->routeIs('about') ? 'active' : '' }}">
                        <a href="{{ route('about') }}" class="nav-link">Tentang</a>
                    </li>
                    <li class="{{ request()->routeIs('contact') ? 'active' : '' }}">
                        <a href="{{ route('contact') }}" class="nav-link">Kontak</a>
                    </li>
                </ul>
            </nav>
        </div>
    </div>
</div>

<!-- Include Login User Modal -->
@include('auth.components.login-user-modal')