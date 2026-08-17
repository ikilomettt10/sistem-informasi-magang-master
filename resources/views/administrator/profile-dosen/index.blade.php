@extends('administrator.layout.main')

@section('content')
    <div class="row">
        <div class="col-md-12 col-sm-12 col-g-12">
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped" id="datatable">
                            <thead>
                                <tr>
                                    <th width="5%">No</th>
                                    <th>Nama Dosen</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($data as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>
                                            <div class="d-flex align-items-start">
                                                <div class="me-3">
                                                    <a href="#" data-bs-toggle="modal"
                                                        data-bs-target="#imageModal-{{ $item->id }}">
                                                        <img src="{{ userAvatarUrl($item->user->image ?? null, $item->nama_dosen) }}"
                                                            alt="Profile" class="rounded-circle"
                                                            style="width: 80px; height: 80px; cursor: pointer; object-fit: cover;">
                                                    </a>
                                                </div>
                                                <div class="modal fade" id="imageModal-{{ $item->id }}" tabindex="-1"
                                                    aria-labelledby="imageModalLabel-{{ $item->id }}" aria-hidden="true">
                                                    <div class="modal-dialog modal-dialog-centered">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title"
                                                                    id="imageModalLabel-{{ $item->id }}">
                                                                    {{ $item->nama_dosen }}</h5>
                                                                <button type="button" class="btn-close"
                                                                    data-bs-dismiss="modal" aria-label="Close"></button>
                                                            </div>
                                                            <div class="modal-body text-center">
                                                                <img src="{{ userAvatarUrl($item->user->image ?? null, $item->nama_dosen) }}"
                                                                    alt="Profile" class="img-fluid rounded">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div>
                                                    <p class="m-0 small">
                                                        <span
                                                            class="badge rounded-pill bg-primary-subtle text-primary small">
                                                            {{ $item->jurusan->nama ?? '-' }}
                                                        </span>
                                                    </p>
                                                    <p class="fw-bold small font-size-14 m-0">{{ $item->nama_dosen }}</p>
                                                    <p class="m-0 small">
                                                        <strong>NIDN.</strong> {{ $item->nidn ?? '-' }} |
                                                        <strong>{{ labelJenisNomorDosen($item->jenis_nomor) }}.</strong> {{ $item->nip ?? '-' }}
                                                    </p>
                                                    <p class="m-0 small">
                                                        <strong>Email.</strong> {{ $item->email ?? '-' }} |
                                                        <strong>Nomor.</strong> {{ $item->telp ?? '-' }}
                                                    </p>
                                                    <p class="m-0 small">
                                                        <strong>Bidang Keahlian :</strong>
                                                        {{ $item->bidang_keahlian ?? '-' }}
                                                    </p>
                                                </div>
                                            </div>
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
@endsection

@push('css')
    @include('administrator.layout.partials.assets.datatables-css')
@endpush

@push('vendor')
    @include('administrator.layout.partials.assets.datatables-js')
@endpush
