@extends('administrator.layout.main')

@section('content')
    <div class="row">
        <div class="col-md-12 col-sm-12 col-g-12">
            <div class="card">
                <div class="card-body">
                    @can('update-kuota')
                        <div class="d-flex gap-2 mb-2">
                            <button onclick="tambahData()" class="btn btn-primary"><i class="fa fa-plus"></i> Tambah</button>
                        </div>
                        <hr>
                    @endcan

                    @include('administrator.layout.partials.flash-alerts')
                    <div class="table-responsive">
                        <table class="table table-striped" id="datatable">
                            <thead>
                                <tr>
                                    <th width="5%">No</th>
                                    <th width="45%">Nama</th>
                                    <th>Jumlah Kuota</th>
                                    <th width="10%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($data as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div>
                                                    <p class="m-0 font-size-14 fw-bold">
                                                        {{ $item->dosen->nama_dosen ?? '-' }}
                                                    </p>
                                                    <p class="m-0 p-0 text-muted small">
                                                        NIDN : {{ $item->dosen->nidn ?: '-' }}
                                                    </p>
                                                    <p class="m-0 p-0 text-muted small">
                                                        {{ formatNomorIdentitasDosen($item->dosen) }}
                                                    </p>
                                                </div>
                                            </div>
                                        </td>
                                        <td>{{ $item->jumlah_kuota ?? 0 }}</td>
                                        <td>
                                            @can('update-kuota')
                                                <button title="Edit"
                                                    data-id="{{ $item->id }}" data-url="{{ route('apps.kuota-dosen.show', $item->id) }}" onclick="editData(this.dataset.id, this.dataset.url)"
                                                    class="btn btn-outline-primary btn-sm mx-1 my-1">
                                                    <i class="bx bx-edit-alt"></i>
                                                </button>
                                            @endcan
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

    @include('administrator.kuota-dosen.partials.modal')
@endsection

@push('css')
    @include('administrator.layout.partials.assets.datatables-css')
@endpush

@push('vendor')
    @include('administrator.layout.partials.assets.datatables-js')
@endpush
