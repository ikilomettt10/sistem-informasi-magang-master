@extends('administrator.layout.main')

@section('content')
    @php
        $mhs = $pengunduran->mahasiswa;
        $statusBadge = match ($pengunduran->status) {
            \App\Models\PengunduranAnggotaKelompok::STATUS_DISETUJUI => [
                'label' => 'Disetujui',
                'class' => 'bg-success-subtle text-success',
            ],
            \App\Models\PengunduranAnggotaKelompok::STATUS_DITOLAK => [
                'label' => 'Ditolak',
                'class' => 'bg-danger-subtle text-danger',
            ],
            default => [
                'label' => 'Menunggu Verifikasi',
                'class' => 'bg-warning-subtle text-warning',
            ],
        };
        $needKetuaBaru = $canVerifikasi
            && $opsiKetuaBaru->isNotEmpty()
            && (int) ($kelompok?->id_mahasiswa_ketua) === (int) $pengunduran->id_mahasiswa;
    @endphp

    <div class="row">
        <div class="col-12">
            <div class="card detail-page">
                <div class="card-body">
                    @include('administrator.layout.partials.flash-alerts')

                    <h5 class="fw-bold mb-1">Detail Pengunduran Anggota</h5>
                    <div class="detail-meta small mb-0">
                        <span>
                            <strong class="text-primary">Politeknik Negeri Banyuwangi</strong>
                            @if ($kelompok?->periodeMagang)
                                — {{ $kelompok->periodeMagang->label ?? $kelompok->periodeMagang->nama }}
                            @endif
                        </span>
                    </div>

                    <hr style="border: 1.5px solid #a1a1a1;">
                    <h5 class="fw-bold m-0">Informasi Kelompok</h5>
                    <p class="detail-subtitle mb-0 small">Data kelompok terkait pengunduran</p>
                    <hr>

                    <table class="ms-3 detail-info-table" cellpadding="4">
                        <tr>
                            <th>Nama Kelompok</th>
                            <td>:</td>
                            <td>{{ $pengunduran->snapshot_nama_kelompok ?? ($kelompok?->nama_kelompok ?? '-') }}</td>
                        </tr>
                        <tr>
                            <th>Nama Perusahaan</th>
                            <td>:</td>
                            <td>{{ $pengunduran->snapshot_nama_perusahaan ?? ($kelompok?->perusahaan?->nama_perusahaan ?? '-') }}</td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td>:</td>
                            <td>
                                <span class="badge rounded-pill {{ $statusBadge['class'] }}">{{ $statusBadge['label'] }}</span>
                            </td>
                        </tr>
                    </table>

                    <br>
                    <h5 class="fw-bold m-0">Data Pengunduran</h5>
                    <p class="detail-subtitle small">Detail alasan dan bukti</p>
                    <hr>

                    <table class="ms-3 detail-info-table" cellpadding="4">
                        <tr>
                            <th>Mahasiswa</th>
                            <td>:</td>
                            <td>
                                {{ $mhs?->nama_mhs ?? '-' }}
                                @if ($mhs?->nim)
                                    ({{ $mhs->nim }})
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Diajukan Pada</th>
                            <td>:</td>
                            <td>{{ $pengunduran->diajukan_pada?->format('d M Y H:i') ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Alasan</th>
                            <td>:</td>
                            <td style="white-space: pre-wrap;">{{ $pengunduran->alasan }}</td>
                        </tr>
                        <tr>
                            <th>Bukti</th>
                            <td>:</td>
                            <td>
                                <a href="{{ route('apps.pengunduran-anggota.unduh-bukti', $pengunduran) }}"
                                    target="_blank" class="btn btn-sm btn-primary waves-effect waves-light">
                                    <i class="bx bx-file"></i> Lihat Bukti
                                </a>
                            </td>
                        </tr>
                        @if ($pengunduran->ketuaBaru)
                            <tr>
                                <th>Ketua Baru</th>
                                <td>:</td>
                                <td>{{ $pengunduran->ketuaBaru->nama_mhs }} ({{ $pengunduran->ketuaBaru->nim }})</td>
                            </tr>
                        @endif
                        @if ($pengunduran->diproses_pada)
                            <tr>
                                <th>Diproses Pada</th>
                                <td>:</td>
                                <td>{{ $pengunduran->diproses_pada->format('d M Y H:i') }}</td>
                            </tr>
                            <tr>
                                <th>Diproses Oleh</th>
                                <td>:</td>
                                <td>{{ $pengunduran->diprosesOleh?->name ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Catatan Verifikator</th>
                                <td>:</td>
                                <td style="white-space: pre-wrap;">{{ $pengunduran->catatan_verifikator ?: '-' }}</td>
                            </tr>
                        @endif
                    </table>

                    <hr>
                    <div class="text-end">
                        <a href="{{ route('apps.pengunduran-anggota') }}" class="btn btn-secondary">
                            Kembali
                        </a>
                        @if ($canVerifikasi)
                            <button type="button"
                                class="btn btn-primary mx-1 my-1"
                                data-url="{{ route('apps.pengunduran-anggota.verifikasi', $pengunduran) }}"
                                data-keputusan="disetujui"
                                data-need-ketua="{{ $needKetuaBaru ? '1' : '0' }}"
                                onclick="verifikasiPengunduranAnggota(this.dataset.url, this.dataset.keputusan, this.dataset.needKetua === '1')">
                                Setujui
                            </button>
                            <button type="button"
                                class="btn btn-danger mx-1 my-1"
                                data-url="{{ route('apps.pengunduran-anggota.verifikasi', $pengunduran) }}"
                                data-keputusan="ditolak"
                                onclick="verifikasiPengunduranAnggota(this.dataset.url, this.dataset.keputusan, false)">
                                Tolak
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if ($canVerifikasi)
        <div class="modal fade" id="modalVerifikasiPengunduran" tabindex="-1" role="dialog"
            aria-labelledby="modalVerifikasiPengunduranLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title mt-0" id="modalVerifikasiPengunduranLabel"></h5>
                        <button type="button" class="btn btn-close" data-bs-dismiss="modal" aria-label="close"></button>
                    </div>
                    <form action="" method="post" id="formVerifikasiPengunduran">
                        @csrf
                        <input type="hidden" name="keputusan" id="keputusan_verifikasi_pengunduran" value="">
                        <div class="modal-body">
                            <div class="mb-3 d-none" id="wrapKetuaBaruVerifikasi">
                                <label for="id_ketua_baru_verifikasi" class="form-label">Ketua Baru <span class="text-danger">*</span></label>
                                <select name="id_ketua_baru" id="id_ketua_baru_verifikasi" class="form-control">
                                    <option value="" selected disabled hidden>Pilih ketua baru</option>
                                    @foreach ($opsiKetuaBaru as $opsi)
                                        <option value="{{ $opsi->id }}">
                                            {{ $opsi->nama_mhs }} ({{ $opsi->nim }})
                                        </option>
                                    @endforeach
                                </select>
                                <i class="small text-muted">Wajib karena yang mundur adalah ketua.</i>
                            </div>
                            <div class="mb-3">
                                <label for="catatan_verifikator_pengunduran">Catatan</label>
                                <textarea name="catatan_verifikator" id="catatan_verifikator_pengunduran"
                                    class="form-control" rows="4"></textarea>
                                <i class="small text-muted">Catatan opsional untuk mahasiswa / arsip.</i>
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
