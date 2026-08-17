<div id="modalInviteAnggota" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="modalInviteAnggotaLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title mt-0" id="modalInviteAnggotaLabel">Undang Anggota</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="small text-muted mb-3">Cari mahasiswa dari program studi yang sama yang belum memiliki
                    kelompok Magang.</p>
                <div class="mb-3">
                    <label for="invite_nim" class="form-label">NIM Mahasiswa <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <input type="text" id="invite_nim" class="form-control" placeholder="Masukkan NIM mahasiswa">
                        <button type="button" class="btn btn-primary" id="btnCariMahasiswaInvite">Cari</button>
                    </div>
                </div>
                <div id="inviteMahasiswaResult" class="d-none border rounded p-3 bg-light">
                    <p class="mb-1 fw-semibold text-dark" id="inviteMahasiswaNama">-</p>
                    <p class="mb-1 small text-muted">NIM: <span id="inviteMahasiswaNim">-</span></p>
                    <p class="mb-0 small text-muted">Program Studi: <span id="inviteMahasiswaProdi">-</span></p>
                </div>
                <p id="inviteMahasiswaError" class="small text-danger d-none mb-0 mt-2"></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary waves-effect" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary waves-effect waves-light" id="btnKirimUndangan" disabled>
                    Kirim Undangan
                </button>
            </div>
        </div>
    </div>
</div>
