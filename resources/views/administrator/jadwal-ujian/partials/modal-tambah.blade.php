{{-- Modal Tambah Pengajuan Ujian --}}
<div id="myModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title mt-0" id="myModalLabel">Tambah Pengajuan Jadwal Ujian</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('apps.jadwal-ujian.store') }}" id="myFormulir" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <input type="hidden" name="tanggal_pengajuan" id="tanggal_pengajuan" value="{{ date('Y-m-d') }}">

                    <div class="mb-3">
                        <label for="judul_laporan_magang" class="form-label">Judul Laporan <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="judul_laporan_magang" name="judul_laporan_magang"
                            placeholder="Masukkan judul laporan magang" required>
                    </div>

                    <div class="mb-3">
                        <label for="dokumen_laporan" class="form-label">Link Dokumen Laporan <span class="text-danger">*</span></label>
                        <input type="url" class="form-control" id="dokumen_laporan" name="dokumen_laporan"
                            placeholder="https://drive.google.com/file/d/..." required>
                        <small class="form-text text-muted">Link dari Google Drive, Google Docs, atau OneDrive</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary waves-effect" data-bs-dismiss="modal">Keluar</button>
                    <button type="submit" class="btn btn-primary waves-effect waves-light" data-no-global-submit id="btnSimpanPengajuan">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
