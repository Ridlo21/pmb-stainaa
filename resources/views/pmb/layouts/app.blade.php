<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Portal PMB STAINAA') - Penerimaan Mahasiswa Baru</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 CSS -->
    <link rel="stylesheet" href="{{ asset('assets_portal/bootstrap/css/bootstrap.min.css') }}">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="{{ asset('assets_portal/icons/bootstrap-icons.css') }}">

    <!-- Custom Style -->
    <link rel="stylesheet" href="{{ asset('assets_mhs/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets_portal') }}/parsleyjs/parsley.css" />
    <link rel="stylesheet" href="{{ asset('assets_portal') }}/datatables.net-bs5/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="{{ asset('assets_portal') }}/select2/css/select2.min.css">
    <link rel="stylesheet" href="{{ asset('assets_portal') }}/sweetalert2/sweetalert2.min.css">

    @stack('styles')
</head>
<body>

    <!-- Header Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark pmb-navbar no-print py-3">
        <div class="container py-0">
            <a class="navbar-brand d-flex align-items-center gap-2 py-0" href="{{ route('pmb.dashboard') }}">
                <img src="{{ asset('assets_portal/images/stainaa.png') }}" alt="Logo STAINAA" class="pmb-brand-logo">
                <div class="d-flex flex-column justify-content-center">
                    <span class="fw-bold fs-6 lh-1 text-white">PMB STAINAA</span>
                    <small class="text-white-50 lh-1" style="font-size: 0.65rem; letter-spacing: 0.5px; margin-top: 2px;">STAI NURUL ABROR AL-ROBBANIYIN</small>
                </div>
            </a>
            
            <button class="navbar-toggler border-0 py-1 px-2" type="button" data-bs-toggle="collapse" data-bs-target="#navbarPmb">
                <span class="navbar-toggler-icon" style="width: 1.25em; height: 1.25em;"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarPmb">
                @auth
                @php
                    // Placeholder / Default logic for sequential access
                    $approveData = $approve ?? (Auth::check() ? (Auth::user()->approve ?? \App\Models\PmbApprove::where('token', Auth::user()->token)->first()) : null);

                    $isFormulirComplete   = $isFormulirComplete ?? ($approveData ? $approveData->status_formulir === 'selesai' : false);
                    $isSeleksiComplete    = $isSeleksiComplete ?? ($approveData ? $approveData->status_seleksi === 'selesai' : false);
                    $isPembayaranComplete = $isPembayaranComplete ?? ($approveData ? $approveData->status_pembayaran === 'selesai' : false);
                    $isApprovedAccount    = $approveData ? ($approveData->status === 'setuju') : false;

                    // Aturan Akses Menu:
                    // - Jika sudah di-approve & pembayaran LUNAS: SEMUA fitur (Formulir, Seleksi, Pembayaran) DIKUNCI.
                    // - Jika sudah di-approve & angsuran BELUM lunas: Formulir & Seleksi DIKUNCI, Pembayaran TETAP TERBUKA.
                    // - Jika belum di-approve: akses berurutan (Formulir -> Seleksi -> Pembayaran).
                    $canAccessFormulir   = !$isApprovedAccount;
                    $canAccessSeleksi    = $isFormulirComplete && !$isApprovedAccount;
                    $canAccessPembayaran = $isApprovedAccount
                        ? !$isPembayaranComplete
                        : ($isFormulirComplete && $isSeleksiComplete);
                @endphp

                <ul class="navbar-nav mx-auto mb-0 gap-1">
                    <!-- Dashboard (Selalu Terbuka) -->
                    <li class="nav-item">
                        <a class="nav-link text-white {{ request()->routeIs('pmb.dashboard') ? 'active' : '' }}" 
                           href="{{ route('pmb.dashboard') }}">
                            Dashboard
                        </a>
                    </li>

                    <!-- Step 1: Formulir & Berkas (Dikunci jika sudah di-approve) -->
                    <li class="nav-item" @if(!$canAccessFormulir) title="Akun Anda sudah diterima di STAINAA, fitur Formulir dikunci" @endif>
                        <a class="nav-link text-white {{ !$canAccessFormulir ? 'is-disabled pointer-events-none' : '' }} {{ request()->routeIs('pmb.formulir*') ? 'active' : '' }}" 
                           href="{{ $canAccessFormulir ? route('pmb.formulir') : 'javascript:void(0)' }}"
                           @if(!$canAccessFormulir) tabindex="-1" aria-disabled="true" @endif>
                            Formulir & Berkas
                            @if(!$canAccessFormulir)
                                <i class="bi bi-lock-fill ms-1" style="font-size: 0.72rem; opacity: 0.85;"></i>
                            @endif
                        </a>
                    </li>

                    <!-- Step 2: Seleksi & Ujian (Dikunci jika belum isi formulir atau sudah di-approve) -->
                    <li class="nav-item" @if(!$canAccessSeleksi) title="{{ $isApprovedAccount ? 'Akun Anda sudah diterima di STAINAA, fitur Seleksi dikunci' : 'Selesaikan Formulir & Berkas terlebih dahulu' }}" @endif>
                        <a class="nav-link text-white {{ !$canAccessSeleksi ? 'is-disabled pointer-events-none' : '' }} {{ request()->routeIs('pmb.seleksi*') ? 'active' : '' }}" 
                           href="{{ $canAccessSeleksi ? route('pmb.seleksi') : 'javascript:void(0)' }}"
                           @if(!$canAccessSeleksi) tabindex="-1" aria-disabled="true" @endif>
                            Seleksi & Ujian
                            @if(!$canAccessSeleksi)
                                <i class="bi bi-lock-fill ms-1" style="font-size: 0.72rem; opacity: 0.85;"></i>
                            @endif
                        </a>
                    </li>

                    <!-- Step 3: Pembayaran (Dikunci jika belum ujian, ATAU sudah di-approve & LUNAS) -->
                    <li class="nav-item" @if(!$canAccessPembayaran) title="{{ ($isApprovedAccount && $isPembayaranComplete) ? 'Pembayaran telah lunas & akun sudah diterima' : 'Selesaikan Seleksi & Ujian terlebih dahulu' }}" @endif>
                        <a class="nav-link text-white {{ !$canAccessPembayaran ? 'is-disabled pointer-events-none' : '' }} {{ request()->routeIs('pmb.pembayaran*') ? 'active' : '' }}" 
                           href="{{ $canAccessPembayaran ? route('pmb.pembayaran') : 'javascript:void(0)' }}"
                           @if(!$canAccessPembayaran) tabindex="-1" aria-disabled="true" @endif>
                            Pembayaran
                            @if(!$canAccessPembayaran)
                                <i class="bi bi-lock-fill ms-1" style="font-size: 0.72rem; opacity: 0.85;"></i>
                            @endif
                        </a>
                    </li>
                </ul>

                <div class="d-flex align-items-center gap-2">
                    <div class="text-end d-none d-lg-block">
                        <div class="fw-semibold text-white text-truncate lh-1" style="max-width: 160px; font-size: 0.82rem;">{{ Auth::user()->nama }}</div>
                        <span class="badge bg-warning text-dark font-monospace mt-1" style="font-size: 0.65rem; padding: 2px 6px;">
                            {{ Auth::user()->token }}
                        </span>
                    </div>

                    <form id="formLogoutPmb" action="{{ route('pmb.logout') }}" method="POST" class="m-0 ms-1">
                        @csrf
                        <button type="button" class="btn btn-outline-light btn-sm rounded-pill px-3 py-1 btn-pmb-logout" style="font-size: 0.78rem;">
                            Keluar
                        </button>
                    </form>
                </div>
                @else
                <ul class="navbar-nav ms-auto mb-0">
                    <li class="nav-item">
                        <a class="nav-link text-white" href="{{ route('pmb.login') }}">Masuk</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-warning btn-sm rounded-pill px-3 py-1 ms-2 fw-semibold" style="font-size: 0.8rem;" href="{{ route('pmb.register') }}">
                            Daftar Akun
                        </a>
                    </li>
                </ul>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Main Content Container -->
    <main class="flex-grow-1 py-4">
        <div class="container">
            <!-- Flash Notifications -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 d-flex align-items-center gap-2" role="alert">
                    <i class="bi bi-check-circle-fill fs-5 text-success"></i>
                    <div>{{ session('success') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3 d-flex align-items-center gap-2" role="alert">
                    <i class="bi bi-exclamation-triangle-fill fs-5 text-danger"></i>
                    <div>{{ session('error') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('info'))
                <div class="alert alert-info alert-dismissible fade show border-0 shadow-sm rounded-3 d-flex align-items-center gap-2" role="alert">
                    <i class="bi bi-info-circle-fill fs-5 text-info"></i>
                    <div>{{ session('info') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3" role="alert">
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <i class="bi bi-exclamation-octagon-fill fs-5"></i>
                        <strong>Mohon periksa kembali formulir Anda:</strong>
                    </div>
                    <ul class="mb-0 ps-4">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-white border-top py-4 mt-auto no-print">
        <div class="container text-center text-muted small">
            <div class="row align-items-center">
                <div class="col-md-6 text-md-start mb-2 mb-md-0">
                    &copy; {{ date('Y') }} <strong>PMB STAINAA Banyuwangi</strong>. Seluruh hak cipta dilindungi.
                </div>
                <div class="col-md-6 text-md-end">
                    <span>Layanan Bantuan PMB: <i class="bi bi-whatsapp text-success ms-1"></i> 0859-2634-6605</span>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5 JS -->
    <script src="{{ asset('assets_portal/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets_portal') }}/jquery/jquery.min.js"></script>
    <script src="{{ asset('assets_portal') }}/parsleyjs/parsley.min.js"></script>
    <script src="{{ asset('assets_portal') }}/parsleyjs/i18n/id.js"></script>
    <script src="{{ asset('assets_portal') }}/sweetalert2/sweetalert2.all.min.js"></script>
    <script src="{{ asset('assets_portal') }}/datatables/js/dataTables.min.js"></script>
    <script src="{{ asset('assets_portal') }}/datatables.net-bs5/js/dataTables.bootstrap5.min.js"></script>
    <script src="{{ asset('assets_portal') }}/select2/js/select2.full.min.js"></script>
    <script src="{{ asset('assets_portal') }}/select2/js/i18n/id.js"></script>
    @stack('scripts')
    <script>
        $(document).on('click', '.btn-pmb-logout', function(e) {
            e.preventDefault();
            var form = $(this).closest('form');
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: 'Konfirmasi Keluar',
                    text: 'Apakah Anda yakin ingin keluar dari akun PMB STAINAA?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc3545',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: '<i class="bi bi-box-arrow-right me-1"></i> Ya, Keluar',
                    cancelButtonText: 'Batal',
                    reverseButtons: true
                }).then(function(result) {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            } else {
                if (confirm('Apakah Anda yakin ingin keluar?')) {
                    form.submit();
                }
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
</body>
</html>
