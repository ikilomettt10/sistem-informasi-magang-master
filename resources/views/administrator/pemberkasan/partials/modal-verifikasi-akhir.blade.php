<div class="modal fade" id="modalVerifikasiAkhir" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-verifikasi-dokumen">
        <div class="modal-content modal-verifikasi-dokumen-content">
            <div class="modal-body p-0">
                <div class="row g-0 modal-verifikasi-dokumen-body">
                    <div class="col-lg-8 modal-verifikasi-dokumen-preview-wrap">
                        <div class="modal-verifikasi-dokumen-preview" id="previewDokumenAkhirContainer">
                            <iframe id="previewDokumenAkhirIframe" title="Preview Dokumen"
                                class="modal-verifikasi-dokumen-iframe"></iframe>
                            <div class="modal-verifikasi-dokumen-zoom">
                                <button type="button" class="btn btn-sm btn-dark" id="btnZoomOutDokumenAkhir"
                                    title="Perkecil">
                                    <i class="bx bx-zoom-out"></i>
                                </button>
                                <span class="small text-white" id="zoomLevelDokumenAkhir">100%</span>
                                <button type="button" class="btn btn-sm btn-dark" id="btnZoomInDokumenAkhir"
                                    title="Perbesar">
                                    <i class="bx bx-zoom-in"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 modal-verifikasi-dokumen-form-wrap">
                        <div class="modal-verifikasi-dokumen-form-inner">
                            <form id="formVerifikasiAkhir" class="modal-verifikasi-dokumen-form"
                                data-can-verifikasi="{{ ($akhirContext['can_verifikasi'] ?? false) && ($verifierRole ?? null) ? '1' : '0' }}"
                                data-save-url="{{ $verifikasiAkhirUrl ?? '' }}">
                                <input type="hidden" id="verifikasi_akhir_pemberkasan_id" value="">
                                <div class="mb-3">
                                    <label for="verifikasi_akhir_nama_dokumen" class="form-label fw-semibold">Nama Dokumen</label>
                                    <input type="text" id="verifikasi_akhir_nama_dokumen" class="form-control" readonly>
                                </div>
                                <div class="mb-3">
                                    <label for="verifikasi_akhir_status" class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
                                    <select id="verifikasi_akhir_status" class="form-select" required>
                                        <option value="diverifikasi">Diverifikasi</option>
                                        <option value="revisi">Revisi</option>
                                    </select>
                                </div>
                                <div class="mb-0">
                                    <label for="verifikasi_akhir_catatan" class="form-label fw-semibold">Catatan</label>
                                    <textarea id="verifikasi_akhir_catatan" class="form-control" rows="5"
                                        placeholder="Tuliskan catatan verifikasi..."></textarea>
                                    <div class="small text-muted mt-1" id="verifikasiAkhirCatatanHint">
                                        Catatan bersifat opsional jika status Diverifikasi.
                                    </div>
                                </div>
                            </form>
                            <div class="modal-verifikasi-dokumen-actions">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Kembali</button>
                                <button type="button" class="btn btn-primary" id="btnSimpanVerifikasiAkhir">
                                    Simpan
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
