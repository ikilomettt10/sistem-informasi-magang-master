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
</style>

{{-- Filter Periode Global Grafik --}}
<div class="row mb-3">
    <div class="col-12">
        <div class="card shadow-sm border-0" style="background: #f8f9fa; border-left: 4px solid #224DAE !important;">
            <div class="card-body py-2 d-flex align-items-center justify-content-between flex-wrap gap-2">
                <div>
                    <h6 class="fw-bold mb-0 text-dark">Visualisasi Analitik Magang (Dosen Pembimbing)</h6>
                    <p class="text-muted small mb-0">Filter seluruh statistik dan grafik di bawah berdasarkan periode terpilih</p>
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
    <div class="col-md-3 col-sm-6 col-12">
        <div class="card shadow-sm dashboard-stat-card text-white"
            style="border-left: 3px solid #224DAE; background: linear-gradient(to right, #3789f5, #222faa);">
            <div class="card-icon"><i class="bx bxs-user-detail"></i></div>
            <div class="card-body">
                <h3 class="mb-2">{{ $bimbinganCount ?? 0 }}</h3>
                <p class="mb-0">Total Mahasiswa Bimbingan</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6 col-12">
        <div class="card shadow-sm dashboard-stat-card text-white"
            style="border-left: 3px solid #224DAE; background: linear-gradient(to right, #3789f5, #222faa);">
            <div class="card-icon"><i class="bx bx-edit-alt"></i></div>
            <div class="card-body">
                <h3 class="mb-2">{{ $kuotaTotal ?? 0 }}</h3>
                <p class="mb-0">Jumlah Kuota</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6 col-12">
        <div class="card shadow-sm dashboard-stat-card text-white"
            style="border-left: 3px solid #224DAE; background: linear-gradient(to right, #3789f5, #222faa);">
            <div class="card-icon"><i class="bx bx-user-pin"></i></div>
            <div class="card-body">
                <h3 class="mb-2">{{ $sisaKuota ?? 0 }}</h3>
                <p class="mb-0">Sisa Kuota</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6 col-12">
        <div class="card shadow-sm dashboard-stat-card text-white"
            style="border-left: 3px solid #224DAE; background: linear-gradient(to right, #3789f5, #222faa);">
            <div class="card-icon"><i class="bx bx-badge-check"></i></div>
            <div class="card-body">
                <h3 class="mb-2">{{ $mhsSelesaiPemberkasanCount ?? 0 }}</h3>
                <p class="mb-0">Selesai Pendaftaran</p>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6 col-sm-6 col-12">
        <div class="card shadow-sm dashboard-stat-card border-primary" style="border-width: 0 0 0 3px;">
            <div class="card-icon text-primary"><i class="bx bx-book"></i></div>
            <div class="card-body">
                <h3 class="mb-2">{{ $logbookDisetujuiCount ?? 0 }}/{{ $logbookCount ?? 0 }}</h3>
                <p class="mb-0">Total Logbook Mahasiswa Bimbingan (Disetujui / Total)</p>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-sm-6 col-12">
        <div class="card shadow-sm dashboard-stat-card border-primary" style="border-width: 0 0 0 3px;">
            <div class="card-icon text-primary"><i class="bx bx-user-check"></i></div>
            <div class="card-body">
                <h3 class="mb-2">{{ $pembimbinganDisetujuiCount ?? 0 }}/{{ $pembimbinganCount ?? 0 }}</h3>
                <p class="mb-0">Total Pembimbingan Mahasiswa Bimbingan (Disetujui / Total)</p>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-5 col-sm-12 col-12">
        <div class="card shadow-sm mb-3" style="height: calc(100% - 1.5rem)">
            <div class="card-body">
                <h6 class="fw-bold mb-1">Progres Ujian</h6>
                <p class="text-muted small mb-2">Status ujian mahasiswa bimbingan</p>
                <div id="dosenExamGraph" style="height: 280px"></div>
            </div>
        </div>
    </div>
    <div class="col-md-7 col-sm-12 col-12">
        <div class="card shadow-sm mb-3" style="height: calc(100% - 1.5rem)">
            <div class="card-body">
                <h6 class="fw-bold mb-1">Ringkasan Nilai Mahasiswa</h6>
                <p class="text-muted small mb-2">Nilai keseluruhan per mahasiswa bimbingan</p>
                <div id="dosenNilaiGraph" style="height: 280px"></div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6 col-sm-12 col-12">
        <div class="card shadow-sm mb-3">
            <div class="card-body">
                <h6 class="fw-bold mb-1">Capaian Visitasi Dosen</h6>
                <p class="text-muted small mb-2">Progres visitasi ke lokasi magang yang ditugaskan</p>
                <div id="dosenVisitasiGraph" style="height: 260px"></div>
                <div id="dosenVisitasiSummary" class="text-center mt-2" style="display:none;">
                    <span class="badge bg-soft-success text-success px-3 py-2 fs-6" id="dosenVisitasiPersen">0%</span>
                    <p class="text-muted small mt-1 mb-0" id="dosenVisitasiLabel">0 dari 0 kelompok</p>
                </div>
            </div>
        </div>
    </div>
</div>
