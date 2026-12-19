@extends('pmb.layouts.app')

@section('title', 'Pendaftaran Akun Calon Mahasiswa')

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
        <h5 class="fw-bold text-white mb-2">Memproses Pendaftaran</h5>
        <p class="text-white-50 small mb-0">Mohon tunggu, sistem sedang membuat akun pendaftaran Anda...</p>
    </div>
</div>

<div class="row justify-content-center py-4">
    <div class="col-md-7 col-lg-5">
        <div class="text-center mb-4">
            <img src="{{ asset('assets_portal/images/stainaa.png') }}" alt="STAINAA" style="height: 70px;" class="mb-2">
            <h4 class="fw-bold mb-1 text-dark">Pendaftaran Calon Mahasiswa</h4>
            <p class="text-muted small">Buat akun untuk memulai proses pendaftaran mahasiswa baru di STAINAA</p>
        </div>

        <div class="card card-pmb shadow-sm border-0 p-4">
            <form id="formRegister" action="{{ route('pmb.register.post') }}" method="POST" data-parsley-validate novalidate>
                @csrf

                <div class="mb-3">
                    <label for="nama" class="form-label fw-semibold text-secondary small">Nama Lengkap (Sesuai Ijazah/KTP) <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text bg-light text-muted"><i class="bi bi-person"></i></span>
                        <input type="text" class="form-control text-uppercase" id="nama" name="nama" value="{{ old('nama') }}" placeholder="Contoh: Muhammad Ihsan" required autofocus
                            data-parsley-required-message="Nama lengkap wajib diisi."
                            data-parsley-minlength="3"
                            data-parsley-minlength-message="Nama lengkap minimal 3 karakter."
                            data-parsley-errors-container="#error-nama">
                    </div>
                    <div id="error-nama"></div>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold text-secondary small">Alamat Email Aktif <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text bg-light text-muted"><i class="bi bi-envelope"></i></span>
                        <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required
                            data-parsley-type="email"
                            data-parsley-required-message="Alamat email aktif wajib diisi."
                            data-parsley-type-message="Format email tidak valid (contoh: nama@email.com)."
                            data-parsley-errors-container="#error-email">
                    </div>
                    <small class="text-muted" style="font-size: 0.78rem;">Email digunakan untuk pemberitahuan dan login akun.</small>
                    <div id="error-email"></div>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label fw-semibold text-secondary small">Kata Sandi (Password) <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text bg-light text-muted"><i class="bi bi-lock"></i></span>
                        <input type="password" class="form-control" id="password" name="password" placeholder="Minimal 6 karakter" required
                            data-parsley-minlength="6"
                            data-parsley-required-message="Kata sandi wajib diisi."
                            data-parsley-minlength-message="Kata sandi minimal 6 karakter."
                            data-parsley-errors-container="#error-password">
                        <button class="btn btn-outline-secondary toggle-password bg-light text-muted" type="button" data-target="#password" title="Lihat/Sembunyikan Kata Sandi" tabindex="-1">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                    <div id="error-password"></div>
                </div>

                <div class="mb-4">
                    <label for="password_confirmation" class="form-label fw-semibold text-secondary small">Ulangi Kata Sandi <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text bg-light text-muted"><i class="bi bi-shield-check"></i></span>
                        <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" placeholder="Ketik ulang kata sandi" required
                            data-parsley-equalto="#password"
                            data-parsley-required-message="Ulangi kata sandi wajib diisi."
                            data-parsley-equalto-message="Konfirmasi kata sandi tidak cocok dengan kata sandi."
                            data-parsley-errors-container="#error-password-confirm">
                        <button class="btn btn-outline-secondary toggle-password bg-light text-muted" type="button" data-target="#password_confirmation" title="Lihat/Sembunyikan Kata Sandi" tabindex="-1">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                    <div id="error-password-confirm"></div>
                </div>

                <div class="alert alert-light border small text-muted mb-4 d-flex gap-2 align-items-center">
                    <i class="bi bi-info-circle text-primary fs-5"></i>
                    <div>Setelah mendaftar, Anda akan mendapatkan <strong>Nomor Token PMB</strong> unik untuk pengisian berkas dan ujian.</div>
                </div>

                <button type="submit" id="btnSubmit" class="btn btn-pmb w-100 py-2 mb-3 shadow-sm">
                    <i class="bi bi-person-check me-1"></i> Buat Akun Pendaftaran
                </button>

                <div class="text-center small text-muted">
                    Sudah memiliki akun pendaftaran? 
                    <a href="{{ route('pmb.login') }}" class="fw-bold text-success text-decoration-none">Masuk di sini</a>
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
        var parsleyForm = $('#formRegister').parsley({
            trigger: 'change focusout',
            errorClass: 'parsley-error',
            successClass: 'parsley-success'
        });

        // 3. AJAX Submission with Parsley Validation, Loading Overlay, & SweetAlert2
        $('#formRegister').on('submit', function(e) {
            e.preventDefault();
            var form = $(this);

            // Validasi client-side dengan Parsley
            parsleyForm.validate();
            if (!parsleyForm.isValid()) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Formulir Belum Lengkap',
                    text: 'Silakan periksa dan lengkapi kolom yang masih bertanda merah.',
                    confirmButtonColor: '#0B6B3A',
                    confirmButtonText: 'Periksa Isian'
                });
                return false;
            }

            var submitBtn = $('#btnSubmit');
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
                        title: 'Pendaftaran Berhasil!',
                        text: response.message || 'Akun Anda berhasil didaftarkan.',
                        showConfirmButton: false,
                        timer: 2000,
                        timerProgressBar: true
                    }).then(function() {
                        window.location.href = response.redirect || "{{ route('pmb.dashboard') }}";
                    });
                },
                error: function(xhr) {
                    $('#loadingOverlay').fadeOut(200);
                    submitBtn.prop('disabled', false).html(originalBtnHtml);

                    var errorTitle = 'Pendaftaran Gagal';
                    var errorHtml = 'Terjadi kesalahan sistem saat memproses pendaftaran. Silakan coba lagi.';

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
