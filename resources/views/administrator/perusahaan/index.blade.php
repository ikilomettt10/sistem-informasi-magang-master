@extends('administrator.layout.main')

@section('content')
    <div class="row">
        <div class="col-md-12 col-sm-12 col-g-12">
            <div class="card">
                <div class="card-body">
                    @canany(['create-perusahaan', 'import-perusahaan'])
                        <div class="d-flex gap-2 mb-2">
                            @can('create-perusahaan')
                                <button onclick="tambahData()" class="btn btn-primary"><i class="fa fa-plus"></i> Tambah</button>
                            @endcan
                            @can('import-perusahaan')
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
                                    <th width="8%">Logo</th>
                                    <th>Nama</th>
                                    <th>Kontak</th>
                                    <th>Kuota</th>
                                    <th>Galeri</th>
                                    @canany(['update-perusahaan', 'delete-perusahaan'])
                                        <th width="15%">Aksi</th>
                                    @endcanany
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($perusahaan as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>
                                            @if ($item->logo)
                                                <img src="{{ asset('storage/images/perusahaan/logo/' . $item->logo) }}"
                                                    alt="Logo" class="rounded" width="48" height="48"
                                                    style="object-fit: cover;">
                                            @else
                                                <span class="text-muted small">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            <p class="m-0 mb-0 fw-semibold text-dark">{{ $item->nama_perusahaan }}</p>
                                            <p class="m-0 p-0 small text-muted">{{ Str::limit($item->alamat, 60) }}</p>
                                            @if ($item->hanya_individu)
                                                <span class="badge bg-warning-subtle text-warning">Individu</span>
                                            @endif
                                        </td>
                                        <td>
                                            <p class="m-0 mb-0 fw-semibold text-dark">{{ $item->email ?: '-' }}</p>
                                            <p class="m-0 p-0 small text-muted">{{ $item->telp }}</p>
                                        </td>
                                        <td>
                                            @php
                                                $terpakai = $item->kelompokMagangs->count();
                                                $sisaTampil = max(0, (int) $item->kuota_kelompok - $terpakai);
                                            @endphp
                                            <p class="m-0 mb-0 fw-semibold text-dark">{{ $sisaTampil }} /
                                                {{ $item->kuota_kelompok }}</p>
                                            <p class="m-0 p-0 small text-muted">Sisa / Kuota</p>
                                            @php
                                                $kelompokByProdi = $item->kelompokMagangs
                                                    ->groupBy(fn ($k) => $k->mahasiswaKetua?->id_program_studi)
                                                    ->filter(fn ($g, $id) => filled($id));
                                            @endphp
                                            @foreach ($kelompokByProdi as $prodiId => $kelompoks)
                                                <p class="m-0 p-0 small text-muted">
                                                    {{ $kelompoks->first()->mahasiswaKetua?->programStudi?->nama ?? '-' }}:
                                                    {{ $kelompoks->count() }}
                                                </p>
                                            @endforeach
                                        </td>
                                        <td>{{ $item->galeris_count }} foto</td>
                                        @canany(['update-perusahaan', 'delete-perusahaan'])
                                            <td>
                                                @can('update-perusahaan')
                                                    <button title="Edit"
                                                        data-id="{{ $item->id }}" data-url="{{ route('apps.perusahaan.show', $item->id) }}" onclick="editData(this.dataset.id, this.dataset.url)"
                                                        class="btn btn-outline-primary btn-sm mx-1 my-1">
                                                        <i class="bx bx-edit-alt"></i>
                                                    </button>
                                                @endcan
                                                @can('delete-perusahaan')
                                                    <button
                                                        data-id="{{ $item->id }}" data-url="{{ route('apps.perusahaan.delete', $item->id) }}" onclick="hapusPerusahaan(this.dataset.id, this.dataset.url)"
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

    @include('administrator.perusahaan.partials.modal')
@endsection

@push('css')
    @include('administrator.layout.partials.assets.datatables-css')
@endpush

@push('vendor')
    @include('administrator.layout.partials.assets.datatables-js')
    @include('administrator.layout.partials.assets.tinymce')
@endpush
