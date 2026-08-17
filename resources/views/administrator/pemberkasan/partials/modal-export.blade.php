@if ($canExport ?? false)
    <div class="modal fade" id="modalExportPemberkasan" tabindex="-1" aria-labelledby="modalExportPemberkasanLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalExportPemberkasanLabel">
                        <i class="mdi mdi-download text-success me-1"></i> Export Data Pemberkasan
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('apps.pemberkasan.export') }}" method="GET" target="_blank"
                    id="formExportPemberkasan">
                    <div class="modal-body">
                        <p class="text-muted mb-3">
                            Filter data yang akan diexport. Kosongkan filter untuk mengexport seluruh data
                            dalam cakupan peran Anda.
                        </p>

                        @if ($isSuperAdminExport ?? false)
                            <div class="mb-3">
                                <label for="export_id_jurusan" class="form-label fw-semibold">Jurusan</label>
                                <select name="id_jurusan" id="export_id_jurusan" class="form-select">
                                    <option value="">-- Semua Jurusan --</option>
                                    @foreach ($exportJurusan as $jurusan)
                                        <option value="{{ $jurusan->id }}">{{ $jurusan->nama }}</option>
                                    @endforeach
                                </select>
                            </div>
                        @endif

                        <div class="mb-3">
                            <label for="export_id_program_studi" class="form-label fw-semibold">Program Studi</label>
                            <select name="id_program_studi" id="export_id_program_studi" class="form-select">
                                <option value="">-- Semua Program Studi --</option>
                                @foreach ($exportProdi as $item)
                                    <option value="{{ $item->id }}"
                                        data-jurusan="{{ $item->jurusan_id ?? $item->jurusan?->id }}">
                                        {{ $item->nama }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="export_tipe" class="form-label fw-semibold">Tipe Dokumen <span
                                    class="text-danger">*</span></label>
                            <select name="tipe" id="export_tipe" class="form-select" required>
                                <option value="excel">Excel (.xlsx)</option>
                                <option value="pdf">PDF</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-success">
                            <i class="mdi mdi-download me-1"></i> Download
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endif
