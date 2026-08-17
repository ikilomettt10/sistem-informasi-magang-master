<div class="card detail-page" @if (session('download_url')) data-surat-download-url="{{ session('download_url') }}" @endif>
    <div class="card-body">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">
            <div>
                <h5 class="fw-bold mb-1">Surat Pengantar Ijin Magang dari Prodi</h5>
                <div class="d-flex gap-2 small detail-meta">
                    <span>
                        <strong class="text-primary">{{ $detailKelompok->nama_kelompok }}</strong>
                        - {{ $detailKelompok->perusahaan?->nama_perusahaan ?? '-' }}
                    </span>
                </div>
            </div>
            @if ($detailKelompok->suratIzinProdi)
                <span class="badge rounded-pill fs-6 mt-2 mt-md-0 bg-success-subtle text-success">
                    Surat Dibuat
                </span>
            @else
                <span class="badge rounded-pill fs-6 mt-2 mt-md-0 bg-info-subtle text-info">
                    Menunggu Penerbitan
                </span>
            @endif
        </div>
        <hr style="border: 1.5px solid #a1a1a1;">

        @include('administrator.layout.partials.flash-alerts')
        <h5 class="fw-bold m-0">Informasi Kelompok</h5>
        <p class="detail-subtitle mb-0 small">Ringkasan kelompok yang sudah lolos verifikasi Koordinator Magang</p>
        <hr>
        <table class="ms-3 detail-info-table" cellpadding="4">
            <tr>
                <th>Nama Kelompok</th>
                <td>:</td>
                <td>{{ $detailKelompok->nama_kelompok }}</td>
            </tr>
            <tr>
                <th>Ketua</th>
                <td>:</td>
                <td>{{ $detailKelompok->mahasiswaKetua?->nama_mhs ?? '-' }}</td>
            </tr>
            <tr>
                <th>Program Studi</th>
                <td>:</td>
                <td>{{ $detailKelompok->mahasiswaKetua?->programStudi?->nama ?? '-' }}</td>
            </tr>
            <tr>
                <th>Jurusan</th>
                <td>:</td>
                <td>{{ $detailKelompok->mahasiswaKetua?->programStudi?->jurusan?->nama ?? '-' }}</td>
            </tr>
            <tr>
                <th>Perusahaan</th>
                <td>:</td>
                <td>{{ $detailKelompok->perusahaan?->nama_perusahaan ?? '-' }}</td>
            </tr>
            <tr>
                <th>Alamat Perusahaan</th>
                <td>:</td>
                <td>{{ $detailKelompok->perusahaan?->alamat ?: '-' }}</td>
            </tr>
            <tr>
                <th>Rentang Magang</th>
                <td>:</td>
                <td>
                    @if ($detailKelompok->mulai_magang && $detailKelompok->akhir_magang)
                        {{ $detailKelompok->mulai_magang->format('d M Y') }} —
                        {{ $detailKelompok->akhir_magang->format('d M Y') }}
                    @else
                        -
                    @endif
                </td>
            </tr>
            @if ($detailKelompok->suratIzinProdi)
                <tr>
                    <th>Nomor Surat</th>
                    <td>:</td>
                    <td>{{ $detailKelompok->suratIzinProdi->nomor_surat }}</td>
                </tr>
                <tr>
                    <th>Tanggal Surat</th>
                    <td>:</td>
                    <td>{{ $detailKelompok->suratIzinProdi->tanggal_surat?->format('d M Y') }}</td>
                </tr>
            @endif
        </table>
        <br>

        <h5 class="fw-bold m-0">Dokumen - Dokumen</h5>
        <p class="detail-subtitle small">Status verifikasi dokumen awal oleh Koordinator Magang</p>
        <hr>

        @foreach ($dokumenAnggota as $section)
            <div class="mb-4">
                <h6 class="fw-semibold mb-2">
                    {{ $section['mahasiswa']->nama_mhs }} - {{ $section['jabatan'] }}
                </h6>
                <div class="table-responsive">
                    <table class="table table-bordered align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Dokumen</th>
                                <th width="22%" class="text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($section['dokumen'] as $doc)
                                <tr>
                                    <td>
                                        {{ ucwords(strtolower($doc['nama'])) }}
                                        @if ($doc['catatan'])
                                            <p class="small text-muted mb-0 mt-1">Catatan: {{ $doc['catatan'] }}</p>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <span class="badge rounded-pill {{ $doc['badge']['class'] }}">
                                            {{ $doc['badge']['label'] }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endforeach

        <hr>
        <div class="d-flex flex-column flex-md-row justify-content-between gap-2">
            <a href="{{ route('apps.surat-izin-prodi') }}" class="btn btn-secondary">Kembali</a>
            <div class="d-flex gap-2">
                @if ($detailKelompok->suratIzinProdi)
                    @can('update-surat-izin-prodi')
                        <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal"
                            data-bs-target="#modalEditNomorSuratIzinProdi">
                            Edit nomor surat
                        </button>
                    @endcan
                    <a href="{{ route('apps.surat-izin-prodi.unduh', $detailKelompok) }}"
                        class="btn btn-primary" target="_blank">
                        Unduh surat
                    </a>
                @elseif ($canTerbitkan)
                    @can('create-surat-izin-prodi')
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                            data-bs-target="#modalTerbitkanSuratIzinProdi">
                            Terbitkan surat
                        </button>
                    @endcan
                @else
                    <button type="button" class="btn btn-primary" disabled
                        title="Lengkapi alamat perusahaan terlebih dahulu">
                        Terbitkan surat
                    </button>
                @endif
            </div>
        </div>
    </div>
</div>

@can('create-surat-izin-prodi')
@if (! $detailKelompok->suratIzinProdi && $canTerbitkan)
    <div class="modal fade" id="modalTerbitkanSuratIzinProdi" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('apps.surat-izin-prodi.terbitkan', $detailKelompok) }}" method="post"
                    id="formTerbitkanSuratIzinProdi">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">Terbitkan Surat Izin Prodi</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        @if ($nomorTerakhir)
                            <div class="alert alert-info mb-3" role="alert">
                                Nomor terakhir digunakan: <strong>{{ $nomorTerakhir }}</strong>
                            </div>
                        @endif

                        @if ($riwayatNomor->isNotEmpty())
                            <p class="small text-muted mb-2">Riwayat nomor terakhir:</p>
                            <ul class="small text-muted">
                                @foreach ($riwayatNomor as $nomor)
                                    <li>{{ $nomor }}</li>
                                @endforeach
                            </ul>
                        @endif

                        <div class="mb-3">
                            <label for="nomor_surat" class="form-label">Nomor Surat <span
                                    class="text-danger">*</span></label>
                            <input type="text" name="nomor_surat" id="nomor_surat" class="form-control"
                                placeholder="Contoh: 357/JUR.BI/VIII/2025" required>
                        </div>
                        <div class="mb-3">
                            <label for="tanggal_surat" class="form-label">Tanggal Surat <span
                                    class="text-danger">*</span></label>
                            <input type="date" name="tanggal_surat" id="tanggal_surat" class="form-control"
                                value="{{ now()->toDateString() }}" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Terbitkan & Unduh</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endif
@endcan

@can('update-surat-izin-prodi')
@if ($detailKelompok->suratIzinProdi)
    <div class="modal fade" id="modalEditNomorSuratIzinProdi" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('apps.surat-izin-prodi.update-nomor', $detailKelompok) }}" method="post"
                    id="formEditNomorSuratIzinProdi">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Nomor Surat</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p class="small text-muted mb-3">
                            Perubahan nomor surat akan memperbarui file PDF surat izin prodi.
                        </p>
                        <div class="mb-3">
                            <label for="edit_nomor_surat" class="form-label">Nomor Surat <span
                                    class="text-danger">*</span></label>
                            <input type="text" name="nomor_surat" id="edit_nomor_surat" class="form-control"
                                value="{{ old('nomor_surat', $detailKelompok->suratIzinProdi->nomor_surat) }}"
                                placeholder="Contoh: 357/JUR.BI/VIII/2025" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endif
@endcan
