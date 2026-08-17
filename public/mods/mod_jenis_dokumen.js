function tambahData() {
    $('#myFormulir').attr('action', `${BASE_URL}/apps/jenis-dokumen/store`);
    $('#myModalLabel').html('Tambah Jenis Dokumen');
    $('#nama').val('');
    $('#jenis').val('');
    $('#tahap').val('tahap_1');
    $('#tipe_dokumen').val('');
    $('#max_ukuran').val('5120');
    $('#myModal').modal('show');
}

function editData(id, urlShow) {
    $('#myFormulir').attr('action', `${BASE_URL}/apps/jenis-dokumen/${id}/update`);
    $('#myModalLabel').html('Ubah Jenis Dokumen');

    $.ajax({
        url: urlShow,
        type: 'GET',
        dataType: 'json',
        success: function (response) {
            $('#nama').val(response.nama);
            $('#jenis').val(response.jenis);
            $('#tahap').val(response.tahap || 'tahap_1');
            $('#tipe_dokumen').val(response.tipe_dokumen);
            $('#max_ukuran').val(response.max_ukuran);
        },
    });

    $('#myModal').modal('show');
}

function hapusJenisDokumen(e, url) {
    Swal.fire({
        title: 'Hapus Jenis Dokumen?',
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
