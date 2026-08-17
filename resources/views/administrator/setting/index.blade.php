@extends('administrator.layout.main')

@section('content')
    @include('administrator.layout.partials.flash-alerts')

    @if ($showAppSettings ?? false)
    <div class="row">
        <div class="col-md-12 col-sm-12 col-g-12">
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped" id="datatable">
                            <thead>
                                <tr>
                                    <th width="5%">No</th>
                                    <th>Nama</th>
                                    <th>Value</th>
                                    <th width="10%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($data as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $item->name }}</td>
                                        <td>
                                            @if ($item->key === 'mail_password')
                                                {{ $item->value ? '••••••••' : '-' }}
                                            @else
                                                {{ $item->value ?: '-' }}
                                            @endif
                                        </td>
                                        <td>
                                            <button data-url="{{ route('apps.settings.show', $item->id) }}"
                                                data-id="{{ $item->id }}" data-toggle="edit"
                                                class="btn btn-primary btn-sm mx-1 my-1">
                                                <i class="bx bx-edit-alt"></i>
                                            </button>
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
    @endif

    {{-- Setting Penilaian: Koordinator Magang saja --}}
    @if ($showPenilaianSettings ?? false)
        @php
            $totalBobot = $bobotPenilaian->sum('persentase');
        @endphp
        <h5 class="fw-bold mt-4 mb-0">Setting Penilaian @if(isset($activePeriode)) - Periode {{ $activePeriode->label }} @endif</h5>
        <p class="detail-subtitle small text-muted">Pengaturan bobot dan kriteria penilaian ujian magang</p>
        <hr>

        <div class="accordion" id="accordionSettingPenilaian">

            {{-- Grup 1: Setting Bobot Penilaian --}}
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingBobotPenilaian">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse"
                        data-bs-target="#collapseBobotPenilaian" aria-expanded="true"
                        aria-controls="collapseBobotPenilaian">
                        Setting Bobot Penilaian
                    </button>
                </h2>
                <div id="collapseBobotPenilaian" class="accordion-collapse collapse show"
                    aria-labelledby="headingBobotPenilaian" data-bs-parent="#accordionSettingPenilaian">
                    <div class="accordion-body">

                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <p class="small text-muted mb-0">
                                Total bobot seluruh komponen: 
                                <strong class="{{ $totalBobot == 100 ? 'text-success' : 'text-danger' }}">{{ $totalBobot }}%</strong>
                                @if($totalBobot != 100)
                                    <span class="badge bg-danger ms-1">Belum 100%</span>
                                @endif
                            </p>
                            @can('manage', App\Models\BobotPenilaian::class)
                                <button type="button" class="btn btn-primary btn-sm btn-edit-bobot" data-bs-toggle="modal" data-bs-target="#modalEditBobot">
                                    <i class="bx bx-edit me-1"></i> Edit Bobot
                                </button>
                            @endcan
                        </div>

                        <div class="table-responsive">
                            <table class="table table-bordered table-sm align-middle mb-0 dokumen-pendaftaran-table">
                                <thead class="table-light">
                                    <tr>
                                        <th width="5%" class="text-center">No</th>
                                        <th>Komponen Penilaian</th>
                                        <th class="text-center" width="15%">Bobot (%)</th>
                                        <th class="text-center" width="15%">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $labelMap = [
                                            'Pembimbing_Lapang' => 'Nilai Pembimbing Lapangan',
                                            'Bimbingan' => 'Nilai Dosen Pembimbing',
                                            'Ujian' => 'Nilai Dosen Penguji (Ujian)'
                                        ];
                                    @endphp
                                    @forelse($bobotPenilaian as $bobot)
                                        <tr>
                                            <td class="text-center">{{ $loop->iteration }}</td>
                                            <td class="fw-semibold">{{ $labelMap[$bobot->jenis_penilaian] ?? $bobot->jenis_penilaian }}</td>
                                            <td class="text-center">{{ $bobot->persentase }}%</td>
                                            <td class="text-center">
                                                @can('manage', App\Models\BobotPenilaian::class)
                                                    <button type="button" class="btn btn-outline-primary btn-sm btn-edit-bobot" data-bs-toggle="modal" data-bs-target="#modalEditBobot">
                                                        <i class="bx bx-edit"></i>
                                                    </button>
                                                @else
                                                    -
                                                @endcan
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center text-muted">Belum ada data bobot penilaian.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                                <tfoot>
                                    <tr class="table-light">
                                        <th colspan="2" class="text-end">Total Bobot</th>
                                        <th class="text-center {{ $totalBobot == 100 ? 'text-success' : 'text-danger fw-bold' }}">{{ $totalBobot }}%</th>
                                        <th></th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>

                    </div>
                </div>
            </div>

            {{-- Grup 2: Setting Kriteria Penilaian --}}
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingKriteriaPenilaian">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#collapseKriteriaPenilaian" aria-expanded="false"
                        aria-controls="collapseKriteriaPenilaian">
                        Setting Kriteria Penilaian
                    </button>
                </h2>
                <div id="collapseKriteriaPenilaian" class="accordion-collapse collapse"
                    aria-labelledby="headingKriteriaPenilaian" data-bs-parent="#accordionSettingPenilaian">
                    <div class="accordion-body">

                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <p class="small text-muted mb-0">Kriteria penilaian dikelompokkan berdasarkan komponen penilaian.</p>
                            @can('manage', App\Models\KriteriaPenilaian::class)
                                <button type="button" class="btn btn-primary btn-sm btn-tambah-kriteria" data-bs-toggle="modal" data-bs-target="#modalTambahKriteria">
                                    <i class="bx bx-plus me-1"></i> Tambah Kriteria
                                </button>
                            @endcan
                        </div>

                        @php
                            $categoriesList = [
                                [
                                    'key' => 'pembimbing_lapang',
                                    'title' => 'Nilai Pembimbing Lapangan',
                                    'items' => $kriteriaPenilaian['pembimbing_lapang'] ?? collect()
                                ],
                                [
                                    'key' => 'bimbingan',
                                    'title' => 'Nilai Dosen Pembimbing',
                                    'items' => $kriteriaPenilaian['bimbingan'] ?? collect()
                                ],
                                [
                                    'key' => 'ujian',
                                    'title' => 'Nilai Dosen Penguji (Ujian)',
                                    'items' => $kriteriaPenilaian['ujian'] ?? collect()
                                ],
                            ];
                        @endphp

                        @foreach($categoriesList as $cat)
                            <div class="mb-4">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <h6 class="fw-semibold mb-0">{{ $cat['title'] }}</h6>
                                    @can('manage', App\Models\KriteriaPenilaian::class)
                                        <button type="button" class="btn btn-outline-primary btn-sm btn-tambah-kriteria" 
                                                data-category="{{ $cat['key'] }}" data-bs-toggle="modal" data-bs-target="#modalTambahKriteria">
                                            <i class="bx bx-plus me-1"></i> Tambah Kriteria
                                        </button>
                                    @endcan
                                </div>
                                <div class="table-responsive">
                                    <table class="table table-bordered table-sm align-middle mb-0 dokumen-pendaftaran-table">
                                        <thead class="table-light">
                                            <tr>
                                                <th width="5%" class="text-center">No</th>
                                                <th>Nama Kriteria</th>
                                                <th class="text-center" width="15%">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($cat['items'] as $kriteria)
                                                <tr>
                                                    <td class="text-center">{{ $loop->iteration }}</td>
                                                    <td>{{ $kriteria->nama_kriteria }}</td>
                                                    <td class="text-center">
                                                        @can('manage', App\Models\KriteriaPenilaian::class)
                                                            <button type="button" class="btn btn-outline-primary btn-sm btn-edit-kriteria" 
                                                                    data-id="{{ $kriteria->id }}" 
                                                                    data-url-show="{{ route('apps.setting-penilaian.kriteria.show', $kriteria->id) }}" 
                                                                    data-url-update="{{ route('apps.setting-penilaian.kriteria.update', $kriteria->id) }}"
                                                                    data-category="{{ $cat['key'] }}"
                                                                    data-category-title="{{ $cat['title'] }}"
                                                                    data-bs-toggle="modal" data-bs-target="#modalEditKriteria">
                                                                <i class="bx bx-edit"></i>
                                                            </button>
                                                            <button type="button" class="btn btn-outline-danger btn-sm btn-hapus-kriteria" 
                                                                    data-id="{{ $kriteria->id }}" 
                                                                    data-nama="{{ $kriteria->nama_kriteria }}"
                                                                    data-url-destroy="{{ route('apps.setting-penilaian.kriteria.destroy', $kriteria->id) }}"
                                                                    data-bs-toggle="modal" data-bs-target="#modalHapusKriteria">
                                                                <i class="bx bx-trash"></i>
                                                            </button>
                                                        @else
                                                            -
                                                        @endcan
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="3" class="text-center text-muted">Belum ada kriteria penilaian.</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        @endforeach

                    </div>
                </div>
            </div>

        </div>{{-- /accordion --}}
    @endif

    @if ($showAppSettings ?? false)
        @include('administrator.setting.partials.modal')
    @endif
    @if ($showPenilaianSettings ?? false)
        @include('administrator.setting.partials.modal-penilaian')
    @endif
@endsection

@push('css')
    @include('administrator.layout.partials.assets.datatables-css')
@endpush

@push('vendor')
    @include('administrator.layout.partials.assets.datatables-js')
@endpush
