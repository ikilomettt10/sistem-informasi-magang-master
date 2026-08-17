@php
    $docsAkhir = ($docAkhir ?? collect())->values();

    $dokumenGabungan = collect();

    foreach (
        ($doc ?? collect())
            ->whereIn('jenis', ['pendaftaran'])
            ->filter(fn ($item) => ($item->tahap ?? 'tahap_1') === 'tahap_1')
            ->sortBy('nama') as $item
    ) {
        $dokumenGabungan->push([
            'item' => $item,
            'tahap' => 'Tahap 1',
            'pemberkasan' => $item->pemberkasans->first(),
            'is_akhir' => false,
        ]);
    }

    foreach (
        ($doc ?? collect())
            ->whereIn('jenis', ['pendaftaran'])
            ->filter(fn ($item) => ($item->tahap ?? 'tahap_1') === 'tahap_2')
            ->sortBy('nama') as $item
    ) {
        $dokumenGabungan->push([
            'item' => $item,
            'tahap' => 'Tahap 2',
            'pemberkasan' => $item->pemberkasans->first(),
            'is_akhir' => false,
        ]);
    }

    foreach ($docsAkhir as $item) {
        $pemberkasan = $item->pemberkasans->first()
            ?? ($magang?->pemberkasans?->firstWhere('id_jenis_dokumen', $item->id));

        $dokumenGabungan->push([
            'item' => $item,
            'tahap' => 'Pemberkasan Akhir',
            'pemberkasan' => $pemberkasan,
            'is_akhir' => true,
        ]);
    }
@endphp

<div class="mb-3">
    <h6 class="fw-semibold mb-2">Informasi Mahasiswa</h6>
    <table class="table table-sm table-borderless mb-0">
        <tr>
            <td style="width: 140px;">Nama</td>
            <td>: {{ $member->nama_mhs ?? '-' }}</td>
        </tr>
        <tr>
            <td>NIM</td>
            <td>: {{ $member->nim ?? '-' }}</td>
        </tr>
        <tr>
            <td>Program Studi</td>
            <td>: {{ $member->programStudi?->nama ?? '-' }}</td>
        </tr>
        <tr>
            <td>Judul Laporan</td>
            <td>: {{ $magang?->judul_laporan_magang ?? '-' }}</td>
        </tr>
    </table>
</div>

<div class="table-responsive">
    <table class="table table-bordered table-sm mb-0 align-middle">
        <thead class="table-light">
            <tr>
                <th>Dokumen</th>
                <th class="text-center" width="18%">Tahap</th>
                <th class="text-center" width="22%">Status</th>
                <th class="text-center" width="12%">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($dokumenGabungan as $row)
                @php
                    $item = $row['item'];
                    $pemberkasan = $row['pemberkasan'];
                    $isAkhir = $row['is_akhir'];
                    $isLink = method_exists($item, 'isLink') ? $item->isLink() : false;

                    $diverifikasiKoordinator = $isAkhir
                        ? ($pemberkasan?->status_verifikasi_koordinator === 'diverifikasi')
                        : ($pemberkasan?->status_verifikasi === 'diverifikasi');

                    $hasContent = $diverifikasiKoordinator
                        && (
                            $isAkhir
                                ? (bool) $pemberkasan?->hasContent()
                                : (bool) $pemberkasan
                        );

                    $viewUrl = $hasContent ? $pemberkasan?->file_url : null;
                    $statusBadge = $hasContent
                        ? [
                            'label' => 'Diverifikasi oleh Koordinator Magang',
                            'class' => 'bg-success-subtle text-success',
                        ]
                        : null;
                @endphp
                <tr>
                    <td>
                        <div class="d-flex align-items-start gap-2">
                            <i class="mdi {{ $isLink ? 'mdi-link-variant' : 'mdi-file-pdf-box-outline' }} dokumen-pdf-icon flex-shrink-0 {{ $hasContent ? 'text-danger' : 'text-muted' }}"></i>
                            <div>
                                <span class="fw-semibold">{{ ucwords(strtolower($item->nama)) }}</span>
                                @if ($isLink)
                                    <div class="small text-muted">Tipe: Link URL</div>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td class="text-center">
                        <span class="badge rounded-pill bg-primary-subtle text-primary">{{ $row['tahap'] }}</span>
                    </td>
                    <td class="text-center">
                        @if ($statusBadge)
                            <span class="badge rounded-pill {{ $statusBadge['class'] }}">{{ $statusBadge['label'] }}</span>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td class="text-center">
                        @if ($viewUrl)
                            <a href="{{ $viewUrl }}" target="_blank" rel="noopener noreferrer"
                                class="btn btn-sm btn-outline-warning" title="Lihat">
                                <i class="bx bx-show"></i> Detail
                            </a>
                        @else
                            <span class="small text-muted">-</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center text-muted py-4">
                        Belum ada dokumen pemberkasan.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
