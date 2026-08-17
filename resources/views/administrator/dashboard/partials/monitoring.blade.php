<style>
    .dashboard-stat-card {
        position: relative;
        overflow: hidden;
    }

    .dashboard-stat-card .card-icon {
        position: absolute;
        top: 0;
        right: -2%;
        font-size: 5rem;
        opacity: 0.25;
        transform: rotate(25deg);
        pointer-events: none;
    }

    .dashboard-white-card {
        background: #fff;
        border: 1px solid #e9ecef;
        border-left: 3px solid #224DAE;
    }

    .dashboard-blue-card {
        border-left: 3px solid #224DAE;
        background: linear-gradient(to right, #3789f5, #222faa);
        color: #fff;
    }

    /*
     * Kartu biru: 2 baris, mengisi penuh lebar (responsive).
     */
    .dashboard-blue-wrap {
        display: flex;
        flex-wrap: wrap;
        gap: 0.75rem;
        margin-bottom: 1rem;
    }

    .dashboard-blue-wrap .dashboard-blue-item {
        flex: 0 0 auto;
        min-width: 0;
    }

    .dashboard-blue-wrap .dashboard-blue-item .card {
        height: 100%;
        margin-bottom: 0;
    }

    /* Super Admin (6 kartu): 2 baris x 3, penuh lebar */
    .dashboard-blue-wrap.is-super-admin .dashboard-blue-item {
        width: calc((100% - (2 * 0.75rem)) / 3);
    }

    /* Koordinator Magang (10 kartu): 2 baris x 5, penuh lebar */
    .dashboard-blue-wrap.is-koordinator .dashboard-blue-item {
        width: calc((100% - (4 * 0.75rem)) / 5);
    }

    .dashboard-blue-wrap .dashboard-blue-break {
        flex: 0 0 100%;
        width: 100%;
        height: 0;
    }

    @media (max-width: 991.98px) {
        .dashboard-blue-wrap.is-super-admin .dashboard-blue-item,
        .dashboard-blue-wrap.is-koordinator .dashboard-blue-item {
            width: calc((100% - 0.75rem) / 2);
        }

        .dashboard-blue-wrap .dashboard-blue-break {
            display: none;
        }
    }

    @media (max-width: 575.98px) {
        .dashboard-blue-wrap.is-super-admin .dashboard-blue-item,
        .dashboard-blue-wrap.is-koordinator .dashboard-blue-item {
            width: 100%;
        }
    }

    .dashboard-chart-header {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: flex-start;
        gap: 0.75rem;
        margin-bottom: 1rem;
    }

    .dashboard-chart-header .form-select,
    .dashboard-chart-header .form-control {
        min-width: 180px;
        max-width: 240px;
    }
</style>

@if (! empty($dashboardScopeLabel))
    <div class="alert alert-info mb-3" role="alert">
        Scope data: <strong>{{ $dashboardScopeLabel }}</strong>
    </div>
@endif

@php
    $isSuperAdmin = ($dashboardRole ?? '') === 'Super_Admin';
    $isKoordinatorMagang = ($dashboardRole ?? '') === 'Koordinator_Magang';
    $isLegacyMonitoring = ! $isSuperAdmin && ! $isKoordinatorMagang;
@endphp

@if ($isLegacyMonitoring)
{{-- Layout lama untuk Koordinator Prodi / Jurusan --}}
<div class="row">
    <div class="col-md-3 col-sm-6 col-12">
        <div class="card shadow-sm dashboard-stat-card dashboard-white-card">
            <div class="card-icon text-primary"><i class="fa fa-user"></i></div>
            <div class="card-body">
                <h3 class="mb-2">{{ $dosenCount ?? 0 }}</h3>
                <p class="mb-0">Total Dosen</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6 col-12">
        <div class="card shadow-sm dashboard-stat-card dashboard-white-card">
            <div class="card-icon text-primary"><i class="fa fa-users"></i></div>
            <div class="card-body">
                <h3 class="mb-2">{{ $mhsCount ?? 0 }}</h3>
                <p class="mb-0">Total Mahasiswa</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6 col-12">
        <div class="card shadow-sm dashboard-stat-card dashboard-white-card">
            <div class="card-icon text-primary"><i class="fa fa-building"></i></div>
            <div class="card-body">
                <h3 class="mb-2">{{ $perusahaanCount ?? 0 }}</h3>
                <p class="mb-0">Total Perusahaan</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6 col-12">
        <div class="card shadow-sm dashboard-stat-card dashboard-white-card">
            <div class="card-icon text-primary"><i class="fa fa-layer-group"></i></div>
            <div class="card-body">
                <h3 class="mb-2">{{ $kelompokAktifCount ?? 0 }}</h3>
                <p class="mb-0">Total Kelompok Aktif</p>
            </div>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-4 col-sm-6 col-12">
        <div class="card shadow-sm dashboard-stat-card dashboard-blue-card text-white">
            <div class="card-icon"><i class="bx bx-user-check"></i></div>
            <div class="card-body">
                <h3 class="mb-2">{{ $mhsSudahMendaftarCount ?? 0 }}</h3>
                <p class="mb-0">Mahasiswa Sudah Mendaftar</p>
            </div>
        </div>
    </div>
    <div class="col-md-4 col-sm-6 col-12">
        <div class="card shadow-sm dashboard-stat-card dashboard-blue-card text-white">
            <div class="card-icon"><i class="bx bx-user-pin"></i></div>
            <div class="card-body">
                <h3 class="mb-2">{{ $mhsBelumMendaftarCount ?? 0 }}</h3>
                <p class="mb-0">Mahasiswa Belum Mendaftar</p>
            </div>
        </div>
    </div>
    <div class="col-md-4 col-sm-6 col-12">
        <div class="card shadow-sm dashboard-stat-card dashboard-blue-card text-white">
            <div class="card-icon"><i class="mdi mdi-account-clock"></i></div>
            <div class="card-body">
                <h3 class="mb-2">{{ $mhsMenungguPersetujuanCount ?? 0 }}</h3>
                <p class="mb-0">Menunggu Persetujuan</p>
            </div>
        </div>
    </div>
</div>
@else
{{-- Kartu putih Super Admin / Koordinator Magang --}}
<div class="row">
    <div class="col-xl col-md-4 col-sm-6 col-12">
        <div class="card shadow-sm dashboard-stat-card dashboard-white-card">
            <div class="card-icon text-primary"><i class="bx bx-calendar"></i></div>
            <div class="card-body">
                <h5 class="mb-1 text-primary">{{ $selectedPeriodeLabel ?? ($periodeLabel ?? '-') }}</h5>
                <p class="mb-0 small text-muted">Periode Magang</p>
            </div>
        </div>
    </div>

    @if ($isSuperAdmin)
        <div class="col-xl col-md-4 col-sm-6 col-12">
            <div class="card shadow-sm dashboard-stat-card dashboard-white-card">
                <div class="card-icon text-primary"><i class="bx bx-buildings"></i></div>
                <div class="card-body">
                    <h3 class="mb-2">{{ $jurusanCount ?? 0 }}</h3>
                    <p class="mb-0">Total Jurusan</p>
                </div>
            </div>
        </div>
    @endif

    <div class="col-xl col-md-4 col-sm-6 col-12">
        <div class="card shadow-sm dashboard-stat-card dashboard-white-card">
            <div class="card-icon text-primary"><i class="bx bx-book-open"></i></div>
            <div class="card-body">
                <h3 class="mb-2">{{ $prodiCount ?? 0 }}</h3>
                <p class="mb-0">Total Program Studi</p>
            </div>
        </div>
    </div>

    <div class="col-xl col-md-4 col-sm-6 col-12">
        <div class="card shadow-sm dashboard-stat-card dashboard-white-card">
            <div class="card-icon text-primary"><i class="fa fa-user"></i></div>
            <div class="card-body">
                <h3 class="mb-2">{{ $dosenCount ?? 0 }}</h3>
                <p class="mb-0">Total Dosen</p>
            </div>
        </div>
    </div>

    <div class="col-xl col-md-4 col-sm-6 col-12">
        <div class="card shadow-sm dashboard-stat-card dashboard-white-card">
            <div class="card-icon text-primary"><i class="fa fa-users"></i></div>
            <div class="card-body">
                <h3 class="mb-2">{{ $mhsCount ?? 0 }}</h3>
                <p class="mb-0">Total Mahasiswa</p>
            </div>
        </div>
    </div>

    @if ($isKoordinatorMagang)
        <div class="col-xl col-md-4 col-sm-6 col-12">
            <div class="card shadow-sm dashboard-stat-card dashboard-white-card">
                <div class="card-icon text-primary"><i class="fa fa-layer-group"></i></div>
                <div class="card-body">
                    <h3 class="mb-2">{{ $kelompokAktifCount ?? 0 }}</h3>
                    <p class="mb-0">Total Kelompok Aktif</p>
                </div>
            </div>
        </div>
    @endif
</div>

{{-- Kartu biru: ukuran tetap, disusun 2 baris --}}
<div class="dashboard-blue-wrap {{ $isKoordinatorMagang ? 'is-koordinator' : 'is-super-admin' }}">
    <div class="dashboard-blue-item">
        <div class="card shadow-sm dashboard-stat-card dashboard-blue-card text-white">
            <div class="card-icon"><i class="bx bx-user-pin"></i></div>
            <div class="card-body">
                <h3 class="mb-2">{{ $mhsBelumMendaftarCount ?? 0 }}</h3>
                <p class="mb-0">Mahasiswa Belum Mendaftar</p>
            </div>
        </div>
    </div>
    <div class="dashboard-blue-item">
        <div class="card shadow-sm dashboard-stat-card dashboard-blue-card text-white">
            <div class="card-icon"><i class="bx bx-user-check"></i></div>
            <div class="card-body">
                <h3 class="mb-2">{{ $mhsSudahMendaftarCount ?? 0 }}</h3>
                <p class="mb-0">Mahasiswa Sudah Mendaftar</p>
            </div>
        </div>
    </div>

    @if ($isSuperAdmin)
        <div class="dashboard-blue-item">
            <div class="card shadow-sm dashboard-stat-card dashboard-blue-card text-white">
                <div class="card-icon"><i class="bx bx-badge-check"></i></div>
                <div class="card-body">
                    <h3 class="mb-2">{{ $mhsSelesaiMendaftarCount ?? 0 }}</h3>
                    <p class="mb-0">Selesai Mendaftar</p>
                </div>
            </div>
        </div>
        <div class="dashboard-blue-break" aria-hidden="true"></div>
        <div class="dashboard-blue-item">
            <div class="card shadow-sm dashboard-stat-card dashboard-blue-card text-white">
                <div class="card-icon"><i class="bx bx-briefcase"></i></div>
                <div class="card-body">
                    <h3 class="mb-2">{{ $mhsMagangCount ?? 0 }}</h3>
                    <p class="mb-0">Mahasiswa Magang</p>
                </div>
            </div>
        </div>
        <div class="dashboard-blue-item">
            <div class="card shadow-sm dashboard-stat-card dashboard-blue-card text-white">
                <div class="card-icon"><i class="bx bx-file"></i></div>
                <div class="card-body">
                    <h3 class="mb-2">{{ $mhsSelesaiPemberkasanAkhirCount ?? 0 }}</h3>
                    <p class="mb-0">Selesai Pemberkasan Akhir</p>
                </div>
            </div>
        </div>
        <div class="dashboard-blue-item">
            <div class="card shadow-sm dashboard-stat-card dashboard-blue-card text-white">
                <div class="card-icon"><i class="mdi mdi-trophy-outline"></i></div>
                <div class="card-body">
                    <h3 class="mb-2">{{ $mhsSelesaiMagangCount ?? 0 }}</h3>
                    <p class="mb-0">Mahasiswa Selesai Magang</p>
                </div>
            </div>
        </div>
    @endif

    @if ($isKoordinatorMagang)
        <div class="dashboard-blue-item">
            <div class="card shadow-sm dashboard-stat-card dashboard-blue-card text-white">
                <div class="card-icon"><i class="mdi mdi-account-clock"></i></div>
                <div class="card-body">
                    <h3 class="mb-2">{{ $mhsMenungguPersetujuanCount ?? 0 }}</h3>
                    <p class="mb-0">Menunggu Persetujuan Pendaftaran</p>
                </div>
            </div>
        </div>
        <div class="dashboard-blue-item">
            <div class="card shadow-sm dashboard-stat-card dashboard-blue-card text-white">
                <div class="card-icon"><i class="bx bx-upload"></i></div>
                <div class="card-body">
                    <h3 class="mb-2">{{ $mhsPemberkasanTahap1Count ?? 0 }}</h3>
                    <p class="mb-0">Pengajuan Tahap 1</p>
                </div>
            </div>
        </div>
        <div class="dashboard-blue-item">
            <div class="card shadow-sm dashboard-stat-card dashboard-blue-card text-white">
                <div class="card-icon"><i class="bx bx-check-shield"></i></div>
                <div class="card-body">
                    <h3 class="mb-2">{{ $mhsPemberkasanTahap2Count ?? 0 }}</h3>
                    <p class="mb-0">Pengajuan Tahap 2</p>
                </div>
            </div>
        </div>
        <div class="dashboard-blue-break" aria-hidden="true"></div>
        <div class="dashboard-blue-item">
            <div class="card shadow-sm dashboard-stat-card dashboard-blue-card text-white">
                <div class="card-icon"><i class="bx bx-user-plus"></i></div>
                <div class="card-body">
                    <h3 class="mb-2">{{ $mhsPlottingDosenCount ?? 0 }}</h3>
                    <p class="mb-0">Plotting Dosen Pembimbing</p>
                </div>
            </div>
        </div>
        <div class="dashboard-blue-item">
            <div class="card shadow-sm dashboard-stat-card dashboard-blue-card text-white">
                <div class="card-icon"><i class="bx bx-badge-check"></i></div>
                <div class="card-body">
                    <h3 class="mb-2">{{ $mhsSelesaiPendaftaranCount ?? 0 }}</h3>
                    <p class="mb-0">Selesai Pendaftaran</p>
                </div>
            </div>
        </div>
        <div class="dashboard-blue-item">
            <div class="card shadow-sm dashboard-stat-card dashboard-blue-card text-white">
                <div class="card-icon"><i class="bx bx-briefcase"></i></div>
                <div class="card-body">
                    <h3 class="mb-2">{{ $mhsMagangCount ?? 0 }}</h3>
                    <p class="mb-0">Mahasiswa Magang</p>
                </div>
            </div>
        </div>
        <div class="dashboard-blue-item">
            <div class="card shadow-sm dashboard-stat-card dashboard-blue-card text-white">
                <div class="card-icon"><i class="bx bx-file"></i></div>
                <div class="card-body">
                    <h3 class="mb-2">{{ $mhsSelesaiPemberkasanAkhirCount ?? 0 }}</h3>
                    <p class="mb-0">Selesai Pemberkasan Akhir</p>
                </div>
            </div>
        </div>
        <div class="dashboard-blue-item">
            <div class="card shadow-sm dashboard-stat-card dashboard-blue-card text-white">
                <div class="card-icon"><i class="mdi mdi-trophy-outline"></i></div>
                <div class="card-body">
                    <h3 class="mb-2">{{ $mhsSelesaiMagangCount ?? 0 }}</h3>
                    <p class="mb-0">Mahasiswa Selesai Magang</p>
                </div>
            </div>
        </div>
    @endif
</div>
@endif

{{-- Filter Periode Global Grafik --}}
<div class="row mb-3">
    <div class="col-12">
        <div class="card shadow-sm border-0" style="background: #f8f9fa; border-left: 4px solid #224DAE !important;">
            <div class="card-body py-2 d-flex align-items-center justify-content-between flex-wrap gap-2">
                <div>
                    <h6 class="fw-bold mb-0 text-dark">Visualisasi Analitik Magang</h6>
                    <p class="text-muted small mb-0">Filter seluruh grafik di bawah berdasarkan periode terpilih</p>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <label for="dashboardPeriodeFilter" class="mb-0 text-dark small fw-semibold" style="white-space: nowrap;">Periode:</label>
                    <select id="dashboardPeriodeFilter" class="form-control form-select form-select-sm" style="min-width: 200px;">
                        @foreach ($periodeOptions ?? [] as $opt)
                            <option value="{{ $opt['key'] }}" @selected(($selectedPeriodeKey ?? '') === $opt['key'])>
                                {{ $opt['label'] }}{{ ! empty($opt['is_active']) ? ' (Aktif)' : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8 col-sm-12 col-12">
        <div class="card shadow-sm mb-3" style="height: calc(100% - 1.5rem)">
            <div class="card-body">
                <div class="dashboard-chart-header">
                    <div>
                        <h6 class="fw-bold mb-1">Statistik Pendaftaran Magang</h6>
                        <p class="text-muted small mb-0">Jumlah mahasiswa pendaftar per program studi pada periode terpilih</p>
                    </div>
                </div>
                <div id="registrationGraph" style="height: 350px"></div>
            </div>
        </div>
    </div>
    <div class="col-md-4 col-sm-12 col-12">
        <div class="card shadow-sm mb-3" style="height: calc(100% - 1.5rem)">
            <div class="card-body">
                <div class="dashboard-chart-header">
                    <div>
                        <h6 class="fw-bold mb-1">Statistik Mahasiswa</h6>
                        <p class="text-muted small mb-0">Sebaran mahasiswa per program studi</p>
                    </div>
                </div>
                <div id="studentGraph" style="height: 350px"></div>
            </div>
        </div>
    </div>
</div>

{{-- ═══ Grafik Analitik Pelaksanaan Magang ═══ --}}

<div class="row">
    <div class="col-md-8 col-sm-12 col-12">
        <div class="card shadow-sm mb-3" style="height: calc(100% - 1.5rem)">
            <div class="card-body">
                <div class="dashboard-chart-header">
                    <div>
                        <h6 class="fw-bold mb-1">Progres Ujian & Revisi</h6>
                        <p class="text-muted small mb-0">Status ujian Magang per program studi</p>
                    </div>
                </div>
                <div id="examProgressGraph" style="height: 300px"></div>
                <div id="examSummaryBadges" class="d-flex flex-wrap gap-2 mt-2" style="display:none !important;"></div>
            </div>
        </div>
    </div>
    <div class="col-md-4 col-sm-12 col-12">
        <div class="card shadow-sm mb-3" style="height: calc(100% - 1.5rem)">
            <div class="card-body">
                <div class="dashboard-chart-header">
                    <div>
                        <h6 class="fw-bold mb-1">Capaian Visitasi</h6>
                        <p class="text-muted small mb-0">Progres kunjungan dosen ke lokasi magang</p>
                    </div>
                </div>
                <div id="visitasiGraph" style="height: 280px"></div>
                <div id="visitasiSummary" class="text-center mt-2" style="display:none;">
                    <span class="badge bg-soft-success text-success px-3 py-2 fs-6" id="visitasiPersen">0%</span>
                    <p class="text-muted small mt-1 mb-0" id="visitasiLabel">0 dari 0 kelompok</p>
                </div>
            </div>
        </div>
    </div>
</div>
