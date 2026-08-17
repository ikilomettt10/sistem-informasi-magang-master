<div class="d-flex flex-column flex-md-row justify-content-between align-items-stretch align-items-md-center gap-2 gap-md-3 detail-page-header">
    <div class="min-w-0">
        <h5 class="fw-bold mb-1">
            @if ($isPlottingDospem ?? false)
                Plotting Dosen Pembimbing
            @elseif ($isKelompokMonitoring ?? false)
                Kelompok Magang
            @elseif ($isUndanganDetail ?? false)
                Undangan Kelompok Magang
            @else
                Pendaftaran Magang
            @endif
        </h5>
        <div class="detail-meta small">
            <span>
                <strong class="text-primary">Politeknik Negeri Banyuwangi</strong>
                @if ($periode)
                    — {{ $periode->nama }}
                @endif
            </span>
        </div>
    </div>
    <div class="d-flex flex-wrap gap-2 justify-content-start justify-content-md-end align-items-center detail-page-header-actions">
        @unless ($isUndanganDetail ?? false)
        @if (($canPublikasikanPlotting ?? false) && ($publikasikanPlottingUrl ?? null))
            <form action="{{ $publikasikanPlottingUrl }}" method="post" class="d-inline"
                id="formPublikasikanPlotting">
                @csrf
                <button type="submit" class="btn btn-primary btn-sm" id="btnPublikasikanPlotting">
                    Publikasikan
                </button>
            </form>
        @endif
        @if (($canAjukanPembatalan ?? false) && ($ajukanPembatalanUrl ?? null))
            <button type="button"
                id="btnBatalkanPendaftaran"
                data-store-url="{{ $ajukanPembatalanUrl }}"
                class="btn btn-danger btn-sm"
                title="Batalkan Pendaftaran">
                Batalkan Pendaftaran
            </button>
        @elseif (($pembatalanAktif ?? null) && ! ($isPlottingDospem ?? false))
            <span class="badge rounded-pill bg-warning-subtle text-warning">
                Menunggu Verifikasi Pembatalan
            </span>
        @endif
        @if (($canAjukanPengunduran ?? false) && ($ajukanPengunduranUrl ?? null))
            <button type="button"
                id="btnMundurDariKelompok"
                data-store-url="{{ $ajukanPengunduranUrl }}"
                class="btn btn-outline-danger btn-sm"
                title="Ajukan Pengunduran diri">
                Ajukan Pengunduran diri
            </button>
        @elseif (($isPengunduranMenunggu ?? false) && ! ($isPlottingDospem ?? false) && ! ($isMagangMonitoring ?? false))
            <span class="badge rounded-pill bg-warning-subtle text-warning">
                Menunggu Verifikasi Pengunduran
            </span>
        @endif
        @if (($isKoordinatorReview ?? false) && ! ($isMagangMonitoring ?? false))
            @can('acc-pendaftaran-magang-mahasiswa')
                <button type="button"
                    data-url="{{ route('apps.pendaftaran-magang-mahasiswa.setujui', $kelompok) }}"
                    onclick="setujuiPendaftaranMagang(this.dataset.url)"
                    class="btn btn-outline-primary btn-sm" title="Setujui">
                    Setujui
                </button>
            @endcan
            @can('reject-pendaftaran-magang-mahasiswa')
                <button type="button"
                    data-url="{{ route('apps.pendaftaran-magang-mahasiswa.tolak', $kelompok) }}"
                    onclick="tolakPendaftaranMagang(this.dataset.url)"
                    class="btn btn-outline-danger btn-sm" title="Tolak">
                    Tolak
                </button>
            @endcan
        @endif
        @endunless
    </div>
</div>
