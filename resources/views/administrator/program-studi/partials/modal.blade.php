<div id="myModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title mt-0" id="myModalLabel">Modal Heading</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="" id="myFormulir" method="post">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="kode" class="form-label">Kode Program Studi <span class="text-danger">*</span></label>
                        <input type="text" name="kode" id="kode" placeholder="Kode" class="form-control" autocomplete="off">
                    </div>
                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama Program Studi <span class="text-danger">*</span></label>
                        <input type="text" name="nama" id="nama" placeholder="Nama program studi" autocomplete="off"
                            class="form-control">
                    </div>
                    <div class="mb-3">
                        <label for="display" class="form-label">Singkatan Program Studi <span class="text-danger">*</span></label>
                        <input type="text" name="display" id="display" placeholder="Singkatan program studi"
                            autocomplete="off" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label for="jurusan_id" class="form-label">Jurusan <span class="text-danger">*</span></label>
                        <select name="jurusan_id" id="jurusan_id" required class="form-control">
                            <option value="" selected disabled hidden>Pilih Jurusan</option>
                            @foreach ($jurusan as $item)
                                <option value="{{ $item->id }}">{{ $item->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3 position-relative">
                        <label for="koorprodi_search" class="form-label">Koordinator Program Studi</label>
                        <input type="hidden" name="id_dosen_koorprodi" id="id_dosen_koorprodi" value="">
                        <input type="text" id="koorprodi_search" class="form-control"
                            placeholder="Ketik atau pilih nama dosen" autocomplete="off"
                            data-dosen-options-url="{{ $dosenOptionsUrl }}">
                        <div id="koorprodi_list" class="dropdown-menu w-100 shadow-sm"
                            style="max-height: 240px; overflow-y: auto;">
                            <span class="dropdown-item text-muted disabled d-none" id="koorprodi_empty">
                                Dosen tidak ditemukan
                            </span>
                        </div>
                        <div class="form-text">Daftar dosen jurusan yang sudah memiliki akun pengguna.</div>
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
