@if(in_array(activeRole(), ['Koordinator_Magang', 'Super_Admin']))
    <div class="d-flex flex-column flex-md-row justify-content-between mb-2">
                        <div>
                            <h4 class="card-title mb-1">Data Visitasi</h4>
                            <p class="card-title-desc mb-0">
                                Kelola penugasan visitasi dosen ke perusahaan tempat mahasiswa magang.
                            </p>
                        </div>

                        {{-- Kanan: filter + export --}}
                        <div class="d-flex gap-2 flex-column flex-md-row align-items-md-center">

                            {{-- Filter Periode --}}
                            @if(isset($filterPeriode) && $filterPeriode->isNotEmpty())
                                <form method="GET" action="{{ route('apps.visitasi') }}" class="d-flex">
                                    <select name="periode" class="form-select form-select-sm" onchange="this.form.submit()">
                                        @foreach($filterPeriode as $p)
                                            <option value="{{ $p->id }}" {{ $selectedPeriode == $p->id ? 'selected' : '' }}>
                                                {{ $p->label }}{{ $p->is_active ? ' (Aktif)' : '' }}
                                            </option>
                                        @endforeach
                                    </select>
                                </form>
                            @endif

                            <button onclick="tugaskanVisitasi()" class="btn btn-primary btn-sm">
                                <i class="bx bx-plus"></i> Tugaskan Visitasi
                            </button>
                            <button type="button" class="btn btn-success btn-sm"
                                data-bs-toggle="modal" data-bs-target="#modalExportExcelVisitasi">
                                <i class="bx bx-spreadsheet me-1"></i> Export Excel
                            </button>
                        </div>
                    </div>
                    <hr>
@else
    {{-- Koordinator Jurusan/Prodi: hanya tampil header dan filter periode --}}
    <div class="d-flex flex-column flex-md-row justify-content-between mb-2">
        <div>
            <h4 class="card-title mb-1">Data Visitasi</h4>
            <p class="card-title-desc mb-0">
                Daftar visitasi dosen ke perusahaan tempat mahasiswa magang.
            </p>
        </div>
        @if(isset($filterPeriode) && $filterPeriode->isNotEmpty())
            <form method="GET" action="{{ route('apps.visitasi') }}" class="d-flex align-items-center">
                <select name="periode" class="form-select form-select-sm" onchange="this.form.submit()">
                    @foreach($filterPeriode as $p)
                        <option value="{{ $p->id }}" {{ $selectedPeriode == $p->id ? 'selected' : '' }}>
                            {{ $p->label }}{{ $p->is_active ? ' (Aktif)' : '' }}
                        </option>
                    @endforeach
                </select>
            </form>
        @endif
    </div>
    <hr>
@endif

@include('administrator.layout.partials.flash-alerts')

{{-- Nav Tabs --}}
<ul class="nav nav-tabs nav-tabs-custom mb-3" role="tablist">
    <li class="nav-item">
        <a class="nav-link active" data-bs-toggle="tab" href="#tab-dosen" role="tab">
            <i class="bx bx-user me-1"></i> Daftar Dosen
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" data-bs-toggle="tab" href="#tab-antrian" role="tab">
            <i class="bx bx-bell me-1"></i>
            Antrian Publish
            @if ($antrianPublish->count() > 0)
                <span class="badge bg-danger rounded-pill ms-1">{{ $antrianPublish->count() }}</span>
            @endif
        </a>
    </li>
</ul>

