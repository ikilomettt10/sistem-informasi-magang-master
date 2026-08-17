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
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="jenis_nomor" class="form-label">Jenis Nomor <span class="text-danger">*</span></label>
                                <select name="jenis_nomor" id="jenis_nomor" required class="form-control">
                                    @foreach (jenisNomorDosenLabels() as $value => $label)
                                        <option value="{{ $value }}">{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="nip" class="form-label">Nomor <span class="text-danger">*</span></label>
                                <input type="text" name="nip" id="nip" class="form-control" required
                                    inputmode="numeric" pattern="\d{8,20}" maxlength="20">
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="nidn" class="form-label">NIDN</label>
                        <input type="text" name="nidn" id="nidn" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label for="nama_dosen" class="form-label">Nama <span class="text-danger">*</span></label>
                        <input type="text" name="nama_dosen" id="nama_dosen" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" id="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="jenis_kelamin" class="form-label">Jenis Kelamin <span
                                class="text-danger">*</span></label>
                        <select name="jenis_kelamin" id="jenis_kelamin" required class="form-control">
                            <option value="">Pilih</option>
                            <option value="L">Laki-Laki</option>
                            <option value="P">Perempuan</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="telp" class="form-label">Telp</label>
                        <input type="text" name="telp" id="telp" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label for="alamat" class="form-label">Alamat</label>
                        <input type="text" name="alamat" id="alamat" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label for="bidang_keahlian" class="form-label">Bidang Keahlian</label>
                        <input type="text" name="bidang_keahlian" id="bidang_keahlian" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label for="id_jurusan" class="form-label">Jurusan <span
                                class="text-danger">*</span></label>
                        <select name="id_jurusan" id="id_jurusan" required class="form-control">
                            <option value="" selected disabled hidden>Pilih Jurusan</option>
                            @foreach ($jurusans as $item)
                                <option value="{{ $item->id }}">{{ $item->nama }}</option>
                            @endforeach
                        </select>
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
                <h5 class="modal-title mt-0" id="myModalLabelImport">Import Dosen</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="" enctype="multipart/form-data" id="myImportFormulir" method="post">
                @csrf
                <div class="modal-body">
                    <a href="{{ route('apps.dosen.export') }}" target="_blank" class="btn btn-sm btn-success"><i
                            class="fa fa-file-excel"></i> Unduh Template</a>
                    <hr>
                    <div>
                        <label for="file" class="form-label">File <span class="text-danger">*</span></label>
                        <input type="file" name="file" id="file" class="form-control" required>
                        <span class="text-danger">*csv, xls, xlsx</span>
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
