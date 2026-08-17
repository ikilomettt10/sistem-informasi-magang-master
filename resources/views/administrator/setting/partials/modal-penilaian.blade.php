{{-- Modal Edit Bobot --}}
<div id="modalEditBobot" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="modalEditBobotLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title mt-0" id="modalEditBobotLabel">Edit Bobot Penilaian</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('apps.setting-penilaian.bobot.update') }}" method="POST">
                @csrf
                <div class="modal-body">
                    @php
                        $labelMap = [
                            'Pembimbing_Lapang' => 'Nilai Pembimbing Lapangan (%)',
                            'Bimbingan' => 'Nilai Dosen Pembimbing (%)',
                            'Ujian' => 'Nilai Dosen Penguji (Ujian) (%)'
                        ];
                    @endphp
                    @if(isset($bobotPenilaian) && $bobotPenilaian->isNotEmpty())
                        @foreach($bobotPenilaian as $bobot)
                            <div class="mb-3">
                                <label for="bobot_{{ $bobot->id }}" class="form-label fw-semibold">
                                    {{ $labelMap[$bobot->jenis_penilaian] ?? $bobot->jenis_penilaian }} <span class="text-danger">*</span>
                                </label>
                                <input type="number" name="persentase[{{ $bobot->id }}]" id="bobot_{{ $bobot->id }}" 
                                       class="form-control bobot-input" min="0" max="100" 
                                       value="{{ $bobot->persentase }}" required autocomplete="off">
                            </div>
                        @endforeach
                        <div class="alert alert-info py-2 mb-0">
                            <i class="bx bx-info-circle me-1"></i> Total persentase harus tepat <strong>100%</strong>. 
                            (Saat ini: <strong id="total-bobot-calc">100</strong>%)
                        </div>
                    @else
                        <p class="text-muted mb-0">Tidak ada komponen bobot penilaian aktif.</p>
                    @endif
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary waves-effect" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary waves-effect waves-light" id="btn-save-bobot">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal Tambah Kriteria --}}
<div id="modalTambahKriteria" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="modalTambahKriteriaLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title mt-0" id="modalTambahKriteriaLabel">Tambah Kriteria Penilaian</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('apps.setting-penilaian.kriteria.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="kategori-tambah" class="form-label fw-semibold">Komponen Penilaian <span class="text-danger">*</span></label>
                        <select name="kategori" id="kategori-tambah" class="form-select" required>
                            <option value="">Pilih Komponen</option>
                            <option value="pembimbing_lapang">Nilai Pembimbing Lapangan</option>
                            <option value="bimbingan">Nilai Dosen Pembimbing</option>
                            <option value="ujian">Nilai Dosen Penguji (Ujian)</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="nama-kriteria-tambah" class="form-label fw-semibold">Nama Kriteria <span class="text-danger">*</span></label>
                        <input type="text" name="nama_kriteria" id="nama-kriteria-tambah" class="form-control" required placeholder="Contoh: Kualitas Laporan" autocomplete="off">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary waves-effect" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary waves-effect waves-light">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal Edit Kriteria --}}
<div id="modalEditKriteria" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="modalEditKriteriaLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title mt-0" id="modalEditKriteriaLabel">Edit Kriteria Penilaian</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="" id="formEditKriteria" method="POST">
                @csrf
                <input type="hidden" name="kategori" id="kategori-edit">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Komponen Penilaian</label>
                        <input type="text" id="kategori-edit-display" class="form-control" disabled>
                    </div>
                    <div class="mb-3">
                        <label for="nama-kriteria-edit" class="form-label fw-semibold">Nama Kriteria <span class="text-danger">*</span></label>
                        <input type="text" name="nama_kriteria" id="nama-kriteria-edit" class="form-control" required placeholder="Nama kriteria" autocomplete="off">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary waves-effect" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary waves-effect waves-light">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal Hapus Kriteria --}}
<div id="modalHapusKriteria" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="modalHapusKriteriaLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title mt-0 text-danger" id="modalHapusKriteriaLabel">Konfirmasi Hapus</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="" id="formHapusKriteria" method="POST">
                @csrf
                <div class="modal-body">
                    <p class="mb-0">Apakah Anda yakin ingin menghapus kriteria <strong id="nama-kriteria-hapus"></strong>?</p>
                    <p class="text-muted small mt-2 mb-0"><i class="bx bx-warning text-warning"></i> Tindakan ini tidak dapat dibatalkan.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary waves-effect" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger waves-effect waves-light">Hapus</button>
                </div>
            </form>
        </div>
    </div>
</div>
