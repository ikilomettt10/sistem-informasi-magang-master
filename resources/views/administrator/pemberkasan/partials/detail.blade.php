@php
    $isMahasiswaView = $isMahasiswaView ?? false;
    $verifierRole = $verifierRole ?? null;
    $akhirContext = $akhirContext ?? [
        'window_aktif' => false,
        'can_ajukan' => false,
        'can_upload_any' => false,
        'diajukan' => false,
        'uploaded' => 0,
        'total' => 0,
    ];
@endphp

<div class="card detail-page">
    <div class="card-body">
        <div class="d-flex flex-column flex-sm-row gap-2 detail-page-header">
            <div class="min-w-0 flex-grow-1">
                <h5 class="fw-bold mb-1 text-break">{{ $dataMagang->judul ?? '-' }}</h5>
                <div class="small detail-meta">
                    <span><strong class="text-primary">{{ $dataMagang->institusi ?? 'Politeknik Negeri Banyuwangi' }}</strong> -
                        {{ $dataMagang->periode ?? '-' }}</span>
                </div>
            </div>
        </div>
        <hr style="border: 1.5px solid #a1a1a1;">
        <h5 class="fw-bold m-0">Informasi</h5>
        <p class="detail-subtitle mb-0 small">Informasi umum terkait magang kerja industri</p>
        <hr>
        <div class="table-responsive">
        <table class="detail-info-table w-100" cellpadding="4">
            <tr>
                <th>Nama Mahasiswa</th>
                <td>:</td>
                <td>{{ $dataMagang->nama_mahasiswa ?? '-' }}</td>
            </tr>
            <tr>
                <th>NIM</th>
                <td>:</td>
                <td>{{ $dataMagang->nim ?? '-' }}</td>
            </tr>
            <tr>
                <th>Jurusan</th>
                <td>:</td>
                <td>{{ $dataMagang->jurusan ?? '-' }}</td>
            </tr>
            <tr>
                <th>Program Studi</th>
                <td>:</td>
                <td>{{ $dataMagang->program_studi ?? '-' }}</td>
            </tr>
            <tr>
                <th>Perusahaan Magang</th>
                <td>:</td>
                <td>{{ $dataMagang->perusahaan_magang ?? '-' }}</td>
            </tr>
            <tr>
                <th>Dosen Pembimbing</th>
                <td>:</td>
                <td>{{ $dataMagang->dosen_pembimbing ?? '-' }}</td>
            </tr>
            <tr>
                <th>Pembimbing Lapang</th>
                <td>:</td>
                <td>{{ $dataMagang->pembimbing_lapang ?? '-' }}</td>
            </tr>
            <tr>
                <th>Judul Laporan Magang</th>
                <td>:</td>
                <td>{{ $dataMagang->judul_laporan_magang ?? '-' }}</td>
            </tr>
        </table>
        </div>
        <br><br>
        <div class="d-flex flex-column flex-md-row progress-steps-mobile">
            @foreach ($progressSteps as $step)
                <div class="w-100 px-3 px-md-4 py-3 fw-bold text-center border-top {{ $step['border_class'] }} progress-step-item">
                    <i class="bx {{ $step['icon_class'] }}"></i>
                    {{ $step['label'] }}
                    <br>
                    @if ($step['status_text'] !== '')
                        <span class="small">{{ $step['status_text'] }}</span>
                    @endif
                </div>
            @endforeach
        </div>
        <br><br>
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-start gap-2">
            <div>
                <h5 class="fw-bold m-0">Dokumen - Dokumen</h5>
                <p class="detail-subtitle small mb-0">Semua dokumen - dokumen pendukung magang kerja industri</p>
            </div>
            @if (($akhirContext['can_verifikasi'] ?? false) && ($verifierRole ?? null))
                <button type="button"
                    class="btn btn-success btn-sm flex-shrink-0"
                    id="btnVerifikasiSemuaBerkasAkhir"
                    data-url="{{ route('apps.pemberkasan.verifikasi-akhir-semua', $detailMahasiswa) }}">
                    <i class="mdi mdi-check-all me-1"></i> Verifikasi Semua berkas
                </button>
            @endif
        </div>
        <hr>
        <div class="accordion" id="accordionPemberkasan">
            <div class="accordion-item">
                <h2 class="accordion-header" id="HeadingPendaftaranMagang">
                    <button class="accordion-button {{ ($akhirContext['window_aktif'] ?? false) || ($akhirContext['has_revisi'] ?? false) || ($akhirContext['diajukan'] ?? false) ? 'collapsed' : '' }}" type="button" data-bs-toggle="collapse"
                        data-bs-target="#collapsePendaftaranMagang" aria-expanded="{{ ($akhirContext['window_aktif'] ?? false) || ($akhirContext['has_revisi'] ?? false) || ($akhirContext['diajukan'] ?? false) ? 'false' : 'true' }}"
                        aria-controls="collapsePendaftaranMagang">
                        Pemberkasan Pendaftaran Tahap 1
                    </button>
                </h2>
                <div id="collapsePendaftaranMagang" class="accordion-collapse collapse {{ ($akhirContext['window_aktif'] ?? false) || ($akhirContext['has_revisi'] ?? false) || ($akhirContext['diajukan'] ?? false) ? '' : 'show' }}"
                    aria-labelledby="HeadingPendaftaranMagang" data-bs-parent="#accordionPemberkasan">
                    <div class="accordion-body">
                        @include('administrator.pemberkasan.partials.document-grid', [
                            'jenisFilter' => ['pendaftaran'],
                            'tahapFilter' => ['tahap_1'],
                        ])
                    </div>
                </div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header" id="HeadingPendaftaranTahap2">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#collapsePendaftaranTahap2" aria-expanded="false" aria-controls="collapsePendaftaranTahap2">
                        Pemberkasan Pendaftaran Tahap 2
                    </button>
                </h2>
                <div id="collapsePendaftaranTahap2" class="accordion-collapse collapse" aria-labelledby="HeadingPendaftaranTahap2"
                    data-bs-parent="#accordionPemberkasan">
                    <div class="accordion-body">
                        @include('administrator.pemberkasan.partials.document-grid', [
                            'jenisFilter' => ['pendaftaran'],
                            'tahapFilter' => ['tahap_2'],
                        ])
                    </div>
                </div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header" id="HeadingPemberkasanAkhir">
                    <button class="accordion-button {{ ($akhirContext['window_aktif'] ?? false) || ($akhirContext['has_revisi'] ?? false) || ($akhirContext['diajukan'] ?? false) ? '' : 'collapsed' }}" type="button" data-bs-toggle="collapse"
                        data-bs-target="#collapsePemberkasanAkhir" aria-expanded="{{ ($akhirContext['window_aktif'] ?? false) || ($akhirContext['has_revisi'] ?? false) || ($akhirContext['diajukan'] ?? false) ? 'true' : 'false' }}"
                        aria-controls="collapsePemberkasanAkhir">
                        Pemberkasan Akhir
                    </button>
                </h2>
                <div id="collapsePemberkasanAkhir" class="accordion-collapse collapse {{ ($akhirContext['window_aktif'] ?? false) || ($akhirContext['has_revisi'] ?? false) || ($akhirContext['diajukan'] ?? false) ? 'show' : '' }}"
                    aria-labelledby="HeadingPemberkasanAkhir" data-bs-parent="#accordionPemberkasan">
                    <div class="accordion-body"
                        data-upload-url="{{ $uploadAkhirUrl ?? '' }}"
                        data-ajukan-url="{{ $ajukanAkhirUrl ?? '' }}"
                        data-verifikasi-url="{{ $verifikasiAkhirUrl ?? '' }}"
                        data-csrf="{{ csrf_token() }}">
                        @if ($isMahasiswaView)
                            <div class="alert alert-light border mb-3">
                                Progress: <strong>{{ $akhirContext['uploaded'] }}/{{ $akhirContext['total'] }}</strong>
                                dokumen
                                @if ($akhirContext['diajukan'])
                                    · <span class="text-success">Sudah diajukan</span>
                                @elseif ($akhirContext['window_aktif'])
                                    · Masa pemberkasan aktif
                                @else
                                    · Masa pemberkasan belum/sudah selesai
                                @endif
                            </div>
                        @endif

                        @include('administrator.pemberkasan.partials.document-akhir-grid')

                        @if ($isMahasiswaView && ($akhirContext['can_ajukan'] ?? false))
                            <div class="mt-3 detail-page-actions">
                                <button type="button" class="btn btn-primary" id="btnAjukanPemberkasanAkhir">
                                    Ajukan Pemberkasan Akhir
                                </button>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@if ($verifierRole ?? null)
    @include('administrator.pemberkasan.partials.modal-verifikasi-akhir')
@endif
