<!-- SECTION 4: UPLOAD BERKAS -->
<div class="tab-pane fade" id="tab-berkas" role="tabpanel">
    <h6 class="fw-bold text-success border-bottom pb-2 mb-3">
        <i class="bi bi-cloud-arrow-up-fill me-1"></i> Dokumen & Berkas Persyaratan
    </h6>
    <p class="text-muted small mb-4">
        Format file diperbolehkan: JPG, PNG, atau PDF (maksimal 2MB per berkas, khusus ijazah 3MB).
    </p>

    <div class="row g-4">
        <!-- Foto Diri -->
        <div class="col-md-6">
            <div class="border rounded-3 p-3 bg-light">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <label class="form-label fw-bold mb-0">1. Pas Foto Diri Formal (3x4)</label>
                    @if($formulir->foto_diri)
                        <span class="badge bg-success"><i class="bi bi-check2"></i> Terunggah</span>
                    @else
                        <span class="badge bg-secondary">Belum ada</span>
                    @endif
                </div>
                <input type="file" name="foto_diri" class="form-control mb-2" accept="image/*">
                @if($formulir->foto_diri)
                    <div class="small">
                        <a href="{{ asset('uploads/pmb/berkas/' . $formulir->foto_diri) }}" target="_blank" class="text-success text-decoration-none">
                            <i class="bi bi-eye me-1"></i> Lihat Berkas Pas Foto
                        </a>
                    </div>
                @endif
            </div>
        </div>

        <!-- Foto KTP -->
        <div class="col-md-6">
            <div class="border rounded-3 p-3 bg-light">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <label class="form-label fw-bold mb-0">2. Scan / Foto KTP</label>
                    @if($formulir->foto_ktp)
                        <span class="badge bg-success"><i class="bi bi-check2"></i> Terunggah</span>
                    @else
                        <span class="badge bg-secondary">Belum ada</span>
                    @endif
                </div>
                <input type="file" name="foto_ktp" class="form-control mb-2" accept="image/*,.pdf">
                @if($formulir->foto_ktp)
                    <div class="small">
                        <a href="{{ asset('uploads/pmb/berkas/' . $formulir->foto_ktp) }}" target="_blank" class="text-success text-decoration-none">
                            <i class="bi bi-eye me-1"></i> Lihat Berkas KTP
                        </a>
                    </div>
                @endif
            </div>
        </div>

        <!-- Foto KK -->
        <div class="col-md-6">
            <div class="border rounded-3 p-3 bg-light">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <label class="form-label fw-bold mb-0">3. Scan / Foto Kartu Keluarga (KK)</label>
                    @if($formulir->foto_kk)
                        <span class="badge bg-success"><i class="bi bi-check2"></i> Terunggah</span>
                    @else
                        <span class="badge bg-secondary">Belum ada</span>
                    @endif
                </div>
                <input type="file" name="foto_kk" class="form-control mb-2" accept="image/*,.pdf">
                @if($formulir->foto_kk)
                    <div class="small">
                        <a href="{{ asset('uploads/pmb/berkas/' . $formulir->foto_kk) }}" target="_blank" class="text-success text-decoration-none">
                            <i class="bi bi-eye me-1"></i> Lihat Berkas Kartu Keluarga
                        </a>
                    </div>
                @endif
            </div>
        </div>

        <!-- Foto Ijazah -->
        <div class="col-md-6">
            <div class="border rounded-3 p-3 bg-light">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <label class="form-label fw-bold mb-0">4. Scan Ijazah / SKL Asli</label>
                    @if($formulir->foto_ijazah)
                        <span class="badge bg-success"><i class="bi bi-check2"></i> Terunggah</span>
                    @else
                        <span class="badge bg-secondary">Belum ada</span>
                    @endif
                </div>
                <input type="file" name="foto_ijazah" class="form-control mb-2" accept="image/*,.pdf">
                @if($formulir->foto_ijazah)
                    <div class="small">
                        <a href="{{ asset('uploads/pmb/berkas/' . $formulir->foto_ijazah) }}" target="_blank" class="text-success text-decoration-none">
                            <i class="bi bi-eye me-1"></i> Lihat Berkas Ijazah/SKL
                        </a>
                    </div>
                @endif
            </div>
        </div>

        <!-- Foto Suket Santri -->
        <div class="col-md-6">
            <div class="border rounded-3 p-3 bg-light">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <label class="form-label fw-bold mb-0">5. Surat Keterangan Santri / Lainnya</label>
                    @if($formulir->foto_suket_santri)
                        <span class="badge bg-success"><i class="bi bi-check2"></i> Terunggah</span>
                    @else
                        <span class="badge bg-secondary">Belum ada</span>
                    @endif
                </div>
                <input type="file" name="foto_suket_santri" class="form-control mb-2" accept="image/*,.pdf">
                @if($formulir->foto_suket_santri)
                    <div class="small">
                        <a href="{{ asset('uploads/pmb/berkas/' . $formulir->foto_suket_santri) }}" target="_blank" class="text-success text-decoration-none">
                            <i class="bi bi-eye me-1"></i> Lihat Berkas Suket Santri
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Final Save Action -->
    <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
        <button type="button" class="btn btn-outline-secondary btn-step-prev" data-target="tab-ortu">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </button>
        <button type="submit" class="btn btn-pmb px-4 py-2 shadow-sm">
            <i class="bi bi-save me-1"></i> Simpan Formulir & Berkas
        </button>
    </div>
</div>
