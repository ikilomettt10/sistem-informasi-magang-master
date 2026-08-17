<div class="modal fade" id="modalMundurKelompok" tabindex="-1" aria-labelledby="modalMundurKelompokLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title mt-0" id="modalMundurKelompokLabel">Ajukan Pengunduran diri</h5>
                <button type="button" class="btn btn-close" data-bs-dismiss="modal" aria-label="close"></button>
            </div>
            <form action="{{ $ajukanPengunduranUrl }}" method="post" enctype="multipart/form-data"
                id="formMundurKelompok"
                data-unduh-template-url="{{ $unduhTemplatePengunduranUrl ?? '' }}">
                @csrf
                <div class="modal-body">
                    <div class="alert alert-info mb-4 py-2 px-3">
                        <div class="small mb-0">
                            Pengajuan ini hanya mengeluarkan <strong>Anda</strong> dari kelompok.
                            Anggota lain tetap di perusahaan/dosen yang sama.
                        </div>
                        <div class="small text-muted mt-1 mb-0">
                            Untuk membatalkan seluruh kelompok, gunakan <em>Batalkan Pendaftaran</em> (hanya ketua).
                        </div>
                        <div class="small mt-2 mb-0">
                            <strong>Tata cara:</strong> unduh template, cetak, lalu minta tanda tangan terlebih dahulu
                            (kiri: Dosen Pembimbing Magang jika sudah plotting, atau Dosen Wali jika belum,
                            kanan: mahasiswa). Setelah bertandatangan, unggah surat dalam format PDF (minimal 150 KB).
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="alasan_pengunduran" class="form-label fw-semibold mb-1">
                            1. Alasan Pengunduran Diri <span class="text-danger">*</span>
                        </label>
                        <textarea name="alasan" id="alasan_pengunduran" class="form-control" rows="3"
                            placeholder="Tuliskan alasan pengunduran diri dari kelompok..." required></textarea>
                        <div class="form-text">
                            Minimal 10 karakter. Wajib diisi sebelum mengunduh template.
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold mb-1">
                            2. Unduh Template
                            <span class="text-muted fw-normal">(FR-MG-050)</span>
                        </label>
                        <button type="button" class="btn btn-outline-primary w-100 waves-effect"
                            id="btnUnduhTemplatePengunduran">
                            <i class="bx bx-download me-1"></i>
                            Surat Permohonan Pengunduran Diri
                        </button>
                    </div>

                    <div class="mb-0">
                        <label for="bukti_file_pengunduran" class="form-label fw-semibold mb-1">
                            3. Unggah Surat Bertandatangan <span class="text-danger">*</span>
                        </label>
                        <input type="file" name="bukti_file" id="bukti_file_pengunduran" class="form-control"
                            accept=".pdf,application/pdf" required>
                        <div class="form-text">
                            Format PDF, minimal 150 KB.
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary waves-effect" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-danger waves-effect waves-light" id="btnKirimPengunduran">
                        Kirim Pengajuan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
