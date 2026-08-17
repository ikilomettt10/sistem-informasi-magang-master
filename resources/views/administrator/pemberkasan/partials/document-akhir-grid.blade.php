@php
    $docsAkhir = ($docAkhir ?? collect())->values();
    $isMahasiswaView = $isMahasiswaView ?? false;
    $verifierRole = $verifierRole ?? null;
    $akhirContext = $akhirContext ?? [];
@endphp

<div class="table-responsive dokumen-grid-responsive">
    <table class="table table-bordered table-sm mb-0 align-middle dokumen-akhir-table">
        <thead class="table-light">
            <tr>
                <th>Dokumen</th>
                <th class="text-center" width="22%">Status</th>
                <th class="text-center" width="24%">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($docsAkhir as $item)
                @php
                    $pemberkasan = $item->pemberkasans->first()
                        ?? ($magang?->pemberkasans?->firstWhere('id_jenis_dokumen', $item->id));
                    $isLink = $item->isLink();
                    $hasContent = (bool) $pemberkasan?->hasContent();
                    $sudahDiajukan = (bool) ($akhirContext['diajukan'] ?? false);
                    $isDiverifikasiAdmin = ($pemberkasan?->status_verifikasi_admin) === 'diverifikasi';
                    $isRevisiDokumen = (bool) ($pemberkasan?->isRevisiAkhir());
                    $locked = $isDiverifikasiAdmin
                        || ((bool) $pemberkasan?->isLockedAkhir($sudahDiajukan) && ! $isRevisiDokumen);
                    $canUpload = $isMahasiswaView
                        && ($akhirContext['can_upload_any'] ?? false)
                        && ! $isDiverifikasiAdmin
                        && (! $sudahDiajukan || $isRevisiDokumen);

                    if ($isMahasiswaView) {
                        $statusBadge = match (true) {
                            ($pemberkasan?->status_verifikasi_admin) === 'diverifikasi' => [
                                'label' => 'Diverifikasi',
                                'class' => 'bg-success-subtle text-success',
                            ],
                            ($pemberkasan?->isRevisiAkhir()) => [
                                'label' => 'Revisi',
                                'class' => 'bg-warning-subtle text-warning',
                            ],
                            $hasContent => [
                                'label' => 'Belum diverifikasi',
                                'class' => 'bg-secondary-subtle text-secondary',
                            ],
                            default => null,
                        };
                    } elseif ($verifierRole === 'admin') {
                        $statusBadge = match (true) {
                            ($pemberkasan?->status_verifikasi_koordinator) === 'diverifikasi' => [
                                'label' => 'Diverifikasi Koordinator Magang',
                                'class' => 'bg-success-subtle text-success',
                            ],
                            ($pemberkasan?->status_verifikasi_admin) === 'diverifikasi' => [
                                'label' => 'Diverifikasi Admin Prodi',
                                'class' => 'bg-info-subtle text-info',
                            ],
                            ($pemberkasan?->status_verifikasi_admin) === 'revisi' => [
                                'label' => 'Revisi',
                                'class' => 'bg-warning-subtle text-warning',
                            ],
                            $hasContent => [
                                'label' => 'Belum diverifikasi',
                                'class' => 'bg-secondary-subtle text-secondary',
                            ],
                            default => null,
                        };
                    } elseif ($verifierRole === 'koordinator') {
                        $statusBadge = match (true) {
                            ($pemberkasan?->status_verifikasi_koordinator) === 'diverifikasi' => [
                                'label' => 'Diverifikasi Koordinator Magang',
                                'class' => 'bg-success-subtle text-success',
                            ],
                            ($pemberkasan?->status_verifikasi_admin) === 'diverifikasi' => [
                                'label' => 'Diverifikasi Admin Prodi',
                                'class' => 'bg-info-subtle text-info',
                            ],
                            ($pemberkasan?->status_verifikasi_koordinator) === 'revisi' => [
                                'label' => 'Revisi',
                                'class' => 'bg-warning-subtle text-warning',
                            ],
                            $hasContent => [
                                'label' => 'Belum diverifikasi',
                                'class' => 'bg-secondary-subtle text-secondary',
                            ],
                            default => null,
                        };
                    } else {
                        $statusBadge = $hasContent
                            ? ['label' => 'Tersedia', 'class' => 'bg-secondary-subtle text-secondary']
                            : null;
                    }

                    $catatan = $pemberkasan?->catatan_admin
                        ?: $pemberkasan?->catatan_koordinator
                        ?: $pemberkasan?->catatan;
                    $viewUrl = null;
                    $embedUrl = null;
                    if ($hasContent) {
                        if ($isLink) {
                            $viewUrl = $pemberkasan?->link_url;
                            $embedUrl = $viewUrl;
                        } elseif ($detailMahasiswa ?? null) {
                            $viewUrl = route('apps.pemberkasan.lihat-dokumen', [$detailMahasiswa, $item]);
                            $embedUrl = route('apps.pemberkasan.embed-dokumen', [$detailMahasiswa, $item]);
                        } else {
                            $viewUrl = $pemberkasan?->file_url;
                            $embedUrl = $viewUrl;
                        }
                    }

                    $statusAdmin = $pemberkasan?->status_verifikasi_admin ?? 'belum';
                    $statusKoordinator = $pemberkasan?->status_verifikasi_koordinator ?? 'belum';
                    $statusUntukVerifier = $verifierRole === 'koordinator' ? $statusKoordinator : $statusAdmin;
                    $catatanUntukVerifier = $verifierRole === 'koordinator'
                        ? ($pemberkasan?->catatan_koordinator ?? '')
                        : ($pemberkasan?->catatan_admin ?? '');

                    $canVerify = $verifierRole
                        && $hasContent
                        && ($akhirContext['can_verifikasi'] ?? false);
                @endphp
                <tr class="dokumen-row" data-jenis-id="{{ $item->id }}" data-pemberkasan-id="{{ $pemberkasan?->id }}"
                    data-is-link="{{ $isLink ? '1' : '0' }}">
                    <td class="dokumen-info-cell">
                        <div class="d-flex align-items-start gap-2">
                            <i
                                class="mdi {{ $isLink ? 'mdi-link-variant' : 'mdi-file-pdf-box-outline' }} dokumen-pdf-icon flex-shrink-0 {{ $hasContent ? 'text-danger' : 'text-muted' }}"></i>
                            <div class="min-w-0 flex-grow-1">
                                <div class="fw-semibold text-break dokumen-doc-title">{{ ucwords(strtolower($item->nama)) }}
                                    <span class="text-danger">*</span>
                                </div>
                                @if ($isLink)
                                    <div class="small text-muted">Tipe: Link URL</div>
                                @endif
                                @if ($catatan && ($pemberkasan?->isRevisiAkhir()))
                                    <div class="small text-warning mt-1 text-break">Catatan: {{ $catatan }}</div>
                                @endif
                                @if ($isMahasiswaView && $canUpload && ! $isLink)
                                    <p class="small text-muted mb-0 mt-1 dokumen-akhir-filename"
                                        @if ($pemberkasan?->nama_file && $pemberkasan->nama_file !== 'link')
                                            title="{{ $pemberkasan->nama_file }}"
                                        @endif>
                                        @if ($pemberkasan?->nama_file && $pemberkasan->nama_file !== 'link')
                                            File yang dipilih : {{ $pemberkasan->nama_file }}
                                        @endif
                                    </p>
                                @elseif ($isMahasiswaView && $hasContent && ! $isLink && $pemberkasan?->nama_file && $pemberkasan->nama_file !== 'link')
                                    <p class="small text-muted mb-0 mt-1 dokumen-akhir-filename"
                                        title="{{ $pemberkasan->nama_file }}">
                                        File yang dipilih : {{ $pemberkasan->nama_file }}
                                    </p>
                                @endif
                                @if ($canUpload && $isLink)
                                    <div class="input-group input-group-sm mt-2" style="max-width: 420px;">
                                        <input type="url" class="form-control dokumen-akhir-link"
                                            placeholder="https://..." value="{{ $pemberkasan?->link_url }}">
                                        <button type="button" class="btn btn-outline-primary btn-simpan-link-akhir">
                                            Simpan
                                        </button>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td class="text-center dokumen-status-cell">
                        @if ($statusBadge)
                            <span class="badge rounded-pill {{ $statusBadge['class'] }}">{{ $statusBadge['label'] }}</span>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td class="text-center dokumen-aksi-cell">
                        @if ($verifierRole && $hasContent && $embedUrl)
                            <button type="button"
                                class="btn btn-sm btn-outline-warning mx-1 my-1 btn-detail-verifikasi-akhir"
                                data-view-url="{{ $embedUrl }}"
                                data-doc-nama="{{ ucwords(strtolower($item->nama)) }}"
                                data-pemberkasan-id="{{ $pemberkasan?->id }}"
                                data-verifikasi-status="{{ $statusUntukVerifier }}"
                                data-verifikasi-catatan="{{ $catatanUntukVerifier }}"
                                data-can-verifikasi="{{ $canVerify ? '1' : '0' }}"
                                data-is-link="{{ $isLink ? '1' : '0' }}"
                                title="Detail Dokumen">
                                <i class="bx bx-show"></i> Detail
                            </button>
                        @elseif ($viewUrl)
                            <a href="{{ $viewUrl }}" target="_blank" rel="noopener noreferrer"
                                class="btn btn-sm btn-outline-warning mx-1 my-1" title="Lihat">
                                <i class="bx bx-show"></i> Detail
                            </a>
                        @endif

                        @if ($canUpload && ! $isLink)
                            <label class="btn btn-sm {{ $hasContent ? 'btn-outline-success' : 'btn-outline-primary' }} mx-1 my-1 mb-0"
                                title="{{ $hasContent ? 'Ganti Berkas' : 'Unggah' }}">
                                <i class="bx {{ $hasContent ? 'bx-edit' : 'bx-upload' }}"></i> {{ $hasContent ? 'Edit' : 'Unggah' }}
                                <input type="file" class="d-none dokumen-akhir-file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                            </label>
                        @elseif ($isMahasiswaView && $hasContent && $locked && ! $isDiverifikasiAdmin)
                            <span class="small text-muted">Terkunci</span>
                        @endif

                        @if (! $viewUrl && ! $canUpload && ! ($verifierRole && $hasContent))
                            <span class="small text-muted">-</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="text-center text-muted py-4">
                        Belum ada jenis dokumen pemberkasan akhir. Jalankan seeder jenis dokumen.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
