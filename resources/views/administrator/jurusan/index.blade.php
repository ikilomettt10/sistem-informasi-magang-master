@extends('administrator.layout.main')

@section('content')
    <div class="row">
        <div class="col-md-12 col-sm-12 col-g-12">
            <div class="card">
                <div class="card-body">
                    @can('create-jurusan')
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
                                    <th>Ketua Jurusan</th>
                                    @canany(['update-jurusan', 'delete-jurusan'])
                                        <th width="20%">Aksi</th>
                                    @endcanany
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($jurusan as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $item->kode }}</td>
                                        <td>{{ $item->nama }}</td>
                                        <td>
                                            <p class="m-0 fw-semibold">{{ $item->nama_kajur ?: '-' }}</p>
                                            @if ($item->identitas_kajur)
                                                <p class="m-0 small text-muted">
                                                    {{ $item->jenis_identitas_kajur ?: 'NIP/NIPPPK' }}.
                                                    {{ $item->identitas_kajur }}
                                                </p>
                                            @endif
                                        </td>
                                        @canany(['update-jurusan', 'delete-jurusan'])
                                            <td>
                                                @can('update-jurusan')
                                                    <button
                                                        data-id="{{ $item->id }}" data-url="{{ route('apps.jurusan.show', $item->id) }}" onclick="editData(this.dataset.id, this.dataset.url)"
                                                        class="btn btn-outline-primary btn-sm mx-1 my-1">
                                                        <i class="bx bx-edit-alt"></i>
                                                    </button>
                                                @endcan
                                                @can('delete-jurusan')
                                                    <button
                                                        data-id="{{ $item->id }}" data-url="{{ route('apps.jurusan.delete', $item->id) }}" onclick="hapusJurusan(this.dataset.id, this.dataset.url)"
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

    @include('administrator.jurusan.partials.modal')
@endsection

@push('css')
    @include('administrator.layout.partials.assets.datatables-css')
@endpush

@push('vendor')
    @include('administrator.layout.partials.assets.datatables-js')
@endpush
