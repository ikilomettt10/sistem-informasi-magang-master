@extends('administrator.layout.main')

@section('content')
    <div class="row">
        <div class="col-md-12 col-sm-12 col-g-12">
            <div class="card">
                <div class="card-body">
                    @include('administrator.layout.partials.flash-alerts')
                    @if (($notifPengunduranUnread ?? collect())->isNotEmpty())
                        @include('administrator.pendaftaran-magang-mahasiswa.partials.banner-pengunduran', [
                            'notifPengunduranUnread' => $notifPengunduranUnread,
                        ])
                    @endif
                    @if (session('info'))
                        <div class="alert alert-info alert-dismissible fade show" role="alert">
                            <i class="mdi mdi-information-outline me-2"></i> {{ session('info') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <ul class="nav nav-tabs nav-tabs-custom nav-tabs-scrollable mb-3" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link {{ ($tab ?? 'pendaftaran') === 'pendaftaran' ? 'active' : '' }}"
                                href="{{ route('apps.pendaftaran-magang-mahasiswa', ['tab' => 'pendaftaran']) }}">
                                Pendaftaran Magang
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ ($tab ?? '') === 'undangan' ? 'active' : '' }}"
                                href="{{ route('apps.pendaftaran-magang-mahasiswa', ['tab' => 'undangan']) }}">
                                Undangan Kelompok
                            </a>
                        </li>
                    </ul>

                    @if (($tab ?? 'pendaftaran') === 'undangan')
                        <div class="table-responsive">
                            <table class="table table-striped" id="datatable"
                                data-empty-table="Belum ada undangan kelompok Magang.">
                                <thead>
                                    <tr>
                                        <th width="5%">No</th>
                                        <th>Nama Perusahaan</th>
                                        <th>Nama Mahasiswa yang Mengundang</th>
                                        <th width="18%">Status Undangan</th>
                                        <th width="10%">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($undanganList as $undangan)
                                        @php
                                            $statusKey = $undangan->status === 'dibatalkan' ? 'ditolak' : $undangan->status;
                                            $statusMeta = match ($statusKey) {
                                                'menunggu' => ['label' => 'Menunggu', 'class' => 'bg-warning-subtle text-warning'],
                                                'diterima' => ['label' => 'Diterima', 'class' => 'bg-success-subtle text-success'],
                                                default => ['label' => 'Ditolak', 'class' => 'bg-danger-subtle text-danger'],
                                            };
                                        @endphp
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $undangan->kelompokMagang?->perusahaan?->nama_perusahaan ?? '-' }}</td>
                                            <td>{{ $undangan->pengirim?->nama_mhs ?? '-' }}</td>
                                            <td>
                                                <span class="badge rounded-pill {{ $statusMeta['class'] }}">
                                                    {{ $statusMeta['label'] }}
                                                </span>
                                            </td>
                                            <td>
                                                <a href="{{ route('apps.pendaftaran-magang-mahasiswa.undangan.show', $undangan) }}"
                                                    class="btn btn-sm btn-outline-warning mx-1 my-1" title="Detail">
                                                    <i class="bx bx-show"></i> Detail
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-striped" id="datatable"
                                data-empty-table="Belum ada pendaftaran Magang. Pilih perusahaan di menu Daftar Perusahaan untuk memulai pendaftaran.">
                                <thead>
                                    <tr>
                                        <th width="5%">No</th>
                                        <th>Perusahaan Magang</th>
                                        <th width="18%">Jumlah Anggota Kelompok</th>
                                        <th width="18%">Status Pendaftaran</th>
                                        <th width="10%">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($pendaftaranList as $item)
                                        @php
                                            $perusahaan = $item->perusahaan;
                                            $status = pendaftaranMagangStatusLabel($item);
                                            $kuotaProdi = $idProdiMahasiswa
                                                ? $perusahaan?->perusahaanProdis?->firstWhere('id_program_studi', $idProdiMahasiswa)
                                                : null;
                                            $namaProdi = $kuotaProdi?->programStudi?->nama
                                                ?? $perusahaan?->perusahaanProdis?->first()?->programStudi?->nama
                                                ?? '-';
                                        @endphp
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>
                                                <div class="d-flex align-items-start perusahaan-list-row">
                                                    <div class="me-3 flex-shrink-0 perusahaan-list-logo">
                                                        @if ($perusahaan?->logo)
                                                            <a href="#" data-bs-toggle="modal"
                                                                data-bs-target="#logoModal-{{ $item->id }}">
                                                                <img src="{{ asset('storage/images/perusahaan/logo/' . $perusahaan->logo) }}"
                                                                    alt="{{ $perusahaan->nama_perusahaan }}" class="rounded-circle perusahaan-list-logo-img"
                                                                    style="width: 80px; height: 80px; cursor: pointer; object-fit: cover;">
                                                            </a>
                                                            <div class="modal fade" id="logoModal-{{ $item->id }}" tabindex="-1"
                                                                aria-labelledby="logoModalLabel-{{ $item->id }}" aria-hidden="true">
                                                                <div class="modal-dialog modal-dialog-centered">
                                                                    <div class="modal-content">
                                                                        <div class="modal-header">
                                                                            <h5 class="modal-title"
                                                                                id="logoModalLabel-{{ $item->id }}">
                                                                                {{ $perusahaan->nama_perusahaan }}</h5>
                                                                            <button type="button" class="btn-close"
                                                                                data-bs-dismiss="modal" aria-label="Close"></button>
                                                                        </div>
                                                                        <div class="modal-body text-center">
                                                                            <img src="{{ asset('storage/images/perusahaan/logo/' . $perusahaan->logo) }}"
                                                                                alt="{{ $perusahaan->nama_perusahaan }}"
                                                                                class="img-fluid rounded">
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        @else
                                                            <span
                                                                class="rounded-circle bg-light d-inline-flex align-items-center justify-content-center text-muted perusahaan-list-logo-img"
                                                                style="width: 80px; height: 80px;">
                                                                <i class="mdi mdi-domain font-size-24"></i>
                                                            </span>
                                                        @endif
                                                    </div>
                                                    <div>
                                                        <p class="m-0 small">
                                                            <span
                                                                class="badge rounded-pill bg-primary-subtle text-primary small">
                                                                {{ $namaProdi }}
                                                            </span>
                                                        </p>
                                                        <p class="fw-bold small font-size-14 m-0">
                                                            {{ $perusahaan->nama_perusahaan ?? '-' }}
                                                        </p>
                                                        <p class="m-0 small">
                                                            <strong>Alamat.</strong> {{ $perusahaan->alamat ?? '-' }}
                                                        </p>
                                                        <p class="m-0 small">
                                                            <strong>Email.</strong> {{ $perusahaan->email ?? '-' }} |
                                                            <strong>Nomor.</strong> {{ $perusahaan->telp ?? '-' }}
                                                        </p>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <p class="m-0 mb-0 fw-semibold text-dark">{{ $item->mahasiswas->count() }} orang</p>
                                                <p class="m-0 p-0 small text-muted">{{ $item->nama_kelompok }}</p>
                                            </td>
                                            <td>
                                                <span class="badge rounded-pill {{ $status['class'] }}">
                                                    {{ $status['label'] }}
                                                </span>
                                            </td>
                                            <td>
                                                <a href="{{ route('apps.pendaftaran-magang-mahasiswa.show', $item) }}"
                                                    class="btn btn-sm btn-outline-warning mx-1 my-1" title="Detail">
                                                    <i class="bx bx-show"></i> Detail
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

@if (session('undangan_bergabung'))
    @push('script')
        <div id="undangan-bergabung-alert"
            class="d-none"
            data-message="{{ 'Anda telah bergabung pada kelompok ' . session('undangan_bergabung') }}"></div>
    @endpush
@endif

@push('css')
    @include('administrator.layout.partials.assets.datatables-css')
@endpush

@push('vendor')
    @include('administrator.layout.partials.assets.datatables-js')
@endpush
