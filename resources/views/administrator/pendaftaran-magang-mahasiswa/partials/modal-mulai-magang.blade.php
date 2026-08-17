<div id="modalMulaiMagang" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="modalMulaiMagangLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title mt-0" id="modalMulaiMagangLabel">Pilih Mulai Magang</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="mulai_magang_picker" class="form-label">Tanggal Mulai Magang <span
                            class="text-danger">*</span></label>
                    <input type="date" id="mulai_magang_picker" class="form-control"
                        data-duration="{{ $magangDurationDays }}"
                        @if ($periode?->mulai_magang) min="{{ \Carbon\Carbon::parse($periode->mulai_magang)->format('Y-m-d') }}" @endif
                        @if ($periode?->akhir_magang) max="{{ \Carbon\Carbon::parse($periode->akhir_magang)->format('Y-m-d') }}" @endif
                        value="{{ $mulaiMagang }}">
                </div>
                <p class="small text-muted mb-0">
                    Selesai magang:
                    <strong id="modal_akhir_magang_display">{{ $akhirMagangPreview ? $akhirMagangPreview->format('d M Y') : '-' }}</strong>
                    ({{ $magangDurationDays }} hari)
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary waves-effect" data-bs-dismiss="modal">Keluar</button>
                <button type="button" class="btn btn-primary waves-effect waves-light" id="btnSimpanMulaiMagang"
                    data-url="{{ $simpanMulaiMagangUrl ?? '' }}">
                    Simpan
                </button>
            </div>
        </div>
    </div>
</div>
