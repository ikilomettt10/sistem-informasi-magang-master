<hr style="border: 1.5px solid #a1a1a1;">
<h5 class="fw-bold m-0">Informasi</h5>
<p class="detail-subtitle mb-0 small">Informasi umum terkait pendaftaran magang kerja industri</p>
<hr>

<table class="detail-info-table w-100" cellpadding="4">
    <tr>
        <th>Nama Kelompok</th>
        <td>:</td>
        <td>{{ $kelompok?->nama_kelompok ?? '-' }}</td>
    </tr>
    <tr>
        <th>Nama Perusahaan Magang</th>
        <td>:</td>
        <td>{{ $perusahaan->nama_perusahaan }}</td>
    </tr>
    <tr>
        <th>Prodi Kelompok Magang</th>
        <td>:</td>
        <td>{{ $prodiKelompok }}</td>
    </tr>
    <tr>
        <th>Rentang Magang</th>
        <td>:</td>
        <td id="rentang_magang_info">{{ $rentangMagang }}</td>
    </tr>
    @if ($kelompok && ! ($isUndanganDetail ?? false))
        <tr>
            <th>Status Pendaftaran</th>
            <td>:</td>
            <td>
                <span class="badge rounded-pill {{ $status['class'] }}">{{ $status['label'] }}</span>
            </td>
        </tr>
        @if ($showBatasPemberkasan ?? false)
            <tr>
                <th>Batas Pemberkasan Pendaftaran</th>
                <td>:</td>
                <td>{{ $kelompok->slot_locked_until->format('d M Y H:i') }}</td>
            </tr>
        @endif
        @if (($isMagangMonitoring ?? false) || ($isPlottingDospem ?? false))
            <tr>
                <th>Dosen Pembimbing</th>
                <td>:</td>
                <td>
                    {{ $kelompok->dosen?->nama_dosen ?? 'Belum ditentukan' }}
                    @if (($isPlottingDospem ?? false) && $kelompok->id_dosen)
                        @if ($isPlottingDipublikasikan ?? false)
                            <span class="badge rounded-pill bg-success-subtle text-success ms-1">
                                Sudah dipublikasikan
                            </span>
                        @else
                            <span class="badge rounded-pill bg-info-subtle text-info ms-1">
                                Belum dipublikasikan
                            </span>
                        @endif
                    @endif
                </td>
            </tr>
        @endif
    @endif
    @if (($isUndanganDetail ?? false) && ($statusUndangan ?? null) === 'ditolak' && filled($alasanPenolakan ?? null))
        <tr>
            <th>Alasan Penolakan</th>
            <td>:</td>
            <td style="white-space: pre-wrap;">{{ $alasanPenolakan }}</td>
        </tr>
    @endif
    @if (($isUndanganDetail ?? false) && ($statusUndangan ?? null))
        <tr>
            <th>Status Undangan</th>
            <td>:</td>
            <td>
                @php
                    $undanganBadge = match ($statusUndangan) {
                        'menunggu' => ['label' => 'Menunggu', 'class' => 'bg-warning-subtle text-warning'],
                        'diterima' => ['label' => 'Diterima', 'class' => 'bg-success-subtle text-success'],
                        default => ['label' => 'Ditolak', 'class' => 'bg-danger-subtle text-danger'],
                    };
                @endphp
                <span class="badge rounded-pill {{ $undanganBadge['class'] }}">{{ $undanganBadge['label'] }}</span>
            </td>
        </tr>
    @endif
</table>
