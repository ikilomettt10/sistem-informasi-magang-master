@php
    $profileLengkap = isProfileMahasiswaComplete();
    $pipeline = $pipelineStatus ?? [
        'label' => 'Belum Daftar',
        'color' => 'secondary',
        'icon' => 'mdi mdi-alert-circle-outline',
    ];
    $dokumen = $dokumenProgress ?? [
        'label' => 'Belum tersedia',
        'color' => 'secondary',
        'percent' => 0,
    ];
    $logbook = $logbookCard ?? [
        'label' => 'Belum ada data',
        'color' => 'secondary',
    ];
    $pendaftaranSaya = $pendaftaranSaya ?? null;
    $jadwal = $jadwal ?? [];
@endphp

@if (! $profileLengkap)
    @php
        $mhsProfile = getInfoLogin()->userable;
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
                        Satu langkah lagi sebelum dapat mendaftar Magang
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
                    <p class="text-muted small text-center mt-3 mb-0">
                        Tombol <span class="fw-semibold">Daftar Magang</span> akan aktif setelah profile Anda lengkap.
                    </p>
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

    <div class="d-none" data-auto-show-modal="#modalLengkapiProfile"></div>
@endif

{{-- Status cards --}}
<div class="row">
    <div class="col-md-4 col-sm-6 col-12">
        <div class="card shadow-sm mb-4" style="border-left: 3px solid var(--bs-{{ $pipeline['color'] }})">
            <div class="card-body p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="avatar-sm">
                        <span
                            class="avatar-title bg-soft-{{ $pipeline['color'] }} text-{{ $pipeline['color'] }} rounded-circle font-size-20">
                            <i class="{{ $pipeline['icon'] }}"></i>
                        </span>
                    </div>
                    <div>
                        <span class="text-muted">Status</span>
                        <h5 class="m-0 mt-1 fw-bold text-{{ $pipeline['color'] }}">{{ $pipeline['label'] }}</h5>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4 col-sm-6 col-12">
        <div class="card shadow-sm mb-4" style="border-left: 3px solid var(--bs-{{ $dokumen['color'] }})">
            <div class="card-body p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="avatar-sm">
                        <span
                            class="avatar-title bg-soft-{{ $dokumen['color'] }} text-{{ $dokumen['color'] }} rounded-circle font-size-20">
                            <i class="mdi mdi-file-document-outline"></i>
                        </span>
                    </div>
                    <div class="flex-grow-1">
                        <span class="text-muted">Progress</span>
                        <h5 class="m-0 mt-1 fw-bold text-{{ $dokumen['color'] }}">{{ $dokumen['label'] }}</h5>
                        @if (($dokumen['total'] ?? 0) > 0 && ($dokumen['percent'] ?? 0) < 100)
                            <div class="progress progress-sm mt-2" style="height: 6px;">
                                <div class="progress-bar bg-{{ $dokumen['color'] }}" role="progressbar"
                                    style="width: {{ $dokumen['percent'] }}%"
                                    aria-valuenow="{{ $dokumen['percent'] }}" aria-valuemin="0" aria-valuemax="100">
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4 col-sm-6 col-12">
        <div class="card shadow-sm mb-4" style="border-left: 3px solid var(--bs-{{ $logbook['color'] }})">
            <div class="card-body p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="avatar-sm">
                        <span
                            class="avatar-title bg-soft-{{ $logbook['color'] }} text-{{ $logbook['color'] }} rounded-circle font-size-20">
                            <i class="mdi mdi-notebook-outline"></i>
                        </span>
                    </div>
                    <div>
                        <span class="text-muted">Logbook / Magang</span>
                        <h5 class="m-0 mt-1 fw-bold text-{{ $logbook['color'] }}">{{ $logbook['label'] }}</h5>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Jadwal ujian + Pendaftaran Saya --}}
<div class="row">
    <div class="col-lg-7 col-md-12">
        <div class="card shadow-sm mb-4" style="height: calc(100% - 1.5rem)">
            <div class="card-body">
                <h6 class="fw-bold m-0">Jadwal Ujian</h6>
                <hr>
                @forelse ($jadwal as $item)
                    <div class="card border-1 shadow-sm {{ $loop->last ? 'mb-0' : 'mb-3' }}"
                        style="border-radius: 10px; background-color: #E6F0FA;">
                        <div class="card-body d-flex align-items-center">
                            <div class="me-3">
                                <div class="rounded-circle d-flex align-items-center justify-content-center"
                                    style="width: 50px; height: 50px; background-color: #224DAE;">
                                    <i class="bx bx-calendar" style="color: white; font-size: 24px;"></i>
                                </div>
                            </div>
                            <div>
                                <h6 class="mb-1 fw-bold" style="color: #224DAE">{{ $item['type'] }}</h6>
                                <p class="mb-0 text-dark" style="font-size: 14px;">
                                    <strong>Hari:</strong> {{ $item['hari'] }}<br>
                                    <strong>Tanggal:</strong> {{ $item['tanggal'] }}<br>
                                    <strong>Jam:</strong> {{ $item['jam'] }} WIB<br>
                                    <strong>Tempat:</strong> {{ $item['ruangan'] }}
                                </p>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-4">
                        <span
                            class="rounded-circle d-inline-flex align-items-center justify-content-center bg-light text-muted mb-3"
                            style="width: 56px; height: 56px;">
                            <i class="bx bx-calendar font-size-24"></i>
                        </span>
                        <p class="text-muted mb-0">Belum ada jadwal ujian Magang.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <div class="col-lg-5 col-md-12">
        <div class="card shadow-sm mb-4" style="height: calc(100% - 1.5rem)">
            <div class="card-body">
                <h6 class="fw-bold m-0">Pendaftaran Saya</h6>
                <hr>
                @if ($pendaftaranSaya)
                    <div class="mb-3">
                        <div class="small text-muted">Perusahaan</div>
                        <div class="fw-semibold">{{ $pendaftaranSaya['perusahaan'] }}</div>
                    </div>
                    <div class="mb-3">
                        <div class="small text-muted">Kelompok</div>
                        <div class="fw-semibold">{{ $pendaftaranSaya['kelompok'] }}
                            <span class="text-muted">({{ $pendaftaranSaya['anggota'] }} anggota)</span>
                        </div>
                    </div>
                    @if ($pendaftaranSaya['dosen'])
                        <div class="mb-3">
                            <div class="small text-muted">Dosen Pembimbing</div>
                            <div class="fw-semibold">{{ $pendaftaranSaya['dosen'] }}</div>
                        </div>
                    @endif
                    @if ($pendaftaranSaya['mulai'] || $pendaftaranSaya['akhir'])
                        <div class="mb-3">
                            <div class="small text-muted">Rentang Magang</div>
                            <div class="fw-semibold">
                                {{ $pendaftaranSaya['mulai'] ?? '-' }} — {{ $pendaftaranSaya['akhir'] ?? '-' }}
                            </div>
                        </div>
                    @endif
                    <div class="mb-3">
                        <div class="small text-muted">Progress</div>
                        <div class="fw-semibold">{{ $pendaftaranSaya['dokumen_label'] }}</div>
                    </div>
                    <a href="{{ $pendaftaranSaya['detail_url'] }}" class="btn btn-primary btn-sm w-100">
                        Buka Detail Pendaftaran
                    </a>
                @else
                    <p class="text-muted small mb-3">Anda belum terdaftar di perusahaan manapun.</p>
                    <a href="{{ route('apps.daftar-perusahaan') }}" class="btn btn-primary btn-sm w-100">
                        Pilih Perusahaan
                    </a>
                @endif
            </div>
        </div>
    </div>
</div>
