$(function () {
    const $form = $('#formExportPemberkasan');
    const $prodi = $('#export_id_program_studi');

    if ($form.length) {
        const defaultBtnHtml = $form.find('button[type="submit"]').html();

        $form.on('submit', function () {
            const $btn = $form.find('button[type="submit"]');

            setTimeout(function () {
                $btn.prop('disabled', false).html(defaultBtnHtml);
                const modalEl = document.getElementById('modalExportPemberkasan');
                if (modalEl) {
                    const modal = bootstrap.Modal.getInstance(modalEl);
                    if (modal) {
                        modal.hide();
                    }
                }
            }, 3000);
        });
    }

    const $jurusan = $('#export_id_jurusan');
    if (!$jurusan.length || !$prodi.length) {
        return;
    }

    const allProdiOptions = $prodi.find('option').clone();

    function filterProdiByJurusan() {
        const jurusanId = String($jurusan.val() || '');
        const current = String($prodi.val() || '');

        $prodi.empty();
        allProdiOptions.each(function () {
            const $opt = $(this);
            const value = String($opt.attr('value') || '');
            const optJurusan = String($opt.data('jurusan') || '');

            if (value === '' || jurusanId === '' || optJurusan === jurusanId) {
                $prodi.append($opt.clone());
            }
        });

        if (current && $prodi.find('option[value="' + current + '"]').length) {
            $prodi.val(current);
        } else {
            $prodi.val('');
        }
    }

    $jurusan.on('change', filterProdiByJurusan);
});
