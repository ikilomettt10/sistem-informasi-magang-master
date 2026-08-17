<div class="d-flex justify-content-between align-items-start mb-3">
    <h6 class="fw-bold mb-0">{{ $visitasi->perusahaan->nama_perusahaan }}</h6>
</div>

<div class="row">
    <div class="col-md-2 text-center mb-3 mb-md-0">
        <div class="rounded-circle border border-2 border-dashed mx-auto d-flex align-items-center justify-content-center mb-2"
            style="width:110px;height:110px;border-style:dashed !important;">
            <i class='bx bx-buildings text-muted fs-1'></i>
        </div>
        <span class="badge bg-success rounded-pill px-3 py-1">Aktif</span>
    </div>

    <div class="col-md-10">
        <div class="fw-bold mb-2">Informasi Umum</div>
        <div class="row small">
            <div class="col-md-6">
                <div class="d-flex mb-2">
                    <div class="text-muted flex-shrink-0" style="width:140px">Email</div>
                    <div class="text-break">: {{ $visitasi->perusahaan->email ?? '-' }}</div>
                </div>
                <div class="d-flex mb-2">
                    <div class="text-muted flex-shrink-0" style="width:140px">No. Telepon</div>
                    <div class="text-break">: {{ $visitasi->perusahaan->telp ?? '-' }}</div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="d-flex mb-2">
                    <div class="text-muted flex-shrink-0" style="width:140px">Alamat</div>
                    <div class="text-break">: {{ $visitasi->perusahaan->alamat ?? '-' }}</div>
                </div>
                <div class="d-flex mb-2">
                    <div class="text-muted flex-shrink-0" style="width:140px">Pembimbing Lapang</div>
                    <div class="text-break">:
                        @if ($visitasi->perusahaan->pembimbingLapang)
                            {{ $visitasi->perusahaan->pembimbingLapang->nama_pl ?? '-' }}
                        @else
                            -
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
