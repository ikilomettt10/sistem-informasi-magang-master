<div id="modalInputVisitasi" class="modal fade" tabindex="-1" role="dialog"
    aria-labelledby="modalInputVisitasiLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalInputVisitasiLabel">Input Visitasi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formInputVisitasi" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <div class="d-flex align-items-center p-3 rounded"
                            style="background: linear-gradient(135deg,#eef2ff,#f5f7ff); border-left: 4px solid #4353ff;">
                            <i class='bx bx-buildings text-primary fs-4 me-3'></i>
                            <div>
                                <div class="text-muted small">Perusahaan</div>
                                <div class="fw-bold" id="input_perusahaan_nama">-</div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="input_tanggal_visitasi" class="form-label">
                                    Tanggal Pelaksanaan <span class="text-danger">*</span>
                                </label>
                                <input type="date" class="form-control" id="input_tanggal_visitasi"
                                    name="tanggal_visitasi" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Status</label>
                                <input type="text" class="form-control" value="Menunggu Selesai" readonly
                                    style="background-color: #f8f9fa;">
                                <small class="text-muted">Status otomatis berubah "Selesai" setelah simpan.</small>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="input_catatan" class="form-label">
                            Catatan <span class="text-danger">*</span>
                        </label>
                        <textarea class="form-control" id="input_catatan" name="catatan" rows="4"
                            placeholder="Masukkan catatan visitasi..." maxlength="2000" required></textarea>
                        <small class="text-muted">Minimal 50 karakter. Maksimal 2000 karakter.</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">
                            Dokumentasi <span class="text-danger">*</span>
                        </label>
                        <div id="existingPhotos" class="mb-2"></div>
                        <input type="file" class="form-control" id="input_dokumentasi_visitasi"
                            name="dokumentasi_visitasi[]" accept="image/jpeg,image/png,image/jpg" multiple>
                        <small class="text-muted">Minimal 1 foto. Maksimal 5 foto. Format: jpeg, png, jpg. Maks 2MB/foto.</small>
                    </div>

                    <div id="photoPreview" class="d-flex flex-wrap gap-2 mt-2"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary waves-effect"
                        data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary waves-effect waves-light" id="btnSubmitVisitasi">
                        <i class="bx bx-save"></i> Simpan Visitasi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
