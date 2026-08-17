@extends('administrator.layout.main')

@section('content')
    <div class="row">
        <div class="col-md-12 col-sm-12 col-g-12">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex flex-column flex-md-row justify-content-between">
                        <div class="d-flex gap-2 mb-2 mb-md-0">
                            @can('create-mahasiswa')
                                <button onclick="tambahData()" class="btn btn-primary"><i class="fa fa-plus"></i> Tambah</button>
                            @endcan
                            @can('import-mahasiswa')
                                <button onclick="importData()" class="btn btn-success"><i class="fa fa-file-excel"></i> Import</button>
                            @endcan
                        </div>
                        <form action="">
                            <div class="d-flex gap-2 flex-column flex-md-row">
                                <select name="program_studi" id="program_studi" class="form-control"
                                    onchange="this.form.submit()">
                                    <option selected disabled hidden>Filter Program Studi</option>
                                    <option value="semua" @selected($filterProdi === 'semua')>Semua
                                        Program Studi</option>
                                    @foreach ($prodi as $p)
                                        <option value="{{ $p->id }}" @selected((string) $filterProdi === (string) $p->id)>
                                            {{ $p->display }}
                                        </option>
                                    @endforeach
                                </select>
                                <select name="tahun_akademik" id="tahun_akademik_filter" class="form-control"
                                    onchange="this.form.submit()">
                                    <option selected disabled hidden>Filter Tahun Akademik</option>
                                    <option value="semua" @selected($filterTahun === 'semua')>Semua
                                        Tahun Akademik</option>
                                    @foreach ($tahunOptions as $tahun)
                                        <option value="{{ $tahun }}" @selected($filterTahun === $tahun)>
                                            {{ $tahun }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </form>
                    </div>
                    <hr>

                    @include('administrator.layout.partials.flash-alerts')
                    <div class="table-responsive">
                        <table class="table table-striped" id="datatable">
                            <thead>
                                <tr>
                                    <th width="5%">No</th>
                                    <th width="10%" style="white-space: nowrap;">Kelas</th>
                                    <th width="22%" style="white-space: nowrap;">Nama</th>
                                    <th style="white-space: nowrap;">Email</th>
                                    <th style="white-space: nowrap;">Jenis Kelamin</th>
                                    <th style="white-space: nowrap;">Program Studi</th>
                                    <th style="white-space: nowrap;">Tahun Akademik</th>
                                    @canany(['update-mahasiswa', 'delete-mahasiswa'])
                                        <th width="8%" style="white-space: nowrap;">Aksi</th>
                                    @endcanany
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($mhs as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td style="white-space: nowrap;">{{ $item->kelas }}</td>
                                        <td style="white-space: nowrap;">
                                            <div class="d-flex align-items-center">
                                                <div>
                                                    <p class="m-0 mb-0 fw-semibold text-dark">{{ ucfirst($item->nama_mhs) }}
                                                    </p>
                                                    <p class="m-0 p-0 small text-muted">NIM : {{ $item->nim }}</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td style="white-space: nowrap;">{{ $item->email }}</td>
                                        <td>{{ $item->jenis_kelamin === 'L' ? 'Laki-Laki' : 'Perempuan' }}</td>
                                        <td>{{ $item->programStudi->nama ?? '-' }}</td>
                                        <td>{{ $item->tahun_akademik ?? '-' }}</td>
                                        @canany(['update-mahasiswa', 'delete-mahasiswa'])
                                            <td style="white-space: nowrap; width: 1%;">
                                                @can('update-mahasiswa')
                                                    <button title="Edit"
                                                        data-id="{{ $item->id }}" data-url="{{ route('apps.mahasiswa.show', $item->id) }}" onclick="editData(this.dataset.id, this.dataset.url)"
                                                        class="btn btn-outline-primary btn-sm mx-1 my-1">
                                                        <i class="bx bx-edit-alt"></i>
                                                    </button>
                                                @endcan
                                                @can('delete-mahasiswa')
                                                    <button
                                                        data-id="{{ $item->id }}" data-url="{{ route('apps.mahasiswa.delete', $item->id) }}" onclick="hapusMahasiswa(this.dataset.id, this.dataset.url)"
                                                        title="Hapus" class="btn btn-outline-dark btn-sm mx-1 my-1">
                                                        <i class="bx bx-trash"></i>
                                                    </button>
                                                @endcan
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

    @include('administrator.mahasiswa.partials.modal')
@endsection

@push('css')
    @include('administrator.layout.partials.assets.datatables-css')
@endpush

@push('vendor')
    @include('administrator.layout.partials.assets.datatables-js')
@endpush
