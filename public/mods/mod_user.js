$(document).ready(function () {
    const $table = $('#datatable');
    const $filter = $('#filter_role');

    if ($table.length && $filter.length) {
        function bindRoleFilter() {
            const table = $table.DataTable();

            $filter.off('change.userRoleFilter').on('change.userRoleFilter', function () {
                const value = ($(this).val() || '').trim();

                if (!value) {
                    table.column(3).search('').draw();
                    return;
                }

                const escaped = $.fn.dataTable.util.escapeRegex(value);
                table.column(3).search(escaped, true, false).draw();
            });
        }

        if ($.fn.DataTable.isDataTable($table)) {
            bindRoleFilter();
        } else {
            $table.on('init.dt', bindRoleFilter);
        }
    }

    $('#roles').on('change', toggleAffiliationFields);
    $('#id_jurusan').on('change', function () {
        fillProdiOptions($(this).val());
    });
});

function userFormConfig() {
    if (window.USER_FORM) {
        return window.USER_FORM;
    }

    const defaults = {
        hideJurusan: false,
        actorJurusanId: null,
        programStudis: [],
        dosenRoles: [],
    };
    const el = document.getElementById('user-form-config');
    if (!el) {
        window.USER_FORM = defaults;
        return window.USER_FORM;
    }

    try {
        window.USER_FORM = Object.assign({}, defaults, JSON.parse(el.textContent || '{}'));
    } catch (e) {
        window.USER_FORM = defaults;
    }

    return window.USER_FORM;
}

function selectedRoles() {
    return $('#roles').val() || [];
}

function currentJurusanId() {
    const config = userFormConfig();
    if (config.hideJurusan) {
        return config.actorJurusanId;
    }

    return $('#id_jurusan').val() || '';
}

function fillProdiOptions(jurusanId, selectedId) {
    const $prodi = $('#id_program_studi');
    const programStudis = userFormConfig().programStudis || [];

    $prodi.empty().append('<option value="">Pilih Program Studi</option>');

    programStudis
        .filter(function (item) {
            return !jurusanId || String(item.jurusan_id) === String(jurusanId);
        })
        .forEach(function (item) {
            const label = item.display || item.nama;
            $prodi.append(
                $('<option>', {
                    value: item.id,
                    text: label,
                    selected: selectedId && String(item.id) === String(selectedId),
                })
            );
        });
}

function toggleAffiliationFields() {
    const config = userFormConfig();
    const roles = selectedRoles();
    const hasDosen = roles.some(function (role) {
        return (config.dosenRoles || []).indexOf(role) !== -1;
    });
    const hasMahasiswa = roles.indexOf('Mahasiswa') !== -1;
    const hasKoorProdi = roles.indexOf('Koordinator_Prodi') !== -1;
    const hasPembimbing = roles.indexOf('Pembimbing_Lapang') !== -1;

    const showJurusan = !config.hideJurusan && (hasDosen || hasMahasiswa);
    const showProdi = hasMahasiswa || hasKoorProdi;
    const showPerusahaan = hasPembimbing;

    $('#wrap_id_jurusan').toggle(showJurusan);
    $('#wrap_id_program_studi').toggle(showProdi);
    $('#wrap_id_perusahaan').toggle(showPerusahaan);

    if (!showProdi) {
        $('#id_program_studi').val('');
    } else {
        fillProdiOptions(currentJurusanId(), $('#id_program_studi').val());
    }

    if (!showPerusahaan) {
        $('#id_perusahaan').val('');
    }

    if (!showJurusan && !config.hideJurusan) {
        $('#id_jurusan').val('');
    }
}

function resetAffiliationFields() {
    if (!userFormConfig().hideJurusan) {
        $('#id_jurusan').val('');
    }
    $('#id_program_studi').val('');
    $('#id_perusahaan').val('');
    fillProdiOptions(currentJurusanId());
    toggleAffiliationFields();
}

function tambahData() {
    $('#myFormulir').attr('action', `${BASE_URL}/apps/users/store`);
    $('#myModalLabel').html('Tambah Pengguna');
    $('#name').val('');
    $('#username').val('');
    $('#email').val('');
    $('#password').val('');
    $('#confirm_password').val('');
    $('#roles').find('option[value=""]').remove();
    $('#roles').val([]).trigger('change');
    resetAffiliationFields();
    $('#myModal').modal('show');
}

function editData(id, urlShow) {
    $('#myFormulir').attr('action', `${BASE_URL}/apps/users/${id}/update`);
    $('#myModalLabel').html('Edit Pengguna');
    $.ajax({
        url: urlShow,
        type: 'GET',
        dataType: 'json',
        success: function (response) {
            $('#name').val(response.name);
            $('#username').val(response.username);
            $('#email').val(response.email);
            $('#password').val('');
            $('#confirm_password').val('');

            if (!userFormConfig().hideJurusan) {
                $('#id_jurusan').val(response.id_jurusan || '');
            }

            $('#roles').val(response.roles).trigger('change');
            fillProdiOptions(currentJurusanId(), response.id_program_studi || '');
            $('#id_perusahaan').val(response.id_perusahaan || '');
        },
        error: function (xhr) {
            console.error(xhr.responseText);
        },
    });
    $('#myModal').modal('show');
}

function hapusUser(e, url) {
    if (e && typeof e.preventDefault === 'function') {
        e.preventDefault();
    }

    Swal.fire({
        title: 'Hapus Pengguna?',
        text: 'Apakah kamu yakin untuk menghapus data ini!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal',
    }).then((result) => {
        if (result.isConfirmed || result.value) {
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
