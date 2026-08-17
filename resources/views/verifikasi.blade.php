@extends('administrator.layout.base')

@push('css')
    <style>
        .info-label {
            color: #8687a7;
            width: 160px;
            flex-shrink: 0;
            font-size: 13px;
        }
        .info-value {
            font-weight: 600;
            color: #343a40;
            font-size: 13px;
        }
        .info-row {
            display: flex;
            padding: 8px 0;
            border-bottom: 1px solid #f0f0f0;
        }
        .info-row:last-child {
            border-bottom: none;
        }
        .approve-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 0;
            border-bottom: 1px solid #f0f0f0;
        }
        .approve-item:last-child {
            border-bottom: none;
        }
        .badge-approved {
            background: #e8f7ee;
            color: #1a8a4a;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            white-space: nowrap;
        }
        .section-label {
            font-size: 11px;
            text-transform: uppercase;
            color: #8687a7;
            letter-spacing: .5px;
            font-weight: 600;
        }
        .verify-status-tag {
            display: inline-block;
            padding: 3px 14px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: .5px;
            margin-bottom: 6px;
        }
        .verify-status-tag.valid {
            background: rgba(255,255,255,.22);
            color: #fff;
            border: 1px solid rgba(255,255,255,.4);
        }
        .verify-status-tag.invalid {
            background: rgba(231,76,60,.3);
            color: #ffd5d0;
            border: 1px solid rgba(231,76,60,.5);
        }
    </style>
@endpush

@section('app')
    <div class="account-pages my-5 pt-sm-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8 col-lg-6 col-xl-6">

                    <div class="card overflow-hidden">
                        <div class="bg-login text-center">
                            <div class="bg-login-overlay"></div>
                            <div class="position-relative">
                                @if ($valid)
                                    <span class="verify-status-tag valid">DOKUMEN TERVERIFIKASI</span>
                                @else
                                    <span class="verify-status-tag invalid">DOKUMEN TIDAK VALID</span>
                                @endif
                                <p class="text-white-50 mb-0">
                                    @if ($valid)
                                        Dokumen ini asli dan resmi diterbitkan oleh
                                    @else
                                        Token tidak ditemukan atau belum disetujui lengkap
                                    @endif
                                </p>
                                <h5 class="text-white font-size-20">{{ getSetting('app_name') }}</h5>
                                <a href="{{ route('login') }}" class="logo logo-admin mt-4">
                                    <img src="{{ asset('storage/images/settings/' . getSetting('app_logo')) }}"
                                        alt="{{ getSetting('app_name') }}" height="60">
                                </a>
                            </div>
                        </div>

                        <div class="card-body pt-5">
                            <div class="p-2">

                                @if ($valid)

                                    <div class="mb-4">
                                        <p class="section-label mb-2">Informasi Dokumen</p>
                                        <div class="info-row">
                                            <span class="info-label">Jenis Dokumen</span>
                                            <span class="info-value">Rekapitulasi Nilai Magang</span>
                                        </div>
                                        <div class="info-row">
                                            <span class="info-label">Nama Mahasiswa</span>
                                            <span class="info-value">{{ $mahasiswa->nama_mhs ?? '-' }}</span>
                                        </div>
                                        <div class="info-row">
                                            <span class="info-label">NIM</span>
                                            <span class="info-value">{{ $mahasiswa->nim ?? '-' }}</span>
                                        </div>
                                        <div class="info-row">
                                            <span class="info-label">Program Studi</span>
                                            <span class="info-value">{{ $mahasiswa->programStudi->nama ?? '-' }}</span>
                                        </div>
                                        <div class="info-row">
                                            <span class="info-label">Lokasi Magang</span>
                                            <span class="info-value">{{ $mahasiswa->kelompokMagang?->perusahaan?->nama_perusahaan ?? '-' }}</span>
                                        </div>
                                        <div class="info-row">
                                            <span class="info-label">Nilai Akhir</span>
                                            <span class="info-value">{{ $rekapitulasi->total_keseluruhan_nilai ?? '-' }}</span>
                                        </div>
                                        <div class="info-row">
                                            <span class="info-label">Diterbitkan</span>
                                            <span class="info-value">
                                                {{ $rekapitulasi->token_generated_at?->locale('id')->translatedFormat('d F Y, H:i') ?? '-' }}
                                            </span>
                                        </div>
                                    </div>

                                    <p class="section-label mb-2">Status Persetujuan</p>

                                    <div class="approve-item">
                                        <div class="flex-1">
                                            <div class="fw-semibold font-size-14">
                                                Dosen Pembimbing
                                                @if (!empty($dosenPembimbing))
                                                    — {{ $dosenPembimbing->nama_dosen ?? '' }}
                                                @endif
                                            </div>
                                            <div class="text-muted font-size-12">
                                                {{ $rekapitulasi->approved_by_dospem?->locale('id')->translatedFormat('d F Y, H:i') }}
                                            </div>
                                        </div>
                                        <span class="badge-approved">Disetujui</span>
                                    </div>

                                    <div class="approve-item">
                                        <div class="flex-1">
                                            <div class="fw-semibold font-size-14">
                                                Koordinator Magang
                                                @if ($koordinatorMagang)
                                                    — {{ $koordinatorMagang->userable->nama_dosen ?? '' }}
                                                @endif
                                            </div>
                                            <div class="text-muted font-size-12">
                                                {{ $rekapitulasi->approved_by_koormagang?->locale('id')->translatedFormat('d F Y, H:i') }}
                                            </div>
                                        </div>
                                        <span class="badge-approved">Disetujui</span>
                                    </div>

                                    <div class="approve-item">
                                        <div class="flex-1">
                                            <div class="fw-semibold font-size-14">
                                                Koordinator Program Studi
                                                @if ($koordinatorProdi)
                                                    — {{ $koordinatorProdi->userable->nama_dosen ?? '' }}
                                                @endif
                                            </div>
                                            <div class="text-muted font-size-12">
                                                {{ $rekapitulasi->approved_by_koorprodi?->locale('id')->translatedFormat('d F Y, H:i') }}
                                            </div>
                                        </div>
                                        <span class="badge-approved">Disetujui</span>
                                    </div>

                                    <div class="text-center mt-4 pt-3 border-top">
                                        <p class="text-muted font-size-12 mb-0">
                                            Token: <code>{{ $rekapitulasi->document_token }}</code>
                                        </p>
                                    </div>

                                @else

                                    <div class="text-center py-2">
                                        <p class="text-muted mb-1 font-size-13">Token yang dicari:</p>
                                        <code class="font-size-13">{{ $token }}</code>
                                        <p class="text-muted mt-3 font-size-13 mb-0">
                                            Pastikan Anda memindai QR code dari dokumen resmi yang diterbitkan oleh sistem.<br>
                                            Jika Anda merasa ini adalah kesalahan, hubungi administrator.
                                        </p>
                                    </div>

                                @endif

                            </div>
                        </div>
                    </div>

                    <div class="mt-5 text-center">
                        <p>{{ getSetting('app_copyright') }}</p>
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection
