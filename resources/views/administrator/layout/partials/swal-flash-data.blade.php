@if (session('swal_success') || session('swal_warning'))
    <script type="application/json" id="swal-flash-data">{!! json_encode([
        'icon' => session('swal_success') ? 'success' : 'warning',
        'title' => session('swal_success') ? 'Berhasil' : 'Perhatian',
        'text' => session('swal_success') ?: session('swal_warning'),
        'confirmButtonText' => 'OK',
    ], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
@endif
