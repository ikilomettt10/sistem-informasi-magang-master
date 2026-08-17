@extends('administrator.layout.main')

@section('content')
    <div class="row">
        <div class="col-md-12 col-sm-12 col-g-12">
            <div class="card">
                <div class="card-body">
                    @canany(['create-dosen', 'import-dosen'])
                        <div class="d-flex gap-2 mb-2">
                            @can('create-dosen')
                                <button onclick="tambahData()" class="btn btn-primary"><i class="fa fa-plus"></i> Tambah</button>
                            @endcan
                            @can('import-dosen')
                                <button onclick="importData()" class="btn btn-success"><i class="fa fa-file-excel"></i> Import</button>
                            @endcan
                        </div>
                        <hr>
                    @endcanany

                    @include('administrator.layout.partials.flash-alerts')
                    <div class="table-responsive">
                        <table class="table table-striped" id="datatable">
                            <thead>
                                <tr>
                                    <th width="5%">No</th>
                                    <th width="40%">Nama</th>
                                    <th>Email</th>
                                    <th>Jenis Kelamin</th>
                                    <th>Jurusan</th>
                                    <th>Bidang Keahlian</th>
                                    @canany(['update-dosen', 'delete-dosen'])
                                        <th width="15%">Aksi</th>
                                    @endcanany
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($dataDosen as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div>
                                                    <p class="m-0 mb-0 fw-semibold text-dark">{{ ucfirst($item->nama_dosen) }}
                                                    </p>
                                                    <p class="m-0 p-0 small text-muted">NIDN : {{ $item->nidn ?: '-' }}</p>
                                                    <p class="m-0 p-0 small text-muted">{{ formatNomorIdentitasDosen($item) }}</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div>
                                                    <p class="m-0 mb-0 fw-semibold text-dark">{{ $item->email }}</p>
                                                    <p class="m-0 p-0 small text-muted">{{ $item->telp ?: '-' }}</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td>{{ $item->jenis_kelamin === 'L' ? 'Laki-Laki' : 'Perempuan' }}</td>
                                        <td>{{ $item->jurusan?->nama ?? '-' }}</td>
                                        <td>{{ $item->bidang_keahlian ?? '-' }}</td>
                                        @canany(['update-dosen', 'delete-dosen'])
                                            <td>
                                                @can('update-dosen')
                                                    <button title="Edit"
                                                        data-id="{{ $item->id }}" data-url="{{ route('apps.dosen.show', $item->id) }}" onclick="editData(this.dataset.id, this.dataset.url)"
                                                        class="btn btn-outline-primary btn-sm mx-1 my-1">
                                                        <i class="bx bx-edit-alt"></i>
                                                    </button>
                                                @endcan
                                                @can('delete-dosen')
                                                    <button
                                                        data-id="{{ $item->id }}" data-url="{{ route('apps.dosen.delete', $item->id) }}" onclick="hapusDosen(this.dataset.id, this.dataset.url)"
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

    @include('administrator.dosen.partials.modal')
@endsection

@push('css')
    @include('administrator.layout.partials.assets.datatables-css')
@endpush

@push('vendor')
    @include('administrator.layout.partials.assets.datatables-js')
@endpush
