@extends('pmb.layouts.app')

@section('title', 'Formulir Pendaftaran & Berkas')

@push('styles')
<style>
    /* Multi-step Tab Navigation */
    #formTabs .nav-link {
        color: #4b5563;
        background-color: #f8faf9;
        border: 1.5px solid #e5e7eb;
        transition: all 0.25s ease;
        font-size: 0.88rem;
    }
    #formTabs .nav-link:hover {
        background-color: #e6f4ea;
        color: var(--stainaa-green, #0B6B3A);
        border-color: #c7ebd2;
    }
    #formTabs .nav-link.active {
        background-color: var(--stainaa-green, #0B6B3A) !important;
        color: #ffffff !important;
        border-color: var(--stainaa-green, #0B6B3A) !important;
        box-shadow: 0 4px 14px rgba(11, 107, 58, 0.22);
    }
    .form-control.is-invalid, .form-select.is-invalid {
        border-color: #dc3545 !important;
        background-color: #fff8f8;
    }
    .form-control.is-invalid:focus, .form-select.is-invalid:focus {
        box-shadow: 0 0 0 0.25rem rgba(220, 53, 69, 0.15) !important;
    }

    /* Parsley Validation Styles */
    .parsley-errors-list {
        list-style: none;
        padding: 0;
        margin: 5px 0 0 0;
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
        font-size: 1rem;
        line-height: 1;
    }
    .form-control.parsley-error, 
    .form-select.parsley-error {
        border-color: #dc3545 !important;
        background-color: #fff8f8 !important;
    }
    .form-control.parsley-error:focus, 
    .form-select.parsley-error:focus {
        border-color: #dc3545 !important;
        box-shadow: 0 0 0 0.25rem rgba(220, 53, 69, 0.15) !important;
    }
    .form-control.parsley-success, 
    .form-select.parsley-success {
        border-color: #198754 !important;
    }
    .form-control.parsley-success:focus, 
    .form-select.parsley-success:focus {
        border-color: #198754 !important;
        box-shadow: 0 0 0 0.25rem rgba(25, 135, 84, 0.15) !important;
    }

    /* Select2 Bootstrap 5 Integration */
    .select2-container {
        width: 100% !important;
    }
    .select2-container .select2-selection--single {
        height: 38px !important;
        padding: 5px 12px;
        font-size: 0.88rem;
        font-weight: 400;
        line-height: 1.5;
        color: #212529;
        background-color: #fff;
        border: 1px solid #dee2e6;
        border-radius: 0.375rem;
        transition: border-color .15s ease-in-out, box-shadow .15s ease-in-out;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        color: #212529;
        line-height: 26px;
        padding-left: 0;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 36px;
        right: 8px;
    }
    .select2-container--default .select2-selection--single .select2-selection__placeholder {
        color: #6c757d;
    }
    .select2-container--default.select2-container--focus .select2-selection--single,
    .select2-container--default.select2-container--open .select2-selection--single {
        border-color: #0B6B3A !important;
        box-shadow: 0 0 0 0.25rem rgba(11, 107, 58, 0.15) !important;
    }
    .select2-dropdown {
        border: 1px solid #ced4da;
        border-radius: 0.375rem;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
        font-size: 0.88rem;
        z-index: 1060;
    }
    .select2-results__option--highlighted.select2-results__option--selectable {
        background-color: #0B6B3A !important;
        color: white !important;
    }
    .select2-container--default .select2-search--dropdown .select2-search__field {
        border: 1px solid #ced4da;
        border-radius: 0.25rem;
        padding: 6px 10px;
        outline: none;
    }
    .select2-container--default .select2-search--dropdown .select2-search__field:focus {
        border-color: #0B6B3A;
    }

    /* Parsley Validation on Select2 */
    .select2.parsley-error + .select2-container .select2-selection--single {
        border-color: #dc3545 !important;
        background-color: #fff8f8 !important;
    }
    .select2.parsley-error + .select2-container .select2-selection--single:focus {
        box-shadow: 0 0 0 0.25rem rgba(220, 53, 69, 0.15) !important;
    }
    .select2.parsley-success + .select2-container .select2-selection--single {
        border-color: #198754 !important;
    }

    /* Penataan Nav Tabs Khusus Tampilan Mobile (2 kolom x 2 baris seimbang) */
    @media (max-width: 767.98px) {
        #formTabs {
            display: grid !important;
            grid-template-columns: repeat(2, 1fr) !important;
            gap: 0.5rem !important;
            padding: 0.5rem !important;
        }
        #formTabs .nav-item {
            width: 100% !important;
            display: flex;
        }
        #formTabs .nav-link {
            width: 100% !important;
            font-size: 0.8rem !important;
            padding: 0.55rem 0.35rem !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            text-align: center !important;
            white-space: nowrap !important;
            border-radius: 0.5rem !important;
        }
        #formTabs .nav-link i {
            font-size: 0.9rem;
        }
    }

    @media (max-width: 380px) {
        #formTabs .nav-link {
            font-size: 0.72rem !important;
            padding: 0.5rem 0.2rem !important;
        }
    }

    /* Tombol Salin Data Wali */
    .btn-copy-wali {
        border-color: #0B6B3A !important;
        color: #0B6B3A !important;
        background-color: transparent;
        font-weight: 500;
        font-size: 0.8rem;
        transition: all 0.2s ease-in-out;
    }
    .btn-copy-wali:hover,
    .btn-copy-wali:active,
    .btn-copy-wali:focus {
        background-color: #0B6B3A !important;
        border-color: #0B6B3A !important;
        color: #fff !important;
        box-shadow: 0 2px 6px rgba(11, 107, 58, 0.25);
    }
    .wali-copied-highlight {
        transition: background-color 0.4s ease, border-color 0.4s ease;
        border-color: #0B6B3A !important;
        background-color: #e8f5e9 !important;
    }
