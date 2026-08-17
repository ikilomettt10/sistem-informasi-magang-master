@extends('administrator.layout.main')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">

                @include('administrator.jadwal-ujian.partials.nav-tabs', [
                    'activeTab' => 'detail',
                    'ujianMagang' => $ujianMagang,
                ])

                <div class="card-body">
                    <div class="d-flex flex-column flex-md-row">
                        <div class="col-md-9 col-12 mb-3 mb-md-0">
                            <!-- Judul Laporan -->
                            <h5 class="fw-bold mb-1">{{ $ujianMagang->magang->judul_laporan_magang ?? 'Judul Belum Diisi' }}</h5>
                            <div class="d-flex gap-2 small text-muted align-items-center mt-2">
                                <!-- Status Badge -->
                                @if ($ujianMagang->status === 'diajukan')
                                    <div class="badge rounded-pill font-size-12 px-2 bg-warning text-dark">Diajukan</div>
                                @elseif($ujianMagang->status === 'dijadwalkan')
                                    <div class="badge rounded-pill font-size-12 px-2 bg-success text-white">Dijadwalkan</div>
                                @elseif($ujianMagang->status === 'revisi')
                                    <div class="badge rounded-pill font-size-12 px-2 text-white" style="background:#fd7e14">
                                        Revisi</div>
                                @elseif($ujianMagang->status === 'selesai')
                                    <div class="badge rounded-pill font-size-12 px-2 bg-info text-white">Selesai</div>
                                @else
                                    <div class="badge rounded-pill font-size-12 px-2 bg-danger text-white">Dibatalkan</div>
                                @endif
                                <span>|</span>
                                <span><strong>{{ $ujianMagang->magang?->mahasiswa?->programStudi?->nama ?? '-' }}</strong> -
                                    Laporan
                                    Magang</span>
                            </div>
                        </div>

                        <!-- Tombol Aksi -->
                        <div class="col-md-3 col-12 text-md-center">
                            @if (activeRole() === 'Mahasiswa' && $ujianMagang->status === 'diajukan')
                                <button title="Edit" data-id="{{ $ujianMagang->id }}"
                                    data-url="{{ route('apps.jadwal-ujian.api', $ujianMagang->id) }}"
                                    onclick="editData(this.dataset.id, this.dataset.url)"
                                    class="btn btn-outline-primary btn-sm mx-1 my-1">
                                    <i class="bx bx-edit-alt"></i> Edit
                                </button>
                            @endif

                            @if (in_array(activeRole(), ['Dosen_Pembimbing', 'Koordinator_Magang', 'Super_Admin']) &&
                                    $ujianMagang->status === 'diajukan')
                                <button type="button" class="btn btn-success btn-sm mx-1 my-1" title="Validasi"
                                    data-id="{{ $ujianMagang->id }}"
                                    data-url="{{ route('apps.jadwal-ujian.validate', $ujianMagang->id) }}"
                                    onclick="validateUjian(this.dataset.id, this.dataset.url)">
                                    <i class="bx bx-check"></i> Setujui & Jadwalkan
                                </button>
                                <button type="button" class="btn btn-danger btn-sm mx-1 my-1" title="Tolak"
                                    data-id="{{ $ujianMagang->id }}"
                                    data-url="{{ route('apps.jadwal-ujian.reject', $ujianMagang->id) }}"
                                    onclick="rejectUjian(this.dataset.id, this.dataset.url)">
                                    <i class="bx bx-x"></i> Tolak
                                </button>
                            @endif

                            @if (in_array(activeRole(), ['Dosen_Pembimbing', 'Koordinator_Magang', 'Super_Admin']) &&
                                    $ujianMagang->status === 'dijadwalkan')
                                <button type="button" class="btn btn-warning btn-sm mx-1 my-1" title="Edit Jadwal"
                                    data-id="{{ $ujianMagang->id }}"
                                    data-url="{{ route('apps.jadwal-ujian.api', $ujianMagang->id) }}"
                                    onclick="editSchedule(this.dataset.id, this.dataset.url)">
                                    <i class="bx bx-edit"></i> Edit Jadwal
                                </button>
                            @endif

                            @if (in_array(activeRole(), ['Koordinator_Magang', 'Super_Admin']) && $ujianMagang->status === 'dijadwalkan')
                                <button type="button" class="btn btn-outline-danger btn-sm mx-1 my-1" title="Batalkan"
                                    data-id="{{ $ujianMagang->id }}"
                                    data-url="{{ route('apps.jadwal-ujian.cancel', $ujianMagang->id) }}"
                                    onclick="cancelUjian(this.dataset.id, this.dataset.url)">
                                    <i class="mdi mdi-close"></i> Batalkan
                                </button>
                            @endif

                            @if (in_array(activeRole(), ['Dosen_Pembimbing', 'Koordinator_Magang', 'Super_Admin']) && $ujianMagang->status === 'dijadwalkan')
                                <button type="button" class="btn btn-warning btn-sm mx-1 my-1" title="Mulai Revisi"
                                    data-id="{{ $ujianMagang->id }}"
                                    data-url="{{ route('apps.jadwal-ujian.mark-as-revisi', $ujianMagang->id) }}"
                                    onclick="mulaiRevisi(this.dataset.id, this.dataset.url)">
                                    <i class="mdi mdi-pencil-plus"></i> Mulai Revisi
                                </button>
                            @endif

                            @if (in_array(activeRole(), ['Koordinator_Magang', 'Super_Admin']) && in_array($ujianMagang->status, ['dijadwalkan', 'revisi', 'selesai']))
                                @if (! $ujianMagang->approved_by_koordinator_at)
                                    <button type="button" class="btn btn-success btn-sm mx-1 my-1" title="Setujui Surat Permohonan"
                                        data-url="{{ route('apps.jadwal-ujian.approve-koordinator', $ujianMagang->id) }}"
                                        onclick="approveKoordinator(this.dataset.url)">
                                        <i class="mdi mdi-check-decagram"></i> Approve Permohonan
                                    </button>
                                @else
                                    <span class="btn btn-outline-success btn-sm mx-1 my-1 disabled">
                                        <i class="mdi mdi-check-decagram"></i> Sudah Disetujui
                                    </span>
                                @endif
                            @endif
                        </div>
                    </div>

                    <hr style="border: 1.5px solid #a1a1a1;">

                    <h5 class="fw-bold m-0">Informasi</h5>
                    <p class="text-muted mb-0 small">Informasi detail terkait ujian Magang</p>
                    <hr>

                    <!-- Tabel Informasi -->
                    <table class="ms-3" cellpadding="4">
                        <tr>
                            <th width="200">Nama Mahasiswa</th>
                            <td width="10">:</td>
                            <td>{{ $ujianMagang->magang->mahasiswa->nama_mhs ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>NIM</th>
                            <td>:</td>
                            <td>{{ $ujianMagang->magang->mahasiswa->nim ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Dosen Pembimbing</th>
                            <td>:</td>
                            <td>{{ $ujianMagang->magang->mahasiswa->kelompokMagang->dosen->nama_dosen ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Tempat Magang</th>
                            <td>:</td>
                            <td>{{ $ujianMagang->magang->mahasiswa->kelompokMagang->perusahaan->nama_perusahaan ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Tanggal Pengajuan</th>
                            <td>:</td>
                            <td>{{ \Carbon\Carbon::parse($ujianMagang->tanggal_pengajuan)->locale('id')->translatedFormat('d F Y') }}
                            </td>
                        </tr>

                        @if (in_array($ujianMagang->status, ['dijadwalkan', 'revisi', 'selesai']))
                            <tr>
                                <th>Jadwal Ujian</th>
                                <td>:</td>
                                <td class="text-success fw-bold">
                                    {{-- {{ \Carbon\Carbon::parse($ujianMagang->tanggal_ujian)->translatedFormat('l, d F Y') }} <br> --}}
                                    {{ \Carbon\Carbon::parse($ujianMagang->tanggal_ujian)->locale('id')->translatedFormat('l, d F Y') }}
                                    <br>
                                    Pukul: {{ \Carbon\Carbon::parse($ujianMagang->tanggal_ujian)->format('H:i') }} WIB
                                </td>
                            </tr>
                            <tr>
                                <th>Tempat Ujian</th>
                                <td>:</td>
                                <td class="text-success fw-bold">{{ $ujianMagang->tempat_ujian ?? '-' }}</td>
                            </tr>
                        @endif

                        @if ($ujianMagang->catatan_dosen)
                            <tr>
                                <th>Catatan Dosen</th>
                                <td>:</td>
                                <td>
                                    <textarea class="form-control" rows="3" readonly
                                        style="resize:none; background-color:#f8f9fa;">{{ $ujianMagang->catatan_dosen }}</textarea>
                                </td>
                            </tr>
                        @endif

                        @if (in_array($ujianMagang->status, ['revisi', 'selesai']) && $ujianMagang->hasil_ujian)
                            <tr>
                                <th>Hasil Ujian</th>
                                <td>:</td>
                                <td>
                                    @if ($ujianMagang->hasil_ujian === 'lulus')
                                        <span class="badge bg-success fs-6">LULUS</span>
                                    @else
                                        <span class="badge bg-danger fs-6">TIDAK LULUS</span>
                                    @endif
                                </td>
                            </tr>
                        @endif

                        @if ($ujianMagang->approved_by_koordinator_at)
                            <tr>
                                <th>Disetujui Koordinator</th>
                                <td>:</td>
                                <td class="text-success">
                                    <i class="mdi mdi-check-decagram me-1"></i>
                                    {{ \Carbon\Carbon::parse($ujianMagang->approved_by_koordinator_at)->locale('id')->translatedFormat('d F Y, H:i') }} WIB
                                </td>
                            </tr>
                        @endif
                    </table>

                    <br><br>

                    <!-- Timeline Progress -->
                    <div class="d-flex flex-column flex-md-row">
                        <!-- Tahap 1: Pengajuan -->
                        <div class="w-100 px-4 py-3 fw-bold text-center border-top border-success bg-soft-success text-success"
                            style="white-space: nowrap">
                            <i class="bx bx-check-circle"></i> Pengajuan Jadwal Ujian
                            <br>
                            <span class="small">Selesai
                                ({{ \Carbon\Carbon::parse($ujianMagang->tanggal_pengajuan)->format('d/m/Y') }})</span>
                        </div>

                        <!-- Tahap 2: Penjadwalan -->
                        @if (in_array($ujianMagang->status, ['dijadwalkan', 'revisi', 'selesai']))
                            <div class="w-100 px-4 py-3 fw-bold text-center border-top border-success bg-soft-success text-success"
                                style="white-space: nowrap">
                                <i class="bx bx-check-circle"></i> Jadwal Ujian Dikonfirmasi
                                <br>
                                <span class="small">Selesai (Oleh Dosen)</span>
                            </div>
                        @elseif($ujianMagang->status === 'dibatalkan')
                            <div class="w-100 px-4 py-3 fw-bold text-center border-top border-danger bg-soft-danger text-danger"
                                style="white-space: nowrap">
                                <i class="bx bx-x-circle"></i> Dibatalkan
                                <br>
                                <span class="small">Dibatalkan</span>
                            </div>
                        @else
                            <div class="w-100 px-4 py-3 fw-bold text-center border-top border-warning bg-soft-warning text-warning"
                                style="white-space: nowrap">
                                <i class="bx bx-time-five"></i> Menunggu Validasi Dosen
                                <br>
                                <span class="small">Sedang Berlangsung</span>
                            </div>
                        @endif

                        <!-- Tahap 3: Revisi -->
                        @if (in_array($ujianMagang->status, ['revisi', 'selesai']))
                            <div class="w-100 px-4 py-3 fw-bold text-center border-top border-success bg-soft-success text-success"
                                style="white-space: nowrap">
                                <i class="bx bx-check-circle"></i> Proses Revisi
                                <br>
                                <span
                                    class="small">{{ $ujianMagang->status === 'selesai' ? 'Selesai' : 'Sedang Berlangsung' }}</span>
                            </div>
                        @elseif($ujianMagang->status === 'dijadwalkan')
                            <div class="w-100 px-4 py-3 fw-bold text-center border-top border-secondary bg-soft-secondary text-secondary"
                                style="white-space: nowrap">
                                <i class="bx bx-edit"></i> Proses Revisi
                                <br>
                                <span class="small">Belum Dimulai</span>
                            </div>
                        @endif

                        <!-- Tahap 3: Ujian Selesai -->
                        @if ($ujianMagang->status === 'selesai')
                            <div class="w-100 px-4 py-3 fw-bold text-center border-top border-success bg-soft-success text-success"
                                style="white-space: nowrap">
                                <i class="bx bx-check-circle"></i> Pelaksanaan Ujian
                                <br>
                                <span class="small">Selesai</span>
                            </div>
                        @elseif (in_array($ujianMagang->status, ['dijadwalkan', 'revisi']) && $nilaiUjianSudahDiinput)
                            <div class="w-100 px-4 py-3 fw-bold text-center border-top border-success bg-soft-success text-success"
                                style="white-space: nowrap">
                                <i class="bx bx-check-circle"></i> Pelaksanaan Ujian
                                <br>
                                <span class="small">Nilai Sudah Diinput</span>
                            </div>
                        @elseif (in_array($ujianMagang->status, ['dijadwalkan', 'revisi']))
                            <div class="w-100 px-4 py-3 fw-bold text-center border-top border-warning bg-soft-warning text-warning"
                                style="white-space: nowrap">
                                <i class="bx bx-calendar"></i> Pelaksanaan Ujian
                                <br>
                                <span class="small">Belum Diinput</span>
                            </div>
                        @else
                            <div class="w-100 px-4 py-3 fw-bold text-center border-top border-secondary bg-soft-secondary text-secondary"
                                style="white-space: nowrap">
                                <i class="bx bx-calendar"></i> Pelaksanaan Ujian
                                <br>
                                <span class="small">Belum Dimulai</span>
                            </div>
                        @endif
                    </div>

                    <br><br>

                    @include('administrator.jadwal-ujian.partials.dokumen-dokumen', ['ujianMagang' => $ujianMagang])

                </div>
            </div>

            @include('administrator.jadwal-ujian.partials.modal-tambah')
            @include('administrator.jadwal-ujian.partials.modal-edit')
            @include('administrator.jadwal-ujian.partials.modal-validasi')
            @include('administrator.jadwal-ujian.partials.modal-edit-schedule')
        </div>{{-- card-body --}}
    </div>{{-- card --}}
    </div>{{-- col --}}
    </div>{{-- row --}}
@endsection

@push('scripts')
    <script src="{{ URL::asset('mods/mod_jadwal_ujian.js') }}"></script>
@endpush
