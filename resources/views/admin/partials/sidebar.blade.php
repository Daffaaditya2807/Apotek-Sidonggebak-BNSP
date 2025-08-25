<!-- [ Sidebar Menu ] start -->
<nav class="pc-sidebar">
  <div class="navbar-wrapper">
    <div class="m-header">
      <a href="{{ route('dashboard') }}" class="b-brand text-primary">
        <span class="fs-4 fw-bold">Apotek Sidonggeblak</span>
      </a>
    </div>
    <div class="navbar-content">
      <ul class="pc-navbar">
        <!-- Dashboard - Available for all admin roles -->
        @if(auth()->user()->canAccessMenu('dashboard'))
        <li class="pc-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
          <a href="{{ route('dashboard') }}" class="pc-link">
            <span class="pc-micon"><i class="ti ti-home"></i></span>
            <span class="pc-mtext">Dashboard</span>
          </a>
        </li>
        @endif

        <!-- Apoteker Section - Available for both superadmin and apoteker -->
        @if(auth()->user()->canAccessMenu('daftar_obat') || auth()->user()->canAccessMenu('transaksi'))
        <li class="pc-item pc-caption">
          <label>Apoteker</label>
          <i class="ti ti-user-cog"></i>
        </li>
        @endif

        @if(auth()->user()->canAccessMenu('daftar_obat'))
        <li class="pc-item {{ request()->routeIs('obat.*') ? 'active' : '' }}">
          <a href="{{ route('obat.index') }}" class="pc-link">
            <span class="pc-micon"><i class="ti ti-pill"></i></span>
            <span class="pc-mtext">Daftar Obat</span>
          </a>
        </li>
        @endif

        @if(auth()->user()->canAccessMenu('transaksi'))
        <li class="pc-item {{ request()->routeIs('penjualan.*') ? 'active' : '' }}">
          <a href="{{ route('penjualan.index') }}" class="pc-link">
            <span class="pc-micon"><i class="ti ti-shopping-cart"></i></span>
            <span class="pc-mtext">Transaksi</span>
          </a>
        </li>
        @endif
        @if(auth()->user()->canAccessMenu('kadaluarsa'))
        <li class="pc-item {{ request()->routeIs('list.obat.expired') ? 'active' : '' }}">
          <a href="{{ route('list.obat.expired') }}" class="pc-link">
            <span class="pc-micon"><i class="ti ti-alert-circle"></i></span>
            <span class="pc-mtext">Kadaluarsa & Lama</span>
          </a>
        </li>
        @endif
        <!-- Super Admin Section - Only available for superadmin -->
        @if(auth()->user()->isSuperAdmin())
        <li class="pc-item pc-caption">
          <label>Super Admin</label>
          <i class="ti ti-shield-lock"></i>
        </li>
        
        <li class="pc-item {{ request()->routeIs('admin.apoteker.*') ? 'active' : '' }}">
          <a href="{{ route('admin.apoteker.index') }}" class="pc-link">
            <span class="pc-micon"><i class="ti ti-users"></i></span>
            <span class="pc-mtext">Daftar Apoteker</span>
          </a>
        </li>
        
        <li class="pc-item {{ request()->routeIs('admin.supplier*') ? 'active' : '' }}">
          <a href="{{ route('admin.supplier') }}" class="pc-link">
            <span class="pc-micon"><i class="ti ti-truck-delivery"></i></span>
            <span class="pc-mtext">Daftar Supplier</span>
          </a>
        </li>
        
        <li class="pc-item {{ request()->routeIs('pembelian*') ? 'active' : '' }}">
          <a href="{{ route('pembelian.index') }}" class="pc-link">
            <span class="pc-micon"><i class="ti ti-package"></i></span>
            <span class="pc-mtext">Pembelian Obat</span>
          </a>
        </li>
        
        <li class="pc-item {{ request()->routeIs('admin.pelanggan*') ? 'active' : '' }}">
          <a href="{{ route('admin.pelanggan') }}" class="pc-link">
            <span class="pc-micon"><i class="ti ti-user"></i></span>
            <span class="pc-mtext">Daftar Pelanggan</span>
          </a>
        </li>
        
        <li class="pc-item {{ request()->routeIs('admin.laporan*') ? 'active' : '' }}">
          <a href="{{ route('admin.laporan') }}" class="pc-link">
            <span class="pc-micon"><i class="ti ti-report"></i></span>
            <span class="pc-mtext">Laporan</span>
          </a>
        </li>
        @endif

        <!-- Others Section - Available for all -->
        <li class="pc-item pc-caption">
          <label>Lainnya</label>
          <i class="ti ti-dots-circle-horizontal"></i>
        </li>
        
        <li class="pc-item">
          <form method="POST" action="{{ route('logout') }}" class="d-inline w-100">
            @csrf
            <button type="submit" class="pc-link border-0 w-100 text-start bg-transparent">
              <span class="pc-micon"><i class="ti ti-logout"></i></span>
              <span class="pc-mtext">Logout</span>
            </button>
          </form>
        </li>
      </ul>
    </div>
  </div>
</nav>
<!-- [ Sidebar Menu ] end -->