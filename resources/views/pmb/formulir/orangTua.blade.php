<!-- SECTION 3: ORANG TUA / WALI -->
<div class="tab-pane fade" id="tab-ortu" role="tabpanel">
    <!-- Data Ayah -->
    <h6 class="fw-bold text-success border-bottom pb-2 mb-3">
        <i class="bi bi-person-badge me-1"></i> Data Ayah Kandung
    </h6>
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <label class="form-label fw-semibold small">Nama Ayah <span class="text-danger">*</span></label>
            <input type="text" name="nama_ayah" id="nama_ayah" class="form-control text-uppercase" value="{{ old('nama_ayah', $formulir->nama_ayah) }}" placeholder="Nama Ayah Kandung"
                required
                data-parsley-group="tab-ortu"
                data-parsley-required-message="Nama Ayah wajib diisi.">
        </div>
        <div class="col-md-4">
            <label class="form-label fw-semibold small">NIK Ayah <span class="text-danger">*</span></label>
            <input type="text" name="nik_ayah" id="nik_ayah" maxlength="16" class="form-control" value="{{ old('nik_ayah', $formulir->nik_ayah) }}" placeholder="16 digit NIK Ayah"
                required
                data-parsley-group="tab-ortu"
                data-parsley-required-message="NIK Ayah wajib diisi."
                data-parsley-type="digits"
                data-parsley-type-message="NIK Ayah harus berupa angka."
                data-parsley-length="[16, 16]"
                data-parsley-length-message="NIK Ayah harus tepat 16 digit angka.">
        </div>
        <div class="col-md-4">
            <label class="form-label fw-semibold small">Tanggal Lahir Ayah <span class="text-danger">*</span></label>
            <input type="date" name="tanggal_lahir_ayah" id="tanggal_lahir_ayah" class="form-control" value="{{ old('tanggal_lahir_ayah', $formulir->tanggal_lahir_ayah) }}"
                required
                data-parsley-group="tab-ortu"
                data-parsley-required-message="Tanggal lahir Ayah wajib diisi.">
        </div>
        <div class="col-md-4">
            <label class="form-label fw-semibold small">Pendidikan Ayah <span class="text-danger">*</span></label>
            <select name="pendidikan_ayah" id="pendidikan_ayah" class="form-select"
                required
                data-parsley-group="tab-ortu"
                data-parsley-required-message="Pendidikan Ayah wajib dipilih.">
                <option value="">-- Pilih Pendidikan --</option>
                @foreach($pendidikan as $p)
                    <option value="{{ $p->code_pendidikan }}" {{ old('pendidikan_ayah', $formulir->pendidikan_ayah) == $p->code_pendidikan ? 'selected' : '' }}>
                        {{ $p->nama_pendidikan }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label fw-semibold small">Pekerjaan Ayah <span class="text-danger">*</span></label>
            <select name="pekerjaan_ayah" id="pekerjaan_ayah" class="form-select"
                required
                data-parsley-group="tab-ortu"
                data-parsley-required-message="Pekerjaan Ayah wajib dipilih.">
                <option value="">-- Pilih Pekerjaan --</option>
                @foreach($pekerjaan as $pk)
                    <option value="{{ $pk->code_pekerjaan }}" {{ old('pekerjaan_ayah', $formulir->pekerjaan_ayah) == $pk->code_pekerjaan ? 'selected' : '' }}>
                        {{ $pk->nama_pekerjaan }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label fw-semibold small">Penghasilan Bulanan Ayah <span class="text-danger">*</span></label>
            <select name="penghasilan_ayah" id="penghasilan_ayah" class="form-select"
                required
                data-parsley-group="tab-ortu"
                data-parsley-required-message="Penghasilan Ayah wajib dipilih.">
                <option value="">-- Pilih Penghasilan --</option>
                @foreach($penghasilan as $ph)
                    <option value="{{ $ph->code_penghasilan }}" {{ old('penghasilan_ayah', $formulir->penghasilan_ayah) == $ph->code_penghasilan ? 'selected' : '' }}>
                        {{ $ph->nama_penghasilan }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    <!-- Data Ibu -->
    <h6 class="fw-bold text-success border-bottom pb-2 mb-3">
        <i class="bi bi-person-badge me-1"></i> Data Ibu Kandung
    </h6>
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <label class="form-label fw-semibold small">Nama Ibu <span class="text-danger">*</span></label>
            <input type="text" name="nama_ibu" id="nama_ibu" class="form-control text-uppercase" value="{{ old('nama_ibu', $formulir->nama_ibu) }}" placeholder="Nama Ibu Kandung"
                required
                data-parsley-group="tab-ortu"
                data-parsley-required-message="Nama Ibu wajib diisi.">
        </div>
        <div class="col-md-4">
            <label class="form-label fw-semibold small">NIK Ibu <span class="text-danger">*</span></label>
            <input type="text" name="nik_ibu" id="nik_ibu" maxlength="16" class="form-control" value="{{ old('nik_ibu', $formulir->nik_ibu) }}" placeholder="16 digit NIK Ibu"
                required
                data-parsley-group="tab-ortu"
                data-parsley-required-message="NIK Ibu wajib diisi."
                data-parsley-type="digits"
                data-parsley-type-message="NIK Ibu harus berupa angka."
                data-parsley-length="[16, 16]"
                data-parsley-length-message="NIK Ibu harus tepat 16 digit angka.">
        </div>
        <div class="col-md-4">
            <label class="form-label fw-semibold small">Tanggal Lahir Ibu <span class="text-danger">*</span></label>
            <input type="date" name="tanggal_lahir_ibu" id="tanggal_lahir_ibu" class="form-control" value="{{ old('tanggal_lahir_ibu', $formulir->tanggal_lahir_ibu) }}"
                required
                data-parsley-group="tab-ortu"
                data-parsley-required-message="Tanggal lahir Ibu wajib diisi.">
        </div>
        <div class="col-md-4">
            <label class="form-label fw-semibold small">Pendidikan Ibu <span class="text-danger">*</span></label>
            <select name="pendidikan_ibu" id="pendidikan_ibu" class="form-select"
                required
                data-parsley-group="tab-ortu"
                data-parsley-required-message="Pendidikan Ibu wajib dipilih.">
                <option value="">-- Pilih Pendidikan --</option>
                @foreach($pendidikan as $p)
                    <option value="{{ $p->code_pendidikan }}" {{ old('pendidikan_ibu', $formulir->pendidikan_ibu) == $p->code_pendidikan ? 'selected' : '' }}>
                        {{ $p->nama_pendidikan }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label fw-semibold small">Pekerjaan Ibu <span class="text-danger">*</span></label>
            <select name="pekerjaan_ibu" id="pekerjaan_ibu" class="form-select"
                required
                data-parsley-group="tab-ortu"
                data-parsley-required-message="Pekerjaan Ibu wajib dipilih.">
                <option value="">-- Pilih Pekerjaan --</option>
                @foreach($pekerjaan as $pk)
                    <option value="{{ $pk->code_pekerjaan }}" {{ old('pekerjaan_ibu', $formulir->pekerjaan_ibu) == $pk->code_pekerjaan ? 'selected' : '' }}>
                        {{ $pk->nama_pekerjaan }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label fw-semibold small">Penghasilan Bulanan Ibu <span class="text-danger">*</span></label>
            <select name="penghasilan_ibu" id="penghasilan_ibu" class="form-select"
                required
                data-parsley-group="tab-ortu"
                data-parsley-required-message="Penghasilan Ibu wajib dipilih.">
                <option value="">-- Pilih Penghasilan --</option>
                @foreach($penghasilan as $ph)
                    <option value="{{ $ph->code_penghasilan }}" {{ old('penghasilan_ibu', $formulir->penghasilan_ibu) == $ph->code_penghasilan ? 'selected' : '' }}>
                        {{ $ph->nama_penghasilan }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    <!-- Data Wali -->
    <div class="d-flex flex-wrap align-items-center justify-content-between border-bottom pb-2 mb-3 gap-2">
        <h6 class="fw-bold text-success mb-0">
            <i class="bi bi-person-badge me-1"></i> Data Wali
        </h6>
        <div class="d-flex align-items-center gap-1 gap-sm-2">
            <button type="button" class="btn btn-sm btn-outline-success btn-copy-wali d-inline-flex align-items-center gap-1 shadow-sm px-2 px-sm-3" id="btn-copy-ayah" title="Salin seluruh data dari Ayah">
                <i class="bi bi-clipboard-check"></i>
                <span>Salin dari Ayah</span>
            </button>
            <button type="button" class="btn btn-sm btn-outline-success btn-copy-wali d-inline-flex align-items-center gap-1 shadow-sm px-2 px-sm-3" id="btn-copy-ibu" title="Salin seluruh data dari Ibu">
                <i class="bi bi-clipboard-check"></i>
                <span>Salin dari Ibu</span>
            </button>
            <button type="button" class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-1 px-2" id="btn-reset-wali" title="Kosongkan data Wali">
                <i class="bi bi-x-circle"></i>
                <span class="d-none d-sm-inline">Kosongkan</span>
            </button>
        </div>
    </div>
    <div class="row g-3">
        <div class="col-md-4">
            <label class="form-label fw-semibold small">Nama Wali <span class="text-danger">*</span></label>
            <input type="text" name="nama_wali" id="nama_wali" class="form-control text-uppercase" value="{{ old('nama_wali', $formulir->nama_wali) }}" placeholder="Nama Lengkap Wali"
                required
                data-parsley-group="tab-ortu"
                data-parsley-required-message="Nama Wali wajib diisi.">
        </div>
        <div class="col-md-4">
            <label class="form-label fw-semibold small">NIK Wali <span class="text-danger">*</span></label>
            <input type="text" name="nik_wali" id="nik_wali" maxlength="16" class="form-control" value="{{ old('nik_wali', $formulir->nik_wali) }}" placeholder="16 digit NIK Wali"
                required
                data-parsley-group="tab-ortu"
                data-parsley-required-message="NIK Wali wajib diisi."
                data-parsley-type="digits"
                data-parsley-type-message="NIK Wali harus berupa angka."
                data-parsley-length="[16, 16]"
                data-parsley-length-message="NIK Wali harus tepat 16 digit angka.">
        </div>
        <div class="col-md-4">
            <label class="form-label fw-semibold small">Tanggal Lahir Wali <span class="text-danger">*</span></label>
            <input type="date" name="tanggal_lahir_wali" id="tanggal_lahir_wali" class="form-control" value="{{ old('tanggal_lahir_wali', $formulir->tanggal_lahir_wali) }}"
                required
                data-parsley-group="tab-ortu"
                data-parsley-required-message="Tanggal lahir Wali wajib diisi.">
        </div>
        <div class="col-md-4">
            <label class="form-label fw-semibold small">Pendidikan Wali <span class="text-danger">*</span></label>
            <select name="pendidikan_wali" id="pendidikan_wali" class="form-select"
                required
                data-parsley-group="tab-ortu"
                data-parsley-required-message="Pendidikan Wali wajib dipilih.">
                <option value="">-- Pilih Pendidikan --</option>
                @foreach($pendidikan as $p)
                    <option value="{{ $p->code_pendidikan }}" {{ old('pendidikan_wali', $formulir->pendidikan_wali) == $p->code_pendidikan ? 'selected' : '' }}>
                        {{ $p->nama_pendidikan }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label fw-semibold small">Pekerjaan Wali <span class="text-danger">*</span></label>
            <select name="pekerjaan_wali" id="pekerjaan_wali" class="form-select"
                required
                data-parsley-group="tab-ortu"
                data-parsley-required-message="Pekerjaan Wali wajib dipilih.">
                <option value="">-- Pilih Pekerjaan --</option>
                @foreach($pekerjaan as $pk)
                    <option value="{{ $pk->code_pekerjaan }}" {{ old('pekerjaan_wali', $formulir->pekerjaan_wali) == $pk->code_pekerjaan ? 'selected' : '' }}>
                        {{ $pk->nama_pekerjaan }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label fw-semibold small">Penghasilan Bulanan Wali <span class="text-danger">*</span></label>
            <select name="penghasilan_wali" id="penghasilan_wali" class="form-select"
                required
                data-parsley-group="tab-ortu"
                data-parsley-required-message="Penghasilan Wali wajib dipilih.">
                <option value="">-- Pilih Penghasilan --</option>
                @foreach($penghasilan as $ph)
                    <option value="{{ $ph->code_penghasilan }}" {{ old('penghasilan_wali', $formulir->penghasilan_wali) == $ph->code_penghasilan ? 'selected' : '' }}>
                        {{ $ph->nama_penghasilan }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="d-flex justify-content-between mt-4">
        <button type="button" class="btn btn-outline-secondary btn-step-prev" data-target="tab-alamat">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </button>
        <button type="button" class="btn btn-pmb btn-step-next" data-target="tab-berkas">
            Lanjut ke Upload Berkas <i class="bi bi-arrow-right ms-1"></i>
        </button>
    </div>
</div>
