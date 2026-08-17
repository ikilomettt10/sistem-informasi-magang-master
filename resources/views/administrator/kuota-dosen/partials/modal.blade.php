<div id="myModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title mt-0" id="myModalLabel"></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="" id="myFormulir" method="post">
                @csrf
                <div class="modal-body">
                    <div class="mb-3 d-none" id="infoDosenWrap">
                        <label class="form-label">Data Dosen</label>
                        <div class="border rounded p-3 bg-light">
                            <p class="m-0 font-size-14 fw-bold" id="info_nama_dosen">-</p>
                            <p class="m-0 p-0 text-muted small" id="info_nidn">NIDN : -</p>
                            <p class="m-0 p-0 text-muted small" id="info_nip">Nomor identitas : -</p>
                            <p class="m-0 p-0 text-muted small" id="info_prodi">Program Studi : -</p>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="jumlah_kuota" class="form-label">Jumlah Kuota Setiap Dosen <span class="text-danger">*</span></label>
                        <input type="number" name="jumlah_kuota" id="jumlah_kuota" class="form-control" min="0"
                            required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary waves-effect" data-bs-dismiss="modal">Keluar</button>
                    <button type="submit" class="btn btn-primary waves-effect waves-light">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
