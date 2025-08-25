<!DOCTYPE html>
<html lang="en">
<head>
    <title>@yield('title', 'Apotek Sidonggeblak')</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <link href="https://fonts.googleapis.com/css?family=Rubik:400,700|Crimson+Text:400,400i" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <link rel="stylesheet" href="{{ asset('assets/landing/fonts/icomoon/style.css') }}">

    <link rel="stylesheet" href="{{ asset('assets/landing/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/landing/css/magnific-popup.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/landing/css/jquery-ui.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/landing/css/owl.carousel.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/landing/css/owl.theme.default.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/landing/css/aos.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/landing/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/landing/css/hero-custom.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/landing/css/header-custom.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/landing/css/product-card.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/landing/css/product-detail.css') }}">

    @stack('styles')
    
    <!-- Clean Header Styles to Match Reference Image -->
    <style>
        /* Header Container */
        .site-navbar {
            background-color: #fff;
            border-bottom: 1px solid #e0e0e0;
            padding: 18px 0;
            position: relative;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }

        /* Logo Styles */
        .site-logo {
            margin: 0;
        }

        .logo-text {
            font-size: 20px;
            font-weight: 700;
            color: #2c3e50;
            text-decoration: none;
            letter-spacing: 0.8px;
            display: inline-block;
        }

        .logo-text:hover {
            color: #2c3e50;
            text-decoration: none;
        }

        /* Navigation Menu Styles */
        .site-menu {
            list-style: none;
            margin: 0;
            padding: 0;
            gap: 2.5rem;
        }

        .site-menu li {
            margin: 0;
        }

        .nav-link-custom {
            color: #555;
            text-decoration: none !important;
            font-size: 14px;
            font-weight: 500;
            padding: 10px 0;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            position: relative;
            border-bottom: 2px solid transparent;
        }

        .nav-link-custom:hover {
            color: #2c3e50;
            text-decoration: none !important;
        }

        .site-menu li.active .nav-link-custom {
            color: #2c3e50;
            text-decoration: none !important;
            border-bottom: 2px solid #3498db;
        }

        /* Override original style.css active menu underline */
        .site-navbar .site-navigation .site-menu .active > a:before {
            display: none !important;
        }
        
        .site-navbar .site-navigation .site-menu .active > a {
            color: #2c3e50 !important;
            position: relative;
        }

        /* Header Icons Section */
        .header-icons {
            gap: 1.8rem;
        }

        .header-icon-btn {
            display: inline-flex;
            align-items: center;
            color: #555;
            text-decoration: none;
            font-size: 18px;
            transition: all 0.3s ease;
            gap: 8px;
            padding: 8px;
            border-radius: 4px;
        }

        .header-icon-btn:hover {
            color: #2c3e50;
            text-decoration: none;
            background-color: #f8f9fa;
        }

        /* Cart Badge */
        .cart-badge {
            position: absolute;
            top: -8px;
            right: -8px;
            background-color: #dc3545;
            color: white;
            font-size: 11px;
            font-weight: 600;
            min-width: 18px;
            height: 18px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            line-height: 1;
        }

        /* User Authentication Styles */
        .user-name {
            font-size: 14px;
            font-weight: 500;
            color: #555;
            margin-left: 4px;
        }

        .guest-text {
            font-size: 14px;
            font-weight: 500;
            color: #555;
            margin-left: 4px;
        }

        .user-toggle:hover .user-name,
        .user-guest:hover .guest-text {
            color: #2c3e50;
        }

        /* Dropdown Improvements */
        .dropdown-menu {
            min-width: 200px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            border: 1px solid #e0e0e0;
            border-radius: 6px;
            margin-top: 8px;
        }

        .dropdown-header {
            padding: 12px 16px;
            background-color: #f8f9fa;
            border-bottom: 1px solid #e0e0e0;
            border-radius: 6px 6px 0 0;
        }

        .dropdown-item {
            padding: 10px 16px;
            font-size: 14px;
            color: #666;
            transition: background-color 0.2s ease;
        }

        .dropdown-item:hover {
            background-color: #f8f9fa;
            color: #333;
        }

        /* Mobile Navigation */
        .mobile-nav {
            display: none;
            background-color: #fff;
            border-top: 1px solid #e0e0e0;
            padding: 1rem 0;
        }

        .mobile-nav.show {
            display: block;
        }

        .site-menu-mobile {
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .site-menu-mobile li {
            border-bottom: 1px solid #f0f0f0;
        }

        .site-menu-mobile li:last-child {
            border-bottom: none;
        }

        .site-menu-mobile .nav-link {
            display: block;
            padding: 12px 16px;
            color: #666;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.2s ease;
        }

        .site-menu-mobile .nav-link:hover,
        .site-menu-mobile li.active .nav-link {
            background-color: #f8f9fa;
            color: #333;
            text-decoration: none;
        }

        /* Mobile Menu Toggle */
        .mobile-menu-toggle {
            font-size: 18px;
        }

        /* Responsive Adjustments */
        @media (max-width: 991.98px) {
            .header-icons {
                gap: 1.2rem;
            }
            
            .nav-link-custom {
                font-size: 13px;
                gap: 2rem;
            }
        }

        @media (max-width: 767.98px) {
            .site-navbar {
                padding: 15px 0;
            }

            .logo-text {
                font-size: 18px;
                letter-spacing: 0.5px;
            }

            .header-icons {
                gap: 1rem;
            }

            .header-icon-btn {
                font-size: 16px;
                padding: 6px;
            }

            .user-name,
            .guest-text {
                display: none;
            }

            .dropdown-menu {
                min-width: 180px;
                right: 0 !important;
                left: auto !important;
            }
        }

        @media (max-width: 575.98px) {
            .site-navbar {
                padding: 12px 0;
            }
            
            .logo-text {
                font-size: 16px;
            }
            
            .header-icons {
                gap: 0.8rem;
            }
            
            .header-icon-btn {
                font-size: 16px;
                padding: 4px;
            }
        }

        /* Clean Row Alignment */
        .row.align-items-center {
            min-height: 65px;
        }

        /* Perfect spacing matching reference image */
        .container {
            max-width: 1200px;
        }

        /* Icon alignment improvements */
        .header-icon-btn .icon-search,
        .header-icon-btn .icon-shopping-bag,
        .header-icon-btn .icon-user,
        .header-icon-btn .icon-menu {
            font-size: 18px;
            line-height: 1;
        }
    </style>
</head>

<body>
    <div class="site-wrap">
        @include('landing.partials.header')
        
        <!-- Success/Error Messages -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show position-fixed" style="top: 80px; right: 20px; z-index: 9999;">
                {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show position-fixed" style="top: 80px; right: 20px; z-index: 9999;">
                {{ session('error') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show position-fixed" style="top: 80px; right: 20px; z-index: 9999;">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif
        
        @yield('content')
        
        @include('landing.partials.footer')
    </div>
    <script src="{{ asset('assets/landing/js/jquery-3.3.1.min.js') }}"></script>
    <script src="{{ asset('assets/landing/js/jquery-ui.js') }}"></script>
    <script src="{{ asset('assets/landing/js/popper.min.js') }}"></script>
    <script src="{{ asset('assets/landing/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('assets/landing/js/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('assets/landing/js/jquery.magnific-popup.min.js') }}"></script>
    <script src="{{ asset('assets/landing/js/aos.js') }}"></script>
    <script src="{{ asset('assets/landing/js/main.js') }}"></script>

    @stack('scripts')

    <!-- Mobile menu toggle script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const mobileMenuToggle = document.querySelector('.js-menu-toggle');
            const mobileNav = document.querySelector('.mobile-nav');
            
            if (mobileMenuToggle && mobileNav) {
                mobileMenuToggle.addEventListener('click', function(e) {
                    e.preventDefault();
                    mobileNav.classList.toggle('show');
                    
                    // Toggle hamburger icon (if you want to change it)
                    const icon = this.querySelector('span');
                    if (mobileNav.classList.contains('show')) {
                        icon.innerHTML = '&times;'; // Close icon
                        icon.style.fontSize = '1.5rem';
                    } else {
                        icon.className = 'icon-menu'; // Back to hamburger
                        icon.style.fontSize = '';
                        icon.innerHTML = '';
                    }
                });
            }

            // Close mobile menu when clicking on a link
            document.querySelectorAll('.site-menu-mobile .nav-link').forEach(function(link) {
                link.addEventListener('click', function() {
                    if (mobileNav) {
                        mobileNav.classList.remove('show');
                        const icon = mobileMenuToggle.querySelector('span');
                        icon.className = 'icon-menu';
                        icon.style.fontSize = '';
                        icon.innerHTML = '';
                    }
                });
            });

            // Close mobile menu when clicking outside
            document.addEventListener('click', function(e) {
                if (mobileNav && mobileNav.classList.contains('show')) {
                    if (!mobileNav.contains(e.target) && !mobileMenuToggle.contains(e.target)) {
                        mobileNav.classList.remove('show');
                        const icon = mobileMenuToggle.querySelector('span');
                        icon.className = 'icon-menu';
                        icon.style.fontSize = '';
                        icon.innerHTML = '';
                    }
                }
            });
        });
    </script>
</body>
</html>