<div class="sidebar" data-background-color="dark">
    <div class="sidebar-logo">
        <!-- Logo Header -->
        <div class="logo-header" data-background-color="dark">
            <a href="{{ route('admin.dashboard') }}" class="logo">
                <img src="{{ URL::asset('assets/admin/assets/img/kaiadmin/logo_light.svg') }}" alt="navbar brand"
                    class="navbar-brand" height="20" />
            </a>
            <div class="nav-toggle">
                <button class="btn btn-toggle toggle-sidebar">
                    <i class="gg-menu-right"></i>
                </button>
                <button class="btn btn-toggle sidenav-toggler">
                    <i class="gg-menu-left"></i>
                </button>
            </div>
            <button class="topbar-toggler more">
                <i class="gg-more-vertical-alt"></i>
            </button>
        </div>
        <!-- End Logo Header -->
    </div>
    <div class="sidebar-wrapper scrollbar scrollbar-inner">
        <div class="sidebar-content">
            <ul class="nav nav-secondary">
                <li class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <a href="{{ route('admin.dashboard') }}" class="nav-link">
                        <i class="fas fa-home"></i>
                        <p>Dashboard</p>
                    </a>
                </li>
                <li class="nav-section">
                    <span class="sidebar-mini-icon">
                        <i class="fa fa-ellipsis-h"></i>
                    </span>
                    <h4 class="text-section">Profil Kelurahan</h4>
                </li>
                <li class="nav-item {{ request()->routeIs('admin.village-profile.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.village-profile.index') }}">
                        <i class="fas fa-map-marker-alt"></i>
                        <p>Data Umum</p>
                    </a>
                </li>
                <li class="nav-section">
                    <span class="sidebar-mini-icon">
                        <i class="fa fa-ellipsis-h"></i>
                    </span>
                    <h4 class="text-section">Kependudukan</h4>
                </li>
                <li class="nav-item {{ request()->routeIs('admin.demographics.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.demographics.index') }}">
                        <i class="fas fa-users"></i>
                        <p>Data Demografi</p>
                    </a>
                </li>
                <li class="nav-item {{ request()->routeIs('admin.occupations.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.occupations.index') }}">
                        <i class="fas fa-briefcase"></i>
                        <p>Data Pekerjaan</p>
                    </a>
                </li>
                <li class="nav-item {{ request()->routeIs('admin.religions.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.religions.index') }}">
                        <i class="fas fa-pray"></i>
                        <p>Data Agama</p>
                    </a>
                </li>
                <li class="nav-item {{ request()->routeIs('admin.educations.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.educations.index') }}">
                        <i class="fas fa-graduation-cap"></i>
                        <p>Data Pendidikan</p>
                    </a>
                </li>
                <li class="nav-section">
                    <span class="sidebar-mini-icon">
                        <i class="fa fa-ellipsis-h"></i>
                    </span>
                    <h4 class="text-section">Sarana & Prasarana</h4>
                </li>
                <li class="nav-item {{ request()->routeIs('admin.facilities.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.facilities.index') }}">
                        <i class="fas fa-building"></i>
                        <p>Fasilitas</p>
                    </a>
                </li>
                <li class="nav-item {{ request()->routeIs('admin.land-uses.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.land-uses.index') }}">
                        <i class="fas fa-map"></i>
                        <p>Penggunaan Lahan</p>
                    </a>
                </li>
                <li class="nav-section">
                    <span class="sidebar-mini-icon">
                        <i class="fa fa-ellipsis-h"></i>
                    </span>
                    <h4 class="text-section">Pemerintahan</h4>
                </li>
                <li class="nav-item {{ request()->routeIs('admin.village-officials.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.village-officials.index') }}">
                        <i class="fas fa-user-tie"></i>
                        <p>Perangkat Desa</p>
                    </a>
                </li>
                <li class="nav-item {{ request()->routeIs('admin.village-finances.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.village-finances.index') }}">
                        <i class="fas fa-money-bill-wave"></i>
                        <p>Keuangan Desa</p>
                    </a>
                </li>
                <li class="nav-section">
                    <span class="sidebar-mini-icon">
                        <i class="fa fa-ellipsis-h"></i>
                    </span>
                    <h4 class="text-section">Prestasi</h4>
                </li>
                <li class="nav-item {{ request()->routeIs('admin.achievements.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.achievements.index') }}">
                        <i class="fas fa-trophy"></i>
                        <p>Prestasi Kelurahan</p>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</div>
