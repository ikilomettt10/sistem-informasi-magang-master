<div id="myModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title mt-0" id="myModalLabel"></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="" id="myFormulir" method="post" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="logo" class="form-label">Logo Perusahaan</label>
                        <input type="file" name="logo" id="logo" class="form-control" accept="image/*">
                        <div id="logoPreview" class="mt-2"></div>
                    </div>
                    <div class="mb-3">
                        <label for="nama_perusahaan" class="form-label">Nama Perusahaan <span
                                class="text-danger">*</span></label>
                        <input type="text" name="nama_perusahaan" id="nama_perusahaan" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="alamat" class="form-label">Alamat <span class="text-danger">*</span></label>
                        <textarea name="alamat" id="alamat" class="form-control" rows="2" required></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="email" class="form-label">Email <span
                                        class="text-muted fw-normal">(opsional)</span></label>
                                <input type="email" name="email" id="email" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="telp" class="form-label">Telp <span class="text-danger">*</span></label>
                                <input type="text" name="telp" id="telp" class="form-control" required>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="elm1" class="form-label">Deskripsi Perusahaan <span
                                class="text-danger">*</span></label>
                        <textarea name="deskripsi_perusahaan" id="elm1"></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="kuota_kelompok" class="form-label">Kuota Kelompok <span
                                class="text-danger">*</span></label>
                        <input type="number" name="kuota_kelompok" id="kuota_kelompok" class="form-control" min="1"
                            required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Ketentuan Magang</label>
                        <div class="border rounded p-3">
                            <div class="form-check mb-2">
                                <input type="checkbox" class="form-check-input" name="hanya_individu" id="hanya_individu"
                                    value="1">
                                <label class="form-check-label" for="hanya_individu">
                                    Hanya menerima individu (1 orang)
                                </label>
                            </div>
                            <div class="form-check mb-0">
                                <input type="checkbox" class="form-check-input" name="wajib_proposal" id="wajib_proposal"
                                    value="1">
                                <label class="form-check-label" for="wajib_proposal">
                                    Wajib Proposal Magang pada pemberkasan awal
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label mb-2">Kelompok Terdaftar</label>
                        <p class="mb-0 text-muted small d-none" id="kelompokTerdaftarEmpty">Belum ada kelompok terdaftar.</p>
                        <div id="kelompokTerdaftarList"></div>
                    </div>
                    <div class="mb-3">
                        <label for="galeri" class="form-label">Galeri Perusahaan</label>
                        <input type="file" name="galeri[]" id="galeri" class="form-control" accept="image/*" multiple>
                        <small class="text-muted">Opsional, dapat memilih beberapa gambar sekaligus</small>
                        <div id="galeriPreview" class="d-flex flex-wrap gap-2 mt-2"></div>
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

<div id="myModalImport" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabelImport"
    aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title mt-0" id="myModalLabelImport">Import Perusahaan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="" enctype="multipart/form-data" id="myImportFormulir" method="post">
                @csrf
                <div class="modal-body">
                    <a href="{{ route('apps.perusahaan.export') }}" target="_blank" class="btn btn-sm btn-success"><i
                            class="fa fa-file-excel"></i> Unduh Template</a>
                    <hr>
                    <div>
                        <label for="file" class="form-label">File <span class="text-danger">*</span></label>
                        <input type="file" name="file" id="file" class="form-control" required>
                        <span class="text-danger">*csv, xls, xlsx</span>
                    </div>
                    <small class="text-muted d-block mt-2">
                        Kolom: nama_perusahaan, alamat_perusahaan, email_perusahaan, telepon_perusahaan
                    </small>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary waves-effect" data-bs-dismiss="modal">Keluar</button>
                    <button type="submit" class="btn btn-primary waves-effect waves-light">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
