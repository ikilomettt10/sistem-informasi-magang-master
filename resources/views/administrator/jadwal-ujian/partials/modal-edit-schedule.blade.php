{{-- Modal Edit Jadwal Ujian (Dosen) --}}
<div id="myModalEditSchedule" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalEditScheduleLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title mt-0" id="myModalEditScheduleLabel">Edit Jadwal Ujian</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="" id="myFormulirEditSchedule" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="alert alert-info">
                        <small><strong>Info:</strong> Perbarui tanggal, waktu, dan tempat ujian sesuai kebutuhan.</small>
                    </div>

                    <div class="mb-3">
                        <label for="edit_tanggal_ujian" class="form-label">Tanggal & Waktu Ujian <span class="text-danger">*</span></label>
                        <input type="datetime-local" class="form-control" id="edit_tanggal_ujian" name="tanggal_ujian" required>
                    </div>

                    <div class="mb-3">
                        <label for="edit_tempat_ujian" class="form-label">Tempat Ujian <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="edit_tempat_ujian" name="tempat_ujian" 
                            placeholder="Contoh: Ruang Sidang Lt. 3" required>
                    </div>

                    <div class="mb-3">
                        <label for="edit_catatan_dosen" class="form-label">Catatan (Opsional)</label>
                        <textarea class="form-control" id="edit_catatan_dosen" name="catatan_dosen" rows="3"
                            placeholder="Catatan untuk mahasiswa..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary waves-effect" data-bs-dismiss="modal">Keluar</button>
                    <button type="submit" class="btn btn-warning waves-effect waves-light" data-no-global-submit id="btnEditSchedule">Perbarui Jadwal</button>
                </div>
            </form>
        </div>
    </div>
</div>
