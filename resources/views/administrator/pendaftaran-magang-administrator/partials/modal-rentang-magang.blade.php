@php
    $periodeMulai = $periode?->mulai_magang
        ? \Carbon\Carbon::parse($periode->mulai_magang)
        : null;
    $periodeAkhir = $periode?->akhir_magang
        ? \Carbon\Carbon::parse($periode->akhir_magang)
        : null;
    $currentMulai = ! empty($mulaiMagang) ? \Carbon\Carbon::parse($mulaiMagang) : null;
    $currentAkhir = ! empty($akhirMagang) ? \Carbon\Carbon::parse($akhirMagang) : null;
    $durasiHari = (int) ($magangDurationDays ?? 165);

    // Koordinator boleh menyimpan/mengubah nilai di luar rentang periode
    // (mis. akhir otomatis 165 hari yang melewati akhir periode).
    $minPicker = collect([$periodeMulai, $currentMulai])->filter()->sort()->first();
    $maxPicker = collect([
        $periodeAkhir,
        $currentAkhir,
        $currentMulai?->copy()->addDays($durasiHari),
        $periodeMulai?->copy()->addDays($durasiHari),
    ])->filter()->sortDesc()->first();
@endphp
<div id="modalRentangMagangAdmin" class="modal fade" tabindex="-1" role="dialog"
    aria-labelledby="modalRentangMagangAdminLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title mt-0" id="modalRentangMagangAdminLabel">Atur Rentang Magang</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="admin_mulai_magang_picker" class="form-label">Tanggal Mulai Magang <span
                            class="text-danger">*</span></label>
                    <input type="date" id="admin_mulai_magang_picker" class="form-control"
                        @if ($minPicker) min="{{ $minPicker->format('Y-m-d') }}" @endif
                        @if ($maxPicker) max="{{ $maxPicker->format('Y-m-d') }}" @endif
                        value="{{ $mulaiMagang }}">
                </div>
                <div class="mb-0">
                    <label for="admin_akhir_magang_picker" class="form-label">Tanggal Akhir Magang <span
                            class="text-danger">*</span></label>
                    <input type="date" id="admin_akhir_magang_picker" class="form-control"
                        @if ($minPicker) min="{{ $minPicker->format('Y-m-d') }}" @endif
                        @if ($maxPicker) max="{{ $maxPicker->format('Y-m-d') }}" @endif
                        value="{{ $akhirMagang }}">
                </div>
                @if ($periodeMulai && $periodeAkhir)
                    <div class="small text-muted mt-2">
                        Rentang periode Magang: {{ $periodeMulai->format('d M Y') }} — {{ $periodeAkhir->format('d M Y') }}.
                        Tanggal di luar periode tetap dapat disimpan bila diperlukan.
                    </div>
                @endif
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary waves-effect" data-bs-dismiss="modal">Keluar</button>
                <button type="button" class="btn btn-primary waves-effect waves-light" id="btnSimpanRentangMagangAdmin"
                    data-url="{{ $simpanRentangMagangUrl ?? '' }}">
                    Simpan
                </button>
            </div>
        </div>
    </div>
</div>
