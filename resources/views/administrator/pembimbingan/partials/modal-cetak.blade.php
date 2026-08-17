<div class="modal fade" id="cetakPembimbinganModal" tabindex="-1" aria-labelledby="cetakPembimbinganModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('apps.cetak.pembimbingan.pdf') }}" method="GET" target="_blank" id="cetakForm">
                @if(isset($mahasiswa))
                    <input type="hidden" name="id_mahasiswa" value="{{ $mahasiswa->id }}">
                @endif
                <div class="modal-header">
                    <h5 class="modal-title" id="cetakPembimbinganModalLabel">Cetak Pembimbingan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p class="text-muted mb-0">Pembimbingan akan dicetak dalam format <strong>per minggu</strong>.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Keluar</button>
                    <button type="submit" class="btn btn-primary">Cetak PDF</button>
                </div>
            </form>
        </div>
    </div>
</div>
