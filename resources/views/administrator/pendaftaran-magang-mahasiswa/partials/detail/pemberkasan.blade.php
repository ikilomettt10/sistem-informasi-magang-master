@if ($showDokumenSection ?? false)
    <br><br>
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-start gap-2">
        <div>
            <h5 class="fw-bold m-0">Dokumen - Dokumen</h5>
            <p class="detail-subtitle small mb-0">Semua dokumen - dokumen pendukung magang kerja industri</p>
        </div>
        @if ($canTampilkanVerifikasiSemuaBerkas ?? (($canVerifikasiDokumenTahap1 ?? false) || ($canVerifikasiDokumenTahap2 ?? false)))
            <button type="button"
                class="btn btn-success btn-sm flex-shrink-0"
                id="btnVerifikasiSemuaBerkas"
                data-url="{{ route('apps.pendaftaran-magang-administrator.verifikasi-semua-berkas', $kelompok) }}">
                <i class="mdi mdi-check-all me-1"></i> Verifikasi Semua berkas
            </button>
        @endif
    </div>
    <hr>

    <div id="pemberkasanSuccessAlert">
        @if (session('pemberkasan_success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="mdi mdi-check-all me-2"></i> {{ session('pemberkasan_success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
    </div>

    @if (($pemberkasanLocked ?? false) && ! ($canVerifikasiPemberkasan ?? false) && ! ($faseTahap2Aktif ?? false))
        <div class="alert alert-info mb-3" role="alert" data-persistent>
            <i class="mdi mdi-information-outline me-1"></i>
            Pemberkasan pendaftaran sedang menunggu verifikasi Koordinator Magang. Berkas tidak dapat
            diubah hingga keputusan verifikasi dikeluarkan.
        </div>
    @endif

    @if (($pemberkasanTahap2Locked ?? false) && ! ($canVerifikasiDokumenTahap2 ?? false) && ($faseTahap2Aktif ?? false)
        && ($kelompok?->status_pemberkasan_tahap_2 ?? '') === \App\Models\KelompokMagang::PEMBERKASAN_TAHAP_2_MENUNGGU_VERIFIKASI)
        <div class="alert alert-info mb-3" role="alert" data-persistent>
            <i class="mdi mdi-information-outline me-1"></i>
            Pemberkasan tahap kedua sedang menunggu verifikasi Koordinator Magang. Berkas tidak dapat
            diubah hingga keputusan verifikasi dikeluarkan.
        </div>
    @endif

    <div class="accordion accordion-dokumen-anggota" id="accordionPendaftaranMagangDokumen">
        @foreach ($dokumenAnggotaSections as $index => $section)
            @php
                $member = $section['mahasiswa'];
                $sectionId = 'pendaftaranMagangDokumen'.$member->id;
                $isExpanded = (int) $member->id === (int) $mahasiswa->id;
            @endphp
            <div class="accordion-item">
                <h2 class="accordion-header" id="heading{{ $sectionId }}">
                    <button class="accordion-button {{ $isExpanded ? '' : 'collapsed' }}" type="button"
                        data-bs-toggle="collapse" data-bs-target="#collapse{{ $sectionId }}"
                        aria-expanded="{{ $isExpanded ? 'true' : 'false' }}"
                        aria-controls="collapse{{ $sectionId }}">
                        <span class="accordion-dokumen-label text-truncate">
                            ({{ $section['nama'] }} - {{ $section['jabatan'] }})
                        </span>
                        @include('administrator.pendaftaran-magang-mahasiswa.partials.document-pendaftaran-progress', [
                            'progress' => $section['progress'],
                        ])
                    </button>
                </h2>
                <div id="collapse{{ $sectionId }}"
                    class="accordion-collapse collapse dokumen-pendaftaran-section {{ $isExpanded ? 'show' : '' }}"
                    aria-labelledby="heading{{ $sectionId }}"
                    data-bs-parent="#accordionPendaftaranMagangDokumen"
                    data-progress-uploaded="{{ $section['progress']['uploaded'] }}"
                    data-progress-total="{{ $section['progress']['total'] }}"
                    data-progress-tahap="{{ $section['progress']['tahap'] ?? 'tahap_1' }}">
                    <div class="accordion-body">
                        @include('administrator.pendaftaran-magang-mahasiswa.partials.document-pendaftaran-grid', [
                            'kelompok' => $kelompok,
                            'memberMahasiswa' => $member,
                            'pemberkasanByDoc' => $section['pemberkasanByDoc'],
                            'canEditPemberkasan' => $section['canEditPemberkasan'],
                            'canEditPemberkasanTahap2' => $section['canEditPemberkasanTahap2'] ?? false,
                            'faseTahap2Aktif' => $section['faseTahap2Aktif'] ?? ($faseTahap2Aktif ?? false),
                            'canVerifikasiPemberkasan' => $canVerifikasiPemberkasan ?? false,
                            'canVerifikasiDokumenTahap1' => $canKoreksiVerifikasiTahap1 ?? ($canVerifikasiDokumenTahap1 ?? false),
                            'canVerifikasiDokumenTahap2' => $canKoreksiVerifikasiTahap2 ?? ($canVerifikasiDokumenTahap2 ?? false),
                            'wajibProposal' => $wajibProposal ?? false,
                            'isMagangMonitoring' => $isMagangMonitoring ?? false,
                            'adminProdiFrMg003Validated' => $section['adminProdiFrMg003Validated'] ?? false,
                            'adminProdiFrMg005Validated' => $section['adminProdiFrMg005Validated'] ?? false,
                        ])
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    @if ($faseTahap2Aktif ?? false)
        <p class="small text-danger mt-3 mb-0">
            <i><span class="text-danger">*</span>) Dokumen tahap 2 wajib diunggah.
                Progress di atas menghitung kelengkapan dokumen tahap 2.
                <br>
            *Pastikan bahwa dokumen yang ter-upload sudah mendapat persetujuan dosen
            pembimbing.</i>
        </p>
    @elseif ($canEditPemberkasan ?? false)
        <p class="small text-danger mt-3 mb-0">
            <i><span class="text-danger">*</span>) Wajib diisi.
                @if ($wajibProposal ?? false)
                    Proposal Magang wajib diunggah karena perusahaan mensyaratkannya.
                @else
                    Proposal Magang bersifat opsional.
                @endif
                <br>
            *Pastikan bahwa dokumen yang ter-upload sudah mendapat persetujuan dosen
            pembimbing.</i>
        </p>
    @endif
@elseif ($kelompok && ($kelompok->status_pendaftaran_magang ?? '') === 'menunggu_persetujuan' && ! ($isMagangMonitoring ?? false))
    <div class="alert alert-info mt-4 mb-0" role="alert" data-persistent>
        <i class="mdi mdi-information-outline me-1"></i>
        Pengajuan pendaftaran sedang menunggu persetujuan Koordinator Magang. Bagian unggah dokumen
        akan tersedia setelah pengajuan disetujui.
    </div>
@endif
