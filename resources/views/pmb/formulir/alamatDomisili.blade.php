<!-- SECTION 2: ALAMAT DOMISILI -->
<div class="tab-pane fade" id="tab-alamat" role="tabpanel">
    <h6 class="fw-bold text-success border-bottom pb-2 mb-3">
        <i class="bi bi-geo-alt-fill me-1"></i> Alamat Lengkap & Tempat Tinggal
    </h6>
    <div class="row g-3">
        <div class="col-md-12">
            <label class="form-label fw-semibold small">Alamat Jalan</label>
            <input type="text" name="jalan" class="form-control text-uppercase" value="{{ old('jalan', $formulir->jalan) }}" placeholder="Nama Jalan / Gang / Blok / Dusun" data-parsley-group="tab-alamat">
        </div>
        <div class="col-md-4">
            <label class="form-label fw-semibold small">Dusun / Lingkungan</label>
            <input type="text" name="dusun" class="form-control text-uppercase" value="{{ old('dusun', $formulir->dusun) }}" placeholder="Dusun / Lingkungan"
                data-parsley-group="tab-alamat">
        </div>
        <div class="col-md-2">
            <label class="form-label fw-semibold small">RT</label>
            <input type="text" name="rt" id="rt" maxlength="4" class="form-control" value="{{ old('rt', $formulir->rt ?: '') }}" placeholder="RT"
                data-parsley-group="tab-alamat"
                data-parsley-type="digits"
                data-parsley-type-message="RT harus angka.">
        </div>
        <div class="col-md-2">
            <label class="form-label fw-semibold small">RW</label>
            <input type="text" name="rw" id="rw" maxlength="4" class="form-control" value="{{ old('rw', $formulir->rw ?: '') }}" placeholder="RW"
                data-parsley-group="tab-alamat"
                data-parsley-type="digits"
                data-parsley-type-message="RW harus angka.">
        </div>
        <div class="col-md-4">
            <label class="form-label fw-semibold small">Kode Pos</label>
            <input type="text" name="kode_pos" id="kode_pos" maxlength="5" class="form-control" value="{{ old('kode_pos', $formulir->kode_pos ?: '') }}" placeholder="5 digit kode pos" 
                data-parsley-group="tab-alamat"
                data-parsley-type="digits"
                data-parsley-type-message="Kode pos harus angka."
                data-parsley-length="[5, 6]"
                data-parsley-length-message="Kode pos harus tepat 5 digit angka.">
        </div>

        <!-- Cascading Wilayah -->
        <div class="col-md-6">
            <label class="form-label fw-semibold small">Provinsi <span class="text-danger">*</span></label>
            <select name="provinsi" id="select-provinsi" class="form-select select2" 
                required 
                data-parsley-group="tab-alamat"
                data-parsley-required-message="Provinsi wajib dipilih.">
                <option value="">-- Pilih Provinsi --</option>
                @foreach($provinsi as $prov)
                    <option value="{{ $prov->code_provinsi }}" {{ old('provinsi', $formulir->provinsi) == $prov->code_provinsi ? 'selected' : '' }}>
                        {{ $prov->nama_provinsi }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label fw-semibold small">Kabupaten / Kota <span class="text-danger">*</span></label>
            <select name="kabupaten" id="select-kabupaten" class="form-select select2" 
                required 
                data-parsley-group="tab-alamat"
                data-parsley-required-message="Kabupaten / Kota wajib dipilih.">
                <option value="">-- Pilih Kabupaten/Kota --</option>
                @foreach($kabupaten as $kab)
                    <option value="{{ $kab->code_kabupaten }}" {{ old('kabupaten', $formulir->kabupaten) == $kab->code_kabupaten ? 'selected' : '' }}>
                        {{ $kab->nama_kabupaten }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label fw-semibold small">Kecamatan <span class="text-danger">*</span></label>
            <select name="kecamatan" id="select-kecamatan" class="form-select select2" 
                required 
                data-parsley-group="tab-alamat"
                data-parsley-required-message="Kecamatan wajib dipilih.">
                <option value="">-- Pilih Kecamatan --</option>
                @foreach($kecamatan as $kec)
                    <option value="{{ $kec->code_kecamatan }}" {{ old('kecamatan', $formulir->kecamatan) == $kec->code_kecamatan ? 'selected' : '' }}>
                        {{ $kec->nama_kecamatan }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label fw-semibold small">Desa / Kelurahan <span class="text-danger">*</span></label>
            <select name="desa" id="select-desa" class="form-select select2" 
                required 
                data-parsley-group="tab-alamat"
                data-parsley-required-message="Desa / Kelurahan wajib dipilih.">
                <option value="">-- Pilih Desa/Kelurahan --</option>
                @foreach($desa as $ds)
                    <option value="{{ $ds->code_desa }}" {{ old('desa', $formulir->desa) == $ds->code_desa ? 'selected' : '' }}>
                        {{ $ds->nama_desa }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-4">
            <label class="form-label fw-semibold small">Jenis Tempat Tinggal <span class="text-danger">*</span></label>
            <select name="jenis_tinggal" class="form-select" 
                required 
                data-parsley-group="tab-alamat"
                data-parsley-required-message="Jenis tempat tinggal wajib dipilih.">
                <option value="">-- Pilih Jenis Tempat Tinggal --</option>
                @foreach($jenisTinggal as $jt)
                    <option value="{{ $jt->code_jenis_tinggal }}" {{ old('jenis_tinggal', $formulir->jenis_tinggal) == $jt->code_jenis_tinggal ? 'selected' : '' }}>
                        {{ $jt->nama_jenis_tinggal }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label fw-semibold small">Alat Transportasi <span class="text-danger">*</span></label>
            <select name="alat_transportasi" class="form-select" 
                required 
                data-parsley-group="tab-alamat"
                data-parsley-required-message="Alat transportasi wajib dipilih.">
                <option value="">-- Pilih Alat Transportasi --</option>
                @foreach($alatTransportasi as $at)
                    <option value="{{ $at->code_alat_transportasi }}" {{ old('alat_transportasi', $formulir->alat_transportasi) == $at->code_alat_transportasi ? 'selected' : '' }}>
                        {{ $at->nama_alat_transportasi }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label fw-semibold small">Negara <span class="text-danger">*</span></label>
            <input type="text" name="negara" id="negara" class="form-control text-uppercase" 
                value="{{ old('negara', ($formulir->negara && $formulir->negara !== '360') ? $formulir->negara : 'INDONESIA') }}" 
                placeholder="Contoh: INDONESIA"
                required 
                data-parsley-group="tab-alamat"
                data-parsley-required-message="Negara wajib diisi.">
        </div>
    </div>

    <div class="d-flex justify-content-between mt-4">
        <button type="button" class="btn btn-outline-secondary btn-step-prev" data-target="tab-diri">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </button>
        <button type="button" class="btn btn-pmb btn-step-next" data-target="tab-ortu">
            Lanjut ke Data Orang Tua <i class="bi bi-arrow-right ms-1"></i>
        </button>
    </div>
</div>
