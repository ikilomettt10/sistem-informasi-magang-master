$(document).ready(function () {
    $(document).on('click', 'button[data-toggle="edit"]', function () {
        const url = $(this).data('url');
        const id = $(this).data('id');
        $('#myFormulir').attr('action', `${BASE_URL}/apps/settings/${id}/update`);
        $('#myModalLabel').html('Perbarui Pengaturan');

        $.ajax({
            url: url,
            type: 'GET',
            success: function (response) {
                $('#key').val(response.key);
                $('#value-help').text('');
                $('#value').attr('type', 'text');
                $('#value-required-mark').show();
                if (response.type === 'general' || response.type === 'config') {
                    $('#general-field').show();
                    $('#file-field').hide();
                    if (response.is_secret) {
                        $('#value').attr('type', 'password');
                        $('#value').val('');
                        $('#value-required-mark').hide();
                        $('#value-help').text(
                            response.has_value
                                ? 'Kosongkan jika tidak ingin mengganti. Gunakan App Password Gmail (16 karakter), bukan password login.'
                                : 'Isi App Password Gmail (16 karakter), bukan password login Gmail.'
                        );
                    } else {
                        $('#value').val(response.value);
                        if (response.key === 'mail_encryption') {
                            $('#value-help').text('Isi tls (port 587) atau ssl (port 465).');
                        } else if (response.key === 'mail_host') {
                            $('#value-help').text('Untuk Gmail: smtp.gmail.com');
                        } else if (response.key === 'mail_port') {
                            $('#value-help').text('Untuk Gmail biasanya 587.');
                        } else if (response.key === 'mail_username' || response.key === 'app_email') {
                            $('#value-help').text('Gunakan alamat Gmail pengirim, contoh magang.poliwangi@gmail.com');
                        }
                    }
                } else {
                    $('#file-field').show();
                    $('#general-field').hide();
                    $('#value').val('');
                }
            },
        });

        $('#myModal').modal('show');
    });

    function calculateTotalBobot() {
        let total = 0;
        $('.bobot-input').each(function () {
            let val = parseInt($(this).val(), 10) || 0;
            total += val;
        });
        $('#total-bobot-calc').text(total);
        if (total === 100) {
            $('#total-bobot-calc').parent().removeClass('alert-danger').addClass('alert-info');
            $('#btn-save-bobot').prop('disabled', false);
        } else {
            $('#total-bobot-calc').parent().removeClass('alert-info').addClass('alert-danger');
            $('#btn-save-bobot').prop('disabled', true);
        }
    }

    $(document).on('input', '.bobot-input', function () {
        calculateTotalBobot();
    });

    $('#modalEditBobot').on('show.bs.modal', function () {
        calculateTotalBobot();
    });

    $(document).on('click', '.btn-tambah-kriteria', function () {
        let cat = $(this).data('category');
        if (cat) {
            $('#kategori-tambah').val(cat);
        } else {
            $('#kategori-tambah').val('');
        }
    });

    $(document).on('click', '.btn-edit-kriteria', function () {
        let cat = $(this).data('category');
        let catTitle = $(this).data('category-title');
        let urlShow = $(this).data('url-show');
        let urlUpdate = $(this).data('url-update');

        $('#formEditKriteria').attr('action', urlUpdate);
        $('#kategori-edit').val(cat);
        $('#kategori-edit-display').val(catTitle);
        $('#nama-kriteria-edit').val('');

        $.ajax({
            url: urlShow,
            type: 'GET',
            success: function (response) {
                $('#nama-kriteria-edit').val(response.nama_kriteria);
            },
            error: function () {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: 'Gagal mengambil data kriteria.'
                    });
                }
            }
        });
    });

    $(document).on('click', '.btn-hapus-kriteria', function () {
        let nama = $(this).data('nama');
        let urlDestroy = $(this).data('url-destroy');

        $('#formHapusKriteria').attr('action', urlDestroy);
        $('#nama-kriteria-hapus').text(nama);
    });
});
