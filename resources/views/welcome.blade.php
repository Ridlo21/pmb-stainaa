
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>PMB STAINAA</title>
  <meta content="Portal Penerimaan Mahasiswa Baru (PMB) Sekolah Tinggi Agama Islam Nurul Abror Al-Robbaniyin (STAINAA)" name="description">
  <meta content="PMB STAINAA, STAINAA, Penerimaan Mahasiswa Baru, Wongsorejo, Banyuwangi" name="keywords">

  <!-- Favicon / Google Search Icon -->
  <link rel="shortcut icon" href="{{ asset('assets_portal/images/stainaa.png') }}" type="image/png">
  <link rel="icon" href="{{ asset('assets_portal/images/stainaa.png') }}" type="image/png">
  <link rel="apple-touch-icon" href="{{ asset('assets_portal/images/stainaa.png') }}">

  <!-- Open Graph / Facebook / WhatsApp (Social Media Thumbnail) -->
  <meta property="og:type" content="website">
  <meta property="og:url" content="https://pmb-stainaa.stainaa.ac.id/">
  <meta property="og:title" content="PMB STAINAA - Penerimaan Mahasiswa Baru">
  <meta property="og:description" content="Portal Penerimaan Mahasiswa Baru (PMB) Sekolah Tinggi Agama Islam Nurul Abror Al-Robbaniyin (STAINAA). Daftar sekarang secara online / offline.">
  <meta property="og:image" content="{{ asset('assets_portal/images/stainaa.png') }}">
  <meta property="og:image:type" content="image/png">
  <meta property="og:image:width" content="512">
  <meta property="og:image:height" content="512">

  <!-- Twitter / X -->
  <meta name="twitter:card" content="summary">
  <meta name="twitter:url" content="https://pmb-stainaa.stainaa.ac.id/">
  <meta name="twitter:title" content="PMB STAINAA - Penerimaan Mahasiswa Baru">
  <meta name="twitter:description" content="Portal Penerimaan Mahasiswa Baru (PMB) Sekolah Tinggi Agama Islam Nurul Abror Al-Robbaniyin (STAINAA). Daftar sekarang secara online / offline.">
  <meta name="twitter:image" content="{{ asset('assets_portal/images/stainaa.png') }}">

  <!-- Local Dependencies (No External CDNs) -->
  <link href="{{ asset('assets_portal/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
  <link href="{{ asset('assets_portal/icons/bootstrap-icons.css') }}" rel="stylesheet">
  
  <!-- Custom Design System Stylesheet -->
  <link href="{{ asset('assets_portal/css/style.css') }}" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('assets_portal') }}/parsleyjs/parsley.css" />
  <link rel="stylesheet" href="{{ asset('assets_portal') }}/datatables.net-bs5/css/dataTables.bootstrap5.min.css">
  <link rel="stylesheet" href="{{ asset('assets_portal') }}/select2/css/select2.min.css">
</head>

