@php
    $mhsProfile = getInfoLogin()?->userable;
    $profileChecklist = [
        ['label' => 'No. Telepon', 'icon' => 'bx bx-phone', 'filled' => filled($mhsProfile?->telp)],
        ['label' => 'Alamat', 'icon' => 'bx bx-map', 'filled' => filled($mhsProfile?->alamat)],
        ['label' => 'Dosen Wali', 'icon' => 'bx bx-user-voice', 'filled' => filled($mhsProfile?->dosen_wali)],
        ['label' => 'No. Telp Dosen Wali', 'icon' => 'bx bx-phone-call', 'filled' => filled($mhsProfile?->telp_dosen_wali)],
    ];
@endphp

<div class="modal fade" id="modalLengkapiProfile" tabindex="-1" aria-labelledby="modalLengkapiProfileLabel"
    aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0" style="border-radius: 14px; overflow: hidden;">
            <div class="position-relative text-center px-4 pt-4 pb-5"
                style="background: linear-gradient(135deg, #224DAE 0%, #4472d4 100%);">
                <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3"
                    data-bs-dismiss="modal" aria-label="Close"></button>
                <div class="avatar-lg mx-auto mb-3 mt-2">
                    <span class="avatar-title rounded-circle font-size-30"
                        style="background-color: rgba(255, 255, 255, 0.15); color: #fff;">
                        <i class="mdi mdi-account-edit-outline"></i>
                    </span>
                </div>
                <h5 class="text-white fw-bold mb-1" id="modalLengkapiProfileLabel">Lengkapi Profile Anda</h5>
                <p class="mb-0 small" style="color: rgba(255, 255, 255, 0.75);">
                    Satu langkah lagi sebelum dapat menerima undangan kelompok Magang
                </p>
            </div>

            <div class="modal-body px-4 pb-2" style="margin-top: -1.5rem;">
                <div class="card border shadow-sm mb-0" style="border-radius: 10px;">
                    <div class="card-body py-3">
                        <p class="text-muted small fw-semibold text-uppercase mb-2">Data yang perlu dilengkapi</p>
                        @foreach ($profileChecklist as $item)
                            <div
                                class="d-flex align-items-center gap-2 {{ $loop->last ? '' : 'mb-2 pb-2 border-bottom' }}">
                                <i class="{{ $item['icon'] }} text-muted"></i>
                                <span class="flex-grow-1">{{ $item['label'] }}</span>
                                @if ($item['filled'])
                                    <span class="badge rounded-pill bg-success-subtle text-success">
                                        <i class="mdi mdi-check"></i> Terisi
                                    </span>
                                @else
                                    <span class="badge rounded-pill bg-danger-subtle text-danger">
                                        <i class="mdi mdi-close"></i> Belum
                                    </span>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="modal-footer border-0 flex-column px-4 pb-4 pt-2">
                <a href="{{ route('apps.profile') }}" class="btn btn-primary w-100 fw-semibold">
                    <i class="mdi mdi-account-edit-outline me-1"></i> Lengkapi Profile Sekarang
                </a>
                <button type="button" class="btn btn-link text-muted w-100 mt-1" data-bs-dismiss="modal">
                    Nanti Saja
                </button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalTolakUndangan" tabindex="-1" aria-labelledby="modalTolakUndanganLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title mt-0" id="modalTolakUndanganLabel">Tolak Undangan</h5>
                <button type="button" class="btn btn-close" data-bs-dismiss="modal" aria-label="close"></button>
            </div>
            <form action="{{ $tolakUndanganUrl }}" method="post" id="formTolakUndangan">
                @csrf
                <div class="modal-body">
                    <div class="mb-0">
                        <label for="alasan_penolakan" class="form-label">Alasan Menolak Bergabung <span class="text-danger">*</span></label>
                        <textarea name="alasan_penolakan" id="alasan_penolakan" class="form-control" rows="4"
                            placeholder="Tuliskan alasan menolak bergabung..." required></textarea>
                        <i class="small text-muted">Jelaskan alasan menolak (minimal 10 karakter).</i>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary waves-effect" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-danger waves-effect waves-light" id="btnKirimTolakUndangan">
                        Tolak Undangan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
