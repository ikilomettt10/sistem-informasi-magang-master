@extends('administrator.layout.main')

@section('content')
    <div class="row">
        <div class="col-md-12 col-sm-12 col-g-12">
            <div class="card">
                <div class="card-body">
                    @if ($canCreate ?? false)
                        @can('create-periode-magang')
                            <button onclick="tambahData()" class="btn btn-primary"><i class="fa fa-plus"></i> Tambah</button>
                            <hr>
                        @endcan
                    @endif

                    <form method="get" action="{{ route('apps.periode-magang') }}" class="row g-2 mb-3">
                        <div class="col-md-3">
                            <select name="semester" class="form-control" onchange="this.form.submit()">
                                <option value="semua" @selected($filterSemester === 'semua')>Semua Semester</option>
                                <option value="Ganjil" @selected($filterSemester === 'Ganjil')>Ganjil</option>
                                <option value="Genap" @selected($filterSemester === 'Genap')>Genap</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select name="tahun_akademik" class="form-control" onchange="this.form.submit()">
                                <option value="semua" @selected($filterTahun === 'semua')>Semua Tahun Akademik</option>
                                @foreach ($tahunOptions as $tahun)
                                    <option value="{{ $tahun }}" @selected($filterTahun === $tahun)>{{ $tahun }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select name="status" class="form-control" onchange="this.form.submit()">
                                <option value="semua" @selected($filterStatus === 'semua')>Semua Status</option>
                                <option value="aktif" @selected($filterStatus === 'aktif')>Aktif</option>
                                <option value="nonaktif" @selected($filterStatus === 'nonaktif')>Nonaktif</option>
                            </select>
                        </div>
                        @if (isActiveRole('Super_Admin'))
                            <div class="col-md-3">
                                <select name="jurusan" class="form-control" onchange="this.form.submit()">
                                    <option value="semua" @selected($filterJurusan === 'semua')>Semua Jurusan</option>
                                    @foreach ($jurusan as $item)
                                        <option value="{{ $item->id }}" @selected((string) $filterJurusan === (string) $item->id)>
                                            {{ $item->nama }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        @endif
                    </form>

                    @include('administrator.layout.partials.flash-alerts')
                    <div class="table-responsive">
                        <table class="table table-striped" id="datatable">
                            <thead>
                                <tr>
                                    <th width="5%">No</th>
                                    <th>Nama</th>
                                    <th>Pendaftaran</th>
                                    <th>Magang</th>
                                    <th>Pemberkasan</th>
                                    <th>Status</th>
                                    @if (isActiveRole(['Koordinator_Magang', 'Super_Admin']))
                                        <th>Jurusan</th>
                                    @endif
                                    @canany(['update-periode-magang', 'delete-periode-magang', 'change-periode-magang'])
                                        <th width="15%">Aksi</th>
                                    @endcanany
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($periode as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $item->label }}</td>
                                        <td>
                                            {{ \Carbon\Carbon::parse($item->mulai_daftar)->format('d/m/Y') }}
                                            -
                                            {{ \Carbon\Carbon::parse($item->akhir_daftar)->format('d/m/Y') }}
                                        </td>
                                        <td>
                                            {{ \Carbon\Carbon::parse($item->mulai_magang)->format('d/m/Y') }}
                                            -
                                            {{ \Carbon\Carbon::parse($item->akhir_magang)->format('d/m/Y') }}
                                        </td>
                                        <td>
                                            {{ \Carbon\Carbon::parse($item->mulai_pemberkasan)->format('d/m/Y') }}
                                            -
                                            {{ \Carbon\Carbon::parse($item->akhir_pemberkasan)->format('d/m/Y') }}
                                        </td>
                                        <td>
                                            @if ($canToggleStatus ?? false)
                                                @can('change-periode-magang')
                                                    <div class="form-check form-switch">
                                                        <input class="form-check-input" type="checkbox"
                                                            data-url="{{ route('apps.periode-magang.change', $item->id) }}"
                                                            data-active="{{ $item->is_active }}"
                                                            onchange="changeIsActive(this.dataset.url, this.dataset.active)"
                                                            @checked($item->is_active)>
                                                    </div>
                                                @else
                                                    <span
                                                        class="badge {{ $item->is_active ? 'bg-success' : 'bg-secondary' }}">
                                                        {{ $item->is_active ? 'Aktif' : 'Nonaktif' }}
                                                    </span>
                                                @endcan
                                            @else
                                                <span
                                                    class="badge {{ $item->is_active ? 'bg-success' : 'bg-secondary' }}">
                                                    {{ $item->is_active ? 'Aktif' : 'Nonaktif' }}
                                                </span>
                                            @endif
                                        </td>
                                        @if (isActiveRole(['Koordinator_Magang', 'Super_Admin']))
                                            <td>
                                                <span
                                                    class="badge rounded-pill bg-primary-subtle text-primary small mb-1">{{ $item->jurusan->nama ?? '-' }}</span>
                                            </td>
                                        @endif
                                        @canany(['update-periode-magang', 'delete-periode-magang'])
                                            <td>
                                                @can('update-periode-magang')
                                                    <button title="Edit"
                                                        data-id="{{ $item->id }}" data-url="{{ route('apps.periode-magang.show', $item->id) }}" onclick="editData(this.dataset.id, this.dataset.url)"
                                                        class="btn btn-outline-primary btn-sm mx-1 my-1">
                                                        <i class="bx bx-edit-alt"></i>
                                                    </button>
                                                @endcan
                                                @if (isActiveRole('Super_Admin'))
                                                    @can('delete-periode-magang')
                                                        <button title="Hapus"
                                                            data-id="{{ $item->id }}"
                                                            data-url="{{ route('apps.periode-magang.delete', $item->id) }}"
                                                            data-label="{{ $item->label }}"
                                                            data-active="{{ $item->is_active ? '1' : '0' }}"
                                                            data-kelompok="{{ $item->kelompok_magangs_count ?? 0 }}"
                                                            data-magang="{{ $item->magangs_count ?? 0 }}"
                                                            data-kuota="{{ $item->kuota_dosens_count ?? 0 }}"
                                                            onclick="hapusPeriode(this)"
                                                            class="btn btn-outline-dark btn-sm mx-1 my-1">
                                                            <i class="bx bx-trash"></i>
                                                        </button>
                                                    @endcan
                                                @endif
                                            </td>
                                        @endcanany
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('administrator.periode-magang.partials.modal')

    <div id="periode-magang-meta" class="d-none"
        data-role="{{ session('switchRoles') }}"
        data-can-edit-semester-tahun="{{ ($canEditSemesterTahun ?? false) ? '1' : '0' }}"></div>
@endsection

@push('css')
    @include('administrator.layout.partials.assets.datatables-css')
@endpush

@push('vendor')
    @include('administrator.layout.partials.assets.datatables-js')
@endpush
