function validasiPersyaratan(button) {
    const $btn = $(button);
    const url = $btn.data('url');
    const kode = $btn.data('kode');
    const deskripsi = $btn.data('deskripsi') || '';
    const isValidated = String($btn.data('validated')) === '1';

    Swal.fire({
        title: isValidated ? 'Batalkan Validasi?' : 'Validasi Persyaratan?',
        text: deskripsi,
        icon: isValidated ? 'warning' : 'question',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: isValidated ? 'Ya, Batalkan!' : 'Ya, Validasi!',
        cancelButtonText: 'Batal',
    }).then((result) => {
        if (!result.isConfirmed) {
            return;
        }

        Swal.fire({
            title: 'Menyimpan...',
            allowOutsideClick: false,
            allowEscapeKey: false,
            showConfirmButton: false,
            didOpen: function () {
                Swal.showLoading();
            },
        });

        $.ajax({
            url: url,
            type: 'POST',
            data: { kode: kode },
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                Accept: 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            },
            success: function (response) {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil',
                    text: response.message,
                    confirmButtonText: 'Oke',
                }).then(function () {
                    window.location.reload();
                });
            },
            error: function (xhr) {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: xhr.responseJSON?.message || 'Gagal menyimpan validasi persyaratan.',
                    confirmButtonText: 'Oke',
                });
            },
        });
    });
}
