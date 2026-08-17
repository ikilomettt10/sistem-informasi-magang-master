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

                    @php
                        $tabQuery = [
                            'program_studi' => $filterProdi,
                            'periode' => $filterPeriode,
                        ];
                    @endphp

                    <div id="pembatalanPendaftaranStatusTabs" class="d-none">
                        <ul class="nav nav-tabs nav-tabs-custom nav-tabs-scrollable mb-0" role="tablist">
                            @foreach ($tabs as $tabKey => $tabLabel)
                                <li class="nav-item">
                                    <a class="nav-link @if ($status === $tabKey) active @endif"
                                        href="{{ route('apps.pembatalan-pendaftaran', array_merge(['status' => $tabKey], $tabQuery)) }}">
                                        {{ $tabLabel }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-striped" id="datatable"
                            data-empty-table="Belum ada data pembatalan pendaftaran.">
                            <thead>
                                <tr>
                                    <th width="2%">No</th>
                                    <th>Pengaju</th>
                                    <th min-width="250px">Kelompok & Perusahaan</th>
                                    <th width="18%">Status</th>
                                    <th width="16%">Diajukan</th>
                                    <th width="12%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($pembatalanList as $item)
                                    @php
                                        $kelompok = $item->kelompokMagang;
                                        $pengaju = $item->mahasiswaPengaju;
                                        $prodiKelompok = $kelompok?->mahasiswas
                                            ->map(fn ($member) => $member->programStudi?->nama)
                                            ->filter()
                                            ->unique()
                                            ->implode(', ');
                                        $statusBadge = match ($item->status) {
                                            \App\Models\PembatalanPendaftaran::STATUS_DISETUJUI => [
                                                'label' => 'Disetujui',
                                                'class' => 'bg-success-subtle text-success',
                                            ],
                                            \App\Models\PembatalanPendaftaran::STATUS_DITOLAK => [
                                                'label' => 'Ditolak',
                                                'class' => 'bg-danger-subtle text-danger',
                                            ],
                                            default => [
                                                'label' => 'Menunggu Verifikasi',
                                                'class' => 'bg-warning-subtle text-warning',
                                            ],
                                        };
                                    @endphp
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>
                                            <p class="small fw-bold m-0">{{ $pengaju?->nama_mhs ?? '-' }}</p>
                                            <p class="m-0 p-0 text-muted small">NIM: {{ $pengaju?->nim ?? '-' }}</p>
                                            @if ($pengaju?->programStudi?->nama)
                                                <span
                                                    class="badge rounded-pill bg-primary-subtle text-primary small mt-1">
                                                    {{ $pengaju->programStudi->nama }}
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            <span
                                                class="badge badge-soft-primary small mb-1 fw-bold">{{ $kelompok?->nama_kelompok ?? '-' }}</span>
                                            <h5 class="fw-bold small m-0">
                                                {{ $kelompok?->perusahaan?->nama_perusahaan ?? '-' }}
                                            </h5>
                                            <p class="m-0 text-muted small">Prodi: {{ $prodiKelompok ?: '-' }}</p>
                                            <p class="m-0 text-muted small text-truncate" style="max-width: 320px;">
                                                Alasan: {{ $item->alasan }}
                                            </p>
                                        </td>
                                        <td>
                                            <span class="badge rounded-pill {{ $statusBadge['class'] }}">
                                                {{ $statusBadge['label'] }}
                                            </span>
                                        </td>
                                        <td>
                                            <p class="small m-0">
                                                {{ $item->diajukan_pada?->format('d M Y H:i') ?? '-' }}
                                            </p>
                                        </td>
                                        <td class="mb-3">
                                            <a href="{{ route('apps.pembatalan-pendaftaran.show', $item) }}"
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
