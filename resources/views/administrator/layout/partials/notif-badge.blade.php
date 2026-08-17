@php
    $count = (int) ($count ?? 0);
@endphp
@if ($count > 0)
    <span class="badge bg-danger rounded-pill sidebar-notif-badge" aria-label="{{ $count }} notifikasi">{{ $count }}</span>
@endif
