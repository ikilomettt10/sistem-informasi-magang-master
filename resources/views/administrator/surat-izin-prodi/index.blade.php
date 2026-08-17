@extends('administrator.layout.main')

@section('content')
    @if (isset($kelompokList))
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex flex-column flex-md-row justify-content-end">
                            <form action="{{ route('apps.surat-izin-prodi') }}" method="get">
                                <input type="hidden" name="status" value="{{ $status }}">
                                <div class="d-flex gap-2 flex-column flex-md-row">
                                    <select name="program_studi" class="form-control" onchange="this.form.submit()">
                                        <option selected disabled hidden>Filter Program Studi</option>
                                        <option value="semua" {{ $filterProdi === 'semua' ? 'selected' : '' }}>
                                            Semua Program Studi
                                        </option>
                                        @foreach ($prodi as $item)
                                            <option value="{{ $item->id }}"
                                                {{ (string) $filterProdi === (string) $item->id ? 'selected' : '' }}>
                                                {{ $item->display }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <select name="periode" class="form-control" onchange="this.form.submit()">
                                        <option selected disabled hidden>Filter Periode Magang</option>
                                        <option value="semua" {{ $filterPeriode === 'semua' ? 'selected' : '' }}>
                                            Semua Periode Magang
                                        </option>
                                        @foreach ($periode as $item)
                                            <option value="{{ $item->id }}"
                                                {{ (string) $filterPeriode === (string) $item->id ? 'selected' : '' }}>
                                                {{ $item->nama }} - {{ $item->jurusan->nama ?? '' }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </form>
                        </div>
                        <hr>

                        @include('administrator.layout.partials.flash-alerts')
                        @php
                            $tabQuery = [
                                'program_studi' => $filterProdi,
                                'periode' => $filterPeriode,
                            ];
                        @endphp

                        <ul class="nav nav-tabs nav-tabs-custom nav-tabs-scrollable mb-3" role="tablist">
                            @foreach ($tabs as $tabKey => $tabLabel)
                                <li class="nav-item">
                                    <a class="nav-link {{ $status === $tabKey ? 'active' : '' }}"
                                        href="{{ route('apps.surat-izin-prodi', array_merge(['status' => $tabKey], $tabQuery)) }}">
                                        {{ $tabLabel }}
                                        @include('administrator.layout.partials.notif-badge', [
                                            'count' => $tabCounts[$tabKey] ?? 0,
                                        ])
                                    </a>
                                </li>
                            @endforeach
                        </ul>

                        <div class="table-responsive">
                            <table class="table table-striped" id="datatable"
                                data-empty-table="Belum ada data surat izin prodi.">
                                <thead>
                                    <tr>
                                        <th width="5%">No</th>
                                        <th>Ketua Kelompok</th>
                                        <th>Kelompok & Perusahaan</th>
                                        <th width="12%">Anggota</th>
                                        <th width="18%">Status</th>
                                        <th width="10%">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($kelompokList as $item)
                                        @php
                                            $ketua = $item->mahasiswaKetua;
                                        @endphp
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>
                                                <p class="small fw-bold m-0">{{ $ketua?->nama_mhs ?? '-' }}</p>
                                                <p class="m-0 small text-muted">NIM: {{ $ketua?->nim ?? '-' }}</p>
                                            </td>
                                            <td>
                                                <span class="badge badge-soft-primary small mb-1 fw-bold">
                                                    {{ $item->nama_kelompok }}
                                                </span>
                                                <h5 class="fw-bold small m-0">
                                                    {{ $item->perusahaan?->nama_perusahaan ?? '-' }}
                                                </h5>
                                                <p class="m-0 text-muted small">
                                                    {{ $ketua?->programStudi?->nama ?? '-' }}
                                                </p>
                                            </td>
                                            <td>{{ $item->mahasiswas->count() }} orang</td>
                                            <td>
                                                @if ($item->suratIzinProdi)
                                                    <span class="badge rounded-pill bg-success-subtle text-success">
                                                        Surat Dibuat
                                                    </span>
                                                @else
                                                    <span class="badge rounded-pill bg-info-subtle text-info">
                                                        Menunggu Penerbitan
                                                    </span>
                                                @endif
                                            </td>
                                            <td>
                                                <a href="{{ route('apps.surat-izin-prodi.show', $item) }}"
                                                    class="btn btn-sm btn-outline-warning" title="Detail">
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
        @include('administrator.surat-izin-prodi.partials.detail')
    @endif
@endsection

@push('css')
    @include('administrator.layout.partials.assets.datatables-css')
@endpush

@push('vendor')
    @include('administrator.layout.partials.assets.datatables-js')
@endpush
