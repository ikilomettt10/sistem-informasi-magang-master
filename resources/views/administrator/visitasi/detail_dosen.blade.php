@extends('administrator.layout.main')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Visitasi: {{ $dosen->nama_dosen }}</h5>
                    <a href="{{ route('apps.visitasi') }}" class="btn btn-sm btn-secondary">
                        <i class="bx bx-arrow-back"></i> Kembali
                    </a>
                </div>

                <div class="card-body">
                    @if ($dosen->visitasis->isEmpty())
                        <div class="text-center text-muted py-5">
                            <i class='bx bx-buildings fs-1 d-block mb-2'></i>
                            <p>Belum ada assignment visitasi untuk dosen ini.</p>
                        </div>
                    @else
                        <ul class="nav nav-tabs nav-tabs-custom nav-tabs-scrollable mb-3" role="tablist">
                            @foreach ($dosen->visitasis as $index => $visitasi)
                                <li class="nav-item">
                                    <a class="nav-link @if ($index === 0) active @endif" data-bs-toggle="tab"
                                        href="#tab{{ $visitasi->id }}" role="tab">
                                        {{ $visitasi->perusahaan->nama_perusahaan }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>

                        <div class="tab-content">
                            @foreach ($dosen->visitasis as $index => $visitasi)
                                <div class="tab-pane fade @if ($index === 0) show active @endif"
                                    id="tab{{ $visitasi->id }}" role="tabpanel">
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
                                                    <div class="text-break">: {{ $visitasi->dosen->nama_dosen }}</div>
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
                                        @if (in_array(activeRole(), ['Koordinator_Magang', 'Super_Admin']))
                                            {{-- Badge publish --}}
                                            @if ($visitasi->published_at)
                                                <span class="badge bg-primary rounded-pill px-3 py-2 d-flex align-items-center me-auto">
                                                    <i class="bx bx-send me-1"></i>
                                                    Dipublish {{ \Carbon\Carbon::parse($visitasi->published_at)->format('d/m/Y H:i') }}
                                                </span>
                                            @else
                                                <span class="badge bg-secondary rounded-pill px-3 py-2 d-flex align-items-center me-auto">
                                                    <i class="bx bx-time me-1"></i> Belum Dipublish
                                                </span>
                                            @endif

                                            <button onclick="editVisitasi({{ $visitasi->id }})"
                                                class="btn btn-secondary btn-sm">
                                                <i class='bx bx-edit-alt'></i> Edit Data
                                            </button>

                                            {{-- Publish / Unpublish --}}
                                            @if (! $visitasi->published_at)
                                                <button onclick="publishVisitasi({{ $visitasi->id }})"
                                                    class="btn btn-primary btn-sm">
                                                    <i class='bx bx-send'></i> Publish
                                                </button>
                                            @elseif ($visitasi->status_visitasi !== 'selesai')
                                                <button onclick="unpublishVisitasi({{ $visitasi->id }})"
                                                    class="btn btn-warning btn-sm">
                                                    <i class='bx bx-undo'></i> Unpublish
                                                </button>
                                            @endif

                                            @if ($visitasi->status_visitasi === 'ditugaskan')
                                                <button onclick="hapusAssignment({{ $visitasi->id }})"
                                                    class="btn btn-danger btn-sm">
                                                    <i class='bx bx-trash'></i> Hapus
                                                </button>
                                            @endif
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    @include('administrator.visitasi.partials.modal_edit')
@endsection
