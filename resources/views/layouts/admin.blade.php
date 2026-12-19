<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'Admin Dashboard') - PMB STAINAA</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link rel="stylesheet" href="{{ asset('assets_portal/bootstrap/css/bootstrap.min.css') }}">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="{{ asset('assets_portal/icons/bootstrap-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('assets_portal') }}/parsleyjs/parsley.css" />
    <link rel="stylesheet" href="{{ asset('assets_portal') }}/datatables.net-bs5/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="{{ asset('assets_portal') }}/select2/css/select2.min.css">
    <link rel="stylesheet" href="{{ asset('assets_portal') }}/sweetalert2/sweetalert2.min.css">

    <style>
        :root {
            /* Brand Colors (Official Green Palette) */
            --stainaa-gold: #20A464;       /* Accent: Hijau muda */
            --stainaa-green: #0B6B3A;      /* Primary: Hijau tua */
            --stainaa-green-light: #e6f4ea;/* Light Green Tint */
            --stainaa-dark: #212529;       /* Text: Hitam/abu gelap */
            --stainaa-dark-rgb: 33, 37, 41;
            --stainaa-brown: #198754;      /* Secondary: Hijau */
            --stainaa-bg: #FFFFFF;         /* Background: Putih */
            --stainaa-white: #FFFFFF;
            --stainaa-gray: #6C757D;       /* Secondary Text: Abu-abu */
            --stainaa-light-gray: #f8f9fa; /* Light Gray Tint */

            --sidebar-width: 260px;
            --topbar-height: 70px;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--stainaa-light-gray);
            color: var(--stainaa-dark);
            min-height: 100vh;
            margin: 0;
            overflow-x: hidden;
        }

        /* ==========================================================================
           Sidebar Navigation
           ========================================================================== */
        .admin-sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            background-color: var(--stainaa-green);
            color: var(--stainaa-white);
            z-index: 1040;
            display: flex;
            flex-direction: column;
            transition: all 0.3s ease;
            box-shadow: 4px 0 20px rgba(var(--stainaa-dark-rgb), 0.05);
            scrollbar-width: none;
            -ms-overflow-style: none;
        }

        .admin-sidebar::-webkit-scrollbar {
            display: none;
            width: 0;
            height: 0;
        }

        .sidebar-brand {
            height: var(--topbar-height);
            min-height: var(--topbar-height);
            max-height: var(--topbar-height);
            flex-shrink: 0;
            box-sizing: border-box;
            display: flex;
            align-items: center;
            padding: 0 1.5rem;
            gap: 0.75rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            text-decoration: none;
            color: var(--stainaa-white);
        }

        .sidebar-logo {
            height: 38px;
            width: auto;
            object-fit: contain;
            filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.2));
        }

        .sidebar-menu {
            flex-grow: 1;
            flex-shrink: 1;
            min-height: 0;
            overflow-y: auto;
            padding: 1.25rem 0;
            margin: 0;
            list-style: none;
            scrollbar-width: none; /* Firefox */
            -ms-overflow-style: none; /* IE/Edge */
        }

        .sidebar-menu::-webkit-scrollbar {
            display: none; /* Chrome, Safari, Opera */
            width: 0;
            height: 0;
        }

        .sidebar-heading {
            padding: 0.6rem 1.5rem 0.35rem 1.5rem;
            font-size: 0.68rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            color: rgba(255, 255, 255, 0.5);
        }

        .sidebar-item {
            margin: 0.15rem 0;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 0.85rem;
            padding: 0.7rem 1.5rem;
            color: rgba(255, 255, 255, 0.85);
            text-decoration: none;
            font-size: 0.88rem;
            font-weight: 500;
            border-left: 4px solid transparent;
            transition: all 0.2s ease-in-out;
        }

        /* Sidebar Link Hover Effect */
        .sidebar-link:hover {
            color: var(--stainaa-white);
            background-color: rgba(255, 255, 255, 0.1);
            border-left-color: var(--stainaa-gold);
        }

        /* Sidebar Link Active State */
        .sidebar-link.active {
            color: var(--stainaa-white);
            background-color: rgba(255, 255, 255, 0.15);
            border-left-color: var(--stainaa-gold);
            font-weight: 600;
        }

        .sidebar-link i {
            font-size: 1.15rem;
            width: 22px;
            text-align: center;
            opacity: 0.9;
        }

        /* Sidebar Submenu (Cabang Menu) */
        .sidebar-chevron {
            margin-left: auto;
            font-size: 0.78rem !important;
            width: auto !important;
            transition: transform 0.25s ease;
        }

        .sidebar-link[aria-expanded="true"] .sidebar-chevron {
            transform: rotate(180deg);
        }

        .sidebar-submenu {
            list-style: none;
            padding: 0.25rem 0 0.4rem 0;
            margin: 0;
            background-color: rgba(0, 0, 0, 0.14);
        }

        .sidebar-sublink {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            padding: 0.55rem 1.5rem 0.55rem 3.1rem;
            color: rgba(255, 255, 255, 0.78);
            text-decoration: none;
            font-size: 0.82rem;
            font-weight: 500;
            border-left: 4px solid transparent;
            transition: all 0.2s ease;
        }

        .sidebar-sublink:hover {
            color: var(--stainaa-white);
            background-color: rgba(255, 255, 255, 0.08);
        }

        .sidebar-sublink.active {
            color: var(--stainaa-white);
            background-color: rgba(255, 255, 255, 0.12);
            border-left-color: var(--stainaa-gold);
            font-weight: 600;
        }

        .sidebar-sublink i {
            font-size: 0.88rem;
            opacity: 0.9;
        }

        .sidebar-footer {
            flex-shrink: 0;
            box-sizing: border-box;
            padding: 1rem 1.5rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            font-size: 0.75rem;
            color: rgba(255, 255, 255, 0.6);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        /* ==========================================================================
           Main Layout & Top Navbar
           ========================================================================== */
        .admin-main-wrapper {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: margin-left 0.3s ease;
        }

        .admin-navbar {
            height: var(--topbar-height);
            min-height: var(--topbar-height);
            max-height: var(--topbar-height);
            flex-shrink: 0;
            box-sizing: border-box;
            background-color: var(--stainaa-bg);
            border-bottom: 1px solid rgba(var(--stainaa-dark-rgb), 0.08);
            box-shadow: 0 2px 10px rgba(var(--stainaa-dark-rgb), 0.04);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 2rem;
            position: sticky;
            top: 0;
            z-index: 1030;
        }

        .sidebar-toggle-btn {
            background: none;
            border: none;
            color: var(--stainaa-dark);
            font-size: 1.25rem;
            cursor: pointer;
            padding: 0.4rem;
            display: inline-flex;
            align-items: center;
            border-radius: 8px;
            transition: background-color 0.2s ease;
        }

        .sidebar-toggle-btn:hover {
            background-color: var(--stainaa-light-gray);
            color: var(--stainaa-green);
        }

        .navbar-page-title {
            font-size: 1.05rem;
            font-weight: 700;
            color: var(--stainaa-dark);
            margin: 0;
        }

        /* ==========================================================================
           Profile Dropdown Trigger & Menu
           ========================================================================== */
        .profile-trigger-btn {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            background: none;
            border: 1px solid transparent;
            padding: 0.35rem 0.6rem 0.35rem 0.4rem;
            border-radius: 50px;
            cursor: pointer;
            transition: all 0.2s ease;
            text-decoration: none;
        }

        .profile-trigger-btn:hover,
        .profile-trigger-btn[aria-expanded="true"] {
            background-color: var(--stainaa-light-gray);
            border-color: rgba(var(--stainaa-dark-rgb), 0.08);
        }

        .profile-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid var(--stainaa-green-light);
        }

        .profile-trigger-name {
            font-size: 0.86rem;
            font-weight: 600;
            color: var(--stainaa-dark);
            line-height: 1;
            text-align: left;
        }

        .profile-trigger-role {
            font-size: 0.7rem;
            color: var(--stainaa-gray);
            line-height: 1;
            margin-top: 3px;
        }

        .profile-dropdown-menu {
            min-width: 260px;
            border-radius: 16px;
            border: 1px solid rgba(var(--stainaa-dark-rgb), 0.08);
            box-shadow: 0 12px 36px rgba(var(--stainaa-dark-rgb), 0.08), 0 4px 12px rgba(var(--stainaa-dark-rgb), 0.04);
            padding: 0;
            overflow: hidden;
            margin-top: 0.5rem !important;
            background-color: var(--stainaa-bg);
        }

        /* Dropdown Header Info */
        .dropdown-profile-header {
            padding: 1.25rem 1.25rem 1rem 1.25rem;
            background-color: #ffffff;
            display: flex;
            align-items: center;
            gap: 0.85rem;
        }

        .dropdown-profile-photo {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid var(--stainaa-green);
            flex-shrink: 0;
        }

        .dropdown-profile-fullname {
            font-size: 0.92rem;
            font-weight: 700;
            color: var(--stainaa-dark);
            margin-bottom: 2px;
            line-height: 1.2;
        }

        .dropdown-profile-email {
            font-size: 0.78rem;
            color: var(--stainaa-gray);
            margin-bottom: 4px;
            line-height: 1.2;
            word-break: break-all;
        }

        .dropdown-role-badge {
            display: inline-block;
            font-size: 0.65rem;
            font-weight: 700;
            padding: 2px 7px;
            border-radius: 4px;
            background-color: var(--stainaa-green-light);
            color: var(--stainaa-green);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* Dropdown Links & Actions */
        .dropdown-item-custom {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.65rem 1.25rem;
            font-size: 0.86rem;
            font-weight: 500;
            color: var(--stainaa-dark);
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .dropdown-item-custom:hover {
            background-color: var(--stainaa-light-gray);
            color: var(--stainaa-green);
        }

        .dropdown-item-custom i {
            font-size: 1rem;
            color: var(--stainaa-gray);
            transition: color 0.2s ease;
        }

        .dropdown-item-custom:hover i {
            color: var(--stainaa-green);
        }

        /* Logout button style */
        .btn-dropdown-logout {
            width: 100%;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.7rem 1.25rem;
            font-size: 0.86rem;
            font-weight: 600;
            color: #dc3545;
            background: none;
            border: none;
            text-align: left;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .btn-dropdown-logout:hover {
            background-color: #fef2f2;
            color: #b91c1c;
        }

        .btn-dropdown-logout i {
            font-size: 1.05rem;
            color: #dc3545;
            transition: transform 0.2s ease;
        }

        .btn-dropdown-logout:hover i {
            transform: translateX(2px);
        }

        /* Subtle divider */
        .dropdown-subtle-divider {
            height: 1px;
            background-color: var(--stainaa-light-gray);
            margin: 0;
            border: none;
        }

        /* ==========================================================================
           Content Area & Footer
           ========================================================================== */
        .admin-content {
            flex-grow: 1;
            padding: 2rem;
        }

        .admin-footer {
            background-color: var(--stainaa-bg);
            border-top: 1px solid rgba(var(--stainaa-dark-rgb), 0.06);
            padding: 1rem 2rem;
            font-size: 0.78rem;
            color: var(--stainaa-gray);
        }

        /* Mobile Responsiveness */
        @media (max-width: 991.98px) {
            .admin-sidebar {
                transform: translateX(-100%);
            }

            .admin-sidebar.show {
                transform: translateX(0);
            }

            .admin-main-wrapper {
                margin-left: 0;
            }

            .sidebar-backdrop {
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background-color: rgba(0, 0, 0, 0.4);
                z-index: 1035;
                display: none;
            }

            .sidebar-backdrop.show {
                display: block;
            }
        }
    </style>
    @stack('styles')
</head>
<body>

    <!-- Mobile Backdrop -->
    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    <!-- 1. FIXED LEFT SIDEBAR -->
    <aside class="admin-sidebar" id="adminSidebar">
        <!-- Sidebar Brand -->
        <a href="{{ route('admin.dashboard', [], false) }}" class="sidebar-brand">
            <img src="{{ asset('assets_portal/images/stainaa.png') }}" alt="Logo STAINAA" class="sidebar-logo">
            <div>
                <div class="fw-bold fs-6 lh-1">PMB STAINAA</div>
                <small style="font-size: 0.65rem; color: rgba(255, 255, 255, 0.65); letter-spacing: 0.5px;">ADMIN CONSOLE</small>
            </div>
        </a>

        <!-- Sidebar Navigation Menu -->
        <ul class="sidebar-menu">
            <div class="sidebar-heading">Menu Utama</div>

            <li class="sidebar-item">
                <a href="{{ route('admin.dashboard', [], false) }}" class="sidebar-link {{ request()->is('admin/dashboard*') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <div class="sidebar-heading mt-3">Penerimaan & Seleksi</div>

            <li class="sidebar-item">
                <a href="{{ url('admin/pendaftar') }}" class="sidebar-link {{ request()->is('admin/pendaftar*') ? 'active' : '' }}">
                    <i class="bi bi-people-fill"></i>
                    <span>Data Pendaftar</span>
                </a>
            </li>

            <li class="sidebar-item">
                <a href="{{ url('admin/seleksi') }}" class="sidebar-link {{ request()->is('admin/seleksi*') ? 'active' : '' }}">
                    <i class="bi bi-mortarboard-fill"></i>
                    <span>Ujian & Seleksi</span>
                </a>
            </li>

            @php
                $isPembayaranMenu = request()->is('admin/pembayaran*');
                $pendingPayBadge = \App\Models\PmbTransaksiPembayaran::tahunAktif()
                    ->where('status_transaksi', 'proses')
                    ->count();
            @endphp
            <li class="sidebar-item">
                <a href="{{ route('admin.pembayaran') }}" class="sidebar-link {{ $isPembayaranMenu ? 'active' : '' }}">
                    <i class="bi bi-credit-card-2-front-fill"></i>
                    <span>Pembayaran</span>
                    @if($pendingPayBadge > 0)
                        <span class="badge bg-warning text-dark rounded-pill ms-auto" style="font-size: 0.65rem; padding: 2px 6px;">{{ $pendingPayBadge }}</span>
                    @endif
                </a>
            </li>

            @php
                $readyApproveBadge = \App\Models\PmbUser::where('role', 'user')
                    ->tahunAktif()
                    ->whereHas('approve', function ($q) {
                        $q->where('status_formulir', 'selesai')
                          ->where('status_seleksi', 'selesai')
                          ->where('status', 'tidak');
                    })
                    ->whereHas('transaksiPembayaran', function ($tq) {
                        $tq->where('status_transaksi', 'selesai')->tahunAktif();
                    })
                    ->count();
            @endphp
            <li class="sidebar-item">
                <a href="{{ route('admin.kelulusan') }}" class="sidebar-link {{ request()->is('admin/kelulusan*') ? 'active' : '' }}">
                    <i class="bi bi-award-fill"></i>
                    <span>Approve &amp; Kelulusan</span>
                    @if($readyApproveBadge > 0)
                        <span class="badge bg-warning text-dark rounded-pill ms-auto" style="font-size: 0.65rem; padding: 2px 6px;">{{ $readyApproveBadge }}</span>
                    @endif
                </a>
            </li>

            <div class="sidebar-heading mt-3">Laporan & Pengaturan</div>

            <li class="sidebar-item">
                <a href="{{ url('admin/laporan') }}" class="sidebar-link {{ request()->is('admin/laporan*') ? 'active' : '' }}">
                    <i class="bi bi-printer-fill"></i>
                    <span>Laporan & Cetak</span>
                </a>
            </li>

            <li class="sidebar-item">
                <a href="{{ url('admin/pengaturan') }}" class="sidebar-link {{ request()->is('admin/pengaturan*') ? 'active' : '' }}">
                    <i class="bi bi-gear-fill"></i>
                    <span>Pengaturan PMB</span>
                </a>
            </li>
        </ul>

        <!-- Sidebar Footer -->
        <div class="sidebar-footer">
            <span>Versi Sistem 2.0</span>
            <span class="badge bg-white text-dark font-monospace" style="font-size: 0.65rem;">T.A. {{ date('Y') }}</span>
        </div>
    </aside>

    <!-- 2. MAIN WRAPPER (NAVBAR + CONTENT + FOOTER) -->
    <div class="admin-main-wrapper">
        <!-- TOP NAVBAR -->
        <header class="admin-navbar">
            <div class="d-flex align-items-center gap-3">
                <button type="button" class="sidebar-toggle-btn" id="sidebarToggleBtn" aria-label="Toggle Sidebar">
                    <i class="bi bi-list"></i>
                </button>
                <h5 class="navbar-page-title d-none d-sm-block">@yield('page-title', 'Dashboard Administrator')</h5>
            </div>

            <div class="d-flex align-items-center gap-3">
                <!-- Portal Link -->
                <a href="{{ url('/') }}" target="_blank" class="btn btn-sm btn-outline-secondary rounded-pill px-3 py-1 d-none d-md-inline-flex align-items-center gap-1" style="font-size: 0.78rem;">
                    <i class="bi bi-box-arrow-up-right"></i> Lihat Portal PMB
                </a>

                <!-- NAVBAR RIGHT SECTION: PROFILE DROPDOWN -->
                <div class="dropdown">
                    <!-- Profile Trigger Button -->
                    <button class="profile-trigger-btn" type="button" id="adminProfileDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                        <img src="{{ Auth::user()->foto ?? asset('assets_portal/images/stainaa.png') }}" 
                             alt="Foto Profil" 
                             class="profile-avatar">
                        <div class="d-none d-md-block text-start">
                            <div class="profile-trigger-name">{{ Auth::user()->nama ?? 'Administrator' }}</div>
                            <div class="profile-trigger-role">{{ Auth::user()->role ?? 'Super Admin' }}</div>
                        </div>
                        <i class="bi bi-chevron-down ms-1" style="font-size: 0.75rem; color: var(--stainaa-gray);"></i>
                    </button>

                    <!-- Sleek Profile Dropdown Menu -->
                    <div class="dropdown-menu dropdown-menu-end profile-dropdown-menu" aria-labelledby="adminProfileDropdown">
                        <!-- Dropdown Header: Photo, Full Name, Email, Role -->
                        <div class="dropdown-profile-header">
                            <img src="{{ Auth::user()->foto ?? asset('assets_portal/images/stainaa.png') }}" 
                                 alt="Avatar Admin" 
                                 class="dropdown-profile-photo">
                            <div>
                                <div class="dropdown-profile-fullname">{{ Auth::user()->nama ?? 'Administrator PMB' }}</div>
                                <div class="dropdown-profile-email">{{ Auth::user()->email ?? 'admin@stainaa.ac.id' }}</div>
                                <span class="dropdown-role-badge">{{ Auth::user()->role ?? 'Super Admin' }}</span>
                            </div>
                        </div>

                        <!-- Subtle Divider -->
                        <hr class="dropdown-subtle-divider">

                        <!-- Dropdown Nav Links -->
                        <div class="py-1">
                            <a href="{{ url('admin/profil') }}" class="dropdown-item-custom">
                                <i class="bi bi-person-gear"></i>
                                <span>Pengaturan Profil</span>
                            </a>
                            <a href="{{ url('admin/aktivitas') }}" class="dropdown-item-custom">
                                <i class="bi bi-clock-history"></i>
                                <span>Log Aktivitas</span>
                            </a>
                        </div>

                        <!-- Subtle Divider -->
                        <hr class="dropdown-subtle-divider">

                        <!-- Logout Action -->
                        <form action="{{ route('admin.logout', [], false) }}" method="POST" class="m-0">
                            @csrf
                            <button type="submit" class="btn-dropdown-logout" onclick="return confirm('Apakah Anda yakin ingin keluar dari sesi Administrator?')">
                                <i class="bi bi-box-arrow-right"></i>
                                <span>Keluar (Logout)</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <!-- MAIN CONTENT AREA -->
        <main class="admin-content">
            <!-- Global Flash Alerts for Admin -->
            @if(session('success'))
                <div class="alert alert-success border-0 shadow-sm rounded-3 d-flex align-items-center gap-2 mb-4" role="alert">
                    <i class="bi bi-check-circle-fill fs-5 text-success"></i>
                    <div>{{ session('success') }}</div>
                    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger border-0 shadow-sm rounded-3 d-flex align-items-center gap-2 mb-4" role="alert">
                    <i class="bi bi-exclamation-triangle-fill fs-5 text-danger"></i>
                    <div>{{ session('error') }}</div>
                    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(isset($errors) && $errors->any())
                <div class="alert alert-danger border-0 shadow-sm rounded-3 mb-4" role="alert">
                    <div class="d-flex align-items-center justify-content-between mb-1">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-exclamation-octagon-fill fs-5 text-danger"></i>
                            <strong>Mohon periksa kembali input Anda:</strong>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                    <ul class="mb-0 ps-4 small">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>

        <!-- FOOTER -->
        <footer class="admin-footer">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
                <div>
                    &copy; {{ date('Y') }} <strong>PMB STAINAA Banyuwangi</strong> &mdash; STAI Nurul Abror Al-Robbaniyin. Seluruh hak cipta dilindungi.
                </div>
                <div>
                    Konsol Administrasi PMB Online
                </div>
            </div>
        </footer>
    </div>

    <!-- Scripts -->
    <script src="{{ asset('assets_portal/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets_portal') }}/jquery/jquery.min.js"></script>
    <script src="{{ asset('assets_portal') }}/parsleyjs/parsley.min.js"></script>
    <script src="{{ asset('assets_portal') }}/parsleyjs/i18n/id.js"></script>
    <script src="{{ asset('assets_portal') }}/sweetalert2/sweetalert2.all.min.js"></script>
    <script src="{{ asset('assets_portal') }}/datatables/js/dataTables.min.js"></script>
    <script src="{{ asset('assets_portal') }}/datatables.net-bs5/js/dataTables.bootstrap5.min.js"></script>
    <script src="{{ asset('assets_portal') }}/select2/js/select2.full.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Responsive Sidebar Toggle for Tablet / Mobile
            const sidebar = document.getElementById('adminSidebar');
            const toggleBtn = document.getElementById('sidebarToggleBtn');
            const backdrop = document.getElementById('sidebarBackdrop');

            if (toggleBtn && sidebar && backdrop) {
                toggleBtn.addEventListener('click', function () {
                    sidebar.classList.toggle('show');
                    backdrop.classList.toggle('show');
                });

                backdrop.addEventListener('click', function () {
                    sidebar.classList.remove('show');
                    backdrop.classList.remove('show');
                });
            }
        });

        // Auto-dismiss alert notifications after 5 seconds
        $(document).ready(function() {
            setTimeout(function() {
                $('.alert-dismissible:not(.alert-light), .alert:has(.btn-close):not(.alert-light)').fadeTo(500, 0).slideUp(400, function() {
                    $(this).remove();
                });
            }, 5000);
        });
    </script>
    @stack('scripts')
</body>
</html>
