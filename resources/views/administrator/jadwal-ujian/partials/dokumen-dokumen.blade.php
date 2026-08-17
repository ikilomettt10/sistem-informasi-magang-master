{{--
    Partial: dokumen-dokumen.blade.php
    Variables dibutuhkan:
      - $ujianMagang : instance UjianMagang (sudah di-load relasi yang diperlukan)
--}}

<h5 class="fw-bold m-0">Dokumen - Dokumen</h5>
<p class="detail-subtitle small">Semua dokumen pendukung ujian magang</p>
<hr>

<div class="accordion" id="accordionDokumenUjian">

    {{-- Grup 1: Dokumen Mahasiswa --}}
    <div class="accordion-item">
        <h2 class="accordion-header" id="headingDokumenMahasiswa">
            <button class="accordion-button" type="button" data-bs-toggle="collapse"
                data-bs-target="#collapseDokumenMahasiswa" aria-expanded="true"
                aria-controls="collapseDokumenMahasiswa">
                Dokumen Mahasiswa
            </button>
        </h2>
        <div id="collapseDokumenMahasiswa" class="accordion-collapse collapse show"
            aria-labelledby="headingDokumenMahasiswa" data-bs-parent="#accordionDokumenUjian">
            <div class="accordion-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered table-sm align-middle mb-0 dokumen-pendaftaran-table">
                        <thead class="table-light">
                            <tr>
                                <th>Dokumen</th>
                                <th class="text-center" width="22%">Status</th>
                                <th class="text-center" width="20%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <i class="mdi mdi-file-document-box-outline dokumen-pdf-icon flex-shrink-0 {{ $ujianMagang->dokumen_laporan ? 'text-primary' : 'text-muted' }}"></i>
                                        <div>
                                            <span class="fw-semibold">Laporan Magang</span>
                                            <p class="small text-muted mb-0">Dokumen laporan (Google Docs / Google Drive / OneDrive)</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-center">
                                    @if ($ujianMagang->dokumen_laporan)
                                        <span class="badge bg-success-subtle text-success">Tersedia</span>
                                    @else
                                        <span class="badge bg-secondary-subtle text-secondary">Belum Ada</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if ($ujianMagang->dokumen_laporan)
                                        <a href="{{ $ujianMagang->dokumen_laporan }}" target="_blank"
                                            rel="noopener noreferrer" class="btn btn-primary btn-sm">
                                            <i class="bx bx-link-external me-1"></i> Buka
                                        </a>
                                    @else
                                        <button class="btn btn-outline-secondary btn-sm" disabled>Belum Ada</button>
                                    @endif
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Grup 2: Dokumen Cetak --}}
    <div class="accordion-item">
        <h2 class="accordion-header" id="headingDokumenCetak">
            <button
                class="accordion-button {{ in_array($ujianMagang->status, ['dijadwalkan', 'revisi', 'selesai']) ? '' : 'collapsed' }}"
                type="button" data-bs-toggle="collapse" data-bs-target="#collapseDokumenCetak"
                aria-expanded="{{ in_array($ujianMagang->status, ['dijadwalkan', 'revisi', 'selesai']) ? 'true' : 'false' }}"
                aria-controls="collapseDokumenCetak">
                Dokumen Cetak
            </button>
        </h2>
        <div id="collapseDokumenCetak"
            class="accordion-collapse collapse {{ in_array($ujianMagang->status, ['dijadwalkan', 'revisi', 'selesai']) ? 'show' : '' }}"
            aria-labelledby="headingDokumenCetak" data-bs-parent="#accordionDokumenUjian">
            <div class="accordion-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered table-sm align-middle mb-0 dokumen-pendaftaran-table">
                        <thead class="table-light">
                            <tr>
                                <th>Dokumen</th>
                                <th class="text-center" width="22%">Status</th>
                                <th class="text-center" width="20%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            {{-- Form Permohonan Ujian --}}
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <i class="mdi mdi-file-pdf-box-outline dokumen-pdf-icon flex-shrink-0 {{ in_array($ujianMagang->status, ['dijadwalkan', 'revisi', 'selesai']) ? 'text-danger' : 'text-muted' }}"></i>
                                        <div>
                                            <span class="fw-semibold">Form Permohonan Ujian</span>
                                            <p class="small text-muted mb-0">Formulir permohonan pelaksanaan ujian magang</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-center">
                                    @if (in_array($ujianMagang->status, ['dijadwalkan', 'revisi', 'selesai']) && $ujianMagang->approved_by_koordinator_at)
                                        <span class="badge bg-success-subtle text-success">Tersedia</span>
                                    @elseif (in_array($ujianMagang->status, ['dijadwalkan', 'revisi', 'selesai']))
                                        <span class="badge bg-warning-subtle text-warning">Menunggu Koordinator</span>
                                    @else
                                        <span class="badge bg-secondary-subtle text-secondary">Belum Tersedia</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if (in_array($ujianMagang->status, ['dijadwalkan', 'revisi', 'selesai']) && $ujianMagang->approved_by_koordinator_at)
                                        <a href="{{ route('apps.cetak.jadwal-ujian.pdf', $ujianMagang->id) }}"
                                            target="_blank" class="btn btn-danger btn-sm">
                                            <i class="bx bx-printer me-1"></i> Cetak
                                        </a>
                                    @else
                                        <button class="btn btn-outline-secondary btn-sm" disabled>Belum Tersedia</button>
                                    @endif
                                </td>
                            </tr>

                            {{-- Surat Revisi Ujian --}}
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <i class="mdi mdi-file-pdf-box-outline dokumen-pdf-icon flex-shrink-0 {{ $ujianMagang->published_at ? 'text-danger' : 'text-muted' }}"></i>
                                        <div>
                                            <span class="fw-semibold">Surat Revisi Ujian</span>
                                            <p class="small text-muted mb-0">Lembar catatan revisi dengan paraf dosen penguji</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-center">
                                    @if ($ujianMagang->published_at)
                                        <span class="badge bg-success-subtle text-success">Tersedia</span>
                                    @else
                                        <span class="badge bg-secondary-subtle text-secondary">Belum Tersedia</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if ($ujianMagang->published_at)
                                        <a href="{{ route('apps.cetak.jadwal-ujian.surat-revisi', $ujianMagang->id) }}"
                                            target="_blank" class="btn btn-danger btn-sm">
                                            <i class="bx bx-printer me-1"></i> Cetak
                                        </a>
                                    @else
                                        <button class="btn btn-outline-secondary btn-sm" disabled>Belum Tersedia</button>
                                    @endif
                                </td>
                            </tr>

                            {{-- Berita Acara Ujian --}}
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <i class="mdi mdi-file-pdf-box-outline dokumen-pdf-icon flex-shrink-0 {{ $ujianMagang->hasil_ujian ? 'text-danger' : 'text-muted' }}"></i>
                                        <div>
                                            <span class="fw-semibold">Berita Acara Ujian</span>
                                            <p class="small text-muted mb-0">Berita acara pelaksanaan dan hasil ujian magang</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-center">
                                    @if ($ujianMagang->hasil_ujian)
                                        <span class="badge bg-success-subtle text-success">Tersedia</span>
                                    @else
                                        <span class="badge bg-secondary-subtle text-secondary">Belum Tersedia</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if ($ujianMagang->status === 'selesai' && $ujianMagang->hasil_ujian)
                                        <a href="{{ route('apps.cetak.jadwal-ujian.berita-acara', $ujianMagang->id) }}"
                                            target="_blank" class="btn btn-danger btn-sm">
                                            <i class="bx bx-printer me-1"></i> Cetak
                                        </a>
                                    @else
                                        <button class="btn btn-outline-secondary btn-sm" disabled>Belum Tersedia</button>
                                    @endif
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</div>{{-- /accordion --}}
