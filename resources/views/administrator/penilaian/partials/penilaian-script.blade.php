@push('script')
    <div id="penilaian-script-meta" class="d-none"
        data-can-input="{{ $canInput ? '1' : '0' }}"
        data-form-selector="{{ $formSelector }}"
        data-confirm-msg="{{ $confirmMsg }}"></div>
@endpush
