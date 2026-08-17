@extends('administrator.layout.main')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Visitasi: {{ $visitasi->perusahaan->nama_perusahaan }}</h5>
                    <a href="{{ route('apps.visitasi') }}" class="btn btn-sm btn-secondary">
                        <i class="bx bx-arrow-back"></i> Kembali
                    </a>
                </div>

                <div class="card-body">
                    @include('administrator.layout.partials.flash-alerts')
                    @include('administrator.visitasi.partials.card_info', ['visitasi' => $visitasi])

                    <hr class="my-3">

                    <div class="row">
                        <div class="col-md-4">
                            <div class="fw-bold mb-2">Informasi Kelompok</div>
                            <div class="small">
                                <div class="d-flex mb-2">
                                    <div class="text-muted flex-shrink-0" style="width: 116px">Nama Kelompok</div>
                                    <div class="text-break">: {{ $visitasi->kelompokMagang?->nama_kelompok ?? '-' }}</div>
                                </div>
                                <div class="d-flex mb-2">
                                    <div class="text-muted flex-shrink-0" style="width: 116px">Dosen Pembimbing</div>
                                    <div class="text-break">: {{ $visitasi->kelompokMagang?->dosen?->nama_dosen ?? '-' }}</div>
                                </div>
                                <div class="d-flex mb-2">
                                    <div class="text-muted flex-shrink-0" style="width: 116px">Jumlah Mahasiswa</div>
                                    <div class="text-break">: {{ $visitasi->kelompokMagang?->mahasiswas?->count() ?? 0 }} orang</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="fw-bold mb-2">Informasi Visitasi</div>
                            <div class="small">
                                <div class="d-flex mb-2">
                                    <div class="text-muted flex-shrink-0" style="width: 80px">Visitor</div>
                                    <div class="text-break">: {{ $visitasi->dosen->nama_dosen ?? '-' }}</div>
                                </div>
                                <div class="d-flex mb-2">
                                    <div class="text-muted flex-shrink-0" style="width: 80px">Penugasan</div>
                                    <div class="text-break">: {{ \Carbon\Carbon::parse($visitasi->tanggal_penugasan)->format('d/m/Y') }}</div>
                                </div>
                                <div class="d-flex mb-2">
                                    <div class="text-muted flex-shrink-0" style="width: 80px">Pelaksanaan</div>
                                    <div class="text-break">:
                                        @if ($visitasi->tanggal_visitasi)
                                            {{ \Carbon\Carbon::parse($visitasi->tanggal_visitasi)->format('d/m/Y') }}
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </div>
                                </div>
                                <div class="d-flex">
                                    <div class="text-muted flex-shrink-0" style="width: 80px">Status</div>
                                    <div>
                                        @switch($visitasi->status_visitasi)
                                            @case('ditugaskan')
                                                <span class="badge bg-secondary rounded-pill px-3 py-1">Ditugaskan</span>
                                            @break
                                            @case('selesai')
                                                <span class="badge bg-success rounded-pill px-3 py-1">Selesai</span>
                                            @break
                                        @endswitch
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 mt-3 mt-md-0">
                            <div class="fw-bold mb-2">Catatan</div>
                            <div class="small text-muted text-break">
                                @if ($visitasi->catatan)
                                    {{ $visitasi->catatan }}
                                @else
                                    <em>Belum ada catatan.</em>
                                @endif
                            </div>
                        </div>
                    </div>

                    @if ($visitasi->dokumentasi_visitasi)
                        <hr class="my-3">

                        <div class="fw-bold mb-2">Dokumentasi</div>
                        <div class="overflow-auto p-2" style="margin: -8px;">
                            <div class="d-flex flex-nowrap gap-2">
                                @foreach ($visitasi->dokumentasi_urls as $url)
                                    <a href="{{ $url }}" target="_blank" class="flex-shrink-0">
                                        <img src="{{ $url }}" alt="Dokumentasi"
                                            style="width: 100px; height: 80px; object-fit: cover; border-radius: 4px;">
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div class="d-flex justify-content-end gap-2 mt-3">
                        <button type="button" id="btnInputVisitasi"
                            class="btn btn-{{ $visitasi->status_visitasi === 'ditugaskan' ? 'primary' : 'warning' }} btn-sm">
                            <i class="bx bx-{{ $visitasi->status_visitasi === 'ditugaskan' ? 'plus' : 'edit-alt' }}"></i>
                            {{ $visitasi->status_visitasi === 'ditugaskan' ? 'Input Visitasi' : 'Edit Visitasi' }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('administrator.visitasi.partials.modal_input_visitasi')
    <div id="visitasi-detail-meta" class="d-none"
        data-id="{{ $visitasi->id }}"
        data-status="{{ $visitasi->status_visitasi }}"></div>
@endsection
