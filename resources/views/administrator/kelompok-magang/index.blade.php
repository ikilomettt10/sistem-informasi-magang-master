@extends('administrator.layout.main')

@section('content')
    <div class="row">
        <div class="col-md-12 col-sm-12 col-g-12">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex flex-column flex-md-row justify-content-end align-items-md-center gap-2">
                        <form action="">
                            <div class="d-flex gap-2 flex-column flex-md-row">
                                @if (isActiveRole(['Super_Admin', 'Koordinator_Magang']))
                                    <select name="program_studi" id="program_studi" class="form-control"
                                        onchange="this.form.submit()">
                                        <option selected disabled hidden>Filter Program Studi</option>
                                        <option value="semua" {{ $filterProdi == 'semua' ? 'selected' : '' }}>Semua
                                            Program Studi</option>
                                        @foreach ($prodi as $p)
                                            <option value="{{ $p->id }}"
                                                {{ (string) $filterProdi === (string) $p->id ? 'selected' : '' }}>
                                                {{ $p->display ?? $p->nama }}
                                            </option>
                                        @endforeach
                                    </select>
                                @endif
                                <select name="periode" id="periode" class="form-control" onchange="this.form.submit()">
                                    <option selected disabled hidden>Filter Periode Magang</option>
                                    <option value="semua" {{ $filterPeriode == 'semua' ? 'selected' : '' }}>Semua
                                        Periode</option>
                                    @foreach ($periode as $p)
                                        <option value="{{ $p->id }}"
                                            {{ (string) $filterPeriode === (string) $p->id ? 'selected' : '' }}>
                                            {{ $p->nama }} - {{ $p->jurusan->nama ?? '' }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </form>
                    </div>
                    <hr>

                    @include('administrator.layout.partials.flash-alerts')

                    <div class="table-responsive">
                        <table class="table table-striped" id="datatable"
                            data-empty-table="Belum ada data kelompok Magang.">
                            <thead>
                                <tr>
                                    <th width="2%">No</th>
                                    <th>Ketua Kelompok</th>
                                    <th min-width="250px">Kelompok & Perusahaan</th>
                                    <th width="12%">Anggota</th>
                                    <th width="18%">Status</th>
                                    <th width="12%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($kelompokList as $item)
                                    @php
                                        $ketua = $item->mahasiswaKetua;
                                        $prodiKelompok = $item->mahasiswas
                                            ->map(fn ($member) => $member->programStudi?->nama)
                                            ->filter()
                                            ->unique()
                                            ->implode(', ');
                                        $rentangMagang = ($item->mulai_magang && $item->akhir_magang)
                                            ? $item->mulai_magang->format('d M Y').' — '.$item->akhir_magang->format('d M Y')
                                            : '-';
                                        $status = pendaftaranMagangStatusLabel($item);
                                    @endphp
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>
                                            <p class="small fw-bold m-0">{{ $ketua?->nama_mhs ?? '-' }}</p>
                                            <p class="m-0 p-0 text-muted small">NIM: {{ $ketua?->nim ?? '-' }}</p>
                                            @if ($ketua?->programStudi?->nama)
                                                <span
                                                    class="badge rounded-pill bg-primary-subtle text-primary small mt-1">
                                                    {{ $ketua->programStudi->nama }}
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            <span
                                                class="badge badge-soft-primary small mb-1 fw-bold">{{ $item->nama_kelompok }}</span>
                                            <h5 class="fw-bold small m-0">{{ $item->perusahaan?->nama_perusahaan ?? '-' }}
                                            </h5>
                                            <p class="m-0 text-muted small">Prodi: {{ $prodiKelompok ?: '-' }}</p>
                                            <p class="m-0 text-muted small">Rentang Magang: {{ $rentangMagang }}</p>
                                            @if ($item->dosen)
                                                <p class="m-0 text-muted small">Dosen: {{ $item->dosen->nama_dosen }}</p>
                                            @endif
                                        </td>
                                        <td>
                                            <p class="small fw-bold m-0 mb-0">{{ $item->mahasiswas->count() }} orang</p>
                                        </td>
                                        <td>
                                            @if ($status)
                                                <span class="badge rounded-pill {{ $status['class'] }}">
                                                    {{ $status['label'] }}
                                                </span>
                                            @else
                                                <span class="badge rounded-pill bg-secondary-subtle text-secondary">-</span>
                                            @endif
                                        </td>
                                        <td class="mb-3">
                                            <a href="{{ route('apps.kelompok-magang.show', $item) }}"
                                                class="btn btn-sm btn-outline-warning mx-1 my-1" title="Detail">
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
