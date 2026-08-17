@if ($isUndanganDetail ?? false)
    @include('administrator.pendaftaran-magang-mahasiswa.partials.modal-undangan-aksi')
    @if (session('buka_modal_lengkapi_profile'))
        <div class="d-none" data-auto-show-modal="#modalLengkapiProfile"></div>
    @endif
@endif

@if ($canEditMulaiMagang)
    @include('administrator.pendaftaran-magang-mahasiswa.partials.modal-mulai-magang', [
        'simpanMulaiMagangUrl' => $simpanMulaiMagangUrl,
    ])
@endif
@if ($canEditRentangMagang ?? false)
    @include('administrator.pendaftaran-magang-administrator.partials.modal-rentang-magang')
@endif
@if ($canPlotDosenPembimbing ?? false)
    @include('administrator.pendaftaran-magang-administrator.partials.modal-plotting-dosen')
@endif
@if ($isMagangMonitoring ?? false)
    @include('administrator.pendaftaran-magang-administrator.partials.modal-verifikasi-dokumen', [
        'canVerifikasiPemberkasan' => $canVerifikasiPemberkasan ?? false,
        'simpanVerifikasiPemberkasanUrl' => $simpanVerifikasiPemberkasanUrl ?? null,
    ])
@endif
@if ($canEditDataKelompok ?? false)
    @if ($showInviteAnggota)
        @include('administrator.pendaftaran-magang-mahasiswa.partials.modal-invite-anggota')
    @endif
@endif

@if ($canAjukanPembatalan ?? false)
    @include('administrator.pendaftaran-magang-mahasiswa.partials.modal-batalkan-pendaftaran')
@endif

@if ($canAjukanPengunduran ?? false)
    @include('administrator.pendaftaran-magang-mahasiswa.partials.modal-mundur-kelompok')
@endif

@if ($isKoordinatorReview ?? false)
    <div class="modal fade" id="modalPendaftaranMagangReview" tabindex="-1" role="dialog"
        aria-labelledby="modalPendaftaranMagangReviewLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title mt-0" id="modalPendaftaranMagangReviewLabel"></h5>
                    <button type="button" class="btn btn-close" data-bs-dismiss="modal"
                        aria-label="close"></button>
                </div>
                <form action="" method="post" id="formPendaftaranMagangReview">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="catatan_review">Catatan</label>
                            <textarea name="catatan" id="catatan_review" class="form-control"></textarea>
                            <i class="small text-muted">Silahkan tuliskan catatan (opsional):</i>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary waves-effect waves-light">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endif
