@foreach ($notifPengunduranUnread as $notif)
    <div class="alert alert-warning border-warning mb-3"
        data-pengunduran-notif
        data-mark-read-url="{{ route('apps.pengunduran-anggota.tandai-dibaca', $notif) }}"
        data-judul="{{ $notif->judulNotifikasi() }}"
        data-alasan="{{ e($notif->alasan) }}"
        data-bukti-url="{{ route('apps.pengunduran-anggota.unduh-bukti', $notif) }}">
        <div class="d-flex flex-column flex-md-row justify-content-between gap-2">
            <div>
                <h6 class="alert-heading fw-bold mb-1">{{ $notif->judulNotifikasi() }}</h6>
                <p class="mb-1 small">
                    Kelompok: <strong>{{ $notif->snapshot_nama_kelompok ?: '-' }}</strong>
                    @if ($notif->snapshot_nama_perusahaan)
                        — {{ $notif->snapshot_nama_perusahaan }}
                    @endif
                </p>
                <p class="mb-0 small" style="white-space: pre-wrap;">Alasan: {{ $notif->alasan }}</p>
            </div>
            <div class="d-flex flex-wrap gap-2 align-items-start">
                <a href="{{ route('apps.pengunduran-anggota.unduh-bukti', $notif) }}" target="_blank"
                    class="btn btn-sm btn-outline-primary">
                    <i class="bx bx-file"></i> Unduh Bukti
                </a>
            </div>
        </div>
    </div>
@endforeach
