@if ($canEditRentangMagang ?? false)
    <div class="row">
        <div class="col-md-6">
            <div class="mb-3">
                <label for="admin_mulai_magang_label" class="form-label">Mulai Magang <span
                        class="text-danger">*</span></label>
                <input type="hidden" id="admin_mulai_magang" value="{{ $mulaiMagang }}">
                <div class="input-group">
                    <input type="text" id="admin_mulai_magang_label" class="form-control"
                        placeholder="Pilih Mulai Magang" readonly
                        value="{{ $mulaiMagang ? \Carbon\Carbon::parse($mulaiMagang)->format('d M Y') : '' }}">
                    <button type="button" class="btn btn-primary waves-effect waves-light"
                        data-bs-toggle="modal" data-bs-target="#modalRentangMagangAdmin">
                        Pilih
                    </button>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="mb-3">
                <label for="admin_akhir_magang_label" class="form-label">Akhir Magang <span
                        class="text-danger">*</span></label>
                <input type="hidden" id="admin_akhir_magang" value="{{ $akhirMagang }}">
                <div class="input-group">
                    <input type="text" id="admin_akhir_magang_label" class="form-control"
                        placeholder="Pilih Akhir Magang" readonly
                        value="{{ $akhirMagang ? \Carbon\Carbon::parse($akhirMagang)->format('d M Y') : '' }}">
                    <button type="button" class="btn btn-primary waves-effect waves-light"
                        data-bs-toggle="modal" data-bs-target="#modalRentangMagangAdmin">
                        Pilih
                    </button>
                </div>
            </div>
        </div>
    </div>
@elseif ($canEditMulaiMagang)
    <div class="row">
        <div class="col-md-6">
            <div class="mb-3">
                <label for="mulai_magang_label" class="form-label">Mulai Magang <span
                        class="text-danger">*</span></label>
                <input type="hidden" name="mulai_magang" id="mulai_magang"
                    value="{{ $mulaiMagang }}">
                <div class="input-group">
                    <input type="text" id="mulai_magang_label" class="form-control"
                        placeholder="Pilih Mulai Magang" readonly
                        value="{{ $mulaiMagang ? \Carbon\Carbon::parse($mulaiMagang)->format('d M Y') : '' }}">
                    <button type="button" class="btn btn-primary waves-effect waves-light"
                        data-bs-toggle="modal" data-bs-target="#modalMulaiMagang">
                        Pilih
                    </button>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="mb-3">
                <label for="akhir_magang_display" class="form-label">Akhir Magang</label>
                <input type="text" id="akhir_magang_display" class="form-control"
                    value="{{ $akhirMagangPreview ? $akhirMagangPreview->format('d M Y') : '' }}"
                    placeholder="-" readonly>
                <small class="text-muted d-block mt-1">Otomatis {{ $magangDurationDays }} hari
                    setelah mulai magang</small>
            </div>
        </div>
    </div>
@endif
