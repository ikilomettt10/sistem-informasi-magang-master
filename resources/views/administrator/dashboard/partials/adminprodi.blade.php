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

@if (! empty($dashboardScopeLabel))
    <div class="alert alert-info mb-3" role="alert">
        Scope data: <strong>{{ $dashboardScopeLabel }}</strong>
    </div>
@endif

<div class="row">
    <div class="col-md-4 col-sm-6 col-12">
        <div class="card shadow-sm dashboard-stat-card border-primary" style="border-width: 0 0 0 3px;">
            <div class="card-icon text-primary"><i class="fa fa-users"></i></div>
            <div class="card-body">
                <h3 class="mb-2">{{ $mhsCount ?? 0 }}</h3>
                <p class="mb-0">Total Mahasiswa Jurusan</p>
            </div>
        </div>
    </div>
    <div class="col-md-4 col-sm-6 col-12">
        <div class="card shadow-sm dashboard-stat-card text-white"
            style="border-left: 3px solid #224DAE; background: linear-gradient(to right, #3789f5, #222faa);">
            <div class="card-icon"><i class="bx bx-user-check"></i></div>
            <div class="card-body">
                <h3 class="mb-2">{{ $mhsSudahMendaftarCount ?? 0 }}</h3>
                <p class="mb-0">Sudah Mendaftar</p>
            </div>
        </div>
    </div>
    <div class="col-md-4 col-sm-6 col-12">
        <div class="card shadow-sm dashboard-stat-card text-white"
            style="border-left: 3px solid #224DAE; background: linear-gradient(to right, #3789f5, #222faa);">
            <div class="card-icon"><i class="bx bx-user-pin"></i></div>
            <div class="card-body">
                <h3 class="mb-2">{{ $mhsBelumMendaftarCount ?? 0 }}</h3>
                <p class="mb-0">Belum Mendaftar</p>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-4 col-sm-6 col-12">
        <div class="card shadow-sm dashboard-stat-card text-white"
            style="border-left: 3px solid #224DAE; background: linear-gradient(to right, #3789f5, #222faa);">
            <div class="card-icon"><i class="bx bx-error"></i></div>
            <div class="card-body">
                <h3 class="mb-2">{{ $persyaratanBelumCount ?? 0 }}</h3>
                <p class="mb-0">Belum Memenuhi Persyaratan</p>
            </div>
        </div>
    </div>
    <div class="col-md-4 col-sm-6 col-12">
        <div class="card shadow-sm dashboard-stat-card text-white"
            style="border-left: 3px solid #224DAE; background: linear-gradient(to right, #3789f5, #222faa);">
            <div class="card-icon"><i class="bx bx-check"></i></div>
            <div class="card-body">
                <h3 class="mb-2">{{ $persyaratanPendaftaranCount ?? 0 }}</h3>
                <p class="mb-0">Memenuhi Persyaratan Pendaftaran</p>
            </div>
        </div>
    </div>
    <div class="col-md-4 col-sm-6 col-12">
        <div class="card shadow-sm dashboard-stat-card text-white"
            style="border-left: 3px solid #224DAE; background: linear-gradient(to right, #3789f5, #222faa);">
            <div class="card-icon"><i class="bx bx-badge-check"></i></div>
            <div class="card-body">
                <h3 class="mb-2">{{ $persyaratanLengkapCount ?? 0 }}</h3>
                <p class="mb-0">Semua Persyaratan Terpenuhi</p>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6 col-sm-6 col-12">
        <div class="card shadow-sm dashboard-stat-card text-white"
            style="border-left: 3px solid #224DAE; background: linear-gradient(to right, #3789f5, #222faa);">
            <div class="card-icon"><i class="bx bx-time"></i></div>
            <div class="card-body">
                <h3 class="mb-2">{{ $suratMenungguCount ?? 0 }}</h3>
                <p class="mb-0">Surat Izin Prodi Menunggu</p>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-sm-6 col-12">
        <div class="card shadow-sm dashboard-stat-card text-white"
            style="border-left: 3px solid #224DAE; background: linear-gradient(to right, #3789f5, #222faa);">
            <div class="card-icon"><i class="bx bx-file"></i></div>
            <div class="card-body">
                <h3 class="mb-2">{{ $suratTerbitCount ?? 0 }}</h3>
                <p class="mb-0">Surat Izin Prodi Terbit</p>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8 col-sm-12 col-12">
        <div class="card shadow-sm mb-3" style="height: calc(100% - 1.5rem)">
            <div class="card-body">
                <h6 class="fw-bold">Statistik Pendaftaran Magang</h6>
                <p class="text-muted small mb-3">Jumlah mahasiswa yang sudah mendaftar per periode</p>
                <div id="registrationGraph" style="height: 350px"></div>
            </div>
        </div>
    </div>
    <div class="col-md-4 col-sm-12 col-12">
        <div class="card shadow-sm mb-3" style="height: calc(100% - 1.5rem)">
            <div class="card-body">
                <h6 class="fw-bold">Statistik Mahasiswa</h6>
                <p class="text-muted small mb-3">Sebaran mahasiswa prodi</p>
                <div id="studentGraph" style="height: 350px"></div>
            </div>
        </div>
    </div>
</div>
