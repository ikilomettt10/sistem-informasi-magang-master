function tambahData() {
    $('#myFormulir').attr('action', `${BASE_URL}/apps/kuota-dosen/create-all`);
    $('#myModalLabel').html('Tambah Kuota Semua Dosen');
    $('#jumlah_kuota').val('');
    $('#infoDosenWrap').addClass('d-none');
    $('#myModal').modal('show');
}

function editData(id, urlShow) {
    $('#myFormulir').attr('action', `${BASE_URL}/apps/kuota-dosen/${id}/update`);
    $('#myModalLabel').html('Ubah Kuota Dosen');
    $('#infoDosenWrap').removeClass('d-none');

    $.ajax({
        url: urlShow,
        type: 'GET',
        dataType: 'json',
        success: function (response) {
            $('#jumlah_kuota').val(response.jumlah_kuota ?? 0);
            $('#info_nama_dosen').text(response.dosen?.nama_dosen || '-');
            $('#info_nidn').text('NIDN : ' + (response.dosen?.nidn || '-'));
            $('#info_nip').text('Nomor identitas : ' + (response.dosen?.nomor_identitas || '-'));
            $('#info_prodi').text('Jurusan : ' + (response.dosen?.jurusan || '-'));
        },
        error: function (xhr) {
            console.error(xhr.responseText);
        },
    });

    $('#myModal').modal('show');
}
