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
                    <h6 class="fw-bold mb-0 text-dark">Visualisasi Analitik Magang (Pembimbing Lapangan)</h6>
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
                <h3 class="mb-2">{{ $mhsBimbinganCount ?? 0 }}</h3>
                <p class="mb-0">Total Mahasiswa</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6 col-12">
        <div class="card shadow-sm dashboard-stat-card text-white"
            style="border-left: 3px solid #224DAE; background: linear-gradient(to right, #3789f5, #222faa);">
            <div class="card-icon"><i class="bx bx-group"></i></div>
            <div class="card-body">
                <h3 class="mb-2">{{ $kelompokCount ?? 0 }}</h3>
                <p class="mb-0">Total Kelompok</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6 col-12">
        <div class="card shadow-sm dashboard-stat-card text-white"
            style="border-left: 3px solid #224DAE; background: linear-gradient(to right, #3789f5, #222faa);">
            <div class="card-icon"><i class="bx bx-time"></i></div>
            <div class="card-body">
                <h3 class="mb-2">{{ $logbookMenungguCount ?? 0 }}</h3>
                <p class="mb-0">Logbook Menunggu Validasi</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6 col-12">
        <div class="card shadow-sm dashboard-stat-card text-white"
            style="border-left: 3px solid #224DAE; background: linear-gradient(to right, #3789f5, #222faa);">
            <div class="card-icon"><i class="bx bx-check-circle"></i></div>
            <div class="card-body">
                <h3 class="mb-2">{{ $logbookDisetujuiCount ?? 0 }}</h3>
                <p class="mb-0">Logbook Disetujui</p>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title mb-3">Mahasiswa Magang</h5>
                <div class="table-responsive">
                    <table class="table table-striped mb-0">
                        <thead>
                            <tr>
                                <th width="5%">No</th>
                                <th style="white-space: nowrap;">NIM</th>
                                <th style="white-space: nowrap;">Nama</th>
                                <th style="white-space: nowrap;">Kelompok</th>
                                <th style="white-space: nowrap;">Peran</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($mahasiswaMagangList ?? [] as $mahasiswa)
                                @php $kelompok = $mahasiswa->kelompokMagang; @endphp
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $mahasiswa->nim ?? '-' }}</td>
                                    <td>
                                        <p class="m-0 fw-semibold text-dark">{{ $mahasiswa->nama_mhs ?? '-' }}</p>
                                    </td>
                                    <td>{{ $kelompok?->nama_kelompok ?? '-' }}</td>
                                    <td>
                                        {{ $kelompok
                                            ? kelompokMagangKeanggotaanLabel((int) $mahasiswa->id, $kelompok, $mahasiswa)
                                            : '-' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">
                                        Belum ada mahasiswa magang.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mt-3">
    <div class="col-md-5 col-sm-12 col-12">
        <div class="card shadow-sm mb-3">
            <div class="card-body">
                <h6 class="fw-bold mb-1">Status Validasi Logbook</h6>
                <p class="text-muted small mb-2">Proporsi logbook disetujui vs menunggu</p>
                <div id="pemblapLogbookDonut" style="height: 260px"></div>
            </div>
        </div>
    </div>
    <div class="col-md-7 col-sm-12 col-12">
        <div class="card shadow-sm mb-3" style="height: calc(100% - 1.5rem)">
            <div class="card-body">
                <h6 class="fw-bold mb-1">Ringkasan Penilaian</h6>
                <p class="text-muted small mb-2">Rata-rata nilai pembimbing lapang per mahasiswa</p>
                <div id="pemblapNilaiGraph" style="height: 260px"></div>
            </div>
        </div>
    </div>
</div>
