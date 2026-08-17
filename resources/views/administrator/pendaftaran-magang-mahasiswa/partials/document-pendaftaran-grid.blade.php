<div class="table-responsive dokumen-grid-responsive">
    <table class="table table-bordered table-sm mb-0 dokumen-pendaftaran-table align-middle">
        <thead class="table-light">
            <tr>
                <th class="align-middle">Dokumen</th>
                <th class="text-center align-middle" width="22%">Status</th>
                <th class="text-center align-middle" width="{{ ($isMagangMonitoring ?? false) ? '12%' : '20%' }}">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @php
                $docs = $docPendaftaran
                    ->sortBy(fn ($doc) => ($doc->isTahap2() ? '1_' : '0_').$doc->nama)
                    ->values();
                $separatorShown = false;
            @endphp
            @foreach ($docs as $doc)
                @php
                    $pemberkasan = $pemberkasanByDoc->get((int) $doc->id);
                    $isWajib = $doc->isPendaftaranWajib($wajibProposal ?? false);
                    $isTahap2 = $doc->isTahap2();
                    $canEditThis = $isTahap2
                        ? (bool) ($canEditPemberkasanTahap2 ?? false)
                        : (bool) ($canEditPemberkasan ?? false);
                    $canVerifikasiThis = $isTahap2
                        ? (bool) ($canVerifikasiDokumenTahap2 ?? false)
                        : (bool) ($canVerifikasiDokumenTahap1 ?? false);
                    $memberPrefix = isset($memberMahasiswa) ? 'm'.$memberMahasiswa->id.'_' : '';
                    $inputId = $memberPrefix.'dokumen_'.$doc->id;
                    $rowId = $memberPrefix.'document'.$doc->id;
                    $supportsUnduh = preg_match('/FR-MG-00[345]/i', $doc->nama);
                    $needsAdminProdiGate = (bool) preg_match('/FR-MG-00[35]/i', $doc->nama);
                    $adminProdiValidated = true;
                    if ($needsAdminProdiGate) {
                        if (preg_match('/FR-MG-003/i', $doc->nama)) {
                            $adminProdiValidated = (bool) ($adminProdiFrMg003Validated ?? false);
                        } elseif (preg_match('/FR-MG-005/i', $doc->nama)) {
                            $adminProdiValidated = (bool) ($adminProdiFrMg005Validated ?? false);
                        }
                    }
                    $verifikasiStatus = $pemberkasan?->status_verifikasi ?? 'belum';
                    $docLabel = ucwords(strtolower($doc->nama));
                    $statusBadge = match ($verifikasiStatus) {
                        'diverifikasi' => ['label' => 'Diverifikasi', 'class' => 'bg-success-subtle text-success'],
                        'revisi' => ['label' => 'Revisi', 'class' => 'bg-warning-subtle text-warning'],
                        default => ['label' => 'Belum Diverifikasi', 'class' => 'bg-secondary-subtle text-secondary'],
                    };
                    $canUploadThisDoc = $canEditThis
                        && (! $needsAdminProdiGate || $adminProdiValidated)
                        && $verifikasiStatus !== 'diverifikasi';
                    $viewUrl = $pemberkasan && ($kelompok ?? null) && ($memberMahasiswa ?? null)
                        ? (($isMagangMonitoring ?? false)
                            ? route('apps.pendaftaran-magang-administrator.embed-dokumen', [$kelompok, $memberMahasiswa, $doc])
                            : route('apps.pendaftaran-magang-mahasiswa.lihat-dokumen', [$kelompok, $memberMahasiswa, $doc]))
                        : null;
                @endphp

                @if ($isTahap2 && ! $separatorShown && ($faseTahap2Aktif ?? false))
                    @php $separatorShown = true; @endphp
                    <tr class="table-light dokumen-section-separator">
                        <td colspan="3" class="fw-semibold small text-primary py-2">
                            Dokumen Pendaftaran Tahap Kedua
                        </td>
                    </tr>
                @endif

                <tr id="{{ $rowId }}"
                    class="dokumen-row"
                    data-tahap="{{ $isTahap2 ? 'tahap_2' : 'tahap_1' }}"
                    @if ($isMagangMonitoring ?? false)
                        data-pemberkasan-id="{{ $pemberkasan?->id }}"
                        data-verifikasi-status="{{ $verifikasiStatus }}"
                        data-verifikasi-catatan="{{ $pemberkasan?->catatan ?? '' }}"
                    @endif>
                    <td class="align-middle dokumen-info-cell">
                        <div class="d-flex align-items-start gap-2">
                            <i class="mdi mdi-file-pdf-box-outline dokumen-pdf-icon flex-shrink-0 {{ $pemberkasan ? 'text-danger' : 'text-muted' }}"></i>
                            <div class="min-w-0 flex-grow-1">
                                <div class="fw-semibold text-break dokumen-doc-title">
                                    {{ $docLabel }}
                                    @if ($isWajib)
                                        <span class="text-danger">*</span>
                                    @endif
                                </div>
                                @if ($supportsUnduh && ($kelompok ?? null) && ($memberMahasiswa ?? null) && ! ($isMagangMonitoring ?? false))
                                    @if ($needsAdminProdiGate && ! $adminProdiValidated)
                                        <button type="button"
                                            class="btn btn-sm btn-outline-secondary dokumen-unduh-template dokumen-unduh-admin-prodi-blocked"
                                            data-message="Silahkan menghadap ke Admin Prodi untuk memvalidasi persyaratan pendaftaran">
                                            Unduh template
                                        </button>
                                    @else
                                        <a href="{{ route('apps.pendaftaran-magang-mahasiswa.unduh-dokumen', [$kelompok, $memberMahasiswa, $doc]) }}"
                                            target="_blank" rel="noopener noreferrer"
                                            class="btn btn-sm btn-outline-secondary dokumen-unduh-template">
                                            Unduh template
                                        </a>
                                    @endif
                                @endif
                                @if ($canUploadThisDoc || ($pemberkasan?->nama_file && $pemberkasan->nama_file !== 'link'))
                                    <p class="small text-muted mb-0 mt-1 dokumen-pendaftaran-filename"
                                        id="{{ $inputId }}_label"
                                        @if ($pemberkasan?->nama_file && $pemberkasan->nama_file !== 'link')
                                            title="{{ $pemberkasan->nama_file }}"
                                        @endif>
                                        @if ($pemberkasan?->nama_file && $pemberkasan->nama_file !== 'link')
                                            File yang dipilih : {{ $pemberkasan->nama_file }}
                                        @endif
                                    </p>
                                @endif
                                @if (($pemberkasan?->catatan) && $verifikasiStatus === 'revisi' && ! ($isMagangMonitoring ?? false))
                                    <p class="small text-warning mb-0 mt-1 dokumen-pendaftaran-catatan text-break">Catatan: {{ $pemberkasan->catatan }}</p>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td class="text-center align-middle dokumen-status-cell">
                        @if ($pemberkasan)
                            <span class="badge rounded-pill {{ $statusBadge['class'] }} dokumen-persetujuan-status"
                                data-pemberkasan-id="{{ $pemberkasan->id }}">
                                {{ $statusBadge['label'] }}
                            </span>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td class="text-center align-middle dokumen-aksi-cell">
                        @if ($isMagangMonitoring ?? false)
                            @if ($pemberkasan && $viewUrl)
                                <button type="button"
                                    class="btn btn-sm btn-outline-warning mx-1 my-1 dokumen-pendaftaran-detail-koordinator"
                                    data-view-url="{{ $viewUrl }}"
                                    data-doc-nama="{{ $docLabel }}"
                                    data-pemberkasan-id="{{ $pemberkasan->id }}"
                                    data-verifikasi-status="{{ $verifikasiStatus }}"
                                    data-verifikasi-catatan="{{ $pemberkasan->catatan ?? '' }}"
                                    data-can-verifikasi="{{ $canVerifikasiThis ? '1' : '0' }}"
                                    title="Detail Dokumen">
                                    <i class="bx bx-show"></i> Detail
                                </button>
                            @else
                                <span class="small text-muted">-</span>
                            @endif
                        @else
                            <a href="{{ $viewUrl ?? '#' }}"
                                class="btn btn-sm btn-outline-warning mx-1 my-1 dokumen-pendaftaran-lihat {{ $viewUrl ? '' : 'd-none' }}"
                                target="_blank" rel="noopener noreferrer" title="Lihat">
                                <i class="bx bx-show"></i> Detail
                            </a>

                            @if ($canUploadThisDoc)
                                <button type="button"
                                    class="btn btn-sm mx-1 my-1 dokumen-pendaftaran-trigger {{ $pemberkasan ? 'btn-outline-success' : 'btn-outline-primary' }}"
                                    data-target="{{ $inputId }}" title="{{ $pemberkasan ? 'Edit Berkas' : 'Unggah Berkas' }}">
                                    <i class="bx {{ $pemberkasan ? 'bx-edit' : 'bx-upload' }}"></i> {{ $pemberkasan ? 'Edit' : 'Unggah' }}
                                </button>
                                <input type="file" name="dokumen_{{ $doc->id }}" id="{{ $inputId }}"
                                    class="d-none dokumen-pendaftaran-input" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png"
                                    data-label="{{ $inputId }}_label" data-row="#{{ $rowId }}"
                                    data-required="{{ $isWajib ? '1' : '0' }}"
                                    data-tahap="{{ $isTahap2 ? 'tahap_2' : 'tahap_1' }}"
                                    data-has-uploaded="{{ $pemberkasan ? '1' : '0' }}"
                                    data-saved-url="{{ $viewUrl ?? '' }}">
                            @elseif ($canEditThis && $needsAdminProdiGate && ! $adminProdiValidated)
                                <span class="badge rounded-pill bg-warning-subtle text-warning">
                                    Belum tervalidasi Admin Prodi
                                </span>
                            @endif
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
