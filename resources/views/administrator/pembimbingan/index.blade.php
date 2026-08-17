@extends('administrator.layout.main')

@section('content')
    {{-- Meta untuk batasan tanggal input (dibaca oleh mod_pembimbingan.js) --}}
    <div id="pembimbingan-meta" style="display:none;"
        data-mulai-magang="{{ $mulaiMagang ?? '' }}"
        data-akhir-magang="{{ $akhirMagang ?? '' }}">
    </div>

    @if (activeRole() === 'Mahasiswa' && isset($terdaftarPerusahaan) && !$terdaftarPerusahaan)
        {{-- Mahasiswa belum terdaftar --}}
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex flex-column flex-md-row justify-content-between mb-2"
                            style="border-bottom: 1px solid #dee2e6; padding-bottom: 1rem;">
                            <div>
                                <h4 class="card-title mb-1">Data Pembimbingan</h4>
                                <p class="card-title-desc mb-0">
                                    Daftar seluruh catatan pembimbingan dengan dosen pembimbing.
                                </p>
                            </div>
                        </div>
                        <div class="text-center py-5">
                            <i class="mdi mdi-account-tie-outline text-muted" style="font-size: 3rem;"></i>
                            <h5 class="mt-3 mb-2">Anda Belum memiliki dosen pembimbing</h5>
                            <p class="text-muted mb-4">
                                anda belum bisa membuat bimbingan, Tunggu hingga koordinator magang menunjuk dosen pembimbing anda
                            </p>
                            <a href="{{ route('apps.pendaftaran-magang-mahasiswa') }}" class="btn btn-primary">
                                <i class="mdi mdi-briefcase-outline me-1"></i> Pendaftaran Magang
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="row">
            {{-- Card Info Mahasiswa (hanya saat dosen/koordinator lihat detail mahasiswa tertentu) --}}
            @isset($mahasiswa)
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="page-card-header">
                                <div>
                                    <h4 class="card-title mb-1">Informasi Mahasiswa</h4>
                                </div>
                            </div>

                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <table class="table table-sm table-borderless">
                                        <tr>
                                            <td style="width: 150px;"><strong>NIM</strong></td>
                                            <td>: {{ $mahasiswa->nim }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Nama</strong></td>
                                            <td>: {{ $mahasiswa->nama_mhs }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Kelas</strong></td>
                                            <td>: {{ $mahasiswa->kelas }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Program Studi</strong></td>
                                            <td>: {{ $mahasiswa->programStudi->nama ?? '-' }}</td>
                                        </tr>
                                    </table>
                                </div>
                                <div class="col-md-6">
                                    <table class="table table-sm table-borderless">
                                        <tr>
                                            <td style="width: 150px;"><strong>Dosen Pembimbing</strong></td>
                                            <td>: {{ $mahasiswa->kelompokMagang->dosen->nama_dosen ?? '-' }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Total Pembimbingan</strong></td>
                                            <td>:
                                                <span class="badge bg-info">{{ $totalDisetujui }}/{{ $totalPembimbingans }}</span>
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endisset

            {{-- Card Tabel Pembimbingan --}}
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        @include('administrator.layout.partials.flash-alerts')
                        <div class="page-card-header">
                            <div>
                                <h4 class="card-title mb-1">Data Pembimbingan</h4>
                                <p class="card-title-desc mb-0">
                                    Daftar seluruh catatan pembimbingan dengan dosen pembimbing.
                                </p>
                            </div>
                            <div class="page-card-header-actions">
                                @include('administrator.pembimbingan.partials.pembimbingan-action-buttons')
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table id="datatable" class="table table-striped table-bordered"
                                data-empty-table="Belum ada pembimbingan.">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Tanggal</th>
                                        <th>Catatan</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($pembimbingans as $pembimbingan)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ \Carbon\Carbon::parse($pembimbingan->tanggal)->format('d/m/Y') }}</td>
                                            <td title="{{ $pembimbingan->catatan_mahasiswa }}">
                                                {{ Str::limit($pembimbingan->catatan_mahasiswa, 60) }}
                                            </td>
                                            <td>
                                                <span class="badge bg-{{ strtolower($pembimbingan->status_validasi) === 'disetujui' ? 'success' : 'warning' }}">
                                                    {{ ucfirst($pembimbingan->status_validasi) }}
                                                </span>
                                            </td>
                                            <td>
                                                <button title="Lihat Detail"
                                                    data-id="{{ $pembimbingan->id }}"
                                                    data-url="{{ route('apps.pembimbingan.show', $pembimbingan->id) }}"
                                                    onclick="lihatData(this.dataset.id, this.dataset.url)"
                                                    class="btn btn-outline-info btn-sm mx-1 my-1">
                                                    <i class="bx bx-show"></i> Detail
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        @include('administrator.pembimbingan.partials.modal-cetak')
                        @include('administrator.pembimbingan.partials.modal')
                    </div>
                </div>
            </div>
        </div>
    @endif {{-- end terdaftarPerusahaan --}}
@endsection

@push('css')
    @include('administrator.layout.partials.assets.datatables-css')
@endpush

@push('vendor')
    @include('administrator.layout.partials.assets.datatables-js')
@endpush

@push('styles')
    <style>
        #detail_catatan_mahasiswa,
        #detail_catatan_dosen {
            white-space: pre-line;
        }
    </style>
@endpush
