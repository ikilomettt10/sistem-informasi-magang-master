<div class="modal fade" id="modalBatalkanPendaftaran" tabindex="-1" aria-labelledby="modalBatalkanPendaftaranLabel"
    aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title mt-0" id="modalBatalkanPendaftaranLabel">Ajukan Pembatalan Pendaftaran</h5>
                <button type="button" class="btn btn-close" data-bs-dismiss="modal" aria-label="close"></button>
            </div>
            <form action="{{ $ajukanPembatalanUrl }}" method="post" enctype="multipart/form-data"
                id="formBatalkanPendaftaran">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="alasan_pembatalan" class="form-label">Alasan Pembatalan <span class="text-danger">*</span></label>
                        <textarea name="alasan" id="alasan_pembatalan" class="form-control" rows="4"
                            placeholder="Tuliskan alasan pembatalan pendaftaran..." required></textarea>
                        <i class="small text-muted">Jelaskan alasan pembatalan (minimal 10 karakter).</i>
                    </div>
                    <div class="mb-0">
                        <label for="bukti_file_pembatalan" class="form-label">Bukti <span class="text-danger">*</span></label>
                        <input type="file" name="bukti_file" id="bukti_file_pembatalan" class="form-control"
                            accept=".jpg,.jpeg,.pdf,image/jpeg,application/pdf" required>
                        <i class="small text-muted">Format JPG atau PDF, maksimal 300 KB.</i>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary waves-effect" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-danger waves-effect waves-light" id="btnKirimPembatalan">
                        Kirim Pengajuan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
