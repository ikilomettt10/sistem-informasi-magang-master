$(document).ready(function () {
    initPlottingDosenPembimbing();
    initPublikasikanPlotting();
    initPublikasikanSemuaPlotting();

    const $tabs = $('#plottingDospemStatusTabs');
    const $table = $('#datatable');

    if ($tabs.length && $table.length) {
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
    }
});

function initPublikasikanSemuaPlotting() {
    const $form = $('#formPublikasikanSemuaPlotting');
    if (!$form.length) {
        return;
    }

    $form.on('submit', function (e) {
        e.preventDefault();
        const form = this;
        const count = $(form).find('.badge').text().trim() || '';

        if (typeof Swal === 'undefined') {
            form.submit();
            return;
        }

        Swal.fire({
            icon: 'question',
            title: 'Publikasikan semua plotting?',
            text: count
                ? 'Sebanyak ' + count + ' kelompok yang belum dipublikasikan akan dipublikasikan. Mahasiswa dan dosen pembimbing akan melihat hasil plotting.'
                : 'Semua kelompok yang belum dipublikasikan akan dipublikasikan. Mahasiswa dan dosen pembimbing akan melihat hasil plotting.',
            showCancelButton: true,
            confirmButtonText: 'Ya, publikasikan',
            cancelButtonText: 'Batal',
        }).then(function (result) {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    });
}

function initPublikasikanPlotting() {
    const $form = $('#formPublikasikanPlotting');
    if (!$form.length) {
        return;
    }

    $form.on('submit', function (e) {
        e.preventDefault();
        const form = this;

        if (typeof Swal === 'undefined') {
            form.submit();
            return;
        }

        Swal.fire({
            icon: 'question',
            title: 'Publikasikan plotting?',
            text: 'Mahasiswa dan dosen pembimbing akan melihat hasil plotting ini.',
            showCancelButton: true,
            confirmButtonText: 'Publikasikan',
            cancelButtonText: 'Batal',
        }).then(function (result) {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    });
}

function initPlottingDosenPembimbing() {
    const $form = $('#formPlottingDosenPembimbing');
    const $modal = $('#modalPlottingDosenPembimbing');
    const $namaInput = $('#nama_dosen_pembimbing');
    const $idInput = $('#id_dosen_pembimbing');
    const $dosenList = $('#dosen_pembimbing_list');

    if (!$form.length) {
        return;
    }

    let selectedSisa = 0;

    function filterDosenList() {
        const keyword = ($namaInput.val() || '').toLowerCase().trim();
        let visible = 0;

        $dosenList.find('.dosen-pembimbing-item').each(function () {
            const nama = String($(this).data('nama') || '').toLowerCase();
            const cocok = !keyword || nama.includes(keyword);
            $(this).toggleClass('d-none', !cocok);
            if (cocok) {
                visible++;
            }
        });

        $('#dosen_pembimbing_empty').toggleClass('d-none', visible > 0);
    }

    function clearDosenSelection(keepNama) {
        $idInput.val('');
        selectedSisa = 0;
        if (!keepNama) {
            $namaInput.val('');
        }
    }

    $namaInput.on('focus input click', function () {
        if ($idInput.val()) {
            const selectedNama = String(
                $dosenList.find('.dosen-pembimbing-item[data-id="' + $idInput.val() + '"]').data('nama') || ''
            );
            if (($namaInput.val() || '') !== selectedNama) {
                clearDosenSelection(true);
            }
        }

        filterDosenList();
        $dosenList.addClass('show');
    });

    $dosenList.on('click', '.dosen-pembimbing-item:not(.disabled)', function () {
        const $item = $(this);
        $idInput.val($item.data('id') || '');
        $namaInput.val($item.data('nama') || '');
        selectedSisa = parseInt($item.data('sisa') || '0', 10);
        $dosenList.removeClass('show');
    });

    $(document).on('click', function (e) {
        if (!$(e.target).closest('#nama_dosen_pembimbing, #dosen_pembimbing_list').length) {
            $dosenList.removeClass('show');
        }
    });

    $modal.on('hidden.bs.modal', function () {
        clearDosenSelection(false);
        $dosenList.removeClass('show');
        filterDosenList();
    });

    $form.on('submit', function (e) {
        e.preventDefault();

        const idDosen = $idInput.val();

        if (!idDosen) {
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'warning',
                    title: 'Dosen Belum Dipilih',
                    text: 'Ketik nama lalu pilih dosen dari daftar yang muncul.',
                });
            }
            $namaInput.focus();
            return;
        }

        const needed = parseInt($form.data('jumlah-anggota') || '1', 10);

        if (selectedSisa < needed) {
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'warning',
                    title: 'Kuota Tidak Cukup',
                    text: 'Sisa kuota dosen tidak mencukupi untuk jumlah anggota kelompok.',
                });
            }
            return;
        }

        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: 'Menyimpan...',
                allowOutsideClick: false,
                allowEscapeKey: false,
                showConfirmButton: false,
                didOpen: function () {
                    Swal.showLoading();
                },
            });
        }

        $.ajax({
            url: $form.attr('action'),
            type: 'POST',
            data: $form.serialize(),
            headers: {
                Accept: 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            },
            success: function (response) {
                const modalEl = document.getElementById('modalPlottingDosenPembimbing');
                const modal = bootstrap.Modal.getInstance(modalEl);
                if (modal) {
                    modal.hide();
                }

                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: response.message || 'Dosen pembimbing berhasil ditetapkan.',
                        confirmButtonText: 'Oke',
                    }).then(function () {
                        window.location.href = response.redirect_url || window.location.href;
                    });
                } else {
                    window.location.href = response.redirect_url || window.location.href;
                }
            },
            error: function (xhr) {
                const message = xhr.responseJSON?.message || 'Gagal menetapkan dosen pembimbing.';

                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: message,
                        confirmButtonText: 'Oke',
                    });
                } else {
                    alert(message);
                }
            },
        });
    });
}
