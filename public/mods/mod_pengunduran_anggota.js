function verifikasiPengunduranAnggota(url, keputusan, needKetuaBaru) {
    const modalEl = document.getElementById('modalVerifikasiPengunduran');
    if (!modalEl) {
        return;
    }

    const title = keputusan === 'disetujui'
        ? 'Setujui Pengunduran Anggota?'
        : 'Tolak Pengajuan Pengunduran?';

    modalEl.querySelector('form').action = url;
    modalEl.querySelector('.modal-title').innerText = title;
    modalEl.querySelector('#keputusan_verifikasi_pengunduran').value = keputusan;
    modalEl.querySelector('textarea[name="catatan_verifikator"]').value = '';

    const wrapKetua = modalEl.querySelector('#wrapKetuaBaruVerifikasi');
    const selectKetua = modalEl.querySelector('#id_ketua_baru_verifikasi');
    if (wrapKetua) {
        const showKetua = keputusan === 'disetujui' && needKetuaBaru;
        wrapKetua.classList.toggle('d-none', !showKetua);
        if (selectKetua) {
            selectKetua.required = showKetua;
            if (!showKetua) {
                selectKetua.value = '';
            }
        }
    }

    const modal = new bootstrap.Modal(modalEl);
    modal.show();
}

function initPengunduranAnggotaTabs() {
    const $tabs = $('#pengunduranAnggotaStatusTabs');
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

    // Samakan pola dengan mod_plotting_dospem.js: tab di bawah baris Show/Search DataTables.
    if ($.fn.DataTable.isDataTable($table)) {
        placeStatusTabsBelowSearch();
    } else {
        $table.on('init.dt', placeStatusTabsBelowSearch);
    }
}

function pengunduranSwalBase() {
    return {
        customClass: {
            title: 'fw-bold text-dark',
            htmlContainer: 'swal2-html-container text-muted',
            confirmButton: 'btn btn-primary waves-effect waves-light',
            cancelButton: 'btn btn-secondary waves-effect waves-light',
            actions: 'swal2-actions-gap',
        },
        buttonsStyling: false,
        reverseButtons: true,
    };
}

