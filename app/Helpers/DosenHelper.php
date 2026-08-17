<?php

if (! function_exists('jenisNomorDosenLabels')) {
    function jenisNomorDosenLabels(): array
    {
        return [
            \App\Models\Dosen::JENIS_NOMOR_NIP => 'NIP',
            \App\Models\Dosen::JENIS_NOMOR_NIPPPK => 'NIPPPK',
            \App\Models\Dosen::JENIS_NOMOR_NIK => 'NIK',
        ];
    }
}

if (! function_exists('labelJenisNomorDosen')) {
    function labelJenisNomorDosen(?string $jenis): string
    {
        if (! $jenis) {
            return 'NIP';
        }

        return jenisNomorDosenLabels()[$jenis] ?? strtoupper($jenis);
    }
}

if (! function_exists('formatNomorIdentitasDosen')) {
    function formatNomorIdentitasDosen(?\App\Models\Dosen $dosen): string
    {
        if (! $dosen || blank($dosen->nip)) {
            return '-';
        }

        return labelJenisNomorDosen($dosen->jenis_nomor).'. '.$dosen->nip;
    }
}

if (! function_exists('pejabatFieldsFromDosen')) {
    /**
     * Mapping data dosen → field pejabat di master Program Studi / Jurusan (untuk surat PDF).
     *
     * @return array{nama: string, identitas: string|null, jenis_identitas: string}
     */
    function pejabatFieldsFromDosen(\App\Models\Dosen $dosen): array
    {
        return [
            'nama' => (string) $dosen->nama_dosen,
            'identitas' => filled($dosen->nip) ? (string) $dosen->nip : null,
            'jenis_identitas' => labelJenisNomorDosen($dosen->jenis_nomor),
        ];
    }
}

if (! function_exists('dosenOptionsForJurusan')) {
    /**
     * Dosen jurusan yang sudah punya akun user — untuk dropdown penunjukan pejabat.
     *
     * @return \Illuminate\Support\Collection<int, array{id: int, label: string}>
     */
    function dosenOptionsForJurusan(?int $jurusanId): \Illuminate\Support\Collection
    {
        if (! $jurusanId) {
            return collect();
        }

        return \App\Models\Dosen::query()
            ->where('id_jurusan', $jurusanId)
            ->whereHas('user')
            ->orderBy('nama_dosen')
            ->get(['id', 'nama_dosen', 'nip', 'jenis_nomor'])
            ->map(fn (\App\Models\Dosen $dosen) => [
                'id' => (int) $dosen->id,
                'label' => $dosen->nama_dosen.' ('.formatNomorIdentitasDosen($dosen).')',
            ])
            ->values();
    }
}

if (! function_exists('dosenAccountUsername')) {
    function dosenAccountUsername(?\App\Models\Dosen $dosen = null, ?string $nip = null): ?string
    {
        $nip ??= $dosen?->nip;

        return filled($nip) ? trim((string) $nip) : null;
    }
}

if (! function_exists('normalizeJenisNomorDosen')) {
    function normalizeJenisNomorDosen(?string $jenis): string
    {
        $jenis = strtolower(trim((string) $jenis));

        return in_array($jenis, \App\Models\Dosen::JENIS_NOMOR_OPTIONS, true)
            ? $jenis
            : \App\Models\Dosen::JENIS_NOMOR_NIP;
    }
}
