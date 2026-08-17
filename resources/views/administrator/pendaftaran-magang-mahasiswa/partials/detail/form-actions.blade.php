<hr>
<div class="detail-page-actions">
    @if ($isUndanganDetail ?? false)
        @if ($canRespondUndangan ?? false)
            <button type="button" class="btn btn-primary" id="btnTerimaUndangan"
                data-url="{{ $terimaUndanganUrl }}"
                data-profile-lengkap="{{ ($profileLengkap ?? false) ? '1' : '0' }}">
                Terima Undangan
            </button>
            <button type="button" class="btn btn-danger" id="btnTolakUndangan"
                data-bs-toggle="modal" data-bs-target="#modalTolakUndangan">
                Tolak Undangan
            </button>
        @endif
        <a href="{{ $backUrl ?? route('apps.pendaftaran-magang-mahasiswa', ['tab' => 'undangan']) }}"
            class="btn btn-secondary">Kembali</a>
    @else
    @if (($showSimpanTahap1 ?? false) && ($simpanTahap1Url ?? null))
        <form action="{{ $simpanTahap1Url }}" method="post">
            @csrf
            <button type="submit" class="btn btn-primary">
                Simpan
            </button>
        </form>
    @endif
    @if (($showSimpanTahap2 ?? false) && ($simpanTahap2Url ?? null))
        <form action="{{ $simpanTahap2Url }}" method="post">
            @csrf
            <button type="submit" class="btn btn-primary">
                Simpan
            </button>
        </form>
    @endif
    <a href="{{ $backUrl ?? route('apps.pendaftaran-magang-mahasiswa') }}" class="btn btn-secondary">Kembali</a>
    @if ($canPlotDosenPembimbing ?? false)
        <button type="button" class="btn btn-primary"
            data-bs-toggle="modal" data-bs-target="#modalPlottingDosenPembimbing">
            {{ $plottingDosenButtonLabel ?? 'Plotting Dosen Pembimbing' }}
        </button>
    @endif
    @if (($isKoordinatorReview ?? false) && ($isMagangMonitoring ?? false))
        @can('acc-pendaftaran-magang-mahasiswa')
            <button type="button"
                data-url="{{ route('apps.pendaftaran-magang-mahasiswa.setujui', $kelompok) }}"
                onclick="setujuiPendaftaranMagangDetail(this.dataset.url)"
                class="btn btn-primary">
                Setujui Pendaftaran
            </button>
        @endcan
        @can('reject-pendaftaran-magang-mahasiswa')
            <button type="button"
                data-url="{{ route('apps.pendaftaran-magang-mahasiswa.tolak', $kelompok) }}"
                onclick="tolakPendaftaranMagangDetail(this.dataset.url)"
                class="btn btn-danger">
                Tolak Pendaftaran
            </button>
        @endcan
    @endif
    @if ($canAjukanPendaftaran ?? false)
        <button type="submit" class="btn btn-primary" data-form-action="ajukan">
            Ajukan Pendaftaran
        </button>
    @endif
    @if ($canShowAjukanKelengkapanPemberkasan ?? false)
        <button type="button"
            class="btn btn-primary {{ ($canAjukanKelengkapanPemberkasan ?? false) ? '' : 'd-none' }}"
            id="btnAjukanKelengkapanPemberkasan"
            data-url="{{ $ajukanKelengkapanPemberkasanUrl }}"
            data-toggle-on-complete="1"
            data-fase="tahap_1">
            Ajukan Kelengkapan Pemberkasan
        </button>
    @endif
    @if ($canShowAjukanPemberkasanTahap2 ?? false)
        <button type="button"
            class="btn btn-primary {{ ($canAjukanKelengkapanPemberkasanTahap2 ?? false) ? '' : 'd-none' }}"
            id="btnAjukanPemberkasanTahap2"
            data-url="{{ $ajukanKelengkapanPemberkasanUrl }}"
            data-toggle-on-complete="1"
            data-fase="tahap_2">
            Ajukan Pemberkasan
        </button>
    @endif
    @if ($canEditPemberkasan ?? false)
        <button type="button" class="btn btn-primary d-none" id="btnSimpanPemberkasan"
            data-form-action="pemberkasan">
            Simpan Pemberkasan
        </button>
    @endif
    @endif
</div>