</style>
@endpush

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        <!-- Header -->
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3 mb-4">
            <div>
                <h4 class="fw-bold mb-1 text-dark">
                    <i class="bi bi-file-earmark-person-fill text-success me-2"></i>Formulir Pendaftaran & Berkas
                </h4>
                <p class="text-muted small mb-0">Isi data pribadi, alamat, data orang tua/wali dan unggah berkas dokumen persyaratan PMB.</p>
            </div>
            <a href="{{ route('pmb.dashboard') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3 text-nowrap">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Dashboard
            </a>
        </div>

        <div class="card card-pmb border-0 p-3 p-md-4 shadow-sm mb-4">
            <form action="{{ route('pmb.formulir.store') }}" method="POST" enctype="multipart/form-data" id="pmbFormulir" data-parsley-validate novalidate>
                @csrf

                <!-- Validation Alert Box for Multi-Step Form -->
                <div id="stepValidationAlert" class="alert alert-danger border-0 rounded-3 shadow-sm py-2 px-3 small d-none align-items-center gap-2 mb-4" role="alert">
                    <i class="bi bi-exclamation-triangle-fill flex-shrink-0 text-danger fs-5"></i>
                    <div class="flex-grow-1" id="stepValidationAlertText">
                        Mohon lengkapi seluruh data wajib (bertanda <span class="text-danger">*</span>) pada <strong>1. Data Diri</strong> terlebih dahulu sebelum melanjutkan.
                    </div>
                    <button type="button" class="btn-close btn-sm" onclick="this.parentElement.classList.remove('d-flex'); this.parentElement.classList.add('d-none');"></button>
                </div>

                <!-- Nav Tabs for Multi-Step Form Sections -->
                <ul class="nav nav-pills nav-fill mb-4 gap-2 p-1 bg-light rounded-3" id="formTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active rounded-3 py-2 fw-semibold" id="tab-diri-btn" data-bs-toggle="pill" data-bs-target="#tab-diri" type="button" role="tab">
                            <i class="bi bi-person me-1"></i> 1. Data Diri
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link rounded-3 py-2 fw-semibold" id="tab-alamat-btn" data-bs-toggle="pill" data-bs-target="#tab-alamat" type="button" role="tab">
                            <i class="bi bi-geo-alt me-1"></i> 2. Alamat Domisili
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link rounded-3 py-2 fw-semibold" id="tab-ortu-btn" data-bs-toggle="pill" data-bs-target="#tab-ortu" type="button" role="tab">
                            <i class="bi bi-people me-1"></i> 3. Orang Tua / Wali
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link rounded-3 py-2 fw-semibold" id="tab-berkas-btn" data-bs-toggle="pill" data-bs-target="#tab-berkas" type="button" role="tab">
                            <i class="bi bi-cloud-arrow-up me-1"></i> 4. Upload Berkas
                        </button>
                    </li>
                </ul>

                <div class="tab-content" id="formTabsContent">
                    <!-- SECTION 1: DATA DIRI -->
                    @include('pmb.formulir.dataDiri')

                    <!-- SECTION 2: ALAMAT DOMISILI -->
                    @include('pmb.formulir.alamatDomisili')

                    <!-- SECTION 3: ORANG TUA / WALI -->
                    @include('pmb.formulir.orangTua')

                    <!-- SECTION 4: UPLOAD BERKAS -->
                    @include('pmb.formulir.uploadBerkas')
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Floating Toast Notification for Auto-Save -->
<div class="position-fixed bottom-0 end-0 p-3" style="z-index: 1090;">
    <div id="stepSaveToast" class="toast align-items-center text-bg-success border-0 shadow-lg" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body d-flex align-items-center gap-2 py-2">
                <i class="bi bi-check-circle-fill fs-5"></i>
                <span id="stepSaveToastMsg">Data berhasil disimpan ke database.</span>
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // =========================================================================
    // Select2 Initialization for Wilayah Dropdowns
    // =========================================================================
    function initWilayahSelect2() {
        if ($.fn.select2) {
            $('#select-provinsi').select2({
                placeholder: '-- Pilih Provinsi --',
                width: '100%',
                language: 'id'
            });
            $('#select-kabupaten').select2({
                placeholder: '-- Pilih Kabupaten/Kota --',
                width: '100%',
                language: 'id'
            });
            $('#select-kecamatan').select2({
                placeholder: '-- Pilih Kecamatan --',
                width: '100%',
                language: 'id'
            });
            $('#select-desa').select2({
                placeholder: '-- Pilih Desa/Kelurahan --',
                width: '100%',
                language: 'id'
            });
        }
    }

    initWilayahSelect2();

    // Re-adjust width when Tab Alamat is activated so Select2 is 100% width
    $('button[data-bs-target="#tab-alamat"]').on('shown.bs.tab', function () {
        $('#tab-alamat .select2').each(function () {
            $(this).select2({ width: '100%', language: 'id' });
        });
    });

    // Cascading Wilayah Handlers (Select2 + AJAX)
    $('#select-provinsi').on('change', function () {
        const code = $(this).val();

        // Reset child selects
        $('#select-kabupaten').html('<option value="">Memuat...</option>').val('').trigger('change.select2');
        $('#select-kecamatan').html('<option value="">-- Pilih Kecamatan --</option>').val('').trigger('change.select2');
        $('#select-desa').html('<option value="">-- Pilih Desa/Kelurahan --</option>').val('').trigger('change.select2');

        if (code) {
            fetch(`{{ url('wilayah/kabupaten') }}/${code}`)
                .then(res => res.json())
                .then(data => {
                    let html = '<option value="">-- Pilih Kabupaten/Kota --</option>';
                    data.forEach(item => {
                        html += `<option value="${item.code_kabupaten}">${item.nama_kabupaten}</option>`;
                    });
                    $('#select-kabupaten').html(html).trigger('change.select2');
                })
                .catch(() => {
                    $('#select-kabupaten').html('<option value="">Gagal memuat data</option>').trigger('change.select2');
                });
        } else {
            $('#select-kabupaten').html('<option value="">-- Pilih Kabupaten/Kota --</option>').trigger('change.select2');
        }
    });

    $('#select-kabupaten').on('change', function () {
        const code = $(this).val();

        $('#select-kecamatan').html('<option value="">Memuat...</option>').val('').trigger('change.select2');
        $('#select-desa').html('<option value="">-- Pilih Desa/Kelurahan --</option>').val('').trigger('change.select2');

        if (code) {
            fetch(`{{ url('wilayah/kecamatan') }}/${code}`)
                .then(res => res.json())
                .then(data => {
                    let html = '<option value="">-- Pilih Kecamatan --</option>';
                    data.forEach(item => {
                        html += `<option value="${item.code_kecamatan}">${item.nama_kecamatan}</option>`;
                    });
                    $('#select-kecamatan').html(html).trigger('change.select2');
                })
                .catch(() => {
                    $('#select-kecamatan').html('<option value="">Gagal memuat data</option>').trigger('change.select2');
                });
        } else {
            $('#select-kecamatan').html('<option value="">-- Pilih Kecamatan --</option>').trigger('change.select2');
        }
    });

    $('#select-kecamatan').on('change', function () {
        const code = $(this).val();

        $('#select-desa').html('<option value="">Memuat...</option>').val('').trigger('change.select2');

        if (code) {
            fetch(`{{ url('wilayah/desa') }}/${code}`)
                .then(res => res.json())
                .then(data => {
                    let html = '<option value="">-- Pilih Desa/Kelurahan --</option>';
                    data.forEach(item => {
                        html += `<option value="${item.code_desa}">${item.nama_desa}</option>`;
                    });
                    $('#select-desa').html(html).trigger('change.select2');
                })
                .catch(() => {
                    $('#select-desa').html('<option value="">Gagal memuat data</option>').trigger('change.select2');
                });
        } else {
            $('#select-desa').html('<option value="">-- Pilih Desa/Kelurahan --</option>').trigger('change.select2');
        }
    });

    // Validasi otomatis Parsley saat nilai Select2 dipilih
    $('.select2').on('change', function () {
        if ($(this).val()) {
            $(this).parsley().validate();
        }
    });

    // =========================================================================
    // Multi-Step Form: Per-Step Auto-Save (Database AJAX) & State Persistence
    // =========================================================================
    const formTabs = document.getElementById('formTabs');
    const tabButtons = formTabs ? formTabs.querySelectorAll('button[data-bs-target]') : [];
    const stepOrder = ['tab-diri', 'tab-alamat', 'tab-ortu', 'tab-berkas'];
    const pmbForm = document.getElementById('pmbFormulir');
    const toastEl = document.getElementById('stepSaveToast');
    const saveToast = toastEl ? new bootstrap.Toast(toastEl, { delay: 3000 }) : null;

    // Toast helper
    function showToast(message) {
        const msgEl = document.getElementById('stepSaveToastMsg');
        if (msgEl) msgEl.textContent = message;
        if (saveToast) saveToast.show();
    }

    // =========================================================================
    // Inisialisasi Form Validation Menggunakan Parsley.js
    // =========================================================================
    const parsleyForm = $('#pmbFormulir').parsley({
        errorClass: 'parsley-error',
        successClass: 'parsley-success',
        errorsContainer: function (el) {
            if (el.$element.hasClass('select2')) {
                return el.$element.closest('.col-md-6, .col-md-4, .col-md-12');
            }
            return el.$element.parent();
        },
        errorsWrapper: '<ul class="parsley-errors-list"></ul>',
        errorTemplate: '<li></li>',
        trigger: 'change',
        triggerAfterFailure: 'input change'
    });

    // =========================================================================
    // Dynamic Handler KPS / KIP
    // =========================================================================
    const penerimaKpsSelect = document.getElementById('penerima_kps') || document.querySelector('select[name="penerima_kps"]');
    const noKpsInput = document.getElementById('no_kps') || document.querySelector('input[name="no_kps"]');
    const bintangNoKps = document.getElementById('bintang_no_kps');

    function toggleKpsRequirement() {
        if (!penerimaKpsSelect || !noKpsInput) return;

        if (penerimaKpsSelect.value === 'ya') {
            noKpsInput.setAttribute('required', 'required');
            noKpsInput.required = true;
            $(noKpsInput).attr('data-parsley-required', 'true');
            if (bintangNoKps) bintangNoKps.classList.remove('d-none');
        } else {
            noKpsInput.removeAttribute('required');
            noKpsInput.required = false;
            $(noKpsInput).removeAttr('data-parsley-required');
            if (window.Parsley && $(noKpsInput).parsley) {
                $(noKpsInput).parsley().reset();
            }
            if (bintangNoKps) bintangNoKps.classList.add('d-none');
        }
    }

    if (penerimaKpsSelect) {
        penerimaKpsSelect.addEventListener('change', toggleKpsRequirement);
        toggleKpsRequirement();
    }

    // =========================================================================
    // 1. Validasi Kelengkapan Step dengan Parsley.js
    // =========================================================================
    function validateStep(stepId, showWarning = true) {
        if (!parsleyForm) return true;

        const stepNames = {
            'tab-diri': '1. Data Diri',
            'tab-alamat': '2. Alamat Domisili',
            'tab-ortu': '3. Orang Tua / Wali'
        };

        if (stepNames[stepId]) {
            const isValid = parsleyForm.validate({ group: stepId });
            const alertBox = document.getElementById('stepValidationAlert');
            const alertText = document.getElementById('stepValidationAlertText');

            if (!isValid) {
                if (showWarning && alertBox && alertText) {
                    alertText.innerHTML = `Mohon lengkapi seluruh data wajib (bertanda <span class="text-danger">*</span>) pada <strong>${stepNames[stepId]}</strong> dengan benar terlebih dahulu.`;
                    alertBox.classList.remove('d-none');
                    alertBox.classList.add('d-flex');

                    const firstError = $(`#${stepId}`).find('.parsley-error').first();
                    if (firstError.length) {
                        firstError.focus();
                        $('html, body').animate({
                            scrollTop: firstError.offset().top - 140
                        }, 250);
                    }
                }
                return false;
            } else {
                if (alertBox) {
                    alertBox.classList.remove('d-flex');
                    alertBox.classList.add('d-none');
                }
            }
        }
        return true;
    }

    // 2. Fungsi Kirim Data Step ke Database via AJAX
    async function saveStepData(stepId, btn = null) {
        if (!pmbForm) return true;

        const formData = new FormData();
        const csrfToken = pmbForm.querySelector('input[name="_token"]').value;
        formData.append('_token', csrfToken);
        formData.append('step', stepId);

        const pane = document.getElementById(stepId);
        if (pane) {
            const inputs = pane.querySelectorAll('input, select, textarea');
            inputs.forEach(input => {
                if (input.name && !input.disabled && input.type !== 'file') {
                    if (input.type === 'checkbox' || input.type === 'radio') {
                        if (input.checked) formData.append(input.name, input.value);
                    } else {
                        formData.append(input.name, input.value);
                    }
                }
            });
        }

        let origBtnContent = '';
        if (btn) {
            btn.disabled = true;
            origBtnContent = btn.innerHTML;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Menyimpan ke Database...';
        }

        try {
            const response = await fetch("{{ route('pmb.formulir.save-step') }}", {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            });

            const result = await response.json();

            if (!response.ok || !result.success) {
                throw new Error(result.message || 'Terjadi kesalahan saat menyimpan data.');
            }

            showToast(result.message || 'Data berhasil disimpan ke database!');
            return true;
        } catch (err) {
            console.error(err);
            const alertBox = document.getElementById('stepValidationAlert');
            const alertText = document.getElementById('stepValidationAlertText');
            if (alertBox && alertText) {
                alertText.innerHTML = '<i class="bi bi-exclamation-circle-fill me-1"></i> ' + (err.message || 'Gagal menyimpan ke database. Periksa koneksi Anda.');
                alertBox.classList.remove('d-none');
                alertBox.classList.add('d-flex');
            }
            return false;
        } finally {
            if (btn) {
                btn.disabled = false;
                btn.innerHTML = origBtnContent;
            }
        }
    }

    // 3. Fungsi Berpindah Tab
    function showTab(targetId) {
        const btn = document.getElementById(targetId + '-btn');
        if (btn) {
            const tabInstance = bootstrap.Tab.getOrCreateInstance(btn);
            tabInstance.show();
        }
    }

    // 4. Intercept Perpindahan Tab via Nav Tabs
    tabButtons.forEach(btn => {
        btn.addEventListener('show.bs.tab', function (e) {
            const targetId = this.getAttribute('data-bs-target').replace('#', '');
            const currentPane = document.querySelector('.tab-pane.active');
            const currentStep = currentPane ? currentPane.id : 'tab-diri';

            const currentIndex = stepOrder.indexOf(currentStep);
            const targetIndex = stepOrder.indexOf(targetId);

            // Jika berpindah maju ke step berikutnya, validasi step saat ini dulu
            if (targetIndex > currentIndex) {
                if (!validateStep(currentStep, true)) {
                    e.preventDefault(); // Batalkan tab switch!
                    return false;
                }
                // Simpan step sebelumnya secara otomatis di background
                saveStepData(currentStep);
            }
        });

        btn.addEventListener('shown.bs.tab', function () {
            const targetId = this.getAttribute('data-bs-target').replace('#', '');
            // Simpan posisi step saat ini di localStorage dan URL Hash
            localStorage.setItem('pmb_formulir_active_tab', targetId);
            history.replaceState(null, null, '#' + targetId);

            // Sembunyikan alert peringatan jika berhasil pindah
            const alertBox = document.getElementById('stepValidationAlert');
            if (alertBox) {
                alertBox.classList.remove('d-flex');
                alertBox.classList.add('d-none');
            }
        });
    });

    // 5. Tombol "Lanjut" (Next): Simpan Data ke DB Lalu Pindah Step
    document.querySelectorAll('.btn-step-next').forEach(btn => {
        btn.addEventListener('click', async function () {
            const targetTab = this.getAttribute('data-target');
            const currentPane = document.querySelector('.tab-pane.active');
            const currentStep = currentPane ? currentPane.id : 'tab-diri';

            // Validasi Step saat ini menggunakan Parsley
            if (!validateStep(currentStep, true)) {
                return;
            }

            // Simpan data step ini langsung ke database sebelum lanjut!
            const isSaved = await saveStepData(currentStep, this);
            if (isSaved) {
                showTab(targetTab);
                window.scrollTo({ top: 120, behavior: 'smooth' });
            }
        });
    });

    // 6. Tombol "Kembali" (Prev)
    document.querySelectorAll('.btn-step-prev').forEach(btn => {
        btn.addEventListener('click', function () {
            const targetTab = this.getAttribute('data-target');
            showTab(targetTab);
            window.scrollTo({ top: 120, behavior: 'smooth' });
        });
    });

    // 7. Filter hanya angka untuk input NIK, No KK, NISN, No HP, No Telepon, NPWP, Kode Pos, RT, RW, NIK Ayah/Ibu/Wali
    const digitInputs = ['nik', 'no_kk', 'nisn', 'no_hp', 'no_telepon', 'npwp', 'kode_pos', 'rt', 'rw', 'nik_ayah', 'nik_ibu', 'nik_wali'];
    digitInputs.forEach(name => {
        const input = document.querySelector(`input[name="${name}"]`);
        if (input) {
            input.addEventListener('input', function () {
                this.value = this.value.replace(/[^0-9]/g, '');
            });
        }
    });

    // =========================================================================
    // 8. Salin Data Wali dari Ayah atau Ibu (Lengkap)
    // =========================================================================
    const btnCopyAyah = document.getElementById('btn-copy-ayah');
    const btnCopyIbu = document.getElementById('btn-copy-ibu');
    const btnResetWali = document.getElementById('btn-reset-wali');

    function flashWaliInputs() {
        const $waliInputs = $('#nama_wali, #nik_wali, #tanggal_lahir_wali, #pendidikan_wali, #pekerjaan_wali, #penghasilan_wali');
        $waliInputs.addClass('wali-copied-highlight');
        setTimeout(() => {
            $waliInputs.removeClass('wali-copied-highlight');
        }, 800);
    }

    if (btnCopyAyah) {
        btnCopyAyah.addEventListener('click', function () {
            const namaAyah = ($('#nama_ayah').val() || '').trim();
            const nikAyah = ($('#nik_ayah').val() || '').trim();
            const tglAyah = ($('#tanggal_lahir_ayah').val() || '').trim();
            const pendAyah = ($('#pendidikan_ayah').val() || '').trim();
            const pekerAyah = ($('#pekerjaan_ayah').val() || '').trim();
            const penghAyah = ($('#penghasilan_ayah').val() || '').trim();

            if (!namaAyah && !nikAyah) {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Data Ayah Masih Kosong',
                        text: 'Silakan isi Data Ayah terlebih dahulu sebelum menyalin.',
                        confirmButtonColor: '#0B6B3A'
                    });
                } else {
                    alert('Silakan isi Data Ayah terlebih dahulu.');
                }
                return;
            }

            $('#nama_wali').val(namaAyah).trigger('input').trigger('change');
            $('#nik_wali').val(nikAyah).trigger('input').trigger('change');
            $('#tanggal_lahir_wali').val(tglAyah).trigger('input').trigger('change');
            $('#pendidikan_wali').val(pendAyah).trigger('change');
            $('#pekerjaan_wali').val(pekerAyah).trigger('change');
            $('#penghasilan_wali').val(penghAyah).trigger('change');

            ['#nama_wali', '#nik_wali', '#tanggal_lahir_wali', '#pendidikan_wali', '#pekerjaan_wali', '#penghasilan_wali'].forEach(sel => {
                if (window.Parsley && $(sel).parsley) {
                    $(sel).parsley().validate();
                }
            });

            flashWaliInputs();
            showToast('Seluruh Data Wali berhasil disalin dari Ayah!');
        });
    }

    if (btnCopyIbu) {
        btnCopyIbu.addEventListener('click', function () {
            const namaIbu = ($('#nama_ibu').val() || '').trim();
            const nikIbu = ($('#nik_ibu').val() || '').trim();
            const tglIbu = ($('#tanggal_lahir_ibu').val() || '').trim();
            const pendIbu = ($('#pendidikan_ibu').val() || '').trim();
            const pekerIbu = ($('#pekerjaan_ibu').val() || '').trim();
            const penghIbu = ($('#penghasilan_ibu').val() || '').trim();

            if (!namaIbu && !nikIbu) {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Data Ibu Masih Kosong',
                        text: 'Silakan isi Data Ibu terlebih dahulu sebelum menyalin.',
                        confirmButtonColor: '#0B6B3A'
                    });
                } else {
                    alert('Silakan isi Data Ibu terlebih dahulu.');
                }
                return;
            }

            $('#nama_wali').val(namaIbu).trigger('input').trigger('change');
            $('#nik_wali').val(nikIbu).trigger('input').trigger('change');
            $('#tanggal_lahir_wali').val(tglIbu).trigger('input').trigger('change');
            $('#pendidikan_wali').val(pendIbu).trigger('change');
            $('#pekerjaan_wali').val(pekerIbu).trigger('change');
            $('#penghasilan_wali').val(penghIbu).trigger('change');

            ['#nama_wali', '#nik_wali', '#tanggal_lahir_wali', '#pendidikan_wali', '#pekerjaan_wali', '#penghasilan_wali'].forEach(sel => {
                if (window.Parsley && $(sel).parsley) {
                    $(sel).parsley().validate();
                }
            });

            flashWaliInputs();
            showToast('Seluruh Data Wali berhasil disalin dari Ibu!');
        });
    }

    if (btnResetWali) {
        btnResetWali.addEventListener('click', function () {
            $('#nama_wali').val('').trigger('input').trigger('change');
            $('#nik_wali').val('').trigger('input').trigger('change');
            $('#tanggal_lahir_wali').val('').trigger('input').trigger('change');
            $('#pendidikan_wali').val('').trigger('change');
            $('#pekerjaan_wali').val('').trigger('change');
            $('#penghasilan_wali').val('').trigger('change');

            ['#nama_wali', '#nik_wali', '#tanggal_lahir_wali', '#pendidikan_wali', '#pekerjaan_wali', '#penghasilan_wali'].forEach(sel => {
                if (window.Parsley && $(sel).parsley) {
                    $(sel).parsley().reset();
                }
            });

            flashWaliInputs();
        });
    }

    // 9. Validasi Saat Submit Form Final (Step 4)
    if (pmbForm) {
        pmbForm.addEventListener('submit', function (e) {
            let isAllValid = true;
            let firstInvalidStep = null;

            for (const step of ['tab-diri', 'tab-alamat', 'tab-ortu']) {
                if (!parsleyForm.validate({ group: step })) {
                    isAllValid = false;
                    if (!firstInvalidStep) firstInvalidStep = step;
                }
            }

            if (!isAllValid) {
                e.preventDefault();
                if (firstInvalidStep) {
                    showTab(firstInvalidStep);
                    validateStep(firstInvalidStep, true);
                }
                return false;
            }

            localStorage.removeItem('pmb_formulir_active_tab');

            const submitBtn = this.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Memproses & Mengunggah...';
            }
        });
    }

    // 9. Restore Posisi Step saat Halaman Direload / Dimuat
    function restoreActiveStep() {
        // Cek jika ada server error dari Laravel
        @if($errors->any())
            @if($errors->has('foto_diri') || $errors->has('foto_ktp') || $errors->has('foto_kk') || $errors->has('foto_ijazah') || $errors->has('foto_suket_santri'))
                showTab('tab-berkas');
                return;
            @elseif($errors->has('nama_ayah') || $errors->has('nik_ayah') || $errors->has('nama_ibu') || $errors->has('nik_ibu'))
                showTab('tab-ortu');
                return;
            @elseif($errors->has('jalan') || $errors->has('provinsi') || $errors->has('kabupaten') || $errors->has('kecamatan') || $errors->has('desa'))
                showTab('tab-alamat');
                return;
            @else
                showTab('tab-diri');
                return;
            @endif
        @endif

        // Cek hash URL atau localStorage
        const hash = window.location.hash ? window.location.hash.replace('#', '') : '';
        const savedTab = hash || localStorage.getItem('pmb_formulir_active_tab');

        if (savedTab && stepOrder.includes(savedTab)) {
            if (savedTab === 'tab-diri') {
                showTab('tab-diri');
            } else {
                // Hanya izinkan restore ke step 2, 3, 4 jika Step 1 valid
                if (validateStep('tab-diri', false)) {
                    showTab(savedTab);
                } else {
                    showTab('tab-diri');
                    localStorage.setItem('pmb_formulir_active_tab', 'tab-diri');
                    history.replaceState(null, null, '#tab-diri');
                }
            }
        } else {
            showTab('tab-diri');
        }
    }

    restoreActiveStep();
});
</script>
@endpush
