@extends('administrator.layout.main')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    @include('administrator.layout.partials.flash-alerts')

                    <div class="d-flex flex-column flex-md-row justify-content-between mb-2"
                        style="border-bottom: 1px solid #dee2e6; padding-bottom: 1rem;">
                        <div>
                            <h4 class="card-title mb-1">Data Pengajuan Jadwal Ujian</h4>
                            <p class="card-title-desc mb-0">
                                Daftar seluruh pengajuan jadwal ujian dengan dosen pembimbing.
                            </p>
                        </div>

                        @if ($terdaftarPerusahaan ?? true)
                            {{-- Kanan: tombol tambah + filter + export --}}
                            <div class="d-flex gap-2 flex-column flex-md-row align-items-md-center">
                                @if (activeRole() !== 'Mahasiswa')
                                    <form action="{{ route('apps.jadwal-ujian') }}" method="GET"
                                        class="d-flex gap-2 flex-column flex-md-row">

                                        {{-- Filter Periode: hanya untuk Super_Admin & Koordinator_Magang --}}
                                        @if(in_array(activeRole(), ['Super_Admin', 'Koordinator_Magang']) && isset($filterPeriode) && $filterPeriode->isNotEmpty())
                                            <select name="periode" class="form-select form-select-sm" onchange="this.form.submit()">
                                                @foreach ($filterPeriode as $p)
                                                    <option value="{{ $p->id }}" {{ $selectedPeriode == $p->id ? 'selected' : '' }}>
                                                        {{ $p->label }}{{ $p->is_active ? ' (Aktif)' : '' }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        @endif

                                        {{-- Filter Program Studi --}}
                                        <select name="prodi" class="form-select form-select-sm" onchange="this.form.submit()">
                                            <option value="" {{ !request('prodi') ? 'selected' : '' }}>Semua Program
                                                Studi
                                            </option>
                                            @foreach ($filterProdi as $p)
                                                <option value="{{ $p->id }}"
                                                    {{ request('prodi') == $p->id ? 'selected' : '' }}>
                                                    {{ $p->display }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </form>
                                @endif

                                @if (in_array(activeRole(), ['Koordinator_Magang', 'Super_Admin']))
                                    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal"
                                        data-bs-target="#modalExportExcelJadwalUjian">
                                        <i class="bx bx-spreadsheet me-1"></i> Export Excel
                                    </button>
                                @endif

                                @if (activeRole() === 'Mahasiswa' && !$hasActivePengajuan)
                                    <button type="button" class="btn btn-primary btn-sm" onclick="tambahData()">
                                        <i class="bx bx-plus"></i> Tambah Pengajuan
                                    </button>
                                @elseif (activeRole() === 'Mahasiswa')
                                    <button type="button" class="btn btn-secondary btn-sm" disabled>
                                        <i class="bx bx-info-circle"></i> Permohonan Sudah Diajukan
                                    </button>
                                @endif
                            </div>
                        @endif
                    </div>

                    @if (!($terdaftarPerusahaan ?? true))
                        {{-- Mahasiswa belum terdaftar perusahaan / belum punya pembimbing --}}
                        <div class="text-center py-5">
                            <i class="mdi mdi-account-tie-outline text-muted" style="font-size: 3rem;"></i>
                            <h5 class="mt-3 mb-2">Anda Belum memiliki dosen pembimbing</h5>
                            <p class="text-muted mb-4">
                                anda belum bisa mengajukan jadwal ujian, Tunggu hingga koordinator magang menunjuk dosen pembimbing anda
                            </p>
                            <a href="{{ route('apps.pendaftaran-magang-mahasiswa') }}" class="btn btn-primary">
                                <i class="mdi mdi-briefcase-outline me-1"></i> Pendaftaran Magang
                            </a>
                        </div>
                    @else
                        @if (activeRole() === 'Mahasiswa' && !$hasActivePengajuan)
                            <div class="alert alert-info py-2 px-3 mb-3">
                                <i class="bx bx-info-circle me-1"></i> Jika pengajuan ujian Anda sebelumnya dibatalkan atau ditolak, Anda dapat mengajukan jadwal ujian baru dengan mengeklik tombol <strong>Tambah Pengajuan</strong> di atas.
                            </div>
                        @endif
                        <div class="table-responsive">
                            <table id="datatable" class="table table-striped table-bordered"
                                data-empty-table="Belum ada data jadwal ujian."
                                style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        @if (activeRole() !== 'Mahasiswa')
                                            <th>Mahasiswa</th>
                                        @endif
                                        <th>Judul Laporan</th>
                                        <th>Status</th>
                                        <th>Tanggal Ujian</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if (activeRole() !== 'Mahasiswa')
                                        {{-- Koordinator Magang / Developer / Dosen Pembimbing: berbasis mahasiswa aktif --}}
                                        @foreach($mahasiswas as $mhs)
                                            @php
                                                $ujianTerakhir = $mhs->magang?->ujianMagangs->first();
                                            @endphp
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>
                                                    {{ $mhs->nama_mhs }}<br>
                                                    <small class="text-muted">{{ $mhs->nim }}</small>
                                                </td>
                                                <td title="{{ $mhs->magang?->judul_laporan_magang ?? '-' }}">
                                                    {{ Str::limit($mhs->magang?->judul_laporan_magang ?? '-', 40) }}
                                                </td>
                                                <td>
                                                    @if (! $ujianTerakhir)
                                                        <span class="badge bg-secondary">Belum Mengajukan</span>
                                                    @elseif($ujianTerakhir->status === 'diajukan')
                                                        <span class="badge bg-warning">Diajukan</span>
                                                    @elseif($ujianTerakhir->status === 'dijadwalkan')
                                                        <span class="badge bg-success">Dijadwalkan</span>
                                                    @elseif($ujianTerakhir->status === 'revisi')
                                                        <span class="badge text-white" style="background:#fd7e14">Revisi</span>
                                                    @elseif($ujianTerakhir->status === 'selesai')
                                                        <span class="badge bg-info">Selesai</span>
                                                    @else
                                                        <span class="badge bg-danger">Dibatalkan</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if ($ujianTerakhir?->tanggal_ujian)
                                                        {{ \Carbon\Carbon::parse($ujianTerakhir->tanggal_ujian)->format('d/m/Y') }}
                                                    @else
                                                        <span class="text-muted">-</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if ($ujianTerakhir)
                                                        <a href="{{ route('apps.jadwal-ujian.show', $ujianTerakhir->id) }}"
                                                            title="Lihat Detail" class="btn btn-outline-info btn-sm mx-1 my-1">
                                                            <i class="bx bx-show"></i> Detail
                                                        </a>
                                                    @else
                                                        <span class="text-muted small">-</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    @else
                                        {{-- Mahasiswa: berbasis riwayat ujian --}}
                                        @foreach($ujianMagangs as $ujian)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td title="{{ $ujian->magang->judul_laporan_magang ?? '-' }}">
                                                    {{ Str::limit($ujian->magang->judul_laporan_magang ?? '-', 40) }}
                                                </td>
                                                <td>
                                                    @if ($ujian->status === 'diajukan')
                                                        <span class="badge bg-warning">Diajukan</span>
                                                    @elseif($ujian->status === 'dijadwalkan')
                                                        <span class="badge bg-success">Dijadwalkan</span>
                                                    @elseif($ujian->status === 'revisi')
                                                        <span class="badge text-white" style="background:#fd7e14">Revisi</span>
                                                    @elseif($ujian->status === 'selesai')
                                                        <span class="badge bg-info">Selesai</span>
                                                    @else
                                                        <span class="badge bg-danger">Dibatalkan</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if ($ujian->tanggal_ujian)
                                                        {{ \Carbon\Carbon::parse($ujian->tanggal_ujian)->format('d/m/Y') }}
                                                    @else
                                                        <span class="text-muted">Belum dijadwalkan</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <a href="{{ route('apps.jadwal-ujian.show', $ujian->id) }}"
                                                        title="Lihat Detail" class="btn btn-outline-info btn-sm mx-1 my-1">
                                                        <i class="bx bx-show"></i> Detail
                                                    </a>
                                                    @if (activeRole() === 'Mahasiswa' && $ujian->status === 'diajukan')
                                                        <button title="Hapus" data-id="{{ $ujian->id }}"
                                                            data-url="{{ route('apps.jadwal-ujian.destroy', $ujian->id) }}"
                                                            onclick="hapusUjian(this.dataset.id, this.dataset.url)"
                                                            class="btn btn-outline-dark btn-sm mx-1 my-1">
                                                            <i class="bx bx-trash"></i>
                                                        </button>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    @endif
                                </tbody>
                            </table>
                        </div>

                        @include('administrator.jadwal-ujian.partials.modal-tambah')
                        @include('administrator.jadwal-ujian.partials.modal-detail')
                        @include('administrator.jadwal-ujian.partials.modal-validasi')
                        @include('administrator.jadwal-ujian.partials.modal-edit')
                    @endif {{-- end terdaftarPerusahaan --}}
                </div>
            </div>
        </div>
    </div>

    @if (in_array(activeRole(), ['Koordinator_Magang', 'Super_Admin']))
        {{-- Modal Export Excel Jadwal Ujian --}}
        <div class="modal fade" id="modalExportExcelJadwalUjian" tabindex="-1"
            aria-labelledby="modalExportExcelJadwalUjianLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalExportExcelJadwalUjianLabel">
                            <i class="mdi mdi-microsoft-excel text-success me-1"></i> Export Data Jadwal Ujian
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="{{ route('apps.jadwal-ujian.export-excel') }}" method="GET" id="formExportJadwalUjian">
                        <div class="modal-body">
                            <p class="text-muted mb-3">Filter data yang akan diexport. Kosongkan semua filter untuk
                                mengexport seluruh data.</p>

                            {{-- Filter 1: Program Studi --}}
                            <div class="mb-3">
                                <label for="exp_prodi_ujian" class="form-label fw-semibold">Program Studi</label>
                                <select name="id_program_studi" id="exp_prodi_ujian" class="form-select">
                                    <option value="">-- Semua Program Studi --</option>
                                    @foreach ($filterProdi as $prodi)
                                        <option value="{{ $prodi->id }}">{{ $prodi->nama }}</option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Filter 2: Dosen Pembimbing (di-cascade dari Prodi) --}}
                            <div class="mb-3">
                                <label for="exp_dosen_ujian" class="form-label fw-semibold">
                                    Dosen Pembimbing
                                    <small class="text-muted fw-normal" id="label_exp_dosen_ujian_hint"></small>
                                </label>
                                <select name="id_dosen" id="exp_dosen_ujian" class="form-select">
                                    <option value="">-- Semua Dosen --</option>
                                    @foreach ($filterDosen as $dosen)
                                        <option value="{{ $dosen->id }}">{{ $dosen->nama_dosen }}</option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Filter 3: Status (independen) --}}
                            <div class="mb-3">
                                <label for="exp_status_ujian" class="form-label fw-semibold">Status</label>
                                <select name="status" id="exp_status_ujian" class="form-select">
                                    <option value="">-- Semua Status --</option>
                                    <option value="diajukan">Diajukan</option>
                                    <option value="dijadwalkan">Dijadwalkan</option>
                                    <option value="revisi">Revisi</option>
                                    <option value="selesai">Selesai</option>
                                    <option value="dibatalkan">Dibatalkan</option>
                                </select>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-success" data-no-global-submit id="btnDownloadJadwalUjian">
                                <i class="mdi mdi-download me-1"></i> Download Excel
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- URL endpoint filter untuk JS --}}
        <div id="jadwal-ujian-filter-meta"
            data-url-dosen="{{ route('apps.jadwal-ujian.filter.dosen') }}"
            style="display:none;"></div>
    @endif
@endsection

@push('css')
    @include('administrator.layout.partials.assets.datatables-css')
@endpush

@push('vendor')
    @include('administrator.layout.partials.assets.datatables-js')
@endpush
