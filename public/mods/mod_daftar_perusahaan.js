$(document).ready(function () {
    function escapeHtml(value) {
        return $('<div>').text(value || '-').html();
    }

    function buildDaftarConfirmHtml(namaPerusahaan) {
        return (
            '<div class="text-start">' +
            '<p class="mb-3 text-body">Apakah Anda yakin ingin mendaftar Magang di perusahaan berikut?</p>' +
            '<div class="border rounded p-3 bg-light mb-3">' +
            '<div class="small text-muted mb-1">Perusahaan</div>' +
            '<div class="fw-semibold text-dark">' +
            escapeHtml(namaPerusahaan) +
            '</div>' +
            '</div>' +
            '<div class="alert alert-warning border-0 mb-0 py-2 px-3 small text-start">' +
            '<div class="d-flex align-items-start gap-2">' +
            '<i class="mdi mdi-alert-outline flex-shrink-0 mt-1"></i>' +
            '<span>Jika Anda melanjutkan, Anda tidak dapat mendaftarkan diri atau kelompok ke perusahaan lain.</span>' +
            '</div>' +
            '</div>' +
            '</div>'
        );
    }

    $('#btnDaftarMagang').on('click', function () {
        const url = $(this).data('url');
        const namaPerusahaan = $(this).data('nama');

        Swal.fire({
            title: 'Konfirmasi Pendaftaran',
            html: buildDaftarConfirmHtml(namaPerusahaan),
            icon: 'warning',
            width: '28em',
            focusConfirm: false,
            showCancelButton: true,
            confirmButtonText: 'Ya, Daftar',
            cancelButtonText: 'Kembali',
            reverseButtons: true,
            buttonsStyling: false,
            customClass: {
                popup: 'swal2-daftar-perusahaan',
                title: 'fw-semibold text-dark fs-5',
                htmlContainer: 'swal2-html-container',
                confirmButton: 'btn btn-primary waves-effect waves-light',
                cancelButton: 'btn btn-secondary waves-effect waves-light',
                actions: 'swal2-actions-gap',
            },
        }).then((result) => {
            if (result.value || result.isConfirmed) {
                $.ajax({
                    url: url,
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                        Accept: 'application/json',
                    },
                    success: function (response) {
                        window.location.href = response.redirect;
                    },
                    error: function (xhr) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal Mendaftar',
                            text: xhr.responseJSON?.message || 'Terjadi kesalahan saat mendaftar.',
                            buttonsStyling: false,
                            customClass: {
                                title: 'fw-semibold text-dark',
                                confirmButton: 'btn btn-primary waves-effect waves-light',
                            },
                        });
                    },
                });
            }
        });
    });
});
