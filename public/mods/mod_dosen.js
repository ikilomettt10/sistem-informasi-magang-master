function tambahData() {
    $('#myFormulir').attr('action', `${BASE_URL}/apps/dosen/store`);
    $('#myModalLabel').html('Tambah Data');
    $('#jenis_nomor').val('nip');
    $('#nip').val('');
    $('#nidn').val('');
    $('#nama_dosen').val('');
    $('#jenis_kelamin').val('');
    $('#email').val('');
    $('#telp').val('');
    $('#alamat').val('');
    $('#bidang_keahlian').val('');
    $('#id_jurusan').val('');
    $('#myModal').modal('show');
}

function importData() {
    $('#myImportFormulir').attr('action', `${BASE_URL}/apps/dosen/import`);
    $('#myModalImport').modal('show');
}

function editData(id, urlShow) {
    $('#myFormulir').attr('action', `${BASE_URL}/apps/dosen/${id}/update`);
    $('#myModalLabel').html('Ubah Data');

    $.ajax({
        url: urlShow,
        type: 'GET',
        dataType: 'json',
        success: function (response) {
            $('#jenis_nomor').val(response.jenis_nomor || 'nip');
            $('#nip').val(response.nip);
            $('#nidn').val(response.nidn);
            $('#nama_dosen').val(response.nama_dosen);
            $('#jenis_kelamin').val(response.jenis_kelamin);
            $('#email').val(response.email);
            $('#telp').val(response.telp);
            $('#alamat').val(response.alamat);
            $('#bidang_keahlian').val(response.bidang_keahlian);
            $('#id_jurusan').val(response.id_jurusan);
        },
    });

    $('#myModal').modal('show');
}

function hapusDosen(e, url) {
    confirmAction({
        title: 'Hapus Dosen?',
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
