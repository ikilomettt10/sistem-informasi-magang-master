@extends('administrator.layout.main')

@section('content')
<div class="row">
    <div class="col-md-12 col-sm-12 col-g-12">
        <div class="card">
            <div class="card-body">
                @include('administrator.layout.partials.flash-alerts')
                <div class="d-flex flex-column flex-md-row justify-content-between mb-2">
                    <div>
                        <h4 class="card-title mb-1">Data Laporan Kerja Harian </h4>
                        <p class="card-title-desc mb-0">
                            Daftar seluruh laporan kerja harian mahasiswa dengan pembimbing lapangan.
                        </p>
                    </div>

                    {{-- Kanan: filter + export --}}
                    <div class="d-flex gap-2 flex-column flex-md-row align-items-md-center">
                        <form action="{{ route('apps.logbook') }}" method="GET" class="d-flex gap-2 flex-column flex-md-row">

                            {{-- Filter Periode: hanya untuk Super_Admin & Koordinator_Magang --}}
                            @if(in_array(activeRole(), ['Super_Admin', 'Koordinator_Magang']) && isset($filterPeriode) && $filterPeriode->isNotEmpty())
                                <select name="periode" class="form-select form-select-sm" onchange="this.form.submit()">
                                    @foreach ($filterPeriode as $p)
                                        <option value="{{ $p->id }}" {{ $selectedPeriode == $p->id ? 'selected' : '' }}>
                                            {{ $p->label }}{{ $p->is_active ? ' (Aktif)' : '' }}
                                        </option>
                                    @endforeach
                                </select>
                            @endif

                            {{-- Filter Program Studi --}}
                            <select name="prodi" class="form-select form-select-sm" onchange="this.form.submit()">
                                <option value="" {{ !request('prodi') ? 'selected' : '' }}>Semua Program Studi</option>
                                @foreach ($filterProdi as $p)
                                <option value="{{ $p->id }}" {{ request('prodi') == $p->id ? 'selected' : '' }}>
                                    {{ $p->display }}
                                </option>
                                @endforeach
                            </select>

                        </form>

                        @if (in_array(activeRole(), ['Koordinator_Magang', 'Super_Admin']))
                        <button type="button" class="btn btn-primary btn-sm"
                            data-bs-toggle="modal" data-bs-target="#modalExportExcel">
                            <i class="bx bx-spreadsheet me-1"></i> Export Excel
                        </button>
                        @endif
                    </div>
                </div>
                <hr>

                <div class="table-responsive">
                    <table class="table table-striped" id="datatable"
                        data-empty-table="Belum ada mahasiswa dengan logbook.">
                        <thead>
                            <tr>
                                <th width="5%">No</th>
                                <th style="white-space: nowrap;">NIM</th>
                                <th style="white-space: nowrap;">Nama</th>
                                <th style="white-space: nowrap;">Program Studi</th>
                                <th style="white-space: nowrap;">Total Logbook</th>
                                <th width="10%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($mahasiswas as $mhs)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $mhs->nim }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div>
                                            <p class="m-0 mb-0 fw-semibold text-dark">{{ ucfirst($mhs->nama_mhs) }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $mhs->programStudi->nama ?? '-' }}</td>
                                <td>
                                    @if($mhs->logbooks_count > 0)
                                    <span class="badge bg-info">{{ $mhs->logbooks_disetujui_count }}/{{ $mhs->logbooks_count }}</span>
                                    @else
                                    <span class="badge bg-secondary">0/0</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('apps.logbook.mahasiswa', $mhs->id) }}"
                                        class="btn btn-outline-info btn-sm mx-1 my-1" title="Lihat Logbook">
                                        <i class="bx bx-show"></i> Detail
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@if (in_array(activeRole(), ['Koordinator_Magang', 'Super_Admin']))
{{-- Modal Export Excel --}}
<div class="modal fade" id="modalExportExcel" tabindex="-1" aria-labelledby="modalExportExcelLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalExportExcelLabel">
                    <i class="mdi mdi-microsoft-excel text-success me-1"></i> Export Data Logbook
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('apps.logbook.export-excel') }}" method="GET" target="_blank" id="formExportLogbook">
                <div class="modal-body">
                    <p class="text-muted mb-3">Filter data yang akan diexport. Kosongkan semua filter untuk mengexport seluruh data mahasiswa.</p>

                    {{-- Filter 1: Program Studi --}}
                    <div class="mb-3">
                        <label for="filter_prodi" class="form-label fw-semibold">Program Studi</label>
                        <select name="id_program_studi" id="filter_prodi" class="form-select">
                            <option value="">-- Semua Program Studi --</option>
                            @foreach ($filterProdi as $prodi)
                            <option value="{{ $prodi->id }}">{{ $prodi->nama }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Filter 2: Dosen Pembimbing (di-cascade dari Prodi) --}}
                    <div class="mb-3">
                        <label for="filter_dosen" class="form-label fw-semibold">
                            Dosen Pembimbing
                            <small class="text-muted fw-normal" id="label_dosen_hint"></small>
                        </label>
                        <select name="id_dosen" id="filter_dosen" class="form-select">
                            <option value="">-- Semua Dosen --</option>
                            @foreach ($filterDosen as $dosen)
                            <option value="{{ $dosen->id }}">{{ $dosen->nama_dosen }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Filter 3: Kelompok Magang (di-cascade dari Prodi + Dosen) --}}
                    <div class="mb-3">
                        <label for="filter_kelompok" class="form-label fw-semibold">
                            Kelompok Magang
                            <small class="text-muted fw-normal" id="label_kelompok_hint"></small>
                        </label>
                        <select name="id_kelompok_magang" id="filter_kelompok" class="form-select">
                            <option value="">-- Semua Kelompok --</option>
                            @foreach ($filterKelompok as $kelompok)
                            <option value="{{ $kelompok->id }}">{{ $kelompok->nama_kelompok }}</option>
                            @endforeach
                        </select>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success" data-no-global-submit id="btnDownloadLogbook">
                        <i class="mdi mdi-download me-1"></i> Download Excel
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- URL endpoint filter untuk JS --}}
<div id="logbook-filter-meta"
    data-url-dosen="{{ route('apps.logbook.filter.dosen') }}"
    data-url-kelompok="{{ route('apps.logbook.filter.kelompok') }}"
    style="display:none;"></div>
@endif
@endsection

@push('css')
    @include('administrator.layout.partials.assets.datatables-css')
@endpush

@push('vendor')
    @include('administrator.layout.partials.assets.datatables-js')
@endpush

