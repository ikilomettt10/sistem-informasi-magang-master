<div class="mb-3">
    <label class="form-label">
        Dokumentasi Visitasi
        @if (old('status_visitasi', $visitasi->status_visitasi ?? '') === 'selesai')
            <span class="text-danger">*</span>
        @endif
    </label>

    @if ($visitasi->dokumentasi_visitasi)
        <div class="mb-3">
            <div class="fw-semibold mb-2 small">Foto yang Sudah Diunggah:</div>
            <div class="d-flex flex-wrap gap-2" id="existingGallery">
                @foreach ($visitasi->dokumentasi_urls as $key => $url)
                    <div class="position-relative gallery-item" data-key="{{ $key }}">
                        <img src="{{ $url }}" alt="Dokumentasi"
                            style="width: 100px; height: 80px; object-fit: cover; border-radius: 4px; border: 1px solid #e0e0e0;">
                        @if ($visitasi->status_visitasi !== 'selesai' || in_array(activeRole(), ['Koordinator_Magang', 'Super_Admin']))
                            <button type="button" class="btn btn-danger btn-sm position-absolute top-0 end-0 m-1 p-1"
                                style="width: 24px; height: 24px; border-radius: 50%;"
                                data-id="{{ $visitasi->id }}"
                                data-key="{{ $key }}"
                                onclick="deleteImage(this.dataset.id, this.dataset.key)">
                                <i class="bx bx-x" style="font-size: 14px; line-height: 1;"></i>
                            </button>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <div class="border rounded p-3 bg-light">
        <input type="file" class="form-control @error('dokumentasi_visitasi') is-invalid @enderror"
            id="dokumentasi_visitasi" name="dokumentasi_visitasi[]" accept="image/jpeg,image/png,image/jpg"
            multiple>
        <small class="text-muted d-block mt-2">
            <i class="bx bx-info-circle"></i>
            Bisa upload maksimal 5 foto. Format: jpeg, png, jpg. Ukuran maks: 2MB per foto.
            @if (old('status_visitasi', $visitasi->status_visitasi ?? '') === 'selesai')
                Minimal 1 foto wajib diunggah saat status selesai.
            @endif
        </small>
        @error('dokumentasi_visitasi')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>

    <div id="previewGallery" class="d-flex flex-wrap gap-2 mt-3"></div>
</div>

<div id="visitasi-gallery-meta" class="d-none"
    data-base-url="{{ url('/apps/visitasi') }}"></div>
