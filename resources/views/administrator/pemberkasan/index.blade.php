@extends('administrator.layout.main')

@section('content')
    @if (isset($mahasiswaList))
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex flex-column flex-md-row justify-content-between">
                            <div class="d-flex gap-2 mb-2 mb-md-0">
                                @can('create-mahasiswa')
                                    <button onclick="tambahData()" class="btn btn-primary">
                                        <i class="fa fa-plus"></i> Tambah
                                    </button>
                                @endcan
                                @if ($canExport ?? false)
                                    <button type="button" class="btn btn-success"
                                        data-bs-toggle="modal" data-bs-target="#modalExportPemberkasan">
                                        <i class="mdi mdi-download me-1"></i> Export
                                    </button>
                                @endif
                            </div>
                            <form action="{{ route('apps.pemberkasan') }}" method="get">
                                <div class="d-flex gap-2 flex-column flex-md-row">
                                    <select name="program_studi" class="form-control" onchange="this.form.submit()">
                                        <option selected disabled hidden>Filter Program Studi</option>
                                        <option value="semua"
                                            {{ request('program_studi') === 'semua' ? 'selected' : '' }}>
                                            Semua Program Studi
                                        </option>
                                        @foreach ($prodi as $item)
                                            <option value="{{ $item->id }}"
                                                {{ (string) request('program_studi') === (string) $item->id ? 'selected' : '' }}>
                                                {{ $item->display }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <select name="periode" class="form-control" onchange="this.form.submit()">
                                        <option selected disabled hidden>Filter Periode Magang</option>
                                        <option value="semua" {{ request('periode') === 'semua' ? 'selected' : '' }}>
                                            Semua Periode Magang
                                        </option>
                                        @foreach ($periode as $item)
                                            <option value="{{ $item->id }}"
                                                {{ (string) request('periode') === (string) $item->id ? 'selected' : '' }}>
                                                {{ $item->nama }} - {{ $item->jurusan->nama ?? '' }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <select name="status" class="form-control" onchange="this.form.submit()">
                                        <option selected disabled hidden>Filter Status Pemberkasan</option>
                                        <option value="semua" {{ request('status') === 'semua' ? 'selected' : '' }}>
                                            Semua Status Pemberkasan
                                        </option>
                                        <option value="belum" {{ request('status') === 'belum' ? 'selected' : '' }}>
                                            Belum Pemberkasan
                                        </option>
                                        <option value="pendaftaran" {{ request('status') === 'pendaftaran' ? 'selected' : '' }}>
                                            Pemberkasan Pendaftaran
                                        </option>
                                        <option value="akhir" {{ request('status') === 'akhir' ? 'selected' : '' }}>
                                            Pemberkasan Akhir
                                        </option>
                                        <option value="selesai" {{ request('status') === 'selesai' ? 'selected' : '' }}>
                                            Pemberkasan Selesai
                                        </option>
                                    </select>
                                </div>
                            </form>
                        </div>
                        <hr>

                        @include('administrator.layout.partials.flash-alerts')
                        <div class="table-responsive">
                            <table class="table table-striped" id="datatable"
                                data-empty-table="Belum ada data mahasiswa tersedia.">
                                <thead>
                                    <tr>
                                        <th width="5%">No</th>
                                        <th style="white-space: nowrap;">Kelas</th>
                                        <th style="white-space: nowrap;">Nama</th>
                                        <th style="white-space: nowrap;">Program Studi</th>
                                        <th style="white-space: nowrap;">Status Pemberkasan</th>
                                        <th width="8%" style="white-space: nowrap;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($mahasiswaList as $mahasiswa)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td style="white-space: nowrap;">{{ $mahasiswa->kelas }}</td>
                                            <td>
                                                <p class="m-0 fw-semibold text-dark">{{ $mahasiswa->nama_mhs }}</p>
                                                <p class="m-0 small text-muted">NIM: {{ $mahasiswa->nim }}</p>
                                            </td>
                                            <td>{{ $mahasiswa->programStudi?->nama ?? '-' }}</td>
                                            <td>
                                                <span class="badge rounded-pill {{ $mahasiswa->pemberkasan_status['class'] }}">
                                                    {{ $mahasiswa->pemberkasan_status['label'] }}
                                                </span>
                                            </td>
                                            <td style="white-space: nowrap;">
                                                <a href="{{ route('apps.pemberkasan.show', $mahasiswa) }}"
                                                    class="btn btn-outline-primary btn-sm" title="Detail">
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

        @include('administrator.mahasiswa.partials.modal')
        @include('administrator.pemberkasan.partials.modal-export')
    @else
        @include('administrator.pemberkasan.partials.detail')
    @endif
@endsection

@push('css')
    @include('administrator.layout.partials.assets.datatables-css')
@endpush

@push('vendor')
    @include('administrator.layout.partials.assets.datatables-js')
@endpush