<body>

  <!-- ======= Header / Navbar ======= -->
  <nav id="header" class="navbar navbar-expand-lg fixed-top py-3">
    <div class="container-fluid px-4 px-lg-5 d-flex align-items-center justify-content-between">
      
      <!-- Brand Logo & Name -->
      <a href="#" class="navbar-brand d-flex align-items-center gap-3 text-decoration-none">
        <img src="{{ asset('assets_portal/images/stainaa.png') }}" alt="STAINAA Logo">
        <span class="fw-bold text-dark fs-6 fs-sm-5 tracking-tight">PMB STAINAA</span>
      </a>

      <!-- Navbar Actions (Desktop) -->
      <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
        <ul class="navbar-nav gap-2">
          <li class="nav-item">
            <a class="nav-link scrollto active" href="#">Home</a>
          </li>
          <li class="nav-item">
            <a class="nav-link scrollto" href="#jadwal-pendaftaran">Jadwal</a>
          </li>
          <li class="nav-item">
            <a class="nav-link scrollto" href="#alur-pendaftaran">Alur</a>
          </li>
          <li class="nav-item">
            <a class="nav-link scrollto" href="#cta">Tentang</a>
          </li>
        </ul>
      </div>

      <!-- Main CTA Button -->
      <div class="d-flex align-items-center gap-3">
        @auth
          @if(Auth::user()->role === 'admin')
            <a href="{{ route('admin.dashboard') }}" class="btn btn-nav-cta d-none d-lg-inline-flex">Dashboard Admin</a>
          @else
            <a href="{{ route('pmb.dashboard') }}" class="btn btn-nav-cta d-none d-lg-inline-flex">Dashboard PMB</a>
          @endif
        @else
          <a href="{{ route('pmb.register') }}" class="btn btn-nav-cta d-none d-lg-inline-flex">Daftar Sekarang</a>
        @endauth
        
        <!-- Mobile Menu Toggle Button -->
        <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar" aria-label="Toggle navigation">
          <i class="bi bi-list"></i>
        </button>
      </div>

    </div>
  </nav>

  <!-- Mobile Offcanvas Menu -->
  <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasNavbar" aria-labelledby="offcanvasNavbarLabel">
    <div class="offcanvas-header">
      <div class="d-flex align-items-center gap-2">
        <img src="{{ asset('assets_portal/images/stainaa.png') }}" alt="STAINAA Logo" style="height: 32px; width: auto;">
        <h5 class="offcanvas-title fw-bold" id="offcanvasNavbarLabel">Menu PMB</h5>
      </div>
      <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
      <ul class="navbar-nav justify-content-end flex-grow-1 pe-3">
        <li class="nav-item">
          <a class="nav-link scrollto active" href="#" data-bs-dismiss="offcanvas">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link scrollto" href="#jadwal-pendaftaran" data-bs-dismiss="offcanvas">Jadwal</a>
        </li>
        <li class="nav-item">
          <a class="nav-link scrollto" href="#alur-pendaftaran" data-bs-dismiss="offcanvas">Alur</a>
        </li>
        <li class="nav-item">
          <a class="nav-link scrollto" href="#cta" data-bs-dismiss="offcanvas">Tentang</a>
        </li>
      </ul>
      <div class="mt-4">
        @auth
          @if(Auth::user()->role === 'admin')
            <a href="{{ route('admin.dashboard') }}" class="btn btn-nav-cta w-100 text-center">Dashboard Admin</a>
          @else
            <a href="{{ route('pmb.dashboard') }}" class="btn btn-nav-cta w-100 text-center">Dashboard PMB</a>
          @endif
        @else
          <a href="{{ route('pmb.register') }}" class="btn btn-nav-cta w-100 text-center">Daftar Sekarang</a>
        @endauth
      </div>
    </div>
  </div>
  <!-- End Header -->

  <!-- ======= Hero Section ======= -->
  <section id="hero" class="hero-section d-flex align-items-center justify-content-center">
    <div class="container px-4 px-lg-5">
      
      <!-- Hero Copy Content (Centered) -->
      <div class="row justify-content-center text-center">
        <div class="col-lg-9">
          
          <div class="hero-tag reveal-on-scroll mx-auto">
            <i class="bi bi-mortarboard-fill"></i>
            <span>Portal Penerimaan Mahasiswa Baru</span>
          </div>
          
          <h1 class="hero-heading reveal-on-scroll reveal-delay-1">
            PMB <span>STAINAA</span>
          </h1>
          
          <p class="hero-lead reveal-on-scroll reveal-delay-2 mx-auto">
            Selamat datang di portal pendaftaran Sekolah Tinggi Agama Islam Nurul Abror Al-Robbaniyin (STAINAA). Bergabunglah bersama kami untuk membangun masa depan gemilang dengan pendidikan berkualitas tinggi yang bernuansa islami.
          </p>

          <!-- CTAs -->
          <div class="d-flex flex-column flex-sm-row justify-content-center gap-3 reveal-on-scroll reveal-delay-3">
            @auth
              @if(Auth::user()->role === 'admin')
                <a href="{{ route('admin.dashboard') }}" class="btn-hero-primary">
                  <i class="bi bi-speedometer2"></i> Dashboard Admin
                </a>
                <form action="{{ route('admin.logout') }}" method="POST" class="d-inline">
                  @csrf
                  <button type="submit" class="btn-hero-secondary border-0" style="cursor: pointer;">
                    <i class="bi bi-box-arrow-right"></i> Logout Admin
                  </button>
                </form>
              @else
                <a href="{{ route('pmb.dashboard') }}" class="btn-hero-primary">
                  <i class="bi bi-speedometer2"></i> Dashboard PMB
                </a>
                <form action="{{ route('pmb.logout') }}" method="POST" class="d-inline">
                  @csrf
                  <button type="submit" class="btn-hero-secondary border-0" style="cursor: pointer;">
                    <i class="bi bi-box-arrow-right"></i> Logout
                  </button>
                </form>
              @endif
            @else
              <a href="{{ route('pmb.register') }}" class="btn-hero-primary">
                <i class="bi bi-file-earmark-bar-graph-fill"></i> Daftar Sekarang
              </a>
              <a href="{{ route('pmb.login') }}" class="btn-hero-secondary">
                <i class="bi bi-door-open"></i> Login Calon Maba
              </a>
            @endauth
            @if($landing && $landing->brosur_file)
              <a href="{{ asset($landing->brosur_file) }}" class="btn-hero-tertiary" download>
                <i class="bi bi-file-earmark-arrow-down"></i> Unduh Brosur
              </a>
            @endif
          </div>

        </div>
      </div>

    </div>
  </section>
  <!-- End Hero Section -->

  <main id="main">

    <!-- ======= Jadwal Pendaftaran Section ======= -->
    <section id="jadwal-pendaftaran" class="offline-reg-section" style="background-color: var(--stainaa-light-gray);">
      <div class="container px-4 px-lg-5">

        <div class="section-title reveal-on-scroll">
          <h2>WAKTU PENDAFTARAN</h2>
          <p>Catat tanggal penting proses seleksi penerimaan mahasiswa baru STAINAA Tahun Akademik {{ $landing->tahun_akademik ?? '2026/2027' }}.</p>
        </div>

        <div class="row g-4 justify-content-center reveal-on-scroll">
          @foreach($jadwalList as $jadwal)
            <div class="col-lg-4 col-md-6">
              <div class="step-card text-center">
                <div class="step-icon-wrapper mx-auto">
                  <i class="bi {{ $jadwal->ikon ?: 'bi-calendar-event' }}"></i>
                </div>
                <h3 class="fw-bold">{{ $jadwal->judul }}</h3>
                <p class="mb-3 text-muted">{{ $jadwal->subjudul }}</p>
                <div class="mt-auto">
                  <span class="fs-5 fw-bold" style="color: var(--stainaa-green);">{{ $jadwal->tanggal_teks }}</span>
                </div>
              </div>
            </div>
          @endforeach
        </div>
      </div>
    </section>
    <!-- End Jadwal Pendaftaran Section -->

    <!-- ======= Alur Pendaftaran Section ======= -->
    <section id="alur-pendaftaran" class="online-reg-section">
      <div class="container px-4 px-lg-5">

        <div class="section-title reveal-on-scroll">
          <h2>ALUR PENDAFTARAN</h2>
          <p>Proses penerimaan mahasiswa baru di STAINAA yang terintegrasi dalam {{ $alurList->count() }} langkah berurutan.</p>
        </div>

        <div class="row g-4 justify-content-center reveal-on-scroll">
          @foreach($alurList as $idx => $alur)
            <div class="col-lg-4 col-md-6">
              <div class="step-card">
                <div class="step-number">{{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}</div>
                <div class="step-icon-wrapper">
                  <i class="bi {{ $alur->ikon ?: 'bi-check-circle-fill' }}"></i>
                </div>
                <h3>{{ $alur->judul }}</h3>
                <p>{{ $alur->deskripsi }}</p>
              </div>
            </div>
          @endforeach
        </div>
      </div>
    </section>
    <!-- End Alur Pendaftaran Section -->

    <!-- ======= About Section ======= -->
    <section id="about" class="about-section">
      <div class="container px-4 px-lg-5">
        <div class="row g-4 align-items-stretch">
          
          <!-- Video Card Component -->
          <div class="col-lg-6 reveal-on-scroll">
            <div class="video-card">
              <a href="{{ $landing->video_url ?: 'https://www.youtube.com/watch?v=i0_A51oDgpk' }}" target="_blank" rel="noopener noreferrer" class="video-play-btn" aria-label="Play video about STAINAA">
                <i class="bi bi-play-fill"></i>
              </a>
            </div>
          </div>

          <!-- Description Card Component -->
          <div class="col-lg-6 reveal-on-scroll reveal-delay-2">
            <div class="about-card">
              <h3>{{ $landing->tentang_judul ?: 'Tentang STAINAA' }}</h3>
              <p class="fst-italic">
                {{ $landing->tentang_deskripsi }}
              </p>
            </div>
          </div>

        </div>
      </div>
    </section>
    <!-- End About Section -->

    <!-- ======= Call To Action Section ======= -->
    <section id="cta" class="cta-section">
      <div class="container px-4 px-lg-5 reveal-on-scroll">
        <h3>PMB <em>STAINAA</em></h3>
        <p>
          Adalah sistem informasi penerimaan mahasiswa baru STAINAA. Layanan ini memudahkan calon mahasiswa untuk mendapatkan informasi, mendaftar online, mengelola data pendaftaran, dan melakukan pembayaran.
        </p>
        @auth
          <a href="{{ Auth::user()->role === 'admin' ? route('admin.dashboard') : route('pmb.dashboard') }}" class="btn btn-cta-action">Buka Dashboard</a>
        @else
          <a href="{{ route('pmb.register') }}" class="btn btn-cta-action">Mulai Pendaftaran</a>
        @endauth
      </div>
    </section>
    <!-- End Call To Action Section -->

    <!-- ======= Visi Misi Section ======= -->
    <section id="pricing" class="visi-misi-section">
      <div class="container px-4 px-lg-5">

        <div class="section-title reveal-on-scroll">
          <h2>VISI MISI STAINAA</h2>
        </div>

        <div class="row g-4 align-items-stretch">

          <!-- VISI Card -->
          <div class="col-lg-6 reveal-on-scroll" data-aos="zoom-in" data-aos-delay="200">
            <div class="vision-card">
              <h3><i class="bi bi-award-fill"></i> VISI</h3>
              <ul>
                @foreach($landing->visi_list as $visiItem)
                  <li>
                    <i class="bi bi-dot"></i>
                    <span>{{ $visiItem }}</span>
                  </li>
                @endforeach
              </ul>
            </div>
          </div>

          <!-- MISI Card -->
          <div class="col-lg-6 reveal-on-scroll reveal-delay-2" data-aos="zoom-in" data-aos-delay="400">
            <div class="mission-card">
              <h3><i class="bi bi-compass-fill"></i> MISI</h3>
              <ul>
                @foreach($landing->misi_list as $misiItem)
                  <li>
                    <i class="bi bi-dot"></i>
                    <span>{{ $misiItem }}</span>
                  </li>
                @endforeach
              </ul>
            </div>
          </div>

        </div>

      </div>
    </section>
    <!-- End Visi Misi Section -->

  </main>

  <!-- ======= Footer ======= -->
  <footer id="footer" class="footer">

    <div class="footer-content pb-5">
      <div class="container px-4 px-lg-5">
        <div class="row g-4">

          <!-- Left Info Column -->
          <div class="col-lg-4 col-md-12 footer-info">
            <h3>STAINAA</h3>
            <p class="mb-4" style="white-space: pre-line;">{{ $landing->alamat_footer }}</p>
            <p>
              <strong>Phone / WA:</strong><br>
              @foreach($kontakList as $kontak)
                {{ $kontak->label }} : {{ $kontak->nomor_hp }}<br>
              @endforeach
              <strong>Email:</strong> {{ $landing->email_kontak }}<br>
            </p>
          </div>

          <!-- Middle Links Column (Fakultas & Prodi) -->
          <div class="col-lg-4 col-md-6 footer-links">
            <h4>Fakultas &amp; Prodi</h4>
            <ul>
              @foreach($footerProdiGrouped as $fakultasNama => $prodiGroup)
                <li class="border-0 pb-0 fw-bold text-white" style="font-size: 0.95rem; pointer-events: none; padding-top: {{ $loop->first ? '5px' : '15px' }};">{{ $fakultasNama }}</li>
                @foreach($prodiGroup as $fp)
                  <li class="ps-3 py-1 border-0">
                    <i class="bi bi-chevron-right"></i>
                    <a href="{{ $fp->url_detail ?: '#' }}" @if($fp->url_detail) target="_blank" rel="noopener noreferrer" @endif>{{ $fp->nama_prodi }}</a>
                  </li>
                @endforeach
              @endforeach
            </ul>
          </div>

          <!-- Right Column (Lokasi Kampus) -->
          <div class="col-lg-4 col-md-6 footer-links">
            <h4>Lokasi Kampus</h4>
            <div class="footer-map-container">
              @if($landing->maps_embed_url)
                <iframe src="{{ $landing->maps_embed_url }}"
                  width="100%"
                  height="110"
                  style="border:0; border-radius: 8px;"
                  allowfullscreen=""
                  loading="lazy"
                  referrerpolicy="no-referrer-when-downgrade">
                </iframe>
              @endif
              @if($landing->maps_arah_url)
                <a href="{{ $landing->maps_arah_url }}" target="_blank" rel="noopener noreferrer" class="btn-maps-link">
                  <i class="bi bi-geo-alt-fill"></i> Petunjuk Arah
                </a>
              @endif
            </div>
          </div>

        </div>
      </div>
    </div>

    <!-- Bottom Legal Bar -->
    <div class="footer-legal">
      <div class="container px-4 px-lg-5 d-flex flex-column flex-lg-row justify-content-between align-items-center gap-3">

        <div class="text-center text-lg-start">
          <div class="copyright">
            &copy; Copyright {{ date("Y") }} <strong><span>STAINAA</span></strong>. All Rights Reserved
          </div>
          <div class="credits">
            Designed by <a href="#">TIM IT STAINAA</a>
          </div>
        </div>

        <div class="social-links order-first order-lg-last">
          <a href="#" class="facebook" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
          <a href="#" class="instagram" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
          <a href="#" class="tiktok" aria-label="Tiktok"><i class="bi bi-tiktok"></i></a>
          <a href="#" class="youtube" aria-label="Youtube"><i class="bi bi-youtube"></i></a>
        </div>

      </div>
    </div>

  </footer>
  <!-- End Footer -->

  <!-- Back to Top Button -->
  <button class="back-to-top" aria-label="Back to top">
    <i class="bi bi-arrow-up-short"></i>
  </button>

  <!-- Local Script Dependencies -->
  <script src="{{ asset('assets_portal/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('assets_portal/js/script.js') }}"></script>
  <script src="{{ asset('assets_portal') }}/jquery/jquery.min.js"></script>
  <script src="{{ asset('assets_portal') }}/parsleyjs/parsley.min.js"></script>
  <script src="{{ asset('assets_portal') }}/parsleyjs/i18n/id.js"></script>
  <script src="{{ asset('assets_portal') }}/sweetalert2/sweetalert2.all.min.js"></script>
  <script src="{{ asset('assets_portal') }}/datatables/js/dataTables.min.js"></script>
  <script src="{{ asset('assets_portal') }}/datatables.net-bs5/js/dataTables.bootstrap5.min.js"></script>
  <script src="{{ asset('assets_portal') }}/select2/js/select2.full.min.js"></script>

</body>

</html>
