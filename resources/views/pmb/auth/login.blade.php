@extends('pmb.layouts.app')

@section('title', 'Masuk Akun Calon Mahasiswa')

@push('styles')
<style>
    /* Fullscreen Loading Overlay */
    .loading-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100vw;
        height: 100vh;
        background: rgba(11, 35, 22, 0.88);
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
        z-index: 999999;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .loading-content {
        max-width: 450px;
        width: 90%;
        text-align: center;
    }

    .spinner-brand-wrapper {
        position: relative;
        width: 80px;
        height: 80px;
        margin: 0 auto;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .spinner-brand-ring {
        position: absolute;
        width: 80px;
        height: 80px;
        border: 4px solid rgba(255, 255, 255, 0.15);
        border-top-color: #20A464;
        border-right-color: #20A464;
        border-radius: 50%;
        animation: spin-overlay 1s linear infinite;
    }

    .spinner-brand-logo {
        width: 44px;
        height: 44px;
        object-fit: contain;
        filter: drop-shadow(0 2px 4px rgba(0,0,0,0.3));
    }

    @keyframes spin-overlay {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    /* Parsley Validation Styles */
    .parsley-errors-list {
        list-style: none;
        padding: 0;
        margin: 6px 0 0 0;
        color: #dc3545;
        font-size: 0.82rem;
        font-weight: 500;
    }

    .parsley-errors-list li {
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .parsley-errors-list li::before {
        content: "•";
        color: #dc3545;
        font-weight: bold;
    }

    .input-group > .form-control.parsley-error {
        border-color: #dc3545 !important;
        background-color: #fff8f8 !important;
    }

    .input-group > .form-control.parsley-error:focus {
        box-shadow: 0 0 0 0.25rem rgba(220, 53, 69, 0.2) !important;
    }

    .input-group > .form-control.parsley-success {
        border-color: #198754 !important;
    }

    /* Password Toggle Button */
    .toggle-password {
        border-color: #ced4da;
        border-left: 0 !important;
        background-color: #f8f9fa;
        color: #6c757d;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .toggle-password:hover {
        background-color: #e9ecef;
        color: #212529;
    }

    .toggle-password:focus {
        box-shadow: none !important;
    }

    .input-group > .form-control.parsley-error + .toggle-password {
        border-color: #dc3545 !important;
    }
</style>
@endpush

@section('content')
<!-- Fullscreen Loading Spinner Overlay -->
<div id="loadingOverlay" class="loading-overlay" style="display: none;">
    <div class="loading-content text-center p-3">
        <div class="spinner-brand-wrapper mb-3">
            <div class="spinner-brand-ring"></div>
            <img src="{{ asset('assets_portal/images/stainaa.png') }}" alt="STAINAA" class="spinner-brand-logo">
        </div>
        <h5 class="fw-bold text-white mb-2">Memverifikasi Akun</h5>
        <p class="text-white-50 small mb-0">Mohon tunggu, sistem sedang memeriksa akun Anda...</p>
    </div>
</div>

<div class="row justify-content-center py-4">
    <div class="col-md-7 col-lg-5">
        <div class="text-center mb-4">
            <img src="{{ asset('assets_portal/images/stainaa.png') }}" alt="STAINAA" style="height: 70px;" class="mb-2">
            <h4 class="fw-bold mb-1 text-dark">Login Calon Mahasiswa</h4>
            <p class="text-muted small">Silakan masuk ke akun pendaftaran Anda di STAINAA</p>
        </div>

        <div class="card card-pmb shadow-sm border-0 p-4">
            <form id="formLogin" action="{{ route('pmb.login.post') }}" method="POST" data-parsley-validate novalidate>
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold text-secondary small">Alamat Email Terdaftar <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text bg-light text-muted"><i class="bi bi-envelope"></i></span>
                        <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required autofocus
                            data-parsley-type="email"
                            data-parsley-required-message="Alamat email wajib diisi."
                            data-parsley-type-message="Format email tidak valid (contoh: nama@email.com)."
                            data-parsley-errors-container="#error-email">
                    </div>
                    <div id="error-email"></div>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label fw-semibold text-secondary small">Kata Sandi (Password) <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text bg-light text-muted"><i class="bi bi-lock"></i></span>
                        <input type="password" class="form-control" id="password" name="password" placeholder="Masukkan kata sandi Anda" required
                            data-parsley-required-message="Kata sandi wajib diisi."
                            data-parsley-errors-container="#error-password">
                        <button class="btn btn-outline-secondary toggle-password bg-light text-muted" type="button" data-target="#password" title="Lihat/Sembunyikan Kata Sandi" tabindex="-1">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                    <div id="error-password"></div>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
                        <label class="form-check-label small text-muted" for="remember">
                            Ingat saya
                        </label>
                    </div>
                </div>

                <button type="submit" id="btnLogin" class="btn btn-pmb w-100 py-2 mb-3 shadow-sm">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Masuk ke Akun
                </button>

                <div class="text-center small text-muted">
                    Belum memiliki akun pendaftaran? 
                    <a href="{{ route('pmb.register') }}" class="fw-bold text-success text-decoration-none">Daftar Sekarang</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        // 1. Show/Hide Password Feature
        $('.toggle-password').on('click', function(e) {
            e.preventDefault();
            var targetSelector = $(this).data('target');
            var targetInput = $(targetSelector);
            var icon = $(this).find('i');

            if (targetInput.attr('type') === 'password') {
                targetInput.attr('type', 'text');
                icon.removeClass('bi-eye').addClass('bi-eye-slash');
            } else {
                targetInput.attr('type', 'password');
                icon.removeClass('bi-eye-slash').addClass('bi-eye');
            }
        });

        // 2. Initialize Parsley on the form
        var parsleyForm = $('#formLogin').parsley({
            trigger: 'change focusout',
            errorClass: 'parsley-error',
            successClass: 'parsley-success'
        });

        // 3. AJAX Submission with Parsley Validation, Loading Overlay, & SweetAlert2
        $('#formLogin').on('submit', function(e) {
            e.preventDefault();
            var form = $(this);

            // Validasi client-side dengan Parsley
            parsleyForm.validate();
            if (!parsleyForm.isValid()) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Formulir Belum Lengkap',
                    text: 'Silakan isi email dan kata sandi Anda terlebih dahulu.',
                    confirmButtonColor: '#0B6B3A',
                    confirmButtonText: 'Periksa Isian'
                });
                return false;
            }

            var submitBtn = $('#btnLogin');
            var originalBtnHtml = submitBtn.html();

            // Tampilkan Fullscreen Loading Spinner
            $('#loadingOverlay').css('display', 'flex').hide().fadeIn(200);
            submitBtn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span>Memproses...');

            // AJAX Request ke Controller
            $.ajax({
                url: form.attr('action'),
                method: 'POST',
                data: form.serialize(),
                dataType: 'json',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },
                success: function(response) {
                    $('#loadingOverlay').fadeOut(200);

                    // SweetAlert2 Berhasil
                    Swal.fire({
                        icon: 'success',
                        title: 'Login Berhasil!',
                        text: response.message || 'Selamat datang kembali di Portal PMB STAINAA.',
                        showConfirmButton: false,
                        timer: 1800,
                        timerProgressBar: true
                    }).then(function() {
                        window.location.href = response.redirect || "{{ route('pmb.dashboard') }}";
                    });
                },
                error: function(xhr) {
                    $('#loadingOverlay').fadeOut(200);
                    submitBtn.prop('disabled', false).html(originalBtnHtml);

                    var errorTitle = 'Login Gagal';
                    var errorHtml = 'Terjadi kesalahan sistem saat memproses login. Silakan coba lagi.';

                    if (xhr.status === 422 && xhr.responseJSON) {
                        if (xhr.responseJSON.errors) {
                            var list = [];
                            $.each(xhr.responseJSON.errors, function(key, messages) {
                                list.push(messages.join('<br>'));
                            });
                            errorHtml = list.join('<br>');
                        } else if (xhr.responseJSON.message) {
                            errorHtml = xhr.responseJSON.message;
                        }
                    } else if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorHtml = xhr.responseJSON.message;
                    }

                    // SweetAlert2 Error
                    Swal.fire({
                        icon: 'error',
                        title: errorTitle,
                        html: errorHtml,
                        confirmButtonColor: '#dc3545',
                        confirmButtonText: 'Tutup'
                    });
                }
            });
        });
    });
</script>
@endpush

