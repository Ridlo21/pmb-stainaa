<!-- SECTION 1: DATA DIRI -->
<div class="tab-pane fade show active" id="tab-diri" role="tabpanel">
    <h6 class="fw-bold text-success border-bottom pb-2 mb-3">
        <i class="bi bi-person-lines-fill me-1"></i> Identitas Calon Mahasiswa
    </h6>
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label fw-semibold small">Nama Lengkap (Sesuai KTP/Ijazah) <span class="text-danger">*</span></label>
            <input type="text" name="nama" class="form-control" value="{{ old('nama', $formulir->nama ?: $user->nama) }}" 
                required 
                data-parsley-group="tab-diri"
                data-parsley-required-message="Nama lengkap wajib diisi."
                data-parsley-minlength="3"
                data-parsley-minlength-message="Nama lengkap minimal 3 karakter.">
        </div>
        <div class="col-md-6">
            <label class="form-label fw-semibold small">Nomor Induk Kependudukan (NIK) <span class="text-danger">*</span></label>
            <input type="text" name="nik" id="nik" maxlength="16" class="form-control" value="{{ old('nik', $formulir->nik) }}" placeholder="16 digit NIK" 
                required 
                data-parsley-group="tab-diri"
                data-parsley-required-message="NIK wajib diisi."
                data-parsley-type="digits"
                data-parsley-type-message="NIK harus berupa angka."
                data-parsley-length="[16, 16]"
                data-parsley-length-message="Nomor NIK harus tepat 16 digit angka.">
        </div>
        <div class="col-md-6">
            <label class="form-label fw-semibold small">Nomor Kartu Keluarga (KK) <span class="text-danger">*</span></label>
            <input type="text" name="no_kk" id="no_kk" maxlength="16" class="form-control" value="{{ old('no_kk', $formulir->no_kk) }}" placeholder="16 digit No KK" 
                required 
                data-parsley-group="tab-diri"
                data-parsley-required-message="Nomor Kartu Keluarga wajib diisi."
                data-parsley-type="digits"
                data-parsley-type-message="Nomor Kartu Keluarga harus berupa angka."
                data-parsley-length="[16, 16]"
                data-parsley-length-message="Nomor Kartu Keluarga harus tepat 16 digit angka.">
        </div>
        <div class="col-md-6">
            <label class="form-label fw-semibold small">NISN (Nomor Induk Siswa Nasional) <span class="text-danger">*</span></label>
            <input type="text" name="nisn" id="nisn" maxlength="10" class="form-control" value="{{ old('nisn', $formulir->nisn) }}" placeholder="10 digit NISN" 
                required 
                data-parsley-group="tab-diri"
                data-parsley-required-message="NISN wajib diisi."
                data-parsley-type="digits"
                data-parsley-type-message="NISN harus berupa angka."
                data-parsley-length="[10, 10]"
                data-parsley-length-message="NISN harus tepat 10 digit angka.">
        </div>
        <div class="col-md-6">
            <label class="form-label fw-semibold small">Tempat Lahir <span class="text-danger">*</span></label>
            <input type="text" name="tempat_lahir" class="form-control text-uppercase" value="{{ old('tempat_lahir', $formulir->tempat_lahir) }}" 
                required 
                data-parsley-group="tab-diri"
                data-parsley-required-message="Tempat lahir wajib diisi.">
        </div>
        <div class="col-md-6">
            <label class="form-label fw-semibold small">Tanggal Lahir <span class="text-danger">*</span></label>
            <input type="date" name="tanggal_lahir" class="form-control" value="{{ old('tanggal_lahir', $formulir->tanggal_lahir) }}" 
                required 
                data-parsley-group="tab-diri"
                data-parsley-required-message="Tanggal lahir wajib diisi.">
        </div>
        <div class="col-md-6">
            <label class="form-label fw-semibold small">Jenis Kelamin <span class="text-danger">*</span></label>
            <select name="jenis_kelamin" class="form-select" 
                required 
                data-parsley-group="tab-diri"
                data-parsley-required-message="Jenis kelamin wajib dipilih.">
                <option value="">-- Pilih Jenis Kelamin --</option>
                <option value="l" {{ old('jenis_kelamin', $formulir->jenis_kelamin) == 'l' ? 'selected' : '' }}>Laki-laki</option>
                <option value="p" {{ old('jenis_kelamin', $formulir->jenis_kelamin) == 'p' ? 'selected' : '' }}>Perempuan</option>
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label fw-semibold small">Email Terdaftar <span class="text-danger">*</span></label>
            <input type="email" name="email" id="email" class="form-control bg-light" value="{{ old('email', $formulir->email ?: $user->email) }}" readonly
                required 
                data-parsley-group="tab-diri"
                data-parsley-required-message="Email wajib diisi.">
            <div class="form-text text-muted" style="font-size: 0.75rem;">Email akun yang didaftarkan saat registrasi (otomatis & permanen).</div>
        </div>
        <div class="col-md-6">
            <label class="form-label fw-semibold small">Nomor HP / WhatsApp Aktif <span class="text-danger">*</span></label>
            <input type="text" name="no_hp" id="no_hp" maxlength="15" class="form-control" value="{{ old('no_hp', $formulir->no_hp) }}" placeholder="Contoh: 081234567890" 
                required 
                data-parsley-group="tab-diri"
                data-parsley-required-message="Nomor HP / WhatsApp aktif wajib diisi."
                data-parsley-type="digits"
                data-parsley-type-message="Nomor HP harus berupa angka."
                data-parsley-minlength="10"
                data-parsley-minlength-message="Nomor HP / WhatsApp minimal 10 digit angka.">
        </div>
        <div class="col-md-6">
            <label class="form-label fw-semibold small">Nomor Telepon Rumah / Alternatif <span class="text-danger">*</span></label>
            <input type="text" name="no_telepon" id="no_telepon" maxlength="15" class="form-control" value="{{ old('no_telepon', $formulir->no_telepon ?: $formulir->no_hp) }}" placeholder="Contoh: 081234567890 atau 033312345" 
                required 
                data-parsley-group="tab-diri"
                data-parsley-required-message="Nomor telepon wajib diisi."
                data-parsley-type="digits"
                data-parsley-type-message="Nomor telepon harus berupa angka."
                data-parsley-minlength="8"
                data-parsley-minlength-message="Nomor telepon minimal 8 digit angka.">
        </div>
        <div class="col-md-6">
            <label class="form-label fw-semibold small">Nomor Pokok Wajib Pajak (NPWP) <span class="text-muted fw-normal">(Opsional)</span></label>
            <input type="text" name="npwp" id="npwp" maxlength="16" class="form-control" value="{{ old('npwp', $formulir->npwp) }}" placeholder="16 digit NPWP (jika ada)" 
                data-parsley-group="tab-diri"
                data-parsley-type="digits"
                data-parsley-type-message="NPWP harus berupa angka."
                data-parsley-length="[16, 16]"
                data-parsley-length-message="Nomor NPWP harus tepat 16 digit angka.">
        </div>
        <div class="col-md-6">
            <label class="form-label fw-semibold small">Jalur Pendaftaran <span class="text-danger">*</span></label>
            <select name="jalur_pendaftaran" class="form-select" 
                required 
                data-parsley-group="tab-diri"
                data-parsley-required-message="Jalur pendaftaran wajib dipilih.">
                <option value="">-- Pilih Jalur Pendaftaran --</option>
                @foreach($jalurPendaftaran as $jp)
                <option value="{{ $jp->code_jalur_pendaftaran }}" {{ old('jalur_pendaftaran', $formulir->jalur_pendaftaran) == $jp->code_jalur_pendaftaran ? 'selected' : '' }}>
                    {{ $jp->nama_jalur_pendaftaran }}
                </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label fw-semibold small">Jenis Pendaftaran <span class="text-danger">*</span></label>
            <select name="jenis_pendaftaran" class="form-select" 
                required 
                data-parsley-group="tab-diri"
                data-parsley-required-message="Jenis pendaftaran wajib dipilih.">
                <option value="">-- Pilih Jenis Pendaftaran --</option>
                @foreach($jenisPendaftaran as $jns)
                <option value="{{ $jns->code_jenis_pendaftaran }}" {{ old('jenis_pendaftaran', $formulir->jenis_pendaftaran) == $jns->code_jenis_pendaftaran ? 'selected' : '' }}>
                    {{ $jns->nama_jenis_pendaftaran }}
                </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label fw-semibold small">Penerima KPS / KIP? <span class="text-danger">*</span></label>
            <select name="penerima_kps" id="penerima_kps" class="form-select" 
                required 
                data-parsley-group="tab-diri"
                data-parsley-required-message="Status penerima KPS / KIP wajib dipilih.">
                <option value="">-- Pilih Status KPS/KIP --</option>
                <option value="tidak" {{ old('penerima_kps', $formulir->penerima_kps) == 'tidak' ? 'selected' : '' }}>Tidak</option>
                <option value="ya" {{ old('penerima_kps', $formulir->penerima_kps) == 'ya' ? 'selected' : '' }}>Ya</option>
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label fw-semibold small">
                Nomor KPS / KIP (Jika menerima) <span class="text-danger {{ old('penerima_kps', $formulir->penerima_kps) == 'ya' ? '' : 'd-none' }}" id="bintang_no_kps">*</span>
            </label>
            <input type="text" name="no_kps" id="no_kps" class="form-control" value="{{ old('no_kps', $formulir->no_kps) }}" placeholder="Nomor Kartu KPS/KIP" 
                data-parsley-group="tab-diri"
                data-parsley-required-message="Nomor KPS / KIP wajib diisi jika Anda memilih Ya."
                {{ old('penerima_kps', $formulir->penerima_kps) == 'ya' ? 'required' : '' }}>
        </div>
    </div>

    <div class="text-end mt-4">
        <button type="button" class="btn btn-pmb btn-step-next" data-target="tab-alamat">
            Lanjut ke Alamat Domisili <i class="bi bi-arrow-right ms-1"></i>
        </button>
    </div>
</div>
