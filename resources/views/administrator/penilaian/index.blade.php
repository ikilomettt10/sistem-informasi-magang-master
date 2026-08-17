@extends('administrator.layout.main')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">

                    <div class="d-flex flex-column flex-md-row justify-content-between mb-2"
                        style="border-bottom: 1px solid #dee2e6; padding-bottom: 1rem;">
                        <div>
                            <h4 class="card-title mb-1">Data Penilaian Mahasiswa</h4>
                            <p class="card-title-desc mb-0">
                                @if ($role === 'Dosen_Pembimbing')
                                    Daftar mahasiswa bimbingan Anda.
                                @elseif ($role === 'Pembimbing_Lapang')
                                    Daftar mahasiswa Magang di perusahaan Anda.
                                @else
                                    Daftar seluruh mahasiswa Magang.
                                @endif
                            </p>
                        </div>

                        @if ($terdaftarPerusahaan ?? true)
                            {{-- Kanan: filter + export (hanya tampil jika sudah terdaftar) --}}
                            <div class="d-flex gap-2 flex-column flex-md-row align-items-md-center">
                                <form action="{{ route('apps.penilaian') }}" method="GET"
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
                                        <option value="" {{ !request('prodi') ? 'selected' : '' }}>Semua Program Studi
                                        </option>
                                        @foreach ($filterProdi as $p)
                                            <option value="{{ $p->id }}"
                                                {{ request('prodi') == $p->id ? 'selected' : '' }}>
                                                {{ $p->display }}
                                            </option>
                                        @endforeach
                                    </select>
                                </form>

                                @if (in_array(activeRole(), ['Koordinator_Magang', 'Super_Admin']))
                                    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal"
                                        data-bs-target="#modalExportExcelPenilaian">
                                        <i class="bx bx-spreadsheet me-1"></i> Export Excel
                                    </button>
                                @endif
                            </div>
                        @endif
                    </div>

                    @include('administrator.layout.partials.flash-alerts')

                    @if (!($terdaftarPerusahaan ?? true))
                        {{-- Mahasiswa belum terdaftar / belum punya pembimbing --}}
                        <div class="text-center py-5">
                            <i class="mdi mdi-account-tie-outline text-muted" style="font-size: 3rem;"></i>
                            <h5 class="mt-3 mb-2">Anda Belum memiliki dosen pembimbing</h5>
                            <p class="text-muted mb-4">
                                Anda belum bisa melihat penilaian, tunggu hingga Koordinator Magang menunjuk dosen pembimbing anda
                            </p>
                            <a href="{{ route('apps.pendaftaran-magang-mahasiswa') }}" class="btn btn-primary">
                                <i class="mdi mdi-briefcase-outline me-1"></i> Pendaftaran Magang
                            </a>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table id="datatable" class="table table-striped table-bordered"
                                data-empty-table="Belum ada mahasiswa dengan penilaian."
                                style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Mahasiswa</th>
                                        <th>Prodi</th>
                                        <th class="text-center">Industri</th>
                                        <th class="text-center">Bimbingan</th>
                                        <th class="text-center">Ujian</th>
                                        <th class="text-center">Total</th>
                                        @if (in_array($role, ['Koordinator_Magang', 'Koordinator_Prodi', 'Super_Admin']))
                                            <th class="text-center">Persetujuan</th>
                                        @endif
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($mahasiswas as $i => $mhs)
                                        @php
                                            $magang = $mhs->magang;
                                            $rekap = $magang?->rekapitulasiPenilaian;
                                        @endphp
                                        <tr>
                                            <td>{{ $i + 1 }}</td>
                                            <td>
                                                <span class="fw-semibold">{{ $mhs->nama_mhs }}</span><br>
                                                <small class="text-muted">{{ $mhs->nim }}</small>
                                            </td>
                                            <td title="{{ $mhs->programStudi->nama ?? '' }}">
                                                {{ $mhs->programStudi->display ?? '-' }}
                                            </td>

                                            {{-- Nilai Pemb. Lapang --}}
                                            <td class="text-center">
                                                @if ($rekap && $rekap->rata_rata_pemb_lap > 0)
                                                    <span class="badge bg-success-subtle text-success rounded-pill px-2">
                                                        {{ $rekap->rata_rata_pemb_lap }}
                                                    </span>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>

                                            {{-- Nilai Bimbingan --}}
                                            <td class="text-center">
                                                @if ($rekap && $rekap->rata_rata_dospem > 0)
                                                    <span class="badge bg-primary-subtle text-primary rounded-pill px-2">
                                                        {{ $rekap->rata_rata_dospem }}
                                                    </span>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>

                                            {{-- Nilai Ujian --}}
                                            <td class="text-center">
                                                @if ($rekap && $rekap->rata_rata_ujian > 0)
                                                    <span class="badge bg-info-subtle text-info rounded-pill px-2">
                                                        {{ $rekap->rata_rata_ujian }}
                                                    </span>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>

                                            {{-- Total --}}
                                            <td class="text-center">
                                                @if ($rekap && $rekap->total_keseluruhan_nilai > 0)
                                                    <span class="badge bg-dark rounded-pill px-2">
                                                        {{ $rekap->total_keseluruhan_nilai }}
                                                    </span>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>

                                            {{-- Persetujuan --}}
                                            @if (in_array($role, ['Koordinator_Magang', 'Koordinator_Prodi', 'Super_Admin']))
                                                <td class="text-center">
                                                    @if (!$rekap)
                                                        <span class="text-muted small">-</span>
                                                    @elseif ($rekap->isFullyApproved())
                                                        <span
                                                            class="badge bg-success-subtle text-success rounded-pill px-2">
                                                            <i class="bx bx-check-circle me-1"></i>Lengkap
                                                        </span>
                                                    @elseif (!$rekap->approved_by_dospem)
                                                        <span
                                                            class="badge bg-secondary-subtle text-secondary rounded-pill px-2">
                                                            <i class="bx bx-time-five me-1"></i>Menunggu Nilai
                                                        </span>
                                                    @else
                                                        <span
                                                            class="badge bg-warning-subtle text-warning rounded-pill px-2">
                                                            <i class="bx bx-bell me-1"></i>Perlu Approval
                                                        </span>
                                                    @endif
                                                </td>
                                            @endif

                                            {{-- Aksi --}}
                                            <td class="text-nowrap">
                                                @if (!$magang)
                                                    <span class="badge bg-secondary">Belum ada Magang</span>
                                                @else
                                                    <a href="{{ route('apps.rekapitulasi-penilaian', $magang->id) }}"
                                                        class="btn btn-outline-info btn-sm mx-1 my-1" title="Rekapitulasi">
                                                        <i class="bx bx-show"></i> Detail
                                                    </a>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif {{-- end terdaftarPerusahaan --}}

                </div>
            </div>
        </div>
    </div>

    @if (in_array(activeRole(), ['Koordinator_Magang', 'Super_Admin']))
        {{-- Modal Export Excel Penilaian --}}
        <div class="modal fade" id="modalExportExcelPenilaian" tabindex="-1"
            aria-labelledby="modalExportExcelPenilaianLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalExportExcelPenilaianLabel">
                            <i class="mdi mdi-microsoft-excel text-success me-1"></i> Export Data Penilaian
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="{{ route('apps.penilaian.export-excel') }}" method="GET" id="formExportPenilaian">
                        <div class="modal-body">
                            <p class="text-muted mb-3">Filter data yang akan diexport. Kosongkan semua filter untuk
                                mengexport seluruh data mahasiswa.</p>

                            {{-- Filter 1: Program Studi --}}
                            <div class="mb-3">
                                <label for="exp_prodi_penilaian" class="form-label fw-semibold">Program Studi</label>
                                <select name="id_program_studi" id="exp_prodi_penilaian" class="form-select">
                                    <option value="">-- Semua Program Studi --</option>
                                    @foreach ($filterProdi as $prodi)
                                        <option value="{{ $prodi->id }}">{{ $prodi->nama }}</option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Filter 2: Dosen Pembimbing (di-cascade dari Prodi) --}}
                            <div class="mb-3">
                                <label for="exp_dosen_penilaian" class="form-label fw-semibold">
                                    Dosen Pembimbing
                                    <small class="text-muted fw-normal" id="label_exp_dosen_penilaian_hint"></small>
                                </label>
                                <select name="id_dosen" id="exp_dosen_penilaian" class="form-select">
                                    <option value="">-- Semua Dosen --</option>
                                    @foreach ($filterDosen as $dosen)
                                        <option value="{{ $dosen->id }}">{{ $dosen->nama_dosen }}</option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Filter 3: Kelompok Magang (di-cascade dari Prodi + Dosen) --}}
                            <div class="mb-3">
                                <label for="exp_kelompok_penilaian" class="form-label fw-semibold">
                                    Kelompok Magang
                                    <small class="text-muted fw-normal" id="label_exp_kelompok_penilaian_hint"></small>
                                </label>
                                <select name="id_kelompok_magang" id="exp_kelompok_penilaian" class="form-select">
                                    <option value="">-- Semua Kelompok --</option>
                                    @foreach ($filterKelompok as $kelompok)
                                        <option value="{{ $kelompok->id }}">{{ $kelompok->nama_kelompok }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-success" data-no-global-submit id="btnDownloadPenilaian">
                                <i class="mdi mdi-download me-1"></i> Download Excel
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- URL endpoint filter untuk JS --}}
        <div id="penilaian-filter-meta"
            data-url-dosen="{{ route('apps.penilaian.filter.dosen') }}"
            data-url-kelompok="{{ route('apps.penilaian.filter.kelompok') }}"
            style="display:none;"></div>
    @endif
@endsection

@push('css')
    @include('administrator.layout.partials.assets.datatables-css')
@endpush

@push('vendor')
    @include('administrator.layout.partials.assets.datatables-js')
@endpush
