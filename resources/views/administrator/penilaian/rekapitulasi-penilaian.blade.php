@extends('administrator.layout.main')

@section('content')
    <div class="row">
        <div class="col-md-12 col-sm-12 col-g-12">
            <div class="card">

                @include('administrator.penilaian.partials.nav-tabs', ['activeTab' => 'rekapitulasi'])

                <div class="card-body">

                    @include('administrator.layout.partials.flash-alerts')
                    <div class="d-flex justify-content-between align-items-center mb-3 penilaian-form-header gap-2">
                        <h5 class="fw-bold mb-0">
                            <i class='bx bx-clipboard text-primary me-1'></i> Rekapitulasi Nilai Akhir Mahasiswa
                        </h5>
                        <div>
                            @if (in_array(activeRole(), ['Mahasiswa', 'Koordinator_Magang']) && ($allApproved ?? false))
                                <a href="{{ route('apps.cetak.penilaian.rekapitulasi', $magang->id) }}"
                                   class="btn btn-danger btn-sm me-2" target="_blank">
                                    <i class='bx bxs-file-pdf'></i> Cetak PDF
                                </a>
                            @endif
                            <a href="{{ route('apps.penilaian') }}" class="btn btn-outline-secondary btn-sm me-2">
                                <i class='bx bx-arrow-back'></i> Kembali
                            </a>
                        </div>
                    </div>

                    @php
                        $ujian = $magang->ujianMagangs->sortByDesc('tanggal_ujian')->first();
                    @endphp

                    <div class="card mb-3 border-0" style="box-shadow: 0 0 12px rgba(0,0,0,.08);">
                        <div class="card-header bg-white fw-bold d-flex align-items-center gap-2">
                            <i class='bx bx-id-card text-primary fs-5'></i> Informasi Mahasiswa
                        </div>
                        <div class="card-body">
                            <div class="row">
                               
                                <div class="col-md-6">
                                    <div class="d-flex align-items-start">
                                        <table class="table table-sm table-borderless">
                                            <tr>
                                                <td style="width: 150px; border-top-width: 0px;"><strong>NIM</strong></td>
                                                <td style="border-top-width: 0px">: {{ $magang->mahasiswa->nim }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Nama</strong></td>
                                                <td>: {{ $magang->mahasiswa->nama_mhs }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Kelas</strong></td>
                                                <td>: {{ $magang->mahasiswa->kelas }}</td>
                                            </tr>
                                            <tr>
                                                <td style="border-bottom-width: 1px"><strong>Program Studi</strong></td>
                                                <td style="border-bottom-width: 1px">:
                                                    {{ $magang->mahasiswa->programStudi->display ?? '-' }}</td>
                                            </tr>
                                        </table>
                                        
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="d-flex align-items-start">
                                        <table class="table table-sm table-borderless">
                                            <tr>
                                                <td style="width: 150px; border-top-width: 0px;"><strong>Tanggal
                                                        Ujian</strong>
                                                </td>
                                                <td style="border-top-width: 0px">:
                                                    {{ $ujian && $ujian->tanggal_ujian ? \Carbon\Carbon::parse($ujian->tanggal_ujian)->translatedFormat('d F Y') : '-' }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td><strong>Tempat Ujian</strong></td>
                                                <td>: {{ $ujian->tempat_ujian ?? '-' }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Lokasi Magang</strong></td>
                                                <td>: {{ $magang->mahasiswa->kelompokMagang->perusahaan->nama_perusahaan ?? '-' }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="border-bottom-width: 1px"><strong>Dosen Pembimbing</strong></td>
                                                <td style="border-bottom-width: 1px">:
                                                    {{ $magang->mahasiswa->kelompokMagang->dosen->nama_dosen ?? '-' }}</td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex align-items-start mb-3">
                                @if ($magang->judul_laporan_magang)
                                   
                                    <div>
                                        <span class="d-block"><strong>Judul Laporan Magang</strong> :</span>
                                        <span>{{ $magang->judul_laporan_magang }}</span>
                                    </div>
                                @endif
                            </div>
                            
                        </div>
                    </div>

                    <div class="overflow-auto p-2" style="margin: -8px;">
                        <div class="d-flex flex-nowrap gap-3" >

                            <div style="flex: auto;">
                                <div class="card border-0" style="box-shadow: 0 0 12px rgba(0,0,0,.08);">
                                    <div class="card-header bg-white fw-bold d-flex align-items-center gap-2">
                                        <i class='bx bx-list-check text-primary fs-5'></i> Rekapitulasi Penilaian
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table class="table table-hover align-middle mb-0">
                                                <thead>
                                                    <tr class="text-muted small text-uppercase">
                                                        <th width="6%">No</th>
                                                        <th>Penilai</th>
                                                        <th width="14%" class="text-center">Bobot</th>
                                                        <th width="14%" class="text-center">Nilai</th>
                                                        <th width="22%" class="text-end">Nilai Tertimbang</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td class="text-center text-muted">1</td>
                                                        <td>Pembimbing Lapangan</td>
                                                        <td class="text-center">
                                                            <span
                                                                class="badge bg-primary-subtle text-primary rounded-pill px-3 py-1">
                                                                {{ $bobots->get('Pembimbing_Lapang') ? $bobots->get('Pembimbing_Lapang')->persentase : 40 }}%
                                                            </span>
                                                        </td>
                                                        <td class="text-center">
                                                            {{ $rataPembLap > 0 ? $rataPembLap : '-' }}</td>
                                                        <td class="text-end fw-bold">
                                                            {{ $rataPembLap > 0 ? $nilaiTertimbangPembLap : '-' }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td class="text-center text-muted">2</td>
                                                        <td>Dosen Pembimbing</td>
                                                        <td class="text-center">
                                                            <span
                                                                class="badge bg-primary-subtle text-primary rounded-pill px-3 py-1">
                                                                {{ $bobots->get('Bimbingan') ? $bobots->get('Bimbingan')->persentase : 30 }}%
                                                            </span>
                                                        </td>
                                                        <td class="text-center">{{ $rataDosen > 0 ? $rataDosen : '-' }}
                                                        </td>
                                                        <td class="text-end fw-bold">
                                                            {{ $rataDosen > 0 ? $nilaiTertimbangDosen : '-' }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td class="text-center text-muted">3</td>
                                                        <td>Dosen Penguji (Ujian)</td>
                                                        <td class="text-center">
                                                            <span
                                                                class="badge bg-primary-subtle text-primary rounded-pill px-3 py-1">
                                                                {{ $bobots->get('Ujian') ? $bobots->get('Ujian')->persentase : 30 }}%
                                                            </span>
                                                        </td>
                                                        <td class="text-center">{{ $rataUjian > 0 ? $rataUjian : '-' }}
                                                        </td>
                                                        <td class="text-end fw-bold">
                                                            {{ $rataUjian > 0 ? $nilaiTertimbangUjian : '-' }}</td>
                                                    </tr>
                                                    <tr class="border-top">
                                                        <td colspan="4" class="text-end fw-bold">Jumlah</td>
                                                        <td class="text-end fw-bold">
                                                            {{ $totalNilai > 0 ? $totalNilai : '-' }}</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>

                                        <div class="row g-3 mt-1">
                                            <div class="col-md-6">
                                                <div class="d-flex justify-content-between align-items-center rounded p-3 h-100"
                                                    style="background: linear-gradient(135deg,#eef2ff,#f5f7ff); border-left: 4px solid #4353ff;">
                                                    <div>
                                                        <div class="text-muted" style="font-size:.75rem">Nilai Magang (Angka)
                                                        </div>
                                                        <div class="fs-4 fw-bold text-primary">
                                                            {{ $totalNilai > 0 ? $totalNilai : '-' }}
                                                        </div>
                                                    </div>
                                                    <i class='bx bx-bar-chart-alt-2 text-primary fs-1'></i>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="d-flex justify-content-between align-items-center rounded p-3 h-100"
                                                    style="background: linear-gradient(135deg,#eef2ff,#f5f7ff); border-left: 4px solid #4353ff;">
                                                    <div>
                                                        <div class="text-muted" style="font-size:.75rem">Nilai Magang (Huruf
                                                            Mutu)</div>
                                                        <div class="fs-4 fw-bold text-primary">
                                                            {{ $totalNilai > 0 ? $hurufMutu : '-' }}
                                                        </div>
                                                    </div>
                                                    @if ($totalNilai > 0)
                                                        <span
                                                            class="badge bg-primary rounded-circle d-flex align-items-center justify-content-center"
                                                            style="width:42px;height:42px;font-size:.95rem">
                                                            {{ $hurufMutu }}
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div style="flex: auto;">
                                @include('administrator.penilaian.partials.kriteria-legend')
                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    {{-- Panel Status Persetujuan --}}
    @if ($magang->rekapitulasiPenilaian)
    <div class="row mt-3">
        <div class="col-12">
            <div class="card border-0" style="box-shadow: 0 0 12px rgba(0,0,0,.08);">
                <div class="card-header bg-white fw-bold d-flex align-items-center gap-2">
                    <i class='bx bx-check-shield text-primary fs-5'></i> Status Persetujuan
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        {{-- Dosen Pembimbing --}}
                        <div class="col-md-4">
                            <div class="d-flex align-items-center gap-3 p-3 rounded border
                                {{ $rekapitulasi->approved_by_dospem ? 'border-success bg-success-subtle' : 'border-secondary bg-light' }}">
                                <i class='bx {{ $rekapitulasi->approved_by_dospem ? "bx-check-circle text-success" : "bx-time-five text-muted" }} fs-3'></i>
                                <div>
                                    <div class="fw-semibold small">Dosen Pembimbing</div>
                                    @if ($rekapitulasi->approved_by_dospem)
                                        <div class="text-success small">
                                            Disetujui {{ $rekapitulasi->approved_by_dospem->format('d/m/Y H:i') }}
                                        </div>
                                    @else
                                        <div class="text-muted small">Menunggu (otomatis saat nilai bimbingan diinput)</div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        {{-- Koordinator Magang --}}
                        <div class="col-md-4">
                            <div class="d-flex align-items-center gap-3 p-3 rounded border
                                {{ $rekapitulasi->approved_by_koormagang ? 'border-success bg-success-subtle' : 'border-secondary bg-light' }}">
                                <i class='bx {{ $rekapitulasi->approved_by_koormagang ? "bx-check-circle text-success" : "bx-time-five text-muted" }} fs-3'></i>
                                <div class="flex-grow-1">
                                    <div class="fw-semibold small">Koordinator Magang</div>
                                    @if ($rekapitulasi->approved_by_koormagang)
                                        <div class="text-success small">
                                            Disetujui {{ $rekapitulasi->approved_by_koormagang->format('d/m/Y H:i') }}
                                        </div>
                                    @else
                                        <div class="text-muted small">Menunggu persetujuan</div>
                                    @endif
                                </div>
                                @if ($canApproveKoorMagang ?? false)
                                    <form action="{{ route('apps.penilaian.approve', $magang->id) }}" method="POST" id="formApproveKoorMagang">
                                        @csrf
                                        <button type="button" class="btn btn-success btn-sm"
                                            onclick="confirmApprove('formApproveKoorMagang', 'Koordinator Magang')">
                                            <i class='bx bx-check'></i> Setujui
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>

                        {{-- Koordinator Prodi --}}
                        <div class="col-md-4">
                            <div class="d-flex align-items-center gap-3 p-3 rounded border
                                {{ $rekapitulasi->approved_by_koorprodi ? 'border-success bg-success-subtle' : 'border-secondary bg-light' }}">
                                <i class='bx {{ $rekapitulasi->approved_by_koorprodi ? "bx-check-circle text-success" : "bx-time-five text-muted" }} fs-3'></i>
                                <div class="flex-grow-1">
                                    <div class="fw-semibold small">Koordinator Prodi</div>
                                    @if ($rekapitulasi->approved_by_koorprodi)
                                        <div class="text-success small">
                                            Disetujui {{ $rekapitulasi->approved_by_koorprodi->format('d/m/Y H:i') }}
                                        </div>
                                    @else
                                        <div class="text-muted small">Menunggu persetujuan</div>
                                    @endif
                                </div>
                                @if ($canApproveKoorProdi ?? false)
                                    <form action="{{ route('apps.penilaian.approve', $magang->id) }}" method="POST" id="formApproveKoorProdi">
                                        @csrf
                                        @if (activeRole() === 'Koordinator_Magang')
                                            <input type="hidden" name="type" value="koorprodi">
                                        @endif
                                        <button type="button" class="btn btn-success btn-sm"
                                            onclick="confirmApprove('formApproveKoorProdi', 'Koordinator Prodi')">
                                            <i class='bx bx-check'></i> Setujui
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>

                    @if ($allApproved ?? false)
                        <div class="alert alert-success mt-3 mb-0 d-flex align-items-center gap-2">
                            <i class='bx bx-check-circle fs-4'></i>
                            <span>Semua pihak telah menyetujui. Mahasiswa sudah dapat mencetak dokumen penilaian.</span>
                        </div>
                    @elseif ($magang->rekapitulasiPenilaian)
                        <div class="alert alert-warning mt-3 mb-0 d-flex align-items-center gap-2">
                            <i class='bx bx-info-circle fs-4'></i>
                            <span>Dokumen belum dapat dicetak. Menunggu persetujuan dari semua pihak.</span>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @endif

@endsection
