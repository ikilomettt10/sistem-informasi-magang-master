{{-- Modal Validasi Jadwal Ujian (Dosen) --}}
<div id="myModalValidasi" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalValidasiLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title mt-0" id="myModalValidasiLabel">Validasi & Jadwalkan Ujian</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="" id="myFormulirValidasi" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="alert alert-info">
                        <small><strong>Info:</strong> Setelah divalidasi, jadwal ujian akan dikonfirmasi dan mahasiswa akan diberitahu.</small>
                    </div>

                    <div class="mb-3">
                        <label for="tanggal_ujian" class="form-label">Tanggal & Waktu Ujian <span class="text-danger">*</span></label>
                        <input type="datetime-local" class="form-control" id="tanggal_ujian" name="tanggal_ujian" required>
                    </div>

                    <div class="mb-3">
                        <label for="tempat_ujian" class="form-label">Tempat Ujian <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="tempat_ujian" name="tempat_ujian" 
                            placeholder="Contoh: Ruang Sidang Lt. 3" required>
                    </div>

                    <div class="mb-3">
                        <label for="catatan_dosen" class="form-label">Catatan (Opsional)</label>
                        <textarea class="form-control" id="catatan_dosen" name="catatan_dosen" rows="3"
                            placeholder="Catatan untuk mahasiswa..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary waves-effect" data-bs-dismiss="modal">Keluar</button>
                    <button type="submit" class="btn btn-success waves-effect waves-light" data-no-global-submit id="btnValidasiUjian">Validasi & Jadwalkan</button>
                </div>
            </form>
        </div>
    </div>
</div>
