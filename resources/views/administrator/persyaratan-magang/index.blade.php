@extends('administrator.layout.main')

@section('content')
    @if (isset($mahasiswaList))
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex flex-column flex-md-row justify-content-end">
                            <form action="{{ route('apps.persyaratan-magang') }}" method="get">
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
                                        <option selected disabled hidden>Filter Status Persyaratan</option>
                                        <option value="semua" {{ request('status') === 'semua' ? 'selected' : '' }}>
                                            Semua Status Persyaratan
                                        </option>
                                        <option value="belum" {{ request('status') === 'belum' ? 'selected' : '' }}>
                                            Belum Memenuhi Persyaratan
                                        </option>
                                        <option value="pendaftaran"
                                            {{ request('status') === 'pendaftaran' ? 'selected' : '' }}>
                                            Memenuhi Persyaratan Pendaftaran
                                        </option>
                                        <option value="lengkap"
                                            {{ request('status') === 'lengkap' ? 'selected' : '' }}>
                                            Semua Persyaratan Terpenuhi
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
                                        <th style="white-space: nowrap;">Status Persyaratan</th>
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
                                                <span class="badge rounded-pill {{ $mahasiswa->persyaratan_status['class'] }}">
                                                    {{ $mahasiswa->persyaratan_status['label'] }}
                                                </span>
                                            </td>
                                            <td style="white-space: nowrap;">
                                                <a href="{{ route('apps.persyaratan-magang.show', $mahasiswa) }}"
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
    @else
        @include('administrator.persyaratan-magang.partials.detail')
    @endif
@endsection

@push('css')
    @include('administrator.layout.partials.assets.datatables-css')
@endpush

@push('vendor')
    @include('administrator.layout.partials.assets.datatables-js')
@endpush
