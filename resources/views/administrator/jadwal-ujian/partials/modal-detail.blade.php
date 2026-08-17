{{-- Modal Detail Pengajuan Ujian --}}
<div id="myModalDetail" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalDetailLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title mt-0" id="myModalDetailLabel">Detail Pengajuan Jadwal Ujian</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Nama Mahasiswa</label>
                        <p id="detail_nama">-</p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">NIM</label>
                        <p id="detail_nim">-</p>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-12">
                        <label class="form-label fw-bold">Judul Laporan</label>
                        <p id="detail_judul">-</p>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Tanggal Pengajuan</label>
                        <p id="detail_tanggal_pengajuan">-</p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Status</label>
                        <p id="detail_status">-</p>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Tanggal Ujian</label>
                        <p id="detail_tanggal_ujian">-</p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Tempat Ujian</label>
                        <p id="detail_tempat_ujian">-</p>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-12">
                        <label class="form-label fw-bold">Dokumen Laporan</label>
                        <p id="detail_dokumen">-</p>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-12" id="detail_catatan_container" style="display: none;">
                        <label class="form-label fw-bold">Catatan Dosen</label>
                        <p id="detail_catatan_dosen" style="white-space: pre-line;">-</p>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <div id="detail_actions" class="me-auto"></div>
                <button type="button" class="btn btn-secondary waves-effect" data-bs-dismiss="modal">Keluar</button>
            </div>
        </div>
    </div>
</div>
