@extends('administrator.layout.main')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card detail-page">
                <div class="card-body">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-start gap-2 mb-2">
                        <div>
                            <h5 class="fw-bold mb-1">{{ $kelompok->nama_kelompok ?? 'Kelompok Magang' }}</h5>
                            <p class="text-muted mb-0 small">
                                Detail pemberkasan anggota kelompok (mode lihat saja).
                            </p>
                        </div>
                        <a href="{{ route('apps.pemberkasan-monitoring') }}" class="btn btn-secondary btn-sm">
                            <i class="bx bx-arrow-back"></i> Kembali
                        </a>
                    </div>
                    <hr>

                    <h5 class="fw-bold m-0">Informasi Kelompok</h5>
                    <p class="detail-subtitle mb-0 small">Data umum kelompok magang kerja industri</p>
                    <hr>
                    <table class="ms-3 detail-info-table" cellpadding="4">
                        <tr>
                            <th>Nama Kelompok</th>
                            <td>:</td>
                            <td>{{ $kelompok->nama_kelompok ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Ketua Kelompok</th>
                            <td>:</td>
                            <td>{{ $kelompok->mahasiswaKetua?->nama_mhs ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Jumlah Mahasiswa</th>
                            <td>:</td>
                            <td>{{ $kelompok->mahasiswas->count() }}</td>
                        </tr>
                        <tr>
                            <th>Perusahaan</th>
                            <td>:</td>
                            <td>{{ $kelompok->perusahaan?->nama_perusahaan ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Dosen Pembimbing</th>
                            <td>:</td>
                            <td>{{ $kelompok->dosen?->nama_dosen ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Pembimbing Lapang</th>
                            <td>:</td>
                            <td>{{ resolvePembimbingLapangFromKelompok($kelompok)?->nama_pl ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Periode Magang</th>
                            <td>:</td>
                            <td>{{ $kelompok->periodeMagang?->label ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Status Kelompok</th>
                            <td>:</td>
                            <td>{{ ucfirst($kelompok->status ?? '-') }}</td>
                        </tr>
                    </table>

                    <br>
                    <h5 class="fw-bold m-0">Dokumen Anggota</h5>
                    <p class="detail-subtitle small">
                        Semua dokumen dari pemberkasan tahap 1, tahap 2, hingga pemberkasan akhir.
                    </p>
                    <hr>

                    <div class="accordion accordion-dokumen-anggota" id="accordionPemberkasanMonitoring">
                        @forelse ($anggotaSections as $section)
                            @php
                                $member = $section['mahasiswa'];
                                $sectionId = 'pemberkasanMonitoring'.$member->id;
                                $isFirst = $loop->first;
                            @endphp
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="heading{{ $sectionId }}">
                                    <button class="accordion-button {{ $isFirst ? '' : 'collapsed' }}" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#collapse{{ $sectionId }}"
                                        aria-expanded="{{ $isFirst ? 'true' : 'false' }}"
                                        aria-controls="collapse{{ $sectionId }}">
                                        <span class="accordion-dokumen-label text-truncate">
                                            ({{ $section['nama'] }} - {{ $section['jabatan'] }})
                                        </span>
                                    </button>
                                </h2>
                                <div id="collapse{{ $sectionId }}"
                                    class="accordion-collapse collapse {{ $isFirst ? 'show' : '' }}"
                                    aria-labelledby="heading{{ $sectionId }}"
                                    data-bs-parent="#accordionPemberkasanMonitoring">
                                    <div class="accordion-body">
                                        @include('administrator.pemberkasan-monitoring.partials.member-documents', [
                                            'member' => $member,
                                            'magang' => $section['magang'],
                                            'doc' => $section['doc'],
                                            'docAkhir' => $section['docAkhir'],
                                            'akhirContext' => $section['akhirContext'],
                                        ])
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="alert alert-light border mb-0">
                                Belum ada anggota pada kelompok ini.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
