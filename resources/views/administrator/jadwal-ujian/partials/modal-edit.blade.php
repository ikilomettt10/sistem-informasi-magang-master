{{-- Modal Edit Pengajuan Ujian (Mahasiswa) --}}
<div id="myModalEdit" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalEditLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title mt-0" id="myModalEditLabel">Edit Pengajuan Jadwal Ujian</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="" id="myFormulirEdit" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="alert alert-warning">
                        <small><strong>Info:</strong> Anda hanya bisa mengedit jika status pengajuan masih "Diajukan".</small>
                    </div>

                    <div class="mb-3">
                        <label for="edit_judul_laporan_magang" class="form-label">Judul Laporan <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="edit_judul_laporan_magang" name="judul_laporan_magang" required>
                    </div>

                    <div class="mb-3">
                        <label for="edit_dokumen_laporan" class="form-label">Link Dokumen Laporan</label>
                        <input type="url" class="form-control" id="edit_dokumen_laporan" name="dokumen_laporan"
                            placeholder="https://drive.google.com/file/d/...">
                        <small class="form-text text-muted">Link dari Google Drive, Google Docs, atau OneDrive. Kosongkan jika tidak ingin mengubah.</small>
                        <div id="preview_edit_dokumen" class="mt-2"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary waves-effect" data-bs-dismiss="modal">Keluar</button>
                    <button type="submit" class="btn btn-primary waves-effect waves-light">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>