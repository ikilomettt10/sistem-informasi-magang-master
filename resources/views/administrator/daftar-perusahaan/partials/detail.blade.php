@php
    $galeriImages = $perusahaan->galeris->map(
        fn ($galeri) => asset('storage/images/perusahaan/galeri/' . $galeri->file),
    );
    $defaultBanner = settingAsset('app_bg');
    $logoUrl = $perusahaan->logo
        ? asset('storage/images/perusahaan/logo/' . $perusahaan->logo)
        : null;
@endphp

<div class="row perusahaan-detail">
    <div class="col-lg-8">
        <div class="card border shadow-none mb-4 detail-page">
            <div class="card-body p-0">
                <div class="perusahaan-detail-header">
                    <div class="perusahaan-detail-banner">
                        @if ($galeriImages->isNotEmpty())
                            @if ($galeriImages->count() > 1)
                                <div id="perusahaanGaleriCarousel-{{ $perusahaan->id }}" class="carousel slide h-100"
                                    data-bs-ride="carousel">
                                    <div class="carousel-inner h-100">
                                        @foreach ($galeriImages as $index => $image)
                                            <div class="carousel-item h-100 {{ $index === 0 ? 'active' : '' }}">
                                                <img src="{{ $image }}" alt="Galeri {{ $perusahaan->nama_perusahaan }}"
                                                    class="perusahaan-detail-banner-img d-block w-100">
                                            </div>
                                        @endforeach
                                    </div>
                                    <button class="carousel-control-prev" type="button"
                                        data-bs-target="#perusahaanGaleriCarousel-{{ $perusahaan->id }}"
                                        data-bs-slide="prev">
                                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                        <span class="visually-hidden">Previous</span>
                                    </button>
                                    <button class="carousel-control-next" type="button"
                                        data-bs-target="#perusahaanGaleriCarousel-{{ $perusahaan->id }}"
                                        data-bs-slide="next">
                                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                        <span class="visually-hidden">Next</span>
                                    </button>
                                </div>
                            @else
                                <div class="perusahaan-detail-banner-image"
                                    style="background-image: url('{{ $galeriImages->first() }}');"></div>
                            @endif
                        @else
                            <div class="perusahaan-detail-banner-image"
                                style="background-image: url('{{ $defaultBanner }}');"></div>
                        @endif
                    </div>

                    <div class="perusahaan-detail-logo-wrap">
                        @if ($logoUrl)
                            <a href="#" data-bs-toggle="modal" data-bs-target="#logoModalDetail">
                                <img src="{{ $logoUrl }}" alt="{{ $perusahaan->nama_perusahaan }}"
                                    class="perusahaan-detail-logo rounded-circle border border-4 border-white bg-white">
                            </a>
                        @else
                            <span
                                class="perusahaan-detail-logo rounded-circle border border-4 border-white bg-light d-inline-flex align-items-center justify-content-center text-muted">
                                <i class="mdi mdi-domain font-size-24"></i>
                            </span>
                        @endif
                    </div>
                </div>

                <div class="px-3 px-md-4 pb-4 perusahaan-detail-body">
                    <h4 class="fw-bold text-uppercase mb-2 text-break">{{ $perusahaan->nama_perusahaan }}</h4>

                    <div class="d-flex flex-wrap gap-2 mb-0">
                        @if ($perusahaan->hanya_individu)
                            <span class="badge rounded-pill bg-warning-subtle text-warning small">
                                Hanya menerima 1 orang
                            </span>
                        @endif
                    </div>

                    <hr style="border: 1.5px solid #a1a1a1;">
                    <h5 class="fw-bold m-0">Informasi</h5>
                    <p class="detail-subtitle mb-0 small">Informasi umum terkait perusahaan magang kerja industri</p>
                    <hr>
                    <div class="ms-3 perusahaan-detail-deskripsi">
                        @if ($perusahaan->deskripsi_perusahaan)
                            {!! $perusahaan->deskripsi_perusahaan !!}
                        @else
                            <p class="mb-0 text-muted">-</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border shadow-none mb-4">
            <div class="card-body text-center">
                <div class="perusahaan-detail-logo-img mb-3">
                    @if ($logoUrl)
                        <img src="{{ $logoUrl }}" alt="{{ $perusahaan->nama_perusahaan }}"
                            class="avatar-md mx-auto rounded-circle bg-white">
                    @else
                        <span
                            class="avatar-md mx-auto rounded-circle bg-light d-inline-flex align-items-center justify-content-center text-muted">
                            <i class="mdi mdi-domain font-size-24"></i>
                        </span>
                    @endif
                </div>

                <h6 class="fw-bold text-uppercase mb-4">{{ $perusahaan->nama_perusahaan }}</h6>

                <ul class="list-unstyled text-start perusahaan-detail-contact mb-4">
                    <li class="d-flex align-items-start gap-2 mb-3">
                        <i class="bx bx-map text-muted mt-1"></i>
                        <span>{{ $perusahaan->alamat ?? '-' }}</span>
                    </li>
                    <li class="d-flex align-items-start gap-2 mb-3">
                        <i class="bx bx-envelope text-muted mt-1"></i>
                        <span>{{ $perusahaan->email ?? '-' }}</span>
                    </li>
                    <li class="d-flex align-items-start gap-2 mb-3">
                        <i class="bx bx-phone text-muted mt-1"></i>
                        <span>{{ $perusahaan->telp ?? '-' }}</span>
                    </li>
                    <li class="d-flex align-items-start gap-2">
                        <i class="bx bx-link text-muted mt-1"></i>
                        <span>-</span>
                    </li>
                </ul>

                <p class="fw-semibold mb-3">Sisa Kuota Kelompok : {{ $sisaKuota }}/{{ $totalKuota }}</p>

                <div class="mb-4"></div>

                @can('create-pendaftaran-magang-mahasiswa')
                    @php $profileLengkap = isProfileMahasiswaComplete(); @endphp
                    <button type="button" id="btnDaftarMagang"
                        class="btn btn-primary w-100 text-uppercase fw-semibold"
                        data-url="{{ route('apps.pendaftaran-magang-mahasiswa.store', $perusahaan) }}"
                        data-nama="{{ $perusahaan->nama_perusahaan }}"
                        {{ $sisaKuota <= 0 || ! $profileLengkap ? 'disabled' : '' }}>
                        Daftar Magang
                    </button>
                    @unless ($profileLengkap)
                        <p class="text-danger small mt-2 mb-0">
                            Lengkapi <a href="{{ route('apps.profile') }}" class="fw-semibold">profile Anda</a>
                            terlebih dahulu untuk dapat mendaftar Magang.
                        </p>
                    @endunless
                @endcan
            </div>
        </div>
    </div>
</div>

@if ($logoUrl)
    <div class="modal fade" id="logoModalDetail" tabindex="-1" aria-labelledby="logoModalDetailLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="logoModalDetailLabel">{{ $perusahaan->nama_perusahaan }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <img src="{{ $logoUrl }}" alt="{{ $perusahaan->nama_perusahaan }}" class="img-fluid rounded">
                </div>
            </div>
        </div>
    </div>
@endif
