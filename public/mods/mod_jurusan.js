let kajurOptions = [];

function getDosenByJurusanMap() {
    const el = document.getElementById('dosenByJurusanData');
    if (!el) {
        return {};
    }

    try {
        return JSON.parse(el.textContent || '{}');
    } catch (e) {
        return {};
    }
}

function renderKajurList(options) {
    const $list = $('#kajur_list');
    const $empty = $('#kajur_empty');
    $list.find('.kajur-item').remove();

    (options || []).forEach(function (item) {
        $('<button>', {
            type: 'button',
            class: 'dropdown-item text-wrap kajur-item',
            'data-id': item.id,
            'data-label': item.label,
            text: item.label,
        }).insertBefore($empty);
    });
}

function filterKajurList() {
    const keyword = ($('#kajur_search').val() || '').toLowerCase().trim();
    let visible = 0;

    $('#kajur_list').find('.kajur-item').each(function () {
        const label = String($(this).data('label') || '').toLowerCase();
        const cocok = !keyword || label.includes(keyword);
        $(this).toggleClass('d-none', !cocok);
        if (cocok) {
            visible++;
        }
    });

    if (kajurOptions.length === 0) {
        $('#kajur_empty').text('Tidak ada dosen dengan akun pengguna').removeClass('d-none');
        return;
    }

    $('#kajur_empty').toggleClass('d-none', visible > 0);
    if (visible === 0) {
        $('#kajur_empty').text('Dosen tidak ditemukan');
    }
}

function setKajurSelection(id, label) {
    $('#id_dosen_kajur').val(id || '');
    $('#kajur_search').val(label || '');
}

function clearKajurSelectionKeepText() {
    $('#id_dosen_kajur').val('');
}

function setKajurOptions(options, selectedId) {
    kajurOptions = options || [];
    renderKajurList(kajurOptions);

    if (selectedId) {
        const selected = kajurOptions.find(function (item) {
            return String(item.id) === String(selectedId);
        });
        setKajurSelection(selected ? selected.id : '', selected ? selected.label : '');
        return;
    }

    setKajurSelection('', '');
}

function setKajurFieldMode(isCreate) {
    if (isCreate) {
        $('#wrapDosenKajur').hide();
        $('#id_dosen_kajur').prop('disabled', true).val('');
        $('#kajur_search').prop('disabled', true).val('');
        return;
    }

    $('#wrapDosenKajur').show();
    $('#id_dosen_kajur').prop('disabled', false);
    $('#kajur_search').prop('disabled', false);
}

function tambahData() {
    $('#myFormulir').attr('action', `${BASE_URL}/apps/jurusan/store`);
    $('#myModalLabel').html('Tambah Jurusan');
    $('#kode').val('');
    $('#nama').val('');
    setKajurFieldMode(true);
    setKajurOptions([], null);
    $('#myModal').modal('show');
}

function editData(id, urlShow) {
    $('#myFormulir').attr('action', `${BASE_URL}/apps/jurusan/${id}/update`);
    $('#myModalLabel').html('Ubah Jurusan');
    setKajurFieldMode(false);

    $.ajax({
        url: urlShow,
        type: 'GET',
        dataType: 'json',
        success: function (response) {
            $('#kode').val(response.kode);
            $('#nama').val(response.nama);

            const map = getDosenByJurusanMap();
            const options = response.dosen_options || map[String(response.id)] || map[response.id] || [];
            setKajurOptions(options, response.id_dosen_kajur);
        },
    });

    $('#myModal').modal('show');
}

function hapusJurusan(e, url) {
    Swal.fire({
        title: 'Hapus Jurusan?',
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

$(document).on('focus input click', '#kajur_search', function () {
    filterKajurList();
    $('#kajur_list').addClass('show');
});

$(document).on('input', '#kajur_search', function () {
    const current = ($(this).val() || '').trim();
    const selectedId = $('#id_dosen_kajur').val();
    if (!selectedId) {
        return;
    }

    const selected = kajurOptions.find(function (item) {
        return String(item.id) === String(selectedId);
    });

    if (!selected || String(selected.label).trim() !== current) {
        clearKajurSelectionKeepText();
    }
});

$(document).on('click', '.kajur-item', function () {
    setKajurSelection($(this).data('id'), $(this).data('label'));
    $('#kajur_list').removeClass('show');
});

$(document).on('click', function (e) {
    if (!$(e.target).closest('#kajur_search, #kajur_list').length) {
        $('#kajur_list').removeClass('show');
    }
});
