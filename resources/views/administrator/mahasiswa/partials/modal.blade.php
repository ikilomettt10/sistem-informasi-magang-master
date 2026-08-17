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
                    <p class="small text-muted mb-3">Wajib: NIM, Nama, Program Studi. Field lain boleh dikosongkan dan dilengkapi di profile.</p>
                    <div class="row">
                        <div class="col-md-6 col-lg-6 col-sm-12 mb-3">
                            <label for="nim" class="form-label">NIM <span class="text-danger">*</span></label>
                            <input type="text" name="nim" id="nim" class="form-control" placeholder="NIM" required>
                            <small class="text-muted">Username & password akun = NIM</small>
                        </div>
                        <div class="col-md-6 col-lg-6 col-sm-12 mb-3">
                            <label for="nama_mhs" class="form-label">Nama <span class="text-danger">*</span></label>
                            <input type="text" name="nama_mhs" id="nama_mhs" class="form-control"
                                placeholder="Nama Mahasiswa" required>
                        </div>
                        <div class="mb-3">
                            <label for="id_program_studi" class="form-label">Program Studi <span
                                    class="text-danger">*</span></label>
                            <select name="id_program_studi" id="id_program_studi" required class="form-control">
                                <option value="" selected disabled hidden>Pilih Program Studi</option>
                                @foreach ($prodi as $item)
                                    <option value="{{ $item->id }}">{{ $item->nama }}</option>
                                @endforeach
                            </select>
                            <small class="text-muted">Tahun akademik diisi otomatis dari periode Magang aktif</small>
                        </div>
                        <div class="col-md-6 col-lg-6 col-sm-12 mb-3">
                            <label for="kelas" class="form-label">Kelas <span class="text-muted">(opsional)</span></label>
                            <input type="text" name="kelas" id="kelas" class="form-control" placeholder="Kelas">
                        </div>
                        <div class="col-md-6 col-lg-6 col-sm-12 mb-3">
                            <label for="email" class="form-label">Email <span class="text-muted">(opsional)</span></label>
                            <input type="text" name="email" id="email" class="form-control" placeholder="Email">
                        </div>
                        <div class="col-md-6 col-lg-6 col-sm-12 mb-3">
                            <label for="jenis_kelamin" class="form-label">Jenis Kelamin <span class="text-muted">(opsional)</span></label>
                            <select name="jenis_kelamin" id="jenis_kelamin" class="form-control">
                                <option value="">Pilih</option>
                                <option value="L">Laki-Laki</option>
                                <option value="P">Perempuan</option>
                            </select>
                        </div>
                        <div class="col-md-6 col-lg-6 col-sm-12 mb-3">
                            <label for="telp" class="form-label">Telp <span class="text-muted">(opsional)</span></label>
                            <input type="text" name="telp" id="telp" class="form-control" placeholder="Nomor">
                        </div>
                        <div class="mb-3">
                            <label for="semester" class="form-label">Semester <span class="text-muted">(opsional)</span></label>
                            <select name="semester" id="semester" class="form-control">
                                <option value="">Pilih Semester</option>
                                @foreach (\App\Models\Mahasiswa::SEMESTER_OPTIONS as $item)
                                    <option value="{{ $item }}">{{ $item }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="alamat" class="form-label">Alamat Mahasiswa <span class="text-muted">(opsional)</span></label>
                            <textarea name="alamat" id="alamat" class="form-control" rows="2"
                                placeholder="Alamat lengkap mahasiswa"></textarea>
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

<div id="myModalImport" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabelImport" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title mt-0" id="myModalLabelImport">Import Mahasiswa</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="" enctype="multipart/form-data" id="myImportFormulir" method="post">
                @csrf
                <div class="modal-body">
                    <a href="{{ route('apps.mahasiswa.export') }}" target="_blank" class="btn btn-sm btn-success"><i
                            class="fa fa-file-excel"></i> Unduh Template</a>
                    <p class="small text-muted mt-2 mb-0">
                        Wajib: <strong>NIM, Nama, Prodi</strong>. Petunjuk ada di samping tabel sheet <em>Program Studi</em>.
                        Tahun akademik diisi otomatis dari periode Magang aktif.
                    </p>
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
