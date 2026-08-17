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
                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama Dokumen <span class="text-danger">*</span></label>
                        <input type="text" name="nama" id="nama" placeholder="Nama dokumen" autocomplete="off"
                            class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="jenis" class="form-label">Jenis Dokumen <span class="text-danger">*</span></label>
                        <select name="jenis" id="jenis" class="form-control" required>
                            <option value="" selected disabled hidden>Pilih Jenis Dokumen</option>
                            @foreach (\App\Models\JenisDokumen::jenisOptions() as $value => $label)
                                <option value="{{ $value }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="tahap" class="form-label">Tahap <span class="text-danger">*</span></label>
                        <select name="tahap" id="tahap" class="form-control" required>
                            <option value="" selected disabled hidden>Pilih Tahap</option>
                            @foreach (\App\Models\JenisDokumen::tahapOptions() as $value => $label)
                                <option value="{{ $value }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="tipe_dokumen" class="form-label">Tipe Dokumen <span
                                class="text-danger">*</span></label>
                        <select name="tipe_dokumen" id="tipe_dokumen" class="form-control" required>
                            <option value="" selected disabled hidden>Pilih Tipe Dokumen</option>
                            <option value="pdf">PDF</option>
                            <option value="doc">DOC</option>
                            <option value="image">IMAGE</option>
                            <option value="link">LINK</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="max_ukuran" class="form-label">Maks. Ukuran <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="number" class="form-control" name="max_ukuran" id="max_ukuran"
                                placeholder="Maks. Ukuran" value="5120" min="1" required>
                            <span class="input-group-text">KB</span>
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
