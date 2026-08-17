@extends('administrator.layout.main')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    @include('administrator.layout.partials.flash-alerts')
                    <div class="d-flex flex-column flex-md-row justify-content-between mb-2">
                        <div>
                            <h4 class="card-title mb-1">Pemberkasan Kelompok</h4>
                            <p class="card-title-desc mb-0">
                                Daftar kelompok magang beserta status pemberkasan (mode lihat saja).
                            </p>
                        </div>
                        <form action="{{ route('apps.pemberkasan-monitoring') }}" method="GET"
                            class="d-flex gap-2 flex-column flex-md-row">
                            @unless ($isKoordinatorProdi ?? false)
                                <select name="program_studi" class="form-select form-select-sm" onchange="this.form.submit()">
                                    <option value="semua" {{ request('program_studi', 'semua') === 'semua' ? 'selected' : '' }}>
                                        Semua Program Studi
                                    </option>
                                    @foreach ($prodiOptions as $prodi)
                                        <option value="{{ $prodi->id }}"
                                            {{ (string) request('program_studi') === (string) $prodi->id ? 'selected' : '' }}>
                                            {{ $prodi->nama }}
                                        </option>
                                    @endforeach
                                </select>
                            @endunless
                            <select name="periode" class="form-select form-select-sm" onchange="this.form.submit()">
                                <option value="semua" {{ request('periode', 'semua') === 'semua' ? 'selected' : '' }}>
                                    Semua Periode Magang
                                </option>
                                @foreach ($periodeOptions as $periode)
                                    <option value="{{ $periode->id }}"
                                        {{ (string) request('periode') === (string) $periode->id ? 'selected' : '' }}>
                                        {{ $periode->label }}{{ $periode->jurusan?->nama ? ' - '.$periode->jurusan->nama : '' }}
                                    </option>
                                @endforeach
                            </select>
                            <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                                <option value="semua" {{ request('status', 'semua') === 'semua' ? 'selected' : '' }}>
                                    Semua Status Kelompok
                                </option>
                                <option value="pengajuan" {{ request('status') === 'pengajuan' ? 'selected' : '' }}>Pengajuan</option>
                                <option value="berjalan" {{ request('status') === 'berjalan' ? 'selected' : '' }}>Berjalan</option>
                                <option value="selesai" {{ request('status') === 'selesai' ? 'selected' : '' }}>Selesai</option>
                            </select>
                        </form>
                    </div>
                    <hr>

                    <div class="table-responsive">
                        <table class="table table-striped" id="datatable"
                            data-empty-table="Belum ada data kelompok tersedia.">
                            <thead>
                                <tr>
                                    <th width="5%">No</th>
                                    <th style="white-space: nowrap;">Nama Kelompok</th>
                                    <th style="white-space: nowrap;">Ketua Kelompok</th>
                                    <th style="white-space: nowrap;">Jumlah Mahasiswa</th>
                                    <th width="10%" style="white-space: nowrap;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($kelompokList as $kelompok)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>
                                            <p class="m-0 fw-semibold text-dark">{{ $kelompok->nama_kelompok ?? '-' }}</p>
                                            <p class="m-0 small text-muted">
                                                {{ $kelompok->perusahaan?->nama_perusahaan ?? '-' }}
                                            </p>
                                        </td>
                                        <td>{{ $kelompok->mahasiswaKetua?->nama_mhs ?? '-' }}</td>
                                        <td>{{ $kelompok->mahasiswas_count ?? $kelompok->mahasiswas->count() }}</td>
                                        <td>
                                            <a href="{{ route('apps.pemberkasan-monitoring.show', $kelompok) }}"
                                                class="btn btn-outline-info btn-sm" title="Lihat detail">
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
@endsection

@push('css')
    @include('administrator.layout.partials.assets.datatables-css')
@endpush

@push('vendor')
    @include('administrator.layout.partials.assets.datatables-js')
@endpush
