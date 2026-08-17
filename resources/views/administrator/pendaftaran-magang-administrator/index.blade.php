@extends('administrator.layout.main')

@section('content')
    <div class="row">
        <div class="col-md-12 col-sm-12 col-g-12">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex flex-column flex-md-row justify-content-end">
                        <form action="">
                            <input type="hidden" name="status" value="{{ $status }}">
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
                                                {{ $p->display }}
                                            </option>
                                        @endforeach
                                    </select>
                                @endif
                                <select name="periode" id="periode" class="form-control" onchange="this.form.submit()">
                                    <option selected disabled hidden>Filter Periode Magang</option>
                                    <option value="semua" {{ $filterPeriode == 'semua' ? 'selected' : '' }}>Semua
                                        Periode Magang</option>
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
                    @if (session('info'))
                        <div class="alert alert-info alert-dismissible fade show" role="alert">
                            <i class="mdi mdi-information-outline me-2"></i> {{ session('info') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @php
                        $tabQuery = [
                            'program_studi' => $filterProdi,
                            'periode' => $filterPeriode,
                        ];
                    @endphp

                    <div id="pendaftaranMagangStatusTabs" class="d-none">
                        <ul class="nav nav-tabs nav-tabs-custom nav-tabs-scrollable mb-0" role="tablist">
                            @foreach ($magangTabs as $tabKey => $tabLabel)
                                <li class="nav-item">
                                    <a class="nav-link @if ($status === $tabKey) active @endif"
                                        href="{{ route('apps.pendaftaran-magang-administrator', array_merge(['status' => $tabKey], $tabQuery)) }}">
                                        {{ $tabLabel }}
                                        @include('administrator.layout.partials.notif-badge', [
                                            'count' => $tabCounts[$tabKey] ?? 0,
                                        ])
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-striped" id="datatable"
                            data-empty-table="Belum ada data pendaftaran magang.">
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
                                @foreach ($pendaftaranList as $item)
                                    @php
                                        $ketua = $item->mahasiswaKetua;
                                        $statusLabel = pendaftaranMagangStatusLabel($item);
                                        $prodiKelompok = $item->mahasiswas
                                            ->map(fn ($member) => $member->programStudi?->nama)
                                            ->filter()
                                            ->unique()
                                            ->implode(', ');
                                        $rentangMagang = ($item->mulai_magang && $item->akhir_magang)
                                            ? $item->mulai_magang->format('d M Y').' — '.$item->akhir_magang->format('d M Y')
                                            : '-';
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
                                            @if ($item->catatan)
                                                <p class="m-0 text-muted small">Catatan:
                                                    <span class="text-danger">{{ $item->catatan }}</span>
                                                </p>
                                            @endif
                                        </td>
                                        <td>
                                            <p class="small fw-bold m-0 mb-0">{{ $item->mahasiswas->count() }} orang</p>
                                        </td>
                                        <td>
                                            <span class="badge rounded-pill {{ $statusLabel['class'] }}">
                                                {{ $statusLabel['label'] }}
                                            </span>
                                        </td>
                                        <td class="mb-3">
                                            <a href="{{ route('apps.pendaftaran-magang-administrator.show', $item) }}"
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

    <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalAccLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title mt-0"></h5>
                    <button type="button" class="btn btn-close" data-bs-dismiss="modal" aria-label="close"></button>
                </div>
                <form action="" method="post">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="catatan_review">Catatan</label>
                            <textarea name="catatan" id="catatan_review" class="form-control"></textarea>
                            <i class="small text-muted">Silahkan tuliskan catatan (opsional):</i>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary waves-effect waves-light">Simpan</button>
                    </div>
                </form>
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
