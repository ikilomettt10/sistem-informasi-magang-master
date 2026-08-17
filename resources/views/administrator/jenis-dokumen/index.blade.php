@extends('administrator.layout.main')

@section('content')
    <div class="row">
        <div class="col-md-12 col-sm-12 col-g-12">
            <div class="card">
                <div class="card-body">
                    @can('create-jenis-dokumen')
                        <button onclick="tambahData()" class="btn btn-primary"><i class="fa fa-plus"></i> Tambah</button>
                        <hr>
                    @endcan

                    @include('administrator.layout.partials.flash-alerts')
                    <div class="table-responsive">
                        <table class="table table-striped" id="datatable">
                            <thead>
                                <tr>
                                    <th width="5%">No</th>
                                    <th>Nama</th>
                                    <th>Tipe</th>
                                    <th>Maks. Ukuran</th>
                                    <th width="15%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($data as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>
                                            <span class="badge bg-primary">{{ $item->jenis_label }}</span>
                                            <span class="badge bg-secondary">{{ $item->tahap_label }}</span>
                                            <p class="m-0 mt-1 fw-semibold text-dark">{{ $item->nama }}</p>
                                        </td>
                                        <td>{{ strtoupper($item->tipe_dokumen) }}</td>
                                        <td>{{ $item->tipe_dokumen === 'link' ? '-' : $item->max_ukuran.' KB' }}</td>
                                        <td>
                                            @can('update-jenis-dokumen')
                                                <button title="Edit"
                                                    data-id="{{ $item->id }}" data-url="{{ route('apps.jenis-dokumen.show', $item->id) }}" onclick="editData(this.dataset.id, this.dataset.url)"
                                                    class="btn btn-outline-primary btn-sm mx-1 my-1">
                                                    <i class="bx bx-edit-alt"></i>
                                                </button>
                                            @endcan
                                            @can('delete-jenis-dokumen')
                                                <button
                                                    data-id="{{ $item->id }}" data-url="{{ route('apps.jenis-dokumen.delete', $item->id) }}" onclick="hapusJenisDokumen(this.dataset.id, this.dataset.url)"
                                                    title="Hapus" class="btn btn-outline-dark btn-sm mx-1 my-1">
                                                    <i class="bx bx-trash"></i>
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

    @include('administrator.jenis-dokumen.partials.modal')
@endsection

@push('css')
    @include('administrator.layout.partials.assets.datatables-css')
@endpush

@push('vendor')
    @include('administrator.layout.partials.assets.datatables-js')
@endpush