<div class="tab-content">
    {{-- Tab Daftar Dosen --}}
    <div class="tab-pane fade show active" id="tab-dosen" role="tabpanel">
        <div class="table-responsive">
            <table class="table table-striped" id="datatable"
                data-empty-table="Belum ada data dosen.">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th width="35%">Nama Dosen</th>
                        <th width="12%">Jumlah Lokasi</th>
                        <th width="13%">Belum Publish</th>
                        <th width="20%">Progress</th>
                        <th width="15%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($dosens as $index => $dosen)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                <p class="m-0 mb-0 fw-semibold text-dark">{{ $dosen->nama_dosen }}</p>
                                <p class="m-0 p-0 small text-muted">NIDN: {{ $dosen->nidn ?? '-' }}</p>
                                <p class="m-0 p-0 small text-muted">NIP: {{ $dosen->nip ?? '-' }}</p>
                            </td>
                            <td>
                                <span class="fw-semibold">{{ $dosen->total_lokasi }}</span>
                            </td>
                            <td>
                                @if ($dosen->total_lokasi == 0)
                                    <span class="badge bg-secondary-subtle text-secondary rounded-pill px-2 py-1">
                                        Belum ditugaskan
                                    </span>
                                @elseif ($dosen->belum_publish_count > 0)
                                    <a href="#tab-antrian" onclick="switchToAntrian()" class="text-decoration-none">
                                        <span class="badge bg-warning text-dark rounded-pill px-2 py-1">
                                            {{ $dosen->belum_publish_count }} belum publish
                                        </span>
                                    </a>
                                @else
                                    <span class="badge bg-success-subtle text-success rounded-pill px-2 py-1">
                                        Semua terpublish
                                    </span>
                                @endif
                            </td>
                            <td>
                                <p class="m-0 mb-0 fw-semibold text-dark">
                                    {{ $dosen->selesai_count }}/{{ $dosen->total_lokasi }}
                                </p>
                                @if ($dosen->total_lokasi > 0)
                                    @php
                                        $progressWidth = round(($dosen->selesai_count / $dosen->total_lokasi) * 100, 2);
                                    @endphp
                                    <div class="progress mt-1" style="height: 6px;">
                                        <div class="progress-bar bg-success" role="progressbar"
                                            @style(['width' => $progressWidth.'%'])
                                            aria-valuenow="{{ $dosen->selesai_count }}" aria-valuemin="0"
                                            aria-valuemax="{{ $dosen->total_lokasi }}">
                                        </div>
                                    </div>
                                @endif                            </td>
                            <td>
                                <a href="{{ route('apps.visitasi.dosen', $dosen->id) }}?periode={{ $selectedPeriode ?? '' }}"
                                    class="btn btn-outline-info btn-sm" title="Lihat Detail">
                                    <i class="bx bx-show"></i> Detail
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Tab Antrian Publish --}}
    <div class="tab-pane fade" id="tab-antrian" role="tabpanel">
        @include('administrator.visitasi.partials.table_antrian_publish')
    </div>
</div>

{{-- Modal Export Excel Visitasi --}}
<div class="modal fade" id="modalExportExcelVisitasi" tabindex="-1"
    aria-labelledby="modalExportExcelVisitasiLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalExportExcelVisitasiLabel">
                    <i class="mdi mdi-microsoft-excel text-success me-1"></i> Export Data Visitasi
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('apps.visitasi.export-excel') }}" method="GET" id="formExportVisitasi">
                <div class="modal-body">
                    <p class="text-muted mb-3">Filter data yang akan diexport. Kosongkan semua filter untuk
                        mengexport seluruh data visitasi.</p>

                    {{-- Filter 1: Program Studi --}}
                    <div class="mb-3">
                        <label for="exp_prodi_visitasi" class="form-label fw-semibold">Program Studi</label>
                        <select name="id_program_studi" id="exp_prodi_visitasi" class="form-select">
                            <option value="">-- Semua Program Studi --</option>
                            @foreach ($filterProdi as $prodi)
                                <option value="{{ $prodi->id }}">{{ $prodi->nama }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Filter 2: Status (independen) --}}
                    <div class="mb-3">
                        <label for="exp_status_visitasi" class="form-label fw-semibold">Status</label>
                        <select name="status_visitasi" id="exp_status_visitasi" class="form-select">
                            <option value="">-- Semua Status --</option>
                            <option value="ditugaskan">Ditugaskan</option>
                            <option value="selesai">Selesai</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success" data-no-global-submit id="btnDownloadVisitasi">
                        <i class="mdi mdi-download me-1"></i> Download Excel
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
