function verifikasiPembatalanPendaftaran(url, keputusan) {
    const modalEl = document.getElementById('modalVerifikasiPembatalan');
    if (!modalEl) {
        return;
    }

    const title = keputusan === 'disetujui'
        ? 'Setujui Pembatalan Pendaftaran?'
        : 'Tolak Pengajuan Pembatalan?';

    modalEl.querySelector('form').action = url;
    modalEl.querySelector('.modal-title').innerText = title;
    modalEl.querySelector('#keputusan_verifikasi').value = keputusan;
    modalEl.querySelector('textarea[name="catatan_verifikator"]').value = '';

    const modal = new bootstrap.Modal(modalEl);
    modal.show();
}

$(document).ready(function () {
    const $tabs = $('#pembatalanPendaftaranStatusTabs');
    const $table = $('#datatable');

    if (!$tabs.length || !$table.length) {
        return;
    }

    function placeStatusTabsBelowSearch() {
        const $wrapper = $table.closest('.dataTables_wrapper');

        if (!$wrapper.length) {
            return;
        }

        const $topRow = $wrapper.children('.row').first();

        if ($topRow.length) {
            $tabs.removeClass('d-none').insertAfter($topRow).addClass('mb-3 mt-2');
        }
    }

    if ($.fn.DataTable.isDataTable($table)) {
        placeStatusTabsBelowSearch();
    } else {
        $table.on('init.dt', placeStatusTabsBelowSearch);
    }
});
