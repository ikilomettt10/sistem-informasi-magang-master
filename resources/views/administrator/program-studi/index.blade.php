@extends('administrator.layout.main')

@section('content')
    <div class="row">
        <div class="col-md-12 col-sm-12 col-g-12">
            <div class="card">
                <div class="card-body">
                    @can('create-program-studi')
                        <button onclick="tambahData()" class="btn btn-primary"><i class="fa fa-plus"></i> Tambah</button>
                        <hr>
                    @endcan

                    @include('administrator.layout.partials.flash-alerts')
                    <div class="table-responsive">
                        <table class="table table-striped" id="datatable">
                            <thead>
                                <tr>
                                    <th width="5%">No</th>
                                    <th>Kode</th>
                                    <th>Nama</th>
                                    <th>Koordinator Prodi</th>
                                    @canany(['update-program-studi', 'delete-program-studi'])
                                        <th width="20%">Aksi</th>
                                    @endcanany
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($programStudi as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $item->kode }}</td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div>
                                                    <p class="m-0 mb-0 fw-semibold text-dark">{{ $item->nama }}</p>
                                                    <p class="m-0 p-0 small text-muted">Jurusan {{ $item->jurusan->nama }}</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <p class="m-0 fw-semibold">{{ $item->nama_koorprodi ?: '-' }}</p>
                                            @if ($item->identitas_koorprodi)
                                                <p class="m-0 small text-muted">
                                                    {{ $item->jenis_identitas_koorprodi ?: 'NIP/NIPPPK' }}.
                                                    {{ $item->identitas_koorprodi }}
                                                </p>
                                            @endif
                                        </td>
                                        @canany(['update-program-studi', 'delete-program-studi'])
                                            <td>
                                                @can('update-program-studi')
                                                    <button
                                                        data-id="{{ $item->id }}" data-url="{{ route('apps.program-studi.show', $item->id) }}" onclick="editData(this.dataset.id, this.dataset.url)"
                                                        class="btn btn-outline-primary btn-sm mx-1 my-1" title="Edit">
                                                        <i class="bx bx-edit-alt"></i>
                                                    </button>
                                                @endcan
                                                @can('delete-program-studi')
                                                    <button
                                                        data-id="{{ $item->id }}" data-url="{{ route('apps.program-studi.delete', $item->id) }}" onclick="hapusProdi(this.dataset.id, this.dataset.url)"
                                                        class="btn btn-outline-dark btn-sm mx-1 my-1" title="Hapus">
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

    @include('administrator.program-studi.partials.modal')
@endsection

@push('css')
    @include('administrator.layout.partials.assets.datatables-css')
@endpush

@push('vendor')
    @include('administrator.layout.partials.assets.datatables-js')
@endpush
