<div id="modalTugaskan" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="modalTugaskanLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTugaskanLabel">Tugaskan Visitasi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('apps.visitasi.store') }}" method="POST" id="formTugaskan">
                @csrf
                <div class="modal-body">

                    {{-- Pilih Perusahaan --}}
                    <div class="mb-3">
                        <label for="id_perusahaan" class="form-label">
                            Pilih Perusahaan <span class="text-danger">*</span>
                        </label>
                        <select name="id_perusahaan_filter" id="id_perusahaan" class="form-control" required>
                            <option value="">-- Pilih Perusahaan --</option>
                            @foreach ($allPerusahaans as $perusahaan)
                                <option value="{{ $perusahaan->id }}">
                                    {{ $perusahaan->nama_perusahaan }}
                                </option>
                            @endforeach
                        </select>
                        <small class="text-muted">Hanya perusahaan dengan kelompok aktif yang belum memiliki visitasi.</small>
                    </div>

                    {{-- Loading indicator --}}
                    <div id="kelompokLoading" class="text-center py-3 d-none">
                        <div class="spinner-border spinner-border-sm text-primary" role="status"></div>
                        <span class="ms-2 text-muted small">Memuat kelompok...</span>
                    </div>

                    {{-- Daftar Kelompok --}}
                    <div id="kelompokContainer" class="d-none">
                        <hr>
                        <div class="fw-bold mb-3">Assign Visitor per Kelompok</div>
                        <div id="kelompokList"></div>
                    </div>

                    {{-- Empty state --}}
                    <div id="kelompokEmpty" class="d-none">
                        <div class="alert alert-warning mb-0">
                            <i class='bx bx-info-circle'></i>
                            Tidak ada kelompok aktif yang belum memiliki visitasi di perusahaan ini.
                        </div>
                    </div>

                    {{-- Tanggal Penugasan --}}
                    <div class="mb-3 mt-3 d-none" id="tanggalSection">
                        <label for="tanggal_penugasan" class="form-label">
                            Tanggal Penugasan <span class="text-danger">*</span>
                        </label>
                        <input type="date" class="form-control" id="tanggal_penugasan" name="tanggal_penugasan"
                            value="{{ date('Y-m-d') }}" required>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary waves-effect"
                        data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-primary waves-effect waves-light" id="btnSimpanTugaskan" disabled>
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script type="application/json" id="all-dosens-json">@json(
    collect($allDosens)->map(fn ($dosen) => [
        'id' => $dosen->id,
        'nama' => $dosen->nama_dosen,
    ])->values()
)</script>
<div id="visitasi-tugaskan-meta" class="d-none"
    data-kelompok-url="{{ route('apps.visitasi.kelompok') }}"></div>
