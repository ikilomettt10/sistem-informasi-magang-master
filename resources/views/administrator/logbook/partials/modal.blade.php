{{-- Modal Tambah/Edit Logbook --}}
<div id="myModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title mt-0" id="myModalLabel">Tambah Logbook</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="" id="myFormulir" method="POST" enctype="multipart/form-data">
                @csrf
                @if (isset($mahasiswa))
                    <input type="hidden" name="id_mahasiswa" value="{{ $mahasiswa->id }}">
                @endif
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="tanggal" class="form-label">Tanggal Kegiatan <span
                                class="text-danger">*</span></label>
                        <input type="date" class="form-control" id="tanggal" name="tanggal" required
                            onkeydown="return false">
                    </div>

                    <div class="mb-3">
                        <label for="kegiatan" class="form-label">Deskripsi Kegiatan <span
                                class="text-danger">*</span></label>
                        <textarea class="form-control" id="kegiatan" name="kegiatan" rows="4" required minlength="10"
                            placeholder="Jelaskan kegiatan yang dilakukan..."></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="dokumentasi_kegiatan" class="form-label">Dokumentasi Kegiatan</label>
                        <input type="file" class="form-control" id="dokumentasi_kegiatan" name="dokumentasi_kegiatan"
                            accept=".jpg,.jpeg,.png,.pdf">
                        <small class="form-text text-muted">Format: jpg, png, pdf (max 2MB)</small>
                        <div id="preview_dokumentasi" class="mt-2"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary waves-effect"
                        data-bs-dismiss="modal">Keluar</button>
                    <button type="submit" class="btn btn-primary" data-no-global-submit>Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal Lihat Detail --}}
<div id="myModalDetail" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabelDetail"
    aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title mt-0" id="myModalLabelDetail">Detail Logbook</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Tanggal</label>
                        <p id="detail_tanggal">-</p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Status</label>
                        <p id="detail_status">-</p>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Kegiatan</label>
                    <p id="detail_kegiatan">-</p>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Dokumentasi</label>
                    <div id="detail_dokumentasi">-</div>
                </div>
            </div>
            <div class="modal-footer">
                <div id="detail_actions" class="me-auto"></div>
                <button type="button" class="btn btn-secondary waves-effect" data-bs-dismiss="modal">Keluar</button>
            </div>
        </div>
    </div>
</div>

{{-- Modal Validasi Status --}}
@can('validate-logbook')
    <div id="myModalValidasi" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabelValidasi"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title mt-0" id="myModalLabelValidasi">Validasi Logbook</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="" id="myFormulirValidasi" method="POST">
                    @csrf
                    <input type="hidden" id="validasi_logbook_id" name="logbook_id">
                    <div class="modal-body">
                        <p>Apakah Anda yakin ingin menyetujui logbook ini?</p>
                        <div class="alert alert-info">
                            <small><strong>Catatan:</strong> Setelah disetujui, mahasiswa tidak dapat mengubah atau
                                menghapus logbook ini.</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary waves-effect"
                            data-bs-dismiss="modal">Keluar</button>
                        <button type="submit" class="btn btn-success waves-effect waves-light">Setujui</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endcan
