@extends('administrator.layout.main')

@section('content')
    <div class="row">
        <div class="col-md-12 col-sm-12 col-g-12">
            <div class="card">

                @include('administrator.penilaian.partials.nav-tabs', ['activeTab' => 'dosen'])

                <div class="card-body">

                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert" data-persistent>
                            <i class="mdi mdi-check-all me-2"></i> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert" data-persistent>
                            <i class="mdi mdi-block-helper me-2"></i>{{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert" data-persistent>
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif
                    <div class="d-flex justify-content-between align-items-center mb-3 penilaian-form-header gap-2">
                        <h5 class="fw-bold mb-0">
                            <i class='bx bx-clipboard text-primary me-1'></i> Form Penilaian Dosen Pembimbing
                        </h5>
                        <div>
                            @if (in_array(activeRole(), ['Mahasiswa', 'Koordinator_Magang']) && $magang->rekapitulasiPenilaian?->isFullyApproved())
                                <a href="{{ route('apps.cetak.penilaian.dosen', $magang->id) }}"
                                    class="btn btn-danger btn-sm me-2" target="_blank">
                                    <i class='bx bxs-file-pdf'></i> Cetak PDF
                                </a>
                            @endif
                            <a href="{{ route('apps.penilaian') }}" class="btn btn-outline-secondary btn-sm">
                                <i class='bx bx-arrow-back'></i> Kembali
                            </a>
                        </div>
                    </div>

                    <div class="overflow-auto p-2" style="margin: -8px;">
                        <div class="d-flex flex-nowrap gap-3">

                            <div style="flex: auto; max-width: 550px;">
                                <form action="{{ route('apps.penilaian-dosen.store', $magang->id) }}" method="POST">
                                    @csrf
                                    <div class="card border-0" style="box-shadow: 0 0 12px rgba(0,0,0,.08);">
                                        <div
                                            class="card-header bg-white fw-bold d-flex align-items-center justify-content-between gap-2">
                                            <div class="d-flex align-items-center gap-2">
                                                <i class='bx bx-list-check text-primary fs-5'></i> Daftar Kriteria &amp;
                                                Nilai
                                            </div>
                                            <div class="d-flex gap-2">
                                                @if ($hasExistingNilai && $canInput)
                                                    <button type="button" class="btn btn-sm btn-warning" id="btnEdit">
                                                        <i class='bx bx-edit'></i> Edit Nilai
                                                    </button>
                                                @endif
                                                @if ($canInput)
                                                    <button type="submit" class="btn btn-sm btn-primary">
                                                        <i class='bx bx-save'></i> Simpan Penilaian
                                                    </button>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="card-body">
                                            <div class="table-responsive">
                                                <table class="table table-hover align-middle mb-0">
                                                    <thead>
                                                        <tr class="text-muted small text-uppercase">
                                                            <th width="6%">No</th>
                                                            <th>Kriteria</th>
                                                            <th width="20%" class="text-center">Nilai (0–100)</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @forelse ($kriteria as $i => $k)
                                                            @php $nilaiAda = $existingNilai->get($k->id); @endphp
                                                            <tr>
                                                                <td class="text-center text-muted">{{ $i + 1 }}
                                                                </td>
                                                                <td>{{ $k->nama_kriteria }}</td>
                                                                <td class="text-center">
                                                                    <input type="number" name="nilai[{{ $k->id }}]"
                                                                        class="form-control form-control-sm text-center"
                                                                        min="0" max="100"
                                                                        value="{{ $nilaiAda ? $nilaiAda->nilai : '' }}"
                                                                        placeholder="–"
                                                                        {{ $nilaiAda ? 'disabled readonly' : ($canInput ? 'required' : 'disabled readonly') }}>
                                                                </td>
                                                            </tr>
                                                        @empty
                                                            <tr>
                                                                <td colspan="3" class="text-center text-muted">
                                                                    Belum ada kriteria penilaian bimbingan.
                                                                </td>
                                                            </tr>
                                                        @endforelse
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="card mt-3 border-0" style="box-shadow: 0 0 12px rgba(0,0,0,.08);">
                                        <div class="card-header bg-white fw-bold d-flex align-items-center gap-2">
                                            <i class='bx bx-line-chart text-primary fs-5'></i> Informasi Penilaian
                                        </div>
                                        <div class="card-body">
                                            <div class="row align-items-stretch g-3">
                                                <div class="col-md-8 d-flex flex-column justify-content-center">
                                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                                        <span>Jumlah Total Nilai</span>
                                                        <span
                                                            class="fw-bold">{{ $totalNilaiKriteria > 0 ? $totalNilaiKriteria : '-' }}</span>
                                                    </div>
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <span>Rata-rata Saat Ini</span>
                                                        <span class="fw-bold">{{ $rataRata > 0 ? $rataRata : '-' }}</span>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="d-flex justify-content-between align-items-center rounded p-2 h-100"
                                                        style="background: linear-gradient(135deg,#eef2ff,#f5f7ff); border-left: 4px solid #4353ff;">
                                                        <div>
                                                            <div class="text-muted" style="font-size:.75rem">Nilai
                                                                Rata-rata
                                                            </div>
                                                            <div class="fs-4 fw-bold text-primary">
                                                                {{ $rataRata > 0 ? $rataRata : '-' }}
                                                            </div>
                                                        </div>
                                                        @if ($rataRata > 0)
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
                                    {{-- @if ($canInput)
                                        <div class="d-flex justify-content-end mt-3">
                                            <button type="submit" class="btn btn-primary">
                                                <i class='bx bx-save'></i> Simpan Penilaian
                                            </button>
                                        </div>
                                    @else --}}
                                    @if (!$canInput)
                                        <div class="alert alert-info mt-3 mb-0">
                                            <i class="bx bx-info-circle me-1"></i>
                                            Anda hanya dapat melihat penilaian ini. Input nilai hanya bisa dilakukan
                                            oleh
                                            <strong>Dosen Pembimbing</strong>.
                                        </div>
                                    @endif
                                </form>
                            </div>

                            <div style="flex: auto; max-width: 380px;">
                                <div class="card mb-3 border-0" style="box-shadow: 0 0 12px rgba(0,0,0,.08);">
                                    <div class="card-header bg-white fw-bold d-flex align-items-center gap-2">
                                        <i class='bx bx-id-card text-primary fs-5'></i> Info Mahasiswa
                                    </div>
                                    <div class="card-body small">
                                        <div class="d-flex align-items-start mb-2">
                                            <i class='bx bx-user text-muted mt-1 me-2'></i>
                                            <div>
                                                <span class="text-muted d-block" style="font-size:.75rem">Nama</span>
                                                <span class="fw-bold">{{ $magang->mahasiswa->nama_mhs ?? '-' }}</span>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-start mb-2">
                                            <i class='bx bx-hash text-muted mt-1 me-2'></i>
                                            <div>
                                                <span class="text-muted d-block" style="font-size:.75rem">NIM</span>
                                                <span class="fw-bold">{{ $magang->mahasiswa->nim ?? '-' }}</span>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-start mb-2">
                                            <i class='bx bx-book-open text-muted mt-1 me-2'></i>
                                            <div>
                                                <span class="text-muted d-block" style="font-size:.75rem">Prodi</span>
                                                <span
                                                    class="fw-bold">{{ $magang->mahasiswa->programStudi->nama ?? '-' }}</span>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-start mb-2">
                                            <i class='bx bx-buildings text-muted mt-1 me-2'></i>
                                            <div>
                                                <span class="text-muted d-block" style="font-size:.75rem">Lokasi
                                                    Magang</span>
                                                <span
                                                    class="fw-bold">{{ $magang->mahasiswa->kelompokMagang->perusahaan->nama_perusahaan ?? '-' }}</span>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-start">
                                            <i class='bx bx-user-voice text-muted mt-1 me-2'></i>
                                            <div>
                                                <span class="text-muted d-block" style="font-size:.75rem">Dosen
                                                    Pembimbing</span>
                                                <span
                                                    class="fw-bold">{{ $magang->mahasiswa->kelompokMagang->dosen->nama_dosen ?? '-' }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                @include('administrator.penilaian.partials.kriteria-legend')
                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection

@include('administrator.penilaian.partials.penilaian-script', [
    'formSelector' => 'dosen/store',
    'confirmMsg'   => 'Simpan penilaian dosen pembimbing untuk mahasiswa ini?',
])
