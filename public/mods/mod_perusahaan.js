const LOGO_BASE = `${BASE_URL}/storage/images/perusahaan/logo`;
const GALERI_BASE = `${BASE_URL}/storage/images/perusahaan/galeri`;

function setDeskripsiEditor(content) {
    if (typeof tinymce !== 'undefined' && tinymce.get('elm1')) {
        tinymce.get('elm1').setContent(content || '');
        return;
    }

    $('#elm1').val(content || '');
}

function clearDeskripsiEditor() {
    setDeskripsiEditor('');
}

function renderKelompokTerdaftar(rows = []) {
    const $list = $('#kelompokTerdaftarList');
    const $empty = $('#kelompokTerdaftarEmpty');

    $list.html('');

    if (!rows || !rows.length) {
        $empty.removeClass('d-none');
        return;
    }

    $empty.addClass('d-none');

    // Tampilan mirip baris prodi+kuota lama, hanya view (readonly)
    rows.forEach((row) => {
        const namaProdi = row.nama_program_studi || '-';
        const jumlah = row.jumlah_kelompok || 0;

        const $row = $(`
            <div class="row g-2 align-items-center flex-nowrap kelompok-terdaftar-row mb-2">
                <div class="col min-w-0">
                    <input type="text" class="form-control" readonly tabindex="-1">
                </div>
                <div class="col-auto" style="width: 90px;">
                    <input type="number" class="form-control text-center" readonly tabindex="-1">
                </div>
            </div>
        `);

        $row.find('input[type="text"]').val(namaProdi);
        $row.find('input[type="number"]').val(jumlah);
        $list.append($row);
    });
}

function resetKelompokTerdaftar() {
    renderKelompokTerdaftar([]);
}

function resetForm() {
    $('#nama_perusahaan').val('');
    $('#alamat').val('');
    $('#email').val('');
    $('#telp').val('');
    clearDeskripsiEditor();
    $('#kuota_kelompok').val('');
    $('#hanya_individu').prop('checked', false);
    $('#wajib_proposal').prop('checked', false);
    $('#logo').val('');
    $('#galeri').val('');
    $('#logoPreview').html('');
    $('#galeriPreview').html('');
    resetKelompokTerdaftar();
}

$(document).ready(function () {
    $('#myFormulir').on('submit', function () {
        if (typeof tinymce !== 'undefined') {
            tinymce.triggerSave();
        }
    });
});

function tambahData() {
    resetForm();
    $('#myFormulir').attr('action', `${BASE_URL}/apps/perusahaan/store`);
    $('#myModalLabel').html('Tambah Perusahaan');
    $('#myModal').modal('show');
}

function importData() {
    $('#myImportFormulir').attr('action', `${BASE_URL}/apps/perusahaan/import`);
    $('#myModalImport').modal('show');
}

function editData(id, urlShow) {
    resetForm();
    $('#myFormulir').attr('action', `${BASE_URL}/apps/perusahaan/${id}/update`);
    $('#myModalLabel').html('Ubah Perusahaan');

    $.ajax({
        url: urlShow,
        type: 'GET',
        dataType: 'json',
        success: function (response) {
            $('#nama_perusahaan').val(response.nama_perusahaan);
            $('#alamat').val(response.alamat);
            $('#email').val(response.email);
            $('#telp').val(response.telp);
            setDeskripsiEditor(response.deskripsi_perusahaan);
            $('#kuota_kelompok').val(response.kuota_kelompok);
            $('#hanya_individu').prop('checked', !!response.hanya_individu);
            $('#wajib_proposal').prop('checked', !!response.wajib_proposal);

            renderKelompokTerdaftar(response.kelompok_terdaftar || []);

            if (response.logo) {
                $('#logoPreview').html(
                    `<img src="${LOGO_BASE}/${response.logo}" alt="Logo" class="rounded" width="80" height="80" style="object-fit:cover;">`
                );
            }

            if (response.galeris && response.galeris.length) {
                response.galeris.forEach((item) => {
                    $('#galeriPreview').append(`
                        <div class="position-relative" id="galeri-item-${item.id}">
                            <img src="${GALERI_BASE}/${item.file}" alt="Galeri" class="rounded" width="80" height="80" style="object-fit:cover;">
                            <button type="button" class="btn btn-danger btn-sm position-absolute top-0 end-0 p-0 px-1"
                                onclick="hapusGaleri(${item.id})" title="Hapus foto">&times;</button>
                        </div>
                    `);
                });
            }
        },
    });

    $('#myModal').modal('show');
}

function hapusGaleri(id) {
    confirmAction({
        title: 'Hapus Foto?',
        text: 'Foto galeri akan dihapus permanen.',
        confirmText: 'Ya, Hapus!',
    }).then((ok) => {
        if (!ok) return;

        $.ajax({
            url: `${BASE_URL}/apps/perusahaan/galeri/${id}/destroy`,
            type: 'GET',
            success: function (data) {
                $(`#galeri-item-${id}`).remove();
                toastSuccess(data.message, 'Berhasil!');
            },
            error: function (xhr) {
                toastError(xhr.responseJSON?.message || 'Terjadi kesalahan', 'Oops...');
            },
        });
    });
}

function hapusPerusahaan(e, url) {
    confirmAction({
        title: 'Hapus Perusahaan?',
        text: 'Apakah kamu yakin untuk menghapus data ini?',
        confirmText: 'Ya, Hapus!',
    }).then((ok) => {
        if (!ok) return;

        $.ajax({
            url: url,
            type: 'GET',
            success: function (data) {
                toastSuccess(data.message, 'Berhasil!').then(() => {
                    window.location.reload();
                });
            },
            error: function (xhr) {
                toastError(xhr.responseJSON?.message || 'Terjadi kesalahan', 'Oops...');
            },
        });
    });
}
