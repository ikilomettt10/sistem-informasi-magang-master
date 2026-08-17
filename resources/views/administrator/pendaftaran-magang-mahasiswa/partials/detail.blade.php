@php
    $status = $kelompok
        ? pendaftaranMagangStatusLabel($kelompok)
        : null;
    $anggota = $kelompok?->mahasiswas ?? collect([$mahasiswa]);
    $ketuaId = $kelompok?->id_mahasiswa_ketua ?? $mahasiswa->id;
    $anggota = $anggota->sortBy(fn ($member) => $member->id === $ketuaId ? 0 : 1)->values();
    $mulaiMagang = old('mulai_magang', $kelompok?->mulai_magang?->format('Y-m-d'));
    $akhirMagang = old('akhir_magang', $kelompok?->akhir_magang?->format('Y-m-d'));
    $rentangMagang = ($kelompok?->mulai_magang && $kelompok?->akhir_magang)
        ? $kelompok->mulai_magang->format('d M Y').' — '.$kelompok->akhir_magang->format('d M Y')
        : '-';
    $akhirMagangPreview = $mulaiMagang
        ? \Carbon\Carbon::parse($mulaiMagang)->addDays($magangDurationDays)
        : null;
    $undanganMenunggu = $kelompok?->undanganMenunggu ?? collect();
@endphp

<div class="row">
    <div class="col-12">
        <div class="card detail-page">
            <div class="card-body">
                @include('administrator.layout.partials.flash-alerts')

                @if (! ($isMagangMonitoring ?? false) && ($notifPengunduranUnread ?? collect())->isNotEmpty())
                    @include('administrator.pendaftaran-magang-mahasiswa.partials.banner-pengunduran', [
                        'notifPengunduranUnread' => $notifPengunduranUnread,
                    ])
                @endif

                @include('administrator.pendaftaran-magang-mahasiswa.partials.detail.header-actions')

                @include('administrator.pendaftaran-magang-mahasiswa.partials.detail.banners')

                @if (($isMagangMonitoring ?? false) || ($isUndanganDetail ?? false))
                    <div id="pendaftaranMagangDetail">
                @else
                <form action="{{ $kelompok ? route('apps.pendaftaran-magang-mahasiswa.update', $kelompok) : '#' }}"
                    method="post" enctype="multipart/form-data" id="formPendaftaranMagang">
                    @csrf
                @endif
                    @if (! ($isMagangMonitoring ?? false))
                    <input type="hidden" name="action" id="form_action" value="ajukan">
                    @endif
                    <input type="hidden" id="mulai_magang_tersimpan"
                        value="{{ ($isMulaiMagangTersimpan ?? false) ? '1' : '0' }}">

                    @include('administrator.pendaftaran-magang-mahasiswa.partials.detail.informasi')

                    @include('administrator.pendaftaran-magang-mahasiswa.partials.detail.data-kelompok')

                @if (($isMagangMonitoring ?? false) || ($isUndanganDetail ?? false))
                    </div>
                @else
                </form>
                @endif

                @include('administrator.pendaftaran-magang-mahasiswa.partials.detail.modals')
            </div>
        </div>
    </div>
</div>
