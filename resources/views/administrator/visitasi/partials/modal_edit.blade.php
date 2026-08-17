<div id="modalEdit" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="modalEditLabel"
    aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalEditLabel">Edit Visitasi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formEdit" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="edit_tanggal_penugasan" class="form-label">
                            Tanggal Penugasan <span class="text-danger">*</span>
                        </label>
                        <input type="date" class="form-control" id="edit_tanggal_penugasan"
                            name="tanggal_penugasan" required>
                    </div>

                    <div class="mb-3">
                        <label for="edit_tanggal_visitasi" class="form-label">
                            Tanggal Pelaksanaan
                        </label>
                        <input type="date" class="form-control" id="edit_tanggal_visitasi"
                            name="tanggal_visitasi">
                        <small class="text-muted">Wajib diisi saat status selesai</small>
                    </div>

                    <div class="mb-3">
                        <label for="edit_status_visitasi" class="form-label">
                            Status Visitasi <span class="text-danger">*</span>
                        </label>
                        <select class="form-control" id="edit_status_visitasi" name="status_visitasi" required>
                            <option value="ditugaskan">Ditugaskan</option>
                            <option value="selesai">Selesai</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="edit_catatan" class="form-label">Catatan</label>
                        <textarea class="form-control" id="edit_catatan" name="catatan" rows="4"
                            placeholder="Masukkan catatan visitasi..." maxlength="2000"></textarea>
                        <small class="text-muted">Maksimal 2000 karakter. Minimal 50 karakter saat status selesai.</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary waves-effect"
                        data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary waves-effect waves-light">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div id="visitasi-edit-meta" class="d-none"
    data-show-url="{{ url('apps/visitasi') }}"
    data-update-url="{{ url('apps/visitasi') }}"
    data-delete-url="{{ url('apps/visitasi') }}"></div>
