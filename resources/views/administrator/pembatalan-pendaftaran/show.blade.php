@extends('administrator.layout.main')

@section('content')
    @php
        $pengaju = $pembatalan->mahasiswaPengaju;
        $statusBadge = match ($pembatalan->status) {
            \App\Models\PembatalanPendaftaran::STATUS_DISETUJUI => [
                'label' => 'Disetujui',
                'class' => 'bg-success-subtle text-success',
            ],
            \App\Models\PembatalanPendaftaran::STATUS_DITOLAK => [
                'label' => 'Ditolak',
                'class' => 'bg-danger-subtle text-danger',
            ],
            default => [
                'label' => 'Menunggu Verifikasi',
                'class' => 'bg-warning-subtle text-warning',
            ],
        };
        $prodiKelompok = $kelompok?->mahasiswas
            ->map(fn ($member) => $member->programStudi?->nama)
            ->filter()
            ->unique()
            ->implode(', ');
    @endphp

    <div class="row">
        <div class="col-12">
            <div class="card detail-page">
                <div class="card-body">
                    @include('administrator.layout.partials.flash-alerts')

                    <h5 class="fw-bold mb-1">Detail Pembatalan Pendaftaran</h5>
                    <div class="detail-meta small mb-0">
                        <span>
                            <strong class="text-primary">Politeknik Negeri Banyuwangi</strong>
                            @if ($kelompok?->periodeMagang)
                                — {{ $kelompok->periodeMagang->label }}
                            @endif
                        </span>
                    </div>

                    <hr style="border: 1.5px solid #a1a1a1;">
                    <h5 class="fw-bold m-0">Informasi Kelompok</h5>
                    <p class="detail-subtitle mb-0 small">Data kelompok terkait pengajuan pembatalan</p>
                    <hr>

                    <table class="ms-3 detail-info-table" cellpadding="4">
                        <tr>
                            <th>Nama Kelompok</th>
                            <td>:</td>
                            <td>{{ $kelompok?->nama_kelompok ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Nama Perusahaan Magang</th>
                            <td>:</td>
                            <td>{{ $kelompok?->perusahaan?->nama_perusahaan ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Prodi Kelompok Magang</th>
                            <td>:</td>
                            <td>{{ $prodiKelompok ?: '-' }}</td>
                        </tr>
                        <tr>
                            <th>Status Pengajuan</th>
                            <td>:</td>
                            <td>
                                <span class="badge rounded-pill {{ $statusBadge['class'] }}">{{ $statusBadge['label'] }}</span>
                            </td>
                        </tr>
                    </table>

                    <br>
                    <h5 class="fw-bold m-0">Pengajuan Pembatalan</h5>
                    <p class="detail-subtitle small">Detail alasan dan bukti dari mahasiswa</p>
                    <hr>

                    <table class="ms-3 detail-info-table" cellpadding="4">
                        <tr>
                            <th>Mahasiswa Pengaju</th>
                            <td>:</td>
                            <td>
                                {{ $pengaju?->nama_mhs ?? '-' }}
                                @if ($pengaju?->nim)
                                    ({{ $pengaju->nim }})
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Diajukan Pada</th>
                            <td>:</td>
                            <td>{{ $pembatalan->diajukan_pada?->format('d M Y H:i') ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Alasan</th>
                            <td>:</td>
                            <td style="white-space: pre-wrap;">{{ $pembatalan->alasan }}</td>
                        </tr>
                        <tr>
                            <th>Bukti</th>
                            <td>:</td>
                            <td>
                                <a href="{{ route('apps.pembatalan-pendaftaran.unduh-bukti', $pembatalan) }}"
                                    target="_blank" class="btn btn-sm btn-primary waves-effect waves-light">
                                    <i class="bx bx-file"></i> Lihat Bukti
                                </a>
                            </td>
                        </tr>
                        @if ($pembatalan->diproses_pada)
                            <tr>
                                <th>Diproses Pada</th>
                                <td>:</td>
                                <td>{{ $pembatalan->diproses_pada->format('d M Y H:i') }}</td>
                            </tr>
                            <tr>
                                <th>Verifikator</th>
                                <td>:</td>
                                <td>{{ $pembatalan->verifikator?->name ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Catatan Verifikator</th>
                                <td>:</td>
                                <td style="white-space: pre-wrap;">{{ $pembatalan->catatan_verifikator ?: '-' }}</td>
                            </tr>
                        @endif
                    </table>

                    <hr>
                    <div class="text-end">
                        <a href="{{ route('apps.pembatalan-pendaftaran') }}" class="btn btn-secondary">
                            Kembali
                        </a>
                        @if ($canVerifikasi)
                            <button type="button"
                                class="btn btn-primary mx-1 my-1"
                                data-url="{{ route('apps.pembatalan-pendaftaran.verifikasi', $pembatalan) }}"
                                data-keputusan="disetujui"
                                onclick="verifikasiPembatalanPendaftaran(this.dataset.url, this.dataset.keputusan)">
                                Setujui
                            </button>
                            <button type="button"
                                class="btn btn-danger mx-1 my-1"
                                data-url="{{ route('apps.pembatalan-pendaftaran.verifikasi', $pembatalan) }}"
                                data-keputusan="ditolak"
                                onclick="verifikasiPembatalanPendaftaran(this.dataset.url, this.dataset.keputusan)">
                                Tolak
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if ($canVerifikasi)
        <div class="modal fade" id="modalVerifikasiPembatalan" tabindex="-1" role="dialog"
            aria-labelledby="modalVerifikasiPembatalanLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title mt-0" id="modalVerifikasiPembatalanLabel"></h5>
                        <button type="button" class="btn btn-close" data-bs-dismiss="modal" aria-label="close"></button>
                    </div>
                    <form action="" method="post" id="formVerifikasiPembatalan">
                        @csrf
                        <input type="hidden" name="keputusan" id="keputusan_verifikasi" value="">
                        <div class="modal-body">
                            <div class="mb-3">
                                <label for="catatan_verifikator">Catatan</label>
                                <textarea name="catatan_verifikator" id="catatan_verifikator" class="form-control"
                                    rows="4"></textarea>
                                <i class="small text-muted">Silahkan tuliskan catatan (opsional):</i>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary waves-effect waves-light">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
@endsection