function initAjukanPengunduran() {
    const $btn = $('#btnMundurDariKelompok');
    const $form = $('#formMundurKelompok');
    const $btnKirim = $('#btnKirimPengunduran');
    const $btnUnduh = $('#btnUnduhTemplatePengunduran');
    const modalEl = document.getElementById('modalMundurKelompok');

    if (!$btn.length || !$form.length || !$btnKirim.length || !modalEl) {
        return;
    }

    const btnDefaultHtml = $btnKirim.html();

    $btn.on('click', function () {
        const modal = new bootstrap.Modal(modalEl);
        modal.show();
    });

    $btnUnduh.on('click', function () {
        const alasan = ($form.find('[name="alasan"]').val() || '').trim();
        const unduhUrl = $form.data('unduh-template-url');

        if (!unduhUrl) {
            Swal.fire($.extend(true, {}, pengunduranSwalBase(), {
                icon: 'error',
                title: 'Template tidak tersedia',
                text: 'URL unduh template tidak ditemukan. Muat ulang halaman.',
                confirmButtonText: 'Tutup',
            }));
            return;
        }

        if (alasan.length < 10) {
            Swal.fire($.extend(true, {}, pengunduranSwalBase(), {
                icon: 'warning',
                title: 'Alasan belum lengkap',
                text: 'Isi alasan mundur minimal 10 karakter sebelum mengunduh template FR-MG-050.',
                confirmButtonText: 'Tutup',
            }));
            return;
        }

        const tempForm = document.createElement('form');
        tempForm.method = 'POST';
        tempForm.action = unduhUrl;
        tempForm.target = '_blank';
        tempForm.style.display = 'none';

        const csrf = document.createElement('input');
        csrf.type = 'hidden';
        csrf.name = '_token';
        csrf.value = $('meta[name="csrf-token"]').attr('content');
        tempForm.appendChild(csrf);

        const alasanInput = document.createElement('input');
        alasanInput.type = 'hidden';
        alasanInput.name = 'alasan';
        alasanInput.value = alasan;
        tempForm.appendChild(alasanInput);

        document.body.appendChild(tempForm);
        tempForm.submit();
        document.body.removeChild(tempForm);
    });

    $btnKirim.on('click', function () {
        const alasan = ($form.find('[name="alasan"]').val() || '').trim();
        const fileInput = $form.find('[name="bukti_file"]')[0];

        if (alasan.length < 10) {
            Swal.fire($.extend(true, {}, pengunduranSwalBase(), {
                icon: 'warning',
                title: 'Alasan belum lengkap',
                text: 'Alasan mundur minimal 10 karakter.',
                confirmButtonText: 'Tutup',
            }));
            return;
        }

        if (!fileInput || !fileInput.files || !fileInput.files.length) {
            Swal.fire($.extend(true, {}, pengunduranSwalBase(), {
                icon: 'warning',
                title: 'Bukti wajib',
                text: 'Unggah FR-MG-050 yang sudah ditandatangani (PDF, minimal 150 KB).',
                confirmButtonText: 'Tutup',
            }));
            return;
        }

        const file = fileInput.files[0];
        const isPdf = (file.type === 'application/pdf')
            || /\.pdf$/i.test(file.name || '');
        const minBytes = 150 * 1024;

        if (!isPdf) {
            Swal.fire($.extend(true, {}, pengunduranSwalBase(), {
                icon: 'warning',
                title: 'Format tidak sesuai',
                text: 'Bukti pengunduran harus berformat PDF.',
                confirmButtonText: 'Tutup',
            }));
            return;
        }

        if (file.size < minBytes) {
            Swal.fire($.extend(true, {}, pengunduranSwalBase(), {
                icon: 'warning',
                title: 'Ukuran file terlalu kecil',
                text: 'Ukuran file bukti pengunduran minimal 150 KB.',
                confirmButtonText: 'Tutup',
            }));
            return;
        }

        Swal.fire($.extend(true, {}, pengunduranSwalBase(), {
            icon: 'question',
            title: 'Kirim pengajuan mundur?',
            text: 'Pengajuan akan diverifikasi Koordinator Magang. Anda keluar dari kelompok setelah disetujui.',
            showCancelButton: true,
            confirmButtonText: 'Ya, kirim',
            cancelButtonText: 'Batal',
        })).then(function (result) {
            if (!result.isConfirmed) {
                return;
            }

            $btnKirim.prop('disabled', true).html('Mengirim...');

            const formData = new FormData($form[0]);
            $.ajax({
                url: $form.attr('action'),
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
            }).done(function (res) {
                bootstrap.Modal.getInstance(modalEl)?.hide();
                Swal.fire($.extend(true, {}, pengunduranSwalBase(), {
                    icon: 'success',
                    title: 'Berhasil',
                    text: res.message || 'Pengajuan terkirim.',
                    confirmButtonText: 'OK',
                })).then(function () {
                    window.location.href = res.redirect_url || window.location.href;
                });
            }).fail(function (xhr) {
                const message = xhr.responseJSON?.message
                    || (xhr.responseJSON?.errors && Object.values(xhr.responseJSON.errors)[0]?.[0])
                    || 'Gagal mengirim pengajuan.';
                Swal.fire($.extend(true, {}, pengunduranSwalBase(), {
                    icon: 'error',
                    title: 'Gagal',
                    text: message,
                    confirmButtonText: 'Tutup',
                }));
            }).always(function () {
                $btnKirim.prop('disabled', false).html(btnDefaultHtml);
            });
        });
    });
}

function initNotifikasiPengunduran() {
    const $items = $('[data-pengunduran-notif]');
    if (!$items.length || typeof Swal === 'undefined') {
        return;
    }

    const first = $items.first();
    const storageKey = 'pengunduran_swal_' + (first.data('mark-read-url') || '');

    if (sessionStorage.getItem(storageKey)) {
        markAllRead($items);
        return;
    }

    Swal.fire($.extend(true, {}, pengunduranSwalBase(), {
        icon: 'info',
        title: first.data('judul') || 'Notifikasi pengunduran',
        html: '<p class="mb-0 text-start" style="white-space:pre-wrap;">'
            + $('<div>').text(first.data('alasan') || '').html()
            + '</p>',
        showCancelButton: true,
        confirmButtonText: 'Unduh bukti',
        cancelButtonText: 'Mengerti',
    })).then(function (result) {
        sessionStorage.setItem(storageKey, '1');
        if (result.isConfirmed && first.data('bukti-url')) {
            window.open(first.data('bukti-url'), '_blank');
        }
        markAllRead($items);
    });
}

function markAllRead($items) {
    $items.each(function () {
        const url = $(this).data('mark-read-url');
        if (!url) {
            return;
        }

        $.ajax({
            url: url,
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
            },
        });
    });
}

$(document).ready(function () {
    initPengunduranAnggotaTabs();
    initAjukanPengunduran();
    initNotifikasiPengunduran();
});
