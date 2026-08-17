<div id="myModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title mt-0" id="myModalLabel"></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="" id="myFormulir" method="post">
                @csrf
                <div class="modal-body">
                    <div id="semesterTahunFields">
                        <div class="mb-3">
                            <label for="semester" class="form-label">Semester <span class="text-danger">*</span></label>
                            <select name="semester" id="semester" class="form-control" required>
                                <option value="">Pilih Semester</option>
                                <option value="Ganjil">Ganjil</option>
                                <option value="Genap">Genap</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="tahun_akademik" class="form-label">Tahun Akademik <span class="text-danger">*</span></label>
                            <input type="text" name="tahun_akademik" id="tahun_akademik" class="form-control"
                                placeholder="Contoh: 2026/2027" pattern="\d{4}/\d{4}" required>
                            <small class="text-muted">Format: YYYY/YYYY (contoh 2026/2027)</small>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label for="mulai_daftar" class="form-label">Mulai Daftar <span
                                        class="text-danger">*</span></label>
                                <input type="date" name="mulai_daftar" id="mulai_daftar" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label for="akhir_daftar" class="form-label">Akhir Daftar <span
                                        class="text-danger">*</span></label>
                                <input type="date" name="akhir_daftar" id="akhir_daftar" class="form-control" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label for="mulai_magang" class="form-label">Mulai Magang <span
                                        class="text-danger">*</span></label>
                                <input type="date" name="mulai_magang" id="mulai_magang" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label for="akhir_magang" class="form-label">Akhir Magang <span
                                        class="text-danger">*</span></label>
                                <input type="date" name="akhir_magang" id="akhir_magang" class="form-control" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label for="mulai_pemberkasan" class="form-label">Mulai Pemberkasan <span
                                        class="text-danger">*</span></label>
                                <input type="date" name="mulai_pemberkasan" id="mulai_pemberkasan" class="form-control"
                                    required>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label for="akhir_pemberkasan" class="form-label">Akhir Pemberkasan <span
                                        class="text-danger">*</span></label>
                                <input type="date" name="akhir_pemberkasan" id="akhir_pemberkasan" class="form-control"
                                    required>
                            </div>
                        </div>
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
