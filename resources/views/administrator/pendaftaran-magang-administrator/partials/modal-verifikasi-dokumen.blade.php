<div class="modal fade" id="modalVerifikasiDokumen" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-verifikasi-dokumen">
        <div class="modal-content modal-verifikasi-dokumen-content">
            <div class="modal-body p-0">
                <div class="row g-0 modal-verifikasi-dokumen-body">
                    <div class="col-lg-8 modal-verifikasi-dokumen-preview-wrap">
                        <div class="modal-verifikasi-dokumen-preview" id="previewDokumenContainer">
                            <iframe id="previewDokumenIframe" title="Preview Dokumen"
                                class="modal-verifikasi-dokumen-iframe"></iframe>
                            <div class="modal-verifikasi-dokumen-zoom">
                                <button type="button" class="btn btn-sm btn-dark" id="btnZoomOutDokumen"
                                    title="Perkecil">
                                    <i class="bx bx-zoom-out"></i>
                                </button>
                                <span class="small text-white" id="zoomLevelDokumen">100%</span>
                                <button type="button" class="btn btn-sm btn-dark" id="btnZoomInDokumen"
                                    title="Perbesar">
                                    <i class="bx bx-zoom-in"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 modal-verifikasi-dokumen-form-wrap">
                        <div class="modal-verifikasi-dokumen-form-inner">
                            <form id="formVerifikasiDokumen" class="modal-verifikasi-dokumen-form"
                                data-can-verifikasi="{{ ($canVerifikasiPemberkasan ?? false) ? '1' : '0' }}"
                                data-save-url="{{ $simpanVerifikasiPemberkasanUrl ?? '' }}">
                                <input type="hidden" id="verifikasi_pemberkasan_id" value="">
                                <div class="mb-3">
                                    <label for="verifikasi_nama_dokumen" class="form-label fw-semibold">Nama Dokumen</label>
                                    <input type="text" id="verifikasi_nama_dokumen" class="form-control" readonly>
                                </div>
                                <div class="mb-3">
                                    <label for="verifikasi_status" class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
                                    <select id="verifikasi_status" class="form-select" required>
                                        <option value="diverifikasi">Diverifikasi</option>
                                        <option value="revisi">Revisi</option>
                                    </select>
                                </div>
                                <div class="mb-0">
                                    <label for="verifikasi_catatan" class="form-label fw-semibold">Catatan</label>
                                    <textarea id="verifikasi_catatan" class="form-control" rows="5"
                                        placeholder="Tuliskan catatan verifikasi..."></textarea>
                                    <div class="small text-muted mt-1" id="verifikasiCatatanHint">
                                        Catatan bersifat opsional jika status Diverifikasi.
                                    </div>
                                </div>
                            </form>
                            <div class="modal-verifikasi-dokumen-actions">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Kembali</button>
                                <button type="button" class="btn btn-primary" id="btnSimpanVerifikasiDokumen">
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
