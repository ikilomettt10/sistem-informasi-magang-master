let koorprodiOptions = [];

function renderKoorprodiList(options) {
    const $list = $('#koorprodi_list');
    const $empty = $('#koorprodi_empty');
    $list.find('.koorprodi-item').remove();

    (options || []).forEach(function (item) {
        $('<button>', {
            type: 'button',
            class: 'dropdown-item text-wrap koorprodi-item',
            'data-id': item.id,
            'data-label': item.label,
            text: item.label,
        }).insertBefore($empty);
    });
}

function filterKoorprodiList() {
    const keyword = ($('#koorprodi_search').val() || '').toLowerCase().trim();
    let visible = 0;

    $('#koorprodi_list').find('.koorprodi-item').each(function () {
        const label = String($(this).data('label') || '').toLowerCase();
        const cocok = !keyword || label.includes(keyword);
        $(this).toggleClass('d-none', !cocok);
        if (cocok) {
            visible++;
        }
    });

    if (koorprodiOptions.length === 0) {
        $('#koorprodi_empty').text('Pilih jurusan terlebih dahulu / tidak ada dosen').removeClass('d-none');
        return;
    }

    $('#koorprodi_empty').toggleClass('d-none', visible > 0);
    if (visible === 0) {
        $('#koorprodi_empty').text('Dosen tidak ditemukan');
    }
}

function setKoorprodiSelection(id, label) {
    $('#id_dosen_koorprodi').val(id || '');
    $('#koorprodi_search').val(label || '');
}

function clearKoorprodiSelectionKeepText() {
    $('#id_dosen_koorprodi').val('');
}

function loadDosenKoorprodiByJurusan(jurusanId, selectedId) {
    const url = $('#koorprodi_search').data('dosen-options-url');

    if (!jurusanId || !url) {
        koorprodiOptions = [];
        renderKoorprodiList([]);
        setKoorprodiSelection('', '');
        return;
    }

    $.ajax({
        url: url,
        type: 'GET',
        dataType: 'json',
        data: { jurusan_id: jurusanId },
        success: function (response) {
            koorprodiOptions = response.data || [];
            renderKoorprodiList(koorprodiOptions);

            if (selectedId) {
                const selected = koorprodiOptions.find(function (item) {
                    return String(item.id) === String(selectedId);
                });
                setKoorprodiSelection(selected ? selected.id : '', selected ? selected.label : '');
            } else {
                setKoorprodiSelection('', '');
            }
        },
        error: function () {
            koorprodiOptions = [];
            renderKoorprodiList([]);
            setKoorprodiSelection('', '');
        },
    });
}

function tambahData() {
    $('#myFormulir').attr('action', `${BASE_URL}/apps/program-studi/store`);
    $('#myModalLabel').html('Tambah Program Studi');
    $('#kode').val('');
    $('#nama').val('');
    $('#display').val('');
    $('#jurusan_id').val('');
    koorprodiOptions = [];
    renderKoorprodiList([]);
    setKoorprodiSelection('', '');
    $('#myModal').modal('show');
}

function editData(id, urlShow) {
    $('#myFormulir').attr('action', `${BASE_URL}/apps/program-studi/${id}/update`);
    $('#myModalLabel').html('Ubah Program Studi');

    $.ajax({
        url: urlShow,
        type: 'GET',
        dataType: 'json',
        success: function (response) {
            $('#kode').val(response.kode);
            $('#nama').val(response.nama);
            $('#display').val(response.display);
            $('#jurusan_id').val(response.jurusan_id);
            loadDosenKoorprodiByJurusan(response.jurusan_id, response.id_dosen_koorprodi);
        },
    });

    $('#myModal').modal('show');
}

function hapusProdi(e, url) {
    Swal.fire({
        title: 'Hapus Program Studi?',
        text: 'Apakah kamu yakin untuk menghapus data ini?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Ya, Hapus!',
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: url,
                type: 'GET',
                success: function (data) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: data.message,
                    }).then(() => {
                        window.location.reload();
                    });
                },
                error: function (xhr) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: xhr.responseJSON?.message || 'Terjadi kesalahan',
                    });
                },
            });
        }
    });
}

$(document).on('change', '#jurusan_id', function () {
    loadDosenKoorprodiByJurusan($(this).val(), null);
});

$(document).on('focus input click', '#koorprodi_search', function () {
    filterKoorprodiList();
    $('#koorprodi_list').addClass('show');
});

$(document).on('input', '#koorprodi_search', function () {
    const current = ($(this).val() || '').trim();
    const selectedId = $('#id_dosen_koorprodi').val();
    if (!selectedId) {
        return;
    }

    const selected = koorprodiOptions.find(function (item) {
        return String(item.id) === String(selectedId);
    });

    if (!selected || String(selected.label).trim() !== current) {
        clearKoorprodiSelectionKeepText();
    }
});

$(document).on('click', '.koorprodi-item', function () {
    setKoorprodiSelection($(this).data('id'), $(this).data('label'));
    $('#koorprodi_list').removeClass('show');
});

$(document).on('click', function (e) {
    if (!$(e.target).closest('#koorprodi_search, #koorprodi_list').length) {
        $('#koorprodi_list').removeClass('show');
    }
});
