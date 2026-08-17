<div id="modalPlottingDosenPembimbing" class="modal fade" tabindex="-1" role="dialog"
    aria-labelledby="modalPlottingDosenPembimbingLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title mt-0" id="modalPlottingDosenPembimbingLabel">Plotting Dosen Pembimbing</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ $plottingDosenUrl ?? '#' }}" method="post" id="formPlottingDosenPembimbing"
                data-jumlah-anggota="{{ $jumlahAnggota ?? 1 }}">
                @csrf
                <input type="hidden" name="id_dosen" id="id_dosen_pembimbing" value="">
                <div class="modal-body">
                    <div class="alert alert-info mb-3" role="alert">
                        <i class="mdi mdi-information-outline me-1"></i>
                        Kuota dihitung per mahasiswa. Kelompok ini memiliki
                        <strong id="plottingJumlahAnggotaLabel">{{ $jumlahAnggota ?? 0 }}</strong> mahasiswa, sehingga kuota dosen akan berkurang
                        sebanyak <strong>{{ $jumlahAnggota ?? 0 }}</strong>.
                    </div>
                    <div class="mb-0 position-relative">
                        <label for="nama_dosen_pembimbing" class="form-label">
                            Dosen Pembimbing <span class="text-danger">*</span>
                        </label>
                        <input type="text" id="nama_dosen_pembimbing" class="form-control"
                            placeholder="Ketik atau pilih nama dosen pembimbing" autocomplete="off" required>
                        <div id="dosen_pembimbing_list" class="dropdown-menu w-100 shadow-sm"
                            style="max-height: 240px; overflow-y: auto;">
                            @forelse ($opsiDosenPembimbing ?? [] as $opsi)
                                @php
                                    $kuotaCukup = $opsi['sisa'] >= ($jumlahAnggota ?? 1);
                                @endphp
                                <button type="button"
                                    class="dropdown-item text-wrap dosen-pembimbing-item {{ $kuotaCukup ? '' : 'disabled text-muted' }}"
                                    @disabled(! $kuotaCukup)
                                    data-id="{{ $opsi['id'] }}"
                                    data-nama="{{ $opsi['nama'] }}"
                                    data-sisa="{{ $opsi['sisa'] }}"
                                    data-total="{{ $opsi['total'] }}">
                                    {{ $opsi['nama'] }} — sisa {{ $opsi['sisa'] }}/{{ $opsi['total'] }}
                                    @unless ($kuotaCukup)
                                        (kuota tidak cukup)
                                    @endunless
                                </button>
                            @empty
                                <span class="dropdown-item text-muted disabled">Belum ada kuota dosen untuk prodi/periode ini</span>
                            @endforelse
                            <span class="dropdown-item text-muted disabled d-none"
                                id="dosen_pembimbing_empty">Dosen tidak ditemukan</span>
                        </div>
                        <div class="small text-muted mt-1">
                            Ketik nama dosen untuk mencari. Hanya dosen dengan sisa kuota mencukupi yang dapat dipilih.
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary waves-effect" data-bs-dismiss="modal">Keluar</button>
                    <button type="submit" class="btn btn-primary waves-effect waves-light" id="btnSimpanPlottingDosen">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
