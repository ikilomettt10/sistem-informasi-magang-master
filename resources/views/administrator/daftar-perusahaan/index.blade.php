@extends('administrator.layout.main')

@section('content')
    <div class="row">
        <div class="col-md-12 col-sm-12 col-g-12">
            <div class="card">
                <div class="card-body">
                    @include('administrator.layout.partials.flash-alerts')
                    <div class="table-responsive">
                        <table class="table table-striped" id="datatable"
                            data-empty-table="Belum ada perusahaan tersedia.">
                            <thead>
                                <tr>
                                    <th width="5%">No</th>
                                    <th>Perusahaan</th>
                                    <th width="18%">Kuota Kelompok Magang</th>
                                    <th width="10%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($perusahaan as $item)
                                    @php
                                        $totalKuota = (int) ($item->kuota_kelompok ?? 0);
                                        $sisaKuota = max(0, $totalKuota - (int) ($item->kelompok_magangs_count ?? 0));
                                    @endphp
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>
                                            <div class="d-flex align-items-start perusahaan-list-row">
                                                <div class="me-3 flex-shrink-0 perusahaan-list-logo">
                                                    @if ($item->logo)
                                                        <a href="#" data-bs-toggle="modal"
                                                            data-bs-target="#logoModal-{{ $item->id }}">
                                                            <img src="{{ asset('storage/images/perusahaan/logo/' . $item->logo) }}"
                                                                alt="{{ $item->nama_perusahaan }}" class="rounded-circle perusahaan-list-logo-img"
                                                                style="width: 80px; height: 80px; cursor: pointer; object-fit: cover;">
                                                        </a>
                                                        <div class="modal fade" id="logoModal-{{ $item->id }}" tabindex="-1"
                                                            aria-labelledby="logoModalLabel-{{ $item->id }}" aria-hidden="true">
                                                            <div class="modal-dialog modal-dialog-centered">
                                                                <div class="modal-content">
                                                                    <div class="modal-header">
                                                                        <h5 class="modal-title"
                                                                            id="logoModalLabel-{{ $item->id }}">
                                                                            {{ $item->nama_perusahaan }}</h5>
                                                                        <button type="button" class="btn-close"
                                                                            data-bs-dismiss="modal" aria-label="Close"></button>
                                                                    </div>
                                                                    <div class="modal-body text-center">
                                                                        <img src="{{ asset('storage/images/perusahaan/logo/' . $item->logo) }}"
                                                                            alt="{{ $item->nama_perusahaan }}"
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
                                                    <p class="m-0 small d-flex flex-wrap align-items-center gap-1">
                                                        @if ($item->hanya_individu)
                                                            <span class="badge rounded-pill bg-warning-subtle text-warning small">
                                                                Hanya menerima 1 orang
                                                            </span>
                                                        @endif
                                                    </p>
                                                    <p class="fw-bold small font-size-14 m-0">{{ $item->nama_perusahaan }}</p>
                                                    <p class="m-0 small">
                                                        <strong>Alamat.</strong> {{ $item->alamat ?? '-' }}
                                                    </p>
                                                    <p class="m-0 small">
                                                        <strong>Email.</strong> {{ $item->email ?? '-' }} |
                                                        <strong>Nomor.</strong> {{ $item->telp ?? '-' }}
                                                    </p>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <p class="m-0 mb-0 fw-semibold text-dark">{{ $sisaKuota }} / {{ $totalKuota }}</p>
                                            <p class="m-0 p-0 small text-muted">Sisa / Kuota</p>
                                        </td>
                                        <td>
                                            <a href="{{ route('apps.daftar-perusahaan.show', $item->id) }}"
                                                class="btn btn-sm btn-outline-warning mx-1 my-1" title="Detail">
                                                <i class="bx bx-show"></i> Detail
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('css')
    @include('administrator.layout.partials.assets.datatables-css')
@endpush

@push('vendor')
    @include('administrator.layout.partials.assets.datatables-js')
@endpush
