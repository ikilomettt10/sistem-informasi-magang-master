{{-- Modal Tambah/Edit Pembimbingan --}}
<div id="myModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title mt-0" id="myModalLabel">Tambah Pembimbingan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="" id="myFormulir" method="POST" enctype="multipart/form-data">
                @csrf
                @if(isset($mahasiswa))
                    <input type="hidden" name="id_mahasiswa" value="{{ $mahasiswa->id }}">
                @endif
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="tanggal" class="form-label">Tanggal Pembimbingan <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" id="tanggal" name="tanggal" required
                            onkeydown="return false">
                    </div>

                    <div class="mb-3">
                        <label for="catatan_mahasiswa" class="form-label">Catatan Pembimbingan <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="catatan_mahasiswa" name="catatan_mahasiswa" rows="4" required minlength="10" placeholder="Jelaskan topik yang dibahas dalam pembimbingan..."></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="dokumentasi" class="form-label">Dokumentasi</label>
                        <input type="file" class="form-control" id="dokumentasi" name="dokumentasi" accept=".jpg,.jpeg,.png,.pdf">
                        <small class="form-text text-muted">Format: jpg, png, pdf (max 2MB)</small>
                        <div id="preview_dokumentasi" class="mt-2"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary waves-effect" data-bs-dismiss="modal">Keluar</button>
                    <button type="submit" class="btn btn-primary waves-effect waves-light" id="btnSimpanPembimbingan" data-no-global-submit>Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal Lihat Detail --}}
<div id="myModalDetail" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabelDetail" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title mt-0" id="myModalLabelDetail">Detail Pembimbingan</h5>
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
                    <label class="form-label fw-bold">Catatan Mahasiswa</label>
                    <p id="detail_catatan_mahasiswa" class="mb-0">-</p>
                </div>
                <div class="mb-3" id="detail_catatan_dosen_container">
                    <label class="form-label fw-bold">Feedback Dosen</label>
                    <p id="detail_catatan_dosen" class="mb-0 text-break">-</p>
                </div>
                {{-- Textarea feedback hanya muncul saat dosen bisa memvalidasi dan status masih menunggu --}}
                <div class="mb-3" id="input_catatan_dosen_container" style="display:none;">
                    <label for="input_catatan_dosen" class="form-label fw-bold">
                        Catatan untuk Mahasiswa <span class="text-muted fw-normal">(Opsional)</span>
                    </label>
                    <textarea class="form-control" id="input_catatan_dosen" rows="3"
                        placeholder="Berikan feedback atau arahan untuk mahasiswa..."></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Dokumentasi</label>
                    <div id="detail_dokumentasi">-</div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary waves-effect" data-bs-dismiss="modal">Keluar</button>
                <div id="detail_actions"></div>
            </div>
        </div>
    </div>
</div>


